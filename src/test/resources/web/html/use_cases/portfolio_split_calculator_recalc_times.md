# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 57.18 | 1047.60 |
| - calc page build (ms) |  | 1012.02 |
| test call of the page load (ms) | 74.32 | 1072.42 |
| test call of the edits (ms) | 532.89 | 4384.86 |
| test call of the parts of an edit (ms) | 118.59 | 3224.53 |
| fields measured | 10 | 7 |
| fields not measured | 112 | 122 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 19.21 | 667.16 | 34.7 |
| Target weight first child | 17.68 | 232.16 | 13.1 |
| Target weight second child | 16.46 | 225.26 | 13.7 |
| GBP | 29.00 | 224.98 | 7.8 |
| EUR | 16.86 | 217.26 | 12.9 |
| DKK | 18.86 | 204.38 | 10.8 |
| Portfolio currency | 18.33 | 0.01 | 0.0 |
| mean | 19.49 | 253.03 | 13.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1014.10 |
| calc result panel | step | 2.00 | 579.00 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.84 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 641.38 |
| hasAll | function | 4321659.00 | 331.52 |
| generalEntry | function | 1348.00 | 217.68 |
| searchCellCandidates | function | 491.00 | 76.42 |
| withKinds | function | 105798.00 | 67.02 |
| decimalsOf | function | 2436.00 | 37.48 |
| searchListEntries | function | 103.00 | 29.72 |
| hasAllKinds | function | 105798.00 | 24.46 |
| followerLinks | function | 352.00 | 21.00 |
| followTriples | function | 34552.00 | 20.88 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 18.92 |
| set innerHTML | html | 12.00 | 3.86 |
| renderWalk | function | 2.00 | 1.24 |
| split | function | 2.00 | 0.90 |
| renderChart | function | 2.00 | 0.72 |
| num | function | 240.00 | 0.64 |
| syncInputs | function | 2.00 | 0.44 |
| renderSummary | function | 2.00 | 0.40 |
| fmtQty | function | 336.00 | 0.30 |
| renderCheck | function | 2.00 | 0.28 |

## Measured fields of only one page (3)

- sample: USD
- sample: JPY
- sample: SEK
