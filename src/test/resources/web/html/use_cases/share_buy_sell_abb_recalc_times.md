# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 42.96 | 90.38 |
| - calc page build (ms) |  | 49.16 |
| test call of the page load (ms) | 64.06 | 117.17 |
| test call of the edits (ms) | 373.05 | 417.61 |
| test call of the parts of an edit (ms) | 69.49 | 214.08 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.73 | 14.44 | 8.3 |
| Earnings per share 2027 (estimate) | 1.69 | 13.76 | 8.1 |
| Free cash flow 2026 | 1.63 | 13.63 | 8.4 |
| Fair price-earnings ratio | 1.62 | 13.29 | 8.2 |
| Cash flow growth over the next ten years | 1.68 | 12.87 | 7.7 |
| Margin of safety (decision threshold) | 1.49 | 12.85 | 8.6 |
| Analyst consensus target | 1.53 | 12.72 | 8.3 |
| Earnings per share 2026 (estimate) | 1.45 | 12.68 | 8.7 |
| Required return (discount rate) | 1.60 | 12.55 | 7.9 |
| Fair EV/EBITA multiple | 1.58 | 12.54 | 7.9 |
| mean | 1.60 | 13.13 | 8.2 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 27.72 |
| calc recalculate | step | 2.00 | 2.80 |
| calc read only fields | step | 2.00 | 1.08 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.82 |
| hasAll | function | 9062.00 | 2.12 |
| property | function | 3892.00 | 2.12 |
| allKinds | function | 64.00 | 2.08 |
| sorted | function | 1114.00 | 1.70 |
| lowerChemicalDigits | function | 2.00 | 1.52 |
| triplesFrom | function | 5392.00 | 1.24 |
| hasFlag | function | 742.00 | 1.22 |
| subItems | function | 1050.00 | 1.16 |
| set outerHTML | html | 4.00 | 1.16 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.21 |

## Measured fields of only one page (0)
