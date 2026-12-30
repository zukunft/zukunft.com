# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 74.70 | 220.78 | 170.60 | 1.5 |
| - calc page build (ms) | | 132.34 | 126.96 | 1.0 |
| test call of the page load (ms) | 111.26 | 294.93 | 216.71 | 1.7 |
| test call of the edits (ms) | 414.23 | 880.45 | 960.43 | 1.3 |
| test call of the parts of an edit (ms) | 174.55 | 367.38 | 500.04 | 1.5 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| System size | 5.24 | 35.16 | 6.7 | 32.70 | 2.0 |
| Replacement mix | 7.23 | 31.34 | 4.3 | 27.84 | 1.4 |
| Orientation | 7.14 | 28.88 | 4.0 | 30.18 | 1.2 |
| Battery capacity (usable) | 7.07 | 28.64 | 4.1 | 31.24 | 1.2 |
| Local electricity consumption | 5.56 | 27.86 | 5.0 | 29.50 | 1.1 |
| Swiss hydropower | 7.41 | 27.54 | 3.7 | 28.62 | 1.6 |
| Swiss consumer mix, annual | 6.44 | 24.30 | 3.8 | 28.18 | 1.4 |
| Specific yield, south 30° | 7.33 | 23.78 | 3.2 | 28.90 | 1.6 |
| Lifetime | 7.36 | 22.02 | 3.0 | 28.56 | 1.3 |
| PV life-cycle emissions | 5.81 | 21.02 | 3.6 | 28.84 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 6.66 | 27.05 | 4.1 | 29.46 | 1.2 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 62.18 |
| calc recalculate | step | 2.00 | 9.44 |
| calc read only fields | step | 2.00 | 0.34 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 142):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 6.18 |
| allKinds | function | 240.00 | 5.52 |
| hasType | function | 21194.00 | 3.72 |
| unitOf | function | 1152.00 | 3.62 |
| isPercent | function | 8608.00 | 3.16 |
| sorted | function | 1740.00 | 2.78 |
| generalEntry | function | 24.00 | 2.36 |
| calculated | function | 890.00 | 2.28 |
| property | function | 4980.00 | 2.22 |
| scaledUnit | function | 1328.00 | 2.00 |

## Most time consuming parts of the sample by an edit of Swiss hydropower

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 3.75 |
| set innerHTML | html | 2.00 | 0.62 |
| simulate | function | 2.00 | 0.05 |
| num | function | 14.00 | 0.05 |
| readParams | function | 1.00 | 0.05 |
| energyFormat | function | 2.00 | 0.05 |
| tonnes | function | 7.00 | 0.03 |
| columnDecimals | function | 4.00 | 0.03 |
| row | function | 15.00 | 0.02 |
| section | function | 3.00 | 0.01 |

## Measured fields of only one page (0)
