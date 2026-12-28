# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 242 |
| load until the test script (ms) | 169.68 | 75.46 |
| test call of the page load (ms) | 231.10 | 115.06 |
| test call of the edits (ms) | 511.10 | 466.89 |
| test call of the parts of an edit (ms) | 159.55 | 138.86 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 15.09 | 10.57 | 0.7 |
| Row label | 7.19 | 9.04 | 1.3 |
| Page size | 7.55 | 8.21 | 1.1 |
| Empty rows | 7.42 | 7.94 | 1.1 |
| Header label | 7.63 | 7.73 | 1.0 |
| Order rule | 8.95 | 7.68 | 0.9 |
| Row limit | 7.43 | 7.59 | 1.0 |
| Direction | 7.30 | 7.49 | 1.0 |
| Frozen columns | 7.79 | 7.47 | 1.0 |
| Row verb | 7.05 | 7.41 | 1.1 |
| mean | 8.34 | 8.11 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.18 |
| set innerHTML | html | 10.00 | 0.76 |
| isChanged | function | 536.00 | 0.38 |
| groupOf | function | 288.00 | 0.30 |
| cellHtml | function | 70.00 | 0.26 |
| fieldsWith | function | 8.00 | 0.20 |
| paintJson | function | 2.00 | 0.17 |
| escapeHtml | function | 327.00 | 0.17 |
| txt | function | 171.00 | 0.16 |
| bodyRow | function | 28.00 | 0.16 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.66 |
| set innerHTML | html | 10.00 | 0.87 |
| groupOf | function | 288.00 | 0.53 |
| isChanged | function | 536.00 | 0.37 |
| changeListHtml | function | 14.00 | 0.35 |
| cellHtml | function | 72.00 | 0.33 |
| escapeHtml | function | 322.00 | 0.29 |
| childrenOf | function | 147.00 | 0.25 |
| txt | function | 165.00 | 0.24 |
| bodyRow | function | 24.00 | 0.21 |

## Measured fields of only one page (0)
