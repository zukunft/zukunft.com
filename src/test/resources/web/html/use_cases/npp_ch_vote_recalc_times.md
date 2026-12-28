# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 692 |
| load until the test script (ms) | 110.60 | 173.18 |
| - calc page build (ms) |  | 100.02 |
| test call of the page load (ms) | 171.07 | 277.38 |
| test call of the edits (ms) | 495.06 | 836.17 |
| test call of the parts of an edit (ms) | 136.60 | 376.83 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 6.80 | 41.66 | 6.1 |
| Interest-during-construction factor | 1.67 | 35.66 | 21.4 |
| Cost of capital (WACC, real) | 2.39 | 27.20 | 11.4 |
| Operating cost incl. fuel, decommissioning, waste | 1.67 | 27.10 | 16.2 |
| Winter share of the renewable alternative | 1.63 | 26.82 | 16.5 |
| Economic lifetime | 1.80 | 25.86 | 14.3 |
| Winter share of nuclear output | 1.70 | 20.82 | 12.2 |
| Construction time | 2.60 | 18.16 | 7.0 |
| Capacity factor | 3.39 | 17.72 | 5.2 |
| Electricity demand 2050 | 1.63 | 16.90 | 10.4 |
| mean | 2.53 | 25.79 | 10.2 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 49.08 |
| calc recalculate | step | 2.00 | 7.54 |
| calc read only fields | step | 2.00 | 1.60 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 129):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| cellItem | function | 192.00 | 7.32 |
| cellHtml | function | 72.00 | 5.10 |
| signed | function | 548.00 | 5.00 |
| subItems | function | 992.00 | 4.62 |
| sorted | function | 1040.00 | 4.30 |
| hintNamesUnit | function | 24.00 | 3.18 |
| decimalsOf | function | 72.00 | 2.72 |
| lowerChemicalDigits | function | 2.00 | 2.60 |
| allKinds | function | 48.00 | 1.62 |
| property | function | 3578.00 | 1.58 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.24 |

## Measured fields of only one page (0)
