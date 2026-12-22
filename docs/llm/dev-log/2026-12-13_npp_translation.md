# translation of the Swiss NPP vote calculator in the main languages (2026-12-13)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and check that the translation of new_ch_npp is complete at least for de, fr and it"

The check before this change: `use_cases/npp_ch_vote.json` is the home of 700 objects (59 words, 586 triples, 32
formulas, 23 sources), and none of them has a translation in any language (`trl_check.php` of the session scratchpad
"needed 700, complete 0"); the calculator page in German, French or Italian shows every label, hint and result name in
English. The file belongs to `files::USE_CASE_FILES_APPENDED`, the wave T5 of the translation plan
(`2026-12-13_data_translation_T4.md`), which this request takes ahead for this one file; after work list 1, the next
request started wave T5 (`2026-12-13_data_translation_T5.md`), whose chain A continues this file with this log.

### What exists already

- the format, the language rules and the decisions of waves T1 to T4, which this change follows unchanged
- the calculator and table keywords keep their English names in every language (decisions 1 and 4 of T4); the
  keywords that the file repeats (`read`, `only`, `read only`, `calculator read only`) have their home in
  `calculator_keywords.json`, so they are not part of this change
- the calculator page in German is tested by `phrase_data_read_tests::run_language`, and the test run lists every
  home file with a missing translation in `docs/json_findings.md` ("translation missing in a main language"), which
  is the check of this change
- the file has the uncommitted changes of the optimistic preset (`2026-12-13_npp_optimistic_system_cost.md`) and of
  the split of the system cost (`2026-12-13_npp_system_cost_split.md`)

### Decisions of the lead

1. all six main languages de, it, fr, es, zh and ar, not only de, fr and it: the json format, the check of
   `json_findings.md` and the rules of T1 to T4 are for six languages, and a later wave would touch each of the 700
   objects again
2. four agents one after the other, each with one work list of at most about 16,000 English characters, because all
   work on the same file and the Edit tool refuses an edit after another agent has changed the file; a later agent
   takes the names of the earlier ones (`trl_lookup.php`)
3. the read-only check compares with the file as saved before the translation (`trl_check.php --base-dir`), because
   the comparison with git HEAD would report the uncommitted changes of the two logs above
4. the terms of the Swiss vote: vote is Abstimmung, votation, votazione; the authorities by their official name in
   the language, e.g. the Federal Council is Bundesrat, Conseil fédéral, Consiglio federale and the BFE is the OFEN in
   French and the UFE in Italian in a text; NPP is KKW in German and the full noun in the other languages (centrale
   nucléaire, centrale nucleare, central nuclear, 核电站, محطة نووية), because they have no established acronym; the
   Rappen is centime and centesimo, in a text "ct."; the thousands separator ' of the English texts stays in de, it
   and fr (the Swiss convention of the file), the decimal comma follows the language
5. the source names stay unchanged: they are citations, and every source of the file is named by a
   `{source:...}` placeholder of a hint, which the page finds by the name in its language, also "energy expert
   feedback 2026", which only describes its source; the descriptions of all sources are translated, and a
   `{result:...}` placeholder of a translated text names its phrase by the translation in that language (wave T5,
   `2026-12-13_data_translation_T5.md`, decision 2)
6. no new unit test: the change adds no function, the German calculator data is tested already, and the regenerated
   section of `json_findings.md` shows whether the file is complete

### Agents

| agent | work list | objects | English chars |
| --- | --- | --- | --- |
| 1 | `use_cases__npp_ch_vote_1.txt` | 232 | 15,500 |
| 2 | `use_cases__npp_ch_vote_2.txt` | 269 | 15,900 |
| 3 | `use_cases__npp_ch_vote_3.txt` | 177 | 15,600 |
| 4 | `use_cases__npp_ch_vote_4.txt` (the sources) | 22 | 8,600 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names and descriptions of the words, triples, formulas and sources of the NPP vote calculator in de, it, fr, es, zh and ar, with the descriptions of "need", "cluster" and "stability" that only a later re-declaration has | `src/main/resources/messages/use_cases/npp_ch_vote.json` | the NPP vote page shows its labels, hints, results and explanations in the language of the page, the keywords still in English |
| 2 | the open points of the translation: the English texts that look wrong and the names to review | `docs/llm/pending_prio_2.md`, this log | the open points are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | lists `use_cases/npp_ch_vote.json` | without it | each object has an entry in every main language; the test run regenerates the report |
| the duration of `test/reset_db.php` | | longer | about 4,200 more user rows (700 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the English snapshot `use_cases/npp_ch_vote.html` and its case report | | unchanged | the page in English shows the English names |
| the system log of the missing translations | the names of this file in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of the file | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T4 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

## Result

Agents 1 and 2 translated work lists 1 and 2: 501 of the 700 objects have their names and descriptions in de, it,
fr, es, zh and ar, among them the words, the inputs and assumptions with their labels, hints and tags, the arguments,
the verdicts and the result rows. The developer stopped the wave during work list 3 before its first edit, so lists 3
and 4 (199 objects, e.g. the presets, the sensitivity rows, "new NPP cost", "reserve cost" and the sources) stay in
English for the rest of wave T5 (`2026-12-13_data_translation_T5.md`). The checks: no E_ issue of `trl_check.php
--base-dir`, no placeholder issue of `ph_check.php`; the keyword parts of the names (label Beschriftung, hint
Hinweis, ...) are the ones that all calculators of wave T5 use. The English texts that look wrong and the names to
review are in the T5 sections of `pending_prio_2.md`.

After the test run of the partial wave, agents 3 and 4 translated work lists 3 and 4 as part of the rest of wave
T5: all 700 objects have their names and descriptions in the six languages. Agent 3 translated "new NPP cost" and
"reserve cost" and changed the 18 placeholders `{result:new NPP cost:0}` and `{result:reserve cost:1}` of the verdict
hints and the levelised cost hint to the names of each language; agent 4 kept the names of the 22 sources (each is
named by a `{source:...}` placeholder) and translated their descriptions. The checks: no E_ issue of `trl_check.php
--base-dir` (700 of 700), 504 placeholders of the file without issue.
