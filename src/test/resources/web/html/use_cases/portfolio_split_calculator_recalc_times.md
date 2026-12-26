# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 45.80 | 1248.44 |
| - calc page build (ms) |  | 1216.80 |
| test call of the page load (ms) | 69.73 | 1267.28 |
| test call of the edits (ms) | 510.88 | 5296.43 |
| test call of the parts of an edit (ms) | 85.21 | 4914.34 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 19.93 | 1057.06 | 53.0 |
| Target weight first child | 19.05 | 442.26 | 23.2 |
| Target weight second child | 19.53 | 364.00 | 18.6 |
| mean | 19.50 | 621.11 | 31.8 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1534.60 |
| calc result panel | step | 2.00 | 863.10 |
| calc read only fields | step | 2.00 | 1.06 |
| calc warnings | step | 2.00 | 0.86 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 973.52 |
| hasAll | function | 4342549.00 | 500.26 |
| generalEntry | function | 1348.00 | 296.64 |
| searchCellCandidates | function | 491.00 | 109.60 |
| withKinds | function | 106210.00 | 106.52 |
| decimalsOf | function | 2436.00 | 67.80 |
| searchListEntries | function | 103.00 | 44.58 |
| followerLinks | function | 352.00 | 37.36 |
| hasAllKinds | function | 106210.00 | 33.04 |
| followTriples | function | 34552.00 | 30.68 |

## Most time consuming parts of the sample by an edit of EUR

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 15.06 |
| set innerHTML | html | 12.00 | 2.42 |
| renderWalk | function | 2.00 | 0.66 |
| renderChart | function | 2.00 | 0.56 |
| split | function | 2.00 | 0.34 |
| renderSummary | function | 2.00 | 0.28 |
| num | function | 240.00 | 0.24 |
| syncInputs | function | 2.00 | 0.18 |
| renderCheck | function | 2.00 | 0.16 |
| fmtQty | function | 336.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
