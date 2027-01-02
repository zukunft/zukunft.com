#!/bin/bash

# uninstall.sh - remove the zukunft.com pod that install.sh or the ansible role has installed on this server
# --------------------------------------------------------------------------
#
# usage: uninstall.sh [--with-data]
#
# Removes only what the install has written to /var/lib/zukunft: the packages that were not installed before and the
# program of the pod, also after a stopped install. The database, its users and the .env are kept; --with-data removes
# them too after the name of the database has been typed in and, outside docker, after a dump of each database to
# /var/backups/zukunft.
# A second start with --with-data removes the kept data. The reinstall of install.sh gives the answer itself.
# Needs no other file, so it can be downloaded like install.sh.
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

RED="\033[0;31m"
GREEN="\033[0;32m"
NC="\033[0m"

# written by install.sh and by the ansible role
STATE_DIR="/var/lib/zukunft"
PACKAGES_FILE="$STATE_DIR/installed_packages"
POD_FILE="$STATE_DIR/installed_pod"
POD_KEYS=(INSTALL_TYPE WWW_ROOT ZUKUNFT_GIT_DIR ENV_FILE DB DATABASE DB_USER DOCKER_VOLUME)

# the files of the install outside the web root
LOG_DIR="/var/log/zukunft"
DB_SETUP_ENV="/etc/zukunft/db_setup.env"
APACHE_CONF="/etc/apache2/conf-available/zukunft.conf"
CONFIG_FILES=("$APACHE_CONF" /etc/modsecurity/zukunft.conf /etc/sudoers.d/zukunft-server-admin
    /etc/systemd/system/zukunft-jobs.timer /etc/systemd/system/zukunft-jobs.service)

# the databases and the users of the database server itself
SERVER_NAMES=" postgres template0 template1 mysql sys information_schema performance_schema root mariadb.sys "
# the dumps of the removed databases, which are never removed, because they are the only copy of the data of the users
BACKUP_DIR="/var/backups/zukunft"

WITH_DATA=false
ERRORS=0
# the installed packages of the list: the ones to remove and the ones that are still needed
REMOVE=()
KEPT=()

main() {
    addSbinPath
    parseArguments "$@"
    readPod
    planPackages
    showPlan
    confirm

    # not in a folder that is removed
    cd / || exit 1
    # first the parts that use the program
    removeDocker
    removeJobs
    removeDatabase
    removeProgram
    removeConfig
    removePackages
    rememberRest
    showResult
}

# $1 the reason; before the first change
stop() {
    echo -e "${RED}$1${NC}"
    exit 1
}

# the sbin folders of root in the path, because e.g. su without "-" on Debian keeps the path of the user, in which
# runuser, a2disconf and apache2ctl are not found, so that the database was not removed; the same function as in
# install.sh
addSbinPath() {
    local folder
    for folder in /usr/local/sbin /usr/sbin /sbin; do
        if [[ ":$PATH:" != *":$folder:"* ]]; then
            PATH="$PATH:$folder"
        fi
    done
}

# $1 the message of an error after which the uninstall goes on
showError() {
    echo -e "${RED}$1${NC}"
    ERRORS=$((ERRORS + 1))
}

parseArguments() {
    while [[ "$#" -gt 0 ]]; do
        case $1 in
            --with-data) WITH_DATA=true ;;
            *) stop "unknown parameter $1, usage: uninstall.sh [--with-data]" ;;
        esac
        shift
    done
}

# $1 the file, $2 a key; the same function as in set_env.sh
envValue() {
    sed -n "s/^$2=\([^#]*\).*/\1/p" "$1" | tail -n 1
}

# the names of all installed packages, also of a stopped apt-get, but not of a removed one with a config file (rc)
installedPackages() {
    dpkg-query -W -f '${db:Status-Abbrev} ${Package}\n' | awk '/^.[^nc]/ {print $2}' | LC_ALL=C sort -u
}

readPod() {
    local key
    for key in "${POD_KEYS[@]}"; do
        printf -v "$key" '%s' ""
        if [[ -f "$POD_FILE" ]]; then
            printf -v "$key" '%s' "$(envValue "$POD_FILE" "$key")"
        fi
    done
    if [[ ! -f "$POD_FILE" && ! -f "$PACKAGES_FILE" ]]; then
        stop "$STATE_DIR has no list of an install, so nothing is removed."
    fi
    if [[ "$WITH_DATA" == true ]]; then
        if [[ -z "$DATABASE" ]]; then
            stop "$POD_FILE names no database, so start without --with-data."
        fi
        # they are part of an sql command
        if [[ ! "$DATABASE" =~ ^[A-Za-z0-9_]+$ || ! "$DB_USER" =~ ^[A-Za-z0-9_]+$ ]]; then
            stop "the name of the database or of its user in $POD_FILE has a sign that is not expected"
        fi
        if [[ "$SERVER_NAMES" == *" $DATABASE "* || "$SERVER_NAMES" == *" $DB_USER "* ]]; then
            stop "the database $DATABASE or the user $DB_USER belongs to the database server, so remove the data by hand"
        fi
    fi
    if hasContainers; then
        local volume
        volume=$(dockerVolume)
        DOCKER_VOLUME="${volume:-$DOCKER_VOLUME}"
    fi
}

# true if the web root still has the program of the install and not e.g. a later page of the admin
isCheckout() {
    [[ "$WWW_ROOT" == /* && -n "$ZUKUNFT_GIT_DIR" ]] \
        && grep -qsxF "gitdir: ${ZUKUNFT_GIT_DIR%/}" "${WWW_ROOT%/}/.git"
}

# docker compose needs the .env, which install.sh writes just before the first start of the containers
hasContainers() {
    [[ "$INSTALL_TYPE" == "docker" && -f "$ENV_FILE" ]] && isCheckout
}

# the volume of the database container, which is only known as long as the container exists
dockerVolume() {
    local container
    container=$(cd "$WWW_ROOT" && docker compose ps -aq db)
    if [[ -n "$container" ]]; then
        docker inspect -f '{{range .Mounts}}{{.Name}}{{end}}' "$container"
    fi
}

# $1 the sql command; as the admin of the database server, who needs no password
runSql() {
    if [[ "$DB" == "MySQL" ]]; then
        mariadb -N -e "$1"
    else
        runuser -u postgres -- psql -d postgres -v ON_ERROR_STOP=1 -tAc "$1"
    fi
}

# the number of databases that do not belong to the pod, empty if the question fails; <name>_old is the database before
# the last copy of prod (copy_prod_db.sh)
otherDatabases() {
    local sql="SELECT count(*) FROM pg_database WHERE NOT datistemplate AND datname NOT IN ('postgres'"
    if [[ "$DB" == "MySQL" ]]; then
        sql="SELECT count(*) FROM information_schema.schemata WHERE schema_name NOT IN ('mysql', 'sys', 'information_schema', 'performance_schema'"
    fi
    runSql "$sql, '$DATABASE', '${DATABASE}_old')" 2> /dev/null
}

# $1 ... packages; their names and the ones of all packages that they need
neededPackages() {
    LC_ALL=C apt-cache depends --recurse --installed --important "$@" | sed -n 's/^\([a-z0-9][^: ]*\).*/\1/p'
}

# split the installed packages of the list into REMOVE and KEPT and stop if apt would change any other package
planPackages() {
    local listed keep="sudo" roots plan unexpected
    if [[ ! -f "$PACKAGES_FILE" ]]; then
        return
    fi
    listed=$(LC_ALL=C comm -12 <(LC_ALL=C sort -u "$PACKAGES_FILE") <(installedPackages))
    # the server of a kept database stays, because the data would else be unreadable; sudo, because the admin may have no
    # other way to become root
    if [[ "$WITH_DATA" != true && -n "$DATABASE" ]] || [[ "$(otherDatabases)" != "0" ]]; then
        keep="sudo|postgresql.*|mariadb.*"
    fi
    mapfile -t roots < <(grep -xE "$keep" <<< "$listed")
    if [[ "${#roots[@]}" -gt 0 ]]; then
        mapfile -t KEPT < <(neededPackages "${roots[@]}" | LC_ALL=C sort -u | LC_ALL=C comm -12 - <(echo "$listed"))
    fi
    mapfile -t REMOVE < <(LC_ALL=C comm -23 <(echo "$listed") <(printf '%s\n' "${KEPT[@]}") | grep .)
    if [[ "${#REMOVE[@]}" -eq 0 ]]; then
        return
    fi
    if ! plan=$(LC_ALL=C apt-get -s remove "${REMOVE[@]}"); then
        stop "apt cannot remove the packages of $PACKAGES_FILE, so nothing is changed."
    fi
    # Remv for a removal and Inst for a replacement
    unexpected=$(awk '$1 == "Remv" || $1 == "Inst" {print $2}' <<< "$plan" | LC_ALL=C sort -u \
        | LC_ALL=C comm -23 - <(printf '%s\n' "${REMOVE[@]}"))
    if [[ -n "$unexpected" ]]; then
        echo "These packages are not from the install, but would be removed or changed too:"
        echo "$unexpected"
        echo "To keep them delete the packages that they need from $PACKAGES_FILE and start again."
        stop "Nothing is changed."
    fi
}

showPlan() {
    local file
    echo -e "${GREEN}ZUKUNFT UNINSTALLER${NC}"
    echo -e "\nThis script will remove:"
    if isCheckout; then
        echo "- the program in $WWW_ROOT with all changes of its files"
    elif [[ -n "$WWW_ROOT" && -e "$WWW_ROOT" ]]; then
        echo "- not $WWW_ROOT, because it is not the program of the install"
    fi
    if [[ -f "$POD_FILE" ]]; then
        for file in "$ZUKUNFT_GIT_DIR" "$LOG_DIR" "${CONFIG_FILES[@]}"; do
            if [[ -n "$file" && -e "$file" ]]; then
                echo "- $file"
            fi
        done
    elif [[ -e "$LOG_DIR/install.log" ]]; then
        echo "- $LOG_DIR/install.log"
    fi
    if hasContainers; then
        echo "- the docker containers of the pod"
    fi
    if [[ "${#REMOVE[@]}" -gt 0 ]]; then
        echo "- ${#REMOVE[@]} packages: ${REMOVE[*]}"
    fi
    if [[ "$WITH_DATA" == true ]]; then
        echo -e "${RED}- the database $DATABASE and, if they exist, ${DATABASE}_old and the users of the pod with all"
        # the volume of docker without a dump, because its container is stopped before (see removeDatabase)
        if [[ "$INSTALL_TYPE" == "docker" ]]; then
            echo "  data, in docker with its volume and without a dump"
        else
            echo "  data, after a dump of each database to $BACKUP_DIR"
        fi
        echo -e "- the passwords in $ENV_FILE and $DB_SETUP_ENV${NC}"
    fi
    echo
}

confirm() {
    local expected="yes" answer=""
    if [[ "$WITH_DATA" == true ]]; then
        expected="$DATABASE"
        if [[ "$INSTALL_TYPE" == "docker" ]]; then
            echo "All data of the pod is lost without a backup."
        else
            echo "Each database is saved to $BACKUP_DIR before it is removed."
        fi
        echo "Type the name of the database to remove it:"
    else
        echo "Type yes to continue:"
    fi
    read -r answer || answer=""
    # e.g. the reinstall of install.sh gives the answer, which the terminal else does not show
    if [[ ! -t 0 ]]; then
        echo "$answer"
    fi
    if [[ "$answer" != "$expected" ]]; then
        stop "Nothing is changed."
    fi
}

removeDocker() {
    if hasContainers && ! (cd "$WWW_ROOT" && docker compose down --rmi local); then
        stop "The containers cannot be removed, so nothing else is changed."
    fi
}

removeJobs() {
    if [[ -f "$POD_FILE" && -e /etc/systemd/system/zukunft-jobs.timer ]]; then
        if ! systemctl disable --now zukunft-jobs.timer; then
            showError "the timer zukunft-jobs.timer cannot be stopped"
        fi
        # a job of the last minute
        systemctl stop zukunft-jobs.service
    fi
}

# the .env only after the database, because it has the only password
removeDatabase() {
    local name sql
    if [[ "$WITH_DATA" != true ]]; then
        return
    fi
    if [[ "$INSTALL_TYPE" == "docker" ]]; then
        if [[ -z "$DOCKER_VOLUME" ]] || ! docker volume rm "$DOCKER_VOLUME"; then
            showError "the docker volume of the database cannot be removed, see docker volume ls"
            return
        fi
        # also remove the sibling user_log volume with archived user sessions if present
        if [[ "$DOCKER_VOLUME" == *_pgdata ]]; then
            local user_log_volume="${DOCKER_VOLUME%_pgdata}_user_log"
            if docker volume inspect "$user_log_volume" >/dev/null 2>&1; then
                if ! docker volume rm "$user_log_volume"; then
                    showError "the docker volume $user_log_volume cannot be removed, see docker volume ls"
                fi
            fi
        fi
        DOCKER_VOLUME=""
    else
        for name in "$DATABASE" "${DATABASE}_old"; do
            # names its error itself
            if ! dumpDatabase "$name"; then
                return
            fi
            sql="DROP DATABASE IF EXISTS $name"
            if [[ "$DB" != "MySQL" ]]; then
                # also with an open connection e.g. of apache
                sql+=" WITH (FORCE)"
            fi
            if ! runSql "$sql"; then
                showError "the database $name cannot be removed, so its users and $ENV_FILE are kept"
                return
            fi
        done
        sql="DROP ROLE IF EXISTS $DB_USER, ${DB_USER}_setup, ${DB_USER}_cache, ${DB_USER}_read, ${DB_USER}_admin"
        if [[ "$DB" == "MySQL" ]]; then
            sql="DROP USER IF EXISTS '$DB_USER'@'localhost', '$DB_USER'@'127.0.0.1',"
            sql+=" '${DB_USER}_setup'@'localhost', '${DB_USER}_setup'@'127.0.0.1',"
            sql+=" '${DB_USER}_cache'@'localhost', '${DB_USER}_cache'@'127.0.0.1',"
            sql+=" '${DB_USER}_read'@'localhost', '${DB_USER}_read'@'127.0.0.1',"
            sql+=" '${DB_USER}_admin'@'localhost', '${DB_USER}_admin'@'127.0.0.1'"
        fi
        if ! runSql "$sql"; then
            showError "the users of the database cannot be removed"
            return
        fi
    fi
    if [[ -n "$ENV_FILE" ]]; then
        rm -f "$ENV_FILE"
    fi
    rm -f "$DB_SETUP_ENV"
    DATABASE=""
}

# $1 the name of a database of the pod; saves it to BACKUP_DIR before it is removed, e.g. by a reinstall, because the
# data of the users is else lost; only root may read the dump, because it has the data and the password hashes of the
# users; a database that does not exist needs no dump; false if the database is not saved, after its error is shown
dumpDatabase() {
    local name="$1" exists file kept="so it, its users and $ENV_FILE are kept"
    local sql="SELECT 1 FROM pg_database WHERE datname = '$name'"
    local dump=(runuser -u postgres -- pg_dump --format=custom "$name") extension=".dump"
    if [[ "$DB" == "MySQL" ]]; then
        sql="SELECT 1 FROM information_schema.schemata WHERE schema_name = '$name'"
        dump=(mariadb-dump --single-transaction "$name")
        extension=".sql"
    fi
    if ! exists=$(runSql "$sql"); then
        showError "the database server cannot say whether the database $name exists, $kept"
        return 1
    fi
    if [[ -z "$exists" ]]; then
        return 0
    fi
    if ! install -d -m 0700 "$BACKUP_DIR"; then
        showError "$BACKUP_DIR for the dump of the database $name cannot be created, $kept"
        return 1
    fi
    file="$BACKUP_DIR/${name}_$(date +%Y-%m-%d_%H%M%S)$extension"
    # in a subshell, whose mask gives the dump that the shell of root writes the mode 0600
    if ! (umask 077; "${dump[@]}" > "$file"); then
        rm -f "$file"
        showError "the database $name cannot be saved to $file, $kept"
        return 1
    fi
    echo "Saved the database $name to $file"
}

removeProgram() {
    if isCheckout; then
        # the .env of docker is in the web root, so keep it where the next install looks for it
        if [[ "$ENV_FILE" == "${WWW_ROOT%/}/"* && -f "$ENV_FILE" ]]; then
            local kept_env
            kept_env="$(dirname "$WWW_ROOT")/.env"
            if [[ -e "$kept_env" ]]; then
                kept_env+=".$(date +%Y-%m-%d_%H%M%S)"
            fi
            if ! install -m 0600 "$ENV_FILE" "$kept_env"; then
                showError "$ENV_FILE cannot be copied to $kept_env, so $WWW_ROOT is kept"
                return
            fi
            ENV_FILE="$kept_env"
        fi
        if command -v git > /dev/null \
            && git config --system --get-all safe.directory | grep -qxF "$WWW_ROOT" \
            && ! git config --system --fixed-value --unset-all safe.directory "$WWW_ROOT"; then
            showError "$WWW_ROOT cannot be removed from /etc/gitconfig"
        fi
        if ! rm -rf "$WWW_ROOT"; then
            showError "$WWW_ROOT cannot be removed"
        fi
    fi
    # only a git folder that no other web root uses
    if [[ -f "$ZUKUNFT_GIT_DIR/HEAD" && ! -e "$WWW_ROOT/.git" ]] && ! rm -rf "$ZUKUNFT_GIT_DIR"; then
        showError "$ZUKUNFT_GIT_DIR cannot be removed"
    fi
}

removeConfig() {
    if [[ ! -f "$POD_FILE" ]]; then
        # e.g. after an install on another server; the other logs may be of an older pod
        if ! rm -f "$LOG_DIR/install.log"; then
            showError "$LOG_DIR/install.log cannot be removed"
        fi
        rmdir --ignore-fail-on-non-empty "$LOG_DIR" 2> /dev/null
        return
    fi
    if [[ -e "$APACHE_CONF" ]] && command -v a2disconf > /dev/null && ! a2disconf -q zukunft; then
        showError "the apache rules of zukunft.com cannot be switched off"
    fi
    if ! rm -rf "$LOG_DIR" "${CONFIG_FILES[@]}"; then
        showError "a file of the install cannot be removed"
    fi
    # only if empty, because it may have the login of the owner of the tables
    rmdir --ignore-fail-on-non-empty "$(dirname "$DB_SETUP_ENV")" 2> /dev/null
    if command -v systemctl > /dev/null; then
        systemctl daemon-reload
    fi
}

removePackages() {
    if [[ "$WITH_DATA" == true && -n "$DATABASE" ]]; then
        # no error of its own, because the database that is not removed is counted already
        echo "the packages are kept, because the database is not removed"
    # never purge, because it would remove the databases of a postgres server and all settings of the admin
    elif [[ "${#REMOVE[@]}" -gt 0 ]] && ! apt-get remove -y "${REMOVE[@]}"; then
        showError "not all packages are removed"
    fi
    # for an apache that was there before
    if command -v apache2ctl > /dev/null && systemctl is-active --quiet apache2; then
        if [[ -n "$WWW_ROOT" && ! -e "$WWW_ROOT" ]]; then
            install -d -m 0755 "$WWW_ROOT"
        fi
        if ! systemctl reload apache2; then
            showError "apache cannot read its settings again"
        fi
    fi
}

# the list of what is still there for the next start, never a removed folder, which may later have files of the admin
rememberRest() {
    local key rest=""
    if ! isCheckout; then
        WWW_ROOT=""
    fi
    if [[ ! -e "$ZUKUNFT_GIT_DIR" ]]; then
        ZUKUNFT_GIT_DIR=""
    fi
    if [[ -f "$POD_FILE" ]]; then
        if [[ -n "$DATABASE$WWW_ROOT$ZUKUNFT_GIT_DIR" ]]; then
            for key in "${POD_KEYS[@]}"; do
                rest+="$key=${!key}"$'\n'
            done
            printf '%s' "$rest" > "$POD_FILE"
        else
            rm -f "$POD_FILE"
        fi
    fi
    if [[ -f "$PACKAGES_FILE" ]]; then
        rest=$(LC_ALL=C comm -12 <(LC_ALL=C sort -u "$PACKAGES_FILE") <(installedPackages))
        if [[ -n "$rest" ]]; then
            echo "$rest" > "$PACKAGES_FILE"
        else
            rm -f "$PACKAGES_FILE"
        fi
    fi
    rmdir --ignore-fail-on-non-empty "$STATE_DIR"
}

showResult() {
    local file
    echo
    if [[ -n "$DATABASE" ]]; then
        echo "Kept: the database $DATABASE${DOCKER_VOLUME:+ in the docker volume $DOCKER_VOLUME} and its users"
        echo "To remove them and their passwords start uninstall.sh --with-data"
    fi
    if [[ "${#KEPT[@]}" -gt 0 ]]; then
        echo "Kept: ${#KEPT[@]} packages that the database server or sudo needs, see $PACKAGES_FILE"
    fi
    # e.g. the copies of a replaced .env, the dumps of the removed databases, the files of the import of 0.0.2 and the
    # certificates of certbot
    for file in "$ENV_FILE" "$DB_SETUP_ENV" "${ENV_FILE:-/.env}".[0-9]* "$BACKUP_DIR"/* "$STATE_DIR"/import_* \
        /etc/letsencrypt/live; do
        if [[ -n "$file" && -e "$file" ]]; then
            echo "Kept: $file"
        fi
    done
    if [[ "$ERRORS" -eq 0 ]]; then
        echo -e "${GREEN}zukunft.com uninstall finished successfully${NC}"
    else
        echo -e "${RED}zukunft.com uninstall finished with $ERRORS error(s)${NC}"
        exit 1
    fi
}

# only if started, not if sourced by a test; the exit on the same line, because the script removes its own file
if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
    if [[ "$UID" -ne 0 ]]; then
        stop "Sorry must be in root to run this script"
    fi
    main "$@"; exit
fi
