# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 36.58 | 871.60 | 1179.42 | 2.5 |
| - calc page build (ms) | | 845.48 | 1124.42 | 1.3 |
| test call of the page load (ms) | 54.81 | 886.55 | 1208.03 | 2.4 |
| test call of the edits (ms) | 441.10 | 4515.84 | 4630.58 | 1.9 |
| test call of the parts of an edit (ms) | 97.01 | 3484.12 | 3949.95 | 1.7 |
| fields measured | 10 | 6 | 3 | 2.0 |
| fields not measured | 112 | 123 | 126 | 1.0 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 17.51 | 759.32 | 43.4 | | ! |
| Target weight first child | 16.64 | 250.32 | 15.0 | | ! |
| DKK | 15.12 | 244.72 | 16.2 | | ! |
| Target weight second child | 17.62 | 239.56 | 13.6 | | ! |
| EUR | 15.64 | 236.84 | 15.1 | | ! |
| Portfolio currency | 13.48 | 0.01 | 0.0 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 16.00 | 288.46 | 18.0 | 577.50 | 2.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1094.90 |
| calc result panel | step | 2.00 | 626.10 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.78 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 685.84 |
| hasAll | function | 4343893.00 | 358.28 |
| generalEntry | function | 1348.00 | 228.62 |
| searchCellCandidates | function | 491.00 | 82.10 |
| withKinds | function | 106210.00 | 72.50 |
| decimalsOf | function | 2484.00 | 45.22 |
| searchListEntries | function | 103.00 | 33.64 |
| hasAllKinds | function | 106210.00 | 25.76 |
| followerLinks | function | 352.00 | 24.04 |
| followTriples | function | 34552.00 | 21.94 |

## Most time consuming parts of the sample by an edit of JPY

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 10.96 |
| set innerHTML | html | 12.00 | 1.89 |
| renderWalk | function | 2.00 | 0.62 |
| renderChart | function | 2.00 | 0.36 |
| split | function | 2.00 | 0.31 |
| num | function | 240.00 | 0.20 |
| syncInputs | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.13 |
| fmtQty | function | 336.00 | 0.13 |
| unitValue | function | 554.00 | 0.08 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
