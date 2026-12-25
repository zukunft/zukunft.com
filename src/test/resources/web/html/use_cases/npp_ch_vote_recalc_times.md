# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 33.90 | 92.42 |
| - calc page build (ms) |  | 57.02 |
| test call of the page load (ms) | 49.77 | 106.46 |
| test call of the edits (ms) | 367.06 | 404.29 |
| test call of the parts of an edit (ms) | 71.26 | 201.63 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Winter share of the renewable alternative | 1.14 | 13.09 | 11.5 |
| Winter share of nuclear output | 1.06 | 13.02 | 12.2 |
| Construction cost (overnight) | 1.40 | 12.17 | 8.7 |
| Construction time | 1.27 | 11.41 | 9.0 |
| Cost of capital (WACC, real) | 1.37 | 11.01 | 8.1 |
| Electricity demand 2050 | 1.01 | 11.01 | 10.9 |
| Capacity factor | 1.22 | 10.66 | 8.8 |
| Interest-during-construction factor | 1.08 | 10.14 | 9.4 |
| Economic lifetime | 1.39 | 10.11 | 7.3 |
| Operating cost incl. fuel, decommissioning, waste | 1.45 | 10.04 | 6.9 |
| mean | 1.24 | 11.27 | 9.1 |

## Most time consuming parts of the generated page by an edit of Winter share of the renewable alternative

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 19.16 |
| calc recalculate | step | 2.00 | 2.56 |
| calc read only fields | step | 2.00 | 1.46 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.84 |
| sorted | function | 952.00 | 1.82 |
| property | function | 3318.00 | 1.48 |
| set outerHTML | html | 4.00 | 1.30 |
| allKinds | function | 48.00 | 1.28 |
| hasFlag | function | 614.00 | 0.78 |
| symbolOf | function | 1006.00 | 0.76 |
| subItems | function | 904.00 | 0.70 |
| signed | function | 548.00 | 0.70 |
| hasType | function | 4896.00 | 0.70 |

## Most time consuming parts of the sample by an edit of Operating cost incl. fuel, decommissioning, waste

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.17 |

## Measured fields of only one page (0)
