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
    initEnvironment
    readVar

    checkEnv
    checkOs
    checkDb

    if [[ "$OS" == "debian" ]]; then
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
    echo "and it will recreated the zukunft database if it exists"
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

# run a php script of the program e.g. test.php and add the errors that its summary names e.g. "3 test errors",
# because the scripts end with the exit code 0 also after an error; the output is still shown while the script runs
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
    # [[:space:]] also for the \r of the terminal of docker compose exec
    reported=$(awk '/^[0-9]+ (test|internal) errors[[:space:]]*$/ {sum += $1} END {print sum + 0}' "$php_log")
    ERRORS=$((ERRORS + reported))
    rm -f "$php_log"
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
            *) echo "Updating with default environment";;
        esac
        shift
    done
}

initEnvironment() {
    # TODO Prio 2 modify to environment base on the given parameters e.g. -docker
    echo -e "\n${GREEN}Create environment...${NC}"
    if [ ! -f .env ]; then
        if [ -f .env.example ]; then
            cp .env.example .env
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
    # create the user only on the first install, because a second install keeps it, so creating it again would fail;
    # else the password of the .env, so that the pod can log in also if it has changed, like the ansible role does
    local user_query="SELECT 1 FROM pg_roles WHERE rolname = '$PGSQL_USERNAME'"
    local user_found
    user_found=$(sudo -u postgres psql -d postgres -U postgres -tAc "$user_query")
    if [[ "$user_found" != "1" ]]; then
        sudo -u postgres psql -d postgres -U postgres -c "CREATE USER $PGSQL_USERNAME WITH PASSWORD '$PGSQL_PASSWORD';"
    else
        sudo -u postgres psql -d postgres -U postgres -c "ALTER USER $PGSQL_USERNAME WITH PASSWORD '$PGSQL_PASSWORD';"
    fi
    # drop any old database with the same name; if exists, because a new server has none, which is no error
    sudo -u postgres psql -d postgres -U postgres -c "DROP DATABASE IF EXISTS $PGSQL_DATABASE"
    # create the database
    sudo -u postgres psql -d postgres -U postgres -c "CREATE DATABASE $PGSQL_DATABASE WITH OWNER $PGSQL_USERNAME ENCODING 'UTF8';"
    # TODO Prio 2 if the database existed change the owner of the tables or drop all tables

    echo -e "Installed postgres: \n$(psql --version)"

    sleep 3
}

# TODO Prio 3 add a nginx based installation
installAndConfigureApache() {
    echo -e "\n${GREEN}Installing Apache...${NC}"

    # Install Apache
    apt-get install -y apache2

    systemctl enable apache2
    systemctl start apache2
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
    cp "$CURRENT_DIR/zukunft.com/.env" "${WWW_ROOT%/}/../.env"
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

    # create the zukunft.com database tables
    # TODO Prio 1 remove or deactivate the reset_db.php script in prod after successful install
    runAndCountErrors php "$WWW_ROOT/test/reset_db.php"

    # the initial users now exist in the database with a bcrypt-hashed password, so the cleartext
    # login passwords in the deployed .env are no longer needed; blank them so that reading the .env
    # cannot recover a working login. the db connection passwords are kept - the app needs them.
    # ZUKUNFT_ALLOW_SETUP is blanked too so that http/setup.php refuses after the initial setup
    sed -i -E 's/^(ADMIN_PW|CO_ADMIN_PW|USER_PW|CO_USER_PW|ZUKUNFT_ALLOW_SETUP)=.*/\1=/' "${WWW_ROOT%/}/../.env"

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
    SUDOERS_FILE="/etc/sudoers.d/zukunft-server-admin"

    # the admin page starts these scripts, so both need the execute bit
    chmod +x "$ADMIN_SCRIPT" "$UPDATE_SCRIPT"

    # the admin page runs the update as root, but the web root belongs to another user,
    # so without this git would reject the repo with "detected dubious ownership"
    # --system (/etc/gitconfig) not --global, because sudo may keep the caller HOME
    git config --system --add safe.directory "$WWW_ROOT"

    # allow the web server user to run exactly the three admin page actions as root without a
    # password; the sub-commands are pinned so that code-exec as the web user cannot pass other
    # arguments (e.g. maintenance-on with a crafted page) to escalate further (defense in depth)
    cat > "$SUDOERS_FILE" <<EOF
# created by zukunft.com install.sh
# lets the server admin page update the program, upgrade the database and write the pinned pages;
# the maintenance page switching happens inside the first two pinned commands
$WEB_USER ALL=(root) NOPASSWD: $ADMIN_SCRIPT update-program, $ADMIN_SCRIPT upgrade-database, $ADMIN_SCRIPT update-pinned-pages
EOF
    chmod 0440 "$SUDOERS_FILE"

    # a broken drop-in would block sudo for everyone, so never keep one
    if visudo -cf "$SUDOERS_FILE"; then
        echo -e "${GREEN}$WEB_USER may now run $ADMIN_SCRIPT as root${NC}"
    else
        rm -f "$SUDOERS_FILE"
        showError "\ninvalid sudo rule removed again: $SUDOERS_FILE"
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

    # test the zukunft.com; the errors of its summary are not counted, because the first run on a new pod has errors,
    # but an exit code other than 0 is, by the ERR trap
    php "$WWW_ROOT/test/test.php"

    # TODO Prio 2 remove the test again the zukunft.com by fixing the errors in the first run
    runAndCountErrors php "$WWW_ROOT/test/test.php"

    # TODO Prio 1 if ENV is prod, remove the test script to avoid database reset by mistake
    # TODO Prio 2 if ENV is release add und use a script to clone the database from prod

    sleep 3
}

# the same steps as the end of the ansible role (deploy/ansible/roles/zukunft/tasks/main.yml)
loadZukunft() {
    echo -e "\n${GREEN}Load the full initial setup data of zukunft.com ...${NC}"

    # the full load runs the tests without the database read and write tests again and imports
    # the sample data e.g. the base data of the start page, so like the ansible role never on prod
    if [[ "$ENV" != "prod" ]]; then
        runAndCountErrors php "$WWW_ROOT/test/test_full_load.php"
    fi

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
        runAndCountErrors docker compose exec app php test/test_installation.php
        # inside the container the pod answers on localhost and not on the port of the host of THIS_URL
        local docker_url="http://localhost/"
        runAndCountErrors docker compose exec app php bin/pod_check.php "$docker_url"
    else
        runAndCountErrors php "$WWW_ROOT/test/test_installation.php"
        # the url of the pod of the .env (readVar), so that also e.g. the https and the dns of the pod are checked
        runAndCountErrors php "$WWW_ROOT/bin/pod_check.php" "$THIS_URL"
    fi
}

installZukunftInDocker() {
    echo -e "\n${GREEN}Installing zukunft.com in docker ...${NC}"

    # switch later to something like git://git.zukunft.com/zukunft.git
    # keep .git out of the web root, see downloadZukunft above
    git clone -b "$BRANCH" --separate-git-dir="$ZUKUNFT_GIT_DIR" https://github.com/zukunft/zukunft.com "$WWW_ROOT/"

    cd "$WWW_ROOT" || exit

    echo -e "\n${GREEN}Building docker images ...${NC}"

    docker compose up -d --build

    echo -e "\n${GREEN}Resetting database ...${NC}"

    runAndCountErrors docker compose exec app php test/reset_db.php

}

# ------------------------------------------
# END Utilities
# ------------------------------------------

main "$@"; exit
