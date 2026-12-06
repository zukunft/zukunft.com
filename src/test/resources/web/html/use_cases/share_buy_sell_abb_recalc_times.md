# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 96.40 | 126.18 |
| - calc page build (ms) |  | 42.48 |
| test call of the page load (ms) | 113.47 | 147.96 |
| test call of the edits (ms) | 384.77 | 635.35 |
| test call of the parts of an edit (ms) | 122.27 | 365.95 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Free cash flow 2026 | 1.59 | 41.66 | 26.2 |
| Earnings per share 2026 (estimate) | 1.58 | 23.58 | 15.0 |
| Share price | 1.72 | 20.30 | 11.8 |
| Fair price-earnings ratio | 1.57 | 20.12 | 12.8 |
| Earnings per share 2027 (estimate) | 1.74 | 17.24 | 9.9 |
| Analyst consensus target | 1.65 | 17.00 | 10.3 |
| Fair EV/EBITA multiple | 1.48 | 16.97 | 11.4 |
| Margin of safety (decision threshold) | 1.60 | 16.64 | 10.4 |
| Cash flow growth over the next ten years | 1.51 | 16.35 | 10.8 |
| Required return (discount rate) | 1.56 | 16.00 | 10.3 |
| mean | 1.60 | 20.59 | 12.9 |

## Most time consuming parts of the generated page by an edit of Free cash flow 2026

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 41.08 |
| calc recalculate | step | 2.00 | 3.52 |
| calc read only fields | step | 2.00 | 1.50 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| triplesFrom | function | 5396.00 | 5.76 |
| sorted | function | 1114.00 | 3.96 |
| decimalsOf | function | 98.00 | 3.16 |
| allKinds | function | 64.00 | 2.82 |
| hasFlag | function | 742.00 | 2.50 |
| property | function | 3890.00 | 2.14 |
| hasAll | function | 8774.00 | 1.90 |
| lowerChemicalDigits | function | 2.00 | 1.80 |
| set outerHTML | html | 4.00 | 1.46 |
| subItems | function | 1050.00 | 1.20 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.21 |

## Measured fields of only one page (0)
