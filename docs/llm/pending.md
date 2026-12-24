# pending - list of planned llm prompts with prio 1

## Questions to the developer

the open decisions of the sections below; the answer e.g. "-> A" is applied by the next prompt


## the installation on zukunft.com

An ansible based installation is online at https://www.zukunft.com. It is based on master of the afternoon of
2026-12-11, but parts that work in the local test do not work there, e.g. the signup
https://www.zukunft.com/http/view.php?m=signup&9ix=1. The main task is to fix as many bugs as possible for the next
full installation.

**What the calls of zukunft.com show** (2026-12-12, read-only calls of the pages, no form sent):

6. the first call of a page that is not cached takes up to 30 s (`?q=de` 32 s, `m=2&id=-1333` 24 s), the next 0.5 s;
   see task 6

works: the start view and its table, the static start pages, the four calculators of the pinned views, the search,
About, the docs and the language switch with `q`

**How the installation is tested:**

- each fix is tested first with `test/test_part.php` and before its commit with `test/test.php` (developer)
- `reset_db.php` drops also the sql functions of the program, so every `test.php` starts with a new database, the
  case that the development pod never had; a new pod by `test.yml` with
  `zukunft_initial_install=true` on a local Debian 13 vm would also test the packages, apache, the `.env` and the
  ansible steps
- `test/test_installation.php` runs on the pod itself without a database change: the pinned ids and the rows with a
  code id compared with the database (e.g. "login is 12 Login not 11 Login"), the unit tests and the db read tests
  that need no test row, and at the end each fixed row that a test has changed (log `2026-12-12_installation_test.md`);
  it is the last step of `script/install.sh` and of every run of the ansible role, also on prod, and its errors count
  in the result of the install
- `bin/pod_check.php <url>` (log `docs/llm/dev-log/2026-12-14_pod_check.md`) calls the pages of a pod read-only and names
  each wrong page: the developer runs it on localhost and on the local test pod, the llm on zukunft.com after each
  installation, and the install runs it as its last step, so that its errors count in the result of the install
- what the check finds on zukunft.com is added to the findings above and fixed in the order of the tasks below; the
  check is also needed for the next installation, which starts with an empty database
  (`zukunft_reset_existing_db=true`), because the ids of a pod are given by its first import

### 6. the NPP page within the 30 s of php (finding 6)

decided by the developer (2026-12-18): the target is a stable solution, not a higher `max_execution_time`, because
zukunft.com has the same limit

measured 2026-12-19 in the pod test (`docs/llm/exe-log/2026-12-19_test_log.txt` line 4888 and following): the German page is
complete after about 22 s, about 16 s of them loading the data from the api and 5 s creating the html, and
`test/test.php` is error free. This is one run on the local pod, and the cpu time of the page script is not measured

the page script without the load of the data needs about 1.6 s instead of 3.8 s cpu in an offline check (2026-12-20). Open
for the developer:

- measure the page on the local pod and the time of `load_config` (2.4 s on 2026-12-18) with `nc=1&debug=-1`
- done when the page script needs less than 10 s cpu on the local pod and `test/test.php` is error free; then the
  exception `language_ui_tests::NPP_POD_TIMEOUT` of 120 s is removed

**Suggested code changes** (after the measurement, in this order):

1. `ui_list::calculator_result` (per cell) and `calculator_best_values` (per field) go through all numbers of the page:
   an index of the numbers by phrase id, built once per page in the cache of `ui_list`, so that a cell takes only the
   numbers of its phrases; test: the same number as without the index, and none for phrases that select no number
2. `http/view.php` loads the frontend config with an api call on each request (TODO Prio 1 "load the config from cache
   if nothing has been changed"): the frontend keeps the config of the user and loads it again only after a change;
   only if the measurement shows that `load_config` still takes seconds; test: a request without change reads the kept
   config, a request after a change the new one
3. when the page script needs less than 10 s cpu: `language_ui_tests::NPP_POD_TIMEOUT` is removed

#### can be deleted after the next error free `test/test.php`

- the index of the request cache by phrase id and by from id (`phrase_list::children` and `cached_phrase`, log part 5)

## update pinned pages

The open steps (log `docs/llm/dev-log/2026-12-11_pinned_pages.md`):

- an existing pod gets the third command in `/etc/sudoers.d/zukunft-server-admin` by its next update of the program
  from the admin page; this first update still runs the old `script/update.sh`

#### can be deleted after the next error free `test/test.php`

- `script/admin_sudoers.sh` writes the sudo rule for `script/install.sh` and `script/update.sh`, checked with
  `visudo -cf` before it replaces the old rule; `update.sh` keeps the web user and the path of the existing rule

## language

the translation plan is done: waves 1 to 4 (commits 39766b8d8 to 65117609d, logs
`docs/llm/dev-log/2026-12-07_language_L1a.md` to `2026-12-09_language_L4e.md`), the import format is in
`docs/llm/json_structure.md`; its open points follow and stay here or move to `docs/llm/pending_prio_2.md`

#### can be deleted after the next error free `test/test.php`

- the test word "System Test Measure Word e.g. CHF" in `type_lists.json` came from the types cache row, which the
  write tests have filled while the test word existed and which `api/typeLists` answers for a day; `type_list_check`
  drops the types cache first (`db_cache::del_types`)
- `test_db_load::type_list_check` reports an error and does not write `type_lists.json` and `ui_config.json` if their
  `system_phrases` have a test word (`test_db_load::system_phrase_test_names`)

## translate about and other fixed pages

- before the commit the developer reviews at least `docs/privacy_policy_de.md`
- no native speaker has read the it, fr, es, zh and ar texts

#### can be deleted after the next error free `test/test.php`

- the words in the formulas of `docs/concept_paper_long_{it,zh,ar}.md` are translated like in fr and es; zh writes the
  amounts in 亿 like its text, also "9.1 亿 USD" of the table
- `docs/concept_paper_long_{it,fr,es,zh,ar}.md`, each with its row in `src/main/resources/translations/docs.csv`



## upgrade from 0.0.2



the plan of the developer (2026-12-22): the tests import the sample of the public 0.0.2 users timon@zukunft.com,
heang@zukunft.com, linus@zukunft.com and julian@zukunft.com until the upgrade is done in prod; in prod the real 0.0.2
users json and data json files are imported once at the end of the upgrade (log:
`docs/llm/dev-log/2026-12-18_v002_convert.md`)

- the import saves every object of a file as the user who imports it and has no owner per object, so
  `bin/convert_v0.0.2.php` writes a data json for each user who has created an object; the admin imports the users
  json and then each user its data json, so that each new object is owned by the user who has created it in 0.0.2
  and an object that exists already gets at most an own version of the user (user sandbox)
- the developer creates the sample files with the MariaDB copy of 0.0.2:
  `php bin/convert_v0.0.2.php --db=zukunft_v002 --user=root --sample`, which writes
  `src/test/resources/import/v002/zukunft_v0.0.2_sample_users.json` and `zukunft_v0.0.2_sample_data_<user>.json`
- the real files are written outside the repository, because the users json holds personal data:
  `php bin/convert_v0.0.2.php --db=zukunft_v002 --user=root --include-user=4,997 --exclude-user=<bots>
  --timezone=Europe/Zurich --out=/path/zukunft_v0.0.2.json` writes `zukunft_v0.0.2_users.json` and
  `zukunft_v0.0.2_data_<user>.json` (10 files on 2026-12-22); the objects of a real user who is not in the users json
  go to the user with the same email, else to the user with the most contributions, e.g. the ip user 997 to timon
- the prod import, once at the end of the upgrade: copy the users json and the data json files to the pod into
  `/var/lib/zukunft/import_v0.0.2/` (`paths::UPGRADE_IMPORT_V002`, README.md), from which the initial install of
  `install.sh` and of the ansible role starts `bin/import_v0.0.2.php` after the full load, which runs
  the normal import (`import_file::json_file`): the system user imports the users json and then each data json is
  imported as its user, like `import_write_tests::run_v002_sample` with the sample; a second start adds nothing
- the users import their data in the order of the users json, so an object that the data json of several users has
  is owned by the first of them; the report of the converter names each such object that another user has created,
  on 2026-12-22 only the word "2018" (139) of "heang (old)", which timon imports first
- after the prod import: remove the call of `import_write_tests::run_v002_sample` in
  `all_unit_write_tests::run_db_recreate` and `test/test_full_load.php`, and delete the real files

checked against the code and the setup (2026-12-22):

- dev: each database reset of `test/test.php` and `test/reset_db.php` imports the sample after `setup_db`
  (`all_unit_write_tests::run_db_recreate`), so that the unit tests of the next run, which read the database before
  its reset, see the same rows as the tests after the reset
- a tested pod (`deploy/ansible/test.yml`, `zukunft_env: test`): `test.php` does not reset there, so
  `test/test_full_load.php` imports the sample after the base data
- prod (`deploy/ansible/prod.yml`): neither `test.php` nor `test_full_load.php` runs there, so the sample never
  reaches prod
- the import view and the json api import as the requesting user, so `bin/import_v0.0.2.php` is the only way to
  import a data json as another user; the install in docker has no such step
- open: the users of the real users json get no password; each sets one by the password reset
- open: the 0.0.2 formula 53 "yearly forecast" `"estimate" "next"="this"*(1+"annual growth rate")` is not converted,
  because 0.0.3 allows only words and triples in the result of a formula, not the time jump "next"; decide whether
  0.0.3 should support a time jump in the result or the formula is given up
- decided: the converter takes no type and no code id of 0.0.2, so e.g. "mio" and "annual" keep the type of the base
  data and a year that the base data lacks is a normal word
- open: the converter still writes the ref type (`wikipedia`) and the user profile (`admin` for the 0.0.2 admin,
  otherwise `email`); decide whether both go too
- decided: the import of a user changes an object of another owner only for this user
  (`sandbox_list_named::save_for_user_only`)
- decided: `test/test_full_load.php` and `test/test_re_pin.php` import the base data as the system user, the test data
  still as `usr1`
- open: 49 names of the sample differ from a base name only by case, e.g. "Company", "Canton", "Sales", "Year", so both
  words exist; an automatic mapping would be wrong e.g. for "Tesla" and "Siemens", which are units in the base data;
  decide whether the converter maps a reviewed list of names
- open before the prod import: a user of the users json with the name of a setup user of the prod `.env`
  (`ADMIN_USER`, `CO_ADMIN_USER`, `USER_NAME`, `CO_USER_NAME`) but another email is refused as "not similar", so these
  names are e.g. admin, vr and management like in `.env.example` and the local `.env`
- open before the prod import: the real files of 2026-12-22 still have the 0.0.2 formula words, so they are written
  again by the converter

#### can be deleted after the next error free `test/test.php`

- a 0.0.2 formula word is converted only if a value, triple, formula assignment or reference needs it, and then as a
  normal word whose formula gets the suffix " formula" (`drop_formula_words`), because the 0.0.3 import refuses a word
  with the name of a formula
- `--sample[=user ids]` of `bin/convert_v0.0.2.php` (without ids the users of the four public emails) writes the
  users json and a data json of each user without the `owner` of an entry; `import_tests` checks the users, the name
  of a data json and that no entry has an `owner` (`v002_sample_*_tests`)
- the users json gives the 0.0.2 admin the profile `admin` and every other user `email`, because a new user without
  profile gets `ip`, which may not set a word type; `import_tests` checks the profile of the sample users
- `test/test.php` and `test/test_full_load.php` import the sample (`import_write_tests::run_v002_sample`) like
  `bin/import_v0.0.2.php`; `import_tests` checks the name of a data json (`convert_v002_sample::data_file`)


#### Problems 

1. Two users can get the same data file (src/test/php/utils/convert_v002_sample.php:76, bin/convert_v0.0.2.php:2116)
- data_file replaces every character outside a-z0-9 with _, without the /u flag, so different names give the same file. I checked: "Jörg" and "Jürg" both become j__rg, and "Heang Lor", "heang_lor" and "heang.lor" all become heang_lor.
- The converter only refuses two names that differ just in upper and lower case.
- write_user_data then silently overwrites the first user's file, and data_files() gives the file to the last of those users. One user's objects are lost, and the rest are imported as another user.
- This breaks rule 3 (a shortened value used as a key), and it matters for the real conversion, which has Swiss names with umlauts. The converter should refuse or report a clash before writing anything.

2. The import script doesn't check the user it imports as (bin/import_v0.0.2.php:94)
- It loads each user by name and imports that user's data file without checking $usr->id() > 0.
- If the users file imported but skipped this one user, the data is imported as a user without an id. There's no message naming the user and the file.

Smaller points

3. The production install step needs test code. bin/import_v0.0.2.php:69 includes src/test/php/utils/convert_v002_sample.php and the test constants, but install.sh and the ansible role run it on prod. A release without src/test would break this step. The file name rule could move to the main code.
4. Git state before the commit: src/main/php/cfg/import/import_v002.php is staged as added but deleted in the working tree. Run git rm --cached on it, or commit with git add -A, so it isn't committed. The files marked AM (bin/import_v0.0.2.php, 2026-12-22_import_menu.md and the five 0.0.2 sample files) also need adding again, because their staged versions are older.
5. A missing test branch: import::put_permitted (src/main/php/cfg/import/import.php:645) is only tested for a user without an id (import_tests.php:345). The case of a visitor's ip user on a pod that blocks changes (is_blocked()) has no test, although the coding rules ask for both branches.
6. Stale formula elements: in data_object.php:2181 the import refreshes the formula elements as the importing user after save_for_user_only has already removed that user's own row. Elements of users without an own row are left behind. Since today's fix they no longer block a delete, but they pile up.
7. The 0.0.2 sample test differs from the production path. run_v002_sample (import_write_tests.php:451) imports the users as the admin, while bin/import_v0.0.2.php uses the system user. It also doesn't use data_files() or files_not_imported(), so the production path isn't tested, although the docblock says "like bin/import_v0.0.2.php".

Minor notes

8. In save_for_user_only (sandbox_list_named.php:1349), the $db_sbx == null branch can never run, because update_list only keeps objects it found by the same name. The docblock about new objects misleads for the same reason.
9. Two comments give a reason that no longer applies, because the converter writes no types any more: import_tests.php:2548 and convert_v0.0.2.php:194 both say the ip profile "may not set … the type of a word". The real reason is that a pod can block changes by an ip user.
10. install_steps_tests checks the new import step only in the ansible role, not in install.sh.
11. AUTO_UPDATE_TEST_FILES goes from true (as committed) to false. That is the safe value; I just mention it because it's in the diff.
12. a_selected_test.php switches on 28 tests. Check that you want to commit that.



## highlight buttons in server_admin.php

#### can be deleted after the next error free `test/test.php`

- the main actions of `http/server_admin.php` have `btn btn-outline-primary`, the switches and the log out
  `btn btn-outline-secondary` (`BTN_MAIN`, `BTN_SWITCH`); test in `server_admin_tests`

## add parameter Ansible to install.sh

add a parameter Ansible to install.sh that does on a pur debian server all needed steps to setup an installation using Ansible and using set_env.sh

- not tested with a real ansible: `!unsafe` in `-e @file` and the role of the Debian 13 ansible on localhost
- an existing docker pod with postgres 14 needs the migration of its volume to postgres 17 (`docs/install.md`)

- decided: the vault file `deploy/ansible/install_vault.yml` (0600) stays plain, because the same secrets are in the
  `.env`

#### can be deleted after the next error free `test/test.php`

- an empty answer of `set_env.sh` leaves the login of the optional server admins admin2 and admin3 empty
  (`EMPTY_KEYS`), so the server admin page has no login for them; test `install_steps_tests::run_set_env`
- `script/set_env.sh`: asks each placeholder key, keeps the passwords of an existing `.env`, generates the missing
  ones, writes the `.env` (0600) and the vault file
- `install.sh ansible [--host=…]`: installs ansible, calls `set_env.sh` without `.env`, writes the inventory, the vars
  and the vault and runs the playbook; stops without `THIS_URL`
- docker: data load, pinned pages, the service `jobs` (`bin/job_runner.php` each minute), postgres 17; the missing
  server admin page actions are named in `docs/install.md`
- tests in `install_steps_tests` (`run_set_env`, `run_ansible`, `run_docker`)

### test by developer

- test `test.yml` on a local Debian 13 vm before the next installation, if possible, for what a reset does not test: the
  packages, apache, the `.env` and the ansible steps; also `install.sh ansible` there

##  security review

reviewed on 2026-12-21 by four agents (entry points and session, rights and sql, html and import, install and
config), each finding checked by a second agent; refuted: the vault password file is ignored by
`deploy/ansible/.gitignore`; each fix gets the positive and the negative test named

### critical

#### can be deleted after the next error free `test/test.php`

1. a failed db open wipes the pod: only a cli script calls `sql_db::setup()` after a failed open
   (`setup_on_failed_open`), `setup_db` refuses a database with a config table (`DB_SETUP_REFUSED`) and the connection
   details go only to the file log (`MSG_NO_CONNECTION`); test `sql_tests` "setup after a failed open"
2. sql injection by the name of a deleted object: the five `sql_delete_and_log` use the prepared call
   `sql_creator::sql_call` and `sql_db::delete` runs it with `pg_execute`; `par_sql` doubles a quote of the sample
   call; test `word_tests::delete_quoted_name_tests`; the next run updates the about 120 delete sql baselines (prepared
   call added); db write test `word_write_tests::assert_delete_quoted_name`
3. any user imports the ip blacklist and users: the `api/json` PUT requires `import::put_permitted` (`can_import`),
   `ip_range::save` refuses a user who is neither admin nor system (`can_save`) and the activation key and timeout of
   an imported user need `critical_import_permitted`; tests `import_tests` "api permission", `ip_range_tests` "save
   permission" and `user_tests` activation key; `ip_range::del` with the change log (`ip_range_delete_log`) and the
   change log query of an ip range; db write test `import_write_tests::run_import_rights`; a direct import of a user
   without the api is refused for a normal user and saves nothing (`user::import_permitted` in `import_obj` and
   `user_list::save`, `USER_NO_IMPORT_PRIVILEGES`, decided by the developer); tests `user_tests::critical_field_tests`
   and `import_write_tests::run_import_rights`

### high

- decided: `server_admin.sh` without a sudo rule (e.g. docker) runs the php as `www-data`; `composer install` runs as
  root with `--no-plugins --no-scripts`, so the web user cannot change the program code; the cache folder of docker
  is made by `install.sh` and `docs/install.md`, not by a compose command; the archive folder
  `/var/log/zukunft/user_log` of docker stays in the container layer; the host `.env` of docker gets the fixed gid 33;
  a refused direct user import is reported by `user::import_obj` and by `user_list::save`

#### can be deleted after the next error free `test/test.php`

4. stored xss by names: `$html->esc()` at `job::display`, `system_page::view_title`, `component::name_sub_title`,
   `description_text`, `details_start`, the two field labels of `ui_list` and a source without url; tests
   `use_case_ui_tests::escaped_name_tests` and `escaped_field_label_tests` and `job_ui_tests` "the job row shows a tag
   of the user name as text"
5. javascript urls: `url_scheme_allowed` removes `[\x00-\x20\x7f]` before the scheme check and `calculator_json.js`
   links a source only by `safeUrl()`; `blocked_link_text` writes the url json encoded into the sys log; tests
   `base_ui_tests` (blocked and allowed urls, the encoded warning) and `use_case_ui_tests` (script text)
6. global verbs: add, change and delete of a verb only by an admin or system user (`verb::can_be_changed_by`), the
   delete refuses before the load and `clear_last_used`; `verb_add`, `verb_edit` and `verb_del` in
   `views::ADMIN_MASK_CODE_IDS`; `pod_check::view_title` accepts the ip block before the admin check; test
   `verb_tests` "rights"; a normal user may import a verb that exists already unchanged, e.g. in the verb list of a
   triple import, which `verb::save` takes without a database change (`is_existing_unchanged`, the code id is not
   compared); the verb view snapshots of `system_view_ui_tests` change; the delete refuses a verb that a triple of any
   user uses before `clear_last_used` (`not_used_sql` by the triples, `DELETE_IN_USE`); the verb edit icon only for an
   admin or system user (`term::edit_link`, `system_form::edit_link`, `menu_view_items_ui`,
   `user::can_use_admin_masks`); tests `verb_tests`, `verb_write_tests` and `term_list_tests`
7. admin masks: `frontend::admin_url_denied` checks the view, the origin mask and for a confirm view the back mask,
   also in `permitted_view`; `user::del` deletes nothing unless `can_be_deleted_by` (`user::can_change`: the user
   itself, the system and an admin, but an admin not a system user); tests `system_view_ui_tests` and `user_tests`
   "change permission"
8. root writes through links: `server_admin.sh` runs the php as the web user of the sudo rule (`run_php`,
   `runuser`), `pinned_pages.php` writes into a stage folder of the web user and root copies only page names that are
   regular files; `is_safe_cache_file` guards the throttle, the phrase cache and the config file cache; tests
   `server_admin_tests` and `sys_log_tests`; install.sh (`runPhp`), docker (`exec -u www-data`) and the role
   (`runuser`) run the php as the web user, composer runs with `--no-plugins --no-scripts`, `DB_SETUP` is switched off
   after the reset; test `install_steps_tests::run_web_user`
9. hand made sudo rule: the README names the pinned rule of `admin_sudoers.sh`; `maintenance_on` takes only
   `^[a-z_]+\.html$`; tests `server_admin_tests` and `install_steps_tests`

### medium

#### can be deleted after the next error free `test/test.php`

10. apache of install.sh: `installAndConfigureApache` renders `apache_zukunft.conf.j2` into
    `conf-available/zukunft.conf`, `a2enconf zukunft`, `a2enmod headers` and restarts apache (no `rewrite`, because no
    `.htaccess` uses it); test `install_steps_tests` "run_apache"
11. `.env` of install.sh: `install -m 0640 -o root -g "$WEB_USER"`, the repo `.env` with 0600, the login passwords
    blanked after the setup, the db admin passwords kept for a later setup of the database (decided by the
    developer) and the db password to psql by stdin; test `install_steps_tests` "run_env_secrets"; docker mounts the
    host `.env` read-only, which is 0640 `root:33` (`docs/install.md`)

12. the data user of a loopback call: the 23 api entry scripts, `api/user` and `application::end` use
    `server_guard::from_own_frontend()` (pod secret) instead of `from_own_pod()`; test `user_tests::data_user_flag_tests`
13. a user json with "excluded": `user::del` refuses unless `can_be_changed_by` (7) and the api import needs
    `can_import` (3); no change

### low

- decided: only a system or test user changes the code id of a user; the word delete counts also the values and
  formulas that the owner has excluded; the session cookie of `server_admin.php` stays `SameSite=Strict`; a lone `%`
  of a search means all, so a literal `%` cannot be searched

#### can be deleted after the next error free `test/test.php`

14. `server_admin.php`: https redirect on prod and test after the ip gate, `X-Frame-Options: DENY`, `frame-ancestors
    'none'`, nosniff, no referrer, HSTS on https, a strict session with an httponly, secure and strict cookie; test
    `server_admin_tests::run_tls`
15. user edit: a missing profile or code id keeps the stored value, a profile change needs an admin, a code id change
    a system or test user, also on the generic save (`db_add`, `db_update_row`); a missing type, status or email keeps
    the stored value and a new user of `save_user` and of `db_add` gets guest and active (`set_new_user_defaults`);
    test `user_tests::critical_field_tests`; the snapshots of the signup and user add workflow may change
    (`workflow/signup_confirm_wf36/`)
16. word delete: `used_by_data` of word and triple counts also the triples, values and formulas that the deleting user
    has excluded (`load_all`), and a word used only by a text value (`value_list::load_by_phr` loads the texts also
    without a number); tests `triple_list_tests` "usage check of a delete" and `word_write_tests::assert_delete_usage`
17. `api/json` PUT reads at most the import limit plus one byte and refuses a bigger body (`IMPORT_BODY_TOO_BIG`);
    test `import_tests`; the cached answers are dropped on every import (decided by the developer)
18. `chmod u+x` instead of `chmod 777`; test `install_steps_tests::run_file_rights`
19. `markdown::esc` with `ENT_QUOTES`, also for a code span in an alt text; test `base_ui_tests`; the html of the
    docs changes (quotes as entities)
20. verified as wrong results, no injection (prepared parameters): the name list literal quotes each name
    (`str_array_quote`, `mysql_list_entries`), a LIKE pattern escapes `\`, `%` and `_` (`like_esc`); test `sql_tests`
21. install.sh creates `cache/` for the web user with 0750, also the role and the docker install of install.sh;
    tests `install_steps_tests::run_file_rights` and `run_web_user`
22. found while fixing 8, 11 and 21: the role no longer touches a `sys_log_throttle.json` in the web root (it is in
    `cache/`); the docker install stops without `.env` and copies it as 0640 `root:33` before `docker compose up`;
    docker creates `error.log` for www-data; install.sh, the role and the Dockerfile create
    `/var/log/zukunft/user_log` for the web user (0750); test `install_steps_tests::run_log_files`

## recalc test case

add a recalc workflow test that checks that if the potential loss of a global problem is updated via calculator that the table is resorted based on the updated potential loss value but only for the user that has changed the value

- not verified without a test run: the start page api of the served copy reads the own results of usr1, the chain is
  calculated within `TIMEOUT_LIMIT_IMPORT` and the job of the restore removes the results of usr1; an api save of the
  served copy requests the job only after `/var/www/html` is synced; `job::save` and the job runner with a job user
  that has only an id; the phrases of the group of a deleted value without a group row
- decided: the test changes an input of the loss of usr1 for some seconds, so a parallel group that shows the start
  page of usr1 at that time may show the new order
- decided: the direct import (`import::put` → `value_base::import_obj`, `import_phrase_value`,
  `value_list::add_value`) requests a job per value
- decided: the json import of a test user requests no job like the system; `job::del` deletes without the change log,
  because a job is a derived row; an outdated result shows a grey superscript "!" with the tooltip `RESULT_OUTDATED`;
  `result::load_by_id` reads the mark of the user row with one more query, also in `save()`

#### can be deleted after the next error free `test/test.php`

- a value save of a user (add or a changed number) requests a `job_types::VALUE_UPDATE` job for this user
  (`value_base::is_recalc_needed`, `save_field_trigger_update`); the import of `value_list::save` requests none
  (`recalc_on_save`); test `value_tests` "recalc job"
- the default of an admin requests a job of the owner of the standard row, so that the standard results change
  (`save_as_default`, `standard_job_user`); a delete or exclude that has been done requests a job of the user, but
  not a refused one nor the delete with a phrase (`is_recalc_needed_after_del`); tests `value_tests` "recalc job"
- the job of a value that is excluded or deleted after the request ends without `JOB_VALUE_MISSING`: an excluded
  value calculates the results of the user with the standard row, a deleted one the standard results with the group
  id (`job::value_removed`); no unit test, because it loads from the database
- the json import of a normal user requests one job for all its values (`value_list::save_recalc_job`, new field
  `jobs.row_ids` in the setup sql); the system, test and log profiles request none, so the setup creates no jobs;
  the default of an admin also requests a job for the own results of the admin (`del_own_overwrite`); a result whose
  inputs are all missing ends the job without a number and without `RESULT_RECALC_NOT_ONE_NUMBER`
  (`result::lost_input`); a job of a row id without a standard row and without a delete in the change log is reported
  with `JOB_VALUE_MISSING` (`job::has_delete`); tests `result_tests` "lost input", `job_tests` "deleted value" and
  "row ids of an import", `value_list_tests` "import recalc job"; the job sql baselines change by `row_ids`
- the cleanup of a write test deletes the jobs of its test value with `job::del` before it removes the change log
  (`test_base::delete_value_jobs`, by `job_db::FLD_ROW`); not verified: the query `job_list_by_row`
- a result that loses its input keeps the old number with `outdated` = 1 in the user row of the job owner
  (`result::save_outdated`), a new number clears it; the field `outdated` is in the 19 user result tables of the setup
  sql, the result lists read it and the api json has `outdated: true` only when set; the frontend shows a grey "!"
  with the tooltip `RESULT_OUTDATED`; tests `result_tests` "outdated" and `result_ui_tests` "outdated"; the result sql
  baselines change (`result_create*` and the union selects of the result lists)
- a standard result that loses its input is marked outdated in the standard row and in the user rows of all users
  (`result::save_mark_of_all`, `sql_mark_of_all`, field `outdated` also in the 19 main result tables of the setup
  sql); a user row has 1 outdated, 0 current or null for the mark of the standard row (`outdated_of_rows`); each save
  of a standard number clears the mark of all (`result::mark_of_all`, decided by the developer); a single result load
  reads the mark of the standard row and of the user row (`load_sql_multi`, `load_user_row`); tests `result_tests`
  "outdated"; the result sql baselines `result_*by_id*`, `result_*by_grp*`, `*_by_usr_cfg*` and the user inserts
  `result_*insert_*_user*` change; not verified: the sql of `sql_mark_of_all` for the prime tables and the time of the
  two updates more per save of a standard result
- `value_write_url_tests::calculator_resort_write`: usr1 changes the GDP share of the poverty loss by the calculator,
  runs the job and sees poverty before populism, usr2 not; the restore by `del_usr_cfg` and a second job
- the unit ui test in `start_ui_tests` with `test_values::value_list_solution_prio_changed_loss_ui()`: the new order for
  usr1, the old one for usr2

## swiss german

add the swiss germen (de_ch ? ) language and if there is no explizit entry for either swiss german or high german use an automatic (fixed) translator that replaces ß with ss

- real `de_ch` names of the data (e.g. "Velo", "Spital" in `base_data/zh_city.json`) need a fallback to the base
  language in `sql_creator::language_joins` / `set_field_usr_text_lan`, because a `de_ch` row would hide the German
  text; until then the data names of `de_ch` are only derived in the frontend
- a name edited on a `de_ch` page is saved in `de`; the about docs have no `de_ch` translation
- left with ss: Body-Mass-Index, Nassackerstrasse, Strauss, Masse (mass, crowd), Aussenden, Guss
- left with ss: `use_cases/npp_ch_vote.json`, because its prime language is Swiss German

- decided: the frontend derivation of the data names is enough, the sql fallback is no task for now

#### can be deleted after the next error free `test/test.php`

- `de` with ß: `de.yaml` (24), `config.yaml` (2), the data json of `src/main/resources/messages` (244 in 26 files),
  the German docs (46 in 5 files); the rule in `docs/llm/json_structure.md`
- the navbar language menus list Swiss German no longer, only the view of all languages
  (`languages::MENU_LANGUAGES`); tests `language_tests` "the language menu does not show a regional variant"; the
  html snapshots with the language menu lose the `q=de_ch` entry (about 200 files)
- `languages::SWISS_GERMAN` (`de_ch`, row 149 of `languages.csv`) in the menu, `translations/de_ch.yaml` with one own
  entry, `Translator` with the variant text; the api of a `de_ch` page is called with `q=de`
- tests in `language_tests::run_regional_variant`; the html and api snapshots with German texts and the language list
  are regenerated

## reduce test time again

check based on docs/llm/exe-log/2026-12-19_test_log.txt and docs/llm/exe-log/2026-12-20_test_log.txt where the testing time has increased and where the process might be improvable. Make sure that there is at least every 2 sec a log entry, but not much more often than 1 sec (a config.yaml value). Note the 1 sec test log update and no timeout messages is as a target also for future changes in /docs/llm/* . Make a plan here first where the test log update is too slow or too fast with suggestions how to fix it.

found in the logs (2026-12-21):

| | 2026-12-19 | 2026-12-20 |
|---|---|---|
| run time | 3630 s | 3369 s |
| lines | 6163 | 6155 |
| gaps above 2 s / 5 s | 1173 / 71 | 987 / 61 |
| timeout lines | 1071 | 1034 |

- too slow: the longest gaps are 111 s at the start (`phrase_list_by_parents_verb_select` to `user_list_by_ids`),
  86 s after "result check expression", 95 s after the import timeout before "db read" and 44 s in the views of the
  sources and results; a progress line is written only when the step or the sql switches, so a long php step
  without a switch e.g. the result check or the calculator copies writes none, and the line names the last sql e.g.
  `config_by_get` and not the step that runs
- too often: 1101 import lines (an import line about every 0.5 s), 622 `DROP TABLE` lines of the reset, one per table,
  and 1034 timeout lines, 847 of them of the default limit `test_base::TIMEOUT_LIMIT` of 0.03 s, mostly `unit ui html`
  (303), while the test groups run in parallel

still open:

- the next `test/test.php` log names which step of the 44 s of `triples_by_verb` and of the 86 s of the pdf report
  "report of three children" (`phrase_data_ui_tests`) takes the time; the font subset of `pdf_font::objects` has no
  own progress; the 95 s "before db read" is no gap (the group outputs are merged at `finish()`)

- decided: the main run counts as one of the parallel groups (factor 6 with the 5 groups)

#### can be deleted after the next error free `test/test.php`

- `import::progress_due`: an import line at most once per response time target
- `sql_db::drop_table_list`: the dropped tables of the reset in one line per target
- `test_base::progress_text`: the progress line names the section, the last test and the step; `ui_list::step_progress`
  in `calculated_open` and `calculation_detail_tables`; `test_lib::ui_test_cache` attaches the progress
- `test_base::timeout_limit`: the limit times the parallel groups (`test_processes::groups_at_once`)
- a waiting api call names its wait by a curl progress callback only for the test log (`rest_call::attach_wait_progress`,
  only with `on_step`); the loops of `triple_list::get_by_verb` and `names_linked`, the steps and loops of
  `calculator_report::pdf` and the cells of `ui_list::calculation_table_values` name their progress;
  `reset_db_forced.php` names the drop of the config table in one line; tests `base_ui_tests::wait_progress_tests` and
  `triple_list_ui_tests` "progress"
- the loops of `pdf_writer::output` (`STEP_OUTPUT`), `ui_list::ranked_rows` and `rank_number` name their progress;
  test `base_ui_tests::loop_progress_tests`
- the target of the test log in `docs/llm/coding.md`

## fill up data

Read ~/zukunft-tasks/comment_topics_prompts.md, apply "Common rules", then run the prompts e.g. A1 using agents

- the new files are English only, so the translation findings list them; study words with spaces (B1) are listed by
  `json_validation`
- decided: A2 keeps the two second values of the leakage threshold (0 ex-post, 0.14 ex-ante); D1 keeps `max(…;…)`,
  the columns of Germany and Switzerland and the behavioural haircut of 0.3

#### can be deleted after the next error free `test/test.php`

- "European Union" is {union (political) of Europe} also in `carbon_leakage_effect.json`, "greenhouse gas" is
  {gas of greenhouse} also in `pro_contra_npp_ch.json`, and `emission_cap_reduction_rate_calculator.json` has no
  `calculator slider` (decided by the developer)
- A1: `use_cases/emission_cap_reduction_rate_calculator.json` (75 values, 63 calc-validations) and
  `import/remaining_carbon_budget_global_de_ch.json` (51 values); contradicted: the ETS covers about 40 %, not half
- A2: `import/carbon_leakage_evidence.json` (39 values) and `use_cases/cbam_product_leakage_tomato_ch_de.json`;
  contradicted: the cost share of the Swiss CBAM is about 1 % (Ecoplan), not 10-20 %
- B1: `import/overstimulation_to_populism_evidence_chain.json` (52 values); contradicted: the Flynn reversal starts 1998
  in Denmark, the democracy decline 2000 at the latest
- A3: `use_cases/climate_dividend_calculator.json` (Germany and Switzerland, 36 calc-validations); contradicted: the
  Swiss refund is 5.15 CHF per month (BAFU), not about 8
- D1: `use_cases/wealth_cap_value_of_statistical_life_calculator.json` (53 calc-validations); contradicted: with the
  US DOT cap the revenue pays 9.4 % of a basic income of 500 EUR in Germany, not the whole
- the new use cases are appended to `files::USE_CASE_FILES_AFTER_XBRL`, so they are imported in every setup without
  an id shift; the import files are in `TEST_DATA_FILES_NOT_REVIEWED`; tests in `import_tests`



# after release

## Calculator editor

### separate load of language data and the user overwrites

load the user specific data and the translations separate from the main calculation data, so that the frontend has two additional json. This way the standard data for the calculation can be cached in the backend. 

### portfolio split page compared with its sample

**Prompt:** portfolio split page compared with its sample (size L; re-pin, if a formula or a seed object of
`portfolio_split_calculator.json` is added). The remaining steps fix
src/test/resources/web/html/use_cases/portfolio_split_calculator_js.html and the related reports.

The open tasks in the suggested order, each with its own log section and a run before the next one:

#### 3. the rows of the import of a bank report (step 7 (13))

"Import" reads a bank report as csv of the bank or as zukunft.com json into the number fields of the holdings and
names the positions that are only in the file or only on the page (section 67 of
`docs/llm/dev-log/2026-11-25_csv_child_shares.md`). Decisions of the developer (2026-12-02): nothing is written until
"Save"; a position of the file that the page does not have gets a row and a holding that the file does not have is
removed; a bank csv is converted by the server: the page sends the csv to a read-only api that returns the import
json of `convert_csv` with the kinds of the asset classes and the assumed lot sizes of `bank_position_csv.json`, and the
script imports that json, so the csv format stays in one place; a csv of "Download" (its first line is the label of a
table) is not imported, but named in a message, and "Download" stays as it is.

The open steps, each with its own log section and a run before the next one:
- the read-only api that converts a bank csv to the import json (`convert_csv`) and its use by the import of the page
  instead of reading the csv in the script; a "Download" csv refused with a message
- a row on the page for a new position: its word, its is a and is part of triples, its place in the walk
  (`is follower of`, ranked by the lot value) and the results of its row, calculated by the script, with the hint
  that it is added on the page only until the save; the kind and the round lot come from the json
- the remove of a holding that the file has not, with the hint that it is removed on the page only until the save,
  like the remove of a child (`removedHint`)
- the save of an added row with its new word and triples, which needs the new kind of save var of task 5, and of a
  removed row by the exclude of `gx`

#### 4. the source option of a repeated input in the calculator editor

A number of an added instance gets the source of the first instance only if the input item has the keyword
`calculator source` (section 30 of `docs/llm/dev-log/2026-11-25_csv_child_shares.md`); the calculator editor has no
options of a repeated input yet, so the keyword is set in the json only. Also a test page with the keyword, because no
use case has it yet.

#### 5. save FX rates to the database without a full reload and import FX rates

Decisions of the developer (2026-11-29 and 2026-11-30):
- "Save FX rates" saves the rates to the database and updates the page without a complete reload, if possible (the
  save with a reload and "Download FX" are done)
- "Import FX" reads a csv file in the format of "Download FX",
  `src/test/resources/export/use_cases/portfolio_split_fx_rates_pip.csv`
  (`from_ccy,to_ccy,pip,number,timestamp,source`, the number as the rate per pip units of the foreign currency), on
  the page and sets the rate fields: a new currency gets a field, a missing one is removed and a changed rate is
  changed; nothing is written until "Save FX rates"
- `src/main/resources/messages/use_cases/fx_rate_convention.json` is the base of the conversion between the file
  (`pip`, the rate per 1 or 100 units) and the value of the database
- the save also creates the word and the unit triple (e.g. `NOK` and `CHF per NOK`) of a currency of the file that
  the database does not know: the save form gets a new kind of var for a new word and triple

Open before the code:
- the save without a complete reload needs an answer that the script can read, because today the save answers with
  the whole page and its messages (`frontend::action_calculator_save`), e.g. the answer of the save as json with the
  messages and the ids of the new values, so that a second save updates the same values
- the remove of a rate by the import uses the exclude of `gx` of the save form
- a write workflow test with an adjusted file `src/test/resources/import/use_cases/portfolio_split_fx_rates.csv` that
  adds one currency, removes another and changes the rate of a third compared to the export file

### Swiss NPP

**Prompt:** id check, use cases of the calculator editor and the sample compare (size L; re-pin, because the ahv vat
use case gets new data). One phase, three agents in parallel:
- agent id check: "ID check", the api fixtures like `phrase_data_pv_install.json` in the re-pin check
- agent ahv vat: "ahv vat", the other targets, their weights and the combined index rating in the use case json
- agent samples: "config yaml", "more sample" and "compare" of the calculator section below: the pinned views, one
  check script that every `*_sample.html` has a generated page and is part of the compare and the generation build

#### include the relevant translations in the PDF 

define de, fr and it as relevant translations for the new_ch_npp and include these in the report PDF 

#### add costs of CO2-eq reduction to the npp

#### add additional price study

add the results of this study (https://energiestiftung.ch/media/pages/publikationen/akw-bleiben-kostenfalle-sicherheit-laesst-sich-nicht-wegsparen/371bc6ea6e-1797268620/studie_der_preis_fuer_sicherheit.pdf) to the new ch npp calculator 

### add calculators

#### Nvidia

similar to ABB add a calculator for Nvidia

#### interest rates

#### AI max usage

#### china contraction sector

### add to the calculator a 'Share assumptions and vote' button

and to the "Calculator Editor" a share Calculator vie Mastodon, email, Nostr, ...button

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## table <-> calculator compare

create a script that checks if the value in a table matches the result of the linked calculator. E.g. in the 'global problems' the potential loss of populism is 4 trillion EUR, which should match with the result of the linked calculator.

## add a new entry to table

### javascript add view

if not otherwise stated every table should allow to add a new entry using a plus icon with a link at the end. E.g.
for the table 'global problems' if the plus icon is pressed an add phrase view should be shown that allows the user to
add a word or a triple that is part of a new global problem triple. Based on the existing global problem triples the
most often (config.yaml value in percent) used triples, values and formulas are also requested within the same view.
E.g. for global problem at least the potential loss, a solution and the gain of the solution should be requested in
the view, so that all changes could be confirmed with one click

### create js views

create a js version of the add word and triple view that e.g. reloads the from and to phrases based on the typed pattern

use the mandatory and suggested field triples for phrases, values and formulas to request the related triples, values and formulas:
- the phrases come from web phrase_list::add_view_phrases e.g. the potential loss of a new global problem
- a measure phrase (potential loss) asks for a value of the new phrase with that measure, the unit and scaling taken from a value of a sibling (another global problem); any other phrase asks for a triple from the new phrase to the target, the verb taken from the link of a sibling; a formula needs nothing new, because a formula assigned to the parent phrase is calculated for each child (to verify in formula_link)
- first the new word is saved with its triple to the parent phrase, then the javascript saves the triples and values of the rows: one required row per mandatory phrase and one per suggested phrase that the user can remove; the backend does not block a phrase without them, because an import may add the value after the phrase
- every user adds a row in their own sandbox

### add button to table

waits for the js add view of "### create js views", whose url the button opens

target: "global problem add row" = {global problem has a add row (system)} shows an add button below the last row of every table whose rows are the children of global problem, which opens the add view of a global problem with its potential loss; without the triple no button is shown

where:
- the start table of http://localhost/http/view.php?m=1&dla=table_chart&dls=20 is the component type CALC_SHEET of the start view (views::START_ID): ui_list::start_list, value_list::table_by_related_columns, value_list::table_html; its rows are the child phrases of "global problem" (ui_list::start_page_phrase, phrase_list::child_phrases); dla=table_chart is table_forms::TABLE_AND_CHART and dls the row limit
- phrase::btn_add and db_object::btn_add exist, only the old value_list::dsp_table uses them
- the keywords 'add row (system)' and 'delete row (system)' and their use "global problem add row" and "global problem delete row" are seeded (editor_views.json, triples::ADD_VIEW_KEYWORDS); script/table_editor.js reads the other table flags such as triples::SYSTEM_ROW_FROZEN

suggested code changes:
1. value_list::table_html: if the row parent phrase has the add row triple (phrase_list lookup of the loaded triples, no extra db read), one last row with phrase::btn_add, whose url opens the add view with the triple row "<new word> is a global problem" already filled (url_var::TRIPLE_ROW); the parent phrase is handed down from ui_list::start_list
2. script/table_editor.js reads the same flag for the js tables
3. tests first: a ui test that the start table shows the add button with the flag and, negative, none without it

other system triples that the add view might use:
- 'delete row (system)' (seeded) - the counterpart of the add button: a delete button per row, only for the rows that the user has added; use: "global problem delete row"
- 'field limit down' and 'field limit up' - refuse an impossible number in the add view e.g. a negative potential loss; so far only for process catch fields (ui_list::field_property), use: "potential loss has a field limit down" with the value 0
- 'suggests' to a calculator page phrase - offers a new global problem a copy of the calculator of a sibling with its own numbers (phrase_list::calculator_url); use: "global problem suggests global problem calculator"
- 'needs' to 'source' - a value of the measure is saved only with a source, the json_validation rule "value without a valid source" as data for the add view; use: "potential loss needs source"
- 'is ranked by' (exists) - puts a new row at the place of its value instead of at the end; use: "global problem is ranked by potential loss"

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## pinned views

add a view link type to pin suggested views e.g. if the 'Potential loss of market power' calculator is linked to the 'market power solution' table the other should be shown to the user as a suggested alternative view. This way if the default view is the calculator for the potential gain of the top 'market power reduction' the user can switch easy to the other potential 'market power reduction' solutions.

## csv import defined by phrases

A csv format e.g. of another bank is a definition json of words, triples and values, which `convert_csv` reads
(`docs/llm/dev-log/2026-11-26_csv_format_phrases.md`). Still open:
- the message `import_csv_unknown_kind` names the asset class of the bank csv, which a second format needs in
  general words
- a page or an api that converts an uploaded csv (the "Import" button of step 7)

What the phrases cannot define, because it is a calculation and not a fact of the csv, each a task of its own by
the decisions of 2026-11-26:
- the walk by the lot value: `convert_csv` writes no `is follower of` chain, so the walk of an imported portfolio
  needs the order by the lot value in the backend, e.g. by `is ranked by lot value`, which the page uses for its rows
- the bond fund that the bank lists with the bonds but prices per unit (`LU0854923223`): `convert_csv` keeps the
  asset class of the bank, so a formula of the page should flag a holding whose holding value differs from its
  `holding value, expected`

## user menu

### to add

#### missing parents

add to the user menu in the navbar a 'to add' view that lists the words that have no linked triple and suggest to use wikipedia, wikidata and conceptnet.io to add triples

missing descriptions

### to check

missing sources

### to correct

contradicting values / results

## create JavaScript based add, edit and del views

a view that gets a JavaScript version is added to `views::JAVASCRIPT_PAGES`, so that the url parameter
`url_var::JAVASCRIPT` ('sc') selects its pure HTML or its JavaScript version

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## ID check

the definition pdf test of `phrase_data_ui_tests` reads the hand made samples `phrase_data_pv_install.json` and
`phrase_data_portfolio_split.json` together with the system phrases of the pod
(`calculator_definition_report::page_cache`), so a sample id that is the id of another system phrase breaks the
page e.g. `kWh` 122 = `l`. `phrase_data_read_tests` compares the ids of both samples with the phrase data of the
database (`test_base::assert_sample_ids`) and, if `AUTO_UPDATE_TEST_FILES` is true, writes the ids of the database
into the text of the sample. Still open:
- an object of the sample without an id gets the next id of its list (`calculator_definition_report::with_ids`),
  which can be the id of a system phrase; give it an id above the ids of the system phrases
- an object whose name, link or phrases are not unique in the sample or in the database keeps its id

## Calculator editor

### pdf creation parameter

which section should start a new page in the pdf report and which section should be printed in 
portrait or landscape format should be a parameter that the user can select in the editor

### use cases

#### ahv vat

Add other targets e.g. distribution of money from the rich to the poor and from the old to the young and add the
possibility to set the weight of the targets and combine them with the personal gain to one index rating

#### config yaml

add the AHV vat vote and the table editor to the config.yaml at 'pinned views' (the PV, the NPP vote, the portfolio
split and the ABB share as company sheet are pinned)

#### selection calculator and editor

create a selection calculator with editor for the Swiss National Science Fund (snsf) to select projects to fund

#### more sample

write a script that for all *_sample.html files within src/test/resources/web/html/use_cases
a generated file exists and is generated

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** calculator: evaluators, functions, tests, phraseData load and the json page (size L, two phases; re-pin,
because `math.json` gets the law type and the IRF formula changes). "compare" is part of the prompt above. The lead
asks the developer the rename of point 3 of "base on json" first.
- phase 1, five agents in parallel:
  - agent evaluators: "differences between the evaluators" and the function `C` of step 3 of "functions used in the
    data but not calculated" in all five evaluators
  - agent law: steps 1 and 2 of "functions used in the data but not calculated": the law formula type, the skip in
    `math_function_report` and the IRF formula in the data
  - agent tests: "list functions" and "saved result of a failed calculation"
  - agent load once: "load the phrase data once per step", the fix of `phrase_list::get_by_ids` with its test first
  - agent conversions: point 1 of "base on json", the open tests of `number_format::unit_conversions` and of the
    page settings
- phase 2, three agents in parallel, after the agent evaluators:
  - agent formula editor: "formula editor", the blocked save and the test of the "... more" buttons
  - agent json script: points 5 and 6 of "base on json" and "PV calculator page compared with its sample": the shared
    script code, the plain match instead of the ranking, the json rule fixtures for PHP and the script, the sub texts
  - agent json page: points 4 and 7 of "base on json", the page without the related objects and without the unused
    embedded data; point 2 follows from point 5 and is checked by the lead

## calculator

### calculator panel right

the seeded keyword 'calculator panel right' (calculator_keywords.json, triples::CALCULATOR_PANEL_RIGHT) moves the panel of a calculator view where the user enters the assumptions from the left side to the right side of the result box; the calculator renderers and the calculator editor read it

### differences between the evaluators

fix the edge cases that `docs/math.md` marks as a diff:
- the backend loses precision, because it turns intermediate results into text with 14 digits: `( 1 / 3 ) * 3` gives 0.99999999999999 and the page 1
- the page evaluators reject a number in scientific notation and a number without digits on both sides of the point (`5E3`, `1.5E-5 * 2`, `.5`, `2.`), so check if a page writes a small value in this form, which then gives no number
- the backend rejects a double sign (`--3`), the page evaluators give 3
- only the backend calculates the short if form `if( 1 ) 5`, all page evaluators and the formula editor give no number

### list functions

- the unit_read test of `formula::fill_list_element_group` has no stored value with a variance or a confidence, so the exclusion of `words::LIST_FUNCTION_EXCLUDED` is only tested on the page (`use_case_ui_tests`)

### functions used in the data but not calculated

`docs/math.md` lists `C`, `IRF`, `d`, `integral` and `lim`. Except `IRF` they are in laws of `math.json`, where the letters stand for any number, so most of them are no calculation at all.

Recommended, in this order:
1. **Mark a law as not calculated** for `d`, `integral` and `lim`: add a formula type e.g. "law" (`formula_type`), which is shown with its latex and never calculated, so no user gets an error for a formula that only documents a rule. `math_function_report::used_functions` skips this type, so that the report lists only real gaps. This needs a data change of the math.json formulas and possibly a raise of the minor version, if the json format changes.
2. **`IRF`**: rewrite the formula in the data with what is already calculated, because `exp` exists and the coefficients are values: `"IRF" = "IRF coefficient a0" + "IRF coefficient a1" * exp( 0 - "time" / "IRF time scale tau1" ) + ...`. Then it is a real result and the name IRF is a phrase instead of a function.
3. **`C`**: add it as a function of two numbers to all five evaluators, because a binomial coefficient is a plain calculation of numbers: reject a negative or a non-integer argument with a message and take care of the overflow of a big `n`. The law of the binomial theorem in math.json still gets the type of step 1, because its `sum` runs over an index, which the list functions do not have.

Alternatives, only if a real calculation needs them:
- `integral` and `d` as numbers: a numeric calculation over a table of values, e.g. the trapezoid rule over the values of a time row, under a new name such as `area( "y" ; "x" )`; a symbolic calculation would need a computer algebra system, which is not worth the dependency
- `lim`: no numeric form that is reliable, so it stays a law

Keep the error message for a formula without the law type, because a function that does not exist must never give a wrong number.

### formula editor

- a function inserted by the "... more" buttons gives no number until its arguments are filled, and like a single open bracket such an expression can be saved: block the save of an expression that is no valid calculation
- add a test of the "... more" buttons, which so far only the math report covers for the calculation

### PV calculator page compared with its sample

the remaining differences of `pv_lifetime_balance_diff.md`:
- the numbers in a row sub text are not updated by `calculator.js` of the server page when an input changes, like the number in a row label; `calculator_json.js` builds them again

### saved result of a failed calculation

a failed formula calculation overwrites the stored result with nothing (`docs/json_structure.md`); add a test that `formula::calc_result` and `result::save_if_updated` really write the empty number, and fix the save path if they do not

### compare

add the other *_sample.html files in src/test/resources/web/html/use_cases in the compare (ahv_vat_vote,
CBAM_tree_calculator, calculator_editor and formula_editor; pv_lifetime_balance, portfolio_split, npp_ch_vote,
table_editor and share_buy_sell_abb are compared with `assert_sample_diff`) and add a check script that all
*_sample.html files are part of the compare and generation build

### base on json

the calculator page e.g. http://localhost/http/view.php?m=16&id=-2757 is built in the browser by
`calculator_json.js` from one /api/phraseData answer (the seed) and the page settings
(`system_page::calculator_json`, docs/llm/frontend.md "Javascript only for the calculator"); with
`&sc=0` the page of the server is shown; the snapshots are `use_cases/pv_lifetime_balance_js.html`
and `use_cases/pv_lifetime_balance_no_js.html`; every "which value, which format" decision lives in the
data, the code only applies plain rules (phrase match, the arithmetic, the number format)

open points of the review:
1. `number_format::unit_conversions` is tested in both directions (`number_format_ui_tests`), but not that a
   formula that is no conversion e.g. "t" = ln( 2 ) / "η" is left out; the page settings
   (`system_page::calculator_page_settings`, `calculator_type_names`) are only checked indirectly
2. the open differences of the two snapshots: the server numbers the operand sources by the results
   in the preferred order of numbers (`sandbox_value::sorted`, first by the `impact`), which the
   phraseData answer does not carry, so the script numbers e.g. the monthly mixes of treeze 2025
   before the Swissolar fact sheet 2024; for the same reason a field whose value no result uses
   and that two values fit equally shows the first value of the preferred order on the server,
   while the script leaves the field empty with a warning (`onlyOne`), until the ranking of
   point 5 is replaced; the use case fixes such a tie by naming the field value
3. `system_page::CALC_EDITOR_SEED_ID` and `CALC_EDITOR_TYPES_ID` are also the ids of the calculator
   page, so a name without "editor" fits better (a rename is the developer's decision)
4. the page object: the calculator view loads its phrase with the related objects
   (`frontend::page_api_par`, `views::VIEWS_WITHOUT_RELATED`), which the page does not use; load it
   without them or take it from the selection of the phraseData answer, and count the api calls of
   the page in a database read test, so that the page needs only the view, one phraseData answer
   and the typeLists and config of the session
5. `calculator_json.js` repeats code: `evaluate` the arithmetic of `calculator.js`, `readJson` the
   big id handling of `calculator_editor.js`, the reader of the calculator triples and the layout
   the editor preview (`calculator_editor.js::previewPage`), and `fieldEntry` the ranking of
   `ui_list::calculator_value`; share the script code in one file, and replace the ranking after
   the first rank, the value that a result of the page uses, which the formulas of the data decide,
   by a plain match of the data: where two values fit a field equally, the use case gets the missing
   qualifier phrase or a calculator triple that names the used value, and a tie is reported by the
   calc validation of the use case
6. `calculator_json.js` has no test, because the repository has no javascript runtime; one json
   test fixture per rule (seed and settings in, field values, cell texts, operand fields, notes and
   sources out), read by the PHP unit test and by a check of the script, so that the PHP and the
   javascript implementation of the plain rules cannot drift
7. the page of the server (`sc=0`) embeds the seed and the verbs and units of the type cache
   (`system_page::calculation_result` → `calculator_page_data`, about 100 KB), which its script
   `calculator.js` never reads; the `fields` plan and the `digits` of the `calc-data`
   (`ui_list::calculator_script`) are not read either; remove all three and move the test
   "... the phrase data of the page as the seed" of `use_case_ui_tests` to the json page tests

### load the phrase data once per step

`cfg/export/phrase_data.php` collects the data by the phrase ids and loads it once per step, but two
places load per object:
- `value_phrase_ids` calls `load_phrases()` for each value; take the phrase ids from the group key
  (`$val->grp()->id_lst()`) like `result_phrase_ids`, because `complete_phrases` loads them once with
  all other phrases
- `with_ids` calls `export_json($msg)` with the default `$do_load = true`, which reloads each value and
  result by its id and loads its phrases; set the phrase lists of the value and result groups (incl. the
  source group of a result, whose names `result::export_json` exports as context) from the completed
  phrase list and export with `$do_load = false`; `phrase_list::get_by_ids` returns the phrases of the list
  selected by their ids

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** new words in the calculator editor, the math operators, external links, the names a user has given and the
phrase selector of the settings (size L; re-pin, because the settings selector gets a system triple with a code id).
The power sign `^` is already calculated (`chars::POW`, `calculator.js`), so "power sign" is only the other operators
and the formula editor buttons. One phase, five agents in parallel:
- agent new words: "add new words", the offer to add the missing words and triples and the wikipedia references
- agent operators: "power sign", the missing usual math operators in all evaluators and the formula editor
- agent dependencies: "external links", the script that writes `docs/dependencies.md`
- agent user names: the four tasks of "names that a user has given" one after the other, the tests first; the sql
  fixtures are regenerated by the developer
- agent selector: "settings" and "check past changes again", the pattern based phrase selector by the triple
  `phrase selector (system)` and the same for the view selector and the other db row fields

## Calculator editor

### add new words

if with the load not matching word or triple is found, offer the user to add a word with the standard parameters.
if the search pattern contains spaces suggest to add the single words separated by spaces and triples for the combined words.
search in wikipedia for all words and triples and suggest to include these as references. 

### power sign

add other usual math operators that are missing (e.g. tan, mod, ceil, factorial), next to the power sign '^'
(`chars::POW` and the operator button of the formula editor)

## calculator page without javascript

From the ABB share page (`docs/llm/dev-log/2026-11-28_share_buy_sell_abb_structure.md` section 5):
1. the preset links of the page of the server (`ui_list::calculator_presets`) put the numbers of the preset into the
   url, which fill the number fields, but the results are still calculated from the stored values only
   (`system_page::calculation_result` gets no url and `ui_list::calculator_numbers` ignores it), so a preset changes
   the fields but not the results until the save; pass the numbers of the url to `calculation_result` and calculate
   the page with them by `ui_list::calculated_with`, like the sensitivity cell and the pdf scenario
2. the calculator editor keeps the `calculator sources` triple of a page unchanged but cannot edit it (`KW.sources`
   of `calculator_editor.js` is not read), so a renamed source (`renameSourceRefs`) changes its `{source:name}`
   placeholders in every text of the editor except the text of `calculator sources`, which is where the ABB and the
   NPP page have them; add it to the page settings like `calculator more`
3. the page of the server fills the cells of the sensitivity table with the stored numbers, but its script
   `calculator.js` empties them after an input (`clearSensitivity`), because it does not calculate them, so the user
   sees an empty table without a hint; this is the page of the server with the url var that refuses the javascript
   page (`view_exe::is_javascript_page`) while the config allows javascript for the calculator
   (`system_page::calculator_uses_javascript`, default true); either calculate the cells in `calculator.js` like `calculator_json.js`
   (`sensitivity`) or show a translated hint in the emptied table, with a test of the hint

## external links

create a script that collects or potential external links and dependencies and list the in '/docs/dependencies.md'

## names that a user has given

a user who renames a word, triple, formula, source, view or component sees the own name, so every load by
name must find the object by that name: `(u.<x>_name = $2 OR (s.<x>_name = $2 AND u.<x>_name IS NULL))`
(`sql_par_type::TEXT_USR`, see `sandbox_named::load_sql_by_name` and `phrase::load_sql_by_name`);
the `*_norm_by_name` loads select the standard row by design and stay as they are

- see /docs/llm/coding.md and let `term::load_sql_by_name` find a term by the name that the user has given it
  like `phrase::load_sql_by_name` (`sql_par_type::TEXT_USR`); add a positive and a negative test in
  `term_tests` like the phrase test; `term_by_name.sql` and its mysql twin are regenerated by the developer
- see /docs/llm/coding.md and let the lists by names (`phrase_list_by_names`, `word_list_by_names`,
  `formula_list_by_names`, `WHERE s.<x>_name = ANY ($2)`) find the names that the user has given: add a
  user-specific list parameter type next to `sql_par_type::TEXT_USR` that creates
  `(u.<x>_name = ANY ($2) OR (s.<x>_name = ANY ($2) AND u.<x>_name IS NULL))` and use it in the lists; e.g. a
  value of an update put message that names a phrase renamed by the user is not found yet; tests first
- see /docs/llm/coding.md and let the name searches (`*_names_like` and `*_list_by_name_like` of word, triple,
  phrase, term, formula, source, view and component, `WHERE s.<x>_name ilike $2`) find the names that the user
  has given, so that the selector of the calculator editor suggests a renamed phrase by its new name; the order
  by name uses the shown name; tests first
- see /docs/llm/coding.md and let `group::load_sql_by_name` find a group by the name that the user has given
  it in `user_groups`, like the other named objects; tests first

## settings

for phrase names used in the settings page e.g. http://localhost/http/view.php?m=126&u=9 e.g. for  'user
    default
        backend
            impact
                phrase
                    happy time points'

use a pattern base phrase search for the 'happy time points' phrase and all other phrases. 
Select it by triples linked to a triple 'phrase selector (system)' with the  code_id 'phrase_select'

like for the phrase selector do the same for view selector and other fields where a db row should be selected

### check past changes again

dark / light mode switch, phrase selector, view selector, colour picker, font selector

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** calculation editor messages, code rules and api security (size M). The save of the calculator editor sends
its message to the existing `api/updatePut` (`update_put_write_tests`), and `unitNames` is read from the seed
(`typeUnits()`) already. One phase, four agents in parallel:
- agent rules: "general" and "javascript" as rules in `docs/llm/`, and the documented options of "unitNames"
- agent verbs: "verb names", the verb names of `script/calculator_editor.js` written by a php script
- agent save cases: the open points of "test case": the new triples in `triple_names::TEST_TRIPLES` and the sub-item
  scenarios
- agent security: "api security": the predefined api session login with a key pair

## calculation editor

### test case

create test cased for all possible change types in the calculation editor.
For each change type do the change in the frontend and write / compare the message that is sent to /api/updatePut

`src/test/js/calculator_editor_scenarios.js` acts like a user in a copy of the calculator editor snapshot in a
headless LibreWolf, Firefox or chromium, the first one found, and `use_case_ui_tests` compares the sent message with `src/test/resources/web/calculator_editor/`
for a formula expression, a description, a renamed, a new and a removed triple, a new word, a new, a changed and a
removed value, an undo and an input, a row and a row group moved up or down. The write test saves and undoes the
description, the formula, the renamed triple, the changed number, the new limit, the new input field and the moved
row and row group. Open:
- the triples of a new input field are not in `triple_names::TEST_TRIPLES`, so the global cleanup does not remove
  them if a run stops before the undo
- scenarios for the sub-items: a row filter, a detail column, a side result, a value phrase and the options of a phrase selector

### javascript

add to /docs/llm/* that js files should not have any const that is not takes from a php const to fulfill the "on point of change" rule
this implies that all js files must be written by a php script

#### unitNames

the unitNames of src/main/resources/script/calculator_editor.js are taken from the seed json (`typeUnits()`); the
other options with the pros and cons should be documented in /docs/*: a units json that is included if the seed
takes too long, or the script updated automatically by a php script every time a unit is updated, which can be
detected by a parent phrase with a code_id

#### verb names

src/main/resources/script/calculator_editor.js contains verb names (e.g. '        if (t.verb === "is symbol for") {')
to cover the case that a verb name changes the js script should be created by a php script that updated the js script
every time a verb is renamed. for the moment it is fine if the script is updated with the full test run because 
adding or changing a verb is at the moment a code change which requires a full test run

## api security

a session can only be created either via a proper session start via gui or using a predefined api session login that
uses e.g. a public / private key pair and other extra security (the refused api change outside of a session is done,
`docs/llm/dev-log/2026-11-28_api_session_relogin.md`)

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** system triple ids in production and the view and component editor (size L, three phases like the table
editor; re-pin, because the editor adds system views). The process editor is part of the process catch prompt ("process catch views and the process editor") below.
- phase 1, lead: the solution concept of "other editors" for system triples whose id differs in production, as a
  section of `docs/llm/architecture.md`, and a hand made `use_cases/view_editor_sample.html` with its use case json,
  built like `calculator_editor_sample.html`
- phase 2, three agents in parallel: agent script (`script/view_editor.js`, its css and messages, the save with the
  `updatePut` body), agent server (the system view, its page and the generated `use_cases/view_editor.html` with the
  diff to the sample) and agent docs (`docs/llm/frontend.md`)
- phase 3, two agents in parallel: agent js tests (the scenarios per action) and agent save tests (the `updatePut`
  fixtures and their write tests)

## other editors

be aware (or better create a solution concept) for the case that in production the id of system triples used for testing will differ from the id in the development databases

### view editor

uss the calculation editor as a base and create a view and component editor

### process editor

uss the calculation editor as a base and process editor, so multi step input views

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** phraseData cache, the open API script, the server busy view and the id usage check (size M). One phase,
four agents in parallel:
- agent cache: "speed up user data creations", the phraseData answer from the api cache with the user overwrites
- agent openapi: "open API update", the generator script, the diff test and the generated yaml
- agent busy: "server busy", the waiting view and the parallel cache check
- agent id usage: "id usage", the code test that a pinned `*_ID` const is used by tests only

## phrase data api

### speed up user data creations

if the phraseData for a user is requested and the cache contains the standard data already 
get the standard data from the cache, read the user overwrites from the database 
and overwrite the standard data with the user overwrites

### open API update

write a script that recreates the open API yaml based on the code and create a test that reports the differences between
the created openAPI and src/main/resources/openapi/zukunft_com_api.yaml and writes the created to src/main/resources/openapi/zukunft_com_api_generated.yaml

## cleanup

### server busy

similar to the 'collecting data' waiting view if the response takes longer
add to all pages a 'server busy' view if the server has not finished the page view

is it possible that at least the check if a view is already in the cache is done in parallel 
even if the server is collection data for another view?

### id usage

extend `coding_rule_tests::php_no_pinned_id_tests`, which checks the view and verb ids, to the pinned word, triple, ... ids (*_ID), so that they are never used in the real code and only used for testing

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** test coverage (size L, three phases). The rules of "steps" stay: one class per agent, so each agent owns
the test files of its classes and every diff stays reviewable per class.
- phase 1, up to six agents in parallel, each with a disjoint set of test files: step 1, the shared functions of its
  classes; stop for a run: `/test/test.php`
- phase 2, up to six agents in parallel, each with a disjoint set of classes: steps 2 and 3; stop for a run:
  `/test/test.php`
- phase 3, three agents in parallel: agent db with step 4, agent unreachable with step 5 (the exception list is a
  decision of the developer) and agent guard with step 6

### test coverage

#### steps

goal: every public function of `docs/code_test_coverage.md` has at least two unit test calls
(a positive and a negative test, see `docs/llm/coding.md`); the report is generated by
`bin/code_test_coverage.php` and is never edited by hand, so each step below changes the tests
(or the counter) and the developer regenerates the report to see the gap shrink

starting point: 1126 of 6200 public functions are covered; of the 4869 gaps 3275 are in the
main backend, 1414 in the frontend and 180 in shared, 381 functions have one call (359 of
them share their name and need two calls per class, see step 1), and the 205 functions
that no code calls are listed in the
section "never called" at the end of the report, for the developer to decide per function
whether it is removed or kept

rules for every step:
- one class (or one shared function name) per prompt, so that each diff stays reviewable
- the tests are added to the existing test file of the class (e.g. `unit/word_tests.php`,
  `unit_ui/value_list_ui_tests.php`), the objects come from the test factories
  (`test_words`, `test_values`, …) and the users from `$t->usr1`, `$t->usr2`
- every feature gets a positive and a negative test, and the negative test asserts the
  reported outcome (`msg_id`, empty or `false`)
- a call counts only between a `$test_name = …` line and the last `$t->assert…` of the same
  block, so the tested call stays inside that block and never inside a `$t->assert_…` helper;
  the counter itself stays as simple as it is (`docs/llm/testing.md`, "The test coverage
  counter stays simple"): a function that only a harness helper calls or that shares its
  name with other classes gets its own explicit test instead of a smarter counter
- no source function is changed to make it testable in the same prompt; a function that
  cannot be tested without a change is listed in `docs/llm/pending_prio_2.md` instead
- the LLM never runs the tests; the developer runs them and regenerates the report

1. cover the functions that many classes share, in the order of the number of classes:
   `default_id` (46 classes), `load_sql` (45),
   `db_fields_changed` (44), `db_fields_all` (43), `import_mapper` (38), `load_dummy` and
   `api_array` (37), `name_field` and `fill` (36), `delta` (32), `diff_msg` (28), `url_mapper`
   and `save` (27); one prompt per function name, which adds one positive and one negative
   block per class to the test file of that class; `reset` (67 classes) is not listed as a
   gap, because the counter also counts every `$msg->reset()` of the test blocks, so the reset
   of each class still gets its own positive and negative test
2. cover the classes without database and frontend first, because their tests are fast and
   need no fixture: `html_base` (114 gaps), `sql_creator` (80),
   `sql_type_list` (50), then the frontend forms and lists (`system_form` 87, `db_object` 66,
   `phrase_list` 53, `triple` 52, `phrase` 48)
3. cover the backend model classes with the unit test factories (no database): `sandbox`
   (134), `sandbox_multi` (123), `triple` (97), `user` (95), `phrase_list` (92), `phrase`
   (78), `group` (72), `word` (69), `sandbox_value` (69), `sandbox_link` (69), `ref` (60),
   `data_object` (58), `formula_map` (57), `component` (55), `value_base` (55)
4. cover the functions that need the database in `unit_read` / `unit_write`: `sql_db` (122),
   the `load_*` functions that are left after step 1 and the functions with one call that
   need the database for the second: `value_base::save_as_default`, `view::load_by_term`, web
   `db_object::add_via_api`, `component::log_link`, `config_numbers::load_cfg`,
   `db_cache_page::del_all`, `type_lists::load_cached`, `system_object::system_user` and
   `user_log`, and the `add` that writes the object to the database: `sandbox`,
   `sandbox_named`, `sandbox_link`, `sandbox_multi`, `value_base`, `value_time_series`,
   `triple`, `verb`, `group`, `ref`, `formula_map`, `ip_range`, `change_log` and `change_link`
5. decide on the functions that a unit test cannot reach, e.g. the bootstrap of
   `application` (`start`, `start_api`, `open_db`, `end`) and the functions with one call
   that have no failure branch for a negative test (`frontend::activation_url`,
   `html_base::p`, `import_convert_xbrl::instance_file_name`,
   `change_log_list::load_sql_by_user_value`, `phrase::value_selection`): either a test of
   the request lifecycle covers them, or the counter gets a named exception list with the
   reason per function, which `docs/llm/testing.md` documents and which must stay short
6. keep the gain: a test in `coding_rule_tests.php` compares the covered count of the report
   with a const in `src/test/php/const/` and fails if it drops, so a new function without
   tests is reported at once; the const is raised after each step

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** no `TODO Prio 1` left and the test clean up (size L). The file lists of the first steps are done (they
named the `TODO Prio 0` comments, none is left), so the lead makes the steps again from `git grep "TODO Prio 1"`. The
rules of "TODO" stay; a file that two steps name belongs to the agent of the lower step, which takes the TODO of the
other step as well.

### TODO

goal: no `TODO Prio 1` is left in the code; each one is either solved (the comment is removed
together with the fix) or, if the work shows that it is less urgent, given a Prio 1, 2 or 3
with a concrete text

starting point: 398 `TODO Prio 1` in src, http and api (`git grep "TODO Prio 1"`, 2026-12-09)

rules for every step:
- one step or one class per prompt, so that each diff stays reviewable
- the test comes first: a fix gets a positive and a negative unit test (`docs/llm/coding.md`,
  "Testing rules"); a fix that cannot be tested without the database goes to `unit_read` /
  `unit_write`
- a solved TODO is removed, never rewritten to "done"; a TODO that is only partly solved keeps
  the open part with a new priority
- an activated test that fails is not switched off again: the cause is fixed, or the test gets
  a `TODO Prio 1` with the reported diff
- the LLM never runs the tests; the developer runs them and reports the result
- Edit/Write only, never a shell edit; the LLM and its agents never commit
- each step gets the log file that `docs/llm/coding.md` asks for, and every change after the first test of the step
  goes into its "Unexpected changes"
- the report of each prompt names the number of solved and re-prioritised TODOs, the number left (counted with
  `git grep "TODO Prio 1"`), the line balance, the tests to run and a short commit message

#### clean up

1. The new 'assert should use most specific parameters' rule has no coded check. coding.md says every machine-checkable coding rule gets a check in unit/coding_rule_tests.php. "No assert_true / assert_false / assert(…, false) around array_key_exists" is machine-checkable, but there is no such test, so a new wrapped assert would go unnoticed.
2. The assert-line rule is only partly applied. The new testing.md section says to read keys without ?? and to read nested values on the line before. About 80 asserts in the tests committed in 0dc5b8100 still break it, for example sys_log_tests.php:214 ($vars[json_fields::DESCRIPTION] ?? '') and component_tests.php (($vars[…] ?? null)?->value).
3. Two consts hold the same text: test_const::TERM_VIEW_COM and VIEW_RELATION_COM are both 'add usage and log of a word'. Keeping them separate is right as long as the two fixtures are meant to be independent; just be aware of it.
4. A second message is created mid-test in user_ui_tests.php ("the api url of the system user…"): $sys_msg = new user_message($sys_ui). This only names what was already inline before. The test needs a message for the system user, but the rule says to create $msg once.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** the calculator page in less than 3 seconds (size L, two phases). The rules of "calculator" stay; the
developer measures the debug=9 url before the prompt and in each stop, and the lead writes the times into the report.
- phase 1, three agents in parallel: agent values with step 1 and 1c (step 1b only if the developer's `EXPLAIN` shows
  the regex scans as the bigger part, because it needs a database upgrade), agent bootstrap with step 6 and agent
  page cache with step 8; stop for a run: `/test/test.php` and the debug=9 url
- phase 2, one agent: agent php with step 5

### calculator

goal: `view.php?m=16&id=-2573` (pv lifetime balance) is created in less than 3 seconds; the
debug=9 log shows 59 seconds (77 before the request cache of the values, commit 5f63abe8b),
of which about 52 are spent waiting for about 120 api calls

where the time goes (debug=9 log):
- 34 s: the 40 `api/valueList/?phrase_ids=…` calls of the cells (13.7 s → 47.5 s), each set
  once now; the 14 sets that contain phrase 289 take 1.2 to 1.4 s each (18 s), the other 26
  take 0.43 to 0.76 s each (16 s), while a `phraseList` call takes 0.13 s, so the value
  query is slow on its own, not only with phrase 289
- 11 s: the 13 input names are looked up three times with
  `api/phraseList/?k=<input name>&pd=up&px=2` (6.9 s → 12.8 s with the 13 single `valueList`
  calls of their values, 48.2 s → 50.6 s and 55.4 s → 57.7 s), because
  `ui_list::add_field_links` loads the related phrases of a name without a cache check; the
  values of the names are loaded once already
- 6.5 s: frontend php between the calls: 3.6 s between "calculator input" rendered (51.7 s) and
  the first call of "calculation result" (55.4 s), 1.1 s and 1.2 s after the last call of each
  of the two components, 0.5 s before the second input name pass
- 4.1 s: the frontend bootstrap: the components of the 195 system views (1.2 s),
  `api/config/?1=frontend` (1.4 s) and `api/triple/?ir=1&id=2573` (1.0 s)
- 2.5 s: the 6 `api/phraseList/?il=…&pd=up|down` calls of the phrase tree of the page, one per
  level (4.2 s → 6.7 s)
- 0.6 s: `api/resultList/?phrase_ids=-2573`
- the page is written to the cache as `db_cache_page_id 0`

rules for every step:
- one step per prompt; measure before and after with the same debug=9 url and write the two
  times into the commit message
- every cache entry is keyed by the complete key (all sorted phrase ids, the full name), never
  a prefix or a hash, and by the user; a known empty answer is cached too, so it is not asked
  again (`docs/llm/coding.md`, cache rule)
- the double calculation check stays: the cached numbers are the numbers of this request only,
  a save still recalculates in the backend
- a new api parameter gets its `url_var` with the `*_HUMAN` twin, an api fixture and a unit
  test with a positive and a negative case
- the LLM never runs the tests; the developer runs them and the debug=9 url

the times above were measured before the page was filled from one phraseData answer (commit
`a91b57529`, `phrase_data::load_from_walk` in `view_exe.php`, which sets
`data_object::page_data_complete`, so the cells, the input names and the phrase tree are no
longer loaded with their own api calls); the developer measures the debug=9 url again before
step 1

analysed: the value query (`api/valueList/index.php` → `value_list::load_by_phr_lst` with
`$or = true` → `sandbox_value_list::load_sql_by_phr_lst_multi`, fixture
`db/value/value_list_by_phr_lst_all_p5.sql`) returns every value of **any** of the given
phrases, but `formula_calc::value_of` keeps only a value whose phrases are all in the context,
so a set with `annual` (289, about 350 seeded values) loads, names, serialises and caches about
400 rows for the handful the page uses; the statement is a union of 5 tables and the 3 group id
tables (`values_standard`, `values`, `values_big`) are filtered with a regex (`group_id ~`), which
no btree index serves, so they are scanned on every call; the api logs no step at debug level 9,
so the split between query, phrase names, json and cache insert is not visible yet

1. load only the values that the context can use: a new statement
   `load_sql_by_phr_lst_subset` returns the values whose phrases are **all** in the given list:
   prime tables `phrase_id_1 IN (ids) AND phrase_id_2 IN (ids, 0) AND …` (uses the existing
   per-column indexes), group id tables one regex `^(key1|key2|…)+$` per row instead of one per
   phrase; the api gets a url var for the subset mode (with its `*_HUMAN` twin, api fixture and
   unit test), and only `ui_list::add_context_values` uses it, because the field values and the
   table loads need any value of a phrase; the developer confirms the cause first with
   `EXPLAIN (ANALYZE, BUFFERS)` of the prepared statement of the fixture with the ids
   `289,-2573,807,-2529,-2542` and the row count of the result; expected: 34 s → about 10 s
   1b. if the regex scans stay the bigger part of the plan: a trigram index
   (`CREATE EXTENSION pg_trgm; CREATE INDEX … USING gin (group_id gin_trgm_ops)`) on the three
   group id tables and their `user_values*` twins, which postgres uses for `~`; goes into the setup
   sql and into `db_check::db_upgrade_0_0_4` (`docs/llm/versions.md`)
   1c. api timing: `log_debug(…, url_var::DEBUG_LEVEL_MAIN_STEP)` after the load, the phrase
   names, the json and the cache insert of `api/valueList/index.php`, so that
   `api/valueList/?phrase_ids=…&debug=9` shows the split like `view.php` does; `api/valueList`
   already books its steps into the time sections (`system_time_type::API_CACHE` …)
5. frontend php: find out what the 3.6 s between "calculator input" rendered and the first
   call of "calculation result" do (probably `calculator_numbers` and `calculation_table`
   repeating the page calculation for the cells, `formula_calc::result` per cell) and the
   1.1 s and 1.2 s after the last call of each component; a number that is calculated more
   than once per page is calculated once; expected: 6.5 s → 1 s
6. frontend bootstrap: load the components of the system view of the request only, not of all
   195 system views, and find out why `api/config/?1=frontend` and `api/triple/?ir=1` take more
   than 1 s each (the other calls take 0.13 s); expected: 4.1 s → 1 s
8. page cache: find out why the page is inserted as `db_cache_page_id 0` and whether the next
   request of the same url gets the page from the cache; if not, fix the insert, so that a
   second request takes less than 0.2 s

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** PV lifetime balance page matches its sample (size L, two phases; re-pin, because `pv_lifetime_balance.json`
changes). The lead asks the developer the decision of step 2 of "general" (retire or keep the component types)
first.
- phase 1, four agents in parallel:
  - agent save: step 1 of "remaining" and step 4 of "general"
  - agent data: step 6 of "remaining" and the replacement mix and the context load of "open for the calculator page"
  - agent texts: step 5 of "remaining" (the notes)
  - agent checks: the value ranking of "open for the calculator page"
  - stop for a run with re-pin
- phase 2, one agent: step 7 of "remaining" and step 5 of "general", the comparison of the page with the sample

## PV lifetime balance page

### remaining

the differences of `pv_lifetime_balance_no_js.html` to `pv_lifetime_balance_sample.html`, as steps in
the order of the page; each step is fixed in the data of `pv_lifetime_balance.json` or in the
renderer, never by adapting the sample

1. save - the parts after the save of the changed numbers (docs/llm/frontend.md "The save of a
   calculator page"):
    - write test: `value_write_url_tests::calculator_save_write` saves a calculator number of test
      words; a test on the pv page as the overwrite of `$t->usr1` also checks the change log and
      removes the overwrite again by the logged `del()`
    - api: the save writes through `db_object::update`, which converts the frontend value to the
      backend object; the PUT api call is the open TODO of `db_object::update` for every edit
    - user without login: the save button could say "login to save" before the user enters numbers
    - the selected option of a phrase selector (e.g. the replacement mix) is not saved, because a
      selector names a phrase and not a value; saving it needs a value or a triple of the user
5. notes: only the three notes of the page with their own titles and sources ("How the CO₂
   saving is counted.", "Seasonal Swiss mix. … [3]", "Self-consumption model.") in `strong`,
   instead of the description of every formula (19 notes with the formula name in `b`)
6. sources - more sources is an excepted difference: the ten sources with their full citation
   are shown; open is `target="_blank" rel="noopener"` on the source links
7. the comparison: `system_views_read_tests::run_pv_lifetime_balance_diff` compares the normalised
   page with the sample and writes `pv_lifetime_balance_diff.md`, which has no difference left;
   open: the test asserts zero differences instead of the report file

### general

the generated page `src/test/resources/web/html/use_cases/pv_lifetime_balance_no_js.html` should
match the hand made sample `pv_lifetime_balance_sample.html` without hardcoding, generated
from the database of the use case json; the calculation follows the double calculation check
of `docs/llm/frontend.md`. the sample is the target and is never adapted to the renderer.

the page is the system view `Calculator` with the components `title calculator`,
`calculator input` and `calculation result` for `example PV installation`, configured by the
calculator triples of `pv_lifetime_balance.json` (guide: `docs/llm/new_view_sample_pv_balance.md`).

run the steps one at a time, each as its own commit with the tests written first, and ask for
the test run after each step (an llm never runs test/*, docs/llm/coding.md).

2. delete `docs/llm/samples/new_view_sample_pv_balance.json` and point the links of the guide
   and of `docs/llm/json_views.md` to `calculator_keywords.json` and
   `pv_lifetime_balance.json`; decide whether the component types that only the old view used
   (`view_title`, `name_sub_title`, `details_start`, `details_end`, `assumption_fields`,
   `formula_notes`, `sources_used`, `table_with_own_columns`) are retired or kept for other
   use case views, because retiring them shifts the component type ids
4. the save: the inputs are written as values by their group id and a stored result that differs
   from the page is shown (`msg_id::RESULT_DIFFERS_FROM_PAGE`); open are the start of the backend
   calculation job after the save and the comparison of the job results with the frontend
   results, each difference shown as a message
5. see step 7 of "remaining"

open for the calculator page:

- judge the page only after a database recreation: `test_part.php` imports into the existing
  database and never removes an object that a newer json left out
- inputs: the maximum of the three number fields
- context load: an api that answers with the values within a phrase set would be leaner than
  loading the derived assumptions and the sources by any phrase of a result
- notes: only the notes meant for the page, with their own titles (open point of the guide:
  a `calculator note` list or notes as descriptions of the row groups)
- value ranking: `ui_list::context_count` has no unit test, only the `run_pv_lifetime_balance`
  snapshot covers it; add a case in `use_case_ui_tests`: a general value against a value with a
  place phrase

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** navbar menus and the order of the start page problems (size M; re-pin, because the problem files change).
The column entries are in the edit icon menu already and are named "+ variance" (see the table page snapshots), so
the lead checks "view edit" for the "... more" limit only. One phase, three agents in parallel:
- agent menu: the rest of "view edit" and "import / export", the import and export entries of the user menu
- agent problem order: "start page", the numbers of the problem json files in the listed order
- agent menu test: the snapshot and the negative test of the "... more" limit from `config.yaml`

## view edit

if there are more than 5 (config.yaml value) entries in one group of the 'edit icon' menu in the navbar show a
'... more' entry in the menu

## import / export

add to the user menu in the navbar an import and an export entry that links to the import and export view (id 145 and 150)

## start page

adjust the numbers in the json data files so that the problem / solution are in this order

1. Establish and enforce rules against disinformation
2. Enable effective climate protection through a public carbon border tax
3. Use a neutral knowledge base for decision-making
4. Cap wealth on ethical grounds and use it to fund a basic income
5. Don’t use AI for complex problems or for interpersonal communication
6. Prevent monopolies with a market-share tax
7. Accept that health matters and finance it in a socially fair way
8. Achieve digital sovereignty through free software
9. Use smartvote for initiatives and build a liquid democracy
10. Measure the economy’s actual benefit instead of relying on GDP

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** process catch views and the process editor (size L, two phases; re-pin, because the PV calculator use
case is added). "LLM KI prompt suggestion" is the plan; the "process editor" of "other editors" is phase 2.
- phase 1, two agents in parallel: agent model with step 2 and agent components with step 3; stop for a run:
  `/test/test.php`
- phase 2, three agents in parallel: agent views with step 4, agent use case with step 5 and agent editor with the
  process editor built on the calculator editor; the lead writes step 6, the docs, after the three

### LLM KI prompt suggestion

the goal is a guided calculation for a question phrase like "PV calculator": four process catch
views (start, main, detail, result) whose fields are not coded but defined as data, so that any
question phrase gets its own calculator by a json import. the views and the component types are
system data (system_views.json, code_id, docs/llm/json_views.md), the fields of a question are use
case data without a code_id (docs/llm/json_structure.md "Use case files never carry a code_id")
and the numbers are calculated by the formulas of pv_yield.json. the entered numbers are saved as
values of the user with the existing value save, so the result page is the calculator view of the
question phrase and every page is url state without javascript (docs/llm/frontend.md). run the
steps one at a time, each as its own commit with the tests written first, and ask for the test run
after each step (an llm never runs test/*, docs/llm/coding.md). the system phrases of a field
definition (`process_catch_fields.json`, `triples.php`), the four views (`process_catch_views.json`,
`views.php`) with the fields, tab, next, back and refresh component types and the geolocator exist.

2. the field model of the frontend: a class web/component/catch_field.php that is built from
   the request cache only (docs/llm/frontend.md "The frontend never accesses the database"): for
   a question phrase and a step (start, main, detail tab n, result tab n) it returns the fields
   assigned to that step by the triples of step 1, each with its label, value phrases, type,
   unit, limits, step and suggestion. the fields of a step keep the order of their phrase ids.
   unit tests with a test_phrases factory list for every property, a missing property and a
   field assigned to two steps (shown on both).

3. the component type 'process catch results' (the results of the question phrase as the table
   with related columns of the calculator view) in shared/types/component_types.php and the
   system component data, with its object_pages snapshot (docs/llm/testing.md "Every
   HTML-returning function ... contributes to an object_pages snapshot").

4. the next button of the four process catch views submits the form (today it is a link,
   docs/llm/json_views.md): the frontend saves each entered number as a value with the value
   phrases of the field plus the question phrase for the logged in user (the existing value save
   api, docs/llm/frontend.md "Form field name is the url var"), reports a rejected number on the
   $msg of the request and redirects to the next view with the question phrase as id. an
   anonymous user gets the ip user rules like every other change.

5. the PV calculator use case: a new use_cases/pv_calculator.json appended to
   files::USE_CASE_FILES with the question word 'PV calculator' and its fields: start 'place of
   the PV installation' (location selector, value phrase postal code, which selects the
   irradiation of pv_yield_by_country.json); main 'PV installation size' (number with limits in
   m2, suggestion 10), 'panel type' (pre-selection) and 'electricity consumption per year'
   (number in kWh, suggestion 4500); detail tabs 'orientation' (horizontal and vertical angle of
   the panels), 'self-consumption' (self-consumption share), 'prices' (household electricity
   price and feed-in remuneration preset from the country data); result 'PV return' in EUR per
   year by the formula 'PV return by self-consumption share' of pv_yield.json. the file imports
   for a normal user and names no code_id and no id. tests: assert_view_by_name for every step
   with the use case data and a workflow test under src/test/php/unit_workflow (next free
   workflow id in test/php/const/workflows.php) that walks start, main, detail and result and
   snapshots every page (docs/llm/testing.md "Unit workflow tests snapshot every step"), plus
   the write workflow that checks the saved values of the user.

6. docs: json_structure.md gets the pv_calculator.json example of the field triples and
   frontend.md the catch process rule: one easy
   question on the start page, at most three fields on the main page, the fine tuning in tabs
   on the detail page and the money on the result page; pending.md loses this section.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** new use cases, the code id rule, the calculator data, config value 0, the import time, the job list and
the phrase default view (size L; re-pin, because new use case files are imported). "to recheck" is a review note of
an old change: the lead fixes it if still open. One phase, five agents in parallel:
- agent use cases: "use cases", the company sheet use case and the pinned views of CBAM and the company sheet in
  `config.yaml` (portfolio split is pinned already)
- agent code id: the first part of "clean up", the coding rule test that production code selects a db row by its
  code id only
- agent config: "config value 0 is treated as missing", backend and frontend
- agent import time: "unlink import chain time measurement", the counters reset per import file
- agent pages: "job list" and "phrase default view" (the jobs entry of the user menu and the pie chart)

## use cases

pin the CBAM calculation (`use_cases/cbam_calculator.json`) on the start page; its pin `cbam` in `config.yaml`
(startup > pinned views) has an empty view and phrase name

## clean up

db row identification should not be based on the database id instead the code_id should be used. *_ID pinned db rows e.g. words should only be used for tests.

### config value 0 is treated as missing

`config_numbers::get_by` (backend) returns the fallback if the config value is 0, so an explicit 0 or `false` in `config.yaml` is ignored whenever the fallback is not null (e.g. a switch with a true fallback). The workaround is `get_by_names` (see `config_numbers::pod_switch`).
Suggestion: only a missing value (null) is missing, so `get_by` uses the fallback only if the value is null and returns a configured 0 as 0. The guard against an unwanted 0 (e.g. a zero list limit) moves to the getters that need it. Align the frontend `web/helper/config::get_by` to the same rule. It already keeps 0 only by chance, because `$val->value($msg)` returns the formatted text "0" and PHP 8 does not treat "0" as equal to null. Then remove the workaround note in `docs/llm/architecture.md` (*Using a config.yaml setting in a script*, step 3).

## unlink import chain time measurement

If more than one json is imported make it optional either to count the percent load of all import files or per json file.
As the log below shown it seems that at the moment the elapse time is nor resetted for each import json. In a first step reset all count parameters for each json import file so that the percent ist always the person of load per json file.

455.2125 import time_definition.json (5 kBytes)
455.7386 import time_definition.json 100% 18.77s / 18.77s  check 4739 formulas (42975.6 formulas per sec vs. 5)
455.7386 import time_definition.json done: 4739 byte
455.7397 import base_phrases.json (6 kBytes)
456.1197 import base_phrases.json done: 6144 byte
456.1209 import base_views.json (10 kBytes)
456.4491 import base_views.json done: 9884 byte
456.4501 import solution_prio.json (105 kBytes)
456.9500 import solution_prio.json 54.6% 19.981s / 36.629s  count 9 results (665.8 results per sec vs. 480) e.g. poverty,reward ratio,trillion,EUR per person year,high: 0.025 (group_id ) for user 1 (zukunft.com system)
457.7437 import solution_prio.json 60.3% 20.775s / 34.426s  Add 155 words (324.2 words per sec vs. 340)
458.3303 import solution_prio.json 64.2% 21.361s / 33.279s  Add 68 triples (240.9 triples per sec vs. 300)
458.8901 import solution_prio.json 67.7% 21.921s / 32.383s  Add 20 triples (314.7 triples per sec vs. 300)
459.4951 import solution_prio.json 70% 22.526s / 32.192s  check 176 triples (38451.8 triples per sec)
460.0975 import solution_prio.json 77.6% 23.129s / 29.795s  save 1 values (100.3 values per sec vs. 300) e.g. global,human,population,billion: 8.5 (phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 273,198,159,14) for user 1 (zukunft.com system)
460.6002 import solution_prio.json 79.5% 23.631s / 29.709s  Add 4 words (429.6 words per sec vs. 340)
461.1050 import solution_prio.json 79.6% 24.136s / 30.306s  save 33 results (214.1 results per sec vs. 210) e.g. citizen participation,reward ratio,trillion,EUR per person year,high: 0.225 (group_id 10-0M-06-2H+32+) for user 1 (zukunft.com system)
461.1681 import solution_prio.json done: 104746 byte
461.1695 import country.json (9 kBytes)
461.8019 import country.json 100% 24.833s / 24.833s  load 9 formulas (2744 formulas per sec vs. 4000)
462.3377 import country.json 100% 25.369s / 25.369s  load 1 components (1149.4 components per sec vs. 4000)
462.3548 import country.json done: 8542 byte


## to recheck

Extra backend call. In normal mode, frontend::phrase_view_id loads the phrase from the backend for every url with id and without m. It isn't served from the request cache.

## job list

the job dashboard of a user (views::USER_JOBS_ID, linked by 'Jobs' in the user menu) shows the jobs of one page of
cfg job_list::load_sql_by_user, the newest request first: an active job that has more newer jobs of the user than
one page (sql_db::ROW_LIMIT) is not shown; load the active jobs of the user and the last ended jobs
(job_list::ended_limit) in two queries, each with its sql fixture, so that every active job is shown

## phrase default view

add e.g. a pie chart to the default phrase page with the top impact on the phrase e.g. for the 'global warming' default page show the 'co2-eq emissions by sector'

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** admin dashboard (size L, two phases; re-pin, because new job types and statuses are seeded). The admin
jobs of the retired http_old scripts (`pending_prio_2.md` "### the import of the system data and the recalculation
of all results as admin jobs") and the `sys_log_detail` view of "fill the language, log, import, ..." are done here. All agents add their own functions to
`web/component/execute/system_page.php`; the lead merges the dashboard layout.
- phase 1, five agents in parallel:
  - agent health: "system health", the read only button, the ip and email lists, the health section and the sanity api
  - agent errors: "errors", the backend selection, the sys log detail page and the summary line
  - agent logins: "failed logins", the ip address from the entry point, the db test and the retry delay
  - agent usage: "usage and settings"
  - agent security: "security", the whitelist state and the blacklist with the change log
  - stop for a run with re-pin
- phase 2, one agent: "jobs", the job views, the recalculation job, the reload of the base configuration, the config
  change requests and the calc status, each start refused for a non admin

## admin dashboard

### system health

add after each user of the admin dashboard column "Server time per user" (system_page::admin_user_load)
a button that sets the user status to user_statuum::READ_ONLY: enforce the read only status in
cfg user::is_blocked, add an admin only status change to api/user (refuse system users) and a frontend
action like action_job; check before that the server-to-server put sends the csrf header
(rest_call::set_session_token is only called in the tests)

add to the admin dashboard a list of top 10 (config.yaml value) ip-address ranges that have done most requests
and one list with ip-address ranges that have done most db updates (the threshold for a critical number is also a config.yaml value)
after each user should be a button that moves the ip_address to the blacklist

add to the admin dashboard a list of top 10 (config.yaml value) email servers that have done an account opening
(the threshold for a critical number is also a config.yaml value)
after each user should be a button that moves the email server to the blacklist

add to the admin dashboard a system health section with the release number
(read from the git versioned file of pending_prio_2.md "move the release number in a file"),
the db version, the result of cfg/db/db_check, the age of the config cache
and whether config.yaml is newer than the cache, and the number of cached pages;
use the same data for an admin only sanity api that monitor tools like checkMK can call
(docs/todo.md "create a sanity API for monitor tools")

add to the admin dashboard the number of user sandbox rows that are equal to the standard value and can be removed (the del_usr_cfg() cleanup of the dsp_sandbox_* family that belongs to the system consistency checks, see pending_prio_2.md) and the number of possible duplicates (input of find_duplicates), each with a link to the cleanup job resp. the list

### errors

move the selection of the unassigned errors and the pending error fixes from the frontend to the backend: add to cfg/system/sys_log_list::load_sql a filter by status and by solver (none = unassigned), let api/sysLogList use the requested type instead of ignoring it, add the sql fixture for each new query and replace in web/component/execute/system_page.php::admin_errors_unassigned() and admin_errors_delayed_fix() the client side filtered() on the newest sys_log_list::ADMIN_READ_SIZE entries by the backend selection, so that an older open error of a pod with many open errors is also shown

fill the sys_log_detail view (the link target of error_log, error_update and the admin dashboard) and web/component/execute/system_page.php::error_log() with the page of one sys log entry: error_log() of the error log view (m=65, views::ERROR_LOG_ID, linked from the critical error message of cfg/log_text/text_log_functions.php as /http/view.php?m=65&id=<sys_log id>) returns only 'error_log placeholder' (snapshot src/test/resources/web/html/views_by_id/sys_log/65_sys_log_2.html), while web/system/sys_log.php::page_view already creates the page of one error entry and has no caller any more since http_old/error_log.php is retired; load the sys log entry by the id from the url, show it and add a page test; link each row of the dashboard error tables to it and allow the admin to assign the error to themselves, to set the status and to add a solution text; a normal user may only see their own errors

add to the admin dashboard a small summary line above the error tables with the number of open errors per sys log level (fatal, error, warning), the number of new errors in the last 24 hours and the number of error emails sent and suppressed today (see the system@zukunft.com email account in the section 'email accounts', max 5 per day by config.yaml)

### failed logins

user::login writes each failed login as a forced warning to sys_log (text sys_log_functions::LOGIN_FAILED_TEXT, the typed name as description) and the admin dashboard groups them by the typed name; still missing: the ip address (sys_log has no field for it and user::login must not read $_SERVER, so the entry point has to pass it), a db test that a failed login writes the sys_log row, the increasing login retry delay of docs/todo.md ("add an increasing login retry delay to avoid brute force attacts") based on these rows, and a selection of the failed logins in the backend instead of the newest sys_log_list::ADMIN_READ_SIZE entries

### jobs

link each job of the delayed jobs column to the job_detail view

fill the job control view (m=83, views::JOB_CONTROL_ID, process_list placeholder) and the job async view (m=82, views::JOB_ASYNC_ID, process_progress placeholder) in web/component/execute/system_page.php with the job list, the status of each job and the progress in percent of the running job (this replaces the ob_flush progress stream of the retired http_old/calculate.php), link them from the admin dashboard and add a page test

add a job type that recalculates all formula results (shared/types/job_types.php has only the per object triggers like value_update and formula_update; the queue building of the retired http_old/calculate.php with result_list::frm_upd_lst and formula::calc can be taken over) and let the admin start it from the job control view (m=83); it must run as an async job and not block the http request; the old controller was a denial of service target, because any user, even an ip user without a login, could start it by a GET request, so the new job must be startable only by an admin and needs a test for the negative case

add the 'reload the base configuration' action for an admin (import_file::import_system_data, the action of the retired http_old/async_process.php and the 'Force reloading the base configuration e.g. to check that the units definition are still OK' of http_old/user.php; see also the TODO in cfg/import/import_file.php) to http/server_admin.php or as a job type, with a confirm step, because the import overwrites the system objects; run it as an async job whose progress is shown in the job async view (m=82), not synchronously in the http request as the old page did, and add a test that a normal user cannot start it

add to the admin dashboard the open 'config change request' jobs of the users (see the section 'fill the configuration and quarantine views') with the config phrase, the requested value, the current value and an accept and a reject button; an accepted request changes the default of all users like the admin setting change of the settings page

add the calc_status view (outdated results and calculation progress) and show on the admin dashboard the number of outdated results with a link to it

### usage and settings

add to the admin dashboard a section with the x (config.yaml) most changed user settings: the config phrases with the most user overwrites, the number of users who changed it, the default and the most used user value, so that the admin can decide to change the default (docs/todo.md "the admin dashboard the x most changed user settings")

add to the admin dashboard a usage section with the number of active users today, in the last 7 and 30 days, the new signups and the number of changes per day by object type, read from the change log by one backend load with its sql fixture

add a section with the number of connected pods, their usage and the most likely and the latest SPAM posts (docs/todo.md "create an admin page with the numbner of connected pods, the usage an the most likely and latest SPAM posts"); show "not yet recorded" as long as the pod connection is not implemented

### security

add to the admin dashboard a security section that shows the state of the ip and user whitelist mode (server_admin/state.json), the newest entries of the database user and ip blacklist with the reason and the time and a remove button for each entry, and an input to add an ip address or range to the blacklist (docs/todo.md "allow admin users to change IP blacklist"); every change is written with the change log

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** group id follow ups, email accounts, the value and word edit views and two import and triple details (size
L; re-pin, because the value line component is split into new system components). "todo from group id change" are
review notes, whose points 3 to 5 are to fix. One phase, five agents in parallel:
- agent group id: points 3 to 5 of "todo from group id change"
- agent email: "email accounts", the two accounts in `.env.example` and the error mail limit of `config.yaml`
- agent value line: "add value", the split of `system form phrase value line`
- agent edit mode: "word default view", the edit mode url vars with their numeric prefix, the inline edit and add of
  values, the formula unlink and the triple list with its add icon
- agent names: "json import: word and triple names", the import check with its exceptions

## todo from group id change

Things to fix or check
3. The unit majority counts every number. split_by_unit counts low/high range numbers as well, so a unit stored with ranges counts up to three per row against one per row for another unit. That's fine for the start page today; counting distinct rows would be exact.
4. The MySQL search needs MySQL 8. REGEXP_LIKE(…, 'c') doesn't exist in MariaDB, which docs/todo.md names as a possible target.
5. pg_unpadded does a little per-row work. It checks the field types of every Postgres row. PHP caches the type names, so it's cheap, but the char columns could be found once per result instead.


## email accounts

add to .env (.env.example) a system@zukunft.com email account that is used to email admin@zukunft.com any time a system error has accused but max 5 (config.yaml parameter) emails per day.

add to .env (.env.example) a noreply@zukunft.com email account that is used to send non signup messages to the user e.g. if they have reached a top ranking in the user trust list 

## add value

split the 'system form phrase value line' component into separate components if possible e.g. one component for the 'selected phrases', the 'add phrase selector' the 'find and select phrase button' and the 'value type selector' 

## word default view

in the values column of the word and triple default view show after the column title 'values' additional an edit icon that is grey if no user is logged in. If a user is logged in the section of the values will change to "edit mode" which means that after each value an edit icon is shown, that can be used to inline change the value. This probably implies that an editional set of edit mode parameters needs to be added to the url_var. The suggestion is to use a numeric prefix for the edit mode parameters

if in the word and triple default view the edit mode add a plus icon at the end of each value group that can be used to inline add new values. if the puls icon is pressed the group header plus all common phrases of the group are shown in one additional line in the table. Another additional line shows a phrase selector to add additionalal phrases for the new value. the next additional lines show a field for the values and the value type and a cancel and save button. 

edit icon for formulas that allow to unlink formulas

add a list with the triples and a plus sign to add a new triple

## json import: word and triple names

add to the JSON import check that word and triple names in English start always with a small letter with a few exceptions based on triples on the same json import file: if the name is a symbol or a country 

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the open points of the start page results (size M; re-pin, because the problem files change). Every
problem file follows the pattern of the global warming row. One phase, two agents in parallel: agent percent with
the '%' format of a percent column with an empty cell and agent meanings with the qualifier triples of `power` and
`displacement`, if the developer accepts the changed phrase groups

## start page

if in the component 'table with related columns' all values of the column are in 'percent' the values of this column are formatted with '%', but if one cell is empty, that default format is used. Change it, so that all 'percent' values use the '%' format independent from the other values of the table.

the global warming row of `start_page/problem_global_warming.json` is the pattern of all problem
files: seventeen of the eighteen numbers of the row are results, five target
values and their twelve bounds, and the file states only the inputs behind them; the loss reduction
of the public CBAM calculation is an assumed input. a calc validation may use a
result that the same file has reproduced before it, so the entries are ordered target first, range
afterwards, and a result that did not reproduce is never an operand.

the chain of the row, each step an own formula:

| result | from |
| --- | --- |
| potential loss in trillion EUR | world GDP * annual damage share |
| loss reduction in percent | an assumed input: 72.73 percent of the public CBAM calculation, so the gain is 1.6 trillion EUR |
| potential loss in GDP percent | minus the annual damage share * the long run growth factor |
| potential loss in HTP percent | the GDP share * the HTP to GDP damage factor |
| initial effort in person year | the annual damage in money * the effort per trillion EUR |
| potential gain in billion HTP | minus the HTP share * the world HTP * the loss reduction |
| each low and high bound | the target * an own probability range factor |

four rules that the pattern depends on:

- the range formula selects the target by the word `assumed` and the factor by
  `probability range factor`, so a factor value never carries `assumed` and every target does
- a factor value must carry no phrase that names a column of the ranking (`potential`, `loss`,
  `gain`, `initial effort`, `loss reduction`), else the table sorts it into that column and shows it
  as the bound of the cell. it is scoped by the units and the subject instead, e.g.
  `global warming, trillion, EUR, probability range factor, low`
- the factor of each measure must be the only factor whose phrases fit the context of that measure
- the two bounds are calculated separately, so a range may be asymmetric; a loss stated as a
  negative share simply gets the two factors the other way round

what is still open:

- three inputs are placeholders for a real model, and every problem uses them: the long run growth
  factor of 16, the HTP to GDP damage factor of 1.15625 and the world HTP of 1189.19 billion. the
  growth factor should become a damage function of the expected warming and the world HTP the
  population times the horizon of the ranking
- the world HTP of 1189.19 billion does not fit the other HTP numbers of the pod: the global welfare
  baseline of theses_complex_simple.json is 8 billion people * 0.6 waking welfare fraction = 4.8
  billion HTP per year, and `HTP = HTP percent * global human population` of solution_prio.json
  gives 8.5 billion, so the tuned number is about 250 times bigger. it is the horizon that is
  missing, and until it is stated the gain column of every problem file carries the same open factor
- the probability range factor is stated per measure. it is a step function of the confidence in the
  view-validation table of solution_prio.json, and `factor = 0.5 / confidence` reproduces every row
  of that table, so it could be calculated from the confidence value instead

the 46 climate solutions of the former `start_page/co2_eq_reduction_ranking.json` live in
`problem_global_warming.json` since 2026-09-25, because the ranking of the solutions and the
problem row are one topic: each solution has its reduction potential, fulfillment probability and
initial effort in billion USD, the expected return and effort return score of the co2 ranking, and
as parts of the solution "reduce climate gas emissions" the expected return centre, loss reduction,
gain and initial effort in the measures of the start page ranking, with bounds, 10 results per
solution. the file is self-consistent again, so no import order and no database is needed to check
it. what is still open:

- the emissions 52.4 and 65.6 (`minimum`/`maximum` of `global greenhouse gas emissions 2019`) would
  make every context with `minimum` or `maximum` ambiguous, so the chain computes the expected
  return centre without the emissions first and divides by the emissions in a context without the
  two words; the bounds use one probability range factor per solution for the loss reduction and
  the gain
- four expected return centres (nuclear energy, soil carbon buildup, green hydrogen, supply chain
  laws) are exact halves at the third decimal, e.g. 0.225: `calc_internal` passes the result of
  a bracket through a string, which rounds 0.44999999999999996 to 0.45, so the parser yields the
  exact 0.225 and the plain number reproduces; a check that calculates with floats only (e.g. a
  python replay) gets 0.22499999999999998 and rounds the other way, so a replay must use the php
  parser; a calc validation that compares with a tolerance instead of rounding would end the issue
- the co2 entries keep their style (numbers as json numbers, `"assigned"` lists) next to the
  problem entries (numbers as strings, `"assigned_word"`); the repo formatter can unify them
- the `expected return` bounds of all 46 climate solutions are calc-validations of the
  `expected return formula` (minimum times minimum, maximum times maximum) since 2026-09-25; the
  stated values stay next to the results, as the coal phase-out entries did before

the 44 populism solutions of `problem_populism.json` (since 2026-09-25) follow the climate solutions:
a triple `populism solution` (solution of populism), `populism solution is part of avoid wrong
decisions`, one word plus `<name> is a populism solution` per measure, and per measure the assumed
reduction potential (share of the GDP decline it avoids when fully in place), fulfillment probability
and cost in billion USD, from which the loss reduction (potential times probability), the gain (the
gain formula of the problem, so a measure's gain is its share of the 34.1) and the effort (cost times
the 0.054545 person years per billion USD of the carbon border tariff) are calculated with bounds by
one range factor pair 0.4 / 2.5 per measure, 9 results per solution. what is still open:

- no source has such numbers for populism: every potential, probability and cost is an own
  estimate, marked `assumed` and reasoned in the value description, and the potentials are not
  additive (they sum to about 3.3, because the measures overlap)
- values and results use the qualified name `fact-checking (populism solution)` for every measure,
  because fact-checking, media literacy, prebunking etc. are measures of the disinformation problem
  too and the same user must not state two numbers for one phrase group; the climate solutions
  qualify only the names that clashed at the time (`research (climate solution)`)
- a measure with a space is a composition triple of single word atoms (`civic education` =
  education kind of civic, `campaign finance reform` = reform of `campaign finance`), the head noun
  as from, an adjective joined by `kind of`, a noun by `of`, a preposition of the name by its verb
  (`access to electricity`, `step-up in basis`); a measure whose name has no preposition that a
  verb covers is rephrased (`taxing capital gains as income` = `income tax` on `capital gains`,
  `privacy by design` = design with privacy, `safety evaluations before deployment` = safety
  evaluations of deployment, because `before` is a word and no verb); the same table serves all
  problem files, so a shared building block is declared verbatim in every file that uses it
- `open data` is merged into `transparent government data` and `local self-government` into
  `decentralization`; the merged names are only mentioned in the descriptions
- the costs are in billion USD next to the EUR of the problem row, so that the climate calibration
  of the effort is reused verbatim
- the gain factor 0.102411 is shared by the solution and its parts, so its phrase group no longer
  names `avoid wrong decisions`

the 35 biased information solutions of `problem_biased_information.json` (since 2026-09-25) follow
the same pattern as parts of the Delphi method: `biased information solution`, `<name> (biased
information solution)`, assumed reduction potential, fulfillment probability and cost in billion USD,
9 results per solution, the gain factor 1.00909 shared with the solution. what is still open:

- own estimates without a source, as for populism; the potentials sum to about 2, so they are not
  additive either
- `wisdom of crowds` is merged into `independent judgment aggregation` and `inoculation` into
  `prebunking`; the Delphi method itself is the whole and has no part of its own
- `prebunking` and `fact-checking` are re-declared name-only and `media literacy` as the verbatim
  triple, because `problem_populism.json` imports first and owns them; each problem qualifies its
  own copy
- the five problem files share one general formula pair `loss reduction of a solution part` /
  `initial effort of a solution part`: the home is `problem_populism.json` (the first import), the
  other four repeat the two formulas verbatim, so the import merges them by name

the 31 wealth concentration solutions of `problem_wealth_concentration.json` (since 2026-09-25)
follow the same pattern as parts of the basic income, the gain factor 0.29899 shared with the
solution. what is still open:

- own estimates without a source; the potentials sum to about 2.4
- `universal basic income` is the solution `basic income` itself and has no part of its own;
  `estate tax` is merged into `inheritance tax` and `baby bonds` into `universal basic capital`
- `wealth cap at the value of a statistical life` is built on the `wealth surcharge` of the file
  (`wealth surcharge` on `value of a statistical life`), so the measure of the list and the concept
  paper phrase are linked
- `affordable housing`, `anti-corruption measures` and `minimum wage` are re-declared as the
  verbatim triples without description, because `problem_populism.json` resp. `problem_poverty.json`
  import first and own them

the 34 poverty solutions of `problem_poverty.json` (since 2026-09-25) follow the same pattern as
parts of the poverty research, the gain factor 17.92188 shared with the solution. what is still open:

- own estimates without a source; the potentials sum to about 2.6
- `negative income tax` is merged into `universal basic income` and `mobile money` into `financial
  inclusion`; `anti-corruption` of the list is the existing word `anti-corruption measures`
- `anti-corruption measures`, `social safety nets` and `affordable housing` are re-declared as the
  verbatim triples of problem_populism.json without description; `economic growth` is the triple
  of economics.json (growth kind of economic), which imports later, so the poverty file is its home
  and carries the description

the 35 black-box AI solutions of `problem_black_box_ai.json` (since 2026-09-25) follow the same
pattern as parts of the public AI, the gain factor 0.294318 shared with the solution. what is still
open:

- own estimates without a source; the potentials sum to about 2.1
- `EU AI Act` is merged into `risk-based regulation` and `model cards` into `open model
  documentation`; `red teaming` is re-declared as the verbatim triple, because
  `problem_biased_information.json` owns it
- `open-source models` and `public AI infrastructure` are parts of the definition of the solution
  `public AI` (open source availability, public good), so they overlap with the whole more than the
  other parts do

two words carry two concepts in the main data and lost the later description on 2026-09-25, because
the import merges by name and the home file wins: `power` (the exponent of
math_propagation_of_uncertainty.json, the energy per time of economics.json) and `displacement`
(the pushed out generation of pv_switzerland_co2.json, the vector of physics.json); a `must be one
of` qualifier triple per meaning (`power (math)`, `power (physics)`) would give each its description
back, but changes the phrase groups of the values that use the bare word

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** open review notes of earlier changes (size M). "temp", "add formula" and "start page temp" are review
notes: the lead asks the developer the decisions they name ("Worth a decision" 1 to 4, the judgement call of
"temp") and removes what is done or declined. One phase, three agents in parallel:
- agent triple fixtures: the not found triple 998 of `del_triple_wf6` and `change_triple_wf5` in "add formula", the
  cause first, with a test
- agent messages: "Nice to have" of "add formula": the error workflows that assert the reason and the word name of
  `SYSTEM_TEST_INVALID_EXP`
- agent result page: "start page temp" 1 and 4: the tests of the three loaders and the include order

## temp

One judgement call to confirm in the fix itself. REFRESH looks like a render var but is deliberately not in CONTROL_VARS, because formula::url_mapper() reads it, so it does influence the mapping. If you disagree, that is the place to say so.

## add formula

Nine triple fixtures gained a warning that needs your judgement. workflow_write/del_triple_wf6/* (8 files) and the last step of change_triple_wf5 now render: the triple with id 998 cannot be found; it may have been deleted That is a direct consequence of the api fix: before, end_api() appended an html error page behind the json, json_decode() failed, api_curl_call() returned an empty array and load_by_id() did nothing — the backend's answer was silently dropped. Now the body is clean json, so the frontend reads it and reports. The message itself is the pre-existing OBJECT_NOT_FOUND path, so the question is whether that load should fail in those steps. My suspicion is the triple id changes during the write run (a rename by a non-owner writes a new row), and del_triple_wf6 then opens the old id. Worth one look before the fixtures are accepted — it is the kind of signal the snapshot baseline exists for.

Worth a decision

1. The page cache has no age check: a write deletes the cached pages of the user (frontend::drop_cached_pages), but db_cache_page::html_by_url() still returns the stored row regardless of age, unlike json_by_key. The coding rules ask for is_outdated() on a cache.

2. end_api() no longer writes a NOK message to sys_log. That is the fix for the corrupted json and the false "end_api error" rows, but a backend rejection that is not an error now leaves no admin trace at all. If you want to keep the trace, a log_warning on the non-error branch would do it without touching the response.

3. test_mappers::formula_url() still emits the generic url_var::TYPE while the form posts fy. It only builds render urls, and the word does the same, so it is consistent within that file — but it no longer matches the mapper.

Nice to have

- frontend::session_user_id() reads $_SESSION inside a function. It follows the documented boundary pattern of session_token() right above it, but

2. The error workflows cannot fail. They only snapshot, so the silent no-message state above passes as "correct". Once the message works, each error workflow should assert the reason (assert_text_contains), which is also what makes them a regression test rather than a recording.
3. url_var::REFRESH_TERMS now has no producer in the frontend (only refresh_from_url still accepts it). It is a url contract, so I left it — your call whether to retire it.
4. formula_names::SYSTEM_TEST_INVALID_EXP names a word ("System Test Word Never Added") from formula_names; a reserved-but-never-added name would sit better in word_names.

## start page temp

The new snapshot does not actually show a longer list. 1_start_page_more.html is line-for-line identical to 1_start_page.html apart from the 9dls=20 back targets and the dls=20 carried into the full-table link — same six table rows. So the test pins the url and mapping contract, which is the regression, but not the "more rows" behaviour, because the test cache's value list is shorter than the short limit. The _more name may mislead a later reader; making it a real witness needs a start-page fixture with more rows than the short limit.

1. Should fix — the three backend loaders are untested. The regenerated coverage doc lists load_values_used, load_results_used and load_formulas_used each with 0 unit test calls (code_test_coverage.md:1512-1523). The three renderers and name_link are covered (2 → 4 calls), but the new selection rule — source-group phrases matched with and, fallback to the result phrases matched with or — is the core behaviour of this change and nothing exercises it. The project's pattern for a db loader is an sql-creation test (result_list_tests::assert_sql_by_val), which would fit here.

3. Nice to have — the result changes query has no table filter. The new fixture change_value_by_res_prime_last.sql selects change_values_prime by group_id alone (inherited from the value path), so a value change with the same id would show up in a result's changes tab. Result ids carry the formula id, so the id spaces do not collide today — worth a comment or an explicit table filter if that ever changes.

4. Nice to have — web/result/result.php:47: the two new includes make the local alphabetical run PHRASE → RESULT → VALUE → USER; VALUE belongs after USER.

5. Nice to have — docs/code_object_name_exceptions.md gained $res_tab (the tab-box test variable, mirroring $val_tab on the value side).

6. For the record: a result built from an url renders the three columns as nothing — no message, no error (the choice documented in the renderers, following ui_list::formula_list() for a word). An empty column therefore means either "nothing used" or "not loaded"; only the loaded page distinguishes them via the info messages. And system show result value is now linked by no view, left defined so the component ids do not shift again.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** fill the configuration, job and skeleton views (size L, two phases; re-pin, because the view ids are pinned
after the reset). `sys_log_detail` is part of the admin dashboard prompt; quarantine stays postponed. Each agent adds
its own functions to `web/component/execute/system_page.php` and a page test per view.
- phase 1, five agents in parallel: agent config with the user and the admin configuration view and the config change
  request job, agent language, agent log with the change log views, agent import export and agent find lists with the find
  and object list views of "fill the language, log, ..."
- phase 2, two agents in parallel: agent jobs with `job_detail`, `calc_status` and the job placeholders, and agent
  placeholders with `search_full`, `undo`, `error_log` and `system_log` (fill or remove); the lead pins the view ids
  after the re-pin run

## fill the configuration and quarantine views

the views user_config, admin_config, user_quarantine and all_quarantine still show only the "system body not yet
available" hint

user configuration - show the standard user configuration and the overwrites of the user (config_numbers::load_usr_cfg via api/config)

system configuration - the system configuration is shown read only (`config_tree`); add the possibility to request
changes: a change request is saved as a job of a new job type 'config change request' with the config phrase and the
requested value as parameter, so that the admin sees and handles it in the all jobs view

admin system configuration - show the full system configuration to an admin with the possibility to adjust it (api/config
has no write path yet)

user quarantine and all quarantine - postponed until it is defined what quarantine is and how data is moved there

the existing job views job_async, job_control and job_check still show placeholders

## fill the language, log, import, export, process, find and list skeleton views

these system views show only the "system body not yet available" hint:
- language: phrase_translations, language_forms (api/languageForm), translations_missing, list_languages
- system log: sys_log_detail (link target of error_log, error_update and the admin dashboard)
- change log: change_log_user (with undo per row), change_log_recent, object_history (incl. api/changeLogLinkList),
  change_detail (old and new value with revert)
- import: import_result (linked from user_jobs, today only its title), import_url
- export: export_selections (the saved selections of the export forms), export_object, export_ready (download of a job)
- process: job_detail (link target of user_jobs and all_jobs), calc_status (outdated results and calculation progress)
- find: value_find (api/valueList), ref_find (by external id), find_duplicates (admin, input for quarantine)
- object lists: list_words, list_triples, list_sources, list_refs, list_formulas, list_views, list_components

job_detail and calc_status use a user as the main object in the view mapping, because the unit test url mapper has no
show url for a job yet

also fill or remove the existing placeholder views search_full, undo, error_log (the entry by its id is declined, see
the end of `pending_prio_2.md`) and system_log (no components); the verbs view is noted at the end of
`pending_prio_2.md`

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the missing workflows and small page fixes (size L; re-pin, because the confirm pages add system views).
"maybe to fix" is decided by the lead (a load before the sort is either fixed for all three loaders or moved to
prio 2). One phase, five agents in parallel, each with its workflow snapshots:
- agent links: the link and unlink workflows of "general" with the fa-plus icon and the confirm page of a formula
- agent quick: the quick workflows of "general"
- agent groups: the group add, change and del workflows
- agent views check: "views", which `views_by_id` snapshots are useful, as a list for the developer
- agent pages: "admin" (the system errors entry of the admin menu) and "main pages" (the logout page)

## workflows

### general

add the missing workflows link workflows such as

- link a formula to a phrase
- unlink a formula from a phrase
- link a component to a view
- unlink a component from a view
- link a view to a term
- unlink a view from a term
- add a child view to a view
- remove a child view from a view

add a fa-plus icon at the end of the phrases linked to a formula in the formula default view and add and edit view that,
based on url_to_action, call a confirm page that shows something like 'link phrase xxx to formula xxx' with a cancel and
confirm button

add the missing workflows quick workflows such as

- add a word or select a phrase
- change a value
- change a result
- select a term and add it to a formula

add group add, change and del workflows

## views

check if the views_by_id are 'useful'

## main pages

in the logout page (`system_page::logout_body`) label the back button 'OK' instead of `FORM_FIELD_BACK` and make the
"you have been logged out" bigger than a plain `p`

## maybe to fix:

Limit before sort — load_values_similar () reads with value_list::read_limit (), but the impact sort happens in the
   renderer (list_most_relevant). With more matches than the limit, the highest-impact similar values can be cut before
   sorting. Same pattern as word/source::load_values_related, so consistent — just noting it.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** cleanup scripts, value_base abstract and the open points of the object pages (size L). One phase, six
agents in parallel:
- agent scripts: the check scripts of "cleanup" (default page of each main class, the shown fields, the queries
  without a limit) and the open API check in `/test/test.php`
- agent docs speed: why the diff of `docs/code_functions_all.md` takes long
- agent views menu: the edit link of each alternative view in the edit icon menu and the view selector link of the
  word default page
- agent value: `value_base` abstract
- agent counts: the count query of "verb default view" and "user page", and whether the triple name fields are needed
- agent change log: the empty field name of `change_log_list::table_field_to_query_name` for all branches, with the
  renamed prepared statements and their fixtures

## cleanup
check why diff for docs/code_functions_all.md still takes very long

write a php script that checks that a default page for all main classes exists and that the default pages show all
fields that are not explicitly defined as not_show

create a script that checks that all fields of the main classes are shown on the related default view, add and edit view
except the fields that are explicitly excluded

create a script loops over the resources that lists all queries '*.sql' that does not have a limit and that does not
have a unique db id in the where condition.

complete the check of the open_api specification in /test/test.php: `api_tests::run_openapi_test` checks only that a
controller exists for each tag, the reverse check is a `TODO Prio 2`

in the edit icon menu add after the name of each alternative view a link to edit the view and make the view name a
link to the view default page

remove the component of the view selector link (`RELATED_SYSTEM_VIEW_SELECTOR`) from the word_default view: it renders
nothing since the view versions are part of the edit menu of the navbar

make value_base abstract: value_base is only the shared parent of value, value_time, value_text, value_geo and
value_time_series, but it can still be created, and because the table name is derived from the class a value_base
object queries the not existing table value_bases_main (e.g. test_values::cleanup used new value_base() until the test
value cleanup was activated). declare the class abstract, turn the functions that each child must overwrite into
abstract functions (e.g. value(), which sandbox_value today only reports at runtime as 'expected to be overwritten'),
check if sandbox_value can be abstract as well, and replace any remaining creation of value_base or class based
creation from def::VALUE_CLASSES (e.g. in the test mappers) with the matching concrete value class

### verb default view

a cut list shows that it continues, but not by how much: the verb page ends the triples with '...' without a number,
because the loaded list is itself cut by the read limit, so the number of the remaining triples is not known (unlike
value_list::more_tail, which knows the count within the loaded list). the exact number needs its own count query, the
same open point as the per type count of the user page

triple_fields::FLD_NAME_GIVEN and FLD_NAME_AUTO are null for all 971 triples of the test database, although the import
sets a name for each of them: the generated name lands in triple_name only, so a query that needs to know whether the
user has given an own name cannot tell. check if the import should fill name_generated and if the two fields are needed
at all beside triple_name

## user page

a group of the 'all_user_overwrites' column shows only the changes of the shown page and not how many overwrites of that
type the user has: change_log_actions::GROUP_BY_TYPE splits the rows into one table per object type, but the list is cut
to the configured row limit before the split, so a group holds the newest changes of its type and not all of them. a
count per type needs its own query that counts the user sandbox rows per table; user_list::load_sql_count_all_rows
already builds that union per user and would only have to keep the per-table counts instead of summing them

## component page tabs

change_log_list::table_field_to_query_name returns '_of_cmp' for a component changes tab (leading underscore) and logs
it although an empty field name is the normal case of load_obj_last; the same wart exists for the triple, verb, group,
value, formula ('_of_frm'), source, view and component branches, whereas the word, result, ref, user and type branches
handle the empty field name properly - fixing all of them renames the prepared statements and churns the committed
fixtures, so it needs its own change

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** triage of "more" (size L, two phases). The section mixes open tasks and review notes of old changes.
- phase 1, lead: check each item against the code, remove what is done or no longer true and sort the rest into the
  groups of phase 2; ask the developer the items of "Worth deciding"
- phase 2, up to five agents in parallel, each with one group: agent reset (the silent not-ok of the forced reset,
  the type of a no update import and the dropped fill results), agent buttons (the button review,
  `dsp_edit`, the tooltips with the object name and the dead code in `web/`), agent lists (the verb list add button,
  the docblocks, `text_h4`, the sort test), agent fixtures (the snapshot that was never regenerated) and agent views
  (the last component without `div_row`, the owner field, the view relation position, the empty changes tab)

### more

find and fix the silent not-ok on the fresh-database reset path: during reset_db_forced the request message reached the
config check of db_check with status NOK but without any error text (only the DONE and 'finished successful' infos), so
a sub step of the fresh-db startup (user creation, type fill or base import) returns a failed message without recording
the reason - a 'never fail silently' violation; the broken-sql side effect is fixed (db_object_seq_id::sql_write now
uses a build-scoped message), so the next forced reset should surface which step it is

decide how a no update import should treat the object type: sandbox_typed::diff_msg skips the type when $ex_def is set,
so a re-declaration with another type is never reported and the later import file silently wins; company.json declares
the components "Cash Flow Statement" and "company with ratios" as calc_sheet and companies.json declares the same names
as values_related resp. word_value_list, so today companies.json overwrites the type of company.json without a message;
either report the type like the other fields or give the two files their own component names resp. one code_id to merge
(see docs/llm/json_views.md)

thread the two fill () results of the no update import in sandbox_list_named::update: both $sbc->fill ($dbo, ...)
and $dbc->fill ($sbx, ...) drop the returned user_message, so a permission problem of a fill setter (e.g. component::
set_ui_msg_code_id for a user without can_set_ui_msg_id) is lost instead of being reported

review buttons

deprecate dsp_edit

review $msg

repeat the check of the fields in the default page, the my tab and the fill of 'all_user_overwrites' for refs,
term_views and any missing main or link class

Worth fixing
formula button tooltips lost their object name
button is now btn_edit () with no $url_arr at view.php:171 and word.php:751.
Unused additions in tests: graph_tests.php:60-62 adds $base_url, $
lan, $url_arr — none used in the file; languages is imported unused in both graph_tests.php and horizontal_ui_tests.php.
Tooltip regression, visible in base_ui_tests.php:512: the delete title went from delete this formula of scale minute to sec to delete this formula — the object name dropped out of the button title. Intentional?
Nit: shared/const/words.php:335 inserts SOLUTION after STATEMENT, breaking the alphabetical order of that list.
horizontal_ui_tests:106-111 calls these for many classes but only asserts the icon is present, not the url — so nothing catches it.
dsp_list () drops the add button on an empty list. $vrb is assigned inside the foreach, so it stays null when there are
no verbs and the if
($vrb != null) block is skipped — a user looking at an empty verb list has no way to add the first one. The old free btn_add () was unconditional. The button also now belongs to whichever verb happened to be last in the list, which reads oddly for an "add new verb" action.
$add_script in dsp_list () is now dead (verb_list.php:131) — nothing consumes it since btn_add () builds its own url.
Two url styles on one page, visible in the new snapshot: list () emits m=verb_edit / m=verb_add (code ids, via
html_base::list ()'s url_back) while the migrated dsp_list () button emits m=6 (view id). Same page, same action, two
conventions — the html_base::list () side has not been through the #247 migration yet.
My architecture.md section pins the wrong parameter order. It writes add_obj ($obj, $
allow_duplicates, $msg), which matches ListOfIdObjects and sandbox_list_named but not the new type_list::add_obj ($
obj, $msg, $allow_duplicates). The new order is the one the rules actually require (a user_message parameter must be
required, so it cannot follow an optional one) — the two older siblings still have
Message $msg = new Message (). The doc should either not name an order or say the new one is the target.
sort_by_name ()'s docblock is now false (type_list.php:403). It justifies returning a copy with "because get () maps the position in the hash to the position in the list" — but get () no longer does that, it was changed in this same diff. Returning a copy is still right (a preloaded type list is shared for the whole request and must not be reordered under other holders), but the stated reason has to be the new one.
text_h4 () breaks the pattern of its siblings. text_h1/2/3 pass the matching level as the non-bootstrap tag (H2,H1 / H4,H2 / H5,H3); text_h4 passes self::H6, self::H3, so with UI_USE_BOOTSTRAP = false an h4 renders as <h3>. Invisible today because bootstrap is on — the snapshot correctly shows <h6>.
The snapshot does not actually exercise sort_by_impact (). Every verb from load_dummy () has impact 0.0, so the short and more versions fall through to the name tie-break and render alphabetically — identical to what sort_by_name () would produce. The new sort is unproven by the committed test; a fixture with distinct impacts (or an assert on sort_by_impact () directly) would close that.
$url_arr is unused in both verb_list_ui_tests.php:64 and word_list_ui_tests.php:57. Nothing on either page takes one.
The new component is not wrapped in the row col-md-12 column div — visible in 74_user_9.html: the first four components
each sit in <div class="row col-md-12">, the fifth does not. Since the request was specifically "in a fixed column",
this defeats the point of the placement.
The cause is pre-existing, not introduced here: view_exe::show () wraps a row only when it reaches the next component
($result .= $html->div_row ($row, $row_style) in the BELOW branch), and the final flush at line 271-273 is a
bare $result .= $row; with no div_row (). So the last component of any view has always been unwrapped — in the committed
snapshot it was user system errors that lacked the div, and now it is the new one. Fixing the flush to use div_row ()
with the same style resolution would wrap both, and would change the tail of many view snapshots.
rest_call::api_call ()
gained $extra_headers for a test-only need. The parameter exists solely so assert_api_get_not_permitted () can send X-Forwarded-For and reach the rejection arm — no production caller passes it. Defensible (the local test runner is an own-pod call, so there is no other way to exercise that branch), but it is production API surface added for a test.
The two skip-guards in assert_api_get / assert_api_get_by_text got looser. They now also skip when the response lacks an email field. That correctly absorbs the new core-json response when the admin login fails — but it also means a genuine regression that drops the email from the admin response would be silently skipped rather than failing. Narrower would be to check for the msg key or an explicit core-shape match rather than "email missing".
load_by_id_with_related () ignores the load_by_user result. The $msg is threaded and merged, so problems do reach the
user; but a failed change-log call leaves chg_log as an empty list, which the renderer cannot distinguish from "this
user has no changes" — the page then says "This user has not changed anything." even when the load failed.
The changeLogList branch has no permission check, justified in the comment as "the change log is public like on the
object pages". That is consistent with the existing by-object branch, which is equally unguarded — worth being
deliberate about, since this is the first endpoint keyed on a user id rather than an object id.
The budget can overshoot by design. A group renders whole once started, so the last group may push the total past the
limit — with your 20 and a 15-member group starting at budget 1, the page shows 21. The comment says so, and it follows
from your "cap each group / keep groups whole" choice, but the limit is a target rather than a hard ceiling. If you want
a hard cap, the last group would have to be truncated mid-way.
impact_group no longer defaults to the configured limit. Its $budget is now required and it uses max (0, $budget). Every
caller passes a real value today, but a future caller that passes 0 gets a section with no rows and a tail counting
everything — silently correct-looking, easy to get wrong. A
?int $budget = null defaulting to configured_limit () would be safer.
The per-group cap re-reads the config per section. time_groups () and relevant_phrase_groups () each call configured_limit () for $
per_group, and group_block () calls it again per group. Correct, just repeated work on a hot path; passing it down with
the budget would do.
The owner is still not rendered — the task is incomplete. No snapshot anywhere contains ow=. url_mapper::url_par ()
drops null values,
so $obj->get_user ()->name () is null when the test url is built, and the system show field owner component renders nothing on both 116_formula_link_1.html and 115_component_1.html. The transport chain exists end to end; the test fixture just never supplies the name.
view_relation start position is now an empty field. Removing the 'position missing missing' placeholder was right, but test_mappers::view_relation_url doesn't carry url_var::POSITION (and view_relation has no to_url_array override), so 43_view_relation_update_1.html renders the field with no value. Component link works (value="1"), formula link is fully wired. That is exactly the "unexplained asymmetry" the fix-the-pattern rule warns about — one of the three is wired, one reads from an existing url var, one can't.
Empty "Changes" tab on the formula link page. change_log_table_pure returns a table with when / who / what headers even with zero rows, so tab_box doesn't drop it. 116_formula_link_1.html shows a Changes tab containing only headers.
Two include_once lines commented out (yours): sandbox_named.php no longer includes its own parent sandbox.php, and type_list.php drops change_table_field.php. Same shape in web/sandbox/sandbox.php, where change_log_list.php is commented out while api_mapper does new change_log_list (). All load today, but each now depends on some other file loading the class first — the same class of fragility as the sandbox_link fatal.
Minor: $url_arr is declared but unused in source_ui_tests.php (used 4× in component_ui_tests.php).
And code_object_name_exceptions.md grew for formula_link — my test vars $lnk_fld_url, $
lnk_plain, $lnk_tab — against the rule that the list stays short.
load_sql_by_user_value () is public but has no external caller. load_by_user () is the only user. Its sibling load_sql_by_user () is public too, and the test calls it directly, so this matches the local convention — just noting it.
sort_by_time_and_cut () duplicates the web twin. The frontend web/log/change_log_list already has sort_by_time_and_what () + head (). The two apps are deliberately independent (docs/llm/frontend.md), so this is the accepted pattern rather than a DRY violation — but the backend now sorts and the frontend re-sorts the same list.
The changes table comment is the load contract. load_by_user () reading 13 tables rests entirely on that comment ("all tables except value and link changes"). If a value change ever lands in changes, it would be listed twice. Not currently possible, but nothing asserts it.
The fold is duplicated verbatim in the backend and the frontend std_table* function. That mirrors the existing prefix-strip duplication rather than adding a new pattern, so it is consistent, but both copies now have to move together.
change_log_list_word_1.json shifted by +3 (ids 6885→6888 …) — the re-import wrote three more change rows. That fixture
pins absolute change-log ids, so it will drift on every re-import; not caused by this change, but worth knowing.
docs/code_user_message_exceptions.md now reports db_object_seq_id.php:350 - user_message $msg = new user_message (),
instead of the full signature — the generator matches a single line and your reformat of api_json split the signature
across lines. Cosmetic, but the entry is now less readable than its siblings.

Worth deciding
Button tooltips lost their object detail. formula::btn_edit ()/btn_del () were renamed to *_back, so the formula page
now uses the generic db_object::btn_edit (), which passes
no $explain. Visible in formula.html: title="change formula for scale minute to sec" → "change formula", and "delete this formula of scale minute to sec" → "delete this formula". If that's intended, fine; if not, the new generic variants need an $
explain path too.
api/.htaccess — <FilesMatch
"^[A-Za-z0-9_]+$"> re-allows every extensionless name under /api, which is what the routes need. Worth noting it also re-allows any other dot-free file that lands there; a tighter alternative is listing the route names, at the cost of maintenance. Your call — the current form is the one I proposed.
code_object_name_exceptions.md grows by two: $lst_dbl
and $lst_empty are added to the verb_list line. Three instances in one scope is a legitimate deviation, but the file is supposed to shrink — $
vrb_lst, $vrb_lst_dbl, $vrb_lst_empty in the test would keep it flat.
test_verbs::list_short ()
mixes $this->verb_is () with self::verb_part () (the factory declares that one static) — harmless, just uneven.
In the base type_list::set_from_json_array (), the verb arm calls $vrb->api_mapper ($value, $msg) and ignores the
returned bool, while verb_list's override guards on it. Pre-existing, but the two now sit side by side.
ames_one_line () / the sort closures type the entries as verb|type_object while get () uses verb|ref_type|type_object.
ref_type extends type_object, so it works, but the two unions should read the same.
name_tip () entries without a description render as a bare <span>name</span> — a wrapper with neither class nor title.
Only "is a" carries a tooltip in the snapshot, since load_dummy () sets no descriptions.

- workflow/change_triple_by_name_wf8/wf8_show_edit.html still shows Used 0 times and was never regenerated.

api/formula/formula_body.json lost "usage": 7 and "ref_text" while gaining need_all_val. Nothing in this batch removes
either; both are db-state dependent (usage is written by a batch job, ref_text on save), so this may flip back on the
next regeneration — worth confirming it is intended.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** alias direction check and the test data set (size M). One phase, two agents in parallel:
- agent alias: `triple_list::validate_alias_direction` with a positive and a negative test
- agent test data: the filled `$dto` of `solution_prio.json` from the `/test/create/` factories

## prepare

create in triple list a 'validate_alias_direction' function that checks if the alias verb always leads to the same main
phrase

based on the /test/create/ class function and the solution_prio.json create a set of test data (a filled $dto object
where the database id is taken from the /test/create/ class functions and the rest e.g. the val); the factories of the
parts exist (`test_values::value_list_solution_prio`, `test_results::result_list_solution_prio*`,
`test_terms::term_list_solution_prio`, `test_formulas::list_solution_prio`), one factory that returns the filled `$dto`
is missing

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

# move to Prio 2

**Prompt:** the condition formula of a word and a triple, the user picture and the language fields (size L, two phases;
re-pin, because the database structure changes in the setup sql and in `db_check::db_upgrade_0_0_4`).
- phase 1, one agent: "word db table" and "triple db table", the field `condition_formula_id` of both tables with the
  rename, the sql fixtures and the upgrade; stop for a run with re-pin
- phase 2, four agents in parallel: agent triple view ("triple add and edit view" and "triple" of "language"), agent
  word view ("word add and edit view" and "word" of "language"), agent picture ("log in") and agent default view (the
  language line of the word default view)

## triple add and edit view

reduce the size of the triple description field to 8/12 and add after the description a formula selector for the
conditional formula

## word db table

similar to the triple table field 'triple_condition_id' add a field 'condition_formula_id' to the word table

## word add and edit view

reduce the size of the word description field to 8/12 and add after the description a formula selector for the
conditional formula

## triple db table

rename the triples table field 'triple_condition_id' to 'condition_formula_id'

## log in

if no picture of the user is uploaded create a random picture and show it in the top write corner if the user is logged
in

## language

### word

add the missing db fields to the word add and edit views: a language selection (language_id, preselected with the user
language) and, for users whose profile passes can_set_code_id, the code_id field; show the non-changeable fields impact
and inactive as display-only info in the edit view next to the existing usage component

show the missing db fields in the word default view the language e.g. as a small info line next to the description

### triple

add the missing db fields to the triple add and edit views: a language selection (language_id, preselected with the user
language), the given name (name_given) as its own field beside the generated name (name_auto, display-only) so the user
sees the difference and can empty the given name to fall back to the generated one, the condition formula selection
(triple_condition_id) and, for users whose profile passes can_set_code_id, the code_id field; show the non-changeable
fields impact and inactive as display-only info in the edit view next to the existing usage component

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the error limit for independent import entries (size M; re-pin, because the new `config.yaml` key
becomes a seed word and shifts the ids after it). One agent: "error limit", see `docs/llm/dependent-errors.md` and
the entry of the same name in `docs/llm/pending_prio_2.md`.

## error limit

1. **Config key:** add the number of errors after which the tries of fully independent import entries stop to
   `config.yaml` under `import`, with a default and a tooltip-comment that says each user can overwrite it.
2. **Read it:** read the value via the config of the requesting user (`$msg->usr`), so that a user overwrite wins
   over the default.
3. **Stop at the limit:** in the import loops over independent entries, stop when the per-row errors reach the
   limit and add a notice with `ok = true` that the rest was not checked (`docs/llm/dependent-errors.md`, rule 3).
4. **Tests:** a positive and a negative test on both sides of the limit, and a test that a user overwrite of the
   limit is used instead of the default.
5. **Finish:** remove the entry "error limit for independent import entries" from `docs/llm/pending_prio_2.md`.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## the delete rules of docs/llm/delete.md that the code does not follow yet

1. **`del_links` only for system and admin users:** `sandbox::del_exe` calls `del_links()` only if the requesting
   user is a system or admin user; for any other user an object with dependent rows (section 5 of
   `docs/llm/delete.md`) is refused with a new message that names the dependent rows, so that the user removes
   them first. Add the message to `messages.php` and the translations.
2. **An excluded word excludes its results:** if `del()` excludes a word for the user (`exclude_exe`), all results
   with the word in their group are excluded for this user too.
3. **Tests:** a write test that a normal user cannot delete a word with own values (refused, word and values kept)
   and that an admin user can (word and values deleted); and a write test that the results of a word excluded by
   usr2 are hidden for usr2 and still shown for usr1.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** the pinned ids of the production and user acceptance test environment (size L; about 180 files use a
pinned id const, so split the replacement by class). One agent: "pinned ids per environment".

## pinned ids per environment

1. **Prod const:** for each id const listed in `src/test/php/create/test_pinned_ids.php::PINNED_IDS` add a const
   with the id in the production and user acceptance test environment, e.g. `word_names::ONE_ID_PROD` next to
   `word_names::ONE_ID`.
2. **Pinned list:** add the prod const as third entry of each row, e.g. `[word_names::ONE, word_names::ONE_ID]`
   becomes `[word_names::ONE, word_names::ONE_ID, word_names::ONE_ID_PROD]`.
3. **Lookup function:** add a function e.g. `get_test_object_id(word::class, $env, word_names::ONE)` that gets the
   class, the environment and the name or code id, finds the row in `PINNED_IDS` and returns the `*_ID_PROD` for
   production (`ENV_PROD`) and user acceptance test (`ENV_UA`) and the `*_ID` in all other cases; an unknown class or
   name is reported with an error message that names both.
4. **No direct use:** replace each direct use of a pinned id const by a call of the lookup function, so that the id
   const is only used in `PINNED_IDS`.
5. **Re-pin:** the re-pin of `test_pinned_ids` rewrites only the `*_ID` consts, never a `*_ID_PROD` const.
6. **Tests:** a unit test that the lookup returns the prod id for `ENV_PROD` and `ENV_UA`, the test id for `ENV_DEV`
   and an error for an unknown name.

Open before the start, ask the developer: where the `*_ID_PROD` values come from, and how the consts of
`src/main/php/shared/const/` in `PINNED_IDS` (e.g. `words::POD_ID`, `views::START_ID`) that the production code
uses are handled, because a test function should not be called from `src/main/`.

if done remove this prompt from pending.md

## coding rules that a php check can test

The rules of `docs/llm/coding.md` that `coding_rule_tests` (run by `test/test_coding_rules.php`) does not check yet,
easiest first. Each check is a function of `coding_rule_tests` like `php_path_const_tests`; a rule with accepted
exceptions writes them to a generated `docs/code_*.md` that must shrink, like `docs/code_user_message_exceptions.md`.
The hits are a rough grep count of `src/main/php` on 2026-11-10, not the result of the check.

### a regex per line

| # | rule | check | hits |
|---|---|---|---|
| 1 | pre-commit: the auto update switches are off | `AUTO_UPDATE_TEST_FILES` and `AUTO_RE_PIN_OBJECT_ID` are `false` in `src/test/php/const/files.php` | 1 |
| 2 | a condition uses `and` / `or` | `&&` or `\|\|` outside a string and a comment | 36 |
| 3 | a `Throwable` never travels | no `@throws` in a docblock | 4 |
| 4 | a spread const names its class | no `...self::` | 6 |
| 5 | icons come from `web/const/icons.php` | no `fas fa-` in `web/` outside `icons.php` | 6 |
| 6 | user-facing messages use a `msg_id` | no `->add_message(` with a string, only `->add(msg_id::` | 6 |
| 7 | `web/` emits no JavaScript | no `<script` and no `on[a-z]+=` in `web/` except the calculator page and its editors | 7 |
| 8 | test users from the test env | no `global $usr` in `src/test/php` | 1 |
| 9 | sql keywords use the `sql::*` consts | no `'SELECT `, `'FROM `, `'WHERE `, `'GROUP BY`, `'ORDER BY` literal outside `cfg/db/sql.php` | 18 |
| 10 | a part of a view is a component | no `element` in the user texts of `messages.php` and the translation files, except a formula element | 4 |

### the php tokenizer

These reuse the token helpers of `coding_rule_tests` (`brace_end`, `next_code_idx`, `msg_params_of`).

| # | rule | check | hits |
|---|---|---|---|
| 11 | a function body fits on one screen page | body longer than 50 lines, listed in a generated `docs/code_long_functions.md` | — |
| 12 | every parameter has a `@param` line | parameter of the signature without a `@param` with the same name in the docblock | — |
| 13 | no superglobals in methods | `$_GET`, `$_POST`, `$_SESSION`, `$_REQUEST` only in the entry points and the listed bootstrap classes (`server_guard`, `application`, `frontend`) | 32 |
| 14 | no `break` / `continue` in loops | `break` or `continue` whose next enclosing block is a `for`, `foreach` or `while`, not a `switch` | — |
| 15 | an error reported on the message is not sent again with the api answer | a bare `log_err(` followed by an add to a message in the same function must be `log_err_reported` (a review of each hit is needed, because the later add can belong to another error; the reported hits are listed in the `log_err_reported` row of the unexpected changes of `docs/llm/dev-log/2026-11-09_save_fields_multi.md`) | 13 to review |
| 16 | a function with a message reports to the user | a bare `log_err(` in a function with a `user_message $msg` parameter, listed in a generated `docs/code_log_err_exceptions.md` that must shrink | — |
| 17 | every class declares its suggested var name | the opening docblock of a class file names `$abbr` | — |
| 18 | one `return` per function | a `return` that is neither the last statement nor in a guard clause at the top of the function | — |

### the code and the data together

| # | rule | check | hits |
|---|---|---|---|
| 19 | every logged field has a change field | each field of `db_fields_all()` of a class written with `sql_type::LOG` has a row in `db_code_links/change_fields.csv` with the table id of `change_tables.csv` | — |
| 20 | every resource file is a `files.php` const | no string literal ending with `.csv`, `.json`, `.yaml` or `.sql` outside the three `files.php` | — |
| 21 | a new url var has its human format | each field const of `url_var` has a `*_HUMAN` twin and a `HUMAN_TO_STD` row, each value const a `HUMAN_TO_STD_<FIELD>_VAL` entry | — |
| 22 | every prepared statement has a fixture | each sql name of the `assert_sql_*` calls has a file in `src/test/resources/db/<class>/` and each fixture file is used by a test | — |

## error message reporting

### use $msg_txt for text and $msg for the message object

rename all text message vars like this (in src/test/php/utils/test_base.php):

$msg = 'File ' . $file_name . ' with the expected SQL statement is missing.';
log_err($msg);

from $msg to $msg_txt to avoid confusion with the message object vars like this (in src/main/php/cfg/component/component_link.php):

$msg_txt = 'unexpected component link json format';
log_err_msg($msg_txt, $msg);

so that the example look like

$msg_txt = 'File ' . $file_name . ' with the expected SQL statement is missing.';
log_err($msg_txt);

### message reporting check script

write a php check that all text messages are unique; that every msg_id has a text in each main language is checked
by `coding_rule_tests::translation_file_tests`

## this document

**How to use this file:** each block from a `**Prompt:**` line to the next `**next prompt**` marker is one multi agent
prompt together with the sections it names, which follow the block. Every prompt follows the same rules:
- see `/docs/llm/coding.md`; the lead reads the sections of the prompt, checks first which part is already done and
  removes it from this file, asks the developer the decisions that the sections name, starts the agents of a phase in
  parallel and waits for all of them before the next phase
- a phase that says "stop for a run" ends with the lead asking the developer for the named test run; the lead continues
  with the next phase only after the developer has reported the result
- each agent gets the prompt, the sections of its task and the result of the earlier phases as context, changes only
  the files of its task (a change that another agent of the same phase owns goes as a note to the lead), uses
  Edit/Write only, never commits, never runs a `/test/*` script and reports the changed files and the open points
- in the end the lead reviews the whole change as one (one style, no doubled code, lint clean), keeps every open point
  here or moves it to `docs/llm/pending_prio_2.md`, removes the done sections and reports the id shift, the tests to
  run and a short commit message
- the size is S (one agent, a few files), M (two or three agents) or L (four or more agents or several phases)
- the marker after `**next prompt**` is the test run of the developer before the next prompt:
    - `**full test run: /test/test.php**` if no seed data changes
    - `**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**` if a json of the
      seed data or the database structure changes, so that the ids shift; the first `/test/test.php` with
      `files::AUTO_RE_PIN_OBJECT_ID` and `files::AUTO_UPDATE_TEST_FILES` true, the last with both false

**Prompt:** Swiss NPP and the share buttons (size L; re-pin, because the NPP data gets the CO2-eq costs). One phase,
three agents in parallel:
- agent editor: the share button of the calculator editor in `script/calculator_editor.js`
- agent npp: "Swiss NPP": the CO2-eq reduction costs in the NPP use case json
- agent share: the "Share assumptions and vote" button of the calculator page

## the selection of an import file

The `selection` of an import json names the phrases that the file is about, but `import.php` only writes the warning
"import of selection not yet implemented". The target is that the import result links to the page of the selected phrase
(size S; no seed data changes).

