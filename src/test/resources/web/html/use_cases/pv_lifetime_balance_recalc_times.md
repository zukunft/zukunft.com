# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 153.90 | 262.60 |
| - calc page build (ms) |  | 179.24 |
| test call of the page load (ms) | 256.13 | 405.56 |
| test call of the edits (ms) | 473.24 | 1307.21 |
| test call of the parts of an edit (ms) | 223.18 | 436.06 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Orientation | 6.15 | 67.60 | 11.0 |
| System size | 7.85 | 47.60 | 6.1 |
| Specific yield, south 30° | 5.26 | 42.22 | 8.0 |
| Lifetime | 5.45 | 39.12 | 7.2 |
| Swiss consumer mix, annual | 8.49 | 37.88 | 4.5 |
| Swiss hydropower | 7.59 | 37.66 | 5.0 |
| Battery capacity (usable) | 8.10 | 33.54 | 4.1 |
| Replacement mix | 8.05 | 31.94 | 4.0 |
| PV life-cycle emissions | 5.74 | 31.22 | 5.4 |
| Local electricity consumption | 5.24 | 26.80 | 5.1 |
| mean | 6.79 | 39.56 | 5.8 |

## Most time consuming parts of the generated page by an edit of Orientation

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 67.58 |
| calc recalculate | step | 2.00 | 14.84 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 7.86 |
| allKinds | function | 240.00 | 6.84 |
| sum | function | 1362.00 | 5.80 |
| hasType | function | 21186.00 | 4.06 |
| unitOf | function | 1152.00 | 3.58 |
| isPercent | function | 8600.00 | 3.48 |
| sorted | function | 1740.00 | 3.42 |
| calculated | function | 890.00 | 2.70 |
| scaledUnit | function | 1328.00 | 2.46 |
| generalEntry | function | 24.00 | 2.36 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 5.66 |
| set innerHTML | html | 2.00 | 0.53 |
| num | function | 14.00 | 0.05 |
| simulate | function | 2.00 | 0.04 |
| columnDecimals | function | 4.00 | 0.03 |
| tonnes | function | 7.00 | 0.03 |
| readParams | function | 1.00 | 0.03 |
| energyFormat | function | 2.00 | 0.03 |
| energy | function | 12.00 | 0.01 |
| signed | function | 10.00 | 0.01 |

## Measured fields of only one page (0)
