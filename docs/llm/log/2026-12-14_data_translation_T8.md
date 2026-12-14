# translations of the base data of the sciences, wave T8 (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit of this wave, so the tables
below are the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '## translation missing in a main language'", with the main data part of
`docs/json_findings.md`: the eleven files of `BASE_DATA_FILES` (accounting, biology, chemistry, economics,
engineering, geology, math, meteorology, physics, psychology, sociology) and the XBRL fileset
`base_data/abb-2013-xbrl_fileset-20131231.json`.

Two decisions of the developer before the first edit:
- T8 starts now, before the test gate and the commit of waves T6 and T7 (decision 5 of T6 and the wave rule plan
  each wave after the commit of the one before); the files of the three waves are disjoint, so the next test run
  covers all three
- the XBRL fileset stays pending with its converter (decision 3 of T1, `pending_prio_2.md` "the translations of the
  import data that no json file can hold")

### What exists already

- the format, the language rules and the decisions of waves T1 to T7, which this wave follows; the read-only
  scripts `worklist.py`, `trl_check.py` and `trl_lookup.py` of the session scratchpad
- the eleven files have 1,926 objects without translation and 162,500 English characters (names and descriptions):
  math 232 objects (23,500), physics 320 (35,400), chemistry 140 (9,600), biology 144 (9,300), engineering 110
  (7,000), economics 137 (13,600), geology 174 (11,900), meteorology 164 (12,600), sociology 159 (11,600),
  psychology 166 (14,500), accounting 180 (13,700); no object of the files has a translation yet, no word has a
  plural
- 142 formulas are named "definition of X"; `units.json` has the pattern: "definition of joule" de "Definition des
  Joule", it "definizione del joule", fr "définition du joule", es "definición del julio", zh "焦耳的定义", ar "تعريف
  الجول"
- unlike the calculators of T6 and T7, the texts have no placeholders, but the files share words: 42 words of one
  file are part of an explicit triple name of another file of the wave, e.g. "equation" (math) in eight names of
  four files and "psychology", whose home is `sociology.json`, in fourteen names of `psychology.json`
- the fields mathematics, physics and accounting and the words "constant", "law" and "science" have their names
  from earlier waves (e.g. physics de "Physik", accounting de "Rechnungswesen")
- the only E_CLASH of the files is the word "e" (Euler's number) of `math.json`, whose English name is the Italian
  name of the verb "and"; the word "E" (energy) of `physics.json` does not clash, because the names are compared
  exactly
- 51 words that the eleven files re-declare have their home in the XBRL fileset (28 of them in `accounting.json`,
  e.g. "goodwill", "retained earnings"), so they stay with the converter
- three objects have their English description only in a re-declaration of another file: "B" (math), "magnification"
  (physics) and "empirical" (chemistry)
- the files are imported only by the test import of the full load (`all_unit_write_tests::import_test_files`); no
  test reads an object of the files in another language

### Decisions of the lead

1. the rules of T1 to T7 unchanged: a symbol, a code or a citation keeps its text in an entry of every language
   (decision 4 of T1), the translations in the home declaration only (decision 2 of T1), a description that only a
   re-declaration gives is translated into the home declaration
2. one agent per work list of at most about 12,000 English characters, all files at the same time; math in two and
   physics in three work lists, one agent after the other (decision 5 of T5); the work lists are frozen in `wl8/` of
   the session scratchpad with the line of each home declaration (lesson of T7), and the first list of a chain covers
   the end of the file, so that its edits do not move the lines of the later lists
3. the names of the fields and of the words that the explicit names of several files share are given by the lead, so
   that the home agent and the agents of the other files write the same name at the same time:
   - biology de "Biologie", it "biologia", fr "biologie", es "biología", zh "生物学", ar "علم الأحياء"; chemistry
     "Chemie", "chimica", "chimie", "química", "化学", "كيمياء"; economics "Volkswirtschaftslehre", "scienze
     economiche", "sciences économiques", "ciencias económicas", "经济学", "علم الاقتصاد" (it "economia", fr
     "économie", es "economía" and ar "اقتصاد" are the names of "economy"); engineering "Ingenieurwesen",
     "ingegneria", "ingénierie", "ingeniería", "工程学", "هندسة"; geology "Geologie", "geologia", "géologie",
     "geología", "地质学", "جيولوجيا"; meteorology "Meteorologie", "meteorologia", "météorologie", "meteorología",
     "气象学", "علم الأرصاد الجوية"; psychology "Psychologie", "psicologia", "psychologie", "psicología", "心理学",
     "علم النفس"; sociology "Soziologie", "sociologia", "sociologie", "sociología", "社会学", "علم الاجتماع"
   - equation "Gleichung", "equazione", "équation", "ecuación", "方程", "معادلة"; theory "Theorie", "teoria",
     "théorie", "teoría", "理论", "نظرية"; pressure "Druck", "pressione", "pression", "presión", "压强", "ضغط"; formula
     "Formel", "formula", "formule", "fórmula", "公式", "صيغة رياضية" (ar "صيغة" is the name of "format"); principle
     "Prinzip", "principio", "principe", "principio", "原理", "مبدأ"; moment "Moment", "momento", "moment", "momento",
     "矩", "عزم"; force "Kraft", "forza", "force", "fuerza", "力", "قوة"; wave "Welle", "onda", "onde", "onda", "波",
     "موجة"
4. "definition of X" by the pattern of `units.json`: de "Definition des / der X" or "Definition von X", it
   "definizione del / della / di X", fr "définition du / de la / de X", es "definición del / de la / de X", zh
   "X的定义", ar "تعريف X"
5. the word "e" (Euler's number) is it "numero di Nepero" and keeps "e" in the other languages, which removes the
   E_CLASH with the Italian verb "e"
6. the sources: "CODATA 2018", "Wunderlich 1868" and "Tjio and Levan 1956" keep their name (an acronym and two
   citations); "<field> reference data" is de "Referenzdaten der <Feld>", it "dati di riferimento di <campo>", fr
   "données de référence de <domaine>", es "datos de referencia de <campo>", zh "<field>参考数据", ar "بيانات
   مرجعية في <field>", with the name of the field from decision 3
7. after the last agent the lead runs `trl_check.py --all-clash` over the eleven files and checks the names of
   decisions 3 to 6 in the explicit names of all files

### Agents (wave T8)

| chain | file | work lists, one after the other | objects | English chars |
| --- | --- | --- | --- | --- |
| A | `math.json` | 1, 2 | 232 | 23,500 |
| B | `physics.json` | 1, 2, 3 | 320 | 35,400 |
| C | `chemistry.json` | 1 | 140 | 9,600 |
| D | `biology.json` | 1 | 144 | 9,300 |
| E | `engineering.json` | 1 | 110 | 7,000 |
| F | `economics.json` | 1 | 137 | 13,600 |
| G | `geology.json` | 1 | 174 | 11,900 |
| H | `meteorology.json` | 1 | 164 | 12,600 |
| I | `sociology.json` | 1 | 159 | 11,600 |
| J | `psychology.json` | 1 | 166 | 14,500 |
| K | `accounting.json` | 1 | 180 | 13,700 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names and descriptions of the words, triples, formulas and sources of the eleven sciences in de, it, fr, es, zh and ar | the eleven files of `BASE_DATA_FILES` | the words, formulas and sources of the sciences show their names and explanations in the language of the page |
| 2 | the open points of the wave: the English texts that look wrong, the names to review and the number of words that stay with the XBRL converter | `docs/llm/pending_prio_2.md`, this log | the open points are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | the eleven files and the XBRL fileset | only the XBRL fileset | each object of the eleven files has an entry in every main language; the test run regenerates the report |
| `docs/json_findings.md` "name of two objects in one language" | | unchanged | the Italian name of "e" is no longer the verb "e"; a new name of a language is checked against all names by `trl_check.py` |
| the duration of the full load | | longer | about 11,600 more user rows (1,926 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, and the files are not part of the db setup |
| the html snapshots and the api fixtures | | unchanged | no test reads an object of the files |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T7 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
