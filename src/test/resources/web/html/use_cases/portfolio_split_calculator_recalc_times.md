# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 47.50 | 1216.00 | 846.62 | 1.4 |
| - calc page build (ms) | | 1187.92 | 820.96 | 1.4 |
| test call of the page load (ms) | 65.76 | 1235.25 | 859.77 | 1.4 |
| test call of the edits (ms) | 647.67 | 7608.38 | 4561.25 | 1.7 |
| test call of the parts of an edit (ms) | 77.77 | 6725.71 | 3778.10 | 1.8 |
| fields measured | 10 | 3 | 6 | 2.0 |
| fields not measured | 112 | 126 | 123 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 25.38 | 1611.42 | 63.5 | | ! |
| Target weight second child | 25.74 | 661.98 | 25.7 | | ! |
| Target weight first child | 25.40 | 516.10 | 20.3 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 25.51 | 929.83 | 36.5 | 300.20 | 3.1 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2205.36 |
| calc result panel | step | 2.00 | 1050.22 |
| calc read only fields | step | 2.00 | 1.18 |
| calc warnings | step | 2.00 | 0.98 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1370.98 |
| hasAll | function | 4343893.00 | 672.14 |
| generalEntry | function | 1348.00 | 364.66 |
| withKinds | function | 106210.00 | 138.24 |
| searchCellCandidates | function | 491.00 | 134.66 |
| decimalsOf | function | 2484.00 | 80.62 |
| followTriples | function | 34552.00 | 69.54 |
| searchListEntries | function | 103.00 | 57.94 |
| followerLinks | function | 352.00 | 57.04 |
| hasAllKinds | function | 106210.00 | 47.02 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 12.18 |
| set innerHTML | html | 12.00 | 2.04 |
| renderWalk | function | 2.00 | 0.62 |
| split | function | 2.00 | 0.38 |
| renderChart | function | 2.00 | 0.38 |
| renderSummary | function | 2.00 | 0.32 |
| syncInputs | function | 2.00 | 0.22 |
| signed | function | 92.00 | 0.16 |
| fmtQty | function | 336.00 | 0.14 |
| num | function | 240.00 | 0.12 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
