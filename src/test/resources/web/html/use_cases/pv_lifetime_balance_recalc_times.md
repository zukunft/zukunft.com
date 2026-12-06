# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 29.22 | 129.56 |
| - calc page build (ms) |  | 93.70 |
| test call of the page load (ms) | 53.68 | 155.55 |
| test call of the edits (ms) | 382.16 | 723.00 |
| test call of the parts of an edit (ms) | 87.11 | 343.16 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 4.22 | 27.10 | 6.4 |
| Orientation | 4.14 | 24.80 | 6.0 |
| Battery capacity (usable) | 3.95 | 24.66 | 6.2 |
| Local electricity consumption | 3.74 | 24.16 | 6.5 |
| Swiss hydropower | 3.79 | 23.62 | 6.2 |
| Specific yield, south 30° | 3.67 | 23.46 | 6.4 |
| Replacement mix | 4.12 | 23.16 | 5.6 |
| Lifetime | 3.75 | 23.10 | 6.2 |
| PV life-cycle emissions | 3.75 | 23.04 | 6.1 |
| Swiss consumer mix, annual | 3.53 | 23.04 | 6.5 |
| mean | 3.87 | 24.01 | 6.2 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 59.40 |
| calc recalculate | step | 2.00 | 8.22 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.24 |
| allKinds | function | 240.00 | 5.46 |
| hasType | function | 21194.00 | 5.08 |
| hasAll | function | 14690.00 | 3.10 |
| unitOf | function | 1152.00 | 2.78 |
| isPercent | function | 8608.00 | 2.74 |
| property | function | 4920.00 | 2.50 |
| sorted | function | 1740.00 | 2.42 |
| scaledUnit | function | 1328.00 | 2.02 |
| calculated | function | 890.00 | 1.92 |

## Most time consuming parts of the sample by an edit of System size

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.13 |
| set innerHTML | html | 2.00 | 0.40 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| energy | function | 12.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.00 |

## Measured fields of only one page (0)
