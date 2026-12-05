# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 64.74 | 158.86 |
| - calc page build (ms) |  | 125.04 |
| test call of the page load (ms) | 93.98 | 173.86 |
| test call of the edits (ms) | 463.33 | 711.37 |
| test call of the parts of an edit (ms) | 66.95 | 336.18 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Replacement mix | 4.48 | 25.74 | 5.8 |
| System size | 4.85 | 24.82 | 5.1 |
| Specific yield, south 30° | 3.75 | 23.84 | 6.4 |
| Swiss hydropower | 4.44 | 23.84 | 5.4 |
| Orientation | 4.98 | 23.28 | 4.7 |
| Battery capacity (usable) | 4.35 | 23.14 | 5.3 |
| Local electricity consumption | 3.88 | 23.02 | 5.9 |
| Swiss consumer mix, annual | 3.88 | 22.98 | 5.9 |
| Lifetime | 4.17 | 21.92 | 5.3 |
| PV life-cycle emissions | 4.21 | 21.90 | 5.2 |
| mean | 4.30 | 23.45 | 5.5 |

## Most time consuming parts of the generated page by an edit of Replacement mix

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 59.22 |
| calc recalculate | step | 2.00 | 8.12 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 5.40 |
| allKinds | function | 240.00 | 5.38 |
| hasType | function | 21186.00 | 4.88 |
| unitOf | function | 1152.00 | 2.90 |
| isPercent | function | 8600.00 | 2.88 |
| hasAll | function | 14690.00 | 2.88 |
| sorted | function | 1740.00 | 2.74 |
| property | function | 4920.00 | 2.14 |
| generalEntry | function | 24.00 | 2.10 |
| scaledUnit | function | 1328.00 | 2.06 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.08 |
| set innerHTML | html | 2.00 | 0.39 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| readParams | function | 1.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| energyFormat | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
