# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 42.90 | 40.54 |
| test call of the page load (ms) | 61.60 | 65.95 |
| test call of the edits (ms) | 376.19 | 364.96 |
| test call of the parts of an edit (ms) | 86.23 | 89.80 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 8.37 | 7.05 | 0.8 |
| Order rule | 6.97 | 6.03 | 0.9 |
| Empty rows | 5.02 | 6.03 | 1.2 |
| Frozen columns | 6.29 | 6.02 | 1.0 |
| Direction | 5.84 | 5.94 | 1.0 |
| Row verb | 5.99 | 5.93 | 1.0 |
| Page size | 4.99 | 5.88 | 1.2 |
| Header label | 6.31 | 5.87 | 0.9 |
| Row limit | 5.32 | 5.80 | 1.1 |
| Row label | 5.04 | 5.63 | 1.1 |
| mean | 6.01 | 6.02 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.87 |
| set innerHTML | html | 10.00 | 0.58 |
| groupOf | function | 288.67 | 0.33 |
| isChanged | function | 536.00 | 0.23 |
| fieldsWith | function | 8.00 | 0.20 |
| escapeHtml | function | 330.00 | 0.17 |
| cellHtml | function | 74.67 | 0.16 |
| txt | function | 172.67 | 0.16 |
| bodyRow | function | 28.00 | 0.11 |
| cellsHtml | function | 30.00 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.75 |
| set innerHTML | html | 10.00 | 0.63 |
| groupOf | function | 288.67 | 0.27 |
| isChanged | function | 536.00 | 0.23 |
| cellHtml | function | 80.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.19 |
| escapeHtml | function | 330.00 | 0.16 |
| txt | function | 170.00 | 0.15 |
| cellValue | function | 113.33 | 0.11 |
| paintTable | function | 2.00 | 0.11 |

## Measured fields of only one page (0)
