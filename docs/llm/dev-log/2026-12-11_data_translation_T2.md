# translations of the sample data files in the main languages, wave T2 (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and similar to ' "translations": { "de": { "name": "öffentliche CBAM-Berechnung", ' in
src/main/resources/messages/start_page/problem_global_warming.json add translation of all main languages to all files in
src/main/resources/messages. You can split the job into several agents."

The same request as wave T1 (`2026-12-10_data_translation_T1.md`), which is committed, so this request continues with
the next wave of its plan.

### What exists already

- the plan, the format and the decisions 1 to 6 of wave T1 (`2026-12-10_data_translation_T1.md` "Decisions of the
  lead"); this wave follows them unchanged
- the files of this wave are the first 37 of `files::SAMPLE_VIEW_DATA_FILES`: the 11 `base_data` files, the 13 main
  problem files and the 13 reasons files of `start_page`; the 13 solutions files are wave T3
- 1,727 objects to translate (604 words, 842 triples, 77 formulas, 204 sources) with about 192,000 English characters;
  14 of them have a German entry already (e.g. "public CBAM calculation"), which stays unchanged
- the XBRL fileset `base_data/abb-2013-xbrl_fileset-20131231.json` is not part of this wave (decision 3 of T1)

### Decisions of the lead

1. the T1 rules unchanged: the six languages in the order de, it, fr, es, zh, ar; the translations block in the
   first declaration in import order; the Edit tool only; the read-only check `trl_check.php` of the session
   scratchpad; a number in the convention of the language as in T1 (de, it "10.000", fr, es "10 000", zh, ar
   "10,000", the decimal comma in de, it, fr, es)
2. a source name that is a citation (authors and year, e.g. "Rennert et al. (2022)", the title of a publication or a
   web page, an abbreviation like "QS") stays unchanged in every language, because a source is found by its citation;
   it gets its entry with the unchanged name (decision 4 of T1); a source name that only describes the source (e.g.
   "Swiss Federal Chancellery, popular vote of 26 September 2021") is translated; the description is always
   translated
3. the known clashes of T1 (`later_waves_notes.md` of the scratchpad) go into the brief of the agents, e.g. the word
   "Earth" of `base_data/global_warming.json` next to the units word "earth"
4. (taken during the wave) a description that only a re-declaration has: 101 objects of the T1 and T2 files have their
   home declaration with the name only and their English description in a later file (e.g. "disease": home
   `base_data/population.json`, description `base_data/health.json`), so the work lists asked no description; the
   translated description goes into the home translations block without an English description there, because
   `translation_list::import_mapper` reads each language entry on its own; the text is the one of the last
   re-declaration, which the import writes last (none of the 101 has differing descriptions); the work list script of
   the later waves marks such a description
5. (taken during the wave) the column and sort triples of the 13 reasons files get one pattern, the one of 10 files,
   e.g. "Spalte Ursache der Ursachen der Marktmacht", "Sortierung der Ursachen der Marktmacht numerisch absteigend nach
   potenziellem Verlust in EUR"; the lead changed the three triples of `problem_biased_information_reasons.json`,
   `problem_global_warming_reasons.json` and `problem_proprietary_software_reasons.json` in all six languages; the
   name "<problem> reason" keeps the German compound of a one-noun problem ("Armutsursache") and the genitive of the
   others ("Ursache der Marktmacht"), because a German compound of several words is no common name

### Agents (wave T2)

one agent per work list of at most about 15,000 English characters, all on disjoint files at the same time; the two
chunks of `problem_global_warming.json` one after the other

| agent | files | English chars |
| --- | --- | --- |
| 1, then 2 | `problem_global_warming.json` chunk 1, chunk 2 | 13,900, 9,100 |
| 3 | `problem_global_warming_reasons.json` | 14,200 |
| 4 | the 12 other main problem files | 8,800 |
| 5 | `problem_biased_information_reasons.json` | 11,600 |
| 6 | `problem_black_box_ai_reasons.json` | 10,600 |
| 7 | `problem_gdp_mismeasurement_reasons.json` | 10,400 |
| 8 | `problem_wealth_concentration_reasons.json` | 11,200 |
| 9 | `problem_education_reasons.json` | 9,400 |
| 16 | `problem_proprietary_software_reasons.json` | 9,200 |
| 10 | `problem_populism_reasons.json`, `problem_poverty_reasons.json` | 14,500 |
| 11 | `problem_citizen_participation_reasons.json`, `problem_disinformation_reasons.json` | 15,000 |
| 12 | `problem_health_reasons.json`, `problem_market_power_reasons.json` | 16,500 |
| 13 | `base_data/GDP`, `global_warming`, `health`, `population`, `populism` | 10,400 |
| 14 | `base_data/education`, `poverty`, `math_propagation_of_uncertainty` | 15,000 |
| 15 | `base_data/zurich`, `zh_city`, `zh_canton` | 12,600 |
| 17 | the descriptions of decision 4 in the homes of the T1 and T2 files | 8,400 |

### Follow-up request of 2026-12-11

"see /docs/llm/coding.md and try to fix 'ERROR internal src/main/php/cfg/import/import_file: import of
.../base_data/health.json failed due to The translation "QALY (formula)" to it is not saved, because ""QALY (formula)"
(word_id 1204) for user 1 (zukunft.com system)" already has this name in it; please use another name. ERROR internal
src/main/php/cfg/import/import_file: import of .../start_page/problem_global_warming.json failed due to The translation
"nucleare" to it is not saved, because ""nucleare" (word_id 880) for user 1 (zukunft.com system)" already has
this name in it; please use another name.'"

What the lead found (word ids from the snapshot `src/test/resources/unit/word/list.csv` of the run):
- word 1204 "QALY (formula)" is the word of the formula "QALY (formula)" (phrase type formula link), which every
  formula has with its own name; `sandbox::translated_name_is_free` checks a formula name also within the words and so
  finds the word of the formula itself, as soon as a translation is the English name ("formula" is Italian too); a
  code defect: the word of a formula is the formula (`term::load_word_by_id`), and any other formula with the name is
  found by the check of the formulas anyway
- word 880 "nucleare" is the key of the Italian pinned view of `config.yaml` (startup > pinned views > nucleare, the url
  name of the page), which the import of the config creates as a word; the translation clashes with a real other
  object, so the data takes another name
- a read-only compare of all translated names of the messages files with the default names of the snapshot finds one
  more of the same kind, which the next import would report: the T3 word "testing" has it "test", the word of the
  `config.yaml` key `test`; the German "Tonne" of "tonne" is the known clash of T1 (`pending_prio_2.md`)

Decisions:
1. `sandbox::translated_name_is_free` ignores a word of the type formula link, because it is the formula itself and
   the check of the formulas finds another formula of the name; the condition moves into a public function, so a unit
   test can check it without database (tests first: the word of a formula is not another object, a normal word is)
2. the Italian names: "nuclear" "nucleare (aggettivo)" (as "medico (aggettivo)" of T3), "testing" "testing", the
   established Italian loanword of software testing, which is the English name of the object itself
3. the read-only translation check of the waves also compares with the default names of the snapshot, so that a word
   of `config.yaml` or of the code is found before the import (a note for the next wave, no project file)

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names, plurals and descriptions of the words, triples and formulas and the sources of the sample data in de, it, fr, es, zh, ar | the 11 `base_data` files of `SAMPLE_VIEW_DATA_FILES` | the sample pages of Zurich, GDP, the global problems and the propagation of uncertainty show their phrases in the page language |
| 2 | the same for the 13 global problems of the start page and their reasons, the 14 German-only entries completed | the 13 `start_page/problem_*.json` and the 13 `start_page/problem_*_reasons.json` | the problem table and the problem pages of the start page have their names and explanations in every main language |
| 3 | the open points of the wave | `docs/llm/pending_prio_2.md`, this log | the texts that look wrong in English and the clashes are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the html snapshots of a page in another language, e.g. `use_cases/start_page_details_de.html`, the pinned views and the static start pages | English names of the problems, reasons and phrases | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object, so the developer regenerates them |
| a db test that reads a seed object of these files in another language | the English name | its translation | lesson of T1, e.g. "Stadt" for "city"; the expected value becomes the translation or the test uses an object of its own |
| the duration of `test/reset_db.php` | | longer | about 10,400 more user rows (1,727 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `solution_prio.json`, `system_unit_test_data/companies.json`, `system_unit_test_data/zurich_htp_impact.json` (wave T1) | the translations of 36 objects without description | with the translated description of their re-declaration | decision 4: the gap was in the work lists of T1 too, e.g. "one" (home `solution_prio.json`, description `units.json`) |
| `start_page/problem_biased_information_reasons.json`, `problem_global_warming_reasons.json`, `problem_proprietary_software_reasons.json` | the column and sort triples named with a colon or in brackets | the pattern of the other 10 reasons files | decision 5 |
| `src/test/php/unit_write/a_selected_test.php` | `import_tests` off | on | the next `test/test_part.php` checks the import files with their translations (the repeat check of T1) |
| `src/main/php/cfg/sandbox/sandbox.php` `translated_name_is_free` | a word found by the translated name is another object unless it is this object | the new public `is_other_object_with_name` also skips a word of the type formula link | follow-up 2026-12-11 decision 1: the Italian "QALY (formula)" of the formula "QALY (formula)" clashed with the word of the formula |
| `src/test/php/unit/language_tests.php` `run_translation_other_objects` | | the word of a formula is no other object with the name, a normal word is | follow-up decision 1, tests first |
| `src/test/php/unit_write/a_selected_test.php` | `language_tests` off | on, with its `use` | the next `test/test_part.php` runs the new unit test |
| `start_page/problem_global_warming.json` "nuclear" | it "nucleare" | "nucleare (aggettivo)" | follow-up decision 2: the word "nucleare" of the `config.yaml` key of the Italian pinned view |
| `start_page/problem_black_box_ai_solutions.json` "testing" (wave T3) | it "test" | "testing" | follow-up decision 2: the word "test" of the `config.yaml` key `test` |

Result of the wave before the test run: the 37 files have all 1,727 objects in the six languages and the 101
descriptions of decision 4 (40 files changed); the check of the lead over all files reports no new issue: the
E_NAME_USED of the German "Tonne" is the one of T1, the 217 E_OLD_TRL are the added descriptions of decision 4 (a
compare with git HEAD shows that each existing entry is unchanged apart from the added description), the 25 W_HOME are
the German entries of `solution_prio.json` of T1, the 8 W_SAME_DSC are the descriptions of the sources "Barnett Ceci
2002" and "Nordhaus (2015) Climate Clubs", which are a citation only; the open points are in `pending_prio_2.md`
"English texts and objects of the sample data that the translation found wrong" and "names of the translation of wave
T2 to review"; the tests that read a seed object in German (`phrase_list_read_tests`: "Populismus", "potenzieller
Verlust") read objects of `solution_prio.json`, whose translations this wave does not change

Lessons learned:
- the work list must take the description of any declaration, not only of the first one; the same English word can
  have another meaning in a later file, so the gap check also finds the words with two meanings
- the agents of parallel files choose different patterns for the same structure (here the column and sort triples):
  the brief of a wave with repeated structures names the pattern of the first finished file, or one agent does the
  repeated structures of all files
- follow-up of 2026-12-11: the check of the messages files cannot see the words that the import creates from
  `config.yaml` (e.g. the key "nucleare" of a pinned view) or from the code, nor the word that every formula has with
  its name; the snapshot `list.csv` of the last test run holds them all, so a compare with it finds such a clash
  before the import
