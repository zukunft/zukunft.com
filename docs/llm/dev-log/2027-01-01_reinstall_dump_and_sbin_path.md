# the reinstall: a dump before the removal of the database, no question for its name and runuser not found (2027-01-01)

On branch `681-ansible-install-show-the-progress-log-the-test-output-and-avoid-the-error-of-ansible-galaxy`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and in case of a ansible reinstall the screen may look like this '... Type the name of the
database to remove it: zukunft ... /var/www/html/script/uninstall.sh: Zeile 148: runuser: Kommando nicht gefunden. the
database zukunft cannot be removed, so its users and /var/www/.env are kept the packages are kept, because the database
is not removed ... zukunft.com uninstall finished with 2 error(s) the pod is not or not completely removed, see the
message above, so it is not reinstalled ...'. Instead of removing the database completely, maybe first an dump export
would be a good idea to be on the save side. And why does the name of the database be asked. It can be assumend that it
is the same that the new installation will be using and other wise there will probably be no issue. And the error
messages '... runuser: Kommando nicht gefunden.' and '... the pod is not or not completely removed ...' seems to be
missleading, because a new install after that seems to be fine."

### Findings of the llm

- `runuser` is in `/usr/sbin`; `su` without `-` on Debian keeps the path of the user, which has no sbin folder, so
  `runSql` of uninstall.sh failed with the exit code 127 and the database was not removed; checked here:
  `PATH=/usr/local/bin:/usr/bin:/bin` finds neither `runuser` nor `a2disconf`
- the same path also skipped silently `a2disconf` and the reload of apache (`command -v a2disconf`, `apache2ctl`, both
  in `/usr/sbin`), and install.sh runs `runuser` too (`runPhp`) and passes its path to ansible
- the two errors of the uninstall were one cause: "the packages are kept, because the database is not removed" was
  counted as a second error
- the next install seemed fine, because the first run had removed the program and a dev install recreates the kept
  database; a test or prod install stops then, because the kept database exists
- install.sh runs the `uninstall.sh` of the installed pod, so an older pod has an uninstall.sh without a new parameter
- `--with-data` removed the database without any copy

### Decisions of the llm

- `addSbinPath` in install.sh and uninstall.sh, called first in their main: adds `/usr/local/sbin`, `/usr/sbin` and
  `/sbin` if missing, so nothing that is found now is replaced
- `dumpDatabase` of uninstall.sh before each `DROP DATABASE`: `pg_dump --format=custom` as postgres (MariaDB:
  `mariadb-dump --single-transaction`) to `/var/backups/zukunft/<name>_<date>_<time>.dump` resp. `.sql`, the folder
  0700 and the dump 0600, because it has the data and the password hashes of the users; a database that does not exist
  needs no dump; each failure has its own message and keeps the database, its users and the .env; the dumps are never
  removed and are listed as kept. The docker volume is still removed without a dump, because its container is already
  stopped at that point, so for docker the plan says "in docker with its volume and without a dump" and the question
  keeps "All data of the pod is lost without a backup." (found by the review)
- the reinstall gives uninstall.sh the name of the database by stdin (without a database "yes"), because the admin has
  confirmed the reinstall already; by stdin and not by a new parameter, so that the uninstall.sh of an older pod works
  too; uninstall.sh shows an answer that it gets without a terminal, so the screen shows what was answered
- "the packages are kept, because the database is not removed" is a message and no error of its own
- the stop of the reinstall says "uninstall.sh has stopped with the error above, so the pod is not reinstalled; start
  install.sh again after the cause is fixed"

## Changes

| file | change | reason |
|---|---|---|
| `script/uninstall.sh` | + `addSbinPath`, `dumpDatabase`, `BACKUP_DIR`; the plan and the question name the dump, but not for docker; an answer without a terminal is shown; the kept packages are no error; the dumps are listed as kept | the failed reinstall, the wish for a dump |
| `script/install.sh` | + `addSbinPath`; `runUninstall` answers by stdin and says what to do after a stop | no question for the name, a clearer stop |
| `docs/install.md` | the reinstall answers the question, the dump and how to read it back with pg_restore resp. mariadb, the dumps are always kept | the docs of the uninstall |
| `src/test/php/unit/install_steps_tests.php` | + the sbin path for a user, not twice for root, the same function in both scripts, called by both mains; + the dump before each drop, only root may read it, named as kept and in the plan and the question, but not for docker; + one error for a database that is not removed, the kept packages still named; + a database whose dump fails is not removed, with an error and without a part of the dump; + the reinstall answers with the name of the database, else with yes; the stubs have `BACKUP_DIR` and `DUMP_EXIT` | a positive and a negative test for each change |

### Checks of the llm

- `run_uninstall`, `run_existing_pod` and `run_ansible` of `install_steps_tests` with a recording stand-in for
  `test_cleanup`: 122 asserts, none failed; with the docker texts of before the review fix the docker uninstall named
  both dump texts, now none
- the same stubbed uninstall with the uninstall.sh of HEAD: no dump, two errors, and the database is removed although
  its dump fails; the new one: two dumps before the drops, one error, the database kept after a failed dump (exit 1)
- `bash -n` of both scripts, lint, no new line over 120, PHPUnit: OK (2310 tests)
- not run: a real `pg_dump` (it needs root for `runuser -u postgres`), `test/test_unit.php` (the developer)

## Blast radius

Every reinstall and every `uninstall.sh --with-data` outside docker: a dump before the removal, which needs the disk
space of the database and stops the removal if it fails; the dumps stay in `/var/backups/zukunft` until the admin removes
them. Every start of install.sh and uninstall.sh gets the sbin folders at the end of its path, which only adds commands
that were not found before. The reinstall with the uninstall.sh of an older pod gets its answer too, but without a dump.

## Unexpected changes

| file | change | reason |
|---|---|---|
