# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 102.46 | 146.34 |
| - calc page build (ms) |  | 69.04 |
| test call of the page load (ms) | 158.46 | 199.68 |
| test call of the edits (ms) | 389.25 | 699.84 |
| test call of the parts of an edit (ms) | 195.54 | 228.64 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.02 | 26.78 | 13.3 |
| Earnings per share 2027 (estimate) | 1.95 | 24.66 | 12.6 |
| Fair price-earnings ratio | 1.84 | 20.32 | 11.0 |
| Analyst consensus target | 2.43 | 18.68 | 7.7 |
| Margin of safety (decision threshold) | 2.73 | 18.17 | 6.6 |
| Fair EV/EBITA multiple | 2.74 | 17.46 | 6.4 |
| Earnings per share 2026 (estimate) | 2.34 | 17.21 | 7.4 |
| Cash flow growth over the next ten years | 2.27 | 16.48 | 7.3 |
| Free cash flow 2026 | 1.79 | 16.26 | 9.1 |
| Required return (discount rate) | 2.92 | 16.12 | 5.5 |
| mean | 2.30 | 19.21 | 8.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 24.06 |
| calc recalculate | step | 2.00 | 2.56 |
| calc read only fields | step | 2.00 | 1.18 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.64 |
| allKinds | function | 64.00 | 2.18 |
| sorted | function | 1114.00 | 1.90 |
| property | function | 3892.00 | 1.74 |
| lowerChemicalDigits | function | 2.00 | 1.66 |
| set outerHTML | html | 4.00 | 1.52 |
| hasAll | function | 9062.00 | 1.06 |
| hintNamesUnit | function | 26.00 | 0.98 |
| hasFlag | function | 742.00 | 0.92 |
| resultTable | function | 2.00 | 0.86 |

## Most time consuming parts of the sample by an edit of Required return (discount rate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.27 |

## Measured fields of only one page (0)
