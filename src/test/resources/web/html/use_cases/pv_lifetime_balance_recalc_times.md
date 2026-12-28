# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 24.90 | 108.56 | 100.32 | 1.5 |
| - calc page build (ms) | | 70.62 | 67.78 | 1.0 |
| test call of the page load (ms) | 51.52 | 137.56 | 117.12 | 1.2 |
| test call of the edits (ms) | 367.07 | 496.78 | 529.00 | 1.1 |
| test call of the parts of an edit (ms) | 74.03 | 259.31 | 233.49 | 1.1 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| System size | 3.19 | 20.06 | 6.3 | 18.73 | 1.1 |
| Orientation | 3.65 | 17.95 | 4.9 | 18.62 | 1.2 |
| Battery capacity (usable) | 3.41 | 17.81 | 5.2 | 18.36 | 1.2 |
| Local electricity consumption | 3.44 | 17.68 | 5.1 | 18.37 | 1.2 |
| Swiss hydropower | 2.79 | 16.68 | 6.0 | 17.14 | 1.0 |
| Replacement mix | 2.85 | 16.67 | 5.8 | 16.92 | 1.1 |
| Specific yield, south 30° | 3.39 | 16.18 | 4.8 | 17.54 | 1.3 |
| PV life-cycle emissions | 3.12 | 16.12 | 5.2 | 16.95 | 1.2 |
| Swiss consumer mix, annual | 3.01 | 15.98 | 5.3 | 16.73 | 1.1 |
| Lifetime | 3.21 | 15.82 | 4.9 | 17.36 | 1.3 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 3.21 | 17.09 | 5.3 | | ! |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 39.06 |
| calc recalculate | step | 2.00 | 6.16 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 142):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 4.20 |
| allKinds | function | 240.00 | 3.50 |
| unitOf | function | 1152.00 | 2.34 |
| isPercent | function | 8608.00 | 2.20 |
| scaledUnit | function | 1328.00 | 2.10 |
| hasType | function | 21194.00 | 1.98 |
| sorted | function | 1740.00 | 1.68 |
| calculated | function | 890.00 | 1.68 |
| property | function | 4980.00 | 1.38 |
| generalEntry | function | 24.00 | 1.34 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.57 |
| set innerHTML | html | 2.00 | 0.22 |
| num | function | 14.00 | 0.03 |
| readParams | function | 1.00 | 0.02 |
| simulate | function | 2.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |
| section | function | 3.00 | 0.01 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.00 |

## Measured fields of only one page (0)
