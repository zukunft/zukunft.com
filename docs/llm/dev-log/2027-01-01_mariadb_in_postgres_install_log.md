# the tasks of mariadb in the log of a postgres install by ansible (2027-01-01)

On branch `681-ansible-install-show-the-progress-log-the-test-output-and-avoid-the-error-of-ansible-galaxy`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and if in the installation postgres is selected as the main database, the MariaDB/MySQL
parameters does not need to be asked and I guess the MariaDB does not need to be installed. Ths log of the ansible
installtion looks like the MariaDB is installed and if this is needed, the user should be informend why."

### Findings of the llm

- the `MYSQL_*` keys are already not asked for postgres: `askPlaceholders` of `script/set_env.sh` skips the keys of
  the other database (`isUnused`), tested by "... which asks only for the password of the selected database" of
  `install_steps_tests::run_install_questions`
- mariadb is already not installed for postgres: `zukunft_server_packages` has `mariadb-server` only for
  `zukunft_db: mariadb`, and each task of mariadb has `when: zukunft_db == 'mariadb'`
- the log of 2027-01-01 (`docs/llm/exe-log/2027-01-01_ansible_log.txt`) shows the names of the five tasks of mariadb,
  all with "skipping", e.g. "Ensure the zukunft mariadb database exists", which looks like an install of mariadb
- `php-mysql` is installed also for postgres (role and install.sh) and is needed: the unit tests, which the check of the
  installed pod runs (`test/test_installation.php`), extend `mysqli_result` and use `MYSQLI_BOTH`
  (`sql_tests::mysql_stub`), which php knows only with the mysqli extension
- the collection `community.mysql` of `requirements.yml` needs no download on Debian, because its ansible package has
  it ("Nothing to do" in the log)

### Decisions of the llm

- each task of mariadb ends its name with ", skipped for postgres" instead of hiding the skipped tasks
  (`display_skipped_hosts`), because that would also hide the other skipped tasks, and the log should show more
- the settings at the start of the log (the task "Show the settings of this install") say that no mariadb is installed
  and why php-mysql is, resp. that no postgres is installed for mariadb
- `php-mysql` is kept, with the reason as a comment in the defaults of the role and in install.sh, and a test that
  keeps it in the packages of every database, but not the server of mariadb

## Changes

| file | change | reason |
|---|---|---|
| `deploy/ansible/roles/zukunft/tasks/database.yml`, `setup.yml` | the five tasks of mariadb end with ", skipped for postgres" | the log looked like an install of mariadb |
| `deploy/ansible/roles/zukunft/tasks/main.yml` | + a line of the settings: no mariadb, and why php-mysql | the user is told why |
| `deploy/ansible/roles/zukunft/defaults/main.yml`, `script/install.sh` | + a comment why php-mysql is installed also for postgres | so it is not removed as unneeded |
| `deploy/ansible/README.md` | + what a postgres install asks, installs and shows of mariadb | the same for the admin |
| `src/test/php/unit/install_steps_tests.php` | + php-mysql in the packages of the role, but not mariadb-server; + each task only for mariadb says that it is skipped for postgres, and a sample without it is found; + `role_tasks`, `flat_tasks`, `mariadb_names_without_skip`, `ANSIBLE_RESCUE` | a positive and a negative test |

### Checks of the llm

- the new helpers in a scratch script: 104 tasks of the role, 5 with the mariadb condition, none without the end of
  the name; the task files of HEAD name all five; the sample is found; php-mysql in the packages, mariadb-server not
- the yaml of the changed files parses, `bash -n script/install.sh` passes, the new line of the settings rendered by
  jinja2 for postgres and for mariadb
- PHPUnit: OK (2310 tests); not run: `test/test_unit.php` with `install_steps_tests` (the developer)

## Blast radius

The names of five tasks of the role, which no test, no script and no playbook names (install.sh reads only the log
path of a task name); one more line in the settings debug output, which starts with no number and names no error, so
the error count of install.sh and of the role is unchanged; comments; tests.

## Unexpected changes

| file | change | reason |
|---|---|---|
