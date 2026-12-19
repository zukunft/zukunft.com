# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 77.80 | 185.98 |
| - calc page build (ms) |  | 114.86 |
| test call of the page load (ms) | 101.79 | 228.67 |
| test call of the edits (ms) | 380.15 | 839.28 |
| test call of the parts of an edit (ms) | 90.17 | 343.71 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Lifetime | 4.26 | 41.24 | 9.7 |
| System size | 4.24 | 34.18 | 8.1 |
| Local electricity consumption | 4.46 | 30.46 | 6.8 |
| Battery capacity (usable) | 4.33 | 28.42 | 6.6 |
| Orientation | 4.69 | 28.38 | 6.1 |
| Specific yield, south 30° | 4.18 | 27.32 | 6.5 |
| Swiss consumer mix, annual | 4.53 | 26.30 | 5.8 |
| PV life-cycle emissions | 4.28 | 25.48 | 6.0 |
| Replacement mix | 3.96 | 22.54 | 5.7 |
| Swiss hydropower | 4.14 | 21.32 | 5.1 |
| mean | 4.31 | 28.56 | 6.6 |

## Most time consuming parts of the generated page by an edit of Lifetime

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 59.42 |
| calc recalculate | step | 2.00 | 8.26 |
| calc read only fields | step | 2.00 | 0.36 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.86 |
| allKinds | function | 240.00 | 5.96 |
| unitOf | function | 1152.00 | 3.42 |
| hasType | function | 21192.00 | 3.16 |
| sorted | function | 1740.00 | 2.78 |
| isPercent | function | 8606.00 | 2.60 |
| calculated | function | 890.00 | 2.18 |
| generalEntry | function | 24.00 | 2.10 |
| scaledUnit | function | 1328.00 | 2.02 |
| hasAll | function | 14690.00 | 1.92 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.68 |
| set innerHTML | html | 2.00 | 0.51 |
| simulate | function | 2.00 | 0.03 |
| num | function | 14.00 | 0.03 |
| readParams | function | 1.00 | 0.03 |
| energyFormat | function | 2.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| tonnes | function | 7.00 | 0.02 |
| section | function | 3.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
