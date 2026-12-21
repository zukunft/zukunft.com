# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1459 |
| load until the test script (ms) | 49.10 | 1346.18 |
| - calc page build (ms) |  | 1314.30 |
| test call of the page load (ms) | 76.94 | 1365.12 |
| test call of the edits (ms) | 595.75 | 5243.56 |
| test call of the parts of an edit (ms) | 108.71 | 6995.72 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.48 | 1099.94 | 48.9 |
| Target weight first child | 22.44 | 372.84 | 16.6 |
| Target weight second child | 22.84 | 353.62 | 15.5 |
| mean | 22.59 | 608.80 | 27.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2207.46 |
| calc result panel | step | 2.00 | 1253.54 |
| calc read only fields | step | 2.00 | 1.48 |
| calc warnings | step | 2.00 | 1.16 |

The functions and the html by their own time without the functions that they call (10 of 170):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1394.88 |
| hasAll | function | 4321659.00 | 735.30 |
| generalEntry | function | 1348.00 | 426.68 |
| searchCellCandidates | function | 491.00 | 181.64 |
| withKinds | function | 105798.00 | 142.22 |
| decimalsOf | function | 2436.00 | 90.02 |
| searchListEntries | function | 103.00 | 59.20 |
| followerLinks | function | 352.00 | 54.50 |
| hasAllKinds | function | 105798.00 | 44.54 |
| followTriples | function | 34552.00 | 41.20 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 12.47 |
| set innerHTML | html | 12.00 | 1.89 |
| renderChart | function | 2.00 | 0.41 |
| renderWalk | function | 2.00 | 0.36 |
| split | function | 2.00 | 0.27 |
| fmtQty | function | 336.00 | 0.20 |
| num | function | 240.00 | 0.18 |
| syncInputs | function | 2.00 | 0.12 |
| renderCheck | function | 2.00 | 0.11 |
| renderSummary | function | 2.00 | 0.10 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
