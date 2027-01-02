# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 50.64 | 1200.74 | 783.28 | 1.5 |
| - calc page build (ms) | | 1171.86 | 759.14 | 1.5 |
| test call of the page load (ms) | 71.66 | 1219.91 | 794.81 | 1.5 |
| test call of the edits (ms) | 566.49 | 5308.79 | 4392.31 | 1.3 |
| test call of the parts of an edit (ms) | 101.71 | 6886.10 | 4759.10 | 1.4 |
| fields measured | 10 | 3 | 6 | 2.0 |
| fields not measured | 112 | 126 | 123 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 22.90 | 1070.52 | 46.7 | | ! |
| Target weight first child | 23.28 | 367.12 | 15.8 | | ! |
| Target weight second child | 22.90 | 341.10 | 14.9 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 23.03 | 592.91 | 25.7 | 285.68 | 2.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1976.02 |
| calc result panel | step | 2.00 | 1257.34 |
| calc read only fields | step | 2.00 | 1.66 |
| calc warnings | step | 2.00 | 1.40 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1224.48 |
| hasAll | function | 4343893.00 | 685.02 |
| generalEntry | function | 1348.00 | 420.04 |
| searchCellCandidates | function | 491.00 | 169.26 |
| withKinds | function | 106210.00 | 143.00 |
| decimalsOf | function | 2484.00 | 91.82 |
| searchListEntries | function | 103.00 | 57.14 |
| followerLinks | function | 352.00 | 49.30 |
| hasAllKinds | function | 106210.00 | 47.62 |
| followTriples | function | 34552.00 | 40.56 |

## Most time consuming parts of the sample by an edit of EUR

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 13.05 |
| set innerHTML | html | 12.00 | 2.03 |
| renderWalk | function | 2.00 | 0.55 |
| renderChart | function | 2.00 | 0.43 |
| split | function | 2.00 | 0.28 |
| fmtQty | function | 336.00 | 0.19 |
| renderSummary | function | 2.00 | 0.18 |
| syncInputs | function | 2.00 | 0.16 |
| num | function | 240.00 | 0.15 |
| signed | function | 92.00 | 0.13 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
