# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 134.30 | 95.62 |
| - calc page build (ms) |  | 55.40 |
| test call of the page load (ms) | 219.91 | 119.81 |
| test call of the edits (ms) | 451.26 | 500.24 |
| test call of the parts of an edit (ms) | 77.38 | 247.76 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.67 | 16.87 | 10.1 |
| Earnings per share 2027 (estimate) | 1.67 | 15.61 | 9.3 |
| Fair price-earnings ratio | 1.54 | 15.58 | 10.1 |
| Free cash flow 2026 | 1.51 | 15.22 | 10.1 |
| Cash flow growth over the next ten years | 1.52 | 15.20 | 10.0 |
| Fair EV/EBITA multiple | 1.64 | 14.80 | 9.0 |
| Analyst consensus target | 1.66 | 14.77 | 8.9 |
| Required return (discount rate) | 1.57 | 14.46 | 9.2 |
| Margin of safety (decision threshold) | 1.55 | 14.36 | 9.2 |
| Earnings per share 2026 (estimate) | 1.53 | 14.23 | 9.3 |
| mean | 1.59 | 15.11 | 9.5 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 24.60 |
| calc recalculate | step | 2.00 | 2.56 |
| calc read only fields | step | 2.00 | 1.04 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.66 |
| allKinds | function | 64.00 | 2.16 |
| property | function | 3892.00 | 2.10 |
| sorted | function | 1114.00 | 1.92 |
| lowerChemicalDigits | function | 2.00 | 1.64 |
| set outerHTML | html | 4.00 | 1.26 |
| hasAll | function | 9062.00 | 1.18 |
| subItems | function | 1050.00 | 1.08 |
| hasFlag | function | 742.00 | 0.96 |
| hintNamesUnit | function | 26.00 | 0.96 |

## Most time consuming parts of the sample by an edit of Earnings per share 2027 (estimate)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.19 |

## Measured fields of only one page (0)
