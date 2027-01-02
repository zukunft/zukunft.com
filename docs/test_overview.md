# Overview of the tests

Tests that write to the database run on a development pod, and on a test or prod pod only once, as part of the initial
installation by `script/install.sh` or the ansible role. `test_app` refuses each later run, because the first one saves
the id of its install in the row `initial_tests` of the `config` table. After that a live pod is only checked by the
scripts of the group "check of a live pod". The open points are in `docs/llm/pending.md`, "tests on an installed pod".

Environment:

- **dev**: a development pod
- **install**: once on a new test or prod pod, started by `script/install.sh`
- **live**: a running test or prod pod with the data of users
- **ci**: a temporary machine of GitHub

The durations are from the logs of December 2026 in `docs/llm/exe-log/`; "~" marks an estimate without a measured run.

## Scripts

All scripts are started on the command line, e.g. `php test/test_unit.php`; a web request is refused.

| usage | script | environment | purpose | duration | impact |
|---|---|---|---|---|---|
| **check of a live pod** | `test/test_installation.php` | dev, install, live | pinned ids, rows with a code id, unit tests and the db read tests without test rows | 2 min | none; compares the fixed rows at the end |
| | `test/test_unit.php` | dev, live | all unit tests with a dummy database | 2 min | db: no test row, only a login session and the run time in `system_times` |
| | `bin/pod_check.php` | dev, install, live | each view, start page and short url by http GET | ~5 min | db: only what a visitor causes, e.g. the page cache |
| | `bin/job_check.php` | dev, install, live | the scheduler executes a new job | up to 5 min | db: one job, removed at the end |
| **initial installation** | `test/reset_db.php` | dev, install | set up an empty database; only in dev drop and recreate an existing one | 9 min in dev | db: **dev: all data is lost**; install: the setup data; live: refused |
| | `test/test.php` | dev, install | all tests: unit, read, api, ui, workflow and write | 35 to 65 min | db: test rows, removed at the end; **dev: the database is recreated**; files: expected results if `AUTO_UPDATE_TEST_FILES` is `true` |
| | `test/test_full_load.php` | dev, install of a test pod | unit, ui and workflow tests, then the import of the full setup data; `--data-only` for only the import | 18 min | db: test rows and all base and sample data, which stay |
| **test of a change** | `test/test_part.php` | dev | the tests switched on in `a_selected_test::run` | by selection | db: as the selected tests |
| | `test/test_coding_rules.php` | dev | coding rules, generated docs and html snapshots | ~1 min | db: no test row; files: `docs/translation_findings.md` |
| | `test/test_horizontal.php` | dev | the same functions for all main classes, e.g. fill, api and import | ~1 min | db: no test row |
| | `test/test_unit_ui.php` | dev | the html pages of the frontend | 3 min | db: guest users and log entries by calls of the local pod |
| | `test/test_api.php` | dev | the api of the local pod | ~1 min | db: session and type cache |
| | `test/test_workflow.php` | dev | the url workflows, e.g. add, change and delete a word | 6 min | db: test rows, removed at the end |
| | `test/test_group.php` | dev | one group of the db read tests; started by `test.php` | ~1 to 5 min | db: only the group `system` writes test rows |
| **new ids after a change of the seed data** | `test/test_re_pin.php` | dev | unit tests, new database and the full import to update the pinned ids | ~20 min | db: **all data is lost**; files: `list.csv` and api files if `AUTO_UPDATE_TEST_FILES` is `true` |
| | `test/reset_db_forced.php` | dev | `reset_db.php` after a change of the config table | ~9 min | db: **all data is lost** |
| **tools** | `test/json_validation.php` | dev | check the import json files | ~1 min | files: `docs/json_findings.md` and the versions in the json files |
| | `test/merge_json.php` | dev | merge two import json files | seconds | files: the merged json |
| | `test/sync_sql_sequences.php` | dev | set the sequences of the database to the highest id | seconds | db: the sequences |
| | `test/create_passwords.php` | any | random passwords with their hash for the `.env` | seconds | none |
| | `test/test_const.php` | | no test: the start settings that the other scripts include | | |
| **pull request on GitHub** ([build process](build_process.md)) | `.github/workflows/db-tests.yml` | ci | `reset_db.php`, `test_unit.php` and `test_coding_rules.php` for `develop`, `release` and `master` | ~10 to 15 min | none; uses a temporary database |
| | `.github/workflows/full-tests.yml` | ci | `reset_db.php` and `test.php` for `develop`, `release` and `master` | ~30 min | none; uses a temporary database |
| **without a pod** | `vendor/bin/phpunit` | ci, dev | the PHPUnit tests of `src/test/php/PHPUnit/`, which also the unit tests start | ~seconds | none |
| | `.github/workflows/ci.yml` | ci | syntax of all files, json files and PHPUnit | ~minutes | none |
| | `.github/workflows/phpstan.yml` | ci | static analysis with `phpstan.neon` | ~minutes | none |
| | `bin/wikidata_ref_check.php` | dev | the wikidata refs of the import json files | ~minutes | none; reads wikidata |
| | `bin/test_timing.php`, `bin/test_timeouts.php` | dev | the slowest sections and the timeouts of a saved test log | seconds | files: `docs/test_timeouts.md` |
| | `bin/code_test_coverage.php`, `bin/code_user_message_exceptions.php`, `bin/test_differences.php`, `bin/test_object_overview.php`, `bin/math_functions.php` | dev | reports about the tests | ~seconds | files: the report in `docs/` |

## Test groups in `src/test/php/`

| folder | purpose | database | started by |
|---|---|---|---|
| `unit` | functions without a database | none | `test.php`, `test_unit.php`, `test_installation.php`, `test_full_load.php`, `reset_db.php` in dev, `test_re_pin.php` |
| `unit_read` | load from the database | read, some with test rows | `test.php`, `test_group.php`; the part without test rows by `test_installation.php` |
| `unit_api` | api calls | read | `test.php`, `test_api.php` |
| `unit_ui` | html pages | read by calls of the local pod | `test.php`, `test_unit_ui.php`, `test_full_load.php` |
| `unit_workflow` | the pages of a url workflow | read | `test.php`, `test_workflow.php`, `test_full_load.php` |
| `unit_write_workflow` | the same workflows with saving | write | `test.php`, `test_workflow.php`, `test_full_load.php` |
| `unit_write` | save, change and delete objects, imports | write | `test.php` |
| `PHPUnit` | standalone classes | none | `vendor/bin/phpunit` and each script that starts `unit`; without the dev dependencies of composer, e.g. on a pod, only a warning |

`test_part.php` can start the tests of each folder.
