#!/bin/bash

# copy_prod_db.sh - replace the database of a test pod with a copy of the related prod database without personal data
# --------------------------------------------------------------------------
#
# Started by root on the test server; it stops unless the .env has ENV=test. It only reads from prod: one pg_dump via
# ssh to PROD_DB_SSH of the .env (the setup of the key is in docs/deployment.md).
# The copy is loaded and cleaned next to the current database and used only if it is complete; if the upgrade or the
# check of the pages of the copy fails, the database of before is used again. After a successful copy the database of
# before is kept as <name>_old until the next copy.
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

set -euo pipefail

# this script lives in <repo>/script/ ; ROOT is the repo (and web) root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
CLEAN_SQL="$ROOT/src/main/resources/db/copy/postgres/clean_prod_copy.sql"

# the .env of the pod in the same order as the program (docs/install.md)
ENV_FILE="$ROOT/../.env"
[[ -f "$ENV_FILE" ]] || ENV_FILE="$ROOT/.env"

# for envValue and dbPrefix
source "$SCRIPT_DIR/set_env.sh"

# the login of the owner of the tables as in server_admin.sh, whose database upgrade gives the user of the pod its rights
DB_SETUP_ENV="/etc/zukunft/db_setup.env"
# the names that are used within a sql statement
SQL_NAME_FORMAT='^[a-z_][a-z0-9_]*$'
JOB_UNITS=(zukunft-jobs.timer zukunft-jobs.service)

DUMP_FILE=""
# what has to be undone if the script stops: "" for nothing, "load" for the new database, "switch" for the renames
STEP=""
MAINTENANCE=""
TIMER_STOPPED=""

log() { echo "[copy_prod_db] $*"; }
die() { echo "[copy_prod_db] ERROR: $*" >&2; exit 1; }

# the checks before the first change
checkCopyAllowed() {
    [[ "$(id -u)" == 0 ]] || die "must be started by root"
    [[ -f "$ENV_FILE" ]] || die "$ENV_FILE is missing"
    local env
    env=$(envValue "$ENV_FILE" ENV)
    [[ "$env" == "test" ]] || die "only a test database is replaced by a copy of prod, but ENV is \"$env\""
    [[ "$(dbPrefix "$ENV_FILE")" == "PGSQL_" ]] || die "only a postgres database can be copied"
    PROD_DB_SSH=$(envValue "$ENV_FILE" PROD_DB_SSH)
    [[ -n "$PROD_DB_SSH" ]] || die "PROD_DB_SSH of $ENV_FILE is empty, set it to user@host of the prod server"
    DB_NAME=$(envValue "$ENV_FILE" PGSQL_DATABASE)
    DB_USER=$(envValue "$ENV_FILE" PGSQL_USERNAME)
    [[ "$DB_NAME" =~ $SQL_NAME_FORMAT && "$DB_USER" =~ $SQL_NAME_FORMAT ]] \
        || die "PGSQL_DATABASE or PGSQL_USERNAME of $ENV_FILE is not a plain database name"
    DB_HOST=$(envValue "$ENV_FILE" PGSQL_HOST)
    # the databases are renamed by the postgres user of this server
    [[ "$DB_HOST" == "localhost" || "$DB_HOST" == "127.0.0.1" ]] || die "the database of test is not on this server"
    DB_PORT=$(envValue "$ENV_FILE" PGSQL_PORT)
    DB_PASSWORD=$(envValue "$ENV_FILE" PGSQL_PASSWORD)
    # the owner of the tables, which is the user of the pod if the pod has no setup user
    DB_OWNER="$DB_USER"
    if [[ -f "$DB_SETUP_ENV" ]]; then
        DB_OWNER=$(envValue "$DB_SETUP_ENV" PGSQL_SETUP_USERNAME)
        DB_PASSWORD=$(envValue "$DB_SETUP_ENV" PGSQL_SETUP_PASSWORD)
    fi
    WEB_USER=$(envValue "$ENV_FILE" WEB_USER)
    WEB_USER="${WEB_USER:-www-data}"
    DB_NEW="${DB_NAME}_new"
    DB_OLD="${DB_NAME}_old"
}

# $1 a sql statement for the names and the connections of the databases, never for the data
adminSql() {
    runuser -u postgres -- psql -X -v ON_ERROR_STOP=1 -p "${DB_PORT:-5432}" -d postgres -tAc "$1"
}

# $1 the program e.g. psql, then its parameters; as the owner of the tables, so that a dump never runs as superuser
asDbOwner() {
    PGPASSWORD="$DB_PASSWORD" "$1" -h "$DB_HOST" -p "${DB_PORT:-5432}" -U "$DB_OWNER" -d "$DB_NEW" "${@:2}"
}

# $1 the name of a database
hasDatabase() {
    [[ "$(adminSql "SELECT count(*) FROM pg_database WHERE datname = '$1'")" == "1" ]]
}

# load the dump of prod into a new database and remove the personal data
loadCopy() {
    DUMP_FILE=$(mktemp /var/tmp/zukunft_prod_db.XXXXXX)
    log "reading the database of $PROD_DB_SSH ..."
    # without the schemas with the sql functions of the users of the pod, who create them again
    local without="--exclude-schema=$DB_USER --exclude-schema=${DB_USER}_admin"
    ssh -T -o BatchMode=yes -- "$PROD_DB_SSH" \
        "pg_dump --format=custom --no-owner --no-acl $without $DB_NAME" < /dev/null > "$DUMP_FILE"
    STEP="load"
    # e.g. of a copy that has been killed
    adminSql "DROP DATABASE IF EXISTS $DB_NEW WITH (FORCE)"
    adminSql "CREATE DATABASE $DB_NEW WITH OWNER $DB_OWNER ENCODING 'UTF8'"
    log "loading the copy ..."
    asDbOwner pg_restore --no-owner --no-acl --exit-on-error < "$DUMP_FILE"
    rm -f "$DUMP_FILE"
    log "removing the personal data ..."
    asDbOwner psql -X -q -v ON_ERROR_STOP=1 --single-transaction -f "$CLEAN_SQL"
}

# a database with a connection cannot be renamed, so the current one accepts none any more
closeDatabase() {
    adminSql "ALTER DATABASE $DB_NAME WITH ALLOW_CONNECTIONS false"
    adminSql "SELECT count(pg_terminate_backend(pid, 10000)) FROM pg_stat_activity WHERE datname = '$DB_NAME'" \
        > /dev/null
}

# a login is only the id of the user in the session file, which is another user in the other database
endLogins() {
    local session_path
    session_path=$(runuser -u "$WEB_USER" -- php -r 'echo session_save_path();')
    session_path="${session_path##*;}"
    if [[ -z "$session_path" || ! -d "$session_path" ]]; then
        # Debian apache/fpm often uses /var/lib/php/sessions even when CLI php.ini leaves session.save_path empty
        if [[ -d /var/lib/php/sessions ]]; then
            session_path=/var/lib/php/sessions
        else
            echo "ERROR: cannot determine web session directory to invalidate logins" >&2
            return 1
        fi
    fi
    find "$session_path" -maxdepth 1 -type f -name 'sess_*' -user "$WEB_USER" -delete
}

# use the new database and keep the current one
switchDatabase() {
    if systemctl is-active --quiet "${JOB_UNITS[0]}"; then
        TIMER_STOPPED="yes"
        systemctl stop "${JOB_UNITS[@]}"
    fi
    MAINTENANCE="yes"
    "$SCRIPT_DIR/server_admin.sh" maintenance-on database_upgrade.html
    adminSql "DROP DATABASE IF EXISTS $DB_OLD"
    STEP="switch"
    closeDatabase
    endLogins
    adminSql "BEGIN; ALTER DATABASE $DB_NAME RENAME TO $DB_OLD; ALTER DATABASE $DB_NEW RENAME TO $DB_NAME; COMMIT;"
}

# the pages of the pod and not test_installation.php, because that expects the rows of the setup and not the data of the
# users; the errors of the summary, because the check ends with the exit code 0 also after an error
checkCopy() {
    local check_log errors
    log "checking the pages of the copy ..."
    check_log=$(runuser -u "$WEB_USER" -- php "$ROOT/bin/pod_check.php") || { echo "$check_log"; return 1; }
    echo "$check_log"
    # a run without summary is no successful check
    errors=$(awk '/^[0-9]+ (test|internal) errors[[:space:]]*$/ {sum += $1; found = 1}
        END {print found ? sum : "an unknown number of"}' <<< "$check_log")
    [[ "$errors" == "0" ]] || { log "the check of the copy has $errors errors"; return 1; }
}

# use the database of before again, also if the switch has stopped between two of its steps
switchBack() {
    log "using the database of before again ..."
    if hasDatabase "$DB_OLD"; then
        closeDatabase
        endLogins || log "the logins of the copy are not ended"
        adminSql "BEGIN; ALTER DATABASE $DB_NAME RENAME TO $DB_NEW; ALTER DATABASE $DB_OLD RENAME TO $DB_NAME; COMMIT;"
    fi
    adminSql "ALTER DATABASE $DB_NAME WITH ALLOW_CONNECTIONS true"
}

# whatever happens, the pod has a database, its jobs and its start page
finishCopy() {
    local exit_code=$?
    trap - EXIT
    set +e
    [[ -z "$DUMP_FILE" ]] || rm -f "$DUMP_FILE"
    if [[ "$STEP" == "switch" ]]; then
        # in a sub shell with -e, so that no step follows a failed one
        (set -e; switchBack)
        if [[ $? -eq 0 ]]; then
            STEP="load"
        fi
    fi
    if [[ "$STEP" == "load" ]]; then
        adminSql "DROP DATABASE IF EXISTS $DB_NEW WITH (FORCE)"
    fi
    if [[ -n "$MAINTENANCE" ]]; then
        "$SCRIPT_DIR/server_admin.sh" maintenance-off
        # the pages may have the ids of the copy
        [[ -z "$STEP" ]] || "$SCRIPT_DIR/server_admin.sh" update-pinned-pages
    fi
    [[ -z "$TIMER_STOPPED" ]] || systemctl start "${JOB_UNITS[0]}"
    if [[ "$STEP" == "switch" ]]; then
        echo "[copy_prod_db] ERROR: the database of before is $DB_OLD if it exists, rename it to $DB_NAME by hand" >&2
    elif [[ $exit_code -ne 0 ]]; then
        log "the copy has failed, so the database of test is the one of before"
    fi
    exit "$exit_code"
}

copyProdDb() {
    checkCopyAllowed
    # the script as its own lock, because two copies at the same time would rename the same databases
    exec 9< "${BASH_SOURCE[0]}"
    flock -n 9 || die "another copy is running"
    # e.g. the home of root, which the postgres and the web user may not read
    cd /
    trap finishCopy EXIT
    loadCopy
    switchDatabase
    # this also removes the maintenance page and writes the start pages with the ids of the copy, which checkCopy reads
    "$SCRIPT_DIR/server_admin.sh" upgrade-database
    checkCopy
    STEP=""
    log "the database of test is a copy of prod, the one of before is $DB_OLD"
}

# only if started, not if sourced by a test
if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
    copyProdDb
fi
