# the missing tests of the coverage report in PHPUnit (2026-12-30)

Started on branch `feature/667-review-testing-setup-retry` before the first edit, so the tables below are the plan;
"Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and check at least in docs/code_test_coverage.md which tests are missing and add the missing
tests in src/test/php/PHPUnit. Use Agents to create the tests in parallel."

### Decisions of the llm

- a PHPUnit test is db-free, so this wave covers the functions of shared and frontend in the report that need no
  database, rest call, mail, http header, session or html page; an html renderer belongs to the `unit_ui` snapshots
- the backend is left for a later wave, because most of its functions need the database or an sql fixture
- one agent per group of classes, each with its own new test files and the existing PHPUnit file of its classes, so
  that no two agents change the same file; the main code, the const classes and generated files stay
- `bootstrap.php` gets only the include of the web phrase, which several agents needed in their files, because e.g.
  the web phrase list, value or view as the first web class ends in a circular include that declares a class twice
- the frontend objects of the PHPUnit tests come from `WebPhraseFixture.php` and `WebUserFixture.php`, because the
  factories of `create/` need the test environment
- a log call reaches `new sql_db()`, which needs `env.php` and so the `.env`; a test that expects a log entry sets the
  recursion guard `$sys->log_writing` and asserts the dropped entry instead
- each function gets a positive and a negative `$test_name` block; a value without a matching const gets a private
  const of the test class, as in the follow-up of 2026-12-29 of `2026-12-29_phpunit_coverage.md`
- the main code stays unchanged: a test that would pin a wrong result is not written, the function is reported

### Follow-up request of 2026-12-30: the second wave

The same request again, after the test run that regenerated the reports.

- this wave covers the db-free functions of the main backend, which load and can be created without a database
  (`new word(new user())`), and the non-html frontend functions that the first wave did not reach; functions that
  execute sql, read superglobals or render html stay out, and a sql statement stays covered by its sql fixture
- a backend test file is named `Cfg<class>Test.php`, so that it differs from the tests of the shared and web classes
- a new test takes the suggested var name of the class or one that `docs/code_object_name_exceptions.md` already
  lists for it, so that the list does not grow; the 11 names that the first wave added are changed the same way

### Follow-up request of 2026-12-30: the third wave

The same request again, after the test run of the second wave (3236 of 7042 public functions with 2+ calls).

- most of the remaining db-free functions are declared by several classes (e.g. `row_mapper`, `fill`, `diff_msg`,
  `api_array`, `default_id`, `name_field`) and the counter needs two calls per declaring class, so this wave tests
  such a function once per class in a topic file (`Cfg<topic>Test.php`, `Web<topic>Test.php`); one agent per group of
  function names keeps the files disjoint
- the remaining single db-free functions go to the existing test file of their class; each existing file has one
  owner in this wave
- the sql builders stay covered by the sql fixtures, the html renderers by the `unit_ui` snapshots, and functions
  that need the db, a rest call or superglobals stay out, as in the first two waves
- the existing fixtures are only read; an agent that needs another helper writes it in its own file

### Follow-up request of 2026-12-30: the fourth wave

"see /docs/llm/coding.md and check in docs/code_test_coverage.md which tests are missing and if possible add the
missing tests in src/test/php/PHPUnit. If there are reason, why a unit test does not make sense, list in pending.md the
reasons and a suggestion, how the functions could be excluded from docs/code_test_coverage.md e.g. because the
function is tested via a db read or db write test and in the docs abouve the function is a hint, which test it is. Use
Agents to create the tests in parallel."

- 2466 functions remain (4363 of 7042 with 2+ calls); one agent per slice: three frontend slices, the single and the
  shared functions of the backend, the backend sql builders in two slices and the backend db reads and writes
- a function that PHPUnit can call without db, rest call, session or file write gets a positive and a negative block,
  an html renderer too if the fixtures can show its essential part; a whole page stays with its `unit_ui` snapshot
- every other function gets a reason and the test that runs it today; the reasons and the suggestion how the report
  can exclude them become one task in `docs/llm/pending.md`
- a sql builder that a `$t->assert_sql_*` helper covers gets no second test, and one without fixture is only listed,
  because its test belongs to `unit/` with the fixture (rule 5)

### Follow-up request of 2026-12-31: the fifth wave

The same request again, after the regenerated report (5084 of 7042 public functions with 2+ calls).

- each of the 1745 entries has a reason in the reasons file or is a name of several classes whose own class has both
  blocks; another call of a tested class would only raise the count, so the tests of this wave are the 75 functions
  that a missing const of `env.php` blocked, which is task 3 of the coverage section of `docs/llm/pending.md`
- `bootstrap.php` defines `THIS_URL`, `POD_NAME`, `POSTGRES`, `MYSQL` and `TEST_PATH` with the values of `env.php`
  and `test/test_const.php`, and the guarded `define` of the eight test files goes; the two version consts block only
  three functions and would need `version.txt`, so they stay out
- three agents: the frontend pages and html helpers, the other frontend objects, the backend

## Expected changes

| file | old → new | reason |
|---|---|---|
| `src/test/php/PHPUnit/*Test.php` (new, and the existing file of the same class) | the 65 functions of shared without or with incomplete tests → a positive and a negative block each | the shared sections of `docs/code_test_coverage.md` |
| `src/test/php/PHPUnit/*Test.php` (new, and `WebUserMessageTest.php`) | the db-free functions of `table_model`, `config`, `url_mapper`, `ref_list`, `view_list`, `view_relation`, `phrase_list`, `phrase`, `word`, `triple`, `triple_list`, `sandbox_value`, `value`, `value_list`, `job`, `job_list`, `sys_log`, `sys_log_list`, `change_log_list`, `data_object`, `user`, `user_message`, `pdf_font`, `type_lists` and `calculator` of the frontend → a positive and a negative block each | the frontend sections of `docs/code_test_coverage.md` |
| `src/test/php/PHPUnit/Cfg*Test.php` (second wave, 42 new tests and the 5 fixtures `Cfg*Fixture.php`), `ImportConvertXbrlTest.php` (new) | the db-free functions of the backend sql creator and types, messages, users, system object, type lists, change log, sandbox base classes, word, triple, phrase, term, group, their lists, formula, expression, result, value, component, view, ref, data object and import → a positive and a negative block each | the backend sections of `docs/code_test_coverage.md` |
| `src/test/php/PHPUnit/*Test.php` (second wave, 15 new frontend tests and `WebSmallFixture.php`) | the db-free functions of `ui_list`, `formula_calc`, `ui_rank`, `config_node`, `system_time_list`, `sandbox_list`, `group`, `log`, `ListBase`, `change_log_named`, `ref`, `db_object`, `ui_base`, `component` and the frontend cache → a positive and a negative block each | the frontend sections of `docs/code_test_coverage.md` |
| `IdAndCombineObjectTest.php`, `ListOfTest.php`, `MapObjectTest.php`, `WebChangeLogListTest.php`, `WebDataObjectTest.php`, `WebPhraseFixture.php`, `WebPhraseListTest.php`, `WebUserFixture.php` | 10 of the 11 var names of the first wave → the suggested or an already listed name, or no var | the follow-up decision on the var names |
| `src/test/php/PHPUnit/Cfg<topic>Test.php`, `Web<topic>Test.php` (third wave, new) | the functions that several classes declare → a positive and a negative block per declaring class | the "shared by N classes" entries of `docs/code_test_coverage.md` |
| `src/test/php/PHPUnit/*Test.php` (third wave, new or the existing file of the class) | the remaining single db-free functions of backend, shared and frontend → a positive and a negative block each | the remaining entries of `docs/code_test_coverage.md` |
| `WebChangeLogListTest.php`, `WebJobListTest.php`, `WebJobTest.php`, `WebSysLogListTest.php`, `WebValueListTest.php`, `WebValueTest.php` | an assert in a private helper → none; the message of a cache helper is not reported, as in the fixtures | review of the third wave: a helper only builds objects |
| `CfgSandboxMultiTest.php` | the negative of `is_exclusion_set` after `include()` → a value whose exclusion was never set | the old block pinned the suspected `== null` bug |
| `CfgTextLogTest.php` | the checks of a just written line with 10-20 ms margin → 250 ms wait against a 200 ms limit | a busy pod must not make the test fail |

## Changes that the expected changes might cause

| file | old → new | reason |
|---|---|---|
| `docs/code_test_coverage.md` | fewer functions without test | regenerated by the test run |
| `docs/code_object_name_exceptions.md` | + the vars of the new tests that deviate from the suggested name | regenerated by the test run |
| `docs/code_object_name_exceptions.md` (second wave) | the 11 names of the first wave → only `pdf_font: $fnt`, because its docblock says "the suggested var name is $fnt", a wording that the check does not read | regenerated by the test run |
| test log | one line per new PHPUnit test case | `phpunit_tests` in `test.php` and `test_unit.php` |
| `src/test/php/PHPUnit/bootstrap.php` | + the include of `web/phrase/phrase.php` | a web class as the first one fails with a redeclared class |

## Unexpected changes

| file | old → new | reason |
|---|---|---|
| `src/test/php/PHPUnit/*Test.php` (fourth wave, new or the owned file of the class) | the remaining db-free functions → a positive and a negative block each | follow-up request of the fourth wave |
| `docs/llm/pending.md` | + the task to exclude the functions without a sensible unit test from the coverage report | follow-up request of the fourth wave |
| `docs/llm/dev-log/2026-12-30_phpunit_missing_tests_reasons.tsv` (new) | + the reason and the test of each function without a PHPUnit test | the input of the pending tasks, so that the 1586 functions need not be checked again |
| `CfgSqlDbTest.php`, `CfgImportConvertXbrlReadTest.php`, the six `Web*HtmlTest.php` (new) | + a guarded `define` of `POSTGRES`, `MYSQL`, `TEST_PATH` or `THIS_URL` | the PHPUnit bootstrap lacks these consts of `env.php` and `test/test_const.php` |
| `src/test/php/PHPUnit/bootstrap.php` (fifth wave) | + the guarded `define` of `THIS_URL`, `POD_NAME`, `POSTGRES`, `MYSQL` and `TEST_PATH`; the eight test files above lose theirs | task 3 of the coverage section of `docs/llm/pending.md` |
| `src/test/php/PHPUnit/*Test.php` (fifth wave) | the functions that these consts blocked → a positive and a negative block each | follow-up request of the fifth wave |
| `phpunit.xml.dist` | + `displayDetailsOnTestsThatTriggerDeprecations="true"`, so PHPUnit names the source and the test of a deprecation; `test.php` reads only the junit log and the exit code | request of 2026-12-31 "add it and fix word_list.php:1219" |
| `src/main/php/cfg/word/word_list.php` | `scaling_lst` no longer sets `$wrd->usr`: since the user of a sandbox object is private (84741871b, 2022-11-15) the line only created a dynamic property that nothing reads, so no change of the result | the same request |
| `phpunit.xml.dist` | + `failOnDeprecation="true"`: a deprecation now fails the PHPUnit run, so also the PHPUnit part of `test.php` (exit code) and the CI job (PHP 8.4 as local) | request of 2026-12-31 "fix the other six usr assignments and add failOnDeprecation" |
| `src/main/php/cfg/value/value_base.php` | the scaling loop no longer sets `$frm->usr`: as in `scaling_lst` only a dynamic property of `formula` that nothing reads, so no change of the result; the only live one of the scan of `src` with the PHP tokenizer | the same request |
| `web/html/pdf_font.php`, `web/html/pdf_writer.php`, `web/component/execute/calculator_report.php`, `calculator_definition_report.php` | the docblock line "the suggested var name is $x" → "$x is the suggested var name", the only form that `coding_rule_tests::php_suggested_var_names` reads; so `pdf_font: $fnt` of `PdfFontTest.php` leaves the name exceptions, and the other three move to the section of the classes with a suggested name with only `$pdf_log`, `$three_rpt` and `$rpt` | request of 2026-12-31 "fix test_overview.md and the four docblocks" |
| `docs/test_overview.md` | + the rows of `db-tests.yml` and `phpstan.yml` of the staged version, with the current wording of the PHPUnit rows of the working copy; the `db-tests.yml` row removed again, because the merged `1869a6ad1` (#703) has added it to the new section "pull request on GitHub" | the same request; removed on request of 2027-01-01 "yes, remove the duplicate row" |
| `cfg/word/word_list.php`, `web/word/word_list.php`, `web/value/value_list.php`, `unit_write/component_write_tests.php` (2), `unit_write/word_write_tests.php` | the `->usr` assignments inside `/* */` blocks: the user via the constructor of the backend object, or gone for a frontend object, which has no user; no change of the run, because PHP never runs them | the same request |

## Suspected bugs found while writing the tests

The main code is unchanged and no test pins these results; each needs a check by the developer before a fix.

Wrong data or rights:
- backend `user_list::set_hash` stores the list position, but `get()` and `id()` read it as the user id, so
  `system_object::admin_user()` and `system_user()` may return the wrong user (found by reading, not run)
- `sql_db::retry_delay` has `if ($this->reconnect_delay = 0)`, an assignment, so it always returns 0
- every entry of `sql_db::POSTGRES_RESERVED_NAMES` ends with a blank, so `name_sql_esc` never escapes e.g. `order`
- `sql_creator::select_by_id_not_owner` (used by `sandbox_multi::load_sql_median_user`) doubles the select and
  has no where
- backend `phrase_list::diff_by_ids` and `del` unset an entry of a copy, so nothing is removed
- `formula::fill_results_with_figures` loses each result after the first, because the clone has the same group id
- `ref_list::add_by_name_type_and_key` adds a double ref twice; `ref::get_key` joins the parts without separator
- `value_list::phr_lst` and `phr_lst_all` reload each value from the db, because `isset($val->phr_lst)` is false
- web `sandbox_list::names($limit)` returns one name too many and all names for 0
- `sql_message::all_message_text` doubles the text; `sql_message::merge` makes an ok message not ok
- web `phrase_list::mainly` and `triple_list::suggested` use a count as an id

Fatal errors or type errors:
- `phrase::name_linked()` does not exist, but `phrase_list::name_linked` and the debug log of
  `formula::result_can_calc` call it
- `value_list::filter_by_phrase_lst` reads the undefined `$val->phr_lst`
- `view_relation_list::is_same_link` calls the undefined `view_relation::get_pos()`
- on null: `triple::cloned_named` and `set_link_objects` without verb, `group::time`, `sandbox::share_type_code_id`,
  `ref::type()`, the `ui_base` name functions without object, `user_message::url()` and `sql_message::url()`
  before `set_url`, `ui_list::refs_of_phrase` without data object, `import::step_main_end` before the start,
  web `sys_log::trace`, `view_relation::set_parent_view_id`, `type_lists::set_*`; web `ref::has_phrase` (fixed
  by the merged `e4a5a39aa`)
- `arithmetic::list_number(FUNC_MEAN, [])` divides by zero; `api_type_list::set` with a non-stringable value;
  `value_types::selector_list` without `$mtr`; `sql_type_list::dsp_id` implodes enum cases

Wrong result or message:
- `term::set_id_from_obj` never makes a triple term; `phrase::set_id_from_obj` with a formula reports nothing
- `triple::set_names` loses the given name, because it compares `null == null`
- `user::key_field` of a user with only an email gives the name field
- `import::summary` reads `get_last_message()` and has single-quoted `$users` leftovers
- `change_log::set_field` without table reports only by `log_err`, not by the given message
- `formula::ref_exp_is_valid` and `user_exp_is_valid` never return the empty message; the too-short branch of
  `user_exp_is_valid` names the ref text
- `sandbox::fld_id` and `fld_name` default to `self::class`; `sandbox_multi::is_value_obj` is true for a group
- `phrase_list::assume_time` and `word_list::assume_time` return an empty phrase instead of null; `max_time`
  ignores the time type; `word_list::scaling_lst` created the dynamic property `word::$usr` (fixed, see the
  changes table)
- `Message::get_message_translated` returns all texts; `views::id_to_code_id` returns "0";
  `view_list::get_by_code_id` returns a new view instead of null; `TextIdObject::needs_backend_update` is always true

Found in the third wave, wrong data or behaviour:
- `sandbox_code_id::is_similar` and `triple::is_similar` compare `null == null`, so e.g. the words "mathematics" and
  "Pi" without code id are similar; a duplicate check that uses it finds false matches
- `sandbox_link::needs_db_update` calls `tob->id()` without a check, so `ref::needs_db_update` always fails
- backend `user_list::api_json_array` loops over a null list and passes the requesting user as `$msg`, so
  `data_object::api_array` warns or fails
- `share_type_name()` and `protection_type_name()` write the default id into the object, so `diff_msg` changes the
  objects it compares; `user::is_same` sets `created` of `$this`
- `sandbox::is_exclusion_set` and `sandbox_multi::is_exclusion_set` use `== null`, so an explicit include is not set
  and `fill()` does not copy it
- `job::set_working` and `set_done` refuse silently but set the start or end time
- web `phrase::parents` and `children` with a given phrase list return the swapped direction (also empty in the
  `word.html` snapshot)
- `figure::row_mapper` maps a result figure through the dummy of `db_object_key` and returns true for a null row;
  `result::row_mapper_multi(null)` returns true
- `db_object_seq_id_user::fill` and `db_object_multi_user::fill` never fill the user; `component::fill` never takes
  the formula, because both check null where the getter returns an int or an object
- `sandbox_value::cloned` drops the group; `phr_ids::trp_ids` returns the negative phrase id; `phr_ids::trm_ids`
  copies the phrase ids
- `type_object::no_non_id_diff` finds a difference for two equal types other than verb
- `view_sys_list::default_id` looks up the view name as code id; backend `view_style_list::default_id` gives
  `COL_SM_8`, `view_styles::DEFAULT` is `COL_SM_4` and the frontend gives null
- `sandbox_link_list::add_link_by_key` adds no double entry but returns true without message; `change_log_list::add`
  returns true without adding; `sql_field_list::pos` gives 0 for a missing field; `fig_ids::set_by_txt('')` gives
  `['']`; `element_list::get_by_link_id` returns the searched element
- web `sys_log::status_name` returns the quoted id; web `word::set_type` and `triple::set_type` with an unknown code
  id set -1 and report nothing; web `user_log_sum_list::set_from_json_array` drops an entry silently;
  `component_link::row_mapper_sandbox` without view only logs; `verb::common_mapper` maps after an error

Found in the third wave, fatal or type errors:
- `sys_log::row_mapper` with a null trace; `element::row_mapper_sandbox` without ref id; `element::set_type`
  without object; `element::include()` and `exclude()` on a verb or without object
- `db_cache::set_type` assigns the type object to an int; `ref::get_predicate_code_id` and
  `sql_field_list::type` return null for a non-null return type; `type_list::has(null)`; `new figure(null)`
- `view_relation_list::view_ids` calls the undefined `view_relation::get_view()`; `sandbox_list_named::diff_msg`
  and `data_object::diff_msg` with an entry only in the other list
- `is_same` and `is_similar` of the link classes and `view` with null, although the parameter allows null
- web: `combine_named::name_or_null` and `phrase::main_word` of a triple call undefined methods;
  `word_list::max_val_time`, `value_list::filter` without object, `sandbox_list_named::fill_by_id` with a known id;
  the getters of `term` after `set_term_obj(null)`; `component_link::set_view_id(null)`, `set_component_id(null)`,
  `term_view::set_view_id(null)`, `set_term_id(null)`

Found in the third wave, messages and warnings:
- `library::msg_var_replace` and `library::get_datetime` pass null to `str_replace` and `new DateTime()`
- `id_used_msg` of `type_object` and `sandbox` names the class twice; the `word::diff_msg` impact message keeps
  `$VarObjName$`; `CONFLICT_DB_ID` names the same id twice; `value_base::diff_msg` repeats the value difference
- `new value_time_series()` writes two "set_value is not overwritten" warnings; `sandbox_typed::type_code_id`
  returns the log link; `db_object_no_id::id_field` and `sql_creator::id_field` give a field name of no table

Found in the fourth wave, wrong data or behaviour:
- `group::load_sql_obj_vars`: the empty check of `load_sql_name_ext` looks inverted, so id 0 with phrases gives the
  query name "ERROR: phr_ids are empty ..."; with an id it builds `group_by_id`, the name of another query
- `sql_db::has_key` is true for an unknown db type; `sql_db::resource_file` returns its error text as the sql, which
  `get_prepared` executes; `sql_db::postgres_format` escapes with the global `$db_con` link
- postgres user geo field of `sql_creator`: `point_eq(u.geo, NULL)` is never true, so a user without own point gets
  NULL (MySQL uses `IS NULL`); `sql_creator::fields` checks `is_array($this->id_field)` in the dummy branch
- `group_list::get_by_val_with_one_phr_each`, `get_by_val_special`, `get_by_res_with_one_phr_each` and
  `get_by_res_special` read the missing `$frm_linked->ids` and return 0; `result_list::frm_upd_lst_usr` loops over an
  undeclared property, so its job list is empty; `sandbox_multi::usr_cfg_cleanup` always returns ''
- `ref_list::add_by_name_type_and_key` compares the key with the indices of `key_list()`, so a ref is added twice;
  `ref::get_key` joins the parts without separator, so two refs can share a key
- `formula_list::calc_blocks` uses `def::FALLBACK_PERCENT_STEP` (1) as fallback delay in ms, the config has 1000
- `word_list::wlsort` sorts case-sensitive; `word_list::time_useful` keeps the words that are no time words;
  `word_list::scaling_lst` writes the undeclared `word::$usr`, the one deprecation of the PHPUnit run
- `sandbox_list_named::import_obj` ignores the json and returns ok (inherited by four lists);
  `component_list::get_ready` drops every component after the first one that is not ready, because of the shared
  `$msg`; `value_base::import_mapper` reports an invalid number twice
- `sandbox_link_named::get_term_by_name` loads the term twice; `verb_list::calc_usage` writes a hand built UPDATE
- `sandbox_multi::is_value_obj` is true for a group; `sandbox_link::get_key` and `component_link::get_key` give all
  links without from or to the same key
- web `frontend::set_view_cache` never sets the views, because `msk_lst` is never null; `sys_log_list::get_html` has
  7 header columns and 8 cells per row (also in the snapshot `web/system/sys_log_list.html`)
- web `system_form`: `button_del` and `button_import` lack the `POST_SUBMIT` name; `form_parent_view` and
  `form_child_view` preselect the own view; `form_value(s)` and `form_result(s)` always show "not overwritten";
  `form_value_type` always preselects NUMBER; `form_term(s)` use the id 1 and offer only phrases
- web `sandbox::share_type_selector` and `protection_type_selector` never show for the owner, because `===`
  compares two user objects; `view_list::get_by_code_id` returns an empty view instead of null
- web `list_named::name_tip` ignores the limit; `group::name_tip` and `name_link_list` cache the html of a call with
  exclusions; `phrase_list::mainly` uses the use count as phrase id; `phrase_list::headline` upper-cases the `<` of
  the link; `phrase_list::btn_add_value` drops the title and the phrases; `db_object::plural_name` gives "Zurich
  (city)s"
- web `triple::display_linked` links `view.php?link=`; `value::value_link` and `with_unit_and_info` link `m=value`,
  which no view has; `term::dsp_unlink` puts the url into the explain parameter; `job` has no `get_description`, so
  its links are empty with the title "ERROR: description not overwritten"
- web `ListBase::file_selector`, `db_object::file_selector`, `button::yes_no`, `ui_list::link_list_word` and
  `ui_base::table` ignore a parameter
- `phrase_list::load_sql_by_phr_lst` filters on `from_phrase_id` and `verb_id` of the phrase view, which has neither
  (its unit test is commented out); `view_sys_list::load_dummy` gives the word view the id 2, `views::WORD_ID` is 3;
  `user_list::load_dummy` creates the system users without id, so `get()` by code id fails
- `value_time::delta` compares two DateTime objects with `!==`, so an equal time counts as a change;
  `element::db_ready` returns false without the message that its docblock promises

Found in the fourth wave, fatal or type errors:
- `sql_db::connected` is true for a failed MySQL link and `close` then gives a TypeError; `sql_db::par_value` without
  parameters and `where_par` with fewer values than fields
- `value_list::filter_by_phrase_lst` with entries; `phrase_list::keep_only_specific` calls `phrase::is()` without
  `$msg`; `phrase_list::name_linked`, `result::name_linked` and `combine_object::isset` call undefined methods;
  `phrase_list::parents` with the default verb null
- `word::not_changed` passes `sql_db` to `not_changed_sql(sql_creator)`; `object_mapper::get_term` for a json without
  class or name; `group::time` returns a word for `: phrase`; `ref::to_name` and `share_type_code_id` of `sandbox` and
  `sandbox_multi` return null for `: string`; `new sandbox_multi($usr)` calls `grp()` before the user is set
- web: `formula_link_list::name_tip` calls the missing `formula_link::name_tip()`; `html_base::line_diagram` without
  lines; `button::add_value_fast` calls the missing `phrase_list::time_lst`; `ui_list::result_changes` calls
  `display()` without `$msg`; `ListBase::list` passes the list where `sandbox_value::name_link` expects the message
- web: `phrase::display_linked` and `name_linked` without description; `phrase::btn_add` of a triple;
  `triple::phrase_type_selector` without phrase types; `word::dsp_type_selector` without type;
  `sandbox_value::value_linked` with null; `sys_log::owner` without owner

Found in the fourth wave, messages and warnings:
- the texts of `msg_id::MANDATORY_*_INVALID` end with a `"` without an opening one (`messages.php:1246-1273`)
- the id 0 guard of `not_changed` in source, triple, value_base, word and formula_map is a bare `log_err` that names
  the wrong object; `formula_link::not_changed` has none
- `sandbox::fill_api_obj` writes `share` and `protection`, which the frontend objects do not declare;
  `db_object_*_user::dsp_id_user` checks `$debug > DEBUG_SHOW_USER`, one off against its docblock
- `sandbox_value::dsp` shows a value without number as "null" and `dsp_db` shows "(db id 0)" without group;
  `import::display_progress` prints the expected time unrounded
- web `view::log_err`, `view_base::log_err` and `type_lists::log_err` echo the raw text into the page;
  `view_base::log_debug` drops every message

Found in the fifth wave:
- `sql_db::set_join_usr_num_fields`: an empty join field does not match the existing join, so without user fields of
  the main table the `ul2.*` fields are selected without the join; `api::class_to_url` lacks the `ref` to `reference`
  exception of `library::class_to_api_route` and has no caller
- web `button::add_value` and `del_value` overwrite the title that names the phrases; `del_value` reads the missing
  `$phr_lst->ids`; `value_list.php:4357` passes an id array to `btn_add_value`, which calls `get_class()` on it
- web `view::name_linked` builds the url without the view var `m`; `type_lists::get_html` calls `view_exe::show`
  without `$cfg` and always returns ''; `view::dsp_navbar` without `$cfg` and with an id gives a TypeError;
  `view::dsp_navbar_simple` renders an empty user link; `db_object::btn_del` never turns grey for a blocked user
- web `ui_list::values_most_relevant` and `values_by_triple` without data object give a TypeError;
  `sandbox_value::value_edit_link` renders a result without value as an empty link; `sandbox_value::val_formatted`
  calls `dec_point()` on null without config for a number from 1000; `config_tree::hit_list` drops the shown scope
  with the filter

Lessons learned:
