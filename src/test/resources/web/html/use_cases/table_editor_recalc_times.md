# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 95.32 | 78.08 |
| test call of the page load (ms) | 142.47 | 114.00 |
| test call of the edits (ms) | 468.38 | 490.14 |
| test call of the parts of an edit (ms) | 126.68 | 180.05 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Empty rows | 6.81 | 21.98 | 3.2 |
| Row label | 8.88 | 14.81 | 1.7 |
| Direction | 7.91 | 12.27 | 1.6 |
| Level shown | 10.71 | 11.52 | 1.1 |
| Row limit | 6.92 | 10.86 | 1.6 |
| Page size | 7.30 | 10.46 | 1.4 |
| Row verb | 10.03 | 10.08 | 1.0 |
| Order rule | 10.91 | 9.07 | 0.8 |
| Frozen columns | 8.55 | 8.54 | 1.0 |
| Header label | 7.66 | 8.21 | 1.1 |
| mean | 8.57 | 11.78 | 1.4 |

## Most time consuming parts of the generated page by an edit of Empty rows

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.38 |
| controlsHtml | function | 2.00 | 2.81 |
| set innerHTML | html | 10.00 | 0.89 |
| isChanged | function | 536.00 | 0.42 |
| groupOf | function | 288.00 | 0.36 |
| cellHtml | function | 56.00 | 0.29 |
| escapeHtml | function | 327.00 | 0.29 |
| fieldsWith | function | 8.00 | 0.26 |
| txt | function | 172.00 | 0.19 |
| childrenOf | function | 122.00 | 0.17 |

## Most time consuming parts of the sample by an edit of Order rule

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 2.24 |
| set innerHTML | html | 10.00 | 0.79 |
| isChanged | function | 536.00 | 0.36 |
| groupOf | function | 288.00 | 0.34 |
| fieldsWith | function | 8.00 | 0.27 |
| cellHtml | function | 48.00 | 0.22 |
| escapeHtml | function | 306.00 | 0.21 |
| txt | function | 155.00 | 0.17 |
| bodyRow | function | 24.00 | 0.16 |
| paintTable | function | 2.00 | 0.14 |

## Measured fields of only one page (0)
