# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 33.52 | 591.74 |
| - calc page build (ms) |  | 572.60 |
| test call of the page load (ms) | 46.14 | 605.57 |
| test call of the edits (ms) | 366.22 | 4773.67 |
| test call of the parts of an edit (ms) | 84.33 | 3434.65 |
| fields measured | 10 | 10 |
| fields not measured | 112 | 119 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 11.08 | 581.04 | 52.4 |
| Target weight first child | 11.85 | 193.82 | 16.4 |
| JPY | 11.26 | 186.90 | 16.6 |
| SEK | 10.62 | 182.94 | 17.2 |
| GBP | 14.16 | 180.90 | 12.8 |
| Target weight second child | 11.20 | 180.74 | 16.1 |
| USD | 11.44 | 180.26 | 15.8 |
| DKK | 10.86 | 179.32 | 16.5 |
| EUR | 10.59 | 171.32 | 16.2 |
| Portfolio currency | 11.84 | 0.01 | 0.0 |
| mean | 11.49 | 203.73 | 17.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1035.32 |
| calc result panel | step | 2.00 | 920.96 |
| calc read only fields | step | 2.00 | 1.24 |
| calc warnings | step | 2.00 | 1.04 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 633.72 |
| hasAll | function | 4321659.00 | 436.10 |
| generalEntry | function | 1348.00 | 307.14 |
| searchCellCandidates | function | 491.00 | 134.94 |
| withKinds | function | 105798.00 | 77.84 |
| decimalsOf | function | 2436.00 | 59.16 |
| searchListEntries | function | 103.00 | 33.28 |
| hasAllKinds | function | 105798.00 | 27.40 |
| allKinds | function | 794.00 | 21.88 |
| followTriples | function | 34552.00 | 20.50 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 7.24 |
| set innerHTML | html | 12.00 | 1.25 |
| renderWalk | function | 2.00 | 0.29 |
| renderChart | function | 2.00 | 0.25 |
| split | function | 2.00 | 0.24 |
| num | function | 240.00 | 0.15 |
| syncInputs | function | 2.00 | 0.09 |
| fmtQty | function | 336.00 | 0.07 |
| renderCheck | function | 2.00 | 0.06 |
| renderSummary | function | 2.00 | 0.06 |

## Measured fields of only one page (0)
