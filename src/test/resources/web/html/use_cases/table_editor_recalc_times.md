# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 33.62 | 30.62 |
| test call of the page load (ms) | 47.67 | 43.02 |
| test call of the edits (ms) | 378.80 | 372.41 |
| test call of the parts of an edit (ms) | 79.72 | 78.36 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 4.30 | 3.97 | 0.9 |
| Page size | 2.67 | 3.00 | 1.1 |
| Order rule | 2.83 | 2.98 | 1.1 |
| Header label | 2.90 | 2.96 | 1.0 |
| Empty rows | 2.60 | 2.96 | 1.1 |
| Frozen columns | 2.86 | 2.95 | 1.0 |
| Row verb | 3.00 | 2.94 | 1.0 |
| Row label | 2.76 | 2.90 | 1.1 |
| Row limit | 2.78 | 2.89 | 1.0 |
| Direction | 2.50 | 2.87 | 1.2 |
| mean | 2.92 | 3.04 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 1.53 |
| groupOf | function | 288.00 | 0.48 |
| set innerHTML | html | 10.00 | 0.36 |
| isChanged | function | 536.00 | 0.18 |
| cellHtml | function | 70.00 | 0.16 |
| escapeHtml | function | 327.00 | 0.14 |
| fieldsWith | function | 8.00 | 0.08 |
| paintTable | function | 2.00 | 0.08 |
| txt | function | 171.00 | 0.08 |
| cellText | function | 70.00 | 0.07 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 149.60 | 1.40 |
| set innerHTML | html | 10.00 | 0.34 |
| isChanged | function | 536.00 | 0.17 |
| fieldsWith | function | 8.00 | 0.13 |
| cellHtml | function | 76.80 | 0.13 |
| groupOf | function | 288.40 | 0.12 |
| escapeHtml | function | 326.80 | 0.11 |
| bodyRow | function | 24.00 | 0.08 |
| numberHtml | function | 58.40 | 0.06 |
| cellsHtml | function | 26.00 | 0.06 |

## Measured fields of only one page (0)
