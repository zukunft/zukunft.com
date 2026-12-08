# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 25.76 | 52.64 |
| - calc page build (ms) |  | 25.54 |
| test call of the page load (ms) | 39.20 | 63.81 |
| test call of the edits (ms) | 355.85 | 389.77 |
| test call of the parts of an edit (ms) | 73.36 | 129.91 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.73 | 6.72 | 9.2 |
| Winter share of the renewable alternative | 0.70 | 6.22 | 8.9 |
| Cost of capital (WACC, real) | 0.75 | 6.20 | 8.3 |
| Construction time | 0.72 | 5.87 | 8.1 |
| Operating cost incl. fuel, decommissioning, waste | 0.64 | 5.82 | 9.1 |
| Electricity demand 2050 | 0.68 | 5.82 | 8.6 |
| Capacity factor | 0.70 | 5.73 | 8.2 |
| Economic lifetime | 0.66 | 5.71 | 8.6 |
| Interest-during-construction factor | 0.67 | 5.68 | 8.4 |
| Winter share of nuclear output | 0.67 | 5.61 | 8.3 |
| mean | 0.69 | 5.94 | 8.6 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.01 |
| calc recalculate | step | 2.00 | 1.32 |
| calc read only fields | step | 2.00 | 0.33 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set outerHTML | html | 2.00 | 0.78 |
| lowerChemicalDigits | function | 2.00 | 0.74 |
| property | function | 3284.00 | 0.71 |
| sorted | function | 944.00 | 0.66 |
| hasType | function | 4854.00 | 0.52 |
| isPercent | function | 2020.00 | 0.51 |
| hasFlag | function | 606.00 | 0.42 |
| allKinds | function | 48.00 | 0.38 |
| subItems | function | 896.00 | 0.37 |
| triplesFrom | function | 4620.00 | 0.36 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.09 |

## Measured fields of only one page (0)
