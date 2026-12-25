# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 78.12 | 307.50 |
| - calc page build (ms) |  | 132.56 |
| test call of the page load (ms) | 120.04 | 398.18 |
| test call of the edits (ms) | 547.06 | 1037.87 |
| test call of the parts of an edit (ms) | 235.35 | 378.49 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.65 | 38.28 | 14.5 |
| Required return (discount rate) | 2.36 | 31.46 | 13.3 |
| Free cash flow 2026 | 2.45 | 28.66 | 11.7 |
| Fair price-earnings ratio | 2.63 | 27.76 | 10.6 |
| Earnings per share 2027 (estimate) | 3.05 | 27.33 | 9.0 |
| Analyst consensus target | 2.65 | 24.40 | 9.2 |
| Earnings per share 2026 (estimate) | 2.00 | 24.03 | 12.0 |
| Fair EV/EBITA multiple | 3.01 | 21.38 | 7.1 |
| Cash flow growth over the next ten years | 7.54 | 19.50 | 2.6 |
| Margin of safety (decision threshold) | 2.08 | 16.69 | 8.0 |
| mean | 3.04 | 25.95 | 8.5 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 28.30 |
| calc recalculate | step | 2.00 | 7.56 |
| calc read only fields | step | 2.00 | 0.98 |
| calc warnings | step | 2.00 | 0.34 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.94 |
| sorted | function | 1114.00 | 2.84 |
| operandNames | function | 216.00 | 2.78 |
| scaledUnit | function | 358.00 | 2.74 |
| signed | function | 516.00 | 2.30 |
| allKinds | function | 64.00 | 1.98 |
| set outerHTML | html | 4.00 | 1.72 |
| lowerChemicalDigits | function | 2.00 | 1.52 |
| property | function | 3892.00 | 1.50 |
| hasAll | function | 9062.00 | 1.24 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.30 |

## Measured fields of only one page (0)
