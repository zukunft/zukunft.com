# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 665 |
| load until the test script (ms) | 195.90 | 199.38 |
| - calc page build (ms) |  | 106.80 |
| test call of the page load (ms) | 329.66 | 261.87 |
| test call of the edits (ms) | 828.03 | 1212.02 |
| test call of the parts of an edit (ms) | 238.74 | 639.09 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Winter share of nuclear output | 4.09 | 62.80 | 15.4 |
| Economic lifetime | 2.23 | 56.94 | 25.5 |
| Operating cost incl. fuel, decommissioning, waste | 2.18 | 51.06 | 23.4 |
| Construction time | 2.13 | 46.12 | 21.7 |
| Interest-during-construction factor | 2.13 | 45.50 | 21.4 |
| Electricity demand 2050 | 2.00 | 45.40 | 22.7 |
| Capacity factor | 2.42 | 37.06 | 15.3 |
| Cost of capital (WACC, real) | 2.17 | 32.38 | 14.9 |
| Winter share of the renewable alternative | 11.20 | 31.62 | 2.8 |
| Construction cost (overnight) | 3.08 | 27.18 | 8.8 |
| mean | 3.36 | 43.61 | 13.0 |

## Most time consuming parts of the generated page by an edit of Winter share of nuclear output

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 33.20 |
| calc recalculate | step | 2.00 | 5.86 |
| calc read only fields | step | 2.00 | 1.58 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 48.00 | 3.54 |
| isMarker | function | 92.00 | 3.20 |
| signed | function | 548.00 | 3.16 |
| lowerChemicalDigits | function | 2.00 | 2.74 |
| unitTextOf | function | 1006.00 | 2.62 |
| set outerHTML | html | 4.00 | 2.56 |
| sorted | function | 952.00 | 2.44 |
| property | function | 3318.00 | 1.72 |
| roundedNumber | function | 118.00 | 1.30 |
| unitOf | function | 370.00 | 1.12 |

## Most time consuming parts of the sample by an edit of Winter share of the renewable alternative

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.31 |

## Measured fields of only one page (0)
