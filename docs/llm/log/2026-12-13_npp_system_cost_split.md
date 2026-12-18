# the system cost of the renewable alternative split into its parts on the NPP vote page (2026-12-13)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and for the new ch npp calculator split the System cost of intermittent supply into single
component such as batterie, pumped-storage hydroelectricity, power-to-x and others"

Decisions of the developer (2026-12-13):
1. four parts: battery, pumped storage, power-to-x with the backup plants that burn its gas, and the other part with
   the grid, the connection and the overbuild; the grid stays in the other part until the task of the network cost
   (`pending_prio_2.md` "new ch npp")
2. the published numbers per technology first, shown before any edit; the sum may move away from 20 and change the
   default verdict
3. the 120 CHF/MWh of the optimistic preset split by assumption, marked as assumed
4. on top of the uncommitted change of the optimistic preset (`2026-12-13_npp_optimistic_system_cost.md`)
5. option A: the sourced defaults, not today's 20 split in proportion

### What exists already

- the system cost is the input `new NPP input system cost` of 20 CHF/MWh (label, hint, slider, order, tag, field,
  default, confidence, limits and the preset values of the optimistic change), which the `alternative cost formula`
  adds to the `renewable levelised cost`; the BAK chain of the calc-validation keeps its own value of 20
  (`renewable alternative`), so its alternative cost stays 100
- the precedent of an input that a formula of new inputs replaces: `2026-12-02_npp_renewable_cost_model.md`; no triple
  of the file refers to a triple that the file defines later, so the new triples go to the end of the triples, and
  the order triple of the security value, which follows the system cost, moves behind the parts
- the `calculator read only` element shows the number of a result in place of a field (`ui_list::calculator_read_only`,
  `calculator_json.js` `readOnlyField`), as in `portfolio_split_calculator.json` and `share_buy_sell_abb.json`, which
  also declare the keyword triple themselves
- a calc-validation number is compared to two decimals (`data_object::CALC_VALIDATION_DECIMALS`); a scratchpad script
  that chains the stored results gives every stored number of the defaults with the old 20

### The numbers, read before the first edit

No study splits the system cost per MWh of wind and PV by technology for Switzerland. The defaults take the parts of
the European model of Schlachtberger et al. 2017 (Energy 134, arXiv:1704.05492, 95 % less CO2, today's grid: table 2
per MWh of demand, table 3 the wind and PV share of 88 %) and the grid of the OECD NEA 2019 (figure 39 at a wind and
PV share of 50 %), converted with the ECB reference rates of 11 December 2026 (0.9297 CHF per EUR, 1.0820 USD per EUR,
so 0.8592 CHF per USD):

| part | EUR or USD | per MWh of wind and PV | CHF/MWh |
| --- | --- | --- | --- |
| battery | 8.5 EUR per MWh of demand | 9.67 EUR | 9.0 |
| pumped storage | 0.3 EUR, the existing plants, which the model does not expand | 0.34 EUR | 0.3 |
| power-to-x and backup plants | 4.2 EUR of the gas backup plants; the hydrogen storage of 6.1 EUR per MWh of wind and PV is left out, because the calculator counts the seasonal shift as winter trade | 4.78 EUR | 4.4 |
| other | grid 7.0, connection 3.4 and curtailment 3.5 USD (OECD NEA figures 39 and 38 at 50 %) | 13.9 USD | 11.9 |
| sum | | | 25.6 instead of 20 |

The optimistic preset splits the 120 of the group behind it by assumption in the proportions of the same model with
its hydrogen storage, because their estimate includes the synthetic gas of the seasonal storage: battery 34, pumped
storage 1, power-to-x 39, other 46.

Two corrections of the proposal of the lead, which the developer chose option A on:
- the proposal said that the sum of 26.1 turns the default verdict to no; the recomputation shows the opposite
  direction, because a higher system cost makes the renewable alternative dearer: the average cost difference falls
  from +0.27 to +0.18 Rp/kWh, so the verdict stays undecided (0.5982 instead of 0.8963) and the break-even rises from
  6'848 to 7'506 CHF/kW
- the proposal converted with 0.94 CHF per EUR and 0.88 CHF per USD without a source; the ECB rates give 25.6
  instead of 26.1

The optimistic preset keeps its sum of 120, so its results and its verdict yes stay.

### Follow-up request of 2026-12-13

"see /docs/llm/coding.md and try to fix the diff in src/test/resources/web/html/use_cases/npp_ch_vote_diff.md by
adjusting the sample as an exception"

Decision of the developer: the lead changes the hand-made sample `npp_ch_vote_sample.html` this once, as an exception
to the rule that an existing file under `src/test/resources/` is never changed. The changes are in "Unexpected
changes", because the plan gave the sample to the developer.

### Follow-up request of 2026-12-14

"yes, fix the read only field"

Decision of the developer, on the proposal of the lead: a read only field shows the one result of its phrase first and
a value of its phrase only if the page has no such result, in the renderer and in the script; the script data has no
field of a read only item, because a user cannot change it and the page saves no number of it.

### Follow-up request of 2026-12-14, the names of the words

"see /docs/llm/coding.md and does this '... ERROR no word of the main data has a space: ... npp_ch_vote.json -
"pumped storage", ... ERROR no word of the main data is joined by a hyphen or a number followed by letters: ...
npp_ch_vote.json - "power-to-x" ...' need to be fixed?"

Decision of the lead: yes, because the split declared the two parts as words against the word rules of
`docs/llm/json_structure.md` ("Words are the most atomic text"): a fixed term is split too, and a name stays a word
only if `word_join_exceptions.txt` lists it, which is an existing test resource. The two names become triples with
the same names, so every reference to them stays: "pumped storage" = `{storage kind of pumped}` (the adjective pattern
of the rules) and "power-to-x" = `{power to x}` (the pattern of "debt-to-equity" of `accounting.json`); the
descriptions and translations move from the words to the triples, and the file declares the new word "pumped" with
its translations and the existing words "storage", "power" and "x" without description, like the other words that it
uses. The two triples come before "battery system cost", because no triple of the file refers to a triple that the
file defines later.

### Follow-up request of 2026-12-14, the review

"see /docs/llm/coding.md and review the uncommited changes ..." and then "fix item 2 to 5 and add 7 to pending_prio_2
and fix 1 (the npp_ch_vote_diff_optimistic.md diff) in the sample as an exception if this not cause differences on
other places"

Decisions of the developer and the lead:
- item 1: the sample shows the read only system cost like the generated page, with three significant digits, a whole
  number with one decimal at most and no zero behind the last decimal (`ui_list::calculator_rough_text`,
  `calculator_json.js` `roughText`), so 120 in the optimistic case; a second exception for the sample, which changes
  only the format of `ro-sys`: the other cases and the static page keep 25.6, which both formats write alike
- item 2: the number of the read only field that the url and the second result must not change is the number of the
  value of the inhabitants (`values::CITY_ZH_INHABITANTS_2019` with the thousands separator, as in the hint test), not
  a number read from the page under test, so that a field without a number fails the tests
- item 3: the assert lines of the tests of the read only field compare two plain values
- item 4: the json data of the calculator script is read by one helper of the test class instead of five copies of
  the same line
- item 5: `run_npp_system_cost` names its test first and gets the phrase object of the page by a named helper instead
  of `?->obj()`
- item 7: the outdated range note of `pending_data.md` goes to `pending_prio_2.md`

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the four parts as inputs behind the system cost (label, hint, slider, order, tag, field, default, confidence, limits and the values of the four presets), the system cost as a read only field with the `system cost formula`, the source Schlachtberger et al. 2017, the new results of the calc-validation of the defaults and the description of the file | `src/main/resources/messages/use_cases/npp_ch_vote.json` | the page shows what the system cost is made of, and a user can change each part |
| 2 | a test of the read only system cost (the sum of the parts, and a part stays a field) and the expected texts of the defaults: the sensitivity cells '114 (+0.18)' and '66 (-0.59)', the verdict text with 0.18 Rp/kWh; the NPP tests switched on | `src/test/php/unit_read/system_views_read_tests.php` (new `run_npp_system_cost`, `NPP_SENSITIVITY_INPUT_CELL`, `NPP_SENSITIVITY_OTHER_CELL`, `NPP_VERDICT_TEXT`), `src/test/php/unit_write/a_selected_test.php` | the tests check the split and the new defaults |
| 3 | the open points: the changes of the hand-made sample for the developer (below) and the gaps of the split | this log, `docs/llm/pending_prio_2.md` | the developer can follow the sample, and the gaps are listed |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the developer, the lead edits no existing test resource) | the field `n-sys` of 20 with a slider, `"sys"` in the inputs, the presets with `"sys"`, `r.alt_cost = r.renewable + inp.sys` | the system cost as a read only number with the tag "assumed 0.3", the four fields `n-sbat` 9 (0-100, step 0.1), `n-sphs` 0.3 (0-50), `n-sp2x` 4.4 (0-100), `n-soth` 11.9 (0-100) with their labels, tags and hints from the json; the presets `eth_low` 34, 1, 39, 46 and the three others 9, 0.3, 4.4, 11.9; `inp.sys = inp.sbat + inp.sphs + inp.sp2x + inp.soth`; the source Schlachtberger et al. 2017 | the sample follows the json, so that the case reports `npp_ch_vote_diff_<case>.md` stay without a difference |
| the case reports `npp_ch_vote_diff_*.md` until the sample follows | no difference | the four fields and the read only system cost of the page, and the numbers of the defaults | the page follows the json before the sample |
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, `npp_ch_vote_editor.pdf` | the system cost field of 20, the average cost difference +0.27, the break-even 6'848 | the read only 25.6 with its four fields, +0.18, 7'506 and the higher cells of the sensitivity table, one more source | the json change |
| `src/test/php/unit_ui/use_case_ui_tests.php` `SHOWN_VERDICT` | | unchanged | the default verdict stays undecided |
| the read only system cost of the page | | empty, if the page data has a system cost result of a preset too | a read only field shows only the one result of its phrase (`ui_list::calculator_read_only_result`, `readOnlyResult`), and the four presets have all parts, so the batch calculation may store a system cost per preset; `run_npp_system_cost` finds it |
| the `list.csv` files of words, triples, values, formulas, results and sources, `type_lists.json`, the api fixtures and the snapshots with a phrase or source dropdown, the links to the pinned views that the test run writes (portfolio split, company sheet) | | the moved ids of the objects after the new ones: a re-pin run (`test/reset_db.php`, `test/test_re_pin.php`) before `test/test_part.php`, if a pinned const lies in a moved range | the new words "pumped storage" and "power-to-x" (battery, other, read and only are declared by other files too), 33 more triples, one formula and one source |
| `docs/json_findings.md` "translation missing in a main language" | `use_cases/npp_ch_vote.json` 665 objects | about 680 | the new words and triples have no translation yet; the file is in a later translation wave |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the lead, follow-up request) | the field `n-sys` of 20 with the tag "assumed 0.4"; `"sys"` in the inputs; the presets without the system cost and the reserve; the source OECD NEA last; the hints of the renewables with the sources [17] to [20] | the read only `ro-sys` with the tag "assumed 0.3", the hint of the json and the sum that the script writes; the fields `n-sbat`, `n-sphs`, `n-sp2x`, `n-soth` with the labels, tags, hints and limits of the json; `r.sys` as the sum of the parts; the four parts and the reserve in every preset (ETH low 34, 1, 39, 46 and 45, the others 9, 0.3, 4.4, 11.9 and 12.4); Schlachtberger et al. 2017 and OECD NEA as sources 17 and 18; the hints and the source numbers of the data shifted by two | the planned sample change of the side effects, done by the lead after the decision of the developer; the reserve of the optimistic preset (`2026-12-13_npp_optimistic_system_cost.md`) was missing in the sample too, and the generated page orders the sources by their first use; the script of the sample, run outside the browser, gives the numbers of the generated pages of all five cases (e.g. 90.6 CHF/MWh, +0.18 Rp/kWh, 7'506 CHF/kW, the 15 sensitivity cells; optimistic 185.0, -1.67, 17'704) |
| the read only system cost of `npp_ch_vote.html` and of the five cases of `npp_ch_vote_js.html`, the case reports `npp_ch_vote_diff*.md` | | "20.0 CHF/MWh" in every case, also in the optimistic one with its parts of 120, and the save data of the value in the field plan of the script; the only difference left in each case report after the sample change | a read only field takes a value of its phrase before its result (`ui_list::calculator_read_only` with `calculator_value`, `calculator_json.js` `readOnlyField` with `fieldEntry`), and since the page default of 20 is gone, the value ["renewable alternative", "system cost", "assumed", "CHF per MWh"] = 20 of the BAK chain of the calc-validation is the best one, although no result of the page uses it and it has neither the page phrase nor its parts; the planned side effect expected an empty field at worst; `run_npp_system_cost` expects `<div class="ro">25.6` and finds this; fixed by the follow-up request of 2026-12-14 (next rows) |
| `src/main/php/web/component/execute/ui_list.php` `calculator_read_only`, `calculator_field_plan`; `src/main/resources/script/calculator_json.js` `readOnlyField` | a value of the phrase first and the one result only without a value; a field with its save vars in the script data also for a read only item | the one result first and a value only without one result; no field of a read only item in the script data, so also no input of it | the follow-up request of 2026-12-14; the portfolio parent and the trailing EPS of the ABB page have no value of their phrase, so only the NPP page changes |
| `src/test/php/unit_ui/use_case_ui_tests.php` | | a read only field with a value and one result shows the result, and with two results the value; the script data of a read only item has no field, of a number item it has one | the tests of the follow-up request of 2026-12-14 |
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, the case reports `npp_ch_vote_diff*.md` | "20.0 CHF/MWh" and the field of the system cost in the script data | "25.6 CHF/MWh", 120.0 in the optimistic case of the script page; no field of the system cost in the script data; the case reports without a difference | expected after the fix of the follow-up request of 2026-12-14 |
| `docs/llm/pending_prio_2.md` "new ch npp" | the sample follows the json only by the developer | the read only number of the server page, which `calculator.js` does not calculate again when a part changes; the sources of the page, which still take the value of the phrase of a read only field | the sample follows the json since the follow-up request of 2026-12-13; the two gaps found while reading the scripts for the fix, left for later because no page shows the second one and the first one is older than the split |
| `src/main/resources/messages/use_cases/npp_ch_vote.json` | the words "pumped storage" and "power-to-x" with their descriptions and translations | the words "storage", "pumped" (with its translations gepumpt, pompato, pompé, bombeado, 泵送, مضخوخ), "power" and "x"; the triples "pumped storage" = {storage kind of pumped} and "power-to-x" = {power to x} with the descriptions and translations of the words, before "battery system cost" | the follow-up request of 2026-12-14 on the names of the words: `coding_rule_tests::json_word_space_tests` and `json_word_join_tests` |
| `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/const/triple_names.php`, `src/test/php/create/test_triples.php` | the test of the script data of a read only item with the calculator of the field types, whose inhabitants are also the only assumption of Zurich, so that the assumption field puts the key of the inhabitants into the script data and the test failed (`... but no field of the inhabitants as a read only item: key "n279" found`) | both calculators of the test without the assumption of the inhabitants: the inhabitants as a number input have a field in the script data, as a read only input none; the name of the assumption triple as `CALC_ZH_ASSUMPTION_INHABITANTS` | the test of the follow-up request of 2026-12-14 on the read only field was wrong, not the fix: a field of the script data is keyed by its phrase, so the read only input and the assumption of the same phrase share the key |
| the `list.csv` files of words and triples, the pinned `*_ID` consts, the api fixtures and the snapshots with a phrase dropdown | | one word less and two triples more than after the split: the ids after them move again, so a re-pin run (`test/reset_db.php`, `test/test_re_pin.php`) before `test/test_part.php` if a pinned const lies in a moved range | the follow-up request of 2026-12-14 on the names of the words |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the lead, follow-up request of the review) | `ro-sys` always with one decimal (`fmt_unit(r.sys, 1, ...)`), "120.0 CHF/MWh" in the optimistic case | `fmt_rough` with the rule of the page (three significant digits, a whole number with one decimal at most), "120 CHF/MWh"; 25.6 in the other cases and on the static page as before | the one difference of `npp_ch_vote_diff_optimistic.md` after the read only fix; the row above expected no difference, because the lead expected 120.0, but the page writes three significant digits; a node check of `fmt_rough` against the rule of the page gives the same text for both sums and eight other numbers, except a half like 25.65, which JS rounds down and PHP up, as the other numbers of the sample |
| `src/test/php/unit_ui/use_case_ui_tests.php` (read only field) | the number that the url and the second result must not change read from the page under test | the number of the value of the inhabitants, `values::CITY_ZH_INHABITANTS_2019` with the thousands separator; the read only numbers and the fields of the script data read into a variable before their assert | review items 2 and 3: with a number read from the page, a field without a number passed both tests |
| `src/test/php/unit_ui/use_case_ui_tests.php` (calculator script) | five copies of the line that reads the json data of the script, with `$lib` | the new helper `script_data`; `$lib` of the block removed | review item 4 |
| `src/test/php/unit_read/system_views_read_tests.php` `run_npp_system_cost` | the test name after the render; the triple of the page by `get_by_name(...)?->obj()` | the test name first; the new helper `npp_page_triple`, which returns null if the page cache has no triple of the page | review item 5; `run_npp_sensitivity` keeps its own `?->obj()`, because an improvement does not travel |
| `docs/llm/pending_prio_2.md` "new ch npp" | | the range note of `pending_data.md` that names the system cost, whose slider the split removed | review item 7 |

## Lessons learned

- a read only field shows a calculated number, but the renderer and the script take a value of the same phrase first,
  also a value of another context of the same file; when an input becomes a read only result, the values of its
  phrase in the other contexts of the data are to check before the first edit
- a new word of a json file follows the word rules of `json_structure.md` ("Words are the most atomic text"), which the
  coding rule tests check only in the test run: a name with a space or a hyphen is planned as a triple of single words
  before the first edit
- a negative test of a key that two items of the test data can write proves nothing: the test data of a test is read
  for every item with the same phrase before the test is written
- the expected text of a number on a page comes from the format rule of the page, checked with the number of each
  case, not from the format of the sample: 25.6 looks the same in both formats, 120 does not
- a test that compares two numbers read from the page under test passes also if both are empty: one side is a const
