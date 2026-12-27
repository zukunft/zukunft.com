# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 35.92 | 132.94 |
| - calc page build (ms) |  | 101.18 |
| test call of the page load (ms) | 67.33 | 165.75 |
| test call of the edits (ms) | 419.82 | 678.74 |
| test call of the parts of an edit (ms) | 85.60 | 296.81 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Replacement mix | 4.53 | 25.10 | 5.5 |
| System size | 4.49 | 24.90 | 5.5 |
| Orientation | 5.24 | 22.92 | 4.4 |
| Battery capacity (usable) | 4.97 | 22.76 | 4.6 |
| Lifetime | 4.19 | 22.50 | 5.4 |
| Local electricity consumption | 4.71 | 22.32 | 4.7 |
| Swiss hydropower | 4.61 | 21.76 | 4.7 |
| Specific yield, south 30° | 7.12 | 21.70 | 3.0 |
| PV life-cycle emissions | 4.57 | 21.40 | 4.7 |
| Swiss consumer mix, annual | 5.25 | 21.24 | 4.0 |
| mean | 4.97 | 22.66 | 4.6 |

## Most time consuming parts of the generated page by an edit of Replacement mix

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 50.84 |
| calc recalculate | step | 2.00 | 6.80 |
| calc read only fields | step | 2.00 | 0.26 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.78 |
| allKinds | function | 240.00 | 5.48 |
| hasType | function | 21186.00 | 2.90 |
| isPercent | function | 8600.00 | 2.56 |
| unitOf | function | 1152.00 | 2.30 |
| sorted | function | 1740.00 | 2.24 |
| scaledUnit | function | 1328.00 | 1.98 |
| hasAll | function | 14690.00 | 1.76 |
| property | function | 4920.00 | 1.74 |
| generalEntry | function | 24.00 | 1.68 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.93 |
| set innerHTML | html | 2.00 | 0.29 |
| num | function | 14.00 | 0.06 |
| readParams | function | 1.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.00 |

## Measured fields of only one page (0)
