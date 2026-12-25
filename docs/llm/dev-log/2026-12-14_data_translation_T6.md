# translations of the first half of the use cases after the XBRL fileset, wave T6 (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit of this wave, so the tables
below are the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '## translation missing in a main language ...'" with the section of
`docs/json_findings.md` that lists 40 home files with objects without translation: the 28 files of
`USE_CASE_FILES_AFTER_XBRL`, the 11 files of `BASE_DATA_FILES` and the XBRL fileset.

The waves T1 to T5 of the plan of wave T1 (`2026-12-10_data_translation_T1.md` "Decisions of the lead") are
committed, so this request continues with the next wave T6, the first half of `USE_CASE_FILES_AFTER_XBRL`. T7 (the
second half) and T8 (`BASE_DATA_FILES`) follow, each after the test gate and the commit of the wave before; the XBRL
fileset stays with its converter (`pending_prio_2.md` "the translations of the import data that no json file can
hold").

### What exists already

- the format, the language rules and the decisions of waves T1 to T5, which this wave follows
- the read-only scripts of the earlier waves were in the session scratchpad of their session and are gone; the lead
  wrote them again in the scratchpad of this session: `worklist.py` (the check of `json_validation.php` rebuilt, it
  reproduces every count of the request), `trl_check.py` (the earlier `trl_check.php`, `ph_check.php` and
  `db_name_clash.php` in one: the diff with git HEAD, the languages and fields, the names of a language against all
  objects, the config.yaml words and the verb names, and the placeholders) and `trl_lookup.py`; over the files of
  wave T5 `trl_check.py` finds no error and checks 1,716 placeholders, close to the 1,722 of T5
- the remaining English text of the plan:

  | wave | files | objects | English chars |
  | --- | --- | --- | --- |
  | T6 (this) | the first 14 files of `USE_CASE_FILES_AFTER_XBRL`, bank position csv to wealth concentration gain | 1,499 | 196,600 |
  | T7 | the other 14 files of `USE_CASE_FILES_AFTER_XBRL`, education loss to proprietary software gain | 1,220 | 156,800 |
  | T8 | the 11 files of `BASE_DATA_FILES` | 1,926 | 162,500 |

- all objects of the wave have their home in their file, no triple of the wave is without name and no object has
  its English description only in a later file
- the files of the wave use the placeholders `{result:<phrase>:<decimals>}` (61), `{source:<name>}` (153) and the
  hint form `{<phrase>}` / `{<phrase>|number}` (in `populism_loss.json`, `populism_gain.json`,
  `market_power_gain.json` and `bank_position_csv.json`); the `{start}` and `{2100}` of `climate_change_costs.json`
  are LaTeX of the `latex` field, which is no text of a translation
- `bank_position_csv.json` is the definition of a csv format that `convert_csv` reads: the descriptions of its
  "bank position csv ..." triples are the texts of the csv (the header "Asset Class", the column "Price Curr", the
  kinds "Equities and similar positions") and templates of names (`{Instrument Name}`, `{Ref. Curr} per unit of
  {Price Curr}`), and the value templates name the phrases of the file, which the converted import json repeats;
  `convert_csv` has no caller outside the tests yet, and the db test reads the definition in English
- the tests read no object of the wave in another language (searched for the file consts and the language of
  `phrase_data_read_tests::run_language` and `phrase_list_read_tests`); `import_tests` reads the climate change
  costs and the loss and gain files for their calc validation, which a translation does not change

### Decisions of the lead

1. the rules of T1 to T5 unchanged: six languages de, it, fr, es, zh, ar; the translations block in the home
   declaration; the Edit tool only; the read-only checks of the session scratchpad; a citation as source name stays
   unchanged; a source that a `{source:...}` placeholder names keeps its English name in every language; a
   `{result:...}` or `{<phrase>}` placeholder names its phrase by the name of the language of the text
2. the names of the repeated parts of a calculator follow the patterns of the T5 calculators (label, hint, order,
   input, inputs, assumption, assumptions, column, columns, row, rows, row groups, note, notes, headline, highlight,
   slider, tag, field, preset, sensitivity, more, sources, detail tables), given to every agent as one table, so
   that the 12 loss and gain calculators with their common template get the same names for the same parts
3. `bank_position_csv.json` like decision 1 of T4 for the csv keywords: every name stays the English name in every
   language and every description of a "bank position csv ..." triple stays the English text, written as entries
   with the unchanged text, because a translated header or kind would no longer match the csv and a translated
   phrase name would change the import json that `convert_csv` writes; the eight descriptions that explain a phrase
   (e.g. "asset class", "price currency", "bank position csv") are translated; the format joins the keywords of the
   pending point "the keywords that a script finds by their English name"
4. one agent per work list of at most about 12,100 English characters, all files at the same time; a larger file
   by one agent per work list, one after the other (decision 5 of T5): `climate_change_costs.json` in three,
   `populism_loss.json` and `wealth_concentration_gain.json` in two; the work lists are frozen in the session
   scratchpad (`wl/`) before the first agent starts, so that a later list of a chain does not shift
5. wave T7 follows after the test gate and the commit of this wave
6. (taken during the wave) a `{source:...}` placeholder names the source by its name in the language of the text,
   like decision 2 of T5 for a `{result:...}` phrase: the sources of this wave keep their English name, but three
   sources of earlier waves that the texts cite have translated names ("IMF World Economic Outlook 2024" and
   "Populist Leaders and the Economy (American Economic Review 2023)" of `solution_prio.json`, "ECB euro foreign
   exchange reference rates" of `base_data/GDP.json`), so their placeholders take the translated name; the html
   page finds a source by its name in the language of the page (`ui_list::calculator_text`), while the phrase data
   export also maps the English name in a placeholder to the name in the language (`phrase_data::placeholders_renamed`),
   so only the name in the language works on both ways; agent B1 had kept the English names (42 placeholders),
   which agent B2 changes
7. (taken during the wave) after the comparison of the 11 loss and gain files (`consistency.py` of the session
   scratchpad, which replaces the base name of each file by X) the lead aligns the parts that the agents named
   differently without a reason: "calculator measure" is de "Messgröße", it "grandezza", fr "grandeur", es
   "magnitud", zh "度量", ar "مقياس" in every calculator (the agents had chosen Kennzahl, Maßnahme, indicatore,
   metrica, misura, indicateur, métrique, mesure, indicador, métrica, medida, 指标, 衡量指标, 措施, مؤشر and إجراء);
   "columns" of `global_warming_gain.json` takes the form of the other files (de "Spalten" instead of
   "Ergebnisspalten"); a text that names another calculator takes its translated name (`health_gain.json` "Verlust
   durch Krankheit 2026", `global_warming_gain.json` zh "全球气候变化成本"); es "by 2100" is "para 2100" in three
   texts of `climate_change_costs.json`; the other differences are the gender of an article (del/della, du/de la),
   which is correct, or are listed as names to review

### Agents (wave T6)

| chain | files | work lists, one after the other | English chars |
| --- | --- | --- | --- |
| A | `use_cases/climate_change_costs.json` | 1, 2, 3 | 36,300 |
| B | `use_cases/populism_loss.json` | 1, 2 | 18,200 |
| C | `use_cases/health_loss.json` | 1 | 11,200 |
| D | `use_cases/health_gain.json` | 1 | 11,300 |
| E | `use_cases/populism_gain.json` | 1 | 11,700 |
| F | `use_cases/global_warming_gain.json` | 1 | 11,800 |
| G | `use_cases/poverty_loss.json` | 1 | 12,100 |
| H | `use_cases/poverty_gain.json` | 1 | 11,200 |
| I | `use_cases/market_power_loss.json`, `use_cases/bank_position_csv.json` | 1 each | 11,800 |
| J | `use_cases/market_power_gain.json`, `use_cases/fx_rate_convention.json` | 1 each | 14,800 |
| K | `use_cases/wealth_concentration_loss.json` | 1 | 9,900 |
| L | `use_cases/wealth_concentration_gain.json` | 1, 2 | 16,400 |

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the names and descriptions of the words, triples, formulas and sources of the cost of climate change, the ten loss and gain calculators and the fx rate convention in de, it, fr, es, zh and ar, the placeholders of the texts with the names of the language | the 13 files of the wave without `bank_position_csv.json` | the cost of climate change, the loss and gain calculators of the start page and the fx rate convention show their names, labels and explanations in the language of the page, with the numbers of their placeholders |
| 2 | the bank position csv format with the unchanged names and csv texts in every language and its translated explanations (decision 3) | `use_cases/bank_position_csv.json` | the format has an entry in every main language, and `convert_csv` still finds the header, the columns and the kinds of the csv |
| 3 | the open points of the wave: the bank csv format among the keywords that a script finds by name, the English texts that look wrong and the names to review | `docs/llm/pending_prio_2.md`, this log | the open points are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/json_findings.md` "translation missing in a main language" | 40 home files | without the 14 files of this wave | each object has an entry in every main language; the test run regenerates the report |
| the duration of `test/reset_db.php` | | longer | about 9,000 more user rows (1,499 objects in six languages) and their change log entries |
| `list.csv` and the pinned `*_ID` consts | | unchanged | a translation adds no object, so no database id moves and no re-pin is needed |
| the English snapshots of the use case pages and their case reports | | unchanged | the page in English shows the English names |
| the html snapshots of a page in another language that shows an object of these files, e.g. a start page that links a loss or gain calculator | English names | the names of the page language | the pages translate by the user rows of the language |
| the api and export fixtures under `src/test/resources` of an object of these files | the object without `translations` | with its translations | the export writes the translations of an object |
| the system log of the missing translations | the names of these files in the six languages | none of them | each object has an entry in every main language |
| the one-line objects of these files | one line | the line up to its last value, then the translations block and the closing bracket on their own lines | as in T1 to T5 |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

## Result

All twelve chains ended; every object of the 14 files has an entry in de, it, fr, es, zh and ar:

| file | translated |
| --- | --- |
| `use_cases/climate_change_costs.json` | 404 of 404 (A1, A2, A3) |
| `use_cases/populism_loss.json` | 148 of 148 (B1, B2) |
| `use_cases/wealth_concentration_gain.json` | 108 of 108 (L1, L2) |
| `use_cases/health_loss.json` | 100 of 100 |
| `use_cases/poverty_gain.json` | 93 of 93 |
| `use_cases/poverty_loss.json` | 91 of 91 |
| `use_cases/health_gain.json` | 88 of 88 |
| `use_cases/global_warming_gain.json` | 87 of 87 |
| `use_cases/market_power_gain.json` | 85 of 85 |
| `use_cases/populism_gain.json` | 82 of 82 |
| `use_cases/market_power_loss.json` | 74 of 74 |
| `use_cases/wealth_concentration_loss.json` | 68 of 68 |
| `use_cases/bank_position_csv.json` | 45 of 45, the names and csv texts unchanged (decision 3) |
| `use_cases/fx_rate_convention.json` | 26 of 26 |

The read-only checks of the session scratchpad over the 14 files:
- the json of every file parses; the diff adds 36,538 lines and removes 1,509: the last line of each of the 1,499
  objects, which comes back with a comma, and ten bracket lines that the diff aligns differently
- `trl_check.py --all-clash`: no E_ issue in the files of the wave and 1,362 placeholders that the page of the
  language finds; the two E_CLASH over all files are outside the wave: the known de "Tonne" of T1 and it "e", the
  name of the untranslated word "e" of `math.json` and of the verb "and" (wave T8 translates `math.json`); the 97
  W_SAME_NAME and 159 W_SAME_DSC are kept on purpose (citation sources, the bank csv names of decision 3, the labels
  of numbers, the `{source:...}` lists, fr "Notes"); the W_SCRIPT is the zh label "DICE-2023（3.1 %）" of a code and a
  number
- `worklist.py report`: none of the 14 files is left; open are the XBRL fileset, the 14 files of wave T7 and the 11
  base data files of wave T8
- `consistency.py`: after decision 7 the differences of the loss and gain files are the gender of an article or are
  listed as names to review

The English texts that look wrong and the names to review are in `pending_prio_2.md` ("English texts and objects
of wave T6 that the translation found wrong", "names of the translation of wave T6 to review"), the source
placeholders in "a placeholder of a text names its phrase in the language of the text" and the bank csv format in
"the keywords that a script finds by their English name".

## Lessons learned

- a `{source:...}` placeholder breaks like a `{result:...}` placeholder when a source has a translated name: the
  brief said that a cited source keeps its English name, which holds only for the sources of the wave, so one agent
  kept 42 English names while the others used the translated ones; the brief of a wave states the rule per
  placeholder form by the code that resolves it (decision 6), and `trl_check.py` checks the sources too
- agents of files with a common template name the same part differently where the table of the brief has no word
  for it ("measure", "per year", "headline", "rows loss"); the 14 files of wave T7 are seven more loss and gain
  pairs, so its brief gives the names of this wave for every repeated part (the X table of `consistency.py`) and
  decides the article of the gain pattern before the first agent starts
- the later agent of a chain on one file gets the names of the earlier agents in its prompt, so the file stays
  consistent without a check across agents (A2 and A3 followed A1, B2 followed B1)
- a text can name another calculator by its title in plain words, not by a placeholder, so no check finds a
  translation that differs from the name of the other file; the lead searches the texts for the titles of the
  calculators of the wave after the last agent
