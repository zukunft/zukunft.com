#!/bin/bash

# set_env.sh - the .env of a pod and the files of the ansible install that are made from it
# --------------------------------------------------------------------------
#
# Adds the missing keys of .env.example to the .env of the repository and asks for each key that still has a placeholder
# value e.g. THIS_URL=http://your-server-name/, PGSQL_PASSWORD=change_me or an empty POD_SECRET; a key with a real
# value e.g. a password of the existing .env is kept and not asked. An empty answer creates a new password or pod
# secret and keeps any other placeholder. Writes the .env with the mode 0600 and the vault of the ansible install with
# the same passwords.
# install.sh sources it for its functions and creates the .env of a new pod with createEnv.
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

# the files of the ansible install, relative to the repository and ignored by git (deploy/ansible/.gitignore), so
# that an inventory.ini or a vault.yml of the admin is never overwritten
ANSIBLE_DIR="deploy/ansible"
ANSIBLE_INVENTORY="$ANSIBLE_DIR/install_inventory.ini"
ANSIBLE_VARS="$ANSIBLE_DIR/install_vars.yml"
ANSIBLE_VAULT="$ANSIBLE_DIR/install_vault.yml"

# the secrets that an empty answer creates; not the password of the signup mail, which the mail provider gives
GENERATED_KEYS=" PGSQL_PASSWORD MYSQL_PASSWORD POD_SECRET ADMIN_PW CO_ADMIN_PW USER_PW CO_USER_PW "
GENERATED_KEYS+="SERVER_ADMIN_PW "
# the logins of the optional server admins, whose empty answer leaves the login empty, so that the admin is off
EMPTY_KEYS=" SERVER_ADMIN_2_PW SERVER_ADMIN_3_PW "
# the server admin page checks its login with password_verify, so these keys hold the bcrypt hash of the password
HASHED_KEYS=" SERVER_ADMIN_PW SERVER_ADMIN_2_PW SERVER_ADMIN_3_PW "
# the keys whose empty value is a placeholder, because the install needs them
REQUIRED_KEYS=" THIS_URL POD_SECRET ADMIN_PW CO_ADMIN_PW "
# the keys that are never added to an older .env, because e.g. ENV=dev of .env.example would recreate the database of a
# prod pod and ZUKUNFT_ALLOW_SETUP=1 would open http/setup.php
NOT_ADDED_KEYS=" OS DB ENV BRANCH ZUKUNFT_ALLOW_SETUP "
# the database service of docker-compose.yaml
DOCKER_DB_HOST="db"
# the chars of a new password as in test/create_passwords.php: no lookalikes, no # and no quote
PW_CHARS="ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789"
PW_LEN=20

# the vars of the role (deploy/ansible/roles/zukunft/templates/env.j2) and the key of the .env of each, without the
# database and the secrets
ROLE_VAR_KEYS=(zukunft_env=ENV zukunft_branch=BRANCH zukunft_www_root=WWW_ROOT zukunft_git_dir=ZUKUNFT_GIT_DIR
    zukunft_pod_name=POD_NAME zukunft_this_url=THIS_URL zukunft_parent_url=PARENT_URL zukunft_sys_log_url=SYS_LOG_URL zukunft_repo=SOURCE_REPO_URL
    zukunft_cache=CACHE zukunft_cache_time=CACHE_TIME zukunft_web_user=WEB_USER
    zukunft_server_admin_ip=SERVER_ADMIN_IP zukunft_server_admin_user=SERVER_ADMIN_USER
    zukunft_server_admin_2_user=SERVER_ADMIN_2_USER zukunft_server_admin_2_ip_from=SERVER_ADMIN_2_IP_FROM
    zukunft_server_admin_2_ip_to=SERVER_ADMIN_2_IP_TO zukunft_server_admin_3_user=SERVER_ADMIN_3_USER
    zukunft_server_admin_3_ip_from=SERVER_ADMIN_3_IP_FROM zukunft_server_admin_3_ip_to=SERVER_ADMIN_3_IP_TO
    zukunft_server_admin_mail=SERVER_ADMIN_MAIL zukunft_admin_user=ADMIN_USER zukunft_admin_mail=ADMIN_MAIL
    zukunft_co_admin_user=CO_ADMIN_USER zukunft_co_admin_mail=CO_ADMIN_MAIL zukunft_user_name=USER_NAME
    zukunft_user_mail=USER_MAIL zukunft_co_user_name=CO_USER_NAME zukunft_co_user_mail=CO_USER_MAIL
    zukunft_signup_mail=SIGNUP_MAIL zukunft_signup_mail_host=SIGNUP_MAIL_HOST zukunft_signup_mail_port=SIGNUP_MAIL_PORT
    zukunft_signup_mail_user=SIGNUP_MAIL_USER zukunft_prod_db_ssh=PROD_DB_SSH)
# the database vars of the role and the key of the .env of each without its prefix PGSQL_ or MYSQL_
ROLE_DB_KEYS=(zukunft_db_name=DATABASE zukunft_db_user=USERNAME zukunft_db_host=HOST zukunft_db_port=PORT)
# the secrets of the vault (deploy/ansible/group_vars/vault.yml.example) and the key of the .env of each, without the
# database password
VAULT_KEYS=(vault_server_admin_pw=SERVER_ADMIN_PW vault_server_admin_2_pw=SERVER_ADMIN_2_PW
    vault_server_admin_3_pw=SERVER_ADMIN_3_PW vault_admin_pw=ADMIN_PW vault_co_admin_pw=CO_ADMIN_PW
    vault_user_pw=USER_PW vault_co_user_pw=CO_USER_PW vault_signup_mail_pw=SIGNUP_MAIL_PW vault_pod_secret=POD_SECRET)

# the answers of this run, shown once at the end; the created passwords in clear text, because the .env has only the hash
# of the server admin password and the install blanks the other logins
SELECTED_SETTINGS=""

# $1 the .env, $2 a key e.g. THIS_URL
# the value up to a # like the program reads it (src/main/php/shared/const/env.php), the last if the key is repeated
envValue() {
    sed -n "s/^$2=\([^#]*\).*/\1/p" "$1" | tail -n 1
}

# $1 the .env; its keys in the order of the file
envKeys() {
    sed -n 's/^\([A-Z0-9_][A-Z0-9_]*\)=.*/\1/p' "$1"
}

# $1 the .env, $2 a key
envHasKey() {
    grep -q "^$2=" "$1"
}

# $1 the .env, $2 a key, $3 the new value, which replaces the whole line of the key e.g. also a comment after the value
setEnvValue() {
    local env_file="$1" tmp_file orig_mode orig_owner orig_group
    if ! envHasKey "$env_file" "$2"; then
        # starts with a line break, because the last line of the .env may have none
        printf '\n%s=%s\n' "$2" "$3" >> "$env_file"
        return
    fi
    orig_mode=$(stat -c '%a' "$env_file" 2>/dev/null || stat -f '%Lp' "$env_file" 2>/dev/null || true)
    orig_owner=$(stat -c '%u' "$env_file" 2>/dev/null || stat -f '%u' "$env_file" 2>/dev/null || true)
    orig_group=$(stat -c '%g' "$env_file" 2>/dev/null || stat -f '%g' "$env_file" 2>/dev/null || true)
    # mktemp creates the file with the mode 0600
    tmp_file=$(mktemp "$env_file.XXXXXX") || return 1
    # by the environment, because awk would read a \ of a value given by -v as an escape
    KEY="$2" VALUE="$3" awk 'index($0, ENVIRON["KEY"] "=") == 1 {print ENVIRON["KEY"] "=" ENVIRON["VALUE"]; next}
        {print}' "$env_file" > "$tmp_file"
    if [[ -n "$orig_mode" ]]; then
        chmod "$orig_mode" "$tmp_file" 2>/dev/null || true
    fi
    if [[ -n "$orig_owner" && -n "$orig_group" ]]; then
        chown "$orig_owner:$orig_group" "$tmp_file" 2>/dev/null || true
    fi
    mv -f "$tmp_file" "$env_file"
}

# $1 a list of keys with a space before and after each key, $2 a key
isListed() {
    [[ "$1" == *" $2 "* ]]
}

# $1 a key, $2 its value; the placeholders of .env.example e.g. the RFC 5737 documentation ips of SERVER_ADMIN_IP
isPlaceholder() {
    case "$2" in
        change_me|hash_of_change_me|your_secure_password|*your-server-name*|192.0.2.*|198.51.100.*|203.0.113.*)
            return 0 ;;
    esac
    [[ -z "$2" ]] && isListed "$REQUIRED_KEYS" "$1"
}

# $1 a key; the value of a password or secret is read without showing it
isSecret() {
    [[ "$1" == *_PW || "$1" == *_PASSWORD || "$1" == *_SECRET ]]
}

# $1 the key of the secret; the pod secret in hex like install.sh creates it, any other a password
newSecret() {
    local secret=""
    if [[ "$1" == "POD_SECRET" ]]; then
        secret=$(od -An -tx1 -N32 /dev/urandom | tr -d ' \n')
    else
        # the chars of the random bytes that are allowed, which keeps each allowed char equally likely
        while [[ ${#secret} -lt $PW_LEN ]]; do
            secret+=$(head -c 64 /dev/urandom | LC_ALL=C tr -dc "$PW_CHARS")
        done
        secret="${secret:0:$PW_LEN}"
    fi
    echo "$secret"
}

# $1 the password; by php, because Debian has no other tool for a bcrypt hash that password_verify accepts
hashPassword() {
    if ! command -v php > /dev/null; then
        echo "php is needed for the bcrypt hash of the server admin password: apt-get install php-cli" >&2
        return 1
    fi
    printf '%s' "$1" | php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_BCRYPT);'
}

# $1 the .env.example or the .env of an earlier install, $2 the .env of a new pod, then its OS, DB, ENV and BRANCH
createEnv() {
    local url
    if [[ ! "$1" -ef "$2" ]]; then
        install -m 0600 "$1" "$2" || return 1
    fi
    setEnvValue "$2" OS "$3"
    setEnvValue "$2" DB "$4"
    setEnvValue "$2" ENV "$5"
    setEnvValue "$2" BRANCH "$6"
    if [[ "$3" == "docker" ]]; then
        setEnvValue "$2" PGSQL_HOST "$DOCKER_DB_HOST"
    elif [[ "$(envValue "$2" PGSQL_HOST)" == "$DOCKER_DB_HOST" ]]; then
        setEnvValue "$2" PGSQL_HOST "localhost"
    fi
    # the suggested url of an earlier install (defaultValue) may be wrong now e.g. for docker, so it is suggested again
    read -r url <<< "$(envValue "$2" THIS_URL)"
    if [[ "$url" == "http://localhost/" || "$url" == "http://localhost:8080/" ]]; then
        setEnvValue "$2" THIS_URL "http://your-server-name/"
    fi
}

# $1 the .env, $2 the .env.example; adds the keys that an older .env does not have with the value of .env.example, whose
# placeholders are asked afterwards
addMissingKeys() {
    local env_file="$1" example_file="$2" key value title="\n# added from .env.example\n"
    for key in $(envKeys "$example_file"); do
        if envHasKey "$env_file" "$key"; then
            continue
        fi
        if isListed "$NOT_ADDED_KEYS" "$key"; then
            echo "$key is missing in the .env and not added, because its value depends on the pod"
            continue
        fi
        value=$(envValue "$example_file" "$key")
        if [[ "$key" == "PGSQL_HOST" && "$(envValue "$env_file" OS)" == "docker" ]]; then
            value="$DOCKER_DB_HOST"
        fi
        # the title starts with a line break, because the last line of the .env may have none
        printf "$title%s=%s\n" "$key" "$value" >> "$env_file" || return 1
        title=""
        echo "$key added to the .env"
    done
}

# $1 the .env, $2 a key; the suggested value of a placeholder, empty if only the admin can know it
defaultValue() {
    if [[ "$2" == "THIS_URL" && "$(envValue "$1" ENV)" == "dev" ]]; then
        if [[ "$(envValue "$1" OS)" == "docker" ]]; then
            # the default port of docker-compose.yaml
            echo "http://localhost:8080/"
        else
            echo "http://localhost/"
        fi
    fi
}

# $1 the .env, $2 a key; true for a key of the other database and for the ip range of a server admin without login
isUnused() {
    local other_prefix="MYSQL_" login="${2%%_IP_*}_PW"
    if [[ "$(dbPrefix "$1")" == "MYSQL_" ]]; then
        other_prefix="PGSQL_"
    fi
    if [[ "$2" == SERVER_ADMIN_[23]_IP_* ]]; then
        [[ -z "$(envValue "$1" "$login")" ]]
    else
        [[ "$2" == "$other_prefix"* ]]
    fi
}

# $1 the .env, $2 the key, $3 its value: a placeholder or the value of an earlier install, which an empty answer keeps
askValue() {
    local env_file="$1" key="$2" answer="#" empty_does="keeps it" default shown is_set=false
    local question="$key has the placeholder \"$3\""
    default=$(defaultValue "$env_file" "$key")
    if [[ -n "$3" ]] && ! isPlaceholder "$key" "$3"; then
        is_set=true
        question="$key is \"$3\""
        if isSecret "$key"; then
            question="$key is set"
        fi
    elif isListed "$GENERATED_KEYS" "$key"; then
        empty_does="creates a new one"
    elif isListed "$EMPTY_KEYS" "$key"; then
        empty_does="leaves it empty"
    elif [[ -n "$default" ]]; then
        empty_does="sets $default"
    fi
    echo "$question, an empty answer $empty_does"
    # the .env reads everything from a # as a comment
    while [[ "$answer" == *"#"* ]]; do
        if [[ "$answer" != "#" ]]; then
            echo "Values must not contain '#' (treated as a comment in .env)."
        fi
        printf '%s=' "$key"
        if isSecret "$key"; then
            read -rs answer || answer=""
            echo
        else
            read -r answer || answer=""
        fi
    done
    if [[ -z "$answer" && "$is_set" == true ]]; then
        return 0
    fi
    answer="${answer:-$default}"
    shown="$key=${answer:-$3}"
    if [[ -z "$answer" ]] && isListed "$GENERATED_KEYS" "$key"; then
        answer=$(newSecret "$key")
        shown="$key=$answer"
        if [[ "$key" == "POD_SECRET" ]]; then
            # never typed in by the admin
            shown="$key created, see the .env"
        elif envHasKey "$env_file" "${key%_PW}_USER"; then
            shown="${key%_PW}_USER=$(envValue "$env_file" "${key%_PW}_USER")"$'\n'"$shown"
        fi
    elif [[ -z "$answer" ]] && isListed "$EMPTY_KEYS" "$key"; then
        shown="$key empty, so this login is off"
    elif [[ -n "$answer" ]] && isSecret "$key"; then
        # the admin knows it already
        shown="$key as entered"
    fi
    SELECTED_SETTINGS+="$shown"$'\n'
    if [[ -n "$answer" ]] && isListed "$HASHED_KEYS" "$key"; then
        answer=$(hashPassword "$answer") || return 1
    fi
    if [[ -n "$answer" ]] || isListed "$EMPTY_KEYS" "$key"; then
        setEnvValue "$env_file" "$key" "$answer"
    fi
}

# $1 the .env, $2 the .env.example to ask again for each key that a new pod asks for, else empty; asks for each key with a
# placeholder that the pod uses, in the order of the .env
askPlaceholders() {
    local env_file="$1" example_file="$2" key value asked
    for key in $(envKeys "$env_file"); do
        value=$(envValue "$env_file" "$key")
        asked="$value"
        if [[ -n "$example_file" ]] && envHasKey "$example_file" "$key"; then
            asked=$(envValue "$example_file" "$key")
        fi
        if isUnused "$env_file" "$key"; then
            continue
        fi
        if isPlaceholder "$key" "$value" || isPlaceholder "$key" "$asked"; then
            askValue "$env_file" "$key" "$value" || return 1
        fi
    done
}

# $1 the .env; the prefix of the database keys of the selected database
dbPrefix() {
    if [[ "$(envValue "$1" DB)" == "MySQL" ]]; then
        echo "MYSQL_"
    else
        echo "PGSQL_"
    fi
}

# $1 the .env, $2 the yaml file, $3 the yaml tag of each value e.g. "!unsafe " or "", $4 the prefix of each key of the
# .env e.g. PGSQL_, then the pairs of a var and its key e.g. zukunft_env=ENV; a key that the .env does not have is left
# out, so that the role uses its default
appendYamlVars() {
    local env_file="$1" yaml_file="$2" tag="$3" prefix="$4" pair key value quote="'"
    shift 4
    for pair in "$@"; do
        key="$prefix${pair#*=}"
        if envHasKey "$env_file" "$key"; then
            value=$(envValue "$env_file" "$key")
            # in single quotes, in which yaml reads a doubled quote as one
            value="${value//$quote/$quote$quote}"
            printf '%s: %s%s%s%s\n' "${pair%%=*}" "$tag" "$quote" "$value" "$quote" >> "$yaml_file"
        fi
    done
}

# $1 the .env, $2 the vault file; with !unsafe, so that ansible never reads a {{ of a password as a template
writeVault() {
    local env_file="$1" vault_file="$2" prefix
    prefix=$(dbPrefix "$env_file")
    # created anew with the mode 0600, because it has the secrets of the .env
    install -m 0600 /dev/null "$vault_file"
    echo "# created by script/set_env.sh from the .env, which has the same passwords" >> "$vault_file"
    appendYamlVars "$env_file" "$vault_file" "!unsafe " "$prefix" vault_db_password=PASSWORD \
        vault_db_cache_password=CACHE_PASSWORD vault_db_read_password=READ_PASSWORD \
        vault_db_pod_admin_password=POD_ADMIN_PASSWORD
    appendYamlVars "$env_file" "$vault_file" "!unsafe " "" "${VAULT_KEYS[@]}"
}

# $1 the .env, $2 the vars file; the install of a new pod, which recreates an existing database only in dev
# like install.sh, with the tests and the full load except on prod like install.sh
writeAnsibleVars() {
    local env_file="$1" vars_file="$2" prefix db="postgres" run_tests=true reset_db=false
    prefix=$(dbPrefix "$env_file")
    if [[ "$prefix" == "MYSQL_" ]]; then
        db="mariadb"
    fi
    if [[ "$(envValue "$env_file" ENV)" == "prod" ]]; then
        run_tests=false
    fi
    if [[ "$(envValue "$env_file" ENV)" == "dev" ]]; then
        reset_db=true
    fi
    {
        echo "# created by script/set_env.sh from the .env"
        echo "zukunft_db: $db"
        echo "zukunft_initial_install: true"
        echo "zukunft_reset_existing_db: $reset_db"
        echo "zukunft_run_tests: $run_tests"
    } > "$vars_file"
    appendYamlVars "$env_file" "$vars_file" "" "" "${ROLE_VAR_KEYS[@]}"
    appendYamlVars "$env_file" "$vars_file" "" "$prefix" "${ROLE_DB_KEYS[@]}"
}

# $1 the .env; the playbook, whose hosts are the group of the inventory; test.yml also for dev, because the vars of
# the install overrule the environment and the branch of the playbook
ansiblePlaybook() {
    if [[ "$(envValue "$1" ENV)" == "prod" ]]; then
        echo "prod"
    else
        echo "test"
    fi
}

# $1 the inventory file, $2 the playbook e.g. test, $3 the host, empty for this server, which ansible reaches
# without ssh
writeAnsibleInventory() {
    local host="${3:-localhost ansible_connection=local}"
    printf '[zukunft_%s]\n%s\n' "$2" "$host" > "$1"
}

# $1 the .env; the role would else write links to a wrong url
checkAnsibleEnv() {
    if isPlaceholder THIS_URL "$(envValue "$1" THIS_URL)"; then
        echo "THIS_URL of $1 is missing or a placeholder, set it e.g. with script/set_env.sh"
        return 1
    fi
}

# $1 the .env, $2 the .env.example, $3 again the .env.example to ask also for the keys that are set, else empty
completeEnv() {
    chmod 0600 "$1"
    if [[ -f "$2" ]]; then
        addMissingKeys "$1" "$2" || return 1
    fi
    askPlaceholders "$1" "$3"
}

main() {
    cd "$(dirname "${BASH_SOURCE[0]}")/.." || exit 1
    if [[ ! -f .env ]]; then
        echo "The .env does not exist, script/install.sh creates it."
        exit 1
    fi
    completeEnv .env .env.example || exit 1
    writeVault .env "$ANSIBLE_VAULT"
    if [[ -n "$SELECTED_SETTINGS" ]]; then
        echo "the selected settings, the created passwords are shown only now:"
        printf '%s' "$SELECTED_SETTINGS"
    fi
}

# only if started, not if sourced by install.sh
if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
    main "$@"
fi
