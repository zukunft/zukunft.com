# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 30.98 | 57.18 |
| - calc page build (ms) |  | 29.72 |
| test call of the page load (ms) | 47.09 | 69.61 |
| test call of the edits (ms) | 361.19 | 492.72 |
| test call of the parts of an edit (ms) | 73.11 | 320.92 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Winter share of the renewable alternative | 0.73 | 28.96 | 39.9 |
| Electricity demand 2050 | 0.67 | 20.46 | 30.7 |
| Operating cost incl. fuel, decommissioning, waste | 0.66 | 18.47 | 27.9 |
| Interest-during-construction factor | 0.67 | 17.77 | 26.6 |
| Winter share of nuclear output | 0.72 | 15.15 | 21.1 |
| Construction cost (overnight) | 0.88 | 7.53 | 8.6 |
| Cost of capital (WACC, real) | 0.81 | 7.40 | 9.1 |
| Construction time | 0.80 | 7.09 | 8.8 |
| Capacity factor | 0.78 | 6.72 | 8.6 |
| Economic lifetime | 0.85 | 6.64 | 7.8 |
| mean | 0.76 | 13.62 | 18.0 |

## Most time consuming parts of the generated page by an edit of Winter share of the renewable alternative

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 20.58 |
| calc recalculate | step | 2.00 | 4.40 |
| calc read only fields | step | 2.00 | 2.04 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 2.08 |
| lowerChemicalDigits | function | 2.00 | 1.88 |
| set outerHTML | html | 4.00 | 1.66 |
| subItems | function | 904.00 | 1.44 |
| allKinds | function | 48.00 | 1.12 |
| product | function | 430.00 | 1.08 |
| property | function | 3318.00 | 1.06 |
| evaluate | function | 64.00 | 0.80 |
| unitOf | function | 370.00 | 0.80 |
| calculated | function | 148.00 | 0.76 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
