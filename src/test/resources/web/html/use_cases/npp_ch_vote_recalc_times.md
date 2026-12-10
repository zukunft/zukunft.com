# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 29.58 | 53.98 |
| - calc page build (ms) |  | 26.54 |
| test call of the page load (ms) | 43.83 | 66.49 |
| test call of the edits (ms) | 354.00 | 387.13 |
| test call of the parts of an edit (ms) | 70.54 | 141.74 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.77 | 7.49 | 9.7 |
| Construction cost (overnight) | 0.73 | 7.03 | 9.6 |
| Operating cost incl. fuel, decommissioning, waste | 0.69 | 6.95 | 10.1 |
| Winter share of nuclear output | 0.70 | 6.94 | 9.9 |
| Electricity demand 2050 | 0.66 | 6.77 | 10.2 |
| Economic lifetime | 0.70 | 6.75 | 9.6 |
| Winter share of the renewable alternative | 0.66 | 6.59 | 10.0 |
| Capacity factor | 0.73 | 6.47 | 8.9 |
| Construction time | 0.76 | 6.44 | 8.5 |
| Interest-during-construction factor | 0.67 | 6.02 | 9.0 |
| mean | 0.71 | 6.75 | 9.5 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.00 |
| calc recalculate | step | 2.00 | 1.50 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 118):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 944.00 | 1.40 |
| lowerChemicalDigits | function | 2.00 | 0.75 |
| allKinds | function | 48.00 | 0.72 |
| set outerHTML | html | 2.00 | 0.70 |
| property | function | 3284.00 | 0.68 |
| triplesFrom | function | 4620.00 | 0.52 |
| subItems | function | 896.00 | 0.45 |
| unitOf | function | 364.00 | 0.42 |
| scaledUnit | function | 520.00 | 0.39 |
| symbolOf | function | 982.00 | 0.37 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.09 |

## Measured fields of only one page (0)
