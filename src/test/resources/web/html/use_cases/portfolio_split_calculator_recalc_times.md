# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 119.80 | 1388.36 |
| - calc page build (ms) |  | 1338.50 |
| test call of the page load (ms) | 197.84 | 1428.72 |
| test call of the edits (ms) | 838.11 | 7363.35 |
| test call of the parts of an edit (ms) | 189.80 | 6411.98 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 27.60 | 1591.74 | 57.7 |
| Target weight first child | 30.70 | 557.12 | 18.1 |
| Target weight second child | 25.84 | 476.12 | 18.4 |
| mean | 28.05 | 874.99 | 31.2 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1955.60 |
| calc result panel | step | 2.00 | 1087.48 |
| calc read only fields | step | 2.00 | 1.26 |
| calc warnings | step | 2.00 | 1.02 |

The functions and the html by their own time without the functions that they call (10 of 174):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1226.14 |
| hasAll | function | 4343893.00 | 632.28 |
| generalEntry | function | 1348.00 | 374.04 |
| searchCellCandidates | function | 491.00 | 141.54 |
| withKinds | function | 106210.00 | 136.24 |
| decimalsOf | function | 2484.00 | 84.58 |
| searchListEntries | function | 103.00 | 56.52 |
| followerLinks | function | 352.00 | 49.34 |
| hasAllKinds | function | 106210.00 | 47.28 |
| followTriples | function | 34552.00 | 36.96 |

## Most time consuming parts of the sample by an edit of SEK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 17.10 |
| set innerHTML | html | 12.00 | 2.86 |
| renderWalk | function | 2.00 | 1.12 |
| renderChart | function | 2.00 | 0.56 |
| split | function | 2.00 | 0.52 |
| fmtQty | function | 336.00 | 0.36 |
| syncInputs | function | 2.00 | 0.32 |
| num | function | 240.00 | 0.22 |
| renderSummary | function | 2.00 | 0.18 |
| totals | function | 2.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
