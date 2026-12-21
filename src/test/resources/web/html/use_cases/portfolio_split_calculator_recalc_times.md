# Recalc times of portfolio_split_calculator_js.html and portfolio_split_calculator_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 87 | 1459 |
| load until the test script (ms) | 118.32 | 4004.58 |
| - calc page build (ms) |  | 3769.94 |
| test call of the page load (ms) | 187.51 | 4155.21 |
| test call of the edits (ms) | 2532.76 | 7776.01 |
| test call of the parts of an edit (ms) | 423.40 | 7154.51 |
| fields measured | 10 | 2 |
| fields not measured | 112 | 127 |

## Time of an edit (2 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Target weight second child | 44.30 | 1066.98 | 24.1 |
| Target weight first child | 65.98 | 708.82 | 10.7 |
| mean | 55.14 | 887.90 | 16.1 |

## Most time consuming parts of the generated page by an edit of Target weight second child

The steps that the page measures, each with the parts that it calls (4):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| calc result panel | step | 2.00 | 2166.82 |
| calc recalculate | step | 2.00 | 81.98 |
| calc read only fields | step | 2.00 | 2.36 |
| calc warnings | step | 2.00 | 0.22 |

The functions and the html by their own time without the functions that they call (10 of 161):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| generalEntry | function | 2252.00 | 901.64 |
| hasAll | function | 3259280.00 | 604.28 |
| rankedRows | function | 6.00 | 275.26 |
| decimalsOf | function | 2436.00 | 128.54 |
| allKinds | function | 794.00 | 39.32 |
| lowerChemicalDigits | function | 2.00 | 24.92 |
| phraseCell | function | 84.00 | 22.58 |
| sorted | function | 4698.00 | 19.36 |
| detailTables | function | 4.00 | 16.42 |
| rowPhrases | function | 286.00 | 16.04 |

## Most time consuming parts of the sample by an edit of JPY

The functions and the html by their own time without the functions that they call (10 of 25):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmt | function | 844.00 | 61.08 |
| syncInputs | function | 2.00 | 10.24 |
| split | function | 2.00 | 4.68 |
| set innerHTML | html | 12.00 | 3.26 |
| renderWalk | function | 2.00 | 1.02 |
| renderChart | function | 2.00 | 0.68 |
| renderSummary | function | 2.00 | 0.38 |
| num | function | 240.00 | 0.36 |
| renderCheck | function | 2.00 | 0.22 |
| fmtQty | function | 336.00 | 0.20 |

## Measured fields of only one page (8)

- sample: Walk order
- sample: Portfolio currency
- sample: EUR
- sample: USD
- sample: GBP
- sample: JPY
- sample: DKK
- sample: SEK
