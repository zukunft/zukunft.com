# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 40.28 | 44.60 | 192.94 | 4.3 |
| test call of the page load (ms) | 55.17 | 92.29 | 466.42 | 5.1 |
| test call of the edits (ms) | 363.83 | 364.08 | 658.00 | 2.0 |
| test call of the parts of an edit (ms) | 135.70 | 76.25 | 164.04 | 2.2 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Level shown | 5.59 | 4.80 | 0.9 | 13.07 | 2.7 |
| Header label | 4.60 | 4.54 | 1.0 | 17.03 | 3.8 |
| Row verb | 3.94 | 4.50 | 1.1 | 10.53 | 5.8 |
| Frozen columns | 4.58 | 4.27 | 0.9 | 9.74 | 2.3 |
| Order rule | 4.47 | 4.10 | 0.9 | 25.08 | 6.1 |
| Direction | 4.04 | 4.00 | 1.0 | 12.88 | 3.2 |
| Row label | 3.65 | 3.97 | 1.1 | 9.07 | 2.3 |
| Empty rows | 4.42 | 3.93 | 0.9 | 9.26 | 2.4 |
| Page size | 4.04 | 3.81 | 0.9 | 11.62 | 3.6 |
| Row limit | 3.68 | 3.72 | 1.0 | 11.44 | 4.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 4.30 | 4.16 | 1.0 | 12.97 | 3.1 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 154.67 | 1.85 |
| set innerHTML | html | 10.00 | 0.43 |
| groupOf | function | 288.67 | 0.24 |
| isChanged | function | 536.00 | 0.21 |
| fieldsWith | function | 8.00 | 0.21 |
| cellHtml | function | 74.67 | 0.15 |
| escapeHtml | function | 330.00 | 0.12 |
| cellValue | function | 101.33 | 0.12 |
| cellsHtml | function | 30.00 | 0.12 |
| childrenOf | function | 158.67 | 0.11 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 1.96 |
| groupOf | function | 288.67 | 0.61 |
| set innerHTML | html | 10.00 | 0.45 |
| isChanged | function | 536.00 | 0.21 |
| cellHtml | function | 80.00 | 0.19 |
| fieldsWith | function | 8.00 | 0.16 |
| escapeHtml | function | 330.00 | 0.14 |
| childrenOf | function | 164.00 | 0.13 |
| cellValue | function | 113.33 | 0.10 |
| txt | function | 170.00 | 0.09 |

## Measured fields of only one page (0)
