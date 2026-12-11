# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 86 | 1458 |
| load until the test script (ms) | 47.34 | 913.08 |
| - calc page build (ms) |  | 874.02 |
| test call of the page load (ms) | 75.85 | 931.74 |
| test call of the edits (ms) | 589.18 | 4497.18 |
| test call of the parts of an edit (ms) | 117.90 | 3486.42 |
| fields measured | 10 | 7 |
| fields not measured | 112 | 122 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Walk order | 24.08 | 721.00 | 29.9 |
| Target weight first child | 29.48 | 237.68 | 8.1 |
| Target weight second child | 20.24 | 225.90 | 11.2 |
| DKK | 18.10 | 216.54 | 12.0 |
| EUR | 25.88 | 197.92 | 7.6 |
| GBP | 17.05 | 196.12 | 11.5 |
| Portfolio currency | 20.92 | 0.01 | 0.0 |
| mean | 22.25 | 256.45 | 11.5 |

## Most time consuming parts of the generated page by an edit of Walk order

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc recalculate | step | 2.00 | 1098.18 |
| calc result panel | step | 2.00 | 616.18 |
| calc read only fields | step | 2.00 | 0.90 |
| calc warnings | step | 2.00 | 0.62 |

The functions and the html by their own time without the functions that they call (10 of 173):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchOperandEntry | function | 2045.00 | 693.62 |
| hasAll | function | 4321659.00 | 365.18 |
| generalEntry | function | 1348.00 | 223.24 |
| searchCellCandidates | function | 491.00 | 81.54 |
| withKinds | function | 105798.00 | 72.32 |
| decimalsOf | function | 2436.00 | 41.74 |
| searchListEntries | function | 103.00 | 31.80 |
| hasAllKinds | function | 105798.00 | 26.90 |
| followTriples | function | 34552.00 | 21.78 |
| followerLinks | function | 352.00 | 21.46 |

## Most time consuming parts of the sample by an edit of Target weight first child

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 18.62 |
| set innerHTML | html | 12.00 | 2.94 |
| renderWalk | function | 2.00 | 1.00 |
| renderChart | function | 2.00 | 0.70 |
| split | function | 2.00 | 0.60 |
| syncInputs | function | 2.00 | 0.44 |
| renderSummary | function | 2.00 | 0.40 |
| num | function | 240.00 | 0.30 |
| renderCheck | function | 2.00 | 0.22 |
| fmtQty | function | 336.00 | 0.20 |

## Measured fields of only one page (3)

- sample: USD
- sample: JPY
- sample: SEK
