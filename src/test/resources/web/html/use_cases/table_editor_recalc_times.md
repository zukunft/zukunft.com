# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 43.74 | 36.82 |
| test call of the page load (ms) | 56.44 | 54.97 |
| test call of the edits (ms) | 376.93 | 369.41 |
| test call of the parts of an edit (ms) | 103.80 | 82.23 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Page size | 3.02 | 4.20 | 1.4 |
| Level shown | 5.67 | 4.15 | 0.7 |
| Row verb | 3.05 | 4.14 | 1.4 |
| Row label | 3.46 | 4.06 | 1.2 |
| Empty rows | 2.96 | 4.02 | 1.4 |
| Order rule | 3.89 | 3.91 | 1.0 |
| Direction | 2.91 | 3.70 | 1.3 |
| Header label | 3.68 | 3.41 | 0.9 |
| Frozen columns | 3.70 | 3.30 | 0.9 |
| Row limit | 4.24 | 3.29 | 0.8 |
| mean | 3.66 | 3.82 | 1.0 |

## Most time consuming parts of the generated page by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.26 |
| set innerHTML | html | 10.00 | 0.44 |
| isChanged | function | 536.00 | 0.18 |
| fieldsWith | function | 8.00 | 0.16 |
| groupOf | function | 288.00 | 0.15 |
| escapeHtml | function | 323.00 | 0.12 |
| cellHtml | function | 56.00 | 0.11 |
| numberHtml | function | 56.00 | 0.10 |
| bodyRow | function | 28.00 | 0.09 |
| txt | function | 170.00 | 0.08 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.58 |
| set innerHTML | html | 10.00 | 0.54 |
| groupOf | function | 288.00 | 0.19 |
| isChanged | function | 536.00 | 0.16 |
| cellHtml | function | 72.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.13 |
| escapeHtml | function | 322.00 | 0.13 |
| cellsHtml | function | 26.00 | 0.11 |
| putBody | function | 2.00 | 0.10 |
| paintTexts | function | 2.00 | 0.09 |

## Measured fields of only one page (0)
