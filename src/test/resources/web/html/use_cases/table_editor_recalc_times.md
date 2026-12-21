# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 44.02 | 84.88 |
| test call of the page load (ms) | 63.58 | 116.95 |
| test call of the edits (ms) | 356.36 | 402.05 |
| test call of the parts of an edit (ms) | 147.95 | 93.98 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 7.71 | 7.11 | 0.9 |
| Header label | 5.34 | 6.67 | 1.2 |
| Order rule | 6.28 | 5.86 | 0.9 |
| Frozen columns | 5.71 | 5.81 | 1.0 |
| Direction | 5.98 | 5.71 | 1.0 |
| Page size | 5.39 | 5.70 | 1.1 |
| Row label | 5.36 | 5.61 | 1.0 |
| Empty rows | 6.07 | 5.55 | 0.9 |
| Row limit | 5.48 | 5.55 | 1.0 |
| Row verb | 5.48 | 5.52 | 1.0 |
| mean | 5.88 | 5.91 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.19 |
| set innerHTML | html | 10.00 | 0.81 |
| groupOf | function | 288.00 | 0.41 |
| isChanged | function | 536.00 | 0.36 |
| cellHtml | function | 70.00 | 0.30 |
| fieldsWith | function | 8.00 | 0.24 |
| txt | function | 171.00 | 0.16 |
| escapeHtml | function | 327.00 | 0.13 |
| bodyRow | function | 28.00 | 0.13 |
| labelHtml | function | 28.00 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 3.00 |
| set innerHTML | html | 10.00 | 0.60 |
| groupOf | function | 288.67 | 0.33 |
| isChanged | function | 536.00 | 0.33 |
| cellHtml | function | 80.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.21 |
| escapeHtml | function | 330.00 | 0.17 |
| cellText | function | 80.00 | 0.15 |
| childrenOf | function | 164.00 | 0.14 |
| bodyRow | function | 24.00 | 0.13 |

## Measured fields of only one page (0)
