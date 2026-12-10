# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 34.16 | 175.72 |
| - calc page build (ms) |  | 88.56 |
| test call of the page load (ms) | 66.78 | 196.83 |
| test call of the edits (ms) | 373.46 | 535.80 |
| test call of the parts of an edit (ms) | 79.00 | 229.07 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.57 | 21.82 | 8.5 |
| Swiss consumer mix, annual | 2.55 | 16.93 | 6.6 |
| PV life-cycle emissions | 2.57 | 16.85 | 6.6 |
| Local electricity consumption | 2.55 | 16.64 | 6.5 |
| Lifetime | 4.09 | 16.54 | 4.0 |
| Battery capacity (usable) | 2.52 | 16.35 | 6.5 |
| Specific yield, south 30° | 2.81 | 16.25 | 5.8 |
| Orientation | 2.69 | 15.61 | 5.8 |
| Swiss hydropower | 2.69 | 14.55 | 5.4 |
| Replacement mix | 2.45 | 14.31 | 5.8 |
| mean | 2.75 | 16.59 | 6.0 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.64 |
| calc recalculate | step | 2.00 | 4.82 |
| calc read only fields | step | 2.00 | 0.22 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.94 |
| allKinds | function | 240.00 | 2.88 |
| isPercent | function | 8608.00 | 1.92 |
| unitOf | function | 1152.00 | 1.90 |
| hasType | function | 21194.00 | 1.78 |
| sorted | function | 1740.00 | 1.48 |
| property | function | 4920.00 | 1.30 |
| generalEntry | function | 24.00 | 1.20 |
| hasAll | function | 14690.00 | 1.20 |
| isPercentEntry | function | 1172.00 | 1.18 |

## Most time consuming parts of the sample by an edit of Lifetime

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.43 |
| set innerHTML | html | 2.00 | 0.23 |
| simulate | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| energy | function | 12.00 | 0.02 |
| num | function | 14.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |
| signed | function | 10.00 | 0.00 |

## Measured fields of only one page (0)
