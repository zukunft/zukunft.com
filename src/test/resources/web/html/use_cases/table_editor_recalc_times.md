# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 218 |
| load until the test script (ms) | 41.82 | 29.64 |
| test call of the page load (ms) | 61.03 | 56.07 |
| test call of the edits (ms) | 381.79 | 372.27 |
| test call of the parts of an edit (ms) | 104.10 | 75.58 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Page size | 3.00 | 4.05 | 1.3 |
| Level shown | 4.44 | 3.84 | 0.9 |
| Header label | 3.20 | 3.67 | 1.1 |
| Frozen columns | 3.45 | 3.62 | 1.0 |
| Row limit | 3.41 | 3.50 | 1.0 |
| Row verb | 3.10 | 3.46 | 1.1 |
| Order rule | 3.32 | 3.41 | 1.0 |
| Direction | 3.35 | 3.40 | 1.0 |
| Empty rows | 3.40 | 3.19 | 0.9 |
| Row label | 3.33 | 3.17 | 1.0 |
| mean | 3.40 | 3.53 | 1.0 |

## Most time consuming parts of the generated page by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.36 |
| set innerHTML | html | 10.00 | 0.41 |
| groupOf | function | 288.00 | 0.18 |
| isChanged | function | 536.00 | 0.18 |
| fieldsWith | function | 8.00 | 0.13 |
| cellHtml | function | 56.00 | 0.12 |
| escapeHtml | function | 323.00 | 0.12 |
| txt | function | 170.00 | 0.07 |
| bodyRow | function | 28.00 | 0.07 |
| childrenOf | function | 108.00 | 0.06 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 1.48 |
| set innerHTML | html | 10.00 | 0.40 |
| paintTexts | function | 2.00 | 0.30 |
| groupOf | function | 288.00 | 0.17 |
| isChanged | function | 536.00 | 0.16 |
| fieldsWith | function | 8.00 | 0.15 |
| cellHtml | function | 72.00 | 0.13 |
| escapeHtml | function | 322.00 | 0.12 |
| cellText | function | 72.00 | 0.08 |
| putBody | function | 2.00 | 0.08 |

## Measured fields of only one page (0)
