#!/bin/bash

# server_admin.sh - maintenance / update helper for the server admin page
# --------------------------------------------------------------------------
#
# Puts an offline fallback page from /optional live (by copying it over
# index.html, backing up the real one), runs the requested operation, and then
# restores the normal index.html - even if the operation fails.
#
# Subcommands:
#   maintenance-on  <page.html>   copy optional/<page.html> over index.html (backup first)
#   maintenance-off               restore index.html from the backup
#   update-program  [git args]    show program_upgrade page, git update, restore,
#                                 then update-pinned-pages
#   upgrade-database              show database_upgrade page, run db upgrade, restore,
#                                 then update-pinned-pages
#   update-pinned-pages           write the start pages e.g. index_de.html and the short
#                                 url pages e.g. /pv of the pinned views of the pod config,
#                                 refused while a maintenance page is live
#   status                        print whether a maintenance page is currently live
#
# The server admin page (http/server_admin.php) calls this via sudo, e.g.
#   sudo -n /var/www/html/script/server_admin.sh update-program
# so the web user needs a matching sudoers entry running the script as root;
# install.sh pins that entry to the update-program, upgrade-database and
# update-pinned-pages sub-commands, so the other sub-commands only run for a shell user.
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

set -euo pipefail

# this script lives in <repo>/script/ ; ROOT is the repo (and web) root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
OPTIONAL_DIR="$ROOT/optional"
ADMIN_DIR="$ROOT/server_admin"
INDEX="$ROOT/index.html"
BACKUP="$ADMIN_DIR/index.html.bak"

log() { echo "[server_admin] $*"; }
die() { echo "[server_admin] ERROR: $*" >&2; exit 1; }

maintenance_on() {
    local page="$1"
    local src="$OPTIONAL_DIR/$page"
    [[ -f "$src" ]] || die "fallback page not found: $src"
    # only back up the real index.html once, so repeated calls stay safe
    if [[ ! -f "$BACKUP" && -f "$INDEX" ]]; then
        cp -p "$INDEX" "$BACKUP"
        log "backed up index.html -> $BACKUP"
    fi
    cp -f "$src" "$INDEX"
    log "maintenance page live: optional/$page"
}

# after a program update the repository holds the new index.html, so let git restore
# it and use the backup only if index.html is not under git control
restore_index() {
    if git -C "$ROOT" ls-files --error-unmatch index.html &>/dev/null \
        && git -C "$ROOT" checkout -- index.html; then
        log "restored index.html from the repository"
    elif [[ -f "$BACKUP" ]]; then
        cp -f "$BACKUP" "$INDEX"
        log "restored index.html from the backup"
    else
        die "cannot restore index.html"
    fi
}

maintenance_off() {
    if [[ -f "$BACKUP" ]]; then
        restore_index
        rm -f "$BACKUP"
    else
        log "no backup found - nothing to restore"
    fi
}

status() {
    if [[ -f "$BACKUP" ]]; then
        echo "maintenance: ON (a fallback page is live, backup at $BACKUP)"
    else
        echo "maintenance: OFF"
    fi
}

update_program() {
    maintenance_on "program_upgrade.html"
    # always restore the site, whatever happens during the update
    trap 'maintenance_off' EXIT
    # git / docker in update.sh expect the repo root as working directory
    cd "$ROOT"
    log "updating program ..."
    if [[ -x "$SCRIPT_DIR/update.sh" ]]; then
        # index.html is under git control, so update.sh needs to know the page to
        # keep the maintenance page live around the git checkout
        MAINTENANCE_PAGE="optional/program_upgrade.html" "$SCRIPT_DIR/update.sh" "$@"
    else
        die "update.sh not found or not executable"
    fi
    if command -v composer >/dev/null 2>&1; then
        log "installing composer dependencies ..."
        composer install --no-dev --no-interaction --prefer-dist
    fi
    log "program update done"
    # the restore of the site writes the index.html of the repository, so the pinned
    # views with the ids of this pod are written afterwards and not undone at the exit
    maintenance_off
    trap - EXIT
    update_pinned_pages || die "the program is updated, but not the pages of the pinned views"
}

# the url of a pinned view needs the ids of the database of this pod, so the pages of
# the repository are those of the developer pod (see bin/pinned_pages.php)
update_pinned_pages() {
    # index.html is also the template of these pages e.g. of index_de.html
    [[ ! -f "$BACKUP" ]] || die "a maintenance page is live, so the pages of the pinned views are not written"
    log "updating the pages of the pinned views ..."
    php "$ROOT/bin/pinned_pages.php"
}

upgrade_database() {
    maintenance_on "database_upgrade.html"
    trap 'maintenance_off' EXIT
    cd "$ROOT"
    log "upgrading database ..."
    php "$ADMIN_DIR/db_upgrade.php"
    log "database upgrade done"
    # like after the program update, because the restored index.html has the ids of the repository
    maintenance_off
    trap - EXIT
    update_pinned_pages || die "the database is upgraded, but not the pages of the pinned views"
}

cmd="${1:-}"
shift || true
case "$cmd" in
    maintenance-on)   [[ $# -ge 1 ]] || die "usage: server_admin.sh maintenance-on <page.html>"; maintenance_on "$1" ;;
    maintenance-off)  maintenance_off ;;
    update-program)   update_program "$@" ;;
    upgrade-database) upgrade_database ;;
    update-pinned-pages) update_pinned_pages ;;
    status)           status ;;
    *)
        echo "usage: server_admin.sh {maintenance-on <page.html>|maintenance-off|update-program|upgrade-database|update-pinned-pages|status}" >&2
        exit 1
        ;;
esac