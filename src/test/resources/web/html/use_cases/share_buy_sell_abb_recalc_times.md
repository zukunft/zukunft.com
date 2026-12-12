# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 74.46 | 162.74 |
| - calc page build (ms) |  | 59.30 |
| test call of the page load (ms) | 119.60 | 238.27 |
| test call of the edits (ms) | 420.82 | 532.60 |
| test call of the parts of an edit (ms) | 170.31 | 206.58 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 3.39 | 21.02 | 6.2 |
| Cash flow growth over the next ten years | 1.75 | 15.19 | 8.7 |
| Fair EV/EBITA multiple | 2.76 | 14.77 | 5.4 |
| Earnings per share 2027 (estimate) | 3.55 | 14.33 | 4.0 |
| Fair price-earnings ratio | 3.04 | 14.18 | 4.7 |
| Free cash flow 2026 | 2.63 | 13.93 | 5.3 |
| Required return (discount rate) | 1.72 | 12.95 | 7.5 |
| Earnings per share 2026 (estimate) | 2.53 | 11.26 | 4.4 |
| Analyst consensus target | 2.12 | 10.69 | 5.0 |
| Margin of safety (decision threshold) | 3.21 | 10.60 | 3.3 |
| mean | 2.67 | 13.89 | 5.2 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 34.70 |
| calc recalculate | step | 2.00 | 2.96 |
| calc read only fields | step | 2.00 | 2.66 |
| calc warnings | step | 2.00 | 0.36 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.28 |
| sorted | function | 1114.00 | 3.12 |
| set outerHTML | html | 4.00 | 2.92 |
| allKinds | function | 64.00 | 2.20 |
| property | function | 3890.00 | 2.14 |
| hintNamesUnit | function | 26.00 | 2.08 |
| lowerChemicalDigits | function | 2.00 | 2.00 |
| resultTable | function | 2.00 | 1.70 |
| hasAll | function | 8774.00 | 1.46 |
| subItems | function | 1050.00 | 1.34 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.58 |

## Measured fields of only one page (0)
