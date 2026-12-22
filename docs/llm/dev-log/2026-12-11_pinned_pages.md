# the script that updates the pinned pages of a pod (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

The task "update pinned pages" of `docs/llm/pending.md`: "create a script that updates the pinned views on the
index.html and the index_de.html and the other language views. the script should also update the shortcut urls e.g.
zukunft.com/pv . It should be possible to start the script from the admin settings view."

### Decisions of the developer (2026-12-11)

- The button is in the admin configuration view `admin_config` (view 125), which still shows only the placeholder.
- The program update (`script/server_admin.sh update-program`) runs the update of the pinned pages as its last step,
  because the git update restores the committed pages with the view and phrase ids of the developer's database.

### What exists already

- `/index.html`, `/index_<lan>.html` and the short urls (`/pv`, `/nnp`, …) are static files in the docroot, which only
  the test run writes with `AUTO_UPDATE_TEST_FILES` (`system_views_read_tests::run_pinned_views` and
  `run_start_pages`); the html builders are production code (`html_base::start_page`, `forward_url_page`), but the
  reading of the pinned views and of the texts of `config.yaml` is in `test_base` and the url of a pinned view by its
  view name and phrase name in `system_views_read_tests::pinned_url`, so no script of a pod can use them.
- The files of the docroot belong to root (git clone and update as root); the web user and the job scheduler, which
  runs as the web user, may write only `cache/` and the state files of `server_admin/`. The only root actions from the
  web are the two sub-commands of `script/server_admin.sh` that the sudoers entry allows (install.sh, ansible).
- No api adds a job (`api/job` only changes or cancels one), and `admin_config` has no component but the placeholder.
- The frontend `language` does not map `local_name` from the api (no `api_mapper`), so the major languages with their
  local name come from the backend type list, like in the test.

### The split into three changes

The request needs more than three expected changes, so it is split (`coding.md`), each with its own test run and
commit:
1. this log: the pinned pages in production, the script and the root action with the run after the program update
2. the job type that runs the root action as the web user by its sudoers entry, and the api that adds the job for an
   admin
3. the button of `admin_config` that adds the job

Changes 2 and 3 stay as the task "update pinned pages" in `docs/llm/pending.md`.

### Decisions of the lead

- The pages are built in the frontend (`web/html/pinned_pages.php`), which asks the api of the pod for the ids of the
  view and the phrase of a pinned view, so the frontend never reads the database; the major languages are a function
  of the backend language list, because only the backend knows their local names.
- The script `bin/pinned_pages.php` boots the backend like `bin/job_runner.php` for the languages and the translator
  and the frontend like `test/test_const.php`, and writes the pages only if every page could be built, so a failed api
  call never writes a page with a wrong link.
- The api calls of the script have no user, because the pages are for a visitor without login, so the api gives the
  views and phrases that everybody sees.
- A view, a phrase or a file that is missing is reported as not ok (`Message::add`) and not as an internal error,
  because the admin who started the script reads the message and can correct it.
- The theme of the pages comes from the fallback of `def.php`, like the pages of the test run, whose frontend config
  is empty.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the pinned pages in production | `web/html/pinned_pages.php` (new: the pinned views and the texts of `config.yaml` from `test_base`, the url of a pinned view via the api from `system_views_read_tests::pinned_url`, the pages, the outdated pages and the write), `cfg/language/language_list.php` (`major_languages` from `test_base::start_languages`) | the test and the script build the same pages |
| 2 | the script | `bin/pinned_pages.php` (new) | `php bin/pinned_pages.php` writes the start pages and the short urls of the pod |
| 3 | the root action and the run after the program update | `script/server_admin.sh` (`update-pinned-pages`, the last step of `update-program`) | the pages of a pod link the ids of its own database after each program update |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | `test_base` reads `config.yaml`, `system_views_read_tests::pinned_url` loads the ids in the backend | `run_pinned_views` and `run_start_pages` compare the pages of `pinned_pages::pages` with the files and check `outdated_pages`; `unit/pinned_pages_tests.php` (new) tests `write` with a positive and a negative; `base_ui_tests`, `system_view_ui_tests`, `coding_rule_tests` and `test_base` call the class | coding.md |
| `unit_write/a_selected_test.php` | — | `pinned_pages_tests` and `system_view_ui_tests` on | `test/test_part.php` |
| `shared/enum/messages.php` and the translations | — | `VIEW_NAME_NOT_FOUND`, `FILE_READ_FAILED` and `FILE_REMOVE_FAILED` with their texts in de, it, fr, es, zh and ar (en.yaml has no entry for a text id) | a view that the api cannot find, a missing template and a page that cannot be removed are reported; `PHRASE_NAME_NOT_FOUND` and `FILE_WRITE_FAILED` existed |
| the html snapshots, `index*.html` and the short url pages | — | unchanged | the same builders; the ids come from the api instead of the backend, which reads the same database |
| `run_pinned_views` | the backend ids of the view and the phrase | the ids of the api of the test pod, without user (the anonymous visitor of the ip) | a negative test of a view and of a phrase that the api cannot find; the api may log a warning for them (`controller::check_api_msg`) |
| the files of the backend that the script creates as root e.g. in `cache/` | — | may belong to root after the first run | like `server_admin/db_upgrade.php`, which `server_admin.sh` also runs as root |
| `docs/llm/frontend.md` | the pinned views are written by the test run | also by the script and the program update | |
| `docs/llm/pending.md` | the task "update pinned pages" | its changes 2 and 3 | |
| `docs/llm/pending_prio_2.md` | — | the page of a url name that is removed from `config.yaml` is never removed; `update.sh` stashes the pages of the pod and pops them after the merge | gaps found on the way |

### Follow-up request of 2026-12-11

The test run reports "check that the object name exceptions doc is updated" with the new lines `pinned_pages: $pin_pag`
and `$usr_cli`, `$usr_next`, `$usr_web` of `user`: does it need to be fixed? `pinned_pages.php` had no
"is the suggested var name" line in its header (`docs/llm/architecture.md`), so the line `$pin_pag is the suggested
var name` is added and the class drops out of `docs/code_object_name_exceptions.md`; the three user names of
`user_write_tests::run_user_of_ip` (task "localhost user") are three requests of the same test, the allowed reason to
deviate, so they stay in the generated doc.

### Follow-up request of 2026-12-11 (2)

The review of the uncommitted changes found: "A broken config.yaml passes silently. `pinned_pages::startup_config`
returns [] when `yaml_parse_file` fails. `update()` would then overwrite index.html and every index_<lan>.html with
start pages that have no pinned links and no welcome text", and the script would end with "updated". `update()` now
first checks that `config.yaml` has pinned views (`has_pinned_views`) and writes nothing without them; the message is
the new `PINNED_VIEWS_NOT_FOUND` with the file and not `FILE_READ_FAILED`, because the same damage comes from a file
that can be read, but whose part of the start page is missing, for which "could not read" would be wrong. A file that
cannot be parsed adds the php warning of `yaml_parse_file` with the line of the error. The test of the negative uses
the tasks of the ansible role as a yaml file without pinned views, because a file that cannot be parsed would write
that php warning into the test log.

### Follow-up request of 2026-12-11 (3)

"the pinned pages should be taken primarly from the database. note this in /docs/*": a decision of the developer
without a code change in this change. Noted in `docs/llm/frontend.md` (the section of the pinned views) and as the
first open step of the task "update pinned pages" of `docs/llm/pending.md`, before the job and the button of the
admin configuration view, with two questions: whether `config.yaml` stays the fallback for what the database does not
have, and whether the English texts of the start page also come from the database.

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `web/html/pinned_pages.php` | no suggested var name in the header | `$pin_pag is the suggested var name` | `coding_rule_tests::php_class_name_check` listed the class in `docs/code_object_name_exceptions.md` |
| `web/html/pinned_pages.php` | `update()` writes the pages also if `config.yaml` cannot be read; `startup_config()` reads `files::CONFIG_YAML` | `update()` writes only if `has_pinned_views(files::CONFIG_YAML)`; `startup_config($file)` and `pinned_views_of($file)`, which `pinned_views_all()` calls with `files::CONFIG_YAML` | a broken `config.yaml` would overwrite every start page without its pinned views and report success |
| `shared/enum/messages.php`, the translations de, it, fr, es, zh, ar | — | `PINNED_VIEWS_NOT_FOUND` | the message of `has_pinned_views` |
| `unit/pinned_pages_tests.php` | — | `has_pinned_views` with `config.yaml` and with a yaml file without pinned views | test of the check |

## The pages from the database and the button (2026-12-20)

decided by the developer: a button on the server admin page and `update-program` write the pages, no job

- `cfg/helper/startup_config.php` loads the pinned views, the ids and the texts from the database
- the button "update the pinned pages" calls `script/server_admin.sh update-pinned-pages`, which needs its sudoers line
- the tooltips of `config.yaml` name the button and the program update
- tests: `pinned_pages_tests`, `server_admin_tests`, `install_steps_tests`, `system_views_read_tests::run_pinned_views`
