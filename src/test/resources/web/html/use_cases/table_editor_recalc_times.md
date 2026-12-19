# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 88.24 | 54.14 |
| test call of the page load (ms) | 148.87 | 94.84 |
| test call of the edits (ms) | 402.19 | 475.26 |
| test call of the parts of an edit (ms) | 115.08 | 117.55 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Page size | 5.92 | 12.35 | 2.1 |
| Level shown | 9.05 | 9.07 | 1.0 |
| Empty rows | 5.98 | 9.02 | 1.5 |
| Row limit | 7.25 | 8.58 | 1.2 |
| Direction | 6.49 | 8.43 | 1.3 |
| Row verb | 6.25 | 8.37 | 1.3 |
| Order rule | 6.75 | 8.13 | 1.2 |
| Header label | 6.89 | 7.91 | 1.1 |
| Row label | 6.08 | 7.84 | 1.3 |
| Frozen columns | 7.01 | 7.37 | 1.1 |
| mean | 6.77 | 8.71 | 1.3 |

## Most time consuming parts of the generated page by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 5.52 |
| set innerHTML | html | 10.00 | 0.87 |
| groupOf | function | 288.00 | 0.48 |
| isChanged | function | 536.00 | 0.29 |
| fieldsWith | function | 8.00 | 0.27 |
| cellHtml | function | 56.00 | 0.23 |
| txt | function | 170.00 | 0.23 |
| escapeHtml | function | 323.00 | 0.19 |
| cellsHtml | function | 30.00 | 0.16 |
| bodyRow | function | 28.00 | 0.15 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.34 |
| set innerHTML | html | 10.00 | 0.87 |
| groupOf | function | 288.00 | 0.47 |
| isChanged | function | 536.00 | 0.37 |
| cellHtml | function | 72.00 | 0.32 |
| escapeHtml | function | 322.00 | 0.22 |
| txt | function | 165.00 | 0.21 |
| fieldsWith | function | 8.00 | 0.20 |
| numberHtml | function | 56.00 | 0.16 |
| childrenOf | function | 147.00 | 0.14 |

## Measured fields of only one page (0)
