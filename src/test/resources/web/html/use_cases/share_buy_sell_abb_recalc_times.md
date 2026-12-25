# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 152.24 | 153.48 |
| - calc page build (ms) |  | 68.64 |
| test call of the page load (ms) | 215.33 | 278.63 |
| test call of the edits (ms) | 508.60 | 584.84 |
| test call of the parts of an edit (ms) | 328.45 | 308.13 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Free cash flow 2026 | 7.81 | 21.18 | 2.7 |
| Required return (discount rate) | 2.38 | 20.84 | 8.7 |
| Share price | 3.31 | 17.88 | 5.4 |
| Fair EV/EBITA multiple | 3.18 | 17.85 | 5.6 |
| Earnings per share 2027 (estimate) | 2.33 | 17.16 | 7.4 |
| Fair price-earnings ratio | 2.29 | 16.71 | 7.3 |
| Margin of safety (decision threshold) | 2.12 | 16.46 | 7.8 |
| Analyst consensus target | 2.04 | 16.38 | 8.0 |
| Cash flow growth over the next ten years | 13.48 | 16.27 | 1.2 |
| Earnings per share 2026 (estimate) | 2.23 | 16.16 | 7.3 |
| mean | 4.12 | 17.69 | 4.3 |

## Most time consuming parts of the generated page by an edit of Free cash flow 2026

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.74 |
| calc recalculate | step | 2.00 | 3.64 |
| calc read only fields | step | 2.00 | 1.24 |
| calc warnings | step | 2.00 | 0.30 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.18 |
| allKinds | function | 64.00 | 2.92 |
| sorted | function | 1114.00 | 2.68 |
| property | function | 3892.00 | 2.04 |
| lowerChemicalDigits | function | 2.00 | 1.76 |
| hasAll | function | 9062.00 | 1.68 |
| hasFlag | function | 742.00 | 1.48 |
| set outerHTML | html | 4.00 | 1.40 |
| hintNamesUnit | function | 26.00 | 1.22 |
| subItems | function | 1050.00 | 1.14 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.28 |

## Measured fields of only one page (0)
