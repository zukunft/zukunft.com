# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 62.26 | 69.76 |
| test call of the page load (ms) | 86.05 | 148.48 |
| test call of the edits (ms) | 464.36 | 409.21 |
| test call of the parts of an edit (ms) | 157.10 | 135.22 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row limit | 6.24 | 9.52 | 1.5 |
| Page size | 5.87 | 9.33 | 1.6 |
| Level shown | 10.76 | 8.36 | 0.8 |
| Empty rows | 5.89 | 7.72 | 1.3 |
| Row label | 6.22 | 7.22 | 1.2 |
| Order rule | 7.73 | 6.75 | 0.9 |
| Direction | 6.02 | 6.69 | 1.1 |
| Header label | 6.77 | 5.75 | 0.8 |
| Row verb | 6.13 | 5.73 | 0.9 |
| Frozen columns | 7.34 | 5.48 | 0.7 |
| mean | 6.90 | 7.26 | 1.1 |

## Most time consuming parts of the generated page by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.59 |
| set innerHTML | html | 10.00 | 0.79 |
| isChanged | function | 536.00 | 0.37 |
| escapeHtml | function | 324.67 | 0.23 |
| groupOf | function | 288.67 | 0.22 |
| fieldsWith | function | 8.00 | 0.22 |
| cellHtml | function | 56.00 | 0.20 |
| bodyRow | function | 28.00 | 0.15 |
| txt | function | 171.33 | 0.13 |
| paintTable | function | 2.00 | 0.13 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 5.19 |
| set innerHTML | html | 10.00 | 0.92 |
| isChanged | function | 536.00 | 0.38 |
| groupOf | function | 288.00 | 0.38 |
| escapeHtml | function | 322.00 | 0.31 |
| cellHtml | function | 72.00 | 0.30 |
| fieldsWith | function | 8.00 | 0.22 |
| yearValue | function | 119.00 | 0.17 |
| childrenOf | function | 147.00 | 0.17 |
| rowOrder | function | 16.00 | 0.13 |

## Measured fields of only one page (0)
