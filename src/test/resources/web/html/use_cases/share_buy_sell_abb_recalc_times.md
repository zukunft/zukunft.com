# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 115.66 | 100.06 | 78.56 | 2.4 |
| - calc page build (ms) | | 58.84 | 46.78 | 1.3 |
| test call of the page load (ms) | 162.12 | 118.92 | 102.10 | 2.3 |
| test call of the edits (ms) | 435.91 | 516.74 | 400.17 | 1.3 |
| test call of the parts of an edit (ms) | 88.53 | 214.45 | 221.82 | 1.3 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Share price | 2.35 | 21.76 | 9.3 | 13.57 | 1.6 |
| Fair price-earnings ratio | 1.58 | 18.73 | 11.9 | 12.95 | 1.4 |
| Earnings per share 2027 (estimate) | 2.00 | 18.17 | 9.1 | 12.93 | 1.4 |
| Analyst consensus target | 1.80 | 17.78 | 9.9 | 12.99 | 1.4 |
| Required return (discount rate) | 1.99 | 16.52 | 8.3 | 12.88 | 1.4 |
| Free cash flow 2026 | 1.85 | 15.10 | 8.2 | 12.85 | 1.3 |
| Cash flow growth over the next ten years | 1.75 | 15.06 | 8.6 | 12.43 | 1.2 |
| Margin of safety (decision threshold) | 1.68 | 14.70 | 8.7 | 13.96 | 1.3 |
| Earnings per share 2026 (estimate) | 1.97 | 14.39 | 7.3 | 12.67 | 1.5 |
| Fair EV/EBITA multiple | 1.86 | 14.19 | 7.6 | 12.48 | 1.3 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.88 | 16.64 | 8.8 | 12.97 | 1.3 |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 29.82 |
| calc recalculate | step | 2.00 | 2.80 |
| calc read only fields | step | 2.00 | 1.08 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 4.92 |
| sorted | function | 1178.00 | 2.06 |
| allKinds | function | 64.00 | 1.98 |
| property | function | 4116.00 | 1.98 |
| hasAll | function | 14722.00 | 1.76 |
| hasFlag | function | 742.00 | 1.68 |
| hintNamesUnit | function | 26.00 | 1.38 |
| set outerHTML | html | 4.00 | 1.26 |
| lowerChemicalDigits | function | 2.00 | 1.18 |
| triplesFrom | function | 5750.00 | 1.00 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.27 |

## Measured fields of only one page (0)
