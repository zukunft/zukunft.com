# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 29.04 | 59.60 |
| - calc page build (ms) |  | 33.36 |
| test call of the page load (ms) | 42.97 | 75.51 |
| test call of the edits (ms) | 394.55 | 440.99 |
| test call of the parts of an edit (ms) | 65.99 | 138.34 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2026 (estimate) | 0.98 | 10.68 | 11.0 |
| Share price | 0.98 | 10.06 | 10.3 |
| Margin of safety (decision threshold) | 0.94 | 9.41 | 10.0 |
| Earnings per share 2027 (estimate) | 0.91 | 9.13 | 10.0 |
| Free cash flow 2026 | 1.00 | 8.62 | 8.7 |
| Fair price-earnings ratio | 0.92 | 8.52 | 9.2 |
| Cash flow growth over the next ten years | 1.03 | 8.05 | 7.8 |
| Required return (discount rate) | 1.07 | 7.67 | 7.2 |
| Fair EV/EBITA multiple | 0.94 | 7.61 | 8.1 |
| Analyst consensus target | 1.02 | 7.54 | 7.4 |
| mean | 0.98 | 8.73 | 8.9 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2026 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 13.74 |
| calc recalculate | step | 2.00 | 2.04 |
| calc read only fields | step | 2.00 | 0.64 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.50 |
| sorted | function | 1114.00 | 1.40 |
| property | function | 3890.00 | 1.12 |
| set outerHTML | html | 4.00 | 0.96 |
| allKinds | function | 64.00 | 0.78 |
| lowerChemicalDigits | function | 2.00 | 0.64 |
| hasFlag | function | 742.00 | 0.64 |
| hintNamesUnit | function | 26.00 | 0.58 |
| calculated | function | 120.00 | 0.52 |
| resultTable | function | 2.00 | 0.48 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.14 |

## Measured fields of only one page (0)
