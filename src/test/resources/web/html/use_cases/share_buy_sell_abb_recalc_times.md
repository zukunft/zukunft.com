# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 26.20 | 58.64 |
| - calc page build (ms) |  | 29.80 |
| test call of the page load (ms) | 48.65 | 74.19 |
| test call of the edits (ms) | 413.19 | 419.40 |
| test call of the parts of an edit (ms) | 81.04 | 134.92 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 0.99 | 8.87 | 9.0 |
| Earnings per share 2027 (estimate) | 0.96 | 8.15 | 8.5 |
| Free cash flow 2026 | 1.01 | 7.71 | 7.7 |
| Fair EV/EBITA multiple | 0.83 | 7.69 | 9.3 |
| Fair price-earnings ratio | 0.98 | 7.64 | 7.8 |
| Cash flow growth over the next ten years | 1.01 | 7.57 | 7.5 |
| Margin of safety (decision threshold) | 0.81 | 7.54 | 9.3 |
| Required return (discount rate) | 1.21 | 7.43 | 6.2 |
| Earnings per share 2026 (estimate) | 0.81 | 7.19 | 8.9 |
| Analyst consensus target | 1.09 | 7.01 | 6.4 |
| mean | 0.97 | 7.68 | 7.9 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.48 |
| calc recalculate | step | 2.00 | 1.65 |
| calc read only fields | step | 2.00 | 0.72 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.36 |
| property | function | 3890.00 | 0.87 |
| sorted | function | 1114.00 | 0.83 |
| set outerHTML | html | 4.00 | 0.83 |
| allKinds | function | 64.00 | 0.77 |
| lowerChemicalDigits | function | 2.00 | 0.70 |
| hasFlag | function | 742.00 | 0.52 |
| hasAll | function | 8774.00 | 0.49 |
| subItems | function | 1050.00 | 0.46 |
| hasType | function | 3710.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.13 |

## Measured fields of only one page (0)
