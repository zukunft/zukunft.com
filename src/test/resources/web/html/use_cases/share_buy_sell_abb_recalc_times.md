# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 29.42 | 51.70 |
| - calc page build (ms) |  | 26.76 |
| test call of the page load (ms) | 57.11 | 67.63 |
| test call of the edits (ms) | 408.31 | 431.55 |
| test call of the parts of an edit (ms) | 72.09 | 149.38 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2026 (estimate) | 0.89 | 11.29 | 12.6 |
| Share price | 1.02 | 8.59 | 8.4 |
| Margin of safety (decision threshold) | 0.89 | 8.37 | 9.4 |
| Free cash flow 2026 | 1.03 | 8.17 | 8.0 |
| Required return (discount rate) | 1.00 | 8.13 | 8.2 |
| Earnings per share 2027 (estimate) | 1.04 | 8.10 | 7.8 |
| Fair EV/EBITA multiple | 1.03 | 7.93 | 7.7 |
| Fair price-earnings ratio | 1.03 | 7.57 | 7.4 |
| Cash flow growth over the next ten years | 0.94 | 7.50 | 8.0 |
| Analyst consensus target | 1.02 | 6.91 | 6.8 |
| mean | 0.99 | 8.26 | 8.4 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2026 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 12.88 |
| calc recalculate | step | 2.00 | 1.45 |
| calc read only fields | step | 2.00 | 0.74 |
| calc warnings | step | 2.00 | 0.07 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.56 |
| property | function | 3890.00 | 1.01 |
| allKinds | function | 64.00 | 0.92 |
| set outerHTML | html | 4.00 | 0.79 |
| sorted | function | 1114.00 | 0.76 |
| lowerChemicalDigits | function | 2.00 | 0.74 |
| hasAll | function | 8774.00 | 0.66 |
| hasFlag | function | 742.00 | 0.64 |
| triplesFrom | function | 5396.00 | 0.54 |
| calculated | function | 120.00 | 0.51 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.17 |

## Measured fields of only one page (0)
