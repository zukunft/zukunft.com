# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 27.36 | 187.56 |
| - calc page build (ms) |  | 124.96 |
| test call of the page load (ms) | 46.10 | 238.43 |
| test call of the edits (ms) | 438.99 | 905.27 |
| test call of the parts of an edit (ms) | 105.18 | 379.76 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Battery capacity (usable) | 5.82 | 34.46 | 5.9 |
| Lifetime | 7.96 | 33.16 | 4.2 |
| Orientation | 3.08 | 29.82 | 9.7 |
| PV life-cycle emissions | 10.20 | 29.78 | 2.9 |
| Replacement mix | 9.42 | 29.76 | 3.2 |
| System size | 2.54 | 29.48 | 11.6 |
| Specific yield, south 30° | 8.57 | 29.42 | 3.4 |
| Swiss consumer mix, annual | 7.12 | 28.16 | 4.0 |
| Local electricity consumption | 8.77 | 27.68 | 3.2 |
| Swiss hydropower | 8.95 | 27.54 | 3.1 |
| mean | 7.24 | 29.93 | 4.1 |

## Most time consuming parts of the generated page by an edit of Battery capacity (usable)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 54.60 |
| calc recalculate | step | 2.00 | 6.86 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.18 |
| allKinds | function | 240.00 | 4.34 |
| hasType | function | 21194.00 | 3.28 |
| unitOf | function | 1152.00 | 3.00 |
| isPercent | function | 8608.00 | 2.42 |
| sorted | function | 1740.00 | 2.36 |
| set outerHTML | html | 2.00 | 2.00 |
| property | function | 4920.00 | 1.92 |
| scaledUnit | function | 1328.00 | 1.86 |
| calculated | function | 890.00 | 1.84 |

## Most time consuming parts of the sample by an edit of PV life-cycle emissions

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.72 |
| set innerHTML | html | 2.00 | 0.68 |
| num | function | 14.00 | 0.06 |
| simulate | function | 2.00 | 0.06 |
| energyFormat | function | 2.00 | 0.05 |
| readParams | function | 1.00 | 0.04 |
| energy | function | 12.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.03 |
| section | function | 3.00 | 0.01 |
| signed | function | 10.00 | 0.01 |

## Measured fields of only one page (0)
