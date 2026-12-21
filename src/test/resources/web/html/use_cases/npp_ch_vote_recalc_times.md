# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 665 |
| load until the test script (ms) | 35.98 | 88.88 |
| - calc page build (ms) |  | 52.20 |
| test call of the page load (ms) | 62.70 | 112.25 |
| test call of the edits (ms) | 382.64 | 427.19 |
| test call of the parts of an edit (ms) | 75.97 | 197.54 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.48 | 14.06 | 9.5 |
| Construction time | 1.44 | 11.86 | 8.2 |
| Economic lifetime | 1.31 | 11.72 | 9.0 |
| Cost of capital (WACC, real) | 1.45 | 11.57 | 8.0 |
| Operating cost incl. fuel, decommissioning, waste | 1.27 | 11.56 | 9.1 |
| Winter share of nuclear output | 1.53 | 11.54 | 7.6 |
| Winter share of the renewable alternative | 1.49 | 11.50 | 7.7 |
| Capacity factor | 1.34 | 11.42 | 8.5 |
| Interest-during-construction factor | 1.44 | 11.27 | 7.8 |
| Electricity demand 2050 | 1.44 | 11.11 | 7.7 |
| mean | 1.42 | 11.76 | 8.3 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.74 |
| calc recalculate | step | 2.00 | 2.16 |
| calc read only fields | step | 2.00 | 1.18 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.98 |
| sorted | function | 952.00 | 1.92 |
| allKinds | function | 48.00 | 1.14 |
| set outerHTML | html | 4.00 | 1.10 |
| property | function | 3318.00 | 0.94 |
| hasFlag | function | 614.00 | 0.80 |
| subItems | function | 904.00 | 0.78 |
| unitOf | function | 370.00 | 0.72 |
| decimalsOf | function | 24.00 | 0.62 |
| hasType | function | 4892.00 | 0.62 |

## Most time consuming parts of the sample by an edit of Winter share of nuclear output

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.17 |

## Measured fields of only one page (0)
