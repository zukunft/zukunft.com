# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1491 |
| load until the test script (ms) | 51.58 | 1192.52 |
| - calc page build (ms) |  | 1162.92 |
| test call of the page load (ms) | 75.53 | 1218.00 |
| test call of the edits (ms) | 569.50 | 5480.56 |
| test call of the parts of an edit (ms) | 84.77 | 6963.67 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 22.68 | 1223.62 | 54.0 |
| Target weight first child | 23.22 | 401.60 | 17.3 |
| Target weight second child | 21.56 | 397.58 | 18.4 |
| mean | 22.49 | 674.27 | 30.0 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 3014.26 |
| calc result panel | step | 2.00 | 1251.60 |
| calc read only fields | step | 2.00 | 1.62 |
| calc warnings | step | 2.00 | 1.38 |

The functions and the html by their own time without the functions that they call (10 of 171):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 1888.40 |
| hasAll | function | 4342549.00 | 859.70 |
| generalEntry | function | 1348.00 | 422.80 |
| withKinds | function | 106210.00 | 203.92 |
| searchCellCandidates | function | 491.00 | 158.82 |
| decimalsOf | function | 2436.00 | 96.28 |
| searchListEntries | function | 103.00 | 87.24 |
| followerLinks | function | 352.00 | 80.90 |
| hasAllKinds | function | 106210.00 | 62.40 |
| followTriples | function | 34552.00 | 55.38 |

## Most time consuming parts of the sample by an edit of Portfolio currency

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 15.56 |
| set innerHTML | html | 12.00 | 2.42 |
| renderWalk | function | 2.00 | 0.82 |
| renderChart | function | 2.00 | 0.56 |
| split | function | 2.00 | 0.44 |
| syncInputs | function | 2.00 | 0.22 |
| num | function | 240.00 | 0.20 |
| renderSummary | function | 2.00 | 0.20 |
| signed | function | 92.00 | 0.16 |
| renderCheck | function | 2.00 | 0.16 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
