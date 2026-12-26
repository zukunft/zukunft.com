# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 46.08 | 1788.46 |
| - calc page build (ms) |  | 1707.88 |
| test call of the page load (ms) | 66.54 | 1847.81 |
| test call of the edits (ms) | 549.49 | 6760.20 |
| test call of the parts of an edit (ms) | 214.15 | 5858.38 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 19.81 | 1486.34 | 75.0 |
| Target weight first child | 20.40 | 489.62 | 24.0 |
| Target weight second child | 19.95 | 408.32 | 20.5 |
| mean | 20.05 | 794.76 | 39.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1750.60 |
| calc result panel | step | 2.00 | 899.12 |
| calc read only fields | step | 2.00 | 1.06 |
| calc warnings | step | 2.00 | 0.86 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1108.46 |
| hasAll | function | 4342549.00 | 541.44 |
| generalEntry | function | 1348.00 | 319.32 |
| withKinds | function | 106210.00 | 116.16 |
| searchCellCandidates | function | 491.00 | 114.84 |
| decimalsOf | function | 2436.00 | 70.14 |
| searchListEntries | function | 103.00 | 47.30 |
| followerLinks | function | 352.00 | 44.96 |
| hasAllKinds | function | 106210.00 | 40.96 |
| followTriples | function | 34552.00 | 33.64 |

## Most time consuming parts of the sample by an edit of USD

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 20.78 |
| set innerHTML | html | 12.00 | 3.20 |
| renderWalk | function | 2.00 | 1.12 |
| split | function | 2.00 | 0.86 |
| renderChart | function | 2.00 | 0.84 |
| syncInputs | function | 2.00 | 0.84 |
| renderSummary | function | 2.00 | 0.32 |
| fmtQty | function | 336.00 | 0.28 |
| renderCheck | function | 2.00 | 0.22 |
| num | function | 240.00 | 0.18 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
