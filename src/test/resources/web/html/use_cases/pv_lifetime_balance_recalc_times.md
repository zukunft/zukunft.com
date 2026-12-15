# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 27.24 | 79.88 |
| - calc page build (ms) |  | 55.20 |
| test call of the page load (ms) | 60.64 | 116.71 |
| test call of the edits (ms) | 367.47 | 443.01 |
| test call of the parts of an edit (ms) | 74.22 | 214.07 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 2.54 | 16.52 | 6.5 |
| Swiss hydropower | 2.78 | 15.02 | 5.4 |
| Lifetime | 2.23 | 14.45 | 6.5 |
| PV life-cycle emissions | 2.57 | 13.87 | 5.4 |
| Local electricity consumption | 2.55 | 13.39 | 5.3 |
| Battery capacity (usable) | 2.57 | 13.21 | 5.1 |
| Swiss consumer mix, annual | 2.51 | 13.03 | 5.2 |
| Orientation | 2.73 | 12.85 | 4.7 |
| Replacement mix | 2.50 | 12.38 | 5.0 |
| Specific yield, south 30° | 2.72 | 12.34 | 4.5 |
| mean | 2.57 | 13.71 | 5.3 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 31.62 |
| calc recalculate | step | 2.00 | 4.78 |
| calc read only fields | step | 2.00 | 0.22 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.34 |
| allKinds | function | 240.00 | 2.62 |
| hasType | function | 21194.00 | 1.88 |
| unitOf | function | 1152.00 | 1.74 |
| isPercent | function | 8608.00 | 1.52 |
| scaledUnit | function | 1328.00 | 1.42 |
| calculated | function | 890.00 | 1.32 |
| sorted | function | 1740.00 | 1.32 |
| generalEntry | function | 24.00 | 1.22 |
| hasAll | function | 14690.00 | 1.06 |

## Most time consuming parts of the sample by an edit of Swiss hydropower

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.43 |
| set innerHTML | html | 2.00 | 0.22 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.00 |

## Measured fields of only one page (0)
