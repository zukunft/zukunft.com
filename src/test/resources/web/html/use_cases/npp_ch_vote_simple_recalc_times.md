# Recalc times of npp_ch_vote_simple_js.html and npp_ch_vote_simple_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 20 | 636 | 636 | 1.0 |
| load until the test script (ms) | 44.58 | 116.20 | 46.20 | 2.5 |
| - calc page build (ms) | | 59.02 | 21.00 | 2.8 |
| test call of the page load (ms) | 64.13 | 157.00 | 63.84 | 2.5 |
| test call of the edits (ms) | 139.33 | 179.14 | 195.20 | 1.4 |
| test call of the parts of an edit (ms) | 99.37 | 187.43 | 106.43 | 1.8 |
| fields measured | 3 | 3 | 3 | 1.0 |
| fields not measured | 0 | 0 | 0 | 1.0 |

## Time of an edit (3 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Construction cost | 0.53 | 5.83 | 11.0 | 3.14 | 2.0 |
| Capacity | 0.61 | 5.10 | 8.3 | 3.20 | 2.3 |
| Interest rate | 0.58 | 4.61 | 8.0 | 2.98 | 2.2 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 0.57 | 5.18 | 9.0 | | ! |

## Most time consuming parts of the generated page by an edit of Construction cost

The steps that the page measures, each with the parts that it calls (2):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 8.06 |
| calc recalculate | step | 2.00 | 3.92 |

The functions and the html by their own time without the functions that they call (10 of 107):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| searchCellCandidates | function | 74.00 | 8.02 |
| hasAll | function | 27296.00 | 3.34 |
| redrawSimplePage | function | 2.00 | 1.08 |
| calculated | function | 148.00 | 1.06 |
| allKinds | function | 24.00 | 1.00 |
| sorted | function | 236.00 | 0.98 |
| cellEntry | function | 338.00 | 0.68 |
| onlyOne | function | 338.00 | 0.58 |
| decimalsOf | function | 10.00 | 0.58 |
| signed | function | 548.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Capacity

The functions and the html by their own time without the functions that they call (0 of 0):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|

## Measured fields of only one page (0)
