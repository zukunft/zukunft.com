# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 105.10 | 109.26 |
| test call of the page load (ms) | 154.16 | 196.53 |
| test call of the edits (ms) | 530.49 | 469.20 |
| test call of the parts of an edit (ms) | 208.74 | 155.96 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 12.82 | 10.55 | 0.8 |
| Order rule | 8.21 | 8.53 | 1.0 |
| Direction | 7.35 | 8.25 | 1.1 |
| Row verb | 7.54 | 8.24 | 1.1 |
| Frozen columns | 7.31 | 8.18 | 1.1 |
| Empty rows | 7.69 | 8.01 | 1.0 |
| Row label | 10.79 | 7.99 | 0.7 |
| Header label | 7.55 | 7.70 | 1.0 |
| Page size | 7.23 | 7.69 | 1.1 |
| Row limit | 7.69 | 7.27 | 0.9 |
| mean | 8.42 | 8.24 | 1.0 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.94 |
| set innerHTML | html | 10.00 | 0.99 |
| groupOf | function | 288.00 | 0.52 |
| fieldsWith | function | 8.00 | 0.45 |
| isChanged | function | 536.00 | 0.40 |
| aggregate | function | 5.00 | 0.34 |
| txt | function | 171.00 | 0.30 |
| escapeHtml | function | 327.00 | 0.27 |
| cellHtml | function | 70.00 | 0.27 |
| parseList | function | 19.00 | 0.25 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.63 |
| set innerHTML | html | 10.00 | 0.95 |
| fieldsWith | function | 8.00 | 0.44 |
| isChanged | function | 536.00 | 0.39 |
| groupOf | function | 288.00 | 0.39 |
| cellHtml | function | 72.00 | 0.33 |
| txt | function | 165.00 | 0.26 |
| escapeHtml | function | 322.00 | 0.24 |
| bodyRow | function | 24.00 | 0.23 |
| yearValue | function | 119.00 | 0.17 |

## Measured fields of only one page (0)
