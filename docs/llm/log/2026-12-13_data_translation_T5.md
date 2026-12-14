# translations of the appended use cases and the open objects of the earlier waves, wave T5 (2026-12-13)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit of this wave, so the tables
below are the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '## translation missing in a main language ...'" with the regenerated section
of `docs/json_findings.md`, which lists 55 home files with objects without translation: the files of
`USE_CASE_FILES_APPENDED`, `USE_CASE_FILES_AFTER_XBRL`, `BASE_DATA_FILES` and the XBRL fileset, three files of
`BASE_DATA_PATH_FILES` and two single objects of files of the earlier waves.

This wave continues the plan of wave T1 (`2026-12-10_data_translation_T1.md`) with the next wave T5. The translation
of `use_cases/npp_ch_vote.json`, which started before this request with its own log
(`2026-12-13_npp_translation.md`, work list 1 of 4 done), becomes part of this wave and follows its log.

### What exists already

- the format, the language rules and the decisions of waves T1 to T4, which this wave follows
- the remaining English text of the plan (work lists of `worklist.php` in the session scratchpad):

  | wave | files | English chars | work lists |
  | --- | --- | --- | --- |
  | T5 (this) | the six files of `USE_CASE_FILES_APPENDED` and the five open files of the earlier waves | 218,000 | 21 |
  | T6, T7 | the 28 files of `USE_CASE_FILES_AFTER_XBRL`, in two halves | 353,000 | 32 |
  | T8 | the 11 files of `BASE_DATA_FILES` | 163,000 | 14 |

  the XBRL fileset stays with its converter (`pending_prio_2.md` "the translations of the import data that no json
  file can hold")
- wave T4 left three files of its list `BASE_DATA_PATH_FILES` open: `system_unit_test_data/country-ISO-3166.json`,
  `democracy_index_table.json` and `wind_investment.json`, because its work list named the files of the other lists
  and only `conformity_mri_berns.json` of this one
- two objects of the earlier waves miss the description that only a later file gives: "parts / per / million" of
  `base_data/global_warming.json` (from `chemistry.json`) and "cost of goods sold" of
  `system_unit_test_data/companies.json` (from `accounting.json`); the second has its translated names, which the work
  list script does not count as open, so its work list is written by hand
- the page fills the placeholders of a text (`ui_list::calculator_text`, `calculator_json.js` `textHtml`) and finds
  the phrase of `{result:<phrase>:<decimals>}` and the source of `{source:<name>}` by the name in the language of the
  page; `ahv_vat_vote.json` has 15 and `share_buy_sell_abb.json` 34 result placeholders, `npp_ch_vote.json` 12
- no phrase of the files of this wave is found by the code by its English name: the only const of the code with a
  name of these files is `views::PORTFOLIO_SPLIT_CALCULATOR_NAME`, which no code uses

### Decisions of the lead

1. the rules of T1 to T4 unchanged: six languages de, it, fr, es, zh, ar; the translations block in the home
   declaration; the Edit tool only; the read-only checks `trl_check.php`, `trl_lookup.php`, `qual_check.php` and
   `db_name_clash.php` of the session scratchpad; a citation as source name stays unchanged
2. a placeholder of a translated text names its phrase or source as the page of the language knows it: the
   `{result:...}` phrase by its translation in that language, or by its English name if it has none, and a source
   that a `{source:...}` placeholder names keeps its English name in all languages; the new read-only check
   `ph_check.php` of the session scratchpad reports each placeholder that the page of its language would not find
3. the keyword parts of the names of a calculator (label, hint, slider, order, input, assumption, column, row, field,
   tag, ...) take one translation in every calculator, the one that the first agent of the NPP calculator chose
4. the terms of a Swiss vote (NPP and AHV calculators): the popular vote is Abstimmung, votazione, votation; the
   federal offices and the AHV by their official acronym in the language (BSV: UFAS, OFAS; BFE: UFE, OFEN; AHV: AVS;
   VAT: MWST, IVA, TVA); the Swiss thousands separator ' of the English texts stays in de, it and fr
5. a file larger than one work list is translated by one agent per work list, one after the other, because the Edit
   tool refuses an edit after another agent has changed the file; the chains of the different files run at the same
   time
6. waves T6 to T8 follow, each after the test gate and the commit of the wave before
7. (taken during the wave) the words "VAT" and "GLP" of `ahv_vat_vote.json` keep their English name in all six
   languages, because they are the same objects as the Alpha-3 codes of the Vatican and Guadeloupe in
   `country-ISO-3166.json`, whose page would show MWST or PVL as a country code; the texts still write MWST, IVA, TVA
   and PVL, and the split of the two meanings goes into `pending_prio_2.md`; agent B1 had chosen MWST, IVA, TVA and
   PVL, which the lead set back before agent B2 started; no other acronym of the data is a country code with
   another translated name
8. (taken during the wave) the row hints of `pv_lifetime_balance.json` name their phrases in the form `{<phrase>}`
   and `{<phrase>|number}` (`ui_list::CALC_HINT_NUMBER_PATTERN`), which the page finds by the name in its language
   like `{result:...}`, so decision 2 and `ph_check.php` cover this form too
9. (taken during the wave) a placeholder that names a triple without explicit name, e.g. "margin of safety" of
   `share_buy_sell_abb.json`, takes the name that the page generates in the language from the translated from, the
   verb name of the translation file and the translated to (`triple::generate_name_in_language`), e.g. de "Marge von
   Sicherheit (Schutz vor Schaden)", because the triple has no other name in the language and the json rule forbids
   an explicit name that repeats the generated one; `ph_check.php` computes these names, and the lead set them in the
   "buy verdict hint" before agent C3 started

### Agents (wave T5)

| chain | file | work lists, one after the other | English chars |
| --- | --- | --- | --- |
| A | `use_cases/npp_ch_vote.json` | 2, 3, 4 (1 done before) | 40,100 |
| B | `use_cases/ahv_vat_vote.json` | 1, 2, 3, 4 | 56,300 |
| C | `use_cases/share_buy_sell_abb.json` | 1, 2, 3, 4 | 58,600 |
| D | `use_cases/portfolio_split_calculator.json` | 1, 2 | 25,000 |
| E | `use_cases/pv_lifetime_balance.json` | 1, 2 | 25,900 |
| F | `use_cases/table_editor_sample.json`, `system_unit_test_data/country-ISO-3166.json`, `democracy_index_table.json`, `wind_investment.json`, `base_data/global_warming.json`, `system_unit_test_data/companies.json` | one each | 12,200 |

### Follow-up request of 2026-12-14

"see /docs/llm/coding.md and does this '... import of .../use_cases/ahv_vat_vote.json failed due to The translation
"mobile" to it is not saved, because ""mobile" (word_id 944) for user 1 (zukunft.com system)" already has this name
in it; please use another name., The translation "mobile" to fr is not saved, ...' need to be fixed?"

Decision of the lead: yes, because the import of the whole file fails. The wave named the word "sliding" "mobile" in
it and fr, which is the name of the word "mobile" of the system config (id 944, without translation, so its name in
every language). The word "sliding" takes the literal names "scorrevole" and "glissant", which no object of the data
or of the database has; the triple "sliding scale" keeps its explicit names "scala mobile" and "échelle mobile". The
read-only check `db_name_clash.php` of decision 1 had not run in this wave; over all files it finds these two and the
known "Tonne" of T1.

### Follow-up request of 2026-12-14, the German sources of the PV installation

"see /docs/llm/coding.md and does this '... ERROR ... and the sources without German name by their English names:
diff: pos 3: //-Frischknecht (treeze): ... pos 8: //-Orientation yield table, 30° tilt: S 100 %, SE/SW 95 %, E/W 82 %,
N 59 %////+Krebs & Frischknech// ...' need to be fixed?"

Decision of the lead: the data stays and the test follows it. The wave named one source of
`pv_lifetime_balance.json` in German, "Orientation yield table, 30° tilt: ..." as "Ertragstabelle nach Ausrichtung,
30° Neigung: ...", which decisions 1 and 2 allow, because the name is a label and no citation, and no `{source:...}`
placeholder names it. The German phrase data lists its sources by name, so this one moves from position 8 to 3 and
shifts the others, which is the whole diff. The test `phrase_data_read_tests::run_language` said that the sources of
the PV installation have no German name yet; it now expects the German name of this source, not its English name,
and the English names of the other sources.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names, plurals and descriptions of the words, triples, formulas, sources, views and components of the appended use cases in de, it, fr, es, zh and ar, the placeholders of the texts with the names of the language | the six files of `USE_CASE_FILES_APPENDED` (`npp_ch_vote.json` as its log says) | the PV lifetime, NPP, portfolio split, AHV, ABB share and table editor pages show their names, labels and explanations in the language of the page, with the numbers of their placeholders |
| 2 | the open objects of the earlier waves: the three files of `BASE_DATA_PATH_FILES` that T4 missed and the two descriptions that only a later file gives | `system_unit_test_data/country-ISO-3166.json`, `democracy_index_table.json`, `wind_investment.json`, `base_data/global_warming.json`, `system_unit_test_data/companies.json` | the countries, the wind investment page and the two objects are translated |
| 3 | the open points of the wave: the placeholder that a later translation can break, the English texts that look wrong and the names to review | `docs/llm/pending_prio_2.md`, this log | the open points are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | 55 home files | without the 11 files of this wave | each object has an entry in every main language; the test run regenerates the report |
| the duration of `test/reset_db.php` | | longer | about 17,000 more user rows (about 2,900 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the English snapshots of the use case pages and their case reports | | unchanged | the page in English shows the English names |
| the html snapshots of a page in another language of these files, e.g. the wind investment page | English names | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files, e.g. a country | the object without `translations` | with its translations | the export writes the translations of an object |
| the system log of the missing translations | the names of these files in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T4 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/main/resources/messages/use_cases/ahv_vat_vote.json` the word "sliding" | it "mobile", fr "mobile" | it "scorrevole", fr "glissant" | the follow-up request of 2026-12-14: the import of the file failed, because "mobile" is the name of the word "mobile" of the system config in every language |
| `src/test/php/unit_read/phrase_data_read_tests.php` `run_language` | the German phrase data has the sources of the English one with the same names | the German name of the orientation table, not its English name, and the English names of the other sources (`ORIENTATION_SOURCE`, `ORIENTATION_SOURCE_DE`) | the follow-up request of 2026-12-14 on the German sources: the wave translated the name of this source, which the test did not expect |

## Result

The developer stopped the wave during its second round, so it ends with the work lists that were done:

| file | translated | open |
| --- | --- | --- |
| `use_cases/npp_ch_vote.json` | 501 of 700 (lists 1 and 2) | lists 3 and 4 (199), e.g. the presets, the sensitivity rows and the sources |
| `use_cases/ahv_vat_vote.json` | 168 of 519 (list 1) | lists 2 to 4 (351) |
| `use_cases/share_buy_sell_abb.json` | 195 of 574 (list 1) | lists 2 to 4 (379) |
| `use_cases/portfolio_split_calculator.json` | 333 of 432 (list 1) | list 2 (99), with the view and the components |
| `use_cases/pv_lifetime_balance.json` | 247 of 287 (list 1) | list 2 (40), mainly the sources |
| `use_cases/table_editor_sample.json`, `system_unit_test_data/country-ISO-3166.json`, `wind_investment.json`, `democracy_index_table.json`, "parts / per / million" of `base_data/global_warming.json` | all | |

The agents of the second round ended before their first edit. "cost of goods sold" of `companies.json` gets its
English description from the triple without name "cost" / "of" / "goods sold" of `economics.json`, which the
validation names by its generated name, the same as the home triple; the lead added the six descriptions to the
existing entries (the E_OLD_TRL of `trl_check.php` for these entries is the added description, the names are
unchanged). The read-only checks of the session scratchpad find:
- all eleven files parse, and no object has only some of the six languages
- `trl_check.php`: no E_ issue in the files of the wave (`npp_ch_vote.json` with `--base-dir`); the W_SAME_DSC are
  the descriptions that consist only of `{source:...}` placeholders and the labels of numbers, e.g. "WACC 3 %"
- `ph_check.php` over all files: 756 placeholders, no issue; the placeholders `{result:new NPP cost:0}` and
  `{result:reserve cost:1}` of `npp_ch_vote.json` name their phrases in English in every language, because these
  phrases are part of list 3, which translates them and then changes the placeholders

The open work lists continue as the rest of wave T5 after the test gate; the English texts that look wrong and the
names to review are in `pending_prio_2.md` ("English texts and objects of wave T5 that the translation found wrong",
"names of the translation of wave T5 to review"), the placeholder gap in "a placeholder of a text names its phrase
in the language of the text".

### Rest of wave T5

After the test run of the partial wave the developer asked again for the fix of the findings, so the open work
lists ran as chains: A3, A4 (`npp_ch_vote.json`), B2 to B4 (`ahv_vat_vote.json`), C2 to C4
(`share_buy_sell_abb.json`), D2 (`portfolio_split_calculator.json`) and E2 (`pv_lifetime_balance.json`).

| file | translated |
| --- | --- |
| `use_cases/npp_ch_vote.json` | 700 of 700 |
| `use_cases/ahv_vat_vote.json` | 519 of 519 |
| `use_cases/share_buy_sell_abb.json` | 574 of 574, and the description of "return" / "on" / "equity" (see below) |
| `use_cases/portfolio_split_calculator.json` | 432 of 432 |
| `use_cases/pv_lifetime_balance.json` | 287 of 287 |
| `system_unit_test_data/companies.json` | 173 of 173, with the description of "cost of goods sold" |

The read-only checks of the session scratchpad over the eleven files of the wave:
- `trl_check.php`: no E_ issue (`npp_ch_vote.json` with `--base-dir`); the E_OLD_TRL are the added descriptions of
  `companies.json`; the 236 W_SAME_DSC are names kept on purpose (company names, tickers, bond names, the labels of
  numbers like "16 x", the descriptions of only `{source:...}` placeholders)
- `ph_check.php` over all files: 1,722 placeholders, no issue; the check now also knows the name that the page
  generates for a triple without explicit name (decision 9)
- the triple "return" / "on" / "equity" has its home in `share_buy_sell_abb.json` without name and description and
  gets its description from `economics.json`, the same case as "cost of goods sold"; agent C1 added the six
  descriptions, which `trl_check.php` counts as complete but not as needed (575 of 574); a scan of the unnamed
  triples with a description in any file finds no other open one in the files of the wave, and none of the later
  waves whose description is only in another file
- the json of every file parses

The English texts that look wrong and the names to review of the rest are added to the same two sections of
`pending_prio_2.md`.

## Lessons learned

- a text of the data can name an object by its name (the placeholders), so a translated name can break another
  text: the brief of a wave lists the placeholder forms of the page, and a check reports each name that the page of
  a language would not find
- a symbol of the data can be one object with several meanings (an acronym and a country code), so the acronym rule
  of the brief needs the check whether the name is also a code
- the work list script finds a description of a later file by the name of the object, but a triple without name has
  only its generated name, so a description that only such a triple gives is missed; the regenerated
  `json_findings.md` is the reference, and the lead compares the work lists with its rule before a wave (done for the
  open lists of T5: no other object is missed)
- all read-only checks of decision 1 run after each round of a wave: both rounds of T5 ran `trl_check.php` and
  `ph_check.php`, but not `db_name_clash.php`, which would have found the "mobile" of "sliding" before the test run
- a test can assert that an object has no translation yet, e.g. the sources of the PV installation in German: the
  brief of a wave searches the tests for the names and the files of its objects, so that a translation and the test
  change together
