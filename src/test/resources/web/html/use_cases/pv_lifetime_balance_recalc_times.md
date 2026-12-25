# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 95.88 | 463.28 |
| - calc page build (ms) |  | 329.92 |
| test call of the page load (ms) | 160.64 | 560.82 |
| test call of the edits (ms) | 501.68 | 1506.45 |
| test call of the parts of an edit (ms) | 182.62 | 615.74 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Specific yield, south 30° | 8.10 | 60.34 | 7.4 |
| PV life-cycle emissions | 7.96 | 55.22 | 6.9 |
| Local electricity consumption | 8.46 | 52.64 | 6.2 |
| Lifetime | 12.47 | 45.08 | 3.6 |
| Replacement mix | 6.72 | 41.96 | 6.2 |
| Battery capacity (usable) | 6.93 | 39.52 | 5.7 |
| System size | 6.15 | 38.80 | 6.3 |
| Orientation | 6.30 | 32.42 | 5.1 |
| Swiss hydropower | 10.12 | 31.44 | 3.1 |
| Swiss consumer mix, annual | 15.64 | 25.76 | 1.6 |
| mean | 8.88 | 42.32 | 4.8 |

## Most time consuming parts of the generated page by an edit of Specific yield, south 30°

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 65.56 |
| calc recalculate | step | 2.00 | 8.90 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 7.54 |
| decimalsOf | function | 490.00 | 6.82 |
| hasType | function | 21194.00 | 4.42 |
| unitOf | function | 1152.00 | 4.00 |
| sorted | function | 1740.00 | 3.52 |
| isPercent | function | 8608.00 | 2.82 |
| calculated | function | 890.00 | 2.46 |
| scaledUnit | function | 1328.00 | 2.28 |
| generalEntry | function | 24.00 | 2.16 |
| property | function | 4920.00 | 2.04 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 4.46 |
| set innerHTML | html | 2.00 | 0.52 |
| readParams | function | 1.00 | 0.25 |
| energyFormat | function | 2.00 | 0.04 |
| num | function | 14.00 | 0.03 |
| energy | function | 12.00 | 0.03 |
| row | function | 15.00 | 0.03 |
| signed | function | 10.00 | 0.03 |
| simulate | function | 2.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |

## Measured fields of only one page (0)
