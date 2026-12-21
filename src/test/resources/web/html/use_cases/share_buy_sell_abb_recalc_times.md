# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 686 |
| load until the test script (ms) | 69.72 | 148.76 |
| - calc page build (ms) |  | 70.16 |
| test call of the page load (ms) | 112.94 | 195.28 |
| test call of the edits (ms) | 425.46 | 646.29 |
| test call of the parts of an edit (ms) | 142.82 | 297.48 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.48 | 23.42 | 9.4 |
| Free cash flow 2026 | 2.38 | 20.92 | 8.8 |
| Cash flow growth over the next ten years | 2.37 | 20.24 | 8.5 |
| Earnings per share 2027 (estimate) | 2.40 | 19.49 | 8.1 |
| Fair price-earnings ratio | 2.23 | 19.41 | 8.7 |
| Margin of safety (decision threshold) | 2.28 | 19.32 | 8.5 |
| Analyst consensus target | 2.22 | 17.64 | 7.9 |
| Required return (discount rate) | 2.97 | 17.32 | 5.8 |
| Earnings per share 2026 (estimate) | 2.06 | 16.59 | 8.0 |
| Fair EV/EBITA multiple | 2.30 | 16.27 | 7.1 |
| mean | 2.37 | 19.06 | 8.0 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.34 |
| calc recalculate | step | 2.00 | 3.30 |
| calc read only fields | step | 2.00 | 1.46 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.82 |
| allKinds | function | 64.00 | 2.58 |
| property | function | 3884.00 | 2.48 |
| sorted | function | 1114.00 | 2.36 |
| lowerChemicalDigits | function | 2.00 | 2.02 |
| hasAll | function | 8774.00 | 1.48 |
| set outerHTML | html | 4.00 | 1.46 |
| subItems | function | 1050.00 | 1.42 |
| resultTable | function | 2.00 | 1.14 |
| hasFlag | function | 742.00 | 1.14 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.31 |

## Measured fields of only one page (0)
