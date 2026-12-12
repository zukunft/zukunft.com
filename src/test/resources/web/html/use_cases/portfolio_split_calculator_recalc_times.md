# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 33.60 | 1305.64 |
| - calc page build (ms) |  | 1238.76 |
| test call of the page load (ms) | 46.39 | 1339.77 |
| test call of the edits (ms) | 380.58 | 4703.54 |
| test call of the parts of an edit (ms) | 108.82 | 3422.36 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 13.47 | 841.60 | 62.5 |
| Target weight first child | 12.31 | 301.28 | 24.5 |
| Target weight second child | 13.78 | 267.16 | 19.4 |
| EUR | 15.77 | 213.72 | 13.6 |
| DKK | 13.50 | 206.52 | 15.3 |
| Portfolio currency | 17.12 | 0.01 | 0.0 |
| mean | 14.33 | 305.05 | 21.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1036.18 |
| calc result panel | step | 2.00 | 615.04 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 655.16 |
| hasAll | function | 4321659.00 | 348.78 |
| generalEntry | function | 1348.00 | 224.84 |
| searchCellCandidates | function | 491.00 | 82.14 |
| withKinds | function | 105798.00 | 71.16 |
| decimalsOf | function | 2436.00 | 42.16 |
| searchListEntries | function | 103.00 | 30.92 |
| hasAllKinds | function | 105798.00 | 25.40 |
| followTriples | function | 34552.00 | 19.88 |
| followerLinks | function | 352.00 | 19.66 |

## Most time consuming parts of the sample by an edit of Portfolio currency

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 21.24 |
| set innerHTML | html | 12.00 | 4.36 |
| renderWalk | function | 2.00 | 1.22 |
| renderChart | function | 2.00 | 1.06 |
| split | function | 2.00 | 0.56 |
| renderSummary | function | 2.00 | 0.42 |
| syncInputs | function | 2.00 | 0.40 |
| num | function | 240.00 | 0.30 |
| fmtQty | function | 336.00 | 0.26 |
| totals | function | 2.00 | 0.22 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
