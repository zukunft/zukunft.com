# Recalc times of npp_ch_vote_js.html and npp_ch_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 108 | 620 |
| load until the test script (ms) | 28.56 | 81.44 |
| - calc page build (ms) |  | 46.44 |
| test call of the page load (ms) | 42.34 | 95.70 |
| test call of the edits (ms) | 366.22 | 494.85 |
| test call of the parts of an edit (ms) | 77.15 | 162.16 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Electricity demand 2050 | 1.25 | 15.29 | 12.2 |
| Construction cost (overnight) | 1.47 | 11.85 | 8.0 |
| Construction time | 1.30 | 10.19 | 7.9 |
| Cost of capital (WACC, real) | 1.34 | 10.00 | 7.5 |
| Economic lifetime | 1.28 | 9.60 | 7.5 |
| Interest-during-construction factor | 1.23 | 9.49 | 7.7 |
| Capacity factor | 1.28 | 9.39 | 7.3 |
| Winter share of the renewable alternative | 1.12 | 9.31 | 8.3 |
| Operating cost incl. fuel, decommissioning, waste | 1.20 | 9.15 | 7.6 |
| Winter share of nuclear output | 1.25 | 8.91 | 7.1 |
| mean | 1.27 | 10.32 | 8.1 |

## Most time consuming parts of the generated page by an edit of Electricity demand 2050

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.64 |
| calc recalculate | step | 2.00 | 2.08 |
| calc read only fields | step | 2.00 | 0.60 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 117):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| lowerChemicalDigits | function | 2.00 | 1.78 |
| sorted | function | 944.00 | 1.58 |
| set outerHTML | html | 2.00 | 1.18 |
| property | function | 3284.00 | 1.02 |
| allKinds | function | 48.00 | 1.02 |
| subItems | function | 896.00 | 0.96 |
| unitOf | function | 364.00 | 0.74 |
| hasType | function | 4852.00 | 0.72 |
| roundedNumber | function | 116.00 | 0.70 |
| hasFlag | function | 606.00 | 0.66 |

## Most time consuming parts of the sample by an edit of Construction cost (overnight)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 29.00 | 0.17 |

## Measured fields of only one page (0)
