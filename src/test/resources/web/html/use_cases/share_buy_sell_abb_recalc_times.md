# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 34.88 | 90.44 |
| - calc page build (ms) |  | 48.00 |
| test call of the page load (ms) | 56.62 | 112.66 |
| test call of the edits (ms) | 367.62 | 483.81 |
| test call of the parts of an edit (ms) | 73.02 | 166.46 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.65 | 15.34 | 9.3 |
| Earnings per share 2027 (estimate) | 1.68 | 14.16 | 8.4 |
| Fair price-earnings ratio | 1.60 | 14.12 | 8.9 |
| Free cash flow 2026 | 1.61 | 13.94 | 8.7 |
| Cash flow growth over the next ten years | 1.45 | 13.56 | 9.3 |
| Analyst consensus target | 1.37 | 13.45 | 9.8 |
| Fair EV/EBITA multiple | 1.38 | 13.18 | 9.5 |
| Required return (discount rate) | 1.46 | 13.17 | 9.0 |
| Earnings per share 2026 (estimate) | 1.28 | 11.70 | 9.2 |
| Margin of safety (decision threshold) | 1.36 | 10.95 | 8.1 |
| mean | 1.48 | 13.36 | 9.0 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.86 |
| calc recalculate | step | 2.00 | 1.84 |
| calc read only fields | step | 2.00 | 0.78 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.96 |
| allKinds | function | 64.00 | 1.64 |
| sorted | function | 1114.00 | 1.38 |
| lowerChemicalDigits | function | 2.00 | 1.24 |
| property | function | 3892.00 | 1.18 |
| hasAll | function | 9062.00 | 1.10 |
| set outerHTML | html | 4.00 | 0.92 |
| hasFlag | function | 742.00 | 0.90 |
| subItems | function | 1050.00 | 0.80 |
| hintNamesUnit | function | 26.00 | 0.66 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
