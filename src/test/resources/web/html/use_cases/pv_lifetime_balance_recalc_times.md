# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 671 |
| load until the test script (ms) | 152.46 | 313.86 |
| - calc page build (ms) |  | 168.66 |
| test call of the page load (ms) | 239.60 | 405.62 |
| test call of the edits (ms) | 667.70 | 1049.70 |
| test call of the parts of an edit (ms) | 192.54 | 436.55 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 20.30 | 43.20 | 2.1 |
| Orientation | 21.94 | 32.24 | 1.5 |
| Replacement mix | 20.90 | 30.28 | 1.4 |
| PV life-cycle emissions | 13.79 | 28.60 | 2.1 |
| Battery capacity (usable) | 26.40 | 28.16 | 1.1 |
| Swiss hydropower | 13.04 | 27.76 | 2.1 |
| Local electricity consumption | 9.50 | 26.96 | 2.8 |
| Swiss consumer mix, annual | 10.97 | 26.12 | 2.4 |
| Specific yield, south 30° | 13.25 | 25.54 | 1.9 |
| Lifetime | 13.77 | 23.94 | 1.7 |
| mean | 16.39 | 29.28 | 1.8 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 62.58 |
| calc recalculate | step | 2.00 | 7.98 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 6.76 |
| decimalsOf | function | 490.00 | 6.72 |
| hasType | function | 21194.00 | 3.46 |
| isPercent | function | 8608.00 | 2.92 |
| sorted | function | 1740.00 | 2.86 |
| unitOf | function | 1152.00 | 2.82 |
| property | function | 4920.00 | 2.10 |
| calculated | function | 890.00 | 2.06 |
| hasAll | function | 14690.00 | 2.06 |
| scaledUnit | function | 1328.00 | 2.00 |

## Most time consuming parts of the sample by an edit of Battery capacity (usable)

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 4.16 |
| readParams | function | 1.00 | 0.99 |
| set innerHTML | html | 2.00 | 0.53 |
| energyFormat | function | 2.00 | 0.06 |
| num | function | 14.00 | 0.05 |
| columnDecimals | function | 4.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| tonnes | function | 7.00 | 0.01 |

## Measured fields of only one page (0)
