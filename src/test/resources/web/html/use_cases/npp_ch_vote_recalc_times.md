# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 27.38 | 64.00 | 338.60 | 5.3 |
| - calc page build (ms) |  | 35.82 | 217.48 | 6.1 |
| test call of the page load (ms) | 40.69 | 77.88 | 429.01 | 5.5 |
| test call of the edits (ms) | 366.50 | 434.83 | 635.56 | 1.6 |
| test call of the parts of an edit (ms) | 75.31 | 146.99 | 312.94 | 3.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost (overnight) | 0.93 | 10.05 | 10.8 | 23.16 | 6.3 |
| Cost of capital (WACC, real) | 1.02 | 9.01 | 8.9 | 16.04 | 6.9 |
| Construction time | 1.01 | 8.45 | 8.4 | 17.50 | 6.7 |
| Electricity demand 2050 | 0.89 | 8.37 | 9.4 | 17.30 | 2.1 |
| Interest-during-construction factor | 0.85 | 8.28 | 9.8 | 24.46 | 3.0 |
| Operating cost incl. fuel, decommissioning, waste | 0.88 | 8.26 | 9.4 | 17.95 | 4.6 |
| Capacity factor | 0.97 | 8.26 | 8.5 | 16.39 | 4.2 |
| Economic lifetime | 0.96 | 7.93 | 8.3 | 19.04 | 3.1 |
| Winter share of the renewable alternative | 0.87 | 7.40 | 8.5 | 20.04 | 2.7 |
| Winter share of nuclear output | 0.85 | 7.39 | 8.7 | 15.63 | 2.1 |
| mean | 0.92 | 8.34 | 9.0 | 18.75 | 4.3 |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.68 |
| calc recalculate | step | 2.00 | 1.50 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 129):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 1.54 |
| sorted | function | 1040.00 | 1.36 |
| lowerChemicalDigits | function | 2.00 | 0.94 |
| set outerHTML | html | 4.00 | 0.80 |
| property | function | 3578.00 | 0.76 |
| unitOf | function | 370.00 | 0.70 |
| allKinds | function | 48.00 | 0.70 |
| hasFlag | function | 614.00 | 0.70 |
| hasAll | function | 8910.00 | 0.54 |
| subItems | function | 992.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.11 |

## Measured fields of only one page (0)
