# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 225 |
| load until the test script (ms) | 126.52 | 86.24 |
| test call of the page load (ms) | 176.30 | 169.95 |
| test call of the edits (ms) | 520.40 | 544.62 |
| test call of the parts of an edit (ms) | 254.40 | 198.79 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Row limit | 15.89 | 18.35 | 1.2 |
| Level shown | 10.90 | 14.04 | 1.3 |
| Page size | 13.97 | 11.60 | 0.8 |
| Row verb | 14.02 | 10.85 | 0.8 |
| Frozen columns | 7.80 | 9.24 | 1.2 |
| Header label | 7.47 | 9.15 | 1.2 |
| Direction | 17.15 | 9.01 | 0.5 |
| Order rule | 8.37 | 8.97 | 1.1 |
| Empty rows | 11.32 | 8.19 | 0.7 |
| Row label | 15.02 | 7.83 | 0.5 |
| mean | 12.19 | 10.72 | 0.9 |

## Most time consuming parts of the generated page by an edit of Row limit

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.90 |
| set innerHTML | html | 10.00 | 0.88 |
| groupOf | function | 288.00 | 0.45 |
| fieldsWith | function | 8.00 | 0.44 |
| isChanged | function | 536.00 | 0.41 |
| cellHtml | function | 56.00 | 0.29 |
| txt | function | 170.00 | 0.22 |
| rowOrder | function | 14.00 | 0.17 |
| cellText | function | 56.00 | 0.16 |
| bodyRow | function | 28.00 | 0.15 |

## Most time consuming parts of the sample by an edit of Direction

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 2.36 |
| set innerHTML | html | 10.00 | 0.88 |
| isChanged | function | 536.00 | 0.45 |
| groupOf | function | 288.00 | 0.38 |
| fieldsWith | function | 8.00 | 0.27 |
| cellHtml | function | 48.00 | 0.21 |
| escapeHtml | function | 306.00 | 0.20 |
| txt | function | 155.00 | 0.20 |
| numberHtml | function | 44.00 | 0.13 |
| cellsHtml | function | 26.00 | 0.12 |

## Measured fields of only one page (0)
