# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 34.02 | 87.36 |
| - calc page build (ms) |  | 62.28 |
| test call of the page load (ms) | 58.71 | 105.42 |
| test call of the edits (ms) | 383.48 | 430.85 |
| test call of the parts of an edit (ms) | 78.21 | 217.26 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.64 | 15.52 | 5.9 |
| Orientation | 3.03 | 15.24 | 5.0 |
| Local electricity consumption | 2.85 | 14.86 | 5.2 |
| PV life-cycle emissions | 2.51 | 14.39 | 5.7 |
| Battery capacity (usable) | 2.87 | 14.12 | 4.9 |
| Specific yield, south 30° | 2.65 | 14.00 | 5.3 |
| Lifetime | 2.35 | 13.81 | 5.9 |
| Swiss consumer mix, annual | 2.78 | 13.54 | 4.9 |
| Replacement mix | 2.38 | 13.44 | 5.6 |
| Swiss hydropower | 2.88 | 13.28 | 4.6 |
| mean | 2.69 | 14.22 | 5.3 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 32.48 |
| calc recalculate | step | 2.00 | 4.68 |
| calc read only fields | step | 2.00 | 0.20 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.14 |
| allKinds | function | 240.00 | 2.80 |
| hasType | function | 21194.00 | 1.90 |
| unitOf | function | 1152.00 | 1.84 |
| isPercent | function | 8608.00 | 1.48 |
| sorted | function | 1740.00 | 1.48 |
| calculated | function | 890.00 | 1.26 |
| scaledUnit | function | 1328.00 | 1.26 |
| property | function | 4920.00 | 1.16 |
| generalEntry | function | 24.00 | 1.14 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.39 |
| set innerHTML | html | 2.00 | 0.21 |
| readParams | function | 1.00 | 0.03 |
| energyFormat | function | 2.00 | 0.02 |
| num | function | 14.00 | 0.01 |
| simulate | function | 2.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| energy | function | 12.00 | 0.01 |

## Measured fields of only one page (0)
