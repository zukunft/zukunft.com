# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 28.96 | 566.12 |
| - calc page build (ms) |  | 543.22 |
| test call of the page load (ms) | 45.20 | 576.82 |
| test call of the edits (ms) | 358.31 | 4535.26 |
| test call of the parts of an edit (ms) | 90.15 | 2606.08 |
| fields measured | 10 | 10 |
| fields not measured | 112 | 119 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 11.24 | 531.40 | 47.3 |
| JPY | 12.54 | 182.34 | 14.5 |
| DKK | 10.56 | 179.20 | 17.0 |
| USD | 10.53 | 174.06 | 16.5 |
| GBP | 11.27 | 173.10 | 15.4 |
| EUR | 10.70 | 172.80 | 16.1 |
| Target weight first child | 11.59 | 168.02 | 14.5 |
| SEK | 11.65 | 167.68 | 14.4 |
| Target weight second child | 11.62 | 166.48 | 14.3 |
| Portfolio currency | 11.25 | 0.02 | 0.0 |
| mean | 11.29 | 191.51 | 17.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 805.72 |
| calc result panel | step | 2.00 | 472.46 |
| calc read only fields | step | 2.00 | 0.62 |
| calc warnings | step | 2.00 | 0.48 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 510.32 |
| hasAll | function | 4321659.00 | 269.98 |
| generalEntry | function | 1348.00 | 171.02 |
| searchCellCandidates | function | 491.00 | 65.40 |
| withKinds | function | 105798.00 | 50.14 |
| decimalsOf | function | 2436.00 | 30.98 |
| searchListEntries | function | 103.00 | 23.54 |
| hasAllKinds | function | 105798.00 | 21.14 |
| followerLinks | function | 352.00 | 16.70 |
| followTriples | function | 34552.00 | 15.60 |

## Most time consuming parts of the sample by an edit of JPY

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 6.93 |
| set innerHTML | html | 12.00 | 1.22 |
| renderWalk | function | 2.00 | 0.32 |
| split | function | 2.00 | 0.24 |
| renderChart | function | 2.00 | 0.23 |
| num | function | 240.00 | 0.13 |
| renderSummary | function | 2.00 | 0.11 |
| fmtQty | function | 336.00 | 0.11 |
| syncInputs | function | 2.00 | 0.10 |
| renderCheck | function | 2.00 | 0.05 |

## Measured fields of only one page (0)
