# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 32.76 | 132.72 | 64.00 | 2.1 |
| - calc page build (ms) | | 66.02 | 35.82 | 1.8 |
| test call of the page load (ms) | 49.28 | 159.72 | 77.88 | 2.1 |
| test call of the edits (ms) | 400.50 | 509.97 | 434.83 | 1.2 |
| test call of the parts of an edit (ms) | 131.75 | 220.01 | 146.99 | 1.7 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost (overnight) | 0.93 | 19.35 | 20.7 | 10.05 | 1.9 |
| Capacity factor | 3.05 | 15.40 | 5.0 | 8.26 | 3.1 |
| Winter share of nuclear output | 4.50 | 15.10 | 3.4 | 7.39 | 5.3 |
| Electricity demand 2050 | 3.47 | 14.88 | 4.3 | 8.37 | 3.9 |
| Economic lifetime | 7.09 | 14.73 | 2.1 | 7.93 | 7.4 |
| Winter share of the renewable alternative | 3.97 | 14.29 | 3.6 | 7.40 | 4.6 |
| Interest-during-construction factor | 3.02 | 14.14 | 4.7 | 8.28 | 3.6 |
| Construction time | 2.64 | 13.47 | 5.1 | 8.45 | 2.6 |
| Operating cost incl. fuel, decommissioning, waste | 4.47 | 13.20 | 3.0 | 8.26 | 5.1 |
| Cost of capital (WACC, real) | 1.60 | 12.63 | 7.9 | 9.01 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 3.48 | 14.72 | 4.2 | | ! |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 20.00 |
| calc recalculate | step | 2.00 | 2.34 |
| calc read only fields | step | 2.00 | 1.22 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 1.88 |
| sorted | function | 1040.00 | 1.38 |
| set outerHTML | html | 4.00 | 1.38 |
| property | function | 3578.00 | 1.34 |
| lowerChemicalDigits | function | 2.00 | 1.30 |
| hasAll | function | 8910.00 | 0.92 |
| allKinds | function | 48.00 | 0.92 |
| subItems | function | 992.00 | 0.84 |
| unitOf | function | 370.00 | 0.74 |
| hasType | function | 4892.00 | 0.68 |

## Most time consuming parts of the sample by an edit of Economic lifetime

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.28 |

## Measured fields of only one page (0)
