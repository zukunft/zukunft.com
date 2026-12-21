# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 671 |
| load until the test script (ms) | 130.20 | 377.68 |
| - calc page build (ms) |  | 229.12 |
| test call of the page load (ms) | 230.72 | 498.11 |
| test call of the edits (ms) | 565.11 | 1522.79 |
| test call of the parts of an edit (ms) | 361.75 | 946.86 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Swiss consumer mix, annual | 14.95 | 66.20 | 4.4 |
| Swiss hydropower | 12.55 | 65.54 | 5.2 |
| Replacement mix | 13.65 | 63.26 | 4.6 |
| Lifetime | 15.92 | 62.60 | 3.9 |
| Specific yield, south 30° | 8.95 | 53.84 | 6.0 |
| System size | 8.53 | 46.24 | 5.4 |
| PV life-cycle emissions | 13.65 | 45.10 | 3.3 |
| Battery capacity (usable) | 12.20 | 41.38 | 3.4 |
| Orientation | 13.11 | 37.90 | 2.9 |
| Local electricity consumption | 12.27 | 37.06 | 3.0 |
| mean | 12.58 | 51.91 | 4.1 |

## Most time consuming parts of the generated page by an edit of Swiss consumer mix, annual

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 171.66 |
| calc recalculate | step | 2.00 | 25.14 |
| calc read only fields | step | 2.00 | 0.36 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 13.30 |
| calculated | function | 890.00 | 10.78 |
| allKinds | function | 240.00 | 10.20 |
| sorted | function | 1740.00 | 9.82 |
| scaledUnit | function | 1328.00 | 9.80 |
| hasType | function | 21200.00 | 9.70 |
| rankedRows | function | 2.00 | 9.26 |
| unitPartText | function | 304.00 | 8.04 |
| isPercent | function | 8614.00 | 7.86 |
| filterOf | function | 1376.00 | 7.46 |

## Most time consuming parts of the sample by an edit of Lifetime

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 9.10 |
| set innerHTML | html | 2.00 | 0.59 |
| num | function | 14.00 | 0.06 |
| readParams | function | 1.00 | 0.06 |
| energyFormat | function | 2.00 | 0.04 |
| simulate | function | 2.00 | 0.02 |
| energy | function | 12.00 | 0.02 |
| tonnes | function | 7.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| section | function | 3.00 | 0.01 |

## Measured fields of only one page (0)
