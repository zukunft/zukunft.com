# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 36.36 | 88.66 |
| - calc page build (ms) |  | 50.62 |
| test call of the page load (ms) | 53.08 | 109.76 |
| test call of the edits (ms) | 388.07 | 459.46 |
| test call of the parts of an edit (ms) | 64.64 | 207.01 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Interest-during-construction factor | 1.56 | 20.80 | 13.3 |
| Construction cost (overnight) | 1.69 | 16.24 | 9.6 |
| Cost of capital (WACC, real) | 1.55 | 15.18 | 9.8 |
| Construction time | 1.48 | 13.04 | 8.8 |
| Operating cost incl. fuel, decommissioning, waste | 1.54 | 13.03 | 8.4 |
| Economic lifetime | 1.48 | 12.69 | 8.6 |
| Capacity factor | 1.51 | 12.43 | 8.3 |
| Winter share of the renewable alternative | 1.56 | 11.74 | 7.5 |
| Winter share of nuclear output | 1.61 | 10.77 | 6.7 |
| Electricity demand 2050 | 1.55 | 9.69 | 6.2 |
| mean | 1.55 | 13.56 | 8.7 |

## Most time consuming parts of the generated page by an edit of Interest-during-construction factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.84 |
| calc recalculate | step | 2.00 | 2.18 |
| calc read only fields | step | 2.00 | 1.30 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.92 |
| sorted | function | 952.00 | 1.40 |
| allKinds | function | 48.00 | 1.34 |
| property | function | 3318.00 | 1.18 |
| set outerHTML | html | 4.00 | 1.16 |
| unitOf | function | 370.00 | 0.90 |
| symbolOf | function | 1006.00 | 0.76 |
| hasFlag | function | 614.00 | 0.74 |
| hasType | function | 4898.00 | 0.64 |
| isPercent | function | 2032.00 | 0.62 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.18 |

## Measured fields of only one page (0)
