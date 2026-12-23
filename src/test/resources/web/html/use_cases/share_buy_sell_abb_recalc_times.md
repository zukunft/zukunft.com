# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 99 | 733 |
| load until the test script (ms) | 127.56 | 136.28 |
| - calc page build (ms) |  | 71.88 |
| test call of the page load (ms) | 298.33 | 194.01 |
| test call of the edits (ms) | 502.39 | 545.16 |
| test call of the parts of an edit (ms) | 202.48 | 279.30 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 3.04 | 21.40 | 7.0 |
| Earnings per share 2027 (estimate) | 3.15 | 18.45 | 5.9 |
| Fair price-earnings ratio | 3.11 | 17.61 | 5.7 |
| Cash flow growth over the next ten years | 2.58 | 17.30 | 6.7 |
| Required return (discount rate) | 2.65 | 16.91 | 6.4 |
| Free cash flow 2026 | 2.68 | 16.13 | 6.0 |
| Analyst consensus target | 3.05 | 15.92 | 5.2 |
| Margin of safety (decision threshold) | 2.17 | 15.77 | 7.3 |
| Fair EV/EBITA multiple | 3.90 | 15.63 | 4.0 |
| Earnings per share 2026 (estimate) | 2.51 | 15.46 | 6.2 |
| mean | 2.88 | 17.06 | 5.9 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 30.28 |
| calc recalculate | step | 2.00 | 3.16 |
| calc read only fields | step | 2.00 | 1.24 |
| calc warnings | step | 2.00 | 0.20 |

The functions and the html by their own time without the functions that they call (10 of 133):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 3.00 |
| sorted | function | 1114.00 | 2.36 |
| allKinds | function | 64.00 | 2.36 |
| hasAll | function | 9062.00 | 2.18 |
| property | function | 3892.00 | 2.10 |
| lowerChemicalDigits | function | 2.00 | 2.00 |
| set outerHTML | html | 4.00 | 1.32 |
| triplesFrom | function | 5392.00 | 1.18 |
| subItems | function | 1050.00 | 1.16 |
| hasType | function | 3710.00 | 1.12 |

## Most time consuming parts of the sample by an edit of Fair EV/EBITA multiple

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.29 |

## Measured fields of only one page (0)
