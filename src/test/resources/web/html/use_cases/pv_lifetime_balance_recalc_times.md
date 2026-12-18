# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 30.60 | 94.44 |
| - calc page build (ms) |  | 64.94 |
| test call of the page load (ms) | 55.92 | 121.76 |
| test call of the edits (ms) | 354.96 | 540.97 |
| test call of the parts of an edit (ms) | 77.67 | 216.08 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.43 | 18.25 | 7.5 |
| Orientation | 2.76 | 16.84 | 6.1 |
| Battery capacity (usable) | 2.71 | 16.39 | 6.0 |
| Local electricity consumption | 2.94 | 16.37 | 5.6 |
| Specific yield, south 30° | 2.32 | 15.66 | 6.7 |
| Swiss consumer mix, annual | 2.80 | 15.64 | 5.6 |
| Replacement mix | 2.82 | 15.58 | 5.5 |
| Swiss hydropower | 2.95 | 15.38 | 5.2 |
| Lifetime | 2.89 | 15.34 | 5.3 |
| PV life-cycle emissions | 2.73 | 15.14 | 5.5 |
| mean | 2.74 | 16.06 | 5.9 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.68 |
| calc recalculate | step | 2.00 | 4.96 |
| calc read only fields | step | 2.00 | 0.22 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.70 |
| allKinds | function | 240.00 | 3.06 |
| hasType | function | 21194.00 | 2.30 |
| isPercent | function | 8608.00 | 2.00 |
| unitOf | function | 1152.00 | 1.96 |
| scaledUnit | function | 1328.00 | 1.58 |
| calculated | function | 890.00 | 1.50 |
| generalEntry | function | 24.00 | 1.40 |
| sorted | function | 1740.00 | 1.28 |
| property | function | 4920.00 | 1.26 |

## Most time consuming parts of the sample by an edit of Swiss hydropower

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.40 |
| set innerHTML | html | 2.00 | 0.22 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.01 |
| readParams | function | 1.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.00 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
