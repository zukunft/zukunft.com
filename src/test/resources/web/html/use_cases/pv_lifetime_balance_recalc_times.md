# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 32.30 | 118.84 |
| - calc page build (ms) |  | 88.32 |
| test call of the page load (ms) | 58.00 | 134.16 |
| test call of the edits (ms) | 466.14 | 752.05 |
| test call of the parts of an edit (ms) | 111.24 | 315.07 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Swiss consumer mix, annual | 4.46 | 33.14 | 7.4 |
| System size | 4.83 | 32.52 | 6.7 |
| Replacement mix | 4.68 | 32.44 | 6.9 |
| Orientation | 5.01 | 27.96 | 5.6 |
| Battery capacity (usable) | 4.50 | 27.12 | 6.0 |
| Local electricity consumption | 4.53 | 24.68 | 5.4 |
| Lifetime | 4.50 | 24.52 | 5.4 |
| Specific yield, south 30° | 4.60 | 23.24 | 5.0 |
| PV life-cycle emissions | 4.65 | 21.80 | 4.7 |
| Swiss hydropower | 5.42 | 20.76 | 3.8 |
| mean | 4.72 | 26.82 | 5.7 |

## Most time consuming parts of the generated page by an edit of Swiss consumer mix, annual

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 53.60 |
| calc recalculate | step | 2.00 | 7.26 |
| calc read only fields | step | 2.00 | 0.30 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.18 |
| allKinds | function | 240.00 | 5.02 |
| hasType | function | 21200.00 | 3.98 |
| isPercent | function | 8614.00 | 3.20 |
| unitOf | function | 1152.00 | 2.72 |
| hasAll | function | 14690.00 | 2.40 |
| sorted | function | 1740.00 | 2.08 |
| scaledUnit | function | 1328.00 | 2.02 |
| property | function | 4920.00 | 1.96 |
| calculated | function | 890.00 | 1.82 |

## Most time consuming parts of the sample by an edit of Swiss hydropower

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.05 |
| set innerHTML | html | 2.00 | 0.38 |
| simulate | function | 2.00 | 0.03 |
| readParams | function | 1.00 | 0.02 |
| num | function | 14.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| energy | function | 12.00 | 0.01 |

## Measured fields of only one page (0)
