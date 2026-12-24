# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 82.30 | 219.78 |
| - calc page build (ms) |  | 140.70 |
| test call of the page load (ms) | 127.37 | 296.57 |
| test call of the edits (ms) | 485.06 | 1271.65 |
| test call of the parts of an edit (ms) | 160.50 | 1251.19 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Replacement mix | 5.41 | 83.64 | 15.4 |
| Specific yield, south 30° | 7.07 | 42.58 | 6.0 |
| Orientation | 5.96 | 40.08 | 6.7 |
| PV life-cycle emissions | 4.85 | 38.40 | 7.9 |
| System size | 5.26 | 38.24 | 7.3 |
| Battery capacity (usable) | 5.26 | 32.64 | 6.2 |
| Lifetime | 5.93 | 31.38 | 5.3 |
| Swiss hydropower | 5.90 | 31.04 | 5.3 |
| Local electricity consumption | 5.64 | 28.74 | 5.1 |
| Swiss consumer mix, annual | 5.51 | 28.44 | 5.2 |
| mean | 5.68 | 39.52 | 7.0 |

## Most time consuming parts of the generated page by an edit of Replacement mix

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 175.30 |
| calc recalculate | step | 2.00 | 23.34 |
| calc warnings | step | 2.00 | 2.64 |
| calc read only fields | step | 2.00 | 0.44 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 13.06 |
| decimalsOf | function | 490.00 | 12.44 |
| hasType | function | 21186.00 | 12.00 |
| property | function | 4920.00 | 10.46 |
| calculated | function | 890.00 | 10.40 |
| hasAll | function | 14690.00 | 9.18 |
| sorted | function | 1740.00 | 8.20 |
| scaledUnit | function | 1328.00 | 8.10 |
| bestEntries | function | 24.00 | 7.78 |
| rowUnitsHtml | function | 30.00 | 7.18 |

## Most time consuming parts of the sample by an edit of Specific yield, south 30°

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.22 |
| set innerHTML | html | 2.00 | 0.47 |
| readParams | function | 1.00 | 0.06 |
| simulate | function | 2.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.03 |
| signed | function | 10.00 | 0.03 |
| num | function | 14.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| tonnes | function | 7.00 | 0.01 |

## Measured fields of only one page (0)
