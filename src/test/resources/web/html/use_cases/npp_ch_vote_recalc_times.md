# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 26.70 | 57.18 |
| - calc page build (ms) |  | 31.00 |
| test call of the page load (ms) | 40.29 | 71.72 |
| test call of the edits (ms) | 357.86 | 396.60 |
| test call of the parts of an edit (ms) | 75.80 | 138.22 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.80 | 10.09 | 12.5 |
| Construction cost (overnight) | 0.80 | 8.55 | 10.7 |
| Construction time | 0.78 | 7.53 | 9.6 |
| Capacity factor | 0.76 | 7.09 | 9.3 |
| Winter share of nuclear output | 0.67 | 6.80 | 10.2 |
| Interest-during-construction factor | 0.69 | 6.71 | 9.8 |
| Operating cost incl. fuel, decommissioning, waste | 0.69 | 6.51 | 9.4 |
| Economic lifetime | 0.69 | 6.42 | 9.3 |
| Winter share of the renewable alternative | 0.68 | 6.42 | 9.4 |
| Electricity demand 2050 | 0.67 | 6.41 | 9.6 |
| mean | 0.72 | 7.25 | 10.0 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.06 |
| calc recalculate | step | 2.00 | 1.54 |
| calc read only fields | step | 2.00 | 0.92 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.28 |
| sorted | function | 952.00 | 1.04 |
| set outerHTML | html | 4.00 | 0.92 |
| property | function | 3318.00 | 0.80 |
| unitOf | function | 370.00 | 0.78 |
| symbolOf | function | 1006.00 | 0.64 |
| hasFlag | function | 614.00 | 0.60 |
| subItems | function | 904.00 | 0.60 |
| allKinds | function | 48.00 | 0.58 |
| resultTable | function | 2.00 | 0.56 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.14 |

## Measured fields of only one page (0)
