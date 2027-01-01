# the time limit of a page (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '3156.9802 ERROR the NPP vote page in German is complete: diff: the page
ends//- with its closing html tag////+ after the loading step "Seite wird erstellt (76 Sek.): ... actual: the page
ends after the loading step "Seite wird erstellt (76 Sek.): Neuberechnung des Rechners" ... took 80.2349 seconds'
if needed"

### Findings of the llm

- the apache log at 15:34:28: "Maximum execution time of 30 seconds exceeded" in `web/formula/formula_calc.php` for
  `http/view.php` with the url `m=16, id=-4109, sc=0, q=de` (the server page of the NPP vote 2027 in German)
- the stack: `system_page::calculation_result` → `ui_list::calculator_sensitivity_filled` → `sensitivity_cell` →
  `calculated_with` → `recalculate` → `formula_calc::result`: the server page has no script, so each cell of the
  sensitivity table calculates the page again, like the pdf report, which has 600 s (`frontend::report_watch`)
- so it is the page itself, not the data api of `2026-12-31_phrase_data_time_limit.md`; the test fetches the page as
  long as the pod sends its steps and allows it 120 s (`language_ui_tests::NPP_POD_TIMEOUT`); the checks of the cut
  page were already skipped by the test

### Decisions of the llm

- like the decision of the developer for the data api ("increase the limit"): a page of `http/view.php` gets
  `frontend::MAX_PAGE_TIME_SEC`, the same 600 s as the report, because the server page of a calculator does the same
  work; a page that ends earlier is not changed by it
- set in the entry script and not in the renderer, because the renderer also runs in the processes of the test run,
  where `set_time_limit` would end the run after the given php time
- the real solution stays the job of `docs/llm/pending.md` "long server processes as jobs", which now lists the page

## Changes

| file | change | reason |
|---|---|---|
| `src/main/php/web/frontend.php` | + `const int MAX_PAGE_TIME_SEC = calculator_report::MAX_TIME_SEC` with the reason | the server page of a big calculator needs more than 30 s php time |
| `http/view.php` | `set_time_limit(frontend::MAX_PAGE_TIME_SEC)` at the start of the page branch (page, csv and file export; the report keeps `report_watch`) | the same |
| `docs/llm/pending.md` | the page in the table of "long server processes as jobs" | the jobs replace the limit later |

checked: the constant resolves to 600 via the PHPUnit bootstrap; PHPUnit OK (2278 tests)

## Unexpected changes

| file | change | reason |
|---|---|---|
