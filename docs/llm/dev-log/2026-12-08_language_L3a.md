# language L3a: the export with the translations (2026-12-08)

Agent L3a of wave 3 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task "language 5": `sandbox_named::export_json` writes `translations` (`json_fields::TRANSLATIONS`) in the import
  format, an object keyed by the `code_id` of the language with the text fields, for each language that has a row
  the exporting user sees (the own row, else the standard, which is the row of the owner); a word adds the plural;
  an object without translation writes no `translations` key, so every existing export baseline stays the same
- the translation rows come from `load_translation_rows($msg)` (L3b moves it to `sandbox` in this wave: called by
  its name, never moved or changed); with `$do_load = false` the export uses `$this->trl_lst` as it is in memory
- the building of the json array in `translation_list` and `translation`, so that the export of triple and view in
  wave 4 reuses it; the format is exactly what `translation_list::import_mapper` reads
- the wave 1 point: `api/json/index.php` creates the export message without the language; decide whether the export
  runs in the default language or in the language of the request
- `openapi/zukunft_com_api.yaml` (`src/main/resources/openapi/`): the `translations` object and the language
  parameter of the api; `docs/llm/json_structure.md`: what the export writes
- tests first: unit (`unit/language_tests.php`, subheader "export") and write (`unit_write/export_write_tests.php`)
  with a new hand written input file

Checked and decided before the first edit:

- the export runs in the **default language**, not in the language of the request: since wave 2 every load in
  another language returns the translated names (`sandbox_named::load_by_id`, `load_by_name`,
  `phrase_list::load_by_ids` with `word_list::translate_words`), so an export in the language of the request would
  write the German names as the main `name` and the English ones nowhere, while every import runs in the default
  language (`import::import_message`); an import of such an export would create or rename the objects with German
  names. So `api/json/index.php` sets `lan_id` of the export message explicitly to the default language with a
  comment why; the other languages are in `translations`
- the plural of a word: `sandbox_named::export_json` builds the entries with `$this->translation_fields()`, the
  same field list that the import mapper uses, which `word::translation_fields` extends by the plural; so
  `word::export_json` needs no change, and the export can never write a field that the import of the same class
  refuses (`IMPORT_TRANSLATION_FIELD_NOT_ALLOWED`)
- the source of the translations: with `$do_load` and a saved object of a class whose user table has the language
  in its key (`sql_creator::has_language_key`), the rows of the database, because the database has every language
  and the list in memory e.g. after an import only the languages of the file; else the list in memory (a unit test,
  an object without id, a class without language key yet); the classes without the language key (formula, source,
  component until L3c) would else get a statement on a column that does not exist
- which row a user sees, per language: the own row of the user, else the row of the owner (the standard), never the
  row of a third user (`translation_list::add_seen_by_user`); this is per row, like the save
  (`save_translation` compares and writes whole translations), while the load in a language falls back per field
  (`lu`, `lo`, `u`, `s`); for an own row with only a name, the export writes only the name, which is what the
  import of that user has written
- a field is written if the translation sets it (not null), also an empty text, because the import mapper sets a
  field exactly if the json gives it as a string; so import and export are the identity on a valid entry, and an
  empty entry (`"de": {}`, the removal of the translation of the user) survives a round trip in memory; from the
  database an empty row cannot come
- the languages are sorted by their id, so that the export of the same rows is always the same
- the position of `translations` in the json object: at the end of the fields of `sandbox_named` (after name,
  description and usage), so before the fields of the child classes e.g. the type and the plural of a word; the
  import reads the keys by name and the json compare of the tests ignores the order, so no move to the end
- no new msg_id: a field without object var in `translation::export_json` is a program error
  (`log_err_msg`, the field list comes from the code)
- no version raise, like the import of the translations in wave 2 (no production version yet)

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/sandbox/sandbox_named.php` (`export_json`, new `export_translation_list` after it), `src/main/php/cfg/language/translation.php` (new `export_json`, `text`), `translation_list.php` (new `export_json`, `add_seen_by_user`) | no translation in the export | `translations` in the import format with the rows that the user sees | language 5: the export |
| `api/json/index.php` | `new user_message($load_usr)` with the default language implicitly | `lan_id` of the export message set to the default language with the reason | wave 1 point for L3a |
| `src/main/resources/openapi/zukunft_com_api.yaml`, `docs/llm/json_structure.md` | — | the `translations` object, the `language` parameter, what the export writes | language 5: docs |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the export baselines of objects with translations, e.g. of the words of `solution_prio.json` | no `translations` | `translations` with `de` | generated by the developer's run; an object without translation is unchanged |
| `src/test/resources/api/phrase_data/...` (the phraseData api fixtures) | — | `translations` of the words that have a German row | `phrase_data::with_ids` calls `export_json($msg)` with `$do_load = true`, so the phrase data gets the translations of its words too (one more query per word); only if a word of a fixture has a translation |
| the use case html snapshots with embedded phrase data (`use_cases/portfolio_split_calculator_js.html`, `npp_ch_vote_editor.html`, `share_buy_sell_abb_js.html`, `table_editor_global_warming_solution.html`) | — | the phrase data json with `translations` | the same cause as the phraseData fixtures, unless the opt-out of `phrase_data` (see "Open") is done first |
| the time of an export | — | one more query per exported word and view (and per formula, source and component once L3c adds the language key), plus the load of the standard row if the owner is not known and the object has translation rows | the translations are read per object |
| `src/test/php/unit/word_list_tests.php:315` | — | — | the unit test exports the words 4, 6, 8 with `$do_load = true`, so it now reads their translation rows from the database (none, the result stays the same) |

## Unexpected changes

(filled after the developer has run the tests)

## Done

- `sandbox_named::export_json` writes `translations` with the fields of `translation_fields()` (a word adds the
  plural there), only if the list is not empty; the new private `export_translation_list` right after it takes the
  rows of the database (`load_translation_rows`, `owner_id_loaded`, both called by their name) with `$do_load`, an
  id and a user table with the language key, else `$this->trl_lst` as it is in memory
- `translation_list::add_seen_by_user` (per language the own row of the user, else the row of the owner, never the
  row of a third user) and `translation_list::export_json` (keyed by the `code_id`, sorted by the language id);
  `translation::export_json` with the private `text` (each field of the list that the translation sets)
- `word::export_json` unchanged: the plural comes with `word::translation_fields`
- `api/json/index.php`: the export message is set explicitly to the default language with the reason
- `src/main/resources/openapi/zukunft_com_api.yaml`: `translations` in the `Word` schema with the new schemas
  `Translations` and `Translation`, which the import and the export share (`Json` → `WordList` → `Word`); the query
  parameter `language` (`rest_ctrl::LANGUAGE`, the code id, not the page url var `q`) on `GET /json` (read but
  ignored by the export) and on `GET /word/{id}` and `GET /word/{name}`, where it selects the language of the texts
- `docs/llm/json_structure.md`: one bullet in "Translations" on what the export writes
- tests: `unit/language_tests.php` new `run_translation_export` (subheaders "unit translation export", "... seen by
  the user", "... round trip"): the word with plural in memory in the import format, the negative without
  translation (no key), the negative of a field the object cannot translate, the own row, the standard, the
  negative of the row of another user, the round trip of the new file; `unit_write/export_write_tests.php` new
  `assert_translations`: the file imported as usr1, exported and compared, usr2 adds an own translation and exports
  it, the negative that usr1 still exports the standard of the file, the cleanup through the logged delete
- the new hand written input file `src/test/resources/import/unit_tests/translations.json`
  (`test_files::IMPORT_TRANSLATIONS`): the reserved words `System Test Word` (name, description, plural and their
  German translation) and `System Test Word To` (without translation)
- no new msg_id, no new sql statement and no sql fixture (`word_by_translations` exists since wave 2)

## Open

- **needed in a file of another agent, `phrase_data`**: the phrase data of the calculator editor exports every
  object with `export_json($msg)` and `$do_load = true` (`phrase_data::with_ids`), so it now gets the
  `translations` of its words (and of its formulas and sources once L3c has the language key), with one more query
  per object; this changes the four phraseData api fixtures and the use case snapshots with embedded phrase data.
  Task 8 (L4b) wants the texts of the phrase data in the language of the request instead, so the recommendation is
  an opt-out: a new case `export_type::EXCL_TRANSLATIONS = 'excl_translations'` (`cfg/export/export_type.php`), its
  check `export_type_list::excl_translations()` (`cfg/export/export_type_list.php`), the call
  `$obj->export_json($msg, [export_type::EXCL_TRANSLATIONS])` in `phrase_data::with_ids`
  (`cfg/export/phrase_data.php:1243`) and in `sandbox_named::export_translation_list` the check of `$exp_typ`
  before the load (L3a or L4a); the other option is to keep them, because the phrase data is the import format
- **needed in files of others, `word::has_cfg`, `word_list::export_json`, `data_object::export_json`**: a word
  whose only setting is its translation (30 of the 183 translated words of `solution_prio.json`, e.g. `problem`,
  `ranking`, `human`, `person`, `low`, `high`) is not exported as a full entry: the database export
  (`word_list::export_json`, called by `export::get`) skips a word without `has_cfg()` and the data object export
  writes it into the name only `word-list`, so its translations are not exported; proposed: `data_object::export_json`
  and `word::has_cfg` also count a non empty `$this->trl_lst`, and `word_list::export_json` exports the word first
  and keeps it if `has_cfg()` or the export has `json_fields::TRANSLATIONS`, because in the database export the
  translations are only known after the load of `export_json`; the hand written test file gives both words a
  description, so the tests do not depend on this
- **for L3b**: `export_json` calls `load_translation_rows($msg)` and `owner_id_loaded($msg)`, which are private in
  `sandbox_named` today; after the move to `sandbox` both must be at least `protected`, and `trl_lst`,
  `translation_fields()`, `save_translations()` stay public (the tests use them)
- **in a test of another agent**: `unit/word_list_tests.php:315` calls `$wrd_lst->export_json($msg, [])` with the
  default `$do_load = true`, so this unit test now reads the translation rows of the words 4, 6 and 8 from the
  database (no rows, the result is the same); `export_json($msg, [], false)` keeps the unit test without db access
- for L4a (wave 4): the triple export reuses `translation_list::add_seen_by_user` and `export_json`; the ten lines
  of `export_translation_list` can then move up to `sandbox` like the other translation functions of L3b; the
  statements `view_by_translations` (and `formula_`, `source_`, `component_by_translations` once L3c has the
  language key) are used by the export but have no sql fixture yet, only `word_by_translations` has one
- for the developer to decide: the export takes the row the user sees per language as a whole (like the save),
  while a page in German falls back per field (`lu`, `lo`, `u`, `s`); an own row of a user with only the name
  exports only the name and not the description of the standard
- the position of `translations` in the export of a word is after `name`, `description` and `usage` and before the
  type, the plural, the view and the refs (the hand written import files put it last); the order has no effect on
  the import and the tests
- the export reads the translations per object (one query, plus the standard row if the owner is not loaded and the
  object has translation rows); a list load of the translations of all exported objects would be faster
- the csv export of the formula results (`ef=efc`) runs in the default language too, so the formula names in the
  url must be the English ones; a csv in the language of the request could come with task 9
- `pending.md` (not owned by L3a) still says for L3a "`api/json/index.php` copies `lan_id` into the export
  message"; the decision is the default language (see "Request")
- the `Word` schema of the openapi file has no `plural` (older gap, not changed)
- no version raise for the json format, like the import of the translations in wave 2

## Changed files

- `src/main/php/cfg/sandbox/sandbox_named.php` (`export_json` and the new `export_translation_list` after it)
- `src/main/php/cfg/language/translation.php` (appended: section "export", `export_json`, `text`)
- `src/main/php/cfg/language/translation_list.php` (appended: section "export", `add_seen_by_user`, `export_json`)
- `api/json/index.php`
- `src/main/resources/openapi/zukunft_com_api.yaml`
- `docs/llm/json_structure.md` (one bullet appended to "Translations")
- `src/test/php/unit/language_tests.php` (two includes and uses, one call in `run`, the appended
  `run_translation_export` and `translations_after_round_trip`)
- `src/test/php/unit_write/export_write_tests.php`
- `src/test/php/const/files.php` (`IMPORT_TRANSLATIONS`)
- `src/test/resources/import/unit_tests/translations.json` (new, hand written input)
- `docs/llm/dev-log/2026-12-08_language_L3a.md`

## Fixtures and baselines the developer's run writes or changes

- no sql fixture
- the phraseData api fixtures `api/phrase_data/phrase_data_portfolio_split.json`, `phrase_data_pv_install.json`,
  `phrase_data_pv_install_actual.json`, `phrase_data_table_editor_actual.json` (46, 13, 30 and 18 of their words
  have a German translation in `solution_prio.json`) and the use case snapshots with embedded phrase data, unless
  the opt-out of `phrase_data` is done first
- every export of an object with a translation row, e.g. an export of the start page words; the api export fixture
  `api/json/export_pi.json` / `.xml` has no translated word and stays the same
- the generated `docs/code_*` reports (new functions)

## Follow-up: the opt-out of the phrase data, the words with only a translation and the db-free unit test

### Request

The coordinator asked for three points of "Open", with the same strict rules (Edit tool only, no `/test/*`, no
generated file, no commit; in `sandbox_named.php` only `export_json` and `export_translation_list`):

1. the opt-out of the phrase data: `export_type::EXCL_TRANSLATIONS` and `export_type_list::excl_translations()`,
   passed by `phrase_data::with_ids`; `export_translation_list` takes `$exp_typ` and skips the load; reason: task
   "language 8" (L4b) gives the phrase data the names in the request language instead of a `translations` block, so
   the phraseData fixtures and the use case snapshots must not change, and a page must not cost one query per
   object; a unit test with the negative (no key with the flag, even with `trl_lst` set) and the positive
2. the words whose only setting is a translation: `word::has_cfg`, `word_list::export_json` and
   `data_object::export_json` keep such a word, the cheapest way without loading the translations twice, proven by a
   word with only a name and a German translation in the round trip
3. `unit/word_list_tests.php:315` with `$do_load = false`

Ownership checked before the edits: none of the changed files is modified in the working tree by another agent,
and none is in the lists of L3b (sandbox, sandbox_named except the two export functions, sandbox_link_named,
sql_creator, triple*, verb*, view*) or L3c (setup sql, the `*_db` field lists of formula, source, component, group,
ref and view_relation, formula_link, term_view, group, sandbox_multi); the `word_list::translate_words` of the L3b
log exists already in the committed code.

Decisions:
- with `EXCL_TRANSLATIONS` the export has no translations at all, also not those in memory, so that the result does
  not depend on how the object has been filled
- `word::has_cfg` counts only a non empty `trl_lst` in memory, because a check of the database would load the
  translations a second time in the export; `word_list::export_json` therefore exports each word first and keeps it
  if `has_cfg()` or the export has `json_fields::TRANSLATIONS`: one translation query per word, as before for a word
  with a setting, and now also for a word with only a name, which is needed to know whether it has a translation
- `data_object::export_json` exports with `$do_load = false`, so its translations are those in memory and the
  extended `has_cfg` covers them without a second export; only its comment is changed
- the new word of the test file has the new reserved name `word_names::TEST_ONLY_TRANSLATED`
  ('System Test Word only translated'), also in `TEST_WORDS`, so that the cleanup at the start of a run removes it
  if a broken run has left it; the existing reserved names are all used by other write tests

### Expected changes

| file | old lines | new lines | reason |
|---|---|---|---|
| `src/main/php/cfg/export/export_type.php`, `export_type_list.php` | — | the case `EXCL_TRANSLATIONS` and `excl_translations()` | point 1 |
| `src/main/php/cfg/export/phrase_data.php` (`with_ids`, one include) | `export_json($msg)` | `export_json($msg, [export_type::EXCL_TRANSLATIONS])` | point 1 |
| `src/main/php/cfg/sandbox/sandbox_named.php` (`export_json`, `export_translation_list`) | the load without a check of the export types | `$exp_typ` passed and checked before the load | point 1 |
| `src/main/php/cfg/word/word.php` (`has_cfg`) | plural, description, type, view | also a non empty `trl_lst` | point 2 |
| `src/main/php/cfg/word/word_list.php` (`export_json`, the include and use of `json_fields`) | a word only if `has_cfg()`, exported after the check | exported first, kept if `has_cfg()` or with `translations` | point 2 |
| `src/main/php/cfg/helper/data_object.php` | — | the comment names the translations | point 2 |
| `src/test/php/unit/word_list_tests.php:316` | `export_json($msg, [])` | `export_json($msg, [], false)` | point 3 |
| `docs/llm/json_structure.md` | — | two bullets in "Translations" | the docs of points 1 and 2 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the phraseData api fixtures and the use case snapshots with embedded phrase data | — | — | no change any more: the rows 70 and 71 of the first table above are void, the phrase data has no `translations` and no query for them |
| the export of words with only a translation in the database, e.g. the 28 name only words of the current `solution_prio.json` (`ranking`, `percent`, `square`, `system`, `mayor`, ...) | not in `words` | in `words` with name and `translations` | point 2; only if an exported phrase list has such a word |
| a data object export of an import file with such a word | the name in `word-list` | a full entry in `words` | point 2 |
| the time of the database export | a word without setting was not exported | one translation query per word without setting | the translations of such a word are only known after the load |
| `word_names::TEST_WORDS` | — | one more name for the cleanup of the test words | the new reserved test word |

### Unexpected changes

(filled after the developer has run the tests)

### Done

- point 1: `export_type::EXCL_TRANSLATIONS = 'excl_translations'`, `export_type_list::excl_translations()`;
  `phrase_data::with_ids` exports with `[export_type::EXCL_TRANSLATIONS]` (one include of `export_type.php`, same
  namespace); `sandbox_named::export_json` passes `$exp_typ` to `export_translation_list`, which turns an array into
  an `export_type_list` and returns an empty list for the flag, before the load; without the flag it is unchanged
- point 2: `word::has_cfg` counts a non empty `trl_lst`; `word_list::export_json` exports first and keeps a word
  with `has_cfg()` or `translations`; the data object is covered by `has_cfg`
- point 3: `unit/word_list_tests.php` with `$do_load = false` and a comment
- tests: `unit/language_tests.php` the negative "a word exports no translations if the export excludes them, even
  with translations in memory" and the positive "... but exports them if the export types do not exclude them"
  (with an `export_type_list` of `INCL_LINKED`); the round trip now maps the file into a `data_object` like the import
  (`import_mapper` with the dto, `add_word`) and compares the translations of `word_list::export_json` and of
  `data_object::export_json` with the file, so the word with only a translation fails both without the fix
  (`translations_after_round_trip` replaced by `data_object_of_words`); `unit_write/export_write_tests.php` exports
  and removes the new word too
- `translations.json` has the third word `System Test Word only translated` with only the German name
- `php8.4 -l` of every changed php file, the json file parses

### Open

- the database export reads the translations per word, now also of each word without setting; a list load of the
  translations of all exported words would spare these queries (same as the older point above)
- the `has_cfg` of the other objects (triple, formula, source) is not part of this follow-up; L4a may need the same
  for the triples with only a translation

### Changed files

- `src/main/php/cfg/export/export_type.php`
- `src/main/php/cfg/export/export_type_list.php`
- `src/main/php/cfg/export/phrase_data.php` (`with_ids` and one include)
- `src/main/php/cfg/sandbox/sandbox_named.php` (only `export_json` and `export_translation_list`)
- `src/main/php/cfg/word/word.php` (`has_cfg`)
- `src/main/php/cfg/word/word_list.php` (`export_json`, the include and use of `json_fields`)
- `src/main/php/cfg/helper/data_object.php` (a comment of `export_json`)
- `src/test/php/unit/word_list_tests.php`
- `src/test/php/unit/language_tests.php`
- `src/test/php/unit_write/export_write_tests.php`
- `src/test/php/const/word_names.php` (`TEST_ONLY_TRANSLATED` and its entry in `TEST_WORDS`)
- `src/test/resources/import/unit_tests/translations.json`
- `docs/llm/json_structure.md`
- `docs/llm/dev-log/2026-12-08_language_L3a.md`

### Fixtures and baselines the developer's run writes or changes because of points 1 to 3

- none of the phraseData api fixtures and none of the use case snapshots change because of the translations any more
- no sql fixture and no new sql statement
- `api/json/export_pi.json` / `.xml` stay the same unless a related word of Pi has only a translation in the test
  database
- the generated `docs/code_*` reports (the new function `excl_translations`, the new test function)
