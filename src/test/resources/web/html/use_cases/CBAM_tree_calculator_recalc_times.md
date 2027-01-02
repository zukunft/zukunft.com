# Recalc times of CBAM_tree_calculator.html and CBAM_tree_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 62 | 19 | 20 | 1.1 |
| load until the test script (ms) | 144.94 | 36.88 | 27.32 | 1.5 |
| test call of the page load (ms) | 267.57 | 127.50 | 47.48 | 2.7 |
| test call of the edits (ms) | 188.21 | 51.47 | 38.13 | 2.1 |
| test call of the parts of an edit (ms) | 121.42 | | | 1.8 |
| fields measured | 5 | 0 | 0 | 1.0 |
| fields not measured | 0 | 0 | 0 | 1.0 |

## Time of an edit (0 fields of both pages)

## Most time consuming parts of the generated page

## Most time consuming parts of the sample by an edit of Import year

The functions and the html by their own time without the functions that they call (4 of 4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 2.00 | 0.08 |
| persist | function | 1.00 | 0.07 |
| renderYearHint | function | 1.00 | 0.02 |
| numOf | function | 1.00 | 0.01 |

## Measured fields of only one page (5)

- sample: Quantity
- sample: Import year
- sample: CBAM certificate price
- sample: Effective carbon price paid
- sample: Share of embedded emissions covered
