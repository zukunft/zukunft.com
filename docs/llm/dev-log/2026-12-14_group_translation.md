# the descriptions of the values in every language, wave 1: the translations of a group (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

Wave 1 of "### the descriptions of the values in every language" of `docs/llm/pending.md` (section "## language"),
backend only: no json data, no value json and no translated texts.

1. the translation functions of `sandbox` usable by `sandbox_multi` as one shared helper, never a copy: the
   translation section, `import_translations`, `export_translation_list`, `trl_lst`, the helpers that they call and
   the move of the translations by the take of the ownership; a `sandbox` object behaves as before and its sql
   fixtures do not change
2. a `group` imports `json_fields::TRANSLATIONS` (name and description per language code), saves each language as
   the row of that language in its user table (the owner writes the standard translation, another user only a row
   that differs from the standard, like `sandbox::save_translation`), loads its name and description in the language
   of the request and exports its translations
3. `language_id` in `changes_norm` and `changes_big`, without upgrade script (decided by the developer): only the
   class field lists and the two `zukunft_structure.sql`; an existing pod gets the field with its next installation

Every read and write is a named prepared statement or sql function with an sql fixture, every delete is logged.

### Follow-up request of 2026-12-15

"fix the issues 1 to 5" of the review of the uncommitted changes; of this log the issues 2 to 4: the negative plural
test that can pass for the wrong reason, the comments of `a_selected_test` that claim tests of this wave, and the
missing tests of the delete of a translation without name, of a group with more than 16 phrases and of the save,
the move and the take of the ownership in the database; the changes are rows of "Unexpected changes"

### What exists already

- `sandbox.php` has the whole translation code: `import_translations` and `export_translation_list` (protected),
  `load_sql_translations`, `save_translations` with the private `save_translation`, `translated_name_is_free`,
  `add_translated_name_used`, `move_translations`, `move_translation`, the public `translation_object`,
  `seen_translation` and the protected `load_translation_rows` and `owner_id_loaded`
- `sandbox_related.php` is the precedent for code of both sandbox hierarchies: a class with the object as parameter,
  included by `sandbox.php` and `sandbox_multi.php` (the project has no trait, `docs/llm/coding.md`)
- the user tables of a group (`user_groups`, `user_groups_prime`, `user_groups_big`) have the language in their key
  (`group_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE`), and the user row writes of a group use only the default language
  (`sql_creator::and_language`, `docs/llm/dev-log/2026-12-08_language_L3c.md`)
- `group::load_sql_by_id` reads only the standard table, `group::load_sql_user_changes` the default language
- `sql_creator::sql_func_log` sets the language of the log entry only for a sandbox object, not for a group
  (`sandbox_multi::log_object` selects `changes`, `changes_norm` or `changes_big`); `changes` has `language_id`,
  `changes_norm` and `changes_big` do not
- the translated name of a word, triple or formula is checked to be free in its language
  (`translated_name_is_free`); a group has no load by name in a language

### Decisions of this wave

- the shared code is the new class `sandbox_translation` in `src/main/php/cfg/sandbox/sandbox_translation.php`
  with the object as parameter like `sandbox_related`; the functions of `sandbox` stay with the same signature as
  thin calls of it, so its children and its fixtures do not change
- the translation of a group is the user row of its language: `group::sql_common` adds `_lan` to the name and sets
  the language, the insert writes the user and the language, the update and the delete select the row by
  `sql_creator::and_language`, and the change log entry has the language (also in `changes_norm` and `changes_big`)
- the group read in a language joins the row of the user and of the owner in the language like a word
  (`sql_creator::add_language`); the read in the default language is unchanged

### Open questions for the developer

- a translated group name is not checked to be free in its language, because a group has no load by name in a
  language; is a check needed (the given name of a group is unique in the default language)?
- `group::del` removes only the standard row and leaves the user rows of the group (also the translations), which
  is older than this wave; should the logged delete of a group also remove its user rows like `sandbox`?
- `group::load_by_id` in another language than the default now reads with the join of the user row (like a word),
  so the user's own row of the default language is used there as well, while the read in the default language
  still reads only the standard table; should the default language read also show the user's own name?

## State at the hand-over (2026-12-14)

- all three requests are coded; every changed php file passes `php8.4 -l`; no test has been run
- the new group fixtures are written by hand (pg and mysql): `group_prime_by_id_lan`, `group_prime_by_translations`,
  `group_prime_insert_log_user_10_lan`, `group_prime_update_log_user_01_lan`, `group_delete_log_user_lan`; the
  name of a group statement has its extension after `_user` (`group::sql_common`), so `_lan` is last, unlike a
  word (`word_delete_log_lan_user`)
- switched on in `a_selected_test.php`: `change_log_tests`, `sandbox_tests`, `group_tests`, `ref_tests`,
  `value_tests`, `db_setup_tests`, `group_read_tests`, `language_read_tests`
- run `/test/reset_db.php` first (new columns in `changes_norm` and `changes_big`), then `/test/test.php`

## Expected changes

| file | old | new | reason |
|---|---|---|---|
| `sandbox/sandbox_translation.php` (new), `sandbox.php`, `sandbox_multi.php` | the translation code only in `sandbox` | one helper used by `sandbox` and `sandbox_multi` | request 1 |
| `group/group.php`, `db/sql_creator.php` | a group has no translations | import, save, read in the language and export of the translations of a group | request 2 |
| `log/changes_norm.php`, `log/changes_big.php`, both `zukunft_structure.sql` | no language in the change log of a group with more than one phrase | `language_id` like in `changes` | request 3 |

## Changes that the expected changes might cause

| file | old | new | reason |
|---|---|---|---|
| `src/test/resources/db/log/changes_norm_*.sql`, `changes_big_*.sql` (generated) | without `language_id` | with `language_id` and its foreign key | regenerated by the test run from the class field list |
| new fixtures in `src/test/resources/db/group/` (`*_lan*`, `*_translations*`) | - | written by hand from the code of the sql creator | may need an adjustment after the first run |
| `docs/code_test_coverage.md` and the other generated reports | - | the new class and tests | regenerated by the test run |

## Unexpected changes

- follow-up of 2026-12-15 (see "Follow-up request of 2026-12-15" under "Request"):
- `group_tests`: the negative test of a translated plural starts with an empty message and checks that the reported
  text names the field `plural`, because without the reset an error of the import before let it pass
- `a_selected_test`: the comments of `group_read_tests` and `language_read_tests` claimed tests of this wave, which
  neither has; they now say what the tests read
- `group_tests`: `translation_log_field` and `translation_log_text` with a translation without name (the description)
  and with a name, the delete of a translation without name (its own sql function with `_description`) and the insert,
  update and delete of a translation of a group with more than 16 phrases (changes_big); the fixtures of these are
  written by the first run and should be read in the diff
- `group_write_tests::run_translations` for a group with up to four and one with more than 16 phrases: the owner
  saves the standard, another user an own row, then one with only a description, which the removal logs with the
  description, a user who is no admin cannot take over, an admin takes over and removes the standard, and the first
  user is the owner again for the delete test; switched on in `a_selected_test`

## Waves 2 and 3 and the group rules (2026-12-20)

decided by the developer: only the 114 descriptions of `npp_ch_vote.json`, a unique translated group name, the delete of
a group with its user rows, the own name also in the default language, and the owner change is written

- a value of the import json takes `translations`, saved with one read per import list
- a translated group name that another group has is refused with `TRANSLATION_NAME_USED`
- `group::del` removes the own texts with log; a group that another user owns, named or translated is refused with
  `DELETE_IN_USE`, because the group tables have no field `excluded`
- `sandbox_multi::set_owner` writes the owner of a value, result or group; the log names the requesting user
- `value_time::set_value` and the debug id of a time value stopped with a type error
- tests: `group_tests`, `value_tests`, `result_tests`, `json_translation_tests`, the write tests of group, value and result
- open: the questions 1 to 3 of `docs/llm/pending.md`
