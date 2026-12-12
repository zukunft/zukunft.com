# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 32.14 | 114.52 |
| - calc page build (ms) |  | 80.34 |
| test call of the page load (ms) | 60.52 | 134.49 |
| test call of the edits (ms) | 375.22 | 789.37 |
| test call of the parts of an edit (ms) | 92.73 | 404.91 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 3.01 | 49.80 | 16.5 |
| Orientation | 3.49 | 35.96 | 10.3 |
| Battery capacity (usable) | 3.29 | 33.22 | 10.1 |
| Specific yield, south 30° | 3.09 | 30.78 | 10.0 |
| Swiss consumer mix, annual | 3.30 | 24.88 | 7.5 |
| Replacement mix | 3.46 | 24.84 | 7.2 |
| Swiss hydropower | 3.05 | 24.40 | 8.0 |
| PV life-cycle emissions | 3.00 | 23.92 | 8.0 |
| Local electricity consumption | 3.26 | 23.46 | 7.2 |
| Lifetime | 2.70 | 22.14 | 8.2 |
| mean | 3.16 | 29.34 | 9.3 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 70.10 |
| calc recalculate | step | 2.00 | 10.74 |
| calc read only fields | step | 2.00 | 0.42 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.88 |
| allKinds | function | 240.00 | 6.06 |
| sorted | function | 1740.00 | 3.88 |
| hasType | function | 21194.00 | 3.50 |
| unitOf | function | 1152.00 | 3.40 |
| isPercent | function | 8608.00 | 3.00 |
| calculated | function | 890.00 | 2.94 |
| scaledUnit | function | 1328.00 | 2.68 |
| property | function | 4920.00 | 2.68 |
| hasAll | function | 14690.00 | 2.10 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.53 |
| set innerHTML | html | 2.00 | 0.29 |
| num | function | 14.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
