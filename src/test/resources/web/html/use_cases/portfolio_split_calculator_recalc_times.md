# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 53.32 | 1145.84 |
| - calc page build (ms) |  | 1113.26 |
| test call of the page load (ms) | 82.91 | 1170.26 |
| test call of the edits (ms) | 504.33 | 4575.90 |
| test call of the parts of an edit (ms) | 99.08 | 6464.02 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 18.53 | 1016.92 | 54.9 |
| Target weight second child | 18.41 | 349.26 | 19.0 |
| Target weight first child | 20.42 | 326.68 | 16.0 |
| mean | 19.12 | 564.29 | 29.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 2809.46 |
| calc result panel | step | 2.00 | 1180.54 |
| calc read only fields | step | 2.00 | 1.44 |
| calc warnings | step | 2.00 | 1.16 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1816.30 |
| hasAll | function | 4342549.00 | 815.12 |
| generalEntry | function | 1348.00 | 404.14 |
| withKinds | function | 106210.00 | 161.26 |
| searchCellCandidates | function | 491.00 | 136.10 |
| decimalsOf | function | 2436.00 | 87.82 |
| followerLinks | function | 352.00 | 67.16 |
| searchListEntries | function | 103.00 | 64.42 |
| hasAllKinds | function | 106210.00 | 49.62 |
| followTriples | function | 34552.00 | 42.40 |

## Most time consuming parts of the sample by an edit of DKK

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 17.10 |
| set innerHTML | html | 12.00 | 2.38 |
| renderWalk | function | 2.00 | 0.74 |
| renderChart | function | 2.00 | 0.72 |
| split | function | 2.00 | 0.50 |
| syncInputs | function | 2.00 | 0.28 |
| num | function | 240.00 | 0.28 |
| fmtQty | function | 336.00 | 0.22 |
| renderSummary | function | 2.00 | 0.20 |
| signed | function | 92.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
