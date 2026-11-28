# the ABB share page by the documented calculator structure (2026-11-28)

The differences of `src/test/resources/web/html/use_cases/share_buy_sell_abb_diff.md` (the first run of the sample
setup, `docs/llm/log/2026-11-28_share_buy_sell_abb_cases.md`) and point 5 of the review findings of `pending.md`.

## 1. the lead text, the arguments, the headings and the verdict of share_buy_sell_abb.json

### Request

"try to reduce the differences reported in share_buy_sell_abb_diff.md e.g. 'Missing in the generated page (44):
heading: ... more, heading: Arguments for buying (bull case), heading: ... more (2), heading: Arguments for selling
(bear case), heading: ... more (3), heading: Your assumptions, heading: Formulas and sources, verdict: Hold - the target
is within your margin of safety of the price'"

Asked: the fix needs new triples in `share_buy_sell_abb.json`, which move the ids of the later imports; answer: the
full fix with a re-pin, together with "the description of a pinned view" (point 5 of the review findings), which
waits for the next re-pin.

Checked before the first edit:
- the renderer (`ui_list::calculator_arguments`, `calculator_verdict`, `calculator::arguments`) follows the structure
  of `docs/json_structure.md` "Arguments and verdict", which `npp_ch_vote.json` uses and whose page shows the
  headings, the arguments and the verdict; `share_buy_sell_abb.json` has an older structure:
  - its lead text is the `calculator hint` of the page phrase, so the page shows it as the lead paragraph, while the
    sample has it collapsed behind "... more" (`calculator more`) and no lead paragraph
  - the argument list has no label, so both headings are empty; the headings are the labels of "bull case" and
    "bear case", which the renderer does not read
  - an argument item names the phrase "order book argument" and not its `supports` triple, so no item is on a side;
    the label is on that phrase and the text on the `supports` triple; the bear side `supports` "bear case", but the
    second side is the `limits` triples of the claim; the order triples order the claims and not the items
  - the verdict has no `with` phrases and no states: the states "buy verdict", "sell verdict" and "hold verdict" are
    `can be` triples of the keyword "calculator verdict"
  - the inputs and the detail tables have no label, so the page shows the default "Inputs" and "Details and sources"
- the upside (`upside formula`, -8.2 % for the numbers of the sample) compared with the margin of safety (10 %) gives
  the state in between, so hold, like the sample
- the texts of the verdict states have the placeholders `{target}`, `{upside}` etc., which the renderer does not know
  (`{result:phrase:decimals}` shows the plain number, so a percent would be shown as 0.08); the hold label has none
- the pinned view: `config.yaml` "pinned views" has no description key, `words::DESCRIPTION` does not exist, and the
  text value column is `text`, so the 450 characters fit

Planned (`share_buy_sell_abb.json`, each object where it belongs):
- "ABB share decision hint" becomes "ABB share decision more" (`calculator more`), the same object
- new "ABB share decision inputs label" "Your assumptions" and "ABB share decision detail tables label" "Formulas and
  sources"
- "bull case label" becomes "ABB share decision arguments label" with "Arguments for buying (bull case) | Arguments
  for selling (bear case)"; "bear case label" is removed, because its text is in the list label now
- the 12 argument items name the claim triples e.g. "order book argument supports bull case"; the six bear claims
  become `limits` "bull case" (e.g. "valuation argument limits bull case"); the labels of the arguments move to the
  claim triples; the order triples order the items like `npp_ch_vote.json`
- the verdict gets `with` "upside" and `with` "margin of safety" and the states "sell verdict", "buy verdict" and
  "hold verdict" in this order (below minus the threshold, above, in between)
- not in this change: the placeholders of the verdict texts, the sensitivity table as `calculator sensitivity`, the
  preset buttons (the NPP page has none without javascript either), the sources and the field values

Planned (point 5): the key `description` of the pinned view "problems" in `config.yaml` with the text of the developer
and `words::DESCRIPTION`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | the old argument, verdict and lead structure | the structure of `docs/json_structure.md` | the headings, the lead text, the arguments and the verdict of the sample |
| `src/main/resources/config.yaml`, `src/main/php/shared/const/words.php` | — | the description of the pinned view "problems" and its key const | point 5 of the review findings |
| `docs/llm/pending.md` | point 5 and "the description of a pinned view" | done | the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | 44 missing (no js) | fewer missing: the headings, "... more", the list items of the arguments and the verdict | the reports of the next run |
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | no arguments, no verdict, a lead paragraph | the arguments, the verdict, the collapsed lead text | the pages of the next run |
| the pinned `*_ID` consts, `list.csv`, the snapshots and api fixtures with an id | — | moved ids | re-pin: the ten new triples of the ABB file and the removed "bear case label" (+10, -1) move every later id of the import, the word "description" of the config moves every later word id by one; `test/reset_db.php`, `test/test_re_pin.php` and a run with `files::AUTO_UPDATE_TEST_FILES` |
| the config text values | — | one text value more | the description of the pinned view |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `share_buy_sell_abb_js.html`, `share_buy_sell_abb_no_js.html` | the seed with 278 values, 29 formulas, 8 sources and 24 results | 100 values, 4 formulas, 1 source, no results, none of them of ABB; every field and row of the page is empty | the triple "ABB share decision more" names `calculator more`, which the file neither defines nor repeats, so the triple is not ready and the error stops the import of the file after its triples (`data_object::save`): no sources, values or formulas of ABB; fixed in section 2 |
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | 44 missing (no js) | 26 missing (no js): the headings, "... more" and the arguments are shown, the verdict not; the values, the units and the tags of the fields and all cells of the rows are empty | the same: the headings and the arguments are triples, which are saved, the numbers are values and results, which are not |
| the test "... and the high case changes a row of the generated ABB share page" and the same of the low case | passed | failed | the same: without values and formulas no row of the javascript page has a number, so no input case changes one |
| the config text values | — | no change in any test file | expected was one text value more for the description of the pinned view; no fixture, list or snapshot holds a config text, the tooltip "the global issues that are expected to cause the damage ..." of the same pinned view is in none of them either, so the description changes only the word ids (`words::VERBS_ID` 907 to 908) |

### Lessons learned by llm (2026-11-28)

- a use case file repeats every borrowed system triple it names (`docs/llm/json_structure.md` "use case files"):
  before a new `to` or `from` of a use case file, check that the file defines it, because a triple that names
  a missing phrase stops the import of the file after its triples, which shows up as a page without numbers and
  not as a failed triple

## 2. the calculator more keyword in share_buy_sell_abb.json

### Request

"try to fix '... and the high case changes a row of the generated ABB share page: actual: false, expected: true'
and the same of the low case"

Checked before the first edit:
- the seed of `share_buy_sell_abb_js.html` has all triples of the file, also the new ones of section 1, but no
  value, formula or source of ABB; `data_object::save` skips the sources, the values and the formulas as soon as
  the message of the triples is not ok
- the only `from` or `to` of a triple of the file that is no word or triple of the file is `calculator more` of
  "ABB share decision more"; "ABB share decision more" is the only new triple of section 1 that is not in the seed,
  while the seed of `npp_ch_vote_js.html` has "new NPP more", because `npp_ch_vote.json` repeats the word `more`
  and the triple `calculator more`
- the verbs `with` and `limits` of the new triples are in `verbs.json`
- confirmed by the import message of the same run, which the developer pasted afterwards: "import of
  share_buy_sell_abb.json failed because the triple "ABB share decision" "has a" "calculator more" is incomplete
  ... Cannot find word or triple "calculator more"" for the file of 190394 bytes, which is the file before this
  fix (190553 bytes with the word and the triple of this section)

Planned (`share_buy_sell_abb.json`): the word `more` after `scale` and the triple `calculator more` after
`calculator tag`, both as in `calculator_keywords.json` without the `code_id`, like the other repeated calculator
keywords of the file.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | — | the word `more` and the triple `calculator more` | the import of the file is complete again |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_js.html`, `share_buy_sell_abb_no_js.html` | empty fields and rows | the numbers of the values and the results, the lead text behind "... more" | the import of the sources, the values and the formulas of ABB |
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | 26 missing, 97 different (no js) | fewer differences: the values, the units, the tags and the cells | the same |
| the tests of the high and the low case | failed | passed | the inputs of a case change the calculated rows again |
| the pinned `*_ID` consts, `list.csv`, the snapshots and api fixtures with an id | — | moved ids | re-pin: one word and one triple more in the ABB file move every later id of the import (in addition to section 1) |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | different order (0) | different order (1): the heading "Sensitivity: weighted target price by fair P/E and earnings 2027" after "Formulas and sources", while the sample has it before | not of this section, but first visible with this run: the detail tables have the heading "Formulas and sources" since section 1, and the sensitivity is still a detail table of that group and not a `calculator sensitivity`, which is one of the open points of section 1 |

The run of 20:29 after this section (the seed of `share_buy_sell_abb_js.html` has 278 values, 29 formulas, 8 sources
and 24 results again; the reports have 24 missing, 58 different and 12 only in the generated page without
javascript, 20 / 50 / 12 for standard, 20 / 53 / 12 for high and 21 / 52 / 13 for low) matches the expected
changes. The result of the tests of the high and the low case was not reported; the case reports show that the
cases change the rows of the generated page again e.g. the earnings multiple 68.5, 98.3 and 43.4 CHF and the
weighted target 55.8, 73.7 and 31.8 CHF for standard, high and low, as in the reports before section 1.

## 3. the sensitivity, the result column labels and the sources of share_buy_sell_abb.json

### Request

"try to reduce the differences reported in share_buy_sell_abb_diff.md e.g. 'Missing in the generated page (24):
table: Result | target price | weight | vs. price, table: Fair P/E | EPS 2027 3.30 USD | ..., row: Fair P/E / 16 x
... button: Consensus ... list item: ABB Ltd, Q3 2026 results press release, Zurich, 20 October 2026 (...) ...'"

Asked: the sensitivity as `calculator sensitivity` like `npp_ch_vote.json` with a re-pin, together with the labels
of the result columns; answer: yes. Asked: the sources by `{source:name}` placeholders only, or also renamed to the
citation text of the sample; answer: placeholders and rename.

Checked before the first edit:
- the result table: the columns "target price" and "weight" have no label, so `calculator::label` shows the
  capitalised phrase name "Target price" and "Weight", while the sample shows "target price" and "weight"
- the sensitivity is a detail table ("ABB share decision sensitivity" of "ABB share decision detail tables") with
  the levels as its rows and columns and 15 modelled values per cell; the renderer (`ui_list::sensitivity_table`,
  `calculator_json.js sensitivity`) reads a `calculator sensitivity` of the page phrase: its first `has a` item
  names the input of the rows (its label is the first header), the second the input of the columns, their `has a`
  items are the levels with a label, the value of the table phrase and the level replaces the input, and the items
  of its `calculator cell` list are the numbers of a cell (the first without decimals, the others as a change in
  brackets); the inputs of the axes are `fair P/E` and `EPS 2027 estimate`, the numbers of a cell the results
  `weighted target price` and `upside` of the page phrase; without javascript the cells are empty
- the file repeats neither `calculator sensitivity` nor `calculator cell` nor the word `cell`
  (`calculator_keywords.json`); `sensitivity` is a word of the file
- the sources: the texts of the file name their sources by a hand written number e.g. "[1][9]" (54 numbers in 28
  descriptions of triples, none elsewhere), which the renderer does not read, so the page lists only the sources of
  the values of the fields (`ui_list::calculator_source_ids`) by their name and adds a generated number to each
  hint (e.g. "... [4] [1"); a text with `{source:name}` gets no generated number and its sources are listed first
  in the order of the texts; the numbers of the sample are the order of the 13 sources of the file, its list items
  are a citation text per source (144 to 175 characters, `source_name` is varchar(255)); each source name is in the
  file once as a name and else only as the source of a value; no test and no code names an ABB source
- the preset buttons are missing only on the page without javascript, like on the NPP page: not in this change

Planned (`share_buy_sell_abb.json`):
- the labels "target price" and "weight" of the columns "ABB share decision column target price" and "... weight"
- "ABB share decision sensitivity" of the page phrase with `calculator sensitivity`; new "... sensitivity rows"
  (`fair P/E`, label "Fair P/E") and "... sensitivity columns" (`EPS 2027 estimate`, follower of the rows); the five
  row and the three column levels below them, the rows with the labels "16 x" to "28 x"; new "... sensitivity
  cells" (`calculator cell`) with the items `weighted target price` and `upside`; the eight values of the levels
  with the table phrase "ABB share decision sensitivity" instead of "ABB share decision" and "sensitivity"; the 15
  modelled values of the cells removed, because the page calculates them
- the word `cell` and the triples `calculator sensitivity` and `calculator cell` repeated without the `code_id`
- the 13 sources renamed to the citation text of the sample, also as the source of their values; each "[n]" of a
  text replaced by `{source:<name of the source n>}`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | the sensitivity detail table, 13 short source names, 54 hand written numbers | `calculator sensitivity`, two column labels, the citation names, the placeholders | the sensitivity table, the column labels and the source list of the sample |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | 24 missing (no js), the result and the sensitivity table only in the generated page, the sensitivity after "Formulas and sources" | the result table, the sensitivity table and its five rows and the 13 list items found; the cells of the sensitivity differ (empty without javascript, "59 (-0.18)" instead of "59 (-18 %)" with javascript); the numbers of the sources differ, because the page numbers them by the order of the texts | the reports of the next run |
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | the sensitivity in the details, the source names | the sensitivity after the result table, the citation names, the numbers of the sources in the texts | the pages of the next run |
| the pinned `*_ID` consts, `list.csv`, the snapshots and api fixtures with an id | — | moved ids | re-pin: one word, 17 triples more and 15 values less in the ABB file move every later id of the import; `test/reset_db.php`, `test/test_re_pin.php` and a run with `files::AUTO_UPDATE_TEST_FILES` |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|

