#!/bin/bash

# ------------------------------------------
# zukunft.com pod install script
# for direct installation on a debian system
# ------------------------------------------

# Color variables
RED="\033[0;31m"
GREEN="\033[0;32m"
NC="\033[0m"

# the errors of the install, which its last message names, so that an error in the long output is not missed
ERRORS=0
# set by the last step, so that the last message tells a finished install from a stopped one
FINISHED=false
# the last counted failed command and the depth of its function, so that it is counted only once
FAILED_COMMAND=""
FAILED_DEPTH=0
# the login of the owner of the tables (docs/install.md), the same file as in server_admin.sh and in the ansible role
DB_SETUP_ENV="/etc/zukunft/db_setup.env"


# ------------------------------------------
##  START Main
# ------------------------------------------
main() {
    rootCheck

    # Set current directory
    CURRENT_DIR=$(pwd)

    cd zukunft.com || exit

    displayIntro
    # from the confirm of the intro on, because the CTRL+C of the intro keeps the database and is no error
    countErrors
    parseArguments "$@"
    # before the .env, because set_env.sh needs php for the hash of the server admin password
    if [[ "$ANSIBLE" == true ]]; then
        installAnsible
    fi
    initEnvironment
    readVar

    checkEnv
    checkOs
    checkDb

    if [[ "$ANSIBLE" == true ]]; then
        runAnsible
    elif [[ "$OS" == "debian" ]]; then
        updateDebian
        installAndConfigurePostgresql
        installAndConfigureApache
        installAndConfigurePhp
        downloadZukunft
        installZukunft
        configureServerAdmin
        testZukunft
        loadZukunft
        installBackendJobScheduler
        testInstallation
    else
        if [[ "$OS" == "docker" ]]; then
            installZukunftInDocker
            testInstallation
        fi
    fi

    FINISHED=true
}
# ------------------------------------------
# END Main
# ------------------------------------------


# ------------------------------------------
# START Utilities
# ------------------------------------------

# Check if the script is run as root or user with superuser privilege
rootCheck() {
    ROOT_UID=0

    if [ "$UID" -ne "$ROOT_UID" ]; then
        echo "Sorry must be in root to run this script"
        exit 65
    fi
}

displayIntro() {
    clear > "$(tty)"

    # Initial prompt
    echo -e "${GREEN}ZUKUNFT INSTALLER${NC}"
    printf "\n"
    echo "This script will install a debian based LAPP stack and a zukunft.com pod"
    printf "\n"
    echo "and only with ENV=dev in the .env it will recreate the zukunft database if it exists, else it stops then"
    printf "\n\n"
    read -rp "Press enter to continue or CTRL+C to exit and keep the database named zukunft"
}

# count each failed command, also within the functions (errtrace), and name the result as the last message
countErrors() {
    set -o errtrace
    trap countFailedCommand ERR
    trap showResult EXIT
}

# a failed command is counted once: if it is the last command of a step, bash reports the same command again for the
# call of the step one level higher, which is not counted again
countFailedCommand() {
    local depth=${#FUNCNAME[@]}
    if [[ "$BASH_COMMAND" != "$FAILED_COMMAND" ]] || [[ "$depth" -ge "$FAILED_DEPTH" ]]; then
        ERRORS=$((ERRORS + 1))
    fi
    FAILED_COMMAND=$BASH_COMMAND
    FAILED_DEPTH=$depth
}

# a red message after which the install goes on, so the result counts it; a message before an exit stays a plain
# echo, because showResult counts the stop
showError() {
    echo -e "${RED}$1${NC}"
    ERRORS=$((ERRORS + 1))
}

# run a php script of the program e.g. test.php or the ansible playbook and add the errors that its summary names e.g.
# "3 test errors", because the scripts end with the exit code 0 also after an error; the output is still shown while the
# script runs
runAndCountErrors() {
    local php_log
    php_log=$(mktemp)
    "$@" | tee "$php_log"
    # the exit code of the script and not of tee, e.g. 1 if the full load cannot open the database
    local exit_code=${PIPESTATUS[0]}
    if [[ "$exit_code" -ne 0 ]]; then
        ERRORS=$((ERRORS + 1))
    fi
    local reported
    # [[:space:]] also for the \r of the terminal of docker compose exec; the result of the ansible role e.g.
    # "zukunft.com installation finished with 3 error(s)" has the errors of the php scripts that the role has run
    reported=$(awk '/^[0-9]+ (test|internal) errors[[:space:]]*$/ {sum += $1}
        /installation finished with [0-9]+ error/ {sum += $(NF - 1)} END {print sum + 0}' "$php_log")
    ERRORS=$((ERRORS + reported))
    rm -f "$php_log"
}

# a php script of the program as the web user, because it writes e.g. the cache of the web user, in which root would
# follow a link of the web user (like run_php of server_admin.sh)
runPhp() {
    runuser -u "$WEB_USER" -- php "$@"
}

# the last message of the install, also after a stop, so that the admin knows whether to look for an error above
showResult() {
    if [[ "$FINISHED" != true ]]; then
        # e.g. the exit without PHP 8.4 or a CTRL+C
        ERRORS=$((ERRORS + 1))
        echo -e "\n${RED}zukunft.com installation stopped with $ERRORS error(s)${NC}"
    elif [[ "$ERRORS" -eq 0 ]]; then
        echo -e "\n${GREEN}zukunft.com installation finished successfully${NC}"
    else
        echo -e "\n${RED}zukunft.com installation finished with $ERRORS error(s)${NC}"
    fi
}

# Parse arguments
parseArguments() {
    while [[ "$#" -gt 0 ]]; do
        case $1 in
            --os=*) OS="${1#*=}" ;;
            --os) OS="$2"; shift ;;
            # the install by the ansible role (deploy/ansible) on this server or e.g. with --host=pod.example.org by ssh
            ansible) ANSIBLE=true ;;
            --host=*) TARGET_HOST="${1#*=}" ;;
            *) echo "Updating with default environment";;
        esac
        shift
    done
}

initEnvironment() {
    # TODO Prio 2 modify to environment base on the given parameters e.g. -docker
    echo -e "\n${GREEN}Create environment...${NC}"
    if [ ! -f .env ]; then
        if [[ "$ANSIBLE" == true ]]; then
            # asks for the placeholders e.g. the url of the pod and creates the passwords
            bash script/set_env.sh
        elif [ -f .env.example ]; then
            # only for root, like set_env.sh, because the admin adds the passwords
            install -m 0600 .env.example .env
            echo -e "\n${GREEN}Environment created ...${NC}"
        else
            showError "\nSample environment .env.example file does not exist."
        fi
    else
        echo -e "\n${GREEN}Environment already exists.${NC}"
    fi
    sleep 3
}

readVar() {
    set -o allexport; source .env; set +o allexport
    # fallback for an older .env that predates the separate git dir: keep the git
    # repository next to, but outside, the web root so /.git/* stays unreachable
    ZUKUNFT_GIT_DIR="${ZUKUNFT_GIT_DIR:-${WWW_ROOT%/}.git}"
    # the group of the deployed .env, which the web user must read
    WEB_USER="${WEB_USER:-www-data}"
}

checkEnv() {
    # reject unexpected environments
    if [[ "$ENV" == "prod" ]]; then
        echo -e "${GREEN}install a production instance of zukunft.com${NC}"
        if [[ "$BRANCH" != "master" ]]; then
            showError "branch $BRANCH not expected for a production instance"
        fi
    else
        if [[ "$ENV" == "test" ]]; then
            echo -e "${GREEN}install a zukunft.com for user acceptance testing${NC}"
            if [[ "$BRANCH" != "release" ]]; then
               showError "branch $BRANCH not expected for a production instance"
            fi
        else
            if [[ "$ENV" == "dev" ]]; then
                echo -e "${GREEN}install a zukunft.com for development${NC}"
                if [[ "$BRANCH" != "develop" ]]; then
                    showError "branch $BRANCH not expected for a production instance"
                fi
            else
                showError "\nenvironment $ENV not yet supported by zukunft.com"
            fi
        fi
    fi
}

checkOs() {
    # reject unexpected operating systems
    if [[ "$OS" == "debian" ]]; then
        echo -e "${GREEN}install on debian${NC}"
    else
        if [[ "$OS" == "docker" ]]; then
            echo -e "${GREEN}install using docker${NC}"
        else
            showError "\ninstall for $OS not yet possible."
        fi
    fi
}

checkDb() {
    # reject unexpected operating systems
    if [[ "$DB" == "postgres" ]]; then
        echo -e "${GREEN}using postgres database${NC}"
    else
        # the same spelling as env.php expects
        if [[ "$DB" == "MySQL" ]]; then
        echo -e "${GREEN}using mysql database${NC}"
        else
            showError "\ndatabase $DB not yet possible."
        fi
    fi
}

# TODO Prio 3 add other linux distributions such as Fedora
updateDebian() {
    echo -e "\n${GREEN}Updating debian...${NC}"

    # Update Debian; two commands, because bash counts no failed command before &&
    apt-get update
    apt-get upgrade

    # make sure that git is installed
    apt-get install -y git
}

# $1 the postgres user, its password by stdin; creates the user only on the first install, because a second install keeps
# it, so creating it again would fail; else sets the password, so that the pod can log in also if it has changed, like
# the ansible role does
setPostgresUser() {
    local password
    read -r password
    local user_query="SELECT 1 FROM pg_roles WHERE rolname = '$1'"
    local user_found
    user_found=$(sudo -u postgres psql -d postgres -U postgres -tAc "$user_query")
    # the password by stdin, because the parameters of a command are visible for every user in ps; ON_ERROR_STOP for
    # the exit code 1 on an error like -c
    if [[ "$user_found" != "1" ]]; then
        sudo -u postgres psql -d postgres -U postgres -v ON_ERROR_STOP=1 <<< "CREATE USER $1 WITH PASSWORD '$password';"
    else
        sudo -u postgres psql -d postgres -U postgres -v ON_ERROR_STOP=1 <<< "ALTER USER $1 WITH PASSWORD '$password';"
    fi
}

# $1 the postgres user that owns the tables; its login with a new password in a file that only root can read
writeDbSetupEnv() {
    install -d -m 0755 "$(dirname "$DB_SETUP_ENV")"
    install -m 0600 /dev/null "$DB_SETUP_ENV"
    printf 'PGSQL_SETUP_USERNAME=%s\nPGSQL_SETUP_PASSWORD=%s\n' "$1" "$(openssl rand -hex 32)" > "$DB_SETUP_ENV"
}

installAndConfigurePostgresql() {
    echo -e "\n${GREEN}Installing postgres ...${NC}"

    # Install postgres
    # TODO Prio 2 check if postgres is already installed and if yes request the user and password once to create a zukunft user and a db
    apt-get install -y postgresql postgresql-contrib

    # Initialize database
    # TODO Prio 1 if no password is given just create on and write it to the .env secrets
    # TODO Prio 1 use the generated or give db password in the php code
    # TODO Prio 2 add postgres admin username and password if postgres is ready running and the standard user name is changed
    # TODO Prio 1 secure the standard postgres user name after install

    # an existing database may have user data, so only dev recreates it; else stop before any change of the database
    # server, also if the question fails
    if [[ "$ENV" != "dev" ]]; then
        local db_query="SELECT count(*) FROM pg_database WHERE datname = '$PGSQL_DATABASE'"
        local db_count
        db_count=$(sudo -u postgres psql -d postgres -U postgres -tAc "$db_query")
        if [[ "$db_count" != "0" ]]; then
            echo -e "${RED}The database $PGSQL_DATABASE exists or cannot be checked, so nothing is changed.${NC}"
            echo "Only with ENV=dev it is recreated; remove the database by hand if it is really not needed any more."
            exit 1
        fi
    fi

    setPostgresUser "$PGSQL_USERNAME" <<< "$PGSQL_PASSWORD"
    # outside dev the tables belong to an own user, whose password only root can read, so that a bug of the program can
    # never drop or change a table; the setup gives the user of the pod its rights (db_grants.sql)
    local db_owner="$PGSQL_USERNAME"
    if [[ "$ENV" != "dev" ]]; then
        db_owner="${PGSQL_USERNAME}_setup"
        writeDbSetupEnv "$db_owner"
        sed -n 's/^PGSQL_SETUP_PASSWORD=//p' "$DB_SETUP_ENV" | setPostgresUser "$db_owner"
        # the users with less and with more rights are only used if the .env has a password for them
        if [[ -n "${PGSQL_CACHE_PASSWORD:-}" ]]; then
            setPostgresUser "${PGSQL_USERNAME}_cache" <<< "$PGSQL_CACHE_PASSWORD"
        fi
        if [[ -n "${PGSQL_READ_PASSWORD:-}" ]]; then
            setPostgresUser "${PGSQL_USERNAME}_read" <<< "$PGSQL_READ_PASSWORD"
        fi
        if [[ -n "${PGSQL_POD_ADMIN_PASSWORD:-}" ]]; then
            setPostgresUser "${PGSQL_USERNAME}_admin" <<< "$PGSQL_POD_ADMIN_PASSWORD"
        fi
    fi
    # drop any old database with the same name; if exists, because a new server has none, which is no error
    if [[ "$ENV" == "dev" ]]; then
        sudo -u postgres psql -d postgres -U postgres -c "DROP DATABASE IF EXISTS $PGSQL_DATABASE"
    fi
    # create the database
    sudo -u postgres psql -d postgres -U postgres -c "CREATE DATABASE $PGSQL_DATABASE WITH OWNER $db_owner ENCODING 'UTF8';"
    # TODO Prio 2 if the database existed change the owner of the tables or drop all tables

    echo -e "Installed postgres: \n$(psql --version)"

    sleep 3
}

# TODO Prio 3 add a nginx based installation
installAndConfigureApache() {
    echo -e "\n${GREEN}Installing Apache...${NC}"

    # Install Apache
    apt-get install -y apache2

    # the rules of the ansible role, because with the AllowOverride None of Debian apache ignores the .htaccess files
    # e.g. the 404 of /cache/ and /server_admin/; the template is in the checkout from which install.sh runs
    sed "s#{{ zukunft_www_root }}#${WWW_ROOT%/}#g" deploy/ansible/roles/zukunft/templates/apache_zukunft.conf.j2 \
        > /etc/apache2/conf-available/zukunft.conf
    a2enconf zukunft
    # for the CORS header of the web fonts (external_lib/.htaccess)
    a2enmod headers

    systemctl enable apache2
    # restart and not start, because a running apache reads the new rules only by a restart
    systemctl restart apache2
}

installAndConfigurePhp() {
    echo -e "\n${GREEN}Installing PHP ...${NC}"

    # Install PHP
    apt-get install -y php
    apt-get install -y php-pgsql
    apt-get install -y php-yaml
    apt-get install -y php-curl
    apt-get install -y php-xml
    apt-get install -y php-json
    # the others of the ansible role (zukunft_packages), e.g. the mb_ functions and the zip of the XBRL import
    apt-get install -y php-cli
    apt-get install -y php-mysql
    apt-get install -y php-mbstring
    apt-get install -y php-zip

    PHP_VERSION=$(php -r 'echo PHP_VERSION;' | cut -d. -f1,2)
    if [[ "$PHP_VERSION" != "8.4" ]]; then
        echo -e "${RED}PHP 8.4 is required, found $PHP_VERSION${NC}"
        exit 1
    fi
    echo -e "Installed PHP: \n$(php --version)"
    sleep 3
}

downloadZukunft() {
    echo -e "\n${GREEN}Download selected zukunft.com branch ...${NC}"

    # switch later to something like git://git.zukunft.com/zukunft.git
    # keep the git repository (objects + full history) OUT of the web root: with
    # --separate-git-dir the working tree stays at $WWW_ROOT but .git becomes a
    # one-line file pointing at $ZUKUNFT_GIT_DIR, so /.git/* cannot be downloaded
    # while "git -C $WWW_ROOT pull|checkout" (used by the update-program flow)
    # still works
    git clone -b "$BRANCH" --separate-git-dir="$ZUKUNFT_GIT_DIR" https://github.com/zukunft/zukunft.com "$WWW_ROOT/"
    # copy the .env with the secrets to one level above the web root, not into it, so it can never
    # be served even if the web server ever ignores the .htaccess rules; env.php reads it from there
    # (see env.php). being outside the git working tree it also survives the git-based program update
    # readable for the web user, but not for the other users of the server
    install -m 0640 -o root -g "$WEB_USER" "$CURRENT_DIR/zukunft.com/.env" "${WWW_ROOT%/}/../.env"
    # like the ansible role, because the clone of root leaves the cache folder (paths::CACHE) to root, so the web user
    # could not write e.g. the config and the known phrases; install -d also sets the owner of the existing folder
    install -d -o "$WEB_USER" -g "$WEB_USER" -m 0750 "${WWW_ROOT%/}/cache"
    # like the ansible role, because the web user cannot create a file in the docroot of root (files::ERROR_LOG)
    install -m 0640 -o "$WEB_USER" -g "$WEB_USER" /dev/null "${WWW_ROOT%/}/error.log"
    # outside the docroot (paths::USER_LOG_ARCHIVE), because the job of the web user writes the archived sessions there
    install -d -o "$WEB_USER" -g "$WEB_USER" -m 0750 /var/log/zukunft/user_log
    # the pod secret with which the own frontend names the visitor of its api calls (see
    # server_guard::from_own_frontend); created per pod unless the .env sets one, so it is never part of
    # the repository; hex, because the .env reads everything from a # as a comment
    if ! grep -qE '^POD_SECRET=[^#[:space:]]' "${WWW_ROOT%/}/../.env"; then
        sed -i '/^POD_SECRET=/d' "${WWW_ROOT%/}/../.env"
        printf '\nPOD_SECRET=%s\n' "$(php -r 'echo bin2hex(random_bytes(32));')" >> "${WWW_ROOT%/}/../.env"
    fi

}

installZukunft() {
    echo -e "\n${GREEN}Installing zukunft.com ...${NC}"

    # force to reread to www root ?
    systemctl restart apache2

    # create the zukunft.com database tables; outside dev the script never changes a database that has tables;
    # only this script gets the login of the owner of the tables
    if [[ "$ENV" != "dev" && -f "$DB_SETUP_ENV" ]]; then
        set -a
        source "$DB_SETUP_ENV"
        set +a
    fi
    runAndCountErrors runPhp "$WWW_ROOT/test/reset_db.php"
    unset PGSQL_SETUP_USERNAME PGSQL_SETUP_PASSWORD

    # the initial users now exist in the database with a bcrypt-hashed password, so the cleartext
    # login passwords in the deployed .env are no longer needed; blank them so that reading the .env
    # cannot recover a working login. the db connection passwords are kept - the app needs them - and the
    # passwords of the database admin, which a later setup of the database e.g. with DB_SETUP=true needs.
    # ZUKUNFT_ALLOW_SETUP is blanked too so that http/setup.php refuses after the initial setup
    sed -i -E 's/^(ADMIN_PW|CO_ADMIN_PW|USER_PW|CO_USER_PW|ZUKUNFT_ALLOW_SETUP)=.*/\1=/' "${WWW_ROOT%/}/../.env"
    # the setup of the web user cannot switch its flag off, because only root writes the folder of the .env
    sed -i 's/^DB_SETUP=.*/DB_SETUP=false/' "${WWW_ROOT%/}/../.env"

    # TODO Prio 1 fix the errors on the first run that are caused e.g. by the missing db rows

    cd "$CURRENT_DIR" || exit

    # TODO Prio 3 maybe remove to git clone in the local folder to avoid confusion
    #      this maybe depending on the update and upgrade process
    #      e.g. if this is done via git clone to the webserver folder
    #      and how the .env file can be kept
    rm -rf zukunft.com

    sleep 3
}

configureServerAdmin() {
    echo -e "\n${GREEN}Configuring the server admin page ...${NC}"

    WEB_USER="${WEB_USER:-www-data}"
    ADMIN_SCRIPT="$WWW_ROOT/script/server_admin.sh"
    UPDATE_SCRIPT="$WWW_ROOT/script/update.sh"

    # the admin page starts these scripts, so both need the execute bit
    chmod +x "$ADMIN_SCRIPT" "$UPDATE_SCRIPT"

    # the admin page runs the update as root, but the web root belongs to another user,
    # so without this git would reject the repo with "detected dubious ownership"
    # --system (/etc/gitconfig) not --global, because sudo may keep the caller HOME
    git config --system --add safe.directory "$WWW_ROOT"

    # the same rule as update.sh renews on each update of the program
    source "$WWW_ROOT/script/admin_sudoers.sh"
    if writeAdminSudoers "$WEB_USER" "$ADMIN_SCRIPT"; then
        echo -e "${GREEN}$WEB_USER may now run $ADMIN_SCRIPT as root${NC}"
    else
        showError "\ninvalid sudo rule not written: $ADMIN_SUDOERS_FILE"
    fi

    # the "activate whitelist" buttons on http/server_admin.php write only server_admin/state.json;
    # make that single data file owned and writable by the web user so the toggle works instead of
    # showing "Could not write ... state.json - check permissions". only the file is handed over, not
    # the server_admin directory (it stays owned by the deploy user and is not writable by the web
    # user), so a compromised web process cannot drop a new php file next to the admin scripts.
    # state.json holds no secret (two on/off flags) and is already denied web access by the docroot
    # .htaccess allow-list (only php/html/css/... are served, never .json), so exposing it is safe.
    # created from the sample only if missing, so re-running the installer keeps the current state.
    STATE_FILE="$WWW_ROOT/server_admin/state.json"
    if [ ! -f "$STATE_FILE" ]; then
        cp "$WWW_ROOT/server_admin/state.json.example" "$STATE_FILE"
    fi
    chown "$WEB_USER":"$WEB_USER" "$STATE_FILE"
    chmod 0644 "$STATE_FILE"
    echo -e "${GREEN}$WEB_USER may now toggle the whitelist state in $STATE_FILE${NC}"

    # the admin page also edits the IP whitelist (server_admin/ip_whitelist.txt) via a text field; it
    # is only a DDoS pre-filter, not a hard security boundary (see server_admin/README.md), so hand the
    # file to the web user too. seeded from the sample (localhost + the suggested admin IPs) only if
    # missing, and inactive by default (state.json), so a fresh install locks nobody out.
    IP_WL_FILE="$WWW_ROOT/server_admin/ip_whitelist.txt"
    if [ ! -f "$IP_WL_FILE" ]; then
        cp "$WWW_ROOT/server_admin/ip_whitelist.txt.example" "$IP_WL_FILE"
    fi
    chown "$WEB_USER":"$WEB_USER" "$IP_WL_FILE"
    chmod 0644 "$IP_WL_FILE"
    echo -e "${GREEN}$WEB_USER may now edit the IP whitelist in $IP_WL_FILE${NC}"

    sleep 3
}

testZukunft() {
    echo -e "\n${GREEN}Test zukunft.com ...${NC}"

    # like the ansible role never on prod, because the tests write test rows
    if [[ "$ENV" != "prod" ]]; then
        # test the zukunft.com; the errors of its summary are not counted, because the first run on a new pod has
        # errors, but an exit code other than 0 is, by the ERR trap
        runPhp "$WWW_ROOT/test/test.php"

        # TODO Prio 2 remove the test again the zukunft.com by fixing the errors in the first run
        runAndCountErrors runPhp "$WWW_ROOT/test/test.php"
    fi

    # TODO Prio 2 if ENV is release add und use a script to clone the database from prod

    sleep 3
}

# the same steps as the end of the ansible role (deploy/ansible/roles/zukunft/tasks/main.yml)
loadZukunft() {
    echo -e "\n${GREEN}Load the full initial setup data of zukunft.com ...${NC}"

    # the full load runs the tests without the database read and write tests again and imports
    # the sample data e.g. the base data of the start page, so like the ansible role never on prod
    if [[ "$ENV" != "prod" ]]; then
        runAndCountErrors runPhp "$WWW_ROOT/test/test_full_load.php"
    fi

    # the one-time import of the users and their data of 0.0.2 for the release 0.0.3 (README.md), also on prod; without
    # files in its folder (paths::UPGRADE_IMPORT_V002) it imports nothing
    runAndCountErrors runPhp "$WWW_ROOT/bin/import_v0.0.2.php"

    # the last step that changes the pod, because the start pages and the short urls e.g. /pv of the repository link
    # the ids of the developer pod; the program update writes them again (see bin/pinned_pages.php)
    "$WWW_ROOT/script/server_admin.sh" update-pinned-pages

    sleep 3
}

# install the systemd service and timer that run the backend jobs (cache refresh sweep and
# database cleanup) once per minute; run after testZukunft so the first job hits a stable database
installBackendJobScheduler() {
    echo -e "\n${GREEN}Installing the backend job scheduler ...${NC}"

    # the scheduler needs a booted systemd; fail clearly instead of silently skipping
    # (e.g. inside a container that has systemctl but no running systemd)
    if ! command -v systemctl > /dev/null 2>&1 || [ ! -d /run/systemd/system ]; then
        echo -e "\n${RED}systemd is not available (e.g. inside a container); cannot install the zukunft-jobs timer${NC}"
        exit 1
    fi

    WEB_USER="${WEB_USER:-www-data}"
    UNIT_SRC="$WWW_ROOT/deploy/systemd"
    UNIT_DST="/etc/systemd/system"

    # copy the units, substituting the web root and the web user of this pod so a non-default
    # WWW_ROOT / WEB_USER still matches; overwriting an existing unit keeps the step idempotent
    sed -e "s#/var/www/html#${WWW_ROOT%/}#g" \
        -e "s#^User=www-data#User=${WEB_USER}#" \
        -e "s#^Group=www-data#Group=${WEB_USER}#" \
        "$UNIT_SRC/zukunft-jobs.service" > "$UNIT_DST/zukunft-jobs.service"
    cp "$UNIT_SRC/zukunft-jobs.timer" "$UNIT_DST/zukunft-jobs.timer"

    # load the new units and enable and start the timer; both commands are safe to repeat
    systemctl daemon-reload
    systemctl enable --now zukunft-jobs.timer

    echo -e "${GREEN}zukunft-jobs.timer enabled; check with 'systemctl status zukunft-jobs.timer' and 'journalctl -u zukunft-jobs'${NC}"

    sleep 3
}

# the last step, like the end of the ansible role: the check of the installed pod without a change of its database,
# so that the result of the install names e.g. a view with another id than the pinned one, and then the check of its
# pages by http GET without a form, after the check of the database, because a page call may write e.g. the page cache
testInstallation() {
    echo -e "\n${GREEN}Check the installed zukunft.com ...${NC}"

    # in docker like the reset of the database; installZukunftInDocker has changed to the web root for docker compose
    if [[ "$OS" == "docker" ]]; then
        runAndCountErrors docker compose exec -u www-data app php test/test_installation.php
        # inside the container the pod answers on localhost and not on the port of the host of THIS_URL
        local docker_url="http://localhost/"
        runAndCountErrors docker compose exec -u www-data app php bin/pod_check.php "$docker_url"
    else
        runAndCountErrors runPhp "$WWW_ROOT/test/test_installation.php"
        # the url of the pod of the .env (readVar), so that also e.g. the https and the dns of the pod are checked
        runAndCountErrors runPhp "$WWW_ROOT/bin/pod_check.php" "$THIS_URL"
    fi
}

installZukunftInDocker() {
    echo -e "\n${GREEN}Installing zukunft.com in docker ...${NC}"

    # switch later to something like git://git.zukunft.com/zukunft.git
    # keep .git out of the web root, see downloadZukunft above
    git clone -b "$BRANCH" --separate-git-dir="$ZUKUNFT_GIT_DIR" https://github.com/zukunft/zukunft.com "$WWW_ROOT/"

    cd "$WWW_ROOT" || exit

    # before the start, because docker would else create a folder for the mount of the missing .env
    local env_file="$CURRENT_DIR/zukunft.com/.env"
    if [ ! -f "$env_file" ]; then
        echo -e "${RED}$env_file is missing, so the container cannot read its settings${NC}"
        exit 1
    fi
    # read-only mounted for the php of the container, which runs as its www-data with the group id 33
    install -m 0640 -o root -g 33 "$env_file" .env

    echo -e "\n${GREEN}Building docker images ...${NC}"

    # without the job runner, which starts after the setup of the database like the timer of installBackendJobScheduler
    docker compose up -d --build --scale jobs=0

    # like downloadZukunft, in the container, because the php of the container runs as its www-data
    docker compose exec app install -d -o www-data -g www-data -m 0750 cache
    docker compose exec app install -m 0640 -o www-data -g www-data /dev/null error.log

    echo -e "\n${GREEN}Resetting database ...${NC}"

    runAndCountErrors docker compose exec -u www-data app php test/reset_db.php

    # like loadZukunft: the full load runs the tests again, so never on prod, and the pinned pages as the last change
    if [[ "$ENV" != "prod" ]]; then
        runAndCountErrors docker compose exec -u www-data app php test/test_full_load.php
    fi
    docker compose exec app bash script/server_admin.sh update-pinned-pages

    # the backend jobs, because the container has no systemd for the timer of installBackendJobScheduler
    docker compose up -d jobs
}

# the ansible of Debian with the collections in the versions that the role needs (deploy/ansible/requirements.yml)
# and php for the hash of the server admin password of set_env.sh
installAnsible() {
    echo -e "\n${GREEN}Installing ansible ...${NC}"

    apt-get update
    apt-get install -y ansible php-cli
    ansible-galaxy collection install -r deploy/ansible/requirements.yml
}

# the ansible role installs the pod with the values of the .env: on this server without a host parameter, else from
# this server by ssh on the given host; the passwords go only to the vault, never to the inventory
runAnsible() {
    echo -e "\n${GREEN}Installing zukunft.com with ansible ...${NC}"

    source script/set_env.sh
    if ! checkAnsibleEnv .env; then
        exit 1
    fi
    local playbook
    playbook=$(ansiblePlaybook .env)
    writeAnsibleInventory "$ANSIBLE_INVENTORY" "$playbook" "$TARGET_HOST"
    writeAnsibleVars .env "$ANSIBLE_VARS"
    writeVault .env "$ANSIBLE_VAULT"
    runAndCountErrors ansible-playbook -i "$ANSIBLE_INVENTORY" -e "@$ANSIBLE_VARS" -e "@$ANSIBLE_VAULT" \
        "$ANSIBLE_DIR/$playbook.yml"
}

# ------------------------------------------
# END Utilities
# ------------------------------------------

main "$@"; exit
