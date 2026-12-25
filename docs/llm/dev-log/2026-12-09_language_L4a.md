# language L4a: the translation of the sources, components and links (2026-12-09)

Agent L4a of wave 4 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task "language 7" (tasks 2, 3 and 5) for `source` and `component`: the load in a language (`_lan`), the import
  of the translations, `sandbox::save_translations` and the export; unit fixtures for the load in a language and
  for the insert, update and delete of a translation; write tests that add, change and remove a translation and
  check the language of the change log
- the same for `ref`, `formula_link`, `view_relation` and `term_view`: `sandbox_link` gets the translation of the
  description (`translation_fields`, `set_translation`, `translation_from_row`, `translation_db_fields`),
  `sandbox_link_named` extends it with the name through `parent::`; their import mappers read
  `json_fields::TRANSLATIONS` and the export writes it; `component_link` has no language key, so it stays not
  translatable (the negative case)
- task 5 for `triple` and `view`: `sandbox_named::export_translation_list` moves up to `sandbox`, so that the
  triple, the view and the links export `translations` with the same code; the `has_cfg` of an object whose only
  setting is a translation; a round trip in `export_write_tests` with a triple, a view and a source in
  `translations.json`
- the wave 2 points: (a) a translated name is also unique within the formulas and the verbs of the language,
  (b) no delete without change log of a translatable object leaves a translation row behind, (c) the change log
  of `take_ownership` / `move_translations` names the requesting admin, (d) a db test of `translation::log_missing`
- not in this wave: a list load of the translations for the export; the English fallback name in the uniqueness
  check

Decisions taken before the first edit:

- `sandbox_link` gets `public ?string $description`, because the parent functions of the translation set and read
  it; the children keep their own declaration (smallest diff); `component_link` does not use it
- the copy of a translation keeps the linked objects for every link (`sandbox_link::translation_object`), because
  the sql of the user row of a link reads the link fields; the override of `sandbox_link_named` moves there
- a translation of a link is logged as the change of its text field with the language like a named object, and
  not as a change of the link, because the link itself is not changed: `sandbox::sql_delete_and_log` logs the text
  field for a translation (`translation_log_field`), and the delete of the standard row removes the translations
  with the description as the logged text for a link without name
- `export_translation_list` moves to `sandbox` as protected and is called at the end of `sandbox_named::export_json`
  and of `sandbox_link::export_json`, so the triple exports its translations through its parent call and
  `triple::export_json` itself needs no change
- `has_cfg` is not added to triple, source, component, view and the links: only the word has a name-only export
  list (`json_fields::WORD_LIST`) that calls it, the others are always exported in full, so the function would have
  no caller; instead the round trip proves that an object whose only setting is a translation is exported
- the write tests of the translation of one object share one scenario in the new `unit_write/language_write_tests.php`,
  which the write test of each class calls with its own test object; the term view, which has no write test of
  this agent, runs it from there

Decisions taken during the work:

- (b) `sandbox::sql_delete` adds `LOG` for the delete of the standard row of a translatable object, so a delete
  without log is the logged delete, which removes the translation rows; the only callers of a delete without log
  are the result and the element (`db_delete_no_log`), which have no translation, and the user row deletes of
  `save_standard_row` / `save_user_row` delete only the row of the default language (`and_language`)
- the removal of a translation without name (e.g. only the description of a triple without explicit name) is logged
  with the description instead of an empty name, as an own statement `<class>_delete_log_lan_user_description`;
  `translation_log_field` / `translation_log_text` in `sandbox`, overwritten by `sandbox_link` for a link without name
- (a) the check objects of a term are the word, triple and formula (`translated_name_check_objects`), the verbs are
  checked in the translation file of the language (`verb_of_translated_name`, forward name only, because the
  reverse name is no term); both public for a unit test without database
- (c) not done: the sql functions of a user row write the change log with the user of the row (`_user_id` is the
  key of the row and the user of the log entry), so the log of the moved translation can name the admin only with
  an own log user parameter in `sql_creator` (`sql_func_log`, `sql_func_log_link`, `sql_delete_translations`),
  which is not a file of this agent; `set_owner` logs the owner change with the new owner as well
- the export of a reference inside the word export passes the load switch: done for `triple::export_json`, needed
  for `word::export_json` (not a file of this agent), else a unit test of a word with a reference reads the database
- the import of sources and components saves them block-wise (`save_block_wise`) without `save_translations`, unlike
  `view_list::save`; the call in `source_list::save` and `component_list::save` is needed (not a file of this agent)

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `sandbox_link.php`, `sandbox_link_named.php`, `source.php`, `ref.php`, `formula_link.php`, `view_relation.php`, `term_view.php`, `sandbox.php` (`sql_delete_and_log`) | a source is read in the default language only; a link has no translation | the source and the links are read in the language of the request, import, save, delete and export the translation of their description | language 7 for source, component and the links |
| `sandbox.php` (`export_translation_list` from `sandbox_named.php`), `sandbox_link.php` (`export_json`) | only a named object exports its translations | also the triple and the links | language 5 for triple, view and the links |
| `sandbox.php` (`translated_name_is_free`, `move_translation`, the delete without log), `unit_write/language_write_tests.php` | a translated name is unique within its class or the phrases; the moved translation is logged with the new owner; `log_missing` has no db test | also within the formulas and verbs of the language; logged with the requesting admin; db test of the system log entry | the wave 2 points |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/{ref,formula,view}/..._by_id*.sql`, `source_by_*` | without `_lan` statement | new `*_by_id_lan`, `*_by_name_lan` fixtures; the statements of the links in the default language may get the `lu`/`lo` joins only for `_lan` | generated: the load in a language |
| `src/test/resources/db/{ref,formula,view,component}/..._delete_log.sql` | the delete of the standard row of a link removes only the excluded user rows | also the translations with their change log | generated: no translation row stays behind (top rule 4) |
| new `*_insert_log_*_lan_user`, `*_update_log_*_lan_user`, `*_delete_log_lan_user`, `*_by_translations` fixtures of source, component, ref, formula link, view relation and term view | — | the sql of a translation | generated: the unit tests of the translation writes |
| `*_delete.sql` of word, triple, formula, source, component, view, ref, formula link, view relation and term view | the delete without log of the standard row | the unit test `assert_sql_delete($sc, $obj)` now writes and compares `*_delete_log`, so the `*_delete.sql` fixtures of these classes have no reader any more | generated: (b) |
| new `component_delete_log_lan_user_description` | — | the removal of a translation with only the description | generated |

## Unexpected changes

- `src/test/resources/import/unit_tests/translations.json` (input, not generated): a triple without name with only
  the German description, a source and a view with the German name and description, for the round trip of
  `export_write_tests`; the known phrases cache of the import tests is rebuilt for the changed file

## Done / open / changed files

- done: task 7 for source and component (load in a language, import, save, export, unit and write tests), the
  same for ref, formula link, view relation and term view (description in `sandbox_link`, `sandbox_link_named`
  through `parent::`), component link not translatable (negative tests), `export_translation_list` in `sandbox`
  with the triple and link export, the round trip in `export_write_tests`, (a) formulas and verbs in the
  uniqueness check, (b) no delete without log of a translatable object, (d) the db test of `log_missing`
- open: (c) the admin as the user of the change log of a moved translation (needs `sql_creator`); `has_cfg` not
  added (no caller); `word::export_json` and `source_list::save` / `component_list::save` changes of other agents
- changed files: `sandbox.php`, `sandbox_named.php`, `sandbox_link.php`, `sandbox_link_named.php`, `source.php`,
  `ref.php`, `formula_link.php`, `view_relation.php`, `term_view.php`, `triple.php` (`export_json` only); the unit
  tests `source_tests`, `component_tests`, `ref_tests`, `formula_link_tests`, `term_view_tests`, `view_tests`,
  `language_tests` (appended); the write tests `source_write_tests`, `component_write_tests`, `ref_write_tests`,
  `formula_link_write_tests`, `view_relation_write_tests`, `export_write_tests`, the new `language_write_tests`
  and its registration in `all_unit_write_tests`; `test_base.php` (`assert_sql_translation` appended);
  `translations.json`; `docs/llm/json_structure.md` (appended); this log
