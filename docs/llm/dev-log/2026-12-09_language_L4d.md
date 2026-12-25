# language L4d: sql statements, lists and the generated triple name in a language (2026-12-09)

Agent L4d of wave 4 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

The open points of waves 2 and 3 for the sql statements and the lists:

1. `word::view_sql` counts the `user_words` of every language: add the default language to the count join of
   `sql_db::set_join_usr_count_fields` like `sql_db::set_user_join`, with a unit test
2. the `_lan` statements repeat `?` for user and language in mysql: make them bindable like `TEXT_USR`
3. `word_list_by_names_lan` selects `WHERE s.word_name IN (...)`: search the translated names first (`lu`, `lo`,
   `u`, `s`) like `word_by_name_lan`
4. one translated flag per row: keep `<name field>_translated` (read by `sandbox::log_missing_translation`), drop
   the others after checking every reader
5. `language_id` in `changes_norm` and `changes_big` only if a translatable object logs there, else write why not
6. one `save_translations` of `sandbox_list_named` instead of the loops of `word_list`, `triple_list`, `view_list`
7. the generated name of a triple in a language is not stored: smallest correct solution or a proposal
8. `language::FLD_ID_USR_COM`: one comment for the `language_id` column of every user table
9. translations of groups: proposal only
10. `triple::generate_name(int $lan_id = ..., ?user_message $msg = null)` breaks coding.md: required message

Not in this wave: `sandbox_multi::load_sql_of_users_that_changed` selects `excluded`; `test_verbs::verb_part()`.

Decisions taken before the first edit:

- 1: `set_join_usr_count_fields` remembers if the joined class has the language key (`language_id` in its
  `FLD_LST_MUST_BUT_USER_CAN_CHANGE`); `set_from` adds `AND l.language_id = 1` to the count join, reset in `reset()`
- 2: in mysql each `?` is one parameter in the order of the sql text; the language joins add the user before the
  language of `lu` and the language again for `lo`; `add_where` of `TEXT_USR` and `TEXT_USR_LIST` adds the text a
  second time and for a statement in a language a third and fourth time (the where reads `lu`, `lo`, `u` and `s`);
  `INT_USR` is not repeated, because the value list unions read the parameter positions
- 3: `TEXT_USR_LIST` for the names of a list only if the statement reads a language (new getter of `sql_creator`),
  the default language keeps `TEXT_LIST`, because the import compares the standard name and some lists have no
  user table
- 4: `set_field_usr_text_lan` adds the flag only for the name field (`<class>_name`); `name_given_translated`
  of the triple is dropped (no reader: `triple::row_mapper_sandbox` reads `triple_name_translated` via
  `log_missing_translation`)
- 5: no column: only `sandbox_multi` (groups, values, results) logs to `changes_norm` and `changes_big` and these
  objects have no translation yet (task 9)
- 6: `sandbox_list_named::save_translations(user_message $msg): bool` calls `sandbox::save_translations` per object
- 7: the search by name resolves a generated name at search time: split the name at the translated verb name,
  find from and to in the language, load the triple by link and check that its name in the language is the name
- 8: `language::FLD_ID_USR_COM` in the 11 field lists and as `COMMENT` in both setup sql files
- 10: `generate_name(): string` stays for the default language; new `generate_name_in_language(int $lan_id,
  user_message $msg): string` with the required message

### Follow-up request of 2026-12-09

The coordinator decided the name fallback of a load in a language:

1. a load by name in a language (`*_by_name_lan` of word, triple, view and every other `_lan` by-name statement of
   the sql creator) first matches the name shown in the language (`lu`, `lo`, `u`, `s` as today); only if no object
   has that name in the language it matches the name of the default language (`u`, then `s`); if A has the German
   name and B the same English name, A wins in the statement itself (an order by the match kind before the limit),
   never by the row order; the same per name for `*_list_by_names_lan`; the generated name search of the triples
   stays the last step; tests: an English name found on a German load, a German name found, the conflict gives A,
   a name that is neither gives nothing
   - why: `ui_list::start_page_phrase` with `triples::GLOBAL_PROBLEM` and the column tiers of
     `web/phrase/phrase_list` must work on a German page, and a German user may type an English name
2. `phrase_list.php` and `term_list.php`: only the call of `triple_list::translate_triples` after the word
   translation
3. side effect: `sandbox::translated_name_is_free` uses `load_by_name_in_language`, so with the fallback a German
   name equal to the English name of another object is refused; list each German name of
   `src/main/resources/messages/solution_prio.json` that equals the English name of another word or triple (the
   json is not changed)

Decisions taken before the first edit of the follow-up (the second point changed while writing the tests):

- the where of `TEXT_USR` / `TEXT_USR_LIST` in a language has two kinds of match: the translation (`lu`, if the user
  has none `lo`) and the default name (`u`, then `s`, the where of the default language); the default name of the
  row is `COALESCE(u.<name>, s.<name>)`
- not an order by the match kind, but for the single load and the list the same condition in the where: a default
  name match only if no object of the class has a translation with that name (`AND NOT EXISTS (SELECT ... FROM
  <table> ns LEFT JOIN <user table> nlu ... LEFT JOIN <user table> nlo ... WHERE <translation of ns> =
  COALESCE(u.<name>, s.<name>))`); so the statement returns only the translated match if one exists, without a
  row order or a limit, and the list decides per name; an object without translation matches by its default
  name, so in the conflict B (with or without its own German name) loses against the German name of A; the
  sub-select reuses the user and language placeholders in postgres, mysql gets user, language, language after
  the four texts
- `term_list::translate` reads the triples already in the language (`translate_by_list` of L4e with
  `triple_list::load_by_ids`), so a call of `translate_triples` there would read them twice: only `phrase_list`

### Follow-up 2 of 2026-12-09

Three open points of the reports of L4a and L4b:

1. `word::export_json` exports its refs with `$do_load` like `triple::export_json`, because a ref is translatable
   since L4a and the unit test "export includes the references" must not read the database
2. an import saves sources and components block-wise without their translations: every list save of a translatable
   class saves its translations exactly once; decide between one call in `sandbox_list_named::save_block_wise` and
   one per list; test: the import of a source and a component with a German translation stores it
3. `source_list::load_by_ids` reads the language of the request like `word_list` and `formula_list`, so that
   `phrase_data::in_language` (L4b) can read the sources by one statement; name the TODO line

Decisions of follow-up 2 (logged after its edits, because it arrived while the first follow-up was open):

- 2: one call at the end of `save_block_wise` (word, source, view and every later block-wise list), because its
  sql calls write no translation; the calls of `word_list::save` and `view_list::save` are removed, so no list
  saves twice; the lists that save level by level with own sql calls (triple, formula, component) call it at the
  end of their save like triple and formula already do; the lists that save per object (ref, view relation,
  component link, phrase, formula links, term links) save the translations once in `sandbox::save`
- 3: `source_list::load_sql` calls `add_language` before the user fields, `load_by_ids` sets the language of the
  message; `load_like` and `load_by_names` stay in the default language

### Follow-up 3 of 2026-12-11

The test run of 2026-12-11 reports "timeout: a name that is no term in German nor in English typed in German is
reported as missing, took 37.5191 of max 0.03 sec, section db_read: 37.514 sec" (`formula_write_tests`): is there an
easy fix to increase the speed? The `NOT EXISTS` of follow-up 1 runs for nearly every row of the table: the default
name condition `(u.<name> = $3 OR (s.<name> = $3 AND u.<name> IS NULL))` is NULL and not FALSE for a row without a
user row, and an `AND` skips its second part only after a FALSE, so the sub-select, which reads the whole table again,
runs once per row, and for a missing name it never stops early; a missing name reaches the triples, the biggest
table. Decision of the developer: make the change. `where_language` adds `IS TRUE` to the default name condition,
which selects the same rows, but is FALSE instead of NULL, so the sub-select runs only for a row with the default
name; the assert of the test waits `TIMEOUT_LIMIT_DB` like the other asserts of the block. Not measured: the time of
the next run shows the effect, or an `EXPLAIN ANALYZE` of `triple_by_name_lan` with the name of the test.

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `sql_creator.php`, `sql_db.php`, `language.php`, the field lists of the user tables, both `zukunft_structure.sql` | the count join reads every language, a mysql `_lan` statement has more `?` than parameters, the names of a list are searched in the default language only, two translated flags per triple row, the language column has no comment | the count join reads the default language, each `?` has its parameter, the list searches the translated names first, one flag per row, one comment for the column | tasks 1, 2, 3, 4, 8 |
| `sandbox_list_named.php`, `word_list.php`, `triple_list.php`, `view_list.php`, `triple.php`, `verb_list.php` | three copies of the translation save loop, the generated name in a language is not found by name, `generate_name` with an optional message | one save loop, the search by name resolves the generated name in the language, a required message | tasks 6, 7, 10 |
| this log, the final report | — | the decisions for `changes_norm` / `changes_big` and the proposal for the group translations | tasks 5, 9 |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/word/word_view_most_used(_mysql).sql` | `ON s.word_id = l.word_id` | `... AND l.language_id = 1` | generated: task 1 |
| the mysql fixtures of every `_lan` read and of the `TEXT_USR` reads | — | unchanged sql text | the parameter list is not part of the fixture |
| `src/test/resources/db/*/*_lan(_mysql).sql` of word, triple, view, the lists and the `_lan` statements of the other wave 4 agents (e.g. formula) | a `_translated` field per text field | only `<name field>_translated` | generated: task 4 |
| `src/test/resources/db/word/word_list_by_names_lan(_mysql).sql`, `triple_list_by_names_lan`, `view_list_by_names_lan` | `WHERE s.<name> IN (...)` | `WHERE (lu.<name> IN (...) OR ...)` | generated: task 3 |
| `src/test/resources/db/*/*_create*.sql` of the 13 user tables with `language_id` | `language_id ... DEFAULT 1` without comment or with the name comment | `COMMENT ...` of `FLD_ID_USR_COM` | generated: task 8 |

## Unexpected changes

The changes of the follow-ups, which were not part of the expected changes; the results of the tests are filled
after the developer has run them.

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `sql_creator.php` | `where_language` matched the shown name only (`lu`, `lo`, `u`, `s`) | the translation (`lu`, `lo`) or the default name (`u`, `s`) if no object has a translation with it (`NOT EXISTS`, aliases `ns`, `nlu`, `nlo`); `language_join_sql` shared with `language_joins`; mysql repeats user, language, language | follow-up 1: a German user may type an English name, the translation wins |
| `src/test/resources/db/*/*_by_name_lan(_mysql).sql`, `*_list_by_names_lan(_mysql).sql`, `ref_by_ex_key_lan(_mysql).sql` | the shown name chain | `((lu... OR (lu... IS NULL AND lo...)) OR ((u... OR (s... AND u... IS NULL)) AND NOT EXISTS (...)))` | generated: follow-up 1 |
| `phrase_list.php` | the words of a phrase list in the language only | also the triples (`translate_triples`) | follow-up 1 |
| `word.php` | `$ref->export_json($msg, [])` | `$ref->export_json($msg, [], $do_load)` | follow-up 2.1 |
| `sandbox_list_named.php`, `word_list.php`, `view_list.php`, `component_list.php`, `source_list.php` | the translations saved by `word_list::save` and `view_list::save`, not by the sources and components | once at the end of `save_block_wise` and of `component_list::save` | follow-up 2.2 |
| `source_list.php` | `source_list_by_ids` in the default language only | `source_list_by_ids_lan` for a request in a language | follow-up 2.3 |
| `src/test/resources/import/unit_tests/translations.json` (input) | no component | a component with the German name and description | follow-up 2.2 test |
| `sql.php`, `sql_creator.php` (`where_language`) | `(... OR ((u... OR (s... AND u... IS NULL)) AND NOT EXISTS (...)))` | `(... OR ((u... OR (s... AND u... IS NULL)) IS TRUE AND NOT EXISTS (...)))`, the const `sql::IS_TRUE` | follow-up 3: the sub-select ran once per row |
| `unit/triple_tests.php` | — | the statement in a language checks the default name with `IS TRUE` before the sub-select, the default language has no sub-select | follow-up 3 test |
| `unit_write/formula_write_tests.php` | the assert of the missing name with the default time limit | `TIMEOUT_LIMIT_DB` | follow-up 3 |
| the 14 `*_by_name_lan(_mysql).sql` and `word_list_by_names_lan(_mysql).sql` of word, triple, formula, view, component and source | `(...) AND NOT EXISTS` | `(...) IS TRUE AND NOT EXISTS` | generated by the next run: follow-up 3 |

## Done

- 1: `sql_db::set_join_usr_count_fields` remembers `has_language_key` of the joined class (`$join_usr_count_lan`,
  reset in `reset()`), `set_from` adds `AND l.language_id = 1` to the count join; `word_view_most_used` counts the
  rows of the default language only; tests in `word_tests` (word: with, component link: without)
- 2: mysql gets one parameter per `?` in the order of the sql text: `language_joins` adds the user before the
  language of `lu` and the language again for `lo`; `add_where_par_mysql_repeat` repeats a `TEXT_USR` /
  `TEXT_USR_LIST` value once (user and standard row) or three times in a language (`lu`, `lo`, `u`, `s`);
  `INT_USR` is not repeated (value list unions); postgres is unchanged; the db-free probe shows the same number of
  `?` and parameters for all word, triple and view statements by id, name, link and the lists; tests in `sql_tests`
  ("mysql parameters"); this also fixes `word_by_name`, `triple_by_name`, `view_by_name`, `phrase` and `ref_list`
  in mysql, which had one `?` more than parameters
- 3: `sql_creator::reads_language()`; `sandbox_list_named::load_sql_by_names` uses `TEXT_USR_LIST` if the statement
  reads a language, so `word_list_by_names_lan` searches `lu`, `lo`, `u` and `s`; the default language keeps
  `TEXT_LIST` (the import compares the standard names via `save_block_wise` -> `load_by_names`); tests in
  `word_list_tests` and `sql_tests` ("reads the language")
- 4: `set_field_usr_text_lan` adds `<field>_translated` only for `name_field()` of the class; readers checked:
  only `sandbox::log_missing_translation` (via `sandbox_named` and `triple::row_mapper_sandbox`, always the name
  field), `triple::set_name_in_language` and `triple_list::load` (both `triple_name_translated`); tests in
  `triple_tests` (line 118 now `triple_name`, negative for `name_given`) and `sql_tests` ("translated flag")
- 5: no `language_id` in `changes_norm` / `changes_big`: only `sandbox_multi` (groups and the value fields) logs
  there and these objects have no translation yet; the column is part of the group proposal (task 9)
- 6: `sandbox_list_named::save_translations(user_message $msg): bool` with one message per object; removed the
  copies of `word_list` and `triple_list`, `view_list::save` and `formula_list::save_with_cache` (coordinator
  note) call it after their loop; test in `word_list_write_tests` (saved, a refused second name, cleanup)
- 7: smallest correct solution without storing: `triple::load_by_name` in a language falls back to
  `load_by_name_generated_in_language`: `generated_name_parts` splits the name at " (" (verb "is") and at the name
  of every verb in the language (`verb_list::names_in_language`, without log), the from and the to are found by
  name in the language (word, else triple recursively, the names get shorter), the triple is loaded by link and
  kept only if its name in the language is the searched name; `triple_list::translate_triples` sets the names of the
  from and to triples in `set_names_in_language` like `word_list::translate_words`; tests in `triple_tests`,
  `verb_tests` and `triple_write_tests` (found by the generated German name, not in the default language, not after
  an own translation, a nested triple in a list in German and in the default language)
- 8: `language::FLD_ID_USR_COM` in the field lists of word, triple, view, formula, source, component, group, ref,
  view relation, formula link and term view (word, triple and view had the comment of the name) and in both setup
  sql files (13 user tables); the probe shows that the created sql of each class is part of the setup sql;
  tests in `sql_tests` ("comment of the language column")
- 9: proposal in the final report: the group name is imported (`group::import_mapper`, `value_base::import_mapper`
  `name`), edited (`value_base::api_mapper` `name`) and exported (`name_given`), but `group` is `sandbox_multi`
  without the translation functions of `sandbox`
- 10: `generate_name(): string` for the default language without message, new
  `generate_name_in_language(int $lan_id, user_message $msg): string`, both via `generate_name_without_verb` (is
  verb, missing from or to) and `generate_name_with_verb`, so the verb is only read when needed;
  `verb_name_in_language` has a required message; callers in `triple.php`, `triple_list.php`, `triple_tests`
- follow-up 1: `sql_creator::where_language` = translation of the user or the standard translation, or the default
  name of the user or the standard row `AND NOT EXISTS` an object with a translation of that name
  (`where_translation`, `where_no_translation_of_default_name`, `language_join_sql`, `$lan_par_name`); for every
  `TEXT_USR` / `TEXT_USR_LIST` where in a language, so word, triple, view, source, formula, component by name, the
  lists by names and `ref_by_ex_key_lan` (an external key has no translation, so it matches as before); the
  generated triple name stays the last step of `triple::load_by_name`; the db-free probe shows one mysql parameter
  per `?` for all statements; `phrase_list::load_by_ids` calls `translate_triples` after `translate_words`;
  `term_list` unchanged (see the decisions); tests: `sql_tests` ("mysql parameters", "default name in a
  language"), `word_list_tests`, `word_list_write_tests` (German name, English name on a German load, the
  conflict for one word and per name in a list, a name that is neither, the other word in the default language),
  `triple_write_tests` (the English name on a German load, a phrase list in German and in the default language)
- follow-up 1, side effect of `sandbox::translated_name_is_free`: one German name of `solution_prio.json` is the
  default name of another word: the word "tonne" (line 914) with the German name "Tonne" (line 917) and the word
  "Tonne" of `base_data/abb-2013-xbrl_fileset-20131231.json` (line 1087); the ABB file is imported as the last step
  of the setup (`import_file::import_xbrl_data`), so the German name is saved before and wins in German, but the
  ABB word "Tonne" is then not found by its name on a German load, and the German name would be refused if the ABB
  file were imported first; only by case: the word "htp" (German name "htp", its own name) and the word "HTP" of
  four files, which matters only in mysql, whose default collation ignores the case; no other German name of a
  word, triple, formula, source, component or view (probe over all json files of `src/main/resources`)
- follow-up 2.1: `word::export_json` exports the refs with `$do_load`
- follow-up 2.2: `sandbox_list_named::save_block_wise` saves the translations at the end (word, source, view),
  `word_list::save` and `view_list::save` without own call, `component_list::save` with a call at the end like
  `triple_list::save_with_cache` and `formula_list::save_with_cache`; checked: ref, view relation, component link,
  phrase list and the formula and term links save per object, so once in `sandbox::save`; test: a component in
  `translations.json` and its export in `export_write_tests` (the source assertion of L4a was there already)
- follow-up 2.3: `source_list::load_sql` adds the language, `load_by_ids` sets the language of the message; test in
  `sql_tests` ("reads the language": the source list in a language; negative now a component link, because the
  source by id reads the language since L4a); the TODO is `phrase_data.php` line 1373 (`in_language`, the loop of
  `$lan_src->load_by_id` at line 1418)

## Open

- the mysql order of the user parameter of the phrase joins (`ul`, `ul2`), which `from()` adds after the where
  parameters (e.g. `triple_list_by_ids`, default and `_lan`): same count, wrong order; not changed, because the
  where conditions read their parameter by position
- the mysql executors of `sql_db` (`exe_mysql`) bind only one or two parameters and a list is given as `{1,2}`
- `word::view_sql` binds the user id to `WHERE s.word_id = $1` (existing, not changed)
- `sandbox_list_named::load_by_names` does not set the language of the message, so no production code reads
  `*_list_by_names_lan` yet
- the translations of groups (task 9 proposal)
- `sql_tests` line 373 ("a source in a language reads as before", wave 2) fails since L4a, because a source by id
  reads the language now; not changed (not a line of this agent), e.g. a component link instead of the source
- `source_list::load_sql` sets no user, so `set_class` takes the session user (`db_con->usr_req`) instead of the
  user of the list like `word_list::load_sql` does (`$sc->set_usr($this->get_user()->id)`); not changed
- an object excluded by the user still hides the default name of another object in the `NOT EXISTS` check, like it
  is still selected by its name

## Changed files

- `src/main/php/cfg/db/sql_creator.php`, `src/main/php/cfg/db/sql_db.php`
- `src/main/php/cfg/sandbox/sandbox_list_named.php`, `src/main/php/cfg/word/word_list.php`,
  `src/main/php/cfg/word/triple_list.php`, `src/main/php/cfg/view/view_list.php`,
  `src/main/php/cfg/formula/formula_list.php` (only the translation loop of `save_with_cache`)
- `src/main/php/cfg/word/triple.php`, `src/main/php/cfg/verb/verb_list.php`
- `src/main/php/cfg/language/language.php` and the language line of `word_db.php`, `triple_db.php`, `view_db.php`,
  `formula_db.php`, `source_db.php`, `component_db.php`, `group_db.php`, `ref_db.php`, `view_relation_db.php`,
  `formula_link.php`, `term_view.php`
- `src/main/resources/db/setup/postgres/zukunft_structure.sql`, `src/main/resources/db/setup/mysql/zukunft_structure.sql`
- tests: `unit/sql_tests.php` (appended block), `unit/word_tests.php`, `unit/word_list_tests.php`,
  `unit/triple_tests.php`, `unit/verb_tests.php`, `unit_write/word_list_write_tests.php`,
  `unit_write/triple_write_tests.php`
- follow-ups: `src/main/php/cfg/phrase/phrase_list.php` (one line), `src/main/php/cfg/word/word.php` (the ref
  export), `src/main/php/cfg/component/component_list.php` (the end of `save`), `src/main/php/cfg/ref/source_list.php`
  (`load_sql`, `load_by_ids`, a comment in `save`), `sandbox_list_named.php` (`save_block_wise`), `word_list.php`
  and `view_list.php` (`save`), `sql_creator.php`; tests `unit_write/export_write_tests.php` (the component of the
  translation round trip) and the input file `src/test/resources/import/unit_tests/translations.json`
