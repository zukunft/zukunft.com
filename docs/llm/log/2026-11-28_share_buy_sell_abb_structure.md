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
| `share_buy_sell_abb_diff.md`, `_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | 13 list items of the sources missing | 6 still missing: Robotics to SoftBank, Simply Wall St, Bernstein, Börse Express, Deutsche Bank and the Q3 results page; "Orders do not fully reach the bottom line" has no source number, "Portfolio shifted ..." only [1], the hint of the fair EV/EBITA multiple none | the phraseData answer (`phrase_data::phrase_vars`) has only the sources of the values, and `ui_list::calculator_source_ids` and `calculator_json.js textSources` give a `{source:name}` of another source no number; five of the sources are named only by a text, Deutsche Bank by nothing: section 4 |
| `share_buy_sell_abb_diff_standard.md`, `_diff_high.md`, `_diff_low.md` | — | the cells of the sensitivity empty also with javascript | `calculator_json.js` fills the cells only while the table is open (`sensitivityOpen`), and the case runner reads the page with the table closed; the page without javascript fills them never, because `system_page::calculation_result` fills them only for the pdf: section 4 |
| the pinned `*_ID` consts | — | no change | the pinned ids are imported before the ABB file, so only `list.csv`, the snapshots and the api fixtures with a later id changed (triple ids +15, because `calculator sensitivity` and `calculator cell` already exist) |

The run after this section: the reports have 20 missing, 68 different and 15 only in the generated page without
javascript (24 / 58 / 12 before), 16 missing for standard and high and 17 for low (20 / 20 / 21 before); the result
table, the sensitivity table with its five rows, the labels of the result columns and 7 of the 13 sources are found.
"different order" is 0.

## 4. the sources named only by a text and the cells of the sensitivity

### Request

"fix the review findings 1 to 3" of the review of section 3: (1) the sources that only a text names are dropped,
(2) the cells of the sensitivity are empty, (3) the unexpected changes of section 3 are not logged.

Asked for (2): the page of the server always fills the cells and a test script opens the table of the page of the
browser before the case runner reads it, or only the server page, or the script fills the cells always, or skip;
answer: the server page fills them and the test opens the table (the page of the browser stays lazy for the user).

Checked before the first edit:
- the page of the server and the seed of the page of the browser both get their sources from the phraseData answer
  (`view_exe::add_calculator_data`, `phrase_data_ui::fill`, `calculator_json.js` `seed.sources`), whose sources are
  `value_list::source_lst`, so a source that no value has is in neither; `ui_list::calculator_source_ids` and
  `calculator_json.js textSources` already list the sources of the `{source:name}` placeholders first, if the data
  has them
- `source::load_by_name` (`sandbox_named`) has its tested sql (`db/ref/source_by_name.sql`), so no new sql statement
  is needed; a page names few sources only by a text (five on the ABB page)
- `system_page::calculation_result` is called only by the server page (`component_exe`, `CALCULATION_RESULT`) and by
  the pdf (`calculator_definition_report`, `$filled = true`); the page of the browser is `system_page::calculator_json`
  and never calls it; the script of the server page (`calculator.js`) has no sensitivity, so its cells stay empty in
  every browser
- `system_views_read_tests::run_npp_sensitivity` compares the filled table with the default of `calculation_result`
  and checks that each number is set back afterward; with the default kept at false it stays valid
- `src/test/js/npp_ch_vote_sensitivity_cases.js` opens the table on the load before `use_case_cases.js` reads the
  page; the load listener of `share_buy_sell_abb_cases.js` is added before the one of `use_case_cases.js`
  (`headless_browser::page_copy` adds the scripts in this order); the sample has no `details.sensitivity`, its script
  fills the cells itself

Planned:
- `phrase_data::phrase_vars`: the sources of the values plus the sources that a description of an exported word or
  triple names by `{source:name}`, each loaded by its name
- `phrase_data_read_tests`: the phraseData answer of the ABB share decision has every source that a text names, and
  (negative) no source that neither a text nor a value names
- `component_exe`: `calculation_result` with `$filled = true`, so the page of the server fills the cells; the
  docblocks of `calculation_result` and `ui_list::calculator_sensitivity`, the names of the negative test of
  `run_npp_sensitivity`
- `share_buy_sell_abb_cases.js`: opens the sensitivity table on the load like `npp_ch_vote_sensitivity_cases.js`
- `docs/llm/new_view_sample_pv_balance.md`: the sources of the placeholders in the row "sources"
- found while editing: `calculator.js` calculates the results of the server page again after an input, but not the
  cells of the sensitivity, so the filled cells would show the numbers of the stored inputs; the table gets the style
  `styles::CALC_SENSITIVITY` (`sensitivity`, the same as `STYLE.sensitivity` of `calculator_json.js`) and
  `calculator.js` empties its cells after an input; a test in `use_case_ui_tests` for the style; the server page and
  the empty cells after an input in `docs/llm/frontend.md` "Javascript only for the calculator"

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/export/phrase_data.php` | the sources of the values | plus the sources of the placeholders of the texts | the sources that only a text names |
| `src/test/php/unit_read/phrase_data_read_tests.php` | — | a subheader for the sources of the texts | the test of the change |
| `src/main/php/web/component/component_exe.php`, `system_page.php`, `ui_list.php` | the server page leaves the cells empty | the server page fills them | the cells of the sensitivity |
| `src/test/php/unit_read/system_views_read_tests.php` | "... but the page leaves the cells empty" | the name for the default without filled cells | the test name |
| `src/test/js/share_buy_sell_abb_cases.js` | — | opens the sensitivity on the load | the cells of the case reports |
| `docs/llm/new_view_sample_pv_balance.md` | the sources of the values | first the sources of the placeholders | the docs |
| `src/main/php/web/html/styles.php`, `ui_list::sensitivity_table` | `<details>` | `<details class="sensitivity">` | the style by which `calculator.js` finds the cells |
| `src/main/resources/script/calculator.js` | — | `clearSensitivity` after an input | no stale numbers of the server in the cells |
| `src/test/php/unit_ui/use_case_ui_tests.php` | — | the style of the sensitivity block | the test of the style |
| `docs/llm/frontend.md` | — | the server page fills the cells, `calculator.js` empties them after an input | the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff*.md` | 6 sources missing, the cells empty | 5 sources found (Deutsche Bank stays missing, nothing names it), the cells with numbers e.g. "59 (-0.18)" against "59 (-18 %)" of the sample | the reports of the next run |
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | 7 sources of the page | 12 sources, the cells of the server page filled, the seed with 5 sources more | the pages of the next run |
| `npp_ch_vote.html`, `npp_ch_vote_diff.md` and the other server pages with a sensitivity | empty cells, `<details>` | filled cells, `<details class="sensitivity">` | the server page fills them |
| the pdf of the calculator editor of a page with a sensitivity (`calculator_definition_report`) | `<details>` | `<details class="sensitivity">` | the same table |
| `phrase_data_pv_install.json` (api actual file), `phrase_data_table_editor.json` | — | only if a text of these pages names a source without a value | the phraseData answer |
| the run time of the server page of a page with a sensitivity | — | one calculation of the page per cell more (15 on the ABB page, as for the pdf) | the filled cells |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|


## 5. the fixed numbering of the sources, the spacing of the source numbers and the presets

### Request

"try to reduce the differences reported in share_buy_sell_abb_diff.md e.g. 'Missing in the generated page (20):
button: Consensus ... list item: Record profitability ... [1][2] ... list item: ABB Ltd, 8 October 2025: sale of
Robotics ...'"

The report is still the one of the run before section 4 (23:33, section 4 was edited at 00:50), so the six missing
sources are left to the fix of section 4.

Asked: the numbers of the sources (an optional fixed order of a page, always the order of the data, or the order of
the first citation as now); answer: an optional fixed order. Asked: the presets on the page of the server; answer
first: as forms; asked again after the check below (defer, the server calculates with the numbers of the url, or a
preset saves its numbers); answer: defer. Asked: the white space between two source numbers and before a punctuation
mark in the comparison; answer: normalise it on both sides.

Checked before the first edit:
- the ten arguments differ only by their source numbers: the sample numbers the 13 sources in the order of the
  file (1 to 13), the page by their first citation in the lead text, the arguments and the hints
  (`calculator::text_sources`, `calculator_json.js textSources`); the first citations of the sample are in the order
  1, 2, 4, 5, 11, 13, 6, 10, 3, 9, 7, 8, so no order of the texts gives the numbers of the sample; the NPP page
  numbers by the first citation too and matches its own sample except one hint
- the generated html writes `<span class="ref">[1]</span><span class="ref">[3]</span>;` without white space, but
  `library::format_html` puts each span on its own line, so the comparison of the snapshot reads "[1] [3]" and
  "[2] ;"; `html_page_diff::text` collapses the white space of every text
- a source placeholder is resolved only against the sources of the data, which section 4 extends by the sources
  that a description names; so a text property of the page whose placeholders name the sources in the wanted order
  numbers them, if it is the first text of `text_sources`, and also adds a source that no other text names
  (Deutsche Bank); `calculator more` is such a text property (`own_text` of the page or of its base)
- `calculator_keywords.json` is imported as the last step of the db setup, so a new keyword moves no id of a tested
  phrase; the word `sources` exists in `editor_views.json`; the ABB file must repeat the word and the keyword triple
- the calculator editor keeps every triple that it does not manage unchanged (`MANAGED.triples`), so the new
  property survives an editor save, but it cannot be edited there yet and a renamed source does not change it
- the presets: the page of the server calculates its results from the stored values only (`ui_list::calculator_numbers`
  ignores the url), and its only form is the post of the save, so a preset as a get form would change the fields
  but not the results: deferred to `docs/llm/pending.md`
- the test fixture `test_triples::calculator_zh_decision` counts its ids down from 1968 to 1916, the next fixture
  starts at 1900, so two triples at its end move no id

Planned:
- `triples::CALCULATOR_SOURCES` (`calculator sources`, `system_calculator_sources`) in `CALCULATOR_KEYWORDS` and the
  keyword triple in `calculator_keywords.json`: text property, the placeholders of its description name the sources
  of the page in the order of their numbers; found while editing: not in `CALCULATOR_PROPOSED`, because
  `import_tests` requires every proposed element in the calculator editor sample (a test resource), which the editor
  cannot edit yet, so its code id is checked with the other keywords outside the proposed ones in `import_tests`
- `calculator::source_order` and `text_sources` with this text first; `calculator_json.js textSources` the same, the
  key `sources` in `system_page::CALC_PAGE_KEYWORDS`
- `share_buy_sell_abb.json`: the word `sources`, the keyword triple and "ABB share decision sources" with the 13
  sources in the order of the sample
- `html_page_diff::text`: no white space between a source number and a following source number or punctuation mark
- the test fixture: the keyword and "Zurich sources" at the end of `calculator_zh_decision`; a test in
  `use_case_ui_tests` that the order text comes first and (negative) that a page without it names no source by it
- the docs: `new_view_sample_pv_balance.md` (the keyword and the row sources), `pending.md` (the presets, the
  editor support of the new property)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/shared/const/triples.php` | — | `CALCULATOR_SOURCES` | the new keyword |
| `src/main/resources/messages/calculator_keywords.json` | — | the word `sources` and `calculator sources` | the new keyword |
| `src/main/php/web/component/execute/calculator.php`, `system_page.php`, `src/main/resources/script/calculator_json.js` | the first citation | the order text first | the fixed numbering |
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | — | the word, the keyword triple and "ABB share decision sources" | the numbers of the sample |
| `src/test/php/utils/html_page_diff.php` | "[1] [3]", "[2] ;" | "[1][3]", "[2];" | the spacing of the formatter |
| `src/test/php/unit_read/system_views_read_tests.php` (`assert_sample_items`) | — | the source numbers read the same with and without white space, (negative) another number differs | the test of the spacing |
| `src/test/php/unit/import_tests.php` | — | the code id of `calculator sources` | the test of the keyword |
| `src/test/php/create/test_triples.php`, `src/test/php/const/triple_names.php`, `src/test/php/unit_ui/use_case_ui_tests.php` | — | the fixture and the test of the order | the test of the change |
| `docs/llm/new_view_sample_pv_balance.md`, `docs/llm/pending.md` | — | the keyword, the presets and the editor | the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff*.md` | the ten arguments and the hints with other numbers, six sources missing (with section 4) | the arguments and the hints found or with the same numbers, the 13 sources found; the presets still missing without javascript | the reports of the next run |
| every `*_diff*.md` with source numbers e.g. `npp_ch_vote_diff.md` | "[2] [5]" | "[2][5]" | the normalised spacing on both sides |
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | — | the numbers of the sample, the seed with the triple of the order | the pages of the next run |
| `list.csv`, the snapshots and api fixtures with an id after the ABB file | — | moved ids | re-pin: one word, two triples more in the ABB file; `test/reset_db.php`, `test/test_re_pin.php` and a run with `files::AUTO_UPDATE_TEST_FILES` |
| the snapshots of the calculator editor of the test fixture | — | the triple "Zurich sources" in the data, if a snapshot shows it | the extended fixture |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/calculator_keywords.json` | the description of `calculator sources` explains its syntax by a literal `{source:name}` | "by source placeholders" without the literal | run: "the phrase data of the ABB share decision contains every source that a text names" expected the 13 sources and "name", because the walk exports the keyword triple with its description; the export itself skips "name" (no source of that name), so only the test saw it; a description of a keyword must not contain a placeholder |
| `src/test/php/const/triple_names.php`, `list.csv`, the snapshots, `index.html`, `nnp`, `pv`, `portfolio_split` | `SHARE_RATIO_ID` 3805, the pinned view -3810 | 3806, -3811 | the check above was wrong: the keyword file is the last of the system data, but the use cases of `files::USE_CASE_FILES_APPENDED` (PV lifetime balance, NPP, portfolio split, AHV, ABB) are imported after it, so the new keyword triple moves their triple ids by one; the run with `files::AUTO_UPDATE_TEST_FILES` has re-pinned them |


## 6. the review findings 2 to 4 of the run of 2026-11-29

### Request

"fix the review findings 2 to 4": 2. `docs/json_structure.md` does not describe the keyword `calculator sources` and
not the order of the source numbers; 3. the check of section 5 that the new keyword moves no tested id was wrong;
4. on the page of the server with its script, `calculator.js` empties the cells of the sensitivity after an input
without a hint, so the user sees an empty table.

Checked before the first edit:
- `docs/json_structure.md` "Arguments and verdict" describes `calculator more`, the placeholder table explains
  `{source:name}` without the numbers
- finding 4 is a consequence of the design of section 4 (`calculator.js` does not calculate the sensitivity); a
  hint needs a translated message and a test, so the finding is fixed as a planned prompt in `pending.md`, as the
  review proposed

Planned:
- `docs/json_structure.md`: the keyword `calculator sources` below `calculator more` and the order of the numbers in
  the row of `{source:name}`
- this log: the correction of the check of section 5 as an unexpected change of section 5 (its tables are frozen)
- `docs/llm/pending.md`: the empty sensitivity table after an input in "calculator page without javascript"

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `docs/json_structure.md` | — | the keyword `calculator sources`, the numbers of `{source:name}` | finding 2 |
| `docs/llm/log/2026-11-28_share_buy_sell_abb_structure.md` | — | the moved ids in the unexpected changes of section 5 | finding 3 |
| `docs/llm/pending.md` | — | the empty sensitivity table after an input | finding 4 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | only docs change |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|


## 7. the values of the share, the exchange rate, the presets and the terminal growth of the ABB page

### Request

"try to reduce the differences reported in share_buy_sell_abb_diff.md e.g. 'Missing in the generated page (4):
button: Consensus ... Different (55): field: Share price, tag ... field: US dollar in Swiss francs, value: the
sample shows "0.83" and the generated page "0.9" ... row: Fair P/E / 16 x, cells: ... "63 (-0.08) ..." ... Only in
the generated page (5): ... list item: bank reporting bank leu client xy'"

Asked: how the walk reaches `ABB share`; answer: change the ABB page triple. Asked: how the field of the terminal
growth is separated from the modelled factor; answer: an own phrase for the factor.

Checked before the first edit:
- the share price, the dividends, the market capitalisation and the analyst consensus target are values of
  `ABB share`, which the page data does not contain (no 72.88 in the seed of `share_buy_sell_abb_js.html`): the
  page phrase is "decision of ABB share" and `phrase_data::built_from` follows the from side only, which is the word
  `decision`, so `ABB share` is never walked; the PV, NPP and portfolio pages have the triple of their base on the
  from side (e.g. `PV installation` · `kind of` · `example`); the empty fields (share price, dividend, trailing EPS),
  the row Analyst consensus and the constant upside "(-0.08)" of the sensitivity cells (the upside needs the price)
  follow from it
- the exchange rate: seven formulas use `"exchange rate"`, which the value of the portfolio split
  (`exchange rate`, `CHF per USD` = 0.9, source "bank reporting bank leu client xy") also has, with fewer phrases
  than the ABB value (`US dollar`, `Swiss franc`, `exchange rate`, `October`, `2026`, `CHF per USD` = 0.83), so the
  results use 0.9 (earnings multiple 3.75 x 22 x 0.9 = 74.3 instead of 68.47); only the ABB value has `US dollar`
- the field of the cash flow growth shows 0.11 of the bull case: the 25 preset values have the page phrase, so they
  rank like the value of the page (`ui_list::calculator_value` page rank 0) and the tie is decided by the number;
  the preset values of the NPP page have no page phrase; the preset phrases are triples, so the walk still adds
  their values
- the field of the terminal growth shows 18.636364: the modelled value `present value factor`, `terminal growth`
  is an operand of the discounted cash flow, so it ranks before the assumed 2.5 %; `present value` is the triple
  "value kind of present", so the new phrase is the triple `terminal value` = "value kind of terminal"
- the units ("$" for USD, no "billion"), the format of the sensitivity cells as percent and the presets without
  javascript are left for a later step

Planned:
- `share_buy_sell_abb.json`: "ABB share decision" = `ABB share` · `kind of` · `decision` with its name and description
- the seven formulas with `"exchange rate","US dollar"`
- the 25 preset values without `ABB share decision`
- the triple `terminal value` at the end of the triples, the modelled value, the discounted cash flow formula and the
  context of its calc validation with `terminal value` instead of `terminal growth`

#### Follow-up request of 2026-11-29

"fix the review findings 1, 4 and 5" of the review of the first run: 1. the share price is shown twice, as the field
"Share price" and as the assumption "close price ABB share", because `system_page::calculator_input` skips in the
assumptions only the phrases of the assumption items and not of the inputs; 4. the two new asserts of
`phrase_data_read_tests.php` read a `??` and a call chain in the assert line; 5. the unexpected changes of this
section are still empty. The changes are rows of "Unexpected changes".

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | "decision of ABB share" | `ABB share` · `kind of` · `decision` | the values of the share in the page data |
| ″ | `"exchange rate"` in seven formulas | `"exchange rate","US dollar"` | the exchange rate of the ABB page |
| ″ | the 25 preset values with `ABB share decision` | without it | the fields show the values of the page, not of a preset |
| ″ | `present value factor`, `terminal growth` | `present value factor`, `terminal value` and the triple `terminal value` | the field of the terminal growth shows the assumption |
| `src/test/php/unit_read/phrase_data_read_tests.php`, `src/test/php/const/triple_names.php` | — | the values of `ABB share` in the page data, (negative) no value of `ABB Electrification`; `ABB_SHARE` | added while editing: the test of the walk |
| `docs/json_structure.md` | — | the values of the triple on the from side of a page phrase | added while editing: the rule behind the change |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff*.md` | the share price, the dividend and the trailing EPS empty, 0.9, the cash flow growth 11, the terminal growth 18.636364, the analyst consensus row, the sensitivity "(-0.08)", the source bank leu | the numbers of the sample or closer to them; the units and the format of the sensitivity cells still differ | the reports of the next run |
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html`, `phrase_data` api fixtures of the ABB page | — | the values of `ABB share`, other results | the pages of the next run |
| `list.csv`, the snapshots and api fixtures with an id after the ABB file | — | moved ids | re-pin: one triple more in the ABB file; `test/reset_db.php`, `test/test_re_pin.php` and a run with `files::AUTO_UPDATE_TEST_FILES` |
| `src/test/php/unit_read/phrase_data_read_tests.php` (the ABB sources) | — | maybe more sources of values | the walk adds the values of `ABB share` and their sources |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_diff*.md` | — | the assumption field "close price ABB share" next to the field "Share price" | run: the share price is now a value of the page data without the page phrase, which `ui_list::assumption_fields` shows unless a phrase of `$skip` names it, and `system_page::calculator_input` passes only the phrases of the assumption items; the older extra fields "ABB EPS 2027 estimate", "ABB guidance free cash flow" and "ABB share analyst consensus target price" are inputs too and have the same cause |
| `share_buy_sell_abb_diff.md` | the trailing EPS empty | still empty | run: the expected change was wrong, because `trailing EPS` is a formula result and not a value, so the page of the server has no number for the field; the trailing P/E (31.81) shows that the calculation has it; left |
| `share_buy_sell_abb_diff.md` | the row Analyst consensus | still "5.65 % \|  \| +5.65 %" | run: the expected change was wrong, the row does not differ for the missing price only; the target cell shows the upside and the weight is empty; left, like the empty placeholders of the verdict text |
| `src/main/php/web/component/execute/system_page.php` (`calculator_input`) | `$listed` of the assumption items | of the inputs and the assumption items | follow-up finding 1: a value that a field shows is no assumption, also an input value without the page phrase |
| `src/main/php/web/component/execute/ui_list.php` (`assumption_fields`) | `$skip` e.g. the assumptions | e.g. the inputs and the assumptions | follow-up finding 1: the docblock of the parameter |
| `src/test/php/unit_ui/use_case_ui_tests.php` (assumptions) | — | the assumptions of a calculator list a value that no field shows, (negative) but not the value of an input | follow-up finding 1: the test of the fix with the calculator reader test, whose inhabitants are an input only |
| `src/test/php/unit_read/phrase_data_read_tests.php` | the `??` and the call chain in the two asserts | named variables in the line before | follow-up finding 4 |
| this log | the empty unexpected changes | these rows | follow-up finding 5 |
| `src/test/php/unit_write/a_selected_test.php` | the PV, portfolio split and NPP pages off | on | follow-up finding 1: their assumptions lose a field if one of their input values lacks the page phrase |

A value that the walk adds without the page phrase is an assumption of the page unless a field shows it, so a change
of the walk is checked against the assumption fields too; and the field of a formula result has no number on the page
of the server, which an expected change has to know.


## 8. the sub texts of the rows, the verdict and the sensitivity cells of the ABB page

### Request

"try to reduce the differences reported in share_buy_sell_abb_diff.md e.g. 'Missing in the generated page (4) ...
Different (46) ... Only in the generated page (5) ...'" (the report of the run before the fix of section 7, so the four
assumption fields of "Only in the generated page" go with that fix)

Asked: which of the separate causes this change fixes; answer: the row sub texts, the verdict placeholders, the
sensitivity as percent and the units. A log section has at most three expected changes, so the units are section 9.

Checked before the first edit:
- the row hints of the ABB file name phrases in curly brackets (`calculator_hint_numbers`), but
  `{EPS 2027 estimate in CHF}`, `{growth}` and `{years}` are no phrases, so the hint is empty; the others show the
  rough number with its unit before the unit of the text ("8.30 $ billion USD", "1.59 % %", "3.0 a years") and the
  dividend yield prefers the stored value of 2025 (1.59 %) to the result (1.29 %); a hint with a `{result:...}`
  placeholder is shown by `calculator_text` (`calculator_sub`, `calculator_json.js` row sub text), which takes the result
  first and the named decimals, as the sample does
- the verdict texts use `{target}`, `{upside}` etc., which no renderer knows; `calculator_text` knows
  `{result:phrase:decimals}`, but shows a percent as the ratio (-0.08 instead of -8), and the label of a verdict state is
  only escaped (`ui_list::calculator_verdict`, `calculator_json.js` verdict); the sample shows the size of the upside in
  the labels, so the sell label needs a number that is positive for a negative upside: the formula `downside`; the
  scale of the verdict has no limits, so the meter and the scale text are missing
- the sensitivity cells show the change of the upside as the ratio with two decimals (`ui_list::sensitivity_text`,
  `calculator_json.js` sensitivity), the sample as a whole percent ("-18 %")
- no other page has a `{result:...}` placeholder of a percent (only the NPP page, in CHF and Rp/kWh), and the NPP
  sensitivity changes are no percent, so both keep their texts

Planned:
- `share_buy_sell_abb.json`: the row hints of the earnings multiple, the discounted cash flow, the enterprise value
  multiple, the expected return and the PEG with `{result:phrase:decimals}`, the hint of the buy threshold as the sample
- the verdict labels and hints with `{result:phrase:decimals}`, the word and the formula `downside`, the limits of the
  verdict scale and its description without the explanation, which the third part of the scale would show
- `ui_list::calculator_text` and `calculator_json.js` `textHtml` show a percent result in percent, and the label of a
  verdict state gets its placeholders
- `ui_list::sensitivity_change` and `calculator_json.js` `sensitivityChange` show a percent change in whole percent

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` (row hints) | `{EPS 2027 estimate in CHF}`, `{growth}`, `{years}`, `{dividend yield} %` etc. | `{result:phrase:decimals}`; the buy threshold hint as the sample | the sub texts of the rows as the sample |
| `share_buy_sell_abb.json` (verdict), `src/main/php/web/component/execute/ui_list.php` (`calculator_text`, `calculator_verdict`), `src/main/resources/script/calculator_json.js` (`textHtml`, `verdict`), `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/create/test_values.php`, `docs/json_structure.md` | `{target}` etc., a percent as the ratio, the label only escaped, no scale limits | `{result:...}`, a percent result in percent, the label with placeholders, the word and formula `downside`, the scale limits; the tests of a percent placeholder and of a label placeholder | the verdict as the sample |
| `ui_list.php` (`sensitivity_text`, `sensitivity_change`), `calculator_json.js` (`sensitivity`), `use_case_ui_tests.php`, `docs/json_structure.md` | " (-0.18)" | " (-18 %)" for a percent, " (+0.25)" for another number | the sensitivity cells as the sample |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff*.md`, `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | the differences of the sub texts, the verdict and the sensitivity | fewer; the verdict of the low case "Sell - ... 19 % above" | the reports and pages of the next run |
| `list.csv`, the snapshots and api fixtures with an id after the ABB file, the pinned ids of the table editor sample | — | moved ids | re-pin: one word and one formula more in the ABB file; `test/reset_db.php`, `test/test_re_pin.php` and a run with `files::AUTO_UPDATE_TEST_FILES` |
| the snapshots of the NPP page | — | none | its placeholders and sensitivity changes are no percent |
| the other tests of the decision page in `use_case_ui_tests.php` | — | the label "Clear no with 50" in the verdict of the second state | the test fixture `test_triples::calculator_zh_decision` has the label at its end; no snapshot shows the fixture |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|


## 9. the units of the ABB page

### Request

The fourth cause of the request of section 8: the units of the fields and the cells.

Asked: the symbol or the ISO code of a currency; answer: keep the symbol ("$" for USD stays a difference). Asked: the
scaling in the unit; answer: in the fields and in the cells. Asked: the unit "%/a"; answer: add percent per year.

Checked before the first edit:
- `ui_list::unit_name` and `calculator_json.js` `unitOf` take only a measure, a ratio unit or a percent, so the
  scaling is lost: a field shows "5 $" for 5 billion USD and the cell of the market capitalisation "131.8 CHF" for the
  result in billion CHF, which is wrong by the factor of the scaling; a converted cell takes its unit from the
  conversion (`calculator_cell_unit`, `numberText`), also without the scaling
- `factor` has the type factor and no measure, so a fair P/E and the EV/EBITA show no unit, although the page data has
  "x is symbol for factor"
- a percent field always shows "%" (`field_unit`, `fieldUnit`), and the save divides the entered number by 100 only if
  the unit var of the field is exactly "%" (`frontend::calculator_stored_number`, `calculator_save_map`); so a field
  of percent per year shows the symbol of its percent phrase, but sends "%" as its unit
- a percent typed triple is a ratio unit, which is never shown times 100 (`phrase::is_ratio_unit`), so percent per
  year is a word with the type percent
- the field of the years of the explicit stage shows the modelled present value factor (an operand of the discounted
  cash flow), so it has no unit "a" and its hint is the description of the factor, like the terminal growth of section 7
- `CHF per USD` has no symbol, so its name is shown instead of "CHF/USD"

Planned:
- `ui_list::unit_name` and `unitOf`: the name of the scaling before the unit, also alone e.g. "billion" for the shares
  outstanding, and the symbol of a factor; `calculator_cell_unit` and `numberText` add the scaling to a converted unit
- `ui_list::field_unit_text` and `fieldUnitText`: the unit that a field shows, the symbol of its percent phrase for a
  share; `field_unit` and `fieldUnit` stay the unit that the save reads
- `share_buy_sell_abb.json`: the words `percent per year` (type percent), `%/a`, `CHF/USD` and their symbol triples,
  the growth and return values in percent per year, also the presets and the context of the dividend discount check;
  the present value factor of the explicit stage as the triple `explicit stage value`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` (`unit_name`, `scaled_unit`, `calculator_cell_unit`), `src/main/resources/script/calculator_json.js` (`unitOf`, `scaledUnit`, `numberText`), `system_page.php` (the type factor for the script), `src/test/php/unit_ui/use_case_ui_tests.php` (the expected units of million EUR with the scaling, the factor, a cell) | the measure only | the name of the scaling before the unit and the symbol of a factor | "billion $", "billion", "x" as the sample, and the number with its scaling; unlike `sandbox_value::name_link`, which shows the symbol of a scaling e.g. "mio", the calculator names it, because the symbol "b" of billion is not readable behind "$" |
| `ui_list.php` (`field_unit_text` and its callers), `calculator_json.js` (`fieldUnitText` and its callers), `share_buy_sell_abb.json` (percent per year), `use_case_ui_tests.php`, `docs/json_structure.md` | "%" for every share | the symbol of the percent phrase e.g. "%/a", the save unit "%" | the growth and return fields as the sample |
| `share_buy_sell_abb.json` (explicit stage value, CHF/USD) | the factor `present value factor`, `explicit stage`; `CHF per USD` without symbol | `present value factor`, `explicit stage value`; "CHF/USD" | the field of the years with the unit "a" and without the hint of the factor; the unit of the exchange rate as the sample |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `share_buy_sell_abb_diff*.md`, `share_buy_sell_abb_no_js.html`, `share_buy_sell_abb_js.html` | the unit differences | fewer; "$" instead of "USD" stays | the reports and pages of the next run |
| the snapshots of the PV, NPP, portfolio split and other calculator pages, the pdf of the calculator editor | — | a scaling or "x" in a unit, if a value of the page has one | `unit_name` is shared by every page |
| the calculator pages with javascript (`*_js.html`) | the phrase types of the settings | also `factor` | the script needs the type to show the symbol of a factor |
| `list.csv`, the snapshots and api fixtures with an id after the ABB file, the pinned ids of the table editor sample | — | moved ids | re-pin: three words and three triples more in the ABB file |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit_read/word_read_tests.php` (`load_by_type`) | the words of the type percent are exactly "percent" | contain "percent" | the run failed with `actual: "percent","percent per year"`: the ABB file adds the word `percent per year` with the type percent, so the read test checks only that the system word is found, not that no use case adds a word of the type |
