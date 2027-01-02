#!/bin/bash

# ------------------------------------------
# zukunft.com pod install script
# for direct installation on a debian system
# needs no other file, because it downloads the program itself
# ------------------------------------------

# Color variables
RED="\033[0;31m"
GREEN="\033[0;32m"
NC="\033[0m"

# the errors of the install, which its last message names, so that an error in the long output is not missed
ERRORS=0
# set by the last step, so that the last message tells a finished install from a stopped one
FINISHED=false
# the failed commands and steps, which the last message repeats
FAILURES=""
# the complete output, only readable for root; the terminal shows only the steps, their progress, the questions and the
# errors
LOG_FILE="/var/log/zukunft/install.log"
# the seconds between two updates of the progress and the process that shows it
PROGRESS_SECONDS=10
PROGRESS_PID=""
# the file descriptor of the terminal for the questions, 3 as soon as the output goes to the log (startLog)
TERMINAL=2
# the lines of the log up to the last message on the terminal
SHOWN_LINES=0
# the last counted failed command and the depth of its function, so that it is counted only once
FAILED_COMMAND=""
FAILED_DEPTH=0
# the login of the owner of the tables (docs/install.md), the same file as in server_admin.sh and in the ansible role
DB_SETUP_ENV="/etc/zukunft/db_setup.env"
# the source of the index.html that the apache package of debian adds to the web root
APACHE_DEFAULT_PAGE="/usr/share/apache2/default-site/index.html"
# the exit code of the last script of runAndCountErrors
LAST_EXIT_CODE=0
# the program and the values of .env.example that are needed before the download
REPO_URL="https://github.com/zukunft/zukunft.com"
DEFAULT_WWW_ROOT="/var/www/html"
DEFAULT_GIT_DIR="/var/lib/zukunft.git"
DEFAULT_DATABASE="zukunft"
# only set by the parameters, the .env and the answers, because a variable of the server would skip a question
OS=""
ANSIBLE=""
TARGET_HOST=""
ENV=""
DB=""
# "upgrade" if the admin selects it for an installed pod
ACTION="installation"
# the .env of an earlier install, empty for a new pod, and its environment
BASE_ENV=""
INSTALLED_ENV=""
# the copy of the .env during the uninstall of a reinstall
ENV_COPY=""
# the .env of this install and its folder that only root can read
ENV_FILE=""
ENV_DIR=""
# the login of the web tests, which blankLogins removes from the .env (withAdminLogin); never exported, shown or logged
TEST_ADMIN_PW=""
# the copy of the json files of 0.0.2 for the web user
IMPORT_DIR=""
# the answers and the created passwords for the last message (set_env.sh)
SELECTED_SETTINGS=""
# the mail settings that still have the placeholder of .env.example
OPEN_MAILS=""
# what script/uninstall.sh may remove; the ansible role writes the same files (tasks/remember_*.yml)
STATE_DIR="/var/lib/zukunft"
PACKAGES_FILE="$STATE_DIR/installed_packages"
POD_FILE="$STATE_DIR/installed_pod"
# the packages of the server before the first change
PACKAGES_BEFORE=""


# ------------------------------------------
##  START Main
# ------------------------------------------
main() {
    rootCheck
    addSbinPath

    # Set current directory
    CURRENT_DIR=$(pwd)

    displayIntro
    # from the confirm of the intro on, because the CTRL+C of the intro keeps the database and is no error
    countErrors
    parseArguments "$@"
    findExistingEnv
    askExistingPod
    if [[ "$ACTION" == "upgrade" ]]; then
        upgradePod
        FINISHED=true
        return
    fi
    askSettings

    checkEnv
    checkOs
    checkDb
    removeExistingPod
    checkWwwRoot

    if [[ "$ANSIBLE" == true ]]; then
        downloadProgram
        installAnsible
        initEnvironment
        runAnsible
    elif [[ "$OS" == "debian" ]]; then
        checkRunningDatabase
        downloadProgram
        # directly after the download, because its rules protect the files of the web root
        installAndConfigureApache
        initEnvironment
        updateDebian
        installAndConfigurePostgresql
        installAndConfigurePhp
        prepareWwwRoot
        installZukunft
        configureServerAdmin
        testZukunft
        testDatabase
        loadZukunft
        installBackendJobScheduler
        testInstallation
    else
        if [[ "$OS" == "docker" ]]; then
            downloadProgram
            initEnvironment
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

# the sbin folders of root in the path, because e.g. su without "-" on Debian keeps the path of the user, in which
# runuser, a2disconf and apache2ctl are not found, so that the database was not removed; the same function as in
# uninstall.sh
addSbinPath() {
    local folder
    for folder in /usr/local/sbin /usr/sbin /sbin; do
        if [[ ":$PATH:" != *":$folder:"* ]]; then
            PATH="$PATH:$folder"
        fi
    done
}

displayIntro() {
    if [[ -t 1 ]]; then
        clear > "$(tty)"
    fi

    # Initial prompt
    echo -e "${GREEN}ZUKUNFT INSTALLER${NC}"
    printf "\n"
    echo "This script will install a debian based LAPP / LAMP stack and a zukunft.com pod"
    printf "\n"
    echo "If a pod is installed already, it asks whether to upgrade or to reinstall it"
    printf "\n\n"
    read -rp "Press enter to continue or CTRL+C to exit"
}

# count each failed command, also within the functions (errtrace), and name the result as the last message
countErrors() {
    set -o errtrace
    trap countFailedCommand ERR
    trap showResult EXIT
}

# from now on the output goes to the log; called before the first change, so after the questions of the settings
startLog() {
    install -d -m 0755 "$(dirname "$LOG_FILE")"
    # the mode also for the log of an earlier install, which is continued
    if [[ ! -e "$LOG_FILE" ]]; then
        if ! install -m 0600 /dev/null "$LOG_FILE"; then
            stopInstall "the log $LOG_FILE cannot be written"
        fi
    elif ! chmod 0600 "$LOG_FILE"; then
        stopInstall "the log $LOG_FILE cannot be written"
    fi
    echo -e "\nThe complete output is in $LOG_FILE, to follow it use in another terminal: sudo tail -f $LOG_FILE"
    exec 3>&1 >> "$LOG_FILE" 2>&1
    TERMINAL=3
    echo -e "\ninstall.sh started at $(date)"
    SHOWN_LINES=$(wc -l < "$LOG_FILE")
    startProgress
}

# from now on the progress on the terminal, until the next message or question
startProgress() {
    if [[ "$TERMINAL" == 3 ]]; then
        # else bash may write "wait_for: No record of process" to the log if the progress is stopped directly after its start
        { showProgress & } 2> /dev/null
        PROGRESS_PID=$!
    fi
}

stopProgress() {
    if [[ -n "$PROGRESS_PID" ]]; then
        kill "$PROGRESS_PID" 2> /dev/null || true
        # so that no late update is behind the next message
        wait "$PROGRESS_PID" 2> /dev/null || true
        PROGRESS_PID=""
        printf '\r\033[K' >&3
    fi
}

# the last lines of the output: of the log or, while the ansible role runs a test, of the log on the pod that the name of
# its task has, because ansible writes the output of a script only at its end
outputEnd() {
    local test_log on_pod=()
    test_log=$(tail -n "+$((SHOWN_LINES + 1))" "$LOG_FILE" | grep '^TASK \[' | tail -n 1 \
        | grep -o "$(dirname "$LOG_FILE")/[a-z_]*\.log")
    if [[ -n "$TARGET_HOST" ]]; then
        on_pod=(ssh -n -o BatchMode=yes -o ConnectTimeout=5 "$TARGET_HOST")
    fi
    if [[ -z "$test_log" ]] || ! "${on_pod[@]}" tail -n 5 "$test_log" 2> /dev/null; then
        tail -n 5 "$LOG_FILE"
    fi
}

# the time since the last message and the last line of the output, which each update overwrites
showProgress() {
    local start=$SECONDS took line
    # not longer than install.sh; the sleep without the terminal, because it ends later than a stop
    while command sleep "$PROGRESS_SECONDS" 3>&- && kill -0 $$ 2> /dev/null; do
        took=$((SECONDS - start))
        # the \r e.g. of the progress of apt as a line and without the colors
        line=$(outputEnd 3>&- | tr '\r' '\n' | sed 's/\x1b\[[0-9;?]*[A-Za-z]//g' | tr -d '\000-\011\013-\037' \
            | grep . | tail -n 1)
        # ?7l cuts the line at the width of the terminal, because only one line can be overwritten
        printf '\r\033[K\033[?7l%d:%02d %s\033[?7h' $((took / 60)) $((took % 60)) "${line:0:200}" >&3
    done
}

# $1 a step or a message that the admin should see, written to the terminal and to the log
show() {
    echo -e "$1"
    if [[ "$TERMINAL" == 3 ]]; then
        stopProgress
        echo -e "$1" >&3
        SHOWN_LINES=$(wc -l < "$LOG_FILE")
        startProgress
    fi
}

# $@ a command that asks the admin; never in the log, because it may show a setting of the .env
onTerminal() {
    if [[ "$TERMINAL" == 3 ]]; then
        local exit_code=0
        stopProgress
        "$@" >&3 2>&3 || exit_code=$?
        startProgress
        return "$exit_code"
    else
        "$@"
    fi
}

# the last lines of the log since the last step on the terminal, because they name the reason of an error
showLogEnd() {
    if [[ "$TERMINAL" == 3 ]]; then
        stopProgress
        tail -n "+$((SHOWN_LINES + 1))" "$LOG_FILE" | tail -n 10 >&3
    fi
}

# the last line since the last step on the terminal that names an error, or else the last line, with its number in the
# log, so that the last message has the reason of an error
errorReason() {
    if [[ "$TERMINAL" == 3 ]]; then
        awk -v shown="$SHOWN_LINES" '{sub(/^ +/, "")}
            NR > shown && NF {last = "line " NR ": " $0}
            NR > shown && tolower($0) ~ /^["[]*(error|fatal|failed)|error:|^e: / {error = "line " NR ": " $0}
            END {print substr(error ? error : last, 1, 500)}' "$LOG_FILE" | tr -d '\r' | sed 's/\\/\\\\/g'
    fi
}

# a failed command is counted once: if it is the last command of a step, bash reports the same command again for the
# call of the step one level higher, which is not counted again
countFailedCommand() {
    local depth=${#FUNCNAME[@]}
    # within $( ) the count would be lost; the command with the $( ) fails too and is counted
    if [[ "$BASH_SUBSHELL" -gt 0 ]]; then
        return 0
    fi
    if [[ "$BASH_COMMAND" != "$FAILED_COMMAND" ]] || [[ "$depth" -ge "$FAILED_DEPTH" ]]; then
        showLogEnd
        local place="${BASH_SOURCE[1]##*/} line ${BASH_LINENO[0]}"
        if [[ "$BASH_COMMAND" == *'"$@"'* ]]; then
            # e.g. of runPhp
            place+=" called in line ${BASH_LINENO[1]}"
        fi
        # the command as in the script, so with the name of a password variable and never its value
        showError "$place: ${BASH_COMMAND//\\/\\\\}" 1 "$(errorReason)"
    fi
    FAILED_COMMAND=$BASH_COMMAND
    FAILED_DEPTH=$depth
}

# $1 a red message after which the install goes on, so the result counts and repeats it, $2 the number of errors if more
# than one, $3 the reason for the result (errorReason)
showError() {
    show "${RED}$1${NC}"
    FAILURES+="- ${1#\\n}\n${3:+  $3\n}"
    ERRORS=$((ERRORS + ${2:-1}))
}

# $1 a red message for an error without which the next steps cannot work, $2 the reason for the result (errorReason);
# showResult counts the stop
stopInstall() {
    show "${RED}$1${NC}"
    FAILURES+="- ${1#\\n}\n${2:+  $2\n}"
    exit 1
}

# run a php script of the program e.g. test.php or the ansible playbook and add the errors that its summary names e.g.
# "3 test errors", because the scripts end with the exit code 0 also after an error; the terminal shows the first errors
runAndCountErrors() {
    local php_log
    php_log=$(mktemp)
    "$@" | tee "$php_log"
    # the exit code of the script and not of tee, e.g. 1 if the full load cannot open the database
    LAST_EXIT_CODE=${PIPESTATUS[0]}
    local reported reason
    reason=$(errorReason)
    if [[ "$LAST_EXIT_CODE" -ne 0 ]]; then
        showLogEnd
        showError "exit code $LAST_EXIT_CODE of $*" 1 "$reason"
    fi
    # [[:space:]] also for the \r of the terminal of docker compose exec; the result of the ansible role e.g.
    # "zukunft.com installation finished with 3 error(s)" has the errors of the php scripts that the role has run;
    # empty without a summary
    reported=$(awk '/^[0-9]+ (test|internal) errors[[:space:]]*$/ {sum += $1}
        /installation finished with [0-9]+ error/ {sum += $(NF - 1)} END {print sum}' "$php_log")
    # like the role; the other commands e.g. the import of 0.0.2 have only an exit code
    if [[ -z "$reported" && "$LAST_EXIT_CODE" -eq 0 && "$*" =~ (test/[a-z_]+|_check)\.php ]]; then
        showLogEnd
        showError "no summary of the errors in the output of $*" 1 "$reason"
    elif [[ "$reported" -gt 0 ]]; then
        if [[ "$TERMINAL" == 3 ]]; then
            stopProgress
            # with the quote of the list of the ansible role
            grep -m 10 '^[ "]*ERROR' "$php_log" >&3 || true
        fi
        showError "$reported error(s) in the output of $*" "$reported" "$reason"
    fi
    rm -f "$php_log"
}

# a php script of the program as the web user, because it writes e.g. the cache of the web user, in which root would
# follow a link of the web user (like run_php of server_admin.sh)
runPhp() {
    runuser -u "$WEB_USER" -- php "$@"
}

# $@ a command that runs the tests, whose process alone gets the password of the admin for the login of the web tests;
# by its environment, because a parameter is visible in ps
withAdminLogin() {
    ADMIN_PW="$TEST_ADMIN_PW" "$@"
}

# $@ a command that runs tests, during which the pod must not sleep, because after a sleep php has removed the session
# of the web tests (like zukunft_keep_awake of the ansible role); the lock is held in the background, because the
# command is a function, until the process of this shell ends, e.g. the subshell of the pipe of runAndCountErrors or
# the install; without the login manager of systemd, e.g. in a container, the command runs anyway and says so
keepAwake() {
    local shell_pid=$BASHPID
    if systemd-inhibit --list > /dev/null 2>&1; then
        systemd-inhibit --what=sleep:idle --who=zukunft.com --why="the tests of the install" \
            tail --pid="$shell_pid" -f /dev/null > /dev/null 2>&1 &
    else
        echo "the pod may sleep during $*, because systemd-inhibit cannot be used" >&2
    fi
    # the last command, so that the ERR trap names the failed command of the test and counts it once
    "$@"
}

# the selected settings with the created passwords in clear text, because the .env has only the hash of the server admin
# password and, after the setup of the database, none of the other logins; also after a stop, because the logins may exist
showSettings() {
    if [[ "$FINISHED" != true && -z "$SELECTED_SETTINGS" ]]; then
        # with the 0, because return would else end with the exit code of the stop, which counts as a second error
        return 0
    fi
    echo -e "\n${GREEN}The settings of this install:${NC}"
    echo "how to install: ${INSTALL_TYPE}${TARGET_HOST:+ on $TARGET_HOST}"
    echo "database: $DB"
    echo "environment: $ENV with the branch $BRANCH"
    if [[ -n "$BASE_ENV" ]]; then
        echo "all other settings and passwords: as in the existing $BASE_ENV"
    fi
    printf '%s' "$SELECTED_SETTINGS"
    if [[ -n "$SELECTED_SETTINGS" ]]; then
        echo "Save the created passwords now, because they are shown only here."
    fi
    if [[ -n "$OPEN_MAILS" ]]; then
        echo "Still to set in the .env, because mails with the placeholder address get lost: $OPEN_MAILS"
    fi
    if [[ "$FINISHED" != true ]]; then
        echo "The install has stopped, so a login works only if the database has been set up before."
    fi
}

# the last message of the install, also after a stop, so that the admin knows whether to look for an error above
showResult() {
    # the process of showProgress inherits the trap and runs it if it is stopped directly after its start
    if [[ "$BASHPID" != "$$" ]]; then
        return 0
    fi
    stopProgress
    if [[ -n "$ENV_DIR" ]]; then
        rm -rf "$ENV_DIR"
    fi
    if [[ -n "$IMPORT_DIR" ]]; then
        rm -rf "$IMPORT_DIR"
    fi
    # e.g. after a CTRL+C during the uninstall or an apt-get install
    restoreEnv
    rememberPackages
    local result
    if [[ "$FINISHED" != true ]]; then
        # e.g. the exit without PHP 8.4 or a CTRL+C
        ERRORS=$((ERRORS + 1))
        result="${RED}zukunft.com $ACTION stopped with $ERRORS error(s)${NC}"
    elif [[ "$ERRORS" -eq 0 ]]; then
        result="${GREEN}zukunft.com $ACTION finished successfully${NC}"
    else
        result="${RED}zukunft.com $ACTION finished with $ERRORS error(s)${NC}"
    fi
    if [[ "$TERMINAL" == 3 ]]; then
        echo -e "\n$result"
        # the log ends here, because the settings have the created passwords in clear text
        exec >&3 2>&3
        TERMINAL=2
        result+="\nThe complete output is in $LOG_FILE"
    fi
    showSettings
    if [[ -n "$FAILURES" ]]; then
        echo -e "\n${RED}The errors of this install:${NC}\n${FAILURES%\\n}"
    fi
    echo -e "\n$result"
}

# Parse arguments
parseArguments() {
    while [[ "$#" -gt 0 ]]; do
        case $1 in
            --os=*) OS="${1#*=}" ;;
            --os)
                if [[ "$#" -lt 2 ]]; then
                    stopInstall "missing value for --os"
                fi
                OS="$2"
                shift
                ;;
            # the install by the ansible role (deploy/ansible) on this server or e.g. with --host=pod.example.org by ssh
            ansible) ANSIBLE=true ;;
            --host=*) TARGET_HOST="${1#*=}" ;;
            *) echo "Updating with default environment";;
        esac
        shift
    done
}

# $1 the .env that is about to be replaced, $2 the start of the path of the copy, $3 the new .env; keeps a copy that only
# root can read, because the .env has the only password of the database
keepEnv() {
    local copy
    if [[ -f "$1" ]] && ! cmp -s "$1" "$3"; then
        copy="$2.$(date +%Y-%m-%d_%H%M%S)"
        if ! install -m 0600 "$1" "$copy"; then
            stopInstall "$1 cannot be copied to $copy, so it is not replaced"
        fi
        show "copy of the replaced $1: $copy"
    fi
}

# $@ the parameters of apt-get; in english on each server, without the repeated list of the packages that are no longer
# required and, like the apt module of ansible, without a question of a package, which the log would hide; so a changed
# config file is kept
aptGet() {
    if ! LC_ALL=C.UTF-8 DEBIAN_FRONTEND=noninteractive apt-get -o APT::Get::HideAutoRemove=1 \
        -o Dpkg::Options::=--force-confdef -o Dpkg::Options::=--force-confold "$@"; then
        showLogEnd
        showError "install.sh line ${BASH_LINENO[0]}: apt-get $*" 1 "$(errorReason)"
    fi
}

# the names of all installed packages, but not of a removed one with a config file; the same function as in uninstall.sh
installedPackages() {
    dpkg-query -W -f '${db:Status-Abbrev} ${Package}\n' | awk '/^.[^nc]/ {print $2}' | LC_ALL=C sort -u
}

# add the packages that are new since the first change to the list of the uninstall
rememberPackages() {
    if [[ -n "$PACKAGES_BEFORE" ]]; then
        mkdir -p "$STATE_DIR"
        LC_ALL=C comm -13 <(echo "$PACKAGES_BEFORE") <(installedPackages) >> "$PACKAGES_FILE"
        LC_ALL=C sort -u -o "$PACKAGES_FILE" "$PACKAGES_FILE"
    fi
}

# $@ the settings for the uninstall e.g. WWW_ROOT=/var/www/html; the last line of a key is used; never a password
rememberPod() {
    mkdir -p "$STATE_DIR"
    printf '%s\n' "$@" >> "$POD_FILE"
}

# $1 the .env, $2 a key e.g. THIS_URL; the same functions as in set_env.sh, because an existing .env is read before the
# download
envValue() {
    sed -n "s/^$2=\([^#]*\).*/\1/p" "$1" | tail -n 1
}
envHasKey() {
    grep -q "^$2=" "$1"
}

# the first .env found is the base of the install: the one of the installed pod, the one above the web root, the one in it
# or the one of a checkout beside install.sh; with a host only the one of the checkout, because the pod of this server has
# other passwords
findExistingEnv() {
    local www_root="$DEFAULT_WWW_ROOT" env_file checkout_env="$CURRENT_DIR/zukunft.com/.env"
    if [ -f "$checkout_env" ] && envHasKey "$checkout_env" WWW_ROOT; then
        read -r www_root <<< "$(envValue "$checkout_env" WWW_ROOT)"
    fi
    local env_files=("$checkout_env")
    if [[ -z "$TARGET_HOST" ]]; then
        # dirname and not /.., because the web root may be missing
        env_files=("$(dirname "$www_root")/.env" "${www_root%/}/.env" "$checkout_env")
        if [[ -f "$POD_FILE" ]]; then
            # first, because e.g. a pod in docker may have the .env of an earlier install above its web root
            env_files=("$(envValue "$POD_FILE" ENV_FILE)" "${env_files[@]}")
        fi
    fi
    for env_file in "${env_files[@]}"; do
        if [[ -f "$env_file" ]]; then
            BASE_ENV="$env_file"
            echo -e "\n${GREEN}Use the settings of $BASE_ENV${NC}"
            return
        fi
    done
}

# $1 the question, $2 the default, which an empty answer selects, then all choices, of which the first is the default if
# $2 is none of them; asks until the answer is one of them and writes it e.g. MySQL also for mysql; the question goes to
# the terminal, because the caller reads the output
askChoice() {
    local question="$1" default answer="" choices
    default=$(printf '%s\n' "${@:3}" | grep -ixF -- "$2" || echo "$3")
    shift 2
    choices=$(printf ', %s' "$@")
    while [[ -z "$answer" ]]; do
        printf '%s (%s) [%s]: ' "$question" "${choices:2}" "$default" >&"$TERMINAL"
        read -r answer || answer=""
        answer=$(printf '%s\n' "$@" | grep -ixF -- "${answer:-$default}" || true)
    done
    echo "$answer"
}

# the type of the installed pod; a pod without the list of the uninstall has only the OS of its .env (readVar)
installedType() {
    local type=""
    if [[ -f "$POD_FILE" ]]; then
        type=$(envValue "$POD_FILE" INSTALL_TYPE)
    fi
    if [[ -z "$type" && "$OS" == "docker" ]]; then
        type="docker"
    fi
    echo "${type:-direct}"
}

# true if the web root has the program and not e.g. another page of the admin
hasProgram() {
    [[ -f "${WWW_ROOT%/}/script/server_admin.sh" ]]
}

# true if the git folder is the one of cloneZukunft
hasGitDir() {
    grep -qsF "$REPO_URL" "${ZUKUNFT_GIT_DIR%/}/config"
}

# also true for the git folder alone, but never if the web root has other files
isInstalled() {
    if hasProgram; then
        return 0
    fi
    [[ -z "$(wwwRootFiles)" ]] && hasGitDir
}

# true if uninstall.sh can remove the pod with its database, because it has the list of the install
hasUninstall() {
    [[ -f "$POD_FILE" && -f "${WWW_ROOT%/}/script/uninstall.sh" ]]
}

# what to do with an installed pod; not after an uninstall, because there is nothing to upgrade or to remove
askExistingPod() {
    local answer data="the database of the pod"
    if [[ -n "$TARGET_HOST" ]]; then
        return 0
    fi
    WWW_ROOT=""
    ZUKUNFT_GIT_DIR=""
    if [[ -n "$BASE_ENV" ]]; then
        read -r WWW_ROOT <<< "$(envValue "$BASE_ENV" WWW_ROOT)"
        read -r ZUKUNFT_GIT_DIR <<< "$(envValue "$BASE_ENV" ZUKUNFT_GIT_DIR)"
    fi
    WWW_ROOT="${WWW_ROOT:-$DEFAULT_WWW_ROOT}"
    ZUKUNFT_GIT_DIR="${ZUKUNFT_GIT_DIR:-$DEFAULT_GIT_DIR}"
    if ! isInstalled; then
        return 0
    fi
    if ! hasUninstall; then
        data="the docker containers of the pod with their data.
A postgres database on this server is only replaced by a dev install with postgres, but not by docker"
    fi
    if [[ -n "$BASE_ENV" ]] && hasProgram; then
        echo "zukunft.com is installed in $WWW_ROOT. The upgrade keeps all data."
        echo "The reinstall removes all files in $WWW_ROOT and $data."
        answer=$(askChoice "upgrade or uninstall and reinstall zukunft.com" upgrade upgrade reinstall)
        if [[ "$answer" == "upgrade" ]]; then
            ACTION="upgrade"
        fi
    else
        echo "Found an old installation of zukunft.com that cannot be upgraded, e.g. because its install has stopped."
        echo "The reinstall removes all files in $WWW_ROOT, the folder $ZUKUNFT_GIT_DIR and $data."
        answer=$(askChoice "remove the old installation and reinstall zukunft.com" no yes no)
        if [[ "$answer" == "no" ]]; then
            stopInstall "The old installation is not removed, so nothing is changed."
        fi
    fi
}

# the update of the server admin page; in docker by the steps of docs/install.md, because the container has no git
upgradePod() {
    readVar "$BASE_ENV"
    WWW_ROOT="${WWW_ROOT:-$DEFAULT_WWW_ROOT}"
    INSTALL_TYPE=$(installedType)
    startLog
    show "\n${GREEN}Upgrading zukunft.com ...${NC}"
    cd "$WWW_ROOT" || exit
    if [[ "$INSTALL_TYPE" == "docker" ]]; then
        OS="docker"
        runAndCountErrors script/update.sh --branch="$BRANCH"
        stopAfterFailedUpgrade
        # without the job runner until the database has the tables of the new program
        docker compose up -d --build --scale jobs=0
        docker compose exec db timeout 60 sh -c 'until pg_isready -q -h localhost; do sleep 1; done'
        runAndCountErrors docker compose exec app bash script/server_admin.sh upgrade-database
        stopAfterFailedUpgrade
        docker compose up -d jobs
    else
        runAndCountErrors script/server_admin.sh update-program
        stopAfterFailedUpgrade
    fi
    # without testDatabase, because it expects the rows of the setup and not the data of the users
    testInstallation
}

stopAfterFailedUpgrade() {
    if [[ "$LAST_EXIT_CODE" -ne 0 ]]; then
        stopInstall "\nthe pod is not upgraded, see the message above; a pod whose install has stopped needs a reinstall"
    fi
}

# the uninstall for the reinstall, after the questions and before the first change; uninstall.sh saves the database
# before it removes the data
removeExistingPod() {
    local database="" is_dev=false answer
    if [[ -n "$TARGET_HOST" ]]; then
        # the ansible role recreates the database for dev
        if [[ "$ENV" == "dev" && -n "$BASE_ENV" && "$INSTALLED_ENV" != "dev" ]]; then
            stopInstall "$BASE_ENV is not of a dev pod, so dev may remove the data of $TARGET_HOST; for a new pod move it to another folder"
        fi
        return 0
    fi
    if [[ -f "$POD_FILE" ]]; then
        database=$(envValue "$POD_FILE" DATABASE)
    fi
    # without a .env the environment of the old pod is not known
    if [[ "$ENV" == "dev" && ( -z "$BASE_ENV" || "$INSTALLED_ENV" == "dev" ) ]]; then
        is_dev=true
    fi
    if ! isInstalled; then
        # e.g. the answer dev would else recreate the kept database of a prod pod
        if [[ -n "$database" && "$is_dev" != true ]]; then
            stopInstall "the database $database of the earlier pod is kept, remove it with uninstall.sh --with-data (docs/install.md)"
        fi
        return 0
    fi
    if [[ "$CURRENT_DIR/" == "${WWW_ROOT%/}/"* ]]; then
        stopInstall "$WWW_ROOT is removed by the reinstall, so start install.sh in another folder"
    fi
    if ! hasUninstall && [[ "$is_dev" != true ]]; then
        # stops, because only a dev pod is removed without the list of its install
        checkWwwRoot
    fi
    copyEnv
    if hasUninstall; then
        runUninstall "$database"
        if [[ "$is_dev" == true ]] && isInstalled; then
            echo "uninstall.sh has kept the program in $WWW_ROOT, because it is not from the listed install, e.g. an own checkout."
            answer=$(askChoice "remove all files in $WWW_ROOT and the folder $ZUKUNFT_GIT_DIR" no yes no)
            if [[ "$answer" == "no" ]]; then
                restoreEnv
                stopInstall "$WWW_ROOT is kept, so zukunft.com is not reinstalled"
            fi
        fi
    fi
    if [[ "$is_dev" == true ]] && isInstalled; then
        removeOldProgram
    fi
    restoreEnv
}

# because the uninstall removes the .env
copyEnv() {
    if [[ -z "$BASE_ENV" ]]; then
        return 0
    fi
    if ! ENV_COPY=$(mktemp "$(dirname "$WWW_ROOT")/.env.XXXXXX") || ! cat "$BASE_ENV" > "$ENV_COPY"; then
        rm -f "$ENV_COPY"
        stopInstall "$BASE_ENV cannot be copied, so nothing is changed"
    fi
}

# $1 the name of the database, empty if the install has stopped before; gives the answer to the question of
# uninstall.sh, also the name of the database, because the admin has confirmed the reinstall already and the new pod
# uses the same database; by stdin, because an uninstall.sh of an older pod knows no parameter for it
runUninstall() {
    local parameters=() answer="yes"
    local stopped="uninstall.sh has stopped with the error above, so the pod is not reinstalled"
    if [[ -n "$1" ]]; then
        parameters=(--with-data)
        answer="$1"
    fi
    if ! bash "${WWW_ROOT%/}/script/uninstall.sh" "${parameters[@]}" <<< "$answer"; then
        restoreEnv
        stopInstall "$stopped; start install.sh again after the cause is fixed"
    fi
}

# the program of a dev pod without the list of its install; a database outside of docker is only recreated by the install
removeOldProgram() {
    local containers=""
    if [[ "$WWW_ROOT" != /*/* || "$ZUKUNFT_GIT_DIR" != /*/* ]]; then
        stopInstall "WWW_ROOT \"$WWW_ROOT\" or ZUKUNFT_GIT_DIR \"$ZUKUNFT_GIT_DIR\" is no folder that can be removed"
    fi
    if [[ -e "$ZUKUNFT_GIT_DIR" ]] && ! hasGitDir; then
        # stops, because the folder is not from zukunft.com
        checkWwwRoot
    fi
    # compose needs any password; -v, because a new password does not fit to the old database
    if [[ -f "${WWW_ROOT%/}/docker-compose.yaml" ]] && docker compose version > /dev/null 2>&1; then
        if ! containers=$(cd "$WWW_ROOT" && PGSQL_PASSWORD=unused docker compose ps -aq); then
            stopInstall "docker cannot list the containers of the old installation, so its files are kept; is docker running?"
        fi
    fi
    if [[ -n "$containers" ]] && ! (cd "$WWW_ROOT" && PGSQL_PASSWORD=unused docker compose down -v); then
        stopInstall "the containers of the old installation cannot be removed, so its files are kept"
    fi
    if [[ -e /etc/systemd/system/zukunft-jobs.timer ]]; then
        systemctl disable --now zukunft-jobs.timer
    fi
    if ! rm -rf "$WWW_ROOT" "$ZUKUNFT_GIT_DIR"; then
        stopInstall "$WWW_ROOT or $ZUKUNFT_GIT_DIR cannot be removed"
    fi
    echo "Removed the old installation in $WWW_ROOT and $ZUKUNFT_GIT_DIR"
}

# the copy of a removed .env to the place where the next install looks for it, also if this one stops
restoreEnv() {
    local kept_env
    if [[ ! -f "$ENV_COPY" ]]; then
        return 0
    fi
    if [[ -f "$BASE_ENV" ]]; then
        rm -f "$ENV_COPY"
    else
        kept_env="$(dirname "$WWW_ROOT")/.env"
        keepEnv "$kept_env" "$kept_env" "$ENV_COPY"
        mv -f "$ENV_COPY" "$kept_env"
        BASE_ENV="$kept_env"
        echo "Kept for the reinstall: $BASE_ENV"
    fi
}

# always asks for the type of the install, the database and the environment, with the values of an existing .env as
# default; the type only if it is no parameter; before the download, because the environment selects the branch
askSettings() {
    local os="$OS" default_type=""
    if [[ -n "$BASE_ENV" ]]; then
        readVar "$BASE_ENV"
        default_type=$(installedType)
        INSTALLED_ENV="$ENV"
    fi
    # only ansible can install on another host
    if [[ "$ANSIBLE" == true || -n "$TARGET_HOST" ]]; then
        INSTALL_TYPE="ansible"
    elif [[ "$os" == "docker" ]]; then
        INSTALL_TYPE="docker"
    elif [[ "$os" == "debian" ]]; then
        INSTALL_TYPE="direct"
    elif [[ -z "$os" ]]; then
        INSTALL_TYPE=$(askChoice "how to install" "$default_type" direct docker ansible)
    fi
    case "$INSTALL_TYPE" in
        docker) OS="docker" ;;
        ansible) ANSIBLE=true; OS="debian" ;;
        direct) OS="debian" ;;
        # for the message of checkOs
        *) OS="$os" ;;
    esac
    # only the ansible role can install another database
    if [[ "$INSTALL_TYPE" == "ansible" ]]; then
        DB=$(askChoice "database" "$DB" postgres MySQL)
    else
        DB="postgres"
        echo "database postgres, MySQL only with ansible"
    fi
    ENV=$(askChoice "environment" "$INSTALLED_ENV" dev test prod)
    case "$ENV" in
        dev) BRANCH="develop" ;;
        test) BRANCH="release" ;;
        prod) BRANCH="master" ;;
    esac
    WWW_ROOT="${WWW_ROOT:-$DEFAULT_WWW_ROOT}"
    ZUKUNFT_GIT_DIR="${ZUKUNFT_GIT_DIR:-$DEFAULT_GIT_DIR}"
    PGSQL_DATABASE="${PGSQL_DATABASE:-$DEFAULT_DATABASE}"
}

# the web root is the only checkout; only ansible has one beside install.sh, because the role clones the program itself to
# the web root of its host
downloadProgram() {
    echo -e "\nEach run of the tests and, except on prod, the load of the data can take several hours."
    startLog
    PACKAGES_BEFORE=$(installedPackages)
    aptGet update
    aptGet install -y git
    rememberPackages
    if [[ "$ANSIBLE" != true ]]; then
        local deployed_env
        deployed_env="$(dirname "$WWW_ROOT")/.env"
        if [[ "$INSTALL_TYPE" == "docker" ]]; then
            deployed_env="${WWW_ROOT%/}/.env"
        fi
        rememberPod "INSTALL_TYPE=$INSTALL_TYPE" "WWW_ROOT=$WWW_ROOT" "ZUKUNFT_GIT_DIR=$ZUKUNFT_GIT_DIR" \
            "ENV_FILE=$deployed_env"
        cloneZukunft
        cd "$WWW_ROOT" || exit
    else
        cloneCheckout
        cd "$CURRENT_DIR/zukunft.com" || exit
    fi
    source script/set_env.sh
    # e.g. an older branch
    if ! declare -F completeEnv > /dev/null; then
        stopInstall "this install.sh does not fit to the branch $BRANCH, use script/install.sh of this branch"
    fi
}

# the checkout for ansible; the one of an earlier install on this server has an old role, so it is moved and never deleted,
# because its .env may have the only password of another host
cloneCheckout() {
    local checkout="$CURRENT_DIR/zukunft.com" moved=""
    if [[ -d "$checkout" && -n "$BASE_ENV" && -z "$TARGET_HOST" ]]; then
        moved="$checkout.$(date +%Y-%m-%d_%H%M%S)"
        if ! mv -T "$checkout" "$moved"; then
            stopInstall "$checkout of an earlier install cannot be moved to $moved"
        fi
        BASE_ENV="${BASE_ENV/#"$checkout/"/"$moved/"}"
        show "the checkout of an earlier install is moved to $moved"
    fi
    if [[ ! -d "$checkout" ]] && ! LC_ALL=C.UTF-8 git clone -b "$BRANCH" "$REPO_URL" "$checkout"; then
        showLogEnd
        if [[ -n "$moved" ]]; then
            # so that the next install finds its .env
            mv -T "$moved" "$checkout"
        fi
        stopInstall "\nbranch $BRANCH of zukunft.com cannot be cloned, see the message of git above" "$(errorReason)"
    fi
}

# the .env of this install with the settings and the created passwords
initEnvironment() {
    show "\n${GREEN}Create environment...${NC}"
    # for the hash of the server admin password
    if ! command -v php > /dev/null; then
        aptGet install -y php-cli
        rememberPackages
    fi
    if [[ "$ANSIBLE" == true ]]; then
        # kept, because for another host it has the only password of the database
        ENV_FILE="$(pwd)/.env"
    else
        # never in the web root and never the deployed one, which is replaced only by prepareWwwRoot
        ENV_DIR=$(mktemp -d)
        ENV_FILE="$ENV_DIR/.env"
    fi
    local source_env="${BASE_ENV:-.env.example}" asked_env=""
    if [[ "$source_env" != "$ENV_FILE" ]]; then
        keepEnv "$ENV_FILE" "$CURRENT_DIR/.env" "$source_env"
    fi
    if ! onTerminal createEnv "$source_env" "$ENV_FILE" "$OS" "$DB" "$ENV" "$BRANCH"; then
        stopInstall "\nthe .env cannot be created from $source_env"
    fi
    # the other settings of another host are not asked again
    if [[ -z "$BASE_ENV" || -z "$TARGET_HOST" ]]; then
        asked_env=".env.example"
    fi
    # adds the missing keys of an older .env, asks e.g. for the url of the pod with the existing value as default and
    # creates the passwords
    if ! onTerminal completeEnv "$ENV_FILE" .env.example "$asked_env"; then
        stopInstall "\nthe .env is not complete, see the message above"
    fi
    readVar "$ENV_FILE"
    OPEN_MAILS=$(sed -n 's/^\([A-Z_]*MAIL\)=.*@your-server-name\.tld.*/\1/p' "$ENV_FILE" | paste -sd ' ')
    sleep 3
}

# $1 the .env
readVar() {
    # by envValue and not by source, because bash would run a comment directly behind a value as a command
    local key
    for key in OS ENV BRANCH DB WWW_ROOT ZUKUNFT_GIT_DIR WEB_USER THIS_URL PGSQL_DATABASE PGSQL_USERNAME \
        PGSQL_PASSWORD PGSQL_CACHE_PASSWORD PGSQL_READ_PASSWORD PGSQL_POD_ADMIN_PASSWORD; do
        if envHasKey "$1" "$key"; then
            # read removes the spaces around the value e.g. before a comment
            read -r "$key" <<< "$(envValue "$1" "$key")"
        fi
    done
    # the group of the deployed .env, which the web user must read
    WEB_USER="${WEB_USER:-www-data}"
}

checkEnv() {
    # reject unexpected environments
    if [[ "$ENV" == "prod" ]]; then
        echo -e "\n${GREEN}production install of zukunft.com on${NC}"
        if [[ "$BRANCH" != "master" ]]; then
            stopInstall "branch $BRANCH not expected for a production instance"
        fi
    else
        if [[ "$ENV" == "test" ]]; then
            echo -e "\n${GREEN}user acceptance test install of zukunft.com on${NC}"
            if [[ "$BRANCH" != "release" ]]; then
               stopInstall "branch $BRANCH not expected for a test instance"
            fi
        else
            if [[ "$ENV" == "dev" ]]; then
                echo -e "\n${GREEN}development install of zukunft.com on${NC}"
                if [[ "$BRANCH" != "develop" ]]; then
                    stopInstall "branch $BRANCH not expected for a development instance"
                fi
            else
                stopInstall "\nenvironment $ENV not yet supported by zukunft.com"
            fi
        fi
    fi
}

checkOs() {
    # reject unexpected operating systems
    if [[ "$OS" == "debian" ]]; then
        echo -e "${GREEN}debian using${NC}"
    else
        if [[ "$OS" == "docker" ]]; then
            echo -e "${GREEN}docker using${NC}"
        else
            stopInstall "\ninstall for $OS not yet possible."
        fi
    fi
}

checkDb() {
    # reject unexpected operating systems
    if [[ "$DB" == "postgres" ]]; then
        echo -e "${GREEN}postgres database${NC}"
    else
        # the same spelling as env.php expects; only the ansible role installs it
        if [[ "$DB" == "MySQL" && "$ANSIBLE" == true ]]; then
            echo -e "${GREEN}mysql database${NC}"
        else
            stopInstall "\ndatabase $DB not yet possible, MySQL only with \"install.sh ansible\"."
        fi
    fi
}

# the names of the files in the web root without the default page of apache, which cloneZukunft removes
wwwRootFiles() {
    local files=""
    if [[ -d "$WWW_ROOT" ]]; then
        files=$(ls -A "$WWW_ROOT")
    fi
    if [[ "$files" == "index.html" ]] && cmp -s "${WWW_ROOT%/}/index.html" "$APACHE_DEFAULT_PAGE"; then
        files=""
    fi
    echo "$files"
}

# git clones only into an empty folder, so stop before the first change e.g. of the database
checkWwwRoot() {
    # the web root of another host cannot be read from here
    if [[ -n "$TARGET_HOST" ]]; then
        return 0
    fi
    if [[ "$WWW_ROOT" != /* ]]; then
        stopInstall "WWW_ROOT \"$WWW_ROOT\" of the .env is not a path from the root folder e.g. /var/www/html"
    fi
    if [[ -n "$(wwwRootFiles)" || -e "$ZUKUNFT_GIT_DIR" ]]; then
        echo "To update an existing pod use $WWW_ROOT/script/server_admin.sh update-program;"
        echo "for a new pod remove the files in $WWW_ROOT and the folder $ZUKUNFT_GIT_DIR by hand if they are not needed any more."
        stopInstall "$WWW_ROOT is not empty or $ZUKUNFT_GIT_DIR exists, so nothing is changed."
    fi
}

# TODO Prio 3 add other linux distributions such as Fedora
updateDebian() {
    show "\n${GREEN}Updating debian...${NC}"

    # Update Debian; two commands, because bash counts no failed command before &&
    aptGet update
    local plan upgrades
    # not by aptGet, because its error would not be counted within $( )
    if ! plan=$(LC_ALL=C.UTF-8 apt-get -s upgrade); then
        showLogEnd
        showError "apt-get -s upgrade cannot list the upgrades, so the installed packages of debian are not upgraded" \
            1 "$(errorReason)"
        return
    fi
    upgrades=$(awk '/^Inst / {sum++} END {print sum + 0}' <<< "$plan")
    stopProgress
    # asked here, because the log would hide the question of apt-get
    if [[ "$upgrades" -gt 0 && "$(askChoice "upgrade $upgrades installed packages of debian" yes yes no)" == "yes" ]]; then
        startProgress
        aptGet upgrade -y
    fi
}

# $1 the postgres user, its password by stdin; creates the user only on the first install, because a second install keeps
# it, so creating it again would fail; else sets the password, so that the pod can log in also if it has changed, like
# the ansible role does
setPostgresUser() {
    local password quote="'"
    if [[ ! "$1" =~ ^[a-z_][a-z0-9_]*$ ]]; then
        stopInstall "invalid postgres role name: $1"
    fi
    read -r password
    # sql reads a doubled quote as one
    password="${password//$quote/$quote$quote}"
    local user_query="SELECT 1 FROM pg_roles WHERE rolname = '$1'"
    local user_found
    user_found=$(sudo -u postgres psql -d postgres -U postgres -tAc "$user_query")
    # the password by stdin, because the parameters of a command are visible for every user in ps; ON_ERROR_STOP for
    # the exit code 1 on an error like -c; terse, because psql would else repeat the line with the password in the log
    if [[ "$user_found" != "1" ]]; then
        sudo -u postgres psql -d postgres -U postgres -v ON_ERROR_STOP=1 -v VERBOSITY=terse \
            <<< "CREATE USER $1 WITH PASSWORD '$password';"
    else
        sudo -u postgres psql -d postgres -U postgres -v ON_ERROR_STOP=1 -v VERBOSITY=terse \
            <<< "ALTER USER $1 WITH PASSWORD '$password';"
    fi
}

# $1 the postgres user that owns the tables; its login with a new password in a file that only root can read
writeDbSetupEnv() {
    install -d -m 0755 "$(dirname "$DB_SETUP_ENV")"
    install -m 0600 /dev/null "$DB_SETUP_ENV"
    printf 'PGSQL_SETUP_USERNAME=%s\nPGSQL_SETUP_PASSWORD=%s\n' "$1" "$(openssl rand -hex 32)" > "$DB_SETUP_ENV"
}

# an existing database may have user data, so only dev recreates it; else stop before any change of the database server,
# also if the question fails
checkDatabase() {
    if [[ "$ENV" != "dev" ]]; then
        local db_query="SELECT count(*) FROM pg_database WHERE datname = '$PGSQL_DATABASE'"
        local db_count
        db_count=$(sudo -u postgres psql -d postgres -U postgres -tAc "$db_query")
        if [[ "$db_count" != "0" ]]; then
            show "Only with ENV=dev the database is recreated; remove it by hand if it is really not needed any more."
            stopInstall "The database $PGSQL_DATABASE exists or cannot be checked, so the database server is not changed."
        fi
    fi
}

# already before the download, so that the web root stays empty for the next try; installAndConfigurePostgresql checks
# also a database server that is not yet installed or started
checkRunningDatabase() {
    if systemctl is-active --quiet postgresql; then
        checkDatabase
    fi
}

installAndConfigurePostgresql() {
    show "\n${GREEN}Installing postgres ...${NC}"

    # Install postgres
    # TODO Prio 2 check if postgres is already installed and if yes request the user and password once to create a zukunft user and a db
    aptGet install -y postgresql postgresql-contrib
    rememberPackages

    # Initialize database
    # TODO Prio 1 if no password is given just create on and write it to the .env secrets
    # TODO Prio 1 use the generated or give db password in the php code
    # TODO Prio 2 add postgres admin username and password if postgres is ready running and the standard user name is changed
    # TODO Prio 1 secure the standard postgres user name after install

    checkDatabase

    rememberPod "DB=postgres" "DATABASE=$PGSQL_DATABASE" "DB_USER=$PGSQL_USERNAME"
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
    if [[ ! "$PGSQL_DATABASE" =~ ^[a-z_][a-z0-9_]*$ ]]; then
        stopInstall "invalid postgres database name: $PGSQL_DATABASE"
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
    show "\n${GREEN}Installing Apache...${NC}"

    # Install Apache
    aptGet install -y apache2
    rememberPackages

    # the rules of the ansible role, because with the AllowOverride None of Debian apache ignores the .htaccess files
    # e.g. the 404 of /cache/ and /server_admin/; the template is in the web root, the current folder since downloadProgram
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
    show "\n${GREEN}Installing PHP ...${NC}"

    # the php packages of the ansible role (zukunft_packages); php-mysql also for postgres, because the unit tests of
    # the check of the installed pod use the classes of mysqli, but no mariadb
    aptGet install -y libapache2-mod-php php-cli php-pgsql php-mysql php-yaml php-curl php-xml php-mbstring php-zip
    rememberPackages

    PHP_VERSION=$(php -r 'echo PHP_VERSION;' | cut -d. -f1,2)
    if [[ "$PHP_VERSION" != "8.4" ]]; then
        stopInstall "PHP 8.4 is required, found $PHP_VERSION"
    fi
    echo -e "Installed PHP: \n$(php --version)"
    sleep 3
}

cloneZukunft() {
    show "\n${GREEN}Download selected zukunft.com branch ...${NC}"

    # the page of the apache package, because git clones only into an empty folder
    if cmp -s "${WWW_ROOT%/}/index.html" "$APACHE_DEFAULT_PAGE"; then
        rm "${WWW_ROOT%/}/index.html"
    fi

    # switch later to something like git://git.zukunft.com/zukunft.git
    # keep the git repository (objects + full history) OUT of the web root: with
    # --separate-git-dir the working tree stays at $WWW_ROOT but .git becomes a
    # one-line file pointing at $ZUKUNFT_GIT_DIR, so /.git/* cannot be downloaded
    # while "git -C $WWW_ROOT pull|checkout" (used by the update-program flow)
    # still works
    if ! LC_ALL=C.UTF-8 git clone -b "$BRANCH" --separate-git-dir="$ZUKUNFT_GIT_DIR" "$REPO_URL" "$WWW_ROOT/"; then
        showLogEnd
        stopInstall "\nbranch $BRANCH of zukunft.com cannot be cloned to $WWW_ROOT, see the message of git above" \
            "$(errorReason)"
    fi
}

# before the login passwords of the .env are blanked and before the steps that need the database
stopAfterFailedReset() {
    if [[ "$LAST_EXIT_CODE" -ne 0 ]]; then
        stopInstall "\nthe database $PGSQL_DATABASE has not been set up, see the message of reset_db.php above"
    fi
}

# $1 the .env of a pod whose initial users exist in the database with a bcrypt-hashed password, so the cleartext login
# passwords are no longer needed; blank them so that reading the .env cannot recover a working login. the db connection
# passwords are kept - the app needs them - and the passwords of the database admin, which a later setup of the database
# e.g. with DB_SETUP=true needs.
# ZUKUNFT_ALLOW_SETUP is blanked too so that http/setup.php refuses after the initial setup and DB_SETUP is switched off,
# because the setup of the web user cannot do it: only root writes the folder of the .env
blankLogins() {
    TEST_ADMIN_PW=$(envValue "$1" ADMIN_PW)
    local blanked
    blanked=$(sed -E -e 's/^(ADMIN_PW|CO_ADMIN_PW|USER_PW|CO_USER_PW|ZUKUNFT_ALLOW_SETUP)=.*/\1=/' \
        -e 's/^DB_SETUP=.*/DB_SETUP=false/' "$1")
    # into the same file and not by sed -i, because docker has mounted the file and would else keep the old one
    if [[ -z "$blanked" ]] || ! printf '%s\n' "$blanked" > "$1"; then
        showError "the login passwords cannot be removed from $1, so remove them by hand"
    fi
}

# the .env above the web root and the files that the web user may write
prepareWwwRoot() {
    keepEnv "${WWW_ROOT%/}/../.env" "${WWW_ROOT%/}/../.env" "$ENV_FILE"
    # copy the .env with the secrets to one level above the web root, not into it, so it can never
    # be served even if the web server ever ignores the .htaccess rules; env.php reads it from there
    # (see env.php). being outside the git working tree it also survives the git-based program update
    # readable for the web user, but not for the other users of the server
    install -m 0640 -o root -g "$WEB_USER" "$ENV_FILE" "${WWW_ROOT%/}/../.env"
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
        local env_target="${WWW_ROOT%/}/../.env"
        local env_tmp
        env_tmp=$(mktemp "${env_target}.XXXXXX")
        grep -v '^POD_SECRET=' "$env_target" > "$env_tmp" || true
        printf '\nPOD_SECRET=%s\n' "$(php -r 'echo bin2hex(random_bytes(32));')" >> "$env_tmp"
        install -m 0640 -o root -g "$WEB_USER" "$env_tmp" "$env_target"
        rm -f "$env_tmp"
    fi

}

installZukunft() {
    show "\n${GREEN}Installing zukunft.com ...${NC}"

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
    stopAfterFailedReset

    blankLogins "${WWW_ROOT%/}/../.env"

    # TODO Prio 1 fix the errors on the first run that are caused e.g. by the missing db rows

    sleep 3
}

# $1 a file of the server admin page, $2 what the web user may do with it e.g. "edit the IP whitelist in"
giveToWebUser() {
    if chown "$WEB_USER":"$WEB_USER" "$1" && chmod 0644 "$1"; then
        echo -e "${GREEN}$WEB_USER may now $2 $1${NC}"
    else
        showError "$WEB_USER cannot $2 $1"
    fi
}

configureServerAdmin() {
    show "\n${GREEN}Configuring the server admin page ...${NC}"

    WEB_USER="${WEB_USER:-www-data}"
    ADMIN_SCRIPT="$WWW_ROOT/script/server_admin.sh"
    UPDATE_SCRIPT="$WWW_ROOT/script/update.sh"

    # the admin page starts these scripts, so both need the execute bit
    chmod +x "$ADMIN_SCRIPT" "$UPDATE_SCRIPT"

    # the admin page runs the update as root, but the web root belongs to another user,
    # so without this git would reject the repo with "detected dubious ownership"
    # --system (/etc/gitconfig) not --global, because sudo may keep the caller HOME
    if ! git config --system --get-all safe.directory | grep -qxF "$WWW_ROOT"; then
        git config --system --add safe.directory "$WWW_ROOT"
    fi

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
    giveToWebUser "$STATE_FILE" "toggle the whitelist state in"

    # the admin page also edits the IP whitelist (server_admin/ip_whitelist.txt) via a text field; it
    # is only a DDoS pre-filter, not a hard security boundary (see server_admin/README.md), so hand the
    # file to the web user too. seeded from the sample (localhost + the suggested admin IPs) only if
    # missing, and inactive by default (state.json), so a fresh install locks nobody out.
    IP_WL_FILE="$WWW_ROOT/server_admin/ip_whitelist.txt"
    if [ ! -f "$IP_WL_FILE" ]; then
        cp "$WWW_ROOT/server_admin/ip_whitelist.txt.example" "$IP_WL_FILE"
    fi
    giveToWebUser "$IP_WL_FILE" "edit the IP whitelist in"

    sleep 3
}

testZukunft() {
    show "\n${GREEN}Test zukunft.com ...${NC}"

    # only the processes of this install get the id, with which a test or prod pod allows the tests that write test rows
    # once (test_app::claim_initial_tests); removed after the full load
    INITIAL_TESTS_ID=$(openssl rand -hex 16)
    export INITIAL_TESTS_ID

    if [[ "$ENV" == "dev" ]]; then
        # test the zukunft.com; the errors of its summary are not counted, because the first run on a new pod has
        # errors, but an exit code other than 0 is, by the ERR trap
        # TODO Prio 2 remove the first run by fixing its errors
        withAdminLogin keepAwake runPhp "$WWW_ROOT/test/test.php"
    fi
    runAndCountErrors withAdminLogin keepAwake runPhp "$WWW_ROOT/test/test.php"

    # TODO Prio 2 if ENV is release add und use a script to clone the database from prod

    sleep 3
}

# the check of the installed pod without a change of its database, so that the result of the install names e.g. a view
# with another id than the pinned one; before the full load, the import of 0.0.2 and the start of the scheduler, because
# it expects the rows of the setup and a job that is not yet executed
testDatabase() {
    show "\n${GREEN}Check the database of zukunft.com ...${NC}"

    # in docker like the reset of the database; downloadProgram has changed to the web root for docker compose
    if [[ "$OS" == "docker" ]]; then
        runAndCountErrors docker compose exec -u www-data app php test/test_installation.php
    else
        runAndCountErrors keepAwake runPhp "$WWW_ROOT/test/test_installation.php"
    fi
}

# the folder with the files of 0.0.2 (docs/install.md): zukunft_0_0_2_data in the folder in which install.sh is started,
# or without it the start folder itself
dataFolderV002() {
    if [[ -d "$CURRENT_DIR/zukunft_0_0_2_data" ]]; then
        echo "$CURRENT_DIR/zukunft_0_0_2_data"
    else
        echo "$CURRENT_DIR"
    fi
}

# the same steps as the end of the ansible role (deploy/ansible/roles/zukunft/tasks/main.yml)
loadZukunft() {
    show "\n${GREEN}Load the full initial setup data of zukunft.com ...${NC}"

    # the full load runs the tests without the database read and write tests again and imports
    # the sample data e.g. the base data of the start page, so like the ansible role never on prod
    if [[ "$ENV" != "prod" ]]; then
        runAndCountErrors withAdminLogin keepAwake runPhp "$WWW_ROOT/test/test_full_load.php"
    fi
    unset INITIAL_TESTS_ID

    # the one-time import of the users and their data of 0.0.2 for the release 0.0.3 (docs/install.md), also on prod and
    # additional to the sample of the full load; the web user cannot read the folder of the files, so it gets a copy
    # of the json files until the end of the install and the hashes by stdin; without json files there the folder
    # paths::UPGRADE_IMPORT_V002 is used
    local data_dir
    data_dir=$(dataFolderV002)
    local import_dir="/var/lib/zukunft/import_v0.0.2" user_hash="$data_dir/zukunft_v0.0.2_user_hash.csv"
    if compgen -G "$data_dir/zukunft_v0.0.2_*.json" > /dev/null; then
        show "import the users and the data of 0.0.2 from $data_dir"
        IMPORT_DIR=$(mktemp -d)
        import_dir="$IMPORT_DIR"
        if ! install -d -m 0750 -o root -g "$WEB_USER" "$import_dir" \
            || ! install -m 0640 -o root -g "$WEB_USER" "$data_dir"/zukunft_v0.0.2_*.json "$import_dir/"; then
            stopInstall "the json files of 0.0.2 cannot be copied from $data_dir, so they are not imported"
        fi
    fi
    if [[ ! -f "$user_hash" ]]; then
        user_hash="/dev/null"
    fi
    runAndCountErrors runPhp "$WWW_ROOT/bin/import_v0.0.2.php" "--user-hash=php://stdin" "$import_dir" < "$user_hash"

    # the last step that changes the pod, because the start pages and the short urls e.g. /pv of the repository link
    # the ids of the developer pod; the program update writes them again (see bin/pinned_pages.php)
    "$WWW_ROOT/script/server_admin.sh" update-pinned-pages

    sleep 3
}

# install the systemd service and timer that run the backend jobs (cache refresh sweep and
# database cleanup) once per minute; run after testZukunft so the first job hits a stable database
installBackendJobScheduler() {
    show "\n${GREEN}Installing the backend job scheduler ...${NC}"

    # the scheduler needs a booted systemd; fail clearly instead of silently skipping
    # (e.g. inside a container that has systemctl but no running systemd)
    if ! command -v systemctl > /dev/null 2>&1 || [ ! -d /run/systemd/system ]; then
        stopInstall "\nsystemd is not available (e.g. inside a container); cannot install the zukunft-jobs timer"
    fi

    WEB_USER="${WEB_USER:-www-data}"
    UNIT_SRC="$WWW_ROOT/deploy/systemd"
    UNIT_DST="/etc/systemd/system"

    # sed would else leave an empty unit
    if [[ ! -f "$UNIT_SRC/zukunft-jobs.service" ]]; then
        showError "$UNIT_SRC/zukunft-jobs.service is missing, so the backend jobs do not run"
        return
    fi

    # copy the units, substituting the web root and the web user of this pod so a non-default
    # WWW_ROOT / WEB_USER still matches; overwriting an existing unit keeps the step idempotent
    sed -e "s#/var/www/html#${WWW_ROOT%/}#g" \
        -e "s#^User=www-data#User=${WEB_USER}#" \
        -e "s#^Group=www-data#Group=${WEB_USER}#" \
        "$UNIT_SRC/zukunft-jobs.service" > "$UNIT_DST/zukunft-jobs.service"
    cp "$UNIT_SRC/zukunft-jobs.timer" "$UNIT_DST/zukunft-jobs.timer"

    # load the new units and enable and start the timer; both commands are safe to repeat
    systemctl daemon-reload
    if systemctl enable --now zukunft-jobs.timer; then
        echo -e "${GREEN}zukunft-jobs.timer enabled; check with 'systemctl status zukunft-jobs.timer' and 'journalctl -u zukunft-jobs'${NC}"
    else
        showError "zukunft-jobs.timer cannot be enabled, so the backend jobs do not run"
    fi

    sleep 3
}

# the last step, like the end of the ansible role: the check of the pages of the pod by http GET without a form, after
# the check of the database (testDatabase), because a page call may write e.g. the page cache; at the end a job that the
# timer or the docker service jobs must execute, so the scheduler is started before
testInstallation() {
    show "\n${GREEN}Check the installed zukunft.com ...${NC}"

    if [[ "$OS" == "docker" ]]; then
        # inside the container the pod answers on localhost and not on the port of the host of THIS_URL
        local docker_url="http://localhost/"
        runAndCountErrors docker compose exec -u www-data app php bin/pod_check.php "$docker_url"
        runAndCountErrors docker compose exec -u www-data app php bin/job_check.php
    else
        # the url of the pod of the .env (readVar), so that also e.g. the https and the dns of the pod are checked
        runAndCountErrors runPhp "$WWW_ROOT/bin/pod_check.php" "$THIS_URL"
        runAndCountErrors runPhp "$WWW_ROOT/bin/job_check.php"
    fi
}

installZukunftInDocker() {
    show "\n${GREEN}Installing zukunft.com in docker ...${NC}"

    # before the start, because docker would else create a folder for the mount of the missing .env
    local env_file="$ENV_FILE"
    if [ ! -f "$env_file" ]; then
        stopInstall "$env_file is missing, so the container cannot read its settings"
    fi
    # read-only mounted for the php of the container, which runs as its www-data with the group id 33
    install -m 0640 -o root -g 33 "$env_file" .env

    show "\n${GREEN}Building docker images ...${NC}"

    rememberPod "DB=postgres" "DATABASE=$PGSQL_DATABASE" "DB_USER=$PGSQL_USERNAME"
    # without the job runner, which starts after the setup of the database like the timer of installBackendJobScheduler
    docker compose up -d --build --scale jobs=0

    # like prepareWwwRoot, in the container, because the php of the container runs as its www-data
    docker compose exec app install -d -o www-data -g www-data -m 0750 cache
    docker compose exec app install -m 0640 -o www-data -g www-data /dev/null error.log

    show "\n${GREEN}Resetting database ...${NC}"

    # the first start of postgres takes some seconds; by localhost, because its setup answers only on the socket
    docker compose exec db timeout 60 sh -c 'until pg_isready -q -h localhost; do sleep 1; done'
    runAndCountErrors docker compose exec -u www-data app php test/reset_db.php
    stopAfterFailedReset
    blankLogins .env

    testDatabase

    # like loadZukunft: the full load runs the tests again, so never on prod, and the pinned pages as the last change;
    # with the id of the install like testZukunft
    if [[ "$ENV" != "prod" ]]; then
        # the password without its value, because docker takes it from its own environment
        runAndCountErrors withAdminLogin docker compose exec -e INITIAL_TESTS_ID="$(openssl rand -hex 16)" -e ADMIN_PW -u www-data app php test/test_full_load.php
    fi
    docker compose exec app bash script/server_admin.sh update-pinned-pages

    # the backend jobs, because the container has no systemd for the timer of installBackendJobScheduler
    docker compose up -d jobs
}

# the ansible of Debian with the collections in the versions that the role needs and php for the hash of the server admin
# password of set_env.sh
installAnsible() {
    show "\n${GREEN}Installing ansible ...${NC}"

    aptGet install -y ansible php-cli
    rememberPackages
    installCollections
}

# the collections that the installed ansible does not have; repeated, because the galaxy server may be down for a moment,
# and without them stopped before the playbook, because the role would else run with untested versions
installCollections() {
    local try=1 reason
    until ansible-galaxy collection install -r deploy/ansible/requirements.yml; do
        reason=$(errorReason)
        if [[ "$try" -eq 3 ]]; then
            stopInstall "the ansible collections cannot be loaded: $reason"
        fi
        show "try $try of 3 to load the ansible collections failed: $reason"
        sleep $((try * 30))
        try=$((try + 1))
    done
}

# the ansible role installs the pod with the values of the .env: on this server without a host parameter, else from
# this server by ssh on the given host; the passwords go only to the vault, never to the inventory
runAnsible() {
    show "\n${GREEN}Installing zukunft.com with ansible ...${NC}"

    if ! onTerminal checkAnsibleEnv .env; then
        exit 1
    fi
    local playbook
    playbook=$(ansiblePlaybook .env)
    writeAnsibleInventory "$ANSIBLE_INVENTORY" "$playbook" "$TARGET_HOST"
    writeAnsibleVars .env "$ANSIBLE_VARS"
    writeVault .env "$ANSIBLE_VAULT"
    # the time of each task; not in ansible.cfg, because ansible reads only the one of the start folder
    export ANSIBLE_CALLBACKS_ENABLED=ansible.posix.profile_tasks
    # the folder of 0.0.2 as json, because the path may have a blank
    runAndCountErrors ansible-playbook -i "$ANSIBLE_INVENTORY" -e "@$ANSIBLE_VARS" -e "@$ANSIBLE_VAULT" \
        -e "{\"zukunft_v002_dir\": \"$(dataFolderV002)\"}" "$ANSIBLE_DIR/$playbook.yml"
    # like the role in the .env of the pod; after an error both files keep the logins for the next try
    if [[ "$LAST_EXIT_CODE" -eq 0 ]]; then
        blankLogins .env
        writeVault .env "$ANSIBLE_VAULT"
    fi
}

# ------------------------------------------
# END Utilities
# ------------------------------------------

main "$@"; exit
