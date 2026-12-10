# the German start view: the explanation in the language of the page and the table joins by id (2026-12-10)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests. The first point of step 2 and of step 3
of `docs/llm/pending.md` "the start view in a language".

## Request

"the view http://localhost/http/view.php?m=1&dla=table_chart&q=de shows 'globales Problem\n\nThis is a priority list
of the biggest global issues to solve. …'. This text should be translated. And it seems that the table does not show
any rows. Maybe due to this error message: 'Die Tabelle hat keine Wertspalte "potenzieller Gewinn" für das Diagramm,
Die Tabelle hat keine Wertspalte "potenzieller Verlust" für das Diagramm, Die Tabelle hat nicht genug Wertspalten für
das Diagramm'"

### What exists already

- the explanation below the title is the description of the pinned start view of `config.yaml` (startup > pinned
  views > problems > description), which `component_exe` reads with `ui_list::START_INTRO_NAMES` from the frontend
  config; the pinned views have their name and tooltip in each other language below its code id, but no description
- `test_base::PINNED_VIEW_TEXTS` lists the texts of a pinned view that each of its languages must have: the name and
  the tooltip
- the table and its charts come from two api answers: `api/phraseList` sends the related phrases with the column, chart
  and sort definitions in the language of the page ("potenzieller Verlust"), `api/valueList` and `api/resultList` send
  the phrases of the numbers in the default language ("potential loss"), because `cfg/phrase/phrase_list::
  load_names_by_ids` reads the names without a language
- the frontend joins the two answers by name: `phrase_list::column_names`, `child_names`, `row_names`, `column_tier`,
  `column_phrases` (keyed by the name), `column_list_phrases`, `parent_names`, the chart columns of
  `chart_definitions`, the column of `sort_definitions`, `table_model::col_names`, `col_id_by_name`,
  `col_id_of_name` and the table model of `value_list` (`filter`, `columns_by_definition`, `value_columns`,
  `table_cells`, `phrase_columns`, …); so with `q=de` no number finds its column and the chart its columns
  ("Die Tabelle hat keine Wertspalte …"), and `value_list::filter` and `ui_list::result_related_list` drop the
  numbers of the children of the page phrase, which the rows are made of
- the backend `config_numbers::get_by_names` returns the first value with all the names, which can also be the text of
  a language block of a pinned view; `exact_lookup` selects by the complete phrase set

### Decisions of the developer (2026-12-10)

- the frontend joins the phrases of the table by id instead of by name (asked as: the names of the value list api in
  the language of the request, or the join by id, or only the explanation for now)

### Decisions of the lead

- the explanation in each language like the name and the tooltip of a pinned view: a `description` below the code id
  of each language of the pinned start view in `config.yaml`, translated by the lead into the six languages that it
  lists, with the formal address of the translation files (Sie, Lei, vous, usted, 您); a config value, so that an
  admin can change it like the English text
- `ui_list::start_intro_text` takes the text below the code id of the language of the page and else the text of the
  view itself, which is never the text of a language block, because the code ids of the languages of the frontend type
  list are excluded (`config::text_by` with `$without`); `component_exe` passes the language of the page (`$msg->lan`)
- the description is one of `test_base::PINNED_VIEW_TEXTS`, so a description in one language needs one in each listed
  language (`pinned_view_language_diff`)
- the read test selects the English and the German text by their complete phrase set (`config_numbers::exact_lookup`),
  because `get_by_names` returns the first value with the names; the backend lookup stays (open point)
- the scope of the join by id: every comparison of a phrase of a number (`api/valueList`, `api/resultList`) with a
  phrase of the related list (`api/phraseList`) uses the phrase id; a comparison within the related list stays by name
  (open point), because one answer names every phrase in one language
- the columns are identified by the id of their phrase: `phrase_list::column_ids` replaces `column_names`, `child_ids`
  replaces `child_names`, `row_ids` replaces `row_names`, `column_tier` takes the id of the column phrase and the ids of
  the units, `column_phrases` is keyed by the id, `column_list_phrases` takes the ids; `parent_names` finds the parents
  by the id and keeps the names, because they are the text that a row is sorted by; the column order of
  `table_by_related_columns`, `table_to_svg` and `chart_model` holds the ids; `table_model::col_names` becomes
  `col_phr_ids`; `calculator::table_columns` becomes `table_column_ids` and `component_exe::column_names` becomes
  `column_ids`, because both feed the column order
- the charts and the sort orders name their column by the phrase (`chart_definitions`, `sort_definitions_of`), so
  that the model finds the column by its id and a warning still names the column in the language of the page
- the names shown stay the ones of each answer: the value columns and the rows are named by the numbers (the default
  language until step 2), a phrase column e.g. the solution by the related list
- the unit key of a value (`value_list::unit_key`) holds the ids of its units, because `column_tier` compares the
  units of a column with the unit of a definition
- the tests of the join use a list as the api sends it for a page in another language: each phrase with another name,
  but with the same id and code id, and the verbs in the default language like the api sends them
  (`test_phrases::list_global_problems_renamed_ui`); the table of this list is the table of the default language
  after the suffix of the names is removed, and the negatives show that no column phrase of it has the name of the
  default language and that its charts report no missing column

### Follow-up request of 2026-12-10

"fix points 1 to 8 of the review and translate the phrases used for
http://localhost/http/view.php?m=1&dla=table_chart&q=de e.g. '…populism 5.86a one-click hide, ... 5.86a; health 5.5a
health taxes, ... 0.55a; global warming 2.2a public CBAM calculation, ... 1.6a; poverty 2a poverty research, ...
0.02a; disinformation 1.78a platform regulation, ... 0.18a' and remove from pending.md the tasks already done"

The points of the review:
1. `web/phrase/phrase_list::side_code_id` falls back to the tier by its English name
2. the tests take the ids from the factories instead of the `*_ID` consts
3. the expected value of three asserts is read from the object under test
4. the negative of the missing chart column uses the unspecific `assert_false`
5. the message of the renamed chart is read with `get_last_message_translated` instead of `text()`
6. `$intro_cfg` and `$de_cfg` grow `docs/code_object_name_exceptions.md` and are built inline instead of by a factory
7. "Unexpected changes" of this log is empty although the run grew `docs/code_object_name_exceptions.md`
8. `docs/llm/pending.md` and `docs/llm/pending_prio_2.md` name functions and steps that are done or renamed

Decisions of the developer:
- the names shown in the table and its charts come from one more call of `api/phraseList` with the ids of the phrases
  of the numbers in the language of the page ("frontend rename by id"); the checks of a phrase of a number by its
  English name (assumed, confidence, the value markers, the variance bounds, the scaling) keep the phrases of
  `api/valueList`, so they stay as they are
- the scaling of a column header is the bare word e.g. "Billion" for "Billion (Skalierung)", the qualifier stays in
  the tooltip

Decisions of the lead:
- point 1 needs the code id in the phrase data answer, but the hand-made sample
  `api/phrase_data/phrase_data_portfolio_split.json` has none and may not be changed, so the fallback stays and the gap
  goes to `docs/llm/pending_prio_2.md`
- `api/phraseList` with an id list translates the names like `cfg/phrase/phrase_list::load_by_ids`
  (`phrase_list::translate`), so the frontend gets the phrases of the numbers in the language of the page
- `value_list::lan_phr_lst` holds these phrases and `table_model::shown` gives the phrase of the page language with
  the same id; only the display uses it: the row labels, the phrase cells, the column headers and their units, the
  table header, the csv export, the tooltips of the column menu and the labels of the charts
- the header of a table of several rows and the chart title use the plural of the language of the page, so that the
  German header is no longer "globales Problems"
- each phrase of the start table without a German name gets its translation in the file that imports it first; the
  German description of "solution" names the measure that solves a problem instead of the chemical solution

### Follow-up request of 2026-12-10 (the German names still missing)

"is there a reason why after reset_db and test_part the view
src/test/resources/web/html/use_cases/start_page_details_de.html still does not show german names for the phrases ?"

The cause: `value_list::table_model` builds the model on the copy of `without_values_of_two_phrase_columns`, a new
`value_list` without `lan_phr_lst`, so `table_model_of_columns` finds no phrase of the page language and keeps the
names of the numbers; the plural and the description of the snapshot changed, because they do not depend on the list.
The positives of `value_list_ui_tests::table_language_tests` fail for the same reason. The fix: the copy takes the
phrases of the page language of its list.

### Follow-up request of 2026-12-10 (the column menu in the page language)

"see /docs/llm/coding.md and does this ' ERROR ... and the columns of its column menu: diff: //-[de]////+loss,
reason, solution, gain//' need to be fixed?"

The cause: a column whose triple has a side that the table header names for every value is headed by its other side
(`value_list::column_head`, e.g. "loss" of "potential loss" below the header "potential"), but `load_lan_phrases`
loads only the phrases of the numbers, so that side has no name in the page language, and the column header and the
column menu show it in the default language. The real German start page names its columns by the whole triple
("potenzieller Verlust"), so it does not show the gap. The fix: the sides of the triples of the numbers are loaded in
the language of the page too (`value_list::phrase_list_with_sides`), and the factory of the renamed phrases takes the
same list, so that the test and the page get their names from one producer.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the explanation of the start view in the language of the page | `src/main/resources/config.yaml` (the description in de, it, fr, es, zh and ar, the tooltip-comment), `web/component/execute/ui_list.php` (`start_intro_text`), `web/component/component_exe.php`, `web/types/type_list.php` (`code_ids`, the code ids of the frontend language list), `test/php/utils/test_base.php` (`PINNED_VIEW_TEXTS`) | `view.php?m=1&q=de` explains the table in German |
| 2 | the table joins the phrases of the numbers with the related phrases by id | `web/phrase/phrase_list.php` (`column_ids`, `child_ids`, `row_ids`, `column_tier`, `column_phrases`, `column_list_phrases`, `parent_names`, the link index), `web/value/value_list.php` (`filter`, the table model, `unit_key`), `web/value/table_model.php` (`col_phr_ids`), `web/component/execute/ui_list.php` (`table_with_related_columns`, `result_related_list`, the start page cache), `web/component/execute/calculator.php` (`table_column_ids`), `web/component/component_exe.php` (`column_ids`), `docs/llm/frontend.md` | the German start view shows the rows with the numbers in their columns |
| 3 | the charts and the sort orders find their columns by id | `web/phrase/phrase_list.php` (`chart_definitions`, `sort_definitions_of`), `web/value/table_model.php` (`col_id_by_phrase`, `col_id_of_phrase`), `web/value/table_chart.php` (`chart_col_ids`), `web/value/value_list.php` (`row_orders`) | the German start view shows its charts and sorts its rows by the defined order |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the config of the seed | the description in English only | six more config values, one per language | `test/reset_db.php`; the keys `description` and the language codes are words already, so no id moves |
| `use_cases/start_page_details_de.html` | the German start page with the English explanation, the numbers in one column and three unknown columns | the German explanation, the numbers in their defined columns and the charts; the names of the values still in English (step 2) | generated by the next run |
| the other html snapshots and api fixtures | — | unchanged | with one language the ids select the phrases that the names select; a changed snapshot points to two phrases with the same name or a triple side without id |
| `unit_ui/value_list_ui_tests.php`, `unit_ui/phrase_ui_tests.php`, `unit_ui/use_case_ui_tests.php`, `unit/phrase_list_tests.php`, `create/test_phrases.php` | the column names, child names, row names, tiers by name, chart and sort columns by name | the ids | the functions now take or return ids |
| the tests (written first) | — | `unit_ui/start_page_ui_tests.php` (the explanation in German, in English without and for a language without a translation, never a translation as the default), `unit_ui/base_ui_tests.php` (the pinned view check of the description), `unit/language_tests.php` (the code ids of the frontend language list), `unit_read/system_views_read_tests.php` (the German description in the database), `unit/phrase_list_tests.php` (each id function, the renamed list with the columns, tiers, children and parents of the default language), `unit_ui/value_list_ui_tests.php` (the table and the range bars of the renamed definitions equal to the ones of the default language, the chart and sort definitions as phrases), the factories `test_values::value_list_config_start_intro_de`, `test_phrases::list_global_problems_renamed_ui` and `test_words::word_gain_ui`, `word_loss_ui`, `word_pi_ui` (the chart columns as phrases) | coding.md |

### Open points

- the comparisons within the related list stay by name: `phrase_list::definition_order`, `main_column_map`,
  `explaining_map` and `column_definitions` (the definition triples by name), `list_triple` (`get_by_name`),
  `child_phrases`, `child_links` and `add_view_phrases`
- once the numbers come in the language of the page (step 2), these checks of a phrase of a number by its English name
  break: `value_list::is_marker` (`words::VALUE_MARKERS`), `variance_bound` and `variance_key`
  (`triples::VARIANCE_BOUNDS`), `is_confidence` (`words::CONFIDENCE`), `table_model::cell_numbers` and `cell_centres`,
  `table_chart` (`words::ASSUMED`) and `number_format::scaling_to_one` (the scaling by name); they need the code id
- `calculator::table_item_phrases` selects the own columns and sorts of a table by the English name of the keyword
  (`triples::TABLE_COLUMN`, `TABLE_SORT`)
- the backend `config_numbers::get_by_names` returns the first value with all the names, so e.g. the names of the
  description of a pinned view can also select the text of a language block; the frontend `config::value_by` takes the
  value with the fewest other phrases

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/code_object_name_exceptions.md` | — | `$de_cfg`, `$intro_cfg` of `start_page_ui_tests.php` | the two config objects of the test had their own names; the follow-up reuses `$cfg` from a factory |
| `docs/llm/pending_prio_2.md` | — | the tier of a phrase data answer by its code id | review point 1 (follow-up) |
| `web/phrase/phrase_list.php` | `side_code_id` without the reason of the name fallback | the docblock names the gap | review point 1 (follow-up) |
| `unit/phrase_list_tests.php`, `unit_ui/value_list_ui_tests.php`, `unit_ui/start_page_ui_tests.php`, `test/php/utils/test_base.php`, `create/test_values.php` | the ids from the factories, the expected values from the object under test, `assert_false` for a missing message id, `get_last_message_translated`, inline config objects | the `*_ID` consts, const expected values, `assert_msg_id_not`, `text()`, the factory `test_values::config_start_intro_de_ui` | review points 2 to 6 (follow-up) |
| `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | the done steps and the old function names | the open steps only | review point 8 (follow-up) |
| `cfg/phrase/phrase_list.php`, `api/phraseList/index.php` | an id list in the default language | `translate`, used by `load_by_ids` and the id list of the api | rename by id (follow-up) |
| `web/value/value_list.php`, `web/value/table_model.php`, `web/value/table_chart.php`, `web/phrase/phrase.php`, `web/component/execute/ui_list.php`, `docs/llm/frontend.md` | the names of the numbers in the default language | `value_list::lan_phr_lst`, `load_lan_phrases`, `table_model::shown`, `shown_labels`, `row_name`, `phrase::name_link_short` (the bare scaling word), the plural of the page language, `ui_list::is_other_language` | rename by id (follow-up) |
| the tests (written first) | — | `unit_read/phrase_list_read_tests.php` (the names by ids in German after `translate`, and in English without a language), `unit_ui/value_list_ui_tests.php::table_language_tests` (the rows, solutions, units and column menu in the page language, the table otherwise equal to the default one, a phrase without a name in the page language, the chart, the unit without its qualifier, no English plural in German), the factory `test_values::phrase_list_solution_prio_renamed_ui` | coding.md (follow-up) |
| `unit/language_tests.php` | — | unchanged: the empty frontend language list of the negative stays inline, like the empty lists of the other tests (e.g. `new value_list_ui()->table_to_svg`) | review point 6 (follow-up) |
| `docs/llm/pending_prio_2.md` | — | the English description of "solution" is the chemical one too, but two api fixtures hold it | translation (follow-up) |
| `web/value/value_list.php` | `without_values_of_two_phrase_columns` returns a list without the phrases of the page language | the copy keeps `lan_phr_lst` | the German names still missing (second follow-up) |
| `src/main/resources/start_page/problem_*.json`, `src/main/resources/messages/solution_prio.json` | 14 phrases of the start table without a German name, the German description of "solution" as a chemical solution | the German names, the description of the measure | translation (follow-up); `test/reset_db.php`, a translation moves no id |
| `use_cases/start_page_details_de.html` | the rows, solutions and value headers in English, "globales Problems" | German, generated by the next run | rename by id (follow-up) |
| `unit_ui/value_list_ui_tests.php::table_language_tests`, `create/test_values.php::phrase_list_solution_prio_renamed_ui`, `unit_write/a_selected_test.php` | — / the renamed phrases of the numbers / `value_list_ui_tests` off | the test of `phrase_list_with_sides` (the side "loss" of "potential loss" is loaded, the phrase of a column without numbers is not), the factory renames the numbers' phrases and the sides of their triples, `value_list_ui_tests` on for `test/test_part.php` | the column menu in the page language (third follow-up), written first |
| `web/value/value_list.php`, `docs/llm/frontend.md` | `load_lan_phrases` loads the phrases of the numbers | it loads also the sides of their triples (`phrase_list_with_sides`) | a column headed by the other side of its triple (`column_head`) showed that side in the default language in its header and in the column menu (third follow-up) |

## lesson learned by human

This time it actually worked fine to first reset_db, than test_part and fix and after that one final test.php run without additional errors. It's getting better.
