# the world icon of the start page opens the view of all languages (2026-12-12)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

The task "start page" of `docs/llm/pending.md`: "the world icon before "English · Deutsch · Italiano · Français ·
Español " on http://localhost/index.html should link to a page that shows all languages with a link to the related
index_de.html page".

### What exists already

- `html_base::start_languages` writes the language line of each static start page (`index.html`, `index_de.html`, …)
  between `LANGUAGES_BEGIN` and `LANGUAGES_END`: the icon `icons::GLOBE` without a link and per major language
  (`language_list::major_languages`, every language of the database but a regional variant) its local name, linked to
  its start page (`html_base::start_page_url`: the static start page of a language with a translation file e.g.
  `/index_de.html`, else the start view in the language); the language of the page is marked as the current one.
- The system view "Language selection" (`views::LANGUAGE_SELECT`, id 158) "List all language in an overview page to
  select the ui language and allow to request an additional language" is the target of "… more" of the language menu
  of every view (`web/types/language_list::select_list_item_more`); its component "list of all languages"
  (`component_types::SELECT_LIST`) shows a select field of the languages (`ui_select::list_select`) without a submit
  that changes the language, and below it the button to request an additional language.
- The view "Language list" (`list_languages`) has only "system body not yet available".
- `title_language_select` ("Select language") is translated in all seven translation files.

### Decisions of the developer (2026-12-12)

1. the target is the view "Language selection", whose list of all languages links each language to its start page

### Decisions of the lead

- the world icon is a link to the view "Language selection" with the language of the page and the start page as the
  back target, like the signup and the login button of the start page (new `html_base::start_view_url`, shared with
  `start_view_button`), and with "Select language" in the language of the page as its title, because the icon has no
  text; the space behind the icon stays outside the link
- the component "list of all languages" shows every language of the database, also a regional variant e.g. US
  English, as a list of links by its local name with the English name as the title, like the language menu of a view,
  each to its start page (`html_base::start_page_url`), in the order of the database (new
  `web/types/language_list::start_page_links`); the component type and `system_views.json` stay unchanged, so the
  json data and the type fixtures do not change
- `ui_select::list_select` then has no caller; it stays, because it is a general helper of a type list and its removal
  would change more lines (coding.md rule 6)
- the paging that the description of the component asks for, if there are more languages than fit on one page, is not
  added: the eight languages of the database fit on one page

### Follow-up request of 2026-12-12

"fix the issues 1 to 9" of the review of the uncommitted changes; for this feature:

- issue 1: `start_page_links` fell back to the English name only for a local name of null, not for an empty one, which
  gives a link without text; `web/system/language::get_local_name` covers both, so it is public now and used instead
- issue 2: the 22 new lines brought `web/types/language_list.php` above 100 lines, from where `coding_rule_tests` asks
  for sections; its functions are in the section "selectors", the name of `web/system/language.php`
- issue 3: `start_page_links` had one counted test call and no test of a language without local name
- issue 4: the two gaps of the decisions of the lead (no short, more and all version, `ui_select::list_select`
  without caller) are in `docs/llm/pending_prio_2.md` "### the view of all languages" now (coding.md rule 3)
- issue 5: this log had no section "Unexpected changes" for the files of the test run
- issue 6: the list followed the order of the api answer, like the language menu of a view; both are sorted by the
  database id now (new `web/types/type_list::sort_by_id`, next to `sort_by_name`), which keeps their current order
- issue 8: the return of `html_base::start_view_button` into a named variable, the assert lines of the tests with
  their expected text in a named variable and the lines below 120 chars

### Second follow-up request of 2026-12-12

"fix the issues 2 to 7 and on the language page http://localhost/http/view.php?m=language_select&9ix=1 remove the
dot before each language and show the languages in up to 3 columns depending on the screen width using the existing
tests"; the issues of the third review for this feature:

- issue 3: the call of `set_from_json_array` had moved into the private helper `language_tests::language_list_ui`,
  where the coverage counter does not see it, so the six classes that share it dropped from 1 to 0 test calls
- issue 4: the public `get_local_name()` is a get method in `web/`, which coding.md replaces by a property hook; it
  had three returns and a branch for '' that never ran, because `'' == null` is true; and it had no test call
- issue 6: the "Unexpected changes" missed the regenerated reports of the test run
- issue 7: the factory names repeated the object word, the expected texts used the tags as literals and a test block
  reused the list of an earlier block

Decisions of the lead:

- the name shown for a language is the virtual property `web/system/language::$shown_name` with a get hook (the
  local name, else the English name), because a hook on `local_name` itself would change the export, which needs the
  null of a missing local name; `get_local_name` and its then empty section "internal" are removed
- the columns: no existing css rule shows a list in at most three columns, `.config-columns` is a grid with as many
  columns as fit, so one new rule `.list-columns` (`html_base::CLASS_LIST_COLUMNS`) with `columns: 12rem 3` and
  without the dots, named after what it does, so that another list of links can use it
- the tests are the existing ones: `language_tests` for the class of the list and the view snapshot of
  `system_views_read_tests`, which the next test run writes with the class

### Third follow-up request of 2026-12-12

"on http://localhost/http/view.php?m=language_select&9ix=1 center the columns": the view puts the list into a
`<div class="row col-md-12">`, which bootstrap 5 makes a flex row of the full width; its child, the list of 40rem, so
starts at the left edge, while the title above, which `.row > *` makes as wide as the row, is centred

Decisions of the lead:

- `.list-columns` gets `margin-inline: auto`, which centres the list in the flex row and also in a block, and
  `padding-inline: 0` instead of `padding-left: 0`, because `.row > *` gives the list a padding on the right, which
  would move the columns to the left by half of it
- no test change: the html stays the same, so `language_tests` and the view snapshot are unchanged; the css has no
  test

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the world icon of the start page as a link | `web/html/html_base.php` (`start_languages`, new `start_view_url`, `start_view_button`) | the icon opens the view "Language selection" in the language of the page |
| 2 | the list of all languages as links to their start page | `web/types/language_list.php` (new `start_page_links`), `web/component/component_exe.php` (`SELECT_LIST`) | the view shows each language linked to e.g. `/index_de.html` |
| 3 | the tests and the docs | `unit_ui/base_ui_tests.php`, `unit/language_tests.php`, `docs/llm/frontend.md` | the link of the icon and the links of the list are tested and described |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | — | `base_ui_tests`: the icon is a link to the view with the language of the page, the line without languages has no link; `language_tests`: each language is linked to its start page by its local name, not by its English name | coding.md |
| `index.html`, `index_*.html` | the icon without a link | the icon linked to the view "Language selection" | written by the next test run |
| `src/test/resources/web/html/views_by_id/search/158_language_select.html` | the select field of the languages | the list of links | the snapshot of the view, regenerated by the developer (never changed by an LLM) |
| `docs/llm/pending.md` | the task "start page" | unchanged | the developer removes the item |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/resources/web/html/object_pages/all_component_types.html` | the select field of the languages in its form | the list of links without form | the snapshot of every component type also renders `SELECT_LIST`, regenerated by the test run |
| `docs/code_functions_all.md` | — | `select_list_item`, `start_page_links` and `selector` of `web/types/language_list.php` without section | the file passed 100 lines, regenerated by the test run; follow-up issue 2 |
| `docs/code_test_coverage.md` | `list_select` without test | `start_page_links` with one call, `ui_select::list_select` called nowhere | regenerated by the test run; follow-up issues 3 and 4 |
| `web/system/language.php` (`get_local_name`) | private | public, with a docblock | follow-up issue 1 |
| `web/types/type_list.php` (new `sort_by_id`) | — | the entries ordered by id, returned like `sort_by_name` | follow-up issue 6 |
| `web/types/language_list.php` (`select_list_item`, `start_page_links`) | no section, the order of the api answer, `local_name ?? name()` | the section "selectors", sorted by id, `get_local_name()` | follow-up issues 1, 2 and 6 |
| `web/html/html_base.php` (`start_view_button`, the docblock of `start_view_url`) | a direct return, a line of 121 chars | the return of a named variable, the line wrapped | follow-up issue 8 |
| `create/test_languages.php` (new `language_list_without_local_name`, `language_list_reversed`) | — | Spanish without and French with an empty local name, German before English | follow-up issues 3 and 6, tests first |
| `unit/language_tests.php` (the ui list tests, new `language_list_ui`) | one call of `start_page_links`, the expected text in the assert line | a language without and with an empty local name, the list and the menu sorted by id, `sort_by_id`, the expected texts in named variables | follow-up issues 3, 6 and 8, tests first |
| `unit_ui/base_ui_tests.php` (the link of the world icon) | lines of 125 and 133 chars | split in named steps | follow-up issue 8 |
| `docs/llm/pending_prio_2.md` | — | "### the view of all languages" with the two gaps | follow-up issue 4 |
| `docs/code_test_coverage.md` | `set_from_json_array` of six classes with 1 test call, `get_local_name` private | 0 test calls, `get_local_name` with 0 test calls | regenerated by the test run of the first follow-up; second follow-up issues 3, 4 and 6 |
| `docs/code_functions_all.md` | — | `get_local_name` "is expected to be set and get", `sort_by_id` without section like `sort_by_name` | regenerated by the test run of the first follow-up; second follow-up issues 4 and 6 |
| `unit/language_tests.php` (the ui list tests, `language_list_ui` removed) | the list built by the helper, `'</li>'` and `'"></a>'`, the reversed list built in the menu block and used again three blocks later | the list built in each block that needs it, the tags from `html_base::LI` and `html_base::A`, the blocks of the reversed list one after the other; `$shown_name` tested by the links of German, Spanish and French; the column class in the list of all languages, but not in the language menu | second follow-up issues 3, 4 and 7 and the columns; the tests of the columns written after the css, not first |
| `docs/code_object_name_exceptions.md` | `language_list: $lst, $ui_lst` | also `$ui_no_local`, `$ui_rev`; `test_pinned_ids: $t_pin` instead of `$pin` | written by the next test run, because the lists are built in their blocks again |
| `create/test_languages.php` | `language_list_without_local_name`, `language_list_reversed` | `list_without_local_name`, `list_reversed` | second follow-up issue 7 |
| `web/system/language.php` | the public `get_local_name()` in the section "internal" | the virtual property `$shown_name`, the section "internal" removed | second follow-up issue 4 |
| `web/types/language_list.php` (`start_page_links`) | `get_local_name()`, `<ul>` | `$shown_name`, `<ul class="list-columns">` | second follow-up issue 4 and the columns |
| `web/html/html_base.php` | — | `CLASS_LIST_COLUMNS` | the columns |
| `src/main/resources/style/style_html.css` | — | `.list-columns`: up to three columns of at least 12rem, without dots | the columns |
| the view snapshot `views_by_id/search/158_language_select.html` (`system_views_read_tests`) and `object_pages/all_component_types.html` | `<ul>` | `<ul class="list-columns">` | the columns, written by the next test run with the auto update flag |
| `src/main/resources/style/style_html.css` (`.list-columns`) | `padding-left: 0`, the list at the left edge of the bootstrap row | `margin-inline: auto`, `padding-inline: 0` | third follow-up: the columns centred |

### Lessons learned

- a file near 100 lines is checked for its sections after the change: a new function that passes the limit needs the
  section comments of the whole file
- a fallback that a class already has (`get_local_name`) is used, not written again with `??`, which missed the empty
  name
- a gap that the decisions of the lead accept goes into `pending_prio_2.md` at once, not only into the log
- a list that is rendered is sorted, also if the copied pattern (the language menu) is not
- a call of the function under test stays in the test block: a helper of the test class hides it from the coverage
  counter, even if it makes the block shorter
- a private function that becomes public meets the rules of the public api, e.g. no get method in `web/`
