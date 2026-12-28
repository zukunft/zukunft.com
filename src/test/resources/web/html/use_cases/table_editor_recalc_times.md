# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 45.14 | 41.20 |
| test call of the page load (ms) | 62.77 | 53.41 |
| test call of the edits (ms) | 366.14 | 385.32 |
| test call of the parts of an edit (ms) | 92.94 | 82.59 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row label | 3.90 | 6.01 | 1.5 |
| Level shown | 5.72 | 5.57 | 1.0 |
| Row verb | 5.52 | 5.38 | 1.0 |
| Header label | 4.52 | 5.20 | 1.1 |
| Order rule | 4.53 | 5.10 | 1.1 |
| Frozen columns | 4.64 | 5.08 | 1.1 |
| Row limit | 3.82 | 5.04 | 1.3 |
| Direction | 4.28 | 4.86 | 1.1 |
| Page size | 3.83 | 4.25 | 1.1 |
| Empty rows | 3.83 | 4.25 | 1.1 |
| mean | 4.46 | 5.07 | 1.1 |

## Most time consuming parts of the generated page by an edit of Row label

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.67 |
| set innerHTML | html | 10.00 | 0.51 |
| groupOf | function | 288.67 | 0.29 |
| isChanged | function | 536.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.23 |
| escapeHtml | function | 367.33 | 0.21 |
| cellHtml | function | 56.00 | 0.19 |
| putBody | function | 2.00 | 0.12 |
| bodyRow | function | 28.00 | 0.12 |
| txt | function | 174.00 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.23 |
| txt | function | 170.00 | 0.64 |
| set innerHTML | html | 10.00 | 0.54 |
| cellHtml | function | 80.00 | 0.27 |
| groupOf | function | 288.67 | 0.25 |
| isChanged | function | 536.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.21 |
| escapeHtml | function | 330.00 | 0.19 |
| bodyRow | function | 24.00 | 0.12 |
| cellValue | function | 113.33 | 0.11 |

## Measured fields of only one page (0)
