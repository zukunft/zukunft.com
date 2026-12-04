# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 618 |
| load until the test script (ms) | 25.24 | 66.40 |
| - calc page build (ms) |  | 38.80 |
| test call of the page load (ms) | 40.00 | 81.25 |
| test call of the edits (ms) | 370.69 | 472.43 |
| test call of the parts of an edit (ms) | 104.24 | 184.86 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction time | 1.12 | 11.22 | 10.0 |
| Construction cost (overnight) | 1.24 | 10.71 | 8.6 |
| Cost of capital (WACC, real) | 1.13 | 10.53 | 9.3 |
| Capacity factor | 1.07 | 10.41 | 9.7 |
| Economic lifetime | 1.04 | 9.07 | 8.7 |
| Electricity demand 2050 | 1.04 | 9.06 | 8.7 |
| Interest-during-construction factor | 1.03 | 8.74 | 8.5 |
| Winter share of nuclear output | 1.22 | 8.71 | 7.1 |
| Winter share of the renewable alternative | 1.06 | 8.70 | 8.2 |
| Operating cost incl. fuel, decommissioning, waste | 1.10 | 8.59 | 7.8 |
| mean | 1.11 | 9.57 | 8.7 |

## Most time consuming parts of the generated page by an edit of Construction time

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 19.40 |
| calc recalculate | step | 2.00 | 2.30 |
| calc read only fields | step | 2.00 | 0.76 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.98 |
| property | function | 3284.00 | 1.76 |
| sorted | function | 944.00 | 1.54 |
| set outerHTML | html | 2.00 | 1.24 |
| allKinds | function | 48.00 | 1.12 |
| hasFlag | function | 606.00 | 0.76 |
| calculated | function | 144.00 | 0.74 |
| symbolOf | function | 982.00 | 0.70 |
| scaledUnit | function | 520.00 | 0.68 |
| unitOf | function | 364.00 | 0.66 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.17 |

## Measured fields of only one page (0)
