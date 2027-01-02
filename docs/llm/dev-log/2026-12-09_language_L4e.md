# language L4e: the formula text in a language (2026-12-09)

Agent L4e of wave 4 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task 7, the bullet on the formula text: the reference text stays id-based; the text shown
  (`formula_map::get_usr_text` with its term list) is built from the names in the language of the request;
  decide what `formula_text`, `resolved_text` and `latex` of a row of another language hold
- the parser of a formula typed in a language: the names are resolved like `load_by_name` in the language,
  so a German name in a German formula gives the same reference text as the English name in an English formula
- the term list loads that the formula text uses read the request language (`term_list.php`)
- the import, save and export of the formula translations; the `has_cfg` of a formula if needed; unit fixtures
  for the load in a language and the translation write; a write test with the language of the change log
- tests first, positive and negative; an English name typed in German resolves only as the fallback of the load

Decisions taken before the first edit:

- a translation row of `user_formulas` holds only the texts that the generic translation code writes:
  `formula_name` and `description`; `formula_text`, `resolved_text` and `latex` stay null:
  - `formula_text` is the reference text with the term ids, which is the same in every language
  - `resolved_text` is derived from the reference text and the term names; a stored copy per language would be
    outdated as soon as a term gets or changes its translation, so the text in a language is built when it is
    shown, from the reference text and the term names in the language
  - `latex` stays in the default language for now; its `\text{}` tokens name the terms, so a latex in a language
    would need the same conversion (open point)
- the stored user text (`formula_map::usr_text`, the db field `resolved_text`) is always the text of the default
  language: the text in a language is only shown (`usr_text_in_language` and the api message), so that a
  save never writes German names into the row of the default language; a user text typed in a language is
  converted to the reference text and the stored user text is then rebuilt from the reference text with the names
  of the default language before the latex is created
- the backend expression gets the language of the conversion (`expression::set_language`), so the terms that a
  conversion reads by name or id are read in that language; the formula sets it from the message of the request;
  the shared expression is not changed
- a verb has no user rows, so the parser finds a verb in a language by its name from the translation file
  (`verb::name_translated`) and a verb without translation by its default name, like the load of a word in a
  language does; the verbs are taken from the system verb list (no change of `cfg/verb/`);
  replaced by the follow-up below: the default name of every verb is the fallback
- no `has_cfg` for a formula: a formula is always exported with its expression, so a formula with only a
  translation is never dropped from the export; the translations are exported by `sandbox_named::export_json`
  (L4a moves it to `sandbox`, the behaviour stays)
- the import of a formula list saves the translations after the formulas, like `triple_list::save_with_cache`;
  inline, because L4d moves the `save_translations` loops to `sandbox_list_named`

### Follow-up request of 2026-12-09

- the developer decided: a load by name in a language first matches the name shown in the language (the
  translation of the user, of the owner, then the default); only if no object has that name in the language,
  the name of the default language is matched; a German name of one object that equals the English name of
  another object finds the translated one; L4d implements this in the sql creator for the single and the list loads
- so an English name of a translated word typed in a German formula is found by the fallback: flip the tests of
  the strict rule in `expression_tests.php` and `formula_write_tests.php::run_translations`; positive: the English
  name typed in German gives the same reference text; the conflict case if the fixtures allow it; negative: a name
  that is neither German nor English is reported as missing
- `expression::verb_id_by_name` follows the same rule: first the verb names in the language, then the default
  verb names, so in German "of" is found as well as "von", and "von" wins if a default name were ever equal;
  `verb_list::names_in_language` of L4d may be used, `cfg/verb/` is not changed
- `src/main/php/cfg/phrase/term_list.php` is not changed any more by L4e (L4d adds a call there)

Decisions of the follow-up:

- `verb_id_by_name` searches `verb_list::names_in_language` of the request language and then of the default
  language, so the language wins by the order of the two searches
- the conflict case is not added: the fixtures have no German verb name that is the English name of another verb
  (checked in `de.yaml` and `en.yaml`), and in the write test a German name of a word that is the English name of
  another test word is most likely rejected by the name check of the translation (`translated_name_is_free` reads
  with `load_by_name_in_language`, which now falls back to the English name); the case needs a term that is added
  after the translation, so a new test word name (see "Open")
- the negative uses `formula_names::SYSTEM_TEST_INVALID_EXP`, whose term "System Test Word Never Added" is never
  added, so it is neither a German nor an English name; the message names it with its delimiters in both languages

### Follow-up 2 of 2026-12-09

- implement the fallback to the default name, which L4e proposed for `term_list`, in memory: keep each term under
  its default name before `translate` and `translate_verbs` set the names in the language; `get_by_name` searches
  the names in the language first and the default names only if nothing is found, so the name in the language
  wins like in the sql rule of L4d; `term_list.php` is an L4e file again
- the same for the backend `phrase_list` (`translate_words` and the `translate_triples` of L4d in `load_by_ids`),
  because a defect travels to every place with the same structure; `phrase_list.php` may be changed for this
  fallback only; if `term_list` and `phrase_list` share a parent with `get_by_name`, the fallback goes there once
- tests, positive and negative: a term or phrase list in German finds a term by its English name; the German name
  wins if it is the English name of another term; a name of no language gives null; the flipped positive of
  `expression_tests` ("of" typed in German) then passes

Decisions of follow-up 2:

- the shared parent is `sandbox_list_named`, which holds `get_by_name`, so the fallback is there once: the private
  array `dft_name_lst` (the objects by their names before the names are set in the language), the protected
  `keep_default_names()`, which the lists call before they set the names, and the fallback in `get_by_name`;
  the array stays empty for every list that is not named in a language, so these lists work as before
- the name in the language also wins if the other object has no translation, like `sql_creator::where_language`
  ("the default name only if no object has a translation with that text"): `name_pos_lst` lets a name that an
  object got by the language win over the same default name of another object, whatever their order in the list;
  without it the term added later would win, e.g. a word "von" over the verb "of" named "von" in German
- only the first `keep_default_names` of a list keeps the names, because `translate_verbs` is also called by
  `translate` after the words have their names in the language; a default-name hit returns the object only if it is
  still in the list
- `term_list::load_by_ids` names the terms in the language after the reload of the details (`load_all`), because
  the reload fills the verbs again with their default names; this was a defect of the first L4e change
- the tests of the term list are in `expression_tests` (the preloaded terms of a conversion), because
  `language_tests.php` is append only and would need new `use` lines; the tests of the lists loaded in German from
  the database are in `formula_write_tests::run_translations`, while the word has its German name

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `formula.php`, `formula_map.php`, `cfg/formula/expression.php` | the user text is converted with the default language only; a translation row gets `last_update` | the conversion reads the names in the language of the request; the text shown in a language is built from the reference text; the stored user text stays in the default language; no `last_update` in a translation row | task 7, formula text |
| `cfg/phrase/term_list.php`, `formula_list.php` | only the words of a term list are named in the language; the formula list reads the default language | the triples, formulas and verbs of a term list are named in the language; `formula_list::load_by_ids` reads the language | the term list loads that the formula text uses |
| `formula_list.php` (`save_with_cache`), tests | the import of a formula list drops the translations | the translations are saved after the formulas | import, save and export of the formula translations |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/formula/formula_by_id_lan*.sql`, `formula_by_name_lan*.sql`, `formula_by_translations*.sql`, `formula_insert_log_*_lan_user*.sql`, `formula_update_log_*_lan_user*.sql`, `formula_delete_log_lan_user*.sql`, `formula_list_by_frm_ids_lan*.sql` | — | new | generated by the new unit tests (`assert_qp`) |
| the system log of the test run | — | a warning per word or triple shown in German without German name | the formula shown in German reads its terms in German, which logs a missing translation like a word page in German |
| `resolved_text` of a formula saved by a request in another language | the text as typed | the text rebuilt from the reference text, without the spaces between the terms | the stored user text is rebuilt in the default language |

## Unexpected changes

| file | old lines | new lines | why |
|---|---|---|---|
| `src/main/php/cfg/formula/expression.php` (`verb_id_by_name`) | in a language only the verb names in the language; the default name finds only a verb without translation | the verb names in the language, then the default verb names (`verb_list::names_in_language`); also for the default language itself | follow-up of 2026-12-09: the default name is the fallback of the load by name in a language |
| `src/test/php/unit/expression_tests.php` (`convert in a language`) | negative: the English "of" typed in German is reported; `verb_id_by_name("of")` in German is zero | positive: the English expression typed in German gives `PARTS_IN_PERCENT_DB`; `verb_id_by_name("of")` in German is the verb "of"; negative: `SYSTEM_TEST_INVALID_EXP` is reported, a word name finds no verb | follow-up of 2026-12-09 |
| `src/test/php/unit_write/formula_write_tests.php` (`run_translations`) | negative: the English name of a word with a German name typed in German is reported | positive: it gives the same reference text; negative: `SYSTEM_TEST_INVALID_EXP` typed in German is reported | follow-up of 2026-12-09 |
| `src/main/php/cfg/formula/formula_list.php` (`save_with_cache`) | the inline loop over the formulas that saves their translations | `$this->save_translations($msg)` of `sandbox_list_named` | changed by L4d, which closes the open point of the inline loop |
| `src/main/php/cfg/sandbox/sandbox_list_named.php` (`dft_name_lst`, `keep_default_names`, `is_name_of_language`, `get_by_default_name`, `name_pos_lst`, `get_by_name`) | `get_by_name` finds an object only by its current name; on the same name the later object wins | a list named in a language also finds an object by its default name if no object has the name in the language; a name in the language wins over the same default name of another object | follow-up 2: the fallback of the load by name in a language for the preloaded lists |
| `src/main/php/cfg/phrase/term_list.php` (`load_by_ids`, `translate`, `translate_verbs`) | the names in the language are set before the reload of the details, which names the verbs again by their default names; the default names are lost | the default names are kept before the names are set in the language; the names in the language after the reload of the details | follow-up 2 |
| `src/main/php/cfg/phrase/phrase_list.php` (`load_by_ids`, `languages` import) | the names in the language are set in every language and the name index is not rebuilt | in another language the default names are kept, then the names are set and the name index is rebuilt | follow-up 2 |
| `src/test/php/unit/expression_tests.php` (`preloaded terms in a language`) | — | a term list in German finds the verb "of" by "of" and "von", not by a name of no language; a word "von" added after the verb is found in English, the verb in German | follow-up 2 |
| `src/test/php/unit_write/formula_write_tests.php` (`run_translations`) | — | a phrase list and a term list loaded in German find the word by its German and English name, not by the name of another word | follow-up 2 |

(the results of the test run are filled after the developer has run the tests)

## Done

- the text shown in a language: `formula_map::usr_text_in_language($msg, $trm_lst)` builds the user text from the
  reference text with an expression in the language of the request; the api message (`json_fields::USR_TEXT`)
  uses it; `usr_text` and `get_usr_text($trm_lst)` stay the text of the database, because a message parameter of
  `get_usr_text` would have to be optional, which coding.md does not allow
- the parser in a language: `expression::set_language` and the backend `conversion_msg()` with the language, so
  the term loads of a conversion (`formula`, `word`, `triple` `load_by_name` and the `load_*` by id) read in the
  language with the fallback of the load; `get_verb_symbol` finds a verb by its name of the translation file
  (`verb_id_by_name`, since the follow-up with every default verb name as the fallback) and `load_verb` names the verb in the
  language; `formula::generate_ref_text` converts in the language of the message (`clone_reset` instead of
  `new user_message($msg->usr)`, which lost the language) and remembers it in `usr_text_lan_id`;
  `check_ref_text` converts in the language of the user text
- the save keeps the default language: `formula::reload_objects` converts in the language of the request and then
  rebuilds the user text from the reference text with the names of the default language
  (`usr_text_to_default_language`) before the latex is created
- a translation row has no `last_update` (`formula_map::db_fields_changed`, `is_translation()` guard)
- the term list in a language: `term_list::load_by_ids` names the words, triples, formulas and verbs in the
  language (`translate`, `translate_by_list`, `translate_verbs`) and marks the name index dirty, which also fixes
  the lookup by a translated word name after the L3 translation of the words
- follow-up 2: a term or phrase list named in a language finds a term also by its default name, but only if no
  term has the name in the language (`sandbox_list_named::keep_default_names` and `get_by_name`), and a name in the
  language wins over the same default name of another term (`name_pos_lst`)
- `formula_list::load_sql` reads the language (`add_language` after `set_name`), `load_by_ids` sets the language
  of the request, the row mapper keeps the language of the request (`clone_reset`)
- `formula_list::save_with_cache` saves the translations after the formulas (first an inline loop, replaced by
  L4d with `sandbox_list_named::save_translations`)
- checked without change: import (`sandbox_named::import_mapper` reads `translations` for a formula), the single
  save (`sandbox::save` calls `save_translations`), the export (`export_translation_list`, unit tested with the
  translations in memory), the delete (`sandbox::sql_delete` removes the rows of the other languages), the change
  of the owner (`move_translations`); no `has_cfg` for a formula, see the decisions
- tests: `unit/formula_tests` (sql read in a language, sql write of a translation, no last update of a
  translation, delete with translations, im- and export of a translation, user text in a language),
  `unit/formula_list_tests` (by ids in a language), `unit/expression_tests` (convert in a language, verb by its
  name in the language and by its default name, the English expression typed in German, a name of no language),
  `unit_write/formula_write_tests::run_translations` (add, change, remove a formula translation with the language
  of the change log, the formula shown in German and English, a German name typed in German, the English name of a
  translated word typed in German found by the fallback, a name of no language reported, the save keeps the
  default language)

## Open

- the latex stays in the default language (its `\text{}` tokens and the "is symbol for" symbols); the latex
  terms of the formula page (`formula::load_latex_terms`) are read by the names of the default language, so the
  German names of the shown expression are not linked in the formula form yet
- the name forms of a verb in a term list (`plural`, `reverse`, `rev_plural`, `frm_name`) stay in the default
  language, so `term_list::get_by_name` still finds a verb by them in another language
- follow-up 2: the default names of the terms that are added to a list after its names have been set in the
  language (e.g. `term_list::load_additional_by_id`, which merges a list loaded in the language, or the preloaded
  phrases of `phrase_list::load_by_ids`) are not kept, so these terms are found only by the name in the language
- follow-up 2: `name_pos_lst_all` (the index with the excluded objects e.g. for the import) does not prefer the
  names in the language; the fallback to the default names works for it as well
- follow-up: the conflict case through the database (a German name of a word equal to the English name of another
  word) has no write test; it needs a test word that is added after the German name of another word, so a new name
  in `word_names`; the unit test of follow-up 2 covers the case for the preloaded terms
- follow-up: `sandbox::translated_name_is_free` checks with `load_by_name_in_language`, which now falls back to
  the default name, so a German name equal to the English name of an untranslated term is most likely rejected;
  its comment "the English fallback name of an object without translation is not checked" (L4a) should be checked
- the formula word (the word with the name of the formula) is not translated together with the formula
- `phrase_list::load_by_ids` (no owner in wave 4) names only the words in the language
- the api message of a formula list in a language converts each formula with its own term reads; a list could
  preload the terms of all formulas in the language with one `term_list::load_by_ids`
- `formula::generate_usr_text` is dead code (the flag `usr_text_dirty` is never set) and converts the wrong way
  (it sets the reference text from the user text); not changed

## Changed files

- `src/main/php/cfg/formula/expression.php`, `formula.php`, `formula_map.php`, `formula_list.php`
- `src/main/php/cfg/phrase/term_list.php`, `phrase_list.php` (follow-up 2, the fallback only)
- `src/main/php/cfg/sandbox/sandbox_list_named.php` (follow-up 2, the fallback only)
- `src/test/php/unit/formula_tests.php`, `formula_list_tests.php`, `expression_tests.php`
- `src/test/php/unit_write/formula_write_tests.php`
- this log
