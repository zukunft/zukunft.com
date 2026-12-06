# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 98 | 686 |
| load until the test script (ms) | 31.50 | 75.80 |
| - calc page build (ms) |  | 43.16 |
| test call of the page load (ms) | 53.54 | 100.92 |
| test call of the edits (ms) | 413.92 | 379.92 |
| test call of the parts of an edit (ms) | 106.17 | 251.54 |
| fields measured | 10 | 10 |
| fields not measured | 14 | 14 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Fair price-earnings ratio | 1.61 | 13.64 | 8.5 |
| Free cash flow 2026 | 1.71 | 13.32 | 7.8 |
| Share price | 1.67 | 12.63 | 7.5 |
| Earnings per share 2027 (estimate) | 1.73 | 12.17 | 7.0 |
| Cash flow growth over the next ten years | 1.53 | 11.85 | 7.8 |
| Fair EV/EBITA multiple | 1.67 | 11.39 | 6.8 |
| Required return (discount rate) | 1.64 | 11.17 | 6.8 |
| Analyst consensus target | 1.78 | 11.09 | 6.2 |
| Earnings per share 2026 (estimate) | 1.74 | 10.95 | 6.3 |
| Margin of safety (decision threshold) | 1.75 | 10.91 | 6.2 |
| mean | 1.68 | 11.91 | 7.1 |

## Most time consuming parts of the generated page by an edit of Fair price-earnings ratio

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.96 |
| calc recalculate | step | 2.00 | 3.18 |
| calc read only fields | step | 2.00 | 1.30 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 132):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 98.00 | 2.94 |
| allKinds | function | 64.00 | 2.24 |
| sorted | function | 1114.00 | 2.22 |
| property | function | 3890.00 | 2.14 |
| hasAll | function | 8774.00 | 1.82 |
| lowerChemicalDigits | function | 2.00 | 1.78 |
| set outerHTML | html | 4.00 | 1.40 |
| triplesFrom | function | 5396.00 | 1.36 |
| hasType | function | 3706.00 | 1.16 |
| subItems | function | 1050.00 | 1.10 |

## Most time consuming parts of the sample by an edit of Analyst consensus target

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.22 |

## Measured fields of only one page (0)
