# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 35.78 | 125.34 |
| - calc page build (ms) |  | 92.30 |
| test call of the page load (ms) | 70.36 | 146.15 |
| test call of the edits (ms) | 371.11 | 773.08 |
| test call of the parts of an edit (ms) | 76.16 | 276.92 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 4.10 | 29.34 | 7.1 |
| Swiss hydropower | 4.40 | 27.86 | 6.3 |
| Battery capacity (usable) | 4.38 | 26.56 | 6.1 |
| Local electricity consumption | 4.25 | 26.42 | 6.2 |
| Orientation | 4.70 | 26.26 | 5.6 |
| Replacement mix | 4.14 | 25.98 | 6.3 |
| Specific yield, south 30° | 4.60 | 25.78 | 5.6 |
| Swiss consumer mix, annual | 4.53 | 24.98 | 5.5 |
| Lifetime | 4.30 | 24.82 | 5.8 |
| PV life-cycle emissions | 4.06 | 24.74 | 6.1 |
| mean | 4.35 | 26.27 | 6.0 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 43.96 |
| calc recalculate | step | 2.00 | 6.00 |
| calc read only fields | step | 2.00 | 0.24 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.02 |
| allKinds | function | 240.00 | 4.76 |
| hasType | function | 21194.00 | 2.70 |
| unitOf | function | 1152.00 | 2.30 |
| isPercent | function | 8608.00 | 2.28 |
| sorted | function | 1740.00 | 1.94 |
| property | function | 4920.00 | 1.80 |
| calculated | function | 890.00 | 1.50 |
| scaledUnit | function | 1328.00 | 1.48 |
| generalEntry | function | 24.00 | 1.46 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.89 |
| set innerHTML | html | 2.00 | 0.30 |
| num | function | 14.00 | 0.03 |
| row | function | 15.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| energy | function | 12.00 | 0.01 |
| simulate | function | 2.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
