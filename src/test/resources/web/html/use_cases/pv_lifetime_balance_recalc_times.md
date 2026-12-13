# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 23.80 | 97.64 |
| - calc page build (ms) |  | 68.76 |
| test call of the page load (ms) | 48.06 | 113.37 |
| test call of the edits (ms) | 348.79 | 473.80 |
| test call of the parts of an edit (ms) | 56.92 | 226.42 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.61 | 18.06 | 6.9 |
| Orientation | 3.01 | 16.81 | 5.6 |
| Battery capacity (usable) | 2.78 | 16.55 | 6.0 |
| Lifetime | 2.64 | 16.29 | 6.2 |
| Local electricity consumption | 2.78 | 16.20 | 5.8 |
| Specific yield, south 30° | 2.58 | 15.94 | 6.2 |
| Swiss hydropower | 2.44 | 14.86 | 6.1 |
| Swiss consumer mix, annual | 3.21 | 14.35 | 4.5 |
| PV life-cycle emissions | 2.59 | 14.16 | 5.5 |
| Replacement mix | 3.15 | 14.09 | 4.5 |
| mean | 2.78 | 15.73 | 5.7 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.38 |
| calc recalculate | step | 2.00 | 4.50 |
| calc read only fields | step | 2.00 | 0.16 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.26 |
| allKinds | function | 240.00 | 2.96 |
| unitOf | function | 1152.00 | 1.54 |
| isPercent | function | 8608.00 | 1.54 |
| hasType | function | 21194.00 | 1.32 |
| scaledUnit | function | 1328.00 | 1.20 |
| hasAll | function | 14690.00 | 1.18 |
| sorted | function | 1740.00 | 1.14 |
| calculated | function | 890.00 | 1.14 |
| property | function | 4920.00 | 1.10 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.46 |
| set innerHTML | html | 2.00 | 0.21 |
| num | function | 14.00 | 0.02 |
| readParams | function | 1.00 | 0.01 |
| simulate | function | 2.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
