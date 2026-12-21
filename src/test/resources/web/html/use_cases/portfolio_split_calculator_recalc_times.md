# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1459 |
| load until the test script (ms) | 133.76 | 1990.08 |
| - calc page build (ms) |  | 1884.72 |
| test call of the page load (ms) | 198.43 | 2074.00 |
| test call of the edits (ms) | 1047.34 | 7365.28 |
| test call of the parts of an edit (ms) | 342.81 | 5259.05 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 62.52 | 1499.14 | 24.0 |
| Target weight first child | 37.36 | 511.36 | 13.7 |
| Target weight second child | 36.24 | 503.64 | 13.9 |
| mean | 45.37 | 838.05 | 18.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1534.00 |
| calc result panel | step | 2.00 | 904.32 |
| calc read only fields | step | 2.00 | 1.30 |
| calc warnings | step | 2.00 | 0.88 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 972.12 |
| hasAll | function | 4321659.00 | 510.08 |
| generalEntry | function | 1348.00 | 317.74 |
| searchCellCandidates | function | 491.00 | 109.16 |
| withKinds | function | 105798.00 | 105.92 |
| decimalsOf | function | 2436.00 | 73.84 |
| searchListEntries | function | 103.00 | 41.96 |
| followerLinks | function | 352.00 | 36.90 |
| hasAllKinds | function | 105798.00 | 33.90 |
| followTriples | function | 34552.00 | 30.68 |

## Most time consuming parts of the sample by an edit of Walk order

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 53.92 |
| set innerHTML | html | 12.00 | 3.46 |
| renderWalk | function | 2.00 | 1.38 |
| renderChart | function | 2.00 | 0.74 |
| split | function | 2.00 | 0.48 |
| syncInputs | function | 2.00 | 0.42 |
| renderSummary | function | 2.00 | 0.36 |
| fmtQty | function | 336.00 | 0.34 |
| num | function | 240.00 | 0.28 |
| renderCheck | function | 2.00 | 0.22 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
