# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 51.70 | 121.38 |
| - calc page build (ms) |  | 64.08 |
| test call of the page load (ms) | 92.95 | 177.17 |
| test call of the edits (ms) | 454.26 | 591.51 |
| test call of the parts of an edit (ms) | 99.32 | 255.03 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.90 | 24.52 | 12.9 |
| Cost of capital (WACC, real) | 2.39 | 22.42 | 9.4 |
| Economic lifetime | 1.85 | 19.53 | 10.6 |
| Construction time | 2.02 | 18.18 | 9.0 |
| Capacity factor | 2.00 | 17.24 | 8.6 |
| Interest-during-construction factor | 1.67 | 14.50 | 8.7 |
| Winter share of nuclear output | 1.67 | 13.93 | 8.3 |
| Operating cost incl. fuel, decommissioning, waste | 2.01 | 13.67 | 6.8 |
| Electricity demand 2050 | 1.81 | 13.34 | 7.4 |
| Winter share of the renewable alternative | 1.82 | 13.31 | 7.3 |
| mean | 1.91 | 17.06 | 8.9 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.34 |
| calc recalculate | step | 2.00 | 2.60 |
| calc read only fields | step | 2.00 | 1.58 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.32 |
| sorted | function | 952.00 | 2.10 |
| property | function | 3318.00 | 1.68 |
| allKinds | function | 48.00 | 1.54 |
| set outerHTML | html | 4.00 | 1.50 |
| unitOf | function | 370.00 | 1.10 |
| hasFlag | function | 614.00 | 0.94 |
| decimalsOf | function | 24.00 | 0.90 |
| hasType | function | 4892.00 | 0.82 |
| hintNamesUnit | function | 24.00 | 0.80 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.23 |

## Measured fields of only one page (0)
