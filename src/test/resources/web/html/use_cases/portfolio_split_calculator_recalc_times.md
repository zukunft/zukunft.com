# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 40.78 | 794.06 |
| - calc page build (ms) |  | 769.46 |
| test call of the page load (ms) | 53.62 | 808.89 |
| test call of the edits (ms) | 395.15 | 4462.10 |
| test call of the parts of an edit (ms) | 85.49 | 4444.11 |
| fields measured | 10 | 5 |
| fields not measured | 112 | 124 |

## Time of an edit (5 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.76 | 863.90 | 58.5 |
| DKK | 12.66 | 298.20 | 23.6 |
| Target weight second child | 15.80 | 220.58 | 14.0 |
| Target weight first child | 15.60 | 214.28 | 13.7 |
| Portfolio currency | 14.02 | 0.01 | 0.0 |
| mean | 14.57 | 319.39 | 21.9 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1397.18 |
| calc result panel | step | 2.00 | 676.22 |
| calc read only fields | step | 2.00 | 1.00 |
| calc warnings | step | 2.00 | 0.68 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 881.48 |
| hasAll | function | 4321659.00 | 431.94 |
| generalEntry | function | 1348.00 | 244.42 |
| withKinds | function | 105798.00 | 89.60 |
| searchCellCandidates | function | 491.00 | 89.50 |
| decimalsOf | function | 2436.00 | 45.00 |
| searchListEntries | function | 103.00 | 38.50 |
| hasAllKinds | function | 105798.00 | 32.44 |
| followerLinks | function | 352.00 | 31.14 |
| followTriples | function | 34552.00 | 27.48 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.65 |
| set innerHTML | html | 12.00 | 1.63 |
| renderWalk | function | 2.00 | 0.40 |
| renderChart | function | 2.00 | 0.31 |
| split | function | 2.00 | 0.25 |
| num | function | 240.00 | 0.17 |
| renderSummary | function | 2.00 | 0.16 |
| fmtQty | function | 336.00 | 0.15 |
| syncInputs | function | 2.00 | 0.11 |
| totals | function | 2.00 | 0.07 |

## Measured fields of only one page (5)

- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
