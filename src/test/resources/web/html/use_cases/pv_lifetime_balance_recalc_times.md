# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 673 |
| load until the test script (ms) | 67.70 | 175.70 |
| - calc page build (ms) |  | 116.82 |
| test call of the page load (ms) | 109.21 | 241.88 |
| test call of the edits (ms) | 474.42 | 827.06 |
| test call of the parts of an edit (ms) | 197.32 | 404.59 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 5.47 | 32.40 | 5.9 |
| Orientation | 5.32 | 28.84 | 5.4 |
| Swiss hydropower | 5.52 | 28.08 | 5.1 |
| Lifetime | 5.07 | 28.04 | 5.5 |
| Swiss consumer mix, annual | 5.14 | 27.96 | 5.4 |
| Specific yield, south 30° | 5.66 | 27.46 | 4.8 |
| Battery capacity (usable) | 5.36 | 27.42 | 5.1 |
| Local electricity consumption | 4.48 | 27.06 | 6.0 |
| Replacement mix | 5.87 | 26.54 | 4.5 |
| PV life-cycle emissions | 5.99 | 25.64 | 4.3 |
| mean | 5.39 | 27.94 | 5.2 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 58.04 |
| calc recalculate | step | 2.00 | 8.08 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 141):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 6.80 |
| allKinds | function | 240.00 | 5.78 |
| hasType | function | 21194.00 | 3.04 |
| unitOf | function | 1152.00 | 2.90 |
| isPercent | function | 8608.00 | 2.56 |
| hasAll | function | 15200.00 | 2.44 |
| scaledUnit | function | 1328.00 | 2.38 |
| property | function | 4980.00 | 2.36 |
| sorted | function | 1740.00 | 2.22 |
| generalEntry | function | 24.00 | 1.94 |

## Most time consuming parts of the sample by an edit of PV life-cycle emissions

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.56 |
| set innerHTML | html | 2.00 | 0.52 |
| simulate | function | 2.00 | 0.05 |
| num | function | 14.00 | 0.04 |
| readParams | function | 1.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| section | function | 3.00 | 0.01 |

## Measured fields of only one page (0)
