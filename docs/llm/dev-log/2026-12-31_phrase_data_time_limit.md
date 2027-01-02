# the time limit of the phrase data api (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '549.2787 ERROR view Table editor: diff: 4292//->{"pod":"zukunft.com",
"type":"phraseData",... took 112.4523 seconds ... updated .../table_editor.html ... ERROR the differences of
table_editor.html to the sample are reported ...' if needed"

### Findings of the llm

- the generated page "sector of revenue - Table editor" has no phrase data: the api `api/phraseData` has ended at
  14:50:59 with "Maximum execution time of 30 seconds exceeded" for phrase -5988 (the triple "sector of revenue"); one
  second later the test has written the page without data to `table_editor.html` and its diff report
- the same error of the api today, always while the view groups run in parallel:

  | time | phrase | page |
  |---|---|---|
  | 10:43:54 | -4851 | example portfolio split |
  | 10:43:57, 10:44:01 | -4109 | NPP vote 2027 (editor pdf) |
  | 10:51:59 | -5599 | ABB share decision |
  | 10:52:00, 13:18:42, 14:52:46 | -1333 | global warming solution (table editor) |
  | 13:19:19 | (`valueList` api) | |
  | 14:50:59 | -5988 | sector of revenue (table editor) |

- each timeout has stopped in another line (`phrase.php`, `library.php`, `combine_named.php`, `group_id_url.php`), at
  14:50:59 in the row mapping of `phrase_list->load_by_ids`; the id index of the list (`ListOfIdObjects::id_pos_lst`)
  stays valid while rows are added, so there is no loop over the list per row: the 30 seconds are the work of many rows
- the limit counts the php time of the request on linux, not the time of the database or of a wait; so the export
  itself needs close to 30 seconds and goes over it when the parallel processes slow down the cpu
- the frontend calls the api without a curl timeout (no `CURLOPT_TIMEOUT` in web/ or shared/), so it waits for a
  longer answer; the pod keeps no times of the api requests (`system_times` has only the rows of one test)

### Decisions of the llm

- the export of a phrase that is not yet in the api cache gets `phrase_data::MAX_TIME_SEC` (first 120 s) via
  `set_time_limit` like the report (`frontend::report_watch`, 600 s) and the import (`import::MAX_IMPORT_TIME_SEC`);
  an answer from the cache keeps the limit of the server
- no unit test: the limit is a call of the entry script, which the next test run shows by no timeout in the apache log
- the `valueList` api keeps its limit, because it has run out of time only once

### Decision of the developer

- follow-up request "for 'Why one export needs about 30 seconds of CPU at all ...' increase the limit": no profile of
  the export now, but more time; the limit is 600 s like the report, because the page and its report read their data
  from this export (`view_exe::add_calculator_data` → web `phrase_data::load_from_walk`), so 120 s would have ended a
  report that is still within its own 600 s

## Changes

| file | change | reason |
|---|---|---|
| `src/main/php/cfg/export/phrase_data.php` | + `const int MAX_TIME_SEC` with the reason, first 120, then 600 | the export of a big calculator takes up to the 30 s limit; 600 s by the decision of the developer |
| `api/phraseData/index.php` | `set_time_limit(phrase_data::MAX_TIME_SEC)` before `export_json` of an answer that is not cached | the same |

## Open

- a request of a big phrase keeps a server process for up to 600 s; the api is open to every user with a db id, so
  the developer decides whether that is acceptable for the pods or e.g. only for the own frontend
  (`server_guard::from_own_frontend`); planned as a job: `docs/llm/pending.md`, "long server processes as jobs"
- the snapshots on disk with the page without data: `table_editor.html`, `table_editor_diff.md` and
  `table_editor_global_warming_solution.html`, which are written only by a test run or restored by the developer

## Unexpected changes

| file | change | reason |
|---|---|---|
