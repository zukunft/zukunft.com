# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 53.90 | 45.74 |
| test call of the page load (ms) | 79.03 | 63.16 |
| test call of the edits (ms) | 478.14 | 382.09 |
| test call of the parts of an edit (ms) | 104.72 | 165.08 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row label | 4.89 | 8.07 | 1.7 |
| Level shown | 7.13 | 7.51 | 1.1 |
| Empty rows | 5.32 | 7.23 | 1.4 |
| Page size | 4.46 | 7.18 | 1.6 |
| Frozen columns | 7.27 | 6.00 | 0.8 |
| Direction | 4.68 | 5.96 | 1.3 |
| Order rule | 6.34 | 5.73 | 0.9 |
| Header label | 7.13 | 5.73 | 0.8 |
| Row limit | 5.98 | 5.50 | 0.9 |
| Row verb | 6.15 | 5.14 | 0.8 |
| mean | 5.94 | 6.41 | 1.1 |

## Most time consuming parts of the generated page by an edit of Row label

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 4.44 |
| set innerHTML | html | 10.00 | 1.09 |
| groupOf | function | 288.00 | 0.48 |
| isChanged | function | 536.00 | 0.40 |
| fieldsWith | function | 8.00 | 0.36 |
| escapeHtml | function | 355.00 | 0.34 |
| onFieldChange | function | 2.00 | 0.21 |
| cellHtml | function | 56.00 | 0.21 |
| childrenOf | function | 108.00 | 0.20 |
| bodyRow | function | 28.00 | 0.19 |

## Most time consuming parts of the sample by an edit of Frozen columns

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 2.32 |
| set innerHTML | html | 10.00 | 0.86 |
| isChanged | function | 536.00 | 0.45 |
| groupOf | function | 288.00 | 0.44 |
| fieldsWith | function | 8.00 | 0.38 |
| escapeHtml | function | 302.00 | 0.31 |
| cellHtml | function | 48.00 | 0.31 |
| txt | function | 153.00 | 0.23 |
| numberHtml | function | 44.00 | 0.18 |
| paintTable | function | 2.00 | 0.17 |

## Measured fields of only one page (0)
