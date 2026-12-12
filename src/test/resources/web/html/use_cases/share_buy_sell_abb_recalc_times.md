# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 30.28 | 69.18 |
| - calc page build (ms) |  | 30.40 |
| test call of the page load (ms) | 58.04 | 90.40 |
| test call of the edits (ms) | 365.74 | 442.77 |
| test call of the parts of an edit (ms) | 88.95 | 139.19 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2027 (estimate) | 0.96 | 11.05 | 11.5 |
| Share price | 1.34 | 9.47 | 7.1 |
| Fair price-earnings ratio | 0.97 | 8.65 | 8.9 |
| Free cash flow 2026 | 1.07 | 8.50 | 7.9 |
| Cash flow growth over the next ten years | 1.04 | 8.21 | 7.9 |
| Earnings per share 2026 (estimate) | 0.89 | 8.17 | 9.2 |
| Required return (discount rate) | 1.06 | 8.04 | 7.6 |
| Analyst consensus target | 0.90 | 7.47 | 8.3 |
| Margin of safety (decision threshold) | 0.88 | 7.47 | 8.5 |
| Fair EV/EBITA multiple | 0.87 | 6.91 | 8.0 |
| mean | 1.00 | 8.39 | 8.4 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2027 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.86 |
| calc recalculate | step | 2.00 | 1.78 |
| calc read only fields | step | 2.00 | 0.80 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.52 |
| sorted | function | 1114.00 | 1.12 |
| set outerHTML | html | 4.00 | 1.04 |
| lowerChemicalDigits | function | 2.00 | 0.98 |
| property | function | 3890.00 | 0.98 |
| allKinds | function | 64.00 | 0.96 |
| subItems | function | 1050.00 | 0.66 |
| hasFlag | function | 742.00 | 0.64 |
| hintNamesUnit | function | 26.00 | 0.64 |
| resultTable | function | 2.00 | 0.62 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.13 |

## Measured fields of only one page (0)
