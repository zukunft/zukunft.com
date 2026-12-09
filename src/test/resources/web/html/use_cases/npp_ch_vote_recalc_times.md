# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 28.64 | 65.34 |
| - calc page build (ms) |  | 34.58 |
| test call of the page load (ms) | 43.99 | 84.02 |
| test call of the edits (ms) | 354.78 | 446.56 |
| test call of the parts of an edit (ms) | 73.94 | 155.17 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.86 | 10.11 | 11.7 |
| Electricity demand 2050 | 0.69 | 8.85 | 12.7 |
| Construction time | 0.85 | 8.80 | 10.4 |
| Construction cost (overnight) | 0.84 | 8.75 | 10.4 |
| Capacity factor | 0.76 | 7.63 | 10.0 |
| Winter share of nuclear output | 0.74 | 7.51 | 10.2 |
| Economic lifetime | 0.76 | 6.91 | 9.1 |
| Operating cost incl. fuel, decommissioning, waste | 0.74 | 6.70 | 9.0 |
| Winter share of the renewable alternative | 0.76 | 6.03 | 7.9 |
| Interest-during-construction factor | 0.76 | 5.99 | 7.9 |
| mean | 0.78 | 7.73 | 10.0 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.35 |
| calc recalculate | step | 2.00 | 1.37 |
| calc read only fields | step | 2.00 | 0.37 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 118):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.15 |
| sorted | function | 944.00 | 1.14 |
| set outerHTML | html | 2.00 | 1.03 |
| property | function | 3284.00 | 0.81 |
| unitOf | function | 364.00 | 0.62 |
| decimalsOf | function | 24.00 | 0.57 |
| allKinds | function | 48.00 | 0.51 |
| scaledUnit | function | 520.00 | 0.45 |
| hasFlag | function | 606.00 | 0.42 |
| symbolOf | function | 982.00 | 0.41 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.11 |

## Measured fields of only one page (0)
