# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 91.78 | 48.96 |
| test call of the page load (ms) | 120.37 | 69.76 |
| test call of the edits (ms) | 441.93 | 421.86 |
| test call of the parts of an edit (ms) | 130.79 | 113.55 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 21.28 | 10.23 | 0.5 |
| Empty rows | 7.13 | 7.74 | 1.1 |
| Row limit | 6.87 | 6.93 | 1.0 |
| Row verb | 4.10 | 6.81 | 1.7 |
| Row label | 7.43 | 5.71 | 0.8 |
| Order rule | 9.93 | 5.71 | 0.6 |
| Header label | 4.74 | 5.64 | 1.2 |
| Direction | 4.55 | 5.30 | 1.2 |
| Page size | 6.44 | 5.23 | 0.8 |
| Frozen columns | 6.19 | 5.17 | 0.8 |
| mean | 7.87 | 6.45 | 0.8 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.92 |
| set innerHTML | html | 10.00 | 1.16 |
| groupOf | function | 288.00 | 0.45 |
| isChanged | function | 536.00 | 0.42 |
| cellHtml | function | 70.00 | 0.26 |
| txt | function | 171.00 | 0.26 |
| fieldsWith | function | 8.00 | 0.25 |
| escapeHtml | function | 327.00 | 0.21 |
| cellValue | function | 95.00 | 0.17 |
| paintTable | function | 2.00 | 0.17 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.70 |
| set innerHTML | html | 10.00 | 1.11 |
| groupOf | function | 288.00 | 0.44 |
| isChanged | function | 536.00 | 0.38 |
| cellHtml | function | 72.00 | 0.33 |
| fieldsWith | function | 8.00 | 0.33 |
| txt | function | 165.00 | 0.26 |
| escapeHtml | function | 322.00 | 0.24 |
| bodyRow | function | 24.00 | 0.21 |
| cellText | function | 72.00 | 0.19 |

## Measured fields of only one page (0)
