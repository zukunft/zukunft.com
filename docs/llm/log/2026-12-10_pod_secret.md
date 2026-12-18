# the api calls of the own frontend as the visitor: the anonymous row of the ip and the pod secret (2026-12-10)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests. The task "localhost user" of
`docs/llm/pending.md`.

## Request

The task "localhost user" of `docs/llm/pending.md`: after the hardening of `user::get()` (the passwordless system
admin ip is only honoured on the command line) every page of the test server fails with "view with id 1 not found",
because the api calls of the frontend from 127.0.0.1 end with the http status 400 and the message 'user "127.0.0.1"
cannot be updated due to missing privileges of the requesting user 127.0.0.1 ip'. Part 1: the anonymous read access
must not depend on a database write. Part 2: the frontend must call the api as the real user. Out of scope, as
follow-up tasks: the `sys_log` insert without function id and the text log files inside the web root.

### Follow-up request of 2026-12-10

"add to .env.example a sample to the comment what the POD_SECRET may look like": the comment names the 64 hex chars of
`openssl rand -hex 32` and a sample line, which is commented out and marked as a sample, so the empty `POD_SECRET=`
stays the value of the file.

### Follow-up request of 2026-12-10 (2)

"remove from pending.md the parts already done": the task "localhost user" is removed, because this change does it
and its follow-ups are in `pending_prio_2.md`; each other section was checked against the code, the commits and the
logs, and only what is proven done is removed or cut down (the word splitter prompt, 8e6928fb9; the admin page of the
system errors, the dashboard of c5d03804e; the table menu entries in the navbar menu, 2b3ededcb; the pin of the
company sheet; the decisions of 2026-11-25 of the portfolio split page; "Download FX"; the regenerated German start
page snapshot, c907dba2c; the review notes of landed commits that only ask for a glance or report a check).

### Follow-up request of 2026-12-11

The test run reports for `api_tests::run_own_frontend` a timeout of "a call with another pod secret does not act for
the visitor that it names" and the status 405 instead of 401 for "... and its change is refused without session":
does it need to be fixed? The timeout is a defect of the test: the assert of an api call without the REST time limit,
which its positive twin has; fixed. The 405 is sent by the web server and not by the api, which never answers 405
(only 200, 400, 401 and 409 in `controller.php`), and in 0.6 ms, which is too fast for a request that has reached
php; the delete of `run_session_check` to the same url without the two pod headers gets the 401 of the api, so the
web server of the developer pod refuses a DELETE with the headers before php: open until its answer has been seen.
Decision of the developer: the test allows both 401 and 405 (`api_tests::HTTP_METHOD_NOT_ALLOWED`) and the review
of the 405 is noted in `docs/llm/pending_prio_2.md` ("the 405 of a delete with the pod headers").

### Follow-up request of 2026-12-11 (2)

"the frontend configuration answers a call of the own pod without session" gets the status 0 after 3.0 seconds: does
it need to be fixed? Yes: `test_base::get_without_session` stopped the call after `TIMEOUT_LIMIT_LONG` (3 s), whereas
the assert waits `TIMEOUT_LIMIT_REST` (5 s) for the first api call with its config loading, so curl gave up before the
limit of the test; `get_without_session` and `delete_with_session`, the helpers of `run_own_frontend`, now wait
`TIMEOUT_LIMIT_REST`. `post_with_session` keeps its 3 s, because its tests have not failed.

### Follow-up request of 2026-12-11 (3)

The review of the uncommitted changes found: "Second missing REST time limit" in the positive delete of
`run_own_frontend`, which also builds the message inside the assert, and "The pod secret isn't limited to our own pod.
`rest_call::api_call` sends the secret to every url it is given", whereas `docs/llm/state-and-messages.md` says that
it is sent only to `THIS_URL`. The delete waits `TIMEOUT_LIMIT_REST` and reads the refusal text into `$refused_txt`
first, like `run_session_check`. `rest_call::frontend_headers` gets the url of the call and sends the headers only if
its scheme, host and port are those of `THIS_URL`, the complete server and not a prefix of the url, because a prefix
like `http://localhost` would also match `http://localhost.example.com`. Not closed: curl follows a redirect of the
own pod with the same headers; the own pod redirects only to itself (`server_guard::enforce_tls`), and a leaked secret
alone does not name a visitor, because `server_guard::from_own_frontend` also needs the ip of the pod; noted in
`docs/llm/pending_prio_2.md` ("the pod secret on a redirect of the own pod").

### What exists already

- The message comes from `user::can_be_changed_by` (`user.php`, the same text again in `db_update_user`) and not from
  `is_blocked()` or the pod setting "ip user allowed": the first loopback call after the hardening has inserted the
  anonymous row "127.0.0.1" (the insert is requested by the signup user and is not guarded by the setting); from the
  second call on `load_by_ip` returns the local admin row first, because both rows have the ip, `get()` drops it
  correctly, and `save_user` finds the anonymous row by name, takes its id and tries an update, which is refused,
  because the requester has been copied before with the id 0. The refusal itself is right: a new user with the name of
  an existing row must never change that row.
- The same happens for every ip that an anonymous row shares with a row with a login, e.g. the last ip of a logged in
  user (`save_last_ip`).
- `u` is not ignored: 23 of the 47 api entry points take it as the data user of a call from the own pod
  (`user::data_user` with `server_guard::from_own_pod`). What collapses into the loopback ip is the requesting user,
  which `controller::change_permitted` checks: a save of a logged in visitor through the frontend runs as a blocked ip
  user, and without a session the anti csrf check refuses it anyway. Only the tests send a session (`api_login`).
- The basic auth `username:password` of `rest_call::api_call` is read nowhere in the backend.
- The secrets of a pod are in the `.env` one level above the web root (`shared/const/env.php`), which the frontend and
  the backend read; `install.sh` copies it there and the ansible role writes it from the vault (`env.j2`).
- An api url without the trailing slash is built by `frontend::api_get`, `change_log_list` (twice),
  `change_log_link_list`, the unused `shared/api::class_to_url` and by the test helpers `test_api::assert_api_get_list`,
  `test_api::class_to_url` (whose callers add the slash in part themselves), `update_put_write_tests` and
  `test_base::assert_api_get_json`.

### Decisions of the developer (2026-12-10)

- Part 1 with the smaller change: the anonymous user keeps its row; the row is recognised as its own. Implemented in
  `get()` and not in `save_user`: after a row with a login has been dropped, `get()` loads the anonymous row of the ip
  by its name, which is the ip, and uses it as it is, so nothing is saved; `save_user` keeps its refusal of a foreign
  row, which protects an account against a new user with the same name.
- Part 2 with option (c), a pod secret: the frontend sends the secret of the `.env` and the id of the visitor in two
  headers; the api takes the visitor as the requesting user only for a call from the own pod with the right secret,
  and such a call needs no session token, because the frontend has checked the token of the form of the visitor
  before. An empty secret switches the feature off (fail closed), e.g. on a pod whose `.env` has none yet.

### Decisions of the lead

- `is_cli()` becomes the parameter `$from_cli` of `get()` with the sapi of the process as default, so that a test can
  call the web path and no other caller changes; a test subclass would change `$this::class` in the sql names.
- The anonymous row is accepted only if its name and its ip are the ip of the request, the same rule that `get()`
  already uses to tell an anonymous row from a row with a login.
- The pod user is resolved after the session and before the ip, so the admin session of the test run still wins.
- The symmetric case of the same defect: `load_sql_by_ip` has no order, so the command line, which must run as the
  local admin, can get the anonymous row of the same ip first, e.g. a cron job on the test server since the first
  loopback call; the load is ordered by the user id, so the admin row, which is added at the setup, comes first.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the anonymous user finds its own row after a row with a login of the same ip has been dropped, and the command line always the local admin | `cfg/user/user.php` (`get`, `get_ip`, `is_cli` → `$from_cli`, `reset_to_anonymous`, `is_anonymous_of`, `load_sql_by_ip` ordered by id) | the api calls of the frontend from 127.0.0.1 answer with 200 again, also without a pod secret |
| 2 | the frontend calls the api as the visitor with the pod secret | `shared/const/env.php` (`POD_SECRET`), `.env.example`, `shared/api.php` (the two headers), `cfg/helper/server_guard.php` (`from_own_frontend`, `is_frontend_call`, `frontend_user_id`), `cfg/user/user.php` (`load_frontend_visitor`), `api/controller.php` (`change_permitted`), `web/html/rest_call.php` (`frontend_headers` instead of the basic auth), `script/install.sh`, `deploy/ansible/roles/zukunft/templates/env.j2`, `deploy/ansible/roles/zukunft/tasks/program.yml`, `deploy/ansible/group_vars/vault.yml.example`, `docs/llm/state-and-messages.md` | a logged in visitor reads and saves through the frontend with its own rights, also on a pod that does not allow the changes of an ip user |
| 3 | every api url of the frontend ends with a slash | `web/frontend.php` (`api_get`), `web/log/change_log_list.php` (twice), `web/log/change_log_link_list.php`, each by `html_base::url_api` | no redirect of the web server before an api call |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | — | `unit/user_tests.php` (`is_anonymous_of`, `server_guard::is_frontend_call`, `rest_call::frontend_headers`, each with a negative), `unit_write/user_write_tests.php` (`get` from the web twice from the ip of the local admin, from the command line), `unit_api/api_tests.php` with `test_base::get_without_session` (`api/config` and `api/typeLists` answer an anonymous call with 200) | coding.md |
| `unit_write/a_selected_test.php` | — | `user_tests`, `user_write_tests` and `api_tests` on | `test/test_part.php` |
| `src/test/resources/db/user/user_by_ip.sql`, `user_by_ip_mysql.sql` | without order | `ORDER BY user_id`, regenerated by the next run | the order of the load by ip |
| the html snapshots and api fixtures | — | unchanged | the test run calls the api with the admin session, which wins over the pod user; the developer's `.env` has no pod secret yet |
| the anonymous row of the ip of the local admin | — | created by `user_write_tests` and removed by it with `write_named_cleanup_user`, like the guest users of `users::TEST_GUEST_NAMES` | the web path of `get()` |
| the api calls of the tests | answered for the admin session of `api_login` or for the anonymous ip user | unchanged without a pod secret; with a `POD_SECRET` in the developer's `.env` a call via `rest_call` without the admin session acts for the user of its message | the session wins over the pod user, so only the calls without session can change |
| `api_tests::run_own_frontend` | — | the calls as the visitor are only tested with a `POD_SECRET` in the `.env`, else a warning line says so | the developer's `.env` has no pod secret yet |
| the ansible vaults of the test and the prod pod | — | need `vault_pod_secret`, else the next run of the role stops | the role writes the secret into the `.env` |
| `docs/llm/pending_prio_2.md` | — | the follow-ups: the `sys_log` insert without function id, the text log files inside the web root, a signup with a name that looks like an ip, the api urls of the test helpers without slash | out of scope of the task; the callers of `test_api::class_to_url` add the slash themselves, so the test helpers are one change of their own |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `unit_api/api_tests.php` | the assert of the call with another pod secret with the default time limit | with `TIMEOUT_LIMIT_REST` | the test run reported a timeout of 0.13 of max 0.03 sec |
| the delete of `run_own_frontend` with the two pod headers | 401 of the api | 401 or 405, the 405 of the web server of the developer pod | allowed until the review noted in `pending_prio_2.md` |
| `utils/test_base.php` | `get_without_session` and `delete_with_session` stop curl after 3 s | after `TIMEOUT_LIMIT_REST` (5 s) | the first call without session, with its config loading, took longer than 3 s and got the status 0 |
| `unit_api/api_tests.php` | the positive delete of `run_own_frontend` with the default time limit and the message built in the assert | `TIMEOUT_LIMIT_REST` and `$refused_txt` | review: the same defect as the negative call |
| `web/html/rest_call.php` | `frontend_headers($pod_secret, $usr_id)` sends the headers to every url | `frontend_headers($url, $pod_secret, $usr_id)` only to the server of `THIS_URL` (`is_own_pod_url`, `url_server`) | review: the doc says that the secret is sent only to `THIS_URL` |
| `unit/user_tests.php`, `unit_api/api_tests.php` | `frontend_headers` without url | with the url, and the negative of another server | the new parameter |
| `docs/llm/state-and-messages.md` | the secret is sent only to `THIS_URL` | to the server of `THIS_URL`, checked by `frontend_headers` | the doc names the check |
