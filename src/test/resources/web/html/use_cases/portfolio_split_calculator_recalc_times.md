# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1492 |
| load until the test script (ms) | 55.04 | 1333.36 |
| - calc page build (ms) |  | 1303.70 |
| test call of the page load (ms) | 77.33 | 1356.68 |
| test call of the edits (ms) | 599.21 | 5581.63 |
| test call of the parts of an edit (ms) | 93.15 | 5339.54 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 20.80 | 1229.18 | 59.1 |
| Target weight first child | 20.76 | 421.82 | 20.3 |
| Target weight second child | 20.66 | 419.08 | 20.3 |
| mean | 20.74 | 690.03 | 33.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1673.08 |
| calc result panel | step | 2.00 | 1014.38 |
| calc read only fields | step | 2.00 | 1.26 |
| calc warnings | step | 2.00 | 1.02 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1060.36 |
| hasAll | function | 4342549.00 | 552.18 |
| generalEntry | function | 1348.00 | 352.72 |
| searchCellCandidates | function | 491.00 | 126.22 |
| withKinds | function | 106210.00 | 121.40 |
| decimalsOf | function | 2436.00 | 81.22 |
| searchListEntries | function | 103.00 | 49.48 |
| followerLinks | function | 352.00 | 39.82 |
| hasAllKinds | function | 106210.00 | 38.70 |
| followTriples | function | 34552.00 | 32.18 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 14.10 |
| set innerHTML | html | 12.00 | 2.16 |
| renderWalk | function | 2.00 | 0.54 |
| renderChart | function | 2.00 | 0.44 |
| split | function | 2.00 | 0.38 |
| renderSummary | function | 2.00 | 0.24 |
| syncInputs | function | 2.00 | 0.24 |
| signed | function | 92.00 | 0.16 |
| renderCheck | function | 2.00 | 0.16 |
| num | function | 240.00 | 0.14 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
