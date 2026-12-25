# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 80.04 | 90.82 |
| - calc page build (ms) |  | 53.10 |
| test call of the page load (ms) | 142.35 | 109.14 |
| test call of the edits (ms) | 428.18 | 434.28 |
| test call of the parts of an edit (ms) | 77.79 | 215.73 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.71 | 16.21 | 9.5 |
| Cost of capital (WACC, real) | 1.71 | 15.09 | 8.8 |
| Construction time | 1.74 | 14.36 | 8.3 |
| Electricity demand 2050 | 1.17 | 12.52 | 10.7 |
| Capacity factor | 1.57 | 12.50 | 8.0 |
| Economic lifetime | 1.60 | 12.47 | 7.8 |
| Operating cost incl. fuel, decommissioning, waste | 1.30 | 12.16 | 9.4 |
| Interest-during-construction factor | 1.19 | 12.13 | 10.2 |
| Winter share of the renewable alternative | 1.34 | 12.08 | 9.0 |
| Winter share of nuclear output | 1.23 | 11.62 | 9.4 |
| mean | 1.45 | 13.11 | 9.0 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 20.16 |
| calc recalculate | step | 2.00 | 2.34 |
| calc read only fields | step | 2.00 | 1.34 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.12 |
| sorted | function | 952.00 | 1.76 |
| allKinds | function | 48.00 | 1.38 |
| set outerHTML | html | 4.00 | 1.28 |
| property | function | 3318.00 | 1.26 |
| subItems | function | 904.00 | 0.96 |
| hasType | function | 4892.00 | 0.82 |
| symbolOf | function | 1006.00 | 0.78 |
| triplesFrom | function | 4672.00 | 0.74 |
| decimalsOf | function | 24.00 | 0.74 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.20 |

## Measured fields of only one page (0)
