# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 48.12 | 1213.66 |
| - calc page build (ms) |  | 1168.62 |
| test call of the page load (ms) | 65.12 | 1236.96 |
| test call of the edits (ms) | 604.37 | 5516.11 |
| test call of the parts of an edit (ms) | 117.61 | 5426.84 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 23.68 | 1276.58 | 53.9 |
| Target weight first child | 25.68 | 395.04 | 15.4 |
| Target weight second child | 25.12 | 374.22 | 14.9 |
| mean | 24.83 | 681.95 | 27.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1610.02 |
| calc result panel | step | 2.00 | 931.52 |
| calc read only fields | step | 2.00 | 1.18 |
| calc warnings | step | 2.00 | 0.90 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1023.20 |
| hasAll | function | 4321659.00 | 521.48 |
| generalEntry | function | 1348.00 | 331.50 |
| searchCellCandidates | function | 491.00 | 116.56 |
| withKinds | function | 105798.00 | 107.02 |
| decimalsOf | function | 2436.00 | 73.08 |
| searchListEntries | function | 103.00 | 46.70 |
| followerLinks | function | 352.00 | 37.86 |
| hasAllKinds | function | 105798.00 | 37.50 |
| followTriples | function | 34552.00 | 32.48 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 16.24 |
| set innerHTML | html | 12.00 | 2.74 |
| renderWalk | function | 2.00 | 0.82 |
| renderChart | function | 2.00 | 0.64 |
| split | function | 2.00 | 0.46 |
| renderSummary | function | 2.00 | 0.42 |
| fmtQty | function | 336.00 | 0.32 |
| num | function | 240.00 | 0.26 |
| syncInputs | function | 2.00 | 0.24 |
| totals | function | 2.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
