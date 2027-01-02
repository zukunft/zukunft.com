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
