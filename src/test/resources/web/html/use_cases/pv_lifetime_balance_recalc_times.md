# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 58.14 | 130.68 | 139.86 | 1.5 |
| - calc page build (ms) | | 92.08 | 98.74 | 1.1 |
| test call of the page load (ms) | 104.84 | 158.29 | 170.96 | 1.5 |
| test call of the edits (ms) | 469.19 | 735.68 | 767.43 | 1.1 |
| test call of the parts of an edit (ms) | 83.12 | 292.62 | 530.49 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Specific yield, south 30° | 6.00 | 36.76 | 6.1 | 25.06 | 1.5 |
| Lifetime | 6.03 | 32.44 | 5.4 | 25.00 | 1.3 |
| System size | 6.42 | 24.12 | 3.8 | 28.06 | 1.6 |
| Replacement mix | 3.62 | 23.64 | 6.5 | 24.78 | 1.1 |
| PV life-cycle emissions | 5.52 | 22.32 | 4.0 | 24.26 | 1.3 |
| Swiss hydropower | 4.74 | 21.94 | 4.6 | 25.60 | 1.3 |
| Swiss consumer mix, annual | 6.07 | 21.92 | 3.6 | 26.12 | 1.6 |
| Local electricity consumption | 6.86 | 20.92 | 3.0 | 25.62 | 1.7 |
| Battery capacity (usable) | 6.35 | 20.66 | 3.3 | 25.58 | 1.5 |
| Orientation | 7.05 | 20.60 | 2.9 | 26.34 | 1.7 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 5.87 | 24.53 | 4.2 | 25.64 | 1.3 |

## Most time consuming parts of the generated page by an edit of Specific yield, south 30°

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 42.70 |
| calc recalculate | step | 2.00 | 7.50 |
| calc read only fields | step | 2.00 | 0.26 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 142):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 4.46 |
| allKinds | function | 240.00 | 3.50 |
| hasType | function | 21194.00 | 2.52 |
| sorted | function | 1740.00 | 2.44 |
| isPercent | function | 8608.00 | 2.30 |
| unitOf | function | 1152.00 | 2.02 |
| calculated | function | 890.00 | 1.92 |
| generalEntry | function | 24.00 | 1.80 |
| scaledUnit | function | 1328.00 | 1.52 |
| property | function | 4980.00 | 1.44 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.40 |
| set innerHTML | html | 2.00 | 0.55 |
| num | function | 14.00 | 0.03 |
| simulate | function | 2.00 | 0.03 |
| energy | function | 12.00 | 0.03 |
| row | function | 15.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| energyFormat | function | 2.00 | 0.02 |
| tonnes | function | 7.00 | 0.01 |

## Measured fields of only one page (0)
