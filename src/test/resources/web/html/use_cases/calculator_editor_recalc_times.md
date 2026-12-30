# Recalc times of calculator_editor.html and calculator_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 550 | 834 | 835 | 1.0 |
| load until the test script (ms) | 100.56 | 205.52 | 301.66 | 1.5 |
| test call of the page load (ms) | 120.24 | 241.69 | 339.65 | 1.4 |
| test call of the edits (ms) | 90.11 | 848.91 | 1214.74 | 1.5 |
| test call of the parts of an edit (ms) | | 422.25 | 468.63 | 1.1 |
| fields measured | 0 | 10 | 10 | 1.0 |
| fields not measured | 0 | 6 | 6 | 1.0 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 60.34 |
| calc recalculate | step | 2.00 | 8.80 |
| calc read only fields | step | 2.00 | 0.32 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 143):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 7.54 |
| allKinds | function | 240.00 | 6.26 |
| hasType | function | 21194.00 | 3.38 |
| isPercent | function | 8608.00 | 3.12 |
| unitOf | function | 1152.00 | 3.00 |
| sorted | function | 1740.00 | 2.76 |
| generalEntry | function | 24.00 | 2.44 |
| scaledUnit | function | 1328.00 | 2.28 |
| property | function | 4980.00 | 2.02 |
| calculated | function | 890.00 | 1.92 |

## Most time consuming parts of the sample

## Measured fields of only one page (10)

- generated page: System size
- generated page: Orientation
- generated page: Battery capacity (usable)
- generated page: Local electricity consumption
- generated page: Specific yield, south 30°
- generated page: Lifetime
- generated page: PV life-cycle emissions
- generated page: Swiss consumer mix, annual
- generated page: Swiss hydropower
- generated page: Replacement mix
