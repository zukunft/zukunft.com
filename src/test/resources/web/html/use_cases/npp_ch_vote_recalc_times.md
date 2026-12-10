# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 43.16 | 78.48 |
| - calc page build (ms) |  | 38.32 |
| test call of the page load (ms) | 68.48 | 96.13 |
| test call of the edits (ms) | 365.29 | 460.60 |
| test call of the parts of an edit (ms) | 78.09 | 188.28 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.57 | 10.58 | 6.8 |
| Construction time | 1.35 | 10.14 | 7.5 |
| Cost of capital (WACC, real) | 1.41 | 9.65 | 6.8 |
| Economic lifetime | 1.10 | 9.21 | 8.4 |
| Winter share of nuclear output | 1.06 | 9.18 | 8.7 |
| Operating cost incl. fuel, decommissioning, waste | 1.03 | 8.51 | 8.2 |
| Interest-during-construction factor | 0.98 | 8.19 | 8.3 |
| Electricity demand 2050 | 1.11 | 8.09 | 7.3 |
| Winter share of the renewable alternative | 0.94 | 7.95 | 8.5 |
| Capacity factor | 1.15 | 7.81 | 6.8 |
| mean | 1.17 | 8.93 | 7.6 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 21.90 |
| calc recalculate | step | 2.00 | 3.06 |
| calc read only fields | step | 2.00 | 0.66 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 944.00 | 1.98 |
| lowerChemicalDigits | function | 2.00 | 1.76 |
| symbolOf | function | 982.00 | 1.30 |
| set outerHTML | html | 2.00 | 1.20 |
| property | function | 3284.00 | 1.02 |
| allKinds | function | 48.00 | 1.00 |
| calculated | function | 144.00 | 0.90 |
| subItems | function | 896.00 | 0.84 |
| unitOf | function | 364.00 | 0.78 |
| scaledUnit | function | 520.00 | 0.78 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.17 |

## Measured fields of only one page (0)
