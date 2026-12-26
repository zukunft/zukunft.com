# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 44.16 | 41.46 |
| test call of the page load (ms) | 63.21 | 70.16 |
| test call of the edits (ms) | 410.14 | 523.86 |
| test call of the parts of an edit (ms) | 94.32 | 348.38 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 6.71 | 8.31 | 1.2 |
| Row label | 4.54 | 8.16 | 1.8 |
| Header label | 4.69 | 6.40 | 1.4 |
| Empty rows | 4.36 | 6.38 | 1.5 |
| Order rule | 5.05 | 6.30 | 1.2 |
| Row verb | 4.48 | 6.24 | 1.4 |
| Frozen columns | 5.15 | 6.21 | 1.2 |
| Direction | 4.68 | 6.11 | 1.3 |
| Row limit | 4.59 | 5.65 | 1.2 |
| Page size | 4.36 | 5.01 | 1.1 |
| mean | 4.86 | 6.48 | 1.3 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| numberFormat | function | 174.00 | 9.68 |
| fmtNumber | function | 174.00 | 5.36 |
| walk | function | 8.00 | 4.76 |
| pushHistory | function | 2.00 | 3.00 |
| set innerHTML | html | 10.00 | 1.06 |
| groupOf | function | 290.00 | 0.48 |
| isChanged | function | 536.00 | 0.38 |
| fieldsWith | function | 8.00 | 0.34 |
| escapeHtml | function | 336.00 | 0.32 |
| txt | function | 176.00 | 0.30 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.85 |
| set innerHTML | html | 10.00 | 0.58 |
| groupOf | function | 288.67 | 0.32 |
| isChanged | function | 536.00 | 0.23 |
| cellHtml | function | 80.00 | 0.23 |
| fieldsWith | function | 8.00 | 0.21 |
| escapeHtml | function | 330.00 | 0.19 |
| txt | function | 170.00 | 0.15 |
| childrenOf | function | 164.00 | 0.14 |
| numberHtml | function | 60.00 | 0.10 |

## Measured fields of only one page (0)
