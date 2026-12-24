# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 96.08 | 1410.58 |
| - calc page build (ms) |  | 1333.36 |
| test call of the page load (ms) | 163.30 | 1457.33 |
| test call of the edits (ms) | 832.97 | 5925.98 |
| test call of the parts of an edit (ms) | 155.88 | 6329.97 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 33.76 | 1322.58 | 39.2 |
| Target weight first child | 29.52 | 432.72 | 14.7 |
| Target weight second child | 29.76 | 427.36 | 14.4 |
| mean | 31.01 | 727.55 | 23.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1969.64 |
| calc result panel | step | 2.00 | 1140.20 |
| calc read only fields | step | 2.00 | 1.64 |
| calc warnings | step | 2.00 | 1.14 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1240.28 |
| hasAll | function | 4342549.00 | 643.82 |
| generalEntry | function | 1348.00 | 393.20 |
| searchCellCandidates | function | 491.00 | 139.58 |
| withKinds | function | 106210.00 | 136.68 |
| decimalsOf | function | 2436.00 | 93.16 |
| searchListEntries | function | 103.00 | 57.20 |
| followerLinks | function | 352.00 | 49.96 |
| hasAllKinds | function | 106210.00 | 43.50 |
| followTriples | function | 34552.00 | 40.10 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 18.18 |
| set innerHTML | html | 12.00 | 2.80 |
| renderWalk | function | 2.00 | 0.94 |
| split | function | 2.00 | 0.50 |
| renderChart | function | 2.00 | 0.48 |
| renderSummary | function | 2.00 | 0.36 |
| fmtQty | function | 336.00 | 0.34 |
| syncInputs | function | 2.00 | 0.28 |
| num | function | 240.00 | 0.24 |
| renderCheck | function | 2.00 | 0.18 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
