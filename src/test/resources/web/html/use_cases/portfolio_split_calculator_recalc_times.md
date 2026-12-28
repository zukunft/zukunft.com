# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 90.88 | 1179.42 | 1230.14 | 2.4 |
| - calc page build (ms) | | 1124.42 | 1188.16 | 1.1 |
| test call of the page load (ms) | 131.23 | 1208.03 | 1249.26 | 2.5 |
| test call of the edits (ms) | 832.46 | 4630.58 | 4870.00 | 1.9 |
| test call of the parts of an edit (ms) | 166.11 | 3949.95 | 4065.60 | 1.6 |
| fields measured | 10 | 3 | 3 | 1.0 |
| fields not measured | 112 | 126 | 126 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 33.16 | 981.56 | 29.6 | 1087.38 | 2.2 |
| Target weight first child | 27.56 | 382.76 | 13.9 | 344.50 | 1.7 |
| Target weight second child | 35.76 | 368.18 | 10.3 | 332.38 | 2.0 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 32.16 | 577.50 | 18.0 | | ! |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1253.82 |
| calc result panel | step | 2.00 | 675.28 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.66 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 790.22 |
| hasAll | function | 4343893.00 | 407.30 |
| generalEntry | function | 1348.00 | 242.20 |
| searchCellCandidates | function | 491.00 | 85.26 |
| withKinds | function | 106210.00 | 83.00 |
| decimalsOf | function | 2484.00 | 47.74 |
| searchListEntries | function | 103.00 | 37.44 |
| hasAllKinds | function | 106210.00 | 28.50 |
| followerLinks | function | 352.00 | 28.06 |
| followTriples | function | 34552.00 | 24.26 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 16.10 |
| set innerHTML | html | 12.00 | 3.42 |
| renderWalk | function | 2.00 | 1.02 |
| renderChart | function | 2.00 | 0.86 |
| split | function | 2.00 | 0.78 |
| syncInputs | function | 2.00 | 0.44 |
| renderSummary | function | 2.00 | 0.42 |
| num | function | 240.00 | 0.42 |
| totals | function | 2.00 | 0.36 |
| fmtQty | function | 336.00 | 0.28 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
