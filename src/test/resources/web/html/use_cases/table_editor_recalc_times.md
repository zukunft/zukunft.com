# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 50.08 | 44.18 | 44.60 | 1.2 |
| test call of the page load (ms) | 70.09 | 69.66 | 92.29 | 1.3 |
| test call of the edits (ms) | 462.32 | 407.92 | 364.08 | 1.3 |
| test call of the parts of an edit (ms) | 98.70 | 93.21 | 76.25 | 1.4 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Level shown | 7.90 | 8.98 | 1.1 | 4.80 | 1.9 |
| Header label | 5.45 | 7.75 | 1.4 | 4.54 | 1.7 |
| Order rule | 5.57 | 7.74 | 1.4 | 4.10 | 1.9 |
| Frozen columns | 5.79 | 7.63 | 1.3 | 4.27 | 1.8 |
| Row verb | 5.34 | 7.25 | 1.4 | 4.50 | 1.6 |
| Direction | 5.29 | 7.07 | 1.3 | 4.00 | 1.8 |
| Row limit | 5.06 | 6.07 | 1.2 | 3.72 | 1.6 |
| Row label | 5.44 | 5.57 | 1.0 | 3.97 | 1.5 |
| Empty rows | 5.16 | 5.52 | 1.1 | 3.93 | 1.4 |
| Page size | 5.35 | 5.47 | 1.0 | 3.81 | 1.4 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 5.64 | 6.91 | 1.2 | 4.16 | 1.7 |

## Most time consuming parts of the generated page by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 145.00 | 3.40 |
| set innerHTML | html | 10.00 | 0.73 |
| groupOf | function | 288.00 | 0.46 |
| isChanged | function | 536.00 | 0.40 |
| escapeHtml | function | 331.00 | 0.27 |
| fieldsWith | function | 8.00 | 0.24 |
| txt | function | 171.00 | 0.22 |
| cellHtml | function | 70.00 | 0.18 |
| paintTable | function | 2.00 | 0.15 |
| childrenOf | function | 146.00 | 0.14 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 156.00 | 3.11 |
| set innerHTML | html | 10.00 | 0.65 |
| groupOf | function | 288.67 | 0.36 |
| isChanged | function | 536.00 | 0.29 |
| cellHtml | function | 80.00 | 0.25 |
| fieldsWith | function | 8.00 | 0.23 |
| escapeHtml | function | 334.00 | 0.21 |
| numberHtml | function | 60.00 | 0.19 |
| paintTable | function | 2.00 | 0.16 |
| cellText | function | 80.00 | 0.15 |

## Measured fields of only one page (0)
