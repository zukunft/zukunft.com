# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 50.66 | 831.78 |
| - calc page build (ms) |  | 806.04 |
| test call of the page load (ms) | 62.74 | 852.49 |
| test call of the edits (ms) | 432.59 | 4658.45 |
| test call of the parts of an edit (ms) | 89.23 | 4007.59 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 17.83 | 804.90 | 45.1 |
| EUR | 14.48 | 262.34 | 18.1 |
| DKK | 14.39 | 257.14 | 17.9 |
| Target weight first child | 16.74 | 242.46 | 14.5 |
| Target weight second child | 17.66 | 239.82 | 13.6 |
| Portfolio currency | 15.70 | 0.01 | 0.0 |
| mean | 16.13 | 301.11 | 18.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1227.70 |
| calc result panel | step | 2.00 | 716.06 |
| calc read only fields | step | 2.00 | 0.98 |
| calc warnings | step | 2.00 | 0.58 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 779.58 |
| hasAll | function | 4321659.00 | 406.06 |
| generalEntry | function | 1348.00 | 257.68 |
| searchCellCandidates | function | 491.00 | 91.44 |
| withKinds | function | 105798.00 | 81.76 |
| decimalsOf | function | 2436.00 | 50.12 |
| searchListEntries | function | 103.00 | 36.12 |
| hasAllKinds | function | 105798.00 | 30.50 |
| followerLinks | function | 352.00 | 24.90 |
| followTriples | function | 34552.00 | 24.66 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 10.16 |
| set innerHTML | html | 12.00 | 1.72 |
| renderWalk | function | 2.00 | 0.54 |
| renderChart | function | 2.00 | 0.36 |
| split | function | 2.00 | 0.25 |
| syncInputs | function | 2.00 | 0.17 |
| num | function | 240.00 | 0.14 |
| fmtQty | function | 336.00 | 0.10 |
| totals | function | 2.00 | 0.09 |
| renderSummary | function | 2.00 | 0.08 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
