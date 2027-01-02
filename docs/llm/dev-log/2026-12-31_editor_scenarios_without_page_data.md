# the editor scenarios on a snapshot without page data (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '2238.3948 ERROR a column added to another tier is sent as new follower and
tier triples: diff: //-{ "pod": "zukunft.com", "type": "updatePut", ... actual: the scenario has not ended in the
headless browser, expected: { ...' if needed"

### Findings of the llm

- the scenarios of the table editor run in a copy of the snapshot `use_cases/table_editor.html`
  (`use_case_ui_tests::scenario_page`); in the same test run, at 14:51:00, the view test has written to it the page
  without data, because the phraseData api had ended by its time limit (`2026-12-31_phrase_data_time_limit.md`)
- the seed of that page (`system_page::CALC_EDITOR_SEED_ID`) is `[]`, so the editor has no table to act on and each
  scenario ends without a message: about 23 errors that exist only because of the snapshot without data
- the calculator editor (scenarios and import) and the NPP vote editor (arguments) run in a snapshot copy the same way

### Decisions of the llm

- by `docs/llm/dependent-errors.md`: each scenario test first checks that the seed of its snapshot has data, with one
  assert per snapshot, and skips its scenarios with a warning if not; the import test of the calculator editor only
  skips, because the scenario test before it has asserted the same snapshot
- the check reads the json of the seed and not e.g. the size of the file, so it does not depend on the amount of data
- the snapshot itself is not touched: it is written by a test run or restored by the developer

## Changes

| file | change | reason |
|---|---|---|
| `src/test/php/unit_ui/use_case_ui_tests.php` | + `has_page_data` (the seed of a snapshot has data) and `use_case_file` (the path, also used by `scenario_page`); `table_editor_scenario_tests`, `calculator_editor_scenario_tests` and `calculator_editor_argument_tests` assert the data of their snapshot and skip with a warning without it; `calculator_editor_import_tests` skips with a warning | the scenarios on a snapshot without data reported about 23 dependent errors |

checked by a scratch copy of `has_page_data` on the snapshots: the `table_editor.html` on disk has no data, the
three snapshots of HEAD and the calculator and NPP editor on disk have it

## Unexpected changes

| file | change | reason |
|---|---|---|
