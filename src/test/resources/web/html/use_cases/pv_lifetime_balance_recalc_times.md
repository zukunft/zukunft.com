# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 666 |
| load until the test script (ms) | 28.48 | 257.56 |
| - calc page build (ms) |  | 164.66 |
| test call of the page load (ms) | 53.11 | 327.34 |
| test call of the edits (ms) | 374.20 | 1003.74 |
| test call of the parts of an edit (ms) | 190.74 | 549.77 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 4.12 | 34.90 | 8.5 |
| Orientation | 4.56 | 29.42 | 6.4 |
| Swiss consumer mix, annual | 9.57 | 29.34 | 3.1 |
| Local electricity consumption | 4.54 | 28.02 | 6.2 |
| PV life-cycle emissions | 4.58 | 27.92 | 6.1 |
| Specific yield, south 30° | 5.35 | 27.24 | 5.1 |
| Lifetime | 5.46 | 27.08 | 5.0 |
| Replacement mix | 5.71 | 26.44 | 4.6 |
| Swiss hydropower | 5.20 | 26.06 | 5.0 |
| Battery capacity (usable) | 4.11 | 24.80 | 6.0 |
| mean | 5.32 | 28.12 | 5.3 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 71.70 |
| calc recalculate | step | 2.00 | 10.26 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 7.16 |
| allKinds | function | 240.00 | 6.48 |
| hasType | function | 21132.00 | 6.06 |
| isPercent | function | 8608.00 | 3.90 |
| hasAll | function | 15310.00 | 3.70 |
| unitOf | function | 1152.00 | 3.38 |
| sorted | function | 1740.00 | 2.84 |
| property | function | 4914.00 | 2.76 |
| calculated | function | 890.00 | 2.70 |
| isPercentEntry | function | 1172.00 | 2.38 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.92 |
| set innerHTML | html | 2.00 | 0.54 |
| readParams | function | 1.00 | 0.04 |
| energyFormat | function | 2.00 | 0.04 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| section | function | 3.00 | 0.01 |

## Measured fields of only one page (0)
