# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 81.90 | 181.50 |
| - calc page build (ms) |  | 95.02 |
| test call of the page load (ms) | 135.18 | 233.19 |
| test call of the edits (ms) | 400.38 | 566.27 |
| test call of the parts of an edit (ms) | 152.40 | 214.24 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.88 | 21.12 | 11.3 |
| Construction time | 1.81 | 17.34 | 9.6 |
| Cost of capital (WACC, real) | 1.87 | 16.94 | 9.1 |
| Operating cost incl. fuel, decommissioning, waste | 1.70 | 16.66 | 9.8 |
| Capacity factor | 1.72 | 16.50 | 9.6 |
| Economic lifetime | 1.75 | 16.50 | 9.4 |
| Winter share of the renewable alternative | 2.40 | 13.28 | 5.5 |
| Electricity demand 2050 | 6.58 | 13.23 | 2.0 |
| Interest-during-construction factor | 2.51 | 13.20 | 5.3 |
| Winter share of nuclear output | 4.10 | 13.17 | 3.2 |
| mean | 2.63 | 15.79 | 6.0 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.20 |
| calc recalculate | step | 2.00 | 2.10 |
| calc read only fields | step | 2.00 | 1.14 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.80 |
| sorted | function | 952.00 | 1.20 |
| allKinds | function | 48.00 | 1.20 |
| set outerHTML | html | 4.00 | 1.10 |
| property | function | 3318.00 | 1.04 |
| unitOf | function | 370.00 | 0.92 |
| subItems | function | 904.00 | 0.72 |
| calculated | function | 148.00 | 0.72 |
| decimalsOf | function | 24.00 | 0.70 |
| isPercent | function | 2026.00 | 0.60 |

## Most time consuming parts of the sample by an edit of Electricity demand 2050

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.28 |

## Measured fields of only one page (0)
