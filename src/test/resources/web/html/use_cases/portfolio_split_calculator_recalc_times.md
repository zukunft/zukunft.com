# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 82.58 | 1398.52 |
| - calc page build (ms) |  | 1350.34 |
| test call of the page load (ms) | 112.88 | 1424.85 |
| test call of the edits (ms) | 659.31 | 6198.24 |
| test call of the parts of an edit (ms) | 130.30 | 5548.75 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.34 | 1331.84 | 59.6 |
| Target weight first child | 25.00 | 412.40 | 16.5 |
| Target weight second child | 23.14 | 341.48 | 14.8 |
| mean | 23.49 | 695.24 | 29.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1523.08 |
| calc result panel | step | 2.00 | 879.10 |
| calc read only fields | step | 2.00 | 1.14 |
| calc warnings | step | 2.00 | 0.88 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 964.62 |
| hasAll | function | 4342549.00 | 500.08 |
| generalEntry | function | 1348.00 | 317.56 |
| searchCellCandidates | function | 491.00 | 122.08 |
| withKinds | function | 106210.00 | 94.40 |
| decimalsOf | function | 2436.00 | 60.94 |
| searchListEntries | function | 103.00 | 45.40 |
| hasAllKinds | function | 106210.00 | 36.66 |
| followerLinks | function | 352.00 | 33.56 |
| followTriples | function | 34552.00 | 29.06 |

## Most time consuming parts of the sample by an edit of DKK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 21.30 |
| set innerHTML | html | 12.00 | 3.28 |
| split | function | 2.00 | 0.94 |
| renderWalk | function | 2.00 | 0.70 |
| renderChart | function | 2.00 | 0.68 |
| syncInputs | function | 2.00 | 0.50 |
| num | function | 240.00 | 0.38 |
| renderSummary | function | 2.00 | 0.36 |
| fmtQty | function | 336.00 | 0.30 |
| renderCheck | function | 2.00 | 0.24 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
