# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 671 |
| load until the test script (ms) | 101.62 | 335.38 |
| - calc page build (ms) |  | 208.28 |
| test call of the page load (ms) | 169.35 | 461.13 |
| test call of the edits (ms) | 651.23 | 1086.37 |
| test call of the parts of an edit (ms) | 179.10 | 423.41 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Orientation | 6.21 | 44.98 | 7.2 |
| Battery capacity (usable) | 5.91 | 44.42 | 7.5 |
| System size | 11.63 | 38.32 | 3.3 |
| Swiss consumer mix, annual | 6.03 | 37.62 | 6.2 |
| PV life-cycle emissions | 6.90 | 37.30 | 5.4 |
| Replacement mix | 6.25 | 32.98 | 5.3 |
| Specific yield, south 30° | 10.66 | 31.34 | 2.9 |
| Local electricity consumption | 5.71 | 30.38 | 5.3 |
| Swiss hydropower | 6.51 | 29.62 | 4.5 |
| Lifetime | 12.19 | 29.24 | 2.4 |
| mean | 7.80 | 35.62 | 4.6 |

## Most time consuming parts of the generated page by an edit of Orientation

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 65.92 |
| calc recalculate | step | 2.00 | 10.16 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| hasType | function | 21186.00 | 8.52 |
| decimalsOf | function | 490.00 | 7.70 |
| allKinds | function | 240.00 | 5.90 |
| sorted | function | 1740.00 | 3.04 |
| calculated | function | 890.00 | 2.86 |
| isPercent | function | 8600.00 | 2.84 |
| unitOf | function | 1152.00 | 2.72 |
| hasAll | function | 14690.00 | 2.48 |
| scaledUnit | function | 1328.00 | 2.16 |
| property | function | 4920.00 | 1.86 |

## Most time consuming parts of the sample by an edit of Lifetime

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 20.26 |
| set innerHTML | html | 2.00 | 0.48 |
| readParams | function | 1.00 | 0.08 |
| num | function | 14.00 | 0.06 |
| energy | function | 12.00 | 0.04 |
| simulate | function | 2.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| section | function | 3.00 | 0.00 |
| row | function | 15.00 | 0.00 |

## Measured fields of only one page (0)
