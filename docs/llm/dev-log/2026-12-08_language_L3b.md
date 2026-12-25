# language L3b: the triple and the view in a language (2026-12-08)

Agent L3b of wave 3 of the language plan (`docs/llm/pending.md`, section `## language`, "wave 3: four agents").

## Request

- task "language 6" and the triple and view parts of "language 2" and "language 3": the triple and view loads ask
  for the language, the import of their `translations`, the save with the change log, the owner row as standard,
  `take_ownership` and the delete; the verb names in a language from `translations/<language>.yaml` (keys of L1d)
  and the generated name of a triple in a language from the translated from, verb and to
- the generic translation code of wave 2 moves from `sandbox_named` up into `sandbox` without a copy and without a
  trait, because `triple` extends `sandbox_link_named` (and the link objects of wave 4 extend `sandbox_link`); a
  class translates nothing by default; the function names stay
- the wave 2 point for L3b: the triple and view loads ask for the language (`add_language()`)
- the section "Translations" of `docs/llm/json_structure.md` gets the triples and views
- tests first: unit (`triple_tests`, `triple_list_tests`, `view_tests`, `view_list_tests`, `verb_tests`) and write
  (`triple_write_tests`, `view_write_tests`)

Decisions taken before the first edit:

- the split between `sandbox` and its named children:
  - `sandbox` gets every function that does not depend on the name: `QUERY_TRANSLATIONS`, `$trl_lst`,
    `import_translations` (new, protected, the translation part of the import mapper), `translation_fields()`
    (empty: a class translates nothing by default), `is_translatable()` (new: the class has translation fields and
    its user table has the language in the key), `log_missing_translation` (protected), `load_by_id` (the language
    of the request), `load_by_name_in_language`, `request_language` (protected), `load_sql_translations`, the save
    of the translations at the end of `sandbox::save` (the override `sandbox_named::save` is removed),
    `save_translations`, `save_translation`, `translated_name_is_free`, the translation part of `take_ownership`
    (merged into `sandbox::take_ownership`, the override `sandbox_named::take_ownership` is removed),
    `move_translation`, `translation_object`, `load_translation_rows` and `owner_id_loaded` (both protected,
    because L3a calls them from `sandbox_named::export_json`); `sandbox` also gets the defaults of the name
    dependent functions: `set_translation` (sets nothing), `translation_from_row` (only the language),
    `translation_db_fields` (none) and a placeholder `load_sql_by_name` (logs an error), so that every call of the
    generic code is defined
  - `sandbox_named` keeps the name dependent overrides `translation_fields()` (name and description),
    `set_translation`, `translation_from_row`, `translation_db_fields`, the `load_by_name` and `load_sql_by_name`
  - `sandbox_link_named` gets the same three name dependent overrides and `translation_fields()`, because php has no
    multi extends; these are the only lines that both named parents have, each with the name field of its child
- the generic paths are safe for a class without translation: the language of `sandbox::load_by_id`, the save of
  the translations, the translation part of `take_ownership` and the delete of the translation rows
  (`sql_delete_and_log`) run only if `is_translatable()`; so the link objects of L3c (`ref`, `formula_link`, `view_relation`, `term_view`), whose
  user tables get `language_id` in the key in this wave, keep their statements and get no translation delete with a
  name field they do not have; `formula`, `source` and `component` (named) become translatable as soon as L3c has
  added the language to their user table, so their `*_delete_log` fixtures get the translation delete then
- the import json checks (`json_validation::mapper_fields`) read the json keys from the body of the import mapper,
  so `key_exists(json_fields::TRANSLATIONS, $in_ex_json)` stays in the mappers of `sandbox_named` and `triple` and
  only the value is given to `import_translations`; so `json_validation.php` needs no change
- the triple reads its translations at the end of its import mapper, after the name is generated, so that a message
  names the triple; `sandbox_link_named::import_mapper` reads none (the triple is its only child)
- a translated name of a triple is an explicit name in that language: `triple::set_translation` sets `name_given`
  too, so the `_lan` statement tells an explicit name of the language (the `name_given` of the row of the language)
  from a row that only translates the description
- the generated name of a triple in a language: a triple read by a `_lan` statement whose `name_given` is empty
  (in the language and in the default language) gets the name built from the from and to in the language and the
  verb from the yaml (`triple::generate_name($lan_id, $msg)`); the generated name is not stored, so the stored
  `name_generated` stays in the default language; a `_lan` statement is told by the presence of the field
  `triple_name_translated`, not by its value, because a row of the language that translates only the
  description sets the field to 1 but has no name (write test "the owner translates only the description")
- the triple list in a language: the phrase join of `triple_list::load_sql` reads the default language, so after the
  load the from and to words of the triples without explicit name are translated with one word list load
  (`word_list::translate_words`) and the names generated; a from or to that is a triple keeps its default name
  (open)
- the `_lan` statement names of the triple list: the list builders append the name after `load_sql`, which already
  has set the user fields (the join of the language is built there), so `load_sql_by_ids`, `_by_phr`, `_by_verb`
  and `_by_phr_lst` build the name first and give it to `load_sql`; the default names stay
  (`triple_list_by_ids`), the language adds `_lan` at the end (`triple_list_by_ids_lan`)
- the verb name in a language: `verb::name_translated(Translator, $reverse)` reads the yaml text by
  `msg_id::tryFrom('verb_' . <field> . '_' . <code_id>)` (L1d key scheme; the field `name` or `name_reverse`) and
  returns null if there is none; `verb_list::name_in_language($id, $lan_id, $msg)` (a negative id is the reverse)
  keeps one `Translator` per language, because a translation file is parsed per `Translator` (about 2 ms), and falls
  back to the default name with the missing translation warning (`translation::log_missing`)
- the uniqueness of a translated name (finding 6): `translated_name_is_free` checks the words and the triples of the
  language for a word or a triple (`def::PHRASE_CLASSES`), else the own class (the view); formulas and verbs are not
  translated yet
- the view: `sandbox::load_sql_fields` gets the parameter `$in_language` (default false, so `source` reads as
  before), which `view::load_sql` sets; the view list loads by component, pattern, type and ids ask for the language
- the found defect `triple::get_verb_name` calls `$vrb->reverse()`, which the backend verb does not have (fatal for a
  negative verb id); fixed with the var `reverse`, because the function is changed anyway

Decisions on the follow-up of the coordinator (findings of L3c, `2026-12-08_language_L3c.md` "Open"):

- (1) blocker `sandbox::sql_delete_and_log`: the delete of the translation rows is guarded by `is_translatable()`
  (the class has translation fields and its user table has the language in the key), not by `is_named_obj()`, so
  that a link object of wave 4 joins only by its `translation_fields()`; `ref`, `formula_link`, `term_view`,
  `view_relation` and `component_link` extend `sandbox_link` and have none; unit test in `view_tests` ("a view
  relation has no texts to translate ... so its delete removes no translation", positive with the view)
- (2) blocker `sql_creator::create_sql_update_fvt`: the language condition is added like in `create_sql_update`
  (not for the call of a log function); the user id cannot be added in the creator, because the positional branch
  takes the id fields from the caller like `create_sql_update` does (`value::id_fvt_lst` has the user id), so the
  missing `user_id` of the group user row is a change in `group.php` (see "Open"); unit test appended to
  `sql_tests` ("update of a user row by its id fields"), the part "... and only the row of the user" fails until
  `group.php` is changed; L3c's test in `group_tests` covers the language as well
- (3) `sandbox::load_sql_median_user` now uses the sql creator like `load_sql_of_users_that_changed` with
  `add_where_default_language()`; the old `sql_db` statement named itself `_ex_owner` but never excluded the owner
  (`select_by_id_not_owner` was called without the owner), which is kept as it was (TODO in the code); unit test in
  `view_tests` (with the value as negative, which has its own function and no language);
  `view::load_components_sql` now uses the sql creator of the given connection (`$db_con->sql_creator()`), whose
  joins of `user_components` read the default language (`add_join_language`); the function is only used by
  `view_tests`, because `view::load_components` reads with `component_link_list`; unit test in `view_tests`
- the `add_language()` of `sandbox::load_sql_usr_num` (formula, component, ref): kept as the coordinator asked; an
  easy guard would be `if ($sbx->is_translatable()) { $qp->name .= $sc->add_language(); }` in
  `load_sql_usr_num`, which stops the `_lan` statement of `ref` (no texts) but not of formula and component (named,
  with the language in the key since L3c); for these a guard needs a per class switch until L4a, so it is not built

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/sandbox/sandbox.php`, `sandbox_named.php`, `sandbox_link_named.php` | the translation code in `sandbox_named` | in `sandbox`, the name overrides in both named parents | task 1 (no copy) |
| `src/main/php/cfg/word/triple.php`, `triple_list.php`, `cfg/verb/verb.php`, `verb_list.php` | the triple reads, imports and saves the default language only | the loads in the language, the import and save of the translations, the generated name in a language, the verb names from the yaml | tasks 2 and 3 |
| `src/main/php/cfg/view/view.php`, `view_list.php`, `docs/llm/json_structure.md` | the view reads the default language only | the loads in the language; the import, save, ownership and delete from the shared code; the doc | tasks 4 and 6 |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/triple/triple_by_id_lan.sql`, `triple_by_name_lan`, `triple_by_link_ids_lan`, `triple_by_translations`, `triple_list_by_ids_lan` (+ `_mysql`) | — | new | generated by the developer's run |
| `src/test/resources/db/triple/triple_*_lan_user.sql` (insert, update, delete of a translation) | — | new | generated, the field pattern decides the exact name |
| `src/test/resources/db/view/view_by_id_lan.sql`, `view_by_name_lan`, `view_by_translations`, `view_list_by_ids_lan`, `view_*_lan_user` (+ `_mysql`) | — | new | generated |
| `src/test/php/unit/sql_tests.php` | `a triple in a language reads as before` | fails | the triple load is now prepared for the language; not my file to change (see open) |

## Unexpected changes

(filled after the developer has run the tests)

## Done

- task 1: the generic translation code is in `sandbox` once; `sandbox_named` and `sandbox_link_named` give only
  the name dependent overrides; `load_translation_rows` and `owner_id_loaded` are protected (used by L3a's
  `sandbox_named::export_json`), `$trl_lst`, `translation_fields()` and `save_translations()` public;
  `sandbox_named::export_json` and `export_translation_list` are untouched
- task 2: the triple reads in the language (`load_sql`, `load_by_id`, `load_by_name`, `load_by_link_id`), the
  generated name in the language, the import of `translations` (the json field check finds the key in the body
  of `triple::import_mapper`, so `json_validation.php` is unchanged), the save with the change log, the owner row
  as standard, `take_ownership` and the uniqueness within the words and triples of the language; the delete of
  the translations by L2a (`sql_delete_and_log`) is verified for the triple and the view and guarded for the link
  objects; the triple list reads in the language and generates the names
- task 3: the verb names in a language from `translations/<language>.yaml` (`verb::name_translated`,
  `verb_list::name_in_language`), the default name and `translation::log_missing` if there is no text; no verb
  table and no `translations` in `verbs.json`
- task 4: the view and the view list read in the language; import, save, ownership and delete use the shared code
- task 5: the section "Translations" of `docs/llm/json_structure.md` has the triples, the verbs and the views
- the follow-up of the coordinator (1) to (3), see the decisions above; the guard idea for `load_sql_usr_num` is
  named, not built
- tests: unit tests in `triple_tests`, `triple_list_tests`, `view_tests`, `view_list_tests`, `verb_tests` and an
  appended block in `sql_tests`; write tests `triple_write_tests::run_translations` and
  `view_write_tests::run_translations` (add, change, remove, German and English, the generated German name, the
  description only translation, the row of usr2 not seen by usr1, a refused duplicate name, `take_ownership`)
- no new msg_id: the code uses `TRANSLATION_NAME_USED`, `TRANSLATION_MISSING` (via `translation::log_missing`) and
  the `VERB_NAME_*` keys of L1d

## Open

Changes needed in files that are not mine:

- `src/test/php/unit/sql_tests.php` lines 371 to 373 (not an append): the negative test "a triple in a language
  reads as before, because its load is not yet prepared for it" fails now, because the triple load is prepared;
  remove the three lines (the source test above it stays the negative) or change them to the positive
  `$t->assert_text_contains('a triple in a language has an own statement', $qp->name, $lan_ext);`
- `src/main/php/cfg/group/group.php` (L3c): `id_fvt_lst` must give the user id for a user table, like
  `value::id_fvt_lst`, because `UPDATE user_groups_prime SET group_name = $1 WHERE group_id = $2` renames the row
  of every user; the creator now adds the language, the user id comes from the caller; my `sql_tests` assert
  "... and only the row of the user" fails until then
- `src/main/php/cfg/word/word_list.php`: `save_translations` and the same loops in `triple_list::save_translations`
  and `view_list::save` should move to `sandbox_list_named` (one loop for all named lists); for now each list
  has its own loop with a TODO
- `src/test/php/create/test_verbs.php`: `verb_part()` gives the name as code id
  (`new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART_NAME)`), so its code id is `is part of` instead of
  `verbs::PART` (`contains`); the third parameter should be `verbs::PART`; my tests read the verb from the
  verb list of the system (`verb_list::name_in_language` by id), so they do not depend on it

Open in my files (TODO in the code):

- the generated name of a triple in a language is not stored, so `load_by_name` finds a triple in a language only
  by an explicit translated name
- the triple list in a language translates the from and to words only; a from or to that is a triple keeps its
  default name in the generated name
- `sandbox::load_sql_median_user` does not exclude the owner (as before); `view::load_components_sql` is used only
  by the unit test
- the guard of `add_language()` in `sandbox::load_sql_usr_num` (see the decisions above)

## Changed files

- `src/main/php/cfg/sandbox/sandbox.php`, `sandbox_named.php` (not `export_json` and `export_translation_list`),
  `sandbox_link_named.php`
- `src/main/php/cfg/db/sql_creator.php` (`create_sql_update_fvt`)
- `src/main/php/cfg/word/triple.php`, `triple_list.php`
- `src/main/php/cfg/verb/verb.php`, `verb_list.php`
- `src/main/php/cfg/view/view.php`, `view_list.php`
- `docs/llm/json_structure.md` (appended to "Translations")
- `src/test/php/unit/triple_tests.php`, `triple_list_tests.php`, `view_tests.php`, `view_list_tests.php`,
  `verb_tests.php`, `sql_tests.php` (appended block)
- `src/test/php/unit_write/triple_write_tests.php`, `view_write_tests.php`
- not changed: `triple_db.php`, `json_validation.php`, `messages.php`, `json_fields.php`, the yaml files,
  `files.php`, `language_tests.php`, `all_unit_tests.php`

## Fixtures the developer's run writes or changes

Each with the `_mysql` twin, under `src/test/resources/db/`:

- new for the triple: `triple_by_id_lan`, `triple_by_name_lan`, `triple_by_link_ids_lan`, `triple_by_translations`,
  the insert, update and delete fixtures of a translation in the user table of the triple,
  `triple_list_by_ids_lan`, `triple_list_by_phr_up_lan`
- new for the view: `view_by_id_lan`, `view_by_name_lan`, `view_by_translations`, the insert, update and delete
  fixtures of a translation in the user table of the view, `view_by_median_user` (the first median user test of a
  sandbox object; `_ex_owner` is added to the name only for an object with an owner), `view_list_by_ids_lan`,
  `view_list_by_pattern_like_lan`
- changed: `component_by_view_id` (the joins of `user_components` read the default language), the update
  fixtures of the user row of a group (the language), the delete log fixtures of `ref`, `formula_link`,
  `term_view` and `view_relation` (no translation delete any more, which was invalid sql)
