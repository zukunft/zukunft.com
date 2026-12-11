# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 41.76 | 33.32 |
| test call of the page load (ms) | 59.34 | 47.32 |
| test call of the edits (ms) | 397.81 | 373.89 |
| test call of the parts of an edit (ms) | 90.44 | 192.85 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Direction | 3.08 | 4.87 | 1.6 |
| Order rule | 3.75 | 4.79 | 1.3 |
| Level shown | 4.92 | 4.65 | 0.9 |
| Row limit | 3.53 | 4.57 | 1.3 |
| Frozen columns | 3.27 | 4.52 | 1.4 |
| Row label | 3.52 | 4.34 | 1.2 |
| Row verb | 3.40 | 4.24 | 1.2 |
| Header label | 3.30 | 4.08 | 1.2 |
| Empty rows | 3.50 | 4.04 | 1.2 |
| Page size | 3.23 | 3.80 | 1.2 |
| mean | 3.55 | 4.39 | 1.2 |

## Most time consuming parts of the generated page by an edit of Direction

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.69 |
| set innerHTML | html | 10.00 | 1.11 |
| render | function | 2.00 | 0.61 |
| isChanged | function | 536.00 | 0.25 |
| groupOf | function | 288.00 | 0.22 |
| cellHtml | function | 56.00 | 0.22 |
| fieldsWith | function | 8.00 | 0.21 |
| alignClass | function | 64.00 | 0.21 |
| escapeHtml | function | 327.00 | 0.19 |
| txt | function | 172.00 | 0.18 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.60 |
| set innerHTML | html | 10.00 | 0.50 |
| isChanged | function | 536.00 | 0.17 |
| fieldsWith | function | 8.00 | 0.16 |
| groupOf | function | 288.00 | 0.16 |
| escapeHtml | function | 322.00 | 0.16 |
| cellHtml | function | 72.00 | 0.11 |
| cellText | function | 72.00 | 0.11 |
| txt | function | 165.00 | 0.11 |
| childrenOf | function | 147.00 | 0.10 |

## Measured fields of only one page (0)
