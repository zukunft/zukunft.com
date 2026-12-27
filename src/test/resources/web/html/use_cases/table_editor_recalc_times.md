# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 68.06 | 49.86 |
| test call of the page load (ms) | 104.69 | 72.71 |
| test call of the edits (ms) | 394.32 | 512.85 |
| test call of the parts of an edit (ms) | 149.38 | 152.99 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Page size | 5.54 | 9.89 | 1.8 |
| Row label | 5.71 | 9.08 | 1.6 |
| Row limit | 4.94 | 8.79 | 1.8 |
| Level shown | 9.76 | 8.37 | 0.9 |
| Order rule | 5.71 | 7.69 | 1.3 |
| Row verb | 5.47 | 7.29 | 1.3 |
| Direction | 5.25 | 6.97 | 1.3 |
| Header label | 7.41 | 6.77 | 0.9 |
| Empty rows | 5.02 | 6.44 | 1.3 |
| Frozen columns | 6.35 | 5.92 | 0.9 |
| mean | 6.12 | 7.72 | 1.3 |

## Most time consuming parts of the generated page by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.48 |
| set innerHTML | html | 10.00 | 1.05 |
| groupOf | function | 288.00 | 0.55 |
| isChanged | function | 536.00 | 0.35 |
| fieldsWith | function | 8.00 | 0.33 |
| cellHtml | function | 56.00 | 0.26 |
| txt | function | 170.00 | 0.25 |
| escapeHtml | function | 323.00 | 0.25 |
| paintTable | function | 2.00 | 0.21 |
| cellValue | function | 76.00 | 0.19 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 3.29 |
| set innerHTML | html | 10.00 | 0.87 |
| isChanged | function | 536.00 | 0.34 |
| groupOf | function | 288.67 | 0.30 |
| escapeHtml | function | 330.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.23 |
| txt | function | 170.00 | 0.23 |
| cellHtml | function | 80.00 | 0.22 |
| childrenOf | function | 164.00 | 0.16 |
| paintTable | function | 2.00 | 0.14 |

## Measured fields of only one page (0)
