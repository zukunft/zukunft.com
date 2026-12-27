# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 679 |
| load until the test script (ms) | 33.78 | 84.32 |
| - calc page build (ms) |  | 45.94 |
| test call of the page load (ms) | 47.77 | 107.87 |
| test call of the edits (ms) | 344.58 | 430.44 |
| test call of the parts of an edit (ms) | 72.24 | 193.83 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.49 | 14.86 | 10.0 |
| Construction time | 1.58 | 14.34 | 9.1 |
| Cost of capital (WACC, real) | 1.59 | 13.75 | 8.7 |
| Capacity factor | 1.44 | 12.93 | 9.0 |
| Economic lifetime | 1.43 | 12.76 | 9.0 |
| Operating cost incl. fuel, decommissioning, waste | 1.41 | 12.70 | 9.0 |
| Interest-during-construction factor | 1.34 | 12.65 | 9.4 |
| Electricity demand 2050 | 1.33 | 12.60 | 9.4 |
| Winter share of the renewable alternative | 1.31 | 12.40 | 9.4 |
| Winter share of nuclear output | 1.35 | 12.30 | 9.1 |
| mean | 1.43 | 13.13 | 9.2 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.46 |
| calc recalculate | step | 2.00 | 2.10 |
| calc read only fields | step | 2.00 | 1.32 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 126):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.94 |
| sorted | function | 952.00 | 1.46 |
| property | function | 3318.00 | 1.44 |
| allKinds | function | 48.00 | 1.14 |
| set outerHTML | html | 4.00 | 1.12 |
| unitOf | function | 370.00 | 0.84 |
| isPercent | function | 2026.00 | 0.80 |
| symbolOf | function | 1006.00 | 0.76 |
| triplesFrom | function | 4672.00 | 0.72 |
| hasType | function | 4892.00 | 0.70 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.16 |

## Measured fields of only one page (0)
