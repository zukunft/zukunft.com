# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 28.08 | 60.34 |
| - calc page build (ms) |  | 28.66 |
| test call of the page load (ms) | 43.42 | 75.17 |
| test call of the edits (ms) | 347.69 | 446.00 |
| test call of the parts of an edit (ms) | 62.46 | 189.84 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Required return (discount rate) | 1.08 | 10.19 | 9.4 |
| Share price | 1.13 | 9.08 | 8.0 |
| Margin of safety (decision threshold) | 0.94 | 8.70 | 9.2 |
| Earnings per share 2027 (estimate) | 1.00 | 8.25 | 8.2 |
| Earnings per share 2026 (estimate) | 0.89 | 8.25 | 9.2 |
| Fair price-earnings ratio | 1.04 | 8.11 | 7.8 |
| Analyst consensus target | 1.01 | 7.91 | 7.8 |
| Free cash flow 2026 | 0.94 | 7.90 | 8.4 |
| Cash flow growth over the next ten years | 1.01 | 7.82 | 7.8 |
| Fair EV/EBITA multiple | 1.03 | 7.65 | 7.4 |
| mean | 1.01 | 8.39 | 8.3 |

## Most time consuming parts of the generated page by an edit of Required return (discount rate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 12.55 |
| calc recalculate | step | 2.00 | 1.33 |
| calc read only fields | step | 2.00 | 0.61 |
| calc warnings | step | 2.00 | 0.05 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.46 |
| sorted | function | 1114.00 | 0.98 |
| allKinds | function | 64.00 | 0.87 |
| property | function | 3884.00 | 0.86 |
| set outerHTML | html | 4.00 | 0.74 |
| hasAll | function | 8934.00 | 0.72 |
| lowerChemicalDigits | function | 2.00 | 0.68 |
| subItems | function | 1050.00 | 0.49 |
| hasFlag | function | 742.00 | 0.43 |
| hasType | function | 3712.00 | 0.42 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.17 |

## Measured fields of only one page (0)
