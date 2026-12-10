# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 38.64 | 689.98 |
| - calc page build (ms) |  | 669.58 |
| test call of the page load (ms) | 49.52 | 705.35 |
| test call of the edits (ms) | 357.07 | 4428.31 |
| test call of the parts of an edit (ms) | 87.03 | 3110.89 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 13.91 | 601.00 | 43.2 |
| Target weight first child | 11.84 | 208.58 | 17.6 |
| Target weight second child | 13.23 | 204.90 | 15.5 |
| DKK | 13.40 | 197.18 | 14.7 |
| JPY | 10.79 | 186.46 | 17.3 |
| GBP | 11.24 | 184.78 | 16.4 |
| EUR | 12.79 | 184.36 | 14.4 |
| Portfolio currency | 13.46 | 0.01 | 0.0 |
| mean | 12.58 | 220.91 | 17.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1026.50 |
| calc result panel | step | 2.00 | 575.92 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.58 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 647.62 |
| hasAll | function | 4321659.00 | 340.36 |
| generalEntry | function | 1348.00 | 209.32 |
| searchCellCandidates | function | 491.00 | 79.28 |
| withKinds | function | 105798.00 | 68.54 |
| decimalsOf | function | 2436.00 | 38.20 |
| searchListEntries | function | 103.00 | 31.10 |
| hasAllKinds | function | 105798.00 | 24.52 |
| followerLinks | function | 352.00 | 19.56 |
| followTriples | function | 34552.00 | 18.82 |

## Most time consuming parts of the sample by an edit of Walk order

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.43 |
| set innerHTML | html | 12.00 | 1.41 |
| renderWalk | function | 2.00 | 0.31 |
| renderChart | function | 2.00 | 0.20 |
| split | function | 2.00 | 0.19 |
| num | function | 240.00 | 0.15 |
| fmtQty | function | 336.00 | 0.15 |
| syncInputs | function | 2.00 | 0.13 |
| renderSummary | function | 2.00 | 0.10 |
| renderCheck | function | 2.00 | 0.08 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
