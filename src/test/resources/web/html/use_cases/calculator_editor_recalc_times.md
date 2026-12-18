# Recalc times of calculator_editor.html and calculator_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 550 | 829 |
| load until the test script (ms) | 79.50 | 116.78 |
| test call of the page load (ms) | 97.88 | 129.99 |
| test call of the edits (ms) | 65.59 | 494.49 |
| test call of the parts of an edit (ms) |  | 243.92 |
| fields measured | 0 | 10 |
| fields not measured | 0 | 6 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page by an edit of System size

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 31.74 |
| calc recalculate | step | 2.00 | 5.18 |
| calc read only fields | step | 2.00 | 0.28 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 138):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| allKinds | function | 240.00 | 3.48 |
| decimalsOf | function | 490.00 | 2.60 |
| hasType | function | 21194.00 | 1.52 |
| calculated | function | 890.00 | 1.52 |
| sorted | function | 1740.00 | 1.50 |
| isPercent | function | 8608.00 | 1.50 |
| unitOf | function | 1152.00 | 1.48 |
| scaledUnit | function | 1328.00 | 1.28 |
| generalEntry | function | 24.00 | 1.22 |
| hasAll | function | 14690.00 | 1.20 |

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
