# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 38.68 | 32.06 |
| test call of the page load (ms) | 65.29 | 45.39 |
| test call of the edits (ms) | 373.48 | 388.98 |
| test call of the parts of an edit (ms) | 78.24 | 95.41 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 4.70 | 4.67 | 1.0 |
| Header label | 3.11 | 4.35 | 1.4 |
| Frozen columns | 3.38 | 3.84 | 1.1 |
| Order rule | 3.70 | 3.83 | 1.0 |
| Row verb | 3.24 | 3.65 | 1.1 |
| Row label | 3.03 | 3.54 | 1.2 |
| Empty rows | 3.15 | 3.49 | 1.1 |
| Page size | 3.71 | 3.36 | 0.9 |
| Row limit | 2.82 | 3.33 | 1.2 |
| Direction | 3.04 | 3.29 | 1.1 |
| mean | 3.39 | 3.74 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.96 |
| set innerHTML | html | 10.00 | 0.61 |
| groupOf | function | 288.67 | 0.27 |
| cellHtml | function | 74.67 | 0.23 |
| isChanged | function | 536.00 | 0.23 |
| escapeHtml | function | 330.00 | 0.23 |
| fieldsWith | function | 8.00 | 0.13 |
| txt | function | 172.67 | 0.12 |
| yearValue | function | 126.67 | 0.11 |
| childrenOf | function | 158.67 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.70 |
| set innerHTML | html | 10.00 | 0.48 |
| isChanged | function | 536.00 | 0.19 |
| groupOf | function | 288.00 | 0.18 |
| escapeHtml | function | 322.00 | 0.12 |
| fieldsWith | function | 8.00 | 0.12 |
| putBody | function | 2.00 | 0.09 |
| cellHtml | function | 72.00 | 0.09 |
| numberHtml | function | 56.00 | 0.09 |
| isYear | function | 332.00 | 0.09 |

## Measured fields of only one page (0)
