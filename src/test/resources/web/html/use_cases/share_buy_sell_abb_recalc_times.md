# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 28.14 | 78.68 |
| - calc page build (ms) |  | 47.64 |
| test call of the page load (ms) | 45.90 | 101.56 |
| test call of the edits (ms) | 384.89 | 423.95 |
| test call of the parts of an edit (ms) | 147.43 | 186.34 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.79 | 16.67 | 9.3 |
| Earnings per share 2027 (estimate) | 1.61 | 14.59 | 9.1 |
| Cash flow growth over the next ten years | 1.46 | 14.52 | 10.0 |
| Free cash flow 2026 | 1.47 | 14.36 | 9.8 |
| Fair price-earnings ratio | 1.48 | 14.17 | 9.6 |
| Fair EV/EBITA multiple | 1.58 | 13.72 | 8.7 |
| Required return (discount rate) | 1.50 | 13.57 | 9.0 |
| Earnings per share 2026 (estimate) | 1.42 | 12.90 | 9.1 |
| Margin of safety (decision threshold) | 1.43 | 12.23 | 8.6 |
| Analyst consensus target | 1.58 | 11.62 | 7.4 |
| mean | 1.53 | 13.83 | 9.0 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.54 |
| calc recalculate | step | 2.00 | 2.40 |
| calc read only fields | step | 2.00 | 1.06 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.14 |
| property | function | 3884.00 | 1.86 |
| allKinds | function | 64.00 | 1.70 |
| sorted | function | 1114.00 | 1.60 |
| hasAll | function | 8774.00 | 1.36 |
| lowerChemicalDigits | function | 2.00 | 1.30 |
| set outerHTML | html | 4.00 | 1.14 |
| triplesFrom | function | 5384.00 | 1.00 |
| subItems | function | 1050.00 | 0.82 |
| hasFlag | function | 742.00 | 0.78 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.22 |

## Measured fields of only one page (0)
