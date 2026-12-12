# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 22.42 | 55.48 |
| - calc page build (ms) |  | 29.66 |
| test call of the page load (ms) | 38.21 | 69.24 |
| test call of the edits (ms) | 352.46 | 371.22 |
| test call of the parts of an edit (ms) | 66.00 | 129.79 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.84 | 7.43 | 8.8 |
| Cost of capital (WACC, real) | 0.87 | 6.69 | 7.7 |
| Capacity factor | 0.86 | 6.19 | 7.2 |
| Construction time | 0.85 | 5.98 | 7.0 |
| Operating cost incl. fuel, decommissioning, waste | 0.78 | 5.77 | 7.4 |
| Economic lifetime | 0.81 | 5.74 | 7.1 |
| Interest-during-construction factor | 0.75 | 5.65 | 7.5 |
| Winter share of nuclear output | 0.69 | 5.61 | 8.1 |
| Winter share of the renewable alternative | 0.64 | 5.59 | 8.7 |
| Electricity demand 2050 | 0.75 | 5.54 | 7.3 |
| mean | 0.79 | 6.02 | 7.7 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.05 |
| calc recalculate | step | 2.00 | 1.87 |
| calc read only fields | step | 2.00 | 0.39 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 0.81 |
| property | function | 3284.00 | 0.73 |
| set outerHTML | html | 2.00 | 0.69 |
| sorted | function | 944.00 | 0.67 |
| evaluate | function | 62.00 | 0.64 |
| allKinds | function | 48.00 | 0.55 |
| unitOf | function | 364.00 | 0.55 |
| hasFlag | function | 606.00 | 0.48 |
| hasType | function | 4854.00 | 0.46 |
| triplesFrom | function | 4620.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.09 |

## Measured fields of only one page (0)
