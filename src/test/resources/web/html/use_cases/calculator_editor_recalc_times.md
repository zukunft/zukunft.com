# Recalc times of calculator_editor.html and calculator_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 550 | 834 |
| load until the test script (ms) | 96.42 | 225.56 |
| test call of the page load (ms) | 122.32 | 279.38 |
| test call of the edits (ms) | 109.09 | 1471.59 |
| test call of the parts of an edit (ms) |  | 853.33 |
| fields measured | 0 | 10 |
| fields not measured | 0 | 6 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page by an edit of Orientation

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 175.18 |
| calc recalculate | step | 2.00 | 20.68 |
| calc read only fields | step | 2.00 | 0.40 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 141):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 520.00 | 32.16 |
| allKinds | function | 240.00 | 23.62 |
| isPercent | function | 8600.00 | 16.16 |
| unitOf | function | 1152.00 | 13.10 |
| detailCell | function | 182.00 | 8.76 |
| hasType | function | 21186.00 | 8.30 |
| property | function | 4980.00 | 7.86 |
| hasAll | function | 15200.00 | 6.92 |
| lowerChemicalDigits | function | 2.00 | 6.78 |
| isPercentEntry | function | 1170.00 | 6.70 |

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
