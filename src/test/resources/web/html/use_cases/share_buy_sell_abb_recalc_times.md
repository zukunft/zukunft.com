# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 30.78 | 57.96 |
| - calc page build (ms) |  | 27.96 |
| test call of the page load (ms) | 45.98 | 71.97 |
| test call of the edits (ms) | 357.45 | 436.67 |
| test call of the parts of an edit (ms) | 69.37 | 137.41 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.15 | 8.45 | 7.3 |
| Free cash flow 2026 | 0.95 | 8.28 | 8.7 |
| Fair price-earnings ratio | 0.95 | 8.19 | 8.6 |
| Earnings per share 2027 (estimate) | 1.04 | 8.09 | 7.8 |
| Cash flow growth over the next ten years | 0.89 | 7.97 | 9.0 |
| Fair EV/EBITA multiple | 0.90 | 7.45 | 8.3 |
| Margin of safety (decision threshold) | 0.89 | 7.41 | 8.3 |
| Analyst consensus target | 0.92 | 7.37 | 8.0 |
| Required return (discount rate) | 0.92 | 6.96 | 7.6 |
| Earnings per share 2026 (estimate) | 0.85 | 6.77 | 7.9 |
| mean | 0.95 | 7.70 | 8.1 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 13.74 |
| calc recalculate | step | 2.00 | 1.82 |
| calc read only fields | step | 2.00 | 0.66 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.86 |
| sorted | function | 1114.00 | 0.96 |
| allKinds | function | 64.00 | 0.90 |
| set outerHTML | html | 4.00 | 0.84 |
| property | function | 3890.00 | 0.82 |
| lowerChemicalDigits | function | 2.00 | 0.68 |
| subItems | function | 1050.00 | 0.62 |
| hasFlag | function | 742.00 | 0.62 |
| hintNamesUnit | function | 26.00 | 0.58 |
| calculated | function | 120.00 | 0.50 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.10 |

## Measured fields of only one page (0)
