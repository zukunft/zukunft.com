# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 39.40 | 48.00 |
| test call of the page load (ms) | 61.49 | 64.28 |
| test call of the edits (ms) | 408.69 | 391.07 |
| test call of the parts of an edit (ms) | 112.28 | 81.67 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 21.54 | 7.95 | 0.4 |
| Order rule | 8.70 | 6.88 | 0.8 |
| Row verb | 7.24 | 6.36 | 0.9 |
| Header label | 8.24 | 6.07 | 0.7 |
| Frozen columns | 6.41 | 5.89 | 0.9 |
| Direction | 6.79 | 5.51 | 0.8 |
| Row label | 9.30 | 5.31 | 0.6 |
| Empty rows | 7.40 | 5.21 | 0.7 |
| Page size | 6.68 | 4.72 | 0.7 |
| Row limit | 7.51 | 4.46 | 0.6 |
| mean | 8.98 | 5.83 | 0.6 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 2.21 |
| set innerHTML | html | 10.00 | 0.54 |
| isChanged | function | 536.00 | 0.24 |
| groupOf | function | 288.67 | 0.21 |
| escapeHtml | function | 330.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.18 |
| cellHtml | function | 74.67 | 0.14 |
| cellText | function | 74.67 | 0.09 |
| yearValue | function | 126.67 | 0.09 |
| paintTable | function | 2.00 | 0.08 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 2.77 |
| set innerHTML | html | 10.00 | 0.98 |
| isChanged | function | 536.00 | 0.44 |
| groupOf | function | 288.00 | 0.34 |
| cellHtml | function | 72.00 | 0.29 |
| fieldsWith | function | 8.00 | 0.27 |
| escapeHtml | function | 322.00 | 0.24 |
| txt | function | 165.00 | 0.17 |
| yearValue | function | 119.00 | 0.14 |
| numberHtml | function | 56.00 | 0.14 |

## Measured fields of only one page (0)
