# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 677 |
| load until the test script (ms) | 134.06 | 238.70 |
| - calc page build (ms) |  | 103.00 |
| test call of the page load (ms) | 232.10 | 328.69 |
| test call of the edits (ms) | 604.65 | 853.18 |
| test call of the parts of an edit (ms) | 150.63 | 317.88 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 2.60 | 65.32 | 25.1 |
| Capacity factor | 3.06 | 39.36 | 12.9 |
| Economic lifetime | 2.16 | 27.18 | 12.6 |
| Winter share of nuclear output | 1.95 | 23.44 | 12.0 |
| Cost of capital (WACC, real) | 3.58 | 23.34 | 6.5 |
| Construction time | 4.42 | 21.54 | 4.9 |
| Operating cost incl. fuel, decommissioning, waste | 3.50 | 21.12 | 6.0 |
| Winter share of the renewable alternative | 2.28 | 20.72 | 9.1 |
| Interest-during-construction factor | 2.88 | 18.33 | 6.4 |
| Electricity demand 2050 | 1.96 | 18.32 | 9.3 |
| mean | 2.84 | 27.87 | 9.8 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 24.64 |
| calc recalculate | step | 2.00 | 3.20 |
| calc read only fields | step | 2.00 | 1.52 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 2.34 |
| sorted | function | 952.00 | 2.06 |
| property | function | 3318.00 | 1.62 |
| allKinds | function | 48.00 | 1.60 |
| set outerHTML | html | 4.00 | 1.38 |
| subItems | function | 904.00 | 1.20 |
| unitOf | function | 370.00 | 1.04 |
| isPercent | function | 2026.00 | 0.98 |
| symbolOf | function | 1006.00 | 0.94 |
| triplesFrom | function | 4672.00 | 0.88 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.29 |

## Measured fields of only one page (0)
