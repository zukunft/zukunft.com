# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 25.76 | 51.80 |
| - calc page build (ms) |  | 26.24 |
| test call of the page load (ms) | 41.32 | 67.89 |
| test call of the edits (ms) | 353.37 | 377.03 |
| test call of the parts of an edit (ms) | 70.98 | 127.31 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Winter share of nuclear output | 0.70 | 6.23 | 8.9 |
| Cost of capital (WACC, real) | 0.87 | 5.98 | 6.9 |
| Construction cost (overnight) | 0.79 | 5.98 | 7.6 |
| Construction time | 0.83 | 5.85 | 7.0 |
| Winter share of the renewable alternative | 0.70 | 5.66 | 8.1 |
| Capacity factor | 0.79 | 5.65 | 7.2 |
| Economic lifetime | 0.74 | 5.48 | 7.4 |
| Operating cost incl. fuel, decommissioning, waste | 0.74 | 5.45 | 7.4 |
| Interest-during-construction factor | 0.71 | 5.45 | 7.7 |
| Electricity demand 2050 | 0.70 | 5.42 | 7.7 |
| mean | 0.76 | 5.72 | 7.6 |

## Most time consuming parts of the generated page by an edit of Winter share of nuclear output

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.28 |
| calc recalculate | step | 2.00 | 1.16 |
| calc read only fields | step | 2.00 | 0.46 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.79 |
| sorted | function | 944.00 | 0.77 |
| property | function | 3284.00 | 0.58 |
| set outerHTML | html | 2.00 | 0.57 |
| subItems | function | 896.00 | 0.49 |
| allKinds | function | 48.00 | 0.45 |
| hasFlag | function | 606.00 | 0.42 |
| decimalsOf | function | 24.00 | 0.40 |
| calculated | function | 144.00 | 0.38 |
| isPercent | function | 2022.00 | 0.37 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.10 |

## Measured fields of only one page (0)
