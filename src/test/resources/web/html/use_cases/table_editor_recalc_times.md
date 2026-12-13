# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 35.00 | 44.94 |
| test call of the page load (ms) | 56.30 | 72.27 |
| test call of the edits (ms) | 341.43 | 355.30 |
| test call of the parts of an edit (ms) | 117.69 | 73.00 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.11 | 4.94 | 1.0 |
| Order rule | 4.11 | 4.74 | 1.2 |
| Frozen columns | 4.02 | 4.23 | 1.1 |
| Header label | 4.00 | 4.14 | 1.0 |
| Row limit | 3.41 | 3.98 | 1.2 |
| Direction | 3.60 | 3.84 | 1.1 |
| Row verb | 3.62 | 3.71 | 1.0 |
| Page size | 3.53 | 3.58 | 1.0 |
| Row label | 3.56 | 3.57 | 1.0 |
| Empty rows | 3.44 | 3.42 | 1.0 |
| mean | 3.84 | 4.02 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 1.73 |
| set innerHTML | html | 10.00 | 0.42 |
| groupOf | function | 288.00 | 0.18 |
| isChanged | function | 536.00 | 0.18 |
| cellHtml | function | 70.00 | 0.15 |
| fieldsWith | function | 8.00 | 0.14 |
| escapeHtml | function | 327.00 | 0.14 |
| cellsHtml | function | 30.00 | 0.07 |
| putBody | function | 2.00 | 0.07 |
| yearValue | function | 114.00 | 0.07 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.09 |
| set innerHTML | html | 10.00 | 0.46 |
| cellsHtml | function | 26.00 | 0.41 |
| groupOf | function | 288.67 | 0.23 |
| cellHtml | function | 80.00 | 0.21 |
| isChanged | function | 536.00 | 0.17 |
| escapeHtml | function | 330.00 | 0.13 |
| txt | function | 170.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.11 |
| cellText | function | 80.00 | 0.10 |

## Measured fields of only one page (0)
