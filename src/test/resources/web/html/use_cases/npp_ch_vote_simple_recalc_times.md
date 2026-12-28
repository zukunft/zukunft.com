# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 20 | 636 |
| load until the test script (ms) | 83.66 | 188.96 |
| - calc page build (ms) |  | 78.70 |
| test call of the page load (ms) | 133.51 | 275.77 |
| test call of the edits (ms) | 251.03 | 432.56 |
| test call of the parts of an edit (ms) | 150.33 | 211.29 |
| fields measured | 3 | 3 |
| fields not measured | 0 | 0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Construction cost | 1.26 | 27.06 | 21.4 |
| Interest rate | 0.79 | 8.67 | 11.0 |
| Capacity | 0.59 | 7.95 | 13.4 |
| mean | 0.88 | 14.56 | 16.5 |

## Most time consuming parts of the generated page by an edit of Construction cost

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 8.42 |
| calc recalculate | step | 2.00 | 4.04 |

The functions and the html by their own time without the functions that they call (10 of 106):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 74.00 | 8.58 |
| hasAll | function | 27296.00 | 3.72 |
| onlyOne | function | 338.00 | 2.18 |
| textHtml | function | 2.00 | 1.96 |
| columnFormats | function | 4.00 | 1.28 |
| listsArePlain | function | 64.00 | 1.20 |
| allKinds | function | 24.00 | 1.18 |
| calculated | function | 148.00 | 0.86 |
| sorted | function | 236.00 | 0.66 |
| redrawSimplePage | function | 2.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Construction cost

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
