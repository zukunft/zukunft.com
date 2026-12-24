# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 38.26 | 125.88 |
| - calc page build (ms) |  | 74.24 |
| test call of the page load (ms) | 58.88 | 161.78 |
| test call of the edits (ms) | 389.11 | 455.63 |
| test call of the parts of an edit (ms) | 86.32 | 208.58 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction time | 1.88 | 17.65 | 9.4 |
| Construction cost (overnight) | 1.63 | 15.45 | 9.5 |
| Cost of capital (WACC, real) | 1.71 | 15.33 | 9.0 |
| Capacity factor | 1.72 | 14.83 | 8.6 |
| Economic lifetime | 1.73 | 11.44 | 6.6 |
| Winter share of the renewable alternative | 1.47 | 11.10 | 7.6 |
| Operating cost incl. fuel, decommissioning, waste | 1.77 | 10.97 | 6.2 |
| Winter share of nuclear output | 1.51 | 10.97 | 7.3 |
| Interest-during-construction factor | 1.65 | 10.57 | 6.4 |
| Electricity demand 2050 | 1.60 | 10.51 | 6.6 |
| mean | 1.67 | 12.88 | 7.7 |

## Most time consuming parts of the generated page by an edit of Construction time

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.04 |
| calc recalculate | step | 2.00 | 1.90 |
| calc read only fields | step | 2.00 | 1.14 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.68 |
| sorted | function | 952.00 | 1.48 |
| allKinds | function | 48.00 | 1.14 |
| property | function | 3318.00 | 1.12 |
| set outerHTML | html | 4.00 | 1.10 |
| isPercent | function | 2026.00 | 0.72 |
| subItems | function | 904.00 | 0.70 |
| triplesFrom | function | 4672.00 | 0.68 |
| symbolOf | function | 1006.00 | 0.66 |
| hasFlag | function | 614.00 | 0.64 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.24 |

## Measured fields of only one page (0)
