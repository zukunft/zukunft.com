# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 163.52 | 192.94 | 63.40 | 3.0 |
| test call of the page load (ms) | 232.84 | 466.42 | 86.91 | 5.4 |
| test call of the edits (ms) | 720.20 | 658.00 | 477.46 | 1.5 |
| test call of the parts of an edit (ms) | 263.35 | 164.04 | 174.38 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Order rule | 7.91 | 25.08 | 3.2 | 10.27 | 2.4 |
| Header label | 9.89 | 17.03 | 1.7 | 9.13 | 1.9 |
| Level shown | 12.39 | 13.07 | 1.1 | 12.20 | 1.5 |
| Direction | 7.95 | 12.88 | 1.6 | 9.82 | 1.5 |
| Page size | 14.73 | 11.62 | 0.8 | 13.30 | 3.1 |
| Row limit | 16.27 | 11.44 | 0.7 | 11.09 | 3.1 |
| Row verb | 22.71 | 10.53 | 0.5 | 10.27 | 3.8 |
| Frozen columns | 8.01 | 9.74 | 1.2 | 8.47 | 1.1 |
| Empty rows | 10.36 | 9.26 | 0.9 | 11.23 | 2.0 |
| Row label | 8.34 | 9.07 | 1.1 | 11.30 | 1.6 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 11.86 | 12.97 | 1.1 | 10.71 | 1.9 |

## Most time consuming parts of the generated page by an edit of Order rule

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.99 |
| txt | function | 172.00 | 1.68 |
| set innerHTML | html | 10.00 | 0.92 |
| groupOf | function | 288.00 | 0.44 |
| isChanged | function | 536.00 | 0.43 |
| cellHtml | function | 56.00 | 0.33 |
| fieldsWith | function | 8.00 | 0.28 |
| escapeHtml | function | 327.00 | 0.18 |
| childrenOf | function | 108.00 | 0.17 |
| bodyRow | function | 28.00 | 0.14 |

## Most time consuming parts of the sample by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 86):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 4.62 |
| fieldsWith | function | 8.00 | 3.46 |
| set innerHTML | html | 10.00 | 0.90 |
| groupOf | function | 288.00 | 0.54 |
| isChanged | function | 536.00 | 0.41 |
| escapeHtml | function | 302.00 | 0.29 |
| yearValue | function | 68.00 | 0.28 |
| cellHtml | function | 48.00 | 0.25 |
| txt | function | 153.00 | 0.22 |
| cellsHtml | function | 26.00 | 0.20 |

## Measured fields of only one page (0)
