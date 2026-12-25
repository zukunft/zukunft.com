# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 107.22 | 373.34 |
| - calc page build (ms) |  | 280.70 |
| test call of the page load (ms) | 217.01 | 465.16 |
| test call of the edits (ms) | 622.59 | 1220.86 |
| test call of the parts of an edit (ms) | 169.40 | 455.73 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Swiss consumer mix, annual | 9.44 | 79.66 | 8.4 |
| Battery capacity (usable) | 14.44 | 70.12 | 4.9 |
| Replacement mix | 13.93 | 51.72 | 3.7 |
| System size | 11.47 | 45.26 | 3.9 |
| PV life-cycle emissions | 10.55 | 39.78 | 3.8 |
| Orientation | 17.32 | 37.00 | 2.1 |
| Local electricity consumption | 11.27 | 30.18 | 2.7 |
| Swiss hydropower | 12.00 | 26.60 | 2.2 |
| Lifetime | 8.73 | 25.10 | 2.9 |
| Specific yield, south 30° | 11.73 | 24.74 | 2.1 |
| mean | 12.09 | 43.02 | 3.6 |

## Most time consuming parts of the generated page by an edit of Swiss consumer mix, annual

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 56.36 |
| calc recalculate | step | 2.00 | 7.66 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.30 |
| allKinds | function | 240.00 | 5.98 |
| hasType | function | 21200.00 | 2.86 |
| unitOf | function | 1152.00 | 2.84 |
| sorted | function | 1740.00 | 2.56 |
| calculated | function | 890.00 | 2.20 |
| scaledUnit | function | 1328.00 | 2.16 |
| isPercent | function | 8614.00 | 2.02 |
| hasAll | function | 14690.00 | 1.80 |
| generalEntry | function | 24.00 | 1.72 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.77 |
| energyFormat | function | 2.00 | 0.71 |
| readParams | function | 1.00 | 0.47 |
| set innerHTML | html | 2.00 | 0.47 |
| num | function | 14.00 | 0.14 |
| signed | function | 10.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| tonnes | function | 7.00 | 0.03 |
| section | function | 3.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
