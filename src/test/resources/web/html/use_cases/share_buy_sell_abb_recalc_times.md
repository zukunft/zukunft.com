# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 686 |
| load until the test script (ms) | 148.42 | 291.60 |
| - calc page build (ms) |  | 149.48 |
| test call of the page load (ms) | 297.42 | 441.20 |
| test call of the edits (ms) | 687.52 | 1688.44 |
| test call of the parts of an edit (ms) | 244.09 | 527.56 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2027 (estimate) | 6.02 | 91.34 | 15.2 |
| Share price | 6.77 | 90.32 | 13.3 |
| Fair price-earnings ratio | 3.70 | 81.78 | 22.1 |
| Earnings per share 2026 (estimate) | 8.03 | 44.02 | 5.5 |
| Fair EV/EBITA multiple | 2.39 | 41.12 | 17.2 |
| Required return (discount rate) | 5.84 | 39.66 | 6.8 |
| Free cash flow 2026 | 2.36 | 38.94 | 16.5 |
| Cash flow growth over the next ten years | 5.49 | 37.74 | 6.9 |
| Margin of safety (decision threshold) | 9.71 | 37.24 | 3.8 |
| Analyst consensus target | 4.23 | 34.58 | 8.2 |
| mean | 5.45 | 53.67 | 9.8 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2027 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.42 |
| calc recalculate | step | 2.00 | 2.90 |
| calc read only fields | step | 2.00 | 1.40 |
| calc warnings | step | 2.00 | 0.22 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| rowCellUnits | function | 64.00 | 4.94 |
| redrawResults | function | 2.00 | 4.40 |
| decimalsOf | function | 98.00 | 3.18 |
| allKinds | function | 64.00 | 2.68 |
| sorted | function | 1114.00 | 2.58 |
| lowerChemicalDigits | function | 2.00 | 1.90 |
| property | function | 3884.00 | 1.82 |
| set outerHTML | html | 4.00 | 1.64 |
| subItems | function | 1050.00 | 1.32 |
| hasAll | function | 8774.00 | 1.28 |

## Most time consuming parts of the sample by an edit of Margin of safety (decision threshold)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 3.08 |

## Measured fields of only one page (0)
