# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 26.04 | 90.06 |
| - calc page build (ms) |  | 63.38 |
| test call of the page load (ms) | 44.15 | 112.14 |
| test call of the edits (ms) | 333.16 | 495.52 |
| test call of the parts of an edit (ms) | 76.96 | 214.54 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 3.06 | 18.63 | 6.1 |
| Orientation | 3.15 | 17.79 | 5.6 |
| Battery capacity (usable) | 3.06 | 17.41 | 5.7 |
| Local electricity consumption | 3.27 | 17.25 | 5.3 |
| PV life-cycle emissions | 2.71 | 16.55 | 6.1 |
| Specific yield, south 30° | 3.53 | 15.76 | 4.5 |
| Lifetime | 2.73 | 15.31 | 5.6 |
| Swiss consumer mix, annual | 2.92 | 14.98 | 5.1 |
| Replacement mix | 2.74 | 14.75 | 5.4 |
| Swiss hydropower | 2.71 | 14.27 | 5.3 |
| mean | 2.99 | 16.27 | 5.4 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.88 |
| calc recalculate | step | 2.00 | 4.78 |
| calc read only fields | step | 2.00 | 0.20 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.82 |
| allKinds | function | 240.00 | 3.20 |
| hasType | function | 21194.00 | 2.14 |
| unitOf | function | 1152.00 | 1.94 |
| isPercent | function | 8608.00 | 1.86 |
| sorted | function | 1740.00 | 1.66 |
| calculated | function | 890.00 | 1.38 |
| generalEntry | function | 24.00 | 1.36 |
| property | function | 4920.00 | 1.20 |
| scaledUnit | function | 1328.00 | 1.14 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.85 |
| set innerHTML | html | 2.00 | 0.25 |
| num | function | 14.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| simulate | function | 2.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |

## Measured fields of only one page (0)
