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
