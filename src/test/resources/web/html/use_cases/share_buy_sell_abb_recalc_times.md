# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 64.12 | 143.06 |
| - calc page build (ms) |  | 83.06 |
| test call of the page load (ms) | 179.62 | 209.16 |
| test call of the edits (ms) | 480.98 | 610.16 |
| test call of the parts of an edit (ms) | 156.26 | 776.29 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2026 (estimate) | 2.68 | 26.50 | 9.9 |
| Earnings per share 2027 (estimate) | 2.53 | 24.74 | 9.8 |
| Fair price-earnings ratio | 3.09 | 23.94 | 7.7 |
| Margin of safety (decision threshold) | 2.35 | 21.94 | 9.3 |
| Share price | 4.03 | 21.50 | 5.3 |
| Required return (discount rate) | 2.28 | 19.12 | 8.4 |
| Cash flow growth over the next ten years | 2.61 | 17.79 | 6.8 |
| Analyst consensus target | 2.23 | 17.43 | 7.8 |
| Free cash flow 2026 | 2.46 | 16.65 | 6.8 |
| Fair EV/EBITA multiple | 2.39 | 15.92 | 6.7 |
| mean | 2.67 | 20.55 | 7.7 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2026 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 99.74 |
| calc read only fields | step | 2.00 | 35.54 |
| calc recalculate | step | 2.00 | 12.82 |
| calc warnings | step | 2.00 | 0.22 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| textHtml | function | 16.00 | 22.54 |
| allKinds | function | 64.00 | 14.46 |
| set outerHTML | html | 4.00 | 13.52 |
| subItems | function | 1050.00 | 13.14 |
| hasFlag | function | 742.00 | 13.14 |
| unitOf | function | 296.00 | 12.60 |
| property | function | 3884.00 | 10.12 |
| evaluate | function | 64.00 | 9.52 |
| isPercentEntry | function | 462.00 | 8.58 |
| resultCell | function | 96.00 | 5.86 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.27 |

## Measured fields of only one page (0)
