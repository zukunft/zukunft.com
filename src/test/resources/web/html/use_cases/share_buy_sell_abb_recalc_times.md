# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 28.38 | 63.76 |
| - calc page build (ms) |  | 33.72 |
| test call of the page load (ms) | 50.90 | 77.80 |
| test call of the edits (ms) | 437.71 | 436.46 |
| test call of the parts of an edit (ms) | 73.86 | 134.15 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.14 | 10.75 | 9.4 |
| Margin of safety (decision threshold) | 1.05 | 10.47 | 9.9 |
| Earnings per share 2027 (estimate) | 1.20 | 10.19 | 8.5 |
| Fair price-earnings ratio | 1.23 | 9.72 | 7.9 |
| Free cash flow 2026 | 1.20 | 9.43 | 7.8 |
| Analyst consensus target | 1.07 | 8.97 | 8.3 |
| Cash flow growth over the next ten years | 1.04 | 8.79 | 8.5 |
| Fair EV/EBITA multiple | 1.04 | 8.35 | 8.0 |
| Required return (discount rate) | 1.10 | 8.35 | 7.6 |
| Earnings per share 2026 (estimate) | 1.05 | 7.80 | 7.4 |
| mean | 1.11 | 9.28 | 8.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.64 |
| calc recalculate | step | 2.00 | 2.08 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.50 |
| set outerHTML | html | 4.00 | 1.14 |
| sorted | function | 1114.00 | 1.14 |
| lowerChemicalDigits | function | 2.00 | 1.10 |
| allKinds | function | 64.00 | 1.02 |
| property | function | 3890.00 | 0.90 |
| hasAll | function | 8774.00 | 0.64 |
| hintNamesUnit | function | 26.00 | 0.62 |
| hasFlag | function | 742.00 | 0.60 |
| calculated | function | 120.00 | 0.58 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.12 |

## Measured fields of only one page (0)
