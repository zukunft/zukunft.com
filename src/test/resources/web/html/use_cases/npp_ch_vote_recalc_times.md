# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 36.70 | 102.96 |
| - calc page build (ms) |  | 56.52 |
| test call of the page load (ms) | 52.41 | 124.95 |
| test call of the edits (ms) | 374.05 | 409.68 |
| test call of the parts of an edit (ms) | 81.27 | 250.73 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.50 | 14.36 | 9.6 |
| Cost of capital (WACC, real) | 1.51 | 13.50 | 8.9 |
| Construction time | 1.50 | 12.79 | 8.5 |
| Electricity demand 2050 | 1.34 | 12.24 | 9.1 |
| Winter share of the renewable alternative | 1.31 | 12.23 | 9.3 |
| Winter share of nuclear output | 1.41 | 12.07 | 8.6 |
| Interest-during-construction factor | 1.40 | 11.98 | 8.6 |
| Capacity factor | 1.49 | 11.48 | 7.7 |
| Operating cost incl. fuel, decommissioning, waste | 1.56 | 11.33 | 7.3 |
| Economic lifetime | 1.52 | 11.17 | 7.4 |
| mean | 1.45 | 12.31 | 8.5 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.62 |
| calc recalculate | step | 2.00 | 4.24 |
| calc read only fields | step | 2.00 | 1.50 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.56 |
| sorted | function | 952.00 | 2.28 |
| property | function | 3318.00 | 1.46 |
| calculated | function | 148.00 | 1.36 |
| allKinds | function | 48.00 | 1.34 |
| set outerHTML | html | 4.00 | 1.32 |
| unitOf | function | 370.00 | 1.16 |
| subItems | function | 904.00 | 0.92 |
| esc | function | 558.00 | 0.88 |
| hasType | function | 4892.00 | 0.84 |

## Most time consuming parts of the sample by an edit of Operating cost incl. fuel, decommissioning, waste

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.20 |

## Measured fields of only one page (0)
