# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 44.36 | 75.74 |
| test call of the page load (ms) | 67.04 | 108.58 |
| test call of the edits (ms) | 383.36 | 401.42 |
| test call of the parts of an edit (ms) | 109.24 | 95.56 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Empty rows | 4.18 | 8.62 | 2.1 |
| Row label | 4.50 | 7.80 | 1.7 |
| Row verb | 3.88 | 6.31 | 1.6 |
| Level shown | 5.70 | 5.41 | 0.9 |
| Order rule | 4.58 | 4.70 | 1.0 |
| Page size | 3.81 | 4.51 | 1.2 |
| Direction | 5.94 | 4.35 | 0.7 |
| Row limit | 4.40 | 4.28 | 1.0 |
| Frozen columns | 4.09 | 3.88 | 0.9 |
| Header label | 4.09 | 3.40 | 0.8 |
| mean | 4.52 | 5.32 | 1.2 |

## Most time consuming parts of the generated page by an edit of Empty rows

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.39 |
| set innerHTML | html | 10.00 | 0.43 |
| isChanged | function | 536.00 | 0.22 |
| groupOf | function | 288.00 | 0.17 |
| fieldsWith | function | 8.00 | 0.11 |
| escapeHtml | function | 327.00 | 0.11 |
| bodyRow | function | 28.00 | 0.09 |
| cellHtml | function | 56.00 | 0.08 |
| txt | function | 172.00 | 0.08 |
| cellText | function | 56.00 | 0.07 |

## Most time consuming parts of the sample by an edit of Direction

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.35 |
| set innerHTML | html | 10.00 | 0.70 |
| isChanged | function | 536.00 | 0.31 |
| groupOf | function | 288.67 | 0.23 |
| fieldsWith | function | 8.00 | 0.19 |
| escapeHtml | function | 308.67 | 0.19 |
| bodyRow | function | 24.00 | 0.15 |
| cellHtml | function | 48.00 | 0.13 |
| txt | function | 156.67 | 0.11 |
| paintTable | function | 2.00 | 0.10 |

## Measured fields of only one page (0)
