# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 33.04 | 28.36 |
| test call of the page load (ms) | 47.37 | 47.29 |
| test call of the edits (ms) | 354.73 | 513.88 |
| test call of the parts of an edit (ms) | 83.65 | 126.72 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row verb | 4.59 | 14.17 | 3.1 |
| Empty rows | 2.96 | 11.12 | 3.8 |
| Direction | 3.03 | 10.16 | 3.4 |
| Header label | 2.99 | 9.84 | 3.3 |
| Row label | 2.88 | 9.67 | 3.4 |
| Page size | 3.03 | 8.77 | 2.9 |
| Row limit | 2.99 | 8.25 | 2.8 |
| Level shown | 4.52 | 5.08 | 1.1 |
| Frozen columns | 2.98 | 3.65 | 1.2 |
| Order rule | 3.06 | 3.55 | 1.2 |
| mean | 3.30 | 8.43 | 2.6 |

## Most time consuming parts of the generated page by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.21 |
| set innerHTML | html | 10.00 | 0.80 |
| groupOf | function | 288.00 | 0.50 |
| paintTable | function | 2.00 | 0.36 |
| isChanged | function | 536.00 | 0.36 |
| escapeHtml | function | 323.00 | 0.33 |
| cellHtml | function | 56.00 | 0.28 |
| fieldsWith | function | 8.00 | 0.28 |
| childrenOf | function | 108.00 | 0.16 |
| bodyRow | function | 28.00 | 0.15 |

## Most time consuming parts of the sample by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.05 |
| set innerHTML | html | 10.00 | 0.34 |
| isChanged | function | 536.00 | 0.18 |
| groupOf | function | 288.40 | 0.16 |
| fieldsWith | function | 8.00 | 0.12 |
| escapeHtml | function | 302.80 | 0.11 |
| cellHtml | function | 48.00 | 0.10 |
| paintTable | function | 2.00 | 0.06 |
| labelHtml | function | 24.00 | 0.05 |
| putBody | function | 2.00 | 0.05 |

## Measured fields of only one page (0)
