# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 29.44 | 55.52 |
| - calc page build (ms) |  | 26.90 |
| test call of the page load (ms) | 51.74 | 67.78 |
| test call of the edits (ms) | 414.03 | 434.04 |
| test call of the parts of an edit (ms) | 64.66 | 168.45 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Required return (discount rate) | 0.94 | 10.40 | 11.0 |
| Share price | 1.00 | 9.03 | 9.0 |
| Cash flow growth over the next ten years | 0.96 | 8.20 | 8.6 |
| Earnings per share 2027 (estimate) | 1.00 | 8.09 | 8.1 |
| Free cash flow 2026 | 0.99 | 8.02 | 8.1 |
| Fair price-earnings ratio | 1.01 | 7.96 | 7.9 |
| Margin of safety (decision threshold) | 0.91 | 7.63 | 8.4 |
| Analyst consensus target | 0.89 | 7.43 | 8.3 |
| Fair EV/EBITA multiple | 0.91 | 6.91 | 7.6 |
| Earnings per share 2026 (estimate) | 0.85 | 6.91 | 8.1 |
| mean | 0.95 | 8.06 | 8.5 |

## Most time consuming parts of the generated page by an edit of Required return (discount rate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 11.37 |
| calc recalculate | step | 2.00 | 1.35 |
| calc read only fields | step | 2.00 | 0.73 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.33 |
| property | function | 3890.00 | 0.90 |
| allKinds | function | 64.00 | 0.86 |
| set outerHTML | html | 4.00 | 0.76 |
| sorted | function | 1114.00 | 0.70 |
| lowerChemicalDigits | function | 2.00 | 0.66 |
| hasAll | function | 8934.00 | 0.54 |
| hasFlag | function | 742.00 | 0.49 |
| subItems | function | 1050.00 | 0.39 |
| triplesFrom | function | 5396.00 | 0.39 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.13 |

## Measured fields of only one page (0)
