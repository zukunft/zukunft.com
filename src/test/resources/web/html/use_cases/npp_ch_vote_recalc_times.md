# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 21.00 | 57.86 |
| - calc page build (ms) |  | 27.36 |
| test call of the page load (ms) | 35.84 | 69.48 |
| test call of the edits (ms) | 359.79 | 410.96 |
| test call of the parts of an edit (ms) | 82.24 | 147.94 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.95 | 8.65 | 9.1 |
| Construction cost (overnight) | 0.86 | 8.01 | 9.3 |
| Construction time | 0.92 | 7.47 | 8.1 |
| Winter share of nuclear output | 0.79 | 7.36 | 9.3 |
| Operating cost incl. fuel, decommissioning, waste | 0.78 | 7.13 | 9.1 |
| Capacity factor | 0.86 | 7.04 | 8.2 |
| Economic lifetime | 0.86 | 6.91 | 8.0 |
| Electricity demand 2050 | 0.78 | 6.89 | 8.9 |
| Interest-during-construction factor | 0.83 | 6.77 | 8.1 |
| Winter share of the renewable alternative | 0.81 | 5.77 | 7.1 |
| mean | 0.84 | 7.20 | 8.5 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.14 |
| calc recalculate | step | 2.00 | 1.37 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 118):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| property | function | 3284.00 | 0.89 |
| lowerChemicalDigits | function | 2.00 | 0.85 |
| sorted | function | 944.00 | 0.83 |
| set outerHTML | html | 2.00 | 0.73 |
| unitOf | function | 364.00 | 0.53 |
| isPercent | function | 2021.00 | 0.53 |
| resultTable | function | 2.00 | 0.49 |
| hasFlag | function | 606.00 | 0.46 |
| hasType | function | 4855.00 | 0.45 |
| symbolOf | function | 982.00 | 0.39 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.10 |

## Measured fields of only one page (0)
