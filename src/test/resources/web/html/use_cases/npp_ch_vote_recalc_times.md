# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 32.52 | 91.52 | 73.74 | 1.2 |
| - calc page build (ms) | | 51.90 | 40.64 | 1.3 |
| test call of the page load (ms) | 46.21 | 114.78 | 90.37 | 1.3 |
| test call of the edits (ms) | 345.47 | 423.47 | 491.55 | 1.2 |
| test call of the parts of an edit (ms) | 83.03 | 212.37 | 172.35 | 1.2 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Winter share of nuclear output | 1.11 | 27.12 | 24.3 | 7.87 | 3.4 |
| Construction time | 1.40 | 13.98 | 10.0 | 12.03 | 1.5 |
| Cost of capital (WACC, real) | 1.41 | 13.95 | 9.9 | 10.60 | 1.4 |
| Construction cost (overnight) | 1.37 | 13.93 | 10.2 | 11.13 | 1.7 |
| Winter share of the renewable alternative | 1.13 | 12.72 | 11.3 | 8.83 | 1.4 |
| Capacity factor | 1.25 | 12.51 | 10.0 | 9.29 | 1.3 |
| Economic lifetime | 1.22 | 11.50 | 9.4 | 9.29 | 1.4 |
| Operating cost incl. fuel, decommissioning, waste | 1.17 | 11.47 | 9.8 | 9.70 | 1.4 |
| Interest-during-construction factor | 1.19 | 11.20 | 9.4 | 9.23 | 1.4 |
| Electricity demand 2050 | 1.13 | 11.08 | 9.8 | 9.11 | 1.3 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.24 | 13.95 | 11.3 | 9.71 | 1.4 |

## Most time consuming parts of the generated page by an edit of Winter share of nuclear output

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 22.88 |
| calc recalculate | step | 2.00 | 2.36 |
| calc read only fields | step | 2.00 | 1.20 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| sorted | function | 1040.00 | 2.18 |
| decimalsOf | function | 72.00 | 2.04 |
| lowerChemicalDigits | function | 2.00 | 2.00 |
| allKinds | function | 48.00 | 1.34 |
| set outerHTML | html | 4.00 | 1.26 |
| property | function | 3578.00 | 1.18 |
| subItems | function | 992.00 | 1.00 |
| hasAll | function | 8910.00 | 0.94 |
| hasType | function | 4894.00 | 0.92 |
| unitOf | function | 370.00 | 0.82 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.18 |

## Measured fields of only one page (0)
