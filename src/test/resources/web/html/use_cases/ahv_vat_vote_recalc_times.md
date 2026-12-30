# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 131 | 99 | 99 | 1.0 |
| load until the test script (ms) | 43.76 | 49.24 | 28.70 | 1.7 |
| test call of the page load (ms) | 79.84 | 86.30 | 48.30 | 1.8 |
| test call of the edits (ms) | 442.43 | 371.74 | 357.63 | 1.2 |
| test call of the parts of an edit (ms) | 103.96 | 83.38 | 100.88 | 1.2 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 26 | 13 | 13 | 1.0 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Weight of the unfunded part | 2.73 | 2.02 | 0.7 | 1.04 | 1.9 |
| Household spending at the normal VAT rate | 2.58 | 2.01 | 0.8 | 1.11 | 1.8 |
| Pass-through of the VAT increase to prices | 2.62 | 1.89 | 0.7 | 0.94 | 2.0 |
| Household wage income subject to AHV contributions | 2.50 | 1.80 | 0.7 | 1.09 | 1.7 |
| VAT increase of the normal rate | 2.61 | 1.76 | 0.7 | 1.10 | 1.7 |
| After a no: share replaced from the federal budget | 2.80 | 1.71 | 0.6 | 1.09 | 1.8 |
| After a no: share replaced by payroll contributions | 2.63 | 1.65 | 0.6 | 1.13 | 1.7 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 2.64 | 1.83 | 0.7 | 1.07 | 1.7 |

## Most time consuming parts of the generated page by an edit of Weight of the unfunded part

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.21 |

## Most time consuming parts of the sample by an edit of Weight: personal gain

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.36 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
