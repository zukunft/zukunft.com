# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 32.92 | 711.52 |
| - calc page build (ms) |  | 690.20 |
| test call of the page load (ms) | 43.86 | 723.04 |
| test call of the edits (ms) | 377.86 | 4633.03 |
| test call of the parts of an edit (ms) | 87.24 | 3427.63 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.78 | 658.90 | 44.6 |
| JPY | 14.50 | 200.58 | 13.8 |
| Target weight first child | 15.07 | 199.74 | 13.3 |
| EUR | 12.45 | 198.14 | 15.9 |
| Target weight second child | 14.30 | 196.52 | 13.7 |
| DKK | 12.18 | 196.48 | 16.1 |
| GBP | 13.39 | 193.12 | 14.4 |
| Portfolio currency | 14.20 | 0.01 | 0.0 |
| mean | 13.86 | 230.44 | 16.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1034.68 |
| calc result panel | step | 2.00 | 636.96 |
| calc read only fields | step | 2.00 | 1.02 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 649.52 |
| hasAll | function | 4321659.00 | 357.64 |
| generalEntry | function | 1348.00 | 233.10 |
| searchCellCandidates | function | 491.00 | 80.24 |
| withKinds | function | 105798.00 | 71.00 |
| decimalsOf | function | 2436.00 | 43.68 |
| searchListEntries | function | 103.00 | 33.10 |
| hasAllKinds | function | 105798.00 | 24.12 |
| followTriples | function | 34552.00 | 20.60 |
| followerLinks | function | 352.00 | 20.16 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.69 |
| set innerHTML | html | 12.00 | 1.41 |
| renderWalk | function | 2.00 | 0.38 |
| renderChart | function | 2.00 | 0.28 |
| split | function | 2.00 | 0.25 |
| num | function | 240.00 | 0.18 |
| fmtQty | function | 336.00 | 0.12 |
| syncInputs | function | 2.00 | 0.11 |
| renderSummary | function | 2.00 | 0.10 |
| renderCheck | function | 2.00 | 0.08 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
