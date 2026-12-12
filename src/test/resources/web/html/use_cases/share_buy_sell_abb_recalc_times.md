# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 22.10 | 69.38 |
| - calc page build (ms) |  | 31.56 |
| test call of the page load (ms) | 40.40 | 82.12 |
| test call of the edits (ms) | 349.88 | 453.00 |
| test call of the parts of an edit (ms) | 80.92 | 128.97 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Analyst consensus target | 0.91 | 10.60 | 11.7 |
| Share price | 0.97 | 9.23 | 9.6 |
| Earnings per share 2027 (estimate) | 1.01 | 8.93 | 8.8 |
| Fair price-earnings ratio | 1.00 | 8.35 | 8.3 |
| Cash flow growth over the next ten years | 0.86 | 8.26 | 9.6 |
| Free cash flow 2026 | 0.92 | 8.26 | 9.0 |
| Required return (discount rate) | 1.19 | 7.67 | 6.5 |
| Fair EV/EBITA multiple | 0.85 | 7.02 | 8.2 |
| Earnings per share 2026 (estimate) | 0.93 | 6.93 | 7.5 |
| Margin of safety (decision threshold) | 0.90 | 6.81 | 7.6 |
| mean | 0.95 | 8.21 | 8.6 |

## Most time consuming parts of the generated page by an edit of Analyst consensus target

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 14.38 |
| calc recalculate | step | 2.00 | 1.78 |
| calc read only fields | step | 2.00 | 0.52 |
| calc warnings | step | 2.00 | 0.04 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.68 |
| sorted | function | 1114.00 | 1.46 |
| allKinds | function | 64.00 | 0.94 |
| property | function | 3890.00 | 0.92 |
| hintNamesUnit | function | 26.00 | 0.70 |
| set outerHTML | html | 4.00 | 0.66 |
| lowerChemicalDigits | function | 2.00 | 0.62 |
| subItems | function | 1050.00 | 0.46 |
| unitOf | function | 296.00 | 0.44 |
| resultTable | function | 2.00 | 0.44 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.14 |

## Measured fields of only one page (0)
