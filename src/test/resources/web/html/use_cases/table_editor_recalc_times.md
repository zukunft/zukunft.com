# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 134.66 | 85.42 |
| test call of the page load (ms) | 205.05 | 113.87 |
| test call of the edits (ms) | 623.32 | 503.33 |
| test call of the parts of an edit (ms) | 172.58 | 189.95 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row label | 11.10 | 16.42 | 1.5 |
| Frozen columns | 8.07 | 14.73 | 1.8 |
| Level shown | 35.04 | 13.34 | 0.4 |
| Direction | 6.99 | 12.46 | 1.8 |
| Header label | 11.08 | 12.05 | 1.1 |
| Row limit | 20.44 | 8.79 | 0.4 |
| Order rule | 8.12 | 8.65 | 1.1 |
| Empty rows | 7.61 | 8.54 | 1.1 |
| Row verb | 11.85 | 7.74 | 0.7 |
| Page size | 9.09 | 7.69 | 0.8 |
| mean | 12.94 | 11.04 | 0.9 |

## Most time consuming parts of the generated page by an edit of Row label

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.69 |
| set innerHTML | html | 10.00 | 0.86 |
| isChanged | function | 536.00 | 0.33 |
| groupOf | function | 288.00 | 0.32 |
| escapeHtml | function | 355.00 | 0.26 |
| cellHtml | function | 56.00 | 0.24 |
| fieldsWith | function | 8.00 | 0.21 |
| txt | function | 172.00 | 0.19 |
| putBody | function | 2.00 | 0.17 |
| bodyRow | function | 28.00 | 0.14 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 188.00 | 5.46 |
| parseList | function | 20.00 | 4.84 |
| set innerHTML | html | 10.00 | 1.10 |
| groupOf | function | 290.00 | 0.62 |
| cellHtml | function | 96.00 | 0.46 |
| escapeHtml | function | 346.00 | 0.42 |
| isChanged | function | 536.00 | 0.34 |
| fieldsWith | function | 8.00 | 0.34 |
| childrenOf | function | 198.00 | 0.34 |
| txt | function | 180.00 | 0.32 |

## Measured fields of only one page (0)
