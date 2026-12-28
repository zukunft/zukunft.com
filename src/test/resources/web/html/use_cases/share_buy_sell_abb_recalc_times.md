# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 34.26 | 64.22 | 204.98 | 3.2 |
| - calc page build (ms) |  | 33.72 | 60.28 | 1.8 |
| test call of the page load (ms) | 49.42 | 88.80 | 238.87 | 3.0 |
| test call of the edits (ms) | 358.05 | 459.22 | 777.49 | 1.7 |
| test call of the parts of an edit (ms) | 104.91 | 150.32 | 311.22 | 2.1 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Share price | 1.13 | 11.75 | 10.4 | 22.18 | 2.0 |
| Fair price-earnings ratio | 1.18 | 10.82 | 9.1 | 54.94 | 5.1 |
| Earnings per share 2027 (estimate) | 1.12 | 10.77 | 9.7 | 22.04 | 2.2 |
| Free cash flow 2026 | 1.20 | 10.72 | 8.9 | 20.10 | 1.9 |
| Cash flow growth over the next ten years | 1.06 | 10.33 | 9.7 | 45.40 | 4.4 |
| Required return (discount rate) | 1.06 | 9.11 | 8.6 | 38.60 | 4.2 |
| Margin of safety (decision threshold) | 0.96 | 9.04 | 9.4 | 19.18 | 2.1 |
| Fair EV/EBITA multiple | 1.03 | 8.79 | 8.6 | 34.28 | 3.9 |
| Earnings per share 2026 (estimate) | 1.06 | 8.66 | 8.1 | 19.61 | 2.3 |
| Analyst consensus target | 1.00 | 8.59 | 8.6 | 17.66 | 2.1 |
| mean | 1.08 | 9.86 | 9.1 | 29.40 | 3.0 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 17.26 |
| calc recalculate | step | 2.00 | 1.72 |
| calc read only fields | step | 2.00 | 0.70 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 136):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 2.68 |
| sorted | function | 1178.00 | 1.30 |
| allKinds | function | 64.00 | 1.06 |
| hasAll | function | 14722.00 | 1.04 |
| property | function | 4116.00 | 1.04 |
| set outerHTML | html | 4.00 | 0.84 |
| lowerChemicalDigits | function | 2.00 | 0.74 |
| subItems | function | 1114.00 | 0.72 |
| hasFlag | function | 742.00 | 0.64 |
| hintNamesUnit | function | 26.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Free cash flow 2026

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.11 |

## Measured fields of only one page (0)
