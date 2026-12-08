# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 670 |
| load until the test script (ms) | 33.56 | 98.00 |
| - calc page build (ms) |  | 67.14 |
| test call of the page load (ms) | 55.86 | 121.50 |
| test call of the edits (ms) | 342.74 | 529.37 |
| test call of the parts of an edit (ms) | 80.94 | 248.61 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 3.54 | 20.56 | 5.8 |
| PV life-cycle emissions | 3.12 | 20.38 | 6.5 |
| Specific yield, south 30° | 3.20 | 18.58 | 5.8 |
| Swiss hydropower | 2.97 | 18.27 | 6.2 |
| Swiss consumer mix, annual | 3.09 | 17.85 | 5.8 |
| Orientation | 3.19 | 17.58 | 5.5 |
| Lifetime | 3.00 | 17.56 | 5.9 |
| Local electricity consumption | 2.91 | 17.55 | 6.0 |
| Battery capacity (usable) | 2.97 | 16.87 | 5.7 |
| Replacement mix | 2.91 | 16.61 | 5.7 |
| mean | 3.09 | 18.18 | 5.9 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 37.36 |
| calc recalculate | step | 2.00 | 5.54 |
| calc read only fields | step | 2.00 | 0.22 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.68 |
| allKinds | function | 240.00 | 3.24 |
| unitOf | function | 1152.00 | 2.20 |
| hasType | function | 21194.00 | 2.02 |
| isPercent | function | 8608.00 | 1.96 |
| scaledUnit | function | 1328.00 | 1.78 |
| sorted | function | 1740.00 | 1.64 |
| generalEntry | function | 24.00 | 1.50 |
| calculated | function | 890.00 | 1.42 |
| set outerHTML | html | 2.00 | 1.20 |

## Most time consuming parts of the sample by an edit of System size

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.00 |
| set innerHTML | html | 2.00 | 0.33 |
| num | function | 14.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| energy | function | 12.00 | 0.00 |
| columnDecimals | function | 4.00 | 0.00 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
