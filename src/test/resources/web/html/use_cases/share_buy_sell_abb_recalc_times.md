# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 58.20 | 118.32 |
| - calc page build (ms) |  | 60.68 |
| test call of the page load (ms) | 89.11 | 140.48 |
| test call of the edits (ms) | 485.23 | 459.17 |
| test call of the parts of an edit (ms) | 95.64 | 183.94 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Margin of safety (decision threshold) | 1.66 | 16.16 | 9.8 |
| Share price | 2.50 | 13.42 | 5.4 |
| Analyst consensus target | 1.27 | 13.33 | 10.5 |
| Cash flow growth over the next ten years | 1.92 | 12.15 | 6.3 |
| Earnings per share 2026 (estimate) | 1.62 | 12.06 | 7.4 |
| Required return (discount rate) | 1.40 | 10.43 | 7.5 |
| Earnings per share 2027 (estimate) | 1.92 | 10.16 | 5.3 |
| Fair price-earnings ratio | 1.43 | 10.06 | 7.0 |
| Free cash flow 2026 | 1.64 | 8.77 | 5.4 |
| Fair EV/EBITA multiple | 1.45 | 8.77 | 6.1 |
| mean | 1.68 | 11.53 | 6.9 |

## Most time consuming parts of the generated page by an edit of Margin of safety (decision threshold)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.16 |
| calc recalculate | step | 2.00 | 2.60 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.36 |
| sorted | function | 1114.00 | 2.08 |
| property | function | 3884.00 | 1.64 |
| allKinds | function | 64.00 | 1.60 |
| set outerHTML | html | 4.00 | 1.00 |
| hasFlag | function | 742.00 | 0.94 |
| resultTable | function | 2.00 | 0.90 |
| hintNamesUnit | function | 26.00 | 0.88 |
| hasAll | function | 8774.00 | 0.86 |
| lowerChemicalDigits | function | 2.00 | 0.84 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.24 |

## Measured fields of only one page (0)
