# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 36.26 | 160.16 |
| - calc page build (ms) |  | 59.90 |
| test call of the page load (ms) | 72.06 | 260.72 |
| test call of the edits (ms) | 407.44 | 534.08 |
| test call of the parts of an edit (ms) | 128.26 | 233.99 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.38 | 21.60 | 9.1 |
| Earnings per share 2027 (estimate) | 2.23 | 17.43 | 7.8 |
| Margin of safety (decision threshold) | 1.85 | 15.61 | 8.4 |
| Fair EV/EBITA multiple | 1.97 | 15.51 | 7.9 |
| Required return (discount rate) | 2.09 | 15.39 | 7.4 |
| Free cash flow 2026 | 2.03 | 15.29 | 7.5 |
| Cash flow growth over the next ten years | 2.08 | 15.18 | 7.3 |
| Analyst consensus target | 1.93 | 15.11 | 7.8 |
| Fair price-earnings ratio | 2.12 | 14.85 | 7.0 |
| Earnings per share 2026 (estimate) | 1.81 | 14.78 | 8.2 |
| mean | 2.05 | 16.07 | 7.8 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 28.98 |
| calc recalculate | step | 2.00 | 2.90 |
| calc read only fields | step | 2.00 | 1.20 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.90 |
| property | function | 3890.00 | 2.58 |
| allKinds | function | 64.00 | 2.04 |
| sorted | function | 1114.00 | 1.98 |
| hasAll | function | 8774.00 | 1.94 |
| lowerChemicalDigits | function | 2.00 | 1.62 |
| set outerHTML | html | 4.00 | 1.30 |
| subItems | function | 1050.00 | 1.22 |
| hasType | function | 3710.00 | 1.16 |
| triplesFrom | function | 5396.00 | 1.14 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.30 |

## Measured fields of only one page (0)
