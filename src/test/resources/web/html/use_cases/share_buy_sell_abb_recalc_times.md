# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 55.60 | 94.30 |
| - calc page build (ms) |  | 51.10 |
| test call of the page load (ms) | 110.23 | 127.98 |
| test call of the edits (ms) | 382.74 | 450.09 |
| test call of the parts of an edit (ms) | 84.16 | 295.86 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Free cash flow 2026 | 1.50 | 15.52 | 10.4 |
| Fair price-earnings ratio | 1.54 | 15.30 | 9.9 |
| Required return (discount rate) | 1.51 | 14.52 | 9.6 |
| Cash flow growth over the next ten years | 1.46 | 14.20 | 9.7 |
| Earnings per share 2027 (estimate) | 1.48 | 14.03 | 9.5 |
| Margin of safety (decision threshold) | 2.03 | 13.56 | 6.7 |
| Fair EV/EBITA multiple | 1.47 | 13.33 | 9.0 |
| Earnings per share 2026 (estimate) | 1.58 | 13.30 | 8.4 |
| Share price | 1.57 | 13.17 | 8.4 |
| Analyst consensus target | 1.56 | 12.62 | 8.1 |
| mean | 1.57 | 13.96 | 8.9 |

## Most time consuming parts of the generated page by an edit of Free cash flow 2026

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.20 |
| calc recalculate | step | 2.00 | 2.48 |
| calc read only fields | step | 2.00 | 1.28 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.72 |
| sorted | function | 1114.00 | 1.88 |
| allKinds | function | 64.00 | 1.72 |
| set outerHTML | html | 4.00 | 1.52 |
| lowerChemicalDigits | function | 2.00 | 1.40 |
| property | function | 3892.00 | 1.40 |
| hintNamesUnit | function | 26.00 | 1.06 |
| hasAll | function | 9062.00 | 1.00 |
| hasFlag | function | 742.00 | 0.74 |
| subItems | function | 1050.00 | 0.74 |

## Most time consuming parts of the sample by an edit of Margin of safety (decision threshold)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
