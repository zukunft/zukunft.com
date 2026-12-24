# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 39 | 672 |
| load until the test script (ms) | 59.56 | 181.00 |
| - calc page build (ms) |  | 109.36 |
| test call of the page load (ms) | 119.54 | 219.55 |
| test call of the edits (ms) | 418.84 | 936.75 |
| test call of the parts of an edit (ms) | 171.46 | 605.85 |
| fields measured | 10 | 10 |
| fields not measured | 7 | 6 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Battery capacity (usable) | 7.36 | 39.64 | 5.4 |
| System size | 6.46 | 34.92 | 5.4 |
| Orientation | 5.79 | 32.52 | 5.6 |
| Swiss hydropower | 5.12 | 32.30 | 6.3 |
| Swiss consumer mix, annual | 5.26 | 30.64 | 5.8 |
| PV life-cycle emissions | 5.21 | 30.16 | 5.8 |
| Replacement mix | 5.32 | 30.10 | 5.7 |
| Lifetime | 5.18 | 28.36 | 5.5 |
| Local electricity consumption | 5.67 | 26.84 | 4.7 |
| Specific yield, south 30° | 5.78 | 26.66 | 4.6 |
| mean | 5.72 | 31.21 | 5.5 |

## Most time consuming parts of the generated page by an edit of Battery capacity (usable)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 70.50 |
| calc recalculate | step | 2.00 | 8.46 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 7.70 |
| decimalsOf | function | 490.00 | 7.48 |
| unitTextOf | function | 1476.00 | 5.28 |
| unitOf | function | 1152.00 | 3.42 |
| hasType | function | 21194.00 | 3.40 |
| isPercent | function | 8608.00 | 2.98 |
| sorted | function | 1740.00 | 2.80 |
| calculated | function | 890.00 | 2.64 |
| lowerChemicalDigits | function | 2.00 | 2.42 |
| generalEntry | function | 24.00 | 2.14 |

## Most time consuming parts of the sample by an edit of Battery capacity (usable)

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.22 |
| set innerHTML | html | 2.00 | 0.45 |
| readParams | function | 1.00 | 0.04 |
| simulate | function | 2.00 | 0.04 |
| energyFormat | function | 2.00 | 0.03 |
| num | function | 14.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.02 |
| tonnes | function | 7.00 | 0.00 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
