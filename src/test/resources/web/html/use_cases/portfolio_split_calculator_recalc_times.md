# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 40.30 | 614.10 |
| - calc page build (ms) |  | 586.46 |
| test call of the page load (ms) | 52.07 | 628.43 |
| test call of the edits (ms) | 380.07 | 5033.12 |
| test call of the parts of an edit (ms) | 103.92 | 3956.26 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 11.89 | 642.34 | 54.0 |
| JPY | 10.91 | 395.06 | 36.2 |
| Target weight second child | 11.95 | 216.72 | 18.1 |
| DKK | 11.78 | 215.32 | 18.3 |
| Target weight first child | 11.94 | 214.94 | 18.0 |
| EUR | 11.80 | 194.24 | 16.5 |
| GBP | 11.27 | 184.08 | 16.3 |
| Portfolio currency | 11.60 | 0.01 | 0.0 |
| mean | 11.64 | 257.84 | 22.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1205.74 |
| calc result panel | step | 2.00 | 585.84 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.58 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 757.54 |
| hasAll | function | 4321659.00 | 369.90 |
| generalEntry | function | 1348.00 | 211.98 |
| withKinds | function | 105798.00 | 79.82 |
| searchCellCandidates | function | 491.00 | 77.60 |
| decimalsOf | function | 2436.00 | 39.00 |
| searchListEntries | function | 103.00 | 35.34 |
| hasAllKinds | function | 105798.00 | 27.88 |
| followerLinks | function | 352.00 | 25.92 |
| followTriples | function | 34552.00 | 22.92 |

## Most time consuming parts of the sample by an edit of USD

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.67 |
| set innerHTML | html | 12.00 | 1.32 |
| renderWalk | function | 2.00 | 0.49 |
| renderChart | function | 2.00 | 0.21 |
| split | function | 2.00 | 0.19 |
| num | function | 240.00 | 0.15 |
| renderSummary | function | 2.00 | 0.13 |
| fmtQty | function | 336.00 | 0.13 |
| syncInputs | function | 2.00 | 0.11 |
| totals | function | 2.00 | 0.06 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
