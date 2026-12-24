# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 47.80 | 1234.94 |
| - calc page build (ms) |  | 1204.60 |
| test call of the page load (ms) | 69.44 | 1253.15 |
| test call of the edits (ms) | 593.68 | 6715.12 |
| test call of the parts of an edit (ms) | 87.57 | 6979.28 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.86 | 1490.00 | 65.2 |
| Target weight first child | 23.38 | 565.56 | 24.2 |
| Target weight second child | 23.30 | 450.94 | 19.4 |
| mean | 23.18 | 835.50 | 36.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2175.62 |
| calc result panel | step | 2.00 | 1140.72 |
| calc read only fields | step | 2.00 | 1.68 |
| calc warnings | step | 2.00 | 1.50 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1358.60 |
| hasAll | function | 4342549.00 | 679.08 |
| generalEntry | function | 1348.00 | 381.94 |
| searchCellCandidates | function | 491.00 | 151.40 |
| withKinds | function | 106210.00 | 150.12 |
| decimalsOf | function | 2436.00 | 82.04 |
| searchListEntries | function | 103.00 | 62.94 |
| followerLinks | function | 352.00 | 60.48 |
| hasAllKinds | function | 106210.00 | 46.68 |
| followTriples | function | 34552.00 | 41.14 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.16 |
| set innerHTML | html | 12.00 | 2.04 |
| renderWalk | function | 2.00 | 0.80 |
| renderChart | function | 2.00 | 0.48 |
| split | function | 2.00 | 0.38 |
| renderSummary | function | 2.00 | 0.30 |
| syncInputs | function | 2.00 | 0.22 |
| num | function | 240.00 | 0.18 |
| totals | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
