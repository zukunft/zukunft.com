# Recalc times of share_buy_sell_abb_js.html and share_buy_sell_abb_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 99 | 745 | 745 | 1.0 |
| load until the test script (ms) | 135.52 | 336.40 | 100.06 | 3.4 |
| - calc page build (ms) | | 145.72 | 58.84 | 2.5 |
| test call of the page load (ms) | 290.06 | 433.85 | 118.92 | 3.6 |
| test call of the edits (ms) | 627.54 | 1176.17 | 516.74 | 2.3 |
| test call of the parts of an edit (ms) | 314.17 | 417.00 | 214.45 | 3.5 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 14 | 14 | 14 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Earnings per share 2026 (estimate) | 2.97 | 38.66 | 13.0 | 14.39 | 2.7 |
| Margin of safety (decision threshold) | 2.55 | 34.46 | 13.5 | 14.70 | 2.3 |
| Share price | 2.53 | 28.70 | 11.4 | 21.76 | 1.3 |
| Required return (discount rate) | 3.60 | 27.42 | 7.6 | 16.52 | 1.8 |
| Analyst consensus target | 2.95 | 27.32 | 9.3 | 17.78 | 1.6 |
| Earnings per share 2027 (estimate) | 2.27 | 25.52 | 11.3 | 18.17 | 1.4 |
| Fair price-earnings ratio | 2.28 | 24.92 | 10.9 | 18.73 | 1.4 |
| Cash flow growth over the next ten years | 4.89 | 23.80 | 4.9 | 15.06 | 2.8 |
| Free cash flow 2026 | 2.36 | 23.64 | 10.0 | 15.10 | 1.6 |
| Fair EV/EBITA multiple | 4.77 | 20.06 | 4.2 | 14.19 | 2.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 3.12 | 27.45 | 8.8 | 16.64 | 1.7 |

## Most time consuming parts of the generated page by an edit of Earnings per share 2026 (estimate)

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 38.90 |
| calc recalculate | step | 2.00 | 4.44 |
| calc read only fields | step | 2.00 | 1.40 |
| calc warnings | step | 2.00 | 0.18 |

The functions and the html by their own time without the functions that they call (10 of 137):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| decimalsOf | function | 162.00 | 5.32 |
| hasAll | function | 14722.00 | 4.08 |
| allKinds | function | 64.00 | 2.80 |
| lowerChemicalDigits | function | 2.00 | 2.46 |
| sorted | function | 1178.00 | 2.36 |
| property | function | 4116.00 | 2.28 |
| triplesFrom | function | 5750.00 | 1.62 |
| set outerHTML | html | 4.00 | 1.40 |
| hasFlag | function | 742.00 | 1.34 |
| hasType | function | 3704.00 | 1.26 |

## Most time consuming parts of the sample by an edit of Cash flow growth over the next ten years

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.28 |

## Measured fields of only one page (0)
