# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 47.80 | 43.36 |
| test call of the page load (ms) | 70.86 | 70.09 |
| test call of the edits (ms) | 417.99 | 365.11 |
| test call of the parts of an edit (ms) | 91.94 | 91.65 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row verb | 5.44 | 10.05 | 1.8 |
| Level shown | 7.73 | 7.75 | 1.0 |
| Frozen columns | 5.52 | 6.43 | 1.2 |
| Order rule | 5.48 | 6.32 | 1.2 |
| Header label | 5.32 | 6.24 | 1.2 |
| Empty rows | 4.94 | 5.75 | 1.2 |
| Page size | 4.78 | 5.69 | 1.2 |
| Row limit | 4.92 | 5.60 | 1.1 |
| Row label | 4.80 | 5.57 | 1.2 |
| Direction | 5.01 | 5.34 | 1.1 |
| mean | 5.40 | 6.48 | 1.2 |

## Most time consuming parts of the generated page by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.13 |
| set innerHTML | html | 10.00 | 0.57 |
| groupOf | function | 288.67 | 0.27 |
| isChanged | function | 536.00 | 0.26 |
| fieldsWith | function | 8.00 | 0.26 |
| escapeHtml | function | 324.67 | 0.22 |
| cellHtml | function | 56.00 | 0.22 |
| txt | function | 171.33 | 0.21 |
| cellsHtml | function | 30.00 | 0.17 |
| bodyRow | function | 28.00 | 0.12 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.46 |
| set innerHTML | html | 10.00 | 0.75 |
| groupOf | function | 288.00 | 0.43 |
| isChanged | function | 536.00 | 0.40 |
| cellHtml | function | 72.00 | 0.23 |
| escapeHtml | function | 322.00 | 0.20 |
| txt | function | 165.00 | 0.18 |
| fieldsWith | function | 8.00 | 0.16 |
| paintTable | function | 2.00 | 0.13 |
| paintTexts | function | 2.00 | 0.12 |

## Measured fields of only one page (0)
