# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 41.58 | 42.34 |
| test call of the page load (ms) | 56.41 | 81.95 |
| test call of the edits (ms) | 358.64 | 633.13 |
| test call of the parts of an edit (ms) | 112.82 | 179.98 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.80 | 26.60 | 4.6 |
| Page size | 4.00 | 18.00 | 4.5 |
| Direction | 3.89 | 17.65 | 4.5 |
| Empty rows | 4.04 | 15.03 | 3.7 |
| Frozen columns | 3.97 | 14.27 | 3.6 |
| Row label | 4.06 | 14.22 | 3.5 |
| Row verb | 3.86 | 13.89 | 3.6 |
| Header label | 4.24 | 13.83 | 3.3 |
| Order rule | 4.17 | 11.19 | 2.7 |
| Row limit | 3.96 | 10.43 | 2.6 |
| mean | 4.20 | 15.51 | 3.7 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 174.00 | 10.02 |
| set innerHTML | html | 10.00 | 2.30 |
| cellHtml | function | 84.00 | 0.82 |
| groupOf | function | 290.00 | 0.80 |
| isChanged | function | 536.00 | 0.72 |
| escapeHtml | function | 336.00 | 0.72 |
| fieldsWith | function | 8.00 | 0.62 |
| cellText | function | 84.00 | 0.56 |
| numberHtml | function | 56.00 | 0.56 |
| txt | function | 176.00 | 0.52 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.46 |
| set innerHTML | html | 10.00 | 0.61 |
| isChanged | function | 536.00 | 0.26 |
| cellHtml | function | 80.00 | 0.24 |
| fieldsWith | function | 8.00 | 0.21 |
| groupOf | function | 288.67 | 0.17 |
| escapeHtml | function | 330.00 | 0.14 |
| paintTable | function | 2.00 | 0.13 |
| bodyRow | function | 24.00 | 0.12 |
| cellValue | function | 113.33 | 0.11 |

## Measured fields of only one page (0)
