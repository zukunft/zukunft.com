# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 46.58 | 92.50 | 75.46 | 3.6 |
| test call of the page load (ms) | 63.22 | 203.20 | 115.06 | 3.7 |
| test call of the edits (ms) | 447.00 | 627.17 | 466.89 | 1.3 |
| test call of the parts of an edit (ms) | 261.00 | 191.20 | 138.86 | 1.6 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Order rule | 5.58 | 25.50 | 4.6 | 7.68 | 5.1 |
| Level shown | 7.32 | 12.13 | 1.7 | 10.57 | 2.4 |
| Empty rows | 8.36 | 11.01 | 1.3 | 7.94 | 1.4 |
| Row label | 13.45 | 10.95 | 0.8 | 9.04 | 1.9 |
| Row limit | 6.85 | 10.87 | 1.6 | 7.59 | 1.6 |
| Frozen columns | 5.69 | 9.35 | 1.6 | 7.47 | 1.6 |
| Page size | 6.58 | 8.85 | 1.3 | 8.21 | 1.2 |
| Row verb | 7.40 | 8.85 | 1.2 | 7.41 | 1.2 |
| Direction | 7.43 | 8.41 | 1.1 | 7.49 | 1.1 |
| Header label | 6.77 | 7.63 | 1.1 | 7.73 | 1.1 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 7.54 | 11.36 | 1.5 | | ! |

## Most time consuming parts of the generated page by an edit of Order rule

The functions and the html by their own time without the functions that they call (10 of 99):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 2.88 |
| set innerHTML | html | 10.00 | 0.86 |
| groupOf | function | 290.00 | 0.42 |
| isChanged | function | 536.00 | 0.34 |
| fieldsWith | function | 8.00 | 0.28 |
| txt | function | 178.00 | 0.26 |
| cellText | function | 56.00 | 0.22 |
| cellHtml | function | 56.00 | 0.20 |
| bodyRow | function | 28.00 | 0.18 |
| childrenOf | function | 108.00 | 0.16 |

## Most time consuming parts of the sample by an edit of Row label

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 10.00 | 5.06 |
| groupOf | function | 290.00 | 4.76 |
| labelHtml | function | 24.00 | 4.10 |
| fmtNumber | function | 92.00 | 2.56 |
| isChanged | function | 536.00 | 0.32 |
| fieldsWith | function | 8.00 | 0.30 |
| txt | function | 160.00 | 0.24 |
| escapeHtml | function | 362.00 | 0.22 |
| cellHtml | function | 48.00 | 0.20 |
| putBody | function | 2.00 | 0.18 |

## Measured fields of only one page (0)
