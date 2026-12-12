# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 73.82 | 45.46 |
| test call of the page load (ms) | 95.61 | 66.08 |
| test call of the edits (ms) | 441.77 | 366.53 |
| test call of the parts of an edit (ms) | 125.08 | 120.12 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Direction | 7.88 | 6.21 | 0.8 |
| Empty rows | 8.93 | 6.06 | 0.7 |
| Page size | 5.64 | 5.99 | 1.1 |
| Row verb | 7.90 | 5.91 | 0.7 |
| Level shown | 10.28 | 5.78 | 0.6 |
| Row limit | 8.69 | 5.76 | 0.7 |
| Order rule | 6.26 | 5.74 | 0.9 |
| Row label | 9.47 | 5.04 | 0.5 |
| Header label | 6.74 | 5.00 | 0.7 |
| Frozen columns | 5.88 | 4.95 | 0.8 |
| mean | 7.77 | 5.64 | 0.7 |

## Most time consuming parts of the generated page by an edit of Direction

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.29 |
| set innerHTML | html | 10.00 | 0.82 |
| isChanged | function | 536.00 | 0.38 |
| groupOf | function | 288.00 | 0.32 |
| cellHtml | function | 56.00 | 0.27 |
| fieldsWith | function | 8.00 | 0.22 |
| escapeHtml | function | 327.00 | 0.20 |
| txt | function | 172.00 | 0.20 |
| numberHtml | function | 56.00 | 0.14 |
| paintTable | function | 2.00 | 0.13 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.51 |
| set innerHTML | html | 10.00 | 0.77 |
| isChanged | function | 536.00 | 0.31 |
| groupOf | function | 288.67 | 0.26 |
| escapeHtml | function | 330.00 | 0.21 |
| fieldsWith | function | 8.00 | 0.17 |
| cellHtml | function | 80.00 | 0.17 |
| paintTable | function | 2.00 | 0.15 |
| cellsHtml | function | 26.00 | 0.13 |
| childrenOf | function | 164.00 | 0.11 |

## Measured fields of only one page (0)
