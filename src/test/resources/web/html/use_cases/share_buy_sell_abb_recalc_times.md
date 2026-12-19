# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 97.22 | 248.42 |
| - calc page build (ms) |  | 85.44 |
| test call of the page load (ms) | 186.23 | 328.97 |
| test call of the edits (ms) | 598.26 | 628.04 |
| test call of the parts of an edit (ms) | 152.18 | 297.51 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Share price | 5.13 | 18.26 | 3.6 |
| Required return (discount rate) | 3.12 | 17.49 | 5.6 |
| Cash flow growth over the next ten years | 2.68 | 17.46 | 6.5 |
| Earnings per share 2027 (estimate) | 6.41 | 17.21 | 2.7 |
| Free cash flow 2026 | 2.25 | 17.01 | 7.5 |
| Fair price-earnings ratio | 8.13 | 16.95 | 2.1 |
| Fair EV/EBITA multiple | 3.02 | 16.52 | 5.5 |
| Earnings per share 2026 (estimate) | 4.43 | 14.32 | 3.2 |
| Margin of safety (decision threshold) | 5.44 | 14.12 | 2.6 |
| Analyst consensus target | 6.00 | 13.83 | 2.3 |
| mean | 4.66 | 16.32 | 3.5 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 35.72 |
| calc recalculate | step | 2.00 | 3.50 |
| calc read only fields | step | 2.00 | 1.40 |
| calc warnings | step | 2.00 | 0.36 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.92 |
| sorted | function | 1114.00 | 2.80 |
| allKinds | function | 64.00 | 2.46 |
| bestEntries | function | 14.00 | 2.42 |
| property | function | 3884.00 | 1.82 |
| lowerChemicalDigits | function | 2.00 | 1.82 |
| textHtml | function | 16.00 | 1.78 |
| set outerHTML | html | 4.00 | 1.64 |
| rowNumber | function | 32.00 | 1.62 |
| subItems | function | 1050.00 | 1.60 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.36 |

## Measured fields of only one page (0)
