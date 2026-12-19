# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 66.82 | 73.76 |
| - calc page build (ms) |  | 42.28 |
| test call of the page load (ms) | 87.25 | 90.16 |
| test call of the edits (ms) | 388.48 | 418.99 |
| test call of the parts of an edit (ms) | 75.65 | 150.56 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.67 | 15.43 | 9.2 |
| Free cash flow 2026 | 1.49 | 14.18 | 9.5 |
| Earnings per share 2027 (estimate) | 1.57 | 14.13 | 9.0 |
| Fair price-earnings ratio | 1.51 | 13.79 | 9.1 |
| Analyst consensus target | 1.42 | 13.75 | 9.7 |
| Margin of safety (decision threshold) | 1.37 | 13.60 | 9.9 |
| Earnings per share 2026 (estimate) | 1.41 | 13.52 | 9.6 |
| Fair EV/EBITA multiple | 1.44 | 13.46 | 9.4 |
| Cash flow growth over the next ten years | 1.41 | 13.39 | 9.5 |
| Required return (discount rate) | 1.45 | 12.97 | 8.9 |
| mean | 1.47 | 13.82 | 9.4 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 18.46 |
| calc recalculate | step | 2.00 | 2.06 |
| calc read only fields | step | 2.00 | 0.80 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 1.86 |
| allKinds | function | 64.00 | 1.52 |
| sorted | function | 1114.00 | 1.38 |
| property | function | 3884.00 | 1.34 |
| lowerChemicalDigits | function | 2.00 | 1.30 |
| set outerHTML | html | 4.00 | 1.04 |
| hasAll | function | 8774.00 | 0.86 |
| subItems | function | 1050.00 | 0.80 |
| hintNamesUnit | function | 26.00 | 0.76 |
| hasFlag | function | 742.00 | 0.72 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.21 |

## Measured fields of only one page (0)
