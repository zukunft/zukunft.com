# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 39.22 | 1117.14 |
| - calc page build (ms) |  | 1090.96 |
| test call of the page load (ms) | 52.73 | 1130.49 |
| test call of the edits (ms) | 465.92 | 6507.13 |
| test call of the parts of an edit (ms) | 79.76 | 5634.66 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 18.19 | 1332.60 | 73.3 |
| Target weight first child | 18.46 | 584.14 | 31.6 |
| Target weight second child | 18.14 | 406.90 | 22.4 |
| mean | 18.26 | 774.55 | 42.4 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1803.14 |
| calc result panel | step | 2.00 | 856.72 |
| calc read only fields | step | 2.00 | 1.12 |
| calc warnings | step | 2.00 | 0.78 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1138.60 |
| hasAll | function | 4321659.00 | 532.64 |
| generalEntry | function | 1348.00 | 308.70 |
| withKinds | function | 105798.00 | 125.66 |
| searchCellCandidates | function | 491.00 | 112.12 |
| decimalsOf | function | 2436.00 | 62.98 |
| searchListEntries | function | 103.00 | 55.52 |
| followerLinks | function | 352.00 | 41.86 |
| hasAllKinds | function | 105798.00 | 41.58 |
| followTriples | function | 34552.00 | 32.34 |

## Most time consuming parts of the sample by an edit of SEK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 12.52 |
| set innerHTML | html | 12.00 | 2.34 |
| renderWalk | function | 2.00 | 0.56 |
| renderChart | function | 2.00 | 0.46 |
| split | function | 2.00 | 0.32 |
| syncInputs | function | 2.00 | 0.28 |
| renderSummary | function | 2.00 | 0.16 |
| fmtQty | function | 336.00 | 0.14 |
| renderCheck | function | 2.00 | 0.14 |
| totals | function | 2.00 | 0.10 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
