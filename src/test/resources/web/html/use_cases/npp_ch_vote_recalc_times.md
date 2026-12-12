# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 29.04 | 66.48 |
| - calc page build (ms) |  | 30.86 |
| test call of the page load (ms) | 44.09 | 83.54 |
| test call of the edits (ms) | 357.72 | 457.44 |
| test call of the parts of an edit (ms) | 86.71 | 148.76 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Interest-during-construction factor | 0.96 | 9.07 | 9.4 |
| Operating cost incl. fuel, decommissioning, waste | 1.08 | 8.53 | 7.9 |
| Economic lifetime | 0.99 | 8.51 | 8.6 |
| Construction cost (overnight) | 0.96 | 8.43 | 8.8 |
| Cost of capital (WACC, real) | 1.25 | 8.08 | 6.5 |
| Winter share of nuclear output | 0.95 | 8.04 | 8.5 |
| Capacity factor | 1.02 | 7.99 | 7.9 |
| Electricity demand 2050 | 0.94 | 7.78 | 8.2 |
| Winter share of the renewable alternative | 1.01 | 7.73 | 7.6 |
| Construction time | 1.20 | 7.31 | 6.1 |
| mean | 1.04 | 8.15 | 7.9 |

## Most time consuming parts of the generated page by an edit of Interest-during-construction factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 15.06 |
| calc recalculate | step | 2.00 | 1.86 |
| calc read only fields | step | 2.00 | 0.52 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 944.00 | 1.20 |
| lowerChemicalDigits | function | 2.00 | 1.16 |
| property | function | 3284.00 | 0.98 |
| set outerHTML | html | 2.00 | 0.90 |
| allKinds | function | 48.00 | 0.74 |
| unitOf | function | 364.00 | 0.70 |
| decimalsOf | function | 24.00 | 0.66 |
| isPercent | function | 2026.00 | 0.64 |
| hasFlag | function | 606.00 | 0.54 |
| symbolOf | function | 982.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.11 |

## Measured fields of only one page (0)
