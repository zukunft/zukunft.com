# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 186.08 | 213.56 |
| - calc page build (ms) |  | 103.78 |
| test call of the page load (ms) | 276.50 | 297.27 |
| test call of the edits (ms) | 619.50 | 1129.12 |
| test call of the parts of an edit (ms) | 237.43 | 564.25 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2027 (estimate) | 5.09 | 92.18 | 18.1 |
| Share price | 8.76 | 65.46 | 7.5 |
| Margin of safety (decision threshold) | 10.28 | 37.54 | 3.7 |
| Earnings per share 2026 (estimate) | 3.63 | 32.02 | 8.8 |
| Cash flow growth over the next ten years | 6.69 | 26.14 | 3.9 |
| Analyst consensus target | 10.34 | 24.02 | 2.3 |
| Required return (discount rate) | 8.70 | 22.54 | 2.6 |
| Free cash flow 2026 | 7.65 | 21.64 | 2.8 |
| Fair EV/EBITA multiple | 11.20 | 21.20 | 1.9 |
| Fair price-earnings ratio | 6.50 | 21.16 | 3.3 |
| mean | 7.88 | 36.39 | 4.6 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2027 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 40.58 |
| calc recalculate | step | 2.00 | 3.06 |
| calc read only fields | step | 2.00 | 1.38 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 6.26 |
| property | function | 3892.00 | 5.78 |
| redrawResults | function | 2.00 | 4.72 |
| allKinds | function | 64.00 | 2.80 |
| lowerChemicalDigits | function | 2.00 | 2.52 |
| sorted | function | 1114.00 | 2.14 |
| isPercentEntry | function | 462.00 | 1.98 |
| set outerHTML | html | 4.00 | 1.66 |
| hasFlag | function | 742.00 | 1.56 |
| hasAll | function | 9062.00 | 1.32 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.39 |

## Measured fields of only one page (0)
