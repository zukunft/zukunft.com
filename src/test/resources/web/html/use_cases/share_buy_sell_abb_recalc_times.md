# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 28.46 | 56.06 |
| - calc page build (ms) |  | 28.96 |
| test call of the page load (ms) | 47.04 | 65.78 |
| test call of the edits (ms) | 410.00 | 402.60 |
| test call of the parts of an edit (ms) | 70.33 | 134.74 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 0.87 | 8.00 | 9.2 |
| Earnings per share 2027 (estimate) | 0.92 | 7.68 | 8.3 |
| Required return (discount rate) | 0.85 | 7.63 | 8.9 |
| Earnings per share 2026 (estimate) | 0.79 | 7.42 | 9.4 |
| Fair price-earnings ratio | 0.89 | 7.13 | 8.0 |
| Free cash flow 2026 | 0.94 | 7.07 | 7.6 |
| Fair EV/EBITA multiple | 0.87 | 6.99 | 8.0 |
| Cash flow growth over the next ten years | 0.91 | 6.95 | 7.6 |
| Analyst consensus target | 0.91 | 6.94 | 7.6 |
| Margin of safety (decision threshold) | 0.82 | 6.75 | 8.2 |
| mean | 0.88 | 7.26 | 8.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.41 |
| calc recalculate | step | 2.00 | 1.33 |
| calc read only fields | step | 2.00 | 0.65 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.31 |
| property | function | 3884.00 | 0.86 |
| sorted | function | 1114.00 | 0.80 |
| set outerHTML | html | 4.00 | 0.78 |
| allKinds | function | 64.00 | 0.77 |
| lowerChemicalDigits | function | 2.00 | 0.69 |
| subItems | function | 1050.00 | 0.60 |
| hasFlag | function | 742.00 | 0.52 |
| hasAll | function | 8774.00 | 0.48 |
| triplesFrom | function | 5384.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Free cash flow 2026

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.10 |

## Measured fields of only one page (0)
