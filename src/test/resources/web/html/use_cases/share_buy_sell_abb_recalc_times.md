# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 123.70 | 102.00 |
| - calc page build (ms) |  | 54.48 |
| test call of the page load (ms) | 163.29 | 129.93 |
| test call of the edits (ms) | 483.62 | 517.65 |
| test call of the parts of an edit (ms) | 103.41 | 240.81 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 3.21 | 23.66 | 7.4 |
| Fair EV/EBITA multiple | 2.97 | 23.32 | 7.9 |
| Earnings per share 2026 (estimate) | 2.44 | 20.40 | 8.4 |
| Margin of safety (decision threshold) | 2.77 | 20.14 | 7.3 |
| Free cash flow 2026 | 2.92 | 18.26 | 6.3 |
| Analyst consensus target | 2.77 | 15.71 | 5.7 |
| Required return (discount rate) | 2.86 | 15.28 | 5.3 |
| Fair price-earnings ratio | 2.25 | 15.11 | 6.7 |
| Cash flow growth over the next ten years | 2.79 | 14.94 | 5.4 |
| Earnings per share 2027 (estimate) | 2.96 | 14.83 | 5.0 |
| mean | 2.80 | 18.17 | 6.5 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 31.30 |
| calc recalculate | step | 2.00 | 3.76 |
| calc read only fields | step | 2.00 | 1.40 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.06 |
| sorted | function | 1114.00 | 2.96 |
| property | function | 3884.00 | 2.26 |
| allKinds | function | 64.00 | 2.08 |
| lowerChemicalDigits | function | 2.00 | 1.68 |
| set outerHTML | html | 4.00 | 1.68 |
| hintNamesUnit | function | 26.00 | 1.38 |
| hasAll | function | 8774.00 | 1.32 |
| calculated | function | 120.00 | 1.24 |
| unitSetting | function | 96.00 | 1.18 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.36 |

## Measured fields of only one page (0)
