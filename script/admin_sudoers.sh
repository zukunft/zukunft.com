#!/bin/bash

# admin_sudoers.sh - the sudo rule of the server admin page (http/server_admin.php)
# --------------------------------------------------------------------------
#
# Sourced by install.sh, which writes the rule of a new pod, and by update.sh, which renews the rule of an
# existing pod, so that a pod updated by the admin page gets the same commands as a new one.
# The ansible role writes the same rule with its own task (deploy/ansible/roles/zukunft/tasks/program.yml).
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

ADMIN_SUDOERS_FILE="/etc/sudoers.d/zukunft-server-admin"

# write the rule that allows the web user to run exactly the three admin page actions as root without a password;
# the sub-commands are pinned so that code-exec as the web user cannot pass other arguments (e.g. maintenance-on with
# a crafted page) to escalate further (defense in depth); a rule that visudo rejects would block sudo for everyone,
# so it is checked in a file that sudo ignores (a name with a dot) and only then put in place, keeping the old rule
# $1 the web user e.g. www-data
# $2 the path of server_admin.sh as the admin page calls it e.g. /var/www/html/script/server_admin.sh
writeAdminSudoers() {
    local WEB_USER="$1" ADMIN_SCRIPT="$2" check_file
    check_file="$(mktemp "${ADMIN_SUDOERS_FILE%/*}/.zukunft-server-admin.XXXXXX")" || return 1
    cat > "$check_file" <<EOF
# created by zukunft.com install.sh or update.sh
# lets the server admin page update the program, upgrade the database and write the pinned pages;
# the maintenance page switching happens inside the first two pinned commands
$WEB_USER ALL=(root) NOPASSWD: $ADMIN_SCRIPT update-program, $ADMIN_SCRIPT upgrade-database, $ADMIN_SCRIPT update-pinned-pages
EOF
    chmod 0440 "$check_file"
    if visudo -cf "$check_file"; then
        mv -f "$check_file" "$ADMIN_SUDOERS_FILE"
    else
        rm -f "$check_file"
        return 1
    fi
}

# the web user and the path of server_admin.sh of the existing rule e.g. "www-data /var/www/html/script/server_admin.sh",
# empty if the pod has no rule; update.sh keeps both, because the admin page calls sudo with exactly this path;
# also a rule without sub-commands e.g. of a pod set up by hand, so that it is replaced by the pinned one
adminSudoersEntry() {
    [[ -f "$ADMIN_SUDOERS_FILE" ]] || return 0
    sed -nE 's/^([^#[:space:]]+) ALL=\(root\) NOPASSWD: ([^ ,]+)( .*)?$/\1 \2/p' "$ADMIN_SUDOERS_FILE" | head -n1
}
