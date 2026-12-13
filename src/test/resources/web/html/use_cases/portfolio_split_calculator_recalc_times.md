# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 36.90 | 770.90 |
| - calc page build (ms) |  | 743.52 |
| test call of the page load (ms) | 51.31 | 784.63 |
| test call of the edits (ms) | 389.39 | 4368.72 |
| test call of the parts of an edit (ms) | 82.54 | 4423.43 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 15.44 | 684.66 | 44.3 |
| DKK | 12.10 | 332.56 | 27.5 |
| EUR | 12.95 | 255.86 | 19.8 |
| Target weight first child | 14.33 | 234.42 | 16.4 |
| Target weight second child | 15.95 | 225.68 | 14.1 |
| Portfolio currency | 13.77 | 0.01 | 0.0 |
| mean | 14.09 | 288.87 | 20.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1270.30 |
| calc result panel | step | 2.00 | 591.80 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 796.68 |
| hasAll | function | 4321659.00 | 384.96 |
| generalEntry | function | 1348.00 | 213.38 |
| withKinds | function | 105798.00 | 81.78 |
| searchCellCandidates | function | 491.00 | 76.16 |
| decimalsOf | function | 2436.00 | 40.32 |
| searchListEntries | function | 103.00 | 34.88 |
| followerLinks | function | 352.00 | 32.64 |
| hasAllKinds | function | 105798.00 | 27.02 |
| followTriples | function | 34552.00 | 25.94 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.90 |
| set innerHTML | html | 12.00 | 1.53 |
| renderWalk | function | 2.00 | 0.35 |
| renderChart | function | 2.00 | 0.35 |
| split | function | 2.00 | 0.23 |
| num | function | 240.00 | 0.16 |
| syncInputs | function | 2.00 | 0.12 |
| renderSummary | function | 2.00 | 0.12 |
| fmtQty | function | 336.00 | 0.11 |
| renderCheck | function | 2.00 | 0.07 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
