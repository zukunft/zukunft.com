# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 23.52 | 85.56 |
| - calc page build (ms) |  | 61.60 |
| test call of the page load (ms) | 47.50 | 97.07 |
| test call of the edits (ms) | 347.02 | 424.60 |
| test call of the parts of an edit (ms) | 61.55 | 190.40 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.47 | 14.70 | 5.9 |
| Replacement mix | 2.36 | 14.66 | 6.2 |
| Swiss hydropower | 2.45 | 14.06 | 5.7 |
| Orientation | 2.68 | 14.04 | 5.2 |
| Lifetime | 2.53 | 13.76 | 5.4 |
| Swiss consumer mix, annual | 2.60 | 13.72 | 5.3 |
| Local electricity consumption | 2.57 | 13.70 | 5.3 |
| Battery capacity (usable) | 2.54 | 13.48 | 5.3 |
| PV life-cycle emissions | 2.46 | 13.15 | 5.3 |
| Specific yield, south 30° | 2.37 | 13.15 | 5.6 |
| mean | 2.50 | 13.84 | 5.5 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.76 |
| calc recalculate | step | 2.00 | 4.32 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.16 |
| allKinds | function | 240.00 | 2.82 |
| hasType | function | 21194.00 | 1.78 |
| isPercent | function | 8608.00 | 1.60 |
| sorted | function | 1740.00 | 1.58 |
| unitOf | function | 1152.00 | 1.48 |
| property | function | 4920.00 | 1.36 |
| scaledUnit | function | 1328.00 | 1.30 |
| calculated | function | 890.00 | 1.24 |
| generalEntry | function | 24.00 | 1.10 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.20 |
| set innerHTML | html | 2.00 | 0.24 |
| readParams | function | 1.00 | 0.02 |
| num | function | 14.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| simulate | function | 2.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| energy | function | 12.00 | 0.00 |

## Measured fields of only one page (0)
