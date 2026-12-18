# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 34.36 | 33.36 |
| test call of the page load (ms) | 50.04 | 44.49 |
| test call of the edits (ms) | 371.77 | 371.69 |
| test call of the parts of an edit (ms) | 78.75 | 75.40 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 4.93 | 4.37 | 0.9 |
| Page size | 3.21 | 4.08 | 1.3 |
| Frozen columns | 3.35 | 3.87 | 1.2 |
| Order rule | 3.46 | 3.76 | 1.1 |
| Direction | 3.12 | 3.73 | 1.2 |
| Row label | 3.42 | 3.67 | 1.1 |
| Header label | 3.59 | 3.64 | 1.0 |
| Row limit | 2.93 | 3.53 | 1.2 |
| Row verb | 3.16 | 3.36 | 1.1 |
| Empty rows | 3.13 | 3.33 | 1.1 |
| mean | 3.43 | 3.73 | 1.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 1.93 |
| set innerHTML | html | 10.00 | 0.49 |
| groupOf | function | 288.67 | 0.19 |
| isChanged | function | 536.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.18 |
| cellHtml | function | 74.67 | 0.17 |
| escapeHtml | function | 330.00 | 0.17 |
| putBody | function | 2.00 | 0.11 |
| txt | function | 172.67 | 0.10 |
| bodyRow | function | 28.00 | 0.10 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 2.13 |
| set innerHTML | html | 10.00 | 0.49 |
| groupOf | function | 288.67 | 0.21 |
| cellHtml | function | 80.00 | 0.19 |
| isChanged | function | 536.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.14 |
| txt | function | 170.00 | 0.13 |
| numberHtml | function | 60.00 | 0.13 |
| escapeHtml | function | 330.00 | 0.11 |
| cellText | function | 80.00 | 0.09 |

## Measured fields of only one page (0)
