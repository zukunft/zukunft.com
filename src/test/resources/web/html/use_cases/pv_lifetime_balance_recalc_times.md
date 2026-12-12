# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 27.68 | 98.94 |
| - calc page build (ms) |  | 60.64 |
| test call of the page load (ms) | 46.29 | 124.02 |
| test call of the edits (ms) | 330.47 | 451.17 |
| test call of the parts of an edit (ms) | 76.81 | 213.91 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.32 | 17.53 | 7.5 |
| Replacement mix | 2.99 | 16.00 | 5.4 |
| Swiss hydropower | 2.64 | 15.03 | 5.7 |
| Battery capacity (usable) | 2.41 | 14.97 | 6.2 |
| Specific yield, south 30° | 2.38 | 14.87 | 6.3 |
| Lifetime | 2.41 | 14.71 | 6.1 |
| Orientation | 2.50 | 14.60 | 5.9 |
| PV life-cycle emissions | 2.37 | 14.04 | 5.9 |
| Local electricity consumption | 2.55 | 14.03 | 5.5 |
| Swiss consumer mix, annual | 2.72 | 13.57 | 5.0 |
| mean | 2.53 | 14.94 | 5.9 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.00 |
| calc recalculate | step | 2.00 | 4.12 |
| calc read only fields | step | 2.00 | 0.20 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.24 |
| allKinds | function | 240.00 | 3.10 |
| isPercent | function | 8608.00 | 2.00 |
| hasType | function | 21194.00 | 1.70 |
| unitOf | function | 1152.00 | 1.60 |
| sorted | function | 1740.00 | 1.44 |
| generalEntry | function | 24.00 | 1.24 |
| hasAll | function | 14690.00 | 1.02 |
| calculated | function | 890.00 | 0.96 |
| isPercentEntry | function | 1172.00 | 0.92 |

## Most time consuming parts of the sample by an edit of Replacement mix

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.66 |
| set innerHTML | html | 2.00 | 0.23 |
| energy | function | 12.00 | 0.03 |
| num | function | 14.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| tonnes | function | 7.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.01 |

## Measured fields of only one page (0)
