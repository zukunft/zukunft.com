# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 38.04 | 41.76 |
| test call of the page load (ms) | 60.54 | 57.18 |
| test call of the edits (ms) | 346.62 | 396.18 |
| test call of the parts of an edit (ms) | 134.02 | 77.70 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row limit | 3.23 | 4.72 | 1.5 |
| Level shown | 5.59 | 4.62 | 0.8 |
| Row label | 3.07 | 4.44 | 1.4 |
| Direction | 3.73 | 4.21 | 1.1 |
| Order rule | 4.33 | 4.08 | 0.9 |
| Frozen columns | 4.36 | 3.73 | 0.9 |
| Empty rows | 3.38 | 3.72 | 1.1 |
| Page size | 3.17 | 3.66 | 1.2 |
| Header label | 4.06 | 3.65 | 0.9 |
| Row verb | 3.69 | 3.46 | 0.9 |
| mean | 3.86 | 4.03 | 1.0 |

## Most time consuming parts of the generated page by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.59 |
| set innerHTML | html | 10.00 | 0.45 |
| isChanged | function | 536.00 | 0.23 |
| groupOf | function | 288.00 | 0.21 |
| escapeHtml | function | 323.00 | 0.15 |
| cellHtml | function | 56.00 | 0.14 |
| fieldsWith | function | 8.00 | 0.13 |
| bodyRow | function | 28.00 | 0.10 |
| txt | function | 170.00 | 0.10 |
| numberHtml | function | 56.00 | 0.09 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.05 |
| set innerHTML | html | 10.00 | 0.49 |
| groupOf | function | 288.67 | 0.29 |
| isChanged | function | 536.00 | 0.22 |
| cellHtml | function | 80.00 | 0.17 |
| escapeHtml | function | 330.00 | 0.13 |
| cellValue | function | 113.33 | 0.13 |
| fieldsWith | function | 8.00 | 0.13 |
| txt | function | 170.00 | 0.11 |
| cellsHtml | function | 26.00 | 0.10 |

## Measured fields of only one page (0)
