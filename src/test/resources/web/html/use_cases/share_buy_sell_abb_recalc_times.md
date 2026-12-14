# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 21.60 | 51.78 |
| - calc page build (ms) |  | 27.30 |
| test call of the page load (ms) | 40.53 | 66.14 |
| test call of the edits (ms) | 420.82 | 375.98 |
| test call of the parts of an edit (ms) | 64.70 | 124.80 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Analyst consensus target | 0.82 | 7.63 | 9.3 |
| Fair EV/EBITA multiple | 0.93 | 7.43 | 8.0 |
| Share price | 0.87 | 7.11 | 8.2 |
| Margin of safety (decision threshold) | 0.92 | 6.78 | 7.4 |
| Earnings per share 2027 (estimate) | 0.82 | 6.52 | 8.0 |
| Required return (discount rate) | 1.03 | 6.51 | 6.3 |
| Cash flow growth over the next ten years | 1.34 | 6.45 | 4.8 |
| Earnings per share 2026 (estimate) | 0.77 | 6.33 | 8.2 |
| Fair price-earnings ratio | 0.83 | 6.31 | 7.6 |
| Free cash flow 2026 | 0.82 | 6.24 | 7.6 |
| mean | 0.92 | 6.73 | 7.3 |

## Most time consuming parts of the generated page by an edit of Analyst consensus target

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 10.63 |
| calc recalculate | step | 2.00 | 1.25 |
| calc read only fields | step | 2.00 | 0.55 |
| calc warnings | step | 2.00 | 0.06 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.37 |
| sorted | function | 1114.00 | 0.80 |
| property | function | 3884.00 | 0.77 |
| allKinds | function | 64.00 | 0.77 |
| set outerHTML | html | 4.00 | 0.69 |
| lowerChemicalDigits | function | 2.00 | 0.58 |
| subItems | function | 1050.00 | 0.54 |
| hasFlag | function | 742.00 | 0.46 |
| calculated | function | 120.00 | 0.36 |
| triplesFrom | function | 5384.00 | 0.35 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.09 |

## Measured fields of only one page (0)
