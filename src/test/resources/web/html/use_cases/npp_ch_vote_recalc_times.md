# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 25.52 | 61.24 |
| - calc page build (ms) |  | 33.32 |
| test call of the page load (ms) | 49.10 | 75.68 |
| test call of the edits (ms) | 364.79 | 451.42 |
| test call of the parts of an edit (ms) | 75.80 | 147.95 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.97 | 10.28 | 10.6 |
| Cost of capital (WACC, real) | 0.91 | 9.78 | 10.7 |
| Capacity factor | 0.88 | 9.11 | 10.4 |
| Construction time | 0.89 | 8.79 | 9.8 |
| Economic lifetime | 0.84 | 8.63 | 10.2 |
| Operating cost incl. fuel, decommissioning, waste | 0.79 | 8.59 | 10.8 |
| Interest-during-construction factor | 0.78 | 8.43 | 10.7 |
| Winter share of the renewable alternative | 0.77 | 7.33 | 9.6 |
| Winter share of nuclear output | 0.79 | 7.29 | 9.2 |
| Electricity demand 2050 | 0.77 | 7.07 | 9.2 |
| mean | 0.84 | 8.53 | 10.1 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 13.66 |
| calc recalculate | step | 2.00 | 1.66 |
| calc read only fields | step | 2.00 | 0.90 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.98 |
| sorted | function | 952.00 | 0.94 |
| set outerHTML | html | 4.00 | 0.86 |
| allKinds | function | 48.00 | 0.80 |
| property | function | 3318.00 | 0.80 |
| unitOf | function | 370.00 | 0.60 |
| hasType | function | 4892.00 | 0.58 |
| symbolOf | function | 1006.00 | 0.56 |
| hasFlag | function | 614.00 | 0.54 |
| decimalsOf | function | 24.00 | 0.50 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
