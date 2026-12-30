# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 20 | 636 | 636 | 1.0 |
| load until the test script (ms) | 39.06 | 71.92 | 61.82 | 1.5 |
| - calc page build (ms) | | 34.62 | 34.06 | 1.0 |
| test call of the page load (ms) | 65.92 | 88.40 | 75.71 | 1.5 |
| test call of the edits (ms) | 143.84 | 239.91 | 203.40 | 1.2 |
| test call of the parts of an edit (ms) | 72.90 | 212.04 | 138.47 | 1.5 |
| fields measured | 3 | 3 | 3 | 1.0 |
| fields not measured | 0 | 0 | 0 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost | 0.53 | 7.92 | 14.9 | 5.73 | 1.4 |
| Interest rate | 0.42 | 5.56 | 13.2 | 4.34 | 1.5 |
| Capacity | 0.45 | 4.72 | 10.6 | 4.17 | 1.2 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 0.47 | 6.06 | 13.0 | 4.75 | 1.3 |

## Most time consuming parts of the generated page by an edit of Construction cost

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 7.88 |
| calc recalculate | step | 2.00 | 4.44 |

The functions and the html by their own time without the functions that they call (10 of 107):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 74.00 | 8.58 |
| hasAll | function | 27296.00 | 4.28 |
| calculated | function | 148.00 | 1.04 |
| allKinds | function | 24.00 | 1.00 |
| sorted | function | 236.00 | 0.94 |
| cellEntry | function | 338.00 | 0.74 |
| redrawSimplePage | function | 2.00 | 0.66 |
| decimalsOf | function | 10.00 | 0.66 |
| signed | function | 548.00 | 0.44 |
| sum | function | 336.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Construction cost

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
