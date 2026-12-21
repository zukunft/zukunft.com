# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 665 |
| load until the test script (ms) | 41.76 | 237.42 |
| - calc page build (ms) |  | 133.50 |
| test call of the page load (ms) | 66.31 | 329.70 |
| test call of the edits (ms) | 360.88 | 1300.88 |
| test call of the parts of an edit (ms) | 78.75 | 426.88 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction time | 1.58 | 77.38 | 49.0 |
| Winter share of the renewable alternative | 1.15 | 76.44 | 66.2 |
| Capacity factor | 1.46 | 68.36 | 46.7 |
| Construction cost (overnight) | 1.63 | 53.12 | 32.6 |
| Cost of capital (WACC, real) | 1.64 | 49.44 | 30.1 |
| Interest-during-construction factor | 1.36 | 30.08 | 22.2 |
| Operating cost incl. fuel, decommissioning, waste | 1.44 | 22.48 | 15.6 |
| Winter share of nuclear output | 1.25 | 21.00 | 16.7 |
| Electricity demand 2050 | 1.20 | 20.43 | 17.0 |
| Economic lifetime | 1.40 | 17.81 | 12.8 |
| mean | 1.41 | 43.65 | 30.9 |

## Most time consuming parts of the generated page by an edit of Construction time

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 36.94 |
| calc read only fields | step | 2.00 | 3.46 |
| calc recalculate | step | 2.00 | 3.24 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 6.78 |
| hasFlag | function | 614.00 | 3.26 |
| set outerHTML | html | 4.00 | 3.16 |
| lowerChemicalDigits | function | 2.00 | 2.68 |
| symbolOf | function | 1006.00 | 2.34 |
| triplesFrom | function | 4672.00 | 2.30 |
| nextUnit | function | 36.00 | 1.88 |
| allKinds | function | 48.00 | 1.66 |
| subItems | function | 904.00 | 1.60 |
| property | function | 3318.00 | 1.22 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.19 |

## Measured fields of only one page (0)
