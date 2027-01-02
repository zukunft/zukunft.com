# Installation

At the moment only the [development installation](../README.md) is recommended.

## Fix development installation:

If you get errors or the message "Only admin users are allowed to reset the database" and the database does not you contain any relevant data the best is probably to recreate the database:

   ```bash
   sudo -u postgres psql -d postgres -U postgres -c "DROP DATABASE zukunft;"
   ```
   ```bash
   sudo -u postgres psql -d postgres -U postgres -c "CREATE USER zukunft WITH PASSWORD 'zukunft';"
   ```
   ```bash
   sudo -u postgres psql -d postgres -U postgres -c "CREATE DATABASE zukunft WITH OWNER zukunft ENCODING 'UTF8';"
   ```
   ```bash
   php /var/www/html/test/reset_db.php
   ```

If you get the message that the database cannot be accessed one solution could be to reassign the owner:
   ```bash
   sudo -u postgres psql -d postgres -U postgres -c "ALTER DATABASE zukunft OWNER TO zukunft ENCODING 'UTF8';"
   ```
   ```bash
   php /var/www/html/test/reset_db.php
   ```

To run all build in tests on a dev pod start from bash
   ```bash
   php /var/www/html/test/test.php
   ```

To check open the frontpage again at [localhost/http/view.php]()


## Production installation (to be reviewed):

A pod with many users runs on several layers of servers, see [server structure](server_structure.md).

To install a test pod (release branch) or a prod pod (master branch) on Debian 13 from another
computer, use the ansible playbooks in [deploy/ansible](../deploy/ansible/README.md); on the server
itself `script/install.sh` does the same steps. Both end with the result e.g. "zukunft.com installation finished
with 3 error(s)", which counts the failed steps and the "test errors" and "internal errors" of the summary of
the tests, because the test scripts end without an error code; a test script without this summary is one error; the lines
with ERROR or in red above name them.

`script/install.sh` shows only its steps, the questions and the errors with the last lines of their output and repeats the
errors in its last message, a failed command with its line in the script and its last error with the line in the log. Every
10 seconds it updates one line with the time since the last message and the last line of the output; ansible writes the
output of a script only at its end, so until then this line has the name of the task or, for `test/test.php` and
`test/test_full_load.php`, the last line of their log on the pod. The complete output is in
`/var/log/zukunft/install.log`, which only root can read and which a further install continues. Both keep the pod
awake with `systemd-inhibit` while `test/test.php`, `test/test_installation.php` and `test/test_full_load.php` run,
because after a sleep php has removed the session of the web tests; without it, e.g. in a container, the log says that
the pod may sleep.

Only a dev pod can reset its database: a reset needs `ENV=dev` in the `.env` and `dev` in the row `environment` of the
`config` table, which the setup writes. On a test or prod pod `script/install.sh` stops if the database exists, and the
ansible role and `test/reset_db.php` stop if it has any table, so the admin has to remove a broken setup by hand.

On a test or prod pod the tests that write test rows run only once, as part of the initial install: `test/test.php` and,
only on a test pod, `test/test_full_load.php`. `script/install.sh` gives only its own processes the id of the install
(`INITIAL_TESTS_ID`), and the first test saves it in the row `initial_tests` of the `config` table, so each later start is
refused. A live pod is checked with `test/test_installation.php` or `test/test_unit.php`
([overview of the tests](test_overview.md)).

`script/install.sh` also stops before any change if `WWW_ROOT` has other files than the default page of apache or if
`ZUKUNFT_GIT_DIR` exists and they are not from zukunft.com, also on a dev pod.

If it finds the `.env` and the program of an installed pod, it asks first:

- `upgrade` (default): runs `script/server_admin.sh update-program`, in docker the steps of
  [Docker](#docker-installation), and then the check of the pod. All data and settings are kept. A pod whose install has
  stopped needs a `reinstall`
- `reinstall`: asks all questions of a new install with the values of the `.env` as default, an empty answer also keeps an
  existing password. Then it starts `uninstall.sh --with-data` and gives it the name of the database as the answer,
  because the new pod uses the same database. The uninstall saves each database to `/var/backups/zukunft` and removes
  the pod with all its data, and the install sets up the pod again. The `.env` is kept. Without
  `/var/lib/zukunft/installed_pod` it removes only a dev pod: all files in `WWW_ROOT`, `ZUKUNFT_GIT_DIR` and the
  containers with their data. A postgres database on the server is then only replaced by a dev install with postgres and
  stays after an install with `docker`. A test or prod pod it does not remove

If it finds the program or its git folder, but no `.env`, e.g. after a stopped install, it asks whether to remove this old
installation and reinstall it. The default is `no`, which stops without a change.

With `--host` there is no such question. The install asks only for the database and the environment, with the values of
the `.env` of the checkout beside `install.sh` as default, and uses its other settings as they are. It stops if `dev` is
selected for the `.env` of a test or prod pod.

To install this version 0.0.3 use a LAPP / LAMP server (https://wiki.debian.org/LaMp) and
1) copy all files to the www root path (e.g. /var/www/html/)
2) copy all files of bootstrap 4.1.3 or higher to /var/www/html/external_lib/bootstrap/4.1.3/
3) copy all files of fontawesome to /var/www/html/external_lib/fontawesome/
4) create a user "zukunft_db_root" in Postgres (or MySQL) and remember the password
5) change the password "xxx" in .env with the password used in 2)
6) run the script "src/test/reset_db.php" local on the server and if the result is 0 test errors 0 internal errors delete the script
7) test if the installation is running fine by running "test/test_installation.php" in a terminal on the server

## Uninstall

`script/uninstall.sh` removes a pod of `install.sh` or of the ansible role from the server on which it is started. It
shows what it will remove and asks before the first change:

```bash
sudo /var/www/html/script/uninstall.sh
sudo /var/www/html/script/uninstall.sh --with-data
```

After a stopped install without the script in the web root or for the kept data download only `uninstall.sh` like
`install.sh` and start it with `sudo bash uninstall.sh`.

The install writes from its first step on what may be removed:

- `/var/lib/zukunft/installed_packages`: the packages that were not installed before. The uninstall stops before any change
  if apt would also remove another package e.g. one that the admin has added and that needs `php-cli`; delete the needed
  package from the list to keep both. A pod without this list keeps all packages
- `/var/lib/zukunft/installed_pod`: the type of the install, the paths and the names of the database and its user

| | `uninstall.sh` | `uninstall.sh --with-data` |
|---|---|---|
| `WWW_ROOT`, `ZUKUNFT_GIT_DIR`, `/var/log/zukunft` | removed | removed |
| the rules of apache and sudo, the `zukunft-jobs` units, the `safe.directory` of git | removed | removed |
| the docker containers of the pod | removed | removed |
| the packages of the list | removed, but not the database server | removed, but not the server of another database |
| the database (in docker its volume), `<name>_old` of `copy_prod_db.sh` and the database users | kept | removed |
| a dump of each removed database in `/var/backups/zukunft`, not in docker | - | written before the removal |
| the `.env` and `/etc/zukunft/db_setup.env` | kept | removed |

`--with-data` needs the name of the database as confirmation. Before it removes a database it saves it to
`/var/backups/zukunft/<name>_<date>_<time>.dump` (MariaDB: `.sql`), which only root may read, and it keeps the database if
the dump fails. `pg_restore -d <name> <dump>` as the user postgres reads a dump into an empty database, and
`mariadb <name> < <dump>` as root a `.sql` dump of MariaDB. The docker volume is removed without a dump. The next install
uses the values of a kept `.env` as default; from a dev to a dev pod it recreates the kept database, else it stops because
the database exists.

Always kept are `sudo`, a web root that is not the program of the install, the copies of a replaced `.env`, the dumps in
`/var/backups/zukunft`, the files of the import of 0.0.2 and the settings of the removed packages in `/etc`.

## Upgrade from 0.0.2

Only once, for the first prod installation of the release 0.0.3: the direct install and the ansible role import the files
of `~/zukunft_0_0_2_data/` on the computer where the install is started in `~/`. Docker has no import of 0.0.2.

- `zukunft_v0.0.2_users.json` and e.g. `zukunft_v0.0.2_data_justus.json`, created by `php bin/convert_v0.0.2.php --out=...`
- `zukunft_v0.0.2_user_hash.csv` with the new passwords; every other user sets a new one by the password reset:
```csv
user_name,password_hash
justus,$2y$12$...
```
A hash is created with `php -r 'echo password_hash(readline("password: "), PASSWORD_BCRYPT), PHP_EOL;'`, the password has
8 to 72 characters.

The import changes the names to small letters, but not proper names and symbols, and uses the existing words and triples.

Delete the folder after the check of the new pod, because it holds personal data.

## Environment file (.env) location

The `.env` file holds the deployment secrets (database credentials, the initial login passwords,
the server-admin hashes). `src/main/php/cfg/const/env.php` looks for it in two places, in order:

1. one level **above** the web root: `<ROOT_PATH>/../.env`
2. the web root itself (fallback): `<ROOT_PATH>/.env`

`ROOT_PATH` is `__DIR__ . '/../'` from each entry point (`http/const.php`, `test/test_const.php`, …),
so it always resolves to the docroot / repo root with a trailing slash.

On a real **test / prod** server `script/install.sh` copies `.env` to the parent
(`${WWW_ROOT%/}/../.env`), so the secrets sit outside the web-served tree and cannot be downloaded
even if the web server ever ignores `.htaccess`; being outside the git working tree the file also
survives the git-based program update. `install.sh` additionally blanks the one-time login
passwords (`ADMIN_PW`, `CO_ADMIN_PW`, `USER_PW`, `CO_USER_PW`) in that `.env` right after the
initial users have been created (they are stored bcrypt-hashed in the database); the database
connection passwords are kept because the app needs them, and the database admin passwords for a later setup
of the database e.g. with `DB_SETUP=true`. For the login of the web tests the install gives `ADMIN_PW` only to the
process of the tests by its environment, never to the log; the program uses it only on the command line and only if the
`ADMIN_PW` of the `.env` is empty.

The names `ADMIN_USER`, `CO_ADMIN_USER`, `USER_NAME` and `CO_USER_NAME` must not start with `zukunft.com`, because a
system user, which is each user with such a name or with a profile above the admin (id 12), never logs in by the login
view, the activation link or the password reset (`user::can_login`). The server admin page is not affected.

`install.sh` starts with the first `.env` that it finds and names it: the one of the installed pod
(`/var/lib/zukunft/installed_pod`), the one above the web root, the one in the web root, then the one of a checkout beside
`install.sh` (`zukunft.com/.env`); with `--host` only the one of the checkout. The missing keys are added from
`.env.example`, but by `set_env.sh` never `OS`, `DB`, `ENV`, `BRANCH` and `ZUKUNFT_ALLOW_SETUP`, because e.g. `ENV=dev`
would recreate the database of a prod pod. Before a `.env` is replaced it is copied to e.g.
`/var/www/.env.2026-12-31_235959`, which only root can read; remove the copy by hand if its passwords are not needed any
more.

`install.sh` needs no other file: it clones the program directly to `WWW_ROOT`, for `ansible` to the folder `zukunft.com`
beside it. As its last message it repeats the settings with the created passwords in clear text, also after a stop. The
passwords are only on the screen and not in `install.log`, so do not write the output of the terminal to a file that others
can read.

For **dev / docker** no parent `.env` is created, so the fallback applies and `.env` stays in the
repo / docroot. Example resolution:

| Context | ROOT_PATH | parent checked first | actually used |
|---|---|---|---|
| CLI / IDE / tests (run from the repo) | `/home/timon/PhpstormProjects/zukunft.com/` | `/home/timon/PhpstormProjects/.env` (missing) | `/home/timon/PhpstormProjects/zukunft.com/.env` |
| HTTP served by Apache from `/var/www/html` | `/var/www/html/` | `/var/www/.env` (missing) | `/var/www/html/.env` |
| test / prod after `install.sh` (docroot `/var/www/html`) | `/var/www/html/` | `/var/www/.env` (present) | `/var/www/.env` |

Note: the repo `.env` and a served copy (e.g. `/var/www/html/.env`) are separate files and can drift.
To make dev also use a parent-dir `.env`, place one at the parent path (e.g.
`/home/timon/PhpstormProjects/.env`) and it takes precedence over the docroot copy.

The program-update script `script/update.sh` (run by the server-admin page to pull new code) reads
`SOURCE_REPO_URL` and `BRANCH` from the `.env` using the **same** parent-first, docroot-fallback
lookup, so it keeps working after `.env` has moved above the web root. Any other reader of `.env`
must use the same order; do not hard-code `<web root>/.env`.

## Database users

On a test or prod pod with postgres the tables belong to an own database user:

| database user | rights | used by |
|---|---|---|
| `zukunft_setup` | owner of the database and of all tables | the setup and the database upgrade |
| `zukunft` (`PGSQL_USERNAME`) | read, insert, update and delete of rows | everything else |

So a bug of the program can never drop, empty or change a table. `script/install.sh` and the ansible role create both
users. The login of `zukunft_setup` is only in `/etc/zukunft/db_setup.env`, which only root can read, and never in the
`.env`. The rights are in `src/main/resources/db/setup/postgres/db_grants.sql` and set by each setup and upgrade.

Without `/etc/zukunft/db_setup.env` the user of the `.env` is the owner of the tables, e.g. on a dev pod, with docker
and with mariadb.

A page request never upgrades the database. This is done by `script/server_admin.sh upgrade-database` and at the end of
`script/server_admin.sh update-program`, on a dev pod by `php server_admin/db_upgrade.php`.

Change an existing pod first in test, then in prod. A database without the user of the cached pages needs this column
before all other steps, as root:

```bash
runuser -u postgres -- psql -d zukunft -c "ALTER TABLE db_cache_pages ADD COLUMN IF NOT EXISTS user_id bigint DEFAULT NULL"
```

To add the setup user to an existing pod, as root after a backup of the database:

```bash
install -d -m 0755 /etc/zukunft
install -m 0600 /dev/null /etc/zukunft/db_setup.env
pw=$(openssl rand -hex 32)
printf 'PGSQL_SETUP_USERNAME=zukunft_setup\nPGSQL_SETUP_PASSWORD=%s\n' "$pw" > /etc/zukunft/db_setup.env
runuser -u postgres -- psql -d zukunft -v ON_ERROR_STOP=1 --single-transaction <<EOF
CREATE USER zukunft_setup WITH PASSWORD '$pw';
ALTER DATABASE zukunft OWNER TO zukunft_setup;
REASSIGN OWNED BY zukunft TO zukunft_setup;
ALTER ROLE zukunft NOCREATEDB;
EOF
/var/www/html/script/server_admin.sh upgrade-database
```

Until the upgrade is done, the pod cannot read its database. The way back is `REASSIGN OWNED BY zukunft_setup TO zukunft`
and the removal of `/etc/zukunft/db_setup.env`.

### Cache, read and admin user

A pod with a setup user can have three more database users. Each is used only if the `.env` has a password for it:

| database user | password in the `.env` | rights | used by |
|---|---|---|---|
| `zukunft_cache` | `PGSQL_CACHE_PASSWORD` | read the cached pages without login, the ids of the views and `ip_ranges` | each page request without login, if the page is cached |
| `zukunft_read` | `PGSQL_READ_PASSWORD` | read without the sessions and the ip, email, mobile number, official id and logon fields of the users | each page and api request until its first write |
| `zukunft_admin` | `PGSQL_POD_ADMIN_PASSWORD` | as `zukunft`, plus the types, `config`, `ip_ranges` and the user profiles admin and system | requests of an admin, scripts and the job runner |

A statement that is not only reading connects again as `zukunft`. A user is found by the ip with the sql function
`user_ids_by_ip`, which has the rights of the owner. A trigger on `users` refuses the profiles admin and system for all
other database users. The rights are in `db_grants_cache.sql`, `db_grants_read.sql` and `db_grants_admin.sql`.

The cached pages without login are in the view `db_cache_pages_public`. It is empty as long as visitors may change data
(`config.yaml`, pod > permissions > database change > ip user > allowed). A page that is read by `zukunft_cache` is part
of the access log of the web server, but not of the user log and the system times.

A visitor cannot change data, with one exception: the first request of a new ip that is not answered by `zukunft_cache`
adds a row to `users` with its change log, because the limits and the user log are counted per ip. The requests of the pod
itself e.g. from `::1` use the fixed user `localhost`.

`script/install.sh` and the ansible role (`vault_db_cache_password`, `vault_db_read_password`,
`vault_db_pod_admin_password`) create the users that have a password. To add them to an existing pod with a setup user,
as root:

```bash
cache_pw=$(openssl rand -hex 32)
read_pw=$(openssl rand -hex 32)
admin_pw=$(openssl rand -hex 32)
runuser -u postgres -- psql -v ON_ERROR_STOP=1 --single-transaction <<EOF
CREATE USER zukunft_cache WITH PASSWORD '$cache_pw';
CREATE USER zukunft_read WITH PASSWORD '$read_pw';
CREATE USER zukunft_admin WITH PASSWORD '$admin_pw';
EOF
printf 'PGSQL_CACHE_PASSWORD=%s\nPGSQL_READ_PASSWORD=%s\n' "$cache_pw" "$read_pw"
printf 'PGSQL_POD_ADMIN_PASSWORD=%s\n' "$admin_pw"
```

Set the three lines in the `.env` of the pod and run at once `script/server_admin.sh upgrade-database`, because the users
have no rights before. A changed `POD_NAME` is saved by the next run of the job runner, because a page request cannot
change `config`.

To check the users of a pod:

1. check in the log of the install or on a dev pod with `test/test.php` that "rights of the database users" names no
   missing user
2. open some pages without login, as a normal user and as an admin
3. check that the `sys_log` has no "permission denied"

A change of these rights is tested with `test/test_unit.php` and `test/test.php`, once without and once with the three
passwords.

A missing right is written to the system log with the database user and the table. The way back is to empty the three
passwords in the `.env` and to run `script/server_admin.sh upgrade-database`.

The change log and the system log can contain an email or an ip and are readable for `zukunft_read`.

## Docker Installation

Recommended only for dedicated pod servers due to potential security issues ( https://wiki.debian.org/Docker )

For a quick and easy setup, you can use Docker to run the application. This method ensures consistent environments and easy deployment.

Prerequisites:
- Docker Engine installed on your system
- Docker Compose installed on your system

Steps:
1. Clone the repository:
   ```bash
   git clone -b release https://github.com/zukunft/zukunft.com.git
   cd zukunft.com
   ```

2. (Optional) Create a `.env` file to customize app credentials:
   You can specify app and adminer custom ports if 8080 and 8081 are allocated in
   your system
   ```env
   APP_SERVICE_PORT=8080
   ADMINER_SERVICE_PORT=8081
   PGSQL_HOST=db
   PGSQL_PORT=5432
   PGSQL_DATABASE=zukunft
   PGSQL_USERNAME=zukunft
   PGSQL_PASSWORD=your_secure_password
   PGSQL_ADMIN_USERNAME=postgres
   PGSQL_ADMIN_PASSWORD=admin_password
   # without it ssl is off for a database on the same host and "prefer" for any other host
   # PGSQL_SSLMODE=require
   ```
   The container mounts this `.env` read-only and its php reads it as `www-data`, so the `.env` on the host is
   `0640` with the owner `root` and the group id `33` (`www-data` of the container), e.g.
   `chown root:33 .env && chmod 0640 .env`, and `docker compose` runs as root, which reads its variables.

3. Start the application without the job runner:
   ```bash
   docker compose up -d --scale jobs=0
   ```

4. Initialize the database, load the initial data (not on prod) and write the pages of the pinned views (first time only):
   ```bash
   docker compose exec app install -d -o www-data -g www-data -m 0750 /var/www/html/cache
   docker compose exec app install -m 0640 -o www-data -g www-data /dev/null /var/www/html/error.log
   docker compose exec -u www-data app php /var/www/html/test/reset_db.php
   docker compose exec -e INITIAL_TESTS_ID="$(openssl rand -hex 16)" -u www-data app php /var/www/html/test/test_full_load.php
   docker compose exec app bash /var/www/html/script/server_admin.sh update-pinned-pages
   ```

5. Start the job runner:
   ```bash
   docker compose up -d jobs
   ```

6. Access the application:
    - Main application: http://localhost
    - Test page: http://localhost/test/test.php

`script/install.sh` with the answer `docker` runs all these steps and removes the login passwords from the `.env`.

The Docker setup includes:
- PHP 8.4 with Apache
- PostgreSQL 17, as Debian 13
- All required PHP extensions (pgsql, yaml, curl)
- Automatic database configuration
- Volume persistence for database data
- the service `jobs`, which runs `bin/job_runner.php` at the start of each minute like the systemd timer of the Debian install

Differences to the Debian install:
- the server admin page cannot update the program, upgrade the database or write the pinned pages, because the
  container has no sudo and the git repository is outside of it; instead run `script/update.sh` on the host and
  `docker compose exec app bash /var/www/html/script/server_admin.sh upgrade-database` or `update-pinned-pages`
- a database volume of PostgreSQL 14 does not start with PostgreSQL 17: save it with `pg_dumpall` before the update
  and restore it into the new volume

To stop the application:
```bash
docker compose down
```

To view logs:
```bash
docker compose logs -f
```

## Target installation

In the final version the installation on debian should be

sudo apt-get install zukunftcom

with the options

-p for python (php if not set)
-j for java / jvm based version
-c for C++ / rust based version

After "zukunftcom start" a message should be shown including the pod name. Every critical event,
such as the connection to other pods, should be shown in the console
and beginning with an increasing minute based interval,
but at least once a day a status message should be shown with the system usage and a summery if the usage.


## Pod Installation

To install a pod on a server a solution is to use the
docker installation that will be created (see issue #134)

