# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 34.50 | 28.36 |
| test call of the page load (ms) | 48.55 | 41.83 |
| test call of the edits (ms) | 342.02 | 348.00 |
| test call of the parts of an edit (ms) | 66.96 | 72.58 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 4.40 | 4.32 | 1.0 |
| Direction | 2.95 | 3.64 | 1.2 |
| Row label | 2.58 | 3.52 | 1.4 |
| Row limit | 2.95 | 3.49 | 1.2 |
| Row verb | 3.08 | 3.45 | 1.1 |
| Header label | 3.27 | 3.44 | 1.1 |
| Empty rows | 2.73 | 3.29 | 1.2 |
| Order rule | 3.62 | 3.25 | 0.9 |
| Page size | 2.64 | 3.25 | 1.2 |
| Frozen columns | 3.31 | 3.23 | 1.0 |
| mean | 3.15 | 3.49 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 1.76 |
| set innerHTML | html | 10.00 | 0.43 |
| groupOf | function | 288.00 | 0.23 |
| isChanged | function | 536.00 | 0.19 |
| cellHtml | function | 70.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.11 |
| escapeHtml | function | 327.00 | 0.10 |
| numberHtml | function | 56.00 | 0.09 |
| cellsHtml | function | 30.00 | 0.08 |
| bodyRow | function | 28.00 | 0.07 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.51 |
| set innerHTML | html | 10.00 | 0.38 |
| groupOf | function | 288.00 | 0.18 |
| isChanged | function | 536.00 | 0.14 |
| cellHtml | function | 72.00 | 0.11 |
| fieldsWith | function | 8.00 | 0.10 |
| escapeHtml | function | 322.00 | 0.10 |
| bodyRow | function | 24.00 | 0.09 |
| cellValue | function | 102.00 | 0.08 |
| numberHtml | function | 56.00 | 0.07 |

## Measured fields of only one page (0)
