# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 620 |
| load until the test script (ms) | 25.86 | 69.54 |
| - calc page build (ms) |  | 39.20 |
| test call of the page load (ms) | 41.60 | 83.13 |
| test call of the edits (ms) | 369.51 | 488.15 |
| test call of the parts of an edit (ms) | 90.72 | 166.47 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.19 | 10.85 | 9.1 |
| Construction time | 1.08 | 10.55 | 9.8 |
| Cost of capital (WACC, real) | 1.09 | 10.42 | 9.6 |
| Capacity factor | 1.02 | 9.39 | 9.2 |
| Operating cost incl. fuel, decommissioning, waste | 0.99 | 9.33 | 9.4 |
| Economic lifetime | 1.05 | 9.26 | 8.8 |
| Electricity demand 2050 | 0.98 | 8.71 | 8.9 |
| Interest-during-construction factor | 0.98 | 8.63 | 8.8 |
| Winter share of the renewable alternative | 0.99 | 8.63 | 8.7 |
| Winter share of nuclear output | 0.99 | 8.51 | 8.6 |
| mean | 1.04 | 9.43 | 9.1 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.66 |
| calc recalculate | step | 2.00 | 1.98 |
| calc read only fields | step | 2.00 | 0.58 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.78 |
| sorted | function | 944.00 | 1.44 |
| allKinds | function | 48.00 | 1.08 |
| property | function | 3284.00 | 1.08 |
| set outerHTML | html | 2.00 | 1.06 |
| unitOf | function | 364.00 | 0.78 |
| subItems | function | 896.00 | 0.72 |
| hasAll | function | 2754.00 | 0.68 |
| hasFlag | function | 606.00 | 0.68 |
| symbolOf | function | 982.00 | 0.64 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.15 |

## Measured fields of only one page (0)
