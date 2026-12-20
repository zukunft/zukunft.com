# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 29.70 | 87.40 |
| - calc page build (ms) |  | 54.18 |
| test call of the page load (ms) | 51.02 | 106.50 |
| test call of the edits (ms) | 347.71 | 397.54 |
| test call of the parts of an edit (ms) | 67.67 | 203.80 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.47 | 12.91 | 8.8 |
| Cost of capital (WACC, real) | 1.55 | 12.46 | 8.0 |
| Construction time | 1.39 | 12.23 | 8.8 |
| Interest-during-construction factor | 1.29 | 11.85 | 9.2 |
| Capacity factor | 1.32 | 11.83 | 9.0 |
| Operating cost incl. fuel, decommissioning, waste | 1.36 | 11.58 | 8.5 |
| Economic lifetime | 1.33 | 11.49 | 8.7 |
| Winter share of the renewable alternative | 1.23 | 11.28 | 9.1 |
| Winter share of nuclear output | 1.25 | 11.22 | 9.0 |
| Electricity demand 2050 | 1.27 | 11.14 | 8.8 |
| mean | 1.35 | 11.80 | 8.8 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 20.14 |
| calc recalculate | step | 2.00 | 2.24 |
| calc read only fields | step | 2.00 | 1.26 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.04 |
| sorted | function | 952.00 | 1.94 |
| property | function | 3318.00 | 1.32 |
| allKinds | function | 48.00 | 1.20 |
| set outerHTML | html | 4.00 | 1.16 |
| hasType | function | 4892.00 | 0.94 |
| unitOf | function | 370.00 | 0.84 |
| subItems | function | 904.00 | 0.82 |
| hasFlag | function | 614.00 | 0.76 |
| resultTable | function | 2.00 | 0.68 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.20 |

## Measured fields of only one page (0)
