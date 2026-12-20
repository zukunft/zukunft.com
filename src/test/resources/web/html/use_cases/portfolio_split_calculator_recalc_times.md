# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 42.46 | 1256.02 |
| - calc page build (ms) |  | 1223.56 |
| test call of the page load (ms) | 58.60 | 1281.90 |
| test call of the edits (ms) | 577.33 | 4944.04 |
| test call of the parts of an edit (ms) | 94.55 | 7577.17 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 20.02 | 1120.86 | 56.0 |
| Target weight second child | 20.06 | 360.70 | 18.0 |
| Target weight first child | 20.46 | 354.64 | 17.3 |
| mean | 20.18 | 612.07 | 30.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2263.74 |
| calc result panel | step | 2.00 | 1179.24 |
| calc read only fields | step | 2.00 | 1.40 |
| calc warnings | step | 2.00 | 1.14 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1430.50 |
| hasAll | function | 4321659.00 | 722.58 |
| generalEntry | function | 1348.00 | 429.24 |
| withKinds | function | 105798.00 | 144.66 |
| searchCellCandidates | function | 491.00 | 142.02 |
| decimalsOf | function | 2436.00 | 86.12 |
| searchListEntries | function | 103.00 | 62.60 |
| followerLinks | function | 352.00 | 61.28 |
| hasAllKinds | function | 105798.00 | 43.48 |
| followTriples | function | 34552.00 | 40.68 |

## Most time consuming parts of the sample by an edit of DKK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.30 |
| set innerHTML | html | 12.00 | 2.24 |
| renderWalk | function | 2.00 | 0.72 |
| renderChart | function | 2.00 | 0.52 |
| split | function | 2.00 | 0.40 |
| num | function | 240.00 | 0.20 |
| fmtQty | function | 336.00 | 0.20 |
| syncInputs | function | 2.00 | 0.18 |
| renderSummary | function | 2.00 | 0.16 |
| totals | function | 2.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
