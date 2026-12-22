# translations of the use cases and the appended system files in the main languages, wave T4 (2026-12-13)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '## translation missing in a main language ...'" with the section of
`docs/json_findings.md` that lists 70 home files of the main data with objects without translation in de, it, fr, es,
zh and ar.

The section is the work list of the translation plan of wave T1 (`2026-12-10_data_translation_T1.md` "Decisions of
the lead"), whose waves T1 to T3 are committed; this request continues with the next wave of the plan, T4. The later
waves T5 (`USE_CASE_FILES_APPENDED`), T6 and T7 (`USE_CASE_FILES_AFTER_XBRL`) and T8 (`BASE_DATA_FILES`) follow,
each after the test gate of the wave before; the XBRL fileset stays with its converter (`pending_prio_2.md` "the
translations of the import data that no json file can hold").

### What exists already

- the format, the language rules and the decisions of T1 to T3; this wave follows them unchanged
- the files of this wave are `files::USE_CASE_FILES`, `SYSTEM_DATA_APPENDED_FILES`, `BASE_DATA_PATH_FILES` and
  `FULL_LOAD_FILES`: 19 files with 1,440 objects without translation (about 117,000 English characters, close to the
  124,000 of the plan); `refs.json` and `system_unit_test_data/zurich_htp_impact.json` of these lists have all
  their translations already; 18 objects have their English description only in a re-declaration of a later file
  (decision 4 of T2, marked by the work list script)
- the scripts of the page find some system phrases by their English name:
  - the process catch page compares the field type of a phrase with the English const (`ui_list::field_type`,
    `add_field_definitions`) in the names that the api sends in the language of the page;
  - the calculator page keeps the calculator and table keywords and the phrases they are built from in the default
    language (`phrase_data::fixed_names`), because the import compares a keyword with `calculator_keywords.json`;
  - the import of a csv finds the csv keywords by name (`triples::CSV_KEYWORDS`).

  The chart types are found by their code id (`phrase_list::chart_definitions`), so `start_page_charts.json` is
  translated normally.

### Decisions of the lead

1. the names (and plurals) of the three keyword files `calculator_keywords.json`, `process_catch_fields.json` and
   `csv_keywords.json` stay the English name in every language, written as an entry with the unchanged name
   (decision 4 of T1), and their descriptions are translated; a translated keyword would hide the input fields of
   the process catch page in another language and would change the generated name of a triple that is built from
   it; the switch of these scripts to the code id, after which the keywords can be translated, goes into
   `pending_prio_2.md`
2. the rules of T1 to T3 unchanged: six languages de, it, fr, es, zh, ar; the translations block in the home
   declaration; the Edit tool only; the read-only checks `trl_check.php`, `trl_lookup.php`, `qual_check.php` and
   `db_name_clash.php` of the session scratchpad; a citation as source name stays unchanged; the brief names the
   taken names of the earlier waves and one zh form for a plural (lesson of T3)
3. one agent per group of files of at most about 16,000 English characters, all on disjoint files at the same time;
   `use_cases/cbam_calculator.json` by one agent in its two chunks one after the other (19,100 characters)
4. (taken during the wave) the 12 words that the keywords are built from but whose home is `editor_views.json`,
   which the db setup imports before the keyword files (row, header, context, all, width, phrase, page, editable,
   label, tooltip, refresh, sources), keep their English name like decision 1, as agent 2 chose: the calculator page
   shows them in English anyway (`phrase_data::fixed_names`); the table keywords built from them, e.g. "row
   (system)", are translated, because only the phrase data walk reads them by name and it keeps them in English
5. (taken during the wave) CBAM is fr "MACF" and es "MAFC" in the names of the CBAM calculator, because wave T2
   translated the word "CBAM" so, instead of the unchanged "CBAM" of the brief

### Agents (wave T4)

| agent | files | English chars |
| --- | --- | --- |
| 1 | `calculator_keywords.json`, `calculator_views.json` | 15,100 |
| 2 | `editor_views.json`, `csv_keywords.json`, `start_page_charts.json` | 15,800 |
| 3 | `process_catch_fields.json`, `process_catch_views.json`, `start_page/theses_complex_simple.json` | 14,600 |
| 4 | `start_page/conformity_mri_berns.json`, `start_page/forum_outreach_estimate.json` | 14,400 |
| 5 | `start_page/fermi_internet_pro_contra.json`, `start_page/forum_reaction_estimate.json`, `start_page/problem_main_reasons.json` | 15,000 |
| 6 | `use_cases/cbam_calculator.json` | 19,100 |
| 7 | `use_cases/pv_switzerland_co2.json`, `use_cases/unique_keys.json`, `use_cases/pv_yield.json`, `use_cases/pv_yield_switzerland.json` | 13,300 |
| 8 | `use_cases/pv_yield_by_country.json` | 9,500 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names, plurals and descriptions of the words, triples, formulas, sources, views and components of the use cases and the start page files in de, it, fr, es, zh, ar, with the descriptions that only a re-declaration has | the eight `use_cases` and `start_page` files of `USE_CASE_FILES`, `BASE_DATA_PATH_FILES` and `FULL_LOAD_FILES` | the PV, CBAM and key pages and the start page estimates have their names and explanations in every main language |
| 2 | the views and components of the editors, the process catch and the calculator and the chart types translated, the keywords with their unchanged names and translated descriptions (decision 1) | the seven files of `SYSTEM_DATA_APPENDED_FILES` | the editors and the process catch pages show their names in the page language, and the keyword scripts still find their phrases |
| 3 | the open points of the wave: the keywords that wait for the code id, the English texts that look wrong and the names to review | `docs/llm/pending_prio_2.md`, this log | the open translations are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | 70 home files | without the 19 files of this wave | the check counts an entry with the unchanged name as a translation; the test run regenerates the report |
| the html snapshots of a page in another language, e.g. the German start page and the use case pages | English view, component and phrase names | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object |
| the duration of `test/reset_db.php` | | longer | about 8,600 more user rows (1,440 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the system log of the missing translations | the names of these files in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T3 |
| the German calculator page of the CBAM calculator | English names of the inputs and results | German names, the keywords still English | `phrase_data::fixed_names` keeps the keywords and their parts in the default language |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

## Result

All 1,440 objects of the 19 files have names and descriptions in de, it, fr, es, zh and ar, including the 18
descriptions that only a later re-declaration has; the names of the three keyword files and of the 12 keyword words
of `editor_views.json` are the unchanged English names (decisions 1 and 4). The lead gave the zh name 版本 back to
"version", because "edition" (agent 7) and "version" (agent 2) had each left it to the other; the names that agents 7
and 8 share ("postal code") and agents 4 and 5 share ("substantive reply") were the same already. The read-only
checks of the session scratchpad find:
- `trl_check.php` over all files: no E_ issue of this wave; the E_CHANGED and E_LINE of `use_cases/npp_ch_vote.json`
  are the uncommitted change of the optimistic preset (`2026-12-13_npp_optimistic_system_cost.md`), and the
  E_NAME_USED of "tonne" / "Tonne" is the known one of T1; the W_HOME of the view relation of
  `calculator_views.json` is the check, which keys every view relation alike: the two relations of the wave,
  Calculator / Calculator editor and Table / Table editor, are different
- `db_name_clash.php`: only the known "Tonne"
- `qual_check.php`: unchanged since T3

The English texts that look wrong and the names to review are in `pending_prio_2.md` ("English texts and objects of
wave T4 that the translation found wrong", "names of the translation of wave T4 to review"), the keywords that wait
for the code id in "the keywords that a script finds by their English name", with the value markers to check that
have the same structure.

## Lessons learned

- a rule for a group of names needs the list of the names, not only of the files: the home of a keyword part can be
  another file (the 12 words of `editor_views.json`), which only agent 2 noticed
- two agents that clash with each other's new name both leave it, if the brief tells each to change "the less
  specific one": a clash between two agents of the same wave goes to the lead, who decides once all are done
