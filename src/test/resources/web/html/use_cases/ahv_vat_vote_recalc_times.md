# Recalc times of ahv_vat_vote.html and ahv_vat_vote_sample.html

How long a page takes until it shows its results again after a changed field, measured in a headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first number fields and selections of a page gets the next step or option and then its number again, each with an input and a change event like a user who types and leaves the field, and the time of a field is the mean of its edits until the browser has laid out the page with the new results. The parts are measured in a page load of their own with the edits of the slowest field: the steps that the page measures itself, which include the parts that they call, and by their own time the functions of the page scripts, also the inner ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; the profiler makes each call of a function slower, so a function with many short calls looks slower than it is. The times change from run to run, so the test never compares the report, but writes it again only if a number of the page load or of the edits has changed by more than a factor of 10 or another text except the parts has changed; the previous generated is the number of the generated page in the written report and the change factor of a row the biggest one of its numbers against it, with ! if the row has changed by more or is new.

browser: librewolf, timer resolution: 0.02 ms

## Page load

| | sample | generated page | previous generated | change factor |
|---|---:|---:|---:|---:|
| html size (kB) | 131 | 99 | 99 | 1.0 |
| load until the test script (ms) | 47.66 | 50.10 | 33.06 | 1.5 |
| test call of the page load (ms) | 76.03 | 80.98 | 50.44 | 1.6 |
| test call of the edits (ms) | 380.17 | 405.87 | 355.13 | 1.1 |
| test call of the parts of an edit (ms) | 129.59 | 91.76 | 67.53 | 1.6 |
| fields measured | 10 | 10 | 10 | 1.0 |
| fields not measured | 26 | 13 | 13 | 1.0 |

## Time of an edit (7 fields of both pages)

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| Household wage income subject to AHV contributions | 2.41 | 2.05 | 0.9 | 1.08 | 1.9 |
| Household spending at the normal VAT rate | 2.65 | 2.05 | 0.8 | 0.97 | 2.1 |
| Pass-through of the VAT increase to prices | 2.39 | 2.03 | 0.8 | 0.90 | 2.3 |
| VAT increase of the normal rate | 2.48 | 1.87 | 0.8 | 1.11 | 1.8 |
| Weight of the unfunded part | 2.59 | 1.87 | 0.7 | 1.02 | 2.0 |
| After a no: share replaced from the federal budget | 2.65 | 1.86 | 0.7 | 1.07 | 2.1 |
| After a no: share replaced by payroll contributions | 2.62 | 1.85 | 0.7 | 1.12 | 1.9 |

## Mean time of an edit of these fields

| field | sample (ms) | generated page (ms) | generated / sample | previous generated | change factor |
|---|---:|---:|---:|---:|---:|
| mean | 2.54 | 1.94 | 0.8 | 1.04 | 1.9 |

## Most time consuming parts of the generated page by an edit of Household wage income subject to AHV contributions

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 38.00 | 0.28 |

## Most time consuming parts of the sample by an edit of After a no: share replaced from the federal budget

The functions and the html by their own time without the functions that they call (1 of 1):

| part | kind | calls per edit | ms per edit |
|---|---|---:|---:|
| set innerHTML | html | 63.00 | 0.32 |

## Measured fields of only one page (6)

- sample: Weight: personal gain
- sample: Weight: money from the rich to the poor
- sample: Weight: money from the old to the young
- generated page: VAT revenue per point of the normal rate
- generated page: Revenue per point of AHV payroll contributions
- generated page: Share of the payroll contribution borne by the employee
