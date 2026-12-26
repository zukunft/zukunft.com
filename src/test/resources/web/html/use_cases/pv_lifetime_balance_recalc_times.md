# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 36.54 | 149.22 |
| - calc page build (ms) |  | 112.12 |
| test call of the page load (ms) | 64.14 | 174.59 |
| test call of the edits (ms) | 383.35 | 628.46 |
| test call of the parts of an edit (ms) | 76.98 | 362.65 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 4.48 | 23.84 | 5.3 |
| Battery capacity (usable) | 4.94 | 22.72 | 4.6 |
| Orientation | 5.19 | 22.38 | 4.3 |
| Local electricity consumption | 4.76 | 21.82 | 4.6 |
| Specific yield, south 30° | 4.65 | 21.64 | 4.7 |
| Lifetime | 4.78 | 21.54 | 4.5 |
| Swiss consumer mix, annual | 5.38 | 21.16 | 3.9 |
| Swiss hydropower | 4.44 | 21.06 | 4.7 |
| Replacement mix | 3.75 | 21.02 | 5.6 |
| PV life-cycle emissions | 4.73 | 20.92 | 4.4 |
| mean | 4.71 | 21.81 | 4.6 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 56.50 |
| calc recalculate | step | 2.00 | 7.70 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.74 |
| allKinds | function | 240.00 | 5.18 |
| hasType | function | 21194.00 | 4.36 |
| isPercent | function | 8608.00 | 3.04 |
| unitOf | function | 1152.00 | 2.84 |
| hasAll | function | 14690.00 | 2.64 |
| property | function | 4920.00 | 2.46 |
| sorted | function | 1740.00 | 2.18 |
| calculated | function | 890.00 | 2.02 |
| scaledUnit | function | 1328.00 | 2.02 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.12 |
| set innerHTML | html | 2.00 | 0.31 |
| readParams | function | 1.00 | 0.03 |
| simulate | function | 2.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| num | function | 14.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |

## Measured fields of only one page (0)
