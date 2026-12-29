# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 45.58 | 1099.60 | 1388.36 | 2.6 |
| - calc page build (ms) | | 1070.62 | 1338.50 | 1.3 |
| test call of the page load (ms) | 65.53 | 1116.55 | 1428.72 | 3.0 |
| test call of the edits (ms) | 583.22 | 6419.39 | 7363.35 | 1.4 |
| test call of the parts of an edit (ms) | 120.28 | 6670.12 | 6411.98 | 1.6 |
| fields measured | 10 | 3 | 3 | 1.0 |
| fields not measured | 112 | 126 | 126 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 22.14 | 1525.74 | 68.9 | 1591.74 | 1.2 |
| Target weight second child | 22.06 | 463.24 | 21.0 | 476.12 | 1.2 |
| Target weight first child | 22.72 | 426.72 | 18.8 | 557.12 | 1.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 22.31 | 805.23 | 36.1 | | ! |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2184.80 |
| calc result panel | step | 2.00 | 1165.38 |
| calc read only fields | step | 2.00 | 1.46 |
| calc warnings | step | 2.00 | 1.12 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1367.50 |
| hasAll | function | 4343893.00 | 694.42 |
| generalEntry | function | 1348.00 | 405.78 |
| searchCellCandidates | function | 491.00 | 146.02 |
| withKinds | function | 106210.00 | 143.36 |
| decimalsOf | function | 2484.00 | 92.84 |
| searchListEntries | function | 103.00 | 59.28 |
| followerLinks | function | 352.00 | 51.08 |
| hasAllKinds | function | 106210.00 | 43.06 |
| allKinds | function | 794.00 | 39.02 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 12.52 |
| set innerHTML | html | 12.00 | 1.86 |
| renderWalk | function | 2.00 | 0.49 |
| renderChart | function | 2.00 | 0.35 |
| split | function | 2.00 | 0.30 |
| num | function | 240.00 | 0.21 |
| renderSummary | function | 2.00 | 0.13 |
| fmtQty | function | 336.00 | 0.12 |
| renderCheck | function | 2.00 | 0.09 |
| childColor | function | 180.00 | 0.09 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
