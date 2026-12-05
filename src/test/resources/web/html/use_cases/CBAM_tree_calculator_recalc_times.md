# Recalc times of CBAM_tree_calculator.html and CBAM_tree_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 61 | 18 |
| load until the test script (ms) | 248.24 | 68.02 |
| test call of the page load (ms) | 366.50 | 123.09 |
| test call of the edits (ms) | 144.56 | 106.50 |
| test call of the parts of an edit (ms) | 152.00 |  |
| fields measured | 5 | 0 |
| fields not measured | 0 | 0 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page

## Most time consuming parts of the sample by an edit of Import year

The functions and the html by their own time without the functions that they call (4 of 4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 2.00 | 0.07 |
| persist | function | 1.00 | 0.04 |
| renderYearHint | function | 1.00 | 0.01 |
| numOf | function | 1.00 | 0.00 |

## Measured fields of only one page (5)

- sample: Quantity
- sample: Import year
- sample: CBAM certificate price
- sample: Effective carbon price paid
- sample: Share of embedded emissions covered
