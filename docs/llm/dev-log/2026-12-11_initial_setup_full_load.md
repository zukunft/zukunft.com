# the full load and the pinned pages in the initial setup (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

The task "full load on initial setup" of `docs/llm/pending.md`: "add the full test.php call and the full_load.php to the
ansible initial setup if not yet done. the initial setup should run the update of the pinned pages once after the reset
db, full test.php and full load."

### What exists already

- The ansible role (`deploy/ansible/roles/zukunft`) runs `test/reset_db.php` on the initial install (`setup.yml`) and
  `test/test.php` as its last task if `zukunft_run_tests` is set (`main.yml`), which the role never allows on prod; the
  full load `test/test_full_load.php` and the update of the pinned pages are not part of it.
- `script/install.sh` does the same steps on the server itself ("a change of the install process goes into both",
  `main.yml`): `reset_db.php` in `installZukunft` and `test.php` twice in `testZukunft`, also on prod (a TODO).
- `test/test_full_load.php` runs the unit, the ui and the workflow tests, which write to the database, and then imports
  the base data and the test data, so it is a test script that never runs on prod.
- The database setup of `reset_db.php` already imports the use cases of the pinned views (`USE_CASE_FILES_APPENDED`
  e.g. the example PV installation and the NPP vote), so the update of the pinned pages also works on prod, which has
  neither the tests nor the full load.
- The role clones the program only once (`program.yml`, `update: false`), so the pages of a pod stay until the next
  program update, which writes them again (`server_admin.sh update-program`, `docs/llm/dev-log/2026-12-11_pinned_pages.md`).
- A script that runs on the command line is the passwordless system admin (`user::get`), so the test scripts run
  although the setup has blanked the one-time passwords of the `.env`.

### Decisions of the lead

- The full load runs only on the initial install of a pod that is tested (`zukunft_initial_install` and
  `zukunft_run_tests`), right after `test.php`, because it runs tests and imports test data.
- The update of the pinned pages runs once on every initial install as the last step, after the reset, the tests and
  the full load, also on prod; via `script/server_admin.sh update-pinned-pages` like the program update.
- `install.sh` gets the same two steps after `testZukunft`, with the full load not on prod like the role.
- A unit test without database checks that the role and `install.sh` run the same scripts of the program in the same
  order, ending with the update of the pinned pages, so that a step added to one of them only fails the test.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the full load and the pinned pages in the ansible role | `deploy/ansible/roles/zukunft/tasks/main.yml` | an initial install of a test pod runs reset, tests, full load and pinned pages; of a prod pod reset and pinned pages |
| 2 | the same steps in the install script | `script/install.sh` (a new step after `testZukunft`) | the role and the install script run the same scripts |
| 3 | the docs | `deploy/ansible/README.md`, `docs/install.md`, `docs/llm/pending.md` | the steps of the first install are named |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | — | `unit/install_steps_tests.php` (new): the scripts of the role and of `install.sh`, with a negative for a commented call and one for a script that only one of them runs | coding.md |
| `src/test/php/const/files.php` | — | the paths of the main task file of the role and of `install.sh` | files are consts |
| `unit/all_unit_tests.php`, `utils/test_base.php`, `unit_write/a_selected_test.php` | — | the new test is included, run and selected | `test/test_part.php` |
| the first install of a test pod | about an hour | about two, because the full load runs the unit, ui and workflow tests again | the full load is one script |
| `script/install.sh` | the job scheduler after the tests | the new step `loadZukunft` between the tests and the job scheduler, which keeps its place after every write to the database | the role installs the scheduler before the tests, which the test of the steps does not compare, because it is no script of the program |
| a failed update of the pinned pages | — | stops the initial install as its last step with the message of `bin/pinned_pages.php` | the admin sees e.g. a view that the new database does not have |
| `docs/llm/pending_prio_2.md` | — | the docker install without the two steps, and "test.php recreates the database", which is true only on a dev pod | gaps found on the way |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
