# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 58.04 | 1116.28 |
| - calc page build (ms) |  | 1085.88 |
| test call of the page load (ms) | 83.41 | 1135.54 |
| test call of the edits (ms) | 666.14 | 4848.34 |
| test call of the parts of an edit (ms) | 89.46 | 4920.05 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 25.84 | 1047.28 | 40.5 |
| Target weight first child | 23.52 | 419.52 | 17.8 |
| Target weight second child | 25.92 | 336.56 | 13.0 |
| mean | 25.09 | 601.12 | 24.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1533.68 |
| calc result panel | step | 2.00 | 878.38 |
| calc read only fields | step | 2.00 | 1.08 |
| calc warnings | step | 2.00 | 0.84 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 975.42 |
| hasAll | function | 4342549.00 | 499.22 |
| generalEntry | function | 1348.00 | 305.58 |
| searchCellCandidates | function | 491.00 | 109.58 |
| withKinds | function | 106210.00 | 103.54 |
| decimalsOf | function | 2436.00 | 71.88 |
| searchListEntries | function | 103.00 | 44.22 |
| followerLinks | function | 352.00 | 37.06 |
| hasAllKinds | function | 106210.00 | 35.20 |
| followTriples | function | 34552.00 | 30.94 |

## Most time consuming parts of the sample by an edit of EUR

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.72 |
| set innerHTML | html | 12.00 | 2.36 |
| renderWalk | function | 2.00 | 0.62 |
| renderChart | function | 2.00 | 0.56 |
| split | function | 2.00 | 0.40 |
| syncInputs | function | 2.00 | 0.26 |
| fmtQty | function | 336.00 | 0.22 |
| num | function | 240.00 | 0.18 |
| renderSummary | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.10 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
