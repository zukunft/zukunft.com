# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 692 |
| load until the test script (ms) | 121.98 | 338.60 |
| - calc page build (ms) |  | 217.48 |
| test call of the page load (ms) | 217.70 | 429.01 |
| test call of the edits (ms) | 597.63 | 635.56 |
| test call of the parts of an edit (ms) | 248.83 | 312.94 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Interest-during-construction factor | 2.40 | 24.46 | 10.2 |
| Construction cost (overnight) | 5.88 | 23.16 | 3.9 |
| Winter share of the renewable alternative | 2.27 | 20.04 | 8.8 |
| Economic lifetime | 3.01 | 19.04 | 6.3 |
| Operating cost incl. fuel, decommissioning, waste | 4.01 | 17.95 | 4.5 |
| Construction time | 6.79 | 17.50 | 2.6 |
| Electricity demand 2050 | 1.90 | 17.30 | 9.1 |
| Capacity factor | 4.06 | 16.39 | 4.0 |
| Cost of capital (WACC, real) | 7.02 | 16.04 | 2.3 |
| Winter share of nuclear output | 1.80 | 15.63 | 8.7 |
| mean | 3.91 | 18.75 | 4.8 |

## Most time consuming parts of the generated page by an edit of Interest-during-construction factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.60 |
| calc recalculate | step | 2.00 | 3.00 |
| calc read only fields | step | 2.00 | 1.54 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 129):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 2.88 |
| lowerChemicalDigits | function | 2.00 | 2.60 |
| property | function | 3578.00 | 2.28 |
| sorted | function | 1040.00 | 2.18 |
| allKinds | function | 48.00 | 1.76 |
| set outerHTML | html | 4.00 | 1.52 |
| subItems | function | 992.00 | 1.18 |
| hasAll | function | 8910.00 | 1.14 |
| hasFlag | function | 614.00 | 1.06 |
| unitOf | function | 370.00 | 1.02 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.35 |

## Measured fields of only one page (0)
