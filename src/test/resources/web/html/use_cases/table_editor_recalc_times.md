# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 92.88 | 136.90 |
| test call of the page load (ms) | 120.11 | 174.25 |
| test call of the edits (ms) | 516.99 | 534.46 |
| test call of the parts of an edit (ms) | 135.17 | 120.03 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Direction | 7.52 | 13.02 | 1.7 |
| Level shown | 15.28 | 12.82 | 0.8 |
| Empty rows | 8.17 | 11.89 | 1.5 |
| Frozen columns | 12.69 | 11.60 | 0.9 |
| Row label | 9.93 | 11.22 | 1.1 |
| Header label | 10.97 | 11.11 | 1.0 |
| Page size | 11.90 | 8.13 | 0.7 |
| Row verb | 8.26 | 8.07 | 1.0 |
| Row limit | 22.48 | 7.77 | 0.3 |
| Order rule | 11.91 | 7.53 | 0.6 |
| mean | 11.91 | 10.32 | 0.9 |

## Most time consuming parts of the generated page by an edit of Direction

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.02 |
| set innerHTML | html | 10.00 | 0.90 |
| groupOf | function | 288.00 | 0.52 |
| isChanged | function | 536.00 | 0.46 |
| fieldsWith | function | 8.00 | 0.36 |
| cellHtml | function | 56.00 | 0.35 |
| escapeHtml | function | 327.00 | 0.29 |
| bodyRow | function | 28.00 | 0.21 |
| txt | function | 172.00 | 0.20 |
| childrenOf | function | 108.00 | 0.19 |

## Most time consuming parts of the sample by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.99 |
| usedColumns | function | 2.00 | 0.83 |
| set innerHTML | html | 10.00 | 0.83 |
| groupOf | function | 288.00 | 0.38 |
| isChanged | function | 536.00 | 0.34 |
| fieldsWith | function | 8.00 | 0.27 |
| cellHtml | function | 48.00 | 0.22 |
| txt | function | 153.00 | 0.19 |
| escapeHtml | function | 302.00 | 0.19 |
| putBody | function | 2.00 | 0.17 |

## Measured fields of only one page (0)
