# ansible deployment of a zukunft.com pod

The playbooks install a zukunft.com pod on Debian 13 or newer (needed for PHP 8.4) with the
same steps as `script/install.sh`, so a change of the install process goes into both.

| playbook | branch | environment | inventory group |
|---|---|---|---|
| `test.yml` | release | test | `zukunft_test` |
| `prod.yml` | master | prod | `zukunft_prod` |

Both use the role `roles/zukunft`; its settings and their defaults are in
`roles/zukunft/defaults/main.yml`. The role contains only the zukunft.com specific steps;
the base setup of the server, e.g. the os upgrades, the firewall, the vhost with https and
the backups, is the job of the provider playbook.

## use in a provider playbook

Add the role folder to the `roles_path` of the provider, e.g. in its `ansible.cfg`
(`roles_path = roles:/opt/zukunft.com/deploy/ansible/roles`), and add the role after the
base roles of the provider:

```yaml
- hosts: my_servers
  become: true
  roles:
    - provider_base
    - role: zukunft
      vars:
        zukunft_env: prod
        zukunft_branch: master
        # the provider installs apache and the database itself
        zukunft_server_packages: []
```

## database

The role sets up postgres by default. For MariaDB set `zukunft_db: mariadb`, e.g. in the inventory
(`www.example.org zukunft_db=mariadb`): the role then installs `mariadb-server`, creates the
database with utf8mb4 and a user with all rights on this database only (for `localhost` and
`127.0.0.1`), writes `DB=MySQL` and the `MYSQL_*` keys to the `.env` and starts the job runner
after `mariadb.service`. The role creates the database and the user as the MariaDB root of
Debian via `zukunft_mariadb_socket`; the program itself connects with `zukunft_db_user`.

With postgres no MariaDB is installed and `install.sh` asks for no `MYSQL_*` key. The log shows
the tasks of MariaDB only as skipped, and their names end with "skipped for postgres". Only
`php-mysql` is installed also for postgres, because the unit tests of the check of the installed
pod use the classes of mysqli.

Set a `zukunft_manage_*` setting to false for a part that the provider manages itself:

| setting | part | what the provider must do instead |
|---|---|---|
| `zukunft_manage_packages` | `tasks/packages.yml` | install the packages of `zukunft_packages` and PHP 8.4 |
| `zukunft_manage_database` | `tasks/database.yml` | create the database user and the database of `zukunft_db` |
| `zukunft_manage_apache` | `tasks/apache.yml` | add the rules of `templates/apache_zukunft.conf.j2` and the headers module |
| `zukunft_manage_certbot` | `tasks/certbot.yml` (off by default) | get the https certificate and the https vhost |
| `zukunft_manage_jobs` | `tasks/jobs.yml` | run `bin/job_runner.php` every minute as the web user |

A single part can also be called on its own, e.g. after the provider has set up its own vhost:

```yaml
- ansible.builtin.include_role:
    name: zukunft
    tasks_from: apache.yml
```

or a run can be limited with the tags `zukunft_packages`, `zukunft_database`, `zukunft_program`,
`zukunft_apache`, `zukunft_certbot`, `zukunft_setup`, `zukunft_jobs` and `zukunft_tests`.

The apache rules go to `conf-available/zukunft.conf`, so they apply to every vhost that serves
`zukunft_www_root`, also to an https vhost of the provider; the docroot of that vhost must be
`zukunft_www_root`, because the program uses absolute urls.

## web application firewall

`zukunft_waf` sets the mode of ModSecurity with the OWASP core rule set, which the role adds to apache:

- `detect` (default): each request that looks like an attack is only written to `/var/log/apache2/error.log` with the
  id of the rule and the field
- `block`: such a request is refused with the http status 403; `bin/pod_check.php` checks this with a harmless request
- `'off'` with the quotes, because yaml reads `off` as `false`

Use a pod with `detect` for a week and add an exception for each false positive of the log, one field and one rule each,
to `templates/modsecurity_zukunft.conf.j2` before the switch to `block`, first in test, then in prod.
`--tags zukunft_waf` changes only the firewall. With `zukunft_manage_apache: false` the role does not touch it.

## https certificate with certbot

With `zukunft_manage_certbot: true` (e.g. in the inventory) the role installs `certbot` with the apache plugin,
sets the `ServerName` of the default vhost and gets a Let's Encrypt certificate, which adds the https vhost and
the redirect from http. The domain is the host of `zukunft_this_url` (set it to `https://...`) or
`zukunft_certbot_domains`; the contact mail is `zukunft_certbot_email` (default `zukunft_admin_mail`).
The dns name must point to the server and the ports 80 and 443 must be open, otherwise certbot fails.
`zukunft_certbot_redirect` (default `true`) redirects every http request to https with a rewrite rule that the role adds to `000-default.conf`.
Try it first with `-e zukunft_certbot_staging=true`; then remove `/etc/letsencrypt/live/<domain>` (or run
`certbot delete --cert-name <domain>`) before the run for the real certificate. The renewal runs with the
systemd `certbot.timer` of the Debian package.

## preparation

1. install the collections: `ansible-galaxy collection install -r requirements.yml`, which downloads nothing with the
   ansible of Debian 13
2. copy `inventory.example.ini` to `inventory.ini` and set the hosts, `zukunft_this_url` and `zukunft_pod_name`
3. copy `group_vars/vault.yml.example` to `group_vars/zukunft_test/vault.yml` and
   `group_vars/zukunft_prod/vault.yml`, set other secrets for each pod and encrypt them:
   `ansible-vault encrypt group_vars/zukunft_prod/vault.yml`
4. set the other settings of a pod, e.g. `zukunft_admin_mail` or `zukunft_server_admin_ip`,
   in the inventory or in a `group_vars/<group>/main.yml`

`inventory.ini` and the `vault.yml` files are ignored by git.

## install by script/install.sh

`script/install.sh ansible`, started as root, clones the program to the folder `zukunft.com` beside it if this folder does
not exist (without a host the folder of an earlier install is moved to e.g. `zukunft.com.2026-12-31_235959`), installs ansible and the collections, asks for the settings of a new `.env` e.g. `THIS_URL`, writes `install_inventory.ini`,
`install_vars.yml` and `install_vault.yml` (ignored by git) from the `.env` and runs `test.yml` (`prod.yml` for
`ENV=prod`) as a first install, which recreates an existing database only with `ENV=dev` and else stops if the database
has tables, with the tests and, except on prod, the full load.
Without a host it installs the pod on this server; with e.g. `--host=pod.example.org` on that server by ssh as root.
The passwords are only in `zukunft.com/.env` and `install_vault.yml` (mode 0600), never in the inventory. After an install
without error both keep no login password, only the hash of the server admin password.
If a needed collection cannot be loaded in three tries, it stops before the playbook and names the reason.

## uninstall

The role writes the same lists as `script/install.sh`, so `script/uninstall.sh`, started on the server of the pod, removes
its packages and files ([uninstall](../../docs/install.md#uninstall)). It keeps the certificate of certbot and the `ServerName`
and the redirect in `/etc/apache2/sites-available/000-default.conf`. On the computer that has run
`script/install.sh ansible` for another server it removes only the packages that this install has added there e.g. ansible
and its `install.log`.

## first install

```bash
ansible-playbook -i inventory.ini test.yml --ask-vault-pass -e zukunft_initial_install=true
```

With `zukunft_initial_install` the role writes the `.env` one level above the docroot
(`/var/www/.env`, a replaced one is kept beside it as a copy that only root can read), creates the tables and
the initial users with `test/reset_db.php` and blanks the one-time login passwords in the `.env` again.
It stops if the database already has tables, because a recreate removes all its data; with
`zukunft_env: dev` add `-e zukunft_reset_existing_db=true` to recreate
a database on purpose (the role refuses it for prod and test), which then drops all tables (postgres)
or the database (mariadb) before `reset_db.php` lets the db check set it up again. As the last step
that changes the pod it writes the start pages e.g. `index_de.html` and the short urls
e.g. `/pv` of the pinned views with the ids of the new database (`script/server_admin.sh
update-pinned-pages`); a program update via the server admin page writes them again. `script/install.sh` does the same steps on the server itself.

Before these pages it imports the users and the data of 0.0.2 from the folder `zukunft_v002_dir` of the computer that runs
ansible, by default `~/zukunft_0_0_2_data` ([upgrade from 0.0.2](../../docs/install.md#upgrade-from-002)). An error of this
import is counted and does not stop the install; add `--tags zukunft_import_v002` to the command above to repeat only the
import.

With `zukunft_initial_install`, also on prod, `test/test_installation.php` checks the installed pod without a change of
its database: the pinned ids and the rows with a code id, the unit tests and the database read tests that need no test
row. It runs before the full load, the import of 0.0.2 and the start of the job scheduler and not in a later run,
because it expects the rows of the setup. While it runs, its output is written on the pod to
`/var/log/zukunft/test_installation.log`, which only root can read. Every run ends
with `bin/pod_check.php` of `zukunft_this_url`, which calls the pages of the pod by http GET without a form and names
each wrong page: the views by their code id and by their id, the start pages and the short urls of the pinned views.
With `zukunft_manage_jobs` the last step is `bin/job_check.php`, which creates a job and waits up to five minutes until
the timer has executed it. `--tags zukunft_check` runs only the checks of the pages and of the job e.g. after a program
update via the server admin page.

The run ends with the result of the install: "zukunft.com installation finished successfully", "finished with x
error(s)", which are the "test errors" and "internal errors" of the summary of `reset_db.php`, `test.php`,
`test_full_load.php`, `test_installation.php`, `pod_check.php` and `job_check.php`, or, if a task fails, "stopped with x
error(s)" with the name of the failed task, e.g. the check of the installed pod if the admin is missing. A script that has
stopped or that ends without this summary is one error. The task before the result shows the lines with ERROR, each
error with its diff, its actual and its expected value in one line.

Before it, the log has a report of each script that has run: where its complete output is, its exit code, its start,
its end and its duration, how many error texts, timeouts and lines it has written, and its summary with the times by
section, the test cases, the timeouts and the errors, or for a script without a summary the last lines of its output.
The start of the log shows the settings of the install and the commit of the program that is installed.

## later runs

```bash
ansible-playbook -i inventory.ini prod.yml --ask-vault-pass
```

A run without `zukunft_initial_install` keeps the `.env` and the database and only brings the
packages, the apache rules, the server admin rules and the job scheduler up to date and checks the pod with
`bin/pod_check.php` and `bin/job_check.php`. The program
itself is updated via the server admin page (`script/update.sh`), which also upgrades the database.

## tests

`-e zukunft_run_tests=true` together with `zukunft_initial_install` runs `test/test.php`, also on prod. It writes test
rows, recreates the database only in dev and takes about an hour. Except on prod the role then runs
`test/test_full_load.php`, which runs the tests without the database read and write tests again and imports the full
initial setup data, which takes about another hour, before it writes the pages of the pinned views. Ansible stops each of
the two after four hours.

While they run, their output is written on the pod to `/var/log/zukunft/test.log` and `test_full_load.log`, which only root
can read: `sudo tail -f /var/log/zukunft/test.log`. `systemd-inhibit` keeps the pod awake while these two and
`test_installation.php` run, because after a sleep php has removed the session of the web tests; without it, e.g. in a
container, the report of the script has a line on stderr that the pod may sleep.

A test or prod pod allows these tests only once: the role gives its processes the id of the install
(`INITIAL_TESTS_ID`), which the first test saves in the row `initial_tests` of the `config` table. Each other start is
refused.

## not included

- os upgrades, firewall and backups: the job of the provider playbook
- MySQL of Oracle: MariaDB is used instead