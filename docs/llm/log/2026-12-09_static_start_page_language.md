# static start page in the language of the user (2026-12-09)

Planned on branch `feature/267-add-sample-data-for-the-start-page` for the section "static start page in the language
of the user" of `docs/llm/pending.md`. This log is started before the first edit, so the tables below are the plan;
"Unexpected changes" stays empty until the developer has run the tests.

## Request

On http://localhost/index.html the footer link "Deutsch" opens the same static start page in German,
http://localhost/index_de.html, and its link "English" opens index.html again; the same for every other language that
has a ui translation file.

### What exists already

- `index.html` (docroot, `test_files::START_PAGE`) is a hand-written template; the test run fills its blocks between
  html comments (`html_base::WELCOME_BEGIN`, `PINNED_VIEWS_BEGIN`, `SEARCH_TEXT_BEGIN`, `PINNED_LINKS_BEGIN`,
  `LOGIN_TEXT_BEGIN`, `LANGUAGES_BEGIN`, `THEME_BEGIN`) by `html_base::start_page` in
  `system_views_read_tests::run_pinned_views` and writes it back with `assert_file`
- the texts come from config.yaml in English only (`test_base::start_texts`, `test_base::pinned_views`), the languages
  of the footer from the database (`test_base::start_languages`); `html_base::start_languages` links every language
  to `/http/view.php?q=<code>`
- outside the blocks the page is English by hand: `<html lang="en">`, the title, the search field, "signup", "or",
  "login", "About", "Privacy Policy" and the licence paragraph
- the search field of index.html is named `q`, which is `url_var::LANGUAGE`, so a search for "decision" reports the
  unknown language "decision"
- `frontend::redirect_url` keeps the language of the request, but the login from the start page (`url_var::START_PAGE`)
  returns to `api::START_PAGE`, which is the English page
- `Translator::txt(msg_id, $lan)` reads the text of any language with a translation file

### Decisions of the developer (2026-12-09)

1. a static start page is written only for a language with a translation file in `src/main/resources/translations/`
   (now `en.yaml` and `de.yaml`); the links of the other major languages keep opening `/http/view.php?q=<code>`
2. the German texts of config.yaml (welcome text, intro link, search text, login text, name and tooltip of each pinned
   view) are message ids in `en.yaml` and `de.yaml`; config.yaml keeps the English text, which `en.yaml` repeats; not
   a `translations` entry in config.yaml, because the import makes every config.yaml key a word, so the ids of the
   seed would shift

### Follow-up request of 2026-12-09

The full `test/test.php` reported "the open entries of the system log fit on one page with the entries of the db setup"
(99 `translation->log_missing`, 1 `user_login_failed`) and therefore the missing setup entries of the api check
`sys_log_list_setup`; "it seems to me that this test should be more robust". The read tests run on the database as it
is before the run, so the warnings of pages opened in German between two runs (e.g. the pinned views linked from
`index_de.html`) filled the first page.

### Agents (one phase, two agents in parallel)

- **page:** `html_base.php`, `index.html` (only the new markers around the hand texts), `frontend::redirect_url`,
  `Translator.php` (only a new function), `unit_ui/base_ui_tests.php`; appends the message ids of the ui labels
- **texts:** `test_base.php` (`start_texts`, `pinned_views`), `src/test/php/const/files.php`,
  `unit_read/system_views_read_tests.php` (`run_pinned_views`); appends the message ids of the config.yaml texts

## Expected changes

| # | change | files | reason |
| --- | --- | --- | --- |
| 1 | the test run writes `index_de.html` from the template `index.html`: `start_page` gets the language, sets `<html lang>`, fills the hand texts as new blocks from message ids, and gets the start texts and the pinned views in the language; `run_pinned_views` writes one page per language with a translation file and removes the page of a language without one | `html_base.php` (`start_page`), `index.html` (markers), `test_base.php`, `system_views_read_tests.php`, `files.php`, `messages.php`, `en.yaml`, `de.yaml` | the German start page, never edited by hand |
| 2 | the language stays on the way: `html_base::start_page_url` names the start page of a language in one place, the footer links each language by it and marks the current one, every link of a German page carries `q=de`, the login from a start page returns to the start page of its language | `html_base.php` (`start_languages`, `start_page_url`), `frontend.php` (`redirect_url`), `Translator.php` | "English" opens index.html, "Deutsch" index_de.html, the German page stays German |
| 3 | the search field of the start page searches: `url_var::PATTERN_HUMAN` with the hidden find view like the search of the page header | `index.html` or `html_base.php` (the search block) | a search is no unknown language any more, also on the English page |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `index.html` | the language links to `/http/view.php?q=<code>`, the search field `q`, hand texts without markers | "English" to `/index.html`, "Deutsch" to `/index_de.html`, the other languages unchanged, the search field `pattern`, the hand texts between markers with the same English text | written by the test run: expected changes 1 to 3 |
| `index_de.html` (new) | — | the German start page | written by the test run: expected change 1 |
| `src/main/resources/translations/en.yaml` | — | the start page texts of config.yaml repeated in English | decision 2: both have to be kept in sync |
| the expected start page fragments of `base_ui_tests` | the language links to `view.php?q=` | the links by `start_page_url` | expected change 2 |
| `html_base::url_from_back` and `logo_url` (added by the lead in the review) | the back link of the login and the logo of every page open `api::START_PAGE` | the start page of the language of the page (`page_language`), e.g. `/index_de.html` | the same defect as the login return of expected change 2 |
| the German html snapshots with a page header, e.g. `use_cases/start_page_details_de.html` and the German pages of `language_ui_tests` | the logo links to `/` | the logo links to `/index_de.html` | the logo of the language of the page |
| `index.html` outside the text blocks | the hand-written html with `title` attributes on the footer links | each new block on one line, no `title` that repeats the link text, `<nav >` of the `nav()` helper, the licence paragraph from the message ids | the blocks are written by `html_base` |
| the ids of the seed, `list.csv`, the pinned `*_ID` | — | unchanged | no seed change (decision 2), so no re-pin |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `unit_read/sys_log_read_tests.php` (`run`, `log_functions`, new `setup_entries`, `SETUP_LOG_IDS`) | every open entry of the first page counts, and the api check takes the setup entries from that page | only the entries since `test_cleanup::set_log_start` count, and the api check loads the four setup entries by their id | follow-up request: an open entry from before the run is no leftover of a test |
| `unit_read/user_read_tests.php` (`UNKNOWN_USER_NAME`) | the failed login of an unknown user stays in the system log | removed by `cleanup_login_fail_log` like in `word_write_url_tests` | the `user_login_failed` entry was written by this run |
| `unit_write_workflow/word_write_url_tests.php` (`change_word_by_other_user_with_login`) | the failed login of user 2 stays in the system log | removed by `cleanup_login_fail_log` | the same defect |
| `unit_write/a_selected_test.php` | — | `user_read_tests`, `sys_log_read_tests`, `word_write_url_tests` switched on | test of the follow-up |
| `unit_read/sys_log_read_tests.php` (`setup_entries`, new `is_first_setup_entry`, `SETUP_FUNCTION_IDS` instead of `SETUP_LOG_IDS`), `utils/test_api.php` (`assert_api` gets `$ignore_id`), `shared/enum/sys_log_functions.php` (three `*_ID` of the csv) | the setup entries loaded by the ids 1 to 4 | the first entry of each setup function from the oldest entry on, compared without the id | the test part run found other entries at the ids 1 to 4: `log_msg` logs a text once per process, so the ids of the setup entries depend on what the process has logged before the setup |
| `cfg/log_text/text_log_functions.php` (new `sys_log_throttle_reset`), `cfg/db/sql_db.php` (`setup_db`), `unit/sys_log_tests.php`, `unit_write/a_selected_test.php` (`sys_log_tests` switched on), `docs/llm/pending_prio_2.md` | the throttle of 200 sys_log inserts per 600 s goes on over a db recreate | `setup_db` removes the throttle state when it has created the new tables | the next test part run found only the pod and the use case setup entry: the test runs reach the throttle (`error.log`), so the first setup steps of a recreate within a full window were dropped; the rest of the gap is in `pending_prio_2.md` "the test runs reach the sys_log throttle" |
| `shared/enum/sys_log_functions.php` (`IMPORT_POD_CONFIG`) | `"import_test_config"`, the code id of row 5 | `"import_pod_config"`, the code id of row 4 | the new `IMPORT_POD_CONFIG_ID` made `coding_rule_tests` compare the pod consts with the csv, which found the old copy error; the function was always row 4 (selected by `IMPORT_POD_CONFIG_NAME`), only the trace of the "pod setup" entry changes; correction of 2026-12-10: `api/sys_log_list/sys_log_list_setup.json` is compared as "contains" (`sys_log_read_tests`), which `test_api::assert_api_compare` never rewrites, so its trace of function 4 is changed by hand with the agreement of the developer, and `sys_log_list_api.json` has the same old trace but is read by no test |

Lessons: a German start page makes the German views one click away, so every look at them writes open warnings to the
database of the tests; a read check that runs on that database counts only what the run itself has written. The id
of a system log entry is no fixed key, because the per process dedup of `log_msg` decides which entries are written;
an entry is found by its function. A missing log entry can also be a dropped one: the throttle note in `error.log`
says when.
