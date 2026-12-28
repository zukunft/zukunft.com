# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 134.40 | 195.62 |
| - calc page build (ms) |  | 91.26 |
| test call of the page load (ms) | 169.56 | 298.15 |
| test call of the edits (ms) | 546.54 | 757.41 |
| test call of the parts of an edit (ms) | 181.17 | 294.39 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.46 | 27.50 | 11.2 |
| Earnings per share 2026 (estimate) | 6.21 | 19.87 | 3.2 |
| Margin of safety (decision threshold) | 3.58 | 18.00 | 5.0 |
| Fair price-earnings ratio | 2.23 | 17.47 | 7.8 |
| Earnings per share 2027 (estimate) | 2.33 | 17.45 | 7.5 |
| Analyst consensus target | 2.23 | 17.17 | 7.7 |
| Fair EV/EBITA multiple | 6.88 | 17.13 | 2.5 |
| Free cash flow 2026 | 2.22 | 16.61 | 7.5 |
| Cash flow growth over the next ten years | 2.19 | 16.57 | 7.6 |
| Required return (discount rate) | 2.45 | 15.99 | 6.5 |
| mean | 3.28 | 18.38 | 5.6 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.32 |
| calc recalculate | step | 2.00 | 2.84 |
| calc read only fields | step | 2.00 | 1.08 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 4.76 |
| allKinds | function | 64.00 | 2.50 |
| property | function | 4116.00 | 2.08 |
| sorted | function | 1178.00 | 2.04 |
| lowerChemicalDigits | function | 2.00 | 1.80 |
| hasAll | function | 14722.00 | 1.80 |
| set outerHTML | html | 4.00 | 1.28 |
| hintNamesUnit | function | 26.00 | 1.06 |
| hasFlag | function | 742.00 | 1.00 |
| subItems | function | 1114.00 | 0.94 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.47 |

## Measured fields of only one page (0)
