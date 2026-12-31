# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 33.66 | 84.10 | 109.14 | 2.1 |
| - calc page build (ms) | | 48.86 | 62.16 | 1.3 |
| test call of the page load (ms) | 62.52 | 109.33 | 126.27 | 1.6 |
| test call of the edits (ms) | 371.84 | 405.67 | 481.95 | 1.2 |
| test call of the parts of an edit (ms) | 100.53 | 214.21 | 277.58 | 1.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction time | 1.43 | 13.50 | 9.5 | 14.54 | 1.2 |
| Economic lifetime | 1.35 | 13.06 | 9.7 | 14.04 | 1.2 |
| Capacity factor | 1.37 | 13.06 | 9.5 | 13.07 | 1.3 |
| Winter share of the renewable alternative | 1.27 | 13.00 | 10.3 | 14.42 | 1.3 |
| Construction cost (overnight) | 1.41 | 12.85 | 9.1 | 17.07 | 1.8 |
| Winter share of nuclear output | 1.31 | 12.60 | 9.6 | 13.56 | 1.2 |
| Cost of capital (WACC, real) | 1.37 | 12.54 | 9.1 | 14.42 | 1.3 |
| Electricity demand 2050 | 1.31 | 11.84 | 9.0 | 16.02 | 1.4 |
| Interest-during-construction factor | 1.35 | 11.14 | 8.2 | 18.14 | 1.6 |
| Operating cost incl. fuel, decommissioning, waste | 1.41 | 11.00 | 7.8 | 17.51 | 1.7 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.36 | 12.46 | 9.2 | 15.28 | 1.2 |

## Most time consuming parts of the generated page by an edit of Construction time

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 22.92 |
| calc recalculate | step | 2.00 | 2.42 |
| calc read only fields | step | 2.00 | 1.18 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 2.22 |
| lowerChemicalDigits | function | 2.00 | 1.98 |
| sorted | function | 1040.00 | 1.92 |
| property | function | 3578.00 | 1.44 |
| allKinds | function | 48.00 | 1.38 |
| set outerHTML | html | 4.00 | 1.16 |
| subItems | function | 992.00 | 1.10 |
| hasAll | function | 8910.00 | 0.86 |
| unitOf | function | 370.00 | 0.82 |
| hasType | function | 4892.00 | 0.80 |

## Most time consuming parts of the sample by an edit of Construction time

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.15 |

## Measured fields of only one page (0)
