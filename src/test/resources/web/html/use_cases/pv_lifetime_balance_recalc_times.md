# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 39.50 | 139.86 | 220.78 | 1.9 |
| - calc page build (ms) | | 98.74 | 132.34 | 1.3 |
| test call of the page load (ms) | 71.73 | 170.96 | 294.93 | 1.7 |
| test call of the edits (ms) | 411.81 | 767.43 | 880.45 | 1.1 |
| test call of the parts of an edit (ms) | 96.37 | 530.49 | 367.38 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| System size | 4.63 | 28.06 | 6.1 | 35.16 | 1.3 |
| Orientation | 5.36 | 26.34 | 4.9 | 28.88 | 1.3 |
| Swiss consumer mix, annual | 4.43 | 26.12 | 5.9 | 24.30 | 1.6 |
| Local electricity consumption | 4.94 | 25.62 | 5.2 | 27.86 | 1.1 |
| Swiss hydropower | 4.39 | 25.60 | 5.8 | 27.54 | 1.7 |
| Battery capacity (usable) | 5.09 | 25.58 | 5.0 | 28.64 | 1.4 |
| Specific yield, south 30° | 4.75 | 25.06 | 5.3 | 23.78 | 1.7 |
| Lifetime | 4.72 | 25.00 | 5.3 | 22.02 | 1.8 |
| Replacement mix | 4.04 | 24.78 | 6.1 | 31.34 | 1.8 |
| PV life-cycle emissions | 4.73 | 24.26 | 5.1 | 21.02 | 1.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 4.71 | 25.64 | 5.4 | 27.05 | 1.4 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 98.12 |
| calc recalculate | step | 2.00 | 14.80 |
| calc read only fields | step | 2.00 | 0.52 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 142):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 8.38 |
| allKinds | function | 240.00 | 8.16 |
| hasType | function | 21194.00 | 6.40 |
| unitOf | function | 1152.00 | 5.40 |
| isPercent | function | 8608.00 | 4.42 |
| sorted | function | 1740.00 | 4.40 |
| hasAll | function | 15200.00 | 4.02 |
| groupFormat | function | 48.00 | 3.28 |
| roughText | function | 12.00 | 3.14 |
| generalEntry | function | 24.00 | 3.06 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 2.18 |
| set innerHTML | html | 2.00 | 0.32 |
| simulate | function | 2.00 | 0.03 |
| energy | function | 12.00 | 0.02 |
| num | function | 14.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| signed | function | 10.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| section | function | 3.00 | 0.00 |

## Measured fields of only one page (0)
