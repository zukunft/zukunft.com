# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 242 |
| load until the test script (ms) | 65.80 | 87.82 |
| test call of the page load (ms) | 112.72 | 160.81 |
| test call of the edits (ms) | 460.15 | 582.23 |
| test call of the parts of an edit (ms) | 223.38 | 169.38 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Frozen columns | 17.62 | 19.79 | 1.1 |
| Level shown | 13.09 | 19.28 | 1.5 |
| Order rule | 11.89 | 19.02 | 1.6 |
| Page size | 7.63 | 11.81 | 1.5 |
| Direction | 13.74 | 10.42 | 0.8 |
| Row limit | 7.35 | 10.39 | 1.4 |
| Row verb | 8.03 | 8.91 | 1.1 |
| Row label | 7.57 | 8.64 | 1.1 |
| Empty rows | 7.75 | 8.07 | 1.0 |
| Header label | 8.16 | 7.87 | 1.0 |
| mean | 10.28 | 12.42 | 1.2 |

## Most time consuming parts of the generated page by an edit of Frozen columns

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.03 |
| set innerHTML | html | 10.00 | 0.87 |
| groupOf | function | 288.00 | 0.47 |
| isChanged | function | 536.00 | 0.35 |
| cellHtml | function | 56.00 | 0.30 |
| fieldsWith | function | 8.00 | 0.29 |
| escapeHtml | function | 323.00 | 0.23 |
| txt | function | 170.00 | 0.19 |
| bodyRow | function | 28.00 | 0.18 |
| cellsHtml | function | 30.00 | 0.15 |

## Most time consuming parts of the sample by an edit of Frozen columns

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 4.43 |
| set innerHTML | html | 10.00 | 1.23 |
| cellHtml | function | 48.00 | 1.11 |
| groupOf | function | 288.00 | 0.59 |
| escapeHtml | function | 302.00 | 0.58 |
| isChanged | function | 536.00 | 0.41 |
| fieldsWith | function | 8.00 | 0.24 |
| paintTable | function | 2.00 | 0.21 |
| childrenOf | function | 96.00 | 0.18 |
| txt | function | 153.00 | 0.18 |

## Measured fields of only one page (0)
