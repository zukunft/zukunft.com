# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 745 |
| load until the test script (ms) | 42.24 | 81.00 |
| - calc page build (ms) |  | 45.16 |
| test call of the page load (ms) | 63.06 | 96.68 |
| test call of the edits (ms) | 437.77 | 428.13 |
| test call of the parts of an edit (ms) | 75.45 | 159.11 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.41 | 13.00 | 9.2 |
| Free cash flow 2026 | 1.50 | 11.10 | 7.4 |
| Earnings per share 2027 (estimate) | 1.43 | 10.98 | 7.7 |
| Fair price-earnings ratio | 1.50 | 10.64 | 7.1 |
| Cash flow growth over the next ten years | 1.44 | 10.56 | 7.4 |
| Analyst consensus target | 1.33 | 10.50 | 7.9 |
| Required return (discount rate) | 1.39 | 10.20 | 7.4 |
| Fair EV/EBITA multiple | 1.34 | 10.15 | 7.6 |
| Earnings per share 2026 (estimate) | 1.28 | 9.49 | 7.4 |
| Margin of safety (decision threshold) | 1.33 | 8.85 | 6.6 |
| mean | 1.39 | 10.55 | 7.6 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.14 |
| calc recalculate | step | 2.00 | 2.00 |
| calc read only fields | step | 2.00 | 0.82 |
| calc warnings | step | 2.00 | 0.10 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.22 |
| allKinds | function | 64.00 | 1.32 |
| sorted | function | 1114.00 | 1.22 |
| set outerHTML | html | 4.00 | 1.10 |
| property | function | 3892.00 | 1.08 |
| lowerChemicalDigits | function | 2.00 | 0.94 |
| hasFlag | function | 742.00 | 0.88 |
| hintNamesUnit | function | 26.00 | 0.82 |
| subItems | function | 1050.00 | 0.72 |
| hasAll | function | 9062.00 | 0.68 |

## Most time consuming parts of the sample by an edit of Free cash flow 2026

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.15 |

## Measured fields of only one page (0)
