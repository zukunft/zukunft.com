# scenario cases of the Swiss NPP vote (2026-11-30)

## 1. the four presets of the NPP vote as cases of the sample and of the page of the browser

### Request

"similar to src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_high.md create for
src/test/resources/web/html/use_cases/npp_ch_vote_diff.md scenario tests for all 4 scenarios"

The four scenarios are the four presets of the page: "Optimistic (5'000 CHF/kW)", "BAK base case", "Recent projects
(12'000 CHF/kW)" and "Academies pessimistic"; each case presses the preset button on the sample and on the page of
the browser (`use_case_cases.js` `press`), so that both scripts calculate their results from their own preset.

Checked before the first edit:
- the sample has the four buttons with the same texts (`data-preset` eth_low, bak_base, eth_high, academies_high) and
  the page of the browser draws them from the calculator triples (`calculator_json.js` `presets`, `applyPreset`)
- the page of the browser fills the sensitivity table only while it is open, the sample always; so the cases go into
  `npp_ch_vote_sensitivity_cases.js`, which opens the table on the load before `use_case_cases.js` presses the button
- the BAK base case has the numbers that the page shows without a preset, so pressing it changes no row (negative
  test); the optimistic case changes the cost rows (positive test)
- the server preset links show that the data of the page has no construction cost for the optimistic and the recent
  projects preset (the sample: 5'000 and 12'000 CHF/kW) and a capacity of 0 for the recent projects preset, so their
  reports are expected to show these differences

Planned:
- `test_files`: the cases optimistic, base, recent and pessimistic and the prefix of their reports
- `src/test/js/npp_ch_vote_sensitivity_cases.js`: the four cases, each pressing its preset
- `system_views_read_tests::run_npp_ch_vote_cases`, added to `run`; `a_selected_test`: the line switched on
- `docs/deployment.md`: the row of the NPP vote with the cases and their reports

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/const/files.php`, `src/test/js/npp_ch_vote_sensitivity_cases.js` | the case unchanged | the cases optimistic, base, recent and pessimistic, each pressing its preset | the four scenarios |
| `src/test/php/unit_read/system_views_read_tests.php` (`run`, `run_npp_ch_vote_cases`), `src/test/php/unit_write/a_selected_test.php` | — | the cases compared like the portfolio split, with the row tests of the optimistic and the base case | the reports `npp_ch_vote_diff_<case>.md` |
| `docs/deployment.md` | "none yet" | the cases and their reports | the documentation |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/npp_ch_vote_diff_optimistic.md`, `_base.md`, `_recent.md`, `_pessimistic.md` | — | the new reports | written by the first run; optimistic and recent are expected to show the construction cost and recent also the capacity |
| `npp_ch_vote_editor_diff.md` | unchanged | unchanged | the editor test reads only the case unchanged of the same script |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `npp_ch_vote_diff_*.md` (the first run) | — | each report also lists the 14 arguments, the hints and the units of `npp_ch_vote_diff.md`, and the javascript page writes "3.2 TWh." where the sample has "3.2 TWh ." | the cases compare the whole page, not only the results; the server page matched the space only by the line breaks of the snapshot; section 2 |
| `npp_ch_vote_diff_optimistic.md` | — | the levelised cost 80.5 CHF/MWh like the sample | the javascript preset finds the construction cost of 5'000 CHF/kW, which the preset link of the server page leaves out; open: why `ui_list::calculator_presets` does not find this value |
| `npp_ch_vote_diff_recent.md` | — | the annual production 0 TWh, the levelised cost of the base case and no verdict | the data of the preset sets the capacity to 0 and has no construction cost of 12'000 CHF/kW; open: a fix of the preset values of `npp_ch_vote.json` |

## 2. the source numbers of the NPP page like the sample

### Request

"try to reduce the diffenrences '# Differences of npp_ch_vote_js.html#base to npp_ch_vote_sample.html#base ...
Missing in the generated page (14) - list item: Winter supply gap ... [2] ...' and log the unexpected change"

The 14 arguments are on both pages; the report of the base case lists them as missing and the same arguments as only in
the generated page, because of two differences:
- the source numbers: the sample numbers its 6 sources ETH/PSI, BAK, Academies, Fraunhofer, Nuklearforum, ElCom; the
  generated page numbers its 11 sources in the order of its texts, first SRF Blackout and 20 Minuten of the more text,
  so ETH/PSI is [3] and BAK [4]; the data has no `calculator sources` text like the ABB page
  (`calculator::source_order`); the same shift is behind about 20 hint differences of all five reports
- the space before a punctuation mark: the sample writes `<span class="num">3.2 TWh</span> .`, the javascript page
  "3.2 TWh."; the server snapshot has the space only by the line breaks of `library::format_html`, so
  `html_page_diff::text` ignores the space before a punctuation mark like the one behind a source number

After both, 3 arguments still differ by a source that only the generated page names ("Too late ..." SRF Axpo, "No
cheaper electricity bill" SES, "Accident ..." SSES), and the 5 sources that only the generated page lists remain;
the sample lacks them, which is for the developer to decide.

Planned:
- `npp_ch_vote.json`: the triple `new NPP sources` (`new NPP` has a `calculator sources`) with the 6 sources of the
  sample in its order, at the end of the triples so that only the ids of the later files move; the borrowed triple
  `calculator sources` and the word `sources` re-declared, which exist in the system data and get no new id
- `html_page_diff`: `PUNCTUATION_SPACE`; `SOURCE_NUMBER_SPACE` keeps only the space between two source numbers;
  the test of the compare in `system_views_read_tests::assert_sample_items`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` | no sources text | `new NPP sources` with the order of the sample | the source numbers of the sample: 11 of the 14 arguments and about 20 hints the same |
| `src/test/php/utils/html_page_diff.php`, `src/test/php/unit_read/system_views_read_tests.php` | only the space behind a source number ignored | also the space before a punctuation mark | "3.2 TWh ." of the sample the same as "3.2 TWh." of the javascript page |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html` | ETH/PSI [3], BAK [4] ... | ETH/PSI [1], BAK [2] ..., SRF Blackout [7] ... | the renumbered sources and the new triple in the data of the page; `npp_ch_vote_editor_diff.md` unchanged, both are renumbered |
| the ids of the files imported after `npp_ch_vote.json` (portfolio split, AHV vote, ABB, table editor) and their snapshots, the pinned `*_ID` consts, `list.csv` | the ids before | one triple id further | the new triple; `test/reset_db.php` and `test/test_re_pin.php` before the next run |
| the other `*_diff*.md` reports | a text with a space before a punctuation mark | without the space | the compare; only the shown text, fewer differences if any |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| none (the run after sections 1 and 2) | Missing 14, Different 47, Only in the generated page 19 | Missing 3, Different 31, Only in the generated page 8 | as planned: the 3 arguments with the extra citations [9] to [11] and the 5 extra sources remain |
| `src/test/php/unit_read/system_views_read_tests.php` (`assert_sample_items`, the review of 2026-11-30) | the negative test compared "." with "," | the negative test keeps the space before a word e.g. "3.2 TWh" and "3.2TWh" as a difference | "." and "," differ with or without the rule, so the old test did not check the rule; small point 5 of the review |
| `src/test/php/unit_read/system_views_read_tests.php` (the review of 2026-11-30) | `pv_case` | `page_case` | the helper reads a case of any page with its case script (PV, ABB, portfolio split, NPP vote) |

## 3. the review of the numbers by a reader: winter share, jobs and the reserve of the new plant

### Request

"see /docs/llm/coding.md and do the 'NPP vote: the review of the numbers by a reader (2026-11-30)' from pending.md",
the plan of `docs/llm/pending.md` with the decisions of the developer: the sources checked, the sample changed as an
exception, and the reserve of the new plant modelled as an input (option B).

Answers before the first edit:
- the default of the reserve cost: "Find a cost source first", then "700 MW: 12.4 CHF/MWh"; the source is the
  dispatch of the Federal Council on the financing of the reserve power plants of 12 June 2026: p. 19 "Die
  Gesamtkosten für die Bereitstellung der Reservekraftwerke mit einer Gesamtleistung von 583 MW und deren
  Verfügbarhaltung über 15 Jahre belaufen sich auf 1,880 Milliarden Franken" = 215 CHF per kW and year (p. 16: the
  estimate of 2024 was 180 million CHF per year for 1'000 MW); the 700 MW are the span of the ElCom recommendation for
  2035 (700 to 1'400 MW), so 700 MW × 215 CHF/kW/a / 12.137 TWh = 12.4 CHF/MWh; with 12.4 the average cost difference
  of the page is +0.19 Rp/kWh, still within the threshold of 0.25, so the verdict stays undecided

Checked before the first edit:
- no triple of the file names a triple that the file defines later, so the new objects at the end of their blocks
  never point forward: the reserve input follows the security value input (the plan: behind the system cost, which
  would change the order triple of the security value to a triple defined later), and the levelised cost row shows
  the new plant cost by a cell of the column "with new NPP" (`calculator::cell_item`, `calculator_json.js`
  `cellItem` both read a cell of the first column) instead of a new row phrase
- the BAK reproduction of the calc-validation chain (EPR) keeps its numbers by a reserve cost of 0 for the EPR, because
  the BAK study counts no reserve; the chain of the page (`new NPP vote 2027`) gets the reserve of 12.4
- the presets set no reserve cost, so the BAK base case still changes no row (`run_npp_ch_vote_cases`)
- the word `reserve` exists in `economics.json` and `ahv_vat_vote.json`, so the file repeats it; `jobs` and `risk` are
  words of the file

Planned in `npp_ch_vote.json` (every new object at the end of its block) and `npp_ch_vote_sample.html`:
- the argument "Winter supply gap" with 27 % (2025), 28 % (2024) and 36 % of the winter production 2024/25 and the BFE
  source; a new last contra argument "Jobs at risk in PV and construction" with the ZHAW source
- the triples `reserve cost` and `new NPP cost`, the `new NPP cost formula`, the input "Reserve cost of the new plant"
  with label, hint, slider, tag, order and field limits, the values, the cost difference, the annual cost and the
  break-even with the reserve, the levelised cost row and the verdict texts with the cost of the new plant
- the sources BFE, ZHAW, ElCom and the Federal Council dispatch, added to `new NPP sources` as [7] to [10]

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (arguments, sources) | "36 % of Swiss electricity and almost half of the winter electricity"; no jobs argument | 27 % / 28 % / 36 % of the winter production with the BFE source; "Jobs at risk in PV and construction" with the ZHAW source | points 1 and 2 of the review |
| `npp_ch_vote.json` (reserve cost, new NPP cost, formulas, input, values, calc-validation, row cell, verdict) | the new plant without a reserve | the reserve of 12.4 CHF/MWh (ElCom, Federal Council) in the cost of the new plant, the cost difference and the break-even | point 3 of the review, option B |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (as an exception) | the old texts and the calculation without a reserve | the same texts, sources [7] to [10], the field `n-res` and `calculate` with the reserve | the sample shows what the data shows |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, the NPP pdf | 114.4 / -7 million CHF / -0.01 Rp/kWh / 8'891 CHF/kW | 126.8 / +144 million CHF / +0.19 Rp/kWh / 7'435 CHF/kW, the new field, argument and sources | the reserve in the default; the verdict stays undecided |
| the ids of the files imported after `npp_ch_vote.json` (portfolio split, AHV vote, ABB, table editor), their snapshots, the pinned `*_ID` consts, `list.csv` | the ids before | about 20 triple ids, one formula id and four source ids further | the new objects; `test/reset_db.php` and `test/test_re_pin.php` before the next run |
| `npp_ch_vote_diff*.md` | the extra citations [9] to [11] and the 5 extra sources | the same differences with the numbers [13] to [15] | the four new sources come before the extra sources of the generated page |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit_read/system_views_read_tests.php` (`NPP_SENSITIVITY_INPUT_CELL`, `NPP_SENSITIVITY_OTHER_CELL`) | `114 (-0.01)`, `66 (-0.77)` | `114 (+0.19)`, `66 (-0.58)` | the reserve raises the average cost of every cell by 0.20 Rp/kWh; the levelised cost of the cell stays without the reserve; the plan missed these two consts, so `run_npp_ch_vote_editor` and `run_npp_sensitivity` failed (values from the `calculate` of the sample with node) |
