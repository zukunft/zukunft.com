# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 105.60 | 89.02 |
| - calc page build (ms) |  | 51.70 |
| test call of the page load (ms) | 141.51 | 105.20 |
| test call of the edits (ms) | 380.96 | 476.91 |
| test call of the parts of an edit (ms) | 78.75 | 180.16 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Analyst consensus target | 1.35 | 13.99 | 10.4 |
| Earnings per share 2026 (estimate) | 1.42 | 13.97 | 9.8 |
| Margin of safety (decision threshold) | 1.37 | 13.86 | 10.1 |
| Share price | 1.61 | 12.75 | 7.9 |
| Fair EV/EBITA multiple | 1.44 | 12.51 | 8.7 |
| Fair price-earnings ratio | 1.42 | 12.02 | 8.5 |
| Free cash flow 2026 | 1.47 | 12.00 | 8.2 |
| Earnings per share 2027 (estimate) | 1.55 | 11.92 | 7.7 |
| Cash flow growth over the next ten years | 1.40 | 11.78 | 8.4 |
| Required return (discount rate) | 2.71 | 11.57 | 4.3 |
| mean | 1.57 | 12.64 | 8.0 |

## Most time consuming parts of the generated page by an edit of Analyst consensus target

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.16 |
| calc recalculate | step | 2.00 | 2.34 |
| calc read only fields | step | 2.00 | 0.94 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.22 |
| allKinds | function | 64.00 | 2.00 |
| sorted | function | 1114.00 | 1.78 |
| property | function | 3892.00 | 1.74 |
| hasAll | function | 9062.00 | 1.64 |
| lowerChemicalDigits | function | 2.00 | 1.32 |
| triplesFrom | function | 5392.00 | 1.08 |
| set outerHTML | html | 4.00 | 1.02 |
| hasFlag | function | 742.00 | 0.92 |
| isPercent | function | 1526.00 | 0.82 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
