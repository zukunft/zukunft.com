# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 72.48 | 983.36 |
| - calc page build (ms) |  | 951.60 |
| test call of the page load (ms) | 103.88 | 1002.86 |
| test call of the edits (ms) | 612.98 | 4626.96 |
| test call of the parts of an edit (ms) | 111.57 | 3459.36 |
| fields measured | 10 | 5 |
| fields not measured | 112 | 124 |

## Time of an edit (5 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 18.48 | 903.48 | 48.9 |
| Target weight second child | 22.44 | 305.84 | 13.6 |
| Target weight first child | 28.76 | 283.34 | 9.9 |
| DKK | 20.65 | 259.44 | 12.6 |
| Portfolio currency | 22.20 | 0.01 | 0.0 |
| mean | 22.51 | 350.42 | 15.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1033.30 |
| calc result panel | step | 2.00 | 591.70 |
| calc read only fields | step | 2.00 | 0.80 |
| calc warnings | step | 2.00 | 0.60 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 651.12 |
| hasAll | function | 4321659.00 | 343.20 |
| generalEntry | function | 1348.00 | 216.08 |
| searchCellCandidates | function | 491.00 | 77.98 |
| withKinds | function | 105798.00 | 68.78 |
| decimalsOf | function | 2436.00 | 42.66 |
| searchListEntries | function | 103.00 | 30.54 |
| hasAllKinds | function | 105798.00 | 24.28 |
| followerLinks | function | 352.00 | 21.10 |
| followTriples | function | 34552.00 | 20.28 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 10.71 |
| set innerHTML | html | 12.00 | 1.78 |
| renderWalk | function | 2.00 | 0.38 |
| split | function | 2.00 | 0.37 |
| renderChart | function | 2.00 | 0.32 |
| num | function | 240.00 | 0.22 |
| fmtQty | function | 336.00 | 0.15 |
| syncInputs | function | 2.00 | 0.13 |
| renderSummary | function | 2.00 | 0.13 |
| totals | function | 2.00 | 0.08 |

## Measured fields of only one page (5)

- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
