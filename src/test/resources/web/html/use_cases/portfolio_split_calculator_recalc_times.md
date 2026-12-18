# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 42.88 | 675.82 |
| - calc page build (ms) |  | 646.94 |
| test call of the page load (ms) | 58.29 | 690.88 |
| test call of the edits (ms) | 389.32 | 4389.78 |
| test call of the parts of an edit (ms) | 82.83 | 3184.44 |
| fields measured | 10 | 7 |
| fields not measured | 112 | 122 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.84 | 699.96 | 47.2 |
| Target weight second child | 14.52 | 222.78 | 15.3 |
| Target weight first child | 14.17 | 221.04 | 15.6 |
| GBP | 15.49 | 208.00 | 13.4 |
| DKK | 11.86 | 205.98 | 17.4 |
| EUR | 14.67 | 199.90 | 13.6 |
| Portfolio currency | 14.27 | 0.01 | 0.0 |
| mean | 14.26 | 251.10 | 17.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 951.72 |
| calc result panel | step | 2.00 | 553.76 |
| calc read only fields | step | 2.00 | 0.90 |
| calc warnings | step | 2.00 | 0.80 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 600.48 |
| hasAll | function | 4321659.00 | 322.56 |
| generalEntry | function | 1348.00 | 200.90 |
| searchCellCandidates | function | 491.00 | 72.36 |
| withKinds | function | 105798.00 | 62.02 |
| decimalsOf | function | 2436.00 | 37.42 |
| searchListEntries | function | 103.00 | 28.18 |
| hasAllKinds | function | 105798.00 | 25.06 |
| followerLinks | function | 352.00 | 18.76 |
| followTriples | function | 34552.00 | 18.08 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.04 |
| set innerHTML | html | 12.00 | 1.37 |
| renderChart | function | 2.00 | 0.38 |
| renderWalk | function | 2.00 | 0.32 |
| split | function | 2.00 | 0.21 |
| num | function | 240.00 | 0.13 |
| syncInputs | function | 2.00 | 0.10 |
| renderSummary | function | 2.00 | 0.10 |
| fmtQty | function | 336.00 | 0.10 |
| totals | function | 2.00 | 0.07 |

## Measured fields of only one page (3)

- sample: USD
- sample: JPY
- sample: SEK
