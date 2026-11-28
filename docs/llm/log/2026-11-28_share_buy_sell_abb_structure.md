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
