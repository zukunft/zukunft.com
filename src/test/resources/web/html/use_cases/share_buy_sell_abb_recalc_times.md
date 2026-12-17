# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 38.04 | 63.50 |
| - calc page build (ms) |  | 32.46 |
| test call of the page load (ms) | 83.64 | 78.83 |
| test call of the edits (ms) | 365.22 | 454.19 |
| test call of the parts of an edit (ms) | 76.29 | 140.76 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Fair EV/EBITA multiple | 1.05 | 9.07 | 8.7 |
| Required return (discount rate) | 1.19 | 8.95 | 7.5 |
| Earnings per share 2027 (estimate) | 1.21 | 8.83 | 7.3 |
| Share price | 1.29 | 8.79 | 6.8 |
| Free cash flow 2026 | 1.29 | 8.51 | 6.6 |
| Fair price-earnings ratio | 1.27 | 8.31 | 6.6 |
| Margin of safety (decision threshold) | 1.10 | 8.20 | 7.5 |
| Cash flow growth over the next ten years | 1.09 | 8.03 | 7.3 |
| Earnings per share 2026 (estimate) | 1.06 | 7.99 | 7.5 |
| Analyst consensus target | 1.11 | 7.93 | 7.2 |
| mean | 1.16 | 8.46 | 7.3 |

## Most time consuming parts of the generated page by an edit of Fair EV/EBITA multiple

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.82 |
| calc recalculate | step | 2.00 | 1.62 |
| calc read only fields | step | 2.00 | 0.72 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.50 |
| sorted | function | 1114.00 | 1.14 |
| set outerHTML | html | 4.00 | 0.96 |
| allKinds | function | 64.00 | 0.92 |
| hintNamesUnit | function | 26.00 | 0.86 |
| lowerChemicalDigits | function | 2.00 | 0.84 |
| hasFlag | function | 742.00 | 0.78 |
| subItems | function | 1050.00 | 0.74 |
| triplesFrom | function | 5384.00 | 0.72 |
| property | function | 3884.00 | 0.70 |

## Most time consuming parts of the sample by an edit of Free cash flow 2026

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.15 |

## Measured fields of only one page (0)
