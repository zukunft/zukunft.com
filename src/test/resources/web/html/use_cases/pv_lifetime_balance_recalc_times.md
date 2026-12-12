# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 26.36 | 83.28 |
| - calc page build (ms) |  | 56.42 |
| test call of the page load (ms) | 44.44 | 96.00 |
| test call of the edits (ms) | 358.86 | 452.44 |
| test call of the parts of an edit (ms) | 70.09 | 193.36 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.36 | 15.62 | 6.6 |
| Local electricity consumption | 2.75 | 15.28 | 5.6 |
| Battery capacity (usable) | 2.61 | 15.16 | 5.8 |
| Orientation | 2.38 | 14.84 | 6.2 |
| Swiss consumer mix, annual | 2.62 | 14.81 | 5.6 |
| Lifetime | 2.42 | 14.75 | 6.1 |
| Swiss hydropower | 2.46 | 14.46 | 5.9 |
| Specific yield, south 30° | 2.93 | 14.21 | 4.9 |
| PV life-cycle emissions | 2.89 | 13.25 | 4.6 |
| Replacement mix | 2.63 | 12.66 | 4.8 |
| mean | 2.61 | 14.50 | 5.6 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.60 |
| calc recalculate | step | 2.00 | 4.58 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.12 |
| allKinds | function | 240.00 | 2.46 |
| hasType | function | 21194.00 | 1.70 |
| isPercent | function | 8608.00 | 1.70 |
| sorted | function | 1740.00 | 1.34 |
| unitOf | function | 1152.00 | 1.28 |
| hasAll | function | 14690.00 | 1.14 |
| scaledUnit | function | 1328.00 | 1.12 |
| property | function | 4920.00 | 1.12 |
| calculated | function | 890.00 | 1.08 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.35 |
| set innerHTML | html | 2.00 | 0.20 |
| num | function | 14.00 | 0.03 |
| signed | function | 10.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| readParams | function | 1.00 | 0.01 |
| energyFormat | function | 2.00 | 0.00 |
| energy | function | 12.00 | 0.00 |

## Measured fields of only one page (0)
