# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 40.76 | 1297.66 |
| - calc page build (ms) |  | 1268.28 |
| test call of the page load (ms) | 57.86 | 1321.01 |
| test call of the edits (ms) | 523.17 | 4680.42 |
| test call of the parts of an edit (ms) | 79.48 | 4736.41 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 21.86 | 1045.50 | 47.8 |
| Target weight first child | 22.80 | 342.04 | 15.0 |
| Target weight second child | 21.70 | 335.86 | 15.5 |
| mean | 22.12 | 574.47 | 26.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1475.58 |
| calc result panel | step | 2.00 | 849.80 |
| calc read only fields | step | 2.00 | 1.04 |
| calc warnings | step | 2.00 | 0.82 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 938.64 |
| hasAll | function | 4321659.00 | 489.72 |
| generalEntry | function | 1348.00 | 295.58 |
| searchCellCandidates | function | 491.00 | 106.46 |
| withKinds | function | 105798.00 | 98.84 |
| decimalsOf | function | 2436.00 | 65.88 |
| searchListEntries | function | 103.00 | 45.22 |
| followerLinks | function | 352.00 | 34.50 |
| hasAllKinds | function | 105798.00 | 32.16 |
| followTriples | function | 34552.00 | 28.16 |

## Most time consuming parts of the sample by an edit of EUR

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.10 |
| set innerHTML | html | 12.00 | 2.24 |
| renderWalk | function | 2.00 | 0.66 |
| renderChart | function | 2.00 | 0.50 |
| split | function | 2.00 | 0.38 |
| renderSummary | function | 2.00 | 0.36 |
| syncInputs | function | 2.00 | 0.26 |
| fmtQty | function | 336.00 | 0.26 |
| num | function | 240.00 | 0.18 |
| renderCheck | function | 2.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
