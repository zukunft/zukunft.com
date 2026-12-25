# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 128.30 | 251.76 |
| test call of the page load (ms) | 211.19 | 392.98 |
| test call of the edits (ms) | 629.57 | 659.71 |
| test call of the parts of an edit (ms) | 346.29 | 356.85 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 10.23 | 34.40 | 3.4 |
| Order rule | 7.89 | 14.62 | 1.9 |
| Frozen columns | 9.07 | 14.19 | 1.6 |
| Row verb | 10.51 | 12.68 | 1.2 |
| Header label | 9.19 | 12.40 | 1.3 |
| Empty rows | 9.65 | 11.23 | 1.2 |
| Direction | 9.28 | 10.28 | 1.1 |
| Row limit | 11.75 | 9.26 | 0.8 |
| Page size | 11.88 | 9.15 | 0.8 |
| Row label | 7.68 | 8.99 | 1.2 |
| mean | 9.71 | 13.72 | 1.4 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 174.00 | 18.70 |
| cellText | function | 84.00 | 1.76 |
| cellHtml | function | 84.00 | 1.32 |
| set innerHTML | html | 10.00 | 1.08 |
| bodyRow | function | 28.00 | 0.98 |
| deltaHtml | function | 56.00 | 0.90 |
| groupOf | function | 290.00 | 0.56 |
| isChanged | function | 536.00 | 0.42 |
| fieldsWith | function | 8.00 | 0.34 |
| txt | function | 176.00 | 0.26 |

## Most time consuming parts of the sample by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 3.89 |
| set innerHTML | html | 10.00 | 2.81 |
| localeFor | function | 92.00 | 2.28 |
| isYear | function | 228.00 | 1.09 |
| isChanged | function | 536.00 | 0.45 |
| groupOf | function | 288.00 | 0.39 |
| fieldsWith | function | 8.00 | 0.28 |
| cellHtml | function | 48.00 | 0.25 |
| txt | function | 153.00 | 0.20 |
| escapeHtml | function | 302.00 | 0.20 |

## Measured fields of only one page (0)
