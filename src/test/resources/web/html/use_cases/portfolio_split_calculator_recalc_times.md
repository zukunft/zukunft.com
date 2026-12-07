# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 34.02 | 682.72 |
| - calc page build (ms) |  | 659.56 |
| test call of the page load (ms) | 45.11 | 697.56 |
| test call of the edits (ms) | 363.15 | 4337.75 |
| test call of the parts of an edit (ms) | 91.74 | 3584.20 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.38 | 792.74 | 55.1 |
| EUR | 12.00 | 244.78 | 20.4 |
| DKK | 12.25 | 236.50 | 19.3 |
| Target weight first child | 14.43 | 207.24 | 14.4 |
| Target weight second child | 14.28 | 184.96 | 13.0 |
| Portfolio currency | 13.00 | 0.02 | 0.0 |
| mean | 13.39 | 277.71 | 20.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 975.40 |
| calc result panel | step | 2.00 | 531.66 |
| calc read only fields | step | 2.00 | 0.82 |
| calc warnings | step | 2.00 | 0.56 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 616.12 |
| hasAll | function | 4321659.00 | 319.84 |
| generalEntry | function | 1348.00 | 191.48 |
| searchCellCandidates | function | 491.00 | 70.18 |
| withKinds | function | 105798.00 | 62.52 |
| decimalsOf | function | 2436.00 | 35.50 |
| searchListEntries | function | 103.00 | 29.08 |
| hasAllKinds | function | 105798.00 | 23.96 |
| followerLinks | function | 352.00 | 20.50 |
| followTriples | function | 34552.00 | 18.50 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.22 |
| set innerHTML | html | 12.00 | 1.66 |
| renderWalk | function | 2.00 | 0.43 |
| renderChart | function | 2.00 | 0.34 |
| num | function | 240.00 | 0.23 |
| split | function | 2.00 | 0.20 |
| renderSummary | function | 2.00 | 0.16 |
| fmtQty | function | 336.00 | 0.13 |
| totals | function | 2.00 | 0.08 |
| syncInputs | function | 2.00 | 0.08 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
