# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 42.66 | 1206.28 |
| - calc page build (ms) |  | 1175.36 |
| test call of the page load (ms) | 58.31 | 1221.90 |
| test call of the edits (ms) | 489.62 | 7052.27 |
| test call of the parts of an edit (ms) | 93.81 | 5935.16 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 19.01 | 1403.20 | 73.8 |
| Target weight first child | 19.49 | 989.76 | 50.8 |
| Target weight second child | 19.11 | 514.30 | 26.9 |
| mean | 19.20 | 969.09 | 50.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1937.86 |
| calc result panel | step | 2.00 | 963.98 |
| calc read only fields | step | 2.00 | 1.30 |
| calc warnings | step | 2.00 | 0.90 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1249.12 |
| hasAll | function | 4321659.00 | 582.46 |
| generalEntry | function | 1348.00 | 341.78 |
| searchCellCandidates | function | 491.00 | 126.16 |
| withKinds | function | 105798.00 | 124.50 |
| decimalsOf | function | 2436.00 | 69.88 |
| searchListEntries | function | 103.00 | 54.08 |
| followerLinks | function | 352.00 | 45.78 |
| hasAllKinds | function | 105798.00 | 45.40 |
| followTriples | function | 34552.00 | 35.82 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 13.00 |
| set innerHTML | html | 12.00 | 2.52 |
| renderWalk | function | 2.00 | 0.68 |
| renderChart | function | 2.00 | 0.38 |
| split | function | 2.00 | 0.34 |
| syncInputs | function | 2.00 | 0.26 |
| fmtQty | function | 336.00 | 0.22 |
| num | function | 240.00 | 0.20 |
| renderSummary | function | 2.00 | 0.18 |
| renderCheck | function | 2.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
