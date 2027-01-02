# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 115 | 692 | 692 | 1.0 |
| load until the test script (ms) | 30.60 | 73.74 | 84.10 | 1.1 |
| - calc page build (ms) | | 40.64 | 48.86 | 1.2 |
| test call of the page load (ms) | 42.11 | 90.37 | 109.33 | 1.5 |
| test call of the edits (ms) | 367.41 | 491.55 | 405.67 | 1.2 |
| test call of the parts of an edit (ms) | 79.33 | 172.35 | 214.21 | 1.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 27 | 27 | 27 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction time | 0.95 | 12.03 | 12.7 | 13.50 | 1.5 |
| Construction cost (overnight) | 0.82 | 11.13 | 13.5 | 12.85 | 1.7 |
| Cost of capital (WACC, real) | 1.02 | 10.60 | 10.4 | 12.54 | 1.3 |
| Operating cost incl. fuel, decommissioning, waste | 0.86 | 9.70 | 11.2 | 11.00 | 1.6 |
| Economic lifetime | 0.90 | 9.29 | 10.4 | 13.06 | 1.5 |
| Capacity factor | 0.93 | 9.29 | 10.0 | 13.06 | 1.5 |
| Interest-during-construction factor | 0.84 | 9.23 | 11.0 | 11.14 | 1.6 |
| Electricity demand 2050 | 0.85 | 9.11 | 10.7 | 11.84 | 1.5 |
| Winter share of the renewable alternative | 0.86 | 8.83 | 10.2 | 13.00 | 1.5 |
| Winter share of nuclear output | 0.86 | 7.87 | 9.1 | 12.60 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 0.89 | 9.71 | 10.9 | 12.46 | 1.5 |

## Most time consuming parts of the generated page by an edit of Construction time

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 16.64 |
| calc recalculate | step | 2.00 | 1.90 |
| calc read only fields | step | 2.00 | 0.94 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 130):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 72.00 | 1.28 |
| sorted | function | 1040.00 | 1.24 |
| property | function | 3578.00 | 1.08 |
| lowerChemicalDigits | function | 2.00 | 1.02 |
| set outerHTML | html | 4.00 | 1.00 |
| hasAll | function | 8910.00 | 0.90 |
| allKinds | function | 48.00 | 0.78 |
| subItems | function | 992.00 | 0.72 |
| triplesFrom | function | 5114.00 | 0.58 |
| symbolOf | function | 1006.00 | 0.58 |

## Most time consuming parts of the sample by an edit of Cost of capital (WACC, real)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 30.00 | 0.10 |

## Measured fields of only one page (0)
