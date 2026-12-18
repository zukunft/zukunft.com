# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 28.26 | 70.76 |
| - calc page build (ms) |  | 36.86 |
| test call of the page load (ms) | 48.08 | 85.31 |
| test call of the edits (ms) | 372.77 | 463.02 |
| test call of the parts of an edit (ms) | 74.39 | 160.32 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 0.99 | 10.23 | 10.4 |
| Cost of capital (WACC, real) | 0.93 | 9.36 | 10.0 |
| Operating cost incl. fuel, decommissioning, waste | 1.02 | 9.25 | 9.0 |
| Interest-during-construction factor | 0.80 | 8.83 | 11.0 |
| Capacity factor | 0.92 | 8.63 | 9.4 |
| Winter share of nuclear output | 0.81 | 8.48 | 10.5 |
| Winter share of the renewable alternative | 0.85 | 8.47 | 9.9 |
| Construction time | 0.91 | 8.44 | 9.3 |
| Economic lifetime | 0.83 | 8.16 | 9.9 |
| Electricity demand 2050 | 0.80 | 7.99 | 10.0 |
| mean | 0.89 | 8.78 | 9.9 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.54 |
| calc recalculate | step | 2.00 | 1.74 |
| calc read only fields | step | 2.00 | 1.02 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 952.00 | 1.34 |
| lowerChemicalDigits | function | 2.00 | 1.10 |
| allKinds | function | 48.00 | 1.06 |
| set outerHTML | html | 4.00 | 1.04 |
| property | function | 3318.00 | 0.80 |
| triplesFrom | function | 4672.00 | 0.70 |
| symbolOf | function | 1006.00 | 0.64 |
| decimalsOf | function | 24.00 | 0.62 |
| unitOf | function | 370.00 | 0.56 |
| hasType | function | 4892.00 | 0.50 |

## Most time consuming parts of the sample by an edit of Operating cost incl. fuel, decommissioning, waste

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.14 |

## Measured fields of only one page (0)
