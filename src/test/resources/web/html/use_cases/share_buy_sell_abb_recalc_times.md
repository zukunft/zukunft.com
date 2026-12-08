# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 27.46 | 54.18 |
| - calc page build (ms) |  | 28.30 |
| test call of the page load (ms) | 41.39 | 69.01 |
| test call of the edits (ms) | 350.74 | 431.40 |
| test call of the parts of an edit (ms) | 66.27 | 170.41 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.03 | 8.80 | 8.6 |
| Margin of safety (decision threshold) | 1.01 | 8.37 | 8.3 |
| Cash flow growth over the next ten years | 0.95 | 8.33 | 8.7 |
| Earnings per share 2027 (estimate) | 1.06 | 8.13 | 7.7 |
| Fair price-earnings ratio | 1.06 | 8.05 | 7.6 |
| Free cash flow 2026 | 1.05 | 7.94 | 7.6 |
| Fair EV/EBITA multiple | 0.97 | 7.80 | 8.1 |
| Analyst consensus target | 0.90 | 7.50 | 8.3 |
| Earnings per share 2026 (estimate) | 0.84 | 7.47 | 8.9 |
| Required return (discount rate) | 0.91 | 7.23 | 7.9 |
| mean | 0.98 | 7.96 | 8.1 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.86 |
| calc recalculate | step | 2.00 | 1.48 |
| calc read only fields | step | 2.00 | 0.62 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.37 |
| sorted | function | 1114.00 | 0.94 |
| property | function | 3890.00 | 0.90 |
| allKinds | function | 64.00 | 0.80 |
| set outerHTML | html | 4.00 | 0.72 |
| hasAll | function | 8774.00 | 0.62 |
| lowerChemicalDigits | function | 2.00 | 0.58 |
| hasFlag | function | 742.00 | 0.56 |
| subItems | function | 1050.00 | 0.56 |
| calculated | function | 120.00 | 0.41 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.14 |

## Measured fields of only one page (0)
