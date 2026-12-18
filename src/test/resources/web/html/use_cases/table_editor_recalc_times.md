# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 49.82 | 56.06 |
| test call of the page load (ms) | 63.37 | 79.48 |
| test call of the edits (ms) | 363.45 | 378.71 |
| test call of the parts of an edit (ms) | 94.05 | 83.45 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 6.69 | 5.15 | 0.8 |
| Page size | 3.23 | 4.24 | 1.3 |
| Row limit | 3.18 | 4.21 | 1.3 |
| Row verb | 3.23 | 4.13 | 1.3 |
| Direction | 3.21 | 3.92 | 1.2 |
| Order rule | 3.83 | 3.86 | 1.0 |
| Frozen columns | 3.33 | 3.83 | 1.2 |
| Header label | 3.58 | 3.80 | 1.1 |
| Empty rows | 3.53 | 3.78 | 1.1 |
| Row label | 3.60 | 3.76 | 1.0 |
| mean | 3.74 | 4.07 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 1.89 |
| set innerHTML | html | 10.00 | 0.51 |
| isChanged | function | 536.00 | 0.19 |
| groupOf | function | 288.67 | 0.17 |
| numberHtml | function | 56.00 | 0.12 |
| escapeHtml | function | 330.00 | 0.12 |
| fieldsWith | function | 8.00 | 0.11 |
| txt | function | 172.67 | 0.09 |
| cellHtml | function | 74.67 | 0.09 |
| childrenOf | function | 158.67 | 0.09 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.26 |
| cellHtml | function | 80.00 | 1.09 |
| set innerHTML | html | 10.00 | 0.51 |
| fieldsWith | function | 8.00 | 0.23 |
| groupOf | function | 288.67 | 0.23 |
| isChanged | function | 536.00 | 0.22 |
| escapeHtml | function | 330.00 | 0.14 |
| txt | function | 170.00 | 0.13 |
| cellValue | function | 113.33 | 0.13 |
| bodyRow | function | 24.00 | 0.12 |

## Measured fields of only one page (0)
