# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 22.68 | 87.74 |
| - calc page build (ms) |  | 57.00 |
| test call of the page load (ms) | 50.55 | 102.22 |
| test call of the edits (ms) | 346.75 | 463.44 |
| test call of the parts of an edit (ms) | 92.21 | 217.51 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.25 | 16.04 | 7.1 |
| Orientation | 2.37 | 15.01 | 6.3 |
| Specific yield, south 30° | 3.04 | 14.61 | 4.8 |
| Local electricity consumption | 2.36 | 14.59 | 6.2 |
| Battery capacity (usable) | 2.29 | 14.55 | 6.4 |
| Swiss hydropower | 2.61 | 14.41 | 5.5 |
| Lifetime | 2.23 | 13.71 | 6.2 |
| Swiss consumer mix, annual | 2.54 | 13.54 | 5.3 |
| PV life-cycle emissions | 2.31 | 13.48 | 5.8 |
| Replacement mix | 2.28 | 12.35 | 5.4 |
| mean | 2.43 | 14.23 | 5.9 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.26 |
| calc recalculate | step | 2.00 | 4.40 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.20 |
| allKinds | function | 240.00 | 2.34 |
| hasType | function | 21194.00 | 1.80 |
| isPercent | function | 8608.00 | 1.56 |
| unitOf | function | 1152.00 | 1.56 |
| property | function | 4920.00 | 1.50 |
| sorted | function | 1740.00 | 1.48 |
| generalEntry | function | 24.00 | 1.34 |
| calculated | function | 890.00 | 1.24 |
| scaledUnit | function | 1328.00 | 1.16 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.54 |
| set innerHTML | html | 2.00 | 0.19 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| row | function | 15.00 | 0.00 |
| tonnes | function | 7.00 | 0.00 |

## Measured fields of only one page (0)
