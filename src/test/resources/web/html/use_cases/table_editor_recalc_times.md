# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 240 |
| load until the test script (ms) | 49.34 | 77.86 |
| test call of the page load (ms) | 77.88 | 116.50 |
| test call of the edits (ms) | 520.93 | 498.45 |
| test call of the parts of an edit (ms) | 223.76 | 92.62 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 8.76 | 10.90 | 1.2 |
| Order rule | 7.03 | 9.37 | 1.3 |
| Frozen columns | 6.24 | 6.90 | 1.1 |
| Direction | 5.73 | 6.35 | 1.1 |
| Header label | 6.10 | 6.10 | 1.0 |
| Row limit | 5.45 | 6.00 | 1.1 |
| Page size | 5.81 | 5.92 | 1.0 |
| Empty rows | 10.42 | 5.81 | 0.6 |
| Row verb | 5.71 | 5.78 | 1.0 |
| Row label | 11.01 | 5.57 | 0.5 |
| mean | 7.23 | 6.87 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.09 |
| set innerHTML | html | 10.00 | 0.81 |
| groupOf | function | 288.00 | 0.54 |
| cellHtml | function | 70.00 | 0.26 |
| escapeHtml | function | 327.00 | 0.23 |
| isChanged | function | 536.00 | 0.22 |
| fieldsWith | function | 8.00 | 0.19 |
| yearValue | function | 114.00 | 0.12 |
| labelHtml | function | 28.00 | 0.12 |
| bodyRow | function | 28.00 | 0.11 |

## Most time consuming parts of the sample by an edit of Row label

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 2.68 |
| set innerHTML | html | 10.00 | 0.97 |
| groupOf | function | 288.00 | 0.47 |
| isChanged | function | 536.00 | 0.38 |
| escapeHtml | function | 330.00 | 0.36 |
| bodyRow | function | 24.00 | 0.31 |
| cellHtml | function | 48.00 | 0.22 |
| fieldsWith | function | 8.00 | 0.22 |
| paintTable | function | 2.00 | 0.19 |
| putBody | function | 2.00 | 0.16 |

## Measured fields of only one page (0)
