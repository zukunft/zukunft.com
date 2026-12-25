# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 49.96 | 43.90 |
| test call of the page load (ms) | 84.30 | 75.53 |
| test call of the edits (ms) | 419.83 | 381.04 |
| test call of the parts of an edit (ms) | 94.53 | 90.85 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 7.71 | 7.97 | 1.0 |
| Row limit | 5.81 | 7.23 | 1.2 |
| Direction | 5.53 | 6.64 | 1.2 |
| Page size | 6.20 | 6.57 | 1.1 |
| Frozen columns | 5.73 | 6.35 | 1.1 |
| Empty rows | 6.17 | 6.32 | 1.0 |
| Order rule | 5.75 | 6.29 | 1.1 |
| Header label | 5.57 | 6.23 | 1.1 |
| Row label | 5.27 | 6.23 | 1.2 |
| Row verb | 5.58 | 5.98 | 1.1 |
| mean | 5.93 | 6.58 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.87 |
| set innerHTML | html | 10.00 | 0.60 |
| isChanged | function | 536.00 | 0.28 |
| groupOf | function | 288.67 | 0.28 |
| fieldsWith | function | 8.00 | 0.23 |
| escapeHtml | function | 330.00 | 0.22 |
| cellHtml | function | 74.67 | 0.17 |
| txt | function | 172.67 | 0.15 |
| numberHtml | function | 56.00 | 0.13 |
| cellValue | function | 101.33 | 0.13 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 3.15 |
| set innerHTML | html | 10.00 | 0.68 |
| groupOf | function | 288.67 | 0.39 |
| isChanged | function | 536.00 | 0.31 |
| escapeHtml | function | 330.00 | 0.23 |
| cellHtml | function | 80.00 | 0.21 |
| txt | function | 170.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.15 |
| childrenOf | function | 164.00 | 0.15 |
| bodyRow | function | 24.00 | 0.13 |

## Measured fields of only one page (0)
