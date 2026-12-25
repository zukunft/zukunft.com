# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 48.18 | 110.54 |
| - calc page build (ms) |  | 82.82 |
| test call of the page load (ms) | 70.97 | 124.02 |
| test call of the edits (ms) | 418.07 | 742.68 |
| test call of the parts of an edit (ms) | 109.51 | 320.94 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| System size | 3.57 | 28.72 | 8.0 |
| Swiss hydropower | 3.64 | 26.56 | 7.3 |
| Orientation | 3.86 | 26.48 | 6.9 |
| Battery capacity (usable) | 3.69 | 25.80 | 7.0 |
| Local electricity consumption | 3.55 | 25.52 | 7.2 |
| Replacement mix | 3.45 | 25.36 | 7.4 |
| Specific yield, south 30° | 3.51 | 25.32 | 7.2 |
| Swiss consumer mix, annual | 7.03 | 24.90 | 3.5 |
| Lifetime | 3.73 | 24.88 | 6.7 |
| PV life-cycle emissions | 3.49 | 24.22 | 6.9 |
| mean | 3.95 | 25.78 | 6.5 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 58.42 |
| calc recalculate | step | 2.00 | 8.68 |
| calc read only fields | step | 2.00 | 0.42 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 6.70 |
| allKinds | function | 240.00 | 5.94 |
| hasType | function | 21194.00 | 3.02 |
| sorted | function | 1740.00 | 2.78 |
| unitOf | function | 1152.00 | 2.76 |
| isPercent | function | 8608.00 | 2.64 |
| calculated | function | 890.00 | 2.46 |
| generalEntry | function | 24.00 | 2.10 |
| scaledUnit | function | 1328.00 | 1.98 |
| hasAll | function | 14690.00 | 1.88 |

## Most time consuming parts of the sample by an edit of Swiss consumer mix, annual

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.04 |
| set innerHTML | html | 2.00 | 0.32 |
| readParams | function | 1.00 | 0.03 |
| row | function | 15.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| energy | function | 12.00 | 0.02 |
| num | function | 14.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.01 |
| section | function | 3.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |

## Measured fields of only one page (0)
