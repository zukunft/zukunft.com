# translations of the system data files in the main languages, wave T1 (2026-12-10)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and similar to ' "translations": { "de": { "name": "öffentliche CBAM-Berechnung", ' in
src/main/resources/messages/start_page/problem_global_warming.json add translation of all main languages to all files in
src/main/resources/messages. You can split the job into several agents."

### What exists already

- the format: `docs/llm/json_structure.md` "### Translations"; an entry has `name` and `description` (and `plural` for
  a word), a triple without explicit name, a ref and a view relation only the `description`; a value has no
  `translations` (no import, no language in its user table)
- the main languages are the translation files of `src/main/resources/translations/`: de, it, fr, es, zh, ar (and the
  default en); the order of the entries is the language id of `languages.csv`: de, it, fr, es, zh, ar
- a translated name is unique within its language: for a word, triple and formula within the terms of the language
  (their translations, their English names and the verb names of `translations/<code>.yaml`), for a source, view and
  component within its class (`sandbox::translated_name_is_free`, exact text compare)
- the 136 json files of `src/main/resources/messages` declare about 17,100 names and 9,600 descriptions in the first
  declaration of each object (about 1.49 million characters of English); 288 objects have a German translation only,
  274 of them in `solution_prio.json`, some of them for words whose first declaration is `units.json`
- the German "Tonne" of the word "tonne" (`solution_prio.json`) is the English name of the word "Tonne" of the XBRL
  fileset, which the db setup imports later; found by the new check script, not changed here

### Decisions of the lead

1. waves by import group, each wave its own log file, test gate and commit, each with parallel agents on disjoint
   files (a big file by several agents one after the other):

   | wave | files | English chars |
   | --- | --- | --- |
   | T1 | `files::SYSTEM_DATA_FILES` (this log) | 160,000 |
   | T2 | the `base_data` files, the 13 main problem files and the 13 reasons files of `SAMPLE_VIEW_DATA_FILES` | 193,000 |
   | T3 | the 13 solutions files of `SAMPLE_VIEW_DATA_FILES` | 142,000 |
   | T4 | `USE_CASE_FILES`, `SYSTEM_DATA_APPENDED_FILES`, `BASE_DATA_PATH_FILES`, `FULL_LOAD_FILES` | 124,000 |
   | T5 | `USE_CASE_FILES_APPENDED` | 224,000 |
   | T6, T7 | `USE_CASE_FILES_AFTER_XBRL` | 353,000 |
   | T8 | `BASE_DATA_FILES` (only the full load imports them) | 162,000 |

2. an object gets its translations once: in the declaration that has a `translations` block already (e.g. the German
   entries of `solution_prio.json`), else in its first declaration in the import order of the db setup
   (`sql_db.php`); a re-declaration gets none
3. the XBRL fileset `base_data/abb-2013-xbrl_fileset-20131231.json` is written by `import_convert_xbrl`, so a
   translation by hand would be lost with the next conversion: its translations belong in the converter (the label
   linkbase of a fileset has its languages), recorded in `docs/llm/pending_prio_2.md`
4. a name that stays the same in a language (a symbol, a code, a number, a ticker) gets its entry too, so that the
   system log of the missing translations lists only the real gaps; a `plural` only where the English word has one
5. the same language rules as the ui translation files (`docs/llm/dev-log/2026-12-09_four_ui_languages.md`): standard
   German with ß, the formal address (Sie, Lei, vous, usted, 您), Simplified Chinese, Modern Standard Arabic, the
   domain nouns as in `translations/<code>.yaml`; German nouns upper case, Italian, French and Spanish names lower case
   unless a proper noun or acronym (like the English rule)
6. the agents change the files with the Edit tool only; a read-only check script of the lead
   (`trl_check.php` in the session scratchpad) compares each file with git HEAD (only added `translations` blocks and
   the comma of the line before), the languages and fields per class, and the uniqueness of the names per language
   against all files

### Agents (wave T1)

work lists of at most 14,000 English characters per agent; one lane per file group, the chunks of a lane one after the
other: `system_views.json` (4 chunks), `units.json` (3), `solution_prio.json` (2), `currencies.json` (2),
`companies.json` (1), the small system files `sources`, `scaling`, `time_definition`, `base_phrases`, `base_views` (1)
and `country`, `countries`, `currency`, `company`, `zurich_htp_impact` (1); `assigned_views.json` has no text to
translate

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names and descriptions of the system views and components in de, it, fr, es, zh, ar | `system_views.json`, `base_views.json` | the editors and the pages of the system show the view and component names in the page language |
| 2 | the names, descriptions and plurals of the words, triples, formulas, sources and refs of the system data in the six languages, the German-only entries completed | `sources.json`, `units.json`, `scaling.json`, `time_definition.json`, `base_phrases.json`, `solution_prio.json`, `system_unit_test_data/country.json`, `countries.json`, `currency.json`, `currencies.json`, `company.json`, `companies.json`, `zurich_htp_impact.json` | the start page, the units and the test phrases have their names in every main language |
| 3 | the gaps of the request: the XBRL fileset by its converter and the descriptions of the values | `docs/llm/pending_prio_2.md` | the open translations are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object (`sandbox_named::export_json`), so the developer regenerates them |
| the html snapshots of a page in another language, e.g. `use_cases/start_page_details_de.html` and the pinned views | English view, component and phrase names | the names of the page language | the pages translate by the user rows of the language |
| the duration of `test/reset_db.php` | | longer | about 11,800 more user rows (1,960 objects in six languages, the standard translations) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the system log of the missing translations | the names of these files in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of `country.json`, `zurich_htp_impact.json` and the symbol triples of `units.json`, e.g. `{ "name": "k" },` | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | a translations block cannot be added without moving the closing bracket; a one-line object of several hundred characters would be unreadable |
| `solution_prio.json` "EUR per person year", "potential gain and initial effort" | German entry with the description only | with the German name "EUR pro Personenjahr", "potenzieller Gewinn und Anfangsaufwand" | the three other triples of the pending point "five explicit English triple names" have a German name, and the five other languages got one |
| `docs/llm/pending.md` the five explicit English triple names | their English name is removed later | their translated names go with it | a triple without explicit name gets its name in a language from its translated parts |
| `system_unit_test_data/zurich_htp_impact.json` "impact factor on HTP" | `"name": ""` | the description in the six languages only | an empty name is no explicit name, so the triple gets no translated name |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/php/unit/import_tests.php` "the views and components of system_views.json are repeated unchanged" | compares the whole object of `system_views.json` with its repeat in `calculator_views.json` | without the translations of the `system_views.json` object | the test reported "Calculator, phrase title, table with related columns", which differ only by the new translations; a repeat keeps its translations in the first declaration (decision 2), and the import keeps the translations of a language that a repeat does not name (`sandbox::save_translations`), so the repeat stays without them; a repeat with own translations is still reported |

| `src/test/php/unit_write/word_list_write_tests.php` "... so the second word keeps its name" | the seed word "city" in German is "city" | "Stadt" (`CITY_DE`), the German standard of `base_phrases.json` | the test reads the seed word in German, which has its standard translation since this wave; the refused translation still leaves the name unchanged |
| `src/test/php/unit_write/a_selected_test.php` | `word_list_write_tests` off | on | the next `test/test_part.php` covers the changed test |

Open point: the same step ("the translations of a word list are saved") took 21.3 s of 0.2 s, all of it reading the
database. Saving a translated name checks it by `word_by_name_lan`, `triple_by_name_lan` and `formula_by_name_lan`,
whose `user_*` joins have their primary key index; if the step was faster before this wave (an earlier test log), the
developer runs `EXPLAIN ANALYZE` of these prepared statements with the parameters of the test, because a slower check
gets worse with every wave.

Lessons learned:
- a test that compares a repeated object with its first declaration must leave out the translations, because they are
  only in the first declaration; the plan named the api fixtures, but not the checks of the import files
- a db test that reads a seed object in another language gets its seed translation since this wave, so its expected
  value is the translation, e.g. "Stadt" for "city"; the next waves give more seed objects a translation, so such a
  test better uses a test object of its own

