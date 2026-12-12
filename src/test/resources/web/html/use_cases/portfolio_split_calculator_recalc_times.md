# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 38.02 | 733.82 |
| - calc page build (ms) |  | 704.62 |
| test call of the page load (ms) | 53.06 | 750.97 |
| test call of the edits (ms) | 357.18 | 4184.19 |
| test call of the parts of an edit (ms) | 83.09 | 3578.32 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 13.70 | 957.26 | 69.9 |
| Target weight second child | 13.16 | 294.66 | 22.4 |
| Target weight first child | 13.16 | 288.04 | 21.9 |
| mean | 13.34 | 513.32 | 38.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1089.40 |
| calc result panel | step | 2.00 | 604.68 |
| calc read only fields | step | 2.00 | 1.02 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 689.70 |
| hasAll | function | 4321659.00 | 358.28 |
| generalEntry | function | 1348.00 | 217.66 |
| searchCellCandidates | function | 491.00 | 81.40 |
| withKinds | function | 105798.00 | 72.22 |
| decimalsOf | function | 2436.00 | 40.86 |
| searchListEntries | function | 103.00 | 33.32 |
| hasAllKinds | function | 105798.00 | 25.56 |
| followerLinks | function | 352.00 | 21.40 |
| followTriples | function | 34552.00 | 21.32 |

## Most time consuming parts of the sample by an edit of Walk order

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.65 |
| set innerHTML | html | 12.00 | 1.81 |
| renderWalk | function | 2.00 | 0.45 |
| renderChart | function | 2.00 | 0.27 |
| num | function | 240.00 | 0.20 |
| split | function | 2.00 | 0.20 |
| fmtQty | function | 336.00 | 0.15 |
| renderSummary | function | 2.00 | 0.14 |
| summaryRow | function | 16.00 | 0.09 |
| signed | function | 92.00 | 0.08 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
