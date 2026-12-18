# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 42.92 | 824.62 |
| - calc page build (ms) |  | 797.16 |
| test call of the page load (ms) | 59.27 | 837.64 |
| test call of the edits (ms) | 430.40 | 4465.16 |
| test call of the parts of an edit (ms) | 90.98 | 4091.23 |
| fields measured | 10 | 6 |
| fields not measured | 112 | 123 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 18.54 | 792.50 | 42.7 |
| DKK | 15.33 | 258.12 | 16.8 |
| Target weight second child | 17.77 | 236.76 | 13.3 |
| Target weight first child | 17.17 | 231.10 | 13.5 |
| EUR | 16.38 | 227.70 | 13.9 |
| Portfolio currency | 16.73 | 0.01 | 0.0 |
| mean | 16.99 | 291.03 | 17.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1148.94 |
| calc result panel | step | 2.00 | 1055.24 |
| calc read only fields | step | 2.00 | 2.16 |
| calc warnings | step | 2.00 | 1.78 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 718.42 |
| hasAll | function | 4321659.00 | 477.58 |
| generalEntry | function | 1348.00 | 388.52 |
| searchCellCandidates | function | 491.00 | 115.38 |
| decimalsOf | function | 2436.00 | 71.58 |
| withKinds | function | 105798.00 | 68.64 |
| searchListEntries | function | 103.00 | 33.12 |
| followTriples | function | 34552.00 | 28.44 |
| allKinds | function | 794.00 | 28.26 |
| hasAllKinds | function | 105798.00 | 27.80 |

## Most time consuming parts of the sample by an edit of Walk order

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 11.17 |
| set innerHTML | html | 12.00 | 1.66 |
| renderChart | function | 2.00 | 0.43 |
| renderWalk | function | 2.00 | 0.35 |
| split | function | 2.00 | 0.25 |
| num | function | 240.00 | 0.20 |
| fmtQty | function | 336.00 | 0.18 |
| renderSummary | function | 2.00 | 0.13 |
| syncInputs | function | 2.00 | 0.10 |
| totals | function | 2.00 | 0.07 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
