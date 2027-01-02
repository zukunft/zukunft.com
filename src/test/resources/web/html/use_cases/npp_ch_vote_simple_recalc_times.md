# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 20 | 636 | 636 | 1.0 |
| load until the test script (ms) | 30.66 | 63.04 | 48.36 | 1.3 |
| - calc page build (ms) | | 32.70 | 21.12 | 1.5 |
| test call of the page load (ms) | 53.27 | 87.15 | 63.72 | 1.4 |
| test call of the edits (ms) | 111.64 | 148.15 | 149.00 | 1.1 |
| test call of the parts of an edit (ms) | 61.29 | 156.54 | 117.32 | 1.3 |
| fields measured | 3 | 3 | 3 | 1.0 |
| fields not measured | 0 | 0 | 0 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost | 0.46 | 4.37 | 9.4 | 5.16 | 2.2 |
| Interest rate | 0.47 | 3.73 | 7.9 | 2.91 | 1.7 |
| Capacity | 0.42 | 3.54 | 8.4 | 2.64 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 0.45 | 3.88 | 8.6 | 3.57 | 1.7 |

## Most time consuming parts of the generated page by an edit of Construction cost

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 6.60 |
| calc recalculate | step | 2.00 | 3.08 |

The functions and the html by their own time without the functions that they call (10 of 107):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 74.00 | 6.90 |
| hasAll | function | 27296.00 | 3.78 |
| allKinds | function | 24.00 | 0.96 |
| property | function | 714.00 | 0.78 |
| calculated | function | 148.00 | 0.72 |
| sorted | function | 236.00 | 0.64 |
| cellEntry | function | 338.00 | 0.54 |
| decimalsOf | function | 10.00 | 0.50 |
| redrawSimplePage | function | 2.00 | 0.42 |
| product | function | 430.00 | 0.30 |

## Most time consuming parts of the sample by an edit of Interest rate

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
