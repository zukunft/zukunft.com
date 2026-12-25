# portfolio csv, child cases and the instances of the children (2026-11-25)

Seven changes of 2026-11-25 and 2026-11-26 of the portfolio split page in `docs/llm/pending.md`, each with its own
plan: the import json from the csv of a bank statement ("import"), the input cases that add a child and remove one
(step 2), the target shares by the instances of `child portfolio` (step 3, change 1 of 5), the walk counts by the
instances (step 3, change 3 of 5), the list rule that the count of the parent of change 3 needs, the button "Add
child" in the browser (step 3, change 4 of 5) and the button "Remove the ..." in the browser (step 3, change 5 of
6); change 2 of step 3 has its own log
(`docs/llm/dev-log/2026-11-26_target_share_spread.md`). The changes of 2026-11-27 follow in the same file: the save of an
added and a removed child (section 8, change 6a), the results of a saved child (section 9, change 6b), the first page
of the pdf report (section 10) and the exchange rates of the page (sections 11 to 13, the task "range of FX rates",
of which sections 10 to 13 had a log file of their own before). Each plan was started before the first edit of
its change, so its tables are the plan; its "Unexpected changes" stay empty until the developer has run the tests.

## 1. portfolio csv

Part of #247, "import": a zukunft.com import json from the csv of a bank statement of the positions.

### Request

"see /docs/llm/coding.md and do the next open task of '## Calculator editor ### portfolio split page compared with
its sample' in pending.md and remove the task already done". Part 4 of step 9 is done (commit 0169999eb), part 1
needs a calculation job of the developer, so the next task is "import": "based on a csv and a list of context
phrases e.g. 'example portfolio split' a zukunft import json should be created ... so create the csv file and as a
unit test result create or update a zukunft.com json that can be imported; create a similar csv for the existing
portfolio split test data that creates a new json with a different name that can be compared with the existing
json". The csv of the request is generated and has no connection to any real life case.

Decisions of the developer (2026-11-25):
- the word of a holding is the instrument number of the csv, the ISIN of a security or the account number of a
  cash position, and the instrument name is its description and its `calculator hint`, because a name can repeat
  (two `Oak Lu Fd Gl RhC` with two ISINs)
- the csv has no lot size, so each holding gets an `assumed` lot size by its kind: 1 share for a stock, 1000 of the
  face value for a bond and 0.01 for cash
- the json has only the holdings, the calculator page stays in `portfolio_split_calculator.json`

Decisions of the LLM:
- the asset class of the csv gives the kind: `Equities and similar positions` and `Alternative investments` a
  stock, `Bonds and similar positions` a bond, `Cash and short-term investments` cash; a position of another asset
  class is left out and reported with `msg_id::IMPORT_UNKNOWN_ELEMENT`
- a bond position whose market value is the quantity times the price and not the face value times the price in
  percent, e.g. the bond fund `LU0854923223` with 934.784 units of 150.269 CHF, is a stock (units with a price),
  because its value is not a percent of a face value
- the values are written like the holdings of `portfolio_split_calculator.json`: the quantity as `shares,
  original`, `face value, <currency>, original` or `<currency>, original`, the price as `stock price, <currency>` or
  `bond price, percent`, the lot size with `assumed`, the market value of the bank as `holding value, CHF, expected`
  (the check of the calculated value) and per foreign currency the `exchange rate, CHF per <currency>` of the csv;
  the source of every value is the given source name
- the holdings follow each other with `is follower of` from the largest lot value (unit value in CHF times the lot
  size) to the smallest, like the walk order of the page; the bank order of the csv as a second order is left out,
  because an alternative chain cannot say that the first holding of the bank order has no previous holding
- each holding `is part of` the first context phrase, and the context phrases are words of the file
- every base word that a value uses is declared name-only and every borrowed triple verbatim like in
  `portfolio_split_calculator.json` (`docs/llm/json_structure.md` *Self-consistency*), because the import resolves a
  phrase only from its own file
- the csv of the existing test data has the ticker as the instrument (e.g. `LISP`), so its json uses the word names of
  `portfolio_split_calculator.json` and can be compared with it; it differs at the lot size of the three CHF bonds
  (5000 there, the assumed 1000 here)

Check of the LLM before the run (the converter in a scratch script with `php8.4`, read only): the sample csv has 69
positions, ABB `CH0012221716` is a stock of 6000 shares at 61.74 CHF, `US742718FY05` a bond, the bond fund
`LU0854923223` a stock, `2120.814.01` cash in EUR at 0.9323, the json has 68 walk steps and no message, and a
position of the asset class `Derivatives` is left out with `Unknown element "Derivatives"`. The json of the csv of
the existing test data has the same number for 90 of its 125 values as `portfolio_split_calculator.json`; the other
35 are the lot sizes, which are `assumed` here (and 1000 instead of 5000 for the three CHF bonds), and 38 of its 41
walk steps are the same, the 3 others follow from the lot size of the bonds. Two more known differences: a cash
holding of the existing data e.g. `GBP cash` is a triple there and a word here, and the cash position `N987272-` of
the sample has a market value of the bank (270571.28 CHF) that is not its amount times the exchange rate
(320000 EUR * 0.9323), so its `holding value, CHF, expected` will differ from the calculation.

#### Follow-up request of 2026-11-26

"fix findings 3 and 4 in convert_portfolio_csv.php" of the review: `holding` hid a bad cell (an empty or zero
exchange rate became 1, a cell that is not a number became 0, a short line was filled with empty cells), and the
message of an unknown asset class named only the asset class. Decisions of the LLM: a position is checked before it
becomes a holding and is left out with one message per reason that names the csv (by the source name), the line, the
position and the cell; a line with another number of cells than the header row is left out, because a comma in a
name without quotes shifts every later cell; a csv without the header row is reported, because it gave an empty json
without a message; an empty price currency stays the currency of the position and an empty instrument name an empty
description. The mismatch of the market value of `N987272-` is not reported here, because the page checks the
calculated holding value against `holding value, CHF, expected`.

"fix finding 5 in convert_portfolio_csv.php": the borrowed triples were copies with literal json keys, verbs, ref
types and `measure_unit`, so a change of the home file would not reach the json. Decision of the developer
(2026-11-26): read them from the home file `portfolio_split_calculator.json` (`files::PORTFOLIO_SPLIT_CALCULATOR_FILE`)
instead of a constants-plus-drift-test variant; only their from, verb and to stay as consts. Found by the check of the
LLM: the currency pairs were the triples of the exchange rates (`CHF per 0.9323`) and not of the currencies, because
`triples` read the values of `foreign_currencies` instead of its keys, so the json declared no `CHF per EUR` although
its values use it.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/import/convert_portfolio_csv.php` (new) | — | `positions` (the rows below the header row of the csv as named cells), `holding` (the kind, the quantity, the price, the currencies, the exchange rate and the market value of one position) and `convert` (the import json of the holdings for the context phrases and the source) | a zukunft.com import json from the csv of a bank statement |
| `src/test/resources/import/portfolio_csv/bank_positions_sample.csv`, `bank_positions_portfolio_split.csv` (new), `src/test/php/const/files.php` | — | the csv of the request and the csv of the 42 holdings of the existing test data in the bank order, with their consts and the consts of the two json files | the inputs of the unit test |
| `src/test/php/unit/import_tests.php` | — | positive: a header row and its rows, a stock, a bond in percent, a bond fund in units and a cash position, the values of a stock and the exchange rate of a currency, one follower per holding except the first; negative: a csv without a header row has no position, a position of an unknown asset class is left out and reported; the two json files as `assert_file` results; both json files are read by `import::get_data_object` without the database, without a message and with all their values, and negative: the json without the triple `stock price` is not read completely without a message | the tests first; the run writes the two json files |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/import/portfolio_csv/bank_positions_sample.json`, `bank_positions_portfolio_split.json` | — | written by the run with `AUTO_UPDATE_TEST_FILES` | the expected result of the unit test is a generated file |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md`, `docs/code_object_name_exceptions.md` | — | — | a new class with its tests |
| `docs/llm/pending.md` | "import" open | done, waiting for the run | |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit/import_tests.php` | `new import()->get_data_object(...)` | one `import` with `$csv_imp->usr = $t->usr1` for the three reads | the run stopped with "data_object::__construct(): Argument #1 ($usr) must be of type user, null given": `get_data_object` creates the data object for the user of the import, which `put_json` sets from the message and a direct call has to set itself |
| `src/test/php/unit/import_tests.php` | negative: the json without the triple `stock price` gives a message or fewer values | positive: `stock price` is a triple of the data object; negative: without its declaration it is no triple | the run failed with "... but a json without the triple "stock price" is not read completely without a message": `phrase_list::import_mapper` adds a phrase that the file does not declare as a name, without a message and without dropping the value, so the declaration decides whether the phrase is the triple and not whether the value is read |
| `src/test/php/unit/import_tests.php` | the count of the values with the default timeout | with `TIMEOUT_LIMIT_IMPORT` | "timeout: ... and with all its values ... import: 0.3469 sec": the read of the json is charged to the next assert |
| `src/test/resources/import/portfolio_csv/bank_positions_sample.json`, `bank_positions_portfolio_split.json` | — | written by the first run | as planned; the first run reports "file ... does not exist" once as an internal error, because the expected file is new |
| `src/main/php/cfg/import/convert_portfolio_csv.php` | `positions($csv)` as a list; `holding` with the exchange rate 1 for an empty or zero cell; `convert` reports `IMPORT_UNKNOWN_ELEMENT` with the asset class | `positions($csv, $source, $msg)` by the line number, reports a csv without the header row and leaves out a line with another number of cells; `position_is_valid` (`COLS_REQUIRED`, `COLS_NUMBER`) leaves out a position of an asset class without a kind, with an empty cell, a cell that is not a number or an exchange rate not above zero; `cells_by_column` | follow-up of 2026-11-26: review findings 3 and 4, a bad cell was hidden and the message did not name the position |
| `src/main/php/shared/enum/messages.php`, `src/main/resources/translations/en.yaml`, `de.yaml` | — | `IMPORT_CSV_NO_HEADER`, `IMPORT_CSV_LINE_CELLS`, `IMPORT_CSV_UNKNOWN_KIND`, `IMPORT_CSV_CELL_EMPTY`, `IMPORT_CSV_CELL_NOT_NUMBER`, `IMPORT_CSV_RATE_NOT_POSITIVE` | each names the csv, the line and the position or the cell, and the solution |
| `src/test/php/unit/import_tests.php` | the positions as a list; the unknown asset class checked by "Derivatives" | the positions by their line; the message of a csv without the header row; the five bad lines in a loop, each left out and named in the message | the tests of the follow-up; checked before the run with a read-only scratch script (`php8.4`, no database): both json files stay the same and each bad line gives only its message |
| `src/main/php/cfg/import/convert_portfolio_csv.php` | `BASE_TRIPLES` and `CURRENCY_PAIR_DESCRIPTIONS` as copies with literal keys, verbs, ref types and `CURRENCY_PAIR_TYPE = 'measure_unit'`; `triples` loops over the rates of `foreign_currencies` | `BASE_TRIPLES` as the from, verb and to of each borrowed triple (`words`, `triples`, `verbs` and the `KIND_*` consts), copied verbatim by `home_triples`, `borrowed_triples` and `home_triple` from `files::PORTFOLIO_SPLIT_CALCULATOR_FILE`, an unreadable file or a missing triple reported with `log_err_msg`; `currency_pair` from the home file, else the general description with `phrase_types::MEASURE`; `triples` loops over the currencies | follow-up of 2026-11-26: review finding 5 and the currency pair bug found by its check |
| `src/test/php/unit/import_tests.php` | six messages, `assert_true(... != null)`, nested keys, counts and calls in the assert lines, `$by_instrument` without a guard | one `$csv_msg` reset after each assert that reads it (also asserting the positions and the conversion of the portfolio split csv, whose messages were not read), `assert_contains` / `assert_contains_not` on the triple names, every compared value in a named variable, `$by_instrument` empty for a missing instrument, `$test_name` first | follow-up of 2026-11-26: the minor points of the review in the test code |
| `src/test/php/unit/import_tests.php` | — | `CSV_PAIR_EUR_COM`, `CSV_PAIR_NOK_COM`: the unit of the EUR rate verbatim from the home file, and negative: the general description of a NOK pair that the home file does not have; `$csv_head`, `$csv_tail` moved up for it | the tests of the follow-up |
| `src/test/resources/import/portfolio_csv/bank_positions_sample.json`, `bank_positions_portfolio_split.json` | the currency pairs `CHF per 0.9323` etc. | `CHF per EUR` etc. verbatim from the home file (3 and 6 triples); the words, the values and the other triples stay the same (read-only scratch check) | expected: the next run reports the two `assert_file` tests as failed, and the developer regenerates the files |

### Lessons learned by llm (2026-11-25)

- A test that calls `import::get_data_object` directly sets `import::usr` first, like the other import tests
  (`$imp->usr = $t->usr_dev`), because only `put_json` takes the user from the message.
- The import of a file never fails on a phrase that the file does not declare: it adds the name as a phrase
  without a message, so a test of the self-consistency checks the type of the phrase, e.g. that a borrowed name is
  a triple, and not a message.

## 2. child cases

Part of #247, step 2: the input cases that add a child and remove one.

### Request

"see /docs/llm/coding.md and do the next open task of '## Calculator editor ### portfolio split page compared with
its sample' in pending.md and remove the task already done". The import of the bank csv waits for its run, and the
developer has added "TODO Prio 1 should be based on phrases without specific code" to `convert_portfolio_csv.php`,
which is a task of its own; part 1 of step 9 needs a calculation job of the developer, so the next task is step 2:
"Add an add two children and remove one child test case similar to the high and low test cases so that all main test
cases are covered", with the case files for "the three children case" and for "remove second child so that child 1
and 3 are remaining" (step 3).

`use_case_cases.js` types the numbers of a case into the fields of the sample and of the generated page and compares
what both show. The sample adds a child with the button "Add child" (the new child gets the weight of the first child
if the parent can give it, so 30 % next to 35 % and 35 %) and removes one with the button "Remove the second child";
after the remove the children are renumbered, so the former third child is the second one. The generated page has the
same buttons ("Add child" as text, "Remove the …" as title and aria label), but without a function until step 3, so
the report of each new case lists what the sample shows after the press, which is the prompt for step 3.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/js/use_case_cases.js` | a case only types numbers | a case can press buttons first: the list under the key `press` names each button by its text, its title or its aria label; a button that the page does not have is listed as missing like a field | the cases that add or remove a child |
| `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php` (`PORTFOLIO_CASES`) | standard, low, high, over and differ | + `add_child` (press "Add child": three children) and `remove_child` (press "Add child" and "Remove the second child": the first and the former third child) | all main test cases of the children |
| `docs/llm/testing.md` | — | the key `press` of a case | the next case with a button |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_add_child.md`, `portfolio_split_calculator_diff_remove_child.md` (new) | — | the differences of the two cases, written by the run | the generated page has no function of the buttons yet (step 3) |
| the other case reports | 0 differences | 0 differences | their cases have no `press` |
| `docs/llm/pending.md` | step 2 open | done, waiting for the run; the TODO of the csv import as a task | |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|

### Lessons learned by llm (2026-11-25)

## 3. target share instances

Part of #247, step 3, change 1 of 5: the target shares by the instances of `child portfolio`.

### Request

"see /docs/llm/coding.md and try to fix some of 'Missing in the generated page (5) - field: Target weight third child
- warning: Weights differ, so every child is rounded on its own deviation. - table: CHF | Parent | First child |
Second child | Third child | Total - table: # | Position | ... | Third | Parent | ... - button: (3)' in
src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_add_child.md". Decision of the developer
(2026-11-25): the full step 3, split into five changes (`docs/llm/pending.md` step 3).

Six formulas of `portfolio_split_calculator.json` name the two children, so a third child is in none of them. The
list functions take the rows of a kind (part 5 of step 9, e.g. `sum( "realised holding value" )` per holding kind),
so `sum( "child portfolio" )` in the context `example portfolio split, target share, percent` is the sum of the
target shares of every child portfolio: `first child portfolio` and `second child portfolio` are a `child portfolio`,
the parent portfolio is not. The context of the result must not name one child or `original`, because a list takes
only the numbers with all phrases of the context; `original` is the operand of the target share of the whole
portfolio (`example portfolio split, target share, original, percent` = 1), which the operand selects without it
being in the context.

This change takes the two formulas that are a sum: `target share excess formula` and `target share of the parent`.
The numbers stay the same (-0.3 and 0.3 with 35 % and 35 %), so the case reports stay as they are; with a third child
these two results include it. `target share difference formula` (max minus min) needs a result per child (change 2),
and the walk counts need the result `rounded count` (change 3).

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` (the formulas `target share excess formula` and `target share of the parent` and their two calc-validations) | `"first child portfolio" + "second child portfolio" - "original"` and `"original" - "first child portfolio" - "second child portfolio"`, the context with both children and `original` | `sum( "child portfolio" ) - "original"` and `"original" - sum( "child portfolio" )`, the context `example portfolio split`, `target share`, `percent` | a third child is part of the excess and of the share of the parent |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json`, `portfolio_split_calculator_js.html`, `portfolio_split_calculator_no_js.html`, `src/test/resources/unit/formula/list.csv`, `src/test/resources/unit/result/list.csv` | — | — | the expressions of the two formulas and the context of their two results; the numbers stay |
| the case reports of `portfolio_split_calculator` | as before | as before | the numbers stay; the reports of `add_child` and `remove_child` change only with change 4 and 5 |
| the ids | — | — | no word, triple or formula is added, so no re-pin |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | `sum( "child portfolio" ) - "original"` and `"original" - sum( "child portfolio" )` in the context `example portfolio split, target share, percent` | the new formula `target share of the children` (`"child portfolio","target share" = sum( "child portfolio" )`, appended at the end of the formulas, its calc-validation 0.7 before the two others) and the two formulas with the plain operand `"child portfolio","target share"` in the context `example portfolio split, child portfolio, original, target share, percent` | the import of the run failed with "the value for "original" to validate the result of ... "parent portfolio","target share" ... is missing in the import message" and the follow-ups at the target value (19610900 instead of 5883270) and the split deviation of the parent: a plain operand takes only a number whose phrases are all in the context (`data_object::number_by_names`, the same rule as `formula_calc::value_of`), and a list only the numbers with every phrase of the context, so a list and `original` cannot share one context; a formula is added, but no phrase, so the ids of the words and triples stay |

| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_high.md`, `_low.md`, `_over.md` | 0 differences | 4 differences each: the target weight and the target value of the parent stay at the stored 30 %, and the warning of the excess is missing in the case over | the run without a database recreate: the page seed still has the old context of the stored results `target share of the parent` and `target share excess` (`example portfolio split, first child portfolio, ..., original`), because the re-import of `portfolio_split_calculator.json` has not taken over the new context of their calc-validations, so the page finds no number for `"child portfolio","target share"` in the old context and keeps the stored number; to be checked after `test/reset_db.php` |

### Lessons learned by llm (2026-11-25)

- A re-import of a use case without a database recreate keeps the context (the source group) of a stored result,
  so a changed context of a calc-validation needs `test/reset_db.php` before `test_part.php`; whether the import
  should update the context is open.
- A formula with a list and a plain operand of another phrase group needs two formulas: the context of a plain
  operand must hold all phrases of its number, the context of a list must be in every number of the list.

## 4. walk count by the instances

Part of #247, step 3, change 3 of 5: the counts of the walk by the instances of `child portfolio`.

### Request

"do the next open task of the portfolio split page", with the "Missing in the generated page (5)" of
`portfolio_split_calculator_diff_add_child.md` selected. These five items need the buttons (change 5) and the
results of a new instance (change 4), which need the formulas by the instances; change 1 and 2 (the target share sum
and spread) are done, so the next one is change 3: the walk counts.

Decisions of the developer (2026-11-26):
1. the mirror branch (`"mirror" = 1 & "target share difference" = 0` gives the count of the first child) is dropped
   from the walk: it applies only to equal target shares, and then every child already has the same count, because
   each child calculates its count with the same operations on the same numbers; the checkbox keeps its effect on
   `target share difference` and on the warning "Weights differ ..."
2. change 3 is one change with one run, not two

The six formulas that named both children are now four formulas by the instances plus three results over the
children. A list and a plain operand cannot share one context (`docs/llm/dev-log/2026-11-26_target_share_spread.md`), so
each sum or count over the children is a result of its own, named by the word `child`:
- `walk rounded count of a child`: `"rounded count" = min( max( round( "target quantity" / "lot size" ) * "lot size"
  ; 0 ) ; "original" )`, the rounded count of each child ("rounded count of a child in the portfolio split walk" of
  `docs/llm/pending_prio_2.md`)
- `walk rounded count of the children`: `"child","rounded count" = sum( "child portfolio" )` per row
- `number of the children`: `"child","count" = count( "child portfolio" )` over the target shares, 2 for the sample
- `walk count of a child` replaces the formulas of the first and the second child: `"split count" = if( max(
  "child","rounded count" - "original" - "lot size" / 1000000 ; 0 ) = 0 ; "rounded count" ; min( "rounded count" ;
  floor( "original" / "child","count" / "lot size" ) * "lot size" ) )`
- `walk count of the children`: `"child","split count" = sum( "child portfolio" )` per row
- `walk count of the parent`: `"split count" = "original" - "child","split count"`

Checked before the first edit with a read-only scratch script: in all 42 rows the rounded count of each child is its
stored split count and no row reaches the cap, so the stored counts, the counts of the parent and every later number
stay the same. The plain operand `"rounded count"` selects the number of the child and not the sum, because the sum
has the phrase `child`, which the result does not name (`formula_calc::value_of`, the fewest foreign phrases).

Found by the same scratch script while planning, before the run: the sum `"child","split count"` also takes the
expected allocations of the split agreement for LISP and LISN, which needs the list rule of section 5; and the lot
size of a cash row is an `assumed` value, so the contexts of the rounded count and of the count of a cash row name
`assumed`, which the old contexts had by the mirror.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` (words, triples, formulas) | the formulas `walk count of the first child`, `walk count of the second child` with both children and the mirror; `walk count of the parent` with both children | the word `rounded` and the triple `rounded count` at the end of their blocks; `walk rounded count of a child` and `walk count of a child` in place of the two child formulas; `walk count of the parent` by `"child","split count"`; `walk rounded count of the children`, `number of the children` and `walk count of the children` at the end of the formulas | the counts of any number of children; the new objects at the end, so that no formula of the file gets another id |
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` (calc-validation) | per row the counts of the first and the second child (84) with the context of the mirror; per row the count of the parent with both children (42) | per row the rounded count of each child, their sum, the count of each child by `walk count of a child` and the sum of the counts (252); the count of the parent with `child`; one `number of the children` after the spread | the stored results of the new formulas, so that the browser calculates them again after an input change; the numbers stay |
| `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | change 3 open; "rounded count of a child in the portfolio split walk" open | change 3 done, waiting for the run; the prio 2 entry done with change 3 | the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids and `src/test/resources/unit/*/list.csv` | — | — | the new word and triple shift the ids of the words and triples of every later import file: `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php`; the formula, result and group lists get the new formulas and results |
| `portfolio_split_calculator_js.html`, `portfolio_split_calculator_no_js.html`, `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json` | — | — | the new formulas and results; the no javascript page gets smaller, because the count formulas hold the rounded count once instead of four times |
| the case reports of `portfolio_split_calculator` | 0 differences | 0 differences | the counts stay; `_add_child.md` and `_remove_child.md` change only with change 4 and 5 |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_high.md`, `_low.md`, `_over.md`, `_differ.md` | 0 differences | 50 differences in the high report after the first run of 2026-11-26 (about 11:05): the parent keeps its stored counts, so its realised values and its weight of 30 % stay, while both children are calculated again | the run without `test/reset_db.php`: the database still had the removed formulas `walk count of the first child` and `walk count of the second child` and the old context of the count of the parent without `child`, so the page found no number for `"child","split count"` and kept the stored number; the run of 11:47 after `test/reset_db.php` and `test/test_re_pin.php` gives 0 differences in all these reports, so no file was changed for it |

### Lessons learned by llm (2026-11-26)

- The second time in two days that a changed context of a calc-validation showed up as many differences of numbers
  instead of one clear message: the page keeps the stored number of a result whose operand is missing without telling
  the user, so a missing operand looks like a wrong calculation. A change that renames a formula or changes the
  context of a calc-validation names `test/reset_db.php` as a must in its report, not only as a side effect.

## 5. list without the more specific number

Part of #247, a prerequisite of step 3, change 3 (section 4).

### Request

Found while planning change 3: the count of the parent by the instances, `"split count" = "original" -
"child","split count"` with `"child","split count" = sum( "child portfolio" )`, would also sum the expected
allocations of the split agreement for LISP and LISN (`LISP, split count, first child portfolio, expected`), because a
list takes every number that has at least the wanted phrases, so the sum would be 16 instead of 8. Leaving out
`expected` in every list is wrong, because `expected` is also the probability weighted value of `solution_prio.json`,
a fact that a list sums. Decision of the developer (2026-11-26): a list leaves out a number whose phrases include all
phrases of another number of the list, like the fewest foreign phrases of a plain operand, as a change of its own
before change 3, in all evaluators with tests and a check of every list of the data.

Checked before the first edit with a read-only scratch script: no list of a calc-validation of any import file
(`src/main/resources/messages`, `src/test/resources/import`) has a number that includes all phrases of another, so
no stored result changes; the hand made fixtures of `formula_tests` and `use_case_ui_tests` have such numbers and are
changed so that their numbers differ by a phrase each, which keeps what they test.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/shared/calc/phrase_kinds.php`, `src/main/php/cfg/formula/formula.php` (`list_numbers`), `src/main/php/web/formula/formula_calc.php` (`list_values`), `src/main/php/cfg/helper/data_object.php` (`list_numbers`) | a list takes each number with all wanted phrases, a second number of the same phrases only once | `phrase_kinds::with_fewest_phrases`: without a number whose phrases include all phrases of another number of the list, called by the backend, the page and the import | one rule for the three php evaluators |
| `src/main/resources/script/calculator_json.js` (`listEntries`), `src/main/resources/script/formula_editor.js` (`listEntries`) | the same as the php before | `withFewestPhrases` with the same rule | the browser calculates the same list |
| `src/test/php/unit/formula_calc_tests.php`, `src/test/php/unit/formula_tests.php`, `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/unit/import_tests.php`, `src/test/php/create/test_values.php`, `docs/json_structure.md`, `docs/llm/json_values.md` | the list fixtures with a value of only the wanted phrases next to a more specific number | the fixtures with numbers that differ by a phrase each; positive and negative tests of the rule for the helper, the backend, the page and the import; the rule in the two docs | the tests and the description of the list functions |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the snapshots and the stored results | — | — | none, because no list of the data has such a number (scratch check); a changed snapshot outside the portfolio split points to a list that the check missed |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md` | — | — | the new function, regenerated by the test run |

### Unexpected changes

None found: after the run of 2026-11-26 11:47 the case reports of the portfolio split stay at 0 differences, and the
changes were committed with 12592d34f.

| file | old | new | reason |
|---|---|---|---|

### Lessons learned by llm (2026-11-26)

## 6. add child in the browser

Part of #247, step 3, change 4 of 5: the button "Add child" adds the next child on the javascript page and the page
calculates its results.

### Request

"do the next open task of the portfolio split page", with the "Missing in the generated page (5)" of
`portfolio_split_calculator_diff_add_child.md` selected (the field of the third child, the warning "Weights differ",
the result table and the walk with a third child column, the three remove buttons).

Decisions of the developer (2026-11-26):
1. change 4 is the button "Add child" in the browser with the results of the new child, so that its run shows the
   case report `_add_child.md`; change 5 is the remove button and the logged save of a new child
2. the name of a new child is declared in the json: the repeat triple `has a` the children that the button can add,
   without their `is a child portfolio` triple, and the button takes the next one that is no child yet

Planned before the first edit:
- only the third child is declared: the page orders the instances by their label (`sorted` in `calculator_json.js`),
  so a declared `fourth child` would be shown before the `second child`; more children need an order of the
  instances first (`docs/llm/pending_prio_2.md`); after the third child the button is disabled, like the sample after
  its last ordinal
- the new child gets the weight of the first child if the other instances leave enough of 100 %, else the rest, like
  the sample; a field that is no share gets the number of the first child
- the results of the new child are copies of the results of the first child with the new child instead of the first
  one in their phrases and their context and without a stored number, so that the page calculates them; a result whose
  formula names the first child is not copied, because it calculates only the first child; the sums over the children
  take the new child, because its `is a child portfolio` triple makes it a kind of `child portfolio` (`withKinds`)
- the new field is shown without its save vars, so that the save leaves it out (`frontend::calculator_changes`) until
  change 5 saves the child with its phrase, its triple and its weight

Checked after the edits and before the run, with a read-only scratch script without database: `calculator_json.js`
in node with a minimal stand in of the DOM, the seed of the snapshot `portfolio_split_calculator_js.html` of 11:46
plus the six new triples and the word of the json as the phrase data walk should deliver them, and a press of "Add
child" through its click handler. Every item of the report `_add_child.md` of 2026-11-25 is then the one of the
sample: the field "Target weight third child", the warning "Weights differ, so every child is rounded on its own
deviation.", the result table and the walk with the third child column, three remove buttons, the parent at 0 % and
all 56 rows of the table, the check table and the walk with the numbers of the sample (e.g. LISP 3, 3, 3 and 1 by the
equal part). Not checked by it: whether the phrase data walk delivers the new triples, and the browser itself.

#### Follow-up request of 2026-11-26

"try to solve the findings" of the review of change 4: (1) the id shift belongs in "Unexpected changes" (done
there), (2) the object literals of `copyResults` and `newInstanceEntry` pack too much into one line, (3) the name
`formulaNames` reads like a list getter and its line packs three fallbacks, (4) a save after "Add child" leaves out
the new child without telling the user, (5) a new child without a number is only reported on the console.

Planned: one field per line in the two object literals; `formulaHasOperand` with the formula in a named step; a hint
below the field of an added instance that the save does not keep it yet, and in front of it that it has no number
because the first instance has none; two new message ids with en and de texts for the page script. The console
warning stays, because an error message is never removed. The hint is a second hint span of the field, and the case
report compares only the first one, so `_add_child.md` stays at 0.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` (words, triples) | the first and the second child | the word `third` and the triples `third child`, `third child portfolio`, its label, the short walk column `Third` and the repeat triple `has a` `third child portfolio`, at the end of their blocks | the name, the labels and the column of the child that "Add child" adds; at the end, so that no object of the file gets another id |
| `src/main/resources/script/calculator_json.js` (`repeatFields`, new `addInstance` with its helpers, the click listener) | the button without a function | the button adds the next declared instance with its weight and the copies of the results of the first instance, draws the fields of the repeated input again and calculates the results; disabled without a next instance | the field, the warning, the tables and the remove buttons of the third child |
| `docs/json_structure.md`, `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | the repeat keyword without new instances; change 4 open | the declared instances of the repeat triple; change 4 done, waiting for the run; the order of more instances | the description and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids and `src/test/resources/unit/*/list.csv` | — | — | the new word and triples shift the ids of the words and triples of every later import file: `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php` |
| `portfolio_split_calculator_js.html`, `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json` | — | — | the seed gets the third child and its labels by the walk over the `has a` items; the page without javascript stays the same, because the third child is no instance |
| `portfolio_split_calculator_diff_add_child.md` | 5 missing, 57 different, 2 only in the generated page | the five missing items and the two tables found; differences in the numbers can stay where the sample calculates its own way (to be read after the run) | the button works |
| `portfolio_split_calculator_diff_remove_child.md` | 1 missing, 55 different | changes too, because it presses "Add child" first; the remove button still has no function (change 5) | — |
| the other case reports | 0 differences | 0 differences | they press no button |

### Unexpected changes

After the run of 2026-11-26 14:49 (`test/reset_db.php`, `test/test_re_pin.php`, `test/test_part.php`) the report
`_add_child.md` has 0 differences, the other case reports without a button stay at 0, and the seed of
`portfolio_split_calculator_js.html` has the new triples with their labels, so the phrase data walk delivers them.

| file | old | new | reason |
|---|---|---|---|
| `src/test/resources/unit/triple/list.csv` and the snapshots with a triple id, `index.html`, `portfolio_split` | the expected row says: at the end, so that no object of the file gets another id | `third child` gets the id 4618 before `first child portfolio`, and the other five new triples get ids between the triples of the file too (4684, 4728, 4845, 4846, 4849), so every triple of the portfolio split file after 4618 shifts by one to five, e.g. the page triple `example portfolio split` from -4620 to -4621 in the pinned link of `index.html` and in `portfolio_split`; the triples of the later files shift by six | the importer does not write the triples in the order of the json: `third child` links two words and is written before the triples that link a triple, like `first child portfolio`; no `*_ID` const pins one of the shifted ids, so `test/test_re_pin.php` changed no const; the word `third` is no new word, because `solution_prio.json` has it already, so the word ids stay |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_no_js.html` | stays the same | the visible page stays the same, but the seed json of the page has the word `third` and the six triples, besides the shifted ids | the seed is the phrase data of the page also without javascript |
| `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json` | gets the third child | unchanged | the file is the input of the calculator report test of `phrase_data_ui_tests` (last changed 2026-11-18) and the run never writes it |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_remove_child.md` | 1 missing, 55 different | 2 missing, 57 different: the generated page shows the parent at 0 % and the three children, so the two tables of the sample with only the first and the second child are missing | as the expected row says: the button "Add child" works, the remove button has no function until change 5 |
| `src/main/resources/script/calculator_json.js` (`newInstanceEntry`, `copyResults`, `formulaNames`) | object literals with six and eight fields in one line; `formulaNames` with three fallbacks in one line | one field per line; `formulaHasOperand` reads the formula in a named step | follow-up of 2026-11-26, findings 2 and 3 of the review |
| `src/main/resources/script/calculator_json.js` (`numberField`, new `addedHint`, `addInstance`), `src/main/php/shared/enum/messages.php`, `src/main/php/web/component/execute/system_page.php` (`CALC_PAGE_TEXT_IDS`), `src/main/resources/translations/en.yaml`, `de.yaml` | the field of an added instance without a hint of its own | a hint below the field that the save does not keep it yet, and that it has no number if the first instance has none (`calculator_added_not_saved`, `calculator_added_no_number`) | follow-up of 2026-11-26, findings 4 and 5: the user sees what the save leaves out; expected after the run: the texts of the page script in the js snapshots of every calculator page, the case reports unchanged |

### Lessons learned by llm (2026-11-26)

- The id of a new triple is not its position in the json: the importer writes a triple of two words before the
  triples that link a triple, so a triple appended at the end can still shift the ids of the file itself. Before
  claiming that no id of the file changes, check where `list.csv` puts a triple of the same kind.
- Before listing a fixture as a side effect, check that the run writes it; an input fixture of a test stays as it is.

## 7. remove child in the browser

Part of #247, step 3, change 5 of 6: the button "Remove the ..." removes an instance on the javascript page and the
page calculates without it.

### Request

"do the next open task in pending.md": change 5 of step 3.

Decisions of the developer (2026-11-26):
1. change 5 is only the remove on the page, so that `_remove_child.md` can reach its target; the logged save of an
   added or a removed child becomes change 6 with its own plan and run
2. a child keeps the name of its phrase after a remove: the case `remove_child` adds the third child and removes the
   second, and the page shows the first and the third child, while the hand made sample numbers the children by their
   position and shows the former third child as "second child"; these label differences stay in `_remove_child.md`
   on purpose

Planned before the first edit:
- the remove button names its instance (`data-remove`), and the click takes the instance from the page: its `is a`
  triple of the repeated phrase, so that it is no instance and no column any more, and every number and result whose
  phrases or context name it, so that no sum and no table takes it; the page then draws the fields of the repeated
  input again and calculates the results
- a removed instance that the add button has added is gone completely and the add button can add it again; a
  removed instance of the database stays in the database, because the save leaves out its number without its field,
  so a hint below the fields of the repeated input names it ("Removed on this page only, a save keeps: ...") until
  change 6
- the fields of a repeated input are drawn again by its part name, so that the remove works also without an add button
- the numbers of the case report after the run: the first child at 35 % and the third at 30 %, so the parent at 35 %
  like the sample; the differences left are the labels "third child" and "Third" of decision 2

Checked after the edits and before the run, with the read-only scratch script `sim_remove_child.js` (node, a
minimal stand in of the DOM, the seed of the snapshot of 14:49): after "Add child" and "Remove the second child"
the fields "Target weight first child" 35 and "Target weight third child" 30, the hint "Removed on this page only, a
save keeps: second child", the warning "Weights differ", the result table "Parent | First child | Third child" with
the numbers of the sample (e.g. Stocks 3'413'937 | 3'424'013 | 2'930'550) and the walk with the numbers of the sample
(e.g. LISP 4 | 3 | 3, LISN 9 | 12 | 19); removing the added third child instead gives the page of the start again
with "Add child" enabled.

#### Follow-up request of 2026-11-26

"try to avoid" the five missing and three additional items of `_remove_child.md`, "if possible": the field "Target
weight second child", the two check rows of the second child and the two tables with a "Second child" column are
missing, and the page shows the third child instead. This replaces decision 2.

Planned: the instances of a repeated input keep their place, as the sample numbers the children by their position.
The remove button no longer takes its own instance from the page. Instead, each field from the removed one to the
second last takes the number of the field behind it, and the last instance is removed:
- an entry of the database keeps its id, so its number changes like an input that the save writes
- if the instance behind has no number, the field in front has none either
- if the field in front has no number but the one behind has, it gets an added number like a new instance
- the hint and the bookkeeping of the added and the removed instances go by the last instance

So after "Add child" and "Remove the second child" the page shows the first child at 35 % and the second at 30 %,
and the second child keeps its check rows. The changes are listed as rows of "Unexpected changes" below.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`removeButton`, `redrawRepeatFields`, `repeatFields`, new `removeInstance` with its helpers, the click listener) | the remove button without a function | the button takes its instance, its numbers and its results from the page and calculates again; a hint names the removed instances of the database | the tables of `_remove_child.md` with the first and the third child and the numbers of the sample |
| `src/main/php/shared/enum/messages.php`, `src/main/php/web/component/execute/system_page.php` (`CALC_PAGE_TEXT_IDS`), `src/main/resources/translations/en.yaml`, `de.yaml` | — | `calculator_removed_not_saved` | the text of the hint |
| `docs/json_structure.md`, `docs/llm/pending.md` | the repeat keyword with the add button; change 5 open | the remove button on the page; change 5 done, waiting for the run, change 6 the logged save, decision 2 | the description and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_js.html` and the js snapshots of the other calculator pages | — | — | the new text in the texts of the page script, and `data-remove` on each remove button of a repeated input |
| `portfolio_split_calculator_diff_remove_child.md` | 2 missing, 57 different | only the differences of decision 2: the field "Target weight third child" instead of "second child", the columns "Third child" and "Third", and the two check rows of the second child (`LISN share` and `LISP share`) missing, because the page removes the expected values of the removed second child and the third child has none, while the sample shows them for its renumbered second child; the numbers as in the sample | the remove button works |
| the other case reports | 0 differences | 0 differences | they press no remove button |
| the ids | — | — | none: no import file changes, so `test/test_part.php` without `test/reset_db.php` |

### Unexpected changes

The run of 2026-11-26 (`test/reset_db.php`, `test/test_re_pin.php`, `test/test_part.php`) covered this change
together with change 1 of `docs/llm/dev-log/2026-11-26_csv_format_phrases.md` and with `files::AUTO_UPDATE_TEST_FILES`
set to `true`. So the snapshots were overwritten instead of failing, and this table compares the regenerated files
with the plan. `_remove_child.md` is as the expected row says:
- "Different (0)", so the numbers equal the sample.
- "Missing (5)": the field "Target weight second child", the two check rows of the second child and the two tables
  with a "Second child" column.
- "Only in the generated page (3)": the field "Target weight third child" and the two tables with a "Third child"
  column.

The other case reports did not change.

| file | old | new | reason |
|---|---|---|---|
| `portfolio_split_calculator_js.html`, `npp_ch_vote_js.html`, `pv_lifetime_balance_js.html`, `calculator_editor.html`, `npp_ch_vote_editor.html` | the new text and `data-remove` on each remove button | only the three new texts in the settings of the page script (`calculator_added_not_saved` and `calculator_added_no_number` of the follow-up of section 6 too), twice in the two editor pages; no `data-remove` | a js snapshot holds the seed and the settings, the script links `calculator_json.js` and draws the buttons in the browser, so a drawn attribute never shows in a snapshot; the editors carry the page settings twice, like `calculator_remove` |
| the ids, `src/test/resources/unit/*/list.csv`, `src/test/php/const/triple_names.php`, `index.html`, `nnp`, `pv`, `portfolio_split` | none | shifted | not by this change: change 1 of `docs/llm/dev-log/2026-11-26_csv_format_phrases.md` was in the same run and its log names the shift |
| `docs/code_user_message_exceptions.md` | — | `system_page.php:2258` → `:2261` | the generated report names the line of each unexplained message, and the three new ids of `CALC_PAGE_TEXT_IDS` (one of this change, two of the follow-up of section 6) move it by three lines |
| `src/main/resources/script/calculator_json.js` (`removeInstance`, new `moveNumber` and `removeEntry`) | the remove button takes its own instance from the page, and the page shows the first and the third child (decision 2) | each field from the removed one on takes the number of the field behind it, and the last instance is taken from the page; `removeEntries`, the hint and the added and removed instances go by the last instance | follow-up of 2026-11-26: the children keep their place like in the sample. The read-only scratch script `sim_remove_child.js` gives, after "Add child" and "Remove the second child", the fields "first child" 35 and "second child" 30, the tables "Parent \| First child \| Second child" and "First \| Second" with the numbers of the sample, and the check rows "LISN share, second child portfolio" 9 \| 12 and "LISP share, second child portfolio" 4 \| 3, both "differs" as in the sample. Removing the added third child brings back the start page; removing the first child moves 35 and 30 up; removing a child of the database without an add names it in the hint. Expected after the run: `_remove_child.md` with 0 missing, 0 different and nothing only in the generated page |
| `src/main/resources/script/calculator_json.js` (the pool of the values, `saveVars`) | the save baseline (`8`-prefixed var) of a number field is the number of its entry | the stored number of the value, kept at the load like the stored number of a result | found with the follow-up: a redraw of the fields of a repeated input wrote a changed number as the baseline, so the save saw no change and kept the old number in the database. This happened with a number that a remove has moved, and also with a number that the user changed before pressing "Add child" (change 4); the simulation shows the baseline 35 behind the moved 30 |
| `docs/json_structure.md` (the repeat row), `docs/llm/pending.md` | an instance keeps the name of its phrase; decision 2 | the instances keep their place; the follow-up waiting for the run | follow-up of 2026-11-26 |
| `src/main/resources/script/calculator_json.js` (`moveNumber`, `removeInstance`, `addedHint`, new `movedInstances`), `src/main/php/shared/enum/messages.php`, `src/main/php/web/component/execute/system_page.php` (`CALC_PAGE_TEXT_IDS`), `src/main/resources/translations/en.yaml`, `de.yaml` | a field whose number a remove has moved without a number of the database behind it shows a number that the save does not write, or none while the database keeps one, without a hint | the instance is kept in `movedInstances`, and its field gets the hint `calculator_moved_not_saved` "Moved on this page only: a save does not change the number of the database yet."; the instance leaves the set when a remove takes it from the page | finding 2 of the review of 2026-11-26: never fail silently. The simulation without the target share of the first child in the seed showed 35 for the first child after "Remove the first child", without save vars and without a hint. Expected after the run: the new text in the settings of the js snapshots, the case reports unchanged |
| `src/main/resources/script/calculator_json.js` (`removeInstance`) | the name of the instance read inside the `indexOf` call with a ternary | a named step `instance` | finding 4 of the review: one logical element per line |

The second run of 2026-11-26 (`test/reset_db.php`, `test/test_re_pin.php`, `test/test_part.php`, again with
`files::AUTO_UPDATE_TEST_FILES` set to `true`) covered the follow-up rows above, together with
`docs/llm/dev-log/2026-11-26_scale_font_icons.md` and the follow-up of `docs/llm/dev-log/2026-11-26_csv_format_phrases.md`.
As the follow-up rows expect:
- `_remove_child.md` has 0 missing, 0 different and nothing only in the generated page.
- The other case reports did not change.
- The text `calculator_moved_not_saved` is in the settings of `portfolio_split_calculator_js.html`,
  `npp_ch_vote_js.html` and `pv_lifetime_balance_js.html`, and twice in `calculator_editor.html` and
  `npp_ch_vote_editor.html`.

The moves, the save baseline and the moved hint are drawn by the script, so no snapshot shows them; the simulations
above are what checks them.

| file | old | new | reason |
|---|---|---|---|
| `docs/code_user_message_exceptions.md` | — | `system_page.php:2261` → `:2262` | the new id of finding 2 in `CALC_PAGE_TEXT_IDS` moves the line by one; the finding 2 row missed it, although the lessons below name it |

### Lessons learned by llm (2026-11-26)

- A snapshot of a javascript page has the data of the page, not the html that the script draws: before listing an
  attribute of a drawn element as a side effect, check that the snapshot has the html of that element; the case
  reports are what show the effect of the script.
- A generated report that names a line number changes with every line added above it; list it as a side effect of
  each change to a file that the report names.
- "No id change" holds only for a run of this change alone; when two changes share one run, the plan names the
  other change, so that the shift is not read as a side effect of this one.

### Lessons learned by human

has been fine, but test still takes long

## 8. save of an added and a removed child

Part of #247, step 3, change 6a of 6: the save keeps a child that "Add child" has added and removes a child that
"Remove the ..." has taken from the page.

### Request

"do the next open task in pending.md": the new task "report with three and more children" (the pdf shows only
two). The report already takes every child of the database (`calculator::columns` by the `is a child portfolio`
instances); a child added in the browser is missing, because the save leaves it out until change 6 of step 3, and
the report link sends only the phrase id.

Decisions of the developer (2026-11-27):
1. change 6 now, before the report
2. split into 6a, this section: the logged save of an added child and the logged delete of the `is a` triple of a
   removed child; and 6b, the next change: the server page and the report calculate the results of an instance
   without stored results, like the browser does for a new instance, because the server checks only stored results
   (`ui_list::check_results`) and nothing writes the results of a new instance, so without 6b the pdf shows the
   column of a saved third child without positions

Planned before the first edit:
- the page (`calculator_json.js`) sends with the save, per field key of the instance (its phrase id):
  - a number without a database row (an added instance, or a number that a remove has moved into a field without
    one) its phrase ids as `pl<key>` (`url_var::PHRASE_LIST`) instead of the group id and the shown number
  - an added instance the phrase id of the repeated phrase as `pt<key>` (`url_var::PHRASE_TO`), for its `is a` triple
  - a removed instance of the database the id of its `is a` triple as `t<key>` (`url_var::TRIPLE`) and its label as
    `k<key>`, in the hint of the removed instances
- `frontend::action_calculator_save` adds the `is a` triples, then the new values, then saves the changed numbers
  as today, and then deletes the removed `is a` triples, all by the logged writes of the objects (`add_via_api`,
  `update`, `del`); the parsing is in the public `calculator_new_links`, `calculator_new_values` and
  `calculator_removed_links`, which the unit tests call like `calculator_changes`
- the confirmation names a new number with `calculator_saved_new` and a removed instance with
  `calculator_removed_saved`; an added instance without a number gets no confirmation of its own
- the hints stay until the save, so their texts say "until the save": `calculator_added_not_saved` and
  `calculator_removed_not_saved`; the moved hint is only for a number of the database that a remove has taken
  from a field, because the save does not exclude that value yet (open, `docs/llm/pending.md`)
- not in this change: the results of a saved new instance (6b), a new case with an added child, and the values of a
  removed child, which stay in the database without an instance

### Follow-up request of 2026-11-27

"try to fix" findings 3, 4, 5 and 7 of the review of 2026-11-27:
3. no test of the save vars that the script draws: the headless browser test of the portfolio split cases checks the
   hidden inputs in the html of the generated page after a case: `pt` and `pl` of the added child of `add_child`,
   `t` of a removed child of the database of the new case `remove_saved_child` (only "Remove the second child"), and
   as the negative test neither `t` nor `pt` after `remove_child`, which removes the added child again. The new case
   is not in `files::PORTFOLIO_CASES`, so it gets no case report
4. a failed write hides the confirmations of the writes that have succeeded: they are shown also next to the error
5. an added instance whose number is empty is saved silently: its `is a` triple gets the confirmation
   `calculator_added_saved` "<label> added without a number"; the script sends the label for it also without an entry
7. a new number field without its number is an internal inconsistency: `log_err_msg_ui` instead of `log_warning`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`numberField`, new `newSaveVars`, `removedHint`, `addInstance`, `removeInstance`, `removeKindLink`, `moveNumber`, `movesUnsaved` as `takesStored`), `src/main/resources/translations/en.yaml`, `de.yaml` (the two hint texts) | an added number and an added or removed instance without save vars, the hints "a save does not keep it yet" | the save vars of an added number, of an added and of a removed instance; an instance of the database that is added again after a remove gets its triple back; the hints until the save | decision 1 |
| `src/main/php/web/frontend.php` (`action_calculator_save`, new `calculator_new_links`, `calculator_new_values`, `calculator_removed_links`), `src/main/php/shared/enum/messages.php`, `en.yaml`, `de.yaml` (`calculator_saved_new`, `calculator_removed_saved`) | only the changed numbers are saved | the `is a` triples of the added instances, their numbers and the delete of the `is a` triple of a removed instance | decision 1 |
| `src/test/php/unit_ui/use_case_ui_tests.php` (`calculator_save_tests`), `docs/json_structure.md` (the repeat row), `docs/llm/pending.md` | — | the tests of the three parsers with a negative test each; the save of a repeated input; change 6a done, 6b next | the tests and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the js snapshots and the editor snapshots of the calculator pages | — | the two new hint texts in the settings of the page script | the texts are in the settings of each page |
| the case reports `_add_child.md`, `_remove_child.md` and the others | 0 differences | 0 differences | the save vars are hidden inputs, and a case report compares the texts |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md` | — | the three new functions | generated reports |
| the ids | — | unchanged | no import file changes, so `test/test_part.php` without `test/reset_db.php` |

### Unexpected changes

The run of 2026-11-27 (`test/test_part.php`, with `files::AUTO_UPDATE_TEST_FILES` set to `true` and back to
`false` after it) covered this change together with change 2 of `docs/llm/dev-log/2026-11-26_csv_format_phrases.md`.
It stopped right after `use_case_ui_tests` with the fatal `Class "...phrase_data_ui_tests" not found` at
`a_selected_test.php:709`. So the parser tests of this change ran, but the write workflow tests behind it did not,
e.g. `value_write_url_tests` with the save of the calculator. Whether the tests passed is in the output of the run.

As planned:
- The two hint texts are in the settings of `portfolio_split_calculator_js.html`, `npp_ch_vote_js.html` and
  `pv_lifetime_balance_js.html`, and twice in `calculator_editor.html` and `npp_ch_vote_editor.html`.
- The case reports did not change.
- The ids did not change.

The save vars are drawn by the script, so no snapshot shows them; the read-only scratch simulation of the plan is
what checks them so far.

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit_write/a_selected_test.php` | `phrase_data_ui_tests` called without its include and its use | the include of `phrase_data_ui_tests.php` and its use | not by this change: b46d138d2 (section 6) switched the test on in the selected tests, but only `all_ui_tests.php` loads the class; the fatal stopped the run. A bug fix |
| `docs/code_test_coverage.md` | the three new functions | the three parsers have two calls or more; `calculator_saved_new_text` has none and `calculator_removed_text` has one | the plan missed the two public text helpers; `calculator_saved_new_text` is called only by the save with `$do_it`, which no unit test runs |
| `docs/code_functions_all.md` | the three new functions | the five new public functions of `frontend`, each "in a section not yet defined" (the report suggests `execute`), and as the description of `calculator_removed_text` its first `@param` line | the two text helpers are public for the tests; the report has no section rule for the new functions yet, and `calculator_removed_text` starts its docblock with `@param`. Not changed: a generated report is a signal |
| `docs/code_object_name_exceptions.md` | — | `$add_act_msg` in the list of `user_message` | the var of the new test of the save with an added instance is not a known name of a message |
| `src/main/php/cfg/log/change_log_list.php` (new `change_class` and `group_size`, used by `load_sql_obj_fld` and `load_sql_obj_last`), `src/test/php/utils/test_base.php` (`delete_change_log_of_obj`), `src/test/php/unit/change_log_tests.php`; generated: `$log_named` no longer in `docs/code_object_name_exceptions.md`, `change_class` in `docs/code_functions_all.md` | the cleanup deletes the loaded change log entries from the table of the class of each entry | the cleanup deletes them from the table that they are loaded from | not by this change: `test/test.php` of 2026-11-27 failed "view component name change" in `change_log_read_tests.php`. Since e8f5b7ba1, the value cleanup of `value_write_url_tests` deleted the ids of the value changes from the `changes` table, because the list loads every entry as a `change`, and with them e.g. the name change of component 1. A bug fix; the deleted rows come back only with `test/reset_db.php` |

Follow-up of 2026-11-27 (findings 3, 4, 5 and 7 of the review), after the run above:

| file | old | new | reason |
|---|---|---|---|
| `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php` (`PORTFOLIO_CASE_REMOVE_SAVED_CHILD`), `src/test/php/unit_read/system_views_read_tests.php` (`run_portfolio_split_calculator_cases`, new `assert_calculator_save_vars` and `hidden_vars`) | the save vars only checked by a scratch simulation | the hidden inputs `pt`, `pl` and `t` in the html of the generated page after `add_child` and after the new case `remove_saved_child`, and none of `t` and `pt` after `remove_child` | finding 3; expected after the run: no new case report, because the new case is not in `files::PORTFOLIO_CASES` |
| `src/main/php/web/frontend.php` (`action_calculator_save`, `user_msg_html`) | the confirmations only if every write has succeeded, and the notification shows the html info only without a message | the confirmations of the writes that have succeeded also next to the error of a failed one, and the notification shows an html info below the message | finding 4; found while fixing it: `user_msg_html` shows only one text, so a confirmation next to an error would not have been shown. This applies to every page with an html info and a message, also the missing suggestions of the add word view (`web/word/word.php` `add_missing_suggestions`); expected after the run: a snapshot of the add word view with a message, if there is one, gets the missing suggestions below it |
| `src/main/php/web/frontend.php` (`action_calculator_save`, new `calculator_added_text`), `src/main/php/shared/enum/messages.php`, `en.yaml`, `de.yaml` (`calculator_added_saved`), `src/main/resources/script/calculator_json.js` (`numberField`), `src/test/php/unit_ui/use_case_ui_tests.php` | an added instance without a number saved without a confirmation | "<label> added without a number"; the script sends the label `k` of an added instance also without an entry | finding 5; the new unit tests also call `calculator_saved_new_text`, which had none, and `calculator_removed_text` got the description line that the function report has missed; expected after the run: the snapshots unchanged, because the text is a server text and the label a drawn hidden input. The read-only scratch simulation `sim_save_vars.js` gives `pt-4700=-4542` and `pl-4700=231,-4637,-4700,-4466` for `add_child`, `t-4636=4704` for `remove_saved_child` and neither `t` nor `pt` for `remove_child` |
| `src/main/php/web/frontend.php` (`calculator_new_values`) | `log_warning` for a new field without its number | `log_err_msg_ui` | finding 7: an internal inconsistency that the user cannot fix |

The run of 2026-11-27 of the follow-up failed the test "... and an issue of the request is shown instead of the html
info" of `system_view_ui_tests.php`: the fix of finding 4 showed every html info below an issue, but that test pins
the rule that an issue is shown instead of the html info, e.g. instead of the missing suggestions of the add word
view. So the rule stays, and the confirmation of the writes that have succeeded is an info of its own:

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/user/user_message.php` (new `done_html`, `add_done_html`, `get_last_done_html`, `has_info`, `reset`), `src/main/php/web/frontend.php` (`user_msg_html`, `action_calculator_save`) | every html info below an issue (fix of finding 4) | the html info only without an issue as before; the confirmation of the writes that have succeeded (`add_done_html`, added only after the write) also below an issue | the failed test; explicit is better than implicit: only a caller that has written adds a done confirmation |
| `src/test/php/unit_ui/system_view_ui_tests.php`, `src/test/php/unit_write_workflow/value_write_url_tests.php` | — | a done confirmation is shown below an issue (positive), and the html info is not (the existing negative test); the calculator write test reads the done confirmation | the tests of the new info |

The run of 2026-11-27 that started at 08:06 (`test/test_part.php`, with `files::AUTO_UPDATE_TEST_FILES` set to
`true`) covered the follow-up rows above together with section 9 and the follow-up of section 2 of
`docs/llm/dev-log/2026-11-26_csv_format_phrases.md`; the pasted output of that run names no failure of these rows, so
whether the save var asserts of the browser test have passed is in the rest of its output. As the rows expect:
- `calculator_saved_new_text` and `calculator_added_text` have one unit test call each, and `calculator_removed_text`
  has its description line in `docs/code_functions_all.md`.
- No snapshot of a calculator page changed by the new texts or the save var of the label.

| file | old | new | reason |
|---|---|---|---|
| `docs/code_functions_all.md` | — | `calculator_added_text` "in a section not yet defined" (the report suggests `execute`), `add_done_html` (suggested `add`) and `get_last_done_html` ("expected to be set and get") | the report has no section rule for the new functions yet; not changed, a generated report is a signal |
| `docs/code_object_name_exceptions.md` | — | `$new_val` in the list of `value` | the var of the new test of `calculator_saved_new_text` in `use_case_ui_tests.php` is not a known name of a value |
| `src/test/resources/web/html/views_by_object/ref/ref_default_ref_29.html` | the history row "added Q167" of 26-12-2022 by zukunft.com system | without it | not by this change: one of the rows of the `changes` table that the value cleanup has deleted by the ids of value changes before the fix of section 8 (`change_log_list::change_class`); the run wrote the snapshot without the row because of the auto update, so it needs a restore by the developer, and the row comes back only with `test/reset_db.php` |
| `src/test/resources/import/wikidata/cache/Q72.json` | the label "Tsúri (engumba)" of 2026-11-24 | "Tsúri" of 2026-11-27 | not by this change: a run that reaches wikidata updates its cache like the live caches of the memory |

### Lessons learned by llm (2026-11-27)

- A test that `a_selected_test.php` switches on needs its include and its use there too, because `php -l` does not
  find a missing class; a fatal there stops the run, so the tests behind it are not covered by that run.
- Every new public function is a row of the coverage side effect, also a text helper that is public only for its
  test; a function that only the save with `$do_it` calls needs a unit test call of its own.
- A cleanup that deletes by ids takes the table from the query that has loaded the ids, never from the class of the
  loaded object, because an id is unique only within its table.

## 9. the results of a saved child

Part of #247, step 3, change 6b of 6: a child that the save has added (change 6a) is an instance of the database
without stored results, because nothing calculates the results of a new instance in the backend; so its column
has no positions on the server page and in the pdf report, and after a reload also on the javascript page.

### Request

"do the next open task in pending.md 'portfolio split'": change 6b, next by the decision of 2026-11-27 (section 8).

Decision of the developer (2026-11-27): all three pages, also the javascript page, whose script copies the results
of the first instance only for "Add child" (`copyResults`).

Planned before the first edit:
- the script (`calculator_json.js`) at the load: for each repeated input, each instance without any result gets the
  results of the first instance with results, like an added one (`copyResults`: the instance in the phrases and the
  context instead of the first one, without a result whose formula names the first one); if it has copied any, the
  page calculates all results again, like after "Add child" (`recalculate`), so that the sums over the children
  include the saved child. A page without such an instance is drawn as today, so its case reports do not change
- the server (`ui_list::calculator_numbers`, which the page without javascript and the pdf report use) does the same
  after `check_results`: the copies are calculated in passes by `formula_calc::result`, a copy only once its
  operands are numbers of the page, e.g. the walk row after the row before it; a copy whose operands never come is
  left out with a warning; then `check_results` again, so that a result over all children includes the copies. A
  copy has no database id and is added as a duplicate of the list
- the tests: `phrase_data_ui_tests` with `phrase_data_portfolio_split.json` without the results of the second child,
  whose copies must have the stored numbers of the second child, the walk of the second child too (positive), and
  the full fixture without any copy (negative); the headless browser test with a copy of the generated javascript
  page without the results of the second child in its seed, which must show the same page as the full one
- not in this change: an instance with some results but not all (it is not copied), and a backend job that stores
  the results of a new instance

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (new `addMissingInstanceResults` and `hasResults`, the start of the page) | the results of an instance are copied only by "Add child" | at the load also for an instance of the database without results, and then all results calculated again | decision of 2026-11-27 |
| `src/main/php/web/component/execute/ui_list.php` (`calculator_numbers`, new `add_instance_results`, `has_results`, `instance_results`, `formula_names`, `replaced_group`, `calculate_copies`, `chain_depth`, `rows_before`), `src/main/php/web/component/execute/calculator.php` (new `repeated_phrases`, used by `is_repeated`), `src/main/php/shared/enum/messages.php` (`CALCULATOR_INSTANCE_RESULTS_MISSING`) | the page without javascript and the report show the stored results only | the copied results of an instance without results, calculated with the numbers of the page; the copies are sorted by the position of their row in the follower chain, so that one pass mostly calculates a whole walk, because each operand scans the list | change 6b |
| `src/test/php/unit_ui/phrase_data_ui_tests.php` (and the seed of `portfolio_split_calculator_js.html` instead of the old `phrase_data_portfolio_split.json` of 2026-11-16, which still has the formula "walk count of the second child"), `src/test/php/unit_read/system_views_read_tests.php` (new `assert_instance_results`, `differing_items`), `src/test/php/utils/test_base.php` (new `page_seed`, `with_page_seed`), `src/test/php/const/triple_names.php` (`PORTFOLIO_SECOND_CHILD`), `docs/json_structure.md` (the repeat row), `docs/llm/pending.md` | — | the tests above; change 6b done and waiting for the run | the tests and the task list. The read-only scratch simulation `sim_missing.js` draws the same result tables from the seed without the 217 results of the second child as from the full seed |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the snapshots and the case reports | — | unchanged | every instance of the test data has its stored results, so nothing is copied |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md`, `docs/code_object_name_exceptions.md` | — | the new functions, and maybe the vars `$rep`, `$ins` and `$copy` | generated reports |
| the ids | — | unchanged | no import file changes, so `test/test_part.php` without `test/reset_db.php` |
| the time of the unit ui tests | — | a few seconds more | the new test calculates the numbers of the portfolio split page twice |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/translations/de.yaml` | — | the German text of `CALCULATOR_INSTANCE_RESULTS_MISSING` by its English text as the key, next to `CALCULATOR_CELL_AMBIGUOUS` | the run of 2026-11-27 failed "the translation of de has a text for every message": a message whose id is its English text needs its German text in `de.yaml`, which the plan missed |
| `src/main/php/web/formula/formula_calc.php` (`value_of`) | the result that is calculated is excluded as its own operand by its id | by the object, and by the id only for a database id | the run of 2026-11-27 failed "a child without stored results gets the results of the first child" with 45 of 217: every copy has the id 0, so each copy excluded all the other copies as its operands, and only the copies whose operands are stored numbers got a number (e.g. the target quantity of the first row, but not its rounded count) |
| `src/main/php/web/component/execute/ui_list.php` (`calculate_copies`, new `calculated_open`) | passes over all copies, sorted by the row | row by row from the first one: the copies of a row in passes until none more, e.g. the target quantity, the rounded count, the split count and the deviation of a row, then the next row with the copies left open | the same failed test took 64 seconds: a walk row depends on the copies of its own row in an order that the sort by the row does not give, so each pass over all copies would advance one step of one row |
| `src/main/php/web/component/execute/ui_list.php` (`calculate_copies`, `calculated_open`), `src/main/php/web/formula/formula_calc.php` (`with_numbers`) | a copy is added to the numbers of the page once it is calculated | all copies are added first, and a result without a number is a missing operand and never the number 0 | the next run of 2026-11-27 had a number for every copy, but 81 of 217 differed from the stored ones from SCHP on (split count 420 / 421): an operand selects the number with the fewest foreign phrases, so while the copy of the rounded count of a child was not in the list yet, the split count of the child took the stored "child", "rounded count" of all children instead and was never calculated again; the script has its copies in the list from the start and calculates an operand first (`calculated`). So a copy that stays without a number is in the list without a number, an empty cell next to the warning, and no longer left out as planned |
| `src/test/php/utils/test_base.php` (`write_value_cleanup`, `cleanup_change_log_value`) | each step of the value cleanup and then the cleanup of the change log use the same group object | each step of the value cleanup gets its own copy of the group, and a test value whose group has no id is reported instead of skipped silently | not by this change: the run of 2026-11-27, the first one with the write workflow tests since the fatal of section 8, failed "the value of System Test Word, System Test Word To has no change log of an earlier run" (3, 2 and 2 entries) and, with `files::AUTO_UPDATE_TEST_FILES` set to `true`, wrote the history of the earlier run ("added 123.456", "changed to 123456", "deleted") into five snapshots of `workflow_write`. `load_by_grp` gives the value the group of the cleanup (`set_grp`), and the id hook of `sandbox_multi` sets the group id with the value id, so the `reset` and the `del` of the value cleanup have set the id of that group to 0, and `cleanup_change_log_value` skipped the change log of the value; since 12592d34f the check no longer repairs it. The five snapshots are written again by the next run with the auto update, or restored by the developer |
| `src/main/php/cfg/db/sql.php` (`NAME_EXT_NO_VALUE`), `src/main/php/cfg/sandbox/sandbox_value.php` (`sql_delete`), `src/test/php/unit/value_tests.php` | the logged delete of a value without a number has the same function name as the one of a value with a number | the name gets `_no_value`, e.g. `value_prime_p3_delete_log_no_value_user` | not by this change: the next run had 18 internal errors "function value_prime_p3_delete_log_user(...) does not exist" and the same for `value_delete_log_user`, in the cleanup of the test values for the users 3, 4 and 6. With its own copy of the group (row above), `write_value_cleanup_force` finds the value and removes the user row of each test user, also of a user without a number; such a delete logs no old value (`sql_creator::sql_func_log_value`), so its function has a parameter less, but a connection creates a function only once by its name (`sql_db::has_query`), so the call found only the function of a delete with a number. In production each request has its own connection, where `CREATE OR REPLACE FUNCTION` adds the other variant as an overload; no sql test file has a delete without a number, so no expected file changes |
| `src/main/php/web/formula/formula_calc.php` (`with_numbers`, new `is_open_copy`) | every result without a number is a missing operand | only a result without a number and without a database id, which is a copy that is not calculated yet | the next run failed "show formula view" of `views_by_id/formula` 8, 28, 36 and 44: the results of the potential loss of the global problems lost the tooltip with their numbers ("5.5" = 110.05 * 5 %) and got the mark of an assumption, because one of their operands matches a stored result without a number, which counted as 0 before; the rule of the copies reached every server page. With the auto update the run wrote the four snapshots without the tooltip, so they need a restore by the developer or the next run. The same run, which started at about 16:53 with the code before this fix of 17:12, also failed "api-> view Calculator" of the PV lifetime balance without javascript after 343 seconds with a page without its main part, and so `pv_lifetime_balance_no_js.html` and `pv_lifetime_balance_diff.md` (65 missing); the page has no repeated input, so only this rule of `formula_calc` can have changed it, most likely by the missing operands that `check_results` then loads one by one |
| `src/main/php/web/component/execute/ui_list.php` (`calculate_copies`, new `fresh_operands`, `calculated_in_rows`, `with_stored_numbers`) | the copies are calculated with the stored numbers of the page | with the fresh numbers of the stored results, in a list of their own for the copies, so that the page shows the stored numbers | the next run had 27 of 217 different from SCHP on (420 / 421). The read-only scratch scripts `walk_php.php` and `walk_js.js` give the same walk of the second child in php and in javascript with the stored numbers (SCHP target quantity 420.49999999999977, 2.3e-13 below the tie, so 421), so the engines are equal; the script of the page and the backend calculate with the fresh numbers of the stored results, e.g. the holding value of GBP cash 225999.99999999997 instead of 226000, whose float noise brings the tie 7e-13 below 420.5, which rounds down as the sample and decision 1 of 2026-11-25 keep it. Decision of the developer (2026-11-27): fresh operands. A stored result that the page cannot calculate keeps its stored number, like in the script. With only the three fresh holding values of GBP cash, DKK cash and ConfedBond30, `walk_php_fresh.php` gives the numbers of the script and of the stored second child (SCHP 420, SIKA 456). The fresh calculation runs only for a page with copies, but there it calculates every stored result again, so the page without javascript and the pdf of such a page take longer |
| `src/main/php/web/component/execute/ui_list.php` (`calculated_in_rows`) | the results without a row only after the last row | the results without a row also before the first row | the next run took 513 seconds for "a child without stored results gets the results of the first child": with the fresh operands the count of the children ("child", "count") is a result without a number and without a row, so it was calculated only after the last row, and every split count, which uses it, and with it the whole walk stayed open and was tried again in each of the 42 rows, each time with a scan of the whole list per operand. Decision of the developer (2026-11-27): calculate the results without a row once at the start too; the numbers do not change, only the order |
| `src/test/resources/web/html/workflow_write/` (`wf4_edit_back`, `wf4_edit_back_edit_save_cancel`, `wf6_show_edit_back`) | the tooltips of the potential loss of the global problems | without them | not by a change of its own: the run that started at about 16:53 still had the rule of every result without a number (row of `is_open_copy` above) and wrote these three pages between 17:49 and 17:50 with the auto update; they need a restore or the next run |
| 34 snapshots of `src/test/resources/web/html/workflow_write/` (wf1, wf2, wf3, wf4, wf5, wf6, wf17, wf18, wf42, wf44, wf45, wf47) and `object_pages/triple.html` | — | five more suggestions "Hanseatic city", "big city", "college town", "urban district of Bremen" and "urban municipality in Germany" | not by this change: `object_pages/triple.html` has them since the run of 14:22, before the changes of the calculation, and no code of this section creates a suggestion, so most likely a newer answer of wikidata (the cache of `Q72.json` changed too); to check by the developer whether the snapshots should keep them |
| `src/main/php/web/component/execute/ui_list.php` (`calculator_numbers`, new `STEP_CALC_CHECK` and `STEP_CALC_COPIES`, `check_results`, `calculate_copies`) | the calculation of the results of a page is part of the section of the caller, e.g. "not_specified" with 513 seconds | the two steps "calculator result check" and "calculator copies" in the url to html time of a page (`ui_list::html_step`, like `STEP_TABLE_CHECK`), a debug entry of `calculate_copies` with the number of the copies, the fresh results, the rounds and the open copies, and one of `check_results` with the size of the table | request of 2026-11-27: more entries, so that a delay can be checked in detail. First planned as two sections of `system_time_type` with `$sys->times`, but the coding rule test "web/ must declare only $ui_sys and $mtr as globals" failed for `ui_list.php`, so the steps use the frontend cache like the other steps of the page; the two sections and their rows in `system_time_types.csv` are removed again |

| `src/main/php/web/component/execute/ui_list.php` (`fresh_operands`, `with_stored_numbers`, `calculate_copies`), `src/main/php/web/formula/formula_calc.php` (`is_same_result`, `is_open_copy`, new `has_db_id`) | a fresh result that falls back to its stored number keeps the id 0; a stale comment names the removed section calc_copies; the check of a database id twice | the fallback gets the database id back with the stored number; the comment names the step "calculator copies"; the check in `has_db_id` | the findings of the review of 2026-11-27: with the id 0, a stored result without a number stayed a missing operand (`is_open_copy`) on a page with copies, while it is the number 0 on a page without copies |

The runs of 2026-11-27 since the fixes of the copies:
- the run that started at about 16:53 (with the code before 17:12): the formula pages, the PV page without javascript
  and the three workflow pages of the rows above, and the 18 internal errors of the delete without a number
- the run that started at about 17:53 (with the code of 17:12): `views_by_id/formula` 8, 28, 36 and 44 (17:58) and
  `pv_lifetime_balance_no_js.html` and `pv_lifetime_balance_diff.md` (18:12) are written like the commit again, so
  the narrowed rule of `is_open_copy` is confirmed; "a child without stored results gets the results of the first
  child" took 513 seconds, and the copies differed from SCHP on in 27 numbers. The fresh operands and the results
  without a row before the first row wait for the next run
| file | old | new | reason |
|---|---|---|---|
| `docs/code_test_coverage.md` | the new functions | `repeated_phrases` with 0 unit test calls; the private functions of `ui_list` are not listed | `repeated_phrases` is called only by `ui_list::add_instance_results` and `calculator::is_repeated`, which the unit tests reach through the page, but not directly |
| `docs/code_functions_all.md` | the new functions | `repeated_phrases` "in a section not yet defined" (the report suggests `texts and flags`) | the report has no section rule for the new function yet; not changed, a generated report is a signal |

The runs of 2026-11-27 covered this change in three steps, and each failure above is the reason of its row:
- the run that started at about 07:25 (the `docs/code_*` reports of 07:25): the missing German text, and 45 of 217
  copies calculated in 64 seconds; it ran with the code before the fix of the html info of section 8, so its failure
  of that test is not a failure of the fix
- the run that started at 08:06: every copy calculated, but 81 of 217 different from SCHP on, the history of the
  test values and the five `workflow_write` snapshots, and the ref snapshot of section 8
- the fixes of the copies added first (08:59) and of the copy of the group in the value cleanup (09:05) wait for the
  next run, which should also remove the history of the earlier runs at its start; the `phrase_data_ui_tests`
  results, the browser test of the javascript page and the case reports are in its output

### Lessons learned by llm (2026-11-27)

- A calculation that adds a result to its numbers only once it is calculated lets an operand take another number
  in the meantime, e.g. a sum that names the same phrases; every result that is still to be calculated belongs in
  the list from the start, as a missing operand while it has no number.
- A result that is excluded as its own operand by its id excludes every other object without an id too; a copy
  without a database id is compared as the object.
- An object that a load hands to another object (`load_by_grp` and `set_grp`) is changed by the reset and the
  delete of that object; a cleanup that needs the object afterwards passes a copy.
- A pasted failure can come from a run that has started before the fix; the write time of the `docs/code_*` reports
  tells when the run started.

## 10. the first portfolio on the first page of the pdf report

Part of #247, the task "first page of PDF report" of `docs/llm/pending.md`.

### Request

"do the next open task in pending.md 'portfolio split' and remove the task done already": the tasks 6a and 6b of
"report with three and more children" are done and wait for a run, so the next open task is "first page of PDF
report": "The first page of the PDF report contains only the headline e.g. 'Portfolio Split Calculator'. It should
also show the first child on same page, so remove the 'next page' between 'Portfolio Split Calculator' and First
child portfolio."

Checked before the first edit:
- `calculator_report::pdf` writes the logo and the title on the first page and then `add_positions`, which starts
  each table of the positions of a portfolio with `pdf_writer::page_break(true)`; the page break starts a new page if
  the page has content, so also for the first table, because the title is on the page
- the report is created as portrait (`new pdf_writer($msg, true)`), so the first table is on a portrait page also
  without the break
- a table that is longer than the rest of the page goes on to the next page by itself (`pdf_writer::table`)

Planned:
- `calculator_report::add_positions` starts a new page only for the second and every further table of the positions,
  so the first portfolio follows the title on the first page, and every other portfolio stays on a portrait page of
  its own
- in `phrase_data_ui_tests.php` (calculator report): the first portfolio is on the page of the title (positive), and
  the existing tests keep the second portfolio off that page (negative) and each portfolio on a portrait page

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/calculator_report.php` (`add_positions`) | a page break before each table of the positions | a page break before the second and the later tables only | the task of the developer |
| `src/test/php/unit_ui/phrase_data_ui_tests.php` (calculator report) | — | the first portfolio on the page of the title | the test of the change |
| `docs/llm/pending.md` | the task "first page of PDF report" | removed as done, waiting for the run | the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the pdf reports of the tests | — | one page less | the title and the first portfolio share a page; a pdf is not a snapshot of the tests, so no file changes |
| the snapshots and the case reports | — | unchanged | the html of the pages is not changed |
| the ids | — | unchanged | no import file changes, so `test/test_part.php` without `test/reset_db.php` |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|

### Lessons learned by llm (2026-11-27)

## 11. the limits of the input item

Part of #247, the task "range of FX rates" of `docs/llm/pending.md` (portfolio split page compared with its sample):
"remove the limits on FX rates so that all FX rates could be save and add a separate button to save FX rates."
Three changes (sections 11 to 13), each with a run before the next one.

### Request

The next open task of `docs/llm/pending.md` "portfolio split".

Checked before the first edit:
- the page shows one field "Exchange rate" with the DKK rate 0.1304 and `min="0.6" max="1.1" step="0.01"`, in the
  page without javascript and in the script; a number below its minimum makes the whole calculator form invalid, so
  the browser refuses every save of the page, also of the target shares
- the limits are the values `[exchange rate, field limit down] = 0.6`, `[exchange rate, field limit up] = 1.1` and
  `[exchange rate, field step] = 0.01` of `share_buy_sell_abb.json`, meant for the USD/CHF rate of the ABB page, but
  set on the shared phrase "exchange rate", so every page with that phrase gets them; both renderers read a limit only
  by the phrase (`ui_list::field_property`, `calculator_json.js fieldProperty`)
- the hand made sample has the one field and a box with an input for each currency (EUR, USD, GBP, JPY, DKK, SEK),
  `step="any"`, and an "Import FX rates" button

Decisions of the developer (2026-11-27):
1. limits per input item: a limit of the input item comes before the limit of the phrase, and the ABB use case moves
   its three limits to its item "ABB share decision assumption exchange rate", so the ABB page keeps its range and
   the portfolio split page has none (this section)
2. one field per rate: the exchange rate assumption shows a number field for each value of the phrase, named by its
   unit e.g. "CHF per EUR", like the box of the sample (section 12)
3. a button "Save FX rates" below the rates saves only the rates, and the main "Save" saves the inputs without them
   (section 13)

Planned before the first edit:
- `ui_list::calculator_number_field` reads each limit and the step by the new `item_property`: the value of the input
  item and the property first, else the value of the field phrase and the property (`field_property`)
- `calculator_json.js numberField` the same by the new `itemProperty`
- `share_buy_sell_abb.json`: the three values of the limits named by the item "ABB share decision assumption exchange
  rate" instead of the phrase "exchange rate"
- tests: in `phrase_data_ui_tests.php` with the seed of the javascript snapshot and limit values of the test, the limit
  of an input item before the limit of its phrase (positive) and the limit of the phrase for an item without its own
  (negative); the read-only scratch simulation `sim_fx2.js` draws the rate without limits and the target shares of
  the children with their limits 0 to 100
- not in this change: the fields of the other rates (section 12) and the button (section 13)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` (`calculator_number_field`, new `item_property`), `src/main/resources/script/calculator_json.js` (`numberField`, new `itemProperty`) | the limits of a field by its phrase | by the input item first, then by its phrase | decision 1 |
| `src/main/resources/messages/use_cases/share_buy_sell_abb.json` | the limits of the shared phrase "exchange rate" | the limits of the ABB item | decision 1 |
| `src/test/php/unit_ui/phrase_data_ui_tests.php` (new `assumption_fields`), `src/test/php/const/triple_names.php` (`PORTFOLIO_EXCHANGE_RATE_ITEM`), `docs/json_structure.md` (field limits), `docs/llm/pending.md` | — | the tests; the rule; change 1 done, waiting for the run | the tests and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_no_js.html`, `portfolio_split_calculator_js.html` (the seed) | `min="0.6" max="1.1" step="0.01"` of the rate, the three limit values of "exchange rate" in the seed | the rate without limits; the seed without the ABB limits | the limits are of the ABB item now |
| the ABB snapshots | the rate with its limits | unchanged | the limits come from its item |
| the ids, `src/test/resources/unit/value/list.csv` and the snapshots with a value id | — | three values with a new group | the values name the item instead of the phrase: `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php` |
| the case reports of the portfolio split page | 0 differences | 0 differences | the sample has no limits for the rate |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/resources/unit/value/list.csv` | — | no row of the three limits of the ABB item | the run of 2026-11-28 after `test/reset_db.php` drew the rate of the portfolio split page without limits in both snapshots (`n-392` without `min`, `max` and `step`) and removed the three limit values of "exchange rate" from the seed, as expected; but the fixed value list got only the 9 values of the csv definition of section 3 of `2026-11-26_csv_format_phrases.md`, and neither lost the rows of the old group nor got the new one, so the limit values are not part of that list; the cause is not checked yet |
| `src/main/php/web/component/execute/ui_list.php`, `src/main/php/cfg/import/convert_csv.php`, `src/main/php/cfg/export/phrase_data.php` | — | — | the review of 2026-11-28 after the run found no bug in this change; its small fixes are in the rows of section 3 of `2026-11-26_csv_format_phrases.md` |

### Lessons learned by llm (2026-11-27)

- A row in "Changes that the expected changes might cause" for a generated list needs a look at which objects the
  list holds, before expecting a row of a moved value there (2026-11-28).

## 12. one field per exchange rate

Part of #247, decision 2 of section 11 of the task "range of FX rates" of `docs/llm/pending.md`.

### Request

The next open task of `docs/llm/pending.md`, after the run of section 11 of 2026-11-28.

Checked before the first edit:
- the item "portfolio split assumption exchange rate" shows one field `n-<phrase id of exchange rate>` with the DKK
  rate, because the six values `[exchange rate, CHF per EUR]` ... `[exchange rate, CHF per SEK]` rank the same in
  `ui_list::calculator_value` and `calculator_json.js fieldEntry`, and the preferred order picks CHF per DKK
- the save reads every field by its key (`frontend::calculator_changes`), so a field keyed by the value id needs no
  change of the save; the assumption fields of other pages are keyed by the value id already
  (`ui_list::assumption_field`)

Decisions of the developer (2026-11-28):
1. all exchange rates are shown, without a new keyword: the values of a field phrase that rank the same and differ
   only by their unit get one field each, keyed by the value id
2. the label stays "Exchange rate" and the unit e.g. "CHF per EUR" follows each input, like the current field once per
   rate

Planned before the first edit:
- `ui_list`: the new `calculator_unit_values` (the best values of `calculator_value`, moved to the new
  `calculator_best_values`, if they are more than one and differ only by their unit, else none) and
  `calculator_number_fields` (one `calculator_number` per unit value, else the one field); `calculator_number` gets
  the unit value as an optional parameter and keys the field by its id; the same in `calculator_field_plan` and
  `calculator_source_ids`, so the page of calculator.js and the source numbers follow the fields
- `calculator_json.js`: the same by `bestEntries`, `unitEntries` and `numberFields`; `numberField` takes the unit
  entry; a unit field is no field of a preset (`inputPhrases`), because a preset selects by the field phrase only
- tests in `phrase_data_ui_tests.php` with the seed of the javascript snapshot: a field per exchange rate (positive)
  and one field if a value of the same rank differs by another phrase e.g. `[exchange rate, million]` (negative)
- not in this change: the button "Save FX rates" (section 13)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` (`calculator_fields`, `calculator_number`, `calculator_value`, `calculator_field_plan`, `calculator_source_ids`, new `calculator_best_values`, `calculator_unit_values`, `differ_only_by_unit`, `calculator_number_fields`) | one field per item | one field per value that differs only by its unit | decision 1 and 2 |
| `src/main/resources/script/calculator_json.js` (`fields`, `numberField`, `fieldEntry`, `sourceNames`, new `bestEntries`, `unitEntries`, `numberFields`) | one field per item | the same as the page without javascript | decision 1 and 2 |
| `src/test/php/unit_ui/phrase_data_ui_tests.php`, `docs/json_structure.md` (the fields of a calculator), `docs/llm/pending.md` | — | the tests; the rule; change 2 done, waiting for the run | the tests and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_no_js.html`, `portfolio_split_calculator_js.html` | one field `n-392` "Exchange rate" with CHF per DKK | six fields `n-<group id>` "Exchange rate" in the preferred order of `sandbox_value::sorted` (CHF per DKK first, as today), each with its tag and hint | decision 1 and 2 |
| the case reports of the portfolio split page | 0 differences | 0 differences, or the fields of the sample box as a difference | the sample has the one field and a box with the currencies |
| the snapshots of the other calculator pages | — | unchanged | no other item has values of the same rank that differ only by their unit; a changed page shows such an item |
| the ids | — | unchanged | no import file changes, so no re-pin |

### Unexpected changes

### Lessons learned by llm (2026-11-28)

## 13. the button "Save FX rates"

Part of #247, decision 3 of section 11 of the task "range of FX rates" of `docs/llm/pending.md`: "a button "Save FX
rates" below the rates saves only the rates, and the main "Save" saves the inputs without them" (started on
2026-11-28 after section 16, because sections 14 to 16 came first).

### Request

The next open task of `docs/llm/pending.md`.

Checked before the first edit:
- every field of the page joins the one save form of the inputs by its form attribute (`system_page::calculator_input`
  with `calculator_button_save`, `calculator_json.js` `FORM` and `settings.save`), so the main "Save" sends also the
  exchange rates and the other assumptions
- the save writes what the form sends (`frontend::calculator_changes`, `calculator_new_values`), so a form with only
  the rates saves only the rates without a change of the save
- the buttons of a group are keywords with a label e.g. "Import FX rates" (`portfolio split assumptions import` ·
  `has a` · `calculator file import`); the save button of the inputs has no keyword
- the sample has the one "Save" of the inputs and no "Save FX rates"

Decisions of the developer (2026-11-28):
1. a new keyword "calculator save" in `calculator_keywords.json`: a group with it gets a save button of its own,
   labelled by the label of the triple, and its fields join a form of their own; the portfolio split assumptions get
   it with the label "Save FX rates"; a re-pin follows
2. the developer adds the button to the sample; until then every case report lists it as only in the generated page

Planned before the first edit:
- `calculator_keywords.json`: the word "save" and the triple "calculator save" after "calculator copy";
  `portfolio_split_calculator.json`: the keyword repeated without the code id, "portfolio split assumptions save" and
  its label "Save FX rates" after "portfolio split assumptions import label"; `triples::CALCULATOR_SAVE` with its code
  id in `CALCULATOR_BUTTONS`
- `system_page`: the new `calculator_assumption_form` (the form of the inputs with a suffix if the assumptions have the
  keyword, else the form of the inputs) and `calculator_assumption_save` (the save button of that form with the label
  of the keyword); `calculator_input` lets the assumptions join that form and puts the button between "Import FX
  rates" and the next button; `calculator_button_save` takes the label; the page settings get the form and the button
  for the script
- `calculator_json.js`: `formOf(item)` for the form of each field, the assumptions in the own form, and the parameter
  form of `hidden`, `saveVars` and `newSaveVars`; the button of the settings in the buttons of the assumptions
- tests in `phrase_data_ui_tests.php` with the seed of the javascript snapshot and the keyword triples of the test:
  the assumption fields in the own form and its button (positive), the inputs still in the form of the inputs and the
  assumptions of a page without the keyword in the one form (negative)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/calculator_keywords.json`, `src/main/resources/messages/use_cases/portfolio_split_calculator.json`, `src/main/php/shared/const/triples.php` | — | the keyword "calculator save" and the save of the portfolio split assumptions | decision 1 |
| `src/main/php/web/component/execute/system_page.php` (`calculator_input`, `calculator_button_save`, `calculator_page_settings`, new `calculator_assumption_form`, `calculator_assumption_save`), `src/main/resources/script/calculator_json.js` (`inputPanel`, `hidden`, `saveVars`, `newSaveVars`, the field functions, new `formOf`) | every field in the form of the inputs | the assumptions with the keyword in a form of their own with its save button | decision 1 |
| `src/test/php/unit_ui/phrase_data_ui_tests.php`, `docs/json_structure.md`, `docs/llm/pending.md` | — | the tests; the keyword; the task done, waiting for the run | the tests and the task lists |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids of every seed object after "calculator copy" of `calculator_keywords.json`, the `list.csv` files and the snapshots with an id | — | shifted by the word "save" if it is new there, the keyword and the two triples of the use case | `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php` |
| `portfolio_split_calculator_no_js.html`, `portfolio_split_calculator_js.html` | the rates in the form of the inputs | the rates in the form of the assumptions and the button "Save FX rates" | decision 1 |
| the case reports of the portfolio split page | 0 differences, apart from the weights of section 16 | "Only in the generated page: button: Save FX rates" | decision 2 |
| the snapshots of the other calculator pages | — | unchanged | no other group has the keyword |

### Unexpected changes

### Lessons learned by llm (2026-11-28)

## 14. the button "Copy as CSV"

Part of #247, step 7 of `docs/llm/pending.md` (portfolio split page compared with its sample): "the buttons
'Download', 'Import', 'Import FX rates', 'Copy as zukunft.com JSON' and 'Copy as CSV' have no function: each function
is a task of its own".

### Request

The next open task of `docs/llm/pending.md` that does not wait for a run (2026-11-28).

Checked before the first edit:
- the triple from the detail table "split walk" to `calculator copy` shows the two plain buttons "Copy as zukunft.com
  JSON" and "Copy as CSV" below the walk, without a function, on the page without javascript
  (`ui_list::calculator_buttons`) and on the javascript page (`calculator_json.js buttons`)
- the sample copies the walk to the clipboard and shows the text selected in a text box if copying is blocked; its
  csv has `;` between the cells and the numbers without format

Decisions of the developer (2026-11-28):
1. the button "Copy as CSV" first; "Copy as zukunft.com JSON" stays without a function
2. the csv is the table as the page shows it, with the numbers without format e.g. 8999999.9 and `;` between the
   cells; without javascript the button opens a collapsed box with the csv text to select

Planned before the first edit:
- `ui_list`: the new `calculation_detail_csv` (the head and the rows of `calculation_detail_table` as csv, the rows by
  the new `calculator_detail_rows`, which `calculation_detail_table` uses too), `calculator_csv_line` (one line, a
  cell with `;`, `"` or a line break quoted with doubled `"`) and `calculator_copy_box`; `calculator_buttons` takes
  the csv and shows the box instead of the plain button; a number is written by `html_base::number_value` (at most
  12 decimals, the noise limit of the calculator), a share as its stored ratio e.g. 0.35
- `html_base`: the new `text_area_read_only` with the new const `TEXTAREA`, which escapes its text once
- `styles::CALC_COPY` as the marker of the box, which `calculator_report::SKIPPED_CLASSES` leaves out of the pdf;
  the width by bootstrap `w-100`, so no new css rule
- `calculator_json.js`: the same box by `detailCsv` and `csvLine` from the numbers that the page shows after an input
  change; opening the box selects the text and copies it to the clipboard (`toggleCopy`), so a blocked copy leaves the
  selected text to copy by hand
- tests in `phrase_data_ui_tests.php`: the csv line of plain cells and of a cell with `;` and `"` (positive and
  negative), the box below the walk with its head line and a number without format (positive) and no box below a
  table without `calculator copy` e.g. the holdings (negative)
- not in this change: "Copy as zukunft.com JSON"; the summary of the box looks like a link and not like a button

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` (`calculation_detail_tables`, `calculation_detail_table`, `calculator_buttons`, new `calculator_detail_rows`, `calculation_detail_csv`, `calculator_csv_line`, `calculator_csv_number`, `calculator_copy_box`), `src/main/php/web/html/html_base.php` (new `TEXTAREA`, `text_area_read_only`), `src/main/php/web/html/styles.php` (new `CALC_COPY`), `src/main/php/web/component/execute/calculator_report.php` (`SKIPPED_CLASSES`) | a plain button "Copy as CSV" | a box with the csv of the table | decision 1 and 2 |
| `src/main/resources/script/calculator_json.js` (`detailTables`, `buttons`, new `detailCsv`, `csvLine`, `csvNumber`, `copyBox`, `toggleCopy`) | a plain button | the same box, copied to the clipboard on opening | decision 1 and 2 |
| `src/test/php/unit_ui/phrase_data_ui_tests.php`, `docs/llm/pending.md` | — | the tests; "Copy as CSV" done, waiting for the run | the tests and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_no_js.html`, `portfolio_split_calculator_js.html` | the button "Copy as CSV" | the box with the csv of the walk | decision 2 |
| the case reports of the portfolio split page | 0 differences | "Copy as CSV" as a difference, or none | the sample has a button and a hidden text box |
| the pdf report | — | unchanged | the box is skipped like the buttons |
| the ids | — | unchanged | no import file changes, so no re-pin |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/html/html_base.php` (`details`), `src/main/php/web/component/execute/ui_list.php` (`calculator_copy_box`), `src/main/resources/script/calculator_json.js` (`copyBox`), `src/test/php/utils/html_page_diff.php` (`page_items`), `src/test/php/unit_read/system_views_read_tests.php` | the toggle of the csv box as a plain summary | the summary with the button style, which the compare reads as a button | the run of 2026-11-28 reported in every case report of the portfolio split page "Missing in the generated page: button: Copy as CSV" and "Only in the generated page: heading: Copy as CSV", because the compare reads every summary as a heading; a summary with the button style is a button for the reader like the link of the report, which also closes the open point that the toggle looked like a link. The same reports list "Only in the generated page: field: Exchange rate (2)" to "(6)", the consequence of decision 2 of section 12: the sample has the other rates in a box without the class field, which the compare does not read |

### Lessons learned by llm (2026-11-28)

- A planned row "a difference, or none" for a case report needs a look at how the compare reads the new element
  (`html_page_diff::page_items`), before the run shows it (2026-11-28).

## 15. the portfolio currency and the box of the exchange rates

Part of #247, the task "range of FX rates" of `docs/llm/pending.md`, item 4: "now adjust the generated page so that it
matches the sample" (2026-11-28), after the developer has changed the exchange rates of
`portfolio_split_calculator_sample.html`.

### Request

Checked before the first edit:
- the sample starts the exchange rates with the field "Portfolio currency": a selector with CHF selected and the
  currencies of the portfolio as options, by their value in the portfolio, and the hint "per unit of currency, bank
  report [1]"; then the box `fx` with an input per rate labelled by its currency (EUR, USD, GBP, JPY, DKK, SEK), 16px
  below it the button "Import FX rates"; the sample has no field "Exchange rate" any more
- the generated page shows the six fields "Exchange rate" of section 12 and no portfolio currency
- a selector is defined by data like "walk order": `walk order` · `can be` · `phrase selector`, `has a` options, the
  page phrase `uses` the selected option; the options without a follower chain are sorted by their label
- `ui_list::calculator_option_value` falls back to the own value of an option, which is right for an option that is a
  field phrase e.g. residual mix is a replacement mix, but would give a `has a` option e.g. JPY the number of
  `[JPY cash, JPY, original]`; the walk order gets none only because its options have many numbers
- `ui_list::calculator_selector` shows its hint without the `{source:...}` placeholder, unlike the number field and
  the selector of `calculator_json.js`

Decisions of the developer (2026-11-28):
1. a new phrase "portfolio currency" (currency of portfolio) with its own selector field type, so that no other page
   with "currency" changes; a re-pin follows
2. the options in alphabetic order for now; the order by the value of each currency in the portfolio is a task of its
   own (`docs/llm/pending_prio_2.md`)
3. one change for the selector and the box

Planned before the first edit:
- `portfolio_split_calculator.json`, after the triple "portfolio split assumptions label": the triple "portfolio
  currency", its field type, the 7 options `portfolio currency` · `has a` · CHF ... USD, `example portfolio split` ·
  `uses` · CHF, the item "portfolio split assumption portfolio currency" with the hint "per unit of currency, bank
  report {source:bank reporting bank leu client xy}" and the follower triple that puts the exchange rate item behind
  it; the hint "CHF per unit of currency, bank report" of the exchange rate item goes, because its text is now the
  hint of the portfolio currency
- `ui_list`: the values of section 12 are one box `styles::CALC_RATE_BOX` (`fx`) with a label and a number input per
  value instead of a field each (new `calculator_unit_box`, `calculator_unit_box_label`: the to of a unit triple e.g.
  EUR of CHF per EUR, else the unit), the limits of a number input by the new `calculator_number_input` for both,
  and the unit parameter of `calculator_number` goes; `calculator_option_value` takes the own value of an option
  only for the options that are field phrases (new `calculator::options_are_kinds`); the hint of a selector by the
  new `calculator_field_hint`, which the number field uses too
- `calculator_json.js`: the same by `unitBox`, `unitBoxLabel`, `limitAttrs`, `optionsAreKinds` and the parameter of
  `optionEntry`, and `numberField` without its unit entry
- `style_html.css`: the rule `.use-case .fx` of the sample, because no rule shows labels and inputs in two columns
- tests in `phrase_data_ui_tests.php`: the box with a rate labelled by its currency (positive) and one field for
  values that differ by another phrase (negative); the selector with CHF selected (positive) and an option without
  the number of its cash e.g. JPY (negative)
- not in this change: the order of the options by their value; the function of the selector; the step of a number
  input without a step (`html_base::input_number` writes none, so the browser refuses e.g. 0.13 for a field that
  shows 0.1304)

#### Follow-up request of 2026-11-28

"add the pinned view description to this re-pin": the task "the description of a pinned view" of
`docs/llm/pending.md`, which waits for the next re-pin. Checked before the edit: a text value is a `text` column in
postgres and mysql, so the 450 chars fit; the yaml import makes the key "description" a word with a text value like
"tooltip", only `tooltip-comment` is a description of the phrase before it. The start page still shows only the url,
the view name, the name and the tooltip of a pinned view (`html_base::start_page`); showing the description is a task
of its own.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | no portfolio currency; the hint of the exchange rate item | the portfolio currency with its selector, options, item and hint | decision 1 and 2 |
| `src/main/php/web/component/execute/ui_list.php`, `src/main/php/web/component/execute/calculator.php`, `src/main/php/web/html/styles.php`, `src/main/resources/script/calculator_json.js`, `src/main/resources/style/style_html.css` | six fields "Exchange rate"; the own value of every option; a selector hint without placeholder | the box of the rates; the own value only of an option that is a field phrase; the placeholder in the selector hint | the sample |
| `src/test/php/unit_ui/phrase_data_ui_tests.php`, `docs/json_structure.md`, `docs/llm/pending.md`, `docs/llm/pending_prio_2.md`; for the follow-up `src/main/resources/config.yaml` (the key `description` of the pinned view "problems") and `src/main/php/shared/const/words.php` (`DESCRIPTION`) | — | the tests; the rules; item 4 done, waiting for the run; the order by value; the description of the pinned view | the tests and the task lists; the follow-up request |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids of every word after the config import, the `list.csv` files of the words, triples and values, and the snapshots with such an id | — | shifted by one word: the config import makes the key "description" a word before `csv_keywords.json` declares it; the config has one text value more | the follow-up; the same re-pin |
| the ids of every seed object after "portfolio split assumptions label" of `portfolio_split_calculator.json`, the `list.csv` files and the snapshots with an id | — | shifted by the new triples and the removed hint | `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php` |
| `portfolio_split_calculator_no_js.html`, `portfolio_split_calculator_js.html` | six fields "Exchange rate" | the field "Portfolio currency" and the box of the rates | the sample |
| the case reports of the portfolio split page | five "Exchange rate" fields only in the generated page | 0 differences | the compare reads the selected option and the hint, not the order of the options and not the box |
| the snapshots of the PV pages with the selectors yield factor and replacement mix | — | unchanged | their options keep their numbers: by the value of field and option, or as kinds by their own value |

### Unexpected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/component/execute/calculator_report.php` (new `add_rate_box`, `add_node`), `src/test/php/unit_ui/phrase_data_ui_tests.php` (the report and the definition report tests) | — | a line per rate of the box e.g. "EUR 0.98 CHF per EUR" in the definition pdf of the calculator editor; the page report without it | named in neither table; the run of 2026-11-28 reported "... each rate of the box of the exchange rates" as failed, because the test read the report of the page, which shows the results without the assumption fields (`calculator_report::pdf`); only the definition pdf renders them (`calculator_definition_report::pdf` by `system_page::calculator_input`), so the positive test reads that one and the page report keeps the negative |

### Lessons learned by llm (2026-11-28)

- Before a test of a pdf part, follow which html the pdf renders: the page report and the definition report share the
  html reader (`calculator_report::add_html`), but not the parts of the page that they hand to it.

## 16. the weights of the children after a child is added

Part of #247, the task "add child" of `docs/llm/pending.md` (2026-11-28).

### Request

"if a child is added the weight parent should stay as it ist and but the weight of the children should be reduce to
the increase number of children using a 'high round' (config.yaml value), which means that it should be rounded to 0
decimal. So if there has been two children with each 35% the parent has 30%. If a thrid child is added the parent
stays at 30% and each child gets 23.3333 the rounding rules says 0 so the number for each child gets 23%. 3 x 23 is 69
and the rest goes to the parent which gets 31%."

Checked before the first edit:
- only the javascript page adds a child (`calculator_json.js` `addInstance`); the new child gets the weight of the
  first child, at most what the children leave of 100 % (`newInstanceEntry`), like `addChild()` of the sample, so a
  third child gets 30 % and the parent 0 %
- the weight of the parent is the read only rest of the children, so it follows the children without a change
- a changed number of a child of the database is saved like an input of the user, because its shown number is the
  stored one (`saveVars`)
- config.yaml has no rounding key; the config import makes a key of two words a triple of them e.g. "percent decimal",
  so "high round" is a new triple of "high" and a new word "round"

Decisions of the developer (2026-11-28):
1. every child gets the same weight: the sum of the weights of the children divided by their new count, also if the
   weights differed before
2. rounded down to the decimals of `number format > high round`, so that the parent never gets less than it had,
   e.g. 70 % for four children are 17 % each and 32 % for the parent
3. the developer changes `addChild()` of `portfolio_split_calculator_sample.html`; until then the case reports
   `_add_child.md` and `_remove_child.md` show the weights as a difference

Planned before the first edit:
- `config.yaml` `number format > high round` with 0, `triples::HIGH_ROUND`, `shared_config::DEFAULT_HIGH_ROUND`,
  `config::high_round()` of the frontend like `digits()`, and the decimals in `ui_list::calculator_number_format` for
  the script
- `calculator_json.js`: a new share instance sets the same share for every instance (new `splitShare`), only for a
  share; a number that is no share keeps the number of the first instance
- tests: the config value with and without a pod value and in the number format of the script
  (`use_case_ui_tests`), the weights after "Add child" in the browser (`system_views_read_tests`), and the comment of
  the case `add_child` (`src/test/js/portfolio_split_calculator_cases.js`)
- not in this change: the weights after a remove of a child, which the request does not name

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/config.yaml`, `src/main/php/shared/const/triples.php`, `src/main/php/shared/helper/Config.php`, `src/main/php/web/helper/config.php`, `src/main/php/web/component/execute/ui_list.php` (`calculator_number_format`) | — | the key "high round" with 0 and its reading for the script | decision 2 |
| `src/main/resources/script/calculator_json.js` (`newInstanceEntry`, new `splitShare`) | a new child gets the weight of the first child, at most the rest | every child gets the sum of the children divided by their new count, rounded down | decision 1 and 2 |
| `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/create/test_values.php`, `src/test/php/unit_read/system_views_read_tests.php`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/unit_write/a_selected_test.php` (the javascript page and the cases of the portfolio split page switched on), `docs/llm/pending.md` | — | the tests; the task done, waiting for the run | the tests and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids of every word and triple after the config import, the `list.csv` files and the snapshots with such an id | — | shifted by the word "round" and the triple "high round"; the config has one number more | `test/reset_db.php` and `test/test_re_pin.php` before `test/test_part.php` |
| `portfolio_split_calculator_diff_add_child.md`, `portfolio_split_calculator_diff_remove_child.md` | 0 differences | the weights of the children as a difference | decision 3: the sample still gives the third child 30 % |
| the other case reports and the snapshots of the portfolio split page | — | unchanged | the page adds no child at the load |

### Unexpected changes

### Lessons learned by llm (2026-11-28)

## 17. the findings of the review of sections 13 and 16

Part of #247 (2026-11-29).

### Request

"fix the findings of the review" of the uncommitted changes of sections 13 and 16:
1. each of the two save forms reloads the page, so a change of the other form that is not saved is lost
2. a remove of the added child keeps the split weights of the other children
3. no test of the form of the assumption fields of the javascript page
4. the negative test "... but the inputs stay in the form of the inputs" matches any field of the main form
5. `formOf` in the loop of `removedHint` and the form of the assumptions found twice by `calculator_assumption_save`
6. the two runs switched on in `a_selected_test.php`, which is a choice of the developer and stays as it is

Planned before the first edit:
- 1 and 2 are behaviour, which the review asks only to name, so both are open points in `docs/llm/pending.md`
- 3: the hidden label var of a rate in the form of the assumptions and of the first child in the main form, after
  "Add child" in the browser (`system_views_read_tests::assert_calculator_save_vars`)
- 4: the hidden label var of the first child in the main form instead of any `form="calculator"`
- 5: `formOf` once before the loop; `calculator_assumption_save` takes the form of the assumptions as a parameter

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`removedHint`) | `formOf(item)` per link | once per item | finding 5 |
| `src/main/php/web/component/execute/system_page.php` (`calculator_assumption_save`, `calculator_input`, `calculator_page_settings`) | the form of the assumptions found again | passed in | finding 5 |
| `src/test/php/unit_read/system_views_read_tests.php`, `src/test/php/unit_ui/phrase_data_ui_tests.php` | — | the forms by the hidden label vars | finding 3 and 4 |
| `docs/llm/pending.md` | — | finding 1 and 2 as open points | finding 1 and 2 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the snapshots and the case reports | — | unchanged | the html of the pages is the same |

### Unexpected changes

## 18. the description of a pinned view on the start page

Part of #247, the task "the description of a pinned view" of `docs/llm/pending.md` (2026-11-29).

### Request

"start with the next issue in pending.md": the key `description` of the pinned view "problems" is in `config.yaml`,
but the start page uses only the url, the view name, the name and the tooltip of a pinned view.

Checked before the first edit:
- `html_base::start_page` writes the links between the `PINNED_VIEWS_BEGIN` / `_END` comments of `index.html`, which
  `system_views_read_tests::run_pinned_views` compares and with `AUTO_UPDATE_TEST_FILES` writes
- `test_base::pinned_views` reads the pinned views from `config.yaml`, so a pin has its `description` already
- only "problems" has a description

Decision of the developer (2026-11-29): below the row of the links, a paragraph per pinned view with a description,
its name in front, e.g. "Global problems: this is a priority list ..."; a pinned view without a description has none.

Planned before the first edit:
- `html_base::start_page`: the paragraphs in a div of the new class `pinned-descriptions` behind the links, only if a
  pinned view has a description; the style in `style_html.css` as wide as the links
- tests in `base_ui_tests`: the description of the first pinned view, and negative: no description block for a pinned
  view without one
- `docs/llm/frontend.md` names the description; `docs/llm/pending.md` the task done, waiting for the run

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/html/html_base.php` (`start_page`, `CLASS_PINNED_DESCRIPTIONS`) | only the links | the links and the descriptions | the decision |
| `src/main/resources/style/style_html.css` | — | the style of the descriptions | the decision |
| `src/test/php/unit_ui/base_ui_tests.php` | — | the tests | the tests |
| `docs/llm/frontend.md`, `docs/llm/pending.md` | — | the description of a pinned view; the task done, waiting for the run | the docs and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` (written by `system_views_read_tests::run_pinned_views` with `AUTO_UPDATE_TEST_FILES`) | the links | the links and the description of "Global problems" | the start page is a test file of the run |
| the ids, the other snapshots | — | unchanged | no seed object is added |

### Unexpected changes

## 19. a save that loses the unsaved changes of the other save form

Part of #247, task 1 of "portfolio split page compared with its sample" of `docs/llm/pending.md` (2026-11-29).

### Request

"start with the next issue in pending.md within 'portfolio split page compared with its sample' and remove the task
already done. Target is to solve all task of 'portfolio split page compared with its sample' next": the done tasks
are removed from the section, and the open ones are numbered 1 to 5; task 1: each of the two saves ("Save" and
"Save FX rates") reloads the page, so a change of the other form that is not saved is lost.

Checked before the first edit:
- `frontend::action_calculator_save` writes a field whose number differs from its shown number (`8n`, as float), a
  new number (`pl` with a number), an added instance (`pt`) and a removed instance (`t`); each field sends its label
  as `k` in its form
- the script has one submit listener on the host, `saveCase`, which sends a new case only for the form of the inputs
- the browser cases (`use_case_cases.js`) press buttons first, then type the numbers; no case presses a save yet
- the sample's `removeChild()` keeps the weights of the other children, like the generated page, so the open point
  "a remove of the added child keeps the split weights" is no difference to the sample and is removed

Decision of the developer (2026-11-29): the javascript page asks before a save whose other form has changes, with
their labels, e.g. "... Target weight third child"; cancel keeps the page; the page without javascript is unchanged.

Planned before the first edit:
- `calculator_json.js`: new `unsavedLabels(form)` with the rule of the save, new submit listener `confirmUnsaved`
  before `saveCase`, which stops the save and the save of a case on cancel; the text `calculator_unsaved_lost` in
  `msg_id`, `system_page::CALC_PAGE_TEXT_IDS`, `en.yaml` and `de.yaml`
- tests in the headless browser: `use_case_cases.js` answers a dialog with cancel and keeps a sent save on the page,
  both in the case result (`dialogs`, `sent`); two new cases of the generated page only, without a case report:
  `save_fx_after_add` ("Add child", then "Save FX rates": a dialog with the weights of the children, nothing sent)
  and, negative, `save_fx_unchanged` ("Save FX rates" only: no dialog, the form of the assumptions sent)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (new `unsavedLabels`, `confirmUnsaved`, `TXT`), `src/main/php/shared/enum/messages.php`, `src/main/php/web/component/execute/system_page.php` (`CALC_PAGE_TEXT_IDS`), `src/main/resources/translations/en.yaml`, `de.yaml` | a save loses the changes of the other form silently | the user confirms the loss or keeps the page | the decision |
| `src/test/js/use_case_cases.js`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php`, `src/test/php/unit_read/system_views_read_tests.php` | — | the dialogs and the sent forms of a case; the two cases and their tests | the tests |
| `docs/llm/pending.md` | the done tasks and the open ones | the open tasks numbered, task 1 done, waiting for the run | the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots with the settings of the page e.g. `portfolio_split_calculator_js.html`, `pv_lifetime_balance_js.html`, `npp_ch_vote_js.html`, `calculator_editor.html` | — | the text `calculator_unsaved_lost` in the texts of the settings | the settings embed every text of `CALC_PAGE_TEXT_IDS` |
| the case reports | — | unchanged | no case of a report presses a save |

### Unexpected changes

## 20. the save excludes the number of the database that a remove has taken from a field

Part of #247, task 2 of "portfolio split page compared with its sample" of `docs/llm/pending.md`, its first point
(2026-11-29).

### Request

"start with the next issue in pending.md within 'portfolio split page compared with its sample' and remove the task
already done from pending.md": task 1 (section 19) is done and waits for the run, so it moves to the note of the
runs; the next issue is the first point of task 2: "a number of the database that a remove has taken from a field
(`calculator_moved_not_saved`): the save does not exclude the value yet".

Checked before the first edit:
- `removeInstance` moves the number of each field behind into the field in front (`moveNumber`); without a number
  behind, the number of the database of the field in front is taken from the page (`removeEntry`), and the field
  shows the hint `calculator_moved_not_saved`, but the save sends nothing for it, so the database keeps the number
- the frontend excludes an object through the logged `db_object::del`, which `sandbox_multi::del` reloads by its id
  and then deletes, or excludes for the user if someone else uses it; the save deletes the `is a` triple of a removed
  instance the same way (`calculator_removed_links`)
- a url var is only complete with its `*_HUMAN` twin and the `HUMAN_TO_STD` row (`docs/llm/coding.md`)

Planned before the first edit (no open question: the task names the target, and the exclude is the logged `del()`):
- the page sends the group id of the taken number as `gx<key>` (new `url_var::GROUP_EXCLUDE`, twin
  `group_exclude`) with the label of the field; the hint says that the save deletes it
- if a later remove moves a number into that field again, the field gets the number of the database back with the
  new number, so the save updates it and neither deletes it nor adds a second value of the same group
- `frontend::action_calculator_save` excludes these values after the changed numbers by `value_ui::del` with the
  confirmation `calculator_excluded_saved`; the parser `calculator_excluded_values` reports an empty group id
- `unsavedLabels` (section 19) counts the var as a change
- tests: the parser with a positive and a negative test and the confirmation (`use_case_ui_tests`); in the browser
  (`system_views_read_tests`) the seed without the numbers of the second child and the new case
  `remove_first_child`, which sends the group id of the first child, and negative, `remove_saved_child` of the full
  seed, which sends none
- `docs/json_structure.md` (the repeat row, also its stale "a share at most what the others leave of 100 %" of
  section 16)
- not in this change: the other three points of task 2, e.g. the numbers of a removed instance

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`moveNumber`, `removeInstance`, `numberField`, `addedHint`, `unsavedLabels`, `movedInstances` as `takenEntries`) | the taken number stays in the database without a var | the group id and the label of the taken number in the form; a moved number back into the field updates the number of the database | the task |
| `src/main/php/shared/url_var.php`, `src/main/php/web/frontend.php` (`action_calculator_save`, new `calculator_excluded_values`, `calculator_excluded_text`), `src/main/php/shared/enum/messages.php`, `src/main/resources/translations/en.yaml`, `de.yaml` | — | the logged exclude of the taken number with its confirmation; the hint text until the save | the task |
| `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/unit_read/system_views_read_tests.php`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php` | — | the tests | the tests |
| `docs/json_structure.md`, `docs/llm/pending.md` | the number stays until the save can exclude it; task 1 open | the save excludes it; task 1 in the note of the runs, the first point of task 2 done | the docs and the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots e.g. `portfolio_split_calculator_js.html` | the old text of `calculator_moved_not_saved` | the new text | the settings embed the texts |
| `docs/code_*` lists of the developer run e.g. of the url vars or of the messages | — | the new url var and the new message | generated by the run |
| the case reports, the ids | — | unchanged | no case of a report takes a number of the database, no seed object |

### Unexpected changes

## 21. the form id of a calculator save is read as an attribute

Part of #247, the failures of the developer run of `test/test.php` in the dialog test of section 19 (2026-11-29).

### Request

"see /docs/llm/coding.md and try to fix '…' and add the findings to docs/llm/log", with the failures of
`system_views_read_tests::assert_unsaved_confirm`:
- `a save of the rates after "Add child" asks first`: 0 dialogs instead of 1, so the two label checks fail too
- `... and sends nothing after the cancel`: the diff `0//-[]//`, so one form is sent, whose id is an empty object
- `... and sends the form of the rates`: `calculator_assumptions is not Array`, so the id is again an object
- the `Array to string conversion` warnings come from the diff message of these array compares
  (`library::array_explain_missing`), not from the page
- the snapshot diff of `view Calculator` is the new text of `calculator_moved_not_saved` of section 20, which the
  run with `AUTO_UPDATE_TEST_FILES` takes; no fix

### Findings

- each save form of the calculator has the hidden input `id` (`url_var::ID`, `system_page::calculator_button_save`);
  a form gives a named control as its property, so `form.id` is that input element, not the id of the form
- `confirmUnsaved` compares `event.target.id` with the form ids, so it never finds the other form and never asks;
  the page sends the save, which loses the added child (the failure of the test is a real failure of the page)
- `saveCase` has the same compare, so a new case name has never been created by the `updatePut` api: the page
  has sent the normal save of the inputs instead; no test covers the case field of a page with a base phrase
- `use_case_cases.js` records `event.target.id`, which `JSON.stringify` writes as `{}`, the `[]` of the diff
- the other `target.id` reads of the scripts are of inputs e.g. `searchBox`, which have no named control

Planned before the first edit (no open question: the cause is clear and the fix is one read per place):
- read the id by `getAttribute('id')` in `confirmUnsaved`, `saveCase` and the submit recorder of
  `use_case_cases.js`, each with a comment why
- no new test: the failing tests of section 19 cover the dialog and the sent form; the case field stays without a
  browser test, which the report names for the developer

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`confirmUnsaved`, `saveCase`) | `event.target.id` | `event.target.getAttribute('id')` | the save asks before it loses the changes of the other form; a new case name is created by the api |
| `src/test/js/use_case_cases.js` | `event.target.id` | `event.target.getAttribute("id")` | the test records the id of the sent form |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots | — | unchanged | the snapshots have the settings, not the script |
| the served copy `/var/www/html` | the old `calculator_json.js` | the new one | the page loads the script of the served copy |

### Unexpected changes

## 22. the findings of the review of sections 18 to 21

Part of #247 (2026-11-29).

### Request

"fix the findings of the review" of the uncommitted changes of sections 18 to 21:
1. `files::AUTO_UPDATE_TEST_FILES` is `true` after the run of the developer
2. `src/test/resources/import/wikipedia/cache/live_Geneva.json` has only a new `tid` of the cache refresh
3. the fix of section 21 and the exclude of section 20 wait for a run
4. the negative test of a pinned view without a description passes also without such a pinned view
5. `unsavedLabels` takes each var that starts with `t` as a removed instance, because the prefix of `TRIPLE_VAR` is
   one letter
6. the empty group id of `calculator_excluded_values` has no test
7. the open tasks of `docs/llm/pending.md` start with 2

Planned before the first edit:
- 1: back to `false`, as the pre-commit checklist asks; the developer switches it on only for the snapshot runs
- 2: an existing test resource, so not edited; the developer leaves it out of the commit
- 3: the runs of the developer, no code change
- 4: assert first that config.yaml has a pinned view without a description
- 5: `unsavedLabels` starts from the label var `k<key>` of each field and looks up the other save vars of the key by
  their full name, so no prefix of another var can count as a change
- 6: stays without a test, because the error path writes to the system log (section 20)
- 7: the open tasks numbered from 1; the numbers in the log sections before stay as written then

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/const/files.php` | `AUTO_UPDATE_TEST_FILES = true` | `false` | finding 1, already done by the developer in the commit `fc1626511` |
| `src/test/php/unit_ui/base_ui_tests.php` | — | the check that a pinned view without a description exists | finding 4 |
| `src/main/resources/script/calculator_json.js` (`unsavedLabels`) | per var by its prefix | per label var by the full names of the key | finding 5 |
| `docs/llm/pending.md` | the tasks 2 to 5 | 1 to 4 | finding 7 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots | — | unchanged | the snapshots have the settings, not the script |
| the served copy `/var/www/html` | the old `calculator_json.js` | the new one | the page loads the script of the served copy |

### Unexpected changes

## 23. a new case keeps an added child

Part of #247, task 1 of "portfolio split page compared with its sample" of `docs/llm/pending.md`, its first point
"a new case leaves out an added child" (2026-11-29).

### Request

"see /docs/llm/coding.md and start with the next issue in pending.md of 'portfolio split page compared with its
sample'"

Checked before the first edit:
- a case name creates the case by the updatePut api (`calculator_json.js` `saveCase`, `caseMessage`): the word of
  the name, the triple of the case from the base phrase, the triples of the page phrase with the case triple instead
  and the values of the page with the case triple instead of the page phrase
- `caseMessage` leaves out every entry with `added`, so the numbers of an added child and also a number that a
  remove has moved into a field without a number of the database; and the `is a` triple of the added child is no
  triple of the page phrase, so the case has neither
- the normal save adds the `is a` triple of an added instance by its from, verb and to without a name
  (`frontend::calculator_new_links`); the triple is not of the case, so the added child is an instance on every page
  of `child portfolio`, the same as after the normal save of the page
- the test page `example portfolio split` is `kind of` `portfolio split`, so it has the field "Case name"
- no test covers the case message (`docs/llm/pending_prio_2.md`, "case name of a calculator page"), and a case of
  `use_case_cases.js` presses its buttons before it types, so a save after the case name needs a step of its own

Planned before the first edit (no open question: the target follows the normal save, which adds the triple without a
name):
- `caseMessage` sends the values of the added entries too and the `is a` triple of each added instance by its from,
  verb and to
- `use_case_cases.js`: the new key `submit` with the buttons that the case presses after it has typed, and a stub of
  `fetch` that records the body of a post and never answers, so that no case writes to the database and the page
  stays
- the cases `save_case_after_add` ("Add child", the case name, "Save") and, negative, `save_case` (the case name and
  "Save"), with the test `system_views_read_tests::assert_case_message`: the triple of the third child and its
  weight of 23 for the case, and without the add no third child
- found, not in this change: a removed child of the database stays an instance of the new case, because its `is a`
  triple is not of the case; a new point of task 1 in `docs/llm/pending.md`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`caseMessage`) | without the added entries and their triple | with them | the task |
| `src/test/js/use_case_cases.js`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php`, `src/test/php/unit_read/system_views_read_tests.php` | — | the step after the typing, the recorded post and the test of the case message | the test |
| `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | the point open; no page test of the case message | the point done, the new point of a removed child; the page test with a recorded api | the task list |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots, the case reports | — | unchanged | the snapshots have the settings, not the script, and no report case has a case name |
| the served copy `/var/www/html` | the old `calculator_json.js` | the new one | the page loads the script of the served copy |

### Unexpected changes

## 24. the instances of a repeated input by the numbers of the page

Part of #247, task 1 of "portfolio split page compared with its sample" of `docs/llm/pending.md`, all three points
(2026-11-29).

### Request

"see /docs/llm/coding.md and start with the next issue in pending.md of 'portfolio split page compared with its
sample' and remove the tasks already done"; the next point is "a removed child of the database stays an instance of a
new case, because its `is a` triple is not of the case".

Decisions of the developer (2026-11-29), asked before the first edit:
- "Children per case": a case has its own children, and the base page keeps its children
- "By its values": a child is on a page if the page has its number of the value phrase of the repeat, e.g. a target
  share with `test case portfolio split` and `second child portfolio`; the global `is a` triple only says that the
  phrase can be a child portfolio and stays; a remove is the logged exclude of the numbers of the child of this page,
  an add adds its numbers; no new triple

Checked before the first edit:
- the backend formulas of the children, e.g. `"child","count" = count( "child portfolio" )`, take only the numbers
  with the page phrase, so they follow the numbers of a case already
- the instances are read by `kinds` in `calculator_json.js` and in `calculator.php`; the server reader gets no values,
  but each caller has the `data_object` with `val_lst`
- the repeat of `calculator_editor_sample.json` (`occupant`) has no value phrase of its own, and its numbers do not
  name `occupant`, e.g. `sample house`, `first occupant`, `litre per day`; so a number of the instance with the page
  phrase is enough, and the value phrase is needed only if the repeat has one (`repeatValuePhrase`)
- the add button adds only the declared instances of the repeat triple, e.g. only `third child portfolio`, so a
  removed `second child portfolio` could not be added again (point 3)
- with the instances by their numbers each instance has a number, so a remove never moves "no number" into a field:
  the taken number of section 20 (`takenEntries`, the `gx` var per field, `calculator_moved_not_saved`,
  `calculator_excluded_saved`) cannot happen any more, and its test needs a child of the database without a number,
  which is no instance now

Planned before the first edit:
- `kinds` of a repeated phrase in `calculator_json.js` and `calculator.php` (with the new optional value list of the
  constructor, passed by `system_page` and `calculator_report`): only the instances with a number of the page phrase,
  of the instance and of the value phrase of the repeat, if it has one; in the browser also the instances that the add
  button has added
- the add button adds the next instance of the `is a` instances that are none of the page, then of the declared
  ones; a new `is a` triple only for a phrase that has none yet (`pt` only for it); a removed instance of the
  database added again gets its numbers of the database back with the new number, so the save updates them
- the remove keeps the `is a` triple and sends the group ids of the numbers of the removed instance of the page as
  `gx<instance>` (a comma list); the save excludes them with the logged `del()` and confirms "Second child removed"
  (`calculator_removed_saved`); the delete of the `is a` triple (`calculator_removed_links`) is deleted
- deleted as no longer reachable: the taken number of section 20 (`takenEntries`, `takesStored`,
  `removeKindLink`, `calculator_moved_not_saved`, `calculator_excluded_saved`, `calculator_excluded_text`, the case
  `remove_first_child` with `assert_taken_number`)
- tests: the remove of the second child sends the group id of its target share; added and removed again sends
  nothing; removed and added again sends neither an exclude nor a new number (point 3); the page without the target
  share of the second child has no field of it, in the browser and on the server; a new case after the remove of the
  second child has no number of it (point 1); the exclude parser with a list and its negative tests
- `docs/json_structure.md` (repeat row), `docs/llm/pending.md` (task 1 done), `docs/llm/pending_prio_2.md` (case)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`kinds`, `nextInstances`, `addInstance`, `removeInstance`, `moveNumber`, `removedHint`, `numberField`, `addedHint`, `isUnsaved`) | the instances by the `is a` triples, the remove deletes the triple | by the numbers of the page, the remove excludes the numbers | the task |
| `src/main/php/web/component/execute/calculator.php`, `system_page.php`, `calculator_report.php` | `kinds` by the triples | by the numbers of the page for a repeated phrase | the page without javascript and the report |
| `src/main/php/web/frontend.php`, `src/main/php/shared/url_var.php`, `src/main/php/shared/enum/messages.php`, `src/main/resources/translations/en.yaml`, `de.yaml` | the delete of the `is a` triple, the taken number | the exclude of the numbers of a removed instance | the task |
| `src/test/php/unit_ui/use_case_ui_tests.php`, `src/test/php/unit_ui/phrase_data_ui_tests.php`, `src/test/php/unit_read/system_views_read_tests.php`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php` | the tests of the triple delete and of the taken number | the tests of the instances by the numbers | the tests |
| `docs/json_structure.md`, `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | — | the target | the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the javascript snapshots e.g. `portfolio_split_calculator_js.html` | the texts `calculator_moved_not_saved` | without it | the settings embed the texts of the page |
| `docs/code_*` lists of the developer run | the deleted functions and messages | without them | generated by the run |
| the case reports, the ids | — | unchanged | every child of the seed has its target share; no seed object |
| the served copy `/var/www/html` | the old script and php | the new ones | the served copy runs them |

### Unexpected changes

## 25. the weight of an added child in the message of a new case is its stored share

Part of #247, the failures of the developer run of `test/test.php` in the case test of section 23 (2026-11-29).

### Request

"see /docs/llm/coding.md and try to fix '…' and add the findings to docs/llm/log", with the lines of
`system_views_read_tests::assert_case_message`:
- `... and its weight for the case`: `number 0.23 != 23`, actual `0.23`, expected `23`
- `timeout: a new case name without "Add child" posts a message section not_specified: 1.6222 sec`

### Findings

- the page keeps a share as its stored ratio (the `number` of the entry, 0.23) and shows it in percent (23,
  `calculator_json.js` `fieldShown`); `caseMessage` sends the stored number, which the `updatePut` api stores as it
  is, so 0.23 is right: a message with 23 would give the case a share of 2300 %
- the test compares with `SPLIT_CHILD_WEIGHT` (23), the shown number of the field, which the other tests of the add
  read from the page; the expectation is the error, not the page
- the timeout is the time of the browser case: `pv_case` opens the page, presses the buttons and types the case name
  in the headless browser, and the time since the assert before is charged to the next assert, which has the
  default limit of 0.03 s, like the read of the json of the import tests in the first section of this log; the
  1.6 s of the case is the time between the timestamps of the two lines
- the other asserts after a browser case of this test have the same default limit; the run has reported only this
  one, so only this one gets a limit

Planned before the first edit (no open question: the stored number is what the api writes):
- the new const `SPLIT_CHILD_SHARE = '0.23'`, the stored ratio of `SPLIT_CHILD_WEIGHT`, as the expected weight of
  the message
- `$t::TIMEOUT_LIMIT_LONG` for the first assert after the case without "Add child"

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit_read/system_views_read_tests.php` (consts, `assert_case_message`) | the expected weight `[SPLIT_CHILD_WEIGHT]`, the default limit | `[SPLIT_CHILD_SHARE]`, `TIMEOUT_LIMIT_LONG` | the message has the stored share; the browser case is no normal function |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | only the expectations of the test change |

### Unexpected changes

## 26. the field test of a repeated input has a number of its instance

Part of #247, the failure of the developer run of `test/test.php` in the field types test of the calculator
(2026-11-29).

### Request

"see /docs/llm/coding.md and try to fix '…' if needed and add the findings to docs/llm/log", with the lines of
`use_case_ui_tests` (the calculator input test):
- `a repeated field has a field per instance with the name of the instance`: the page has the button "Add canton",
  but no field `n<id of Bern>`
- `timeout: a warning is shown while the result of the page phrase is above zero`: 0.0611 s

### Findings

- the result of section 24: an instance of a repeated phrase is a phrase that `is a` the repeated phrase and has a
  number with the page phrase (`calculator::is_instance`); the field test has the triple `Bern canton instance`, but
  its values (`test_values::calculator_values`) have no number of `Zurich city` and Bern, so Bern is no canton of the
  page and the page shows only the add button; the page is right, the fixture is from before section 24
- the canton has no value phrase (`has a` of the repeated phrase), so the number needs only the page phrase and Bern
  (wrong, see "Unexpected changes" below)
- the other tests of the instances build the `calculator` without the values, which keeps all is a phrases, so only
  this test reads the instances of a page
- the timeout is the render of the warning page right after the error, 0.06 s against the default 0.03 s; the
  warning page has no repeated input, so section 24 does not slow it down; no change, because the other renders of
  this test stay below the limit; if it comes back it gets `TIMEOUT_LIMIT_PAGE` like a page render

Planned before the first edit (no open question: the test follows the model of section 24):
- `test_values::value_list_calculator_instance_ui`: the values of the input test and a number of the page and Bern
- the test renders the fields with these values and finds the field of Bern; negative: the fields without the
  number of Bern (`$fld_html`) have no field of Bern, only the add button

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/create/test_values.php` | — | `value_list_calculator_instance_ui` | a page with a number of its instance |
| `src/test/php/unit_ui/use_case_ui_tests.php` (calculator input test) | the field of Bern in `$fld_html` | in the page with the number of Bern; negative: none in `$fld_html` | the instances by the numbers of the page |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `docs/code_*` lists of the developer run | — | the new fixture function | generated by the run |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/create/test_values.php` (`value_list_calculator_instance_ui`) | the number of the page and Bern | of the page, Bern and 2020 | the next run failed the same way: the finding above that the canton has no value phrase is wrong, the fixture has `canton side result` (`canton has 2020`, `test_triples::calculator_zh`), and the first `has a` of the repeated phrase is its value phrase (`calculator::is_instance`, `calculator_repeat_value`, `calculator_json.js` `repeatValuePhrase`), so an instance needs a number of the page, the instance and 2020 |

### Lessons learned by llm (2026-11-29)

- Before a fixture states that a phrase has no `has a`, read all triples of the request cache of the test
  (`test_phrases::calculator_input_ui` adds `calculator_zh`), not only the triples of the extra fixture.

## 27. the findings of the review of sections 22 to 26

Part of #247 (2026-11-29).

### Request

"fix the findings of the review" of the uncommitted changes:
1. the error branch of `frontend::calculator_excluded_values` has no test: the negative test of a malformed remove
   var was deleted with `calculator_removed_links`, and nothing tests a list of group ids with an empty id
2. `src/test/resources/import/wikipedia/cache/live_Health.json` differs only by the `tid` of the live read of the
   run, which is not part of the change
3. `kinds` of `calculator_json.js` scans the numbers once per instance on every call: no change, because a page has
   only a few instances

### Findings

- an empty id in the list is a form that the page does not send, so the parser logs it as an internal error
  (`log_err_msg_ui`); the test sets `log_test_only` of its message like `expression_tests`, so that the expected error
  is neither written to the system log nor counted as an error of the run
- the cache file is restored to its committed version, because its only change is the id of the read

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit_ui/use_case_ui_tests.php` (calculator save test) | — | a list with an empty group id excludes nothing of the instance and is reported with the text of the log; negative: the list without the empty id excludes both numbers (the test above) | finding 1 |
| `src/test/resources/import/wikipedia/cache/live_Health.json` | the new `tid` | the committed one | finding 2 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/import/wikipedia/cache/live_Health.json` | — | a new `tid` again | the next run with a live read may write it again |

### Unexpected changes

## 28. the context of a walk formula in the backend

Part of #247, task 1 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (step 9, part 1)
(2026-11-29).

### Request

"see /docs/llm/coding.md and start with the next issue in pending.md of 'portfolio split page compared with its
sample' and remove the tasks already done": "check with a calculation job that the context of a walk formula is the
phrases of the row, e.g. `LISN` and `first child portfolio`, and not the context of the calc-validation, which has
more phrases".

### Findings

- a recalculation of a stored result (`result::update`, which the value update job calls per result) calculates the
  formula with the source group of the result as the context (`formula::calc`); the source group of an imported
  check result is its `context` of the calc-validation, e.g. for the deviation of LISN of the first child
  `example portfolio split, first child portfolio, target share, percent, LISN, holding value, CHF, unit value,
  split count, cumulative deviation`
- `element_group::figures` selects the number of an operand by the exact group of the context and the operand
  (`add_figure`), so with this context no operand of the walk finds its number
- no single context selects them exactly either, because the numbers of one walk row have different phrases: the
  target share `example portfolio split, first child portfolio, target share, percent` (without the row), the holding
  value and the unit value `LISP, holding value, CHF` (without the child) and the split count `LISP, split count,
  first child portfolio` (without the currency); the read test of 2026-11-24 sets a context per operand
- the import check selects such a number by `data_object::number_by_names`: the number has all phrases of the
  operand, its other phrases are in the context, and of several the one with the fewest phrases outside the operand
  and the checked result wins, the first on a tie; a simulation over the 462 walk entries of
  `portfolio_split_calculator.json` (scratch script, not committed) finds a number for each operand, and in 168 cases
  only the tie-break by the result phrases decides, e.g. `GBP cash, first child portfolio, rounded count` (69988.5)
  and not the sum of the children `GBP cash, child, rounded count` (139977)
- the backend builds the group of a result from its context (`formula::create_result`) and adds the result phrases
  and the formula name word (`save_calc_result`); so the long context would also give the result another group,
  which is why the row is the result without its result phrases and the long context only limits the selection
- the job does not run at all: `job::exe_val_upd` calls `res_lst_depending()` and `result::update()` without the
  required message, and `value_base::res_lst_depending` finds only the results whose source group is the group of the
  value; and the formula name word that `save_calc_result` adds is not part of a stored check result, so a
  recalculated walk result is saved under a group with the name word; both are written to `pending.md` as their own
  task

Decisions of the developer (2026-11-29), asked three times, because the first two questions had a wrong premise:
1. "Best match (Recommended)": the backend selects the most specific number, like the import check, and the json
   stays; the first answer "Row context in the json" was given to a question that assumed that one row context
   selects all operands, which the second question corrected
2. "Mirror the import check (Recommended)": `result::update` calculates with the result phrases without the result
   phrases and the name word of the formula as the row and with its stored source group as the limit of the
   selection; a `formula::calc` without a limit keeps the exact selection
3. "Context first, job later": the job bugs are a task of their own

Plan:
- `element_group`: a new `limit` (the phrases that the number of an operand may have besides the operand and the
  row) and, if no number has the exact group, `best_figure`: the values and then the results that have all phrases of
  the operand, whose phrases are all in the limit or the selection, with the fewest phrases outside the operand and
  the row, the first on a tie (a value before a result); the previous row of `"cumulative deviation","prior"` shifts
  the limit like the row (`prior_operand::select`)
- `formula::calc`, `build_result_list`, `calc_num`, `to_num_new` and `fill_element_group` pass an optional limit;
  a list operand e.g. `sum( "child portfolio" )` is selected by the limit, because the import check selects a list by
  the whole context (`data_object::list_numbers`), e.g. the split count of all children of LISN by `LISN, split
  count`, of which the row `LISN` of the result has not the split count (found by the second simulation, before the
  edit of `to_num_new`)
- `result::update`: `calc_row` (the result phrases without the result phrases and the name word of the formula) as
  the context and the source phrases as the limit
- the second simulation with the rule as implemented (the fewest phrases outside the row and the operand, a value
  before a result, the first on a tie) selects for all 1512 operands without an exact number the same number as the
  import check, and 252 operands have an exact number
- tests in `unit_read/element_group_read_tests.php` with the stored check results of the import: the source group of
  the deviation of LISN is the long context; `calc_row` gives `LISN, first child portfolio, CHF`; the walk deviation
  calculated with the row and the stored context gives 3500, negative: without the limit no number; the operand
  `rounded count` of GBP cash of the first child gives 69988.5 and not the sum of the children, negative: without the
  limit no number; the walk count of the children of LISN calculated with the stored context gives 18, negative: by
  the row alone not 18
- `pending.md`: task 1 removed, the job and the name word as a new task

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/element/element_group.php` (`figures`, `add_figure`, `prior_row_figures`, new `limit`, `best_figure`, `best_of`) | the exact group of the context and the operand only | also the best number within the limit, if a limit is set | the walk formulas in the backend |
| `src/main/php/cfg/formula/formula.php` (`calc`, `build_result_list`, `calc_num`, `to_num_new`, `fill_element_group`) | — | an optional limit; a list by the limit if one is set | passed to the element groups |
| `src/main/php/cfg/result/result.php` (`update`, new `calc_row`) | the source group as the context | the row as the context and the source group as the limit | decision 2 |
| `src/test/php/unit_read/element_group_read_tests.php`, consts in `word_names`, `triple_names`, `formula_names` | — | the tests of the plan | the check of the task |
| `docs/llm/pending.md` | task 1 | the job and the name word as their own task | the tasks already done |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the results of `result::update` of a result whose source group has more phrases than its row | no number | a number | the best match; a plain `formula::calc` without a limit is unchanged |
| `docs/code_*` lists of the developer run | — | the new functions | generated by the run |
| the ids | — | — | no seed object |

### Unexpected changes

## 29. the weight of a removed child goes to the other children

Part of #247, task 4 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-29).

### Request

"see /docs/llm/coding.md and do '#### 4. remove child weight … #### 7. import FX rates …' if possible", task 4: "if a
child is removed the weight of the child should be distributed to the other children so that the parent weight stays
more or less the same. E.g. if the are two with 35% and the parent has 30% and one is added each get 23%. If one child
is removed the parent should get 30% again."

### Findings

- `calculator_json.js` `removeInstance` moves the numbers to keep the children at their place and takes the last
  instance from the page, so the weight of the removed child goes to the parent: 23/23/23 and a remove give 23/23 and
  54 % for the parent
- an equal split of the sum of the weights of all children (69 %) over the two that remain, rounded down to whole
  percent (`number format > high round`), gives 34/34 and 32 % for the parent, not the 30 % of the example, because
  the add has rounded down

Decision of the developer (2026-11-29): "Undo, else equal split": if the instance that the remove takes from the page
has been added on this page and the remaining children still have the weight of its split, they get back their
weights from before the add (35/35, parent 30); else the sum of the weights of all children, the removed one
included, is split equally over the remaining ones, rounded down like the split of an add.

Plan:
- `addSplits`: per added instance the weights of the instances before its add and the split weight
  (`newInstanceEntry`)
- `removeInstance`: the sum before the move, and after the remove the weights back from before the add or the equal
  split (`restoreShares`, `roundedShare` shared with `splitShare`)
- tests in `system_views_read_tests::assert_calculator_save_vars`: after "Add child" and the remove of the second child
  both children have 35 again; negative: the remove of a child of the database (no add before) gives the first child
  70; the re-add of the removed second child then splits the 70 into 35 and 35 (before 17, the weight of the parent
  stayed with the parent)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/script/calculator_json.js` (`newInstanceEntry`, `removeInstance`, `splitShare`, new `addSplits`, `restoreShares`, `roundedShare`) | the weight of a removed child goes to the parent | to the other children | the task |
| `src/test/php/unit_read/system_views_read_tests.php` (`assert_calculator_save_vars`, consts) | the re-add of the second child gives 17 | 35; the weights after the undo and after the remove of a child of the database | the tests |
| `docs/llm/pending.md` | task 4 | removed; the sample note names `removeChild` too | the task is done |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_remove_child.md` | the generated page 23/23 and 54 % | 35/35 and 30 % | the case adds a child and removes the second; the sample keeps its weights until the developer changes `removeChild` too |
| the javascript snapshots | — | unchanged | the snapshots have the settings, not the script |
| the served copy `/var/www/html` | the old script | the new one | the page loads the script of the served copy |

### Unexpected changes

## 30. the weight of a child has no source

Part of #247, task 5 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-29).

### Request

Task 5 of the same prompt: "the children should not have a source, because this is almost always an direct user
input value. Because this might differ for other cases the use of the source should be optional in the calculator
editor."

### Findings

- the target shares of the two children in `portfolio_split_calculator.json` have the source `split agreement`, so
  the page shows them as measured with the source number `[2]`, and the case message sends the source
- `calculator_json.js` `newInstanceEntry` copies the source of the first instance to an added instance
- the calculator editor has no options of a repeated input yet

Decision of the developer (2026-11-29): "Keyword, default none": a number of an added instance gets the source of the
first instance only if the input item has the new keyword `calculator source`; the target shares of the children lose
their source (re-pin); the option in the calculator editor is a task of its own in `pending.md`.

Plan:
- `calculator_keywords.json`: the word `source` and the keyword triple `calculator source` (flag) with its code id
  `system_calculator_source`; `triples::CALCULATOR_SOURCE` in `CALCULATOR_PROPERTIES`, so that the import test checks
  its code id; `system_page::CALC_PAGE_KEYWORDS` gives it to the script
- `newInstanceEntry` takes the source only if the item has the keyword
- `portfolio_split_calculator.json`: the target shares of the two children without a source; the target share of the
  whole portfolio keeps `split agreement`
- tests in `system_views_read_tests::assert_case_message`: the weight of the added child in the message of a new case
  has no source; negative: the target share of the whole portfolio of the page has its source; the path with the
  keyword has no test page, because no use case has the keyword yet (named in the report)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/calculator_keywords.json`, `src/main/php/shared/const/triples.php`, `src/main/php/web/component/execute/system_page.php` | — | the keyword `calculator source` | the option of the source |
| `src/main/resources/script/calculator_json.js` (`addInstance`, `newInstanceEntry`) | the source of the first instance | only with the keyword | the task |
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | the source of the target shares of the children | none | the task |
| `src/test/php/unit_read/system_views_read_tests.php` (`assert_case_message`) | — | the tests of the plan | the tests |
| `docs/llm/pending.md` | task 5 | the option of the calculator editor as a task; the sample note without the `[2]` of the child weights | the task is done |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids of the seed | — | one more triple and maybe one more word after the calculator keywords | a new keyword (accepted id shift); re-pin |
| `src/test/resources/unit/triple/list.csv` and the other lists of the seed triples | — | the new keyword | the seed |
| the portfolio snapshots and reports (`portfolio_split_calculator_js.html`, `_no_js.html`, `_diff*.md`, the pdf report) | the child weights as measured with `[2]` | as assumed without a source | the data; the sample shows `[2]` until the developer changes it |
| the served copy `/var/www/html` | the old script and json | the new ones | the served copy runs them |

### Unexpected changes

## 31. the rates of the page as a csv file

Part of #247, task 6 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-29).

### Request

Task 6 of the same prompt: "pressing the button 'save FX rates' should create a simple csv file from the page without
reloading the data from the database. Create a workflow test for this and compare the FX rate CSV file with a file in
src/test/resources/export/use_cases that should be created."

Decision of the developer (2026-11-29), as the answer to the question what "Save FX rates" should do: "keep save, but
do not reload and create another button 'download FX rates' that created the CSV without database save and reload".

### Findings

- a button of a list is a keyword of the list (`calculator_buttons`: import, save, download, report), so the new
  button is the triple `portfolio split assumptions download` with the label `Download FX rates` in the use case json,
  and the server page shows it like the other buttons
- the rates are one box with an input per currency (`unitBox`), so the csv takes the numbers of the inputs as they
  are on the page, without a request
- a save without a reload needs an answer of the save that the script can read: today the save answers with the
  whole page and its messages (`frontend::action_calculator_save`), so this part is a task of its own in `pending.md`
  together with the import of task 7, which also needs new vars of the save form for a new word and triple

Plan:
- `portfolio_split_calculator.json`: the download triple of the assumptions and its label (re-pin)
- `calculator_json.js`: the download button gets the attribute `data-download` with the name of the list;
  `downloadNumbers` builds the csv of the unit boxes of the list, a header `unit,number` and a row per unit in
  alphabetic order e.g. `EUR,0.98`, and downloads it as a data url named by the label of the list
- `use_case_cases.js`: a click of a download link is recorded with its name and text (`downloads`), not done
- the case `download_fx` presses "Download FX rates"; the test compares the csv with the new
  `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` and checks that nothing is sent; negative: the
  case without the press records no download

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | — | the download button of the assumptions | the button |
| `src/main/resources/script/calculator_json.js` (`keywordButton`, `iconButton`, new `downloadNumbers`, `unitCsv`, `DOWNLOAD_ATTR`) | a download button without a function | the csv of the unit boxes | the task |
| `src/test/js/use_case_cases.js`, `src/test/js/portfolio_split_calculator_cases.js`, `src/test/php/const/files.php` | — | the recorded download and the case | the test |
| `src/test/php/unit_read/system_views_read_tests.php` | — | the compare with the export file | the test |
| `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` (new) | — | the six rates of the use case | the expected file |
| `docs/llm/pending.md` | task 6 | the save without a reload with task 7 | the rest of the task |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the portfolio snapshots and reports | — | the button "Download FX rates" next to "Save FX rates" | the data; the sample lacks it until the developer adds it |
| the ids | — | two more triples of the use case | re-pin |

### Unexpected changes

## 32. the number columns of the result table have the same width

Part of #247 (2026-11-29).

### Request

"in http://localhost/http/view.php?m=16&id=-4640 below 'Result per beneficiary' the column weight at 'CHF Parent First
child Second child Third child Total' should not differ between the children, parent and total"

### Findings

- a headless screenshot of the page (scratch, not committed) shows the columns Parent, First child, Second child and
  Total with different widths, because the table has the automatic layout and each column gets the width of its
  longest text, e.g. "Second child" is wider than "First child"; the font weight of the headers is the same and their
  colours are the ones of the sample (`col-first`, `col-1`, ...), so "weight" is read as the width
- the result table is built by `calculator_json.js` `resultTable` and by `ui_list::calculation_table`, both with the
  table helper of the page, which gives the table no class

Plan (no open question: the screenshot shows the widths):
- the result table gets the class `result` (`styles::CALC_RESULT_TABLE`, `STYLE.resultTable`), passed by the table
  helpers `table` and `calculator_table` as an optional style
- `style_html.css` and `calculator_editor.css`: each number column of `table.result` the same width of 18 % and the
  labels the rest; not the fixed layout, which would cut a number of a narrow column with many children, while the
  automatic layout shrinks the columns alike, but never below their numbers
- no test of the width, because the width is the css of the browser; the class of the table is checked in
  `use_case_ui_tests` (server) with a negative test that another table of the page has no such class

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/html/styles.php`, `src/main/php/web/component/execute/ui_list.php` (`calculation_table`, `calculator_table`) | the result table without a class | with the class `result` | the server page |
| `src/main/resources/script/calculator_json.js` (`resultTable`, `table`, `STYLE`) | the same | the same | the page of the browser |
| `src/main/resources/style/style_html.css`, `src/main/resources/style/calculator_editor.css` | each column as wide as its text | the number columns of the same width | the request |
| `src/test/php/unit_ui/use_case_ui_tests.php` | — | the class of the result table | the test |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the snapshots of the server calculator pages e.g. `portfolio_split_calculator_no_js.html`, `pv_lifetime_balance_no_js.html` and the view snapshots of the calculator | `<table>` of the result table | `<table class="result">` | the class |
| the javascript snapshots | — | unchanged | the script builds the table |
| the served copy `/var/www/html` | the old css, script and php | the new ones | the page loads them from the served copy |

### Unexpected changes

## 33. the check section is named by the split agreement

Part of #247 (2026-11-29).

### Request

"on http://localhost/http/view.php?m=16&id=-4640 the 'Check against the sample files' should probably better be named
something like 'Check against the target weight'"

### Findings

- the heading and the hint are the label and the hint of `portfolio split checks` in
  `portfolio_split_calculator.json`; the rows compare the calculated split count per holding and beneficiary and the
  portfolio value with the expected numbers, whose source is the split agreement, not with the target weights

Decision of the developer (2026-11-29): "Check against the split agreement", and the hint "The split agreement splits
the depot between the parent and two children."

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | "Check against the sample files", "The sample files split …" | "Check against the split agreement", "The split agreement splits …" | the request |
| `docs/llm/pending.md` | — | the heading in the note for the sample | the sample has the old heading |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_js.html`, `_no_js.html`, `phrase_data_portfolio_split.json`, `unit/triple/list.csv`, the case reports `portfolio_split_calculator_diff*.md` | the old texts | the new texts; the reports list the heading as a difference until the sample has it | re-pin of the descriptions |

### Unexpected changes

## 34. the copy buttons of a table in one line on the right

Part of #247 (2026-11-29).

### Request

"on http://localhost/http/view.php?m=16&id=-4640 below 'Splitting walk' the buttons 'Copy as zukunft.com JSON' and
'Copy as CSV' should be in the same line on the right and there should be a smalle space between them"

### Findings

- the page of the browser and of the server put the button "Copy as zukunft.com JSON" and the box "Copy as CSV" (a
  `details` with the button as its summary) directly behind the table (`calculator_buttons`, `buttons`), so the box
  is a block on its own line on the left and no css places the two
- the box has the csv as a text area of the full width, which stays below the buttons when the box is open

Plan (no open question):
- the copy button and the box in a div `copy-actions` (`styles::CALC_COPY_ACTIONS`, `STYLE.copyActions`)
- `style_html.css` and `calculator_editor.css`: the div as a flex row on the right with a gap of 6 px; the open box
  takes the whole line, so that its text area has the full width, with its button on the right
- test in `phrase_data_ui_tests` (copy as csv): the walk has its two copy buttons in one div; negative: no other
  table has one

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/html/styles.php`, `src/main/php/web/component/execute/ui_list.php` (`calculator_buttons`) | the copy button and the box behind the table | in the div `copy-actions` | the server page |
| `src/main/resources/script/calculator_json.js` (`buttons`, `STYLE`) | the same | the same | the page of the browser |
| `src/main/resources/style/style_html.css`, `src/main/resources/style/calculator_editor.css` | — | the row on the right with the gap | the request |
| `src/test/php/unit_ui/phrase_data_ui_tests.php` | — | the test of the plan | the test |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `portfolio_split_calculator_no_js.html` and the other snapshots of the server with a copy box | the button and the box | in the div | the markup |
| the served copy `/var/www/html` | the old css, script and php | the new ones | the page loads them |

### Unexpected changes

## 35. the limit of an element group clashes with the page size of its list

Part of #247, the failure of `test/reset_db.php` after section 28 (2026-11-29).

### Request

"see /docs/llm/coding.md and try to fix 'PHP Fatal error: Type of …element_group::$limit must be int (as in class
…list_db_read) in …element_group.php on line 95 …' and add the findings to docs/llm/log"

### Findings

- `element_group` extends `list_db_write` and so `list_db_read`, which has the public `int $limit`, the page size of a
  list load; section 28 has added `public ?phrase_list $limit` for the phrases that the number of an operand may also
  have, and php refuses a property of the same name with another type, so no script can include `element_group.php`
- the `php -l` of section 28 has passed, because the lint checks one file only and not its parent class; the name
  clash shows only when the class is loaded

Plan (no open question): the property is renamed to `limit_lst` in `element_group`, in `formula::fill_element_group`
and in `element_group_read_tests`; the parameters `$limit` of the functions of `formula` stay, because they are no
property of a list.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/element/element_group.php` (property, `figures`, `prior_row_figures`) | `$limit` | `$limit_lst` | the clash with `list_db_read::$limit` |
| `src/main/php/cfg/formula/formula.php` (`fill_element_group`) | `$elm_grp->limit` | `$elm_grp->limit_lst` | the same |
| `src/test/php/unit_read/element_group_read_tests.php` | `$rnd_grp->limit` | `$rnd_grp->limit_lst` | the same |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | only the name |

### Unexpected changes

### Lessons learned by llm (2026-11-29)

- Before a new property of a class that extends another, check that no parent class has a property of the same name
  (`grep` the parents), because `php -l` checks one file only and the clash is a fatal error when the class is loaded.

## 36. the rounded count of a child is the exact group of its row

Part of #247, a failure of the read test of section 28 (2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '781.2604 ERROR ... but without a limit only the exact group, which has no
number: actual: false, expected: true' and add the findings to docs/llm/log"

### Findings

- the row of the stored walk count `GBP cash, split count, first child portfolio` is `GBP cash, first child
  portfolio` (`result::calc_row`), so the operand `rounded count` selects `GBP cash, rounded count, first child
  portfolio`, which is a stored result (69988.5, the walk rounded count of a child); the number is found by the exact
  group, also without a limit, and the negative test of section 28 has a wrong premise
- the premise came from the simulation of section 28, which selected by the long context of the import check: there
  the child is no part of the row and only the fewest foreign phrases decide between the child and the sum of the
  children; the backend row has the child, so the positive test of section 28 has passed by the exact group and has
  not tested the rule of the fewest foreign phrases at all
- the operand `"child","rounded count"` of the same formula has no exact group (`GBP cash, first child portfolio,
  child, rounded count`), so it needs the limit: within the stored context it reads the sum of the children
  `GBP cash, child, rounded count` (139977), the rounded counts of the other holdings are outside the limit

Plan (no open question, the fix is in the test only):
- the operand `rounded count` reads 69988.5 with and without the limit, because the exact group of the row has it
- the operand `"child","rounded count"` reads 139977 with the stored context as the limit, negative: without the limit
  no number
- the rule of the fewest foreign phrases is tested by `element_group::best_of` with the stored results: of the sum of
  the children (first in the list) and the rounded count of the first child the one of the child wins, negative: the
  rounded count of the first child of LISN is outside the limit and gives no number
- `stored_result` gets the formula as an option, because `best_of` needs only the phrases of a result

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit_read/element_group_read_tests.php` (the walk count of a child, `stored_result`) | the best number is 69988.5, negative: without a limit no number | the exact group with and without a limit; `"child","rounded count"` with and without the limit; `best_of` with two results and a negative | the wrong premise |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | a read test only, no stored row and no baseline file |

### Unexpected changes

### Lessons learned by llm (2026-11-30)

- A simulation that mirrors another selection (here the import check with the long context) is no proof for the
  premise of a test of the backend with another context (the row of the result); check the exact group of the backend
  in the json before a negative test claims that it has no number.

## 37. the heading test of the result table expects the class of the result columns

Part of #247, a failure of `unit_ui/use_case_ui_tests.php` after section 32 (2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '1550.7854 ERROR the result starts with the label of the result columns as
the heading: … expected: <h2>Main numbers</h2><div class="scroll"><table>' if needed and add the findings to
docs/llm/log"

### Findings

- section 32 gives the table of the results the style `result` (`styles::CALC_RESULT_TABLE`), so that its number
  columns have the same width; the html of the page is right, `<table class="result">`
- the older test of the heading of the zh city result still expects a table without a class; section 32 has searched
  only for the tests of the calculation table of the portfolio and missed this one

Plan (no open question): the test expects the table with the style of the result columns; the check table keeps no
class, which the negative test of section 32 checks, and the other hits of a plain `<table>` in the tests are no
calculator table.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit_ui/use_case_ui_tests.php` (the heading of the result) | `<table>` | `<table class="result">` by `styles::CALC_RESULT_TABLE` | the style of section 32 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | a test only |

### Unexpected changes

### Lessons learned by llm (2026-11-30)

- After a change of a shared html builder (here `ui_list::calculator_table`), search all tests for the old html of
  the builder (e.g. `html_base::TABLE . '>'`), not only the tests of the page that asked for the change.

## 38. the short names of the FX buttons

Part of #247, a request of the developer (2026-11-30).

### Request

"in http://localhost/http/view.php?m=16&id=-4641 in 'Exchange rates' change the name of the button 'Import FX rates'
to 'Import FX' and 'Download FX rates' to 'Download FX'"

### Findings

- both labels are the descriptions of the label triples `portfolio split assumptions import label` and
  `portfolio split assumptions download label` in `portfolio_split_calculator.json`; no code has the text
- the browser cases `download_fx` and `download_fx_changed` press the button by its label, so they need the new name;
  the other hits are comments, test names and `pending.md`
- "Save FX rates" stays, because it was not asked

Plan (no open question): the two descriptions in the json, the label in the two cases, the comments, test names and
`pending.md` with the new names; the sample gets the new names by the developer.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/portfolio_split_calculator.json` | "Import FX rates", "Download FX rates" | "Import FX", "Download FX" | the request |
| `src/test/js/portfolio_split_calculator_cases.js` (`download_fx`, `download_fx_changed`) | press "Download FX rates" | press "Download FX" | the case finds the button by its label |
| `src/test/js/use_case_cases.js`, `src/test/php/const/files.php`, `src/test/php/unit_read/system_views_read_tests.php`, `src/main/resources/script/calculator_json.js` | the old name in comments and test names | the new name | the same name everywhere |
| `docs/llm/pending.md` | the old names | the new names | the same |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/unit/triple/list.csv` | the two descriptions | the new ones | the seed of the label triples |
| `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json` | "Import FX rates" | "Import FX" | the api of the page |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_js.html`, `..._no_js.html` | the two labels | the new ones | the html of the page |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff*.md` | only in the generated page: `- button: Download FX rates` | only in the generated page: "Import FX" and "Download FX", only in the sample: "Import FX rates" | the sample still has the old name |

### Unexpected changes

## 39. the download case of the rates runs on the generated page from before the new label

Part of #247, a failure of `unit_read/system_views_read_tests.php` after section 38 (2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '456.8250 ERROR "Download FX" gives the rates of the page as one csv file:
… actual: 0, expected: 1 … ERROR ... with the rates of the use case … actual: , … updated …/portfolio_split_fx_rates.csv …
ERROR ... and with a changed rate as it is on the page … actual: , expected: EUR,0.99 …' and add the findings to
docs/llm/log"

### Findings

- the cases run on a copy of the stored generated page `portfolio_split_calculator_js.html`
  (`run_portfolio_split_calculator_cases`), whose file is from 2026-11-29 22:52 and so from before the new labels of
  section 38 (2026-11-30 00:27): the page has the button "Download FX rates", the cases `download_fx` and
  `download_fx_changed` press "Download FX", find no button and give no file
- the generated page gets its labels from the database, so it has the new label only after the import of the json
  (`reset_db`) and the run that writes the generated page again; the code and the cases are right
- with `AUTO_UPDATE_TEST_FILES = true` the empty csv of the failed case has overwritten the expected file
  `portfolio_split_fx_rates.csv`; it is restored from the version in the git index (the one of section 31), because
  it is the target and not a result of the run
- the two timeouts after the errors ("the seed of the test has …") are other tests and no failure

Plan (no open question): no code change; the csv restored by `git checkout` from the index; the developer imports the
json again and runs the test with `AUTO_UPDATE_TEST_FILES = false`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` | empty (overwritten by the run) | the rates of section 31 | the target of the download |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_js.html` | "Download FX rates" | "Download FX" | written by the run after the import of the json |

### Unexpected changes

### Lessons learned by llm (2026-11-30)

- A change of a label that a browser case presses also needs the stored generated page of the case; tell the
  developer that the import and the run that writes the page come before the case can pass, and that an auto update
  of the expected files during such a run overwrites a target with the empty result.

## 40. the same download failure from a run before the import

Part of #247, the failure of section 39 again (2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '328.2978 ERROR "Download FX" gives the rates of the page as one csv file: …
actual: 0, expected: 1 … updated …/portfolio_split_fx_rates.csv … ERROR ... and with a changed rate as it is on the
page …' and add the findings to docs/llm/log"

### Findings

- the same three errors as in section 39; `portfolio_split_fx_rates.csv` is again empty, written at 00:51:40 by the
  "updated" of this run (`test_base::assert_file` writes only a differing file)
- `portfolio_split_calculator_js.html` is still the one of 2026-11-29 22:52 with "Download FX rates": the run has not
  written it again, so its page from the database was the old one; the run was before the import
- the export of the database rows `src/test/resources/unit/triple/list.csv` (`test_db_load::fixed_row_files`) has
  the new labels "Import FX" and "Download FX" since 01:09, so the database has been set up again after this run
- so nothing is wrong in the code or the cases; the next run writes the generated page with "Download FX" first
  (`run_portfolio_split_calculator` before `run_portfolio_split_calculator_cases`) and the cases find the button

Plan (no open question): no code change; the csv restored again from the git index; the developer runs the test
again on the database of 01:09, best with `AUTO_UPDATE_TEST_FILES = false`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` | empty (overwritten by the run) | the rates of section 31 | the target of the download |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_js.html` | "Download FX rates" | "Download FX" | written by the next run on the new database |

### Unexpected changes

### Lessons learned by llm (2026-11-30)

- Before a second analysis of the same failure, compare the time of the written files (the expected file of the
  error, the generated page and the export of the database rows) with the time of the change and of the setup of the
  database: they tell which state of the database the run had.

## 41. the triples of the database differ from list.csv by the new labels

Part of #247, a failure of the check of the database setup (`test_db_load::csv_recreate`) after section 38
(2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '1374.2963 ERROR the triples of the database match …/unit/triple/list.csv:
diff: 518688//+,,,,,,,,,,, 4828,-4758,23,-3703,1,portfolio split assumptions save label,,,Save FX//518791//-8// and
777134 more …' and add the findings to docs/llm/log"

### Findings

- the check compares the triples of the database after the setup with `src/test/resources/unit/triple/list.csv`; the
  diff is a diff of characters at the row of the save label, which is next to the two labels that section 38 has
  shortened ("Import FX rates" to "Import FX", "Download FX rates" to "Download FX"), so the shorter rows move the
  characters that follow; "and 777134 more" is the rest of the text, not a count of changed rows
- the run has written the actual to `list.csv` (01:09, `AUTO_UPDATE_TEST_FILES = true`); compared by the triple name
  with the committed `list.csv` the file has only the intended changes: the new triples `calculator source`
  (section 30), `portfolio split assumptions download` and its label (section 31), the check label and hint
  (section 33) and "Import FX" (section 38); no row is missing; the ids from triple 3712 on are one higher than in
  the commit, because the keyword triple `calculator source` comes before them (the accepted id shift of section 30,
  re-pin), and section 38 shifts no id, because it changes only two descriptions
- so this is the change of the baseline that section 38 has expected ("Changes that the expected changes might
  cause"); the code is right, and the next run of the setup check passes with the written file

Plan (no open question): no change; the developer reviews the written `list.csv` (scratch compare by name, not
committed).

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| — | — | — | the baseline is already written by the run |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | — |

### Unexpected changes

### Lessons learned by llm (2026-11-30)

- A failure of the setup check of a list.csv after a change of the json is first compared by the names of the rows
  with the committed file; a diff of characters after a shorter text looks like a change of the whole rest.

## 42. the case report of the portfolio split page after sections 30 to 38

Part of #247 (2026-11-30).

### Request

"see /docs/llm/coding.md and try to reduce the diff" of `portfolio_split_calculator_diff.md`: missing in the
generated page the heading "Check against the sample files" and the button "Import FX rates"; different the hint of
the target weight of the first and the second child (sample "[2]", generated page ""); only in the generated page the
heading "Check against the split agreement" and the buttons "Import FX", "Save FX rates" and "Download FX"; "and add
the findings to docs/llm/log"

#### Follow-up request of 2026-11-30

"see /docs/llm/coding.md and update the sample to reduce the diff" of the same report: the developer asks for the
change of the sample explicitly, so the seven points of the note in `docs/llm/pending.md` that this report shows go
into `portfolio_split_calculator_sample.html`; `addChild()` and `removeChild()` (section 29) stay in the note,
because this report does not show them.

### Findings

- `portfolio_split_calculator_sample.html` is unchanged since commit 91b333280 (2026-11-28); the committed report has
  only "Save FX rates" as a difference, so the seven new lines come from the uncommitted changes of the json, not from
  the renderer
- every line is a decision of the developer that the sample does not have yet:
  - the hint "[2]" of the child weights is the source number of `split agreement`; section 30 has removed the source
    of the target shares of the children ("the children should not have a source")
  - "Check against the split agreement" instead of "Check against the sample files": section 33
  - "Import FX" instead of "Import FX rates" and "Download FX": section 38; "Save FX rates" and the download button:
    section 31
- so the generated page is the target and the sample is outdated in these points; the report itself says to fix a
  finding in the json or the renderer, never in the sample, and an existing file of `src/test/resources/` is not
  changed by the llm; the json changes cannot be undone without reverting the decisions
- the note "For the developer" of *portfolio split page compared with its sample* in `docs/llm/pending.md` already
  lists all seven points (sections 30, 31, 33 and 38); with the sample changed as there, the report is at 0 differences

Plan (no open question): no change of the code or the json; the developer updates the sample as the note in
`docs/llm/pending.md` says.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| — | — | — | the differences are intended until the sample has the decisions |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | — |

### Unexpected changes

| file | old lines | new lines | reason |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_sample.html` (Exchange rates) | the button "Import FX rates" | the buttons "Import FX", "Save FX rates" and "Download FX" in one `input-actions` box, as the generated page has them | follow-up request, sections 31 and 38 |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_sample.html` (check section) | "Check against the sample files", "The sample files split …" | "Check against the split agreement", "The split agreement splits …" | follow-up request, section 33 |
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_sample.html` (`renderChildren`) | the hint `[2]` of every child weight | no hint | follow-up request, section 30 |
| `docs/llm/pending.md` (note for the sample) | the seven points of sections 30, 31, 33 and 38 | only `addChild()` and `removeChild()` | the points are in the sample |

### Lessons learned by llm (2026-11-30)

- Before reducing a case report, compare it with the committed report and the log sections since: a difference that
  a decision of the developer has created is closed in the sample, not by undoing the decision.

## 43. the findings of the review of commit 8914f8f32

Part of #247 (2026-11-30).

### Request

"see /docs/llm/coding.md and fix the findings of the review" of the changes that are committed as 8914f8f32:
1. `element_group::best_figure` loads at most `sql_db::ROW_MAX` numbers of the operand
2. `unitCsv` of `calculator_json.js` writes a cell without quotes and the header `unit,number` as a literal
3. `element_group::add_figure`: the condition of the best number as a ternary with three conditions and a call
4. `element_group::best_of`: the match as an inline condition, a call chain of three steps, no summary line
5. `element_group::prior_row_figures`: the limit of the row before as a ternary with a call and an index
6. the asserts with a nested key, `??`, `count()` or a call in the assert line
7. `assert_true(!is_null(...))` instead of a specific assert
8. the expected numbers as literals
9. `new element_group` in the test instead of a factory

### Findings

- finding 1 is no finding: `sandbox_value_list::load_by_phr_lst_multi` adds the warning `LIST_ROW_LIMIT_REACHED` to
  `$msg` if the limit cuts the list, so the cut is reported and not silent; no change
- finding 9: `best_of` uses no field of the object, so it becomes a static function and the test needs no object
- finding 2: `csvLine` already quotes a cell for the csv of a detail table, but with `;`; it gets the separator and
  the quote chars as parameters, so that `unitCsv` uses it with `,`; the file of the rates stays the same, because
  no unit has a comma
- new finding, not fixed here: `element_group::best_of` repeats the rule of `data_object::number_by_names` (the
  number with all phrases of the operand within the context and the fewest foreign phrases); one shared function
  needs a change of the committed `data_object` and its include in `element_group`, so it is a question to the
  developer

Plan (no open question for the findings 2 to 9).

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/element/element_group.php` (`add_figure`, `best_figure`, `best_of`, `prior_row_figures`) | the ternaries, the inline match, the chain | the guard in `best_figure`, the static `best_of` with the named `is_within`, `$num->phr_names()`, the helper `prior_limit_names` | findings 3, 4, 5 and 9 |
| `src/main/resources/script/calculator_json.js` (`csvLine`, `unitCsv`) | the literal header, no quotes | `csvLine` with separator and quote chars, the consts of the unit csv | finding 2 |
| `src/test/php/utils/test_base.php`, `src/test/php/unit_read/element_group_read_tests.php`, `src/test/php/unit_read/system_views_read_tests.php` | the inline values in the asserts, the literals | `assert_not_null`, named variables and consts | findings 6, 7 and 8 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `docs/code_functions_all.md`, `docs/code_test_coverage.md` | — | `prior_limit_names`, `is_within`, `assert_not_null` | generated by the run |
| `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` | — | unchanged | no unit has a comma |
| the served copy `/var/www/html` | the old script | the new one | the page loads the script of the served copy |

### Unexpected changes

## 44. the add and the remove of a child in the sample

Part of #247, *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-30).

### Request

"see /docs/llm/coding.md and start with the next issue in pending.md of 'portfolio split page compared with its
sample' and remove the tasks already done"

Answers of the developer (2026-11-30) to the questions of the section in `docs/llm/pending.md`:
1. `addChild()` and `removeChild()` of `portfolio_split_calculator_sample.html`: "can be done by the llm as an
   exception"
2. the hint "Added on this page only until the save." of an added child in the sample: "yes, change the sample by the
   llm as an explicit confirmed exception"
3. to 5. are decisions of the tasks 5 and 6, which `pending.md` keeps at the tasks

### Findings

- the next issue is the sample, because the answers 1 and 2 close the last differences of the case reports
  `portfolio_split_calculator_diff_add_child.md` (61) and `_diff_remove_child.md` (55)
- the generated page (`calculator_json.js` `newInstanceEntry`, `removeInstance`, `restoreShares`, `addedHint`): an
  added child splits the sum of the children by the new count, rounded down to `number format > high round` (0
  decimals of a percent), and every child gets the split; a remove gives the others their weights from before the add
  of the removed child if they still have its split, else the sum of all children, the removed one included, split
  equally over the others, rounded down; the children are named by their position, so the removed instance is the
  last one; the hint of an added child stays on its position
- the sample: `addChild()` gives the new child the weight of the first child or the rest of the parent, `removeChild()`
  only takes the child out, so the parent gets its weight, and no child has a hint
- done tasks in `pending.md`: the questions (answered, the answers 3 to 5 go to the tasks 5 and 6) and "Download FX"
  of task 5 (section 31)

Plan (no open question): the sample follows the generated page, with the positional hint for every child behind the
children of the split agreement; the item "can be deleted after next full test.php" stays until the run shows the two
reports at 0.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_sample.html` (`addChild`, `removeChild`, `renderChildren`) | the weight of the first child, the remove without a share, no hint | the equal split rounded down, the weights from before the add or the equal split of the sum, the hint of an added child | answers 1 and 2 |
| `docs/llm/pending.md` (*portfolio split page compared with its sample*) | the questions, "Download FX" in task 5 | the answers at the tasks 5 and 6, the done parts removed | the request |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_diff_add_child.md`, `_diff_remove_child.md` | 61 and 55 differences | 0 | written by the run |
| the other case reports `portfolio_split_calculator_diff*.md` | 0 | 0 | their cases add no child |

### Unexpected changes

## 45. the calculation job of a walk result

Part of #247, task 1 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-30).

### Request

"see /docs/llm/coding.md and start with the next issue in pending.md of 'portfolio split page compared with its
sample' and remove the tasks already done"

### Findings

- done in `pending.md`: nothing new; the sample of section 44 waits for the run, so the next issue is task 1
- `job::exe_val_upd` calls `res_lst_depending()` and `$res->update()` without the required `user_message`, so every
  value update job ends with a fatal `ArgumentCountError` (`bin/job_runner.php`); this is a defect in every variant
  of the plan and is fixed now
- the "unit value of LISP" of the task is no value but a result: the value `LISP, stock price, CHF` gives the result
  `holding value` (context `LISP, shares, original, stock price, CHF`), that gives `unit value`, that gives the walk
  results of LISP, and the walk result of LISN reads the one of LISP by `prior`; so a change of a value updates a
  chain of results
- `value_base::res_lst_depending` loads the results whose source group **is** the group of the value
  (`result_list::load_sql_by_src_grp`); the source group of a stored result is the context of its calc-validation,
  which has more phrases than the value, so no result of the chain is found, not even the holding value of LISP
- the follower row of a walk (LISN after LISP) does not name LISP in its context: it depends on LISP only by the
  `is follower of` chain of `prior` (`shared/calc/prior_operand`), which no source group shows
- `result::update` calls `formula::calc`, which saves through `save_calc_result`, which adds the name word of the
  formula (`add_formula_name_phrase`); a stored check result of the import has no name word, so the update would
  write a new result under another group instead of updating the stored one

Questions to the developer, before the code: see task 1 in `docs/llm/pending.md`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/system/job.php` (`exe_val_upd`) | `res_lst_depending()`, `$res->update()` | with `$msg` | the fatal of every value update job |
| `docs/llm/pending.md` (task 1) | the three points | the findings and the questions to the developer | the plan of the task |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | no test runs a value update job yet; the write test of the task follows the answers |

### Unexpected changes

## 46. the chain of results that a value update recalculates

Part of #247, task 1 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-30).

### Request

"see /docs/llm/coding.md and do the next issues in pending.md 'portfolio split page compared with its sample' and
remove the tasks already done"

Answers of the developer (2026-11-30) to the questions of section 45:
1. the results whose source group has all phrases of the changed value or result, repeated for every updated
   result, and for a formula with `prior` also the follower rows: "yes, use suggestion"
2. "yes, save only its own number"
3. "for the moment one job per chain. Later config.yaml parameters will be added to define how the jobs are splitted.
   note this in pending_prio_2 and that the target is to have a reasonable response time for the user about the
   progress"

#### Follow-up request of 2026-11-30

"see /docs/llm/coding.md and fix the findings of the review": (1) `reads_prior_row` stands between the docblock of
`add_formula_name_phrase` and its function; (2) the job has no end if the "is follower of" chain has a loop;
(3) the staged `fx_rate_convention.json` is the copy of the ahv vat file (staging is the developer's step, not
changed by the llm); (4) the loads per result; (5) the untested functions.

Findings of the fix: the queue of the job is wrong also without a loop: the deviation of a row is reached twice per
change of the row before (directly and by target, rounded count and split count), so the number of updates doubles
with every row of the walk. So the job builds the graph of the chain first (`result_list::load_chain`, one
`res_lst_depending` per result, which also answers (4)), sorts it so that every result comes after the results that
it uses and updates each result once; the results of a loop are reported (`RESULT_CHAIN_CYCLE`) and not updated;
`result::update` needs no return value any more.

### Findings

- no new sql is needed: the formulas that use a phrase come from the prepared `formula_list_by_wrd_ref` and
  `formula_list_by_trp_ref` (the formula elements of the import), their results from `result_list_by_frm`, and the
  source group is compared in php; a new sql that matches a phrase inside the source group would have to read the
  bigint key of the prime and the main tables bit by bit
- a result of a standard table has no source group, so nothing says what it is calculated of and it is not found
- the follower row needs more than the same formula: the walk target of LISN also reads the deviation of LISP by
  `prior`, so the follower rows are searched by the same rule as the first step, with the phrase of the row replaced
  by its follower (LISN, cumulative deviation, first child portfolio, CHF finds the walk target and the deviation of
  LISN); this is the suggestion of answer 1 for every formula, not only the same one
- a visited set would be wrong: the deviation of LISP depends on the unit value (two steps) and on the split count
  (five steps), so it is updated again after each changed input; the job queues the depending results of a result
  only if its number has changed, which also ends the loop of a result that finds itself (its context has its own
  phrases)
- `result::update` saves the number of the one result that the calculation of its row gives; a calculation without a
  number or with several numbers keeps the stored number and reports it (the rule "a failed calculation overwrites
  the stored result with nothing" needs a delete of the derived row, `numeric_value` is `NOT NULL`: noted in
  `pending_prio_2.md`)
- not in this change, noted in task 1 of `pending.md`: the job of `bin/job_runner.php` never sets `job::$obj` and
  `jobs.row_id` is a `bigint`, which cannot hold the text key of a value; the write test needs portfolio data of its
  own, because a change of the seed stock price changes the reads of the other tests (the same TODO as in
  `formula_trigger_tests`)

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `result_list.php` (`load_depending`), `formula_list.php` (`load_by_phrase_ref`), `value_base.php` and `result.php` (`res_lst_depending`, `follower_rows`), `formula.php` (`reads_prior_row`) | the results of the same source group | the results whose source group has all phrases, and the follower rows of a formula with `prior` | answer 1 |
| `result.php` (`update`, `calculated_number`) | `formula::calc` with its save | the calculation without a save and the save of the own number; true if the number has changed | answer 2 |
| `job.php` (`exe_val_upd`) | one level of results | the chain: the depending results of every changed result | answer 3 |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/php/unit_read/element_group_read_tests.php` | — | the depending results of the stock price and of the deviation of LISP | the tests of answer 1 |
| `docs/llm/pending_prio_2.md` | the threshold of the value update | one job per chain, later split by config.yaml, with the response time as the target; the failed recalculation | answer 3 and the gap |
| `docs/code_functions_all.md`, `docs/code_test_coverage.md` | — | the new functions | generated by the run |

### Unexpected changes

| file | old lines | new lines | reason |
|---|---|---|---|
| `src/main/php/cfg/formula/formula.php` (`reads_prior_row`) | between the docblock of `add_formula_name_phrase` and its function | above that docblock | follow-up finding 1 |
| `src/main/php/cfg/result/result_list.php` (`load_chain`, `dependency_graph`, `dependency_order`), `value_base.php` (`update_depending`), `job.php` (`exe_val_upd`), `result.php` (`update`) | the queue that adds the depending results of every changed result | the chain in the order of its dependencies, each result updated once, a loop reported; the value runs the chain, because `result_list` includes `job.php` and an include back would close a circle | follow-up finding 2 |
| `src/main/php/shared/enum/messages.php`, `translations/en.yaml`, `translations/de.yaml` | — | `RESULT_CHAIN_CYCLE` | the report of a loop |
| `src/test/php/unit/result_list_tests.php`, `src/test/php/unit_read/element_group_read_tests.php` | — | the order of a chain and a loop without a database, the order of the chain of the stock price of LISP | the tests of the fix |
| `result_list.php` (`load_depending`, `formulas_using`, `dependency_graph`, `load_chain`), `result.php` (`res_lst_depending`), `value_base.php` (`res_lst_depending`), `formula.php` (`operand_names` instead of `reads_prior_row`), `element_group.php` (`phrase_names`) | the same-row search takes every formula that names a phrase; the follower rows only for a formula with `prior` | the same-row search only the formulas that read a phrase in their own row, the follower rows only those that read it with `prior`, for every result; no exception for the result itself; `load_chain` without the unused return value | follow-up review of 2026-11-30: the walk target reads the deviation only with `prior`, but its source group names the own row, so the same-row search made every walk row a loop |
| `element_group_read_tests.php` | — | the operands of the walk deviation with and without `prior`; the walk target of LISP is no dependent of the deviation of LISP | the tests of the fix |

#### Follow-up review of 2026-11-30

"see /docs/llm/coding.md and fix the findings of the review and suggest a short commit message": the walk target of
LISP names the row of LISP in its source group but reads the deviation with `prior`, so the same-row search made it a
dependent of the deviation of LISP, and with walk target → rounded count → split count → deviation every walk row
became a loop that the job would report and not update.

Lesson learned by llm (2026-11-30): a phrase in the source group says that the number is part of the context, not
in which row it is read; whether an operand reads its own row or the row before is a property of the formula, so a
dependency search over source groups needs the operands of the formula as well.

## 47. the import of fx_rate_convention.json

Part of #247, task 6 of *portfolio split page compared with its sample* in `docs/llm/pending.md` (2026-11-30).

### Request

"see /docs/llm/coding.md and try to fix '011.1925 ERROR every import json is in an import list or read by a test:
… main data: fx_rate_convention.json - named by no const' if needed and add the findings to docs/llm/log"

Decision of the developer (2026-11-30), asked before the change: "Triples everywhere", i.e. `US dollar` and
`Swiss franc` are triples in every import file.

### Findings

- the file of the developer (task 6, answer of 2026-11-30: "add fx_rate_convention.json into the import") is in no
  list of `cfg/const/files.php`, so `json_validation` reports it; it belongs at the end of
  `USE_CASE_FILES_AFTER_XBRL`, the last import of the db setup, where a new use case file gets the next free ids
- the file itself: valid json, every phrase that a triple or a value uses is defined, no phrase is both a word and a
  triple, no `code_id` field, every value without a source has `assumed`, every borrowed triple of `currencies.json`
  is repeated verbatim
- but `ahv_vat_vote.json` (`Swiss franc`) and `share_buy_sell_abb.json` (`US dollar`, `Swiss franc`) re-declare the
  two currencies name-only as **words**, although their home `currencies.json` (system data, imported first) defines
  them as triples (`franc` `kind of` `Swiss`, `dollar` `of` `US`; `triple_names::SWISS_FRANC_ID` 439); this breaks
  "a borrowed triple cannot be re-declared name-only" and "word and triple share one phrase namespace" and is older
  than the new file, which only made it visible; the question to the developer named the two use case files as the
  home by mistake, the decision is the same
- the staged copy of `fx_rate_convention.json` is still the ahv vat file the developer started from; `git add` is
  the step of the developer

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/const/files.php` (`FX_RATE_CONVENTION_FILE`, `USE_CASE_FILES_AFTER_XBRL`) | — | the const and the file at the end of the list | the reported error |
| `src/main/resources/messages/use_cases/ahv_vat_vote.json`, `share_buy_sell_abb.json` | the words `Swiss franc` and `US dollar` | the words `franc`, `Swiss` (and `dollar`, `US`) at the same place and the triples of `currencies.json` verbatim at the end of the triples | the decision of the developer |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the ids of the seed, `src/test/resources/unit/*/list.csv` | — | the new phrases of `fx_rate_convention.json` at the end; maybe the words of the two use case files one lower, if the import has written `Swiss franc` and `US dollar` as words of their own (to be seen in the regenerated `list.csv`) | a new file and a changed word list (accepted id shift); reset and re-pin |
| the use case snapshots of ahv vat and the ABB share | — | unchanged if the import has mapped the words to the triples before | the phrases of the values are the same names |

### Unexpected changes

## 48. the value update job in the job runner and the results of a user

### Request

"see /docs/llm/coding.md and finish task 1 in pending.md"

Decisions of the developer (2026-11-30):
- `jobs.row_id` becomes a text field, so that it can also hold a group id; the setup sql changes, without an upgrade
  script, because 0.0.3 is not live
- the write test changes the stock price of LISP as a user value; asked again, because a result has no row of a user
  yet: "save is only allowed if a user is logged in so it should be possible to use the logged in user", i.e. build
  the results of the user

#### Follow-up request of 2026-11-30

"it is a must that a pure test/test.php without previous test/rest_db.php produces consistant and error free results.
Would it help, if standard result is only written when the difference is real ?" and, after the answer that both a
tolerance and a scope rule are needed, "see /docs/llm/coding.md and implement both":
- scope: a value update job calculates the standard results again only if the change has been saved in the
  standard row of the value; the job of a user value writes only the rows of its user and removes those that the
  standard numbers give again
- tolerance: a result is saved again only if the calculated number differs from the stored one by more than the
  decimals of a stored number or the noise of a float
- the changes are rows of "Unexpected changes"

#### Follow-up request of 2026-12-01

"see /docs/llm/coding.md and try to make '... the job of the stock price of LISP of the user runs without a message
section db_read: 220.4464 sec, not_specified: 126.8378 sec, db_map: 53.8325 sec, sql_create: 9.0717 sec, db_write:
1.6655 sec ... took 413.0816 seconds' faster because it takes too long. take into account the previous delayed job
that also should be made faster." (the second job is the one of the standard price)
- a cache per job (`formula_cache`) for what the job does not change: the formulas that read a phrase, their operand
  names, their stored results, their terms and result phrases and the candidates of an operand; a candidate that
  the job has calculated again is read again, so that no number is stale
- the changes are rows of "Unexpected changes"

### Findings

- `bin/job_runner.php` loads a job by its row, so `job::$obj` is never set: `exe_val_upd` now loads the value of
  `row_id` as the owner of the job (`job::value_of_row`), so that a user value is the start of the chain; the text
  field gives also a prime id as text, which the row mapper turns back into an int, because an int and a text id
  select another table
- `result::save` writes only the standard row ("TODO Prio 2 check if user-specific result needs to be added"), so the
  job of a user value would change the results of all users
- `figure::is_std` was false for every value and for every result, and the single figure path of the calculation
  never set `result::is_std`, so no result knew that it uses a number of the user; now a figure is standard if its
  value or result has no row of its user (`has_usr_cfg`), and a result with such a figure is not standard
- `result_list::load_by_frm` and `load_by_phrase_list` already read the row of the user (`change_user_id`), but
  `result::load_by_grp`, which reads the exact operand of a formula (`element_group::add_figure`), read only the
  standard row; it now applies the row of the user (`load_user_row`, the existing `load_sql_user_changes` with the
  number as an additional field)
- `result::save` of a result that is not standard writes the row of the user (insert or update by the existing user
  sql), and the save of a standard result removes an existing row of the user; `result::update` saves if the number
  differs or if the row of the user is not needed anymore, so a number that the user values do not change gets no
  row of the user
- review: `result::row_mapper_multi` did not map `change_user_id`, so a result of a list never knew its row of the
  user (a deviation of LISP calculated of user results would have been saved as the standard result, and a second
  change would have inserted the user row again); it maps it now
- review: a row of the user is only written next to a standard row, because the lists join the row of the user to
  the standard row; without one, the result of the user is the first and so the standard result
- review: the delete of the row of the user is the named builder `result::sql_delete_user_no_log`, covered by the
  fixture `result_delete_user.sql` and listed in the exceptions of `docs/llm/architecture.md`
- the walk: LISP is the first row, so its walk target is 3.5 shares for every price and its deviation 0.5 times the
  price; with 120000 instead of 117000 the deviation of LISP is 60000 and the one of LISN, which keeps its 9 shares,
  5000; the chain also calculates again all the follower rows down to JPY cash and the second child

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/system/job_db.php`, `zukunft_structure.sql` (postgres and mysql) | `row_id bigint` | `row_id text` | decision 1 |
| `src/main/php/cfg/system/job.php` | — | `value_of_row`, `has_row_id`, the text row id in the row mapper and the changed fields | the value of the job runner |
| `messages.php`, `en.yaml`, `de.yaml` | — | `JOB_VALUE_MISSING` | a value deleted after the request |
| `src/main/php/cfg/formula/figure.php`, `formula.php` (single figure) | `is_std` always false | a figure without a row of the user is standard; a result with a figure of the user is not | the results of a user |
| `src/main/php/cfg/result/result.php` | — | `save_user_row`, `del_user_row`, `load_user_row`, `all_sandbox_fields` with the number, `update` by `calculated` | decision 2 |
| `src/test/php/unit_write/job_write_tests.php` (`run_value_chain`), `all_unit_write_tests.php` | — | the job of the user price, the standard results of the other users and the removed user results | the write test of task 1 |
| `src/test/php/unit/figure_tests.php` | a commented test | a figure of a user value is not standard | `figure::is_std` |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/job/job_create*.sql`, `job_update_1055111111551*.sql` | `row_id bigint`, the parameter `bigint` | `text` | the field type |
| `src/test/resources/db/result/result_prime_p1_by_usr_cfg*.sql` | — | `numeric_value` in the field list | the number of the row of the user |
| write tests that change a value as `usr2` and calculate | a standard result with the number of `usr2` | a row of `usr2` | the results of a user |
| the time of the write tests | — | longer: the job runs the whole walk twice | one job per chain |

### Unexpected changes

- `coding_rule_tests::php_include_tests`: "includes missing in Zukunft\ZukunftCom\main\php\cfg\value\value in
  src/main/php/cfg//system/job.php"
  - cause: `job::value_of_row` includes `value.php` inside the function, because `value_base.php` includes `job.php`
    and an include at the top would be circular; `library::php_code_include` reads only the lines that start with
    `include_once` or `//include_once`, so the indented include does not count for the `use` of `value`
  - fix: the deactivated `//include_once paths::MODEL_VALUE . 'value.php';` at the top of `job.php` with a comment
    why, as for the circular includes of `change.php`; the include in the function stays, because it loads the class
    at runtime
- `result_tests`: "is SQL name result_delete_user unique" failed
  - cause: the new `assert_qp` of `result::sql_delete_user_no_log` checks the same prepared statement as
    `assert_sql_delete($sc, $res, [sql_type::USER])` just above, and `assert_qp` asserts per Postgres statement that
    its name has not been tested before
  - fix: the named builder is compared with `sql_delete` of `sql_type::USER` for Postgres and MySQL (name and sql), so
    the fixture `result_delete_user*.sql` is checked once and the named builder is still covered by it
- `job_write_tests::run_value_chain`: "user missing while changing of job", the job message `user in "value_update for
  id 11278620529008 (3) for user 4 (zukunft.com system test partner)" missing`, and the deviations of `usr2` stay at
  the standard numbers 58500 and 3500 instead of 60000 and 5000
  - cause: `job::exe` created its message without a user (`new user_message()`), so already the first `save` of the
    job (the start time) failed the check `db_object_seq_id::user_can_change`; this was there before task 1, but no
    test had executed a saved job until now, and with the error on the message the results of the user were not
    written
  - fix: the message of `job::exe` carries the user who has requested the job (`owner`, otherwise the user of the
    job), because the job is the request of that user; the other numbers of the test follow from the same cause
- `job_write_tests::run_value_chain`: the numbers of `usr2` are right now, but both jobs end with the warnings `type
  for triple "price" "of" "stock" (…) for user 4 … is missing` for every triple of the walk
  - cause: `triple::is_time` asked `type_code_id($msg)`, which adds the warning `TRIPLE_TYPE_MISSING` for a triple
    without a type; the calculation asks `is_time` for every phrase (`phrase_list::has_time`, `time_list`), and the
    triples of the portfolio split have no type, which is the default; before, no test asserted the message of a
    calculation, so the warnings were never seen
  - fix: `triple::is_time` is `is_type(phrase_type_shared::TIME)` like `word::is_time`: a triple without a type is no
    time and no warning; `phrase::is_time($msg)` still passes the message, which neither `word::is_time` nor
    `triple::is_time` uses
  - open: each job took about 400 seconds, because the chain calculates the whole walk of the sample; the test runs
    two jobs, so it adds about 13 minutes to the write tests
- `test_db_load::csv_leftover_check`: "the write tests have not left the results as they were", three standard rows
  of formula 262 "walk deviation of a child" (cumulative deviation = prior + split count * unit value - target share
  * holding value) of the first child portfolio in CHF
  - the rows, decoded offline from the group ids (`group_id::alpha_num2int`) and `unit/word/list.csv`: SCHP (`dB`)
    -115 became 115, SIKA (`dC`) 105 became -105, KNIN (`dD`) 105 became -105; the rows before (LISP to SOON) and
    after (UHR and later) are unchanged, and only `run_value_chain` changes a number of the walk
  - only the rows of formula 262 are changed, so the split count, the unit value, the target share and the holding
    value of these rows are the standard numbers; a cumulative deviation changes by 230 or 210 if the prior is read
    with another number or if one of the other operands of the row is read from another row or user
  - a standard row is written by `result::update` only if the calculation is standard (`figure::is_std` of every
    figure) and its number differs, so either a figure of `usr2` is not detected as one of the user (e.g. through
    `element_group::best_figure`, which reads the value and result lists), or the calculation of these rows with the
    standard numbers gives another number than the import calculation of the seed; the second would also happen in
    a job of `usr1` and was not visible before, because no test calculated the whole walk again
  - not fixed: the cause is not found without a run, and a fix by guessing could hide it
  - test: `run_value_chain` asserts after each job that `usr1` keeps the standard deviation -115 of SCHP
    (`word_names::SCHP`, `job_write_tests::SCHP_DEVIATION_STD`), so the next run shows whether the job of the user
    price (a figure of the user not detected) or the job of the standard price (the standard calculation differs
    from the seed) writes the standard row
  - the database keeps the changed rows until the next `test/reset_db.php`
- the next run: the standard deviation of SCHP is still -115 after the job of the user price, but 115 after the job
  of the standard price
  - the numbers: the contributions of the rows (split count * unit value - target share * holding value) in the seed
    are 0 for SCHP, +220 for SIKA, 0 for KNIN and -180 for UHR; the leftover rows are the prior of the seed with the
    contributions of `usr2`: -115 + 230 = 115, 115 - 220 = -105, -105 + 0 = -105, and UHR gets -105 + 30 = -75 again,
    which is why UHR and the rows after it are unchanged and no split count is left behind
  - cause: `formula::fill_list_element_group`, which fills a list operand e.g. `sum("child portfolio")` of formula
    273 "walk count of the children", reads the value and result lists with the rows of the user, but never sets
    `result::is_std` to false, as `fill_results_with_one_figure` does for one figure; so in the job of the user
    price a sum of the split counts of `usr2` is saved as the standard result, the split counts of a child (formula
    261, which uses that sum as "child") follow it, and the job of the standard price restores them only after it
    has calculated SCHP, SIKA and KNIN of formula 262 with the split counts of `usr2` as the standard
  - fix: `fill_list_element_group` sets `is_std` to false if a number of the list has a row of the user
    (`has_usr_cfg`); values are mapped with `change_user_id` (`sandbox_multi::row_mapper_sandbox_multi`), results
    with `result::row_mapper_multi`
  - open: a result that is calculated in a job before an operand of it may read a row of the user that the same job
    removes later; with the fix this row is detected, so it gives a row of the user and not a standard row, but it
    can stay stale; the next run shows it, if the leftover check or the SCHP asserts still fail
- why the job takes about 450 seconds (db_read 240 s, php 145 s, db_map 60 s)
  - `result_list::dependency_graph` asks every result of the chain for its depending results
    (`result::res_lst_depending`), and each answer loads, per formula that uses the phrases, all results of the
    formula (`load_depending`: `load_by_frm` and then the filter by the source group in php) plus the phrases of the
    list, again for each follower row; the results of one formula are so read once per result of the chain, i.e.
    the chain reads about chain size * formulas * results per formula rows
  - `result::update` of every result loads its phrases, its formula and the expression three times (`calc_row`,
    `build_result_list`, `to_num_new`), and per operand `element_group::add_figure` tries the value, the result in
    its own and in the moved tables and the row of the user, then `best_figure` reads the value and the result list
    of all rows with the operand e.g. every "target share" of the sample and maps their phrases
    (`load_phrases`, `load_triple_sides`); a prior operand loads the "is follower of" triples and each prior phrase
    by name; a list operand reads up to `sql_db::ROW_MAX` values and results with their phrases
  - nothing is cached between the results of one job, although the formulas, the "is follower of" triples, the
    phrases and the candidate numbers of an operand are the same for all rows of the walk
  - not changed: a cache per job (the results of a formula read once, the candidates of an operand read once and
    the formulas, expressions and follower triples kept) would be the largest gain; it is a task of its own
  - decision of the developer: `run_value_chain` is switched off in `all_unit_write_tests.php` with a TODO Prio 1
    until the job caches per job, not in `pending.md`; `a_selected_test.php` still runs it on request
- the run with the fix of `fill_list_element_group` (still with `run_value_chain`, the run took about 3640 seconds):
  the leftover check reports many more standard rows than before
  - formula 261 (split count of a child) e.g. SCHP 421 instead of 420, the row `dR` 2449 instead of 2451 and the cash
    rows e.g. 350000.01 instead of 349999.99; formula 262 (cumulative deviation) from SCHP to the last row `dT` and of
    the cash rows; formula 259 of the cash rows; so the standard rows now carry the walk of the price of `usr2` from
    the split count of SCHP on, while LISP, LISN and the rows up to SOON are unchanged
  - so the fix has moved the problem but not solved it: in the job of the user price the sums of the children are
    now rows of `usr2` instead of standard rows, and a later write of a standard row with the numbers of `usr2`
    remains; the rows after the first wrong one follow from it, because they read only standard numbers
  - checked and correct: the update of a row of the user goes to `user_results*` (`sql_update` with
    `sql_type::USER`, fixtures `result_*_update_*_user.sql`), `result_list::load_by_frm` and `load_by_phrase_list`
    join the row of the user and map `change_user_id`, `result::load_by_grp` applies it, a figure is standard only
    without a row of its user, and a list operand now too
  - open, as candidates for the first wrong standard write: the chain has no edge from the split counts of the
    children to their sum and back (`result_list::load_depending` needs all phrases of the used result in the source
    group of the using result), so the order of `dependency_order` does not guarantee that a result is calculated after its
    list operands; and the user join of the prime tables matches only the phrase ids and not the formula
    (`result_list_by_phr_lst_p3.sql`); the next step is a run of `run_value_chain` that asserts the split count of
    SCHP after each job, to see which job writes it
  - not fixed in this run: the test is switched off, so `test/test.php` no longer changes the walk;
    `test/reset_db.php` removes the changed rows
- the next run failed in the read tests "system read db-> view Calculator" (both pages, with and without javascript):
  the page shows 3'423'987 where the snapshot has 3'424'013 (formula 266, realised value of a beneficiary, seed
  3424013 in `result/list.csv`) and "number":8.6818181818182 where the snapshot has 8.681818 (formula 259, walk target
  of the cash rows `/6T-` and `/6U-`, seed 8.681818); the diff of `library::str_diff_msg` shows the expected text as
  "-" and the actual as "+"
  - cause: the read tests run before any database reset (`all_tests::run_all_tests`, to see leftovers), so they read
    the result rows that `run_value_chain` of the run before has changed; the snapshots are right and stay unchanged,
    `test/reset_db.php` restores the rows, and with the test switched off the next `test/test.php` no longer changes them
  - finding on the leftover itself, which revises the candidates of the entry before: `result::update` writes a
    standard result again whenever the calculated number is not exactly the stored one
    (`$calc->number() != $this->number()`); the seeds of `result/list.csv` are rounded to six decimals, so a standard
    row that the job calculates again gets the full number (8.6818181818182 instead of 8.681818) although nothing has
    changed for it; and the stored targets of SCHP, STMN, ABBN and the CHF cash are just below the tie (point 18 of
    the description of `portfolio_split_calculator.json`), so a target calculated again from the stored operands can
    reach the tie, which gives SCHP the split count 421 instead of 420 and the deviation +115 instead of -115 (the
    unit value of SCHP is 230), and every later row follows; this matches the leftover of SCHP, the rows after it,
    the cash rows and formula 259, and it needs no number of `usr2` in a standard row: the job of the standard price
    (job 2), in which every operand is standard again, calculates every standard result of the chain again
  - not changed, because the test is switched off and the fix is a decision of the developer: the job writes a
    standard result only if it differs from the stored number by more than the precision of the stored numbers, or
    a job of a user writes only the rows of its user and removes them when they equal the standard, but never
    writes a standard row; the second follows the rule that a user change never changes the standard of the others
- the same kind of failure in the read tests of `element_group_read_tests.php` (subheader "recalculation of a stored
  result"): "... which reads the rounded count of the child by the exact group of the row", "... also without a
  limit" and "the best number of an operand is the one with the fewest phrases outside the selection" give 70011.5
  instead of 69988.5 (`ROUNDED_COUNT_GBP_CASH_CHILD`)
  - the number is the stored result of formula 260 (walk rounded count of a child) of GBP cash and the first child;
    its seed in `result/list.csv` is 69988.5, the same as the constant, and GBP cash is one of the cash rows after
    SCHP whose walk the job of the run before has calculated again (see the entry before), so the read test reads a
    leftover and not a wrong selection: the best of the candidates fails only because both candidates are the changed
    stored rows, and the tests of the same section that read the source group, the row and the sum of the children
    select the right row and pass
  - not changed: the constant and the code are right; `test/reset_db.php` restores the rows, and the read tests that
    follow the reset in a run of `test/test.php` without `run_value_chain` read the seed again
- follow-up request of 2026-11-30 (a pure `test/test.php` must be consistent): the cause of the leftover is also the
  save of an obsolete row of the user: `result::save` compares with the number loaded for the user, which is the
  number of the user row, so it writes the standard row with the calculated number before it removes the user row;
  this is the standard write of job 2
  - `src/main/php/cfg/value/value_base.php` (`update_depending`): the chain is calculated with `$std_changed` =
    `can_change()`, because only the change of the owner is saved in the standard row (`sandbox_multi::save_changes`)
  - `src/main/php/cfg/result/result.php` (`update` with the new parameter `$std_changed`, new `save_calculated`,
    new `differs_from_stored`, new `UPDATE_DECIMALS` and `UPDATE_SIGNIFICANT_DIGITS`): a calculated standard result
    without a change of the standard value only removes an obsolete row of the user and never saves the standard
    row; a result is saved only if it differs from the stored number by one unit of the fifth decimal or more, or
    by twelve significant digits for a big number, compared by the difference like the import validation, so that
    a seed cut at the sixth decimal (SCHP 420.499999 for 420.5, 8.681818) is no change
  - `src/test/php/unit/result_tests.php` (subheader "difference to the stored number"): the cut tie target and the
    float noise of the biggest stored result (25304725793026) are no difference, a change in the fifth decimal and
    a missing stored number are
  - `docs/llm/pending.md` (task 1) and `docs/llm/pending_prio_2.md` (a change below the fifth decimal of a small
    number, the job of `save_as_default`): the decision and the two gaps
  - not changed: `run_value_chain` stays switched off (TODO Prio 1, the time of the job); `result::save` still
    compares the standard row with the number loaded for the user, but `update` no longer calls it for an obsolete
    user row without a change of the standard value; the rows already changed in the database need one
    `test/reset_db.php`, because no test restores a changed standard result
- follow-up request of 2026-12-01 (the job of the user price took 413 seconds: db_read 220 s, php 127 s, db_map 54 s;
  the job of the standard price runs the same chain): reasoned from the code, because no test script and no
  database access is allowed for an llm; per result of the chain of about 600 results the graph read, per phrase,
  the formulas that name it and parsed each of them, then all stored results of each formula that reads the phrase
  (84 to 126 rows of the walk formulas, with their phrases), again for each follower row; the update loaded the
  formula, its terms and its result phrases again, and per operand without an exact number all values and results
  of the operand with their phrases (`element_group::best_figure`)
  - `src/main/php/cfg/formula/formula_cache.php` (new): one object per job with the formulas by phrase, the one
    formula object per id, the operand names per formula, the stored results per formula, the terms
    (`calc_data`) and the result phrases per formula and the candidates per operand; the ids of the results that
    the job has calculated again (`set_calculated`, `is_calculated`), because only the numbers change during a job
  - `src/main/php/cfg/result/result_list.php` (`load_depending`, `load_chain`, `dependency_graph` with the cache;
    `formulas_using` moved to the cache), `result.php` (`res_lst_depending`, `update`, `calculated` with the cache,
    `load_formula` replaced by `formula_cache::formula`), `value_base.php` (`res_lst_depending`,
    `update_depending` creates the cache and marks each result after its update)
  - `src/main/php/cfg/formula/formula.php` (`build_result_list`, `calc_num`, `to_num_new`, `fill_element_group`
    with an optional cache, null for a calculation outside a job) and `src/main/php/cfg/element/element_group.php`
    (`frm_cac`, `best_figure` with the candidates of the cache, new `figure_of`): a best candidate that the job has
    calculated again is read again by its group, so no number is stale; the selection by the phrase names stays
    the same, because a job adds or removes no stored result
  - `formula_cache.php` includes `value.php` and `value_list.php` deactivated, like `data_object.php`, because
    `value_base.php` includes the cache and `value` extends `value_base`
  - `src/test/php/unit_read/element_group_read_tests.php`: the calls with the cache, a subheader "cache of a job"
    with each function of the cache and the walk deviation calculated with the cache, the helper `number_names`
  - `docs/llm/pending_prio_2.md`: what the job still reads per result
  - expected: the graph reads each formula and its results once instead of once per result; the time of both jobs
    shows the gain in the next run of `test/test_part.php` (`a_selected_test` runs `element_group_read_tests` and
    `run_value_chain`); `run_value_chain` stays switched off in `all_unit_write_tests.php` until the time is known
- the run with `formula_cache`: the value chain test takes about 40 seconds instead of about 13 minutes, so
  `run_value_chain` is switched on again in `all_unit_write_tests.php` (decision of the developer, 2026-12-01)
- `ip_range_index`: the created MySQL index is `ip_ranges_ip_range_key_idx (ip_range_key(255))`, the fixture
  `src/test/resources/db/system/ip_range_index_mysql.sql` has `(ip_range_key)`
  - cause: the fix of review point 5 (MySQL error 1170: a key on a `text` field needs a length), which came up with
    the `row_id text` of decision 1: `sql_creator::mysql_index_field` adds the prefix
    `sql_field_type::MYSQL_TEXT_INDEX_LEN` to every key on a `text` field; `ip_range_key` is `text`
    (`ip_range_create_mysql.sql`), so the created sql is right and the fixture is the state from before the fix, in
    which MySQL could not create this index
  - not changed in code: the fixture is an existing test resource and is regenerated by the developer; the same
    applies to `src/test/resources/db/job/job_index_mysql.sql` (`jobs_row_idx (row_id(255))`) and
    `src/test/resources/db/result/result_index_mysql.sql` (the `source_group_id` keys of the `text` source groups),
    which the same fix changes
  - lesson: a change of the sql creator for one field type changes the fixture of every table with a field of this
    type; the side-effects table names them all, not only the table of the task
- the same `ip_range_index` error again, from the run with `AUTO_UPDATE_TEST_FILES` on (set by the developer): the
  error is the one of the run that has written the fixture; `ip_range_index_mysql.sql`, `job_index_mysql.sql`,
  `result_index_mysql.sql` and also `db_cache_page_index_mysql.sql` (`url(255)`, a `text` field too) now have the
  key length, so the next run passes
  - found in the rewritten `result_index_mysql.sql`: the sections of `results` and `results_text` are folded into
    one comment line `-- -- indexes for table results -- ALTER TABLE results ADD KEY …`, which reads as if the
    `ALTER TABLE` were commented out
  - cause: `library::sql_format_setup_stmt` took only one `-- -- <header> --` block per statement; the tables
    `results_standard` and `results_text_standard` have no index, so their header stands directly before the next
    header, and the second header with the statement stayed on one line; the test still passes, because `trim_sql`
    compares without the line breaks, so the fault is only in the written file
  - fix: `sql_format_setup_stmt` gives each header of a statement its own block (`while` instead of `if`);
    `lib_tests.php` asserts that the statement after two headers starts its own line; checked offline that the
    fixture formatted with the fix differs from the committed one only by the key length and the empty line after
    each header
  - not changed: `result_index_mysql.sql` is an existing test resource; the folded file is equal for `trim_sql`, so
    the next run does not write it again; the developer restores it (`git checkout HEAD --` the file) and lets the
    next run with `AUTO_UPDATE_TEST_FILES` write it with the fix; `AUTO_UPDATE_TEST_FILES` must be false again before
    the commit

## 49. the number fields of the holdings

### Request

"see /docs/llm/coding.md and do the next issues in pending.md 'portfolio split page compared with its sample' and
remove the tasks already done": task 2 of `pending.md`, because each task gets its own log section and a run before the
next one; task 1 is removed as done.

### Findings

- the use case already flags the quantity, the price and the lot size of the holdings with `calculator editable`
  (`portfolio_split_calculator.json`), but the keyword has no code id and no renderer code
- the javascript page already calculates every result again after an input change (`applyInput`, `redrawResults`,
  `recalculate`), the walk included; but it draws the result panel again on every `input` event, so a field inside a
  detail table would be replaced while the user types: a field of the result panel is calculated on `change`
- the sample shows the holdings as `<td class=n><input type="number" step="any" value="...">` and the case reports
  read a number input of a cell by its value (`html_page_diff::cell_text`), so the cell keeps the decimals of the
  column as a minimum (e.g. the cash 350000.00) and never a rounded number
- without `step="any"` a browser refuses e.g. a price with decimals as the input of a form
- the pdf reports use the same detail tables without a save form, so they keep the numbers

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `calculator_keywords.json`, `shared/const/triples.php`, `system_page.php` (keyword names), `calculator.php` (`columns`) | a proposed keyword without code id | `system_calculator_editable` as a detail flag, the column knows if it is editable | the keyword |
| `ui_list.php` (`calculation_detail_tables`, `calculation_detail_table`, `calculator_detail_row`, new `calculator_detail_input`), `system_page.php` (`calculation_result`), `component_exe.php`, `html_base.php` (`input_number` with `step="any"`) | the number of a cell | a number field with the save vars of the value in the save form, only if the page has a save form | the number fields without javascript |
| `calculator_json.js` (`columns`, `detailTables`, new `inputCell`, `refreshResults`) | the number of a cell | the same number field, the walk calculated again when the field is left | the number fields with javascript |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_no_js.html` | the numbers of the holdings | number fields | the snapshot of the page without javascript |
| the case reports `portfolio_split_calculator_diff*.md` | 0 differences | 0 differences, or a cash lot size, which the sample shows as text | the cells are read by their input value |
| `unit/triple/list.csv`, the api fixtures with the type lists | — | the code id of `calculator editable` | a code id of a system triple |
| `import_tests` | — | the new code id is checked by `CALCULATOR_DETAIL_FLAGS` | the keyword |

### Unexpected changes

- "system read db-> view Calculator" and "... Calculator editor" (the pages of the NPP vote): the diff
  `+,"editable":"calculator editable"`
  - cause: the settings of every javascript calculator page and of the editor list all keywords
    (`system_page::CALC_PAGE_KEYWORD_NAMES`), so the new keyword is in every such snapshot, also of a page without an
    editable column; the table above names only the snapshot of the portfolio split page without javascript
  - not changed: the code is right, the snapshots of the javascript pages need to be regenerated
- `system_views_read_tests::assert_holding_input`: "the price of a holding is a number field of its table" finds no
  field "LISP Price", and so "... whose change calculates the walk again" counts 0 changed items instead of more than 1
  - cause: the cases of the browser read the stored snapshot `portfolio_split_calculator_js.html`
    (`run_portfolio_split_calculator_cases`), whose settings have no keyword `editable` yet, so `KW.editable` is
    undefined in the browser, `hasFlag` gives false for every column and no cell is a number field; the script
    itself is the one of this checkout (`headless_browser::page_copy`)
  - not changed: the assert fails as long as the snapshot is not regenerated, which shows that the case depends on
    the settings of the snapshot; "... but the stored price changes nothing" passes also without the field, so only
    the two positive asserts tell whether the field works
  - lesson: a new keyword of the page settings reaches a browser case only through the regenerated snapshot, so the
    table of the expected side effects names every javascript calculator snapshot for a new keyword

## 50. copy the walk as zukunft.com json

### Request

"see /docs/llm/coding.md and do the next issues in pending.md 'portfolio split page compared with its sample' and
remove the tasks already done": task 3 "the buttons"; task 2 is removed as done (section 49). Decisions of the
developer (2026-12-01): of the buttons, first "Copy as zukunft.com JSON", built from the cells of the table and not
like `buildJson` of the sample.

### Findings

- the sample has no function for "Import", "Download", "Import FX" and "Report" ("placement test only"); only
  "Copy as zukunft.com JSON" (`buildJson`) and "Copy as CSV" work there
- the generated page has the json button as a plain button without a function, but the csv button as a collapsed box
  with the csv in a read only text area (`ui_list::calculator_copy_box`), which works without javascript and which
  `calculator_json.js` copies to the clipboard when it is opened (`toggleCopy`)
- the import reads a value as `{"words": [<phrase names>], "number": "<number>", "source": "<source name>"}` and
  reports a source that is not in the file or the database (`SOURCE_MISSING_IMPORT`), so the file lists its source
- a stored value of a cell e.g. the original quantity of LISP is already in the database with its own source; the
  same words with the page as source would change the source of that value on an import, so only the results of the
  table become values, like the counts of `buildJson`
- the frontend has the version of the json format as `SYSTEM_MINOR_VERSION`, the script as `seed.version`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `ui_list.php` (`calculation_detail_tables`, `calculator_buttons`, new `calculation_detail_json`, `is_json_cell`) | a plain json button | a box with the results of the table as import json: the version, the page title as source and one value per result | the copy as json without javascript |
| `calculator_json.js` (`detailTables`, `buttons`, new `detailJson`, `isJsonCell`, `pageLabel`) | a plain json button | the same box with the numbers that the page has calculated | the copy as json with javascript |
| `phrase_data_ui_tests.php` (subheader "copy as json", "copy as csv") | one text area, the json button first in the copy line | the json of the walk with a result and without a stored value, two text areas | the test of the box |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/portfolio_split_calculator_no_js.html` | `<button …>Copy as zukunft.com JSON</button>` | a `details` box with the json | the snapshot of the page without javascript |
| the case reports `portfolio_split_calculator_diff*.md` | 0 differences | the box instead of the button of the sample, if the report compares the buttons | the sample has a button |

The pdf reports use the same detail tables, but skip every box with the class `copy`
(`calculator_report::SKIPPED_CLASSES`), so they stay unchanged.

### Unexpected changes

- the run wrote the json box into `portfolio_split_calculator_no_js.html` as expected, and the case reports
  `portfolio_split_calculator_diff*.md` stayed unchanged, so the box instead of the button of the sample gives no
  difference of a report
- "... but not the stored quantity of the holding" failed with `Both are null`
  - cause: the test, not the json; `assert(..., null)` can never pass
  - fix: `assert_null` (section 53)

## 51. the pdf report of three children compared with a stored pdf

### Request

"create a test that compares the portfolio split report as pdf for three children with a pdf report stored in the
resources folder"

### Findings

- `calculator_report::pdf` creates the report from the phrase of the page and its request cache; the test of the
  report (`phrase_data_ui_tests`, subheader "calculator report") checks only parts of it and stores no pdf
- `pdf_writer` is the own writer of the project: no creation date, no id and no compression, and the time of the
  footer is a parameter, so the same data gives the same bytes; the fonts and the logo are streams of their own, the
  pages are the streams after a `/MediaBox` (`PDF_PAGE_PATTERN`)
- the seed of the snapshot `portfolio_split_calculator_js.html` has the triples of a third child (`third child
  portfolio`, its label and its walk column) but not its is a triple and its weight; "Add child" adds exactly these
  two (`calculator_json.js addInstance`) and gives each child 23 % (`system_views_read_tests::SPLIT_CHILD_WEIGHT`)
- a child without stored results gets the results of the first child, calculated with the numbers of the page
  (`ui_list::add_instance_results`), and then all results of the page are calculated again, so the report shows the
  walk of three children
- an llm never runs a test script, so the stored pdf is written by the first run of the developer with
  `AUTO_UPDATE_TEST_FILES`, which also shows the missing file as a failed test

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `phrase_data_ui_tests.php` (subheader "report of three children", new `three_children_seed`, `assert_pdf_file`, `pdf_pages`) | — | the report of the seed with a third child compared page by page and as bytes with the stored pdf, its third portfolio, and the report of two children without it | the test |
| `test_paths.php` (`PDF`), `files.php` (`PDF`, `PORTFOLIO_SPLIT_REPORT_THREE_CHILDREN`), `triple_names.php` | — | the path and the name of the stored pdf, the names of the third child | the constants of the test |
| `src/test/resources/web/pdf/portfolio_split_report_three_children.pdf` | — | the report, written by the run of the developer | the stored pdf |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the time of `phrase_data_ui_tests` | — | longer by the time of one report | a report takes long to create |
| the stored pdf | — | to be written again after every change of the report, the walk or the seed of the snapshot | the pdf is compared as bytes |

### Unexpected changes

- none seen: the run wrote `src/test/resources/web/pdf/portfolio_split_report_three_children.pdf` (230010 bytes) and
  changed no other file for it
- open: the test takes the stored pdf as the truth, so the developer checks once that it shows the walk of three
  children with 23 % each

## 52. the FX csv with the currencies, the pip, the time and the source

### Request

"see /docs/llm/coding.md and do" task 6 "FX CSV" of `pending.md`: "Download FX" writes
`from_ccy,to_ccy,pip,number,timestamp,source` instead of `unit,number`, e.g. `DKK,CHF,100,13.04,…` for the rate
0.1304 CHF per DKK. Decisions of the developer (2026-12-01): the pip comes from the quotation units of
`fx_rate_convention.json`, which the walk of the page data adds for the currencies of the "per" units of its values;
the timestamp is the time of the page data.

### Findings

- "Download FX" exists only in the script (`calculator_json.js unitCsv`); a rate value has its unit triple e.g.
  `CHF per DKK` (from CHF, verb per, to DKK) and its source name, but no time of its own
- the pip of the file is the quotation unit of the SNB, `["quotation unit", "SNB", "DKK"]` = 100, the number of
  units of the foreign currency that the rate is stated for; the file number is the rate times the pip
- the page data (`cfg/export/phrase_data.php`) has only the values of the walked phrases, so not the quotation
  units; the time of the page data is the header `time` of the seed (`seed.time`)
- the browser cases read the stored snapshot `portfolio_split_calculator_js.html`, so the csv of the case shows the
  pip only after the snapshot has been written again with the quotation units and the new keyword name
- the expected file `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` is an existing test resource
  and a baseline that the run writes, so the new format gets a file of its own, which the run of the developer
  writes, and the old file stays as it is until the developer removes it

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `cfg/export/phrase_data.php` (new `add_quotation_units`, `per_unit_currency_ids`), `shared/const/triples.php` (`QUOTATION_UNIT`) | — | the quotation units of the currencies of the "per" units of the values of the page | the pip of the page |
| `calculator_json.js` (`unitCsv`, new `quotationUnit`, `fxTime`), `system_page.php` (keyword name `quotation_unit`) | `unit,number` | `from_ccy,to_ccy,pip,number,timestamp,source`, the number times the pip, the time of the page data with the offset of the browser, the source only for an unchanged rate | the new format |
| `system_views_read_tests.php`, `files.php` (`PORTFOLIO_FX_RATES_PIP_CSV`) | the old file and `EUR,0.99` | the new file and `EUR,CHF,1,0.99,` | the test of the download |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/api/phrase_data/phrase_data_portfolio_split.json` and the other api fixtures of a page with exchange rates | — | the quotation unit values, the word SNB, the triple quotation unit and the source of the SNB | the walk rule |
| the snapshots of the javascript calculator pages and of the editor | — | `"quotation_unit":"quotation unit"` in the settings, the quotation units in the seed of a page with exchange rates | the keyword name and the walk rule |
| `src/test/resources/export/use_cases/portfolio_split_fx_rates_pip.csv` (new) | — | the file of the run e.g. `DKK,CHF,100,13.04,2022-12-26T18:23:45+01:00,bank reporting bank leu client xy` | written by the run with `AUTO_UPDATE_TEST_FILES` |
| `src/test/resources/export/use_cases/portfolio_split_fx_rates.csv` | — | — | stale, no test reads it any more |

### Unexpected changes

- the run wrote `portfolio_split_fx_rates_pip.csv` with the expected currencies, pips, numbers and sources, but
  every timestamp is `2022-12-26T18:23:45+00:00`, although the machine of the run is in Europe/Zurich (`+01:00`)
  - cause: the timestamp has the offset of the browser (`calculator_json.js dataTime`), and the first browser found is
    LibreWolf, which resists fingerprinting and so reports UTC; with Firefox or chromium the same run writes `+01:00`
    and the file differs on another machine or with another browser
  - fix: `headless_browser` starts every browser with `TZ=UTC` (`TIME_ZONE`), so each browser reports UTC and the
    stored file stays valid
- the api fixture `phrase_data_portfolio_split.json` did not change, although the table above expected the
  quotation units in it
  - cause: no test writes it; `phrase_data_ui_tests` only reads it, so the expectation was wrong
  - not changed: the quotation units reach the browser cases through the javascript snapshot
    `portfolio_split_calculator_js.html`, which has them now, and `phrase_data_read_tests` checks them in the walk

## 53. the negative json assert of a stored value

### Request

"see /docs/llm/coding.md and try to fix '1654.4132 ERROR ... but not the stored quantity of the holding (result of
test ... but not the stored quantity of the holding has been null): diff: Both are null'" and add the findings here.

### Findings

- the error is in the test, not in the json of the walk: `json_value_number` gives null for
  `[LISP, original, shares]`, which is the expected result, because the json has only the results of the walk
  (section 50)
- `test_base::assert` turns a null result into `''` and `library::diff_msg('', null)` reports `Both are null` as a
  difference, because `'' == null`; so `assert(..., null)` can never pass
- `test_base::assert_null` is the assert for an expected null

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit_ui/phrase_data_ui_tests.php` ("... but not the stored quantity of the holding") | `$t->assert(..., null)` | `$t->assert_null(...)` | the negative passes for a missing value |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | only the assert of one test changes |

### Unexpected changes

## 54. the download of the tables of the page

### Request

"see /docs/llm/coding.md and do the next issues in pending.md 'portfolio split page compared with its sample' and
remove the tasks already done": the "Download" of task 3, because "Download" and "Import" are each a task of their
own. Decisions of the developer (2026-12-01): one csv file with all detail tables of the page, built by the script from
the page as it is; without javascript the button keeps having no function.

### Findings

- the keyword `calculator download` "exports the tables of the page as a spreadsheet", the sample has the hint
  "Export the portfolio splitting as a spreadsheet" and no function; the portfolio split page has the button on the
  inputs list
- the script already gives "Download FX" as a file of the page (`calculator_json.js downloadNumbers`), but a list
  without a unit box e.g. the inputs gives nothing
- the detail tables of the portfolio split page are "Splitting walk" and "Holdings from the bank report", both in a
  section; `detailCsv` already writes a table as "Copy as CSV" has it, and the cells come from the last calculation,
  so the file has the numbers of the page as it is, e.g. after a changed price of a holding
- the case script records a file instead of the download (`use_case_cases.js CASE_DOWNLOADS`) and presses a button by
  its exact text, so "Download" does not press "Download FX"
- the case reports `portfolio_split_calculator_diff*.md` are all at 0 differences, so the paragraph of the sample in
  `pending.md` is removed; task 6 is removed, because the run wrote `portfolio_split_fx_rates_pip.csv` with
  `DKK,CHF,100,13.04,…`, and its format and decisions move to task 5, which reads the same format

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `calculator_json.js` (`downloadNumbers`, new `detailItems`, `detailData`, `tablesCsv`, from `detailTables`) | a download of a list without a unit box gives nothing | the detail tables of the page in its order as one csv: per table its label, its head and its rows as "Copy as CSV", an empty line between two tables | the download |
| `portfolio_split_calculator_cases.js` (`download_tables`, `download_tables_changed`), `system_views_read_tests.php` (new `assert_tables_download`), `files.php` | — | the file compared with a stored csv, a changed price of a holding in the file, no rates in it | the test |
| `pending.md` | task 6, the paragraph of the sample, "Download" in task 3 | removed, the format of task 6 in task 5 | the tasks done |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/export/use_cases/portfolio_split_tables.csv` (new) | — | the two tables of the page, written by the run with `AUTO_UPDATE_TEST_FILES` | the stored file |
| the time of `system_views_read_tests` | — | longer by two browser cases | a case opens the page again |
| the snapshots and the case reports | — | — | the page links the script, so no snapshot has its code |

### Unexpected changes

## 55. the welcome text of the start page and the explanation of the global problems

### Request

The start page `index.html` shows "Global problems: this is a priority list of the biggest global issues to solve.
…". This text moves to the global problems view (`/http/view.php?m=1&dla=table_chart`) without "Global problems: ",
so starting with "This …", and the start page shows a welcome text instead, e.g. "Welcome to zukunft.com. It could
help to avoid wrong decisions based on structured data. …". Both texts come from the database so that an admin can
change them. Decisions of the developer (2026-12-01): the welcome text is a `config.yaml` entry like the pinned
views and reaches `index.html` by the same process; it is below the logo, and the logo is smaller; the explanation of
the global problems is the config text value of the description of the pinned view "problems" (`docs/todo.md`: "use
for that the 'description' text of 'pinned views' … in config.yaml"), on the top of the view.

### Findings

- `index.html` is a static page written by hand; the test run writes only the blocks between its markers from
  `config.yaml` (`html_base::start_page`, `system_views_read_tests::run_pinned_views`), and `start_page` shows the
  description of a pinned view below the links with its name in front
- the config of `config.yaml` is imported as config values of the system user, which an admin changes on the config
  page; all config values are sent to the frontend (`config_numbers::load_cfg`), so the start view reads the
  description by `$ui_sys->cfg->text_by` with the names `pinned views`, `problems` and `description`
- the start view (`entry_view`) has the components "Word" (the headline) and "spreadsheet" (`calc_sheet`), which
  always shows the table of the global problems (`ui_list::start_list`), so the explanation is put in front of the
  table there; `start_list` itself stays as it is, because the unit snapshots of the start page selections
  (`start_page_ui_tests`) render it without a config
- a version literal is only allowed in `version.txt`, so the welcome text names no version number; the
  signup and login block of the start page already names the version
- the keys of `config.yaml` need a const (`coding_rule_tests::config_yaml_word_triple_tests`), and the config import
  creates the triple `welcome text` like `pinned views`
- the class `logo-section` is also used by the optional pages e.g. `optional/ip_reject.html`, so only the start page
  gets the smaller logo by the additional class `logo-small`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `config.yaml` (`welcome text`, the description of "problems" starting with "This"), `triples.php` (`WELCOME_TEXT`, `PINNED_START_VIEW`), `html_base.php` (`start_page`, `WELCOME_BEGIN` / `_END`, `CLASS_WELCOME_SECTION`), `index.html` (the markers below the logo), `style_html.css` | the descriptions of the pinned views below their links, a big logo | the welcome text below a smaller logo, no descriptions | the start page |
| `ui_list.php` (new `start_intro`, `START_INTRO_NAMES`), `component_exe.php` (`calc_sheet`) | — | the description of the pinned view "problems" as a paragraph above the table | the start view |
| `base_ui_tests.php`, `system_views_read_tests.php` (`run_pinned_views`, `run_start`), `test_base.php` (`welcome_text`), `docs/llm/frontend.md`, `docs/todo.md` | the paragraph of a description on the start page | the welcome text on the start page, the intro on the start view, the todos done removed | the tests and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | the paragraph "Global problems: …" | the welcome text between the new markers, written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |
| `src/test/resources/web/html/views_by_id/start_page/*.html` | — | the paragraph of the explanation above the table | the start view with the config of the database |
| `src/test/resources/unit/word/list.csv`, `unit/triple/list.csv` and the api fixtures with config values | — | the word `welcome` and the triple `welcome text`, the ids of the later config phrases shifted | the new config key |

### Unexpected changes

## 56. the lib tests in the selected test without all_tests

### Request

"see /docs/llm/coding.md and try to fix 'PHP Fatal error: Uncaught Error: Class
"Zukunft\ZukunftCom\test\php\utils\all_tests" not found in …/a_selected_test.php:355'" and add the findings here.

### Findings

- the error comes from section 48: `a_selected_test` runs `new lib_tests()->run(new all_tests())`, which was a
  commented line before; `all_tests.php` is included only by the entry scripts of the full runs (e.g.
  `test/test_unit.php`), not by `test/test_part.php`, and the class files keep the include commented, so the class
  is unknown in the selected run
- `lib_tests::run` asks for `all_tests`, but uses only methods of `test_cleanup` and its parents (`assert`, `file`,
  `json_remove_volatile`, …), as e.g. `math_tests::run` does
- with `new all_tests()` the results of the lib tests would also be counted in another test object than the one of
  the selected run, so they would be missing in its summary

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/unit/lib_tests.php` (`run`, `assert_sql_format`, `assert_json_compact_format`) | `all_tests $t` | `test_cleanup $t` | the lib tests run with any test environment |
| `src/test/php/unit_write/a_selected_test.php` | `new lib_tests()->run(new all_tests())`, the use of `all_tests` | `new lib_tests()->run($this)` | the selected run counts the lib tests |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| — | — | — | `all_tests` extends `test_cleanup`, so the calls of the full runs stay valid |

### Unexpected changes

## 57. the pinned links with their text and the search text on the start page

### Request

"in the index page show the pinned links with the explaining text e.g. 'Global problems - <descrition>' below each
other and below that and above the search field the text from 'search text' from config.yaml". Decision of the
developer (2026-12-01): the text behind a link is its tooltip, because every pinned view has one and the long
description of "Global problems" stays on the start view.

### Findings

- the developer has changed the welcome text to end with "some samples:" and added the key `search text` below
  `startup` in `config.yaml`; a key needs a const (`config_yaml_word_triple_tests`)
- the pinned links are written between their markers below the search field, side by side in one flex row
  (`pinned-section`), so the markers move up between the welcome text and the search field, and the links are one
  line each
- the search text needs its own place directly above the search form, so `index.html` gets a third pair of markers

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `html_base.php` (`start_page`, `SEARCH_TEXT_BEGIN` / `_END`, `CLASS_SEARCH_TEXT_SECTION`), `triples.php` (`SEARCH_TEXT`), `style_html.css` | the links in one row | one line per link with " - " and its tooltip, the search text | the start page |
| `index.html` | the pinned views below the search field | the pinned views below the welcome text, the markers of the search text above the search field | the order of the start page |
| `base_ui_tests.php`, `system_views_read_tests.php` (`run_pinned_views`), `test_base.php` (`search_text`), `docs/llm/frontend.md` | — | the line of a link with its tooltip, the search text | the tests and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | the links side by side | the links with their tooltip and the search text, written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |
| `src/test/resources/unit/word/list.csv`, `unit/triple/list.csv` and the api fixtures with config values | — | the word `search` if new and the triple `search text`, the ids of the later config phrases shifted | the new config key |

### Unexpected changes

## 58. the version of the start page from version.txt

### Request

"is it possible to drop the updated version number to the index page text?" and "yes, including the login line": the
texts of the start page name the version of `version.txt` instead of a version literal.

### Findings

- the welcome text of `config.yaml` names "version 0.0.3" and the hand-written line above signup and login of
  `index.html` "in this version 0.0.3"; a version literal outside `version.txt` is against the pre-commit checklist
  and gets outdated with the next version raise
- the run that writes the texts of the start page has the version as `SYSTEM_MINOR_VERSION`, e.g. 0.0.3 of
  `CODE_VERSION=0.0.3.0`, which also the copy as json of a page uses
- the texts of `config.yaml` are also config values of the database, so the placeholder `{version}` keeps them
  without a version; the run replaces it when it writes the start page
- with the login line the start page has three texts of `startup`, so `start_page` gets them as one list by their
  key instead of one parameter per text

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `config.yaml` (`welcome text` with `{version}`, new `login text`), `triples.php` (`LOGIN_TEXT`), `html_base.php` (`start_page` with the texts by key, `START_TEXTS`, `VERSION_PLACEHOLDER`, `LOGIN_TEXT_BEGIN` / `_END`) | "version 0.0.3" in the texts | `{version}` replaced by `SYSTEM_MINOR_VERSION` | the version of `version.txt` |
| `index.html` | `<p>To be able to change data in this version 0.0.3, please</p>` | the markers of the login text | the login line from `config.yaml` |
| `base_ui_tests.php`, `system_views_read_tests.php` (`run_pinned_views`), `test_base.php` (`start_texts` instead of `welcome_text` and `search_text`), `docs/llm/frontend.md` | — | the version in the texts, no placeholder left | the tests and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | the line above signup and login without markers | the same line written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |
| `src/test/resources/unit/word/list.csv`, `unit/triple/list.csv` and the api fixtures with config values | — | the word `login` if new and the triple `login text`, the ids of the later config phrases shifted | the new config key |

### Unexpected changes

## 59. the tooltip of a pinned link in the line below the link

### Request

"show the tooltip of the pinned links a line below the link and remove the '-'"

### Findings

- each pinned view is a paragraph of its own, with " - " and the tooltip behind the link (`html_base::start_page`,
  `PINNED_TEXT_SEP`); a line break inside the paragraph keeps the link and its tooltip together as one block with the
  gap of the paragraph to the next link
- before, the developer saw the links side by side on `http://localhost/`, because the served copy
  `/var/www/html/index.html` was older than the one of the checkout

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `html_base.php` (`start_page`, `PINNED_TEXT_SEP` removed) | `<a …>Global problems</a> - the global issues …` | `<a …>Global problems</a><br>the global issues …` | the tooltip below the link |
| `base_ui_tests.php`, `docs/llm/frontend.md` | the separator behind the link | the line break below the link | the test and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | the tooltip behind the link | the tooltip below the link, written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |

### Unexpected changes

## 60. the link to the idea and introduction in the welcome text

### Request

"on the index page at '... decisions based on structured data. This early version ...' add a link to
docs/idea_and_intro.md with some explaining text"

### Findings

- `docs/idea_and_intro.md` is shown by `http/docs.php?doc=idea_and_intro` (`markdown::doc_url`, `markdown::DOC_INTRO`),
  which `html_base` already includes
- the welcome text is a config text that `start_text` writes escaped, so a link cannot be part of the text itself;
  like `{version}`, a placeholder `{intro}` marks the place, and the run replaces it by the link
- the text of the link is a config text of its own (`intro link`), so that an admin can change it like the other
  texts of the start page

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `config.yaml` (`{intro}` in `welcome text`, new `intro link`), `triples.php` (`INTRO_LINK` in `START_TEXTS`), `html_base.php` (`start_page`, `start_text`, `INTRO_PLACEHOLDER`) | "… structured data. This early version …" | "… structured data. <a href="/http/docs.php?doc=idea_and_intro">…</a> This early version …" | the link to the idea |
| `base_ui_tests.php`, `docs/llm/frontend.md` | — | the link in the welcome text, no placeholder left | the test and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | the welcome text without a link | with the link, written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |
| `src/test/resources/unit/word/list.csv`, `unit/triple/list.csv` and the api fixtures with config values | — | the words `intro` and `link` if new and the triple `intro link`, the ids of the later config phrases shifted | the new config key |

### Unexpected changes

## 61. the languages in the footer of the start page

### Request

"on the index page at the footer add a line above 'About · Privacy Policy' with the icon for the language menu and
behind that links to the mayor languages in local language e.g. العربية"

### Findings

- the language menu of the navbar (`html_base::navbar`) has the icon `fas fa-globe` (`icons::GLOBE`) and per
  language of the database a link with the url var `q` and the code id, named by the local name (`language_list::
  select_list_item`), e.g. "العربية" of `ar` (`db_code_links/languages.csv`)
- the languages of the database are English, US English, Deutsch, Italiano, Français, Español, 漢語 and العربية;
  US English is a regional variant of English (a code id with "_"), so the major languages are the others
- `index.html` is static and loads no icon font, so the icon needs the stylesheet `external_lib/fontawesome/css/all.css`
  that the php pages load; the static page links the main script with the language, because it has no view of its own

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `html_base.php` (`start_page` with the languages, `LANGUAGES_BEGIN` / `_END`, `CLASS_LANGUAGE_LINKS`), `index.html` (the markers in the footer, the icon font), `style_html.css` | the footer with About and Privacy Policy | a line above with the globe and a link per major language by its local name | the languages |
| `test_base.php` (`start_languages`), `system_views_read_tests.php` (`run_pinned_views`), `base_ui_tests.php`, `docs/llm/frontend.md` | — | the major languages of the database, the line in the footer | the tests and the docs |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `index.html` | — | the line of the languages, written by the run with `AUTO_UPDATE_TEST_FILES` | the start page |

### Unexpected changes

## 62. the explanation of the global problems below their title

### Request

"on http://localhost/http/view.php?m=1&dla=table_chart the text 'This is a priority list of the biggest global
issues ...' should be below the title 'global problems'"

### Findings

- the served page shows the explanation (section 55) above the title, because the title "global problems" is not
  the component "Word" of the start view but the header of the table (`value_list::table_header`, centred by
  `html_base::div_center`), which `start_list` returns together with the table; the explanation was put in front of
  the whole output of `start_list` (`component_exe`)
- the header is added in `value_list::table_by_related_columns` and, for the charts without the table, in
  `ui_list::table_with_related_columns` by `table_header_by_related_columns`, so the explanation is handed down to
  these two places

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `component_exe.php`, `ui_list.php` (`start_list`, `table_with_related_columns` with `$intro_html`) | the explanation in front of the output of `start_list` | the explanation handed to the table | the place below the title |
| `value_list.php` (`table_by_related_columns` with `$intro_html`) | header and table | header, explanation and table | the explanation below the title |
| `start_page_ui_tests.php` | — | the explanation between the title and the table, also with the charts only | the test |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/views_by_id/start_page/*.html` | the paragraph above the title | the paragraph below the title | the start view with the config of the database |

### Unexpected changes

## 63. the selected test updates the start view of the pod

### Request

"activate in test_part.php also the parts needed to update e.g. http://localhost/http/view.php?m=1&dla=table_chart"

### Findings

- the start view of the pod reads the explanation from the config of the database, so `config.yaml` must be imported
  again (`import_file::import_config_yaml`, which also drops the cached config); the block is in `a_selected_test`,
  but commented
- the pod keeps the rendered pages in `db_cache_page`, so the start view shows the new explanation only after these
  pages are removed (`db_cache_page::del_all`, as the clear cache action of the admin does)
- the views of the tests are rendered with an empty frontend config for stable snapshots (`test_lib::ui_test_cache`,
  `a_selected_test`), so the check of section 55 in `run_start`, which read the explanation by `$ui_sys->cfg`, can
  never pass; it reads the config of the database by `config_numbers` instead
- the snapshots of `run_start` stay without the explanation for the same reason; the page of the pod is checked by
  `localhost_ui_tests::run_start_page` (`SELECTED_START_PAGE`), which stays off

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `a_selected_test.php` | the import of `config.yaml` and `run_start` commented | the import, the removal of the cached pages and `run_start` active | the start view of the pod |
| `system_views_read_tests.php` (`run_start`) | the explanation of `$ui_sys->cfg` | the explanation of the config of the database | a check that can pass |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the database of the developer | — | the config values of `config.yaml` e.g. the description starting with "This", no cached page | the import and the cache |
| `src/test/resources/web/html/views_by_id/start_page/*.html` | — | — | the views of the tests have no config, so no explanation |

### Unexpected changes

## 64. the start view snapshots with the explanation and the start page without texts

### Request

"activate also SELECTED_START_PAGE and fix that the start view snapshots in views_by_id/start_page/ stay without the
explanation, because the views are rendered without a config. My section 62 expected them to change and if in
config.yaml the 'welcome text', 'intro link' and 'search text' is empty the start page should be shown as before with
the pinned links below the search field and without the tooltip written. create a test for this case."

### Findings

- `views_by_id/start_page/` has three snapshots: `1_start_page.html` and `1_start_page_more.html` are rendered by
  `system_view_ui_tests::assert_views_by_id` without a database, `1_start_page_details.html` is fetched from the pod
  by `localhost_ui_tests::run_start_page` (`SELECTED_START_PAGE`)
- the start view reads the explanation from `$ui_sys->cfg`, which is an empty `config_ui` in the unit test
  (`test_lib::ui_test_cache`); the other unit ui tests set a config of one value for a test the same way
  (`base_ui_tests` for the font with `test_values::value_list_config_text`), so the two start view renders get a
  config with only the description of the pinned start view of `config.yaml` and the other views keep the empty one
- the views of `run_start` are rendered the same way, so they get the description of the database config the check
  above them has read
- the pod snapshot shows the explanation once the PHP changes are synced to `/var/www/html`, because the selected
  test imports `config.yaml` again and removes the cached pages (section 63)
- the first start page linked the pinned views in one row below the search field with the tooltip only as the
  title of the link (`git show HEAD:index.html`); without the welcome text, the intro link and the search text the
  links are written there again, which needs a second pair of markers below the search field in `index.html`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `html_base.php` (`start_page`), `index.html`, `style_html.css` | the pinned views always above the search field with the tooltip below each link | without the three texts the links in one row below the search field, the tooltip only as the title | the start page as before without texts |
| `system_view_ui_tests.php`, `system_views_read_tests.php` (`run_start`), `test_values.php` | the start views rendered with an empty config | with a config of the explanation | the start view snapshots with the explanation |
| `a_selected_test.php`, `base_ui_tests.php` | `SELECTED_START_PAGE` false; no test without texts | true; a test of the start page without texts | the pod snapshot and the new case |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `views_by_id/start_page/1_start_page.html`, `1_start_page_more.html`, `1_start_page_details.html` | the title, then the table | the title, the explanation, then the table | the start view with the explanation (the details only after the sync of `/var/www/html`) |
| the snapshots of `run_start` (`views_by_object/triple/entry_view_triple_170*.html`) | the same | the same | the same |
| `index.html` | — | the empty block of the pinned links below the search field | the texts of `config.yaml` are set |

### Unexpected changes

## 65. the backfire effect in the full load

### Request

"add src/test/resources/import/backfire_effect.json to the full load files"

### Findings

- `test/test_full_load.php` (and `test/test_re_pin.php`) import the sample files of
  `test_files::TEST_DATA_FILES_NOT_REVIEWED` by `all_unit_write_tests::import_test_data`; the consts of these files
  are in the block "json files with sample data that only the full load … imports" of `src/test/php/const/files.php`
- a file appended at the end of the list shifts no id that a test pins; the file is valid json
- `coding_rule_tests` checks that a load list names every json file, so the new file needs this entry anyway

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/const/files.php` | — | `IMPORT_BACKFIRE_EFFECT` and its entry at the end of `TEST_DATA_FILES_NOT_REVIEWED` | the backfire effect in the full load |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the database after `test_full_load.php` | — | the words, triples and values of `backfire_effect.json` | the import |

### Unexpected changes

## 66. the object name exceptions doc after the start view config

### Request

"see /docs/llm/coding.md and try to fix '006.4323 ERROR check that the object name exceptions doc is updated:
diff: 13280//+, $start_cfg//, …' if needed and if yes add the findings to docs/llm/log"

### Findings

- `docs/code_object_name_exceptions.md` is generated by `coding_rule_tests::php_class_name_check` from every
  `$var = new <class>`; the error reports that the generated text differs from the file, which the run has
  rewritten (`AUTO_UPDATE_TEST_FILES`), so the next run passes without a change
- two names of sections 63 and 64 changed the doc:
  - `config_numbers: $db_cfg` (`system_views_read_tests::run_start`): `config_numbers` has the suggested var name
    `$cfg`, so this is a real deviation; `$cfg` was taken by the view context of `run_start`, so the check of the
    database config moves into its own function `assert_start_intro`, where the config is `$cfg`
  - `config: … $start_cfg …` (`system_view_ui_tests::assert_views_by_id`): the frontend `config` has no suggested
    var name, so every name of it is listed in the second section; this entry is a report and no deviation, so the
    name stays
- the doc is not edited by hand; the next run removes the line `config_numbers: $db_cfg` again, so it reports this
  check once more and then passes

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `system_views_read_tests.php` | the check of the database config in `run_start` with `$db_cfg` | the check in `assert_start_intro` with `$cfg` | the suggested var name of `config_numbers` |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `docs/code_object_name_exceptions.md` | `config_numbers: $db_cfg` | — | the deviation is gone; written by the next run |

### Unexpected changes

## 67. the import of the holdings of a bank report on the portfolio split page

### Request

"see /docs/llm/coding.md and do the next issue in pending.md within '## Calculator editor ### portfolio split page
compared with its sample' and remove the issues already done from pending.md": the "Import" of task 3. Decisions of
the developer (2026-12-02):
- the file is one of the bank report formats: the csv of the bank (e.g.
  `src/test/resources/import/portfolio_csv/bank_positions_portfolio_split.csv`) or a zukunft.com json (e.g.
  `bank_positions_portfolio_split.json`, which `convert_portfolio_csv` makes of it)
- like "Import FX": the script changes the page only, nothing is written until "Save"; without javascript the button
  has no function
- a position of the file that the page does not have gets a row, a holding that the file does not have is removed
- the full test.php has passed `assert_tables_download`, so the note "can be deleted after next full test.php" and the
  sentence on "Download" are removed from `pending.md`

### Findings

- the holdings are the rows of the detail table "Holdings from the bank report" with the number fields of the
  columns "Quantity", "Price" and "Round lot" (`calculator editable`, `calculator_json.js inputCell`); a changed field
  calculates the walk again (`applyInput`, `redrawResults`)
- the bank csv names the columns like the page ("Quantity", "Price") and the position by the ticker ("Instrument"),
  which is the name of the row phrase e.g. `LISP`; a bond price is in percent like the field of the page shows it; the
  csv has no round lot
- the zukunft.com json has a value per number with the stored number e.g. `["LISP", "shares", "original"]` with 10 and
  `["ConfedBond30", "bond price", "percent"]` with 1.005, so a value is found by the row phrase and the phrase of the
  column or one of its kinds, as the page finds the cell (`detailCell`)
- a new row needs a new holding in the model of the page: a word, its is a and is part of triples, its place in the
  walk (`is follower of`, ranked by the lot value) and the results of its row, and the save needs a var for a new word
  and triple, which task 5 needs for a new currency too; so this step changes the numbers of the holdings that the page
  has and names the positions that differ, and the add and the remove of a row and their save are the next steps of
  task 3 in `pending.md`
- reading a file is asynchronous, but `use_case_cases.js` runs a case on load and then writes its result, so the page
  applies a file by an event with the name and the text of the file; the button reads the file and sends the event,
  and a case sends the same event with the text of the case
- "Import FX" is a file import button of the list with the rates (a list with a unit box), which is task 5, so only
  the import of a list without a unit box reads a file
- the texts of the page come from the server (`system_page::CALC_PAGE_TEXT_IDS`), so the two new texts of the
  positions that differ are messages with an english and a german translation
- a scratch check of the csv part with copies of `csvCells` and the head search: the bank csv has the separator ",",
  the positions in the column "Instrument" and e.g. `ConfedBond30` with the price 100.5; the csv of "Download" is
  found too (";", the table "Holdings from the bank report"), but it has the stored ratio 1.005 of a bond price, which
  the import reads as 1.005 %, so a "Download" file is no bank report yet (open point in `pending.md`)
- `calculator_editor.js` has a global `importFile`, so the function of the case script is `importCaseFile`

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `calculator_json.js`, `use_case_cases.js`, `portfolio_split_calculator_cases.js` | "Import" without a function | the button reads a bank csv or a zukunft.com json, changes the numbers of the holdings and names the positions that differ; a case can import a text | the import of task 3 |
| `messages.php`, `system_page.php`, `en.yaml`, `de.yaml`, `docs/json_structure.md` | — | the texts of the positions that are only in the file or only on the page | the report of the import |
| `system_views_read_tests.php`, `files.php`, `docs/llm/pending.md` | — | `assert_holdings_import` with a csv and a json case; the done notes removed and the next steps of the import | a test and the plan |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/*_js.html` and the other pages with the settings of the calculator script | — | the two texts in the settings | `CALC_PAGE_TEXT_IDS` |
| the case reports `portfolio_split_calculator_diff*.md` | — | — | the import attribute is set by the script and the compare reads no attribute of a button |

### Unexpected changes
