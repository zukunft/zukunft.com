# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 42.30 | 1369.22 |
| - calc page build (ms) |  | 1336.96 |
| test call of the page load (ms) | 56.24 | 1388.38 |
| test call of the edits (ms) | 567.17 | 7362.34 |
| test call of the parts of an edit (ms) | 97.06 | 5630.78 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 23.40 | 1696.36 | 72.5 |
| Target weight second child | 23.52 | 895.08 | 38.1 |
| Target weight first child | 24.42 | 484.00 | 19.8 |
| mean | 23.78 | 1025.15 | 43.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1699.52 |
| calc result panel | step | 2.00 | 947.64 |
| calc read only fields | step | 2.00 | 1.16 |
| calc warnings | step | 2.00 | 0.92 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1078.06 |
| hasAll | function | 4321659.00 | 556.20 |
| generalEntry | function | 1348.00 | 330.94 |
| searchCellCandidates | function | 491.00 | 118.94 |
| withKinds | function | 105798.00 | 115.82 |
| decimalsOf | function | 2436.00 | 73.12 |
| searchListEntries | function | 103.00 | 47.72 |
| followerLinks | function | 352.00 | 40.98 |
| hasAllKinds | function | 105798.00 | 37.34 |
| followTriples | function | 34552.00 | 32.26 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 16.66 |
| set innerHTML | html | 12.00 | 2.68 |
| renderWalk | function | 2.00 | 0.78 |
| renderChart | function | 2.00 | 0.64 |
| split | function | 2.00 | 0.44 |
| renderSummary | function | 2.00 | 0.36 |
| num | function | 240.00 | 0.24 |
| syncInputs | function | 2.00 | 0.22 |
| fmtQty | function | 336.00 | 0.16 |
| renderCheck | function | 2.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
