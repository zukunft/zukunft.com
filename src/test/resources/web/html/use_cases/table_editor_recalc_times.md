# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 48.20 | 51.66 | 35.28 | 1.5 |
| test call of the page load (ms) | 68.67 | 68.42 | 49.85 | 1.4 |
| test call of the edits (ms) | 387.73 | 434.99 | 358.66 | 1.2 |
| test call of the parts of an edit (ms) | 102.76 | 125.50 | 87.00 | 1.4 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Level shown | 8.08 | 8.44 | 1.0 | 5.21 | 1.6 |
| Row limit | 6.89 | 8.34 | 1.2 | 3.59 | 2.3 |
| Direction | 5.86 | 7.94 | 1.4 | 3.84 | 2.1 |
| Row verb | 5.54 | 7.71 | 1.4 | 5.95 | 1.5 |
| Empty rows | 5.31 | 7.62 | 1.4 | 4.09 | 1.9 |
| Frozen columns | 6.19 | 7.59 | 1.2 | 4.08 | 1.9 |
| Page size | 5.61 | 7.59 | 1.4 | 3.75 | 2.0 |
| Header label | 8.65 | 7.31 | 0.8 | 4.65 | 2.3 |
| Row label | 5.01 | 7.19 | 1.4 | 4.62 | 1.6 |
| Order rule | 6.06 | 7.15 | 1.2 | 4.11 | 1.7 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 6.32 | 7.69 | 1.2 | | ! |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 174.00 | 7.24 |
| set innerHTML | html | 10.00 | 2.84 |
| groupOf | function | 290.00 | 0.52 |
| escapeHtml | function | 336.00 | 0.40 |
| cellHtml | function | 84.00 | 0.38 |
| yearValue | function | 152.00 | 0.34 |
| paintTable | function | 2.00 | 0.30 |
| fieldsWith | function | 8.00 | 0.28 |
| isChanged | function | 536.00 | 0.28 |
| childrenOf | function | 184.00 | 0.24 |

## Most time consuming parts of the sample by an edit of Header label

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.69 |
| set innerHTML | html | 10.00 | 0.64 |
| groupOf | function | 288.67 | 0.33 |
| isChanged | function | 536.00 | 0.29 |
| fieldsWith | function | 8.00 | 0.23 |
| cellHtml | function | 48.00 | 0.19 |
| escapeHtml | function | 308.67 | 0.13 |
| putBody | function | 2.00 | 0.13 |
| txt | function | 156.67 | 0.12 |
| paintTable | function | 2.00 | 0.09 |

## Measured fields of only one page (0)
