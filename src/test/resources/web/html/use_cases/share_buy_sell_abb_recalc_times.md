# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 22.00 | 55.02 |
| - calc page build (ms) |  | 28.52 |
| test call of the page load (ms) | 36.21 | 70.14 |
| test call of the edits (ms) | 392.22 | 440.89 |
| test call of the parts of an edit (ms) | 60.69 | 149.15 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.04 | 11.15 | 10.7 |
| Earnings per share 2027 (estimate) | 1.01 | 9.06 | 8.9 |
| Free cash flow 2026 | 1.02 | 8.91 | 8.7 |
| Fair price-earnings ratio | 1.04 | 8.77 | 8.4 |
| Fair EV/EBITA multiple | 0.95 | 8.75 | 9.2 |
| Cash flow growth over the next ten years | 1.07 | 8.15 | 7.6 |
| Analyst consensus target | 1.03 | 7.73 | 7.5 |
| Required return (discount rate) | 0.89 | 7.67 | 8.6 |
| Earnings per share 2026 (estimate) | 0.86 | 7.59 | 8.8 |
| Margin of safety (decision threshold) | 0.95 | 7.41 | 7.8 |
| mean | 0.99 | 8.52 | 8.6 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 12.40 |
| calc recalculate | step | 2.00 | 1.55 |
| calc read only fields | step | 2.00 | 0.70 |
| calc warnings | step | 2.00 | 0.07 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.29 |
| property | function | 3890.00 | 1.04 |
| allKinds | function | 64.00 | 0.86 |
| sorted | function | 1114.00 | 0.84 |
| set outerHTML | html | 4.00 | 0.76 |
| hasAll | function | 8774.00 | 0.74 |
| lowerChemicalDigits | function | 2.00 | 0.72 |
| hasFlag | function | 742.00 | 0.55 |
| triplesFrom | function | 5396.00 | 0.51 |
| subItems | function | 1050.00 | 0.51 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.13 |

## Measured fields of only one page (0)
