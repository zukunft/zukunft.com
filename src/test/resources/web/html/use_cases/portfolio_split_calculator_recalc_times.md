# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 38.32 | 674.24 |
| - calc page build (ms) |  | 648.32 |
| test call of the page load (ms) | 54.46 | 687.88 |
| test call of the edits (ms) | 381.62 | 4486.10 |
| test call of the parts of an edit (ms) | 83.00 | 3872.15 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 14.54 | 799.28 | 55.0 |
| EUR | 13.06 | 260.12 | 19.9 |
| Target weight first child | 14.31 | 223.68 | 15.6 |
| Target weight second child | 14.60 | 217.68 | 14.9 |
| DKK | 13.21 | 217.58 | 16.5 |
| Portfolio currency | 14.56 | 0.01 | 0.0 |
| mean | 14.05 | 286.39 | 20.4 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1112.02 |
| calc result panel | step | 2.00 | 583.26 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.60 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 705.50 |
| hasAll | function | 4321659.00 | 351.80 |
| generalEntry | function | 1348.00 | 213.02 |
| searchCellCandidates | function | 491.00 | 78.08 |
| withKinds | function | 105798.00 | 74.80 |
| decimalsOf | function | 2436.00 | 39.40 |
| searchListEntries | function | 103.00 | 33.26 |
| hasAllKinds | function | 105798.00 | 26.82 |
| followTriples | function | 34552.00 | 21.46 |
| followerLinks | function | 352.00 | 20.98 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 8.49 |
| set innerHTML | html | 12.00 | 1.43 |
| renderWalk | function | 2.00 | 0.47 |
| split | function | 2.00 | 0.22 |
| renderChart | function | 2.00 | 0.22 |
| num | function | 240.00 | 0.19 |
| syncInputs | function | 2.00 | 0.11 |
| fmtQty | function | 336.00 | 0.10 |
| renderSummary | function | 2.00 | 0.10 |
| signed | function | 92.00 | 0.08 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
