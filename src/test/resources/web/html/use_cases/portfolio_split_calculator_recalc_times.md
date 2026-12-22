# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1488 |
| load until the test script (ms) | 68.22 | 1322.78 |
| - calc page build (ms) |  | 1280.04 |
| test call of the page load (ms) | 95.18 | 1344.41 |
| test call of the edits (ms) | 641.59 | 5652.30 |
| test call of the parts of an edit (ms) | 89.69 | 6321.06 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.28 | 1260.62 | 56.6 |
| Target weight second child | 32.04 | 419.80 | 13.1 |
| Target weight first child | 33.14 | 415.36 | 12.5 |
| mean | 29.15 | 698.59 | 24.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1831.22 |
| calc result panel | step | 2.00 | 942.80 |
| calc read only fields | step | 2.00 | 1.16 |
| calc warnings | step | 2.00 | 0.90 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1148.18 |
| hasAll | function | 4337309.00 | 562.52 |
| generalEntry | function | 1348.00 | 327.24 |
| withKinds | function | 106107.00 | 130.70 |
| searchCellCandidates | function | 491.00 | 122.66 |
| decimalsOf | function | 2436.00 | 71.86 |
| searchListEntries | function | 103.00 | 57.04 |
| followerLinks | function | 352.00 | 46.38 |
| hasAllKinds | function | 106107.00 | 42.42 |
| followTriples | function | 34552.00 | 34.92 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.92 |
| set innerHTML | html | 12.00 | 2.26 |
| renderWalk | function | 2.00 | 0.66 |
| renderChart | function | 2.00 | 0.52 |
| split | function | 2.00 | 0.44 |
| num | function | 240.00 | 0.22 |
| syncInputs | function | 2.00 | 0.18 |
| renderSummary | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.10 |
| fmtQty | function | 336.00 | 0.10 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
