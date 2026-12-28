# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 29.34 | 135.16 | 64.22 | 2.1 |
| - calc page build (ms) | | 75.44 | 33.72 | 2.2 |
| test call of the page load (ms) | 45.24 | 206.62 | 88.80 | 2.3 |
| test call of the edits (ms) | 360.88 | 506.86 | 459.22 | 1.1 |
| test call of the parts of an edit (ms) | 247.28 | 191.63 | 150.32 | 2.4 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Share price | 1.45 | 20.56 | 14.1 | 11.75 | 1.7 |
| Analyst consensus target | 1.25 | 16.85 | 13.5 | 8.59 | 2.0 |
| Fair price-earnings ratio | 1.72 | 15.96 | 9.3 | 10.82 | 1.5 |
| Fair EV/EBITA multiple | 1.43 | 15.83 | 11.1 | 8.79 | 1.8 |
| Earnings per share 2027 (estimate) | 1.47 | 15.23 | 10.4 | 10.77 | 1.4 |
| Margin of safety (decision threshold) | 1.23 | 15.07 | 12.3 | 9.04 | 1.7 |
| Cash flow growth over the next ten years | 1.26 | 14.70 | 11.7 | 10.33 | 1.4 |
| Free cash flow 2026 | 1.47 | 14.59 | 9.9 | 10.72 | 1.4 |
| Required return (discount rate) | 1.28 | 14.53 | 11.4 | 9.11 | 1.6 |
| Earnings per share 2026 (estimate) | 1.27 | 14.17 | 11.2 | 8.66 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.38 | 15.75 | 11.4 | | ! |

## Most time consuming parts of the generated page by an edit of Share price

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 25.38 |
| calc recalculate | step | 2.00 | 3.00 |
| calc read only fields | step | 2.00 | 1.34 |
| calc warnings | step | 2.00 | 0.16 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 3.72 |
| sorted | function | 1178.00 | 2.20 |
| allKinds | function | 64.00 | 1.68 |
| hasAll | function | 14722.00 | 1.60 |
| property | function | 4116.00 | 1.48 |
| set outerHTML | html | 4.00 | 1.44 |
| lowerChemicalDigits | function | 2.00 | 1.34 |
| subItems | function | 1114.00 | 1.08 |
| hasFlag | function | 742.00 | 1.00 |
| hintNamesUnit | function | 26.00 | 0.96 |

## Most time consuming parts of the sample by an edit of Fair price-earnings ratio

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.43 |

## Measured fields of only one page (0)
