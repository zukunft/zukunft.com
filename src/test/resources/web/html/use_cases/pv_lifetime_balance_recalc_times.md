# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 46.88 | 85.86 |
| - calc page build (ms) |  | 61.92 |
| test call of the page load (ms) | 77.26 | 100.23 |
| test call of the edits (ms) | 419.88 | 494.93 |
| test call of the parts of an edit (ms) | 73.09 | 212.22 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.60 | 18.82 | 7.2 |
| Battery capacity (usable) | 2.95 | 17.85 | 6.0 |
| Orientation | 3.06 | 17.78 | 5.8 |
| Local electricity consumption | 3.01 | 17.04 | 5.7 |
| Specific yield, south 30° | 3.23 | 16.85 | 5.2 |
| Replacement mix | 2.54 | 16.38 | 6.5 |
| PV life-cycle emissions | 2.61 | 15.99 | 6.1 |
| Lifetime | 2.39 | 15.63 | 6.5 |
| Swiss consumer mix, annual | 2.54 | 15.43 | 6.1 |
| Swiss hydropower | 2.70 | 14.59 | 5.4 |
| mean | 2.76 | 16.64 | 6.0 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 32.92 |
| calc recalculate | step | 2.00 | 6.00 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.24 |
| allKinds | function | 240.00 | 2.76 |
| calculated | function | 890.00 | 2.08 |
| hasType | function | 21194.00 | 1.94 |
| isPercent | function | 8608.00 | 1.80 |
| unitOf | function | 1152.00 | 1.72 |
| property | function | 4920.00 | 1.42 |
| sorted | function | 1740.00 | 1.38 |
| generalEntry | function | 24.00 | 1.14 |
| isPercentEntry | function | 1172.00 | 1.10 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.42 |
| set innerHTML | html | 2.00 | 0.22 |
| num | function | 14.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.00 |
| tonnes | function | 7.00 | 0.00 |

## Measured fields of only one page (0)
