# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 131 | 99 | 99 | 1.0 |
| load until the test script (ms) | 52.24 | 30.66 | 26.40 | 1.6 |
| test call of the page load (ms) | 70.07 | 46.19 | 38.26 | 1.4 |
| test call of the edits (ms) | 372.13 | 348.09 | 352.41 | 1.1 |
| test call of the parts of an edit (ms) | 76.70 | 73.97 | 79.26 | 1.1 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 26 | 13 | 13 | 1.0 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| After a no: share replaced by payroll contributions | 1.37 | 1.07 | 0.8 | 0.97 | 1.3 |
| Household wage income subject to AHV contributions | 1.47 | 1.05 | 0.7 | 0.99 | 1.2 |
| VAT increase of the normal rate | 1.48 | 1.05 | 0.7 | 0.98 | 1.2 |
| After a no: share replaced from the federal budget | 1.30 | 1.02 | 0.8 | 0.94 | 1.3 |
| Household spending at the normal VAT rate | 1.41 | 1.02 | 0.7 | 0.89 | 1.4 |
| Pass-through of the VAT increase to prices | 1.33 | 0.95 | 0.7 | 0.91 | 1.0 |
| Weight of the unfunded part | 1.30 | 0.89 | 0.7 | 0.88 | 1.2 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 1.38 | 1.01 | 0.7 | | ! |

## Most time consuming parts of the generated page by an edit of After a no: share replaced by payroll contributions

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.12 |

## Most time consuming parts of the sample by an edit of VAT increase of the normal rate

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.19 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
