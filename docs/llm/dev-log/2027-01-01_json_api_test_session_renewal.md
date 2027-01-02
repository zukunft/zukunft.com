# the json api tests of a full run: a new admin session instead of the expired one of the start, and the reason of a refused put (2027-01-01)

On branch `681-ansible-install-show-the-progress-log-the-test-output-and-avoid-the-error-of-ansible-galaxy`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and ... fix ... these errors: '... ERROR the calculator file sent again to the json api is
imported without a message: diff: Target is not expected to be empty This request is not permitted, so nothing has been
changed. Please log in and send the changes as a post request. ... ERROR a json with the type of an export is refused by
the json api: diff: //-Unknown element "type"////+This request is not permitted, ... expected: Unknown element "type"
... zukunft.com installation finished with 2 error(s)'"

### Findings of the llm

- the answer is the one of `controller::not_permitted` without a reason, which `api/json/index.php` gives if
  `import::put_permitted` refuses the put: the api has seen no logged in user
- `run_api_json` uses the admin session that `all_tests` opens at the start of the run and checks only that the test
  process still has its token, not that the pod still has the session
- php removes a session that has had no request for `session.gc_maxlifetime` (1440 s, Debian: the timer
  `phpsessionclean`); the pod then starts a new session and the request is one of a user without login
- the same two errors are in `docs/llm/exe-log/2026-12-31_install_log.txt` at 45632 s of the run, after the test
  "view of a phrase without a phrase" had taken 42011 s without an api call; in the short run of the same log, which
  logs in by itself, both tests passed; the log of the run of today has not been available to the llm
- no test ends the session of the run itself (the cookie file is used only by `api_logout`, `post_with_session`,
  `delete_with_session` and `rest_call`)

### Decisions of the llm

- `test_base::api_login_renew()`: `api_logout()` and `api_login()`, so the session of the run is replaced by a new
  one, which the later tests of the run use too
- `run_api_json` renews the session before its puts, also if the run has one; it still logs out at the end only if the
  run has had none
- the refusal of `api/json/index.php` named no reason ("... send the changes as a post request", although the api needs
  a put); asked, the developer wanted the reason ("yes, make the json api name the reason for a refused put")

### The reason of a refused put

- `user::get` leaves the id at 0 if `user::ip_check` refuses the ip, whose reason it adds to `$msg`, or if the ip user
  cannot be saved, whose message it adds too; so the new `IMPORT_PUT_NO_USER` asks for no login and only says that the
  json has not been imported
- a blocked ip user, e.g. after the session has expired, gets the existing `CHANGE_BLOCKED_FOR_IP_USER` ("This pod does
  not allow changes without a login. Please log in to add or change data.")
- `import::put_refusal` decides both, `put_permitted` (the upload, the wikidata import of the frontend) and the new
  `put_refused` (api/json PUT, adds the reason like `body_refused`) use it, so they cannot differ
- a PHPUnit test in `CfgImportTest` and no test with a put without the session: on the pod such a put comes from the
  user localhost (`user::load_pod_visitor`), which `put_refused` permits and `controller::change_permitted` then refuses
  with `CHANGE_BLOCKED_SESSION_TOKEN`, so it would not reach the new reasons
- not changed: the wikidata import of the frontend still adds `REQUEST_NOT_PERMITTED` after `put_permitted`

### Follow-up request of 2027-01-02: the calculator pdf and the session check

"see /docs/llm/coding.md and try to fix '... ERROR the pdf of the calculator editor is created from the posted data of
the page: diff: number 403 != 200 ... Please log in to create the PDF. ... ERROR an api change within the session and
with its token passes the session check: ... This change request was blocked because it did not carry the security
token of your session, e.g. because the session has expired. ... ERROR the update of a word that does not exist names
the id of the url: ... This pod does not allow changes without a login. ... zukunft.com installation finished with 13
error(s)'. some error might be fixed already because the branch might have been missing some updates."

- the 13 errors are all from `api_tests::run_calculator_pdf` and `run_session_check`, the two other tests with the
  session of the run; the json api tests, which renew it, passed; the branch has not changed the two tests since the
  installed commit 995642087
- the pod was asleep, no test was slow: ansible polls every 60 s, but printed 23 polls during the 3:21 h of `test.php`
  and 2 during the 29 min of `test_installation.php`; in the log of 2026-12-31 every parallel test process stopped
  logging for about 41980 s, also the progress lines that come every 2 s
- `api_tests::run` renews the session before the two tests, like `run_api_json`

### Follow-up request of 2027-01-02: keep the pod awake during the tests

"yes, add systemd-inhibit to the three test tasks"

- the new role var `zukunft_keep_awake` runs the script by `systemd-inhibit --what=sleep:idle`, if `systemd-inhibit
  --list` reaches the login manager of systemd; else, e.g. in a container, it runs the script without it and writes a
  line on stderr, which the report of the script shows, so that the tests never stay away because of the lock
- a var of its own and not a part of `zukunft_run_with_log` and `zukunft_output_to_log`, whose unit tests would else
  depend on the systemd of the machine that runs them
- not changed: the same three tests of `script/install.sh` without ansible (reported to the developer)

### Follow-up request of 2027-01-02: keep the pod awake also in install.sh

"yes, add systemd-inhibit to install.sh too"

- `keepAwake` holds the lock in the background, because `runPhp` and `withAdminLogin` are functions, which
  `systemd-inhibit` cannot start; `tail --pid` ends the lock with the process of the calling shell: the subshell of
  the pipe of `runAndCountErrors`, or for the first run of `test.php` in dev the install, also after a stop
- `"$@"` is the last command of `keepAwake` and not guarded by `||`: the ERR trap then names the failed command of the
  test and counts it once; a first version with `|| exit_code=$?` and a kill of the lock after it named
  `return "$exit_code"` as the failed command
- not changed: the tests in docker (`docker compose exec`), because a docker install is another installer (rule 6)

## Changes

| file | change | reason |
|---|---|---|
| `src/test/php/utils/test_base.php` | + `api_login_renew` | a session that has expired during a long test |
| `src/test/php/unit_write/import_write_tests.php` | `run_api_json` renews the admin session before its puts | the two errors of the json api |
| `src/main/php/cfg/import/import.php` | + `put_refused`, + private `put_refusal`, which `put_permitted` uses | the reason of a refused put |
| `api/json/index.php` | `put_refused` instead of `put_permitted` | the reason of a refused put |
| `src/main/php/shared/enum/messages.php`, `src/main/resources/translations/{en,de,ar,es,fr,it,zh}.yaml` | + `IMPORT_PUT_NO_USER` | a put of an unknown user |
| `src/test/php/PHPUnit/CfgImportTest.php` | + `test_put_refused`: a logged in user without reason, an ip user while the pod permits it, refused while it blocks it with `CHANGE_BLOCKED_FOR_IP_USER`, an unknown user with `IMPORT_PUT_NO_USER`, the same as `put_permitted` | a positive and a negative test |

### Checks of the llm

- lint of the changed files, no new php line over 120, each translation file parses and has the new text
- `CfgImportTest`: OK (17 tests); PHPUnit: OK (2311 tests, 6670 assertions)
- `bin/code_test_coverage.php` (the report restored afterwards): one public function more, 5199 of 7050
- not run: `run_api_json` and `import_tests` (`put_permitted`), because the developer runs the tests

## Blast radius

The test run: one logout and one login more before the json api tests; the tests after them use the new session.
The other tests with the admin session (`api_tests::run_calculator_pdf`, `run_session_check`) are unchanged.
Every refused api/json PUT: the answer names the reason instead of the text without a reason, still with the status
401. `put_permitted` decides the same as before for the upload and the wikidata import. The next unit run regenerates
`docs/code_functions_all.md` and `docs/code_test_coverage.md`, which name the new functions.

## Unexpected changes

| file | change | reason |
|---|---|---|
| `src/test/php/unit_api/api_tests.php` | `run` renews the admin session before `run_calculator_pdf` and `run_session_check` | the 13 errors of the install of 2027-01-02 |
| `src/test/php/utils/test_base.php`, `src/test/php/unit_write/import_write_tests.php` | the docblock of `api_login_renew` and the comment in `run_api_json` name the sleep of the pod as the cause | there was no long test |
| `deploy/ansible/roles/zukunft/tasks/main.yml` | + var `zukunft_keep_awake`, used by the tasks of `test.php`, `test_installation.php` and `test_full_load.php` | the pod slept during the install of 2027-01-02 |
| `src/test/php/unit/install_steps_tests.php` | `run_tests_login`: the three tasks keep the pod awake, with the password and the exit code of the script, and without a working `systemd-inhibit` the script runs and says so | a positive and a negative test |
| `deploy/ansible/README.md` | one sentence on `systemd-inhibit` in "tests" | the behaviour of the role |
| `script/install.sh` | + `keepAwake`, used by the two runs of `test.php`, by `test_installation.php` and by `test_full_load.php` | the same sleep without ansible |
| `src/test/php/unit/install_steps_tests.php` | `INSTALL_SCRIPT_PATTERN` also with `keepAwake`, `keepAwake` and a `systemd-inhibit` stub in the functions and stubs of `run_install`, + the test that install.sh keeps the pod awake and its negative test | the php steps of install.sh, a positive and a negative test |
| `docs/install.md` | one sentence on `systemd-inhibit` | the behaviour of both installs |

## Lessons learned by llm

- a fix for a test that has lost the session of the run belongs in every test that uses this session; the blast
  radius named the two other tests, but left them unchanged
- a gap that every parallel process shows at the same time, also in its progress lines, is a sleep of the pod, not a
  slow test
- in install.sh a wrapper of a command keeps the command as its last line: a command after it changes what the ERR
  trap names, and a `||` hides the failed command within the functions that the wrapper calls
