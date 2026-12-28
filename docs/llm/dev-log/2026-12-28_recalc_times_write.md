# recalc times write (2026-12-28)

## Request

"see /docs/llm/coding.md and update the *_times recalc files only if the time changes with a relevant amount. for
the time limits you can use a simple const in test because this is test only."

Decisions:
- a relevant amount is a factor (`recalc_times::RELEVANT_FACTOR = 3.0`), not a number of milliseconds, because the
  times of the pages differ from 0.6 ms to 1.6 s; between two runs a mean edit time differs by about a fifth, but a page
  load and a test call sometimes by a factor of two to four if the pc is busy; on the committed reports of the last six
  runs the factor 3 writes 16 of 45 reports instead of all (factor 2: 25), mostly with a changed page size or in a busy run
- only the head, the page load and the edit table of a report are compared, ignoring the order of their rows; the parts
  tables are left out, because which parts are the most time consuming changes by each run
- in these tables a number with decimals is a time (or the ratio of two times) and is compared by the factor; every other
  text, e.g. the size of a page or a field, is compared exactly, so that a changed page still writes its report

### Follow-up request of 2026-12-28

"see /docs/llm/coding.md and increase the time change limits so that usually no *_times.md file is updated"

Decisions:
- `RELEVANT_FACTOR = 10.0`: on the reports of the last seven runs (the six committed ones and the one of 12:14) no report
  is written again (factor 5: 4 of 55), also not after the busy run 0af37389e, whose times were up to seven times longer
- every number is compared by the factor, also the size of a page and a count, because the size changed by a few kB in
  three of the seven runs; a changed field, load step or browser and a measurement that has not ended still write
- the intro names no factor, so that a later change of the factor does not write all reports again

### Follow-up request of 2026-12-28 after the rebase onto develop

"change the tests of *_times.md files so that in most cases the files are not updated"

Decisions:
- the rebase had kept `recalc_times.php` but not `system_views_read_tests.php`, so the test wrote every report again;
  its changes are added again as they were after the first follow-up

### Follow-up request of 2026-12-28 for the rollback

"before a *_times.md file is checked the uncommited changes should be reset so an rollback should be done"

Decisions:
- `test_base::rollback_path_file` writes the text that git has committed back to the file before it is compared, so a
  report differs from the committed one only after a relevant change; the text is read by `git show HEAD:./<file>`
  and written by `update_path_file`, so that git itself never changes the working tree
- a file that git does not know, e.g. the report of a new page, and a folder without git or whose git refuses the
  user, e.g. on a pod, stay as they are
- the unit test uses a git repository in a temp folder, whose commit ignores the git config of the developer

### Follow-up request of 2026-12-28 for the tolerance and the change in the report

"add to the *_times.md report at least what has been the first change above the tolerance and add the tolerance to the
*_times.md reports"

Decisions:
- the head names the tolerance (`RELEVANT_FACTOR`) in a line of its own, which is compared like the other lines, so
  that a new factor writes the reports again; the intro refers to it instead of naming the rule
- `recalc_times::relevant_change` replaces `is_relevant_change` and returns the first change in the order of the new
  report, e.g. `Page load, load until the test script (ms), generated page: 3.00 to 33.00`, a new or a removed line or
  cell, `no earlier report` or '' if the old report can stay; the change is cut to 120 chars, so that a changed intro
  does not fill the report twice
- the line of the first change is written below the tolerance and left out of the compare, because it differs by each
  write; to find a cell, its key uses the title of the column instead of its number

### Follow-up request of 2026-12-28 for the change factor column

"add another column with change factor as it is used for the detection if the report should be updated and an
indication with '!' if the change is above the threshold. with that the [tolerance and first change lines] can be
removed."

Decisions:
- the page load and the edit table get the column `change factor`: the biggest factor by which a number of the row has
  changed against the committed report, with `!` if a cell of the row is above `RELEVANT_FACTOR`, has another text or is
  new; the compare and the column use the same `change_factor`
- the column is left out of the compare, because it differs by each run
- the tolerance and the first change line go; the intro names the factor and the mark, so that a new factor still
  writes the reports again
- `report` gets the committed report instead of the change and `is_relevant_change` returns a bool again; a removed row
  or a changed line outside of the two tables still writes the report, but shows only in its diff

### Follow-up request of 2026-12-28 for the previous time

"in the *_times.md files try to add a column 'previous generated' that contains the time before the update"

Decisions:
- both tables get the column `previous generated` before the change factor: the cell of the generated page in the
  committed report, empty for a new row
- the column is left out of the compare like the change factor, because it comes from the committed report

### Follow-up request of 2026-12-28 after the review

"yes, fix the mean row collision and the docblock and the other two small issues"

Decisions:
- the mean of the fields gets a table of its own, because a field can have any label and in the same table a field
  labelled `mean` would lose its row, its previous time and its compare
- an empty cell is written with one space, so that the head of the page load starts with `| |` as before

### Follow-up request of 2026-12-28 for the threshold

"for the *_times.md files set the threshold for the 'change factor' to 7 so that much less changes are reported", then
after the question that 7 reports more changes than the 10 of now: "raise to 20"

Decisions:
- `RELEVANT_FACTOR` is 20, so that only a change of more than twenty times writes a report again; the intro names the
  factor, so the next run writes all reports once

Then: "set the factor back to 10 because the reason for the report is an empty previous"; `RELEVANT_FACTOR` is 10
again, so in the end this follow-up changes nothing

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/test/php/utils/recalc_times.php` | consts 77-106, after `slowest_field` 263 | `RELEVANT_FACTOR`, `INTRO`, `is_relevant_change` and its helpers | decide whether a new report differs from the written one by more than the noise of a run |
| `src/test/php/unit_read/system_views_read_tests.php` | `run_recalc_times` 2296-2378 | the write only on a relevant change and its unit tests | the reports change only if a time has changed by a relevant amount |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/*_recalc_times.md` | 5 (intro) | 5 | the first run writes all reports once, because the intro names the new rule; after that only on a relevant change |

## Unexpected changes

| file | old lines | new lines | reason |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/*_recalc_times.md` | 7 (browser) | 7 | the run of 12:14 has used firefox, because librewolf is no longer installed |
| `src/test/php/utils/recalc_times.php` | `RELEVANT_FACTOR = 3.0`, `is_time`, intro with the factor | `RELEVANT_FACTOR = 10.0`, every number by the factor, intro without the factor | follow-up request |
| `src/test/php/unit_read/system_views_read_tests.php` | the test of a changed size | the size in the negative test, the test of a changed field | follow-up request |
| `src/test/php/unit_read/system_views_read_tests.php` | `run_recalc_times` as before the rebase onto develop | the write only on a relevant change again | follow-up request after the rebase |
| `src/test/php/utils/test_base.php` | after `can_write` | `rollback_path_file`, `committed_file` and the `GIT*` consts | follow-up request for the rollback |
| `src/test/php/unit/lib_tests.php` | after the tests of `can_write` | the tests of the rollback and `git_folder` | follow-up request for the rollback |
| `src/test/php/unit_read/system_views_read_tests.php` | `run_recalc_times` | the rollback of a report before it is compared | follow-up request for the rollback |
| `src/test/php/utils/recalc_times.php` | `is_relevant_change`, the keys of `summary_cells` by the number of the column, `INTRO` | `relevant_change`, `place`, the `TOLERANCE_*` and `CHANGE_*` consts, `report` with the change, the keys by the title of the column, `INTRO` with the tolerance | follow-up request for the tolerance and the change |
| `src/test/php/unit_read/system_views_read_tests.php` | the tests of `is_relevant_change` | the tests of `relevant_change`, of the tolerance and of the line of the change; the write with the change | follow-up request for the tolerance and the change |
| `src/test/php/utils/recalc_times.php` | `relevant_change`, `place`, the `TOLERANCE_*` and `CHANGE_*` consts, `report` with the change | `is_relevant_change`, `change_table`, `change_cell`, `change_factor`, `cell_key`, `row`, `report` with the committed report, `INTRO` with the factor and the mark | follow-up request for the change factor column |
| `src/test/php/unit_read/system_views_read_tests.php` | the tests of `relevant_change`, of the tolerance and of the line of the change | the tests of `is_relevant_change` and of the change factor column; one report for the compare and the write | follow-up request for the change factor column |
| `src/test/php/utils/recalc_times.php` | `change_table` with the change factor, `summary_cells` without it | `change_table` also with the previous time, `summary_cells` without both, the `*_PAGE` and `NOT_COMPARED_TITLES` consts, `INTRO` | follow-up request for the previous time |
| `src/test/php/unit_read/system_views_read_tests.php` | the rows of the change factor tests | the rows with the previous time | follow-up request for the previous time |
| `src/test/php/utils/recalc_times.php` | the mean row in the table of the fields, `row` with two spaces for an empty cell, docblock of `summary_cells` | `MEAN_SECTION`, `MEAN_ROW`, the table of the mean, `row` with one space, docblock | follow-up request after the review |
| `src/test/php/unit_read/system_views_read_tests.php` | `RECALC_NEW_ROW` with two spaces | the tests of the mean row and `RECALC_NEW_ROW` with one space | follow-up request after the review |

Lessons learned:
- the committed reports had been written by a busy run, so a compare with them shows the noise of two runs at once
- a page changes its size by a few kB in almost every second run, so only a changed text is no reason for a report
