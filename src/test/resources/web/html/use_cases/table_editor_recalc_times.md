# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

|  | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 109 | 242 | 242 | 1.0 |
| load until the test script (ms) | 34.34 | 35.28 | 87.82 | 2.5 |
| test call of the page load (ms) | 49.05 | 49.85 | 160.81 | 3.2 |
| test call of the edits (ms) | 368.20 | 358.66 | 582.23 | 1.6 |
| test call of the parts of an edit (ms) | 82.32 | 87.00 | 169.38 | 2.7 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 24 | 24 | 24 | 1.0 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Row verb | 3.65 | 5.95 | 1.6 | 8.91 | 2.2 |
| Level shown | 5.70 | 5.21 | 0.9 | 19.28 | 3.7 |
| Header label | 3.81 | 4.65 | 1.2 | 7.87 | 2.1 |
| Row label | 3.50 | 4.62 | 1.3 | 8.64 | 2.2 |
| Order rule | 5.84 | 4.11 | 0.7 | 19.02 | 4.6 |
| Empty rows | 3.58 | 4.09 | 1.1 | 8.07 | 2.2 |
| Frozen columns | 3.50 | 4.08 | 1.2 | 19.79 | 5.0 |
| Direction | 3.34 | 3.84 | 1.1 | 10.42 | 4.1 |
| Page size | 3.51 | 3.75 | 1.1 | 11.81 | 3.1 |
| Row limit | 5.31 | 3.59 | 0.7 | 10.39 | 2.9 |
| mean | 4.17 | 4.39 | 1.1 | 12.42 | 2.8 |

## Most time consuming parts of the generated page by an edit of Row verb

The functions and the html by their own time without the functions that they call (10 of 85):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 1.39 |
| set innerHTML | html | 10.00 | 0.47 |
| groupOf | function | 288.67 | 0.29 |
| fieldsWith | function | 8.00 | 0.27 |
| escapeHtml | function | 324.67 | 0.23 |
| isChanged | function | 536.00 | 0.23 |
| numberHtml | function | 56.00 | 0.14 |
| cellHtml | function | 56.00 | 0.13 |
| paintTable | function | 2.00 | 0.13 |
| txt | function | 171.33 | 0.12 |

## Most time consuming parts of the sample by an edit of Order rule

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 92.00 | 1.31 |
| cellHtml | function | 48.00 | 0.45 |
| set innerHTML | html | 10.00 | 0.39 |
| groupOf | function | 288.00 | 0.23 |
| isChanged | function | 536.00 | 0.22 |
| escapeHtml | function | 306.00 | 0.13 |
| fieldsWith | function | 8.00 | 0.11 |
| txt | function | 155.00 | 0.10 |
| paintTable | function | 2.00 | 0.08 |
| numberHtml | function | 44.00 | 0.08 |

## Measured fields of only one page (0)
