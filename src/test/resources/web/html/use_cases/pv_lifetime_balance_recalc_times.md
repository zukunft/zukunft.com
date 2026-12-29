# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 109.38 | 170.60 | 175.70 | 1.6 |
| - calc page build (ms) | | 126.96 | 116.82 | 1.1 |
| test call of the page load (ms) | 183.61 | 216.71 | 241.88 | 1.7 |
| test call of the edits (ms) | 548.17 | 960.43 | 827.06 | 1.2 |
| test call of the parts of an edit (ms) | 115.83 | 500.04 | 404.59 | 1.7 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| System size | 9.97 | 32.70 | 3.3 | 32.40 | 1.8 |
| Battery capacity (usable) | 6.17 | 31.24 | 5.1 | 27.42 | 1.2 |
| Orientation | 6.36 | 30.18 | 4.7 | 28.84 | 1.2 |
| Local electricity consumption | 5.70 | 29.50 | 5.2 | 27.06 | 1.3 |
| Specific yield, south 30° | 5.61 | 28.90 | 5.2 | 27.46 | 1.1 |
| PV life-cycle emissions | 5.14 | 28.84 | 5.6 | 25.64 | 1.3 |
| Swiss hydropower | 4.94 | 28.62 | 5.8 | 28.08 | 1.1 |
| Lifetime | 7.49 | 28.56 | 3.8 | 28.04 | 1.5 |
| Swiss consumer mix, annual | 5.40 | 28.18 | 5.2 | 27.96 | 1.1 |
| Replacement mix | 5.13 | 27.84 | 5.4 | 26.54 | 1.2 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 6.19 | 29.46 | 4.8 | | ! |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 72.40 |
| calc recalculate | step | 2.00 | 11.38 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 142):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 7.76 |
| allKinds | function | 240.00 | 6.16 |
| hasType | function | 21194.00 | 5.20 |
| isPercent | function | 8608.00 | 3.82 |
| hasAll | function | 15200.00 | 3.74 |
| unitOf | function | 1152.00 | 3.48 |
| sorted | function | 1740.00 | 3.24 |
| property | function | 4980.00 | 2.76 |
| calculated | function | 890.00 | 2.36 |
| scaledUnit | function | 1328.00 | 2.18 |

## Most time consuming parts of the sample by an edit of System size

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.96 |
| set innerHTML | html | 2.00 | 0.38 |
| readParams | function | 1.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| num | function | 14.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| signed | function | 10.00 | 0.02 |
| row | function | 15.00 | 0.02 |
| energy | function | 12.00 | 0.02 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
