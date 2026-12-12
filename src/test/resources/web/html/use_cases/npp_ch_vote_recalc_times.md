# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 622 |
| load until the test script (ms) | 26.26 | 56.26 |
| - calc page build (ms) |  | 32.18 |
| test call of the page load (ms) | 40.31 | 70.79 |
| test call of the edits (ms) | 355.30 | 354.01 |
| test call of the parts of an edit (ms) | 59.07 | 128.98 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.76 | 6.71 | 8.8 |
| Construction time | 0.79 | 6.30 | 7.9 |
| Cost of capital (WACC, real) | 0.82 | 5.99 | 7.3 |
| Capacity factor | 0.78 | 5.95 | 7.6 |
| Operating cost incl. fuel, decommissioning, waste | 0.77 | 5.86 | 7.7 |
| Economic lifetime | 0.72 | 5.67 | 7.9 |
| Interest-during-construction factor | 0.66 | 5.64 | 8.5 |
| Electricity demand 2050 | 0.70 | 5.57 | 8.0 |
| Winter share of the renewable alternative | 0.67 | 5.45 | 8.2 |
| Winter share of nuclear output | 0.70 | 5.35 | 7.6 |
| mean | 0.74 | 5.85 | 7.9 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.17 |
| calc recalculate | step | 2.00 | 1.26 |
| calc read only fields | step | 2.00 | 0.39 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| property | function | 3284.00 | 0.77 |
| lowerChemicalDigits | function | 2.00 | 0.75 |
| sorted | function | 944.00 | 0.67 |
| set outerHTML | html | 2.00 | 0.67 |
| unitOf | function | 364.00 | 0.51 |
| subItems | function | 896.00 | 0.47 |
| allKinds | function | 48.00 | 0.46 |
| triplesFrom | function | 4620.00 | 0.44 |
| symbolOf | function | 982.00 | 0.42 |
| calculated | function | 144.00 | 0.39 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.10 |

## Measured fields of only one page (0)
