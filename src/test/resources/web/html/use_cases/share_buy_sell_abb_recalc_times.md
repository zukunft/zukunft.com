# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 721 |
| load until the test script (ms) | 39.32 | 85.46 |
| - calc page build (ms) |  | 47.78 |
| test call of the page load (ms) | 56.97 | 111.75 |
| test call of the edits (ms) | 397.36 | 420.16 |
| test call of the parts of an edit (ms) | 154.69 | 204.66 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Analyst consensus target | 1.74 | 13.53 | 7.8 |
| Share price | 2.05 | 13.43 | 6.5 |
| Earnings per share 2026 (estimate) | 1.68 | 12.83 | 7.7 |
| Cash flow growth over the next ten years | 1.84 | 12.55 | 6.8 |
| Required return (discount rate) | 1.89 | 12.52 | 6.6 |
| Margin of safety (decision threshold) | 1.68 | 12.45 | 7.4 |
| Free cash flow 2026 | 1.90 | 12.44 | 6.6 |
| Fair price-earnings ratio | 2.10 | 12.43 | 5.9 |
| Earnings per share 2027 (estimate) | 1.95 | 12.37 | 6.3 |
| Fair EV/EBITA multiple | 1.82 | 12.10 | 6.7 |
| mean | 1.86 | 12.67 | 6.8 |

## Most time consuming parts of the generated page by an edit of Analyst consensus target

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 22.74 |
| calc recalculate | step | 2.00 | 2.34 |
| calc read only fields | step | 2.00 | 0.94 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.60 |
| allKinds | function | 64.00 | 2.04 |
| sorted | function | 1114.00 | 1.90 |
| property | function | 3892.00 | 1.84 |
| lowerChemicalDigits | function | 2.00 | 1.52 |
| set outerHTML | html | 4.00 | 1.16 |
| hasFlag | function | 742.00 | 1.04 |
| hintNamesUnit | function | 26.00 | 1.02 |
| hasAll | function | 9062.00 | 1.00 |
| unitOf | function | 296.00 | 0.74 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.19 |

## Measured fields of only one page (0)
