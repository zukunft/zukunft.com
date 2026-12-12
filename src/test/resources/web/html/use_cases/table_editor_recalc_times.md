# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 35.10 | 37.58 |
| test call of the page load (ms) | 46.26 | 59.23 |
| test call of the edits (ms) | 337.20 | 379.74 |
| test call of the parts of an edit (ms) | 139.50 | 68.42 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 4.44 | 4.86 | 1.1 |
| Order rule | 3.12 | 4.20 | 1.3 |
| Header label | 2.81 | 3.82 | 1.4 |
| Direction | 2.80 | 3.80 | 1.4 |
| Frozen columns | 3.05 | 3.76 | 1.2 |
| Row verb | 2.81 | 3.74 | 1.3 |
| Row limit | 2.79 | 3.64 | 1.3 |
| Empty rows | 2.79 | 3.19 | 1.1 |
| Row label | 2.87 | 3.18 | 1.1 |
| Page size | 2.84 | 3.14 | 1.1 |
| mean | 3.03 | 3.73 | 1.2 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.33 |
| set innerHTML | html | 10.00 | 0.54 |
| isChanged | function | 536.00 | 0.26 |
| cellHtml | function | 74.67 | 0.25 |
| groupOf | function | 288.67 | 0.24 |
| escapeHtml | function | 330.00 | 0.15 |
| txt | function | 172.67 | 0.15 |
| bodyRow | function | 28.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.11 |
| numberHtml | function | 56.00 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.59 |
| set innerHTML | html | 10.00 | 0.34 |
| cellHtml | function | 72.00 | 0.33 |
| isChanged | function | 536.00 | 0.18 |
| groupOf | function | 288.00 | 0.16 |
| fieldsWith | function | 8.00 | 0.11 |
| escapeHtml | function | 322.00 | 0.08 |
| cellsHtml | function | 26.00 | 0.07 |
| childrenOf | function | 147.00 | 0.06 |
| txt | function | 165.00 | 0.06 |

## Measured fields of only one page (0)
