# Recalc times of calculator_editor.html and calculator_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 550 | 829 |
| load until the test script (ms) | 92.08 | 140.28 |
| test call of the page load (ms) | 111.03 | 154.05 |
| test call of the edits (ms) | 79.74 | 547.57 |
| test call of the parts of an edit (ms) |  | 270.55 |
| fields measured | 0 | 10 |
| fields not measured | 0 | 6 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page by an edit of Orientation

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 31.60 |
| calc recalculate | step | 2.00 | 4.26 |
| calc read only fields | step | 2.00 | 0.18 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 490.00 | 3.06 |
| allKinds | function | 240.00 | 2.84 |
| hasType | function | 21186.00 | 1.80 |
| isPercent | function | 8600.00 | 1.72 |
| unitOf | function | 1152.00 | 1.44 |
| sorted | function | 1740.00 | 1.24 |
| generalEntry | function | 24.00 | 1.24 |
| calculated | function | 890.00 | 1.22 |
| hasFlag | function | 936.00 | 1.08 |
| scaledUnit | function | 1328.00 | 1.02 |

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
