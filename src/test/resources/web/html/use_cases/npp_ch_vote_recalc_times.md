# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 113 | 664 |
| load until the test script (ms) | 44.30 | 75.96 |
| - calc page build (ms) |  | 35.80 |
| test call of the page load (ms) | 62.87 | 90.50 |
| test call of the edits (ms) | 385.97 | 445.81 |
| test call of the parts of an edit (ms) | 74.85 | 197.25 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Winter share of the renewable alternative | 0.89 | 13.42 | 15.2 |
| Winter share of nuclear output | 1.01 | 13.35 | 13.2 |
| Electricity demand 2050 | 1.26 | 13.29 | 10.5 |
| Interest-during-construction factor | 1.21 | 11.55 | 9.6 |
| Operating cost incl. fuel, decommissioning, waste | 0.90 | 9.23 | 10.2 |
| Construction cost (overnight) | 1.47 | 8.50 | 5.8 |
| Cost of capital (WACC, real) | 1.73 | 7.69 | 4.4 |
| Economic lifetime | 1.03 | 7.67 | 7.4 |
| Capacity factor | 1.02 | 7.66 | 7.5 |
| Construction time | 1.11 | 7.31 | 6.6 |
| mean | 1.16 | 9.97 | 8.6 |

## Most time consuming parts of the generated page by an edit of Winter share of the renewable alternative

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.34 |
| calc recalculate | step | 2.00 | 1.52 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set outerHTML | html | 4.00 | 1.22 |
| lowerChemicalDigits | function | 2.00 | 0.88 |
| sorted | function | 952.00 | 0.84 |
| property | function | 3318.00 | 0.72 |
| unitOf | function | 370.00 | 0.58 |
| allKinds | function | 48.00 | 0.58 |
| hasType | function | 4896.00 | 0.46 |
| calculated | function | 148.00 | 0.46 |
| hasFlag | function | 614.00 | 0.42 |
| subItems | function | 904.00 | 0.42 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
