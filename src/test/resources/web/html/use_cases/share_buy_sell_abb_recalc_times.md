# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 31.82 | 86.90 |
| - calc page build (ms) |  | 38.82 |
| test call of the page load (ms) | 52.48 | 121.03 |
| test call of the edits (ms) | 369.50 | 455.19 |
| test call of the parts of an edit (ms) | 142.91 | 165.49 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Analyst consensus target | 1.09 | 11.12 | 10.2 |
| Required return (discount rate) | 1.07 | 10.60 | 9.9 |
| Margin of safety (decision threshold) | 0.95 | 10.28 | 10.8 |
| Cash flow growth over the next ten years | 1.09 | 9.37 | 8.6 |
| Fair EV/EBITA multiple | 0.98 | 9.20 | 9.4 |
| Free cash flow 2026 | 1.02 | 9.11 | 8.9 |
| Fair price-earnings ratio | 1.45 | 8.82 | 6.1 |
| Share price | 0.99 | 8.60 | 8.7 |
| Earnings per share 2027 (estimate) | 1.23 | 8.43 | 6.9 |
| Earnings per share 2026 (estimate) | 1.05 | 7.57 | 7.2 |
| mean | 1.09 | 9.31 | 8.5 |

## Most time consuming parts of the generated page by an edit of Analyst consensus target

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 15.18 |
| calc recalculate | step | 2.00 | 1.74 |
| calc read only fields | step | 2.00 | 0.74 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.58 |
| property | function | 3884.00 | 1.24 |
| allKinds | function | 64.00 | 1.02 |
| sorted | function | 1114.00 | 1.00 |
| set outerHTML | html | 4.00 | 1.00 |
| lowerChemicalDigits | function | 2.00 | 0.80 |
| subItems | function | 1050.00 | 0.74 |
| hintNamesUnit | function | 26.00 | 0.68 |
| hasAll | function | 8774.00 | 0.64 |
| calculated | function | 120.00 | 0.60 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.30 |

## Measured fields of only one page (0)
