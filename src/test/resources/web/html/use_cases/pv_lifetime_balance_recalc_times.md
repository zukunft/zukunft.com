# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 673 |
| load until the test script (ms) | 78.84 | 243.12 |
| - calc page build (ms) |  | 142.80 |
| test call of the page load (ms) | 144.60 | 293.56 |
| test call of the edits (ms) | 482.51 | 951.67 |
| test call of the parts of an edit (ms) | 211.12 | 370.66 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 6.33 | 33.82 | 5.3 |
| Battery capacity (usable) | 5.86 | 33.60 | 5.7 |
| Swiss hydropower | 7.52 | 32.70 | 4.3 |
| Replacement mix | 7.79 | 31.12 | 4.0 |
| Orientation | 6.37 | 30.30 | 4.8 |
| Swiss consumer mix, annual | 7.90 | 29.88 | 3.8 |
| Lifetime | 24.10 | 29.84 | 1.2 |
| Local electricity consumption | 21.02 | 28.40 | 1.4 |
| PV life-cycle emissions | 6.93 | 27.94 | 4.0 |
| Specific yield, south 30° | 22.88 | 27.14 | 1.2 |
| mean | 11.67 | 30.47 | 2.6 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 58.10 |
| calc recalculate | step | 2.00 | 7.94 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 141):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 6.94 |
| allKinds | function | 240.00 | 6.46 |
| hasType | function | 21194.00 | 3.46 |
| unitOf | function | 1152.00 | 3.06 |
| isPercent | function | 8608.00 | 2.86 |
| sorted | function | 1740.00 | 2.20 |
| scaledUnit | function | 1328.00 | 2.14 |
| property | function | 4980.00 | 1.92 |
| calculated | function | 890.00 | 1.86 |
| hasAll | function | 15200.00 | 1.86 |

## Most time consuming parts of the sample by an edit of Lifetime

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.97 |
| set innerHTML | html | 2.00 | 0.51 |
| simulate | function | 2.00 | 0.04 |
| readParams | function | 1.00 | 0.03 |
| num | function | 14.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |

## Measured fields of only one page (0)
