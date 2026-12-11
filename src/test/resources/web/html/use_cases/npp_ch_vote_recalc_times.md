# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 28.62 | 52.58 |
| - calc page build (ms) |  | 25.02 |
| test call of the page load (ms) | 43.76 | 64.87 |
| test call of the edits (ms) | 359.00 | 377.55 |
| test call of the parts of an edit (ms) | 73.19 | 152.94 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.68 | 6.19 | 9.0 |
| Construction cost (overnight) | 1.02 | 6.06 | 6.0 |
| Economic lifetime | 0.61 | 5.87 | 9.6 |
| Construction time | 0.67 | 5.80 | 8.7 |
| Capacity factor | 0.64 | 5.77 | 9.0 |
| Operating cost incl. fuel, decommissioning, waste | 0.63 | 5.71 | 9.1 |
| Interest-during-construction factor | 0.67 | 5.56 | 8.2 |
| Winter share of the renewable alternative | 0.91 | 5.27 | 5.8 |
| Electricity demand 2050 | 0.61 | 5.27 | 8.7 |
| Winter share of nuclear output | 0.60 | 5.02 | 8.4 |
| mean | 0.70 | 5.65 | 8.0 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.13 |
| calc recalculate | step | 2.00 | 2.05 |
| calc read only fields | step | 2.00 | 0.38 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 118):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calculated | function | 144.00 | 0.98 |
| lowerChemicalDigits | function | 2.00 | 0.80 |
| sorted | function | 944.00 | 0.75 |
| set outerHTML | html | 2.00 | 0.74 |
| property | function | 3284.00 | 0.63 |
| allKinds | function | 48.00 | 0.63 |
| subItems | function | 896.00 | 0.46 |
| triplesFrom | function | 4620.00 | 0.41 |
| unitOf | function | 364.00 | 0.41 |
| decimalsOf | function | 24.00 | 0.40 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.10 |

## Measured fields of only one page (0)
