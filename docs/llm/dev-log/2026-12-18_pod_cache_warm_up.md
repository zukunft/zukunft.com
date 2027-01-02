# pod cache warm up (2026-12-18)

Part of task 6 of `docs/llm/pending.md` (the NPP page within the 30 s of php), #267.

## Request

"to reduce '… Benutzerdaten werden geladen (0 Sek.) … Typen werden geladen (8 Sek.) … Einstellungen werden geladen
(14 Sek.) …' and check if the cache is wirking fine, can the user data, ui_config and settings be loaded upfront in
test_part.php and test.php and written to the cache, so that the actual first page call is faster?"

The types answer is cached in one `db_cache` row for all users and the config answer in `db_cache_page` by the data
user and the language, so both can be filled by a call before the page; the user data (verbs and system views) has
no cache and is read by every page that is not served from the page cache. The three steps are slow mainly because
`sandbox_list::same_user` compares the users with `!==`, so the same user as a second object counts as another user
and each component and config phrase writes the warning "Trying to add …" as a sys_log row, since warnings are
written (`sys_log_level_written`, task 7 of `docs/llm/pending.md`).

The developer decided on 2026-12-18: "start with the bug fix (1) and the warm-up before the NPP page (2), and add the
user data cache (3) to pending.md".

### Follow-up request of 2026-12-18: the user data cache now

"note that a verb or system view changes changes is an exception that in most cases would need a programm update so
the risk is actually low. Taking this into account, could this change be done now?" The code shows that no new cache
type is needed: the verbs are already filled from the types cache row at the start of each request and read again by
`load_usr_data`, and the backend list of the system views has no reader in the production code; task 6a of
`docs/llm/pending.md` is rewritten with this plan and waits for the answer of the developer.

### Follow-up request of 2026-12-18: a cut NPP page is one error

"try to avoid these repeating errors" for the run with the warning fix and the warm-up, in which the NPP page was cut
again: the snapshot assert showed a diff of the whole page, "... and shows the label in German" repeated the page as a
dependent error, and the English label and the translation check passed only because of the cut. The developer
decided on 2026-12-18 "do A (Test side fix)": a cut page of the pod is one error with its last loading step, and the
checks that need the complete page are skipped with one step line; the cause stays task 6 of `docs/llm/pending.md`.

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `cfg/sandbox/sandbox_list.php`, `test/php/unit/word_list_tests.php` | `same_user` and `add_user_check` compare the users with `!==` | `is_list_user` | bug fix: a user object with the same database id is the user of the list, so the same user as a second object writes no warning and adds no `LIST_USER_NO_MATCH`; two users without an id are only the same as one object |
| `test/php/unit_ui/language_ui_tests.php` | `run_npp_ch_vote_pod` | | a light page of the pod in the language of the NPP page before the timed call fills the types and the config cache and the opcache |
| `docs/llm/pending.md` | | | the user data cache as a task |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the sys_log of a test run | | | fewer "Trying to add" warnings, so `sys_log_read_tests` names fewer open entries and the throttle keeps room for the real warnings |
| `unit_write/a_selected_test.php` | | | switch on the word list unit tests for `test_part.php` |

## Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `docs/llm/pending.md` | task 6a "the user data in a cache" with a new `db_cache` type | task 6a "the user data without a second read" | follow-up request of 2026-12-18: the types cache row already holds the verbs and the system views |
| `test/php/utils/test_base.php`, `test/php/unit/coding_rule_tests.php` | `html_is_cut` with its own end tag check; the loading step parsed in the write function of `pod_page` | `html_is_complete`, `last_loading_step`, `assert_page_complete` | follow-up request of 2026-12-18: a cut page of the pod is one error that names its last loading step with the seconds |
| `test/php/unit_ui/language_ui_tests.php`, `unit_write/a_selected_test.php` | the snapshot, the two label checks and the translation check of the NPP page always | only if the page is complete, else one step line | follow-up request of 2026-12-18: the checks of a cut page would only repeat its error or pass because of the cut; the cut page tests are switched on |
