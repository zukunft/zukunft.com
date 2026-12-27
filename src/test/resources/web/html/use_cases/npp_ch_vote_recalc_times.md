# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 33.82 | 100.54 |
| - calc page build (ms) |  | 58.44 |
| test call of the page load (ms) | 50.75 | 130.44 |
| test call of the edits (ms) | 370.09 | 429.94 |
| test call of the parts of an edit (ms) | 81.31 | 182.91 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.58 | 13.93 | 8.8 |
| Construction time | 1.30 | 13.74 | 10.5 |
| Cost of capital (WACC, real) | 1.30 | 13.29 | 10.2 |
| Winter share of the renewable alternative | 1.31 | 13.19 | 10.1 |
| Capacity factor | 1.24 | 13.12 | 10.6 |
| Winter share of nuclear output | 1.29 | 13.08 | 10.1 |
| Economic lifetime | 1.24 | 12.47 | 10.1 |
| Electricity demand 2050 | 1.35 | 12.21 | 9.1 |
| Operating cost incl. fuel, decommissioning, waste | 1.50 | 12.15 | 8.1 |
| Interest-during-construction factor | 1.44 | 11.47 | 8.0 |
| mean | 1.35 | 12.86 | 9.5 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 16.50 |
| calc recalculate | step | 2.00 | 1.94 |
| calc read only fields | step | 2.00 | 1.06 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.72 |
| sorted | function | 952.00 | 1.44 |
| allKinds | function | 48.00 | 1.08 |
| set outerHTML | html | 4.00 | 1.06 |
| property | function | 3318.00 | 0.96 |
| subItems | function | 904.00 | 0.80 |
| unitOf | function | 370.00 | 0.74 |
| decimalsOf | function | 24.00 | 0.64 |
| hasType | function | 4892.00 | 0.64 |
| hintNamesUnit | function | 24.00 | 0.60 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.19 |

## Measured fields of only one page (0)
