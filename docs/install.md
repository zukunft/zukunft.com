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

To run all build in tests start from bash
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
the tests, because the test scripts end without an error code; the lines with ERROR or in red above name them.

Only a dev pod can reset its database: a reset needs `ENV=dev` in the `.env` and `dev` in the row `environment` of the
`config` table, which the setup writes. On a test or prod pod `script/install.sh` stops if the database exists, and the
ansible role and `test/reset_db.php` stop if it has any table, so the admin has to remove a broken setup by hand. On a
prod pod no test script runs that writes test rows.

To install this version 0.0.3 use a LAPP or (LAMP for MySQL) server (https://wiki.debian.org/LaMp) and
1) copy all files to the www root path (e.g. /var/www/html/)
2) copy all files of bootstrap 4.1.3 or higher to /var/www/html/external_lib/bootstrap/4.1.3/
3) copy all files of fontawesome to /var/www/html/external_lib/fontawesome/
4) create a user "zukunft_db_root" in Postgres (or MySQL) and remember the password
5) change the password "xxx" in .env with the password used in 2)
6) run the script "src/test/reset_db.php" local on the server and if the result is 0 test errors 0 internal errors delete the script
7) test if the installation is running fine by running "test/test_installation.php" in a terminal on the server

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
of the database e.g. with `DB_SETUP=true`.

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
EOF
/var/www/html/script/server_admin.sh upgrade-database
```

Until the upgrade is done, the pod cannot read its database. The way back is `REASSIGN OWNED BY zukunft_setup TO zukunft`
and the removal of `/etc/zukunft/db_setup.env`.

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
   docker compose exec -u www-data app php /var/www/html/test/test_full_load.php
   docker compose exec app bash /var/www/html/script/server_admin.sh update-pinned-pages
   ```

5. Start the job runner:
   ```bash
   docker compose up -d jobs
   ```

6. Access the application:
    - Main application: http://localhost
    - Test page: http://localhost/test/test.php

`script/install.sh` with `OS=docker` in the `.env` runs the steps 3 to 5.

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

