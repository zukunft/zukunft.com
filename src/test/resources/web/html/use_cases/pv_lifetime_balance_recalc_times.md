# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 33.40 | 77.54 |
| - calc page build (ms) |  | 50.20 |
| test call of the page load (ms) | 53.42 | 92.18 |
| test call of the edits (ms) | 424.87 | 393.72 |
| test call of the parts of an edit (ms) | 78.17 | 174.73 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.25 | 13.19 | 5.9 |
| Orientation | 2.29 | 12.82 | 5.6 |
| Battery capacity (usable) | 2.22 | 12.70 | 5.7 |
| Swiss hydropower | 2.21 | 12.70 | 5.8 |
| Local electricity consumption | 2.31 | 12.56 | 5.4 |
| PV life-cycle emissions | 2.11 | 11.96 | 5.7 |
| Specific yield, south 30° | 2.16 | 11.68 | 5.4 |
| Swiss consumer mix, annual | 2.62 | 11.63 | 4.4 |
| Lifetime | 2.23 | 11.56 | 5.2 |
| Replacement mix | 2.27 | 10.92 | 4.8 |
| mean | 2.27 | 12.17 | 5.4 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 25.52 |
| calc recalculate | step | 2.00 | 3.96 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 2.58 |
| allKinds | function | 240.00 | 2.04 |
| isPercent | function | 8608.00 | 1.64 |
| hasType | function | 21194.00 | 1.58 |
| unitOf | function | 1152.00 | 1.28 |
| calculated | function | 890.00 | 1.08 |
| sorted | function | 1740.00 | 1.04 |
| hasAll | function | 14690.00 | 1.00 |
| property | function | 4920.00 | 0.98 |
| subItems | function | 1474.00 | 0.98 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.24 |
| set innerHTML | html | 2.00 | 0.17 |
| signed | function | 10.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| num | function | 14.00 | 0.01 |
| readParams | function | 1.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| tonnes | function | 7.00 | 0.00 |

## Measured fields of only one page (0)
