# the start view finds its phrases by code id (2026-12-10)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests. Step 1 of
`docs/llm/pending.md` "the start view in a language: the table and the chart of `view.php?m=1&dla=table_chart&q=de`".

## Request

"start step 1 with the code_id parameter"

### What exists already

- the start view (`m=1`, `ui_list::start_list`) loads its page phrase and the definitions of its columns, charts and
  sort orders by the English names of shared consts: `ui_list::start_page_phrase` and `add_start_page_cache`
  (`load_related_by_name(triples::GLOBAL_PROBLEM)`), `phrase_list::load_column_definitions` (`SYSTEM_COLUMN`),
  `load_chart_definitions` (`SYSTEM_CHART_TYPE`) and `load_sort_definitions` (`SYSTEM_SORT_ORDER`)
- it compares the loaded phrases with these English names: `get_by_name(triples::GLOBAL_PROBLEM)`,
  `get_by_name(SYSTEM_CHART_TYPE_DEFAULT)` and `get_by_name(SYSTEM_SORT_ORDER_DEFAULT)` (`ui_list`), the column tiers
  of `triples::SYSTEM_COLUMN_TIERS` (`phrase_list::column_tier`, `column_definitions`, `column_phrases`) and the chart
  and sort tiers (`phrase_list::tier_members`); `phrase_list::column_tier` returns the tier name, which
  `value_list::column_tier`, `tier_level`, `columns_of_tiers` and `column_style` compare with the English names
- with `q=de` the api answers with the German names e.g. "globales Problem", "wichtige Spalte (System)", so the
  comparisons find no tier: the start view has no column definition, the mayor-only table no column and no row, and
  no chart (also an open point of `docs/llm/dev-log/2026-12-09_language_L4c.md`)
- the api sends the code id of a word and a triple to the frontend (`triple::api_json_array`); the system triples of
  the column, chart and sort tiers have code ids (`triples::SYSTEM_COLUMN_MAYOR_CODE_ID`, …), "global problem"
  (home file `base_phrases.json`, a system data file) has none
- `api/phraseList` selects the related phrases of a phrase by its id (`url_var::PHRASE`) or its name
  (`url_var::NAME`, `phrase::load_by_name` of the phrase view); the backend word can be loaded by code id
  (`sandbox_code_id::load_by_code_id`), the backend triple not
- `ListBase::get_by_code_id` reads a code id index that nothing fills, so it finds no phrase of a frontend phrase list
- the test factories of the tier triples and of "global problem" (`create/test_triples.php`) set no code id

### Decisions of the developer (2026-12-10)

- the frontend selects a system phrase by its code id with a new `code_id` parameter (`url_var::CODE_ID`) of
  `api/phraseList`, because it is one call and independent of the language
- the code id of "global problem" is a one time exception (the TODO of the developer at
  `triples::GLOBAL_PROBLEM_CODE_ID`): every other pinned view should use the phrase name of its language

### Follow-up request of 2026-12-10

"try to fix 'PHP Fatal error: Could not check compatibility between …phrase_list::get_by_code_id(string $code_id):
?…phrase and …ListBase::get_by_code_id(…) … because class …phrase is not available' (test/reset_db.php)"

the cause: `web/phrase/phrase.php` includes `phrase_list.php` before the class `phrase` is declared, and a narrower
return type of an override needs the class to check it; the override declares the return type of the parent like
`view_list::get_by_code_id`, whose class names php compares without loading a class

### Decisions of the lead

- the backend phrase is loaded by code id like `phrase::load_by_name_in_language`: the word with the code id, else the
  triple; the triple gets `load_by_code_id` and `load_sql_by_code_id` like `sandbox_code_id` (a triple is no
  `sandbox_code_id`, because php has no multi extends), with an sql fixture test for the triple and the word
- "global problem" gets the code id `global_problem` in its home file `base_phrases.json`, a system data file, so the
  code id is allowed; a code id is a field, so no id moves; `solution_prio.json` repeats the triple without it
- the frontend phrase list overrides `get_by_code_id`, which then finds a phrase of the list by its code id, so every
  caller uses the existing name of the lookup
- a tier is identified by its code id: `phrase_list::column_tier` returns the code id of the tier e.g.
  `system_column_mayor`; `triples::SYSTEM_COLUMN_TIER_CODE_IDS` replaces the name list `SYSTEM_COLUMN_TIERS`, which no
  code uses any more
- the code id of the "to" side of a definition is its own, else the one of the phrase of the list with the same id
  (`phrase_list::code_id_map`, one walk over the list per call instead of `cached_code_id` per side), else the one of
  the tier by its English name (`triples::SYSTEM_TIER_CODE_IDS`): the phrase data answer names the sides of a triple
  only and has no code id (`web/phrase/phrase_data::phrase_json`), e.g. the hand made sample
  `phrase_data_portfolio_split.json` of the pdf report, so its tables keep their columns; a tier with a name in another
  language is found by its code id only
- the fallback of `ui_list::start_page_phrase` without any problem (`phrase::load_by_name(triples::GLOBAL_PROBLEM)`)
  stays: it only heads an empty table, and `api/phrase` has no code id parameter; recorded as an open point
- the test factories set the code id of each tier triple and of "global problem" like the database rows
- the api test compares the names of the answer by code id with the answer by name of "sort order (system)" instead of
  a saved answer, because the related phrases change with the data

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | `api/phraseList` selects the related phrases of the phrase with a code id (`url_var::CODE_ID`), also in its cache key; the backend phrase and triple load by code id; the frontend `phrase_list::load_related_by_code_id` | `api/phraseList/index.php`, `cfg/phrase/phrase.php`, `cfg/word/triple.php`, `web/phrase/phrase_list.php` | a system phrase is selected the same way in every language |
| 2 | "global problem" gets its code id | `src/main/resources/messages/base_phrases.json`, `shared/const/triples.php` (`GLOBAL_PROBLEM_CODE_ID`, `SYSTEM_COLUMN_TIER_CODE_IDS` instead of `SYSTEM_COLUMN_TIERS`, `SYSTEM_TIER_CODE_IDS`) | the start view can select its page phrase by code id |
| 3 | the start view loads and compares its page phrase and its column, chart and sort tiers by code id | `web/phrase/phrase_list.php` (`get_by_code_id`, `code_id_map`, `side_code_id`, the definition loads, `tier_members`, `column_tier`, `column_definitions`, `column_phrases`), `web/value/value_list.php` (the tier code ids), `web/component/execute/ui_list.php`; the comments of `styles.php` and `docs/llm/frontend.md` | the German start view shows the table and the chart |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the triple "global problem" of the seed | no code id | `global_problem` | `test/reset_db.php`; the code id moves no id; generated files that list the code id of a triple e.g. `unit/triple/list.csv` may change |
| `create/test_triples.php` (the tier triples, "global problem") | no code id | the code id of the database row | the code id comparisons need it; api fixtures and html snapshots that hold these triples may get the code id |
| `unit/phrase_list_tests.php` (`column_tier`) | the tier name e.g. `triple_names::SYSTEM_COLUMN_MAYOR` | the tier code id e.g. `triples::SYSTEM_COLUMN_MAYOR_CODE_ID` | decision of the lead |
| new sql fixtures `db/triple/triple_by_code_id*.sql`, `db/word/word_by_code_id*.sql` | — | written by the next run with `AUTO_UPDATE_TEST_FILES` | the new prepared statement of the triple and the missing test of the word statement |
| the German start page snapshot of `language_ui_tests::run_page_language_pod` | without rows | with the rows and the German names of `solution_prio.json` | generated by the next run |
| `unit/db_cache_tests.php` | "... but a zero is a used parameter" | "... and a zero ..." behind the new "... but a code id is a used parameter" | the test of the cache key with the code id |
| the tests (written first) | — | `unit/phrase_list_tests.php` (tier by code id in German, by the English name without code id, none in German without code id; `get_by_code_id`), `unit_ui/value_list_ui_tests.php` (charts of a German tier), `unit_read/phrase_read_tests.php` (`phrase::load_by_code_id` of a triple and a word, none by the name), `unit_api/api_tests.php` (`code_id` of `api/phraseList`), `unit/triple_tests.php` and `unit/word_tests.php` (sql), new factories in `create/test_phrases.php` and the German names `triple_names::SYSTEM_COLUMN_MAYOR_DE` and `SYSTEM_CHART_TYPE_DEFAULT_DE` | coding.md |

### Open points

- the phrase data answer has no code id of a word or a triple (`cfg/export/phrase_data::with_ids` adds only the id to
  the export json, and `web/phrase/phrase_data::phrase_json` none), so on a phrase data page in German (e.g. the pv
  installation or the portfolio split) the column tiers with German names are still not found; the fix is the code id
  in the answer, which the hand made `phrase_data_portfolio_split.json` would need too
- `ui_list::add_table_definition`, `child_phrases` and `add_field_links` load the related phrases of the page phrase by
  its name in the language of the page (`load_related_by_name($phr->name())`), which the backend name search may not
  find in German; the phrase is loaded, so its id (`url_var::PHRASE`) would be independent of the language
- `ui_list::add_field_definitions` loads `triples::SYSTEM_PROCESS_CATCH_FIELD` by its English name and checks
  `triples::FIELD_NUMBER_WITH_LIMITS` by its English name; both have no code id
- `phrase_list::main_column_map` and `explaining_map` compare the verb by its English name (`verbs::BEFORE_NAME`,
  `AFTER_NAME`); the api sends the English verb name, so the order works in German, but the code id (`verbs::BEFORE`,
  `AFTER`) like `column_and_unit` would not depend on it
- the fallback of `ui_list::start_page_phrase` loads "global problem" by its English name, because `api/phrase` has no
  code id parameter

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `web/phrase/phrase_list.php` (`get_by_code_id`) | the return type `?phrase` | the return type of `ListBase::get_by_code_id` and the `use` of its classes | the fatal error of the follow-up request: the class `phrase` is not loaded when `phrase_list.php` is compiled |
| `use_cases/start_page_details_de.html` (written by the run with `AUTO_UPDATE_TEST_FILES`) | the German start page without rows | 18 rows, but with the German column headers beside the English phrase names of the values, so only one column has numbers and three unknown columns appear | expected: the rows; not expected: `api/valueList` names the phrases in the default language, and the frontend joins by name; the first point of step 2 in `docs/llm/pending.md` |
| `web/phrase/phrase_list.php` (includes) | no include of the classes of the return type | the includes of `CombineObject`, `IdObject` and `TextIdObject` like `ListBase`, and `view` and `sandbox` as commented includes with the reason, because a real include could start another include cycle | `coding_rule_tests::php_include_tests` "includes missing in …" for each new `use` |

