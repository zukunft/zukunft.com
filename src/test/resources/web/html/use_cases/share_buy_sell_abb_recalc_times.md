# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 686 |
| load until the test script (ms) | 93.84 | 89.66 |
| - calc page build (ms) |  | 52.74 |
| test call of the page load (ms) | 193.71 | 116.45 |
| test call of the edits (ms) | 483.44 | 398.64 |
| test call of the parts of an edit (ms) | 91.62 | 184.82 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Earnings per share 2027 (estimate) | 2.37 | 14.02 | 5.9 |
| Fair price-earnings ratio | 2.38 | 13.82 | 5.8 |
| Earnings per share 2026 (estimate) | 2.16 | 13.75 | 6.4 |
| Share price | 2.74 | 13.63 | 5.0 |
| Margin of safety (decision threshold) | 2.16 | 13.44 | 6.2 |
| Free cash flow 2026 | 2.53 | 13.01 | 5.1 |
| Cash flow growth over the next ten years | 2.46 | 12.63 | 5.1 |
| Analyst consensus target | 2.52 | 12.63 | 5.0 |
| Required return (discount rate) | 2.47 | 12.21 | 5.0 |
| Fair EV/EBITA multiple | 2.95 | 11.88 | 4.0 |
| mean | 2.47 | 13.10 | 5.3 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2027 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 20.36 |
| calc recalculate | step | 2.00 | 2.40 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.56 |
| sorted | function | 1114.00 | 1.82 |
| allKinds | function | 64.00 | 1.72 |
| property | function | 3884.00 | 1.46 |
| lowerChemicalDigits | function | 2.00 | 1.42 |
| set outerHTML | html | 4.00 | 1.12 |
| calculated | function | 120.00 | 1.06 |
| subItems | function | 1050.00 | 0.96 |
| hasFlag | function | 742.00 | 0.82 |
| hasAll | function | 8774.00 | 0.74 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.23 |

## Measured fields of only one page (0)
