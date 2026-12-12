# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 47.24 | 98.72 |
| - calc page build (ms) |  | 53.68 |
| test call of the page load (ms) | 99.11 | 122.89 |
| test call of the edits (ms) | 379.40 | 571.07 |
| test call of the parts of an edit (ms) | 117.61 | 210.49 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.83 | 20.67 | 11.3 |
| Earnings per share 2027 (estimate) | 1.72 | 18.01 | 10.4 |
| Fair price-earnings ratio | 1.58 | 14.62 | 9.3 |
| Free cash flow 2026 | 2.43 | 13.71 | 5.6 |
| Analyst consensus target | 2.02 | 13.65 | 6.7 |
| Earnings per share 2026 (estimate) | 1.53 | 13.33 | 8.7 |
| Fair EV/EBITA multiple | 2.59 | 13.12 | 5.1 |
| Required return (discount rate) | 2.36 | 12.57 | 5.3 |
| Cash flow growth over the next ten years | 1.88 | 12.54 | 6.7 |
| Margin of safety (decision threshold) | 2.04 | 12.31 | 6.0 |
| mean | 2.00 | 14.45 | 7.2 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 21.52 |
| calc recalculate | step | 2.00 | 2.78 |
| calc read only fields | step | 2.00 | 1.46 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.36 |
| sorted | function | 1114.00 | 1.74 |
| property | function | 3890.00 | 1.48 |
| set outerHTML | html | 4.00 | 1.46 |
| allKinds | function | 64.00 | 1.44 |
| lowerChemicalDigits | function | 2.00 | 1.24 |
| hintNamesUnit | function | 26.00 | 1.00 |
| subItems | function | 1050.00 | 0.98 |
| hasFlag | function | 742.00 | 0.96 |
| hasAll | function | 8774.00 | 0.88 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.35 |

## Measured fields of only one page (0)
