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

## lesson learned by human

This time it actually worked fine to first reset_db, than test_part and fix and after that one final test.php run without additional errors. It's getting better.
