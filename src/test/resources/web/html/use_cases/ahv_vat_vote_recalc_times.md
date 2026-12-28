# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test writes the report again by each run and never compares it.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page |
|---|---:|---:|
| html size (kB) | 131 | 99 |
| load until the test script (ms) | 51.26 | 40.36 |
| test call of the page load (ms) | 146.42 | 65.60 |
| test call of the edits (ms) | 381.78 | 377.81 |
| test call of the parts of an edit (ms) | 100.09 | 83.93 |
| fields measured | 10 | 10 |
| fields not measured | 26 | 13 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample |
|---|---:|---:|---:|
| Weight of the unfunded part | 2.60 | 1.74 | 0.7 |
| VAT increase of the normal rate | 2.77 | 1.73 | 0.6 |
| Household wage income subject to AHV contributions | 2.87 | 1.71 | 0.6 |
| After a no: share replaced by payroll contributions | 2.73 | 1.69 | 0.6 |
| Household spending at the normal VAT rate | 3.09 | 1.65 | 0.5 |
| After a no: share replaced from the federal budget | 2.63 | 1.60 | 0.6 |
| Pass-through of the VAT increase to prices | 2.67 | 1.59 | 0.6 |
| mean | 2.77 | 1.67 | 0.6 |

## Most time consuming parts of the generated page by an edit of Weight of the unfunded part

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.22 |

## Most time consuming parts of the sample by an edit of Household spending at the normal VAT rate

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.29 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
