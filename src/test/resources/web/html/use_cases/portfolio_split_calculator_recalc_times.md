# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1437 |
| load until the test script (ms) | 44.24 | 1526.80 |
| - calc page build (ms) |  | 1449.88 |
| test call of the page load (ms) | 59.33 | 1608.55 |
| test call of the edits (ms) | 698.75 | 6515.81 |
| test call of the parts of an edit (ms) | 230.55 | 5813.34 |
| fields measured | 10 | 3 |
| fields not measured | 112 | 126 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 29.68 | 1376.34 | 46.4 |
| Target weight second child | 27.54 | 512.76 | 18.6 |
| Target weight first child | 23.88 | 485.40 | 20.3 |
| mean | 27.03 | 791.50 | 29.3 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1657.04 |
| calc result panel | step | 2.00 | 1077.16 |
| calc read only fields | step | 2.00 | 1.26 |
| calc warnings | step | 2.00 | 0.96 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 931.32 |
| hasAll | function | 4410235.00 | 814.90 |
| generalEntry | function | 1348.00 | 307.78 |
| searchCellCandidates | function | 491.00 | 109.12 |
| withKinds | function | 105386.00 | 103.54 |
| decimalsOf | function | 2436.00 | 85.20 |
| hasAllKinds | function | 105386.00 | 43.96 |
| searchListEntries | function | 103.00 | 41.22 |
| followTriples | function | 35056.00 | 34.44 |
| followerLinks | function | 352.00 | 33.96 |

## Most time consuming parts of the sample by an edit of GBP

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 22.04 |
| set innerHTML | html | 12.00 | 4.56 |
| capital | function | 12.00 | 3.54 |
| renderWalk | function | 2.00 | 1.12 |
| renderChart | function | 2.00 | 0.64 |
| split | function | 2.00 | 0.60 |
| renderSummary | function | 2.00 | 0.58 |
| syncInputs | function | 2.00 | 0.32 |
| renderCheck | function | 2.00 | 0.26 |
| num | function | 240.00 | 0.24 |

## Measured fields of only one page (7)

- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
