# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 36.84 | 34.36 |
| test call of the page load (ms) | 50.49 | 49.89 |
| test call of the edits (ms) | 338.75 | 376.90 |
| test call of the parts of an edit (ms) | 81.28 | 77.48 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 5.06 | 4.71 | 0.9 |
| Row limit | 3.30 | 4.66 | 1.4 |
| Order rule | 3.91 | 4.00 | 1.0 |
| Frozen columns | 3.92 | 3.93 | 1.0 |
| Direction | 3.52 | 3.89 | 1.1 |
| Header label | 4.07 | 3.89 | 1.0 |
| Row verb | 3.48 | 3.81 | 1.1 |
| Page size | 3.43 | 3.76 | 1.1 |
| Row label | 3.59 | 3.73 | 1.0 |
| Empty rows | 3.66 | 3.68 | 1.0 |
| mean | 3.79 | 4.01 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 1.66 |
| set innerHTML | html | 10.00 | 0.43 |
| groupOf | function | 288.00 | 0.21 |
| isChanged | function | 536.00 | 0.20 |
| cellHtml | function | 70.00 | 0.11 |
| escapeHtml | function | 327.00 | 0.11 |
| fieldsWith | function | 8.00 | 0.11 |
| cellText | function | 70.00 | 0.08 |
| paintTexts | function | 2.00 | 0.08 |
| isYear | function | 316.00 | 0.08 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.17 |
| set innerHTML | html | 10.00 | 0.48 |
| isChanged | function | 536.00 | 0.25 |
| groupOf | function | 288.67 | 0.23 |
| cellHtml | function | 80.00 | 0.17 |
| fieldsWith | function | 8.00 | 0.13 |
| escapeHtml | function | 330.00 | 0.13 |
| numberHtml | function | 60.00 | 0.12 |
| txt | function | 170.00 | 0.11 |
| cellValue | function | 113.33 | 0.11 |

## Measured fields of only one page (0)
