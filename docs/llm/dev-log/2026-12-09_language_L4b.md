# language L4b: the phrase data and the calculator editor in a language (2026-12-09)

Agent L4b of wave 4 of the language plan (`docs/llm/pending.md`, section `## language`, "language 8") and the wave 2
point of the save from a page in another language.

## Request

- `phrase_data::export_json` in the language of the request: the names and descriptions of every phrase, formula and
  source; decide if the opt-out `export_type::EXCL_TRANSLATIONS` stays; the English phraseData api fixtures and the
  use case snapshots do not change; `docs/json_structure.md` says in which language the data is
- the calculator editor shows the translated names: check that the scripts take every shown name from the data and
  change a script only if it builds a name itself
- `update_put` resolves a name in the language of the request
- wave 2 point: a save from a page with `q=de` (api put `controller::put_json` and `update_put`) saves the edited
  texts (name, plural, description) as the translation of the request language: the owner writes the standard row,
  another user an own row; the English row stays; the fields that are the same in every language go to the default
  row; with `sandbox::save_translations`; an import runs in the default language
- tests first: read (the PV installation in German has the German names, in English unchanged) and write (a German
  editor name change is the translation and the English name is unchanged, another user gets an own row, an English
  save is unchanged)

Decisions taken before the first edit:

- the walk and the export of the phrase data run with a message in the default language, and only a last step sets
  the texts of the request language; the reason: the data is a set of objects that refer to each other by name (the
  from and to of a triple, the words and the source of a value, the formula, words and context of a result, the
  expression and the assigned phrases of a formula, the selection, the source placeholder of a description), and the
  loads of the walk read the names in different languages (the phrase view only in the default language, the word
  and triple lists in the language); so the default names are consistent and the last step maps each default name
  to the name in the language at every place where it is used
- the names that the scripts or the import find by their name stay in the default language also in the data of
  another language: the calculator and table keywords (`triples::CALCULATOR_KEYWORDS`, `TABLE_KEYWORDS`,
  `SYSTEM_CALCULATOR`, `CSV_CONTEXT`), the words that the page settings and the scripts name (`words::CONFIDENCE`,
  `CONVERTED`, `EXPECTED`, `phrase_types::PRIOR_NAME`) and the from and to phrases of a kept keyword e.g. `column`
  of `calculator result column`, because the import compares a keyword with `calculator_keywords.json`; their
  description is translated
- a name in the language that another object of the data has (in the default language or in the language) is not
  used, so that a name stays unique within the data; the object keeps its default name
- a triple without given name whose name in the language differs (e.g. by the German verb) gets that name as an
  explicit `name` in the data, because the scripts build the name of a triple without name from the from, the
  English verb name and the to; so the scripts need no change
- the verbs stay in the default language in the data, like the verb names of the page settings
- `export_type::EXCL_TRANSLATIONS` stays: the data has one name per object, the name that the page shows, and the
  translation lists of all languages would make the answer larger and need a query per object
- the words and triples are read in the language with one statement each (`word_list::load_by_ids`,
  `triple_list::load_by_ids`); `formula_list::load_by_ids` and `source_list::load_by_ids` read only the default
  language and belong to other agents, so the formulas and sources of the data are read one by one in the language
  (`load_by_id`) until the lists read the language (reported as a change needed from others)
- the cache key of the phraseData api has the language if it is not the default, so that a German and an English
  page never get the answer of the other
- the save in another language: a new function at the end of the translation section of `sandbox.php`
  (`api_json_in_language`) takes the texts of the api json that differ from the texts that the user has seen in the
  language (own row, else the owner row, else the default) into the translation of the user (`trl_lst`) and replaces
  them in the api json by the texts of the standard row in the default language; then the save runs with a message in
  the default language, so the standard row keeps its texts and the other fields, and `save_translations` at the
  end of `sandbox::save` writes the translation (the owner the standard row, another user an own row); an empty
  text is not taken as a change (clearing a translation from the editor is open)
- `update_put::put` keeps the language of the request in its buffer message (`clone_reset`); a name of a phrase is
  found first in the language (`word::load_by_name`, `triple::load_by_name`, which read the language) and then in
  the default language; the found phrase is reloaded by its id in the default language, so that the generated name
  of a triple is never built from names in the language
- the answer of `update_put` compares with the object as the user has seen it in the language

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `phrase_data.php`, `api/phraseData/index.php`, `docs/json_structure.md` | the walk reads the names in mixed languages, the cache key has no language | the walk in the default language, then the names and descriptions in the language at every reference; the cache key with the language | language 8 |
| `update_put.php`, `controller.php`, `sandbox.php` (new `api_json_in_language` at the end of the translation section) | a German edit overwrites the English row; the put buffer loses the language; a German name is not found | the German texts become the translation of the user, the standard row keeps its texts; the language stays; a name is found in the language | wave 2 point, language 8 |
| `unit_read/phrase_data_read_tests.php`, `unit_write/update_put_write_tests.php` | no test of a language | German phrase data of the PV installation; German save of a word and a triple name and description by the owner and another user | tests first |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/api/phrase_data/*.json` | — | no change | the English data is exported as before (the default language skips the last step) |
| `src/test/resources/db/...` | — | maybe new `*_lan` statement fixtures of a formula or source load by id | generated: the formulas and sources of the German data are read by id in the language |
| the use case and calculator editor snapshots | — | no change | the English pages are unchanged |

## Unexpected changes

## Done / open / changed files

Done:

- tests first: `phrase_data_read_tests::run_language` (German PV installation: German names and descriptions of
  the words, the triples name their phrases by the German names, the results name only phrases of the data; negative:
  no English name of a translated word, `confidence` stays English, the English data has no German name) and
  `update_put_write_tests::run_language` (German rename of a word by the owner is the German name and the English
  name stays; a triple names its word by the German name and its German description is the translation, the English
  description stays; the German name is not found on an English page; another user gets an own German name that the
  owner does not see; an unchanged English save is `unchanged` and the German name stays)
- `phrase_data`: walk and export with a message in the default language, then `in_language` (words, triples and
  formulas and sources by one statement each, see the follow-up) maps every name of the data; fixed names (keywords, their
  phrases, `FIXED_NAMES`), derived names of triples that start with the name of their from, explicit names of triples
  without name, unique names within the data; `EXCL_TRANSLATIONS` stays (reason in `with_ids`)
- `update_put`: the buffer keeps the language (`clone_reset`), `texts_in_language` (public, also used by
  `controller::put_json`), the save of the standard row with a message in the default language, the answer compares
  with the row as seen in the language, a phrase name is found first in the language (`phrase_id_in_language`)
- `controller::put_json`: the same split
- `sandbox::seen_translation`: appended at the end of the translation section
- `docs/json_structure.md`: section "Language"
- the scripts: no change; they take every shown name from the data (a triple without name gets its name in the
  language as `name`, so `generatedName` builds no name of the data); the editor finds options and side results by
  the name of the from, which the derived names keep

Open:

- an empty text sent from a page in another language does not remove the text of that language
- a new object added on a page in another language gets the texts of the page in its standard row
- the editor builds the names of new items with English parts ("option", "side result", "result", "threshold",
  "main", "change"); an own translation of such a triple must keep the pattern
- a triple without own name in the language is found by `update_put` only by its English name or its stored
  translation, not by its generated name in the language (`triple::load_by_name` TODO)
- the source of a reference (`refs`) in the data keeps its English name
- the German phrase data writes each missing translation of a shown name once to the system log (by design of
  `log_missing_translation`), also in the read test

Follow-up (coordinator, after `source_list::load_by_ids` of L4d reads the language):

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `phrase_data.php` (`in_language`), `phrase_data_read_tests.php` (`run_language`) | the sources of the data are read one by one in the language, with a TODO | one `source_list::load_by_ids` in the language, the TODO is removed; the read test checks that the sources without German name keep their English names and that each value names a source of the German data | one statement per part of the data |

Changed files:

- `src/main/php/cfg/export/phrase_data.php`
- `src/main/php/cfg/import/update_put.php`
- `src/main/php/api/controller.php`
- `src/main/php/cfg/sandbox/sandbox.php` (only `seen_translation` appended)
- `docs/json_structure.md`
- `src/test/php/unit_read/phrase_data_read_tests.php`
- `src/test/php/unit_write/update_put_write_tests.php`
- `docs/llm/dev-log/2026-12-09_language_L4b.md`
- `api/phraseData/index.php` has the language in the cache key, written by another agent with the language
  parameter of `db_cache_page::api_key`; kept as it is
