# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 24.72 | 60.92 |
| - calc page build (ms) |  | 32.80 |
| test call of the page load (ms) | 38.12 | 73.63 |
| test call of the edits (ms) | 366.59 | 443.31 |
| test call of the parts of an edit (ms) | 68.14 | 152.02 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Economic lifetime | 0.76 | 8.74 | 11.5 |
| Winter share of the renewable alternative | 0.80 | 8.56 | 10.6 |
| Cost of capital (WACC, real) | 0.88 | 8.47 | 9.6 |
| Construction cost (overnight) | 0.83 | 8.26 | 10.0 |
| Capacity factor | 0.94 | 8.21 | 8.7 |
| Operating cost incl. fuel, decommissioning, waste | 0.77 | 7.97 | 10.4 |
| Construction time | 0.87 | 7.73 | 8.9 |
| Winter share of nuclear output | 0.75 | 7.70 | 10.3 |
| Interest-during-construction factor | 0.81 | 7.62 | 9.4 |
| Electricity demand 2050 | 0.81 | 7.51 | 9.3 |
| mean | 0.82 | 8.08 | 9.8 |

## Most time consuming parts of the generated page by an edit of Economic lifetime

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.28 |
| calc recalculate | step | 2.00 | 1.74 |
| calc read only fields | step | 2.00 | 1.26 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 1.50 |
| lowerChemicalDigits | function | 2.00 | 1.02 |
| set outerHTML | html | 4.00 | 1.00 |
| property | function | 3318.00 | 0.98 |
| allKinds | function | 48.00 | 0.80 |
| hintNamesUnit | function | 24.00 | 0.62 |
| symbolOf | function | 1006.00 | 0.58 |
| isPercent | function | 2026.00 | 0.58 |
| hasFlag | function | 614.00 | 0.58 |
| unitOf | function | 370.00 | 0.58 |

## Most time consuming parts of the sample by an edit of Capacity factor

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
