# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 45.44 | 1164.80 |
| - calc page build (ms) |  | 1131.08 |
| test call of the page load (ms) | 66.43 | 1182.95 |
| test call of the edits (ms) | 511.32 | 5601.44 |
| test call of the parts of an edit (ms) | 77.39 | 4484.57 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 19.32 | 1227.04 | 63.5 |
| Target weight first child | 24.40 | 417.50 | 17.1 |
| Target weight second child | 21.08 | 416.12 | 19.7 |
| mean | 21.60 | 686.89 | 31.8 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1411.72 |
| calc result panel | step | 2.00 | 811.06 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.88 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 890.14 |
| hasAll | function | 4342549.00 | 469.08 |
| generalEntry | function | 1348.00 | 282.46 |
| searchCellCandidates | function | 491.00 | 101.52 |
| withKinds | function | 106210.00 | 96.90 |
| decimalsOf | function | 2436.00 | 64.70 |
| searchListEntries | function | 103.00 | 40.10 |
| followerLinks | function | 352.00 | 35.46 |
| hasAllKinds | function | 106210.00 | 31.34 |
| followTriples | function | 34552.00 | 27.42 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 13.30 |
| set innerHTML | html | 12.00 | 2.08 |
| renderWalk | function | 2.00 | 0.56 |
| split | function | 2.00 | 0.40 |
| renderChart | function | 2.00 | 0.38 |
| syncInputs | function | 2.00 | 0.24 |
| fmtQty | function | 336.00 | 0.16 |
| renderSummary | function | 2.00 | 0.14 |
| num | function | 240.00 | 0.12 |
| renderCheck | function | 2.00 | 0.12 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
