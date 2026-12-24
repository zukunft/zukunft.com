# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 722 |
| load until the test script (ms) | 83.40 | 72.94 |
| - calc page build (ms) |  | 38.72 |
| test call of the page load (ms) | 124.81 | 92.58 |
| test call of the edits (ms) | 349.21 | 582.08 |
| test call of the parts of an edit (ms) | 63.41 | 314.52 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Cash flow growth over the next ten years | 1.27 | 25.04 | 19.7 |
| Free cash flow 2026 | 1.25 | 22.50 | 18.0 |
| Earnings per share 2026 (estimate) | 1.22 | 22.12 | 18.1 |
| Margin of safety (decision threshold) | 1.20 | 21.58 | 18.0 |
| Required return (discount rate) | 1.30 | 20.10 | 15.5 |
| Analyst consensus target | 1.07 | 19.09 | 17.8 |
| Fair price-earnings ratio | 1.23 | 18.01 | 14.7 |
| Fair EV/EBITA multiple | 1.33 | 17.08 | 12.8 |
| Share price | 1.20 | 10.41 | 8.6 |
| Earnings per share 2027 (estimate) | 1.14 | 9.59 | 8.4 |
| mean | 1.22 | 18.55 | 15.2 |

## Most time consuming parts of the generated page by an edit of Cash flow growth over the next ten years

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.72 |
| calc recalculate | step | 2.00 | 4.58 |
| calc read only fields | step | 2.00 | 2.08 |
| calc warnings | step | 2.00 | 0.22 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.76 |
| sorted | function | 1114.00 | 2.98 |
| allKinds | function | 64.00 | 2.50 |
| property | function | 3892.00 | 2.16 |
| set outerHTML | html | 4.00 | 2.14 |
| lowerChemicalDigits | function | 2.00 | 2.10 |
| hasFlag | function | 742.00 | 1.54 |
| hintNamesUnit | function | 26.00 | 1.48 |
| subItems | function | 1050.00 | 1.40 |
| calculated | function | 120.00 | 1.34 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.15 |

## Measured fields of only one page (0)
