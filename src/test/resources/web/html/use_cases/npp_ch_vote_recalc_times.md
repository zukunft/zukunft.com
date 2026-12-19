# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 115 | 664 |
| load until the test script (ms) | 28.32 | 77.72 |
| - calc page build (ms) |  | 48.40 |
| test call of the page load (ms) | 41.82 | 91.67 |
| test call of the edits (ms) | 340.62 | 419.86 |
| test call of the parts of an edit (ms) | 66.42 | 173.49 |
| fields measured | 10 | 10 |
| fields not measured | 27 | 27 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost (overnight) | 1.34 | 15.53 | 11.6 |
| Construction time | 1.24 | 14.12 | 11.4 |
| Cost of capital (WACC, real) | 1.25 | 14.01 | 11.2 |
| Capacity factor | 1.14 | 13.50 | 11.9 |
| Operating cost incl. fuel, decommissioning, waste | 1.18 | 13.08 | 11.1 |
| Interest-during-construction factor | 1.08 | 12.85 | 11.9 |
| Economic lifetime | 1.11 | 12.80 | 11.6 |
| Electricity demand 2050 | 1.09 | 12.36 | 11.4 |
| Winter share of nuclear output | 1.10 | 10.70 | 9.7 |
| Winter share of the renewable alternative | 1.10 | 10.23 | 9.3 |
| mean | 1.16 | 12.92 | 11.1 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.02 |
| calc recalculate | step | 2.00 | 1.90 |
| calc read only fields | step | 2.00 | 1.12 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 125):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.72 |
| sorted | function | 952.00 | 1.64 |
| property | function | 3318.00 | 1.12 |
| allKinds | function | 48.00 | 1.08 |
| set outerHTML | html | 4.00 | 1.04 |
| symbolOf | function | 1006.00 | 0.80 |
| unitOf | function | 370.00 | 0.78 |
| resultTable | function | 2.00 | 0.60 |
| hasType | function | 4892.00 | 0.60 |
| subItems | function | 904.00 | 0.60 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.16 |

## Measured fields of only one page (0)
