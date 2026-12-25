# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 112.00 | 122.68 |
| test call of the page load (ms) | 182.92 | 276.96 |
| test call of the edits (ms) | 686.61 | 750.91 |
| test call of the parts of an edit (ms) | 479.10 | 245.63 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Empty rows | 8.02 | 40.02 | 5.0 |
| Order rule | 8.14 | 21.75 | 2.7 |
| Page size | 7.15 | 21.70 | 3.0 |
| Level shown | 28.64 | 12.61 | 0.4 |
| Row limit | 7.94 | 10.81 | 1.4 |
| Direction | 23.66 | 9.76 | 0.4 |
| Frozen columns | 8.79 | 9.71 | 1.1 |
| Row verb | 7.67 | 8.27 | 1.1 |
| Row label | 23.76 | 7.97 | 0.3 |
| Header label | 7.93 | 7.85 | 1.0 |
| mean | 13.17 | 15.04 | 1.1 |

## Most time consuming parts of the generated page by an edit of Empty rows

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fieldsWith | function | 8.00 | 16.72 |
| fmtNumber | function | 116.00 | 11.28 |
| paintJson | function | 2.00 | 5.80 |
| showLevelColumn | function | 32.00 | 3.86 |
| groupOf | function | 290.00 | 1.96 |
| set innerHTML | html | 10.00 | 0.80 |
| escapeHtml | function | 336.00 | 0.38 |
| isChanged | function | 536.00 | 0.36 |
| bodyRow | function | 28.00 | 0.26 |
| cellHtml | function | 56.00 | 0.24 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 188.00 | 19.00 |
| txt | function | 180.00 | 9.34 |
| cellHtml | function | 96.00 | 7.06 |
| bodyRow | function | 24.00 | 3.76 |
| cellValue | function | 136.00 | 1.10 |
| set innerHTML | html | 10.00 | 0.98 |
| cellText | function | 96.00 | 0.66 |
| childrenOf | function | 198.00 | 0.62 |
| yearValue | function | 170.00 | 0.60 |
| isYear | function | 436.00 | 0.54 |

## Measured fields of only one page (0)
