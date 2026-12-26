# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 45.08 | 43.16 |
| test call of the page load (ms) | 64.95 | 68.82 |
| test call of the edits (ms) | 380.64 | 453.43 |
| test call of the parts of an edit (ms) | 94.56 | 88.99 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 8.80 | 6.73 | 0.8 |
| Frozen columns | 7.01 | 5.74 | 0.8 |
| Row label | 5.87 | 5.63 | 1.0 |
| Row limit | 5.20 | 5.57 | 1.1 |
| Empty rows | 5.89 | 5.57 | 0.9 |
| Header label | 6.23 | 5.47 | 0.9 |
| Order rule | 6.71 | 5.46 | 0.8 |
| Direction | 6.05 | 5.44 | 0.9 |
| Page size | 5.59 | 5.42 | 1.0 |
| Row verb | 6.00 | 5.27 | 0.9 |
| mean | 6.33 | 5.63 | 0.9 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.63 |
| set innerHTML | html | 10.00 | 0.57 |
| groupOf | function | 288.67 | 0.31 |
| isChanged | function | 536.00 | 0.28 |
| cellHtml | function | 74.67 | 0.24 |
| escapeHtml | function | 330.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.17 |
| childrenOf | function | 158.67 | 0.16 |
| yearValue | function | 126.67 | 0.13 |
| cellText | function | 74.67 | 0.13 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.66 |
| set innerHTML | html | 10.00 | 0.59 |
| groupOf | function | 288.67 | 0.31 |
| isChanged | function | 536.00 | 0.30 |
| escapeHtml | function | 330.00 | 0.20 |
| cellHtml | function | 80.00 | 0.15 |
| fieldsWith | function | 8.00 | 0.13 |
| cellText | function | 80.00 | 0.11 |
| txt | function | 170.00 | 0.11 |
| yearValue | function | 136.00 | 0.10 |

## Measured fields of only one page (0)
