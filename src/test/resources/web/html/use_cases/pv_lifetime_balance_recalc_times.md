# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 673 |
| load until the test script (ms) | 73.62 | 144.28 |
| - calc page build (ms) |  | 100.22 |
| test call of the page load (ms) | 119.70 | 176.37 |
| test call of the edits (ms) | 493.09 | 784.01 |
| test call of the parts of an edit (ms) | 119.32 | 389.05 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Lifetime | 7.35 | 28.82 | 3.9 |
| System size | 8.07 | 27.88 | 3.5 |
| Specific yield, south 30° | 8.17 | 27.64 | 3.4 |
| Battery capacity (usable) | 8.35 | 27.38 | 3.3 |
| Swiss consumer mix, annual | 6.42 | 27.38 | 4.3 |
| Local electricity consumption | 7.61 | 26.62 | 3.5 |
| Orientation | 7.65 | 25.70 | 3.4 |
| Replacement mix | 7.14 | 25.18 | 3.5 |
| Swiss hydropower | 5.80 | 22.48 | 3.9 |
| PV life-cycle emissions | 7.51 | 21.68 | 2.9 |
| mean | 7.41 | 26.08 | 3.5 |

## Most time consuming parts of the generated page by an edit of Lifetime

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 55.62 |
| calc recalculate | step | 2.00 | 7.96 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.54 |
| allKinds | function | 240.00 | 5.14 |
| hasType | function | 21192.00 | 3.34 |
| isPercent | function | 8606.00 | 3.00 |
| unitOf | function | 1152.00 | 2.90 |
| sorted | function | 1740.00 | 2.34 |
| calculated | function | 890.00 | 2.24 |
| property | function | 4920.00 | 2.14 |
| hasAll | function | 14690.00 | 1.96 |
| scaledUnit | function | 1328.00 | 1.92 |

## Most time consuming parts of the sample by an edit of Battery capacity (usable)

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.02 |
| set innerHTML | html | 2.00 | 0.46 |
| num | function | 14.00 | 0.05 |
| simulate | function | 2.00 | 0.05 |
| readParams | function | 1.00 | 0.04 |
| energyFormat | function | 2.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| row | function | 15.00 | 0.01 |

## Measured fields of only one page (0)
