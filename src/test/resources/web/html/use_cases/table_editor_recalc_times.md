# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 104.76 | 39.92 |
| test call of the page load (ms) | 124.31 | 66.83 |
| test call of the edits (ms) | 440.91 | 361.85 |
| test call of the parts of an edit (ms) | 103.10 | 91.58 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 7.25 | 6.84 | 0.9 |
| Order rule | 5.39 | 6.09 | 1.1 |
| Frozen columns | 5.10 | 5.39 | 1.1 |
| Header label | 4.96 | 5.33 | 1.1 |
| Row limit | 4.70 | 5.26 | 1.1 |
| Direction | 4.76 | 5.19 | 1.1 |
| Page size | 4.47 | 5.19 | 1.2 |
| Row verb | 5.39 | 5.13 | 1.0 |
| Row label | 4.77 | 5.13 | 1.1 |
| Empty rows | 4.55 | 5.12 | 1.1 |
| mean | 5.13 | 5.47 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.58 |
| set innerHTML | html | 10.00 | 0.56 |
| isChanged | function | 536.00 | 0.31 |
| groupOf | function | 288.67 | 0.25 |
| escapeHtml | function | 330.00 | 0.22 |
| cellHtml | function | 74.67 | 0.17 |
| fieldsWith | function | 8.00 | 0.17 |
| txt | function | 172.67 | 0.12 |
| cellsHtml | function | 30.00 | 0.11 |
| yearValue | function | 126.67 | 0.10 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.77 |
| set innerHTML | html | 10.00 | 0.55 |
| isChanged | function | 536.00 | 0.29 |
| groupOf | function | 288.67 | 0.28 |
| cellHtml | function | 80.00 | 0.26 |
| escapeHtml | function | 330.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.23 |
| txt | function | 170.00 | 0.15 |
| childrenOf | function | 164.00 | 0.11 |
| yearValue | function | 136.00 | 0.11 |

## Measured fields of only one page (0)
