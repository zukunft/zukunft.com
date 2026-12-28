# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 20 | 636 | 636 | 1.0 |
| load until the test script (ms) | 20.70 | 46.20 | 126.44 | 2.7 |
| - calc page build (ms) |  | 21.00 | 64.84 | 3.1 |
| test call of the page load (ms) | 37.42 | 63.84 | 175.51 | 2.7 |
| test call of the edits (ms) | 96.95 | 195.20 | 228.98 | 1.6 |
| test call of the parts of an edit (ms) | 54.77 | 106.43 | 164.50 | 1.9 |
| fields measured | 3 | 3 | 3 | 1.0 |
| fields not measured | 0 | 0 | 0 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Capacity | 0.27 | 3.20 | 11.8 | 5.83 | 2.3 |
| Construction cost | 0.26 | 3.14 | 12.1 | 7.49 | 2.6 |
| Interest rate | 0.26 | 2.98 | 11.3 | 5.58 | 2.6 |
| mean | 0.26 | 3.10 | 11.7 | 6.30 | 2.5 |

## Most time consuming parts of the generated page by an edit of Capacity

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 3.39 |
| calc recalculate | step | 2.00 | 1.64 |

The functions and the html by their own time without the functions that they call (10 of 106):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 37.00 | 2.28 |
| hasAll | function | 14272.00 | 0.86 |
| calculated | function | 148.00 | 0.48 |
| allKinds | function | 24.00 | 0.40 |
| sorted | function | 235.00 | 0.38 |
| decimalsOf | function | 10.00 | 0.26 |
| redrawSimplePage | function | 2.00 | 0.25 |
| cellEntry | function | 264.00 | 0.23 |
| property | function | 672.00 | 0.22 |
| signed | function | 548.00 | 0.19 |

## Most time consuming parts of the sample by an edit of Capacity

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
