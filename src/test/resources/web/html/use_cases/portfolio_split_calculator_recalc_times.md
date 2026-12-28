# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 37.36 | 684.36 |
| - calc page build (ms) |  | 657.02 |
| test call of the page load (ms) | 53.37 | 701.13 |
| test call of the edits (ms) | 393.26 | 4476.42 |
| test call of the parts of an edit (ms) | 94.98 | 4585.43 |
| fields measured | 10 | 8 |
| fields not measured | 112 | 121 |

## Time of an edit (8 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 13.87 | 637.78 | 46.0 |
| Target weight first child | 14.68 | 204.58 | 13.9 |
| DKK | 13.22 | 199.84 | 15.1 |
| JPY | 12.38 | 198.54 | 16.0 |
| EUR | 16.85 | 198.00 | 11.8 |
| Target weight second child | 14.03 | 197.16 | 14.1 |
| GBP | 13.57 | 193.18 | 14.2 |
| Portfolio currency | 14.22 | 0.01 | 0.0 |
| mean | 14.10 | 228.64 | 16.2 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1489.02 |
| calc result panel | step | 2.00 | 842.28 |
| calc read only fields | step | 2.00 | 1.10 |
| calc warnings | step | 2.00 | 0.86 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 933.40 |
| hasAll | function | 4342549.00 | 484.06 |
| generalEntry | function | 1348.00 | 293.26 |
| searchCellCandidates | function | 491.00 | 121.52 |
| withKinds | function | 106210.00 | 95.52 |
| decimalsOf | function | 2436.00 | 58.06 |
| searchListEntries | function | 103.00 | 44.94 |
| followerLinks | function | 352.00 | 34.80 |
| hasAllKinds | function | 106210.00 | 34.64 |
| followTriples | function | 34552.00 | 29.38 |

## Most time consuming parts of the sample by an edit of EUR

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.63 |
| set innerHTML | html | 12.00 | 1.53 |
| renderWalk | function | 2.00 | 0.43 |
| renderChart | function | 2.00 | 0.38 |
| split | function | 2.00 | 0.36 |
| num | function | 240.00 | 0.18 |
| fmtQty | function | 336.00 | 0.15 |
| renderSummary | function | 2.00 | 0.13 |
| syncInputs | function | 2.00 | 0.11 |
| renderCheck | function | 2.00 | 0.10 |

## Measured fields of only one page (2)

- sample: USD
- sample: SEK
