# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 59.30 | 1638.74 |
| - calc page build (ms) |  | 1552.10 |
| test call of the page load (ms) | 95.02 | 1711.98 |
| test call of the edits (ms) | 959.28 | 6288.53 |
| test call of the parts of an edit (ms) | 263.40 | 6842.54 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 27.82 | 1307.94 | 47.0 |
| Target weight second child | 31.38 | 487.54 | 15.5 |
| Target weight first child | 29.84 | 480.76 | 16.1 |
| mean | 29.68 | 758.75 | 25.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2189.46 |
| calc result panel | step | 2.00 | 1238.36 |
| calc read only fields | step | 2.00 | 1.50 |
| calc warnings | step | 2.00 | 1.20 |

The functions and the html by their own time without the functions that they call (10 of 174):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1389.02 |
| hasAll | function | 4343893.00 | 691.00 |
| generalEntry | function | 1348.00 | 431.60 |
| searchCellCandidates | function | 491.00 | 158.76 |
| withKinds | function | 106210.00 | 150.84 |
| decimalsOf | function | 2484.00 | 97.28 |
| followerLinks | function | 352.00 | 59.90 |
| searchListEntries | function | 103.00 | 59.32 |
| hasAllKinds | function | 106210.00 | 46.10 |
| followTriples | function | 34552.00 | 41.14 |

## Most time consuming parts of the sample by an edit of DKK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 39.64 |
| set innerHTML | html | 12.00 | 3.14 |
| renderWalk | function | 2.00 | 1.04 |
| renderChart | function | 2.00 | 0.72 |
| split | function | 2.00 | 0.50 |
| syncInputs | function | 2.00 | 0.38 |
| signed | function | 92.00 | 0.38 |
| fmtQty | function | 336.00 | 0.34 |
| renderSummary | function | 2.00 | 0.26 |
| renderCheck | function | 2.00 | 0.24 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
