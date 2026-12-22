# the check of an installation without a database change (2026-12-12)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and create a /test/test_installtion.php script that does a complete check of the installtion
without changing anything in the database, so basically the unit and db read tests. The tests should include a
validation of the pinned const so that e.g. it is checked if the fixed views have the expected data database ids and
the code_id db rows match the expected object names."

### What exists already

- `test/test_unit.php` runs the unit tests (`all_unit_tests::run_unit`), which work on a dummy db connection and need
  no api call, but it logs in on the api first (`test_base::api_login`), which writes a session of the admin user.
- `all_unit_read_tests::run_unit_db_tests` runs the db read tests, but first adds the test rows
  (`test_db_load::create_test_db_entries`, `create_unit_test_db_entries` and the pi and e rows of
  `init_unit_db_tests`), and several read tests load or create a row (`test_db_load::test_word`, `test_value`, ...).
- `test_db_load::csv_recreate` compares all fixed rows with the `list.csv` files and calls
  `test_pinned_ids::check`, which compares the pinned `*_ID` consts with the `list.csv` files and the database, but
  also writes `docs/pinned_id_findings.md` and with `files::AUTO_RE_PIN_OBJECT_ID` rewrites the consts.
- `test_db_load::csv_leftover_check` compares the fixed rows with the rows that `csv_recreate` has read, so it shows
  every row that a test has added, changed or removed; its message names the write tests.
- zukunft.com shows that a new database gets other ids than the development database (finding 1 of the task "the
  installation on zukunft.com" in `docs/llm/pending.md`), e.g. login 12 instead of `views::LOGIN_ID` 11.

### Decisions of the lead

- the name of the script is `test/test_installation.php`, the typo of the request corrected
- the order: first the pinned ids and the rows with a code id, because a moved id is the cause of the read tests that
  fail after it; then the unit tests; then the db read tests that need no test row and write nothing; at the end the
  check that the fixed rows are unchanged
- no api login, no api call and no page call, because a login writes a session and the type list api writes the
  type cache
- the pinned ids are compared with the database only (`test_pinned_ids::check_db`), without the report file and
  without a re-pin, so that the check changes no file of a pod either
- the expected id and name of a row with a code id are those of the `list.csv` of its class, because that is the
  complete baseline of the seed rows, while a `*_NAME` const exists only for some code ids and is not always the name
  of the database e.g. `views::WORD_NAME` is "Word", the database has "Word (default)"; a row with a code id that the
  `list.csv` does not have is reported as well
- only the id and the name are compared, not the whole row, because e.g. the usage of a word changes with each use
- the complete comparison of all fixed rows with the `list.csv` files (`csv_recreate`) is not part of the check,
  because it fails as soon as a user has added a row, e.g. a word
- the unchanged rows are checked by `csv_leftover_check`, which names the tests in its message by a new parameter
- the db read tests of the check, from a code audit of all classes of `run_unit_db_tests`: `protection_read_tests`,
  `share_read_tests`, all object read tests (word to job, now `all_unit_read_tests::run_object_read_tests`, which
  `run_unit_db_tests` calls as well, so that a new object read test is added to both), `start_ui_read_tests` with
  the types of the test resources instead of the types api, and `export_read_tests`; `triple_read_tests` and
  `value_read_tests` load the seed word company and the seed value of Switzerland instead of the load that creates
  a missing row; the left out tests and why are in `docs/llm/pending_prio_2.md` ("the read tests that the
  installation check leaves out")
- `test_cleanup::set_log_start` (a read) at the start, so that `sys_log_read_tests` names each open entry of the
  system log that this run has written
- the script closes the database without `test_app::end`, because that writes a `system_times` row (and a new
  `system_time_type` for a new script name) for each run longer than two seconds
- what stays a write and is not avoided: the database check of `open_db`, which upgrades an outdated database like
  every request of the pod, and the system log entry of an error that a test finds

### Follow-up request of 2026-12-12

"fix the issues 2 to 7" of the review of the uncommitted changes; for this feature:

- issue 2: `test_pinned_ids::code_id_rows` kept only the last row of a code id, and the database has no unique index
  on the code id e.g. of a view, so a second row e.g. of the login was hidden
- issue 5: `user::get` adds the system user or an ip user if the admin is missing, which is a write on the pod that
  the script should only check, and a missing user ended the script without a message
- issue 6: the "Unexpected changes" missed the regenerated reports of the test run
- issue 7: `$pin` is not the `$t_…` name of a test helper, the docblocks of `csv_leftover_check`, of
  `test_pinned_ids` and of `install_steps_tests` did not name the new checks, the comment of the missing file in
  `code_id_check_of_class` named the wrong reason, one line had four logical elements and the new code used `??`

Decisions of the lead:

- the rows of a code id are a list: a row that the database has twice, but the list.csv once, is named like a moved
  row e.g. "login is 11 Login and 12 Login not 11 Login", and a code id that both repeat is named on its own,
  because the comparison passes, but the code selects only one of the rows
- the script loads the admin of the command line by its ip (`user::load_by_ip` with `users::SYSTEM_ADMIN_IP`, the
  same row that `user::get` finds on the command line), which only reads, and names a missing admin as an
  installation that is not complete
- `check_db` reads the rows of each class without a fallback, because `installation_check` reads every class of
  `PINNED_IDS`, and a missing class shows up as an error instead of as missing rows
- not changed: `test_app::open_db` creates the database if the connection fails (`sql_db::setup`); that is the start
  of every script of the pod, the gap is added to `docs/llm/pending_prio_2.md`

### Follow-up request of 2026-12-12 (the check at the end of the install)

"check that the test/test_installation.php is executed with the install.sh and ansible installation at the end"

What was found:

- `script/install.sh` does not run it: `main` has the call `#testInstallation` in the debian and in the docker
  branch, both switched off, and there is no function `testInstallation`
- the ansible role (`deploy/ansible/roles/zukunft/tasks/main.yml`) has no task for it
- `unit/install_steps_tests.php` did not notice it, because it reads the scripts of install.sh from the lines of the
  whole file, not from the calls of `main`, so a function whose call is switched off still counts as a step; and it
  expects the update of the pinned pages as the last step
- `test/test_installation.php` ends without a message if the database cannot be opened, and with the exit code 0
  also if the admin is missing, so the install would end with "finished successfully" without any check

Decisions of the lead and the developer:

- the developer has chosen that the role runs the check at the end of every run, also on prod and after an update,
  because it changes no row of the database; `prod.yml` keeps `zukunft_run_tests: false` for `test.php`
- the check is the last step of both installs, after the update of the pinned pages, which stays the last step that
  changes the pod, so that the check sees the pod as it is after the install
- install.sh: a new function `testInstallation`, called at the end of the debian and of the docker branch; in docker
  by `docker compose exec app` like the reset of the database; its errors are counted (`runAndCountErrors`)
- the role: a task after the update of the pinned pages without a `when`, its output is counted like the other php
  scripts (`zukunft_php_runs`), with `changed_when: false`, because it only checks; the tag `zukunft_check` so that
  it can be started alone e.g. after a program update via the server admin page
- `test_installation.php` ends with the exit code `job_runner::EXIT_ERROR` (the exit code for the shell that the
  program has) if the check could not run: no database connection (now with a message, like `test_full_load.php`),
  no admin or a user that is no admin; the errors that the check finds stay in its summary, which both installs count
- tests first in `install_steps_tests`: the check of the installed pod is the last step, directly after the update
  of the pinned pages; and every function of install.sh that runs a script of the program is called by `main`, a
  call switched off by a comment is found (negative)
- not tested: the exit code of `test_installation.php`, because the script needs a database; the developer sees it
  in the result line of the next install

### Follow-up request of 2026-12-12 (the review of the uncommitted changes)

"fix the issues 2 to 7" of the review; of this feature:

- issue 3: `test_installation.php` loads the admin by `user::load_by_ip`, which, unlike `user::get`, does not set
  the requesting user of the database connection (`sql_db::$usr_req`), so each query of the check takes the system
  user (id 1) as its default user (`sql_db::set_class`, `sql_creator::set_class`) instead of the admin (id 2) of
  `test.php`; and the branch is decided by the id instead of the bool of `load_by_ip`
- issue 6: the `use` of `cfg\const\paths` and the include of `job_runner.php` are a fourth block between the
  includes and the class `use` lines instead of being in the first and the second block

Decisions of the lead:

- the admin found decides by the bool of `load_by_ip`, and the found admin is set as the requesting user of the
  connection like `user::get` does it, so that the read tests read as the same user as in `test.php`; still without
  `user::get`, because it adds a missing admin, which is a write
- not tested, like the exit code: the script needs a database

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the new script | `test/test_installation.php` (new), `src/test/php/unit_read/all_unit_read_tests.php` (new `run_installation_db_tests`, `run_object_read_tests`) | one command checks an installed pod: the pinned ids, the rows with a code id, the unit tests, the db read tests without test rows, and that the fixed rows are unchanged |
| 2 | the check of the pinned ids and the rows with a code id | `src/test/php/create/test_pinned_ids.php` (new `check_db`, `code_id_diff`), `src/test/php/create/test_db_load.php` (new `installation_check`, `csv_leftover_check` with the name of the tests) | e.g. "login is 12 Login not 11 Login" |
| 3 | the tests (written first) and the docs | `src/test/php/unit/install_steps_tests.php`, `docs/llm/coding.md` (the list of the test scripts), `docs/llm/pending.md` (How the installation is tested) | a positive and a negative test per check; the script is listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `test_pinned_ids::check` | the assert of the database ids in the loop | the same assert through the helper that `check_db` uses | one place for the assert |
| `utils/all_tests.php` (the call of `csv_leftover_check`) | — | unchanged, the name of the write tests is the default | fewer changes |
| `all_unit_read_tests::run_unit_db_tests` | the 29 object read tests | the call of `run_object_read_tests`, the same tests in the same order | one list for both runs |
| `unit_read/triple_read_tests.php`, `unit_read/value_read_tests.php` | `test_word`, `test_value` (load or create) | `load_word`, `load_value` | a read test never writes; the seed has both rows, so `test.php` gives the same result |
| `docs/llm/pending_prio_2.md` | — | the read tests that the installation check leaves out | coding.md rule 3 |
| `unit_write/a_selected_test.php` | `triple_read_tests` and `value_read_tests` switched off | switched on | the two changed read tests in the next `test_part.php` |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md` | — | the new functions, written by the next test run | generated |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `create/test_pinned_ids.php` (the include of `sql_db`) | `paths::MODEL_DB . 'sql_db.php'` | `paths::DB . 'sql_db.php'` | the include check of the coding rule tests expects for the namespace `cfg\db` the path `paths::DB` (`library::php_path_convert`), like every other include of `sql_db.php`; both consts name the same folder |
| `docs/code_object_name_exceptions.md` | — | `test_pinned_ids: $pin` | regenerated by the test run; follow-up issue 7 |
| `create/test_pinned_ids.php` (`code_id_rows`, `code_id_diff`, `check_db`, the class docblock) | one row per code id, `??` | the rows of each code id as a list, a repeated code id named, no `??`, the docblock names the check of an installed pod | follow-up issues 2 and 7 |
| `unit/install_steps_tests.php` | `$pin`, no test of a repeated code id | `$t_pin`, a code id that the database repeats and one that both repeat named, two rows without code id not; the class docblock names the check of an installed pod | follow-up issues 2 and 7, tests first |
| `create/test_db_load.php` (`code_id_check_of_class`, the docblock of `csv_leftover_check`) | the comment of a sys_log write, the read of the file in the line of the diff, only the write tests named | the comment of the `false` of `file`, the read in a line of its own, the installation tests named too | follow-up issue 7 |
| `test/test_installation.php` | `user::get`, no message for a missing user | `user::load_by_ip` of the admin of the command line, a message for a missing admin | follow-up issue 5 |
| `docs/llm/pending_prio_2.md` | — | `open_db` creates a missing database also for the installation check | follow-up issue 5 |
| `unit/install_steps_tests.php` | the update of the pinned pages as the last step, the steps of install.sh from all its lines | the check of the installed pod as the last step after the update of the pinned pages; each function of install.sh with a step called by `main`, a call switched off found | follow-up: the check at the end of the install, tests first |
| `script/install.sh` | `#testInstallation` switched off, no such function | `testInstallation` (debian and docker) as the last step, its errors counted | follow-up: the check at the end of the install |
| `deploy/ansible/roles/zukunft/tasks/main.yml` | the update of the pinned pages as the last task | the check of the installed pod as the last task of every run, its errors counted | follow-up: the check at the end of the install |
| `test/test_installation.php` | no message without a database, exit code 0 without admin | a message without a database, `job_runner::EXIT_ERROR` if the check could not run | follow-up: the install counts a check that has not run |
| `deploy/ansible/README.md`, `docs/llm/pending.md` ("How the installation is tested"), the comment in `unit_write/a_selected_test.php` | the update of the pinned pages as the last step | the check of the installed pod as the last step | follow-up: the docs of the install |
| `test/test_installation.php` (the load of the admin) | the id decides, the requesting user of the connection not set | the bool of `load_by_ip` decides, the found admin is the requesting user of the connection | follow-up review issue 3 |
| `test/test_installation.php` (the includes) | the `use` of `cfg\const\paths` and the include of `job_runner.php` between the includes and the class `use` lines | the `use` with the other path `use` lines, the include with the other includes | follow-up review issue 6 |

### Lessons learned

- a new include takes the path const that `library::php_path_convert` gives for the namespace of the class, not
  any const of the same folder: `paths::DB` and `paths::MODEL_DB` name the same folder, but only the first passes
  `coding_rule_tests::php_include_tests`
- follow-up: a replaced call is compared for every side effect, not only for its result: `user::get` also set the
  requesting user of the connection, which `load_by_ip` does not
