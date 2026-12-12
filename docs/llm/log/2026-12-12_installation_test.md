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

### Lessons learned

- a new include takes the path const that `library::php_path_convert` gives for the namespace of the class, not
  any const of the same folder: `paths::DB` and `paths::MODEL_DB` name the same folder, but only the first passes
  `coding_rule_tests::php_include_tests`
