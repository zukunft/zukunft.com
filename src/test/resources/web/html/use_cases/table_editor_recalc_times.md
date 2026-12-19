# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 40.06 | 39.70 |
| test call of the page load (ms) | 51.93 | 58.64 |
| test call of the edits (ms) | 378.56 | 373.89 |
| test call of the parts of an edit (ms) | 101.02 | 91.01 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 7.60 | 6.99 | 0.9 |
| Order rule | 5.91 | 6.27 | 1.1 |
| Header label | 6.03 | 5.43 | 0.9 |
| Frozen columns | 5.61 | 5.39 | 1.0 |
| Row limit | 5.23 | 5.34 | 1.0 |
| Empty rows | 5.10 | 5.34 | 1.0 |
| Direction | 5.18 | 5.31 | 1.0 |
| Page size | 5.12 | 5.25 | 1.0 |
| Row verb | 5.23 | 5.22 | 1.0 |
| Row label | 5.26 | 5.22 | 1.0 |
| mean | 5.63 | 5.58 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.88 |
| set innerHTML | html | 10.00 | 0.65 |
| groupOf | function | 288.67 | 0.30 |
| isChanged | function | 536.00 | 0.25 |
| cellHtml | function | 74.67 | 0.23 |
| escapeHtml | function | 330.00 | 0.21 |
| fieldsWith | function | 8.00 | 0.20 |
| bodyRow | function | 28.00 | 0.15 |
| txt | function | 172.67 | 0.13 |
| cellValue | function | 101.33 | 0.10 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 3.01 |
| set innerHTML | html | 10.00 | 0.66 |
| groupOf | function | 288.67 | 0.36 |
| isChanged | function | 536.00 | 0.27 |
| escapeHtml | function | 330.00 | 0.27 |
| cellHtml | function | 80.00 | 0.26 |
| fieldsWith | function | 8.00 | 0.25 |
| txt | function | 170.00 | 0.19 |
| cellValue | function | 113.33 | 0.12 |
| cellsHtml | function | 26.00 | 0.11 |

## Measured fields of only one page (0)
