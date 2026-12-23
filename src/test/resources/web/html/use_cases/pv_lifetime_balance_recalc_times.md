# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 671 |
| load until the test script (ms) | 125.76 | 203.76 |
| - calc page build (ms) |  | 117.52 |
| test call of the page load (ms) | 253.64 | 260.35 |
| test call of the edits (ms) | 492.75 | 928.11 |
| test call of the parts of an edit (ms) | 122.08 | 563.15 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 5.24 | 36.00 | 6.9 |
| Orientation | 6.02 | 34.98 | 5.8 |
| Specific yield, south 30° | 4.77 | 31.02 | 6.5 |
| Local electricity consumption | 5.51 | 29.22 | 5.3 |
| Battery capacity (usable) | 4.74 | 28.08 | 5.9 |
| Lifetime | 5.29 | 27.76 | 5.2 |
| Swiss consumer mix, annual | 4.82 | 27.36 | 5.7 |
| Swiss hydropower | 4.68 | 27.36 | 5.8 |
| PV life-cycle emissions | 4.92 | 26.86 | 5.5 |
| Replacement mix | 5.09 | 24.62 | 4.8 |
| mean | 5.11 | 29.33 | 5.7 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 87.18 |
| calc recalculate | step | 2.00 | 12.88 |
| calc read only fields | step | 2.00 | 0.46 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 8.08 |
| allKinds | function | 240.00 | 7.72 |
| hasType | function | 21194.00 | 6.48 |
| isPercent | function | 8608.00 | 6.12 |
| hasAll | function | 14690.00 | 4.72 |
| unitOf | function | 1152.00 | 4.14 |
| sorted | function | 1740.00 | 3.50 |
| calculated | function | 890.00 | 3.12 |
| property | function | 4920.00 | 3.08 |
| scaledUnit | function | 1328.00 | 3.06 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.31 |
| set innerHTML | html | 2.00 | 0.51 |
| readParams | function | 1.00 | 0.05 |
| simulate | function | 2.00 | 0.03 |
| signed | function | 10.00 | 0.03 |
| energyFormat | function | 2.00 | 0.02 |
| num | function | 14.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| tonnes | function | 7.00 | 0.02 |
| row | function | 15.00 | 0.02 |

## Measured fields of only one page (0)
