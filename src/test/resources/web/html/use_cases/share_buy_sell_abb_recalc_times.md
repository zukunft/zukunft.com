# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 110.90 | 204.98 |
| - calc page build (ms) |  | 60.28 |
| test call of the page load (ms) | 150.00 | 238.87 |
| test call of the edits (ms) | 445.75 | 777.49 |
| test call of the parts of an edit (ms) | 154.87 | 311.22 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Fair price-earnings ratio | 2.04 | 54.94 | 27.0 |
| Cash flow growth over the next ten years | 3.06 | 45.40 | 14.8 |
| Required return (discount rate) | 2.08 | 38.60 | 18.6 |
| Fair EV/EBITA multiple | 2.22 | 34.28 | 15.5 |
| Share price | 2.29 | 22.18 | 9.7 |
| Earnings per share 2027 (estimate) | 2.42 | 22.04 | 9.1 |
| Free cash flow 2026 | 2.25 | 20.10 | 8.9 |
| Earnings per share 2026 (estimate) | 1.70 | 19.61 | 11.6 |
| Margin of safety (decision threshold) | 2.03 | 19.18 | 9.5 |
| Analyst consensus target | 2.10 | 17.66 | 8.4 |
| mean | 2.22 | 29.40 | 13.3 |

## Most time consuming parts of the generated page by an edit of Fair price-earnings ratio

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 38.52 |
| calc recalculate | step | 2.00 | 3.16 |
| calc read only fields | step | 2.00 | 1.38 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 7.74 |
| hasAll | function | 14722.00 | 4.22 |
| property | function | 4116.00 | 3.26 |
| allKinds | function | 64.00 | 2.50 |
| sorted | function | 1178.00 | 2.10 |
| lowerChemicalDigits | function | 2.00 | 1.78 |
| set outerHTML | html | 4.00 | 1.46 |
| subItems | function | 1114.00 | 1.32 |
| hasFlag | function | 742.00 | 1.32 |
| resultTable | function | 2.00 | 1.20 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.31 |

## Measured fields of only one page (0)
