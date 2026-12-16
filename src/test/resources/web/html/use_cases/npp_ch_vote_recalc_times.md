# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 31.80 | 61.26 |
| - calc page build (ms) |  | 31.32 |
| test call of the page load (ms) | 46.77 | 77.57 |
| test call of the edits (ms) | 354.65 | 392.61 |
| test call of the parts of an edit (ms) | 76.43 | 141.14 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cost of capital (WACC, real) | 0.73 | 11.43 | 15.7 |
| Construction time | 0.70 | 8.28 | 11.9 |
| Construction cost (overnight) | 0.82 | 8.02 | 9.8 |
| Winter share of nuclear output | 0.72 | 7.47 | 10.3 |
| Winter share of the renewable alternative | 0.68 | 6.53 | 9.6 |
| Capacity factor | 0.66 | 6.46 | 9.8 |
| Electricity demand 2050 | 0.64 | 6.13 | 9.6 |
| Interest-during-construction factor | 0.71 | 5.95 | 8.3 |
| Economic lifetime | 0.63 | 5.90 | 9.4 |
| Operating cost incl. fuel, decommissioning, waste | 0.66 | 5.84 | 8.9 |
| mean | 0.69 | 7.20 | 10.4 |

## Most time consuming parts of the generated page by an edit of Cost of capital (WACC, real)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 9.87 |
| calc recalculate | step | 2.00 | 1.28 |
| calc read only fields | step | 2.00 | 0.77 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 0.83 |
| lowerChemicalDigits | function | 2.00 | 0.76 |
| set outerHTML | html | 4.00 | 0.74 |
| property | function | 3318.00 | 0.73 |
| allKinds | function | 48.00 | 0.54 |
| unitOf | function | 370.00 | 0.53 |
| subItems | function | 904.00 | 0.44 |
| decimalsOf | function | 24.00 | 0.40 |
| calculated | function | 148.00 | 0.35 |
| hasType | function | 4893.00 | 0.34 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.10 |

## Measured fields of only one page (0)
