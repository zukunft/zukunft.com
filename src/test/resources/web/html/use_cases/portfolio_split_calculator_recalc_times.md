# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 42.96 | 846.62 | 1260.48 | 1.8 |
| - calc page build (ms) | | 820.96 | 1203.52 | 1.5 |
| test call of the page load (ms) | 60.32 | 859.77 | 1292.88 | 1.9 |
| test call of the edits (ms) | 397.85 | 4561.25 | 4537.32 | 2.2 |
| test call of the parts of an edit (ms) | 85.00 | 3778.10 | 4902.09 | 1.7 |
| fields measured | 10 | 6 | 5 | 1.2 |
| fields not measured | 112 | 123 | 124 | 1.0 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 14.94 | 817.72 | 54.7 | | ! |
| DKK | 13.92 | 250.76 | 18.0 | | ! |
| Target weight second child | 15.02 | 247.78 | 16.5 | | ! |
| EUR | 13.83 | 246.72 | 17.8 | | ! |
| Target weight first child | 14.79 | 238.18 | 16.1 | | ! |
| Portfolio currency | 13.55 | 0.01 | 0.0 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 14.34 | 300.20 | 20.9 | 333.45 | 2.6 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1215.46 |
| calc result panel | step | 2.00 | 634.40 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.64 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 769.42 |
| hasAll | function | 4343893.00 | 378.82 |
| generalEntry | function | 1348.00 | 234.26 |
| searchCellCandidates | function | 491.00 | 83.78 |
| withKinds | function | 106210.00 | 82.12 |
| decimalsOf | function | 2484.00 | 44.58 |
| searchListEntries | function | 103.00 | 35.44 |
| hasAllKinds | function | 106210.00 | 27.84 |
| followerLinks | function | 352.00 | 25.50 |
| followTriples | function | 34552.00 | 24.70 |

## Most time consuming parts of the sample by an edit of USD

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.89 |
| set innerHTML | html | 12.00 | 1.68 |
| renderWalk | function | 2.00 | 0.39 |
| renderChart | function | 2.00 | 0.35 |
| split | function | 2.00 | 0.27 |
| renderSummary | function | 2.00 | 0.16 |
| num | function | 240.00 | 0.15 |
| fmtQty | function | 336.00 | 0.14 |
| syncInputs | function | 2.00 | 0.12 |
| renderCheck | function | 2.00 | 0.09 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
