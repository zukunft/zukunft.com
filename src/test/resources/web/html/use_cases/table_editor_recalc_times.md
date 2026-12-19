# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 53.04 | 117.60 |
| test call of the page load (ms) | 86.09 | 342.85 |
| test call of the edits (ms) | 584.54 | 627.92 |
| test call of the parts of an edit (ms) | 261.93 | 289.85 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Empty rows | 9.60 | 50.92 | 5.3 |
| Page size | 14.70 | 33.40 | 2.3 |
| Row limit | 8.56 | 22.78 | 2.7 |
| Row verb | 8.81 | 20.16 | 2.3 |
| Row label | 7.92 | 10.90 | 1.4 |
| Level shown | 13.41 | 10.54 | 0.8 |
| Direction | 10.10 | 10.39 | 1.0 |
| Header label | 12.52 | 10.28 | 0.8 |
| Frozen columns | 7.81 | 10.20 | 1.3 |
| Order rule | 7.72 | 8.73 | 1.1 |
| mean | 10.12 | 18.83 | 1.9 |

## Most time consuming parts of the generated page by an edit of Empty rows

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 8.90 |
| cellsHtml | function | 30.00 | 4.26 |
| set innerHTML | html | 10.00 | 1.10 |
| groupOf | function | 290.00 | 0.78 |
| isChanged | function | 536.00 | 0.54 |
| cellHtml | function | 56.00 | 0.40 |
| txt | function | 178.00 | 0.26 |
| childrenOf | function | 136.00 | 0.22 |
| rowOrder | function | 14.00 | 0.20 |
| bodyRow | function | 28.00 | 0.20 |

## Most time consuming parts of the sample by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| txtHtml | function | 82.00 | 30.84 |
| fmtNumber | function | 92.00 | 12.98 |
| confidenceLabel | function | 48.00 | 6.28 |
| set innerHTML | html | 10.00 | 0.94 |
| groupOf | function | 290.00 | 0.60 |
| isChanged | function | 536.00 | 0.36 |
| fieldsWith | function | 8.00 | 0.30 |
| escapeHtml | function | 306.00 | 0.24 |
| txt | function | 156.00 | 0.24 |
| childrenOf | function | 96.00 | 0.24 |

## Measured fields of only one page (0)
