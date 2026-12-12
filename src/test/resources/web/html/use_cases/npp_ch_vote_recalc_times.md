# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 24.56 | 55.96 |
| - calc page build (ms) |  | 30.72 |
| test call of the page load (ms) | 37.95 | 70.78 |
| test call of the edits (ms) | 352.13 | 370.49 |
| test call of the parts of an edit (ms) | 81.88 | 130.93 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.80 | 7.02 | 8.7 |
| Cost of capital (WACC, real) | 1.04 | 6.04 | 5.8 |
| Capacity factor | 0.70 | 5.66 | 8.1 |
| Interest-during-construction factor | 0.63 | 5.56 | 8.8 |
| Winter share of nuclear output | 0.78 | 5.52 | 7.1 |
| Electricity demand 2050 | 0.66 | 5.52 | 8.4 |
| Economic lifetime | 0.64 | 5.51 | 8.7 |
| Operating cost incl. fuel, decommissioning, waste | 1.00 | 5.48 | 5.5 |
| Construction time | 0.71 | 5.40 | 7.6 |
| Winter share of the renewable alternative | 0.75 | 5.25 | 7.0 |
| mean | 0.77 | 5.70 | 7.4 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.03 |
| calc recalculate | step | 2.00 | 1.37 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| property | function | 3284.00 | 0.99 |
| lowerChemicalDigits | function | 2.00 | 0.82 |
| sorted | function | 944.00 | 0.75 |
| set outerHTML | html | 2.00 | 0.69 |
| allKinds | function | 48.00 | 0.56 |
| subItems | function | 896.00 | 0.46 |
| unitOf | function | 364.00 | 0.44 |
| decimalsOf | function | 24.00 | 0.42 |
| isPercent | function | 2020.00 | 0.41 |
| hasFlag | function | 606.00 | 0.41 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.09 |

## Measured fields of only one page (0)
