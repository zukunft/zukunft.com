# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: firefox, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 130 | 99 |
| load until the test script (ms) | 32.14 | 28.80 |
| test call of the page load (ms) | 47.44 | 43.02 |
| test call of the edits (ms) | 353.64 | 342.06 |
| test call of the parts of an edit (ms) | 72.35 | 77.78 |
| fields measured | 10 | 10 |
| fields not measured | 26 | 13 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Household spending at the normal VAT rate | 1.29 | 0.98 | 0.8 |
| VAT increase of the normal rate | 1.32 | 0.97 | 0.7 |
| After a no: share replaced by payroll contributions | 1.34 | 0.96 | 0.7 |
| Pass-through of the VAT increase to prices | 1.20 | 0.93 | 0.8 |
| Household wage income subject to AHV contributions | 1.26 | 0.91 | 0.7 |
| Weight of the unfunded part | 1.21 | 0.84 | 0.7 |
| After a no: share replaced from the federal budget | 1.44 | 0.83 | 0.6 |
| mean | 1.29 | 0.92 | 0.7 |

## Most time consuming parts of the generated page by an edit of Household spending at the normal VAT rate

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.10 |

## Most time consuming parts of the sample by an edit of After a no: share replaced from the federal budget

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.16 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
