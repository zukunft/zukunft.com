# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 87 | 1492 | 1492 | 1.0 |
| load until the test script (ms) | 38.56 | 1230.14 | 1638.74 | 1.5 |
| - calc page build (ms) |  | 1188.16 | 1552.10 | 1.3 |
| test call of the page load (ms) | 52.45 | 1249.26 | 1711.98 | 1.8 |
| test call of the edits (ms) | 445.82 | 4870.00 | 6288.53 | 2.2 |
| test call of the parts of an edit (ms) | 105.72 | 4065.60 | 6842.54 | 2.5 |
| fields measured | 10 | 3 | 3 | 1.0 |
| fields not measured | 112 | 126 | 126 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Walk order | 16.92 | 1087.38 | 64.3 | 1307.94 | 1.6 |
| Target weight first child | 16.34 | 344.50 | 21.1 | 480.76 | 1.8 |
| Target weight second child | 17.75 | 332.38 | 18.7 | 487.54 | 1.8 |
| mean | 17.00 | 588.09 | 34.6 | 758.75 | 1.7 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1165.30 |
| calc result panel | step | 2.00 | 648.64 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.68 |

The functions and the html by their own time without the functions that they call (10 of 174):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 735.78 |
| hasAll | function | 4343893.00 | 386.88 |
| generalEntry | function | 1348.00 | 234.28 |
| searchCellCandidates | function | 491.00 | 84.54 |
| withKinds | function | 106210.00 | 77.78 |
| decimalsOf | function | 2484.00 | 44.62 |
| searchListEntries | function | 103.00 | 33.64 |
| hasAllKinds | function | 106210.00 | 27.96 |
| followerLinks | function | 352.00 | 23.88 |
| followTriples | function | 34552.00 | 23.88 |

## Most time consuming parts of the sample by an edit of DKK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 9.72 |
| set innerHTML | html | 12.00 | 2.23 |
| renderWalk | function | 2.00 | 0.61 |
| renderChart | function | 2.00 | 0.44 |
| split | function | 2.00 | 0.32 |
| num | function | 240.00 | 0.19 |
| fmtQty | function | 336.00 | 0.15 |
| syncInputs | function | 2.00 | 0.14 |
| renderCheck | function | 2.00 | 0.13 |
| renderSummary | function | 2.00 | 0.12 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
