# language L2a: the word in a language (2026-12-07)

Agent L2a of wave 2 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task "language 2", all bullets except the `$msg` one (done by L1c): `sql_creator::set_language`, the `_lan`
  statements with the joins of the translation rows of the user and of the owner, the fallback order user
  translation, owner translation (the standard), user row, standard row for the text fields, the per field
  "translation found" flag, the missing translation warning written once across requests, and the word loads
  calling `set_language` with `$msg->lan_id`; the default language builds exactly today's statement
- task "language 3", all bullets except the duplicate key one (done by L1b): `json_fields::TRANSLATIONS`, the
  classes `translation` and `translation_list`, the import mapper, the save with the change log
  (`changes.language_id`), the owner row as standard, `take_ownership`, the uniqueness per language and the section
  "Translations" in `docs/llm/json_structure.md`
- the open points of wave 1 for L2a: the legacy `sql_db` user joins, the decision on the "who has changed" reads,
  the user row update with the language and the end to end test of a duplicate key file

Decisions taken before the first edit:

- the language of a statement is a setting of the sql creator like the database type: `set_language` is called by
  the load function that has `$msg` (the `load_sql_*` functions have no `$msg`) and it survives `reset()` and
  `set_class()`, so that the `load_sql_*` functions and the unit test helpers (`assert_sql_by_id`, which call
  `reset` per database type) build the `_lan` statement without a new parameter
- a statement uses the language only if its builder asks for it with `add_language()` right after `set_name` (it
  returns the name extension `_lan` for the `sql_par`), so a builder that has not been prepared for a language
  (e.g. the triple and view loads of wave 3) never gets a statement that differs from its name
- the aliases of the two translation joins are `lu` (the row of the user in the language) and `lo` (the row of the
  owner in the language, the standard translation), because `ul` is already `sql_db::ULK_TBL`, the user row of a
  linked table
- the language is one parameter right after the user, so one `_lan` statement serves every language
- a text field of a `_lan` statement is the first set one of `lu`, `lo`, `u`, `s` (nested with the same set check as
  today), and `<field>_translated` (1 or 0) says whether `lu` or `lo` has it
- the name of a translated object is unique per language: the where of a user text (`TEXT_USR`) in a `_lan`
  statement selects the same fallback as the field

### Follow-up request of 2026-12-07 (coordinator, before gate 2)

1. the delete of a word, triple or view whose standard row has translation rows must not fail on the foreign key of
   the user table: the delete removes the translation rows of every language and user, each with its change log
   entry with the language, where the excluded user rows are deleted today; a write test
2. the import always runs in the default language, set centrally in `cfg/import/import.php` (and `import_file.php`
   if it has an own entry, it has none: it calls `put_json` / `put_json_direct`), without changing the language of
   the request message for the rest of the request; a unit test

Decisions: the removed translation rows are logged by one set based insert into `changes` per delete function
(`INSERT INTO changes ... SELECT _user_id, _change_action_id, _field_id_<name>_user, <name>, <id>, language_id FROM
user_<table> WHERE <id> = _<id> AND language_id <> 1`), so the log names the deleting user, the old name and the
language of each row; the import gets a buffer message in the default language (`import::import_message`) that is
merged into the request message, so the request message keeps its language

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/db/sql_creator.php`, `cfg/sandbox/sandbox.php`, `sandbox_named.php`, `cfg/word/word.php`, `word_list.php`, `cfg/phrase/` | the reads of the default language only | `set_language`, `add_language`, the `_lan` joins, fields and where, the loads of a word and of a word list in the language of the request, the missing translation warning | language 2 |
| `src/main/php/cfg/language/translation.php`, `translation_list.php` (new), `sandbox_named.php`, `word.php`, `word_list.php`, `sandbox.php`, `sandbox_multi.php`, `cfg/log/change.php`, setup sql (`changes.language_id`), `docs/llm/json_structure.md` | no translation can be imported or saved | the import mapper, the save with the change log, the owner row as standard, `take_ownership`, the unique name per language | language 3 |
| `src/main/php/cfg/verb/verb_list.php`, `word.php` (`view_sql`), `cfg/phrase/phrase.php` (`sql_list`), `sql_creator.php` (`sql_update` of a user row), the duplicate key end to end test | the open points of wave 1 | the legacy user joins read the default language, the user row update names its language | wave 1 result, open points for L2a |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/word/word_by_id_lan.sql`, `word_by_name_lan.sql`, `word_list_by_ids_lan.sql`, `word_list_by_names_lan.sql` (+ `_mysql`) | — | new | generated by the developer's run: the new `_lan` statements |
| `src/test/resources/db/word/word_update_*_user*.sql` and the other user row updates of `user_words`, `user_triples`, `user_views` | `WHERE ... AND user_id = $n` | `... AND language_id = 1` | generated: the user row update touches only the row of its language |
| `src/test/resources/db/verb/`, `word/word_view_most_used*.sql` | — | — | generated: the legacy user joins read the default language |
| `src/test/resources/db/*/..._translation_*.sql` | — | new | generated: the insert, update and delete of a translation row with the change log |

## Unexpected changes

(filled after the developer has run the tests)

## Done

- language 2, the statement: `sql_creator::set_language` (kept by `reset`), `add_language` (asked by
  `sandbox::load_sql_usr_num`, so only the word, and by `word_list::load_sql`), the joins `lu` / `lo` with the
  language as one parameter right after the user (`language_joins`), the text fields `usr_field_lst` with the fallback
  `lu`, `lo`, `u`, `s` and the flag `<field>_translated` (`set_field_usr_text_lan`, `sql_if_unset`, the description
  rule extracted to `usr_field_format`), the where of `TEXT_USR` / `TEXT_USR_LIST` in the language
  (`where_language`)
- language 2, the loads: `sandbox_named::load_by_id` (new override) and `load_by_name` via the new
  `load_by_name_in_language` set `$msg->lan_id`; `word_list::load_by_ids`; the phrase and term list loads by ids
  (`phrase_list::load_by_ids`, `term_list::load_by_ids`) set the names and descriptions of their words with the new
  `word_list::translate_words`, because the phrase and term views hold the default language only; the row buffer of
  `word_list::load` keeps the language (`clone_reset`)
- language 2, the warning: `sandbox_named::row_mapper_sandbox` calls `log_missing_translation` for a name with
  `_translated` = 0; `translation::log_missing` writes the warning (forced, because a warning is below
  `text_log::LOG_LEVEL`) only if `translation::load_sql_open_log` (`sys_log_by_open_text`) finds no entry with the same
  text that is not resolved or closed
- language 3, the import mapper: `json_fields::TRANSLATIONS`, `translation`, `translation_list`
  (`sandbox_named::$trl_lst`, null if the json has no translations, so that a save keeps the translations),
  `sandbox_named::import_mapper` with `translation_fields()` (name, description), `word::translation_fields` adds the
  plural; the msg_ids `IMPORT_TRANSLATIONS_NOT_AN_OBJECT`, `IMPORT_TRANSLATION_LANGUAGE_UNKNOWN`,
  `IMPORT_TRANSLATION_DEFAULT_LANGUAGE`, `IMPORT_TRANSLATION_FIELD_NOT_ALLOWED`, `TRANSLATION_NAME_USED`,
  `TRANSLATION_MISSING` (en and de)
- wave 1 open points: `verb_list::load_by_linked_phrases_sql` uses the sql creator instead of the legacy `sql_db`
  builder (same statement plus the default language of `user_triples`); `phrase::sql_list` reads the default language
  in its six user joins
- the "who has changed" decision: a translation does not change the object, so `load_sql_changer`,
  `load_sql_of_users_that_changed`, `_by_ids`, `sql_creator::load_sql_not_changed` and `count_sql` read the user rows
  of the default language only; reasons: `changer` / `not_changed` decide in `can_change` whether the owner may still
  change the standard row, and a German translation of another user must not freeze the English standard; and
  `changed_by` would list a user once per row; `user_list_by_count_*` (`user_list.php`, not changed) keeps counting
  all rows, because a translation is work of the user and its row blocks the delete of the user (`user.php:3181`)
- unit tests: `word_tests` (sql read in a language), `word_list_tests` (by ids and names in a language), `sql_tests`
  (subheader "statement in a language", positive and negative)
- the user row writes with the language (wave 1 open point): `sql_creator::and_language` (default language as the
  literal `language_id = 1` like the reads, a translation as `_language_id` in a log function or as the last `$n`
  parameter) in `create_sql_update` (new: every update of a user row of word, triple and view) and in
  `create_sql_delete` (replaces the literal of L1a with the same output for the default language)
- the change log language: `change::$language_id`, the field `changes.language_id` in `change::FLD_LST_CHANGE`
  (only `changes`, because `changes_norm` and `changes_big` have their own list) and in the postgres and mysql setup
  sql with comment and foreign key, no db_upgrade step and no version raise; `sql_creator::log_language` sets it for
  the logs of `sql_func_log` and `sql_func_log_update`, `sandbox::sql_delete_and_log` for the delete log
- the translation write: `sandbox::$lan_id` and `is_translation()`; `sandbox::sql_common` (new override) adds `_lan`
  to the statement name of a translation and sets the language of the sql creator; the logged insert, update and
  delete of a user row carry `language_id` (insert column, where, function parameter); so one prepared insert, update
  and delete per field set, built by the existing machinery from a copy of the object with only the texts
  (`sandbox_named::translation_object`)
- `sandbox_named::save` (new override) saves the object and then `save_translations`; `word_list::save` (the import)
  saves the translations of its words after the words; `save_translation`: the owner writes the standard, another
  user an own row only if it differs from the standard, a row of another user that equals the standard is removed,
  the row of the owner never (also not if it equals the default language), an empty translation removes the row of
  the user; `translated_name_is_free` with `load_by_name_in_language` (`TRANSLATION_NAME_USED`)
- `sandbox_named::take_ownership` (new override) moves each standard translation of the old owner, which the new
  owner has not translated, with a logged insert for the new owner and a logged delete of the old row
  (`move_translation`); `sandbox_multi::take_ownership` is unchanged, because values, results and groups have no
  user row per language yet (task 7)
- `load_sql_translations` (`word_by_translations`): the translation rows of all users of an object, the db rec of
  the translation save; `word` adds the plural (`translation_db_fields`, `set_translation`, `translation_from_row`)
- docs: `docs/llm/json_structure.md` section "Translations" under "Words"
- tests: `language_tests` (section "unit translation": import mapper positive and negative, compare, the sys_log
  statement), `word_tests` (sql write of a translation: insert, update, delete, the load of all translations, the
  user row update with the language), `word_write_tests::assert_translations` (add, load in German and English, the
  own translation of usr2 not seen by usr1, the unneeded row of usr2 removed, the owner row kept when it equals the
  default, the name used in the language refused, take_ownership moves the standard, remove),
  `import_write_tests` (the end to end duplicate key test with
  `src/test/resources/import/inconsistency_tests/translation_language_double.json`)

- follow-up 1: `sql_creator::sql_delete_translations` and its call in `sandbox::sql_delete_and_log` (only when the
  standard row is deleted and the class has the language key, so for word, triple and view) with the new function
  parameter `_field_id_<name field>_user` (the change field of the name in the user table); `change` reads the
  language back (`row_mapper`, new `load_by_field_row_and_language` / `load_sql_by_field_row_and_language`, only on
  the `changes` table); tests: `change_log_tests` (subheader "translation sql read") and
  `word_write_tests::assert_translation_delete` (the reserved test word `TEST_ADD_GROUP_PRIME` with a German
  translation of usr1 and of usr2 is deleted, the translations are gone and the log names the language)
- follow-up 2: `import::import_message` (a buffer of the request message in the default language) used by
  `put_json` and `put_json_direct`, which every import entry passes (`import_file::json_file`, `put_upload`, the api
  and the frontend); `put_yaml` creates its own message in the default language already; `import_file.php` is
  unchanged; test: `unit/import_tests` (subheader "language")

## Open

- `word::view_sql` (`word_view_most_used`) still counts the `user_words` rows of all languages: its count join is
  built by the legacy `sql_db::set_join_usr_count_fields` / `select_by_set_id` in `sql_db.php` (not an L2a file);
  either `sql_db` adds the default language to that join, or the function moves to the sql creator, which has no
  public count join setter yet
- MySQL: the `_lan` statements repeat the user and the language placeholder `?` (like the existing `TEXT_USR` where),
  which a positional MySQL execute cannot bind; postgres reuses `$n`
- the change log language is read only by `change::load_by_field_row_and_language`, because `change::FLD_NAMES` is
  also used by `changes_norm` and `changes_big`, which have no `language_id`
- the single object save path (`sandbox::save`, e.g. an api put from a page with `q=de`) still uses the language of
  the request: saving an edited German name as the translation is task 8 (L4b)
- the non-log delete of a standard row (`sandbox::sql_delete` without `LOG`) does not remove the translation rows;
  the production delete `del_exe` always uses the logged delete
- `translation::log_missing` reads the system log once per untranslated name and request (no index on
  `sys_log_text`), and the dedup of `log_msg` holds only for the written entries; fine for the page lists, to be
  watched for a large German list
- the move of a standard translation in `take_ownership` is logged with the new owner as the changing user, not with
  the admin who requested it (`sandbox::set_owner` neither logs the requesting user)
- the uniqueness of a translated name is checked within the words only (triples, formulas and verbs: language 6/7);
  a read-only scan of the L2b data found no German name used twice and no field other than name, description and
  plural, but the German name "Tonne" of "tonne" is the English name of the word "Tonne" of
  `abb-2013-xbrl_fileset-20131231.json`: if that word exists without a German translation when the translation is
  saved, the save refuses it with `TRANSLATION_NAME_USED`; if it is imported later, both are found by the German name
- the missing translation warning has no db test yet (the write test loads only translated names)
- the triple and view loads do not ask for the language yet (`add_language`), L3b

## Changed files

- `src/main/php/cfg/db/sql_creator.php`
- `src/main/php/cfg/sandbox/sandbox.php`
- `src/main/php/cfg/sandbox/sandbox_named.php`
- `src/main/php/cfg/word/word.php`
- `src/main/php/cfg/word/word_list.php`
- `src/main/php/cfg/phrase/phrase.php`, `phrase_list.php`, `term_list.php`
- `src/main/php/cfg/verb/verb_list.php`
- `src/main/php/cfg/language/translation.php`, `translation_list.php` (new)
- `src/main/php/shared/enum/messages.php`, `src/main/php/shared/json_fields.php`,
  `src/main/resources/translations/en.yaml`, `de.yaml` (appended)
- `src/main/php/cfg/log/change.php`
- `src/main/resources/db/setup/postgres/zukunft_structure.sql`, `mysql/zukunft_structure.sql` (`changes.language_id`)
- `docs/llm/json_structure.md` (section "Translations")
- `src/test/php/unit/sql_tests.php`, `word_tests.php`, `word_list_tests.php`, `language_tests.php`
- `src/test/php/unit_write/word_write_tests.php`, `import_write_tests.php`
- `src/test/php/const/files.php` (`IMPORT_TRANSLATION_LANGUAGE_DOUBLE`)
- `src/test/resources/import/inconsistency_tests/translation_language_double.json` (new, hand written input)
- follow-up: `src/main/php/cfg/import/import.php`, `src/test/php/unit/import_tests.php`,
  `src/test/php/unit/change_log_tests.php` (and again `sql_creator.php`, `sandbox.php`, `change.php`,
  `word_write_tests.php`)

## Fixtures the developer's run writes or changes

- new: `db/word/word_by_id_lan`, `word_by_name_lan`, `word_list_by_ids_lan`, `word_list_by_names_lan`,
  `word_by_translations`, the translation insert, update and delete functions `word_*_lan_user` (the field
  pattern decides the exact name), `db/sys_log/sys_log_by_open_text` (each with `_mysql`)
- changed: every user row update of word, triple and view (`*_update_*_user*`, with and without log) with
  `language_id = 1`; `word_changer*`, `word_user_list*`, `word_not_changed*` (and the triple and view ones if
  tested) with the default language; `verb/verb_list_by_phr_id_up/_down` (the sql creator instead of `sql_db`, plus
  the language of `user_triples`); `phrase/phrase_list_related.sql`; the table create of `changes` with
  `language_id` and its foreign key
- follow-up: new `db/log/change_by_field_row_language` (+ `_mysql`); changed: the logged delete of the standard row
  `word/word_delete_log`, `triple/triple_delete_log`, `view/view_delete_log` (+ `_mysql`) with the new parameter
  `_field_id_<name>_user` and the logged delete of the translation rows
