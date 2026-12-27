# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 673 |
| load until the test script (ms) | 34.96 | 128.50 |
| - calc page build (ms) |  | 97.48 |
| test call of the page load (ms) | 64.91 | 151.73 |
| test call of the edits (ms) | 399.72 | 719.37 |
| test call of the parts of an edit (ms) | 80.24 | 322.37 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Replacement mix | 3.69 | 31.06 | 8.4 |
| System size | 4.14 | 26.88 | 6.5 |
| Orientation | 3.95 | 25.98 | 6.6 |
| Battery capacity (usable) | 3.62 | 24.50 | 6.8 |
| Swiss consumer mix, annual | 4.49 | 24.12 | 5.4 |
| Lifetime | 3.86 | 23.90 | 6.2 |
| PV life-cycle emissions | 4.17 | 23.32 | 5.6 |
| Local electricity consumption | 3.70 | 23.26 | 6.3 |
| Specific yield, south 30° | 3.60 | 23.12 | 6.4 |
| Swiss hydropower | 4.23 | 23.02 | 5.4 |
| mean | 3.95 | 24.92 | 6.3 |

## Most time consuming parts of the generated page by an edit of Replacement mix

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 56.50 |
| calc recalculate | step | 2.00 | 7.94 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.48 |
| allKinds | function | 240.00 | 5.84 |
| unitOf | function | 1152.00 | 3.16 |
| isPercent | function | 8600.00 | 2.78 |
| hasType | function | 21186.00 | 2.66 |
| sorted | function | 1740.00 | 2.26 |
| calculated | function | 890.00 | 2.14 |
| generalEntry | function | 24.00 | 1.98 |
| scaledUnit | function | 1328.00 | 1.96 |
| hasAll | function | 14690.00 | 1.90 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.92 |
| set innerHTML | html | 2.00 | 0.31 |
| num | function | 14.00 | 0.03 |
| readParams | function | 1.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
