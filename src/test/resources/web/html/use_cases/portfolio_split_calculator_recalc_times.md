# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 36.26 | 752.90 |
| - calc page build (ms) |  | 729.68 |
| test call of the page load (ms) | 48.51 | 766.63 |
| test call of the edits (ms) | 396.85 | 4823.84 |
| test call of the parts of an edit (ms) | 94.50 | 3658.94 |
| fields measured | 10 | 5 |
| fields not measured | 112 | 124 |

## Time of an edit (5 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.51 | 907.32 | 62.5 |
| Target weight second child | 14.84 | 294.14 | 19.8 |
| DKK | 14.57 | 289.26 | 19.9 |
| Target weight first child | 15.09 | 285.46 | 18.9 |
| Portfolio currency | 16.95 | 0.01 | 0.0 |
| mean | 15.19 | 355.24 | 23.4 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1097.80 |
| calc result panel | step | 2.00 | 628.62 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.64 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 696.84 |
| hasAll | function | 4342549.00 | 362.10 |
| generalEntry | function | 1348.00 | 227.24 |
| searchCellCandidates | function | 491.00 | 89.88 |
| withKinds | function | 106210.00 | 70.12 |
| decimalsOf | function | 2436.00 | 42.54 |
| searchListEntries | function | 103.00 | 31.92 |
| hasAllKinds | function | 106210.00 | 26.56 |
| followerLinks | function | 352.00 | 22.88 |
| followTriples | function | 34552.00 | 21.56 |

## Most time consuming parts of the sample by an edit of Portfolio currency

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.05 |
| set innerHTML | html | 12.00 | 1.44 |
| renderWalk | function | 2.00 | 0.31 |
| renderChart | function | 2.00 | 0.30 |
| split | function | 2.00 | 0.30 |
| renderSummary | function | 2.00 | 0.17 |
| fmtQty | function | 336.00 | 0.17 |
| syncInputs | function | 2.00 | 0.14 |
| num | function | 240.00 | 0.13 |
| totals | function | 2.00 | 0.08 |

## Measured fields of only one page (5)

- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
