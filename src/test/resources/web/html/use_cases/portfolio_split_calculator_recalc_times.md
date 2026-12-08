# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 36.86 | 827.70 |
| - calc page build (ms) |  | 792.12 |
| test call of the page load (ms) | 48.14 | 848.44 |
| test call of the edits (ms) | 607.24 | 4725.72 |
| test call of the parts of an edit (ms) | 116.09 | 3136.85 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 27.76 | 670.56 | 24.2 |
| Target weight second child | 30.76 | 217.62 | 7.1 |
| Target weight first child | 29.46 | 213.44 | 7.2 |
| DKK | 21.68 | 210.30 | 9.7 |
| GBP | 26.14 | 204.36 | 7.8 |
| JPY | 17.57 | 199.68 | 11.4 |
| EUR | 27.32 | 188.70 | 6.9 |
| Portfolio currency | 30.92 | 0.01 | 0.0 |
| mean | 26.45 | 238.08 | 9.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 975.32 |
| calc result panel | step | 2.00 | 541.04 |
| calc read only fields | step | 2.00 | 0.82 |
| calc warnings | step | 2.00 | 0.52 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 620.80 |
| hasAll | function | 4321659.00 | 316.04 |
| generalEntry | function | 1348.00 | 196.34 |
| searchCellCandidates | function | 491.00 | 73.40 |
| withKinds | function | 105798.00 | 64.22 |
| decimalsOf | function | 2436.00 | 36.92 |
| searchListEntries | function | 103.00 | 29.06 |
| hasAllKinds | function | 105798.00 | 22.26 |
| followerLinks | function | 352.00 | 19.58 |
| followTriples | function | 34552.00 | 19.24 |

## Most time consuming parts of the sample by an edit of Portfolio currency

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 11.93 |
| set innerHTML | html | 12.00 | 2.63 |
| renderWalk | function | 2.00 | 0.55 |
| renderChart | function | 2.00 | 0.40 |
| split | function | 2.00 | 0.33 |
| num | function | 240.00 | 0.30 |
| fmtQty | function | 336.00 | 0.22 |
| syncInputs | function | 2.00 | 0.20 |
| renderSummary | function | 2.00 | 0.18 |
| renderCheck | function | 2.00 | 0.11 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
