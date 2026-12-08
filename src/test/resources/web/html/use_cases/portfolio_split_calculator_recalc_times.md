# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 47.88 | 749.42 |
| - calc page build (ms) |  | 716.94 |
| test call of the page load (ms) | 61.79 | 766.74 |
| test call of the edits (ms) | 438.52 | 6113.18 |
| test call of the parts of an edit (ms) | 97.70 | 6569.28 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 15.59 | 1587.26 | 101.8 |
| Target weight second child | 15.71 | 701.38 | 44.6 |
| Target weight first child | 20.60 | 258.80 | 12.6 |
| mean | 17.30 | 849.15 | 49.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1909.56 |
| calc result panel | step | 2.00 | 696.30 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.70 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1213.90 |
| hasAll | function | 4321659.00 | 520.20 |
| generalEntry | function | 1348.00 | 250.74 |
| withKinds | function | 105798.00 | 115.54 |
| searchCellCandidates | function | 491.00 | 95.60 |
| searchListEntries | function | 103.00 | 53.42 |
| decimalsOf | function | 2436.00 | 48.08 |
| followerLinks | function | 352.00 | 44.86 |
| hasAllKinds | function | 105798.00 | 43.18 |
| followTriples | function | 34552.00 | 37.44 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 10.17 |
| set innerHTML | html | 12.00 | 1.93 |
| renderWalk | function | 2.00 | 0.43 |
| split | function | 2.00 | 0.27 |
| renderChart | function | 2.00 | 0.26 |
| num | function | 240.00 | 0.19 |
| fmtQty | function | 336.00 | 0.17 |
| syncInputs | function | 2.00 | 0.11 |
| renderSummary | function | 2.00 | 0.09 |
| renderCheck | function | 2.00 | 0.08 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
