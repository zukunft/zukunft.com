# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 29.02 | 66.38 |
| - calc page build (ms) |  | 34.64 |
| test call of the page load (ms) | 41.84 | 78.88 |
| test call of the edits (ms) | 359.03 | 425.37 |
| test call of the parts of an edit (ms) | 67.57 | 145.29 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.07 | 10.26 | 9.6 |
| Cost of capital (WACC, real) | 1.07 | 8.31 | 7.8 |
| Economic lifetime | 0.96 | 8.07 | 8.4 |
| Electricity demand 2050 | 0.91 | 8.07 | 8.9 |
| Operating cost incl. fuel, decommissioning, waste | 0.90 | 7.98 | 8.8 |
| Interest-during-construction factor | 0.91 | 7.93 | 8.7 |
| Winter share of nuclear output | 0.92 | 7.42 | 8.1 |
| Construction time | 0.98 | 7.39 | 7.5 |
| Winter share of the renewable alternative | 0.91 | 7.28 | 8.0 |
| Capacity factor | 0.94 | 7.21 | 7.7 |
| mean | 0.96 | 7.99 | 8.3 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 13.98 |
| calc recalculate | step | 2.00 | 1.72 |
| calc read only fields | step | 2.00 | 0.52 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 944.00 | 1.08 |
| lowerChemicalDigits | function | 2.00 | 1.00 |
| set outerHTML | html | 2.00 | 0.96 |
| property | function | 3284.00 | 0.94 |
| hasType | function | 4854.00 | 0.66 |
| isPercent | function | 2020.00 | 0.66 |
| allKinds | function | 48.00 | 0.64 |
| unitOf | function | 364.00 | 0.62 |
| subItems | function | 896.00 | 0.58 |
| decimalsOf | function | 24.00 | 0.56 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.14 |

## Measured fields of only one page (0)
