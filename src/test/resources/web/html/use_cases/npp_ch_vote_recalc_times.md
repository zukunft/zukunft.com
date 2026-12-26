# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 35.22 | 83.66 |
| - calc page build (ms) |  | 50.10 |
| test call of the page load (ms) | 55.25 | 106.08 |
| test call of the edits (ms) | 382.62 | 400.34 |
| test call of the parts of an edit (ms) | 73.01 | 183.07 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 1.27 | 13.96 | 11.0 |
| Construction cost (overnight) | 1.27 | 13.75 | 10.8 |
| Construction time | 1.22 | 12.94 | 10.6 |
| Operating cost incl. fuel, decommissioning, waste | 1.13 | 12.20 | 10.8 |
| Capacity factor | 1.17 | 12.03 | 10.3 |
| Economic lifetime | 1.15 | 11.93 | 10.4 |
| Electricity demand 2050 | 1.11 | 11.68 | 10.5 |
| Interest-during-construction factor | 1.17 | 11.63 | 10.0 |
| Winter share of the renewable alternative | 1.11 | 11.62 | 10.5 |
| Winter share of nuclear output | 1.12 | 11.40 | 10.2 |
| mean | 1.17 | 12.31 | 10.5 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.80 |
| calc recalculate | step | 2.00 | 1.94 |
| calc read only fields | step | 2.00 | 1.14 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 127):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.80 |
| sorted | function | 952.00 | 1.66 |
| property | function | 3318.00 | 1.16 |
| allKinds | function | 48.00 | 1.10 |
| set outerHTML | html | 4.00 | 1.02 |
| decimalsOf | function | 24.00 | 0.72 |
| triplesFrom | function | 4672.00 | 0.70 |
| symbolOf | function | 1006.00 | 0.70 |
| unitOf | function | 370.00 | 0.70 |
| subItems | function | 904.00 | 0.64 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.17 |

## Measured fields of only one page (0)
