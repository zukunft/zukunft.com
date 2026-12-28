# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 20 | 636 |
| load until the test script (ms) | 52.42 | 126.44 |
| - calc page build (ms) |  | 64.84 |
| test call of the page load (ms) | 100.97 | 175.51 |
| test call of the edits (ms) | 152.45 | 228.98 |
| test call of the parts of an edit (ms) | 105.91 | 164.50 |
| fields measured | 3 | 3 |
| fields not measured | 0 | 0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost | 0.67 | 7.49 | 11.1 |
| Capacity | 0.63 | 5.83 | 9.3 |
| Interest rate | 0.67 | 5.58 | 8.3 |
| mean | 0.66 | 6.30 | 9.6 |

## Most time consuming parts of the generated page by an edit of Construction cost

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 5.84 |
| calc recalculate | step | 2.00 | 2.56 |

The functions and the html by their own time without the functions that they call (10 of 106):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 74.00 | 5.74 |
| hasAll | function | 27296.00 | 3.36 |
| allKinds | function | 24.00 | 0.86 |
| sorted | function | 236.00 | 0.60 |
| calculated | function | 148.00 | 0.58 |
| decimalsOf | function | 10.00 | 0.42 |
| redrawSimplePage | function | 2.00 | 0.42 |
| signed | function | 548.00 | 0.36 |
| property | function | 714.00 | 0.32 |
| cellEntry | function | 338.00 | 0.32 |

## Most time consuming parts of the sample by an edit of Construction cost

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
