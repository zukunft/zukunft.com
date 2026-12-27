# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 40.52 | 853.90 |
| - calc page build (ms) |  | 830.00 |
| test call of the page load (ms) | 57.54 | 867.09 |
| test call of the edits (ms) | 422.38 | 4478.42 |
| test call of the parts of an edit (ms) | 99.54 | 3558.41 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 16.91 | 805.82 | 47.7 |
| Target weight first child | 16.13 | 252.72 | 15.7 |
| Target weight second child | 17.09 | 249.50 | 14.6 |
| EUR | 15.71 | 225.44 | 14.4 |
| DKK | 13.97 | 219.90 | 15.7 |
| Portfolio currency | 16.25 | 0.01 | 0.0 |
| mean | 16.01 | 292.23 | 18.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1114.40 |
| calc result panel | step | 2.00 | 639.44 |
| calc read only fields | step | 2.00 | 0.80 |
| calc warnings | step | 2.00 | 0.66 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 709.42 |
| hasAll | function | 4342549.00 | 362.34 |
| generalEntry | function | 1348.00 | 235.04 |
| searchCellCandidates | function | 491.00 | 85.22 |
| withKinds | function | 106210.00 | 73.88 |
| decimalsOf | function | 2436.00 | 45.12 |
| searchListEntries | function | 103.00 | 33.20 |
| hasAllKinds | function | 106210.00 | 27.66 |
| followerLinks | function | 352.00 | 23.14 |
| followTriples | function | 34552.00 | 22.40 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 11.75 |
| set innerHTML | html | 12.00 | 1.83 |
| renderWalk | function | 2.00 | 0.50 |
| split | function | 2.00 | 0.38 |
| renderChart | function | 2.00 | 0.32 |
| syncInputs | function | 2.00 | 0.21 |
| fmtQty | function | 336.00 | 0.20 |
| num | function | 240.00 | 0.18 |
| renderSummary | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.08 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
