# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 673 |
| load until the test script (ms) | 31.38 | 123.98 |
| - calc page build (ms) |  | 77.82 |
| test call of the page load (ms) | 68.33 | 144.74 |
| test call of the edits (ms) | 380.34 | 643.90 |
| test call of the parts of an edit (ms) | 71.06 | 300.22 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 3.31 | 23.56 | 7.1 |
| Orientation | 3.99 | 21.78 | 5.5 |
| Local electricity consumption | 4.24 | 20.68 | 4.9 |
| PV life-cycle emissions | 3.35 | 20.46 | 6.1 |
| Swiss hydropower | 3.29 | 20.22 | 6.1 |
| Specific yield, south 30° | 4.04 | 20.20 | 5.0 |
| Replacement mix | 3.39 | 20.00 | 5.9 |
| Lifetime | 3.13 | 19.89 | 6.4 |
| Swiss consumer mix, annual | 3.52 | 19.80 | 5.6 |
| Battery capacity (usable) | 3.93 | 19.13 | 4.9 |
| mean | 3.62 | 20.57 | 5.7 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 44.52 |
| calc recalculate | step | 2.00 | 6.70 |
| calc read only fields | step | 2.00 | 0.28 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 4.70 |
| allKinds | function | 240.00 | 4.20 |
| hasType | function | 21194.00 | 2.86 |
| isPercent | function | 8608.00 | 2.48 |
| unitOf | function | 1152.00 | 2.12 |
| sorted | function | 1740.00 | 1.88 |
| scaledUnit | function | 1328.00 | 1.78 |
| property | function | 4920.00 | 1.60 |
| hasAll | function | 14690.00 | 1.56 |
| generalEntry | function | 24.00 | 1.54 |

## Most time consuming parts of the sample by an edit of Local electricity consumption

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.97 |
| set innerHTML | html | 2.00 | 0.27 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| signed | function | 10.00 | 0.00 |

## Measured fields of only one page (0)
