# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 66.00 | 55.20 |
| test call of the page load (ms) | 99.53 | 80.82 |
| test call of the edits (ms) | 439.29 | 488.18 |
| test call of the parts of an edit (ms) | 126.23 | 162.15 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 7.51 | 11.01 | 1.5 |
| Order rule | 5.38 | 9.62 | 1.8 |
| Direction | 6.12 | 8.60 | 1.4 |
| Row limit | 5.80 | 8.22 | 1.4 |
| Row verb | 6.82 | 7.54 | 1.1 |
| Empty rows | 5.61 | 7.43 | 1.3 |
| Frozen columns | 4.80 | 6.72 | 1.4 |
| Header label | 5.35 | 6.35 | 1.2 |
| Page size | 7.61 | 6.16 | 0.8 |
| Row label | 4.79 | 5.64 | 1.2 |
| mean | 5.98 | 7.73 | 1.3 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 2.89 |
| set innerHTML | html | 10.00 | 0.86 |
| cellHtml | function | 70.00 | 0.28 |
| groupOf | function | 288.00 | 0.27 |
| cellText | function | 70.00 | 0.25 |
| bodyRow | function | 28.00 | 0.25 |
| isChanged | function | 536.00 | 0.24 |
| txt | function | 171.00 | 0.19 |
| escapeHtml | function | 327.00 | 0.19 |
| paintTable | function | 2.00 | 0.18 |

## Most time consuming parts of the sample by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.69 |
| set innerHTML | html | 10.00 | 0.83 |
| groupOf | function | 288.67 | 0.27 |
| isChanged | function | 536.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.24 |
| escapeHtml | function | 303.33 | 0.20 |
| cellHtml | function | 48.00 | 0.17 |
| txt | function | 154.00 | 0.14 |
| bodyRow | function | 24.00 | 0.14 |
| childrenOf | function | 96.00 | 0.13 |

## Measured fields of only one page (0)
