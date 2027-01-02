#!/bin/bash

# test_release.sh - update the test pod to a new commit of the release branch, check it and report the result to GitHub
# --------------------------------------------------------------------------
#
# Started as root by zukunft-release.timer; the setup is in docs/deployment.md
#
# This file is part of zukunft.com - calc with words, GNU AGPL v3.

set -euo pipefail

# this script lives in <repo>/script/ ; ROOT is the repo (and web) root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
ENV_FILE="$ROOT/../.env"

# for envValue
source "$SCRIPT_DIR/set_env.sh"

REPO="zukunft/zukunft.com"
# the token that can only write a commit status
TOKEN_ENV="/etc/zukunft/github_status.env"
# the last commit whose result GitHub has got
TESTED_FILE="/var/lib/zukunft/tested_release"
LOG_DIR="/var/log/zukunft"

die() { echo "[test_release] ERROR: $*" >&2; exit 1; }

# $1 the commit, $2 success or failure, $3 a text without quotes
sendStatus() {
    # the token by a file descriptor, because each user can read the parameters of a process
    curl -sS --fail -o /dev/null --retry 5 --retry-all-errors \
        -H @<(echo "Authorization: Bearer $(envValue "$TOKEN_ENV" GITHUB_STATUS_TOKEN)") \
        -d "{\"state\":\"$2\",\"context\":\"test.zukunft.com\",\"description\":\"$3\"}" \
        "https://api.github.com/repos/$REPO/statuses/$1" || die "GitHub has not accepted the result of $1"
    echo "[test_release] $1 $2: $3"
}

# $1 a script of bin/, which ends also after an error with the exit code 0, so its last line is checked
isFine() {
    local log_file="$LOG_DIR/release_$1.log"
    runuser -u www-data -- php "$ROOT/bin/$1.php" > "$log_file" 2>&1 && grep -q '^0 test errors$' "$log_file"
}

# a function, so that bash has read the whole script before the update replaces it
main() {
    local commit failed=""
    [[ "$(envValue "$ENV_FILE" ENV)" == "test" ]] || die "only a pod with ENV=test is updated automatically"
    commit=$(git ls-remote "https://github.com/$REPO" refs/heads/release | cut -f1)
    [[ -n "$commit" ]] || die "cannot read the release branch"
    if [[ "$commit" != "$(cat "$TESTED_FILE" 2>/dev/null || true)" ]]; then
        if "$SCRIPT_DIR/server_admin.sh" update-program; then
            # can be newer than the commit of above
            commit=$(git -C "$ROOT" rev-parse HEAD)
            isFine pod_check || failed+=" pod_check"
            isFine job_check || failed+=" job_check"
        else
            failed=" update"
        fi
        if [[ -z "$failed" ]]; then
            sendStatus "$commit" success "all checks are fine"
        else
            sendStatus "$commit" failure "failed:$failed"
        fi
        echo "$commit" > "$TESTED_FILE"
    fi
}

main
exit
