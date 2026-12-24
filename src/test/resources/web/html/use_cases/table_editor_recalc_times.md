# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 241 |
| load until the test script (ms) | 127.80 | 181.28 |
| test call of the page load (ms) | 281.10 | 264.01 |
| test call of the edits (ms) | 946.04 | 669.30 |
| test call of the parts of an edit (ms) | 428.77 | 134.45 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Level shown | 31.34 | 13.03 | 0.4 |
| Frozen columns | 25.64 | 12.30 | 0.5 |
| Direction | 11.29 | 11.50 | 1.0 |
| Order rule | 21.38 | 8.99 | 0.4 |
| Header label | 55.82 | 8.91 | 0.2 |
| Row limit | 32.12 | 8.58 | 0.3 |
| Row label | 12.99 | 8.47 | 0.7 |
| Page size | 23.70 | 8.29 | 0.3 |
| Row verb | 16.21 | 8.23 | 0.5 |
| Empty rows | 8.86 | 8.07 | 0.9 |
| mean | 23.93 | 9.64 | 0.4 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 174.00 | 4.60 |
| set innerHTML | html | 10.00 | 1.04 |
| groupOf | function | 290.00 | 0.62 |
| aggregate | function | 6.00 | 0.42 |
| paintChanges | function | 2.00 | 0.40 |
| cellValue | function | 114.00 | 0.28 |
| fieldsWith | function | 8.00 | 0.28 |
| cellHtml | function | 84.00 | 0.28 |
| isChanged | function | 536.00 | 0.28 |
| childrenOf | function | 184.00 | 0.26 |

## Most time consuming parts of the sample by an edit of Header label

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| itemTriples | function | 4.00 | 4.74 |
| fmtNumber | function | 92.00 | 3.10 |
| pushHistory | function | 2.00 | 3.02 |
| seedById | function | 4.00 | 2.66 |
| cellHtml | function | 48.00 | 2.44 |
| groupOf | function | 290.00 | 2.40 |
| cellText | function | 48.00 | 2.20 |
| set innerHTML | html | 10.00 | 1.06 |
| isChanged | function | 536.00 | 0.88 |
| render | function | 2.00 | 0.62 |

## Measured fields of only one page (0)
