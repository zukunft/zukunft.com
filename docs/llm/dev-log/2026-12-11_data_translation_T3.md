# translations of the solutions of the global problems in the main languages, wave T3 (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and continue with the similar to ' "translations": { "de": { "name": "öffentliche
CBAM-Berechnung", ' in src/main/resources/messages/start_page/problem_global_warming.json add translation of all main
languages to all files in src/main/resources/messages. You can split the job into several agents."

The next wave of the plan of wave T1 (`2026-12-10_data_translation_T1.md` "Decisions of the lead").

### What exists already

- the plan, the format and the decisions of T1 and T2 (`2026-12-11_data_translation_T2.md`); this wave follows them
- wave T2 is not yet tested nor committed, so this wave corrects T2 names in place (decision 2) instead of in a later
  wave; if the test run of T2 shows a problem of the format, e.g. of a translated description without an English one
  (decision 4 of T2), this wave follows the fix
- the files of this wave are the 13 `start_page/problem_*_solutions.json` of `files::SAMPLE_VIEW_DATA_FILES`
- 1,750 objects to translate (446 words, 1,064 triples, 14 formulas, 226 sources) with about 142,000 English
  characters; none has a translation yet; 48 of them have their English description only in a re-declaration of a
  later file (decision 4 of T2, marked by the work list script)
- the 13 files share their structure: 444 qualifier triples "<measure> (<problem> solution)", the triple
  "<problem> solution" (whose "global warming solution" T2 translated in `problem_global_warming_reasons.json`) and
  the column and sort triples of the solutions table

### Decisions of the lead

1. one pattern for the repeated structures, fixed in the brief before the agents start (lesson of T2): the name
   "<problem> solution" takes the preposition that a native speaker uses for a solution: "to" for a harm (de "Lösung
   gegen Armut", it "soluzione alla povertà", fr "solution à la pauvreté", es "solución a la pobreza") and "for" for
   the three goods education, health and citizen participation (de "Lösung für die Bildung", it "per", fr "pour", es
   "para"); zh "<problem>解决方案" and ar "حل <problem>" as the reason names of T2; a German compound like
   "Blackbox-KI-Lösung" is avoided because it reads as a solution that is a black-box AI; the qualifier "(<problem>
   solution)" is this name in brackets; the column and sort triples follow the pattern of the reasons tables (decision
   5 of T2), e.g. "Spalte potenzieller Gewinn in htp der Lösungen gegen Marktmacht", "Sortierung der Lösungen gegen
   Marktmacht numerisch absteigend nach potenziellem Gewinn in htp"; the table of the 13 names is in the brief of the
   agents
2. the T2 name "global warming solution" with the literal "of" ("Lösung der globalen Erwärmung", "solution du
   réchauffement climatique") and its three qualifiers and four descriptions follow decision 1; the zh and ar names
   of the two table triples "<problem> reason columns potential loss in EUR" and "<problem> reason sort numeric
   descending of potential loss in EUR" differ between the 13 reasons files of T2 (five zh and three ar forms, e.g.
   "以EUR计", "潜在损失（EUR）", "以欧元计"), so the agent of each problem aligns them to one form, e.g. "贫困成因的以 EUR
   计潜在损失列", "فرز تنازلي رقمي لمسببات الفقر حسب الخسارة المحتملة بـ EUR"
3. the measure of a qualifier triple "<measure> (<problem> solution)" takes the translation that the measure has
   already (mostly in the main problem file of T2), so that the measure has the same name in the problem table and in
   the solutions table
4. the rules of T1 and T2 unchanged: six languages de, it, fr, es, zh, ar; the Edit tool only; the read-only check
   `trl_check.php` and the lookup `trl_lookup.php` of the session scratchpad; a citation as source name stays
   unchanged

### Agents (wave T3)

one agent per work list of at most about 16,000 English characters, all on disjoint files at the same time; each
agent also aligns the two table names of the reasons file of its problem(s) (decision 2), agent 1 also the global
warming names of T2 in `problem_global_warming_reasons.json` and `problem_global_warming.json`

| agent | files | English chars |
| --- | --- | --- |
| 1 | `problem_global_warming_solutions.json`, `problem_education_solutions.json` | 16,500 |
| 2 | `problem_populism_solutions.json` | 15,900 |
| 3 | `problem_poverty_solutions.json` | 13,400 |
| 4 | `problem_biased_information_solutions.json` | 15,000 |
| 5 | `problem_black_box_ai_solutions.json` | 13,700 |
| 6 | `problem_citizen_participation_solutions.json`, `problem_disinformation_solutions.json` | 15,900 |
| 7 | `problem_gdp_mismeasurement_solutions.json` | 11,400 |
| 8 | `problem_health_solutions.json` | 9,800 |
| 9 | `problem_market_power_solutions.json` | 9,400 |
| 10 | `problem_proprietary_software_solutions.json` | 9,600 |
| 11 | `problem_wealth_concentration_solutions.json` | 11,300 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names, plurals and descriptions of the words, triples and formulas and the sources of the solutions in de, it, fr, es, zh, ar, with the descriptions that only a re-declaration has | the 13 `start_page/problem_*_solutions.json` | the solutions tables and pages of the start page have their names and explanations in every main language |
| 2 | one name pattern for the solution, its qualifier and the column and sort triples in all 13 files | the same files | the 13 solutions tables read alike in each language |
| 3 | the T2 names of the global warming solution and the zh and ar names of the two reasons table triples follow decisions 1 and 2 | the 13 `start_page/problem_*_reasons.json`, `start_page/problem_global_warming.json` | the solution reads alike in the problem, reasons and solutions tables, and the 13 reasons tables read alike in zh and ar |
| 4 | the open points of the wave | `docs/llm/pending_prio_2.md`, this log | the texts that look wrong in English and the names to review are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the html snapshots of a page in another language, e.g. the solutions of a problem in German | English names of the solutions | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object |
| the duration of `test/reset_db.php` | | longer | about 10,500 more user rows (1,750 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 and T2 |
| the zh and ar names of the reasons tables | e.g. "贫困成因的以 EUR 计的潜在损失列" | "贫困成因的以 EUR 计潜在损失列" | decision 2; a test that expects a zh or ar reasons column name follows |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

## Result

All 1,750 objects of the 13 solutions files have names and descriptions in de, it, fr, es, zh and ar, including the
48 descriptions that only a later re-declaration has (decision 4 of T2). The agents aligned the zh and ar names of
the reasons tables in 8 of the 13 reasons files (5 had the form already) and the T2 names of the global warming
solution. The lead aligned four names between the agents after the wave: the qualifiers of "data portability" and
"antitrust enforcement" in the proprietary software file follow their home in the market power file, the ar
qualifier of "conditional cash transfers" in the education file follows its home in the poverty file, the zh
qualifier of "red teaming" in the black-box AI file follows its home in the biased information file, and the zh name
of "reference" is "引用", the domain noun of `zh.yaml`, since "citation" took "引文". The follow-up of T2 of the same
day changed the Italian "test" of "testing" in the black-box AI file to "testing", because "test" is the word of a
`config.yaml` key. The read-only checks of the session scratchpad find:
- `trl_check.php` over the 27 changed files: no E_ issue but the known E_OLD_TRL of "deadweight loss" (a description
  that T2 added to a German entry of git HEAD); over all files only the known E_NAME_USED of "tonne" / "Tonne" of T1
- every translation entry of git HEAD unchanged except that description
- all 444 qualifier triples "<measure> (<problem> solution)" use the name of the measure and the solution name of
  decision 1, except zh "textbooks" (the word has "教科书（复数）", the qualifier "教科书（教育解决方案）")
- all 93 column and sort names use the plural solution name of their problem
- 729 W_SAME_DSC: source descriptions that are only a citation stay English, as in T2

The English texts that look wrong and the names to review are in `pending_prio_2.md` ("English texts and objects of
the solutions that the translation found wrong", "names of the translation of wave T3 to review").

## Lessons learned

- fixing the names of the repeated structures in the brief worked: no table name needed a correction after the wave
- the agents still chose different names for an object that one file declares and another uses in a qualifier, when
  the home agent had not yet written it; a script that compares each qualifier with its measure finds these in
  seconds, so the next wave runs it before the report
- a plural as an English word of its own forces an artificial zh name; the T4 brief should give one zh plural form
