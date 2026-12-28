# Recalc times of pv_lifetime_balance_js.html and pv_lifetime_balance_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 39 | 673 | 673 | 1.0 |
| load until the test script (ms) | 37.36 | 100.32 | 243.12 | 2.4 |
| - calc page build (ms) |  | 67.78 | 142.80 | 2.1 |
| test call of the page load (ms) | 60.88 | 117.12 | 293.56 | 2.5 |
| test call of the edits (ms) | 349.75 | 529.00 | 951.67 | 1.8 |
| test call of the parts of an edit (ms) | 69.74 | 233.49 | 370.66 | 3.0 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 7 | 6 | 6 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| System size | 2.93 | 18.73 | 6.4 | 33.82 | 2.2 |
| Orientation | 3.10 | 18.62 | 6.0 | 30.30 | 2.1 |
| Local electricity consumption | 2.93 | 18.37 | 6.3 | 28.40 | 7.2 |
| Battery capacity (usable) | 2.95 | 18.36 | 6.2 | 33.60 | 2.0 |
| Specific yield, south 30° | 2.77 | 17.54 | 6.3 | 27.14 | 8.3 |
| Lifetime | 2.78 | 17.36 | 6.3 | 29.84 | 8.7 |
| Swiss hydropower | 2.83 | 17.14 | 6.1 | 32.70 | 2.7 |
| PV life-cycle emissions | 2.76 | 16.95 | 6.1 | 27.94 | 2.5 |
| Replacement mix | 2.68 | 16.92 | 6.3 | 31.12 | 2.9 |
| Swiss consumer mix, annual | 2.97 | 16.73 | 5.6 | 29.88 | 2.7 |
| mean | 2.87 | 17.67 | 6.2 | 30.47 | 4.1 |

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 36.90 |
| calc recalculate | step | 2.00 | 5.14 |
| calc read only fields | step | 2.00 | 0.22 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 141):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 3.90 |
| allKinds | function | 240.00 | 3.28 |
| unitOf | function | 1152.00 | 2.20 |
| hasType | function | 21194.00 | 2.04 |
| isPercent | function | 8608.00 | 1.88 |
| sorted | function | 1740.00 | 1.56 |
| generalEntry | function | 24.00 | 1.54 |
| scaledUnit | function | 1328.00 | 1.48 |
| calculated | function | 890.00 | 1.30 |
| hasAll | function | 15200.00 | 1.24 |

## Most time consuming parts of the sample by an edit of Orientation

The functions and the html by their own time without the functions that they call (10 of 12):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 135.00 | 1.52 |
| set innerHTML | html | 2.00 | 0.23 |
| num | function | 14.00 | 0.02 |
| simulate | function | 2.00 | 0.02 |
| readParams | function | 1.00 | 0.02 |
| energyFormat | function | 2.00 | 0.01 |
| energy | function | 12.00 | 0.01 |
| row | function | 15.00 | 0.01 |
| signed | function | 10.00 | 0.01 |
| columnDecimals | function | 4.00 | 0.01 |

## Measured fields of only one page (0)
