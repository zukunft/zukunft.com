# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 26.40 | 60.26 |
| - calc page build (ms) |  | 29.00 |
| test call of the page load (ms) | 40.93 | 81.20 |
| test call of the edits (ms) | 344.66 | 499.63 |
| test call of the parts of an edit (ms) | 71.81 | 162.49 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.05 | 8.25 | 7.8 |
| Earnings per share 2027 (estimate) | 0.95 | 8.02 | 8.4 |
| Fair price-earnings ratio | 0.89 | 7.59 | 8.5 |
| Margin of safety (decision threshold) | 0.94 | 7.49 | 8.0 |
| Free cash flow 2026 | 0.98 | 7.41 | 7.5 |
| Earnings per share 2026 (estimate) | 0.92 | 7.39 | 8.1 |
| Analyst consensus target | 0.96 | 7.37 | 7.7 |
| Cash flow growth over the next ten years | 0.97 | 7.00 | 7.2 |
| Required return (discount rate) | 1.01 | 6.76 | 6.7 |
| Fair EV/EBITA multiple | 0.95 | 6.75 | 7.1 |
| mean | 0.96 | 7.40 | 7.7 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.16 |
| calc recalculate | step | 2.00 | 1.29 |
| calc read only fields | step | 2.00 | 0.62 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.37 |
| property | function | 3890.00 | 0.77 |
| sorted | function | 1114.00 | 0.76 |
| allKinds | function | 64.00 | 0.76 |
| set outerHTML | html | 4.00 | 0.64 |
| lowerChemicalDigits | function | 2.00 | 0.61 |
| hasFlag | function | 742.00 | 0.57 |
| subItems | function | 1050.00 | 0.55 |
| hasAll | function | 8774.00 | 0.50 |
| triplesFrom | function | 5396.00 | 0.40 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.13 |

## Measured fields of only one page (0)
