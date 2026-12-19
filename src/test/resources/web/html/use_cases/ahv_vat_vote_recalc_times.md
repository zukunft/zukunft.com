# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 130 | 99 |
| load until the test script (ms) | 44.04 | 3001.52 |
| test call of the page load (ms) | 129.70 | 3042.00 |
| test call of the edits (ms) | 442.27 | 406.01 |
| test call of the parts of an edit (ms) | 135.67 | 75.47 |
| fields measured | 10 | 10 |
| fields not measured | 26 | 13 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| After a no: share replaced by payroll contributions | 2.99 | 2.05 | 0.7 |
| Household spending at the normal VAT rate | 3.33 | 2.02 | 0.6 |
| Weight of the unfunded part | 2.65 | 1.96 | 0.7 |
| After a no: share replaced from the federal budget | 2.65 | 1.91 | 0.7 |
| Pass-through of the VAT increase to prices | 2.43 | 1.90 | 0.8 |
| Household wage income subject to AHV contributions | 3.09 | 1.87 | 0.6 |
| VAT increase of the normal rate | 2.97 | 1.84 | 0.6 |
| mean | 2.87 | 1.93 | 0.7 |

## Most time consuming parts of the generated page by an edit of After a no: share replaced by payroll contributions

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.24 |

## Most time consuming parts of the sample by an edit of Household spending at the normal VAT rate

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.46 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
