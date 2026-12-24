# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 84.22 | 134.80 |
| - calc page build (ms) |  | 80.24 |
| test call of the page load (ms) | 149.31 | 164.18 |
| test call of the edits (ms) | 455.26 | 562.44 |
| test call of the parts of an edit (ms) | 120.19 | 267.44 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 2.29 | 20.92 | 9.1 |
| Winter share of nuclear output | 2.90 | 20.90 | 7.2 |
| Operating cost incl. fuel, decommissioning, waste | 2.67 | 20.20 | 7.6 |
| Electricity demand 2050 | 2.72 | 20.14 | 7.4 |
| Winter share of the renewable alternative | 2.70 | 16.41 | 6.1 |
| Cost of capital (WACC, real) | 2.23 | 16.15 | 7.3 |
| Construction time | 2.72 | 15.50 | 5.7 |
| Economic lifetime | 2.94 | 15.48 | 5.3 |
| Capacity factor | 2.56 | 15.38 | 6.0 |
| Interest-during-construction factor | 2.25 | 13.64 | 6.1 |
| mean | 2.60 | 17.47 | 6.7 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.66 |
| calc recalculate | step | 2.00 | 3.00 |
| calc read only fields | step | 2.00 | 2.10 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.76 |
| sorted | function | 952.00 | 2.02 |
| set outerHTML | html | 4.00 | 1.78 |
| property | function | 3318.00 | 1.74 |
| allKinds | function | 48.00 | 1.40 |
| hasType | function | 4892.00 | 1.10 |
| unitOf | function | 370.00 | 1.04 |
| decimalsOf | function | 24.00 | 0.96 |
| triplesFrom | function | 4672.00 | 0.88 |
| symbolOf | function | 1006.00 | 0.88 |

## Most time consuming parts of the sample by an edit of Economic lifetime

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.35 |

## Measured fields of only one page (0)
