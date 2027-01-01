# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 40.30 | 783.28 | 1216.00 | 1.6 |
| - calc page build (ms) | | 759.14 | 1187.92 | 1.6 |
| test call of the page load (ms) | 54.87 | 794.81 | 1235.25 | 1.6 |
| test call of the edits (ms) | 423.65 | 4392.31 | 7608.38 | 1.7 |
| test call of the parts of an edit (ms) | 86.75 | 4759.10 | 6725.71 | 1.4 |
| fields measured | 10 | 6 | 3 | 2.0 |
| fields not measured | 112 | 123 | 126 | 1.0 |

## Time of an edit (6 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 15.14 | 756.32 | 50.0 | | ! |
| DKK | 14.12 | 242.70 | 17.2 | | ! |
| EUR | 14.68 | 239.98 | 16.3 | | ! |
| Target weight first child | 15.84 | 239.88 | 15.1 | | ! |
| Target weight second child | 15.72 | 235.18 | 15.0 | | ! |
| Portfolio currency | 15.01 | 0.01 | 0.0 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 15.09 | 285.68 | 18.9 | 929.83 | 3.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1501.44 |
| calc result panel | step | 2.00 | 1074.08 |
| calc read only fields | step | 2.00 | 1.78 |
| calc warnings | step | 2.00 | 1.16 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 930.62 |
| hasAll | function | 4343893.00 | 543.96 |
| generalEntry | function | 1348.00 | 380.06 |
| searchCellCandidates | function | 491.00 | 137.04 |
| withKinds | function | 106210.00 | 97.74 |
| decimalsOf | function | 2484.00 | 75.90 |
| searchListEntries | function | 103.00 | 42.30 |
| followerLinks | function | 352.00 | 35.80 |
| hasAllKinds | function | 106210.00 | 34.50 |
| followTriples | function | 34552.00 | 33.72 |

## Most time consuming parts of the sample by an edit of JPY

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.26 |
| set innerHTML | html | 12.00 | 1.51 |
| renderChart | function | 2.00 | 0.36 |
| renderWalk | function | 2.00 | 0.29 |
| split | function | 2.00 | 0.25 |
| fmtQty | function | 336.00 | 0.19 |
| renderSummary | function | 2.00 | 0.18 |
| num | function | 240.00 | 0.15 |
| syncInputs | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.09 |

## Measured fields of only one page (4)

- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
