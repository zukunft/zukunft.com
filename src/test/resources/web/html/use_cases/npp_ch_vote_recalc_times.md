# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 30.72 | 66.06 |
| - calc page build (ms) |  | 31.48 |
| test call of the page load (ms) | 46.07 | 80.24 |
| test call of the edits (ms) | 367.58 | 441.88 |
| test call of the parts of an edit (ms) | 64.23 | 149.71 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.04 | 13.12 | 12.6 |
| Economic lifetime | 0.92 | 9.18 | 9.9 |
| Winter share of the renewable alternative | 0.89 | 8.91 | 10.0 |
| Capacity factor | 0.99 | 8.35 | 8.4 |
| Operating cost incl. fuel, decommissioning, waste | 0.93 | 7.89 | 8.5 |
| Interest-during-construction factor | 0.89 | 7.88 | 8.9 |
| Winter share of nuclear output | 0.87 | 7.86 | 9.0 |
| Cost of capital (WACC, real) | 1.15 | 7.70 | 6.7 |
| Construction time | 1.09 | 7.19 | 6.6 |
| Electricity demand 2050 | 0.91 | 7.09 | 7.8 |
| mean | 0.97 | 8.52 | 8.8 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.28 |
| calc recalculate | step | 2.00 | 1.90 |
| calc read only fields | step | 2.00 | 0.58 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.04 |
| sorted | function | 944.00 | 1.02 |
| set outerHTML | html | 2.00 | 0.98 |
| property | function | 3284.00 | 0.90 |
| unitOf | function | 364.00 | 0.82 |
| allKinds | function | 48.00 | 0.64 |
| subItems | function | 896.00 | 0.58 |
| symbolOf | function | 982.00 | 0.58 |
| calculated | function | 144.00 | 0.56 |
| resultTable | function | 2.00 | 0.56 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.12 |

## Measured fields of only one page (0)
