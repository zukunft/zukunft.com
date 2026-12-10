# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 37.32 | 40.18 |
| test call of the page load (ms) | 51.37 | 61.00 |
| test call of the edits (ms) | 355.93 | 375.82 |
| test call of the parts of an edit (ms) | 151.85 | 72.88 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.04 | 4.31 | 0.9 |
| Row verb | 3.40 | 4.20 | 1.2 |
| Header label | 3.72 | 4.15 | 1.1 |
| Row label | 3.05 | 3.85 | 1.3 |
| Frozen columns | 3.75 | 3.84 | 1.0 |
| Row limit | 2.97 | 3.81 | 1.3 |
| Empty rows | 3.40 | 3.80 | 1.1 |
| Order rule | 4.29 | 3.68 | 0.9 |
| Page size | 3.03 | 3.62 | 1.2 |
| Direction | 3.01 | 3.22 | 1.1 |
| mean | 3.57 | 3.85 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.10 |
| set innerHTML | html | 10.00 | 0.45 |
| groupOf | function | 288.67 | 0.25 |
| isChanged | function | 536.00 | 0.23 |
| escapeHtml | function | 330.00 | 0.15 |
| cellHtml | function | 74.67 | 0.12 |
| cellText | function | 74.67 | 0.11 |
| txt | function | 172.67 | 0.11 |
| fieldsWith | function | 8.00 | 0.11 |
| cellsHtml | function | 30.00 | 0.09 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.09 |
| escapeHtml | function | 330.00 | 0.51 |
| set innerHTML | html | 10.00 | 0.47 |
| groupOf | function | 288.67 | 0.23 |
| isChanged | function | 536.00 | 0.18 |
| cellHtml | function | 80.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.12 |
| bodyRow | function | 24.00 | 0.10 |
| isYear | function | 366.67 | 0.09 |
| rowOrder | function | 16.67 | 0.07 |

## Measured fields of only one page (0)
