# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 32.16 | 97.32 | 173.18 | 3.4 |
| - calc page build (ms) | | 55.42 | 100.02 | 1.8 |
| test call of the page load (ms) | 60.76 | 122.74 | 277.38 | 2.8 |
| test call of the edits (ms) | 371.84 | 394.50 | 836.17 | 2.1 |
| test call of the parts of an edit (ms) | 74.48 | 230.51 | 376.83 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost (overnight) | 1.34 | 14.09 | 10.5 | 41.66 | 5.1 |
| Cost of capital (WACC, real) | 1.31 | 13.22 | 10.1 | 27.20 | 2.1 |
| Construction time | 1.19 | 12.57 | 10.6 | 18.16 | 2.2 |
| Capacity factor | 1.17 | 12.08 | 10.3 | 17.72 | 2.9 |
| Interest-during-construction factor | 1.10 | 11.63 | 10.6 | 35.66 | 3.1 |
| Winter share of the renewable alternative | 1.09 | 11.57 | 10.6 | 26.82 | 2.3 |
| Economic lifetime | 1.13 | 11.46 | 10.1 | 25.86 | 2.3 |
| Winter share of nuclear output | 1.07 | 11.40 | 10.6 | 20.82 | 1.8 |
| Electricity demand 2050 | 1.09 | 11.38 | 10.4 | 16.90 | 1.5 |
| Operating cost incl. fuel, decommissioning, waste | 1.11 | 11.30 | 10.2 | 27.10 | 2.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.16 | 12.07 | 10.4 | | ! |

## Most time consuming parts of the generated page by an edit of Construction cost (overnight)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 24.94 |
| calc recalculate | step | 2.00 | 2.68 |
| calc read only fields | step | 2.00 | 1.28 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 2.52 |
| lowerChemicalDigits | function | 2.00 | 2.18 |
| sorted | function | 1040.00 | 2.02 |
| property | function | 3578.00 | 1.92 |
| allKinds | function | 48.00 | 1.52 |
| set outerHTML | html | 4.00 | 1.34 |
| hasAll | function | 8910.00 | 1.00 |
| triplesFrom | function | 5114.00 | 0.82 |
| subItems | function | 992.00 | 0.82 |
| hasType | function | 4892.00 | 0.80 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.17 |

## Measured fields of only one page (0)
