# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 49.64 | 58.80 |
| - calc page build (ms) |  | 33.10 |
| test call of the page load (ms) | 79.59 | 77.45 |
| test call of the edits (ms) | 430.27 | 445.72 |
| test call of the parts of an edit (ms) | 83.84 | 161.95 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2026 (estimate) | 1.07 | 9.16 | 8.5 |
| Margin of safety (decision threshold) | 0.92 | 8.87 | 9.6 |
| Share price | 1.35 | 8.85 | 6.5 |
| Required return (discount rate) | 1.16 | 8.47 | 7.3 |
| Analyst consensus target | 1.08 | 8.33 | 7.7 |
| Fair EV/EBITA multiple | 1.06 | 8.33 | 7.8 |
| Earnings per share 2027 (estimate) | 0.97 | 7.67 | 7.9 |
| Cash flow growth over the next ten years | 0.89 | 7.44 | 8.4 |
| Fair price-earnings ratio | 0.92 | 7.27 | 7.9 |
| Free cash flow 2026 | 0.86 | 7.23 | 8.4 |
| mean | 1.03 | 8.16 | 7.9 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2026 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 12.98 |
| calc recalculate | step | 2.00 | 2.00 |
| calc read only fields | step | 2.00 | 0.88 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.46 |
| set outerHTML | html | 4.00 | 1.18 |
| sorted | function | 1114.00 | 0.94 |
| allKinds | function | 64.00 | 0.94 |
| property | function | 3884.00 | 0.86 |
| lowerChemicalDigits | function | 2.00 | 0.78 |
| triplesFrom | function | 5384.00 | 0.64 |
| hasFlag | function | 742.00 | 0.60 |
| hintNamesUnit | function | 26.00 | 0.58 |
| subItems | function | 1050.00 | 0.52 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.10 |

## Measured fields of only one page (0)
