# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 29.36 | 56.88 |
| - calc page build (ms) |  | 30.92 |
| test call of the page load (ms) | 51.93 | 75.43 |
| test call of the edits (ms) | 350.67 | 441.14 |
| test call of the parts of an edit (ms) | 83.13 | 128.45 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.05 | 9.51 | 9.0 |
| Earnings per share 2027 (estimate) | 1.07 | 9.33 | 8.7 |
| Fair price-earnings ratio | 1.07 | 8.86 | 8.3 |
| Free cash flow 2026 | 1.08 | 8.51 | 7.9 |
| Cash flow growth over the next ten years | 1.06 | 8.51 | 8.0 |
| Margin of safety (decision threshold) | 1.04 | 7.73 | 7.4 |
| Earnings per share 2026 (estimate) | 0.96 | 7.46 | 7.8 |
| Analyst consensus target | 1.04 | 7.25 | 7.0 |
| Fair EV/EBITA multiple | 1.02 | 7.24 | 7.1 |
| Required return (discount rate) | 1.09 | 7.17 | 6.6 |
| mean | 1.05 | 8.16 | 7.8 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.24 |
| calc recalculate | step | 2.00 | 1.60 |
| calc read only fields | step | 2.00 | 0.64 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.52 |
| property | function | 3892.00 | 1.00 |
| sorted | function | 1114.00 | 1.00 |
| allKinds | function | 64.00 | 0.98 |
| set outerHTML | html | 4.00 | 0.80 |
| lowerChemicalDigits | function | 2.00 | 0.74 |
| hasAll | function | 9062.00 | 0.72 |
| hintNamesUnit | function | 26.00 | 0.62 |
| hasFlag | function | 742.00 | 0.52 |
| unitOf | function | 296.00 | 0.52 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.12 |

## Measured fields of only one page (0)
