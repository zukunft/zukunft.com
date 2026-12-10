# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 22.08 | 81.66 |
| - calc page build (ms) |  | 56.68 |
| test call of the page load (ms) | 49.86 | 99.66 |
| test call of the edits (ms) | 345.91 | 434.75 |
| test call of the parts of an edit (ms) | 60.57 | 215.68 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.63 | 17.04 | 6.5 |
| Orientation | 2.91 | 15.25 | 5.2 |
| Replacement mix | 2.45 | 15.01 | 6.1 |
| Battery capacity (usable) | 2.53 | 14.26 | 5.6 |
| Local electricity consumption | 2.32 | 14.21 | 6.1 |
| Swiss hydropower | 2.37 | 14.00 | 5.9 |
| Lifetime | 2.59 | 13.95 | 5.4 |
| PV life-cycle emissions | 3.02 | 13.34 | 4.4 |
| Specific yield, south 30° | 3.39 | 13.29 | 3.9 |
| Swiss consumer mix, annual | 2.53 | 13.16 | 5.2 |
| mean | 2.67 | 14.35 | 5.4 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.94 |
| calc recalculate | step | 2.00 | 4.40 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.10 |
| allKinds | function | 240.00 | 2.98 |
| hasType | function | 21194.00 | 1.70 |
| isPercent | function | 8608.00 | 1.68 |
| calculated | function | 890.00 | 1.42 |
| sorted | function | 1740.00 | 1.28 |
| unitOf | function | 1152.00 | 1.22 |
| generalEntry | function | 24.00 | 1.16 |
| scaledUnit | function | 1328.00 | 1.10 |
| isPercentEntry | function | 1172.00 | 1.02 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.30 |
| set innerHTML | html | 2.00 | 0.20 |
| readParams | function | 1.00 | 0.03 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.00 |
| row | function | 15.00 | 0.00 |

## Measured fields of only one page (0)
