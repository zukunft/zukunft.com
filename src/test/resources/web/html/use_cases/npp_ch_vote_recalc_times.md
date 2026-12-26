# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 34.82 | 78.44 |
| - calc page build (ms) |  | 46.58 |
| test call of the page load (ms) | 57.87 | 99.14 |
| test call of the edits (ms) | 372.93 | 422.82 |
| test call of the parts of an edit (ms) | 76.47 | 183.87 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.43 | 12.77 | 9.0 |
| Construction time | 1.40 | 11.80 | 8.4 |
| Cost of capital (WACC, real) | 1.51 | 11.63 | 7.7 |
| Economic lifetime | 1.32 | 10.96 | 8.3 |
| Capacity factor | 1.35 | 10.93 | 8.1 |
| Winter share of nuclear output | 1.22 | 10.61 | 8.7 |
| Operating cost incl. fuel, decommissioning, waste | 1.35 | 10.60 | 7.8 |
| Interest-during-construction factor | 1.24 | 10.47 | 8.5 |
| Winter share of the renewable alternative | 1.24 | 10.34 | 8.3 |
| Electricity demand 2050 | 1.21 | 10.27 | 8.5 |
| mean | 1.33 | 11.04 | 8.3 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.14 |
| calc recalculate | step | 2.00 | 2.00 |
| calc read only fields | step | 2.00 | 1.12 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.74 |
| sorted | function | 952.00 | 1.50 |
| allKinds | function | 48.00 | 1.06 |
| set outerHTML | html | 4.00 | 1.04 |
| property | function | 3318.00 | 1.02 |
| hasFlag | function | 614.00 | 0.90 |
| unitOf | function | 370.00 | 0.70 |
| decimalsOf | function | 24.00 | 0.68 |
| resultTable | function | 2.00 | 0.68 |
| triplesFrom | function | 4672.00 | 0.66 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.15 |

## Measured fields of only one page (0)
