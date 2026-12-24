# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 58.76 | 2263.28 |
| - calc page build (ms) |  | 2225.92 |
| test call of the page load (ms) | 85.18 | 2295.14 |
| test call of the edits (ms) | 627.38 | 7960.90 |
| test call of the parts of an edit (ms) | 97.20 | 6698.82 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.90 | 1670.98 | 73.0 |
| Target weight first child | 23.62 | 495.82 | 21.0 |
| Target weight second child | 23.74 | 472.12 | 19.9 |
| mean | 23.42 | 879.64 | 37.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2118.44 |
| calc result panel | step | 2.00 | 1060.08 |
| calc read only fields | step | 2.00 | 1.28 |
| calc warnings | step | 2.00 | 1.00 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1343.68 |
| hasAll | function | 4342549.00 | 656.26 |
| generalEntry | function | 1348.00 | 363.40 |
| withKinds | function | 106210.00 | 143.88 |
| searchCellCandidates | function | 491.00 | 133.58 |
| decimalsOf | function | 2436.00 | 82.14 |
| searchListEntries | function | 103.00 | 59.94 |
| followerLinks | function | 352.00 | 49.30 |
| hasAllKinds | function | 106210.00 | 45.72 |
| followTriples | function | 34552.00 | 42.88 |

## Most time consuming parts of the sample by an edit of JPY

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 15.08 |
| set innerHTML | html | 12.00 | 2.38 |
| renderWalk | function | 2.00 | 0.82 |
| renderChart | function | 2.00 | 0.54 |
| split | function | 2.00 | 0.40 |
| num | function | 240.00 | 0.22 |
| syncInputs | function | 2.00 | 0.22 |
| fmtQty | function | 336.00 | 0.22 |
| renderSummary | function | 2.00 | 0.18 |
| renderCheck | function | 2.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
