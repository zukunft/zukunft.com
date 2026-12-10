# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 42.24 | 35.12 |
| test call of the page load (ms) | 57.09 | 47.89 |
| test call of the edits (ms) | 343.48 | 354.82 |
| test call of the parts of an edit (ms) | 80.60 | 77.57 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.43 | 4.74 | 0.9 |
| Row limit | 5.57 | 4.32 | 0.8 |
| Direction | 4.57 | 4.28 | 0.9 |
| Order rule | 3.56 | 4.10 | 1.2 |
| Frozen columns | 3.33 | 4.02 | 1.2 |
| Header label | 3.47 | 4.00 | 1.2 |
| Row verb | 4.01 | 3.57 | 0.9 |
| Row label | 3.17 | 3.57 | 1.1 |
| Empty rows | 3.61 | 3.50 | 1.0 |
| Page size | 3.22 | 3.09 | 1.0 |
| mean | 4.00 | 3.92 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 1.65 |
| bodyRow | function | 28.00 | 0.75 |
| set innerHTML | html | 10.00 | 0.45 |
| groupOf | function | 288.67 | 0.23 |
| cellHtml | function | 74.67 | 0.16 |
| isChanged | function | 536.00 | 0.16 |
| fieldsWith | function | 8.00 | 0.10 |
| txt | function | 172.67 | 0.09 |
| childrenOf | function | 158.67 | 0.09 |
| escapeHtml | function | 330.00 | 0.09 |

## Most time consuming parts of the sample by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.11 |
| set innerHTML | html | 10.00 | 0.37 |
| groupOf | function | 288.40 | 0.18 |
| isChanged | function | 536.00 | 0.16 |
| escapeHtml | function | 302.80 | 0.10 |
| fieldsWith | function | 8.00 | 0.10 |
| cellHtml | function | 48.00 | 0.09 |
| childrenOf | function | 96.00 | 0.06 |
| txt | function | 153.60 | 0.06 |
| bodyRow | function | 24.00 | 0.06 |

## Measured fields of only one page (0)
