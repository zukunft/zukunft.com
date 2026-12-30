# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 70.54 | 109.14 | 97.32 | 2.2 |
| - calc page build (ms) | | 62.16 | 55.42 | 1.1 |
| test call of the page load (ms) | 100.59 | 126.27 | 122.74 | 1.7 |
| test call of the edits (ms) | 392.79 | 481.95 | 394.50 | 1.2 |
| test call of the parts of an edit (ms) | 95.64 | 277.58 | 230.51 | 1.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Interest-during-construction factor | 1.73 | 18.14 | 10.5 | 11.63 | 1.6 |
| Operating cost incl. fuel, decommissioning, waste | 1.29 | 17.51 | 13.5 | 11.30 | 1.5 |
| Construction cost (overnight) | 2.56 | 17.07 | 6.7 | 14.09 | 1.9 |
| Electricity demand 2050 | 1.28 | 16.02 | 12.5 | 11.38 | 1.4 |
| Construction time | 1.75 | 14.54 | 8.3 | 12.57 | 1.5 |
| Cost of capital (WACC, real) | 1.74 | 14.42 | 8.3 | 13.22 | 1.3 |
| Winter share of the renewable alternative | 1.69 | 14.42 | 8.5 | 11.57 | 1.6 |
| Economic lifetime | 1.57 | 14.04 | 8.9 | 11.46 | 1.4 |
| Winter share of nuclear output | 1.56 | 13.56 | 8.7 | 11.40 | 1.5 |
| Capacity factor | 1.73 | 13.07 | 7.5 | 12.08 | 1.5 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.69 | 15.28 | 9.0 | 12.07 | 1.5 |

## Most time consuming parts of the generated page by an edit of Interest-during-construction factor

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.10 |
| calc recalculate | step | 2.00 | 2.74 |
| calc read only fields | step | 2.00 | 2.18 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 2.90 |
| sorted | function | 1040.00 | 2.06 |
| property | function | 3578.00 | 1.90 |
| set outerHTML | html | 4.00 | 1.72 |
| rowSub | function | 24.00 | 1.68 |
| lowerChemicalDigits | function | 2.00 | 1.42 |
| allKinds | function | 48.00 | 1.28 |
| subItems | function | 992.00 | 1.22 |
| hasFlag | function | 614.00 | 1.18 |
| hasAll | function | 8910.00 | 1.16 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.18 |

## Measured fields of only one page (0)
