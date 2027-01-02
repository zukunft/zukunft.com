# NPP page loading (2026-12-18)

Part of task 6 of `docs/llm/pending.md` (the NPP page within the 30 s of php) and of the task "the status line of a
slow api call during one long step" of `docs/llm/pending.md`, #267.

Combined on 2026-12-18 from the four logs of the day `2026-12-18_config_answer_cache.md`,
`2026-12-18_early_loading_frame.md`, `2026-12-18_pod_cache_warm_up.md` and `2026-12-18_status_line_during_read.md`;
each is one part below with its request, its plan and its unexpected changes, in the order of the requests.

## 1. config answer cache

### Request

"start with 3, but also do 1 and 2", for the first seconds of a page in which the pod sends nothing:

1. send the loading frame before the setup of a plain page view, so that the api calls of the setup show their
   loading step
2. name the api calls of the type lists and of the frontend config in the loading step
3. do the TODO of `http/view.php` "load the config from cache if nothing has been changed"

3 is done here. 1 and 2 wait for the developer: the loading frame carries the colours and the font of the
frontend config (`html_base::loading_start` → `theme_style`) and its delay, so it can only be sent before the
setup if the config is loaded before the type lists and the user data, and 2 is only visible with 1.

The backend already caches the config values (`config_numbers::read_cache`); what every page still pays is the
answer of the config api on top of it: all values mapped to objects (`fill_from_cache_json`), the json with the
phrases (`api_json`) and its encoding. That answer is cached like the answer of a data api (`api/phraseData`),
in the backend, because `web/` never accesses the database. Not measured: `nc=1&debug=-1` shows `load_config`
before and after.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `api/config/index.php` | the config part branch | | the answer of the frontend part is read from and written to the api answer cache (`db_cache_page`), with the age of the config values it is built from |
| `cfg/helper/config_numbers.php`, `web/frontend.php`, `cfg/import/import_file.php` | `read_db_cache`, `read_file_cache`, `load_cfg`, `drop_cached_pages`, `drop_config_cache` | | `snap_time` of the held config values; the cached answer is dropped wherever the config cache is dropped |
| `unit_write/import_write_tests.php` | `assert_config_cache_drop` | | the snap time of a load and the drop of the cached answer by the config import |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `unit_write/a_selected_test.php` | | | switch on the import write tests for `test_part.php` |

### Unexpected changes

## 2. early loading frame

### Request

"is there not a way for a faster initial backend response that can be shown? at least something like 'request xxx
received'?" for the first seconds of a page, in which the test log shows only "progress 2.2 sec: " lines; the
developer has chosen option A: the loading frame of a plain view request is sent before the setup with the fallback
colours, each setup step gets its own loading text and the colours of the user follow once the config is loaded.

Before the frame `http/view.php` loads the user data (verbs and system views from the database), the type lists
(api) and the frontend config (api); the frame needs the config for the colours, the font and the delay, and an action
needs its redirect as the first output, so only a plain view (no action, report or download) gets the early frame.
`frontend::start` (session, backend types, system config) and the cached page check stay before the first byte.

#### Follow-up request of 2026-12-18: what a write of the loading step adds

For the step "phrase_data_walk, … sql sys_log_insert_01151501100, walk step 2 of 15 walked" the developer said that
"the user probably wants to know, what is actually been inserted in the database". Every visitor of a slow page sees
the step, so the developer decided on 2026-12-18 to show the text of a warning, which names a gap in the data, but of
an error or worse only the level and the function, because the text of an error can contain its sql.

#### Follow-up request of 2026-12-18: the name of the triple and each warning once

"instead of 'Warning "No name found for triple 4122"' is it possible to show the generated name (maybe using dsp_id())
of the triple instead number 4122? And avoid to try to create the same warning message more than once as early as
possible."

#### Follow-up request of 2026-12-18: a missing generated name is only an info

"'Warning "No generated name found for triple "new NPP assumption large PV construction cost slider" (4588)' is
probably not worth a warning. If there is no generated name it is probably max an info that does not need to be logged
in the default setting."

#### Follow-up request of 2026-12-18: the status line names no sql creation

For the NPP page, whose status line showed "sql_create, … sql triple_list_by_phr_lst_up" from 24 s to 48 s: "does to
execution of the query takes long? if yes, 'sql_create' seems to be missleading." The log cannot say: a status line is
only sent at a switch and at most once per period, so it names the first switch after a quiet period, which is often
the creation of the next sql, and the 24 s ran without any switch. The developer decided on 2026-12-18 "make A now
and add B to the top of pending.md": A, a sql creation names no step, so that the line names the read; B, a status
line also while one step runs, is the first task of `docs/llm/pending.md`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `http/view.php`, `web/frontend.php` | the setup before `send_loading_start` | | a plain view sends the loading frame before the setup with the fallback colours and delay (`start_cache`), and the colours of the user only if they differ (`send_loading_theme`) |
| `web/html/rest_call.php`, `shared/enum/messages.php`, `resources/translations/*.yaml` | `LOADING_STEPS` | | the user data, the type lists and the config get their own loading step |
| `unit_ui/base_ui_tests.php` | `loading start` | | the frame before the config, the colours of the user and the steps of the setup |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `web/html/use_cases/npp_ch_vote_de.html`, `start_page_details_de.html`, `views_by_id/start_page/1_start_page_details.html` | the logo of the loading frame | | the frame links its logo to the start page of the language, because the logo url of the config (`/index.html`) is not loaded yet; regenerated by the test run |
| `unit_write/a_selected_test.php` | | | switch on the base ui tests for `test_part.php` |

### Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `cfg/system/sys_log.php`, `cfg/db/sql_par.php`, `cfg/db/sql_db.php`, `cfg/system/system_time_list.php`, `test/php/unit/sys_log_tests.php` | `insert` with only `'add syslog'`; `switch_write($sql_name)` | `status_text`, `sql_par::status`, `switch_write($sql_name, $status)` | follow-up request of 2026-12-18: the insert of a log entry names in the status line the text of a warning or the level and the function of an error, e.g. `sql sys_log_insert_01151501100: Warning "No name found for triple 4711"`; the other writes keep only their sql name, because e.g. the description of a user row has the email and the ip |
| `cfg/log_text/text_log_functions.php`, `cfg/word/triple.php`, `test/php/unit/sys_log_tests.php` | the dedup of `log_msg` after the connection check, the function name and the trace; `'No name found for triple ' . $this->id()` | `log_msg_repeated` at the start of `log_msg`; `'No generated name found for triple "' . $this->name(true) . '" (' . $this->id() . ')'` | follow-up request of 2026-12-18: a repeated message returns before the database and the two `Exception` objects; the triple is named by its name and not by `dsp_id`, which adds the user and so would write the same gap once per user; the generated name itself is unknown there, because a list maps the phrase names after the triple |
| `cfg/word/triple.php` | `log_warning('No generated name found for triple …')` | `log_info(…)` | follow-up request of 2026-12-18: a triple with a given name is saved without a generated name, so the gap is normal; `text_log::LOG_LEVEL` is the warning, so the info is not written by default |
| `cfg/system/system_time_list.php`, `test/php/unit/sys_log_tests.php` | `switch` calls `on_switch` at each switch | `switch` skips the start and the end of `sql_create` (`is_sql_create_switch`) | follow-up request of 2026-12-18: the creation of a sql takes microseconds, so the status line names the read after it; also the progress lines of the test log no longer name `sql_create` |
| `docs/llm/pending.md` | | new first task "the status line of a slow api call during one long step" | follow-up request of 2026-12-18: B, a status line after each period also while a read or a long php loop runs |
| `web/html/rest_call.php` | the `use` of `config` and `type_lists` without an include line | `//include_once` of both like the other api lists of `LOADING_STEPS` | `coding_rule_tests` reported the includes as missing; only the class names are used and `config` includes `rest_call` itself |

## 3. pod cache warm up

### Request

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

#### Follow-up request of 2026-12-18: the user data cache now

"note that a verb or system view changes changes is an exception that in most cases would need a programm update so
the risk is actually low. Taking this into account, could this change be done now?" The code shows that no new cache
type is needed: the verbs are already filled from the types cache row at the start of each request and read again by
`load_usr_data`, and the backend list of the system views has no reader in the production code; task 6a of
`docs/llm/pending.md` is rewritten with this plan and waits for the answer of the developer.

#### Follow-up request of 2026-12-18: a cut NPP page is one error

"try to avoid these repeating errors" for the run with the warning fix and the warm-up, in which the NPP page was cut
again: the snapshot assert showed a diff of the whole page, "... and shows the label in German" repeated the page as a
dependent error, and the English label and the translation check passed only because of the cut. The developer
decided on 2026-12-18 "do A (Test side fix)": a cut page of the pod is one error with its last loading step, and the
checks that need the complete page are skipped with one step line; the cause stays task 6 of `docs/llm/pending.md`.

### Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `cfg/sandbox/sandbox_list.php`, `test/php/unit/word_list_tests.php` | `same_user` and `add_user_check` compare the users with `!==` | `is_list_user` | bug fix: a user object with the same database id is the user of the list, so the same user as a second object writes no warning and adds no `LIST_USER_NO_MATCH`; two users without an id are only the same as one object |
| `test/php/unit_ui/language_ui_tests.php` | `run_npp_ch_vote_pod` | | a light page of the pod in the language of the NPP page before the timed call fills the types and the config cache and the opcache |
| `docs/llm/pending.md` | | | the user data cache as a task |

### Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the sys_log of a test run | | | fewer "Trying to add" warnings, so `sys_log_read_tests` names fewer open entries and the throttle keeps room for the real warnings |
| `unit_write/a_selected_test.php` | | | switch on the word list unit tests for `test_part.php` |

### Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `docs/llm/pending.md` | task 6a "the user data in a cache" with a new `db_cache` type | task 6a "the user data without a second read" | follow-up request of 2026-12-18: the types cache row already holds the verbs and the system views |
| `test/php/utils/test_base.php`, `test/php/unit/coding_rule_tests.php` | `html_is_cut` with its own end tag check; the loading step parsed in the write function of `pod_page` | `html_is_complete`, `last_loading_step`, `assert_page_complete` | follow-up request of 2026-12-18: a cut page of the pod is one error that names its last loading step with the seconds |
| `test/php/unit_ui/language_ui_tests.php`, `unit_write/a_selected_test.php` | the snapshot, the two label checks and the translation check of the NPP page always | only if the page is complete, else one step line | follow-up request of 2026-12-18: the checks of a cut page would only repeat its error or pass because of the cut; the cut page tests are switched on |

## 4. status line during a read

Task "the status line of a slow api call during one long step" of `docs/llm/pending.md`, part 1.

### Request

"'058.1679 progress 14.2 sec: Daten von Abstimmung über neue KKW 2027 werden geladen (6 Sek.)
060.1700 progress 16.2 sec: Daten von Abstimmung über neue KKW 2027 werden geladen (6 Sek.)' should show an indication
to the user which data are loaded like it has been the case until a few changes ago, so something like '... and 306
more'."

The lines with "… and 306 more" were the texts of the false warnings "Trying to add …", whose sys_log inserts switched
the time category in the middle of the long loops (part 3); without them the phrase data call runs a read of seconds
without a switch, and a status line is only sent at a switch.

The developer decided on 2026-12-18: "start with B (async postgres) and at the end of the line would be a more
technical indication of the actual query that has been called"; mysql stays blocking.

#### Follow-up request of 2026-12-18: the alarm of the import note timer during the wait

"try to fix 'PHP Warning: stream_select(): Unable to select [4]: Interrupted system call …'" in the import of
`npp_ch_vote.json` of `test_part.php`: the note timer of an import (`import::start_note_timer`, SIGALRM) fired during
the wait for the rows of `term_list_by_ids`; a blocking `pg_execute` was never broken by it, because libpq repeats an
interrupted wait itself.

#### Follow-up request of 2026-12-18: the data first and the step with the sql in brackets

"change '… (6 Sek.): db_read, start phrases: 549, values of "new NPP vote 2027", "new NPP", "new NPP arguments" ...
and 535 more, sql value_list_big_by__bigphr' to something like '… (6 Sek.): "new NPP vote 2027", "new NPP", "new NPP
arguments" ... and 535 more (db_read of sql value_list_big_by__bigphr)'"

#### Follow-up request of 2026-12-18: the names of the phrase groups of the export

"is i possible to add here names of the phrase groups that are loaded: '… (42 Sek.): values exported: 320 (db_read of
sql group_by_id)'": the export of each value and result reloads the object and its groups by id
(`sandbox_value::export_json`), and the line kept the data step of the part before, e.g. "values exported" during the
export of the results; the group id holds the phrase ids, so the names are found in the phrases of the data without a
read.

#### Follow-up request of 2026-12-18: a status line while the frontend builds the page

"add a status line while the frontend builds the page": after the last api call the frontend creates the html of the
components e.g. of the calculator without any line below the loading text, so the page showed the last status line
of the api for 16 s and more. Each component and each named step of the calculator (`ui_list::html_step`) names
itself when it starts, at most once per response time target like the status lines of the api, because a page has
many components and each line is part of the page.

#### Follow-up request of 2026-12-18: a status line during long php loops with their progress

"add a status line during long php loops and does this also allow to show in these lines '… (db_read of sql
value_list_big_by__bigphr)' the progress?": the row mappers of the lists, of the values and of the results and the
walk over the triples of the phrase data name their position e.g. "1200 of 5000" and let the listener send its due
line (`system_time_list::progress_rows`). The position of a db read is not known: postgres sends the rows of
`pg_get_result` only at the end and the php of the pod has no `pg_set_chunked_rows_size`, so the line of a read shows
the seconds only and its position starts with the mapping of the rows.

#### Follow-up request of 2026-12-18: 120 s for the NPP page as an exception

"change this test so that the time limit for this page is increased to 120 sec as an exception": the test allows the
German NPP page 120 s instead of the 12 s of `test_base::TIMEOUT_LIMIT_IMPORT` until task 6 of `docs/llm/pending.md`
is done; the 30 s of php that cut the page on the pod are not changed by the test.

### Expected changes

1. a postgres read of an api call whose client has asked for the status lines waits for its rows with
   `pg_send_execute` and sends the due status line after each period (`sql_db`, `system_time_list::progress`)
2. a read of the values, results or triples of a phrase list names its data in the status line e.g.
   `values of "PV capacity", "Switzerland", "nuclear power plant" ... and 306 more` (`system_time_list::start_read`)
3. the sql name is the last part of the status line

### Changes that the expected changes might cause

- a status line also during a slow write of such an api call, because the write uses the same execute
- a failed read of such an api call writes no php warning "Query failed", because `pg_get_result` gives the error
  as a result; the exception with `pg_last_error` is thrown as before
- every query of a test run takes the new way, because the test log listens to the steps
  (`test_base::attach_progress`), so the test log can show a progress line also during a long read, and a fault of
  the new way shows up in the whole run
- `docs/llm/pending.md`: part 1 of the task is marked as done and the question about mysql is removed

### Unexpected changes

| file | before | after | reason |
|------|--------|-------|--------|
| `main/php/cfg/system/system_time_list.php`, `test/php/unit/sys_log_tests.php` | `db_read, start phrases: 549, values of "A" ... and 535 more, sql x`; `start_read($what, $names)` | `"A" ... and 535 more (db_read of sql x)`; the names of a read replace the phrase and the data step; `start_read($names)` | follow-up request of 2026-12-18: the data for the user first, the technical step and sql in brackets |
| `main/php/cfg/sandbox/sandbox_value_list.php`, `main/php/cfg/word/triple_list.php` | `start_read` with the table name e.g. "values" | `start_read` with the names only | follow-up request of 2026-12-18: the sql name shows what is read |
| `main/php/cfg/export/phrase_data.php` | `with_ids` exports each object without a status | each object names itself while it is exported, a value or result by the phrases of its group (`status_names`) | follow-up request of 2026-12-18: e.g. `"new NPP vote 2027", "annual cost with new NPP", "million" ... and 1 more (db_read of sql group_by_id)` instead of the data step of the part before |
| `main/php/cfg/system/system_time_list.php`, `test/php/unit/sys_log_tests.php` | `start_read([])` names `""` | names no data | follow-up request of 2026-12-18: a value whose phrases are not in the data shows the data step as before |
| `main/php/web/html/rest_call.php`, `main/php/web/helper/data_object.php`, `main/php/web/view/view_exe.php`, `main/php/web/component/execute/ui_list.php` | after the last api call no line below the loading text until the page is complete | `Seite wird erstellt: calculator numbers (42 Sek.)` once per response time target (`send_build_step`, `build_step_due`) | follow-up request of 2026-12-18: a new line per period while the html is created; the snapshots remove the loading steps (`fix_volatile_loading_seconds`), so they stay the same |
| `main/php/web/frontend.php` | the response time target is read in `loading_start` | read in `response_target`, which `send_loading_start` also uses for the period | follow-up request of 2026-12-18 |
| `main/php/shared/enum/messages.php`, `main/resources/translations/*.yaml`, `test/php/unit_ui/base_ui_tests.php` | - | `PAGE_LOADING_STEP_BUILD` in all seven languages, tests of the text and of the period (pos/neg) | follow-up request of 2026-12-18 |
| `main/php/cfg/system/system_time_list.php`, `test/php/unit/sys_log_tests.php` | a long php loop sends no line | `progress_rows` / `end_rows` name e.g. `"new NPP vote 2027", … and 535 more, 1200 of 5000 (db_map of sql …)` and call the listener; `start_read` clears the position of a loop around the read | follow-up request of 2026-12-18 (long php loops): a listener call per row, 0.08 s for 50'000 rows with the full status line built per call |
| `main/php/cfg/sandbox/sandbox_list.php` (`rows_mapper_obj`), `main/php/cfg/value/value_list.php` (`rows_mapper_multi`), `main/php/cfg/result/result_list.php` (`load`), `main/php/cfg/export/phrase_data.php` (`next_phrases`) | loop without status | `progress_rows` per row and `end_rows` after the loop | follow-up request of 2026-12-18 (long php loops): the other row loops e.g. of the change log, the jobs and the users are not slow page steps and stay unchanged |
| `test/php/unit_ui/language_ui_tests.php` (`run_npp_ch_vote_pod`) | the complete page within `TIMEOUT_LIMIT_IMPORT` (12 s) | within `NPP_POD_TIMEOUT` (120 s) | follow-up request of 2026-12-18 (120 s): an exception until task 6 is done |
| `main/php/cfg/db/sql_db.php` | `stream_select` of `pg_wait_with_status` open to the alarm of the import note timer | the select within `import::without_note_timer`, which holds the alarm back for at most `STATUS_WAIT_MICROSEC` | follow-up request of 2026-12-18: the alarm ended the select with a php warning; the note is shown right after the wait |

## 5. index of the request cache

### Request

"do the next task in pending.md" (2026-12-20): the first step of the proposed order of task 6.

### Expected changes

| file | before | after | reason |
|------|--------|-------|--------|
| `main/php/web/phrase/phrase_list.php` | `children` and `cached_phrase` go through all phrases per call | `children` uses an index by the from id, `cached_phrase` the id index of the list | the calculator page asks both per field and cell |
| `test/php/unit/phrase_list_tests.php` | - | the children and the cached phrase, also after a change of the list (pos/neg) | written first |

### Changes that the expected changes might cause

- none in the html of a page, because the result and its order stay the same

### Unexpected changes
