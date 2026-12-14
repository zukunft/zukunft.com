# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 47.54 | 747.28 |
| - calc page build (ms) |  | 713.74 |
| test call of the page load (ms) | 60.93 | 768.62 |
| test call of the edits (ms) | 542.08 | 4721.31 |
| test call of the parts of an edit (ms) | 94.51 | 2843.96 |
| fields measured | 10 | 9 |
| fields not measured | 112 | 120 |

## Time of an edit (9 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 24.76 | 634.68 | 25.6 |
| Target weight first child | 19.71 | 247.98 | 12.6 |
| Target weight second child | 24.62 | 203.62 | 8.3 |
| DKK | 14.72 | 186.64 | 12.7 |
| JPY | 15.72 | 183.80 | 11.7 |
| SEK | 14.59 | 182.78 | 12.5 |
| EUR | 20.49 | 178.06 | 8.7 |
| GBP | 16.61 | 164.26 | 9.9 |
| Portfolio currency | 22.06 | 0.01 | 0.0 |
| mean | 19.25 | 220.20 | 11.4 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 896.68 |
| calc result panel | step | 2.00 | 507.34 |
| calc read only fields | step | 2.00 | 0.72 |
| calc warnings | step | 2.00 | 0.54 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 568.52 |
| hasAll | function | 4321659.00 | 292.28 |
| generalEntry | function | 1348.00 | 185.78 |
| searchCellCandidates | function | 491.00 | 66.04 |
| withKinds | function | 105798.00 | 58.68 |
| decimalsOf | function | 2436.00 | 35.24 |
| searchListEntries | function | 103.00 | 27.00 |
| hasAllKinds | function | 105798.00 | 23.00 |
| followerLinks | function | 352.00 | 18.24 |
| followTriples | function | 34552.00 | 17.74 |

## Most time consuming parts of the sample by an edit of Walk order

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 7.91 |
| set innerHTML | html | 12.00 | 1.44 |
| renderWalk | function | 2.00 | 0.37 |
| renderChart | function | 2.00 | 0.30 |
| split | function | 2.00 | 0.26 |
| renderSummary | function | 2.00 | 0.18 |
| syncInputs | function | 2.00 | 0.17 |
| num | function | 240.00 | 0.17 |
| fmtQty | function | 336.00 | 0.10 |
| totals | function | 2.00 | 0.08 |

## Measured fields of only one page (1)

- sample: USD
