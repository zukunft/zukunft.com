# warnings in the system log (2026-12-18)

Not committed yet, part of #267. This log was started after the change: the switch of the warnings to the system log
was made as a side change of finding 7 (the sys_log throttle) of `docs/llm/pending.md` without a log file, and
several `test/test_part.php` runs have shown its follow-ups since. So the expected changes are reconstructed from that
side change, the side effects are those that a check of the blast radius before the first edit would have named, and
every follow-up found by the runs is a row of "Unexpected changes".

## Request

Developer request of 2026-12-18: "create the new task for the warnings with a log file and remember to check the max
blast radius before doing ANY change".

The cause: `log_warning_msg` tells the user that the admin has been informed, but `log_msg` wrote a sys_log row only
from an error on, because it compared the level with `>` to `text_log::LOG_LEVEL` (the warning level), so a warning
was written nowhere. Since the change, a warning is written to the sys_log, and `sys_log_read_tests` names each warning
of a test run as an open entry, which the developer fixes at its cause (coding.md lines 131 and 132), never by a
skipped report.

### Follow-up request of 2026-12-18

"see /docs/llm/coding.md and try to fix '<the open entries of sys_log_read_tests: config_numbers 9, db_object_seq_id_user 2>'
which probably means to fix all the warnings: <the 79 rows of the system log of a reset_db and test_part run>".
Decisions of the developer: add all missing speeds to `config.yaml` incl. users and verbs (id shift accepted), a
warning that a test provokes on purpose is kept on its message by `log_test_only` (a db close only where no message
is at hand), `mailto` is a linked url scheme, and the envelope keys of an import file are accepted like in
`message_check` with the gap in `pending_prio_2.md`.

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `cfg/log_text/text_log_functions.php` | `log_msg`, level compare with `>` | `sys_log_level_written` 696-700 with `>=` | a warning is written to the sys_log, because the user is told that the admin has been informed |
| `unit/sys_log_tests.php` | — | 246-251 | a warning and an error are written, an info is not |
| `unit_write/a_selected_test.php` | `sys_log_read_tests` switched off | switched on 791 | the run names the open entries that it has left |

## Changes that the expected changes might cause

The blast radius is every caller of a warning: 206 calls of `log_warning` and `log_warning_msg` in `src/main`, of
which each one that a test or a page reaches writes a row.

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| every file with a `log_warning` that a test reaches | — | — | each warning is an open entry of `sys_log_read_tests` until its cause is fixed; a run shows only the warnings that the dedup per request (`log_msg_repeated`) and the throttle (`sys_log_insert_allowed`) let through, so the number of runs is unknown |
| `cfg/log_text/text_log_functions.php` | `log_msg` | — | a warning before the db setup has filled the levels, the functions and the system users fails on a foreign key |
| `cfg/log_text/text_log_functions.php` | `log_msg` | — | a warning without function name is named after the function that `php_function_from_exception` finds |
| `resources/api/sys_log_list/sys_log_list_setup.json` | — | — | the api fixture of the setup entries if a warning of the setup is written |
| a pod | — | — | an installed pod writes the warnings of its users, so its sys_log grows up to the throttle, and each warning is a db insert of a page (task 6, the 30 s of php) |

## Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `cfg/log_text/text_log_functions.php` | `log_msg`, `log_err`, `log_fatal_db`, `log_fatal` | `log_caller_trace` 994, calls 294, 576, 636, 905 | an entry without function name was named after the log file itself; the frames of the log file are cut, so that the caller names it |
| `unit/sys_log_tests.php` | — | "caller of the log functions" 268 | the cut of the log frames, with a caller-only trace as negative |
| `cfg/db/sql_db.php` | `load_db_code_link_file` | 1665 | since 2026-02-18 the csv update mapped the database row into the csv object and wrote the old values back, so the fallback function "no function name detected" taken by an early warning was never corrected |
| `cfg/log_text/text_log_functions.php`, `cfg/helper/system_object.php`, `cfg/db/sql_db.php`, `unit_write/all_unit_write_tests.php` | `log_msg`, `setup_db`, `run_db_recreate` | `log_setup_note` 808, `sys_log_ready` 106, 1198, 1274, 262 | the entries of the db setup go to the text error log until the setup has filled the code links and synced the sequences (developer decision of 2026-12-18), so the foreign key error of the level 4 is gone |
| `unit/sys_log_tests.php` | `assert_greater_zero` on `default_id` | `assert_key_exists` 398 | "number -1 != 1" did not explain itself; the failure lists the preloaded functions |
| `unit_read/sys_log_read_tests.php` | `log_functions` | 124 | the open entries show the text of the newest entry of each function, so that a failure names the problem |
| `cfg/word/triple.php`, `unit/triple_tests.php` | `row_mapper_sandbox` | 397, "unit triple on load" 360 | a unit triple such as "m/s" has the from phrase 0, which the row mapper took as a phrase id ("id of a phrase is not expected to be zero"); skipped like in `api_mapper` and `triple_list` |
| `cfg/helper/db_object_seq_id_user.php`, `cfg/sandbox/sandbox.php`, `unit/sandbox_tests.php` | `row_mapper` | `row_user_is_owner` 147, 169, 362, 1000 | the user id of a sandbox row is its owner, so every load of an object of another owner warned that the user ids do not match; **to be replaced**: the change skips the report instead of fixing the caller (coding.md line 131), the fix belongs into `sandbox::row_mapper_sandbox` |
| `cfg/sandbox/sandbox_multi.php`, `unit/value_tests.php` | `no_diff`, `report_empty_write` | `diff_fields` 4341, 3891, 4080, 545 | "the user overwrite … is not saved" did not say why; the warning names the fields of the compare with the standard row |
| `cfg/group/group.php`, `unit/group_tests.php` | `load_standard` with the mapper of `sandbox_multi` | `row_mapper_sandbox_multi` 254, 343 | the standard row of a group was mapped without the description that its query selects, so each import of a value with a description found a change that the insert of the user row could not write (95 warnings) |
| `cfg/helper/db_object_seq_id_user.php`, `cfg/system/job.php` | `db_fields_changed` | 411, 814 | the elements and the jobs looked up their table of the change log also for a write without log, although they have none ("Type id not found for elements") |
| `unit_read/sql_db_read_tests.php` | `assert_table_field_preload` | 126, 133 | the check of the change fields looked up the helper field `verb_id` of the users before it skipped it; a missing table or field is reported by the assert of the check |
| `resources/config.yaml` | — | — | the delete speeds and the store speed of the elements under `objects second` are missing, so the deletes and the element refresh use the fallback; moved to `pending_prio_2.md` by the developer, so these warnings stay open entries until then |
| `cfg/log_text/text_log_functions.php`, `unit/sys_log_tests.php`, `unit_write/a_selected_test.php` | `sys_log_level_written` 696-700 with `>=`, 245-248, 789-790 | with `>`, 244-247, 789-790 | set back for the commit of finding 7, so that the throttle fix is committed after one error free `test/test.php` independent of the open warnings (developer decision of 2026-12-18); switched on again as the first step of this task (reminder on top of `pending.md`), which also turns the test "... but a warning not yet" into a positive one; the fixes above stay, because they hold for the errors too or remove a cause |
| `cfg/helper/db_object_seq_id_user.php`, `cfg/sandbox/sandbox.php`, `unit/sandbox_tests.php` | `row_user_is_owner` | removed | the review of 2026-12-18: with `>` it has no effect, so it is removed for the commit of finding 7; this task fixes the warning that the user ids do not match in `sandbox::row_mapper_sandbox` |

| `cfg/sandbox/sandbox.php`, `cfg/log/change_log.php` | `row_mapper_sandbox`, — | `row_mapper_sandbox`, `row_mapper` | the user of a sandbox row is its owner and of a change row its author, so both hand the row without the user to the user check of `db_object_seq_id_user::row_mapper` (like `job`); the check stays for the classes whose row names the user of the object |
| `api/ui_config.php`, `cfg/helper/data_object.php`, `cfg/import/import.php` | `read_db_cache`, `del_types` callers | `user::system()` | the types cache row is written by the system user, but was loaded with the requesting user |
| `cfg/sandbox/sandbox_link.php` | `get_obj_with_same_id_fields`, `db_fields_changed` | `$chk_msg`, `!$is_delete` | the type link check used the message of the caller instead of its own; a delete of a user link looked up change fields of the link that the user table has not ("Type id not found for 104view_id") and that the delete never uses |
| `cfg/sandbox/sandbox_list_named.php`, `cfg/helper/type_object.php` | `insert`, `get_similar` | — | the first import filtered by an empty name list ("Phrases to delete are missing."); a verb of a user without code id warned that the code id must be set |
| `cfg/helper/data_object.php` | `save_formulas` | cache merge | the saved formulas were not in the term cache of the element refresh, so "increase" missed "this" and "prior" (to be confirmed by the run) |
| `cfg/component/component_link.php`, `cfg/log/change_log.php` | `get_similar`, `create_log_references` | `predicate_name`, `VALUE_LINK` branch | a link has a predicate, not a type; the obsolete value links have no class, so their log fields come from the csv only |
| `resources/config.yaml`, `triple_list.php`, `formula_list.php`, `component_list.php` | `objects second`, `max levels` | create/store users and verbs, store elements, delete block, max levels of formulas and components | the missing speeds; the max levels are read without `import`, where the existing value of the triples is; `users` is a new word, so the word ids shift (re-pin) |
| `cfg/import/import.php`, `pending_prio_2.md` | `put` | — | the envelope keys are accepted like in `message_check` (developer decision) |
| `log_text/text_log_functions.php`, both `user_message.php`, `Message.php`, `import_file.php`, `unit/sys_log_tests.php` | — | `log_warning_on_msg` | a warning that a test expects is kept on its message (`log_test_only`), like an internal error |
| `unit_ui/use_case_ui_tests.php`, `unit_write/import_write_tests.php` | — | `log_test_only` | the stale result, the differing value, the ambiguous cells and the three failing imports are expected warnings |
| `web/html/html_base.php`, `utils/test_cleanup.php`, `unit_write/language_write_tests.php`, `unit_ui/base_ui_tests.php`, `unit_ui/system_view_ui_tests.php` | `LINK_SCHEMES`, `ref`, `close_log` | `mailto`, `blocked_link_text`, shared `close_log`/`open_log_ids` | the mail link of the about page; the blocked javascript link of a test is closed in the db, because `ref` has no message |
| `unit_ui/base_ui_tests.php` | two confirmed adds without name | with `NAME` | a confirmed add always has a name, so the warning of the mapper was right |
| `messages/base_views.json`, `messages/assigned_views.json` | `assigned` of "Ranking", "Biological", "Currency" | views re-declared by name in `assigned_views.json` | country and currency are imported after `base_views.json`, so the links move to the file that is imported after them; "Tomatoes" is defined in no file, so the assignment of "Biological" is dropped (developer request "fix the base_views.json view assignments too") |
| `cfg/view/view.php`, `cfg/view/view_list.php`, `cfg/helper/data_object.php`, `unit/view_tests.php`, `unit_read/view_read_tests.php` | `set_term_links_by_db_name` | with `$file_name`, `log_warning_on_msg` | the warning said "created", although nothing is created, and missed the file; the stray docblock of `save_term_links` is back above its function |
| `api/controller.php`, `shared/api.php`, `unit/system_tests.php` | `check_api_msg` | an answer with `message` is the body | the error answer of `get_response` has no header by design and `config::load` shows its text, so it is no missing header (developer request "fix the message header missing warning too") |
| `unit_ui/base_ui_tests.php` | about page compare | `assert_html_page` | the mailto link of the about page is the expected result of allowing mailto, but the plain `assert` never updates `about.html`, unlike `167_about.html` |
| `api/controller.php`, `shared/api.php`, `unit/system_tests.php` | `check_api_msg` | `is_answer_without_header`, `HEADER_MISSING` | the answer of a saved change is `{"id": n}` without header by design (`curl_response`), so every successful put, post or delete of the frontend logged a missing header |
| `cfg/word/word_list.php`, `unit_write/word_list_write_tests.php` | `foaf_level` | `while` instead of `do … while`, `EMPTY_SEARCH` | the first loop ran also for an empty start list e.g. the words of a phrase list with only triples, which the loader reports as a search without words |
| `utils/test_base.php` | `assert_save`, `assert_update`, `assert_del` | `clone_reset(true)` | the reload ran without user and got the owner of the row only from the mapper of `db_object_seq_id_user` (with the warning "object user id 0 does not match"), which the sandbox mapper no longer hands the owner; the horizontal write tests failed with "user is … (3) instead of """ |
| `create/test_db_load.php` | `add_phrase_group` | `get_by_phrase_list` with `$do_save = false` | the helper asked for the save of a group name, which `get_by_phrase_list` cannot do yet; nothing was ever saved, so the result of the tests stays the same |
| `cfg/phrase/phrase_list.php`, `unit_read/phrase_list_read_tests.php`, `unit_write/a_selected_test.php` | `load_by_phr` | the triples only, with a TODO for the linked words | the linked words were loaded for a new, always empty word list, which never added a word but reported "The word list is empty" for each call; the result is the same, so `list_global_problem_children.csv` stays |
| `api/controller.php`, `shared/api.php`, `unit/system_tests.php` | `check_api_msg` | a json list is the body, `header_missing_text` | a list api e.g. `wordList` sends `api_json([])`, a json list without header (see the TODO of `web/system/sys_log_list.php`); the warning about any other answer without header names its fields, so the next run shows the api |
| `shared/helper/Message.php`, both `user_message.php`, `unit/sys_log_tests.php` and the 18 callers (`sandbox_value_list`, `value_base`, `data_object`, `view`, `formula`, `web/value/table_chart`, `web/value/value_list`, `web/phrase/phrase`, `web/phrase/phrase_list`, `web/html/html_base`, `web/component/execute/ui_list`) | `add_warning_with_vars` | `add_finding_with_vars` | a finding in the data of the user is not written to the system log (developer decision of 2026-12-19): row limit, result differs from page or value, unknown sort, table order or design, chart type or columns, calculator results and cells, scaling words and formula, import source group and component position, latex change, wikipedia without wikidata; the warnings for the admin or the code (missing function overwrite, db setup, backend version, table columns not implemented, scaling without user or phrases, triple type) still use `add_warning_with_vars` |
| `cfg/sandbox/sandbox.php`, `sandbox_multi.php`, `sandbox_typed.php`, `sandbox_link_named.php`, `cfg/import/update_put.php`, `web/sandbox/sandbox_code_id.php`, `sandbox_named.php`, `sandbox_value.php`, `db_object.php`, `web/component/component.php`, `web/word/word.php`, `web/word/triple.php`, `shared/helper/Message.php`, both `user_message.php`, `unit/sys_log_tests.php` | `add_warning_with_vars` (20 refusals) | `add_finding_with_vars` | the refusals of a user change are not written to the system log either (developer decision of 2026-12-19): protection raise or reduce denied, delete in use, code id or type change, empty name, unchanged put, unknown type name or code id, triple without phrases, object not found, failed input validation |
| `http/view.php` | blocked change view | — | the blocked change request of a user without login is only told to the user (`CHANGE_BLOCKED_FOR_IP_USER`) and no longer logged as "change view … requested by the blocked user …" (developer decision of 2026-12-19); no test of its own, because the log text names the ip user, which the test does not know, so the check of the run that no open entry is left is the guard |
| `shared/enum/sys_log_levels.php`, `db_code_links/sys_log_levels.csv`, `log_text/text_log_functions.php`, `web/frontend.php`, `unit/sys_log_tests.php`, `unit_ui/base_ui_tests.php` | warning 4, error 5, fatal 6; slow page as warning | finding 4, warning 5, error 6, fatal 7; `log_finding`; slow page as finding | the new level "Finding" below the log level for what only the user can act on, and the slow page of `frontend::end` is such a finding, so it is no longer written to the system log (developer request of 2026-12-19, without a db upgrade); `Message::add_finding_with_vars` hands its text to `log_finding` too; the generated baselines `api/type_lists/type_lists.json` and `api/ui_config/ui_config.json` are rewritten by the next run |
| `api/config/index.php`, `cfg/import/import_file.php`, `cfg/view/view.php`, `cfg/view/view_list.php`, `cfg/helper/data_object.php`, `unit/view_tests.php`, `unit_read/view_read_tests.php`, `unit_write/import_write_tests.php`, `unit_ui/use_case_ui_tests.php` | `log_warning_msg`, `log_warning_on_msg`, `$file_name`, `log_test_only` | `log_finding` | the config part that is not sent (also a refusal), the failed import of a file with ignored errors and the term of an import that is not in the database are findings (review of 2026-12-19); so the file name of the term link warning is not needed any more and the `log_test_only` toggles of the findings are removed again; the negative term link test checks that the term stays without id |
| `web/frontend.php` | `start`: `log_warning` of the missing or invalid session token | `log_warning_on_msg` | the warning stays for the admin (possible csrf), but a test can keep it on its message with `Message::log_test_only` (developer decision of 2026-12-19); no test reaches it yet |
| `api/controller.php`, `unit/system_tests.php` | `is_answer_without_header`: only an id-only object | every answer with an id or with phrases | the object of an object api (e.g. a triple: id, name, description, code_id, from_id, verb_id, to_id) and the value list with each phrase once (phrases, results, next_page) are sent without header by design (developer request of 2026-12-19); negative: a name-only answer is still reported |
| `cfg/helper/data_object.php`, `cfg/import/import.php` | — | TODO Prio 1 | the formula element refresh of "increase" and the import of the selection still warn; the cause is not fixed in this task (developer request of 2026-12-19) |
| `cfg/helper/db_object_seq_id_user.php` | user id warning | with class and id |
| `cfg/helper/db_object_seq_id_user.php`, `unit/sandbox_tests.php`, `unit/change_log_tests.php` | `row_mapper`: `log_warning` of the user id mismatch | `log_warning_on_msg` with `USER_ID_MISMATCH` | the tests of the removed `row_user_is_owner` are replaced (developer request of 2026-12-19): a word row of another owner and a change row of another author map without the warning, with the owner or author; negative: an element row of another user still warns | after the fixes of sandbox, change_log and job the warning remains, and no other caller is found in the code (db_cache and element load only rows of their own user), so the next run names the object |
| `api/config/index.php` | error answer | `log_warning_msg` with part, user and message text | the user cannot fix a config that is not sent, so the admin gets the cause that was lost with the header warning |
| `cfg/helper/db_object_seq_id.php`, `unit_write/import_write_tests.php` | `load_db`: `reset()` | `reset(true)` | the caller that the new text names ("object user id 0 … of db_cache 44"): the reload before an update lost the user, unlike the reload of `sandbox`, `sandbox_multi`, `value_base` and `ip_range`, so each update of a cached config row warned |

### Lessons learned

1. **A change of a shared function has the blast radius of all its callers.** The one operator in `log_msg` changed
   the outcome of 206 calls and of every test that reaches one of them, so it is a task of its own with this log, and
   the check of the callers comes before the first edit, not after the first test run.
2. **A hidden error shows itself layer by layer.** The dedup per request and the throttle let each run show only some
   warnings, and the fix of one (e.g. the function name) shows the next, so the side effects table names the open end
   instead of a list.
3. **The warning text decides how fast a cause is found.** The function name, then the newest text, then the names of
   the changed fields each turned a run of guessing into one run with the cause.
