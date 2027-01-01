# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 46.06 | 94.56 | 336.40 | 3.6 |
| - calc page build (ms) | | 53.66 | 145.72 | 2.7 |
| test call of the page load (ms) | 67.99 | 112.50 | 433.85 | 4.3 |
| test call of the edits (ms) | 447.60 | 472.44 | 1176.17 | 2.5 |
| test call of the parts of an edit (ms) | 88.92 | 168.73 | 417.00 | 3.5 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Share price | 1.43 | 17.65 | 12.3 | 28.70 | 1.8 |
| Earnings per share 2027 (estimate) | 1.27 | 16.79 | 13.2 | 25.52 | 1.8 |
| Fair price-earnings ratio | 1.21 | 12.07 | 10.0 | 24.92 | 2.1 |
| Cash flow growth over the next ten years | 1.24 | 11.74 | 9.4 | 23.80 | 3.9 |
| Free cash flow 2026 | 1.22 | 11.65 | 9.6 | 23.64 | 2.0 |
| Fair EV/EBITA multiple | 1.33 | 9.07 | 6.8 | 20.06 | 3.6 |
| Margin of safety (decision threshold) | 1.71 | 8.96 | 5.3 | 34.46 | 3.8 |
| Analyst consensus target | 1.42 | 8.89 | 6.3 | 27.32 | 3.1 |
| Required return (discount rate) | 1.45 | 8.86 | 6.1 | 27.42 | 3.1 |
| Earnings per share 2026 (estimate) | 1.22 | 8.52 | 7.0 | 38.66 | 4.5 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.35 | 11.42 | 8.5 | 27.45 | 2.4 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 16.84 |
| calc recalculate | step | 2.00 | 1.78 |
| calc read only fields | step | 2.00 | 0.72 |
| calc warnings | step | 2.00 | 0.08 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 2.90 |
| sorted | function | 1178.00 | 1.22 |
| allKinds | function | 64.00 | 1.12 |
| hasAll | function | 14722.00 | 0.98 |
| property | function | 4116.00 | 0.96 |
| set outerHTML | html | 4.00 | 0.82 |
| lowerChemicalDigits | function | 2.00 | 0.76 |
| hintNamesUnit | function | 26.00 | 0.68 |
| triplesFrom | function | 5750.00 | 0.62 |
| hasFlag | function | 742.00 | 0.54 |

## Most time consuming parts of the sample by an edit of Margin of safety (decision threshold)

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.14 |

## Measured fields of only one page (0)
