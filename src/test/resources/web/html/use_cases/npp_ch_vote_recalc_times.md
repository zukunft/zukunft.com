# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 43.08 | 106.36 |
| - calc page build (ms) |  | 60.54 |
| test call of the page load (ms) | 71.92 | 129.13 |
| test call of the edits (ms) | 380.71 | 479.49 |
| test call of the parts of an edit (ms) | 102.81 | 259.03 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.79 | 17.62 | 9.9 |
| Cost of capital (WACC, real) | 2.13 | 16.53 | 7.8 |
| Construction time | 1.61 | 15.50 | 9.6 |
| Capacity factor | 1.32 | 14.95 | 11.3 |
| Winter share of the renewable alternative | 1.83 | 14.45 | 7.9 |
| Economic lifetime | 1.58 | 13.81 | 8.7 |
| Winter share of nuclear output | 1.89 | 13.74 | 7.3 |
| Operating cost incl. fuel, decommissioning, waste | 1.71 | 12.91 | 7.5 |
| Interest-during-construction factor | 2.05 | 12.62 | 6.1 |
| Electricity demand 2050 | 1.63 | 11.70 | 7.2 |
| mean | 1.75 | 14.38 | 8.2 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 38.06 |
| calc recalculate | step | 2.00 | 3.26 |
| calc read only fields | step | 2.00 | 2.64 |
| calc warnings | step | 2.00 | 0.22 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 3.86 |
| property | function | 3318.00 | 2.60 |
| lowerChemicalDigits | function | 2.00 | 2.52 |
| set outerHTML | html | 4.00 | 2.30 |
| hintNamesUnit | function | 24.00 | 2.00 |
| allKinds | function | 48.00 | 1.88 |
| subItems | function | 904.00 | 1.42 |
| symbolOf | function | 1006.00 | 1.38 |
| resultTable | function | 2.00 | 1.34 |
| hasFlag | function | 614.00 | 1.34 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.28 |

## Measured fields of only one page (0)
