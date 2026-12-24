# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1490 |
| load until the test script (ms) | 93.80 | 1052.00 |
| - calc page build (ms) |  | 1015.72 |
| test call of the page load (ms) | 124.25 | 1071.32 |
| test call of the edits (ms) | 586.02 | 4796.93 |
| test call of the parts of an edit (ms) | 104.36 | 4082.42 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 23.00 | 1013.42 | 44.1 |
| Target weight second child | 21.50 | 429.52 | 20.0 |
| Target weight first child | 40.92 | 414.54 | 10.1 |
| mean | 28.47 | 619.16 | 21.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1274.86 |
| calc result panel | step | 2.00 | 721.56 |
| calc read only fields | step | 2.00 | 0.94 |
| calc warnings | step | 2.00 | 0.72 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 810.92 |
| hasAll | function | 4337309.00 | 412.72 |
| generalEntry | function | 1348.00 | 264.34 |
| searchCellCandidates | function | 491.00 | 97.48 |
| withKinds | function | 106107.00 | 83.64 |
| decimalsOf | function | 2436.00 | 50.16 |
| searchListEntries | function | 103.00 | 37.38 |
| hasAllKinds | function | 106107.00 | 31.02 |
| followerLinks | function | 352.00 | 26.66 |
| followTriples | function | 34552.00 | 25.00 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 13.98 |
| set innerHTML | html | 12.00 | 2.24 |
| renderWalk | function | 2.00 | 0.66 |
| split | function | 2.00 | 0.50 |
| renderChart | function | 2.00 | 0.46 |
| syncInputs | function | 2.00 | 0.32 |
| renderSummary | function | 2.00 | 0.20 |
| renderCheck | function | 2.00 | 0.18 |
| fmtQty | function | 336.00 | 0.18 |
| num | function | 240.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
