# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 57.96 | 63.40 | 92.50 | 1.5 |
| test call of the page load (ms) | 87.58 | 86.91 | 203.20 | 2.3 |
| test call of the edits (ms) | 486.00 | 477.46 | 627.17 | 1.3 |
| test call of the parts of an edit (ms) | 144.30 | 174.38 | 191.20 | 1.8 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Page size | 5.40 | 13.30 | 2.5 | 8.85 | 1.9 |
| Level shown | 8.03 | 12.20 | 1.5 | 12.13 | 1.1 |
| Row label | 6.12 | 11.30 | 1.8 | 10.95 | 2.3 |
| Empty rows | 6.38 | 11.23 | 1.8 | 11.01 | 1.4 |
| Row limit | 5.30 | 11.09 | 2.1 | 10.87 | 1.3 |
| Order rule | 6.89 | 10.27 | 1.5 | 25.50 | 3.1 |
| Row verb | 5.92 | 10.27 | 1.7 | 8.85 | 1.4 |
| Direction | 5.33 | 9.82 | 1.8 | 8.41 | 1.6 |
| Header label | 5.97 | 9.13 | 1.5 | 7.63 | 1.4 |
| Frozen columns | 7.44 | 8.47 | 1.1 | 9.35 | 1.5 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 6.28 | 10.71 | 1.7 | 11.36 | 1.2 |

## Most time consuming parts of the generated page by an edit of Page size

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 3.88 |
| set innerHTML | html | 10.00 | 1.14 |
| groupOf | function | 288.00 | 0.63 |
| isChanged | function | 536.00 | 0.43 |
| fieldsWith | function | 8.00 | 0.36 |
| cellHtml | function | 56.00 | 0.35 |
| txt | function | 170.00 | 0.33 |
| escapeHtml | function | 323.00 | 0.27 |
| numberHtml | function | 56.00 | 0.21 |
| cellsHtml | function | 30.00 | 0.20 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.84 |
| txt | function | 165.00 | 2.30 |
| set innerHTML | html | 10.00 | 1.05 |
| isChanged | function | 536.00 | 0.57 |
| groupOf | function | 288.00 | 0.53 |
| knownPhrase | function | 1.00 | 0.44 |
| fieldsWith | function | 8.00 | 0.42 |
| bodyRow | function | 24.00 | 0.27 |
| escapeHtml | function | 322.00 | 0.24 |
| cellHtml | function | 72.00 | 0.24 |

## Measured fields of only one page (0)
