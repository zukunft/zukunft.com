# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 26.44 | 96.80 |
| - calc page build (ms) |  | 49.84 |
| test call of the page load (ms) | 42.26 | 113.49 |
| test call of the edits (ms) | 341.37 | 488.71 |
| test call of the parts of an edit (ms) | 66.13 | 174.49 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.28 | 11.78 | 9.2 |
| Cost of capital (WACC, real) | 1.20 | 10.15 | 8.4 |
| Operating cost incl. fuel, decommissioning, waste | 1.03 | 9.47 | 9.2 |
| Electricity demand 2050 | 1.07 | 9.23 | 8.6 |
| Capacity factor | 1.08 | 9.19 | 8.5 |
| Construction time | 1.11 | 9.05 | 8.2 |
| Economic lifetime | 1.10 | 8.98 | 8.2 |
| Interest-during-construction factor | 1.03 | 8.92 | 8.7 |
| Winter share of nuclear output | 1.04 | 8.68 | 8.3 |
| Winter share of the renewable alternative | 1.05 | 8.57 | 8.1 |
| mean | 1.10 | 9.40 | 8.6 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.84 |
| calc recalculate | step | 2.00 | 2.14 |
| calc read only fields | step | 2.00 | 0.66 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.84 |
| sorted | function | 944.00 | 1.42 |
| set outerHTML | html | 2.00 | 1.26 |
| property | function | 3284.00 | 1.22 |
| allKinds | function | 48.00 | 1.06 |
| subItems | function | 896.00 | 0.82 |
| unitOf | function | 364.00 | 0.76 |
| symbolOf | function | 982.00 | 0.76 |
| scaledUnit | function | 520.00 | 0.70 |
| hasFlag | function | 606.00 | 0.66 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.17 |

## Measured fields of only one page (0)
