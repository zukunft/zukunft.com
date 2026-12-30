# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 77.06 | 1260.48 | 1099.60 | 1.7 |
| - calc page build (ms) | | 1203.52 | 1070.62 | 1.1 |
| test call of the page load (ms) | 112.64 | 1292.88 | 1116.55 | 1.7 |
| test call of the edits (ms) | 882.44 | 4537.32 | 6419.39 | 1.5 |
| test call of the parts of an edit (ms) | 148.44 | 4902.09 | 6670.12 | 1.4 |
| fields measured | 10 | 5 | 3 | 1.7 |
| fields not measured | 112 | 124 | 126 | 1.0 |

## Time of an edit (5 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 37.30 | 854.98 | 22.9 | | ! |
| Target weight first child | 33.84 | 295.46 | 8.7 | | ! |
| Target weight second child | 41.24 | 259.30 | 6.3 | | ! |
| DKK | 35.14 | 257.50 | 7.3 | | ! |
| Portfolio currency | 35.80 | 0.01 | 0.0 | | ! |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 36.66 | 333.45 | 9.1 | 805.23 | 4.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1659.26 |
| calc result panel | step | 2.00 | 1156.66 |
| calc read only fields | step | 2.00 | 1.56 |
| calc warnings | step | 2.00 | 1.04 |

The functions and the html by their own time without the functions that they call (10 of 175):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1007.36 |
| hasAll | function | 4343893.00 | 587.22 |
| generalEntry | function | 1348.00 | 420.50 |
| withKinds | function | 106210.00 | 148.36 |
| searchCellCandidates | function | 491.00 | 131.24 |
| decimalsOf | function | 2484.00 | 83.84 |
| searchListEntries | function | 103.00 | 60.80 |
| hasAllKinds | function | 106210.00 | 46.98 |
| allKinds | function | 794.00 | 33.28 |
| followTriples | function | 34552.00 | 31.92 |

## Most time consuming parts of the sample by an edit of Target weight second child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 21.44 |
| set innerHTML | html | 12.00 | 2.76 |
| renderWalk | function | 2.00 | 1.06 |
| renderChart | function | 2.00 | 0.86 |
| split | function | 2.00 | 0.62 |
| fmtQty | function | 336.00 | 0.48 |
| syncInputs | function | 2.00 | 0.34 |
| num | function | 240.00 | 0.30 |
| renderSummary | function | 2.00 | 0.30 |
| renderCheck | function | 2.00 | 0.22 |

## Measured fields of only one page (5)

- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: SEK
