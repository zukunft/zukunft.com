# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 79.86 | 184.30 | 130.68 | 1.4 |
| - calc page build (ms) | | 118.48 | 92.08 | 1.3 |
| test call of the page load (ms) | 162.63 | 224.00 | 158.29 | 1.6 |
| test call of the edits (ms) | 447.91 | 870.72 | 735.68 | 1.2 |
| test call of the parts of an edit (ms) | 146.73 | 428.43 | 292.62 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Replacement mix | 4.56 | 32.36 | 7.1 | 23.64 | 1.4 |
| System size | 5.71 | 31.68 | 5.5 | 24.12 | 1.4 |
| Swiss hydropower | 5.40 | 31.48 | 5.8 | 21.94 | 1.4 |
| Orientation | 6.40 | 30.02 | 4.7 | 20.60 | 1.6 |
| Swiss consumer mix, annual | 6.72 | 29.30 | 4.4 | 21.92 | 1.3 |
| Battery capacity (usable) | 5.09 | 29.18 | 5.7 | 20.66 | 1.7 |
| Lifetime | 5.99 | 28.40 | 4.7 | 32.44 | 1.1 |
| PV life-cycle emissions | 7.75 | 27.04 | 3.5 | 22.32 | 1.4 |
| Specific yield, south 30° | 5.62 | 26.38 | 4.7 | 36.76 | 1.4 |
| Local electricity consumption | 5.53 | 26.24 | 4.7 | 20.92 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 5.88 | 29.21 | 5.0 | 24.53 | 1.2 |

## Most time consuming parts of the generated page by an edit of Replacement mix

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 65.62 |
| calc recalculate | step | 2.00 | 9.36 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 141):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 15.30 |
| allKinds | function | 240.00 | 6.08 |
| unitOf | function | 1152.00 | 3.66 |
| hasType | function | 21186.00 | 2.84 |
| sorted | function | 1740.00 | 2.70 |
| isPercent | function | 8600.00 | 2.42 |
| calculated | function | 890.00 | 2.16 |
| generalEntry | function | 24.00 | 2.14 |
| scaledUnit | function | 1328.00 | 2.08 |
| property | function | 4980.00 | 1.92 |

## Most time consuming parts of the sample by an edit of PV life-cycle emissions

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.53 |
| set innerHTML | html | 2.00 | 0.42 |
| readParams | function | 1.00 | 0.17 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| tonnes | function | 7.00 | 0.02 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.01 |

## Measured fields of only one page (0)
