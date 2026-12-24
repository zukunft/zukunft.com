# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 61.16 | 89.72 |
| test call of the page load (ms) | 91.78 | 126.76 |
| test call of the edits (ms) | 415.17 | 521.29 |
| test call of the parts of an edit (ms) | 129.79 | 97.74 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 10.78 | 11.91 | 1.1 |
| Direction | 7.19 | 11.00 | 1.5 |
| Header label | 5.90 | 9.15 | 1.6 |
| Order rule | 8.09 | 9.07 | 1.1 |
| Frozen columns | 5.76 | 8.95 | 1.6 |
| Empty rows | 6.11 | 8.56 | 1.4 |
| Row limit | 8.26 | 8.42 | 1.0 |
| Row verb | 6.85 | 8.30 | 1.2 |
| Page size | 6.27 | 8.09 | 1.3 |
| Row label | 7.68 | 7.39 | 1.0 |
| mean | 7.29 | 9.08 | 1.2 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 3.02 |
| set innerHTML | html | 10.00 | 0.63 |
| isChanged | function | 536.00 | 0.33 |
| groupOf | function | 288.67 | 0.33 |
| escapeHtml | function | 330.00 | 0.20 |
| cellHtml | function | 74.67 | 0.20 |
| txt | function | 172.67 | 0.19 |
| fieldsWith | function | 8.00 | 0.17 |
| bodyRow | function | 28.00 | 0.15 |
| childrenOf | function | 158.67 | 0.12 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.50 |
| escapeHtml | function | 322.00 | 1.09 |
| set innerHTML | html | 10.00 | 0.95 |
| groupOf | function | 288.00 | 0.55 |
| isChanged | function | 536.00 | 0.33 |
| cellHtml | function | 72.00 | 0.28 |
| paintTexts | function | 2.00 | 0.28 |
| txt | function | 165.00 | 0.27 |
| fieldsWith | function | 8.00 | 0.22 |
| numberHtml | function | 56.00 | 0.17 |

## Measured fields of only one page (0)
