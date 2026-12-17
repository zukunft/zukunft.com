# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 36.60 | 1138.96 |
| - calc page build (ms) |  | 1087.64 |
| test call of the page load (ms) | 50.72 | 1173.43 |
| test call of the edits (ms) | 830.96 | 4449.61 |
| test call of the parts of an edit (ms) | 172.15 | 3690.45 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 36.54 | 904.22 | 24.7 |
| Target weight first child | 32.56 | 336.52 | 10.3 |
| Target weight second child | 36.28 | 305.86 | 8.4 |
| mean | 35.13 | 515.53 | 14.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1116.68 |
| calc result panel | step | 2.00 | 647.64 |
| calc read only fields | step | 2.00 | 0.82 |
| calc warnings | step | 2.00 | 0.64 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 709.78 |
| hasAll | function | 4321659.00 | 375.06 |
| generalEntry | function | 1348.00 | 236.06 |
| searchCellCandidates | function | 491.00 | 88.72 |
| withKinds | function | 105798.00 | 69.30 |
| decimalsOf | function | 2436.00 | 42.96 |
| searchListEntries | function | 103.00 | 34.12 |
| hasAllKinds | function | 105798.00 | 26.60 |
| followerLinks | function | 352.00 | 23.60 |
| followTriples | function | 34552.00 | 21.90 |

## Most time consuming parts of the sample by an edit of Portfolio currency

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 26.12 |
| set innerHTML | html | 12.00 | 4.34 |
| renderWalk | function | 2.00 | 1.62 |
| renderChart | function | 2.00 | 1.08 |
| split | function | 2.00 | 0.64 |
| fmtQty | function | 336.00 | 0.58 |
| num | function | 240.00 | 0.44 |
| syncInputs | function | 2.00 | 0.38 |
| renderCheck | function | 2.00 | 0.38 |
| signed | function | 92.00 | 0.38 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
