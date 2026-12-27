# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 47.90 | 39.82 |
| test call of the page load (ms) | 69.37 | 65.44 |
| test call of the edits (ms) | 526.79 | 384.60 |
| test call of the parts of an edit (ms) | 96.87 | 98.55 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Order rule | 5.37 | 9.24 | 1.7 |
| Row limit | 4.71 | 8.54 | 1.8 |
| Level shown | 7.27 | 7.27 | 1.0 |
| Row verb | 5.31 | 6.16 | 1.2 |
| Header label | 5.03 | 5.97 | 1.2 |
| Frozen columns | 5.22 | 5.93 | 1.1 |
| Row label | 4.79 | 5.69 | 1.2 |
| Direction | 4.84 | 5.37 | 1.1 |
| Page size | 4.71 | 5.22 | 1.1 |
| Empty rows | 4.68 | 5.20 | 1.1 |
| mean | 5.19 | 6.46 | 1.2 |

## Most time consuming parts of the generated page by an edit of Order rule

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.59 |
| set innerHTML | html | 10.00 | 0.69 |
| groupOf | function | 288.67 | 0.39 |
| isChanged | function | 536.00 | 0.33 |
| fieldsWith | function | 8.00 | 0.21 |
| escapeHtml | function | 330.00 | 0.19 |
| cellHtml | function | 56.00 | 0.18 |
| txt | function | 174.00 | 0.17 |
| bodyRow | function | 28.00 | 0.16 |
| numberHtml | function | 56.00 | 0.12 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.66 |
| set innerHTML | html | 10.00 | 0.54 |
| groupOf | function | 288.67 | 0.37 |
| isChanged | function | 536.00 | 0.30 |
| cellHtml | function | 80.00 | 0.29 |
| escapeHtml | function | 330.00 | 0.21 |
| txt | function | 170.00 | 0.17 |
| fieldsWith | function | 8.00 | 0.17 |
| childrenOf | function | 164.00 | 0.14 |
| bodyRow | function | 24.00 | 0.14 |

## Measured fields of only one page (0)
