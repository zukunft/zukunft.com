# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 24.30 | 48.02 |
| - calc page build (ms) |  | 25.46 |
| test call of the page load (ms) | 38.15 | 62.37 |
| test call of the edits (ms) | 356.98 | 385.49 |
| test call of the parts of an edit (ms) | 60.84 | 133.14 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.83 | 8.37 | 10.0 |
| Construction cost (overnight) | 0.78 | 6.99 | 9.0 |
| Construction time | 0.79 | 6.38 | 8.1 |
| Capacity factor | 0.75 | 6.31 | 8.4 |
| Economic lifetime | 0.71 | 6.16 | 8.7 |
| Operating cost incl. fuel, decommissioning, waste | 0.73 | 6.15 | 8.5 |
| Interest-during-construction factor | 0.70 | 6.02 | 8.6 |
| Electricity demand 2050 | 0.64 | 6.01 | 9.3 |
| Winter share of nuclear output | 0.63 | 6.00 | 9.5 |
| Winter share of the renewable alternative | 0.67 | 5.94 | 8.9 |
| mean | 0.72 | 6.43 | 8.9 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.16 |
| calc recalculate | step | 2.00 | 1.35 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 118):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.73 |
| sorted | function | 944.00 | 0.69 |
| unitPartText | function | 584.00 | 0.69 |
| property | function | 3284.00 | 0.63 |
| set outerHTML | html | 2.00 | 0.61 |
| allKinds | function | 48.00 | 0.60 |
| unitOf | function | 364.00 | 0.50 |
| hasFlag | function | 606.00 | 0.45 |
| hasType | function | 4855.00 | 0.41 |
| decimalsOf | function | 24.00 | 0.39 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.09 |

## Measured fields of only one page (0)
