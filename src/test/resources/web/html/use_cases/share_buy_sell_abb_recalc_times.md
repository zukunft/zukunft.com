# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 688 |
| load until the test script (ms) | 99.96 | 83.12 |
| - calc page build (ms) |  | 49.38 |
| test call of the page load (ms) | 121.99 | 102.34 |
| test call of the edits (ms) | 413.07 | 404.47 |
| test call of the parts of an edit (ms) | 69.79 | 212.50 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 2.02 | 14.06 | 7.0 |
| Fair price-earnings ratio | 1.92 | 12.89 | 6.7 |
| Free cash flow 2026 | 1.73 | 12.67 | 7.3 |
| Earnings per share 2027 (estimate) | 1.79 | 12.47 | 7.0 |
| Cash flow growth over the next ten years | 1.77 | 12.03 | 6.8 |
| Analyst consensus target | 1.75 | 11.82 | 6.8 |
| Fair EV/EBITA multiple | 1.75 | 11.77 | 6.7 |
| Required return (discount rate) | 1.70 | 11.73 | 6.9 |
| Earnings per share 2026 (estimate) | 1.54 | 11.50 | 7.4 |
| Margin of safety (decision threshold) | 1.57 | 11.31 | 7.2 |
| mean | 1.75 | 12.23 | 7.0 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 24.80 |
| calc recalculate | step | 2.00 | 2.94 |
| calc read only fields | step | 2.00 | 1.10 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.66 |
| property | function | 3890.00 | 1.96 |
| allKinds | function | 64.00 | 1.84 |
| sorted | function | 1114.00 | 1.76 |
| hasAll | function | 8774.00 | 1.48 |
| lowerChemicalDigits | function | 2.00 | 1.46 |
| set outerHTML | html | 4.00 | 1.24 |
| hasFlag | function | 742.00 | 1.16 |
| hasType | function | 3710.00 | 0.94 |
| triplesFrom | function | 5396.00 | 0.92 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.23 |

## Measured fields of only one page (0)
