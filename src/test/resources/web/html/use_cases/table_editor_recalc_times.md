# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 191.94 | 162.58 |
| test call of the page load (ms) | 305.21 | 253.43 |
| test call of the edits (ms) | 695.10 | 613.22 |
| test call of the parts of an edit (ms) | 314.59 | 104.53 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 23.98 | 11.02 | 0.5 |
| Order rule | 9.31 | 10.90 | 1.2 |
| Frozen columns | 8.53 | 9.73 | 1.1 |
| Row verb | 10.62 | 8.79 | 0.8 |
| Row limit | 9.11 | 8.74 | 1.0 |
| Direction | 7.93 | 8.72 | 1.1 |
| Header label | 11.17 | 8.63 | 0.8 |
| Page size | 7.09 | 7.79 | 1.1 |
| Row label | 23.44 | 7.70 | 0.3 |
| Empty rows | 23.73 | 7.05 | 0.3 |
| mean | 13.49 | 8.91 | 0.7 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.21 |
| set innerHTML | html | 10.00 | 0.76 |
| groupOf | function | 288.00 | 0.38 |
| isChanged | function | 536.00 | 0.28 |
| cellHtml | function | 70.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.19 |
| escapeHtml | function | 327.00 | 0.15 |
| txt | function | 171.00 | 0.15 |
| paintTexts | function | 2.00 | 0.14 |
| cellsHtml | function | 30.00 | 0.14 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 188.00 | 5.06 |
| set innerHTML | html | 10.00 | 1.02 |
| groupOf | function | 290.00 | 0.66 |
| cellHtml | function | 96.00 | 0.56 |
| isChanged | function | 536.00 | 0.38 |
| escapeHtml | function | 346.00 | 0.32 |
| childrenOf | function | 198.00 | 0.28 |
| isYear | function | 436.00 | 0.24 |
| fieldsWith | function | 8.00 | 0.24 |
| cellValue | function | 136.00 | 0.22 |

## Measured fields of only one page (0)
