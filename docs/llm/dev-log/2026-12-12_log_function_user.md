# an error is logged also on a pod without loaded system users (2026-12-12)

task 2 of `docs/llm/pending.md` ("### 2. the log writer without fallback users", finding 2)

## Request

"fix item 2 and remove from pending the parts done"; the task: on zukunft.com an error is lost instead of logged,
because the log writer saves a new function name with `$sys->system_user()`, which outside of `dev` ends with "fallback
system users can be called in development for recovery", "User id not found for system" and the failed insert of the
log entry without its function (null `sys_log_function_id`, see "## bug fixing" of `pending.md`); answer of the
developer to the question of the task: "use a virtual system user for log write so that it still works without
database"

### What exists already

- `system_object::system_user()` reads the list of the system users, which `load_system_users` would fill, but it
  has no caller; so the list is empty and `set_fallback_users` fills it only in `dev`, otherwise it logs a fatal error
  and the getter returns null
- `log_msg` (`text_log_functions.php`) saves a new function name with a message of `$sys->system_user()`, which is
  null outside of `dev`, so the save is rejected ("user missing while adding of sys_log_function"); it then adds the
  unsaved function with the id 0 to the preloaded functions ("Type id system_form (... sys_log_function 0) not
  expected"), so that `sys_log::set_function_by_name` finds it and sets the function id 0, which the insert leaves
  out: "null value in column sys_log_function_id"
- `sys_log::set_function_by_name` itself saves a new function with the message of its caller, which is the message
  without user of the log writer
- `user::system()` is the virtual system user without database read, which `sql_db::setup_db` uses
- `translation.php` (the warning of a missing translation) and `system_object::no_source_id` use the same getter
- `sys_log_function_list::default_id()` is the id of `sys_log_function::UNDEFINED` ("undefined"), but the code link
  row of the fallback function (`sys_log_functions.csv` id 1) has the code id "no function name detected", so it
  finds no function; it has no caller

### Decisions of the lead and the developer

- the developer: the virtual system user `user::system()` for the log writer, so that it works without a database
  read; also for the warning of a missing translation and the load of the source "my estimates", which have the same
  getter
- the new function is saved only by `sys_log::set_function_by_name` with a message of `user::system()`; the save of
  `log_msg` is removed, because it is the same save with the same defect and it added an unsaved function to the
  preloaded functions
- a log entry is never written without its function: if the new function cannot be saved, the entry gets the fallback
  function "no function name detected" (`default_id()`), so that the admin still sees the error; the failed save is
  not merged into the message of the log writer, so that the entry is still written
- `sys_log_function::UNDEFINED` gets the code id of the fallback row, so that `default_id()` finds it
- tests first in `unit/sys_log_tests.php` (switched on in `a_selected_test`): the virtual system user may add a log
  function without loaded system users (positive), an ip user may not (negative); the fallback function is preloaded
  (positive) and a log entry of a preloaded function keeps it (negative); the save itself and its fallback need a
  database and are tested by the next run, which logs new function names
- `system_object::system_user()`, `admin_user()`, `set_fallback_users` and `load_system_users` then have no caller in
  `src/main`; whether they are removed is the open question 2 of the task, which goes to `pending_prio_2.md`
- `pending.md`: the tasks 1 and 2 and the section "## bug fixing" (its errors are the findings 1 and 2) are removed,
  the findings 1 and 2 shortened to their log, so that the numbers of the other findings stay

### Follow-up request of 2026-12-13 (the failed save of a new function not reported)

the review of the uncommitted changes, item 1: the problem of a failed save of a new log function is no longer merged
into the message of the log writer, which the removed save of `log_msg` did, so `docs/code_user_message_exceptions.md`
lists one more message that never reaches the caller; then "fix item 1 and 2 and add the smaller issues to
pending_prio_2"

- the decision above "not merged ..., so that the entry is still written" was based on a wrong assumption: neither
  `sys_log::insert` nor the insert sql (`db_object_seq_id::sql_insert`, `sql_db::insert`) reads the message, so the
  entry is written also with the merged problem
- `set_function_by_name` merges the message of the save again, like `log_msg` did before, so that its result says
  whether the function has been added, as its docblock promises
- the message of the log writer is itself a local message that is not reported (`log_msg`), so the reason still
  reaches nobody, as before this task; that and the lost function name of an entry with the fallback function go to
  `pending_prio_2.md` with the smaller review items
- tests first: a log entry of a preloaded function reports no problem (negative); the positive, a failed save that is
  reported, needs a save that fails and so a database, and goes to `pending_prio_2.md` with the test of the fallback

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the virtual system user and one save of a new log function | `src/main/php/cfg/system/sys_log.php` (`set_function_by_name`), `src/main/php/cfg/log_text/text_log_functions.php` (`log_msg`), `src/main/php/cfg/language/translation.php`, `src/main/php/cfg/helper/system_object.php` (`no_source_id`) | an error is logged also outside of `dev` without fallback users |
| 2 | the fallback function of a log entry | `src/main/php/cfg/system/sys_log.php` (`set_function_by_name`), `src/main/php/cfg/system/sys_log_function.php` (`UNDEFINED`) | a log entry is never written without its function |
| 3 | the tests (written first) and the docs | `src/test/php/unit/sys_log_tests.php`, `docs/llm/pending.md`, `docs/llm/pending_prio_2.md` | the user and the fallback are tested; the done parts are removed from the plan |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the change log of a new log function | the system user of the fallback list in `dev` | `users::SYSTEM_ID` of `user::system()` | the same id, so no row of a test should change |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md` | — | regenerated | by the next test run |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/main/php/cfg/language/translation.php` | `use ...\cfg\user\user` without an include line | `//include_once paths::MODEL_USER . 'user.php'` with the reason | the code rule test "includes missing in …\user\user" of the first run; the include is commented, because `user.php` includes `user_profile.php`, which extends `type_object`, which may still be in the include chain here (like `sys_log_status.php` in the same file) |
| `src/test/php/unit/sys_log_tests.php` (the function of a log entry) | — | "... and reports no problem" | follow-up of 2026-12-13, tests first: the negative of the merged problem |
| `src/main/php/cfg/system/sys_log.php` (`set_function_by_name`) | the message of the failed save dropped | merged into the message of the log writer | follow-up of 2026-12-13: reported like before, and the result is true only if the function has been added |
| `docs/llm/pending_prio_2.md` | — | the reason of a failed save that reaches nobody, the lost function name, the test of the fallback and the TODO of `no_source_id` | follow-up of 2026-12-13, the smaller review items, coding.md rule 3 |

### Lessons learned

- a new `use` needs its include line in the same edit, also where only the class name is used: then as a commented
  `//include_once` with the reason, because `coding_rule_tests` counts the commented include too
- follow-up: a decision that a merged problem would stop the next step is checked in the code of that step first;
  here the insert of the log entry never reads the message, so dropping the problem had no reason
