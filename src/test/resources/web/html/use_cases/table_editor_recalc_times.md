# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 38.78 | 34.62 |
| test call of the page load (ms) | 65.68 | 46.89 |
| test call of the edits (ms) | 352.90 | 361.18 |
| test call of the parts of an edit (ms) | 71.59 | 71.12 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row limit | 2.81 | 4.26 | 1.5 |
| Level shown | 5.04 | 3.90 | 0.8 |
| Row verb | 2.96 | 3.86 | 1.3 |
| Direction | 3.05 | 3.64 | 1.2 |
| Header label | 3.19 | 3.52 | 1.1 |
| Order rule | 3.04 | 3.52 | 1.2 |
| Frozen columns | 2.99 | 3.41 | 1.1 |
| Empty rows | 2.93 | 3.39 | 1.2 |
| Page size | 2.79 | 3.34 | 1.2 |
| Row label | 2.78 | 3.30 | 1.2 |
| mean | 3.16 | 3.61 | 1.1 |

## Most time consuming parts of the generated page by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.34 |
| set innerHTML | html | 10.00 | 0.43 |
| isChanged | function | 536.00 | 0.18 |
| fieldsWith | function | 8.00 | 0.15 |
| escapeHtml | function | 323.00 | 0.13 |
| groupOf | function | 288.00 | 0.13 |
| cellHtml | function | 56.00 | 0.10 |
| cellsHtml | function | 30.00 | 0.08 |
| yearValue | function | 76.00 | 0.06 |
| txt | function | 170.00 | 0.06 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.53 |
| set innerHTML | html | 10.00 | 0.45 |
| groupOf | function | 288.00 | 0.20 |
| isChanged | function | 536.00 | 0.19 |
| cellHtml | function | 72.00 | 0.13 |
| escapeHtml | function | 322.00 | 0.12 |
| fieldsWith | function | 8.00 | 0.12 |
| bodyRow | function | 24.00 | 0.10 |
| txt | function | 165.00 | 0.09 |
| yearValue | function | 119.00 | 0.09 |

## Measured fields of only one page (0)
