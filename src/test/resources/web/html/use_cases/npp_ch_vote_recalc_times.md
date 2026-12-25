# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 35.88 | 89.78 |
| - calc page build (ms) |  | 51.94 |
| test call of the page load (ms) | 64.78 | 115.89 |
| test call of the edits (ms) | 384.61 | 420.07 |
| test call of the parts of an edit (ms) | 72.17 | 228.27 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Capacity factor | 1.31 | 12.86 | 9.8 |
| Construction cost (overnight) | 1.37 | 12.47 | 9.1 |
| Economic lifetime | 1.16 | 12.27 | 10.6 |
| Construction time | 1.46 | 11.85 | 8.1 |
| Cost of capital (WACC, real) | 1.45 | 11.63 | 8.0 |
| Operating cost incl. fuel, decommissioning, waste | 1.19 | 11.35 | 9.5 |
| Winter share of the renewable alternative | 1.12 | 11.28 | 10.0 |
| Interest-during-construction factor | 1.19 | 11.07 | 9.3 |
| Winter share of nuclear output | 1.09 | 10.99 | 10.1 |
| Electricity demand 2050 | 1.12 | 10.73 | 9.6 |
| mean | 1.25 | 11.65 | 9.4 |

## Most time consuming parts of the generated page by an edit of Capacity factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.68 |
| calc recalculate | step | 2.00 | 2.46 |
| calc read only fields | step | 2.00 | 1.44 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 2.44 |
| lowerChemicalDigits | function | 2.00 | 2.22 |
| property | function | 3318.00 | 1.80 |
| allKinds | function | 48.00 | 1.58 |
| set outerHTML | html | 4.00 | 1.40 |
| symbolOf | function | 1006.00 | 1.20 |
| hasType | function | 4894.00 | 1.08 |
| unitOf | function | 370.00 | 0.88 |
| decimalsOf | function | 24.00 | 0.88 |
| hasFlag | function | 614.00 | 0.86 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.17 |

## Measured fields of only one page (0)
