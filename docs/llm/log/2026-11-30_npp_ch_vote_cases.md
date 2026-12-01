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

#### Follow-up request of 2026-11-30

"fix the points 1, 3, 4 and 5" of the review after the run:
1. "Winter supply gap" is missing and only in the generated page at once, because the snapshot puts the number behind
   "(" on its own line, so the compare reads "( 28 % in 2024)"; the compare ignores the space after an opening bracket
3. the verdict of the page that `run_npp_sensitivity` builds from the phraseData walk reads "The break-even
   construction cost is  CHF/kW" while the server page shows 7'435; no test checks it and the code does not show
   whether only the filled page loses it (the number set back after the cells) or also the plain page (the walk), so
   the test checks the text of both pages, which the next run shows
4. the status of the review section in `pending.md` named the run as still to come
5. the comment of the two sensitivity cell consts named the second number the verdict number
(point 2, the levelised cost row with the reserve against the sensitivity cell without it, waits for a decision)

Decision on point 2: "rename the row to Cost of the new plant incl. reserve"; the sensitivity cells keep the
levelised cost without the reserve.

"do the next tasks of 'NPP vote: the review of the numbers by a reader (2026-11-30)' and remove the tasks done": the
only open task is the empty break-even of point 3; its check has not run yet, and the seed of
`npp_ch_vote_editor.html` shows that the walk sends the result (7435.0061), so the review section of `pending.md` is
replaced by a section with that task and what is known; no code change.

The same request of 2026-12-01: no task of the review is left; the break-even section of `pending.md` was removed with
its fix (`with_ids`, see "Unexpected changes"), so there is nothing to do or to remove; no code change.

"try to fix '- list item: Too late for the gap ... - list item: No cheaper electricity bill ... - list item: Accident,
waste and cluster risk ...' in '# Differences of npp_ch_vote.html to npp_ch_vote_sample.html ...'": the three
arguments differ only by the sources that the generated page cites and the sample lacks (section 2 left it to the
developer); answer: "Add them to the sample", so the sample gets the five sources of the data as [11] to [15] and
their citations.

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
| `src/test/php/utils/html_page_diff.php` (`text`, new const `BRACKET_SPACE`) and `system_views_read_tests.php` (compare tests) | the space before a punctuation mark ignored | also the space after an opening bracket ignored, with a test and a negative test (a space after a word stays) | follow-up point 1: `npp_ch_vote_diff*.md` lose "Winter supply gap" from "Missing" and "Only in the generated page" (4 → 3, 9 → 8) |
| `system_views_read_tests.php` (`run_npp_sensitivity`, new const `NPP_BREAK_EVEN_TEXT`) | no check of the verdict text | the plain and the filled page name the break-even construction cost of 7'435 CHF/kW | follow-up point 3: the next run shows which of the two loses the number; the cause is not fixed yet |
| `docs/llm/pending.md` (status of the review section); the comment of `NPP_SENSITIVITY_*_CELL` | "waiting for the run"; "the verdict number" | the run done with the open points 2 and 3; "the change of the average electricity cost incl. the reserve" | follow-up points 4 and 5 |
| `npp_ch_vote.json` (`new NPP row levelised cost label`) and `npp_ch_vote_sample.html` (as an exception) | "Levelised cost of electricity" | "Cost of the new plant incl. reserve" | decision on point 2: the row shows the levelised cost plus the reserve; the NPP snapshots, the editor fixtures and the row names in `npp_ch_vote_diff*.md` change with it |
| `npp_ch_vote_diff*.md` (run of 2026-12-01 00:05, without a new import) | "Winter supply gap" missing and only in the generated page; the row "Levelised cost of electricity" different | "Winter supply gap" gone (point 1 works); the row "Cost of the new plant incl. reserve" missing and "Levelised cost of electricity" only in the generated page (Missing 4, Different 31, Only 9) | the database still has the label of before the rename, because a changed description of `npp_ch_vote.json` reaches the page only by a new import (`npp_ch_vote.html` unchanged since 2026-11-30 21:12); the same for the four preset reports `npp_ch_vote_diff_*.md`, which press the presets on `npp_ch_vote_js.html` of the same old import (e.g. `#optimistic`: Missing 3 → 4, Different 32 → 31); no code change: after `test/reset_db.php` (or the import of the file) the row is the same on both pages and the counts are Missing 3, Different 32, Only 8 |
| `system_views_read_tests.php` (`run_npp_sensitivity`) | the break-even checks fail on the plain and on the filled page ("is  CHF/kW") | two more checks: the page of the walk reports no ambiguous number (`CALCULATOR_CELL_AMBIGUOUS`) and no other warning, whose text the failure shows | both checks fail, so the numbers set back after the cells are not the cause, but the offline page itself; the walk sends the one result (seed of `npp_ch_vote_editor.html`, 7435.0061, no phrase named twice) and the name lookup, `is_same` and `has_phrase` show no cause, so the only code path left for an empty placeholder is `calculator_result` with two equal candidates of different numbers or a missing phrase of the cache, which `$msg` names; the cause is not fixed yet |
| `npp_ch_vote_sample.html` (as an exception: more text, three contra arguments, source list) | 10 sources; "Too late ..." [2], "No cheaper electricity bill" without a source, "Accident ..." [2] | the sources SRF Blackout, 20 Minuten, SRF Axpo, SES fact sheet and SSES as [11] to [15] in the order of the generated page; [11] [12] in the more text, [2] [13], [14] and [2] [15] at the three arguments | the decision of the developer: the sample lacked the sources of the data by mistake; `npp_ch_vote_diff*.md` lose the three arguments from "Missing" and "Only in the generated page" and the 5 sources from "Only in the generated page" (after the new import: Missing 0, Only 0) |
| `src/main/php/web/component/execute/calculator_definition_report.php` (`with_ids`, new `objects_of_same_ids` and const `GROUP_ID_LISTS`) and `src/test/php/unit_ui/phrase_data_ui_tests.php` (three page cache tests with four consts) | an object whose id is not an int gets the next id of its list | only an object without id gets one, and a new value or result an id above both lists | the run of 2026-12-01 named the cause: `with_ids` replaced the compact group id `/.M-zf-yV-4N+` of the value 12000 of `construction cost 12000` by the next int id, which was the id of the break-even result, so `value_list::add_results` kept the value, warned `RESULT_DIFFERS_FROM_VALUE` and the placeholder stayed empty; a simulation on the data of `npp_ch_vote.html` gives 257 unique ids; the offline page and the editor pdf now show the compact group ids of 112 values instead of the made-up ids (e.g. the cell `val-157924066562039` of the annual production without the new plant) |
| `docs/code_test_coverage.md` (generated) and `phrase_data_ui_tests.php` (a fourth page cache test, const `CACHE_NEW_RESULT_ID`) | `page_cache` with 0 unit test calls under "no test at all" (889) | after the run: `page_cache` with 1 call under "incomplete tests" (888 / 564); with the second call it leaves both lists (888 / 563) | the coverage check failed, because the test of the row above moved `page_cache` from "no test" to "incomplete"; the second call tests that a result without id gets an id above the new value, the result side of `GROUP_ID_LISTS` that the first call did not reach; the docs file is regenerated by the run, not by hand |
| `system_views_read_tests.php` (`run_npp_sensitivity`) | two diagnostic checks: no `CALCULATOR_CELL_AMBIGUOUS` and no other message | one check that the page reports no problem, which shows the text of the message | review nit: the check of the empty message covers the ambiguous number too and names it, so the first check was redundant once the cause was found |
| `calculator_definition_report.php` (`with_ids`, `max_id`, new `has_no_id`) and `phrase_data_ui_tests.php` (two page cache tests, consts `CACHE_NUMBER_TEXT_ID`, `CACHE_ABOVE_NUMBER_TEXT_ID`) | `!isset` of the id; `max_id` counts only an int id | an empty id is no id either; `max_id` also counts an id that is a number as text (`FILTER_VALIDATE_INT`) | review nits 2 and 3: an empty id was kept, which the code before had replaced, and a new id could repeat an id sent as number text; a simulation gives `["5", 6]` for the test data and still 257 unique ids for `npp_ch_vote.html` |

## 4. the units of the NPP page like the sample

### Request

"see /docs/llm/coding.md and try to fix '## Different (31) - field: Construction cost (overnight), unit: the sample
shows "CHF/kW" and the generated page "CHF per kW" ...'" (the "Different" list of `npp_ch_vote_diff.md`).

Answers before the first edit:
- the years: "Use year (duration unit)", like the PV, AHV and ABB pages, so the two fields show "a"
- the shares: "Percent on both": the json keeps 40 %, 55 % and 30 %, the sample shows them in percent too
- the hint sources: "Add them to the sample": [2] at "Economic lifetime" and [6] at "Energy tariff 2050 without new
  plants"
- the annual amounts: "Per-year unit in the data": a unit "CHF per year" with the symbol "CHF/a"

Checked before the first edit:
- a unit is shown by its symbol if a triple "<symbol> is symbol for <unit>" exists (PV: "kWh/a", "g/kWh"); the units
  `CHF per MWh`, `CHF per kW` and `Rp per kWh` are triples of this file only, so their symbols change no other page
- `CHF per year` is defined in `ahv_vat_vote.json` (imported later) without a symbol, and the AHV sample shows
  "CHF/a", so the symbol of this file also shows "CHF/a" on the AHV page
- `year (duration unit)`, `duration unit`, `duration`, `unit` and `a` exist from `pv_lifetime_balance.json` (imported
  before), so the file re-declares them like `ahv_vat_vote.json` and they get no new id
- the calc-validation picks an operand only if all phrases of its number are in the context
  (`data_object::number_by_names`), so each context that names a changed number changes with it
- the annual results are subsidy need, trade value, annual security value, annual cost with and without new NPP,
  cost difference, household bill with and without new NPP and household bill change; the BAK values subsidy need,
  value added and annual security value are "per year" in their description; the investment and the interest during
  construction stay in CHF, because they are paid once
- the sample presets set no share, so only the three fields, their `calc_data` entries and `calculate` change
- not asked and left: the row "Annual production" ("0 TWh | 12.14 TWh" against "0.00 TWh | +12.14 TWh") and the
  order of the fields

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (words, triples, values, calc-validation) | "CHF per kW", "CHF per MWh", "Rp per kWh"; the construction time and the lifetime in `year` | the symbols "CHF/kW", "CHF/MWh", "Rp/kWh"; the durations in `year (duration unit)` with the symbol "a" | the units of the fields and rows like the sample |
| `npp_ch_vote.json` (triples, values, calc-validation) | the annual results and the three annual BAK values in `CHF` | in `CHF per year` with the symbol "CHF/a", the contexts that name them too | the annual rows like the sample ("million CHF/a", "CHF/a") |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (as an exception) | the three shares as 0.4, 0.55, 0.3 "share"; two hints without a source | 40, 55, 30 "%" (fields, `calc_data`, `calculate` divides by 100); the hints with [2] and [6] | the decisions of the developer |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, the editor fixtures, `npp_ch_vote_diff*.md` | the units "CHF per kW", "million CHF" ... | the symbols; "Different" of `npp_ch_vote_diff.md` from 31 to 1 (the row "Annual production") | the units of the data |
| the ids of the files imported after `npp_ch_vote.json`, their snapshots, the pinned `*_ID` consts, `list.csv` | the ids before | 4 word ids and 5 triple ids further (the symbols and `CHF per year`) | `test/reset_db.php` and `test/test_re_pin.php` before the next run |
| `ahv_vat_vote.html`, `ahv_vat_vote_single.html` and the AHV report | "CHF per year" | "CHF/a" | the symbol of `CHF per year` is defined by this file; the AHV sample already shows "CHF/a" |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit_write/update_put_write_tests.php` `NPP_PRESET_CLEARED_PHRASES` and the class-`use` of `words` | `[words::YEAR, 'construction time', 'Academies pessimistic scenario']` | `['year (duration unit)', ...]`; the `use` of `words` removed, because this was its last use | the value of the Academies construction time now has `year (duration unit)`, so the load by `year` found no value: "put the removed value" could not find the group id, "... but another user still sees it" got no number and the undo sent an empty number |

Lesson: a unit change of a value moves every test that selects the value by its phrases; a grep of the tests for the changed phrases belongs to the check before the run.

## 5. the open findings of the preset cases

### Request

"fix both preset findings" of `docs/llm/pending.md` "NPP vote: the open findings of the preset cases (2026-11-30)":
the preset link "Optimistic (5'000 CHF/kW)" of the server page leaves out the construction cost, and the preset
"Recent projects (12'000 CHF/kW)" sets the capacity to 0.

Found before the first edit:
1. the server preset (`ui_list::calculator_preset_query`) takes a number only if exactly one value has the preset and
   the field (`calculator_general_value`), but the 5'000 and the 12'000 are there twice: as a preset value
   `[ETH low scenario, overnight construction cost, CHF per kW]` and as the value of the source with `new NPP`; the
   browser (`applyPreset` → `cellEntry`) takes the value with the fewest phrases, which `calculator_result` does on the
   server, so the server preset takes the same rule
2. the construction cost of 12'000 is in the data already; the capacity 0 is the ETH fact
   `[new NPP, ETH high scenario, capacity, GW]` = 0 (the models build none at this cost), which the preset takes as
   its capacity, because the preset is the phrase of the ETH scenario; with the rule of 1 the ETH low preset would
   find the two facts 2.6 and 4.9 GW with the fewest phrases and report them as ambiguous

Question: how should the presets keep the capacity of the base case? Answer: "Base capacity values": the two ETH
presets get the capacity of the base case as a value with fewer phrases than the facts.

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` `calculator_preset_query` | `calculator_general_value([$preset, $phr], ...)`: only one value | `calculator_result([$preset, $phr], ...)`: the fewest phrases, an ambiguous number reported | finding 1: the server preset picks the number like the browser |
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (end of the preset values) | — | `[ETH low scenario, capacity, GW]` and `[ETH high scenario, capacity, GW]` = 1.63, source BAK, with a description | finding 2 and the ambiguous capacity of the ETH low preset |
| `src/test/php/unit_ui/use_case_ui_tests.php` and `src/test/php/create/test_values.php` (new factory `value_list_calculator_preset_two_ui`) | the preset link with one value | also the value with the fewest phrases, and none for two different numbers with the fewest phrases (reported) | the tests of the new rule, written first |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, the editor fixtures | the optimistic link `n2518=5&n-4011=8`; the recent link without construction cost | the links with the construction cost (`n-<id>=5000`, `=12000`) and the capacity 1.63 | finding 1 and the new values |
| `npp_ch_vote_diff_optimistic.md`, `npp_ch_vote_diff_recent.md` | recent: Missing 1, Different 16, Only 1 | recent like the other three cases: only the row "Annual production" and the field order | finding 2 |
| the page data of the walk, the setup of the editor pdf, `list.csv` of the values | — | two values more; no word or triple id moves, because a value id is its phrase group | the new values |
| `ahv_vat_vote.html`, `ahv_vat_vote_single.html` and the AHV reports | the preset link "example household" without the five fields that two or three values name | with `normal-rate spending` 4050, `wage` 8000, `federal cut share` 240, `indirect cost` 0 and `13th AHV pension received` 0, like the browser | the rule of finding 1 holds for every page; a check of the json of the AHV and the ABB page finds no field with an ambiguous number, so no new warning |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (the description of the capacity of the ETH high scenario) | "... not the capacity that the ETH models build at this cost (none)" | "the EPR of the base case, which the preset keeps, because the ETH models build no new plant at this cost" | nit 4 of the review of 2026-12-01: "(none)" was unclear; the description is shown in the page data of `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html` and the editor pdf, so these snapshots change by this text |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the row annual production and `render`) | the column without the plant as the fixed text `0 TWh` and the difference by `fmt_unit` as `12.14 TWh` | `0.00 TWh` and the difference by `fmt_signed` as `+12.14 TWh` | nit 5 of the review of 2026-12-01, the last difference of all five case reports: the sample lacked the sign by mistake, because each other difference cell of its script uses `fmt_signed` and the fixed text did not have the two decimals of the column; the sign class `pos` is the neutral deep blue, so a plus is no warning; the five `npp_ch_vote_diff*.md` reports lose this row |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the input panel and the assumptions) | the fields capacity, renewable alternative, system cost, secured winter supply and reserve cost in the input panel after the construction time | the same five field blocks unchanged at the end of the collapsed assumptions after the decision threshold | the "Different order" of the fields in all five case reports: the request of 2026-11-23 (`2026-11-23_npp_assumptions.md`) moved the four fields to the assumptions and the reserve cost of 2026-11-30 followed them, but the sample kept its old order; the json is right, so the sample follows it. The "Different (1)" row of the annual production of the same reports is already fixed by the signed difference above and goes with the next run, because the reports of 09:43 are older than that fix |
