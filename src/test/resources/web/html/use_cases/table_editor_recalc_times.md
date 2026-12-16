# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 89.86 | 30.34 |
| test call of the page load (ms) | 113.17 | 43.38 |
| test call of the edits (ms) | 454.46 | 374.96 |
| test call of the parts of an edit (ms) | 99.63 | 85.90 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Header label | 4.15 | 5.82 | 1.4 |
| Direction | 5.44 | 5.31 | 1.0 |
| Row label | 5.72 | 4.51 | 0.8 |
| Level shown | 6.06 | 4.44 | 0.7 |
| Empty rows | 4.87 | 4.43 | 0.9 |
| Order rule | 5.16 | 3.94 | 0.8 |
| Frozen columns | 4.82 | 3.80 | 0.8 |
| Row limit | 4.85 | 3.77 | 0.8 |
| Page size | 5.54 | 3.72 | 0.7 |
| Row verb | 10.08 | 3.52 | 0.3 |
| mean | 5.67 | 4.33 | 0.8 |

## Most time consuming parts of the generated page by an edit of Header label

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.70 |
| set innerHTML | html | 10.00 | 0.41 |
| isChanged | function | 536.00 | 0.21 |
| groupOf | function | 288.00 | 0.20 |
| escapeHtml | function | 327.00 | 0.13 |
| cellHtml | function | 56.00 | 0.09 |
| fieldsWith | function | 8.00 | 0.08 |
| cellValue | function | 76.00 | 0.07 |
| txt | function | 172.00 | 0.07 |
| childrenOf | function | 108.00 | 0.06 |

## Most time consuming parts of the sample by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.68 |
| set innerHTML | html | 10.00 | 0.69 |
| groupOf | function | 288.67 | 0.34 |
| isChanged | function | 536.00 | 0.32 |
| escapeHtml | function | 303.33 | 0.19 |
| fieldsWith | function | 8.00 | 0.17 |
| txt | function | 154.00 | 0.14 |
| cellHtml | function | 48.00 | 0.13 |
| paintTable | function | 2.00 | 0.11 |
| bodyRow | function | 24.00 | 0.11 |

## Measured fields of only one page (0)
