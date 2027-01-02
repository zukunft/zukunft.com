# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 45.90 | 88.58 | 94.56 | 1.1 |
| - calc page build (ms) | | 54.60 | 53.66 | 1.0 |
| test call of the page load (ms) | 63.93 | 119.68 | 112.50 | 1.1 |
| test call of the edits (ms) | 436.39 | 440.43 | 472.44 | 1.1 |
| test call of the parts of an edit (ms) | 87.53 | 216.83 | 168.73 | 1.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Share price | 1.64 | 16.11 | 9.8 | 17.65 | 1.3 |
| Fair price-earnings ratio | 1.54 | 15.42 | 10.0 | 12.07 | 1.3 |
| Free cash flow 2026 | 1.57 | 15.30 | 9.7 | 11.65 | 1.3 |
| Earnings per share 2027 (estimate) | 1.56 | 15.00 | 9.6 | 16.79 | 1.4 |
| Earnings per share 2026 (estimate) | 1.79 | 14.30 | 8.0 | 8.52 | 1.7 |
| Margin of safety (decision threshold) | 1.89 | 13.87 | 7.3 | 8.96 | 1.5 |
| Analyst consensus target | 2.03 | 13.49 | 6.7 | 8.89 | 1.5 |
| Cash flow growth over the next ten years | 1.64 | 13.36 | 8.1 | 11.74 | 1.3 |
| Fair EV/EBITA multiple | 1.96 | 12.92 | 6.6 | 9.07 | 1.5 |
| Required return (discount rate) | 1.97 | 12.78 | 6.5 | 8.86 | 1.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.76 | 14.25 | 8.1 | 11.42 | 1.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 23.30 |
| calc recalculate | step | 2.00 | 2.34 |
| calc read only fields | step | 2.00 | 1.02 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 3.72 |
| allKinds | function | 64.00 | 1.98 |
| sorted | function | 1178.00 | 1.74 |
| lowerChemicalDigits | function | 2.00 | 1.50 |
| hasAll | function | 14722.00 | 1.48 |
| property | function | 4116.00 | 1.46 |
| set outerHTML | html | 4.00 | 1.08 |
| hasFlag | function | 742.00 | 0.98 |
| hintNamesUnit | function | 26.00 | 0.82 |
| calculated | function | 120.00 | 0.72 |

## Most time consuming parts of the sample by an edit of Analyst consensus target

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.20 |

## Measured fields of only one page (0)
