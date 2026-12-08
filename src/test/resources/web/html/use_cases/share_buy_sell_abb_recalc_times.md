# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 32.80 | 66.86 |
| - calc page build (ms) |  | 35.38 |
| test call of the page load (ms) | 60.90 | 82.10 |
| test call of the edits (ms) | 413.82 | 468.58 |
| test call of the parts of an edit (ms) | 63.74 | 156.40 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.33 | 10.55 | 7.9 |
| Earnings per share 2027 (estimate) | 1.25 | 9.82 | 7.9 |
| Free cash flow 2026 | 1.20 | 9.29 | 7.8 |
| Required return (discount rate) | 1.22 | 9.23 | 7.5 |
| Fair price-earnings ratio | 1.22 | 9.19 | 7.6 |
| Margin of safety (decision threshold) | 1.14 | 9.05 | 8.0 |
| Cash flow growth over the next ten years | 1.22 | 9.04 | 7.4 |
| Fair EV/EBITA multiple | 1.18 | 8.99 | 7.6 |
| Analyst consensus target | 1.22 | 8.81 | 7.2 |
| Earnings per share 2026 (estimate) | 1.13 | 8.61 | 7.6 |
| mean | 1.21 | 9.26 | 7.6 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 15.46 |
| calc recalculate | step | 2.00 | 2.00 |
| calc read only fields | step | 2.00 | 0.76 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.82 |
| allKinds | function | 64.00 | 1.16 |
| sorted | function | 1114.00 | 1.12 |
| set outerHTML | html | 4.00 | 1.06 |
| lowerChemicalDigits | function | 2.00 | 0.86 |
| hasAll | function | 8774.00 | 0.86 |
| property | function | 3890.00 | 0.84 |
| hintNamesUnit | function | 26.00 | 0.70 |
| resultTable | function | 2.00 | 0.62 |
| hasFlag | function | 742.00 | 0.60 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
