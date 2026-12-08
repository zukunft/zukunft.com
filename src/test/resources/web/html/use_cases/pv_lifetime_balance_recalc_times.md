# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 26.12 | 89.22 |
| - calc page build (ms) |  | 61.18 |
| test call of the page load (ms) | 46.72 | 102.95 |
| test call of the edits (ms) | 359.68 | 551.56 |
| test call of the parts of an edit (ms) | 62.32 | 223.47 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.95 | 20.92 | 7.1 |
| Orientation | 2.73 | 16.29 | 6.0 |
| Specific yield, south 30° | 3.12 | 15.40 | 4.9 |
| Local electricity consumption | 2.42 | 14.99 | 6.2 |
| Replacement mix | 2.63 | 14.37 | 5.5 |
| Battery capacity (usable) | 2.59 | 14.03 | 5.4 |
| Swiss hydropower | 2.47 | 13.99 | 5.7 |
| Swiss consumer mix, annual | 3.37 | 13.84 | 4.1 |
| Lifetime | 2.81 | 13.46 | 4.8 |
| PV life-cycle emissions | 2.49 | 13.00 | 5.2 |
| mean | 2.76 | 15.03 | 5.5 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 31.42 |
| calc recalculate | step | 2.00 | 5.90 |
| calc read only fields | step | 2.00 | 0.20 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 3.24 |
| decimalsOf | function | 490.00 | 3.10 |
| hasType | function | 21194.00 | 1.98 |
| isPercent | function | 8608.00 | 1.78 |
| calculated | function | 890.00 | 1.62 |
| sorted | function | 1740.00 | 1.54 |
| unitOf | function | 1152.00 | 1.48 |
| scaledUnit | function | 1328.00 | 1.12 |
| isPercentEntry | function | 1172.00 | 1.10 |
| property | function | 4920.00 | 1.06 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.30 |
| set innerHTML | html | 2.00 | 0.26 |
| simulate | function | 2.00 | 0.02 |
| num | function | 14.00 | 0.01 |
| readParams | function | 1.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.00 |
| energy | function | 12.00 | 0.00 |
| signed | function | 10.00 | 0.00 |

## Measured fields of only one page (0)
