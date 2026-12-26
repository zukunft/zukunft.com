# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 734 |
| load until the test script (ms) | 32.20 | 84.12 |
| - calc page build (ms) |  | 47.16 |
| test call of the page load (ms) | 66.75 | 98.46 |
| test call of the edits (ms) | 363.78 | 527.59 |
| test call of the parts of an edit (ms) | 92.53 | 217.60 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 1.55 | 16.97 | 10.9 |
| Earnings per share 2027 (estimate) | 1.51 | 16.01 | 10.6 |
| Fair price-earnings ratio | 1.69 | 15.54 | 9.2 |
| Free cash flow 2026 | 1.56 | 15.41 | 9.9 |
| Cash flow growth over the next ten years | 1.57 | 14.65 | 9.3 |
| Required return (discount rate) | 1.44 | 14.51 | 10.1 |
| Fair EV/EBITA multiple | 1.55 | 14.20 | 9.2 |
| Analyst consensus target | 1.45 | 12.46 | 8.6 |
| Margin of safety (decision threshold) | 1.37 | 12.05 | 8.8 |
| Earnings per share 2026 (estimate) | 1.33 | 12.05 | 9.1 |
| mean | 1.50 | 14.38 | 9.6 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 26.16 |
| calc recalculate | step | 2.00 | 2.64 |
| calc read only fields | step | 2.00 | 1.04 |
| calc warnings | step | 2.00 | 0.12 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.04 |
| property | function | 3892.00 | 1.92 |
| sorted | function | 1114.00 | 1.90 |
| allKinds | function | 64.00 | 1.86 |
| hasAll | function | 9062.00 | 1.54 |
| lowerChemicalDigits | function | 2.00 | 1.50 |
| subItems | function | 1050.00 | 1.24 |
| set outerHTML | html | 4.00 | 1.06 |
| triplesFrom | function | 5392.00 | 1.04 |
| resultTable | function | 2.00 | 1.02 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
