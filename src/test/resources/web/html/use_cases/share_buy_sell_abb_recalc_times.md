# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 41.00 | 54.84 |
| - calc page build (ms) |  | 26.82 |
| test call of the page load (ms) | 84.38 | 68.76 |
| test call of the edits (ms) | 361.73 | 449.50 |
| test call of the parts of an edit (ms) | 56.16 | 163.78 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 0.99 | 10.13 | 10.2 |
| Earnings per share 2027 (estimate) | 0.94 | 9.22 | 9.8 |
| Fair price-earnings ratio | 0.97 | 8.76 | 9.0 |
| Fair EV/EBITA multiple | 0.96 | 8.66 | 9.1 |
| Free cash flow 2026 | 1.00 | 8.46 | 8.5 |
| Cash flow growth over the next ten years | 0.94 | 8.07 | 8.6 |
| Required return (discount rate) | 1.00 | 8.01 | 8.1 |
| Analyst consensus target | 0.94 | 7.99 | 8.5 |
| Earnings per share 2026 (estimate) | 0.87 | 7.93 | 9.1 |
| Margin of safety (decision threshold) | 0.89 | 7.67 | 8.6 |
| mean | 0.95 | 8.49 | 8.9 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 15.78 |
| calc recalculate | step | 2.00 | 2.06 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.64 |
| sorted | function | 1114.00 | 1.50 |
| allKinds | function | 64.00 | 1.14 |
| property | function | 3890.00 | 1.04 |
| set outerHTML | html | 4.00 | 0.90 |
| subItems | function | 1050.00 | 0.88 |
| hintNamesUnit | function | 26.00 | 0.74 |
| hasAll | function | 8774.00 | 0.72 |
| lowerChemicalDigits | function | 2.00 | 0.62 |
| hasFlag | function | 742.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Free cash flow 2026

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.16 |

## Measured fields of only one page (0)
