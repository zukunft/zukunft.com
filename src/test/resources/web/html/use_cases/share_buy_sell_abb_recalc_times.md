# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 40.76 | 80.44 |
| - calc page build (ms) |  | 45.48 |
| test call of the page load (ms) | 59.64 | 94.44 |
| test call of the edits (ms) | 427.03 | 414.59 |
| test call of the parts of an edit (ms) | 66.01 | 203.76 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.52 | 14.81 | 9.7 |
| Earnings per share 2027 (estimate) | 1.45 | 13.88 | 9.6 |
| Fair price-earnings ratio | 1.49 | 13.71 | 9.2 |
| Free cash flow 2026 | 1.42 | 13.56 | 9.6 |
| Required return (discount rate) | 1.44 | 13.35 | 9.2 |
| Cash flow growth over the next ten years | 1.40 | 13.18 | 9.4 |
| Analyst consensus target | 1.40 | 13.03 | 9.3 |
| Fair EV/EBITA multiple | 1.41 | 12.98 | 9.2 |
| Earnings per share 2026 (estimate) | 1.47 | 12.87 | 8.8 |
| Margin of safety (decision threshold) | 1.45 | 12.83 | 8.8 |
| mean | 1.45 | 13.42 | 9.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 21.82 |
| calc recalculate | step | 2.00 | 2.18 |
| calc read only fields | step | 2.00 | 0.96 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.98 |
| allKinds | function | 64.00 | 1.94 |
| sorted | function | 1114.00 | 1.56 |
| property | function | 3892.00 | 1.52 |
| lowerChemicalDigits | function | 2.00 | 1.52 |
| set outerHTML | html | 4.00 | 1.12 |
| hintNamesUnit | function | 26.00 | 0.88 |
| hasAll | function | 9062.00 | 0.84 |
| hasFlag | function | 742.00 | 0.80 |
| subItems | function | 1050.00 | 0.78 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.19 |

## Measured fields of only one page (0)
