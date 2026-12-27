# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 24.46 | 67.46 |
| - calc page build (ms) |  | 37.50 |
| test call of the page load (ms) | 50.41 | 81.53 |
| test call of the edits (ms) | 361.30 | 445.39 |
| test call of the parts of an edit (ms) | 70.51 | 152.70 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.86 | 8.60 | 10.0 |
| Cost of capital (WACC, real) | 0.92 | 8.27 | 9.0 |
| Interest-during-construction factor | 0.84 | 8.15 | 9.7 |
| Capacity factor | 0.92 | 7.91 | 8.6 |
| Construction time | 0.94 | 7.81 | 8.3 |
| Operating cost incl. fuel, decommissioning, waste | 0.83 | 7.74 | 9.3 |
| Electricity demand 2050 | 0.82 | 7.57 | 9.2 |
| Winter share of nuclear output | 0.83 | 7.20 | 8.7 |
| Winter share of the renewable alternative | 0.82 | 6.93 | 8.5 |
| Economic lifetime | 0.86 | 6.89 | 8.0 |
| mean | 0.86 | 7.71 | 8.9 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.92 |
| calc recalculate | step | 2.00 | 1.51 |
| calc read only fields | step | 2.00 | 0.87 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.91 |
| set outerHTML | html | 4.00 | 0.84 |
| sorted | function | 952.00 | 0.76 |
| property | function | 3318.00 | 0.74 |
| allKinds | function | 48.00 | 0.69 |
| hasFlag | function | 614.00 | 0.58 |
| unitOf | function | 370.00 | 0.53 |
| subItems | function | 904.00 | 0.50 |
| decimalsOf | function | 24.00 | 0.47 |
| hasType | function | 4892.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.09 |

## Measured fields of only one page (0)
