# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 35.02 | 644.46 |
| - calc page build (ms) |  | 618.90 |
| test call of the page load (ms) | 48.78 | 658.19 |
| test call of the edits (ms) | 353.86 | 4758.34 |
| test call of the parts of an edit (ms) | 87.19 | 3099.33 |
| fields measured | 10 | 9 |
| fields not measured | 112 | 120 |

## Time of an edit (9 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 12.81 | 614.30 | 48.0 |
| SEK | 11.44 | 207.74 | 18.2 |
| JPY | 11.95 | 196.68 | 16.5 |
| Target weight first child | 13.12 | 194.06 | 14.8 |
| Target weight second child | 12.50 | 193.26 | 15.5 |
| DKK | 11.72 | 192.44 | 16.4 |
| EUR | 11.91 | 189.18 | 15.9 |
| GBP | 11.58 | 186.58 | 16.1 |
| Portfolio currency | 12.11 | 0.01 | 0.0 |
| mean | 12.13 | 219.36 | 18.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 981.72 |
| calc result panel | step | 2.00 | 569.76 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.60 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 624.24 |
| hasAll | function | 4321659.00 | 325.56 |
| generalEntry | function | 1348.00 | 206.10 |
| searchCellCandidates | function | 491.00 | 80.58 |
| withKinds | function | 105798.00 | 62.82 |
| decimalsOf | function | 2436.00 | 39.20 |
| searchListEntries | function | 103.00 | 28.72 |
| hasAllKinds | function | 105798.00 | 24.20 |
| followerLinks | function | 352.00 | 19.16 |
| followTriples | function | 34552.00 | 18.44 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 7.75 |
| set innerHTML | html | 12.00 | 1.30 |
| renderWalk | function | 2.00 | 0.32 |
| split | function | 2.00 | 0.29 |
| renderChart | function | 2.00 | 0.28 |
| fmtQty | function | 336.00 | 0.16 |
| num | function | 240.00 | 0.13 |
| renderSummary | function | 2.00 | 0.12 |
| syncInputs | function | 2.00 | 0.10 |
| renderCheck | function | 2.00 | 0.07 |

## Measured fields of only one page (1)

- sample: USD
