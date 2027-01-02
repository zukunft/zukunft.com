# the cached page after a timeout of the data api (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '710.3539 ERROR the differences of share_buy_sell_abb_no_js.html to the
sample are reported: ... ## Missing in the generated page (92) - heading: ... more ...' if needed"

### Findings of the llm

- `share_buy_sell_abb_no_js.html` (10:56:16) and `table_editor_global_warming_solution.html` (10:52:06) of this run
  have only the menu, the title and the footer (10311 and 51814 instead of 1015632 and 1455692 bytes)
- `/var/log/apache2/error.log` has "Maximum execution time of 30 seconds exceeded" in `phrase_data->export_json`
  (the phraseData api of a calculator page) for ABB share decision (-5599) at 10:51:59 and global warming solution
  (-1333) at 10:52:00, and for the NPP vote (-4109) and example portfolio split (-4851) at 10:43:54 to 10:44:01
- the four view groups of `test_processes` render the heavy pages beside the unit tests at the same time
- `frontend::url_to_html_cached` saved each rendered page in the html page cache, also if the rendering has reported
  a problem; so the ABB page without data of the timeout at 10:51:59 was served again at 10:56:16 without a new
  timeout and without the message, which `save_html_page` strips; on a pod every later visitor would get it
- not the cause: the changes of the fifth wave (PHPUnit writes no file and has no db; the two removed `->usr` lines
  only created a dynamic property that nothing reads)

### Decisions of the llm

- a page is cached only if its rendering has reported no problem (`$msg_ui->is_ok()`, which an info or a warning
  keeps true), like the api answer of a failed request (`db_cache_page_write_tests`: "the api message of a failed
  request is not cached")
- the 30 seconds of `max_execution_time` and the load of the parallel groups stay as they are: a question to the
  developer
- the three snapshots stay as the run has written them, because a resource file is changed only by a test run or the
  developer

## Changes

| file | change | reason |
|---|---|---|
| `src/main/php/web/frontend.php` | `url_to_html_cached` saves the rendered page only `if ($msg_ui->is_ok())`, else a debug line; the docblock says so and its long line is wrapped | a page without data stayed in the cache |
| `src/test/php/unit_write/db_cache_page_write_tests.php` | + after the drop of the complete cache: the about page rendered by `url_to_html_cached` without a user is cached, and not with a message set to not ok (by the status only, like the api message test); the cache is dropped again at the end; three long lines wrapped | follow-up request "yes, add the write test" |
| `src/main/php/web/frontend.php` | the guard of `render_url` for a missing view cache also calls `$msg_ui->set_not_ok()` before it returns the error text | follow-up request "yes, change the guard in frontend.php": the error text with an ok message was cached as the page |
| `src/test/php/PHPUnit/FrontendTest.php` | + `test_url_to_html_without_view_cache`: the message is not ok and the error is counted once; + `busy_log_writer` like the other web tests, with a stand-in for the time sections and without backend types | the same |
| `src/main/php/web/frontend.php` | the guard of `render_url` also stops a render whose request cache `$dto` has no types, in its own `elseif` branch with its own error text (first merged into one condition for the single return, then split again by the developer: "the error message may be less specific, which is not the target", now a rule in `docs/llm/structure.md` and `coding.md`); the docblock of `$dto` names the types | follow-up request "yes, check the callers and change the guard": the components read the types from `$dto`, `permitted_view` from `$this->dto`; every caller passes `$ui->dto`, a clone of it or a copy of its `typ_lst_cache` (`system_view_ui_tests`, `test_admin_dashboard::dto`, each `user_request`), so only a call without a request cache is stopped |
| `src/test/php/PHPUnit/FrontendTest.php` | + case: a loaded view cache with a request cache without types also sets the message to not ok | the same |

## Open

- the timeout of `phrase_data->export_json` with the parallel view groups: see
  `2026-12-31_phrase_data_time_limit.md`

## Unexpected changes

| file | change | reason |
|---|---|---|
| `src/test/php/unit_write/db_cache_page_write_tests.php` | the two page tests load the frontend cache via the api first (`load_cache` with its own assert); they run only if it is loaded, else a warning; for them the global `$ui_sys` is the loaded cache with an empty `config_ui` (like `url_test_base`) and is set back afterwards | test.php: "frontend view cache not loaded before url_to_html for view "167"" twice: the `$ui` of the test had only saved pages, so `url_to_html` returned its error text with an ok message, which was even cached, so the first assert passed without a page |
| `src/test/php/unit_write/db_cache_page_write_tests.php` | the two renders pass the loaded request cache `$ui->dto` to `url_to_html_cached`, like `http/view.php` | test.php: "cmp_typ are empty", "pos_typ are empty", "msk_sty are empty" and "program code for component "system title about" ... missing" for each of the two renders: without the parameter each render got a new empty `data_object`, from which the components read their types; the guard of `render_url` checks `$this->dto`, which was loaded, so it did not stop the render |
