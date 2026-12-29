# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 47.44 | 78.56 | 195.62 | 2.8 |
| - calc page build (ms) | | 46.78 | 91.26 | 2.0 |
| test call of the page load (ms) | 69.32 | 102.10 | 298.15 | 2.9 |
| test call of the edits (ms) | 359.73 | 400.17 | 757.41 | 1.9 |
| test call of the parts of an edit (ms) | 70.18 | 221.82 | 294.39 | 2.6 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Margin of safety (decision threshold) | 1.34 | 13.96 | 10.4 | 18.00 | 2.7 |
| Share price | 1.74 | 13.57 | 7.8 | 27.50 | 2.0 |
| Analyst consensus target | 1.37 | 12.99 | 9.5 | 17.17 | 1.6 |
| Fair price-earnings ratio | 1.37 | 12.95 | 9.4 | 17.47 | 1.6 |
| Earnings per share 2027 (estimate) | 1.64 | 12.93 | 7.9 | 17.45 | 1.4 |
| Required return (discount rate) | 1.46 | 12.88 | 8.8 | 15.99 | 1.7 |
| Free cash flow 2026 | 1.45 | 12.85 | 8.8 | 16.61 | 1.5 |
| Earnings per share 2026 (estimate) | 1.33 | 12.67 | 9.5 | 19.87 | 4.7 |
| Fair EV/EBITA multiple | 1.38 | 12.48 | 9.0 | 17.13 | 5.0 |
| Cash flow growth over the next ten years | 1.42 | 12.43 | 8.8 | 16.57 | 1.5 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.45 | 12.97 | 8.9 | | ! |

## Most time consuming parts of the generated page by an edit of Margin of safety (decision threshold)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 32.20 |
| calc recalculate | step | 2.00 | 3.06 |
| calc read only fields | step | 2.00 | 1.10 |
| calc warnings | step | 2.00 | 0.14 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 5.28 |
| hasAll | function | 14722.00 | 2.90 |
| allKinds | function | 64.00 | 2.22 |
| property | function | 4116.00 | 2.00 |
| sorted | function | 1178.00 | 1.98 |
| lowerChemicalDigits | function | 2.00 | 1.64 |
| triplesFrom | function | 5750.00 | 1.54 |
| isPercent | function | 1526.00 | 1.20 |
| set outerHTML | html | 4.00 | 1.18 |
| subItems | function | 1114.00 | 1.16 |

## Most time consuming parts of the sample by an edit of Share price

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.19 |

## Measured fields of only one page (0)
