# the WACC of the new plant 5 % or 9 % on the NPP vote page

## Request

"do the task 1 of the NPP WACC feedback" (`docs/llm/pending.md`, "NPP vote: the feedback of an energy expert
(2026-12-01)", task 1: the plant WACC 5 % or 9 %: the tag "measured 5-9 %", the hint "9 % without state guarantees,
5 % with them" with its source, and the sensitivity column 8 % replaced by 9 %; the presets keep 5 %).

Decision of the developer (2026-12-01, open decision 2 of the task): the 9 % is a real rate like the 8 % market rate
of the ETH PSI white paper, and its source is a new source object for the feedback of the expert.

Found before the first edit:
1. the word "8" and the triple "WACC 8 percent" are used only by the third sensitivity column and its value, and no
   other import has a word "8" or "9"; so the word, the triple, the three column triples and the value are renamed
   in place to 9, which keeps their position in the file and so the ids of all later objects
2. the page numbers the sources of `new NPP sources` first and the others by their first use; the new source stays
   out of that list, so its first use in the hint of the WACC field, behind all arguments, gives it the number [16]
   and no other number moves
3. the argument "With state support and financing at 5 % instead of 8 %, two of four models build" quotes the ETH
   white paper and stays as it is; the hint keeps the ETH reading next to the new one

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (the WACC tag and hint, the word "8", the triple "WACC 8 percent", the triples of the sensitivity column 8 and its value, a new source at the end of the sources) | tag "measured 5-8 %", hint "8 % market rate for nuclear, 5 % if the state bears part of the risk", the sensitivity column "WACC 8 %" with 0.08 | tag "measured 5-9 %", hint "9 % without state guarantees, 5 % with them [expert]; ETH: 8 % market rate ..., 5 % if the state bears part of the risk [ETH]", the column "WACC 9 %" with 0.09 and the source `energy expert feedback 2026` | task 1 |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the WACC field, the sensitivity header and `wacc_levels`, the source list) | the same old texts, the column 8 % | the same new texts, the column 9 % calculated by the script, the source as item 16 without a link | the sample follows the json, so that the case reports stay at 0 |
| `docs/llm/pending.md` (the section of the feedback) | task 1 and the open decision 2 open | task 1 done with this log, decision 2 answered | the task done |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, `npp_ch_vote_editor.pdf`, `npp_ch_vote_sample_js` snapshots if any | the 8 % column, the old hint and tag, 15 sources | the 9 % column with higher costs, the new hint and tag, 16 sources | the json change |
| the db ids of the sources of the imports after the NPP vote, `list.csv` and the pinned source consts if any | — | one more source, so the later source ids may move by one: a re-pin run (`test/reset_db.php`, `test/test_re_pin.php`) before `test/test_part.php` | the new source object |
| `system_views_read_tests` (`NPP_SENSITIVITY_INPUT_CELL`, `NPP_SENSITIVITY_OTHER_CELL`, `NPP_BREAK_EVEN_TEXT`) | — | unchanged, because they are the cells of the columns 5 % and 3 % and the break-even of the inputs | the third column only |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| the 20 forms with a source dropdown (`workflow_write/*`, `views_by_object/word_add.html`) and the use cases ABB `share_buy_sell_abb_js/no_js.html`, `portfolio_split_calculator_js/no_js.html`, `table_editor.html` and `table_editor_global_warming_solution.html` | the source ids 498-531 | the same sources with the ids 499-532 | the new source got the id 498, so every source of a later import moved by one; the second table named only `list.csv` and the pinned consts |
| `src/test/resources/unit/value/list.csv` | 2570 value rows with the old source id | the same rows with the source id plus one | the same shift of the source ids |
| the sensitivity table of `npp_ch_vote.html` and of the pdf (cell 5'000 CHF/kW, column WACC 9 %); the pdf | 111 (+0.13) neutral; 70 pages | 122 (+0.31) red (`neg`); 71 pages | the higher WACC moves the first cell of the column out of the neutral band, and the longer hint and the 16th source need one page more |

The re-pin that the second table asked for was not needed: no pinned source const lies in the moved range 498-532,
so the run changed only the generated files.

Lessons learned:
1. a new source object moves the source ids of all later imports, and that shows in every page with a source dropdown
   or a source list, not only in `list.csv`; the next log with a new source names these snapshots in the second table
2. before asking for a re-pin, check whether a const pins an id of the moved range; if none does, the normal run is
   enough
3. a change of a sensitivity level can move a cell over the border of the neutral band; the second table names the
   cells whose colour changes
