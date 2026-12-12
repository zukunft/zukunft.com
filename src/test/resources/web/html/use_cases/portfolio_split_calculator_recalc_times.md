# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 30.74 | 701.80 |
| - calc page build (ms) |  | 674.22 |
| test call of the page load (ms) | 42.76 | 712.81 |
| test call of the edits (ms) | 349.04 | 4409.15 |
| test call of the parts of an edit (ms) | 85.76 | 3851.31 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 12.26 | 616.88 | 50.3 |
| EUR | 11.78 | 314.88 | 26.7 |
| DKK | 12.44 | 265.78 | 21.4 |
| Target weight second child | 11.99 | 205.24 | 17.1 |
| Target weight first child | 11.85 | 204.32 | 17.2 |
| Portfolio currency | 12.10 | 0.02 | 0.0 |
| mean | 12.07 | 267.85 | 22.2 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1100.30 |
| calc result panel | step | 2.00 | 605.54 |
| calc read only fields | step | 2.00 | 0.98 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 695.86 |
| hasAll | function | 4321659.00 | 362.66 |
| generalEntry | function | 1348.00 | 217.84 |
| searchCellCandidates | function | 491.00 | 79.88 |
| withKinds | function | 105798.00 | 71.66 |
| decimalsOf | function | 2436.00 | 41.28 |
| searchListEntries | function | 103.00 | 31.52 |
| hasAllKinds | function | 105798.00 | 28.08 |
| followerLinks | function | 352.00 | 22.14 |
| followTriples | function | 34552.00 | 21.10 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.06 |
| set innerHTML | html | 12.00 | 1.40 |
| renderChart | function | 2.00 | 0.44 |
| renderWalk | function | 2.00 | 0.32 |
| split | function | 2.00 | 0.25 |
| renderSummary | function | 2.00 | 0.21 |
| num | function | 240.00 | 0.17 |
| fmtQty | function | 336.00 | 0.13 |
| syncInputs | function | 2.00 | 0.11 |
| renderCheck | function | 2.00 | 0.10 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
