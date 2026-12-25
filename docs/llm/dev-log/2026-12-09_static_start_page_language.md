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

### Follow-up request of 2026-12-11

"translate the change in src/main/resources/translations/de.yaml to 'startup_intro_link: "Hier klicken für weitere
Details."' to the other languages" (the first item of "start page" in `docs/llm/pending.md`: the German link text is
replaced by the shorter one). Decisions of the lead:

1. English is one of the other languages, so its text changes too, in `config.yaml` and `en.yaml` together
   (decision 2 above; `run_start_texts_translated` lists a text of config.yaml that differs from en.yaml)
2. each translation uses the words of the tooltip `result_tooltip_details` ("click for more details") of its file and
   the form of address of its other start texts, e.g. the Italian "Lei" of "Legga" and "Usi"

### Follow-up request of 2026-12-11 (2)

"in src/main/resources/config.yaml there are the tooltip for the pinned views e.g. 'step by step process to calculate
the splitting of an investment portfolio taking the round lots into account' for 'portfolio_split'. shorten the other
tooltip to max this length e.g. the tooltip 'decide whether to buy, hold or sell a share: five valuation methods on
the key figures of the company give a weighted target price, which is compared with the share price including a margin
of safety. Every input can be changed, and the ABB share is the worked example' for company_sheet . and transpalte the
shorter tooltips to all main languages" (the item "Kürzer wie 'Portfolioaufteilung …'" of "start page" in
`docs/llm/pending.md`). Decisions of the lead:

1. the limit is the English tooltip of `portfolio_split` (109 characters); only the tooltip of the NPP vote (the same
   English text in `nnp`, `akw`, `nucleaire` and `nucleare`, 254 characters) and of `company_sheet` (268) are longer;
   `problems`, `pv`, `cbam` and `panels` are already short enough and stay unchanged
2. a translation is at most as long as the `portfolio_split` tooltip of its language (de 112, it 115, fr 134, es 116);
   for zh and ar, whose `portfolio_split` tooltip is shorter than usual, at most as long as their longest tooltip that
   is short enough (zh 27 of `problems`, ar 85 of `panels`)
3. the short tooltip keeps the question and the method; the dropped details stay where they are: the target price
   and the margin of safety in the description of "ABB share decision" (`use_cases/share_buy_sell_abb.json`), while
   the hint that a new decision page can be created with an LLM chatbot is in no other text

### Follow-up request of 2026-12-11 (3)

"split the 'Use the field below for some more keyword pages, but do not yet expect a complete database at the moment.
If a keyword is not found you can add it to the database based on e.g. wikipedia. wikidata and other systems to use
more data for decisions processes. To be able to change data, you need to sign in.' into two parts. 'Use the field
below for some more keyword pages.' should stay above the search field in the same format. And below the field should
be 'Do not yet expect a complete database at the moment. If a keyword is not found you can add it to the database
based on e.g. wikipedia. wikidata and other systems to use more data for decisions processes. To be able to change
data, you need to sign in.' with a smaller font size. do similar changes for all languages." (the item "kleiner
machen '... , aber erwarten Sie …'" of "start page" in `docs/llm/pending.md`). Decisions of the lead:

1. one text with a placeholder instead of a second config.yaml key: the search text gets `{search}`
   (`html_base::SEARCH_PLACEHOLDER`) at the place of the search field, like `{intro}` and `{version}`; a new key e.g.
   `search hint` would be a new triple of the seed and would move the word "hint" before the base data, so every
   later id would shift and need a re-pin, while the object count stays the same with the placeholder
   (`docs/llm/json_structure.md` "prefer the fix that keeps the object count equal"); the translation keeps both
   parts in one message id, so a translator sees the whole text
2. the text before the placeholder stays in the block `search text` above the search field with its class; the text
   after it is written between the new markers `search hint` below the search field (`index.html`) with the new
   class `search-hint-section`, whose font is smaller (`style_html.css`); a search text without the placeholder is
   shown above the field as before and writes no block below it
3. the English text is the one of the request, word by word (also "e.g. wikipedia. wikidata", which the old text has
   too)

### Follow-up request of 2026-12-11 (4)

"in the start page for 'Welcome to zukunft.com. This open source and open data system could help to avoid wrong
decisions based on structured data. Click here for more details. This early version 0.0.3 already contains some
samples:' add a 'next line' before and after 'Click here for more details.'". Decisions of the lead:

1. the line breaks come with the link in `html_base::start_text` and not from the texts of config.yaml and the
   translations, so every language gets them without a change of its text
2. without a text of the link no line break is written, so the welcome text gets no empty line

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
| `src/main/resources/translations/de.yaml` (`startup_intro_link`) | "Lesen Sie, warum Zahlen Wörter brauchen und wie zukunft.com mit ihnen rechnet." | "Hier klicken für weitere Details." | changed by the developer: follow-up of 2026-12-11 |
| `src/main/resources/config.yaml` (startup > intro link), `translations/en.yaml` (`startup_intro_link`) | "Read why numbers need words and how zukunft.com calculates with them." | "Click here for more details." | follow-up of 2026-12-11, decision 1 |
| `translations/fr.yaml`, `it.yaml`, `es.yaml`, `zh.yaml`, `ar.yaml` (`startup_intro_link`) | the translation of the long text | "Cliquez ici pour plus de détails.", "Faccia clic qui per maggiori dettagli.", "Haga clic aquí para ver más detalles.", "点击此处查看更多详情。", "انقر هنا لمزيد من التفاصيل." | follow-up of 2026-12-11, decision 2 |
| `unit_ui/base_ui_tests.php` (the comment of the intro link test) | e.g. "… based on structured data. Read why numbers need words …" | e.g. "… based on structured data. Click here for more details." | the example of the comment names the new text |
| `index.html`, `index_*.html` | the long link text | the short link text | written by the next test run: follow-up of 2026-12-11 |
| `src/main/resources/config.yaml` (startup > pinned views > `nnp`, `akw`, `nucleaire`, `nucleare` > tooltip and the tooltip of each language) | "calculate if Switzerland should allow to build new nuclear power plant or not. Advanced users can use the editor (in the edit menu) to adjust all parameters or create a new decision page using e.g. an LLM chatbot and verify the results using zukunft.com." (254 characters) and its translations | "calculate whether Switzerland should allow new nuclear power plants; the editor can change every parameter" (106) and its translations (de 107, it 109, fr 121, es 107, zh 25, ar 84) | follow-up of 2026-12-11 (2), decisions 1 to 3 |
| `src/main/resources/config.yaml` (startup > pinned views > `company_sheet` > tooltip and the tooltip of each language) | "decide whether to buy, hold or sell a share: five valuation methods on the key figures of the company give a weighted target price, …" (268 characters) and its translations | "decide whether to buy, hold or sell a share using five valuation methods, with the ABB share as an example" (106) and its translations (de 111, it 112, fr 129, es 115, zh 26, ar 82) | follow-up of 2026-12-11 (2), decisions 1 to 3 |
| `index.html`, `index_*.html` | the long tooltips of the NPP vote and the company sheet | the short tooltips | written by the next test run: follow-up of 2026-12-11 (2) |
| `unit_ui/base_ui_tests.php` (`run`: the markers of the start page, the search text, the German search text, the order of the markers) | the whole search text above the search field | the text up to `{search}` above the field, the rest below it with `CLASS_SEARCH_HINT_SECTION`, no placeholder left, a text without the placeholder writes no block below the field, the German text split the same way and `SEARCH_HINT_BEGIN` between the search field and the pinned links | follow-up of 2026-12-11 (3), tests first |
| `web/html/html_base.php` (`start_page`, new `search_text_parts`, new `SEARCH_PLACEHOLDER`, `SEARCH_HINT_BEGIN`, `SEARCH_HINT_END`, `CLASS_SEARCH_HINT_SECTION`) | the search text in one block above the search field | the text up to the placeholder above the field and the rest below it | follow-up of 2026-12-11 (3), decisions 1 and 2 |
| `index.html` (template) | — | the empty markers `search hint` below the search section | follow-up of 2026-12-11 (3), decision 2 |
| `src/main/resources/style/style_html.css` | — | `.search-hint-section` as wide as the search section with a smaller font | follow-up of 2026-12-11 (3), decision 2 |
| `src/main/resources/config.yaml` (startup > search text, value and tooltip-comment), `translations/en.yaml`, `de.yaml`, `it.yaml`, `fr.yaml`, `es.yaml`, `zh.yaml`, `ar.yaml` (`startup_search_text`) | one sentence about the search field and the limits of the database | "Use the field below for some more keyword pages. {search} Do not yet expect …" and the same split in each language | follow-up of 2026-12-11 (3), decisions 1 and 3 |
| `docs/llm/frontend.md` (the start page) | the search text above the search field | the search text up to `{search}` above the field and the rest below it in a smaller font | the description of the start page |
| `index.html`, `index_*.html` | the whole search text above the search field | the first part above the field and the rest below it | written by the next test run: follow-up of 2026-12-11 (3) |
| `unit_ui/base_ui_tests.php` (`run`: the link to the idea and introduction) | the link within the welcome text | the link between two line breaks, and without the text of the link no line break | follow-up of 2026-12-11 (4), tests first |
| `web/html/html_base.php` (`start_text`) | the link instead of `{intro}` | the link with a line break before and after it | follow-up of 2026-12-11 (4), decision 1 |
| `docs/llm/frontend.md` (the start page) | `{intro}` is the link | the link on a line of its own | follow-up of 2026-12-11 (4) |
| `index.html`, `index_*.html` | the link within the welcome text | the link on a line of its own | written by the next test run: follow-up of 2026-12-11 (4) |
| `unit_ui/base_ui_tests.php` (`run`: "… but without a tooltip only the link") | no `</a><br>` in the whole page | no `</a><br>` in the pinned views block, which ends the paragraph with the link | the test run of 2026-12-12 failed: the intro link of follow-up (4) is followed by a line break in the welcome text, which the negative test of the pinned views found |

Lessons: a German start page makes the German views one click away, so every look at them writes open warnings to the
database of the tests; a read check that runs on that database counts only what the run itself has written. The id
of a system log entry is no fixed key, because the per process dedup of `log_msg` decides which entries are written;
an entry is found by its function. A missing log entry can also be a dropped one: the throttle note in `error.log`
says when.
