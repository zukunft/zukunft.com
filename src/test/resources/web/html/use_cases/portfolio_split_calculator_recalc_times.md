# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 34.48 | 668.78 |
| - calc page build (ms) |  | 642.96 |
| test call of the page load (ms) | 53.37 | 682.29 |
| test call of the edits (ms) | 365.81 | 4570.53 |
| test call of the parts of an edit (ms) | 77.91 | 3232.91 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 13.38 | 655.88 | 49.0 |
| Target weight first child | 13.60 | 208.42 | 15.3 |
| Target weight second child | 13.47 | 204.18 | 15.2 |
| JPY | 11.91 | 202.22 | 17.0 |
| DKK | 12.54 | 199.60 | 15.9 |
| EUR | 13.58 | 199.48 | 14.7 |
| GBP | 12.14 | 199.04 | 16.4 |
| Portfolio currency | 13.14 | 0.01 | 0.0 |
| mean | 12.97 | 233.60 | 18.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 988.66 |
| calc result panel | step | 2.00 | 553.76 |
| calc read only fields | step | 2.00 | 0.80 |
| calc warnings | step | 2.00 | 0.56 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 625.14 |
| hasAll | function | 4321659.00 | 323.38 |
| generalEntry | function | 1348.00 | 201.72 |
| searchCellCandidates | function | 491.00 | 73.74 |
| withKinds | function | 105798.00 | 67.14 |
| decimalsOf | function | 2436.00 | 37.76 |
| searchListEntries | function | 103.00 | 29.78 |
| hasAllKinds | function | 105798.00 | 22.70 |
| followerLinks | function | 352.00 | 20.10 |
| followTriples | function | 34552.00 | 19.10 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.76 |
| set innerHTML | html | 12.00 | 1.43 |
| renderWalk | function | 2.00 | 0.37 |
| renderChart | function | 2.00 | 0.33 |
| split | function | 2.00 | 0.22 |
| num | function | 240.00 | 0.15 |
| syncInputs | function | 2.00 | 0.13 |
| renderSummary | function | 2.00 | 0.10 |
| fmtQty | function | 336.00 | 0.09 |
| unitValue | function | 536.00 | 0.09 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
