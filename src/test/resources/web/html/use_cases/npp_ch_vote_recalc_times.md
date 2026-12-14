# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 24.22 | 55.62 |
| - calc page build (ms) |  | 30.14 |
| test call of the page load (ms) | 38.29 | 68.70 |
| test call of the edits (ms) | 355.40 | 377.96 |
| test call of the parts of an edit (ms) | 65.93 | 126.32 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Interest-during-construction factor | 0.66 | 8.01 | 12.1 |
| Cost of capital (WACC, real) | 0.70 | 6.98 | 9.9 |
| Operating cost incl. fuel, decommissioning, waste | 0.65 | 6.95 | 10.8 |
| Construction cost (overnight) | 0.68 | 6.67 | 9.8 |
| Construction time | 0.65 | 6.27 | 9.6 |
| Electricity demand 2050 | 0.68 | 6.20 | 9.1 |
| Capacity factor | 0.64 | 6.15 | 9.6 |
| Winter share of the renewable alternative | 0.60 | 6.06 | 10.1 |
| Winter share of nuclear output | 0.63 | 5.77 | 9.2 |
| Economic lifetime | 0.61 | 5.54 | 9.1 |
| mean | 0.65 | 6.46 | 9.9 |

## Most time consuming parts of the generated page by an edit of Interest-during-construction factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 9.73 |
| calc recalculate | step | 2.00 | 1.17 |
| calc read only fields | step | 2.00 | 0.64 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| symbolOf | function | 1006.00 | 0.91 |
| lowerChemicalDigits | function | 2.00 | 0.70 |
| sorted | function | 952.00 | 0.70 |
| set outerHTML | html | 4.00 | 0.63 |
| property | function | 3318.00 | 0.62 |
| allKinds | function | 48.00 | 0.55 |
| unitOf | function | 370.00 | 0.46 |
| isPercent | function | 2032.00 | 0.36 |
| subItems | function | 904.00 | 0.36 |
| triplesFrom | function | 4672.00 | 0.36 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.09 |

## Measured fields of only one page (0)
