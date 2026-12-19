# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 27.00 | 192.52 |
| - calc page build (ms) |  | 129.28 |
| test call of the page load (ms) | 52.92 | 259.45 |
| test call of the edits (ms) | 432.20 | 939.87 |
| test call of the parts of an edit (ms) | 202.26 | 282.40 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Battery capacity (usable) | 4.00 | 31.94 | 8.0 |
| System size | 4.49 | 30.12 | 6.7 |
| Specific yield, south 30° | 4.14 | 29.98 | 7.2 |
| Local electricity consumption | 4.27 | 29.38 | 6.9 |
| Lifetime | 4.81 | 28.84 | 6.0 |
| Swiss consumer mix, annual | 3.85 | 28.76 | 7.5 |
| PV life-cycle emissions | 4.11 | 28.52 | 6.9 |
| Orientation | 4.30 | 26.56 | 6.2 |
| Swiss hydropower | 3.77 | 26.46 | 7.0 |
| Replacement mix | 4.32 | 26.16 | 6.1 |
| mean | 4.20 | 28.67 | 6.8 |

## Most time consuming parts of the generated page by an edit of Battery capacity (usable)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 45.60 |
| calc recalculate | step | 2.00 | 6.10 |
| calc read only fields | step | 2.00 | 0.26 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.12 |
| allKinds | function | 240.00 | 4.82 |
| isPercent | function | 8608.00 | 2.36 |
| unitOf | function | 1152.00 | 2.32 |
| hasType | function | 21194.00 | 2.26 |
| hasAll | function | 14690.00 | 1.90 |
| property | function | 4920.00 | 1.64 |
| sorted | function | 1740.00 | 1.64 |
| calculated | function | 890.00 | 1.58 |
| scaledUnit | function | 1328.00 | 1.56 |

## Most time consuming parts of the sample by an edit of Lifetime

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.98 |
| set innerHTML | html | 2.00 | 1.94 |
| readParams | function | 1.00 | 0.06 |
| signed | function | 10.00 | 0.04 |
| columnDecimals | function | 4.00 | 0.04 |
| num | function | 14.00 | 0.03 |
| tonnes | function | 7.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| row | function | 15.00 | 0.01 |

## Measured fields of only one page (0)
