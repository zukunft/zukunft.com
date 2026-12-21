# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 158.60 | 166.10 |
| test call of the page load (ms) | 314.87 | 308.06 |
| test call of the edits (ms) | 785.65 | 857.87 |
| test call of the parts of an edit (ms) | 306.26 | 228.30 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row verb | 15.75 | 79.98 | 5.1 |
| Order rule | 24.66 | 34.90 | 1.4 |
| Row label | 13.99 | 25.68 | 1.8 |
| Empty rows | 23.04 | 25.18 | 1.1 |
| Page size | 14.46 | 24.62 | 1.7 |
| Header label | 16.43 | 20.43 | 1.2 |
| Level shown | 49.08 | 19.17 | 0.4 |
| Row limit | 16.18 | 17.21 | 1.1 |
| Frozen columns | 20.78 | 12.99 | 0.6 |
| Direction | 16.61 | 8.69 | 0.5 |
| mean | 21.10 | 26.88 | 1.3 |

## Most time consuming parts of the generated page by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.42 |
| groupOf | function | 288.00 | 2.90 |
| set innerHTML | html | 10.00 | 0.89 |
| isChanged | function | 536.00 | 0.36 |
| cellHtml | function | 56.00 | 0.27 |
| fieldsWith | function | 8.00 | 0.25 |
| txt | function | 170.00 | 0.23 |
| putBody | function | 2.00 | 0.17 |
| escapeHtml | function | 323.00 | 0.17 |
| bodyRow | function | 28.00 | 0.15 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| labelHtml | function | 24.00 | 9.44 |
| cellValue | function | 136.00 | 8.18 |
| isChanged | function | 536.00 | 6.18 |
| fmtNumber | function | 188.00 | 5.68 |
| txt | function | 180.00 | 5.32 |
| sortRows | function | 8.00 | 3.88 |
| set innerHTML | html | 10.00 | 1.10 |
| groupOf | function | 290.00 | 0.60 |
| cellHtml | function | 96.00 | 0.40 |
| cellText | function | 96.00 | 0.40 |

## Measured fields of only one page (0)
