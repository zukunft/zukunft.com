# translations of the second half of the use cases after the XBRL fileset, wave T7 (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit of this wave, so the tables
below are the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"continue with wave T7", after the report of wave T6 (`2026-12-14_data_translation_T6.md`), whose request lists the
40 home files of `docs/json_findings.md` "translation missing in a main language".

Wave T6 is not committed yet: the developer asked for T7 before the test gate of T6 (decision 5 of T6 planned T7
after it), so the next test run covers both waves. The files of the two waves are disjoint.

### What exists already

- the format, the language rules and the decisions of waves T1 to T6, which this wave follows; the read-only
  scripts `worklist.py`, `trl_check.py`, `trl_lookup.py` and `consistency.py` of wave T6 in the session scratchpad
- the 14 files of the wave are the second half of `USE_CASE_FILES_AFTER_XBRL`: seven pairs of a loss and a gain
  calculator of the start page, education, biased information, disinformation, GDP mismeasurement, black-box AI,
  citizen participation and proprietary software, with 1,220 objects and 176,800 English characters (`worklist.py
  sizes`, names and descriptions; the 156,800 of the T6 log counted without the names)
- the problems and the measures of the seven pairs have their names in the six languages from `solution_prio.json`
  (e.g. "GDP mismeasurement" de "BIP-Fehlmessung", "fluid democracy" de "fließende Demokratie")
- the eleven loss and gain calculators of wave T6 share the template of these files: 175 parts of the T7 files have
  a T6 name ("X label", "X input reach slider", "X row per year hint", ...), 70 of the loss and 105 of the gain
  calculators; the read-only `t6_parts.py` of the session scratchpad writes them with the base replaced by X and the
  pattern of the majority of the T6 files
- no text of a T7 file names a phrase of its partner file or of another file of the wave in a placeholder, so the 14
  files need no chain; all objects have their home in their file
- the tests read no object of the wave in another language; `import_tests` reads the files for the calc validation,
  which a translation does not change; the triples of the problems that `test_triples.php` creates are of
  `solution_prio.json`

### Decisions of the lead

1. the rules of T1 to T6 unchanged, including decision 6 of T6 (a `{source:...}` placeholder names the source in the
   language of the text)
2. one agent per file, all 14 at the same time: each file has at most 15,000 English characters, which one agent
   did in T6 (agent J, 14,800); the work lists are frozen in `wl7/` of the session scratchpad
3. the brief gives every agent the names of the T6 calculators for each part of its file (`t6_parts_loss.md` or
   `t6_parts_gain.md`, from the lesson of T6), the pattern of the majority; on a tie (e.g. "row per year", de
   "Jahreswert" in two T6 files and "pro Jahr" in two) the pattern that the table shows
4. the base names of the 14 files are given by the lead, so that a loss and its gain file agree:
   - "<problem> loss" as in T6: de "Verlust durch <Problem>", it "perdita da", fr "perte due à", es "pérdida por",
     zh "<problem>损失", ar "خسارة بسبب"; like "health loss" (de "Verlust durch Krankheit") the two problems whose
     loss comes from their lack name the lack: "education loss" de "Verlust durch Bildungsmangel" and "citizen
     participation loss" de "Verlust durch fehlende Bürgerbeteiligung"
   - "<measure> gain for <problem>" by the pattern of the T6 brief without article in it, fr, es and ar (e.g. it
     "guadagno da software libero per software proprietario"), as four of the six T6 gain files; the article is
     listed among the names to review of T6, so that a native speaker changes the rule for all gain files at once
   - "<problem> gain calculator" as the T6 gain calculators: de "Rechner für den Gewinn bei <Problem>", it
     "calcolatore del guadagno per", fr "calculateur du gain pour", es "calculadora de la ganancia para", zh
     "<problem>增益计算器", ar "حاسبة الكسب في"
5. after the last agent the lead runs `trl_check.py --all-clash` over the files of T6 and T7, `consistency.py` over
   the 25 loss and gain files and searches the texts for the titles of the calculators in plain words (lesson of T6)

### Agents (wave T7)

| agent | file | objects | English chars |
| --- | --- | --- | --- |
| A | `use_cases/education_loss.json` | 89 | 11,000 |
| B | `use_cases/education_gain.json` | 89 | 14,600 |
| C | `use_cases/biased_information_loss.json` | 87 | 11,600 |
| D | `use_cases/biased_information_gain.json` | 70 | 10,000 |
| E | `use_cases/disinformation_loss.json` | 93 | 12,700 |
| F | `use_cases/disinformation_gain.json` | 88 | 14,100 |
| G | `use_cases/gdp_mismeasurement_loss.json` | 96 | 12,400 |
| H | `use_cases/gdp_mismeasurement_gain.json` | 90 | 15,000 |
| I | `use_cases/black_box_ai_loss.json` | 103 | 13,300 |
| J | `use_cases/black_box_ai_gain.json` | 87 | 12,700 |
| K | `use_cases/citizen_participation_loss.json` | 92 | 12,500 |
| L | `use_cases/citizen_participation_gain.json` | 81 | 12,600 |
| M | `use_cases/proprietary_software_loss.json` | 68 | 10,400 |
| N | `use_cases/proprietary_software_gain.json` | 87 | 13,900 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names and descriptions of the words, triples, formulas and sources of the seven loss and seven gain calculators in de, it, fr, es, zh and ar, the placeholders of the texts with the names of the language | the 14 files of the wave | the loss and gain calculators of the start page show their names, labels and explanations in the language of the page, with the numbers of their placeholders |
| 2 | the open points of the wave: the English texts that look wrong and the names to review | `docs/llm/pending_prio_2.md`, this log | the open points are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | 40 home files (26 after T6) | without the 14 files of this wave | each object has an entry in every main language; the test run regenerates the report |
| the duration of `test/reset_db.php` | | longer | about 7,300 more user rows (1,220 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the English snapshots of the use case pages and their case reports | | unchanged | the page in English shows the English names |
| the html snapshots of a page in another language that shows an object of these files, e.g. a start page that links a loss or gain calculator | English names | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object |
| the system log of the missing translations | the names of these files in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T6 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

## Result

All 14 agents ended; every object of the 14 files has an entry in de, it, fr, es, zh and ar:

| file | translated |
| --- | --- |
| `use_cases/education_loss.json` | 89 of 89 |
| `use_cases/education_gain.json` | 89 of 89 |
| `use_cases/biased_information_loss.json` | 87 of 87 |
| `use_cases/biased_information_gain.json` | 70 of 70 |
| `use_cases/disinformation_loss.json` | 93 of 93 |
| `use_cases/disinformation_gain.json` | 88 of 88 |
| `use_cases/gdp_mismeasurement_loss.json` | 96 of 96 |
| `use_cases/gdp_mismeasurement_gain.json` | 90 of 90 |
| `use_cases/black_box_ai_loss.json` | 103 of 103 |
| `use_cases/black_box_ai_gain.json` | 87 of 87 |
| `use_cases/citizen_participation_loss.json` | 92 of 92 |
| `use_cases/citizen_participation_gain.json` | 81 of 81 |
| `use_cases/proprietary_software_loss.json` | 68 of 68 |
| `use_cases/proprietary_software_gain.json` | 87 of 87 |

The read-only checks of the session scratchpad:
- the json of every file parses; the diff adds 29,922 lines and removes 1,232: the last line of each of the 1,220
  objects, which comes back with a comma, and twelve bracket lines that the diff aligns differently
- `trl_check.py --all-clash` over the 14 files: no E_ issue in the files of the wave and 1,578 placeholders that the
  page of the language finds; the two E_CLASH over all files are the known ones outside the wave (de "Tonne", it
  "e" of `math.json`, see the result of T6); the 15 W_SAME_NAME and 14 W_SAME_DSC are the citation sources and fr
  "Notes"; the files of T6 unchanged without E_ issue
- `worklist.py report`: none of the 28 files of T6 and T7 is left; open are the XBRL fileset and the 11 base data
  files of wave T8
- `consistency.py --t7` over the 25 loss and gain files: every part of a T7 file has the pattern of the majority, the
  differences are the article of the loss against the gain base (ar الخسارة against the construct of كسب, it
  della / del, fr de la / du) and the per year of zh and ar, which the seven T7 loss files build alike from the
  rearranged T6 example; agents E and K aligned their new part "spending share" (es "cuota del gasto"), agents A and
  E their "note other estimates"
- `title_check.py` (new, read-only): the texts that name a calculator or its page in plain words use its name of the
  language; the two hits are the German genitive "des Rechners"
- two names deviate from the table to avoid a clash with the formulas of the start page, "Delphi method loss
  reduction" and "fluid democracy loss reduction" (names to review)

The English texts that look wrong and the names to review are in `pending_prio_2.md` ("English texts and objects
of wave T7 that the translation found wrong", "names of the translation of wave T7 to review").

## Lessons learned

- the table of the parts of the earlier wave, given to every agent, kept 14 parallel agents consistent without a
  harmonization by the lead (T6 needed decision 7); a table built from the data of the done files is more reliable
  than the examples of a brief
- the base names given by the lead let a loss and its gain file name each other in plain words while both are
  translated at the same time
- the agents of the same template found each other's new parts in the files (E and K, A and E) because they ran the
  consistency check themselves; the brief of T8 asks every agent to run it before the report
- `worklist.py list` writes no line of an object (the work lists of T6 got it by a separate step of the lead), so the
  agents of T7 found each object by its name, which works but costs a search per object; the line belongs into the
  script for T8
