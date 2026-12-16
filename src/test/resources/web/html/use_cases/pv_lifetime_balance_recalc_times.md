# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 40.00 | 99.74 |
| - calc page build (ms) |  | 62.46 |
| test call of the page load (ms) | 72.62 | 121.42 |
| test call of the edits (ms) | 349.49 | 637.71 |
| test call of the parts of an edit (ms) | 101.47 | 315.22 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Specific yield, south 30° | 2.86 | 28.22 | 9.9 |
| Replacement mix | 2.91 | 26.03 | 8.9 |
| Swiss hydropower | 2.48 | 25.90 | 10.4 |
| PV life-cycle emissions | 2.53 | 24.46 | 9.7 |
| System size | 4.14 | 21.94 | 5.3 |
| Lifetime | 2.79 | 21.08 | 7.6 |
| Local electricity consumption | 5.30 | 18.80 | 3.5 |
| Orientation | 4.14 | 18.02 | 4.4 |
| Swiss consumer mix, annual | 2.53 | 17.82 | 7.0 |
| Battery capacity (usable) | 3.05 | 16.97 | 5.6 |
| mean | 3.27 | 21.92 | 6.7 |

## Most time consuming parts of the generated page by an edit of Specific yield, south 30°

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 52.04 |
| calc recalculate | step | 2.00 | 8.14 |
| calc read only fields | step | 2.00 | 0.42 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.32 |
| allKinds | function | 240.00 | 4.00 |
| hasType | function | 21194.00 | 3.34 |
| unitOf | function | 1152.00 | 2.54 |
| isPercent | function | 8608.00 | 2.40 |
| calculated | function | 890.00 | 2.28 |
| sorted | function | 1740.00 | 2.24 |
| scaledUnit | function | 1328.00 | 2.04 |
| set outerHTML | html | 2.00 | 1.98 |
| isPercentEntry | function | 1172.00 | 1.72 |

## Most time consuming parts of the sample by an edit of Local electricity consumption

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.49 |
| set innerHTML | html | 2.00 | 0.30 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.02 |
| energy | function | 12.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| readParams | function | 1.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
