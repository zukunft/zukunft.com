# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 63.84 | 37.00 |
| test call of the page load (ms) | 103.00 | 56.46 |
| test call of the edits (ms) | 404.35 | 379.75 |
| test call of the parts of an edit (ms) | 89.28 | 116.46 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.12 | 5.65 | 1.1 |
| Header label | 3.65 | 5.30 | 1.5 |
| Frozen columns | 3.69 | 4.51 | 1.2 |
| Order rule | 3.61 | 4.38 | 1.2 |
| Page size | 3.39 | 4.34 | 1.3 |
| Row verb | 3.65 | 4.30 | 1.2 |
| Row label | 3.72 | 4.14 | 1.1 |
| Direction | 3.63 | 4.04 | 1.1 |
| Row limit | 4.92 | 3.95 | 0.8 |
| Empty rows | 3.29 | 3.64 | 1.1 |
| mean | 3.87 | 4.43 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.37 |
| set innerHTML | html | 10.00 | 0.60 |
| groupOf | function | 288.67 | 0.26 |
| isChanged | function | 536.00 | 0.26 |
| fieldsWith | function | 8.00 | 0.21 |
| escapeHtml | function | 330.00 | 0.16 |
| cellHtml | function | 74.67 | 0.14 |
| txt | function | 172.67 | 0.13 |
| isYear | function | 333.33 | 0.10 |
| bodyRow | function | 28.00 | 0.10 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.12 |
| set innerHTML | html | 10.00 | 0.55 |
| groupOf | function | 288.67 | 0.23 |
| isChanged | function | 536.00 | 0.22 |
| fieldsWith | function | 8.00 | 0.19 |
| cellHtml | function | 80.00 | 0.17 |
| escapeHtml | function | 330.00 | 0.16 |
| paintTable | function | 2.00 | 0.11 |
| cellValue | function | 113.33 | 0.11 |
| txt | function | 170.00 | 0.09 |

## Measured fields of only one page (0)
