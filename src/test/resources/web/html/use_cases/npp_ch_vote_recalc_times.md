# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 28.82 | 56.76 |
| - calc page build (ms) |  | 28.98 |
| test call of the page load (ms) | 44.77 | 75.53 |
| test call of the edits (ms) | 355.58 | 428.00 |
| test call of the parts of an edit (ms) | 81.89 | 141.81 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.82 | 10.13 | 12.4 |
| Construction cost (overnight) | 0.81 | 8.83 | 10.9 |
| Capacity factor | 0.77 | 7.10 | 9.3 |
| Construction time | 0.79 | 7.10 | 9.0 |
| Operating cost incl. fuel, decommissioning, waste | 0.73 | 6.76 | 9.2 |
| Economic lifetime | 0.71 | 6.74 | 9.5 |
| Interest-during-construction factor | 0.85 | 6.68 | 7.8 |
| Winter share of nuclear output | 0.69 | 6.21 | 9.0 |
| Winter share of the renewable alternative | 0.85 | 6.13 | 7.2 |
| Electricity demand 2050 | 0.66 | 6.04 | 9.2 |
| mean | 0.77 | 7.17 | 9.3 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.88 |
| calc recalculate | step | 2.00 | 1.45 |
| calc read only fields | step | 2.00 | 0.86 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.93 |
| set outerHTML | html | 4.00 | 0.80 |
| property | function | 3318.00 | 0.79 |
| sorted | function | 952.00 | 0.78 |
| allKinds | function | 48.00 | 0.65 |
| unitOf | function | 370.00 | 0.51 |
| symbolOf | function | 1006.00 | 0.50 |
| hasFlag | function | 614.00 | 0.47 |
| subItems | function | 904.00 | 0.46 |
| calculated | function | 148.00 | 0.40 |

## Most time consuming parts of the sample by an edit of Interest-during-construction factor

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
