# Recalc times of table_editor.html and table_editor_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 109 | 240 |
| load until the test script (ms) | 119.28 | 69.82 |
| test call of the page load (ms) | 170.83 | 110.41 |
| test call of the edits (ms) | 493.45 | 450.81 |
| test call of the parts of an edit (ms) | 105.78 | 226.00 |
| fields measured | 10 | 10 |
| fields not measured | 24 | 24 |

## Time of an edit (10 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Empty rows | 6.54 | 12.12 | 1.9 |
| Row label | 6.33 | 9.61 | 1.5 |
| Level shown | 9.51 | 8.61 | 0.9 |
| Frozen columns | 6.91 | 7.72 | 1.1 |
| Page size | 7.27 | 7.31 | 1.0 |
| Order rule | 7.55 | 7.03 | 0.9 |
| Header label | 7.28 | 6.84 | 0.9 |
| Direction | 6.32 | 6.53 | 1.0 |
| Row verb | 8.67 | 6.52 | 0.8 |
| Row limit | 6.24 | 6.39 | 1.0 |
| mean | 7.26 | 7.87 | 1.1 |

## Most time consuming parts of the generated page by an edit of Empty rows

The functions and the html by their own time without the functions that they call (10 of 100):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 116.00 | 4.05 |
| onFieldChange | function | 2.00 | 1.08 |
| set innerHTML | html | 10.00 | 1.04 |
| groupOf | function | 288.00 | 0.68 |
| isChanged | function | 536.00 | 0.43 |
| fieldsWith | function | 8.00 | 0.35 |
| escapeHtml | function | 327.00 | 0.30 |
| cellHtml | function | 56.00 | 0.27 |
| txt | function | 172.00 | 0.27 |
| paintTable | function | 2.00 | 0.20 |

## Most time consuming parts of the sample by an edit of Level shown

The functions and the html by their own time without the functions that they call (10 of 101):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| fmtNumber | function | 140.00 | 3.29 |
| set innerHTML | html | 10.00 | 0.73 |
| groupOf | function | 288.00 | 0.40 |
| isChanged | function | 536.00 | 0.31 |
| escapeHtml | function | 322.00 | 0.29 |
| cellHtml | function | 72.00 | 0.24 |
| fieldsWith | function | 8.00 | 0.21 |
| bodyRow | function | 24.00 | 0.18 |
| txt | function | 165.00 | 0.14 |
| cellValue | function | 102.00 | 0.14 |

## Measured fields of only one page (0)
