# the result at the end of the install (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

The task "install script" of `docs/llm/pending.md`: "add at the end of the installation script execution a message
that the script has been finished successfully or with x errors. Similar for the Ansible installation."

### What exists already

- `script/install.sh` runs its steps one after the other and shows a failed step only in its own output, in red if the
  script names it; nothing counts the errors, so after the long output of the tests the admin cannot see whether the
  install worked. A missing PHP 8.4 and a missing systemd stop the script with `exit 1`.
- The php scripts of the install (`test/reset_db.php`, `test/test.php`, `test/test_full_load.php`) end with the exit
  code 0 also after an error; only their summary names the errors, e.g. "3 test errors" and "2 internal errors"
  (`test_base::dsp_result`). `install.sh` has two TODOs "check result and create warning if it does not end with 0 test
  errors 0 internal errors". `reset_db.php` writes the summary only on a dev pod.
- `install.sh` runs `test.php` twice, because the first run has errors (TODO Prio 2 in `testZukunft`).
- The ansible role (`deploy/ansible/roles/zukunft/tasks/main.yml`) stops at the first failed task and ends with the
  recap of ansible (`failed=1`), which does not name the errors of the summary of the php scripts.
- `unit/install_steps_tests.php` compares the scripts of the program that the role and `install.sh` run: it reads the
  top level tasks of the role and the lines of `install.sh` that start with a call of a script of the program.

### Decisions of the developer (2026-12-11)

1. the errors are the failed commands, the red messages and a stop of the install, plus the "N test errors" and
   "N internal errors" of the summary of the php scripts, but of `test.php` only of the last run, because the first
   run is known to have errors
2. the ansible role also ends with the message if a task fails: the tasks go into one block, whose rescue names the
   failed task and fails the play as before

### Decisions of the lead

- `install.sh` counts from the confirm of the intro on, because the CTRL+C of the intro keeps the database and is no
  error; a failed command is counted by an `ERR` trap, once also if it is the last command of a step, which bash
  reports again for the call of the step (`countFailedCommand`); a red message after which the install goes on by the new
  `showError`, and a stop (e.g. `exit 1` or a CTRL+C) once by the `EXIT` trap, which writes the last message: "finished
  successfully", "finished with x error(s)" or "stopped with x error(s)"
- a php script of the install runs via the new `runAndCountErrors`, which shows its output while it runs, keeps it in a
  temporary file and adds the errors of its summary and its exit code
- `DROP DATABASE IF EXISTS` and `apt-get update` and `apt-get upgrade` as two commands, because else every first install
  counts the failed drop of a database that does not exist yet, and bash does not count a failed command before `&&`
- the role reads the summary of the three php scripts from their registered output with the same pattern as the unit
  test, so a renamed summary line fails the test instead of letting every install end "finished successfully"

### Follow-up request of 2026-12-12

"fix the issues 1 to 5" of the review of the uncommitted changes; for this feature:

- issue 1: a second install of `install.sh` failed on `CREATE USER` of the existing database user, which the new error
  count counts, so every second install ended with "finished with 1 error(s)"; now `install.sh` asks `pg_roles` first
  and creates the user only if it does not exist, else it sets the password of the `.env`, like the role does with
  `community.postgresql.postgresql_user` (`database.yml`), so that the pod can log in also with a changed password
- issue 2: both log files are staged in an older version; `git add` is a step of the developer (coding.md)
- issue 4: the comment of the first test run of `install.sh` said "the errors are not counted", but only the errors of
  its summary are not counted, an exit code other than 0 is counted by the `ERR` trap

### Second follow-up request of 2026-12-12

"fix the issues 1 to 9" of the second review of the uncommitted changes; for this feature:

- issue 7: `install_steps_tests::creates_user_unchecked` compared only the first `CREATE USER` with the first question
  (coding.md rule 3), so a second creation without its own question passed; the `ALTER USER` of a second install had
  no test
- issue 8: the question of `install.sh` for the database user was a line of 127 chars

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the result at the end of `install.sh` | `script/install.sh` | the last line says "finished successfully", "finished with x error(s)" or "stopped with x error(s)" |
| 2 | the result at the end of the ansible role | `deploy/ansible/roles/zukunft/tasks/main.yml`, `tasks/setup.yml` | the last task says "finished successfully" or "finished with x error(s)", a failed task "stopped with x error(s) in the task …" |
| 3 | the tests and the docs | `unit/install_steps_tests.php`, `utils/test_base.php`, `docs/install.md`, `deploy/ansible/README.md` | the summary lines that the install reads are fixed by a test |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | — | `install_steps_tests`: the errors of a summary are counted, a timeout line and an error text with a number are not, and `install.sh` and the role use the pattern | coding.md |
| `utils/test_base.php` (`dsp_result`) | the texts " test errors" and " internal errors" | the consts `SUMMARY_TEST_ERRORS` and `SUMMARY_INTERNAL_ERRORS` | the test builds the summary with them |
| `unit/install_steps_tests.php` (`role_steps`, `INSTALL_SCRIPT_PATTERN`) | the top level tasks of the role, a line that starts with the call of the script | also the tasks of a block, and a call via `runAndCountErrors` | else the role and `install.sh` have no steps any more |
| `deploy/ansible/roles/zukunft/tasks/main.yml` | the tasks at the top level | the same tasks indented in one block | the rescue of the block |
| the first install with `install.sh` | ends after the job scheduler without a message | ends with the result, on a dev pod often "finished with x error(s)" until the errors of the tests on a new pod are fixed | decision 1 |
| `docs/llm/pending.md` | the task "install script" | unchanged | the developer removes the item |
| `docs/llm/pending_prio_2.md` | — | the errors of the install that no summary line names: the reset on a test or prod pod and the import of the full load | coding.md rule 3, the gap of the count |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `unit/install_steps_tests.php` (`run`, new `creates_user_unchecked`, `INSTALL_USER_CHECK`, `INSTALL_USER_CREATE`, `SAMPLE_USER_CREATE`) | — | `install.sh` asks for the database user before it creates it, and a script that creates the user without asking is found | follow-up of 2026-12-12, issue 1, tests first |
| `script/install.sh` (`installAndConfigurePostgresql`) | `CREATE USER` on every install | `CREATE USER` only if `pg_roles` has no user of the name, else `ALTER USER` with the password of the `.env` | follow-up of 2026-12-12, issue 1 |
| `script/install.sh` (`testZukunft`) | "the errors are not counted" | "the errors of its summary are not counted" | follow-up of 2026-12-12, issue 4 |
| `unit/install_steps_tests.php` (`creates_user_unchecked`, new `updates_user_password`, `INSTALL_USER_PASSWORD`, `SAMPLE_USER_CREATE_TWICE`) | the first `CREATE USER` compared with the first question | every `CREATE USER` with a question of its own since the creation before it, and the `ALTER USER` after the question tested | second follow-up of 2026-12-12, issue 7, tests first |
| `script/install.sh` (`installAndConfigurePostgresql`) | the question in a line of 127 chars | the query in the local `user_query` | second follow-up of 2026-12-12, issue 8 |
