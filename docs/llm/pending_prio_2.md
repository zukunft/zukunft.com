# pending prio 2

## small points of the install

moved from `docs/llm/pending.md`, "open issues of the install log"; the numbers are from
`docs/llm/exe-log/2026-12-30_install_log.txt` and, for the jobs, from `docs/llm/exe-log/2026-12-30_jobs.txt`

- first run of `test.php`: it has no error on a new pod, so remove this uncounted run and its TODO from `testZukunft` in
  `script/install.sh`, which saves about 26 minutes per install; test: the install runs `test.php` once and counts its
  errors
- unique names of the log functions, to be solved before the first upgrade of a pod with the unique name: the setup sql
  has a unique name and code id for `sys_log_functions`, so a new row in `sys_log_functions.csv` fails if a pod has already
  added a function with this name, because `sql_db::load_db_code_link_file` searches only the id; search also the name
- slow job: the `value_update` job of an import takes up to 30 minutes, and nearly all of this time is waiting for the
  database: in `docs/llm/exe-log/2026-12-30_jobs.txt` `term_list_by_ids` needs 988 of 1731 sec of all statements, with
  44 ms per call and 22370 calls, because each value of the job has its own `formula_cache` and
  `formula_cache::operand_names` reads the terms of a formula once with and once without prior; read the terms of a
  formula once per job
- slow pages: `pod_check.php` waits up to 32 sec for a page with a calculator, e.g. `view.php?m=16&id=-4851`, and 18 sec
  for the first page `view.php?m=entry_view`; measure what takes the time before anything is changed
- uncounted stop of the full load: `test/test_full_load.php` writes the summary of its tests before the import, so if it
  ends during the import with the exit code 0, the direct, the docker and the ansible install count no error; write only
  one summary after the import (`dsp_result`, without the reset of `$sys->errors` and `$sys->error_texts` before the
  import), so that the existing check for a missing summary finds the stop; test: a full load that ends during the import
  with the exit code 0 is one error, and an error of the tests and one of the import are both counted once

## a list in the url of a page

a list in the url, e.g. `id[]=1`, stops the page with a php type error for each field that a `url_mapper` of
`src/main/php/web` takes without a type check, e.g. the id (`db_object`), the usage (`sandbox_named`), the plural of a
verb, the url of a source and the user name; the name, description and plural of a word and a triple and the from and to
phrase of a triple are checked

- llm: drop the lists once where the url enters (`http/view.php`, `$url_array`) instead of a check per field, and remove
  the `!is_array` checks of `triple`, `word` and `sandbox_named`; check first that no form posts a list; test: a url with
  a list for the id and the name shows the page like without these fields

## the direct log of a link change

`change_link::add` is called only by functions that no code calls (`log_link_add` and `log_del_link` of `sandbox_link` and
`triple`, `log_link_add`, `log_link_upd` and `log_link_del` of `ref`, `log_link` and `log_unlink` of `component`), because
the link changes are logged by the sql functions (`sql_creator::sql_func_log_link`)

- developer: decide if these functions are removed (recommended) or kept
- llm, if kept: `change_link::db_fields` counts only ids > 0, so the add of a triple without a from phrase and the add of
  one with a triple as from phrase get the same statement name but another sql; count each id that is not 0

## the database reads of the pod setting check of a value save

since #619 `value_base::is_pod_setting_denied` reads the phrases of the group from the database (`group_by_id` and
twice `phrase_list_by_ids_fast`) for each save of a value with a group id by a user who is no admin, also for each
value of an import (`value_list.php:1412`), so 3 more reads per value; the group id holds the phrase ids, so the check
could compare them with the ids of the phrases of `triples::CONFIG_SYSTEM_PATH` without a read; a rights check, so the
developer decides; the pod settings of `value_tests` and `value_read_tests` must stay green

## the user in the api json of the result list

`api/resultList/index.php` calls `$lst->api_json(...)` twice without the requesting user, unlike `api/valueList`, which
passes `$usr` since #562; no answer changes yet, because `result::api_json_array` checks the readable formula, the used
values, results and formulas and the expression parts only for a page (`incl_related`); pass `$usr` to both calls, so
that a list that asks for these parts later sends a non-public one to the users who may read it
(`sandbox::is_readable_by`)

## the types cache after a change of a unit outside an import

to review: a word with a unit or scaling type or a symbol triple that is saved or deleted outside an import (e.g. by
the ui) keeps the types cache row (`db_cache_types::TYPES_ID`), so `api/typeLists` of the pod shows the change up to
`CACHE_MAX_AGE` (1 day) late; kept for the moment (decided by the developer); options: the save and the delete of word
and triple drop the types cache for a preload type (`has_preload_type`, `db_cache::del_types`), or
`ui_config::read_db_cache` checks a trigger (its TODO Prio 1)

## the start page lost ", ..." after a test run

Moved here by the developer until it happens again. After each `test/test_part.php` run of 2026-12-08 (12:04 and 12:17)
the start page lost the ", ..." of the 13 cells of the effect column (e.g. "GDP per capita change" linked to its own
page `m=4&id=1312` instead of the row page `m=2&id=-1578` with ", ..."), for every visitor and every url until about
12:23, and was complete again from 12:25 without any change (four renders).

- a broken render takes another api path: the first `valueList` of the 15 problems in `ui_list::add_start_page_cache`
  returns its full answer, but the phrase list loaded next (`phraseList?il=406,...`) has only the phrases of the results,
  so `$dto->val_lst` holds no usable value, the table finds no value in `value_related_list` and falls back to
  `child_values` (a second `valueList` with 28 ids), whose values set no `phr_cells_more`
- ruled out: an unreadable answer (no `API_ANSWER_UNREADABLE`, the fresh answers decode to `phrases` and `values`), the
  type lists, the url (`dlp`, `nc`, `q`), a new guest user, a job and a new query plan (`pg_stat_user_tables`)
- the self-healing points to a time limit, e.g. the cache age `CACHE_TIME`
- next step: render the start page with a debug level within 15 minutes after a `test_part` run

## the search in the language of the page

The target is that the search finds also the names in the language of the page, so that the suggestions of the start page
can be translated:

- `term_list::load_sql_like` reads the view `terms`, a union of words, triples, formulas and verbs without a language, and
  `user_terms` has only the default language; `load_like` does not translate the matches, so a German page lists them in
  English
- `sql_creator`: a pattern variant of `where_language` and `where_translation` with its parameter repeat for mysql
- the language in `load_like` of words and formulas, a new `load_sql_like` for triples and the verbs matched in the
  translation file; `term_list` adds these matches to the default ones without doubles and keeps the order by relevance
- speed: up to three more reads per search, and `ilike` cannot use the name indexes of postgres
- the suggestions in the `<datalist>` of `index.html` are hand-written, so they need a block per language; the import files
  have translations of decision, ranking, global, problem, solution, climate and health, but nothing starts with "words"
- smaller first step: `load_like` calls `translate`, so that at least the names are in the language of the page

## missing features of the translations

Found by the translation plan (logs `docs/llm/dev-log/2026-12-07_language_L1a.md` to `2026-12-09_language_L4e.md`):

- a page in German: a new object gets its German texts in the standard row; the editor builds the names of new items with
  English parts ("option", "side result", ...); the source names in `refs` stay English; the types cache keeps units,
  symbols and view names in English until `db_cache` has a language column (L4b, L4c)
- an edit form: an empty plural in English is never sent, so it cannot be cleared; the edit form of a triple has no
  plural, because the view needs a component row for `form_field_plural`; an add form in German saves the German name as the default name and does not find a German term name in the
  expression of a new formula (`db_object::add_via_api`); an empty description of a formula link, component link, term view or view
  relation is not sent; a verb has no translation of a user, so its form changes the standard text; after an undo or an
  apply from a German page the user continues on the English page
- the formula: the latex and its linked terms stay in the default language; the verb forms (plural, reverse) of a term
  list stay in the default language; the formula word is not translated with the formula (L4e)
- the numbers of a page follow the separators of the user settings (`config::thousand_sep`, `number_format`) and not the
  language of the page ("5.86" instead of "5,86"); the target is a default per language, which the user setting overwrites
- the about 3,700 value descriptions of the other import files are still English only (`docs/json_findings.md`); those of
  the NPP page are translated
- the job `page_refresh` is requested (`frontend::request_page_refresh`), but `job.php` has no branch that runs it, so it
  probably ends as an unknown job type; once it renders a page, it must take the language from the cache key (L4c)
- the lists: no production code uses `*_list_by_names_lan`, because `sandbox_list_named::load_by_names` must stay in the
  default language for `save_block_wise`; the generated name search of a triple in a language costs up to five reads per
  candidate split (L4d, L4e)
- `sys_log::check` rejects nothing, so it has no negative unit test; a check e.g. that an update keeps the text of the
  entry needs a new message id with its translations; the close of an error by an admin has no write test of its own, only
  `language_write_tests::close_log` uses the same save (review fixes)
- the five copies of `filter_readable_by` (`sandbox_list_named`, `sandbox_link_list`, `ref_list`, `figure_list`,
  `sandbox_value_list`) could be one function of `sandbox_list` with a `static` return type
- the regional variant of a phrase: `use_cases/npp_ch_vote.json` is the one exception with Swiss German texts ("ss")
  under the key `de` (`docs/llm/json_structure.md`); the target is a general approach where the default variant of a
  language is definable per phrase, e.g. `de_ch` for `de` on the phrase of the vote, so that every text related to the
  NPP vote is shown in `de_ch` even if `de` is the language of the frontend; then its translations use the key `de_ch`

## mysql does not work yet

Found while the mysql parameters were fixed (2026-12-20, no test on a mysql server):

- `exe_prepare_mysql` and `exe_direct_mysql` of the prepared block writes send the sql text `PREPARE x FROM '…'` to
  `mysqli_prepare`, which cannot take it; the reads use `sql_db::mysql_prepared_par`
- `exe_mysql` treats the `false` of a successful write as an error
- `sql_db::insert` passes the complete row of `mysqli_fetch_array` instead of the id to `set_db_row_id`, which is a fatal
  error
- `load_sql_by_phr_lst`, `_multi`, `by_frm`, `by_src` and `by_source` of the value and result lists pass another number of
  parameters than placeholders, which is now reported as an error; `group::load_sql_median_user` passes a parameter
  without placeholder

## the unit and db read tests in parallel

### 1. groups of read tests as own processes

Open points of the test groups (`docs/llm/testing.md` "Groups of db read tests run beside the unit tests"):
- "the login of the admin user for the web tests has failed" is in `docs/llm/exe-log/2026-12-19_test_log.txt` for the main
  process and for all six groups. The cause is open; the load of the groups is unlikely, because the main process fails
  before the first group starts. So these tests are skipped although the run has 0 errors: the user api get tests (by id
  and by text), the calculator pdf tests, the session check tests and the json api import tests
- `db_caches` has no unique index, so two groups that miss the same page at the same time can each add a row

## the slow import of many triples

### 1. the save of the unchanged values of a repeated import

There is no easy way yet: the second import of the ABB xbrl fileset saves the 2403 unchanged values with only about 36 per
second (about 66 seconds, `docs/llm/exe-log/2026-12-19_test_log.txt` line 5865 and following).

## the read of the results by the source phrases

### 1. the parameters and one pattern for the results of any source phrase

Not urgent, because nothing calls `result_list::load_by_src` yet, only the unit tests call `load_sql_by_src`:
- `load_by_src` calls `load_sql_by_src` without `$usr_tbl`, so each later parameter is used one too early: `$or` as
  `$usr_tbl`, `$limit` as `$or`, which is then always true, and `$page` as `$limit`
- `load_sql_by_src` does not use `$limit` and `$page`, so the read has no limit
- `load_sql_by_src` with `$or` matches the `group_id` with one pattern per phrase. One pattern for all phrases like in
  `sandbox_value_list::load_sql_by_phr_lst_multi` (`group_id_url::KEY_OR`) is faster: for 538 phrases on the 6397 rows
  of `values` 0.11 instead of 5.0 seconds

## the status line of a slow api call during one long step

### 1. a status line also during a request to an external source

A request to wikidata, wikipedia or conceptnet waits with a blocking `file_get_contents` (`import_wikidata`,
`ref_link_wikipedia`, `ref_link_conceptnet`), so an api call sends no status line until the external answer is there. In
`docs/llm/exe-log/2026-12-19_test_log.txt` (line 5128) this is most likely the 5.8 seconds of `api_ctrl` in the call for the
word suggestions. To check first: whether a page that asks for the status lines makes such a call.

## the period between two lines of the test log

Based on `docs/llm/exe-log/2026-12-19_test_log.txt` (6123 lines with a time, 4547 seconds), for the target of "test log"
below and "The test log shows a new line every two seconds" of `testing.md`. L is the line of the log before the gap.

### add progress lines where the log is silent

166 gaps are longer than 2.5 seconds (1342 seconds in total): 70 of at least 5 seconds (1019 seconds, all listed here)
and 96 between 2.5 and 5 seconds with mostly the same causes. The step named after a gap is the one that has ended.

| cause | gaps | seconds | line: seconds of each gap |
|---|---|---|---|
| the frontend waits for an api call, mainly phraseData and wikidata | 27 | 442 | L1385: 25.9, L1402: 11.9, L1407: 52.3, L1412: 52.9, L1478: 37.6, L1498: 43.5, L1521: 36.1, L1580: 9.0, L1583: 12.6, L2036: 19.0, L4968: 8.5, L5142: 12.3, L5144: 14.3, L5147: 11.7, L5991: 20.5; 5 to 8 seconds: L411, L1570, L1572, L1574, L1576, L1647, L4837, L4967, L4969, L5013, L5076, L5197 |
| the php calculation of a calculator page or its pdf | 31 | 469 | L1419: 24.4, L1480: 10.9, L1499: 10.0, L1500: 11.8, L4681: 19.5, L4693: 22.7, L4718: 24.7, L4724: 23.2, L4728: 40.9, L4735: 33.6, L4741: 83.0; 9 to 10 seconds: L1522, L1527, L1532, L1541, L1542, L1546, L1547, L1551, L1552, L1556, L1557, L1561, L1562; 5 to 7 seconds: L1387, L1413, L1479, L4708, L4710, L4713, L4721 |
| mostly the headless browser | 8 | 76 | L1404: 5.2, L1471: 8.4, L1472: 6.2, L1473: 5.0, L1474: 7.1, L1519: 8.2, L1537: 10.4, L1568: 25.7 (within `run_recalc_times`, the log does not show which part) |
| the start page fetched from the pod | 2 | 21 | L4759: 9.4, L4822: 11.1 |
| the check of the results of an import file | 2 | 12 | L1075: 5.5, L3278: 6.5 |

Suggested changes, the ones with the most seconds first. Each only calls the listener more often, because
`text_log::progress` already writes at most one line per 2 seconds:

1. `web/helper/data_object.php`: new `progress(string $step)`, which calls `on_step` if it is set, like
   `system_time_list::progress`; used by 2 and 3, and without effect outside the tests, where `on_step` is null
2. `web/html/rest_call.php` `api_call`: if `on_step` is set, a `CURLOPT_XFERINFOFUNCTION` (with `CURLOPT_NOPROGRESS`
   false) that calls `$ui_sys->progress('wait for ' . <path of the url>)`, like `test_base::pod_page` does; curl calls
   it about once per second also while no data arrives
3. `web/component/execute/ui_list.php`: one `$ui_sys?->progress(...)` at the start of `calculator_general_value` and of
   `calculator_best_values` (each searches all values of the page for one cell or field) and per result in the loop of
   `calculated_open` (the copies of an instance). If L4741 stays silent, the pdf writer needs a step, too
4. `test/php/utils/headless_browser.php` `read`: wait with `stream_select` for at most a second, call
   `$sys->times->progress()` and repeat until `TIMEOUT`; the same call in the two poll loops of `start_marionette` and
   `stop`. Chromium runs in one blocking `shell_exec` and stays silent
5. `unit_ui/language_ui_tests.php` and `unit_ui/localhost_ui_tests.php`: `$t->pod_page($url)` for the
   `file_get_contents($url)` of the start page, which shows the loading step of the pod
6. `cfg/helper/data_object.php` `validate_results`: `$sys->times->progress()` per checked result
7. `cfg/import/import.php`: `NOTE_REPEAT_SEC` 2 for 10, so that a long step of an import repeats its note in time
   (e.g. L3558: 4.7 seconds)

Tests: `progress` calls the listener with the step and does nothing without one; the import check calls the listener once
per result. To confirm with the next log: no gap above 3 seconds except within a single blocking call.

### throttle the lines that follow much faster than a second

| lines | count | less than 1 s after the line before | example | suggestion |
|---|---|---|---|---|
| section headers of the tests | 1861 | 1810 (1614 below 0.1 s) | L138 to L333: 196 lines in 0.5 s | 1 |
| progress, start and end of an import | 1611 | 1471 (923 at 0.5 s, 256 below 0.1 s) | L953 to L956 | 2 |
| timeouts | 935 | 843 (449 below 0.1 s) | L4086 to L4152 | none, see the question |
| `DROP TABLE` and `DROP FUNCTION` of the db setup | 362 | 361 | L2051 to L2412: 2.4 s | 3 |
| debug lines of the three `set_debug` calls of `system_views_read_tests` | 169 | 165 | L1234 to L1669 | none, see the question |

1. `test/php/utils/test_base.php`: `header` (the main section) is always written. `subheader` is written only if the last
   line is at least `response time > target` (1 second) old, else it is kept as the pending header, which `assert_dsp`
   writes before an `ERROR` or a timeout, so that each result keeps its section in `test_timing::timeouts`; the next
   header replaces it. Both logs (`$log_txt` and `$sys->log_txt`) are checked, as in `progress`
2. `cfg/import/import.php`: `display_due` reads `response time > target` (1 second) for `min` (0.5 seconds), which halves
   the progress lines; the "done" line of an import without a problem only if `display_due`. This changes also the log
   of an import outside the tests
3. `cfg/db/sql_db.php` `drop_table` and `drop_functions`: `text_log::progress` with the target period for `echo_log`; the
   line "Removed 175 tables, views and functions ..." still gives the total

An `ERROR`, a warning and the main section headers are never throttled. Simulated with this log the three changes leave
about 3700 of the 6123 lines. The price: `bin/test_timing.php` books the seconds of a skipped subheader to the last header
shown, so its table of the slowest sections gets coarser.

Tests: a subheader shortly after a line is not written, but is written before the next timeout; a main header shortly
after a line is written; a second import progress line within the target period is skipped.

### open in the log of 2026-12-22

`docs/llm/exe-log/2026-12-22_test_log.txt`: 2647 s run time, 998 gaps above 2 s, 64 above 5 s, 807 timeout lines; the
target is no gap above 2 s and no timeout line:

- 39 s and 37 s without a line before "table numbers" and up to 17 s in "table html" in "view of a phrase without a
  phrase" (lines 471 to 486), and 57 s in `triples_by_verb` (line 510); to measure again, because the quadratic search of
  double messages in `Message::add`, the probable reason of the 57 s, is replaced by an index
- 27 s without a line in the test diff of the calculator editor of the NPP vote (line 1513)
- the pdf report "report of three children" takes 138 s, 36 s of them for the calculator copies and 85 s not named (line
  4000); the font subset of `pdf_font::objects` has no own progress
- no gap: the 109 s before "db read" (the group outputs are merged at `finish()`)

#### Questions to the developer

- should the timeouts be throttled, too? Suggested is no, because each is a test result and `bin/test_timeouts.php` reads
  it from the log. 758 of the 935 have the limit of 0.03 seconds, so a fitting limit per test would remove more lines
- are the debug lines of the three `set_debug` calls still needed? If not, removing the calls is the smaller change

## the user in the phrase data of a page that guests share

The phrase data seed of a calculator page names the requesting user (`phrase_data::header`: `user_id` and `user`,
which is the ip address for a guest, `user::name`). Guests share one cached page (`frontend.php`, like the session
token that `db_cache_page::restore_session_token` replaces), so every later guest gets the id and the ip address of
the guest who has rendered the page first, and `calculator_editor.js` sends this id as `u` of its phrase data call.
Since 2026-12-18 only the snapshot compare removes them (`test_base::fix_volatile_phrase_data_user`, decided by the
developer); the page itself is unchanged.

## new ch npp

add the costs for the power network adjustments to the new_ch_npp calculator and add a few sample calculators based on concrete location what the additional network cost are and based on these samples estimate an average

add the option to calculate for 99%, 99.5% 99.9% or 100% garantied supply

the gaps of the split of the system cost into battery, pumped storage, power-to-x and other (log
`docs/llm/dev-log/2026-12-13_npp_system_cost_split.md`), each part an `assumed` default until a source fits:
- no study gives the parts per MWh of wind and PV for Switzerland: battery, pumped storage and the backup plants come
  from a European model with 88 % wind and PV (Schlachtberger et al. 2017), the grid from the OECD NEA at 50 %; a
  Swiss source, e.g. the two storage papers of the Forum Energiespeicher Schweiz, which the research could not read
  (the site blocks automated access), would replace them
- the pumped storage of 0.3 CHF/MWh is the cost of the existing plants of the model, while the BFE energy
  perspectives 2050+ pump 8.5 TWh in 2050 (ZERO Basis, table 13); a cost per MWh shifted of the Swiss plants is missing
- the backup plants of power-to-x partly overlap the security value of the new plant, and its hydrogen storage
  (5.7 CHF/MWh in the model) is left out because of the winter trade: one of the two terms should name the overlap
- the grid stays in the other part until the network cost above is added
- the server page shows the read only system cost of its stored result, which `calculator.js` does not calculate again
  when the user changes a part (the read only number has no html id of its result, `ui_list::calculator_read_only`),
  while the page of `calculator_json.js` draws it again (`redrawReadOnlyFields`); the same for the parent of the
  portfolio split and the trailing EPS of the ABB page
- the sources of a page in the order of their first use take the value of the phrase of a read only field, also if the
  field shows the result (`ui_list::calculator_source_ids` with `calculator_value`, `calculator_json.js` `sourceNames`
  with `fieldEntry`), so a source that only such a value has would get a number that no field cites; no page shows it
  yet: the value of 20 of the system cost has the source OECD NEA, which seven hints of the NPP page cite
- the entry "slider ranges that an extreme scenario may exceed" of `pending_data.md` says that the optimistic preset
  (log `2026-12-13_npp_optimistic_system_cost.md`) has widened the range of the system cost, whose slider and limits
  the split has removed: the system cost is a read only sum, and each part has its own limits (battery, power-to-x
  and other 0 to 100, pumped storage 0 to 50, which hold the 34, 1, 39 and 46 of the optimistic preset); the entry
  should name the parts instead (found by the review of 2026-12-14)

## the changes of config.yaml in the database of an existing pod

`update-program` and `upgrade-database` of `script/server_admin.sh` should check `config.yaml` for changes and apply
them to the database (developer, 2026-12-13), because `config.yaml` is imported only when the database is created
(`sql_db` setup → `import_file::import_config_yaml`), so e.g. a new pinned view of a program update never reaches an
existing pod:

- `config_tree` already compares each setting of `config.yaml` with its value in the database and adds the
  `config.yaml` value if it differs or the database has none, which can be the base of the check
- the import drops the config cache (`import_file::drop_config_cache`), so `api/config` reads the changed config; the
  pinned pages read the database directly and are written at the end of `update-program` anyway (task "update pinned
  pages" of `pending.md`)
- to decide when it is done: whether a value that an admin has changed in the database keeps the change of the admin

## start page

maybe change the pinned links like 'global problem' to light buttons to make clear that they are clickable

maybe change the pinned links with the explaining text to boxes with a preview picture

### search field

review the suggested search phrases and e.g. remove global problem and translate it to the local language

### the view of all languages

the open points of `docs/llm/dev-log/2026-12-12_language_select_link.md`:

- the list of all languages of the view "Language selection" (`web/types/language_list::start_page_links`) shows
  every language without the short (5), the more (20) and the paged all version of a frontend list
  (`docs/llm/frontend.md`) and without the paging that the description of its component asks for; since the 29
  languages of Wikipedia with at least 50 million speakers and the 111 languages of Europe (log
  `2026-12-12_more_languages.md`) the 148 languages of the database are more than the 20 of the more version, and
  even in seven columns about 22 lines
- `ui_select::list_select` has no caller since the component type `SELECT_LIST` shows the list of links; removing it
  is the decision of the developer
- allow to sort the languages (shown in up to seven columns since 2026-12-14) by default by the number of speakers, but
  alternatively alphabetically or grouped by region; now the list is sorted by the id, which follows the number of
  speakers only from the id 9 on, e.g. German (id 3, 120 million) is before Hindi (id 9, 611 million)

## concept

add to docs/concept_paper_long_en.md that the fluid democracy can be used also for small groups e.g. cities, districts and even single families

include the LateX for https://zenodo.org/records/21315000 in the repository and sync the text with docs/concept_paper_long_en.md

## calculator inputs without a source

the misallocation share of 2.16 % of the value that the GDP does not count (gdp_mismeasurement_loss) is assumed: no study states how much of the unseen value a policy steering by the GDP wastes per year

## calculator views

### flooting result

allow to define a 'flooting result' element e.g. for 'New nuclear power plants in Switzerland' the voting result. This should always be visible to the user, so that e.g. if the user scrolls down to adjust a lower slider, the result is imitiatly visible.

### component split

split the calculator components to smaller parts so that the component links can be used to rearange the components.

## chemical formula

### the digits of a chemical formula as subscript in the calculator scripts

target: the pages that calculator_json.js, calculator.js and the editors build in the browser show a chemical formula
like the pages of the server, e.g. CO<sub>2</sub>-eq (see html_base::chemical_formula_subscript)

review:
- the scripts build their html from the seed of the page and escape each text with their own esc(), about 180 calls
- the seed has the type of a word only if the use case file repeats it, and the use cases declare CO2 name-only

suggested:
1. the page adds the names of the words of the type chemical_formula of the system phrases to the json data
2. one script function that lowers the digits of these names in the html that a script has built, with the same
   exceptions as the server (a tag, a tooltip, a text area, a diagram)
3. tests first: CO2-eq shows CO<sub>2</sub>-eq, and CO2eq, a text area and a tooltip stay unchanged

### xbrl data

src/test/resources/import/xbrl/abb-2013-xbrl_fileset-20131231/abb-2013-xbrl_fileset-20131231.json should not add a company specific description
e.g. 'abb:CapitalReserve' if there is a more general description

### data cleanup

check that all test data e.g. 'System Test Scaling Word e.g. billions' is removed after each test block

### 1950

create the triples '1950 (year)', '1950 (PLZ)'
and '1950 is symbol for 1950 (year)' and '1950 is symbol for 1950 (PLZ)'  
and create view tests that if a view shows only '1950 (year)' '1950' is shown,
but if both '1950 (year)' and '1950 (PLZ)' are shown within the same view component the symbol '1950' is not used

## recalc jobs update

### value update

if a value is updated a  'value update' job should be started in the backend that collects all results
depending on this value and if the number of results is bigger than a threshold of e.g. 256 (a config.yaml value)
create sub-jobs of which each one updates 256 values

For the moment one job updates the whole chain of results (`job::exe_val_upd`, section 46 of
`docs/llm/dev-log/2026-11-25_csv_child_shares.md`). Later config.yaml parameters define how the jobs are split; the
target is a reasonable response time for the user about the progress.

A recalculation without a number keeps the stored result and reports it, but the rule of `docs/json_structure.md`
is that a failed calculation overwrites the stored result with nothing: `numeric_value` is `NOT NULL`, so this needs
the delete of the derived result row with its guards (`docs/llm/delete.md`).

The save of a value does not request the job yet: `value_base::save_field_trigger_update` has no caller, so a job of
`bin/job_runner.php` is only added by a test (`job_write_tests::run_value_chain`, section 48).

The results of a user (section 48) are read by `result_list` and `result::load_by_grp`, but not yet by
`result::load_by_id` and the api of one result.

The value update job reads the formulas, their results, terms and result phrases and the candidates of an operand
once per job (`formula_cache`), also the "is follower of" triples, the phrases of a prior operand, the phrases that a
formula adds to a row and the exact value of an operand, but still per result of the chain: the exact result of an
operand (`formula_cache::result_of_group`), the stored row with its phrases before a save (`result::save`) and the
numbers of a list operand (`formula::fill_list_element_group`) (section 48).

The value update job saves a result again only if it differs by one unit of the fifth decimal or more
(`result::differs_from_stored`), so a smaller real change of a small number, e.g. a probability from 0.000003 to
0.000004, is not saved; that needs the number of decimals of each stored number. The job calculates the standard
results only for a change of the owner (`value_base::update_depending`), so the job of a `value::save_as_default`
of an admin who is not the owner would leave the standard results; no such job is requested yet.

### result update

... suggest a recalc job similar to the value update job

### formula update

... suggest a recalc job similar to the value update job

### formula add

... suggest a recalc job similar to the value update job

### word delete / exclude

... suggest a recalc job similar to the value update job

### triple delete / exclude

... suggest a recalc job similar to the value update job

### verb delete / exclude

... suggest a recalc job similar to the value update job

### user monitor

if jobs are running triggered by the logged in user show in the navbar user menu an entry 'job status' with
the aktive jobs where the jobs with the longest estimated remaining time is on the top

if the user has only finished jobs show in the navbar user menu an entry 'past jobs' with
the last finished job on the top

## frontend messages

move the messages in the frontend from the button of the page to the top below the navbar

### suggested code changes

... to be added

## Calculator

if in a calculator view e.g. http://localhost/http/view.php?m=16&id=-3738 save is pressed
the values are saved in the database and if the database save is confirmed by the backend
instead of reloading all data from the backend, just show the backend confirmation message
which is probably already done

### request recalc and compare

with the save a backend job should be started that calculates the values in the backend 
and refreshes the data cache and the page cache
if the job is done the frontend should get a message and if the results of the frontend calculation 
and the backend calculation does not match a error log message with the diff should be added to the log
and shown to the user.

### calculator of a table row in every table

a number of a table opens the calculator whose refined phrases are all phrases of the number
(`phrase_list::calculator_url`) if the related phrases of the table hold every `<calculator phrase> refines <phrase>`
triple of that calculator; only the start page loads these triples (`ui_list::start_page_children`), and only of
the calculators that refine a problem of a row, so a calculator that refines e.g. only "potential loss" is not
found there, and the table of any other phrase opens a calculator only if another component has loaded the
refining triples; if that component has loaded only some of them, e.g. "refines global warming" without "refines
potential loss", the calculator is taken for one that refines fewer phrases and opens from more numbers, so every
table should load the links of the calculators of its related phrases like the start page does.


## test factory inconsistencies

The create classes in `src/test/php/create/` build the test objects with the same function names per class
(`*_filled`, `*_filled_included`, `*_filled_add`, `*_add`, `*_add_by_func`, `*_name_only`). The target is one
pattern per name for all classes, so that a test written for one class works for the others.
`php bin/test_object_overview.php` writes the matrix of the factory types per object to
`docs/test_object_overview.md`. The differences found so far:

| function / object type | objects | potential inconsistency |
|---|---|---|
| `*_filled_add` build pattern | copy: `word_filled_add`, `formula_filled_add`, `view_filled_add`; derive: `source_filled_add`, `component_filled_add`, `ref_filled_add`, `triple_filled_add_name`, `formula_link_filled_add`, `view_relation_filled_add`, `term_view_filled_add`, `component_link_filled_add`, `view_link_filled_add` | the copy pattern sets the field list of `*_filled` again on `*_add`, so a field can differ unnoticed (the view exclude); the derive pattern takes `*_filled`, calls `include()`, sets `id = 0` and the test name; `word_filled_add` sets the description, the plural and the code id twice |
| `*_filled` excluded | `ref_filled` vs `word_filled`, `triple_filled`, `formula_filled`, `formula_link_filled`, `source_filled`, `view_filled`, `view_relation_filled`, `term_view_filled`, `component_filled`, `component_link_filled`, `view_link_filled`, `result_main_filled`, `ref_filled_user` | the ref calls `include()`, all others `exclude()`; `ref_filled_add` then includes again |
| `*_filled_included` | exist: triple, formula_link, source, view, view_relation, term_view, component, component_all, component_link; missing: word, formula, result, view_link | the included variant exists only for some classes, so a test that needs an active filled word or formula has no factory |
| `*_filled_add` signature | `triple_filled_add(phrase, verb, phrase)` vs all other `*_filled_add()` | the triple variant takes parameters and sets the protection `ADMIN`, the parameterless variant is named `triple_filled_add_name`; the others have no parameters and the protection `USER` |
| `*_add_by_func` | exist: word, triple (with a `$msg` parameter), formula, source, view, component; missing: ref, value, result, group, verb, formula_link, view_relation, term_view, component_link | the sql function add test exists only for some classes; `source_add_by_func` names its var `$msk` |
| `*_name_only` | exist: word, triple, formula, verb; missing: source, view, component, ref | the minimal object exists only for some classes |
| term_view factories | `term_view_*` in `test_views` vs `view_link_*` in `test_components` (both return a `term_view`) | two factory families for one class; `view_link_filled_add` is only used in a switched off call (`view_link_write_tests.php`) |
| result factories | `result_main_filled` vs `*_filled` of the other classes | the name differs and there is no `result_filled_add` or `result_filled_included`; `test_mappers` uses the excluded `result_main_filled` as the add object |
| `test_mappers::class_to_add_filled_object` | word, triple, formula, view → `*_filled_add`; source, component, view_relation → excluded `*_filled` although `source_filled_add`, `component_filled_add` and `view_relation_filled_add` exist; ref → `reference_plus`, value → `value_16_filled`, result → `result_main_filled`, user → `user_filled` | the add object is an active add object for some classes and an excluded filled object for others |
| type const aliases | `test_sources` uses `share_type_shared` and `protect_type_shared`; the other create classes use `share_types` and `protection_types` | the same enums are imported under different alias names |

## fill up data

all prompts of ~/zukunft-tasks/comment_topics_prompts.md have a file; still open:

- the developer reviews the assumed values and looks at the pages of the ten new calculators, which no one has seen yet
- a native speaker reads the translations of the 14 new calculators and the it, fr, es, zh and ar texts of about, the
  docs and the privacy policy
- study words with spaces (B1) are listed by `json_validation`
- decided: A2 keeps the two second values of the leakage threshold (0 ex-post, 0.14 ex-ante); D1 keeps `max(…;…)`,
  the columns of Germany and Switzerland and the behavioural haircut of 0.3
- decided: the start values 5 % adoption of a petition, 1000 person years for the Delphi tool, 350 EUR/t for the
  refrigerant deposit, a democracy weight of 0.8 and a reference carbon price of 93.44 EUR/t; the food page keeps the
  world and the German columns; Alphabet, Amazon and Meta are named only in the sources of the market share tax; a
  provider `is part of` a jurisdiction; the effects of the proposals without a source stay as assumed

### swiss german names of the data

- real `de_ch` names of the data (e.g. "Velo", "Spital" in `base_data/zh_city.json`) need a fallback to the base
  language in `sql_creator::language_joins` / `set_field_usr_text_lan`, because a `de_ch` row would hide the German text
- decided: the frontend derivation of the data names is enough, the sql fallback is no task for now; until then a name
  edited on a `de_ch` page is saved in `de`
- left with ss: Body-Mass-Index, Nassackerstrasse, Strauss, Masse (mass, crowd), Aussenden, Guss and
  `use_cases/npp_ch_vote.json`, because its prime language is Swiss German

## speed up

- the first call of a page of zukunft.com that is not cached takes up to 30 s, the next 0.5 s (2026-12-12)

### the recalc job of a changed value within 12 s

- the job of `value_write_url_tests::calculator_resort_write` took 53.6 s instead of the 12 s limit
  (`docs/llm/exe-log/2026-12-22_test_log.txt` line 4472); the time with the followers, the row, the prior phrases and
  the exact numbers of an operand in `formula_cache` is not measured; if still above the limit, next: the phrases read
  by the `load_by_id` in `result::save` and the lists read per result in `formula::fill_list_element_group`
- the time of the two updates more per save of a standard result (`result::save_mark_of_all`) is not measured

### the NPP page within the 30 s of php

decided by the developer (2026-12-18): the target is a stable solution, not a higher `max_execution_time`, because
zukunft.com has the same limit; the first call of a page that is not cached takes up to 30 s on zukunft.com (`?q=de` 32 s,
`m=2&id=-1333` 24 s, 2026-12-12), the next 0.5 s

measured 2026-12-22 in the pod test (`docs/llm/exe-log/2026-12-22_test_log.txt` line 4020 and following): the German page
is complete after about 18 s, more than 16 s of them loading the data from the api. The page script without the load of
the data needs about 1.6 s cpu in an offline check (2026-12-20)

- developer: measure the page on the local pod and the time of `load_config` (2.4 s on 2026-12-18) with `nc=1&debug=-1`
- `ui_list::calculator_result` (per cell) and `calculator_best_values` (per field) go through all numbers of the page: an
  index of the numbers by phrase id, built once per page in the cache of `ui_list`; test: the same number as without
  the index, and none for phrases that select no number
- `http/view.php` loads the frontend config with an api call on each request (TODO Prio 1 "load the config from cache if
  nothing has been changed"), only if the measurement shows that `load_config` still takes seconds; test: a request
  without change reads the kept config, a request after a change the new one
- done when the page script needs less than 10 s cpu on the local pod and `test/test.php` is error free; then
  `language_ui_tests::NPP_POD_TIMEOUT` of 120 s is removed

### group id index

to select the group id via database index instead of pattern match create a 
group_select table with the fields phrase_id and the group_id where the phrase_id isan index

to select values or results use the group_select table to get a list on group id via database index
this list can be used to select the values or results also via database index
and a time consuming pattern match can be avoided

### user overwrite

instead of using join sql statements to get the standard and the user values with one database query
use seperate queries for the standard data and in a second step overwrite the values with the user value 
received from the database with a second sql call

### compact messages

check that the json messages are as compact as possible, so one rule is that within one message data should not be repeated
this implies e.g. that for values that have a group id and where the phrase with name is already included in the message
the phrase names and also the phrase id should not be repeated in the values because the group id contains already this information

## test log

make sure that the test log is updated more or less within the time period defined in config.yaml. So if the next log entry is much faster probably the throttle is missing in the message drop, but this is only an indication because sometimes a short period to the next log entry is wanted e.g. because a log section changes.

If the time period between two log entries is much longer more log entry calls are needed. there is probably no good reason, why the developer should wait for the next log entry longer, so this should be fixed with priority. 

## the diff of a test names the neighbours of a grown list

`library::diff_msg` explains the difference of two arrays with the same keys by `array_diff_msg`, which sorts both
with `sort()` if a key or a value differs; `sort()` drops the keys, and PHP sorts arrays first by their number of
entries. So if one list of a message grows, it moves to another place, each list between its old and its new place is
compared with its neighbour, and the message names the place after the sort instead of the key. E.g. the error
"ui_config API GET" of the test run of 2026-12-12 named eleven lists of the body ("pos 3: pos 18" to "pos 28", with
"pos 3" for `body`), but only the languages had grown from 8 to 148 entries (log `2026-12-12_more_languages.md`).
Next step: compare an array with keys by its keys and sort only a list without keys, so that the message names e.g.
`body: languages:` and the added entries; tests first: one grown list in a message with keys names only this list,
and two lists that differ name both. The expected message of the test "json in json files" of `lib_tests.php`
("pos  5: pos  20: …") changes with it.

## the getters of the system users without caller

Since the log writer, the warning of a missing translation and the source "my estimates" use the virtual system user
`user::system()` (log `2026-12-12_log_function_user.md`), `system_object::system_user()` and `admin_user()` have no
caller in `src/main`, and with them `get_system_user`, `set_fallback_users`, `user_list::load_fallback` for the
system users and `load_system_users`, which never had a caller. Question to the developer: remove them, or load the
system users at the start of the backend for a later use? `set_fallback_users` no longer hides a missing load in a
local test, because nothing calls it.

## the failed save of a new log function

Found by the review of 2026-12-13 (log `2026-12-12_log_function_user.md`):

- `sys_log::set_function_by_name` merges the problem of a failed save into the message of the log writer, but
  `log_msg` creates that message locally and never reports it, so the reason reaches nobody, as before the log; the
  entry then gets the fallback function "no function name detected", whose description in `sys_log_functions.csv`
  says that the name was missing, although it was known and is lost from the entry. Next step: the entry keeps the
  function name, e.g. at the start of its description, so that the admin sees which function could not be added.
- `unit/sys_log_tests.php` ("the function of a log entry"): no test reaches the fallback branch and the merge of the
  failed save, because both need a save that fails and so a database; "a log entry whose function cannot be added gets
  the fallback function" only asserts that `default_id()` is greater than zero, so its name claims more than it
  checks; `$msg->reset()` is missing after the last assert, and the test users and the new function are created
  before the first `$test_name`. Next step: a write test with a save that fails, e.g. a name that the database
  refuses, with the fallback function and the reported problem (positive) and an added function (negative).

## the create statement that `with_functions_created` drops

`sql_par_list::with_functions_created`, which the insert of a list uses (`sandbox_list_named::sql_insert_in_order`),
keeps a create statement that finds no call of the same function and the same object in `$create_by_func` and drops
it without a report; the function is then never created and each call of it fails with a database error far from the
cause (coding.md: an unexpected fall-through calls `log_err`). The function has no own unit test, only the one of
`sql_insert_in_order` in `view_list_tests`, so the branch of another object with the same function is never tested.
Next step: tests first, a create statement without its call is reported (positive) and one with its call is not
(negative); then a `log_err` for each create statement that is left. Found by the review of 2026-12-13.

## the TODO of the source "my estimates"

`system_object::no_source_id` has the new `TODO Prio 1 use the user of $msg ...` above its description, with the typo
"funktion", while the code below it uses the virtual system user `user::system()` (log
`2026-12-12_log_function_user.md`); the source is read by its code id, so its id is the same for every user and the
cached `no_src_id` holds for every user of the request. Question to the developer: keep the virtual system user and
drop the TODO, or use the user of `$msg`? Found by the review of 2026-12-13.

## the routines of mariadb

`db/select/mysql/routines.sql`, which `sql_db::get_functions` reads, selects the routines with
`specific_schema = 'public'`; the routines of mariadb probably have no `specific_schema`, but `routine_schema`, which
is the name of the database, so for mariadb the select fails or finds no function and every insert of a list tries to
create its functions again. `db/select/mysql/functions_to_drop.sql` uses `routine_schema = DATABASE()`. Next step:
check with a mariadb pod and use `routine_schema = DATABASE()` also in `routines.sql`.

## the test runs reach the sys_log throttle

A test run writes more than `text_log::INSERT_LIMIT` (200) sys_log entries within `text_log::INSERT_WINDOW_SEC`
(600 s): `error.log` noted "sys_log insert limit of 200 per 600 seconds reached" 8 times on 2026-12-09, e.g. at
15:32, 19:29 and 20:49 UTC. Every further entry of the window is dropped, forced ones included, so an error of a test
beyond the limit never reaches the system log and `sys_log_read_tests` ("the tests of this run have left no open
entry") cannot see it. The db setup resets the throttle since 2026-12-09 (`sys_log_throttle_reset`), which covers the
entries of the setup steps only.
Next step: find which functions write the 200 entries of a window (e.g. by the `log_functions` report of
`sys_log_read_tests` for all entries of a run, closed ones included), avoid the ones that are no error, and report a
reached limit during a test run as a test error.

## test entries only for the test group that needs them

`create_test_db_entries` creates all test words, triples, sources, formulas, views, components and values once
before the read tests, and only the final cleanup of `test.php` removes them. So every read test group sees
the test rows of all others, e.g. a word page lists the test values of a word.
Target: each test group creates only the test rows it needs at its start and removes them with the logged
delete at its end, so that the database is again as it was when the group started.
The view snapshots of `system_views_read_tests` already run before `create_test_db_entries`.

## the read tests that the installation check leaves out

`test/test_installation.php` (`all_unit_read_tests::run_installation_db_tests`) runs only the db read tests that
need no test row and write nothing; these are left out (code audit of 2026-12-12, log
`2026-12-12_installation_test.md`), each until its writing part moves to a write test or a function of its own:

- `system_read_tests`: the config load writes the config cache if it is missing or outdated, the types api message
  writes the types `db_cache` row and `db_check_missing_owner` updates a row without owner
- `system_views_read_tests`: the pages call the api and `view.php` without a session, delete unused snapshots and
  write reports without the auto update flag e.g. the recalc times
- `sql_db_read_tests`: `change_column_name` renames `user_values.user_value` if a pod still has it
- `user_read_tests`: the login test writes a sys_log entry and deletes it again
- `horizontal_read_tests`: the base objects of the value (the group of the word π) and of the result (`group_16`) may
  exist only after the test rows; to be checked whether they are seed rows
- `type_lists_ui_tests` and `word_ui_read_tests`: the api based ui tests; the first replaces the verbs of `$sys`
  for the rest of the process, the second loads the parents and children by an api call
- `phrase_data_read_tests`: the German export writes sys_log entries of missing translations on purpose and closes
  them, and the `*_actual` api files are written on each difference

and the start of the script itself: `test_app::open_db` creates the database (`sql_db::setup`) if the connection
fails, like at the start of every script of the pod, so the check of a pod without its database creates one instead
of naming it as missing

## sql name of an old value 0, '' or false

`library::sql_field_ext` takes an old value of 0, '' or false as no old value (`$fvt->old == null`), but
`sql_creator` adds the `_old` parameter for every old value that is not null (`!== null`). So one prepared
name can stand for two functions with different parameters, and the second call fails with e.g. "Bind message
supplies 6 parameters, but prepared statement requires 5". `sandbox::sql_exclude` avoids this only for the
insert of the exclusion.
Fix: check `old` and `old_id` with `=== null` in `sql_field_ext`, like `sql_creator`, and list and rename the
fixtures whose name changes because of an old value 0, '' or false.

## phrases of a list answer in the request cache

The value and result list answer names each phrase once (`api_types::PHRASES_ONCE`), but the frontend does not add
these phrases to the request cache (`data_object::add_phrases`), because `ListBase::api_mapper_with_phrases` has
no `data_object`; a page that needs such a phrase by name later loads it again.

## triple sides in the api json of a value or result list

`sandbox_value_list::api_json_array` loads the from and to of the triples only for the phrases that
`set_phrases` reads; a list whose load has set the group names already gets triples without their
sides, so a caller must call `load_phrases` first, as `api/valueList` and `api/resultList` do. Calling
`load_phrases` inside `api_json_array` would close the gap, but the unit tests map their lists with
`test_lib::list_to_ui` without `api_types::TEST_MODE`, so it would query the triple sides there too.

## own sorting of a further unit column

`table_model::col_id_of_phrase` returns no id for the further column of the same phrase in another unit
(e.g. `potential gain` in HTP next to `potential gain` in EUR), because the url names a column by its phrase
id; so an own sorting `numeric descending of potential gain in HTP` of a table that also shows the gain in EUR
is ignored with `TABLE_ORDER_UNKNOWN`. The populism solutions sort by the gain in EUR, which is the first unit,
but the other `problem_*_solutions.json` sort by the gain in HTP and fail once their table shows the gain in EUR
too. A defined order needs the column id (int or string) in `row_orders`, `has_column`, `sort_key` and
`order_url`, which builds a url only for an int id.

The table of the populism solutions also shows the row "one-click hide, populism" of `problem_populism.json`; check
whether it is a solution of populism or belongs to another table. The gain in EUR of a populism solution uses the
annual damage of `problem_populism.json`, the gain in HTP the long run share, so the two columns have a different
time horizon.

A solution whose numbers name its link, e.g. "civic education (populism solution)", is a row of the table by
`phrase_list::row_ids`; the row column then shows the name of the link and not "civic education". Show the
"from" side of a link whose "to" side is the page phrase, like `value_list::column_head` does for a column.

## table editor sample data

`use_cases/table_editor_sample.json` holds the example of the table editor as data:
- the formula `share of the total` divides by `"total","revenue"`, but no value or formula gives the total revenue of ABB yet, because the formula language has no sum over the top-level rows of a table (the sample adds the business areas without a parent); until then the share has no result
- `growth to the prior period` does the same as the system formula `increase`, only with `growth` as its result phrase
- the file has no `calc-validation`, so the import does not check the growth and share results
- the database has no result of `growth to the prior period` either, although every row has the values of two
  following years; until the cause is found the phraseData answer has no results and the sample calculates the
  growth and the share in the browser
- a verb of a view parameter (`row_verb`, `hierarchy_verb`) is a text in the description of its triple, because a triple cannot point to a verb
- the tier of an own column is a choice triple from the column item to `major`, `main`, `minor` or `marginal`, the to side of the tier keyword, because a triple to `major column (system)` itself would be listed by `ui_list::triples_of_types` with the tiers of every table; no code reads the tier of an own column yet
- `order row (system)` and `table sort` both hold the default sorting of a table, and `order table column (system)` and `table column` both the order of the columns; the code reads `table sort` and `table column` only, so one of each pair should go; until then the sample sets `row_order` as `<column> asc|desc` and has no default sorting, so `row_order` has no triple
- the phraseData walk of a phrase with own columns keeps every phrase below it as a row, also a kind with rows below it, because a parent row e.g. `ABB Electrification` has its own values; a shared word below the table phrase would add its values and results of every other page, so the rows of an own table must be triples of its owner e.g. `ABB` until the walk can limit the values of a row to the table
- `row_filter` and `value_conditional_style` hold a minimum number only, although their keywords allow any condition and style rule
- the options of the table keywords (`dash`, `tooltip`, `scroll`, ...) are defined in the use case file; as part of the keyword set they would belong to `editor_views.json`

## table editor script

`script/table_editor.js` builds the editor from the seed, the texts and the settings of the pod page:
- Load of another phrase: the settings have no url to open the editor of another phrase, so Load only reads the seeded
  phrase again and shows `calc_editor_offline_only`, whose "not connected to a pod" is wrong on the pod; a `urls.load`
  of `system_page::table_editor_settings` would solve it
- the texts, the undo and redo steps and the api call repeat the code of `calculator_editor.js`, because sharing them
  needs a common script that both editors load
- the save of a reordered column list sends the new `is follower of` triples before the deletes of the old ones, and
  `update_put::put` saves all adds before the deletes and stops at the first problem: a delete id that another user has
  removed already leaves the new follower saved and the old one in place, a follower loop; every delete id should be
  checked before anything is saved
- a new column phrase cannot be added in the editor, because the picker suggests only the own columns of the seed and
  Enter adds only a suggestion (`onPickerKey`, `paintSuggest`); the typed text should be offered as a new column,
  which the save already adds as a word (`usePhrase`); `update_put_add_column.json` is tested only by the write test
- the csv export holds the shown texts (`"1,055"`, the dash of a missing value) instead of the numbers, so it depends
  on the language, and the download is always csv, although `export_formats` also allows json
- a parameter that has no triple yet and is a select with an option that is no phrase (e.g. `row_verb` "is a") is
  saved as a choice and would add a word named like the verb; the seed saves `row_verb` and `hierarchy_verb` as
  descriptions, so this affects only a new table
- the column keys `growth`, `share`, `source` and `total` and the options of the select fields are names in the code,
  shown untranslated; growth and share are calculated in the browser until the results exist (see above)
- the tests of a save (`update_put_write_tests::run_table_editor`) check the follower triples, not the column order
  of a phraseData walk, and `cleanup_change_log` finds the log of a deleted triple or word by its name, so the log
  of the deleted seed rows stays; `test_base::delete_change_log_of_obj` callable by id would close this, also for the
  calculator scenarios
- the definition json groups the fields of the column and the row details as `column_details` and `row_details`; an
  older definition pasted into "Apply JSON" with these fields still under `columns` or `rows` loses them, because
  `mergeView` matches by group
- the column and row labels in the tab "All texts" are only listed, because they are phrase names and the save has no
  rename of a phrase

## result tooltip

`formula_calc::expression_with_numbers` gives the tooltip of a result: its formula expression with the numbers of the
page, below the same expression with the term names and the hint `result_tooltip_details`:
- only the results of a table with own columns get it, because only `ui_list::check_results` repeats the calculation
  with the page values; the grouped value lists, the result list of the formula page and the result page don't
- a title attribute is plain text, so the latex of the formula is not shown; a formatted latex tooltip needs a css
  hover box with the latex converted to MathML by the backend

## case name of a calculator page

`calculator_json.js` (`caseMessage`, `saveCase`) creates a case by the updatePut api:
- a case copies all values of the page phrase, also the `modelled` numbers of the page, because a case has no own numbers for its result table until the split is calculated again in the browser (pending.md step 9) or by the backend
- the walk results of the portfolio split have no page phrase, so each case shows the same walk until then
- the selected option of a selector is not saved, so a case takes the options that the page has stored
- a name that exists already updates this case, and only the source of a value is sent by its database id, because a value does not keep a source that is named only
- the page of the server (no javascript) has no case name, because the updatePut api needs javascript
- a case has the instances of the page e.g. the children by their numbers: an added one with its numbers and, if it is no instance of the repeated phrase yet, with its `is a` triple, and a removed one without its numbers
- the message of `caseMessage` is tested in the browser with a recorded post (`system_views_read_tests::assert_case_message`); a run against a pod is missing

## pdf report of a calculator page

`web/component/execute/calculator_report.php` shows what the backend has saved:
- numbers that a user has changed in the browser and not saved are not part of the pdf
- the diagrams are not drawn, because `pdf_writer` has no vector graphics; their numbers are in the walk table
- `pdf_writer` shows a char that DejaVu Sans does not have as the missing glyph of the font, and writes the page content uncompressed, so that the tests can find the glyph ids of a text
- `pdf_font` uses the glyph id as the code of a char, so a font that shows two chars with the same glyph would let a reader copy only the first of them; DejaVu Sans and Noto Sans have no such glyph, but another font would need a code per char and a CIDToGIDMap stream
- the case of a font file that cannot be read (`pdf_font::has_glyphs`) and of an unknown font family have no unit test, because `log_err` and `log_warning` write a sys_log row
- the reports use DejaVu Sans, because no user setting selects Noto Sans (`pdf_writer::FAMILY_NOTO`) yet; a config value `report font` next to `report logo` would add a seed triple and shift the ids of the triples imported after it
- the setting `report logo` needs a jpeg in the images folder of the server, so a user without server access needs an upload
- the isin column stays empty until the portfolio import adds a triple from a holding to a phrase that is an `ISIN`
- `user_logo` has no unit test, because the test has no config value with a logo; the fallback to the zukunft.com logo is tested

## test run speed

Candidates from a full `test/test.php` run of 1347 s with `xdebug.mode=debug`; the savings are estimates from that log and none is measured yet. About 131 s of the run were the two stops of a breakpoint at the two test errors in `coding_rule_tests::use_case_no_test_formula_tests`, so that time is no candidate.

1. Run without Xdebug if no breakpoint is needed: `php test/test.php`. This is the easiest step and speeds up all PHP of the test process. Measure the saving, because the factor depends on the mode.
2. Start page after a write, about 60 to 80 s: an `_edit_back` step of the url workflows and write workflows returns to the start page, which takes 1 to 3 s with a filled cache and up to 11 s after a write. The `api list response` of 138 s is the biggest part of `api_wait`. Check which of these steps need the start page and let the others go back to a small view. The snapshots of these steps change.
3. Phrase data calls in the tests, about 16 s: `phrase_data_read_tests` loads `example portfolio split` once without and once with results. Check if the assertions of the call without results can use the call with results. The call without results takes 23 to 43 s, more than its limit `TIMEOUT_LIMIT_IMPORT` of 12 s, and about half of it is `db_read`.
4. Config rebuild after a write, about 25 s: `write_config_cache` appears about 15 times, each with about 1.7 s of `db_map` and `db_read`, although `frontend.php` keeps the cached config on a write that cannot change it. Find out which of the writes still drop it, for example because the cache is per user.
5. Use case imports in `import_tests`, about 9 s: portfolio split, AHV, ABB and CBAM are each imported a second time for the negative test. Check if the negative tests can change the values of the first data object and run only the calc validation.
6. Cleanup of the test objects, about 10 s: `test_objects::cleanup_objects` loads and deletes each test name on its own. Load the existing names with one query first and loop only over these.
7. Web login, about 6 s: `view.php?m=11` runs into the timeout of 1 s up to five times per run. Skip the following logins after the first timeout of a run. A faster login page would also activate the skipped user api tests.

## calculator js

in src/main/resources/script/calculator_json.js are some fixed text warning messages like 'console.warn('the data selects several numbers for ' + what + ': ' + Array.from(numbers).join(', '));'
make this text translatable so that the frontend language shows the warning in the correct language

## import test of a renamed link below a triple

`triple_list::save_with_cache` renames a triple whose from/verb/to link exists under another name also when its from side is a triple that gets its id only in a later level of the import. No test covers this yet: add a write test that saves a triple below a named triple, imports the same link under a new name and checks that the row is renamed and no second row is added, and a negative test with a new link that is inserted.

## phrases used with two meanings in the import files

These phrases have one description and one ref, but some import files use them in another sense. Each needs its own phrase in that file with its own ref, e.g. `Faraday's laws of electrolysis`:

- `Faraday's law`: induction in physics.json, electrolysis in chemistry.json
- `Zurich`: the city in zurich.json, the canton in base_data/zh_canton.json (84 uses there)
- `base`: the topology base in units.json, the base currency in system_unit_test_data/currencies.json
- `efficacy`: efficacy in units.json, political efficacy in start_page/theses_complex_simple.json
- `elasticity`: the material property in engineering.json, the price elasticity in economics.json
- `fossil`: the fossil in geology.json, the fossil fuel in start_page/problem_global_warming_solutions.json
- `gain`: the amplifier gain in engineering.json, the utility in solution_prio.json
- `power`: the physical power in physics.json, the exponentiation in base_data/math_propagation_of_uncertainty.json, the social power in solution_prio.json
- `solution`: the chemical solution in chemistry.json, the problem solving in solution_prio.json
- `square`: the algebraic square in units.json, also the geometric shape in math.json

## calculator selector with and without numbers

A selector that mixes options with and without a number keeps the last results while an option without a number is selected, because no number exists for it, and the page does not tell the user. Report this on the page, or refuse such a selector in the import, with a positive and a negative test. The selected option of such a selector is also not saved, because a phrase selector has no save vars.

## alternative order only on the javascript page

Only `calculator_json.js` walks the `is alternative follower of` triples of an option with `calculator alternative order` (`docs/llm/dev-log/2026-11-24_alternative_order.md`). The page without javascript (`calculator.php` `sorted` and `previous_in_list`, `ui_list::prior_names` and `ranked_rows`, which reach the six callers of `ui_list::page_calc` without the calculator reader), the backend (`element_group::prior_names`), the import check (`data_object::prior_names`) and `formula_editor.js` walk only the `is follower of` chain. So a page that `uses` the alternative option, or a saved case that has chosen it, shows the main order there, and the backend job of a save calculates the walk of the main order, which the double calculation check reports as a difference. Give these readers the chosen order of the page, each with a positive and a negative test; the stored results need the phrase of the order in their group, so that both walks can be stored.

## the order of the instances of a repeated input

Added on 2026-11-26: `calculator_json.js` (`kinds` with `sorted`) and the page without javascript order the instances
of a repeated input by their label, so `first child`, `second child`, `third child` are in order, but a `fourth child`
would be shown before the `second child`. So `portfolio_split_calculator.json` declares only the third child as the
next instance of "Add child" (section 6 of `docs/llm/dev-log/2026-11-25_csv_child_shares.md`), and the button is disabled
after it. To add more children, give the instances an order of their own, e.g. by the order of the triples that the
repeat triple has, in both renderers, with a positive test (the fourth child after the third) and a negative one (an
instance without a declared place keeps the order by its label).

## calculator scripts without a browser test of a checkbox

No use case has a formula that reads a checkbox, so no input case toggles one in `calculator.js` or `calculator_json.js`. Add the toggle to `use_case_cases.js` and a case when the first such formula exists, e.g. mirroring in the portfolio split walk.

## the import keeps the context of a stored result

A re-import of a file without a database recreate (e.g. `SELECTED_IMPORT_FILES` of `test_part.php`) keeps the
context, i.e. the source group, of a result that a calc-validation of the file stores, also if the calc-validation
has a new context: on 2026-11-25 the results `target share of the parent` and `target share excess` of
`portfolio_split_calculator.json` kept `example portfolio split, first child portfolio, ..., original` after the
change to `example portfolio split, child portfolio, original, target share, percent`
(`docs/llm/dev-log/2026-11-25_csv_child_shares.md`), so the page found no operand and showed the stored number. The
reason: `result::db_fields_changed` adds the changed `source_group_id` only `if (!$sc_par_lst->is_standard())`, so the
standard row of a result never gets a new source group by an update, only by a new insert. Decide whether the import
updates the source group of a stored result of the same formula and phrases, with a positive and a negative test in
`import_write_tests`; until then a changed context of a calc-validation needs `test/reset_db.php`.

## formula editor

- the toast of a failed save in `src/main/resources/script/formula_editor.js` says "The message is shown
  in the Changes tab", but a formula editor view without the formula result compare component has no
  Changes tab; show the message in the editor column if the compare host is missing
- the rule `.row:has(> .col > .formula-editor) > .col` of `style/formula_editor.css` overwrites the
  inline min width of `html_base::div_col_min_width` with `!important`; if more views need narrower
  side by side columns, set the column width by the view instead and remove the rule
- the toolbar `.bar` of the formula editor sticks at `top: 0` and slides under the fixed site header
  when the page scrolls; stick it below the site header
- the formula editor inside the calculator editor reports every keystroke, which the calculator editor
  adds by `mutate` with the history key `frm:<id>`; check that `pushHistory` merges the keystrokes of one
  formula, so that one undo after typing a few characters takes back the typed text and not one character
- the `toggle` listener of `calculator_editor.js` on `document` does not skip the formula editor hosts
  like `onClick`, `onInput`, `onChange` and `onKey` (`inFormulaEditor`); it only reacts to `details.sect`
  and `data-preview`, which the formula editor has not, but skip the formula editor hosts there too,
  so that a later collapsed block of the formula editor never changes the open lists of the structure

#### reach the formula editor from the page

the formula editor (`views::FORMULA_EDITOR`) is reached only by its url e.g.
http://localhost/http/view.php?m=formula_editor&id=-2757, because the calculator has one editor relation
(the calculator editor, `view::editor_id`); add a link from the calculator editor or a second relation
type, so that the edit menu offers both editors

#### the formula editor inside the calculator editor

the calculator editor shows a formula selected in the "Page structure" column in the formula editor
(`startFormulaEditor` of `formula_editor.js` with the hosts `calcFormulaEditor` and `calcFormulaCompare`)
instead of the settings and on the "Page preview" tab the result compare instead of the preview; open:
- check in the browser: typing, the token tools and the reset of one formula change the "changed" chip
  of the formula in the structure and the change count; undo, discard changes and the save of the
  calculator editor update the formula editor; loading another phrase shows its formulas
- the "Page preview" tab keeps its name while it shows the result compare; name it "Results" while a
  formula is selected
- the global rules of `calculator_editor.css` e.g. `.col`, `.btn` and `.chip` also format the formula
  editor hosts where `formula_editor.css` sets no value; nesting `calculator_editor.css` (see below)
  removes this

#### one code for both editors

`formula_editor.js` and `calculator_editor.js` each have their own `esc`, the read of the seed and the
save by the update put message, and `formula_editor.css` and `calculator_editor.css` the same colour
tokens; share them in one file, and nest `calculator_editor.css` in its host like `formula_editor.css`,
so that the calculator editor page also keeps the standard css

#### show a list with all results (to review)

list below the formula the results and values sets used in this calculator
show the results and the values in the formula expression format and make the lines selectable
if a line is selected show below the formula with the results in the latex format

#### selector for phrases and terms (to review)

if in the formula expression a result phrase (left of the equal sign)
or a term used for the values selection (right of the equal sign)
is selected show an interactive phrase or term selection that reloads the phrases or terms based on the pattern

## static files of the frontend

the scripts and styles e.g. `formula_editor.js` and `calculator_editor.css` are served without a
version, so a browser may run an old copy after a change, e.g. the calculator editor showed the old
formula inspector after the formula editor was added; add the modification time of the file to the
url of the script and the style (`html_base::script_src`, `html_base::link_style`, e.g. `?v=<time>`),
with a fixed value in the test snapshots, so that the browser reads the changed file

## headless browser of the calculator editor scenarios

- name the inline literals by consts: the profile file `user.js`, the process dir `/proc/` and the
  Marionette commands e.g. `WebDriver:Navigate` and `Marionette:Quit` in `test/php/utils/headless_browser.php`,
  and the script dir `script` and the temp page of `use_case_ui_tests::scenario_page` in the test `paths.php`
  and `files.php`
- split the lines with more than one step: `trim(shell_exec(...) ?? '')` in `headless_browser::start`,
  the ternary `$part = $part === '' ? false : $part` in `headless_browser::read` and the three conditions
  of the wait in `headless_browser::stop`
- read the message of a no-change scenario into a named variable before the assert in
  `use_case_ui_tests::calculator_editor_scenario_tests`
- if Marionette of the first browser found does not start, try the next one, e.g. Firefox if LibreWolf
  fails; name the failed browser in the warning instead of "no headless browser found", and leave out
  "in" of the subheader if no browser is used
- if `Marionette:Quit` fails, `headless_browser::stop` waits the timeout and removes the profile of a
  browser that may still run; end the process before the profile is removed; remove the temp page of
  `scenario_page` also if a scenario test ends with an exception
- add a test of `headless_browser` itself with a positive and a negative case: a page with the element,
  a page without it (null) and no browser found

## calculator field value of the page triple

`ui_list::calculator_value` and its twin `fieldEntry` in `calculator_json.js` rank a value that a
result of the page uses first; for a field whose value no result uses, a value that has a part of
the page triple ranks directly after a value with the page phrase, and both sides of the triple
count as parts; the `to` side is a class or a qualifier that many unrelated values share, e.g.
"example" of "example PV installation" (PV installation kind of example), so such a field would
show e.g. the assumed 1000 kWh per kWp of `pv_yield.json` with the word "example"

count only the `from` side of the page triple, the phrase the page is about e.g. PV installation or
Zurich of Zurich (city), so that the lifetime of a new NPP still ranks below the lifetime of the PV
installation; then:
- change the tie fixture `test_values::value_list_calculator_input_tie_ui`, whose second value uses
  city (the `to` side of Zurich (city)) to rank the same as Zurich, to two values that rank the same
  without a part of the page triple
- add a negative test to `use_case_ui_tests` that a value with the `to` side of the page triple e.g.
  city does not win over a value with a smaller context

## the verb "is" of the frontend type cache

the chain `$ui_sys?->typ_lst_cache?->vrb?->get_by_code_id(verbs::IS)` is written out in
`ui_list.php` (twice) and behind the private `phrase_data::is_verb_name` of `web/phrase/phrase_data.php`;
add one function on the owning class (the verb list of the type cache) and let all three call it

## generated triple name of a phraseData answer without type cache

`web/phrase/phrase_data::generated_name` shows a triple with the verb "is" as `<from> (<to>)` only if the
type cache knows the name of the verb "is"; without the cache it is named `<from> is <to>`, and a triple
with an empty verb is named `<from> (<to>)` instead of `<from> <to>` of the backend `triple::generate_name`;
the name is then not found and reported as `PHRASE_NAME_NOT_FOUND`, so follow the backend for each case
and add a unit test for the empty verb and for the missing cache

## result group of the phrase data

`cfg/export/phrase_data::result_phrase_ids` reads the source group only if its id is set, but the result
group without a guard, which is safe, because a group without id gives no phrase id; add a one line
comment that a result always has its group, so that the asymmetry is explained

## test of the page object of a phrase view

frontend::dbo_for_url gives a view of type word or triple the word of a positive and the triple
of a negative phrase id, e.g. the calculator editor of example PV installation with id -2757;
it is private and only reached by url_to_html with the view in the cache, so add a unit test
via url_to_html for a word view and a triple view, each called with a word and with a triple id

## units in the phrase selector of a value

the phrase selector of a value edit page (`ui_select::phrase_offer`) fills up the matching phrases with
the system phrases of the frontend cache, which hold every unit and scaling word of
`phrase_types::PRELOAD_TYPES`; these are offered in the load order (usage, then name) and not by the
relevance that the docblock of `phrase_field` names, and they use part of the preload limit
(config.yaml "user > frontend > lists > preload > phrase list"); whether the units belong in this
selector is the developer's decision: if yes, the offered phrases need one deterministic order, if not,
the selector leaves out the words of the preload types

## start page global problem

add a subtitle with the country, region and an 'yours' option for the problem and solution list where the region and country are based on the ip if the user is not logged in and 'yours' is grey with the tooltip 'signup or login to create your personal list'

### table editor

the triple list (`ui_list::triples_of_types`) shows every triple of a type and not yet only those related to the base phrase: the walk of `phrase_list::parents_all` takes the "to" side of every link up of a word as a parent, e.g. "health" via "solution of health" for "solution", so it reaches most of the graph with one growing api call per level and the table editor page did not respond; `related_triples_to` and `parents_all` stay with their unit tests and need a narrower parent definition (e.g. only the sides and the "is a" links) before they are switched on again

gap of the triple list: each list shows all its triples, because there is no view yet for the "… and n more" tail to link to, so the short, more and all versions of the list are still missing

the form of the phrase selector of the editors reuses the component type `process_catch_button_refresh`, because it already shows a page again with the entered values; a generic name for the type (e.g. `button_refresh`) is the developer's decision; the unknown-name path of `frontend::url_with_selected_phrase` asks the backend and has no unit test yet

### the tier of a phrase data answer by its code id

`web/phrase/phrase_list::side_code_id` finds the tier of a column definition by its code id, but falls back to the
English name of the tier (`triples::SYSTEM_TIER_CODE_IDS`), because the phrase data answer names the sides of a triple
only: `cfg/export/phrase_data::with_ids` sends no code id and `web/phrase/phrase_data::phrase_json` reads none, so a
tier of a phrase data answer in another language is no tier; the fix sends the code id of a side, then a new sample
next to the hand-made `api/phrase_data/phrase_data_portfolio_split.json` (which may not be changed) has the code ids
and the fallback by name is removed (review point 1 of the log `docs/llm/dev-log/2026-12-10_table_join_by_id.md`)

### the English description of solution

the English description of the word "solution" in `solution_prio.json` (and in `start_page/problem_global_warming.json`)
is "a homogeneous mixture of a solute dissolved in a solvent", the solution of chemistry, while the German one now names
the measure that solves a problem; the api fixtures `api/phrase_list/phrase_list_without_link_datalist.json` and
`phrase_list_without_link_by_verb_id.json` hold the English text, so the developer changes it with these fixtures

### the translations of the import data that no json file can hold

the import files of `src/main/resources/messages` get their translations in de, it, fr, es, zh and ar in waves
(log `docs/llm/dev-log/2026-12-10_data_translation_T1.md`), but two parts stay English:
- the XBRL fileset `base_data/abb-2013-xbrl_fileset-20131231.json` (2,977 objects on 2026-12-14), because
  `import_convert_xbrl` writes it: the converter can take the names of the other languages from the label linkbase
  of a fileset and write them as `translations`, with a positive and a negative test of the conversion; the fileset
  is also the home of 51 words that the base data of the sciences re-declares (wave T8,
  `docs/llm/dev-log/2026-12-14_data_translation_T8.md`), 28 of them in `accounting.json` e.g. "goodwill", "retained
  earnings" and "net income", which therefore stay English too; the words of a concept name that the main data has
  translated already can take the translation of the main data

### the keywords that a script finds by their English name

the names of `calculator_keywords.json`, `process_catch_fields.json` and `csv_keywords.json` have an entry with the
unchanged English name in every main language (decision 1 of `docs/llm/dev-log/2026-12-13_data_translation_T4.md`),
because the process catch page compares the field type with the English const in the names that the api sends in the
language of the page (`ui_list::field_type`, `add_field_definitions`, `has_field_value_phrases`), so a German name
would hide the input fields; once these scripts compare the code id like `phrase_list::chart_definitions`, which
needs the code id of a triple ("code id of a triple"), the keywords get real translations, with a test of the
process catch page in German as the positive and the English page as the negative

the csv format `use_cases/bank_position_csv.json` keeps its names and the csv texts of its "bank position csv ..."
descriptions in English for the same reason (decision 3 of `docs/llm/dev-log/2026-12-14_data_translation_T6.md`):
`convert_csv` finds the header, the columns and the kinds of a csv by these texts, and the import json that it writes
names the phrases of the value templates by name, so a definition read in another language would no longer find the
columns; once `convert_csv` reads the definition always in the default language, the names get real translations,
with a test of the conversion with a definition read in German

to check with the same structure (found by the lead of wave T4, not tested): `ui_list` compares a phrase with
`words::VALUE_MARKERS` ("assumed", "confidence" and the two variance triples) and `words::EXPECTED` by the name;
wave T1 translated "assumed", "confidence" and "expected" (`solution_prio.json`), and `phrase_data::FIXED_NAMES`
keeps "confidence", "converted" and "expected" in English, but not "assumed" and the variance triples, so a German
page with an assumed value may show "angenommen" as a phrase where the English page shows a marker

### English texts of the system data that the translation found wrong

found by the agents of wave T1 and translated as written; a change of an English text changes the api fixtures that
hold it, so the developer changes them with their fixtures:
- `system_views.json`: "spreadsheet" (words, number), "children of word" (where this word leading to), "result list
  word" (list of result), "formula list of formula" (that use by), "system form field plural" and its reverse forms
  (to be move to), "system form field group or phrase list" (prase), "system show result diff list" (that changes),
  "change log ref settings" (this reference settings), "system show parent view" and "system show child view" (show
  to; the child has the text of the parent), "system body process list" and "system body process" (progress for
  process), "list of all languages" (on on page), "Change source" (rename a triple), "Change reference" (then link),
  "Change value with details" (a the), "Change view relation" (between a component and a view), "Admin dashboard" (a
  overview), "Paste table" (one values), the export components with the type `system_form_title` and "system form
  title paste table" with `system_title`, the title case of "User Settings", "Error Log", "System Error List", "Verb
  List"
- `base_views.json`: "problem solutions" (most fastest), "related triples / words / phrases" (that are a this phrase),
  "Ranking" (where a better could be selected); `base_phrases.json`: "global" (effects), "Zurich" (prefered)
- `solution_prio.json`: "main column (system)" and "minor column (system)" (if the screen not small), "gain" and "power" with the physics text, "expected return" with a
  climate text, "table problem ranking by potential loss" outdated (five rows, no phrases of the file)
- `units.json`: the wikipedia markers "[1]" of steradian, henry, volumetric, transition and Planck constant, the word
  joiners of metre, "Avogadro constant" ×1023 for ×10^23, the litre and volume texts contradict each other, several
  adjectives (derived, named, natural, luminous, flow, drift) with the text of a noun, "Weber" upper case, π and 𝑒 as
  unit symbols
- `system_unit_test_data`: "Bulgarian lev" is no longer the currency of Bulgaria (euro since 2026-01-01), the word
  "real" (Brazilian real) has the text of the economics "real", "p" (pence) has the text of the p-value, "expense"
  (the German "Aufwand"), "operating profit" (administration costs, minus), "Vestas SA" (A/S), the two Nestlé sources
  with the same url, the cut url of the Migros source, "company with ratios" (rations), "bid-ask spread absolut",
  "monthly" (yearly averages as higher frequency)

### English texts and objects of the sample data that the translation found wrong

found by the agents of wave T2 (log `docs/llm/dev-log/2026-12-11_data_translation_T2.md`) and translated as written:
- `base_data`: "pre-industrial" calls 1850-1900 the period before the Industrial Revolution (the IPCC baseline), "YLL"
  is described as years of potential life lost (YPLL), `poverty.json` has the calc note "692000000 / 8160000000 * 100"
  for the share 0.0848 and the EU median income in USD (Eurostat reports EUR), `education.json` tags the shares 0.34
  and 0.75 as "percent", `zh_canton.json` "Maschwanden" names the "Knonau district" (Bezirk Affoltern), the source
  "Global Financial Centres Index 36" names three cities ahead of Zurich 17th, U+202F narrow no-break spaces in "per
  100 000" and "May 2026"
- the reasons files: "a workforce with less skills", "a higher risk to die", "lower secondary education" described
  as ISCED 0 to 2, "95th percentile interval" (Loomba, twice), "the summary of the cost reasons" (sum), "after the
  HHS regulatory impact method", "compared to a remaining in the European Union" (OBR), "on page 190.The US"
  (Gutiérrez & Philippon), "GDP per capita compared to no warming" (Bilal & Känzig), "6971 of all 38455 hospitalized
  patients" (38455 hospitalisations of 27697 patients), the CSRB url with "2025-03" for a report of 2024, "the own
  columns" and "the own default sorting", the Swiss thousands separators "11'000" in English descriptions
- one object with two meanings, so its translation fits only one use: "IT" (information technology, and the country
  code of Italy in `use_cases/pv_yield_by_country.json`), "link" (a fixed link like a bridge, and a keyword of
  `calculator_keywords.json`), "second home" built from the word "second", the time unit
- the English description of a word that a later file writes over the meaning of its first file, so the translated
  name (of the first file) and the translated description (of the later file) differ: "current" (present; electric
  current), "fatigue" (tiredness; material fatigue), "limit" (a limitation; the limit of mathematics), "supply" (a
  delivery; the supply of economics), "fossil" (the adjective; the noun), "y" (the variable; the stereotactic
  coordinate of the MRI study), "i" (an index; the imaginary unit), "degree" (of temperature; of an angle), "consumer",
  "elasticity", "erosion", "crime", "union", zh "energy" (能源 the energy source; the energy of physics), zh "line",
  "consumption", "secondary"; a word with two meanings needs two objects, e.g. with a qualifier in brackets, or the
  import should not replace a description by the one of a re-declaration
- English descriptions of the system words: "global problem" (an editor's note "wikipedia does not really match"),
  "problem" ("is if someone is getting unhappy"), "union" ("the data uses the triple of the meaning"), "favorable"
  (an adjective described as a count), "profit/loss" (only the code us-gaap:ProfitLoss)
- two objects of one meaning: "polarization" (`base_data/populism.json`) and "polarisation"
  (`start_page/theses_complex_simple.json`, the same Wikipedia ref), "wind" and "Wind"
  (`system_unit_test_data/wind_investment.json`), the sources "Statistik Stadt Zuerich 2025" (`zurich.json`) and
  "Statistik Stadt Zürich 2025" (`zh_city.json`)

### names of the translation of wave T2 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-11_data_translation_T2.md`):
- "Black" and "White" are "Schwarz" / "Weiss" in German and "Noir" / "Blanc" in French, which differ from the words
  "black" and "white" only by the upper case; "Schwarze" / "Weisse" would be clearer in German
- welfare: the word "welfare" is "Wohlergehen" (and "welfare gap" "Wohlergehenslücke"), but "welfare weight" is
  "Wohlfahrtsgewicht" and "deadweight loss" and the formula of the "avoided welfare loss" use "Wohlfahrtsverlust"
- zh "gross domestic product" is "国内生产毛额" (the term of Taiwan), because "GDP" has "国内生产总值"; zh "positive"
  is "阳性" (a test result), also for its use in `psychology.json`; zh "added" has "增加" and the word "increase"
  "提高"
- the German name of a problem reason is a compound for a one-noun problem ("Armutsursache") and a genitive for the
  others ("Ursache der Marktmacht")

### English texts and objects of the solutions that the translation found wrong

found by the agents of wave T3 (log `docs/llm/dev-log/2026-12-11_data_translation_T3.md`) and translated as written:
- the description of a word comes from a file of another meaning than its use in the solutions: "salt" (the chemical
  class of `chemistry.json`; table salt), "regular" (polygons of `math.json`; periodic GDP rebasing), "computer" (the
  non-human source of information of `conformity_mri_berns.json`; computer-aided instruction), "liability" (the
  accounting one of `economics.json`; "liability rules"), "feedback" (`engineering.json`; "anonymous feedback"),
  "recall" (`psychology.json`; the recall election), "account" (`accounting.json`; a platform account), "friction"
  (`physics.json`; sharing friction), "cloud" (`meteorology.json`; "sovereign cloud"), "identity" and "sphere"
  (`math.json`; "national identity", "public sphere"), "community" (`biology.json`; "community building"), "step"
  (an input increment; "step-up in basis"), "basis" (of accounting; "step-up in basis"), "state" (the political state;
  "oxidation state" and "state (system)"), "common" (math, "common stock", "common ancestor"), "right" (the direction
  of `solution_prio.json`; the triple "right / to / repair" without name reads wrong), "in" ("in-house")
- descriptions that describe another object: "strong" and "evidence" (variants of `theses_complex_simple.json`),
  "direct" ("base modifier for directional properties" of `fermi_internet_pro_contra.json`)
- two objects of one meaning: "labor" and "labour", "carbon border tariff" and "carbon border adjustment", "open
  standard" and "open standards", "assessment" and "assessments" (zh "评定" and "评估（复数）"), "accuracy nudges" and
  "accuracy prompts", the sources "Kanal & Kornegay 2019" and "Kanal & Kornegay (2019) BEA household production"; a
  plural as a word of its own, e.g. "textbooks", needs a zh name of its own ("教科书（复数）"), so the plural should be
  the "plural" of the singular word
- texts: the "tobacco tax" names the WHO benchmark as a price of three quarters of the retail price (the benchmark is
  a tax share of 75 percent), the url of "Cooper, Craig, Gaynor & Van Reenen 2019" ends with ".", "World Bank (2012)
  How do we manage revisions to GDP" misses the "?", the word "sanitaire" is French, "antitrust for AI" uses the verb
  "in", "staged deployment" "widened only when it behaves", "data governance" "how it is documented", the
  "digital participation platform" lets citizens "vote on proposals of their government", source names "Author Year"
  next to "Author (Year)", US and UK spelling mixed ("programs", "liberalisation", "judgment", "practising")

### names of the translation of wave T3 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-11_data_translation_T3.md`):
- the solution of a problem takes "gegen", "a", "à", "a" for a harm and "für", "per", "pour", "para" for education,
  health and citizen participation ("Lösung gegen Armut", "Lösung für die Bildung"), unlike the reasons ("Armutsursache")
- a zh plural of its own: "（复数）" (education: assessments, bicycles, libraries, textbooks) next to "各…" (各个市场,
  各种方法, 各项研究, 各项计算, 各类系统, 各类模型); de "Register (Mehrzahl)" for "registers"
- "genuine progress indicator" is ar "مؤشر التقدم الأصيل", because the acronym "GPI" has the established
  "مؤشر التقدم الحقيقي"; the acronym could keep "GPI" as "GDP" does
- the EU titles of the source "EU 2024" and the UN titles of "UN Statistical Commission 2025" are written from memory
- source descriptions that are only a citation stay in English (as in T2), but the health agent translated the titles
  of its 17 sources

### English texts and objects of wave T4 that the translation found wrong

found by the agents of wave T4 (log `docs/llm/dev-log/2026-12-13_data_translation_T4.md`) and translated as written:
- one English word with two meanings, so the description of the last declaration fits only one use: "cell" (a
  calculator table cell, with the living cell of `biology.json`), "origin" (the country of origin of
  `cbam_calculator.json`, with the coordinate origin of `conformity_mri_berns.json`), "post" ("after" in
  `conformity_mri_berns.json`, a forum post in the forum files), "interaction" (the ANOVA effect) and "page" (a
  journal page number) for their table editor use in `editor_views.json`
- two spellings as two objects: "polarisation" (`theses_complex_simple.json`) and "polarization" (`populism.json`),
  "life cycle" (the PV files) and "lifecycle" (`problem_proprietary_software_solutions.json`)
- grammar: "calculator row group" ("a row has with filters"), "calculator copy" (the number of the verbs),
  "calculator repeat" ("the phrases that is a the item phrase"), "calculator alternative order" ("the operand
  prior"), "main column (system)" and "minor column (system)" (without "is"), "csv (system)" ("written once per
  phrases"), "csv kind" ("is a it"), "example zinc coating" ("zinc is no CBAM good"), the source "GLEC Framework"
  ("an order of magnitude after it")
- facts: the UPC "is an EAN with a leading zero" (`unique_keys.json`; the EAN is the UPC with a leading zero), the
  source "Tsfati misinformation review 2023" cites Ognyanova et al., the doi of "Nieuwenhuis inequality trust 2017" is
  of 2018, "zeit.de zukunftcom post 2026-06-20" says 19 June 2026, "Die Zeit" keeps the Wikipedia markers "[3][4]",
  "total exposure hours formula" describes a person while its triple counts the hours of the overstimulated mouse,
  "Hall-Heroult" without the accent of Héroult, "tonne CO2e" in a CBAM source next to "CO2-eq" in the rest of the file
- structure: "calculator colour" is the only calculator keyword triple without a code id; "mean disparity angle" is
  "kind of" "same" and "run trial count" is "kind of" "stimulus"; "smoothing kernel" writes "full width" for FWHM;
  "social conformity neurobiological mental rotation study" leaves out the "independence" of its "to"; the word
  "Fermi" is described as the estimation problem

### names of the translation of wave T4 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-13_data_translation_T4.md`):
- the coined "process catch": de "geführte Erfassung", it "acquisizione guidata", fr "saisie guidée", es "captura
  guiada", zh "引导式录入", ar "الإدخال الموجَّه"
- CBAM is fr "MACF" and es "MAFC" in the names of `cbam_calculator.json`, as wave T2 translated the word "CBAM"
- the 12 words of `editor_views.json` that the keywords are built from keep their English name (decision 4 of T4)
- "version" zh 版本 and "edition" zh 版次; ar "نسخة" for "version", because إصدار is "publication"; zh "rotate"
  转动 next to "rotation" 旋转
- de "Wien (Stadt)", because "Wien" is the physicist of `physics.json`; the 17 countries of
  `pv_yield_by_country.json` have their first translations there, before the later wave of `country-ISO-3166.json`
- de "Fehler (Urteil)" for "error", "Schädigung" for "harm", "Evidenzgrad" for "grade", "Ursache (Kausalität)" for
  "cause"; the source name "Berns paper" is translated as a description ("Artikel von Berns")
- the zh plural with "（复数）": "groups" 组（复数）, "formats" 格式（复数）

### English texts and objects of wave T5 that the translation found wrong

found by the agents of wave T5 and translated as written (log `docs/llm/dev-log/2026-12-13_data_translation_T5.md`):
- `npp_ch_vote.json`: the word "cluster" has only the description of the MRI study (`conformity_mri_berns.json`),
  while the file means the cluster risk; the "BAK base case" description says "the word" of a triple; "new NPP input
  capacity", "new NPP input system cost" and "new NPP input security value" are named input but are "from" "new NPP
  assumptions"; the "net zero argument label" "Net zero is reachable without" ends without its object; the "new NPP
  sensitivity hint" says "as set on the left", which is the right side of an Arabic page
- `zh_city.json` declares "full‑time" and "full‑time equivalent" with a non-breaking hyphen (U+2011), a second object
  next to "full-time" and "full-time equivalent" of `npp_ch_vote.json`
- `pv_lifetime_balance.json`: the word "discharge" has only the description of `geology.json` (a flow rate), while
  the file means the discharge of a battery; "PV installation rows production emissions" points to "embodied
  emission"
- `portfolio_split_calculator.json`: the word "split" has only the description of the MRI study; the "child
  portfolio" description says "every child portfolio is a child portfolio"
- `share_buy_sell_abb.json`: "net debt to EBITA" is modelled as EBITA per net debt, the inverse ratio, as its
  description says; "third quarter" is the same concept as the word "Q3" of `cbam_calculator.json`
- the words "VAT" and "GLP" are the acronyms of `ahv_vat_vote.json` and the Alpha-3 codes of the Vatican and
  Guadeloupe in `country-ISO-3166.json`, so they keep their English name in every language (decision 7 of T5); a
  qualifier triple per meaning (the json_structure rule for an ambiguous symbol) would let the tax take MWST, IVA,
  TVA and the party PVL, but adds objects and shifts ids
- more words with two meanings, whose one translation fits only one of them: "generation" is the electricity
  generation of `npp_ch_vote.json` (Erzeugung, 发电) and the age generation of `ahv_vat_vote.json`; "share" is the
  portion of `solution_prio.json` (Anteil, quota, quote-part) and the stock of `share_buy_sell_abb.json`, so the
  generated names of "free cash flow per share" and "net debt per share" say portion; "child" of `base_phrases.json`
  (bambino, niño, 儿童) next to the heirs of `portfolio_split_calculator.json` (figlio, hijo, 子女)
- `npp_ch_vote.json`: the description of "other system cost" leaves open whether "whose curtailed energy" is the
  overbuild or the alternative; the url of the BAK source contains "ecnoomiesuisse"; the end of the ZHAW source
  description ("whose jobs the scenarios lose by the end of the building programme in 2030") is ambiguous
- `pv_lifetime_balance.json`: the description of the source "Orientation yield table, 30° tilt ..." says "with 30
  degree tilt at 30 degree tilt"
- `portfolio_split_calculator.json`: the "portfolio split inputs import hint" says "Import the portfolio of the Spot
  rates"; the lot size of the JPY cash is 0.01 without source, while the SIX ISO 4217 source gives JPY 0 decimals
- `ahv_vat_vote.json`: the expenditure hint says the 53 billion CHF of 2025 are "including the pay-as-you-go
  surplus of 1.8 billion"; the description of the source "BFS household scenarios 2025-2055" has the German word
  "knapp" ("knapp 4.5 million in ten years", meant: just under); the source "BSV vote page 13th AHV pension" writes
  "AHV2030", the rest of the file "AHV 2030"
- `share_buy_sell_abb.json`: the buy and sell verdict labels say the share trades "{result:upside:0} % below its
  target", while the upside is measured from the price (with 30 % upside the price is about 23 % below the target);
  the label of the free cash flow growth says "over the next ten years", while the length of this stage is an input;
  the order book argument says the revenue of 2027 is in the books "before it is sold"; the description of the "free
  cash flow per share formula" lacks a verb ("..., times the exchange rate CHF per share"); the source of the Swiss
  franc rate of Trading Economics links the page of Liechtenstein

### names of the translation of wave T5 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-13_data_translation_T5.md`):
- the NPP calculator: NPP is de "KKW" and the full noun in the other languages; verdict is de "Fazit"; "with" and
  "without" of the scenarios are "mit (Szenario)", "con (scenario)", "avec (scénario)", "con (escenario)",
  "有（情景）", "مع (سيناريو)"; zh writes the large numbers in 亿; zh "赞成结论" and "反对结论" for the verdicts yes and
  no; ETH is it "PF" and fr "EPF" in texts
- the AHV calculator: es takes the French and Italian acronyms of the Swiss institutions and parties, zh and ar the
  German ones
- the ABB share calculator: P/E is de "KGV (Kennzahl)" and fr, es "PER (ratio)", because "KGV" is a test formula and
  "PER" the code of Peru; the texts of "EV" add the English term in brackets, e.g. "Unternehmenswert (Enterprise
  Value)", which the English text does not have
- the PV lifetime balance: "embodied" is de "grau (Ökobilanz)", it "grigio (LCA)", fr "gris (ACV)"
- the portfolio split: "holding" is "Depotposition", "posizione in portafoglio", "position en portefeuille",
  "posición en cartera"; the bond is fr "obligation (finance)", while the plain word "bond" takes the general meaning
  (Bindung, legame, lien, vínculo, 纽带, رابطة)
- the keyword parts of the calculator names differ slightly between the files: "section" zh 部分 (NPP) and 分区
  (portfolio split), "row groups" ar with and without article, "detail tables" ar جداول تفصيلية and جداول التفاصيل,
  "filter" ar مرشّح (PV lifetime) and تصفية (portfolio split); the calculator names translate the keyword parts (e.g.
  "read only" Schreibschutz), while the keyword triples of `calculator_keywords.json` keep their English names
  (decision 1 of T4)
- the AHV calculator: the zh "wage" is 劳动报酬 in "field wage" and 工资 in the input name; the texts write UVEK as
  DATEC and DETEC and "Art. 71a EnG" as "art. 71a LEne" in it and fr (also in the NPP sources)
- the ABB share calculator: "field price" is de "Feld Preis" and fr "champ prix" (the word "price"), while the input
  is "Eingabe Kurs" and "saisie cours"; "dividend" is zh 股息 and ar توزيعات الأرباح in the compounds and 红利 and عائد
  موزع as the word of `start_page/problem_global_warming.json`; the zh and ar texts of the "portfolio argument" write
  "Mitsubishi Electric" in Latin letters, the word and the sources 三菱电机 and ميتسوبيشي إلكتريك
- the placeholders of a triple without explicit name take its generated name in the language, which reads oddly,
  e.g. zh "{result:边际 属于 安全（免受伤害）:0}" for "margin of safety"; the page never shows it

### English texts and objects of wave T6 that the translation found wrong

found by the agents of wave T6 and translated as written (log `docs/llm/dev-log/2026-12-14_data_translation_T6.md`):
- the loss and gain calculators give the world GDP of the IMF (110.05 trillion) with the unit EUR, while the IMF World
  Economic Outlook gives it in USD (110,047 billion USD), e.g. "populism loss assumption world GDP hint" and "research
  gain for poverty assumption loss hint"; the same point as the calc validation of `pending_data.md` ("divides EUR
  costs ... by the world GDP in USD labelled EUR")
- `populism_loss.json`: "populism loss GDP share" starts like "populism loss total share" ("the populism loss as share
  of the world GDP"), but is only the part of the lower growth; the growth gap hint and its value say the OLS sample is
  "60 countries since 1945", while the "more" text and the growth gap note say the leaders are identified from 1900
- `populism_gain.json`: the "row potential gain hint" says "4 in the start page table", every other text 5.86; the
  "assumption potential loss hint" says "3.6 % of the world GDP of 110 trillion EUR", which is about 3.96 and not the
  5.86 of the table (the value description uses 5.321 %)
- `global_warming_gain.json`: the description of the base phrase calls the gain "the share of its potential loss that
  the solution avoids", which is the loss reduction, while the gain is an amount in trillion EUR; "global carbon price
  coverage" has the apposition "a carbon tax or an emissions trading system" at the wrong place; the value
  description says a loss reduction of 72.73 percent, while the calc validation gives 0.7274 (0.71 + 0.29 × 0.06)
- `health_gain.json`: the "input avoidable share hint" says "are used more closely" (meant: followed more closely);
  the file repeats the triple "reduction potential" of `start_page/problem_global_warming.json` with its description
  of a greenhouse gas reduction in Gt CO2-eq, while the health gain uses it for a health reduction
- `health_loss.json`: the "note model limits" calls the labour income share "the marginal product of labour of a
  production function with constant shares" (it is the output elasticity); the "more" text says the share "was
  52.3 % in 2024", while the ILO gives it for 2022 and estimates the same level for 2023 and 2024
- `market_power_loss.json`: the description "the potential loss of market power" reads as losing market power; the
  "more" text "the price is then the markup divided by the base markup minus one above the price without market
  power" is garbled; the "row share hint" says "the square of the price above the level" for the square of the price
  distortion
- `poverty_loss.json`: the "more" text and the "input income hint" give the 311 billion as USD, while the source gives
  international dollars at the prices of 2021 (purchasing power parity), as the model limits note says
- `wealth_concentration_gain.json`: the "Gini reduction formula" and the "row Gini reduction hint" say the payout
  lowers the Gini index "by the tax rate", while the expression lowers it in proportion to the rate (rate × Gini)
- `climate_change_costs.json`: the "assumption GDP growth tag" says "assumed 0.4", which is the confidence and not the
  growth of 2 %; the "rows cost label" and the "row annual cost label" both say "Cost of climate change"; the
  "total climate change cost formula", the "climate change cost present value formula" and the "cumulative world GDP
  formula" say "over the period by Simpson's rule over the period"; the three "damage share at period ... formula"
  say "the square of the warming divided by the reference warming" for (warming / reference warming)²
- `fx_rate_convention.json`: the upper case word "Sterling" is a second object next to "sterling" and "Pound
  (sterling)" of `currencies.json`; "Sterling as major currency" and the priority value probably mean "Pound
  (sterling)"

### names of the translation of wave T6 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-14_data_translation_T6.md`):
- the gain pattern "<measure> gain for <problem>" of the brief has no article, which reads stiffly in it, fr, es and
  ar (e.g. "gain par recherche pour pauvreté", "كسب ضرائب في صحة"); `populism_gain.json` adds the article in it, fr
  and es ("pour le populisme") and `poverty_gain.json` in ar, so the gain files differ
- the part names repeat the base name and get long (de up to about 110 characters) and double a word: "rows loss" de
  "Zeilen Verlust des Verlusts durch …", zh "…损失损失行" or "…的损失行"; "rows gain" zh 增益行, 增益行组 and 的增益行组
  differ between the gain files; zh writes "rows" 行组 where "row" and "rows" would give one name
- "row per year" and "headline per year" are de "Jahreswert" (poverty and populism loss) and "pro Jahr" (market power
  and wealth concentration loss), with other words in it, fr, es and zh too; "<base> per year" is es "al año" and
  "por año", and zh and ar differ per file
- "calculator measure" was aligned by the lead to de Messgrösse, it grandezza, fr grandeur, es magnitud, zh 度量, ar
  مقياس (the agents had chosen Kennzahl, metrica, Massnahme, 指标 and 衡量指标 too); "global warming cost calculator
  loss" of `climate_change_costs.json` is the same structure with another English name
- "health loss" is named after its cause: de "Verlust durch Krankheit", it "perdita da malattia", fr "perte due à la
  maladie", es "pérdida por enfermedad", zh "疾病损失", ar "خسارة بسبب المرض"; the start page phrase "ill health" (de
  "schlechte Gesundheit") would be closer to the English, but longer in every part
- `climate_change_costs.json`: the bare word "headline" is it "titolo principale", fr "titre principal", es "titular
  principal", zh "主标题", because "titolo", "titre" and "标题" are "title" and "titular" is "owner"; "overshoot" is de
  "vorübergehende Überschreitung", fr "dépassement temporaire", es "rebasamiento temporal", ar "تجاوز مؤقت", because
  the plain words are "overrun"; "calculator headline" keeps its English name as a proposed calculator keyword; "rows
  cost" is de "Zeilen Kosten der Kosten des Klimawandels"; "note period total" is de "Anmerkung Periodensumme" after
  its phrase "period sum"; "detail tables" is fr "tableaux de détail" (the table of the brief), while `npp_ch_vote.json`
  writes "tableaux détaillés"
- "Gini excess" is fr "excès de Gini" in `wealth_concentration_loss.json` and "excédent de Gini" in
  `wealth_concentration_gain.json`
- `global_warming_gain.json`: "reach" is it "portata", because "copertura" is the coverage of the same calculator; the
  Arabic name of "global warming" without article (احترار عالمي) makes every Arabic part name stiff
- `fx_rate_convention.json`: fr and es use the words of the currency market (devise, divisa) instead of monnaie and
  moneda of the word "currency"; "quotation" is de "Quotierung", it "quotazione di un prezzo", because the plain
  words are the word "quote"; "pair" is de "Paar (zwei Dinge)" and es "par (dos cosas)"; "pip" is zh "外汇点"; the upper
  case "Sterling" is "britisches Pfund", zh "英国英镑", because "Pfund Sterling" and its translations are taken
- `populism_loss.json`: de "regierter Anteil", "Niveaulücke" and "Klimareduktion" are literal; "aid cut" is de
  "Hilfskürzung" and not built from the word "aid" (de "Beihilfe", state aid)
- `health_gain.json`: "barrier" is zh 壁垒, because 障碍 is "disorder"
- "time share" is fr "part temporelle", es "cuota temporal" in `poverty_gain.json` and "part de temps", "cuota de
  tiempo" in `wealth_concentration_gain.json`
- `wealth_concentration_loss.json`: de "Wachstumsbremse", zh "基尼超额"; it keeps the Swiss thousands separator
  ("110'047") in de, it and fr like decision 4 of T5, while `market_power_loss.json` writes "110.047" and "110 047"
- zh and ar write EUR as the code in most files, but 欧元 and يورو in `health_gain.json` and `poverty_gain.json`

### English texts and objects of wave T7 that the translation found wrong

found by the agents of wave T7 and translated as written (log `docs/llm/dev-log/2026-12-14_data_translation_T7.md`):
- the gain files repeat the triples "reduction potential" and "fulfillment probability" of
  `start_page/problem_global_warming.json` with their descriptions of the climate criteria (Gt CO2-eq per year), while
  they use them for the reduction potential of their measure: `education_gain.json`, `black_box_ai_gain.json` and
  `health_gain.json` of T6
- the loss texts say "the potential loss of <problem>" (e.g. "of education", "of proprietary software"), which reads
  as a loss of the problem itself; the translations name the loss by its cause, as the base names do
- `education_loss.json`: "education loss more" writes "ten year olds" without hyphens; the "note other estimates" has
  the label "Why the start page number is a lower bound" and points to "education loss lifetime earnings"
- `education_gain.json`: the label of the "note learning poverty" says "Why 5 percent", while the note explains the
  10 % loss reduction of the start page
- `biased_information_loss.json`: the "note waste share" says that the calculator assumes about half of the 21.9 %,
  "11.4 %", and that the whole 21.9 % would give about 0.87 trillion EUR, while the default is the whole 0.219 (the
  value, the input hint and the calc validation with 0.867611) and half of 21.9 % is 10.95 %
- `biased_information_gain.json`: the "note literature" says that the Delphi method reduces "the decisions taken on
  biased information by 15 %", while the 15 % is the loss reduction
- `disinformation_loss.json`: the "input spending share tag" says "measured 31.8-41.3 %", the 2023 averages of the
  IMF Fiscal Monitor April 2023, while the hint and the "more" text give the values of October 2025 (40.8, 32.0 and
  17.9 %), and no placeholder cites the April 2023 source; "public transport projects" means the transport
  infrastructure projects of Flyvbjerg
- `disinformation_gain.json`: the "note today" gives about 0.006 trillion EUR per year, while 1.78 × 0.5 × 0.4 ×
  0.08 is about 0.028; the "input fulfillment probability hint" explains the coverage of the European Union by the
  threshold of 45 million users; the source "Digital Services Act (EU) 2022/2065" writes "For" upper case and leaves
  out the end of the official title
- `gdp_mismeasurement_loss.json`: the "note depletion share" says "almost seven times the number of the start page",
  while 1.52 % of 110.05 is 1.68 trillion EUR, about six times the 0.28
- `gdp_mismeasurement_gain.json`: the "input coverage share hint" says "the world GDP whose official statistics
  publish" for the GDP of the countries whose statistics publish the gross domestic usage; the "note model limits"
  calls the loss the steering error of the missed growth only, while the "more" text builds it from the unpaid care
  work, the free goods and the natural capital
- `black_box_ai_loss.json`: the "note model limits" says "the AI used in the open" (openly used or open source AI);
  the source "ILO (2024) World Employment and Social Outlook September 2024 Update" is a second object next to "ILO
  (2024) World Employment and Social Outlook: September 2024 Update" of `health_loss.json`
- `black_box_ai_gain.json`: the "more" text says that 66 % "rely on" the AI output, the source "have relied"
- `citizen_participation_loss.json`: the description of the triple "citizen participation" ("the missing overview of
  the solidarity effects of an initiative ... (concept paper section 10)") does not describe the citizen
  participation; the "note model limits" says that the lost value share has no source, while the input hint takes
  the 24 % of Olken (2007)
- `citizen_participation_gain.json`: the preset labels put the loss reduction in brackets after the usage ("Usage as
  on LiquidFeedback (7.5 %)" with a usage of 15 %); the headline hint gives 0.018 and the "note evidence" 0.02
  trillion EUR for the same case
- `proprietary_software_loss.json`: the "row per year hint" says "the locked spending times the price premium", while
  its example "0.1 = 110.05 times 0.09 %" is the world GDP times the share; the "more" text migrates "the trained
  staff"

### names of the translation of wave T7 to review

chosen by the agents to avoid a clash or deliberately and correct by the check, but a native speaker may prefer
another name (log `docs/llm/dev-log/2026-12-14_data_translation_T7.md`):
- the two loss bases that name the lack: "education loss" de "Verlust durch Bildungsmangel", it "perdita da carenza
  di istruzione", zh "教育不足损失" and "citizen participation loss" de "Verlust durch fehlende Bürgerbeteiligung",
  it "perdita da mancata partecipazione dei cittadini", zh "公民参与不足损失", while the gain files name the problem
  (Bildung, Bürgerbeteiligung)
- the gain bases without article in it, fr, es and ar as in T6, e.g. ar "كسب إنفاق في تعليم"
- the measure's loss reduction: "Delphi method loss reduction" is de "Verlustreduktion der Delphi-Methode", it
  "riduzione della perdita del metodo Delphi", fr "réduction de la perte de la méthode Delphi" (the pattern of the
  one-click hide of T6) and "fluid democracy loss reduction" fr "réduction de la perte grâce à la démocratie fluide",
  because the pattern of the market share tax ("durch die", "par la") is the name of the formulas "loss reduction by
  the Delphi method" and "loss reduction by fluid democracy" of the start page
- "reach" has two words in it, zh and ar in `biased_information_gain.json` and `citizen_participation_gain.json`: the
  measure "portata", "实施范围", "نطاق تطبيق" (as the market share tax) and the input reach "copertura", "覆盖面",
  "مدى الوصول" (as the table of T6)
- "spending" is it "spesa", es "gasto" in the names and texts of the T7 files, while the word "spending" of
  `solution_prio.json` is "esborso", "desembolso", which `proprietary_software_loss.json` keeps in "esborso per
  software" of the existing phrase "software spending"
- "frontier" is de "Grenzlinie", it "linea di confine", fr "ligne de démarcation", es "línea divisoria", zh "分界线",
  ar "خط فاصل", because the plain words are the word "border"; "AI frontier" de "Leistungsgrenze der KI", zh
  "人工智能能力边界"
- "X GDP share" of `gdp_mismeasurement_loss.json` repeats GDP in it and zh ("quota di PIL della perdita da
  misurazione errata del PIL"); zh "rows gain" repeats 增益 in `proprietary_software_gain.json` ("…的增益增益行")
- the Digital Services Act is it "legge sui servizi digitali" in the texts (the name of an earlier wave) and
  "regolamento sui servizi digitali" in the official title of its source
- new terms of the calculators: de "Diskursanteil", "Entscheidungsschaden", "fehlallokiert", "gebundene Ausgaben",
  "Erwerbsleben", "unsichtbarer Anteil", "Anteil der einseitig begründeten Ausgaben" (long), "Anteil ausserhalb der
  Leistungsgrenze des Verlusts durch Blackbox-KI" (genitive chain); it "quota rilevata", "redditi nell'arco della
  vita", "evidenze"; fr "part sous verrouillage", "dépenses captives", "quote-part captée", "données probantes"; es
  "cuota de dependencia", "desembolso cautivo", "gasto influido", "daño decisional"; zh "受影响支出", "捕捉份额",
  "隐性份额", "价值流失份额", "工作年限"; ar "الحصة المرصودة", "المخصص خطأً", "الدخل مدى الحياة"

### English texts and objects of wave T8 that the translation found wrong

found by the agents of wave T8 and translated as written (log `docs/llm/dev-log/2026-12-14_data_translation_T8.md`):
- one object with two meanings: the word "cell" has its home in `calculator_keywords.json` (the spreadsheet keyword,
  "cell" in every language), so the biological cell of `biology.json` and `chemistry.json` is the same object and its
  biology description is never translated; the word "B" of `math.json` has only the description "evidence grade B:
  mixed evidence" of `start_page/theses_complex_simple.json`; the word "post" has the description "after the primary
  analysis" of "post hoc", is the prefix of "post-traumatic" and the forum post of `forum_outreach_estimate.json`
  and `forum_reaction_estimate.json` (translated as the prefix); the word "field" of `physics.json` has the
  description "magnetic field strength of the MRI scanner"; the word "z" of `math.json` is the "z stereotactic
  coordinate" of brain imaging
- two objects of one concept: "mortality rate" (`sociology.json`) and "death rate" (`biology.json`) both have the
  wikidata Q58702; "insolation" (`meteorology.json`) has the description and the ref of "solar irradiance"; "energy
  stored in capacitor" (`physics.json`) and "energy stored in a capacitor" (`engineering.json`) are the same formula
  with the same description; "tensile strength" and "ultimate strength" (`engineering.json`) have the same refs
- 138 triples of the base data have an explicit name that repeats from, verb and to (accounting 88, physics 44,
  meteorology 3, geology 2, math 1, e.g. "accounting is part of social science"), against the rule to omit such a
  name; the agents translated these names (e.g. de "Rechnungswesen ist Teil der Sozialwissenschaft"); without the
  explicit name the name of each language is generated, so removing it removes its translated names too
- a name that does not fit its object: "Bohr radius energy levels" (`physics.json`) gives the energy levels of the
  Bohr model; "sine integral", "cosine integral" and "exponential integral" (`math.json`) are the English names of
  the special functions Si, Ci and Ei, while the formulas are the antiderivatives of sin, cos and e^x (translated by
  their meaning); "Bernoulli's equation" describes Bernoulli's principle (also its ref); "deBroglie" has no space;
  "El Nino-Southern Oscillation" has no tilde
- a description that is wrong: "Pareto efficiency" misses "someone better off without making anyone worse off";
  "gross national product" adds the "factor incomes earned by foreign residents" (earned by the residents abroad);
  "definition of velocity" "the distance covered per unit of time" is speed; "definition of moment magnitude" calls
  the seismic moment "the energy released"; "voltage from electric potential" treats voltage as the potential; the
  "factor of safety" triple divides by the load, its formula by the stress; "standard atmospheric pressure"
  describes the standard sea-level conditions; "extended family" defines a joint family; "drive" and
  "modernization" describe drive theory and modernization theory (their refs); "quadratic" defines the quadratic
  equation, "exponent" the exponentiation, "intercept" a regression line; "perfect square" has the ref Square_number
  while its formula is the square of a binomial; "microorganism" counts a virus; "unconformity" "distorted sediment
  deposition"; "materials engineering" has the refs of materials science (Q228736); "birth rate", "death rate" and
  "population growth rate" are part of physiology; "petty cash" has the description "proxy."; "accounting period",
  "matching principle" and "revenue recognition" are only "accounting method."
- a formula whose parts disagree: "definition of mean" (`math.json`) has the assigned word "x"; the latex of
  "Doppler effect sound" uses other symbols than its expression and text; "average velocity from endpoints" calls
  the final velocity "v_1", the latex "v"
- spelling and grammar: "vapor pressure" "exterted"; "unconscious mind" "conciousness"; "convergent boundary" "two
  tectonic plate"; "cell nucleus" and "mitochondrion" "the cell genetic material" (cell's); "viscosity" "a fluid
  resistance"; "overhead" "vital to to"; "double-entry bookkeeping" "based of"; "thunderstorm" "often produce";
  "gender" "which distinguish"; "signal detection theory" "analyzed"; "id" "psychologist concepts"; "consumer price
  index" "indicates tracking"; "behavioral economics" "discipline of economy"; "social fact" "Emile"; "vapor" and
  "vapour" mixed; thin descriptions e.g. "wind speed" "measure.", "solvency" "financial term", "cementation" "term in
  geology"

### names of the translation of wave T8 to review

doubtful names of wave T8 for a native speaker (log `docs/llm/dev-log/2026-12-14_data_translation_T8.md`):
- textbook terms instead of the literal word: "permutations" de "Variationen", it "disposizioni", es "variaciones";
  "management accounting" de "Controlling"; "abnormal psychology" de "Psychopathologie"; "Hardy-Weinberg principle"
  de "Hardy-Weinberg-Gleichgewicht", zh "哈迪-温伯格定律"; "Gibbs free energy" fr "enthalpie libre"; "economic
  geology" de "Lagerstättenkunde"
- a weaker word because the usual one is taken: "partial" de "teilweise" (de "partiell" is the verb "by parts");
  "reaction" ar "رد فعل"; "tau" de "Kreiskonstante Tau"; "perimeter" de "Umfang einer Figur"; "altitude" de "Höhe
  (Geodäsie)"; "big" de "gross (Big Five)"; "mortality rate" it "indice di mortalità", zh "人口死亡率", ar "نسبة
  الوفيات"; "death rate" zh "死亡率（种群）", ar "معدل الوفاة"; "web" zh "网（交织）"; "magnification" es "aumento
  (óptica)"; "kinetic" ar "حركي (فيزياء)" (kinematic is physics too); the names with a bracket of "consciousness",
  "movement", "network", "social capital", "thought" and "stream"
- single terms: de "Normalform der Geradengleichung" (Hesse), "Faktura", "Lager", "Träger", "Fluss" (flux), "im
  Querschnitt", "transformierend", "Glaube" (belief); fr "aire du disque", "grandissement (formule)", "conseil
  psychologique"; es "cercha", "prueba ácida"; zh "圆周长公式", "复利计息", "根本", "tau", "碱" (alkali), "后" (post),
  "放射性测定的", "天气尺度的", "压高公式", the adjectives with 的; ar "صيغة محيط الدائرة", "عامد", "قصافة", "جساءة",
  "مطيلية", "جملون", "جائز كابولي", "بحر (إنشاءات)", "جاذب مركزي", "استطباق", "ويبر" (as units.json) or "فيبر", the
  layers of the atmosphere ("تروبوسفير" …)
- names of earlier files that block the standard term of a science: "supply" has de "Lieferung", it
  "approvvigionamento", fr "approvisionnement", es "suministro" (economics: Angebot, offerta, offre, oferta);
  "marginal" zh "边缘" (economics 边际); "earnings elasticity" de "Einkommenselastizität" (income elasticity); "tax
  multiplier" es "multiplicador fiscal" (fiscal multiplier); "base currency" zh "基础货币" (monetary base); "dividend"
  zh "红利" (accounting 股利); "awareness" holds the plain terms of consciousness; "energy" zh "能源" (physics 能量)

### the value descriptions without translation

2,213 value descriptions have no translation in de, it, fr, es, zh and ar, so the page shows the English text
("translation missing in a main language" of `docs/json_findings.md`):
- 2,141 of the 13 `start_page/problem_*_solutions.json` (1,254 different texts), mostly the reasons of assumed numbers;
  the texts on the 80 percent range have their translation in the problem and use case files
- 72 of `solution_prio.json` (46), `base_data/GDP.json` (11), `base_data/education.json` (7), `engineering.json` (1) and
  `system_unit_test_data` (7)

### English value descriptions that the translation found wrong

not changed and translated by their meaning; the files are in `start_page` and `use_cases`:
- numbers to check: `problem_poverty.json` uses 700 million people below 2.15 USD, `poverty_loss.json` 811 million below
  3.00 USD; `problem_black_box_ai_reasons.json` Bard "95 of 104" is 91.3 percent, the number is 0.914;
  `pv_yield_by_country.json` NO-0150 "59.8905 N 10.7139 E, 0 m" looks like a point in the Oslofjord;
  `disinformation_gain.json` "at most 8 %" of 5.5 billion, but 450 million are 8.2 %; `pv_lifetime_balance.json` "a factor
  of five" for 37 to 212 kg (5.7); `cbam_calculator.json` unwrought aluminium 2.36 + 8.14 = 10.50, the text says 10.49
- meaning to check: `problem_disinformation.json` 20 percent of the public decisions, `disinformation_loss.json` 20 percent
  of the public discourse; `problem_global_warming.json` describes HTP in two ways (DALY extended by the basic needs or
  the reverse) and has "8 percent leakage" for percentage points; `share_buy_sell_abb.json` compares an EBITDA multiple
  of 11 with an EBITA multiple of 19 and does not say why the assumed dividend growth of 5 % is above the 3.5 % of
  the past; `portfolio_split_calculator.json` "LISP share" (translated as the allotted part, not the stock);
  `problem_proprietary_software_reasons.json` "3.5 times more"; `fx_rate_convention.json` rank 11 of the yen needs also
  the Scandinavian currencies; `problem_market_power_reasons.json` "the author" of a source with two;
  `education_gain.json` "the avoidable reduction"; `pv_lifetime_balance.json` hydropower "mix" of only the storage plants
  and "incl. the imports per hour"
- wording: `ahv_vat_vote.json` "gut 55 billion" (German); `health_gain.json`, `market_power_gain.json` and
  `proprietary_software_gain.json` "110.047109 trillion" without EUR; `problem_wealth_concentration_reasons.json` "0.35
  percentage point"; `pv_yield_by_country.json` and `pv_lifetime_balance.json` "39 degree"; `citizen_participation_gain.json`
  "0.15 of the members"; `problem_biased_information_reasons.json` "95th percentile interval" (95 percent interval)

### terms of the value descriptions to review

doubtful terms for a native speaker:
- "happy time points" is "Happy Time Points" in de and English in the other languages in the shared texts of the use cases,
  while `solution_prio.json` has "zeitgewichtete Glückspunkte" and its translations
- "gain" zh "收益" and "增益", ar "مكسب" and "كسب"; "loss reduction" de "Verlustminderung" and "Verlustreduktion"
- ar "شخص-سنة" (person years), "هامش الربح" (markup), "سيناريو مضاد للواقع" (counterfactual), "انحدار تلوي"
  (meta-regression); zh "论据层面投票" (argument level voting), "三元组" (triple), "合成对照体" (synthetic doppelganger)
- "dread risk", "steering error", "advocacy source", "roll-up", "deal-contingent FX hedge" and "must-run" in all languages

### a placeholder of a text names its phrase in the language of the text

the page fills `{result:<phrase>:<decimals>}` and `{source:<name>}` of a description with the phrase or source that
it finds by the name in the language of the page (`ui_list::calculator_text_value` with `phr_lst->get_by_name`,
`calculator_json.js` `textHtml` with `cellEntry` and `pageSources`), so a translated text names the phrase by its
translation, or by its English name while the phrase has none (decision 2 of
`docs/llm/dev-log/2026-12-13_data_translation_T5.md`); the text breaks without any message when a later wave translates
that phrase or a user renames it: the number of the placeholder is then empty. The page should find the phrase of a
placeholder independent of the language, e.g. by the name of the default language that the api sends next to the
name of the page language, with a test of a German text that names its phrase in English as the positive and an
unknown phrase as the negative. Until then the read-only check `ph_check.php` in the session scratchpad of the
translation waves reports a broken placeholder, and each wave runs it over all files, not only its own; a section of
`docs/json_findings.md` with the placeholders that a page of a language would not find would make the check durable;
wave T6 found the same for `{source:...}`: three sources of earlier waves have translated names, so their
placeholders take the name of the language (decision 6 of `docs/llm/dev-log/2026-12-14_data_translation_T6.md`), and its
`trl_check.py` replaces `ph_check.php`

### pinned views of the start page

gaps of the pinned views (`html_base::start_page`, `config.yaml` startup): the links and the short urls are
written from the config.yaml file by the test run, so a pinned view that an admin changes in the database is
not shown until the file is changed and the tests are run again

### process catch geolocator and refresh

gaps of the geolocator (`system_page::geolocator`): the input is a plain text field without the
postal codes of the cache as datalist, the entered place is not yet saved as a value with the row
phrase of the component (`place of user`), and the next and back links drop it, because only the
refresh button submits the inputs; the refresh button shows the ui message of the component and not
yet the `button refresh label` / `button refresh tooltip` of the question phrase

### unit snapshots of the start page

`views_by_id/start_page/1_start_page.html` and `1_start_page_more.html` are rendered from the factories
(`test_values::solution_prio_rows`, `system_view_ui_tests::assert_views_by_id`) and not from the database like
`1_start_page_details.html`. The factory phrases carry the descriptions of the import and the potential loss of
the first row is a result with the formula "annual damage in money" as tooltip; still missing compared to the
database:
- the ranking numbers are not assumed and have no confidence value, so the cells show "-" with "the source of
  this number is missing" instead of the "a" mark and the cell tooltip e.g. "assumed, confidence 30"
  (`value_list` confidence and quality marks); marking them changes the expected marks of `start_ui_tests` and
  `value_list_ui_tests` too
- the potential gain of the first row is a result without a formula, because the gain of the factories is in
  billion HTP while the formula "avoided potential loss" of the database calculates it in trillion EUR from the
  potential loss and the loss reduction; the gain of the factories needs the unit of the database first
- only the first row is calculated; the other rows are values

### leftovers

1. Climate gas emissions leads the cell. Its value of 2.2 is still the biggest,
while the three cost channels add up to about 1.1. The reasons page lists both kinds side by side.
It is a data decision for you, as noted before.

## settings page

the 'tree' config api (cfg/helper/config_tree::api_json) parses config.yaml on each request; the settings page cache hides this for now, but the parsed tree could be cached like the config values and dropped when config.yaml changes

with CACHE_LOCATION file the config cache file is never dropped by a value change, only by a newer config.yaml (config_numbers::is_file_cache_valid), unlike the database cache (frontend::drop_cached_pages)

the settings tree shows the config.yaml value as "default" behind a value that differs, but after an admin has changed the default in the database the default is the database standard value; the api could send the standard value besides the value of the user, so the tree shows the real default. The confirmation of an admin names the number that the admin has seen, which can be the own overwrite and not the previous default

a boolean setting is shown as true or false and therefore not yet editable on the settings page (web/helper/config_tree::is_editable); it needs a true / false selector that saves 1 or 0. A number without a database value cannot be added on the settings page like a text without one (cfg/helper/config_tree::is_addable). The confirmation of a first saved text names an empty previous value as "(from )". After a save the page shows the whole tree, so the search and the scope of the page could be kept as '9'-prefixed back vars

## security

all api call should include the user session key
and all backend calls should include a sequence id
if a backend call breaks the sequence id the session is set to invalid and a new login is required

## pinned views

for the pinned views in the frontend offer to use the view name and a phrase name instead of a fixed url so that a re-pin of the phrase does not break the link

## frontend rules

html_base::span() adds data-toggle="tooltip" to each span with a title, which no script reads and which docs/llm/frontend.md forbids for a web renderer; html_base::with_title() is the span without it, used so far only by the settings tree. Removing the attribute from span() changes about 188 snapshots, so it needs one run with AUTO_UPDATE_TEST_FILES and the review of the rewritten files

## tests

add to the json_validation test a check for which words, triples, verb, formula or type objects a description is missing

add a write workflow test for the formula add from a word page: the confirmed add must also write the formula link to the phrase of the '7'-prefixed link vars (frontend::add_link_of_new), which the unit tests cannot check because they never write the formula

## data cleanup for final database setup

sort the views and components so that the most often used are in groups on the to

assign all values assigned to a symbol to the main word or triple but in the default view of the symbol show tha values and formula of the linked main word. E.g. move all values from EUR to Euro but still show the Euro values in the EUR page

if a value of a phrase is shown that has a symbol use the shortest symbol that is unique for the page. E.g. if values in Euro are shown use € instead of Euro

check the words that a later file uses with another meaning than their home file (the first imported, which has the only description); if both meanings are needed, give the second one its own triple, e.g. "physical power" (power of physics), and use it in the later file:
- `x`: the symbol of a factor (`scaling.json`) and a stereotactic coordinate next to `y` (`math.json`, `conformity_mri_berns.json`)
- `power`: the energy per time in watt (`solution_prio.json`, also `math.json`, `physics.json`) and the result of raising a number to an exponent (`math_propagation_of_uncertainty.json`)
- `factor`: how many times bigger one number is (`scaling.json`) and a circumstance that contributes to a result (`zurich_htp_impact.json`)
- `adaptation`: the change of how people live and build for a changed climate (`problem_global_warming_reasons.json`) and a trait that increases the fitness of an organism (`biology.json`)
- `trial`: a test of the performance or the effect of something (`solution_prio.json`) and a single presentation and judgment cycle of a task (`accounting.json`, `conformity_mri_berns.json`)
- `measurement`: finding the size of a quantity by a unit (`solution_prio.json`) and running a study to estimate a factor (`fermi_internet_pro_contra.json`)
- `self-consumption share`: the use at the time of the production (`pv_yield.json`) and the use on site directly or via the battery (`pv_lifetime_balance.json`)
- `duration`: the average length of time a health condition lasts (`health.json`) and any length of time, e.g. in the triple `duration unit` of the use cases (`pv_lifetime_balance.json`, `ahv_vat_vote.json`, `share_buy_sell_abb.json`)

the phrase type "measure type" (code id "measure") has been renamed to "measure unit" (code id "measure_unit") in phrase_types.csv and the code; a database created before the rename still carries the old code id in the phrase_types table, so the update process of the code link tables (see the TODO in cfg/phrase/phrase_types.php) must rename it before the next production upgrade

## math functions of a symbol

`integral`, `lim`, `d` and `C` describe a law with symbols; they stay missing in calc_internal, because a calculation with the numbers of a single value would give a wrong number

## list functions

wrong number:
- `formula_calc::is_list_argument` and `LIST_ARGUMENT_START` in `calculator_json.js` also read the brackets inside a quoted phrase name, so in `sum("Bern (city)";"b")` the operand "b" is one value instead of its list: remove the quoted names before the check
- `formula_calc::list_values` and `listEntries` in `calculator_json.js` and `formula_editor.js` keep a value without a number, which counts as 0, whereas `formula::fill_list_element_group` skips it: add the same check
- the page calculates a list only with the values of the page and the backend with all values of the database, so a list that is not complete on the page gives another number, which replaces the stored one on the page
- `sum` also adds a value without a year to the values of the years, e.g. the inhabitants of Switzerland: a total counts twice under the rule that a list has all matching values

failed calculation:
- the early return of `formula::to_num_new` for a list function with a calculated argument keeps the stored result, but a failed calculation should overwrite it with nothing (`docs/json_structure.md`)
- `formula::fill_list_element_group` adds no message for a list without a value or with a formula as the operand, so the user is not told why there is no number

limits of the phrase list load:
- the limit of `load_by_phr_lst` cuts a list silently except in the list functions, also for the `phrase_data` export with 2000 and the related values with 1000 rows
- the query has no `ORDER BY`, so a later page can repeat or miss a row
- a list function refuses a list of exactly 2000 values as too long, because it looks the same as a cut list

code:
- `LIST_EXCLUDED` repeats the phrase names of `words::LIST_FUNCTION_EXCLUDED` in `calculator_json.js` and `formula_editor.js`, and no test compares them
- `LIST_ARGUMENTS_PLAIN` in `calculator_json.js` repeats the pattern of `arithmetic::list_args_are_plain`, and no test compares them
- the comments in `phrase_data.php`, `update_put.php`, `phrase_data_walks.php` and `url_var.php` use the example id -2757, whereas `pv` redirects to -2758: check them after the next id shift
- the `use` line of `sql_db` in `formula.php` is out of order

## slow diff of a large file

a difference in a large csv file takes minutes: a test run needed 149 seconds (546 s to 695 s of the run) to report the difference of `unit/result/list.csv` with 152 KB. A matching file is fast, because the check itself is a plain string compare, so the delay only shows if there are differences. The time is booked as `test diff` in the time report.

cause, in the path `test_base::assert` → `library::diff_msg` → `str_diff` → `str_diff_list`:
- a csv is of the type `STR_TYPE_CODE`, so `str_split_for_humans` splits the file into one part per char, 152'297 parts for this file
- for each char that differs, `str_diff_list_next_array_match` searches the next 8 matching chars (`STR_DIFF_MATCH_LEN`) up to the end of the text, so if the end has changed too, nothing matches and each char costs a full scan: the time grows with about the square of the size
- the message stops at about 100 chars (`STR_DIFF_MSG_LEN`), so almost all of the diff is calculated and dropped, e.g. "and 243374 more" in the message

measured without database by calling `diff_msg` with parts of the file, with the first 20 % matching and all digits of the rest changed:

| text size | time |
| ---: | ---: |
| 2'500 chars | 3.05 s |
| 5'000 chars | 8.40 s |
| 10'000 chars | 28.21 s |
| 20'000 chars | 62.87 s |
| 40'000 chars | not finished in the about 20 s left of a 110 s limit |
| 152'000 chars | not finished in a 280 s run over all sizes up to this one |

the time depends on how much of the text no longer matches: the old and the new version of the file from git with 152 KB, which are mostly the same, needed 0.72 s

possible fixes:
1. `test_db_load::csv_check_of_class` compares a large csv line by line and reports the changed rows with `array_diff` like `csv_leftover_check`, which should need well under a second and is easier to read than e.g. `30407//+f4-//`; this is the recommended fix, but it covers only the csv files
2. `str_diff_list` stops when the message has enough differences, for the large html and text snapshots; the count of "and N more" is then no longer available
3. limit the search of `str_diff_list_next_array_match`: a small change, but the diff of moved text gets less exact

## use case

the PV calculator page (pv_lifetime_balance.json) recalculates in the browser only what its formulas calculate, so the input cases of system_views_read_tests::run_pv_lifetime_balance_cases still differ from the sample (pv_lifetime_balance_diff_high.md, _low.md):
- the reference yield of 976 and the reference lifetime of 30 years are also numbers in the formula "PV embodied intensity formula": give them their own phrases, so that they are values with a source

differences of the PV calculator page to its sample that no `pv_lifetime_balance_diff*.md` report shows, because no input case reaches them:
- the sample always shows the lifetime column in tonnes, whereas the generated page switches to tonnes only from 10'000 kg, so small values entered by hand can show different units
- `calculator.js` of the server page does not update the numbers in a row sub text when an input changes, whereas `calculator_json.js` and the sample do
- the sample no longer shows the midpoint of 350–440 in the option of the production mix, so the midpoint is only in the description of the value in `pv_lifetime_balance.json`

a source number of a calculator field hint is always shown in the style of a source number (`<span class="ref">`):
- `ui_list::calculator_hint` appends the source number of the field value as plain text, whereas
  `ui_list::calculator_text` writes the number of a `{source:…}` placeholder in the ref span; e.g. on the NPP vote page
  (`npp_ch_vote.html`) the hint of "Grid, metering and levies per kWh" shows `[6]` in the ref span and the hint of
  "Energy tariff 2050 without new plants" shows `[6]` as plain text
- improve the check: `html_page_diff` compares only the text of a hint and the hand made sample writes every source
  number as plain text, so no `*_diff.md` report shows a source number without its style; add a check that reports
  every source number of a generated use case page outside the ref span (e.g. in `coding_rule_tests`, like
  `html_no_empty_link_tests`)

PV in Switzerland

add a quick value change modal box to change just the value

if the value if updated use the frontend cache to update the results within the frontend cache and report the result updates to the backend

the html page cache (db_cache_page) is dropped only after a data change (frontend::drop_cached_pages), so after a code change of a renderer a page cached before the change is still served until a data change or `nc=1` bypasses it; add the program version (version.txt) to the cache key or drop all cached pages when the frontend starts with a new version, so that a deployment never shows a stale page

the resultList, the valueList, the phraseList and the phraseData api messages are cached in db_cache_page (db_cache_page::api_key, json_by_key, save_json) and dropped with the html pages of the user, but a result that the batch job recalculates or a value, word or triple written via the api of another client or an import drops nothing, so it is renewed only after CACHE_MAX_AGE (by decision); each phraseList search pattern (kp) is its own cache row; the api has no `nc=1` bypass, the pod switch is the html page switch (config_numbers::page_cache_allowed) and its off branch has no test yet; a very long phrase id list could exceed the btree index limit of the url column, which only logs a failed cache write

review the cache refresh also for the source nested in each value (api_type_list::VALUES_RELATED, value_list::load_sources) of the valueList answer and of the word and triple api message: a source written in the frontend drops the cached valueList answers (frontend::API_LISTS_OUTDATED_BY), but a source changed via the api of another client or an import drops nothing, so the name, url or doi in the tooltip of a number is renewed only after CACHE_MAX_AGE; also check whether a changed share type of a source, which decides if the user may read it, drops the answers of the other users

the source "my estimates" of a value without external source is read by its code id user_value (system_object::no_source_id), so a pod whose sources table existed before needs an upgrade that sets this code id on its existing "my estimates" row, or adds the row if the pod has none; the sources table has no unique index on the code id

the url form of a group id (shared/group_id_url.php) has known limits:
- the alpha_num char "/" (value 1) is still url encoded as "%2F" e.g. "/x-" is "%2Fx-"; a free char like "~" could replace it the same way as "_" replaces the "+" of a word
- the short form of a "9"-prefixed back target is only read back if "9m" is a numeric mask of views::GROUP_ID_MASKS_IDS; a back target with a view code id keeps the id as it is
- the decoding is limited to the masks of views::GROUP_ID_MASKS_IDS, so a user defined view that shows a value or result by a group id in the url is not covered until the mask list is derived from the view type instead of the fixed system mask lists
- a raw "+" in a hand written old link arrives as a space (a url reads "+" as a space) and is not repaired; only the "%2B" form of an old link is accepted

the used values and results of a result are selected by any phrase of the result when the result has no source group (result::used_phrase_selection), so a result that carries e.g. "variance high (system)" lists every result with "variance high (system)"; the fallback should be the phrases of the formula expression instead

### Portfolio Split Calculator

the system view Calculator shows the example portfolio split by the calculator triples of portfolio split
(system_views_read_tests::run_portfolio_split_calculator), so the own view of the use case is not used any more;
remove from src/main/resources/messages/use_cases/portfolio_split_calculator.json the view "Portfolio Split Calculator"
and its components "Title example portfolio split", "description example portfolio split" and
"table example portfolio split per beneficiary", and then views::PORTFOLIO_SPLIT_CALCULATOR_NAME if nothing else uses it;
the removal shifts the view and component ids of every later import, which the re-pin process handles

the page json of portfolio_split_calculator.json uses the proposed calculator elements (PROPOSED NEW ELEMENT in
calculator_keywords.json, "Proposed elements" in docs/json_structure.md), which the calculator view does not read yet;
until they are implemented the generated portfolio_split_calculator_no_js.html shows only the frame, the existing input
fields and the summary rows; the open points are listed as (1) to (18) in the description of the use case file

test/test_part.php (a_selected_test) re-imports the calculator keywords and the portfolio use case and renders the
page, but cannot rebuild the database, because a_selected_test extends all_unit_tests and not all_unit_write_tests;
after a change of the import order run test/test_re_pin.php first

## start page data

### reasons by country

at least for the climate change add a json for the reasons why climate change causes costs and create for each reason a file with the percent of gdp lost or absolut number by for some countries and an estimate for the rest

## picture values

add valie table for pictures that can be use to assign a picture ti a phrase group 

## default views

the $wrd->name_link() and $trp->name_link() function returns at the moment a link to the word or triple default view, but it should lead to the selected page of the word / triple, as $phr->name_link() already does. E.g. for 'PV in Switzerland' the 'calculator' view should be used instead of the triple default view

the formula line with the numbers of the result default view (result::load_expression_parts) selects the figures again on each page request, so it shows the numbers of today and not the numbers of the calculation if a value has changed since; the gaps that are visible instead of guessed:
- an element group with more than one figure (the calculation creates one result per figure) is shown by its name without a number, because the result does not save which figure it has used; saving the used figure ids with the result would close this and the re-selection
- a result without saved source phrases (e.g. imported without a context) shows no formula line
- result::load_std_by_grp and result::load_by_formula_and_group read only the standard results table (load_sql() always uses sql_type::MOST), so they miss every result of the prime and main tables; load_std_by_grp also has an inverted guard (it logs an error if the group id IS set) and its prepared statement compares the char(112) group_id with a bigint parameter; fix both to follow the table of the group plus the fallback of load_moved, with new fixtures
- a symbol in the operator text that is no element group (e.g. a verb) is shown in the reference format e.g. {v3}

## search empty result 

see /docs/llm/coding.md and if the search e.g. http://localhost/http/view.php?m=67&pattern=Momo returns no result, additional to the simple add word button show an 'add word' button with a selection of the parent phrases last used by the user. For the phrase selection list use an list in the user section of the config.yaml that contains the x parent phrases last used by the user. x is the max number of phrases to show in the list that is itself a value in the config.yaml. A parent phrase is a phrase
connected wth the 'is a' verb. So e.g. if a tripel 'basel is a city' has been added, add city to the list of last used parents and if the the word lugano is searched and the result is empty shown 'add lugano as a city' with a link that confirms the adding of the word lugano and the triple 'lugano is a city' in one confirm page.

## search with the user overwrites

check every search query again, so that it uses the user overwrites of the requesting user:
the name the user has changed is found by the new name and no longer by the standard name,
and an object the user has excluded is not found; e.g. the `load_sql_like` / `load_sql_by_pattern`
of `word_list`, `phrase_list`, `term_list`, `formula_list`, `source_list` and `view_list`;
add a unit test with the sql fixture and a db read test for each case

## after replacing the `$back` parameter by the url array of the calling page

every display function of `src/main/php/web` takes the url parameters of the calling page as
`array $url_arr` (`html_base::url_back` / `url_with_back` / `back_url_array`); what is left open:

- check on the pages what the first working back links do: the cancel link of a form and
  `button::back` lead to the phrase default view (`m=110&id=<phrase>`) where the old code
  called `view.php?words=<id>`, `button::back([])` leads to the start page where the old code
  hardcoded phrase 1, the links of the four link classes (`component_link`, `formula_link`,
  `view_relation`, `term_view`) carry a back part for the first time, and a view rendered
  without a url array (the unit ui tests, `type_lists::show`) now creates links without a
  back part where `view_exe::show` used to fall back to the phrase view of the shown object
  - so the callers that know their page should pass its url array
- `display_list::display` built its delete link from `script_name . '?id=' . script_parameter
  . '&del=' . id` and handed the title 'Delete component' to `db_object::btn_del(array
  $url_arr, string $base_url)`; `script_name` is never set by any caller, so that link was
  `?id=..&del=..` without a script and the legacy handler is gone - the entry now renders its
  standard `btn_del($url_arr)`, which leaves `display_list::$script_name` and
  `$script_parameter` (set by `view::linked_components` and `view_exe::linked_components`)
  without a reader: wire the real unlink call or delete the two properties with their
  assignments
- `phrase::dsp_tbl` compared `is_word()` (a bool) with `word::class` (a string, so the
  comparison was accidentally truthy) and called `triple::tr('', '', $intent)` with three
  arguments that `tr()` does not declare and php silently drops; it uses the plain
  `is_word()` and `tr()` now - a word is rendered as a `<td>` with the intent, a triple as a
  complete `<tr>` without it, which is inconsistent but is what the pages and the snapshots
  expect: decide which of the two the function should return
- `button::$url_arr` is written by the constructor but read by no button function (`back()`
  uses its own parameter), so the calling page handed to `new button($url, $url_arr)` is
  dropped - it works today only because the callers already put the back part into `$url`
  with `url_back()`; either let the button functions fall back to the property or remove the
  second constructor parameter
- `hist_log::dsp_log_view` calls `word::dsp_hist($msg, 1, 20, '', $url_arr)`, which exists
  nowhere in the frontend word class, so the view change log of a word is dead code until
  `word::dsp_hist` is written like `formula::dsp_hist`
- the review function `formula_list::tbl` is not tested - decide whether it is rebuilt on the
  frontend objects or removed
- `page_url` and the back url builders are tested in `unit_ui/base_ui_tests` only, which the
  coverage report (`docs/code_test_coverage.md`, unit tests only) does not count

## start page

instead of the column 'solution' write 'solutions' and after each solution write '... 12 more'

make the formula column left aligned

1. web/html/sheet.php is 157 lines of hardcoded rows of the old fixed spreadsheet whose only dispatch is commented
   out (component_exe.php), dead code that the spreadsheet deprecation was meant to remove. The workflow folders have
   no unused-file cleanup (that only covers views_by_object/ and views_by_id/).

2. docs/llm/pending_prio_2.md — an orphaned paragraph. The trim removed the heading line of the CBAM_costs item but left its body, so lines 17–18 (coding.md:169 says to assign a formula …) now sit under ## source between the two source items and ## data validation, reading
   as if they belong to sources. It also dropped the moved to pending_next_launch.md pointer.

3. load_related_by_ids still has no coverage — the one function of the four that stayed untested, since it is a plain REST call with no seam.

5. The corrected count assertion is unverified. The $rest derivation in phrase_ui_tests.php was written after the run that reported and 1 more vs and 17 more; it lints, but it has not been executed. The rest of that block (row count, dls=20, page 1 starting at poverty) was
   confirmed by the failing run's actual output.

6. Scope note, not a defect. dlp is wired into the slicing and the url mapping, but no page renders prev/next links yet — the "all" version remains unpaged from the user's side. That is consistent with what was asked (the more link), and the frontend.md update says so.

### start page data

1. Poverty gain 34.1: it needs a tuned factor of 17.9, while the other problems need 0.10 to 2.2. Poverty's gain and bounds are exactly the same as populism's (34.1 / 22.73 / 51.15), and solution_prio.json notes a health/poverty swap. So 34.1 is probably a copy mistake. Only the gain factor value would change.
2. Market power, wealth concentration and citizen participation loss reduction: in all three, the result only restates an assumed input (the markup share and the demand share = 0.3, the restored position share = 0.5). The row is formally a result, but nothing is derived.
3. The same definitions are repeated in 7 files. The shared formulas, world GDP 110.047109 and world HTP 1189.19 are copied into each problem file, because the importer only reads the file's own data. If one copy changes, the last imported file wins without any warning. The note on "one pair of formulas per file" in docs/llm/pending.md covers the range formulas only. It could be extended to these, and to the fact that the gain factors are placeholders for the missing horizon of the ranking.
4. The 2-decimal check is too coarse for the small bounds. At 2 decimals, numbers such as 0.004, 0.025, -0.032 and 0.0003 are hardly checked. The education high bound 1.375 → 1.38 only just passes, on half-up rounding.
5. Stale test data: src/test/php/create/test_values.php:771 still uses the old populism loss of 23.8. It is in-memory test data, so it doesn't break anything, but it no longer matches the start page.
6. The formula snapshots grow with each problem file. change_formula_wf15 and del_formula_wf16 went from 48 to 156 table rows, because the formula page lists every result. Each further problem file adds about 18 rows to about 15 snapshots.
7. Three existing values changed their words, not just their location. The solution values of biased information and black-box AI gained decisions, and disinformation's gained public discourse. A fresh import is fine. An existing database would keep the old value under its old group next to the new one, so a re-import there leaves three orphan values unless the database is reset.
8. Citizen participation has the same weakness as item 2 in pending_prio_2.md. Its loss reduction of 0.5 only restates an assumed input. That item currently names only market power and wealth concentration.
9. The GDP mismeasurement loss reduction of 1.0 depends on the chosen end of the range. It divides by the new upper-end value 0.0011; the existing lower end 0.0005 would give 2.2. The new value carries high, while the existing 0.0005 value carries no low.
10. The effort factors are now spread wide. Black-box AI 90.9, disinformation 34.3 and citizen participation 33.3 person years per trillion EUR, against 1.25 to 16 elsewhere. They are placeholders, but the spread shows that effort isn't really proportional to the loss.
11. The pending_prio_2.md change is your typo fix ("paghe" → "page"). It's fine to include.

## view link

the style selector of the frontend is copied four times: web/view/view_base.php, web/view/term_view.php (added with the term_view style column in 2026-09), web/component/component_link.php (component_style_selector) and web/component/component.php all have the same body - fall back to $ui_sys->typ_lst_cache, take the own style id, else the default of msk_sty. Push it to a common parent once the style member itself is shared; today web/view/view_base.php holds a protected style_id and the two link classes a private one, so there is nothing to pull up yet. That the copies drift is not theoretical: the one in web/component/component.php preselected with $this->type_id($msg), the component type, instead of the style id until 2026-09. The same duplication is on the cfg side, where cfg/view/view.php, cfg/component/component.php, cfg/component/component_link.php and cfg/view/term_view.php each repeat set_style / set_style_by_id / get_style_id (see the 'TODO Prio 1 change to style_id' in cfg/view/view.php)

## the Chinese local name next to a Simplified start page

`zh.yaml` is in Simplified Chinese (decided by the developer, 2026-12-09, log
`docs/llm/dev-log/2026-12-09_four_ui_languages.md`), but the local name of Chinese in
`src/main/resources/db_code_links/languages.csv` and `languages::LONG_CHAR_LOCAL_NAME` is the Traditional 漢語, so the
footer link 漢語 opens the Simplified page `index_zh.html`; the description mixes both scripts. Changing the local name
to 汉语 (or adding a `zh_hant` language with a Traditional file) is a seed change of the code links and changes the
footer of every start page.

## the Arabic pages are written left to right

`ar.yaml` exists since 2026-12-10 (log `docs/llm/dev-log/2026-12-09_four_ui_languages.md`), so the test run writes
`index_ar.html`, and `view.php?q=ar` shows the Arabic texts, but no page sets `dir="rtl"`: the html tag gets only
`lang="ar"` (`html_base::lang` and `page_lan`), so the Arabic texts are aligned and ordered left to right. A
fix sets the direction of the html tag for a right-to-left language (e.g. a list of the code ids or a field of
`languages.csv`) and checks the css of the menus, the tables and the forms for a left or right that must swap.

## the change log of a user keeps the hash of the password and of the activation key

A secret is never shown or written to a log (developer, 2026-12-14), but the save of a user writes the bcrypt hash of
the password and the sha256 hash of the activation key as the old and new value into `changes`
(`user::db_fields_changed`, the change fields `password` and `activation_key` of `change_fields.csv`, whose
description already says that only the time of a password change should be logged), and `api/changeLogList` names
the change log public; the url and post arrays are masked since 2026-12-14 (`url_var::without_secrets`). The fix logs
the change of these two fields without the value, e.g. the field id with an empty value, which changes the sql
functions of the user save and their fixtures in `src/test/resources/db/user/`; a pod that has already created the
old sql functions keeps them until they are recreated, so the upgrade must drop them, and the existing hashes in
`changes` are removed by a logged cleanup or kept, which the developer decides.

## the English title of the confirm forms of a change and a delete

`en.yaml` has "Confirm adding" for `form_title_confirm_add`, `form_title_confirm_edit` and `form_title_confirm_del`,
so the confirm form of a change or a delete says "Confirm adding"; `de.yaml` has "Änderung bestätigen" and "Löschen
bestätigen", and the new `it.yaml`, `fr.yaml`, `es.yaml`, `zh.yaml` and `ar.yaml` follow the German (found by the
translation agents, 2026-12-09). The fix is e.g. "Confirm the change" and "Confirm the deletion" with a ui test that the confirm
form of a delete does not say "adding", and it changes the English html snapshots of these forms.

## the verb "is" without the gender of the target

`verb_name_is` is one text per language, e.g. "ist ein", "è un", "es un", "est un", so a triple with a feminine `to`
phrase reads "Zürich ist ein Stadt" instead of "eine Stadt"; English and Chinese have no such form. A solution needs
the gender of a word in the languages that have one, or a name pattern without the article.

## language of a name

add the language selection (language_id, preselected with the user language) to the add and edit views of the objects whose user table has a language: the word, the triple and the view (user_words, user_triples and user_views all have language_id in their primary key with the default 1). Blocked by the backend and by the user: neither the cfg nor the web sandbox hierarchy has a language member at all (a `grep -i language` over cfg/sandbox, cfg/word/word.php and cfg/view/view.php finds only the 'move plural to language forms' TODOs), the language column is not in the *_fields ALL_NAMES lists, cfg/user/user.php and web/user/user.php carry no language either, so there is nothing to preselect from, and url_var::LANGUAGE ('q') is the ui language of the request, not a field of the object. There is also no form select component for a language yet (only the admin language symbol field and the list of the language_select page). So a form field would post a value that no mapper reads and no save path writes. Add the language member to the sandbox hierarchy, the db field lists and the save path, plus the language of the user, then the selector component and the form entries; the code_id field and the usage of the view forms were added in 2026-08 (see the view section of pending.md)

## component

add the linked component selection (linked_component_id) together with its link types (component_link_type_id and link_type_id) to the component add and edit views; the backend saves the fields and the component default view shows the linked component (system_form::show_linked_component), only the selectors on the forms are missing

## source

add a field 'last_update' to source

add a 'source_status' table and add a status field to source

coding.md:169 says to assign a formula "to the most parent phrase it applies to (bid-ask spread absolut → currency, not each single currency)". I assigned expected value of a tool build to its five operand phrases and ABB total sales 2013 to the six sector triples. For ABB
in particular, sector is the parent of all six via the file's own is a sector triples, and country.json's equivalent sum assigns to the single parent (assigned_word: "country"). Both are arguably one level too specific.

## data validation

`test/json_validation.php` checks every json of `src/main/resources/messages` and
`src/test/resources/import` (scanned with a directory iterator, so a new file is included) and
writes `docs/json_findings.md`. the checks live in `test/php/utils/json_validation.php` and are
shared with `coding_rule_tests`, which asserts the same rules for the import data only.
the report covers: valid json, the "measured value" qualifier, a verb that is not defined in
verbs.json, a field that no import mapper reads (every field read by a mapper is a `json_fields`
const, so a key that is not one of them is dropped without a message) and, as the last check of a
file without any other finding, the format version (raised to `def::PRG_VERSION` if the file is
behind) and the data version (initial `0.0.1` added if missing).
what is left:
- the triple naming rules and the value qualifier rules of `docs/llm/json_structure.md` are still
  only prose and can be added as further check functions to the same class
- a calc validation finding discards the complete import file: `import::put_json` hands the same
  message to `data_object::save`, whose every step is gated by `$msg->is_ok()`, so a result that
  cannot be reproduced drops the words, triples and values of that file too. the finding belongs
  to the file and not to the save, so the save needs a message scoped to the mapping errors (see
  `docs/llm/dependent-errors.md`). the consequence is hard to see, because the database setup
  continues with the next file and only the next test run reports the missing data, e.g. as
  'triple "PV in Switzerland" not found' when the use case file, the last step of the setup, is
  the one that is left out
- `result_list::load_sql_by_ids` prepares the id list as `bigint[]` and selects from the group
  keyed `results` table only, whose key is a `char(112)`, so the result list api by ids fails
  with a prepare error for every result that is not in a prime table; the load by id of the
  single result and the by phrase list query take the table from the key and should be the
  pattern for it
- the same gate drops the results of a file whose formula names a term the file does not declare:
  `data_object::save_formulas` merges the `EXPRESSION_TERM_MISSING` of `generate_ref_text` into
  the import message, the words, triples, values and formulas are already stored by then, and
  `save_results` is skipped without a word to the user, so a table shows the row without its
  calculated numbers. seen with `global happy time points` in problem_global_warming.json before
  the file declared `global`, `human` and `population`. a formula whose expression term is
  missing should report that as a warning of the file and still let the results be saved, or the
  json validation should check the expression terms like it checks the assigned phrases

## value overwrites in the all user overwrites column

change_log_list::load_by_user reads the twelve change_values_* tables of change_value::CHANGE_CLASSES with one query each, so a user page load runs thirteen change log queries instead of one; if that becomes too slow, the alternative is one union query per group id type (prime, norm, big), which needs the same column count in every union arm and is why value_list::load_by_ids splits by type today

a value is named by the phrases of its group, so change_log_list::load_row_names calls the new sandbox_list::load_names_related after load_by_ids, which value_list overrides with load_phrases; that is one extra query per listed value, so a list of many value changes is worth revisiting once value_list can load the phrases of all its groups with one query

## test value and result leftovers survive an aborted write test run

the group and the value cleanup of test_cleanup::cleanup_objects_ex_user() are enabled now and run before $t_wrd->cleanup(), sandbox::del_exe() no longer deletes an object whose del_links() has failed, and test_db_load::load_phrase_group() reports a phrase name it cannot find instead of building the group of the remaining names, so a test number can no longer land in the group of the seed phrases alone (2026-09: the 987'654'321 of value_write_tests under 'inhabitants, million, 2020' on the word default page of 'inhabitants'). Such a row is named by seed phrases only, so no by-name cleanup may remove it and only a database reset does. The result cleanup is still commented out, because test_results has no cleanup() function yet and no results::TEST_RESULTS const to name the rows; until it has one an aborted write test run can still leave a result of a deleted test word behind (the 0.79% result of the test increase formula assigned to 'System Test Word Percent'). A write test of the refused delete is missing as well: it should check that del() keeps the object and reports the reason when one of its values cannot be deleted

## the read phase view snapshots contain volatile test row ids

the html snapshots of system_views_read_tests (test_base::assert_view) are taken before run_db_recreate, so they show the test rows that create_test_db_entries has just written, with the id that the database sequence happens to give them. A sequence never reuses the id of a row that an earlier run has created and deleted, so the same page has a different id on every database that has been used before, e.g. the word default page of 'inhabitants' names 'System Test Word Increase' with id 1453 right after a reset and with 1476 on the database the committed snapshot was taken on (the highest seed word id is 1432), and the value link of that word differs as well, because the group key encodes the phrase ids. The workflow snapshots already solve this with url_test_base::normalize_ids(), wf_fixed_id and wf_norm_ids; the same normalization is missing for assert_view and would additionally have to re-encode the group key with id::int2alpha_num. Until then a snapshot of these pages is only reproducible directly after reset_db

a second source of the same kind is a user overlay that a test leaves on a seed row: the page of the seed row then shows the 'My' tab and the user change log row of the test user, so it differs between a run after reset_db and a run on a database where the write tests have run before (2026-09: view_write_tests imported the system views as the test user, which wrote the protection of the start view into the sandbox of the test user, see the fix at the import_system_views call). A test may change a seed row for a user only if it undoes the overwrite with del_usr_cfg, like write_named_cleanup_force does before a delete

## code cleanup
The cleanup deleted 14 snapshots and the blast radius is wider than the orphan case. delete_unused_files() removes every .html under views_by_object/ that this run did not write. That is correct for a full run, but a partial run — test_part.php, a single test class, or
a test group temporarily commented out — writes only a subset, so with AUTO_UPDATE_TEST_FILES = true it silently deletes the rest. The pre-existing views_by_id loop has the same property; I extended it to a second folder without adding a guard against a partial run. A     
cheap fix would be to skip the cleanup unless the expected number of assert_view calls was reached, or to run it only from the full-suite entry point.
Some deletions are worth confirming before committing. Certain orphans are clear (triple_28/30/50/53/57/99, formula_26, value_32770 — all superseded by re-baselined ids). Less clear: word/word_add.html and word_default_word_198/214/258/363/400. These correspond to ids that no current assert_view uses, but if the covering test was disabled rather than removed, the baseline is now gone and will have to be regenerated when it is re-enabled. word_default_word_197/213/397 survived, which suggests the 198/214/400 files are simply the pre-shift twins — worth one look.
The keep-list matches by basename, not by path. SNAPSHOT_KEEP = ['word_add.html'] protects the root views_by_object/word_add.html you named and any word/word_add.html in a subfolder. For a filename that appears in several folders this is ambiguous; a path-relative entry would be precise. It also means the already-deleted word/word_add.html would be protected if it ever returns.
delete_path_file() still has its pre-existing redundant nested condition — if (AUTO_UPDATE_TEST_FILES) { log_warning(...); if (AUTO_UPDATE_TEST_FILES) { unlink(...) } }. The inner check can never differ from the outer one. Not introduced here, but now one level deeper inside my guard.
The changeset spans six unrelated topics — the json validation checks, the json data fixes (GDP/Zurich/Share), the note→add_info import, the db_ready from/to fix, the id-const re-baseline, and the snapshot cleanup. The db_ready fix is the one with real production impact and would be easier to bisect on its own.
docs/todo.md and the AUTO_UPDATE_TEST_FILES = false reset are in the tree from your side, not from this work — the flag being back to false is correct for committing.

### the user_message of a request — what is left

the rule (docs/llm/coding.md, docs/llm/state-and-messages.md): outside tests the user_message is
created **once per request** by the http resp. api entry point, travels below as the `$msg`
parameter and carries the requesting user on `$msg->usr`; every creation below an entry point is an
exception that needs a comment behind it saying why. the coded check is
`coding_rule_tests::php_user_message_creation_tests`, which regenerates
`docs/code_user_message_exceptions.md` — that doc is the work list and must shrink, never grow.
the nullable parameters, the unexplained creations and the "messages that never reach the
caller" sections are **empty**: every deliberate drop now carries the literal `not reported`
marker in its comment (a display path, a permission-check fill, a deprecated function, ...), so
a new lost message fails the coded check. only the 19 parameter defaults are left.
the done passes are in the git history; only what is still open is listed here.

1. **apply the readiness ladder to the named lists as well** (the link list is done): the ladder is
   written up in `docs/llm/architecture.md` - list membership goes by the key, the write by
   `db_ready()`. `sandbox_list_named::add` still keys on the id, so a caller that adds objects
   before they are saved needs `add_by_key` or `add_by_name_direct` (as
   `phrase_list::import_map_names` does); the plain `add` keeps only the first of several id less
   objects. all 47 `add_by_key` call sites ignore its return and pass no message, so the shape can
   be tightened further.
   **careful with its "name already in the list" branch**: it must stay on the **parent**
   `add_obj`, because an entry with the same name but another db id is a different object that
   belongs in the list (e.g. a renamed word next to its original); routing it to the named
   `add_obj`, which keys on the name, drops such an entry - that emptied the frontend cache phrase
   list, so `phrase::is_or_can_be` found nothing, `list_sort` fell into its hardcoded
   `load_by_name` fallback and rendered empty phrase links plus a "Mandatory field name missing in
   API JSON" warning on the start page.
   **watch the next import run**: `triples_to_add_to_db` offers a linked from/to triple once per
   referencing triple, so a shared not-yet-saved parent hits the "name already in the list" branch
   of `add_by_name_direct`, which now reports `LIST_DOUBLE_ENTRY` into `$msg_chk` instead of
   dropping it - `save_with_cache` ends with `$msg->is_ok()`, so a normal graph shape may fail the
   triple import save. if the run confirms it, fix the **collector**, not the adder:
   `triples_to_add_to_db` should skip a name it has already collected (the dedup is its intent)
   instead of routing the intended skip through the reporting branch.
   the silent drops still open on the same defect:
   - the double that `add_by_key` drops in that branch is not reported (TODO on the line)
   - `sandbox_list::add_obj` ignores an object that has no key at all without a message (TODO on
     the line)
   - the `list_sort` fallback adds objects that it could not load, so an empty cache renders empty
     phrase links instead of nothing
   two loose ends of the formula import: `formula_map::$lnk_lst` has no accessor, so a unit test
   cannot assert the created links (only that nothing is reported), and `assign_phrases`, which
   fills `lnk_lst` from `$this->phr_lst`, is called by `import_obj` but not by the data_object
   import - decide which of the two members the import fills.
   `data_object::add_term_view` / `term_view_list()` have no caller: decide whether the dto keeps
   the imported term view links or whether the pair is dead code.
   `component::set_col_sub_phrase` does not check whether the given sub phrase has a relation to
   the column phrase, so it can suggest nothing; that check needs the phrase relations and a `$msg`
   parameter.
   **watch the write test**: `word_write_tests` had the pseudo text of an untranslated `add_id`
   message as its expected value for "triple cannot by renamed to an already used word name" - the
   real expectation is restored, so the run now shows whether the triple save reports the name
   clash at all.
   opportunistic only: the `fill_by_name` treatment (take `$msg`, return `bool`) is the right shape
   for the *small* leaf families if one is touched anyway (`fill_by_id`, `add_id_by_name`,
   `sandbox_list::add_user_check`, `id_used_msg`), while the recursive `diff_msg` and `fill` cores
   stay as they are - their callers do merge the return, so threading them is high risk, low value.

2. **remove the 19 remaining message parameter defaults**: a caller that passes nothing silently
   loses its messages, so the default is the same drop in disguise.
   the two remaining families are measured, so do not re-size them by definition count:
   - `add_by_key` (6 defaults: `ListOfIdObjects`, both `sandbox_list_named`, `component_link_list`,
     `formula_list`, `view_relation_list`) - 47 call sites, 29 of them in functions **without** a
     message in scope
   - `add_obj` incl. `sandbox_list_named::add` (5 defaults: `ListOf`, `ListOfIdObjects`,
     `sandbox_list`, both `sandbox_list_named`) - 70 call sites, 31 without a message in scope
   **never rename by function name**: every one of these names exists on more than one class
   (`view::add_component`, `verb_list::add_verb`, `group::add_word`, `test_db_load::add_word`), so
   the receiver has to be resolved per call site.
   what is left before the defaults can go: the callers of `add_by_key` / `add_obj` in
   `phrase_list`, `word_list`, `triple_list`, `term_list`, `verb_list`, `formula_list`, `import` and
   `result_list`, one class per commit with a test run.
   **the `add_by_key` flip is blocked on the double-report semantics** (measured 2026-08-14): the
   five declarations are one override family (`ListOfIdObjects` is the base stub), so php forces
   all signatures and all 47 call sites into one commit, and 38 of the call sites pass no message
   today. many of those are **intended dedups** (`merge_by_name`, `concat_unique`, the
   `import_mapper` / `import_obj` re-imports of the same name), and the same-key branch reports
   `LIST_DOUBLE_ENTRY`, which sets the message to **not ok** - so threading a live `$msg` there
   would fail imports on normal data, like the `triples_to_add_to_db` case above. before the flip,
   decide how an intended dedup is reported: e.g. `Message::add(..., ok: true)` for a
   dropped-double notice, so the record survives without failing the `is_ok()` gates; then the
   family can switch to `(to_add, Message $msg, bool $allow_duplicates = false)` in one pass.
   also found: `component_link_list::add_by_key`, `view_relation_list::add_by_key` and the web
   `sandbox_list_named::add_by_key` have **zero callers** - candidates for deletion instead of
   threading
   - the 8 `api_json` defaults, and that family is the trap — read this before retrying. its 53
     **production** call sites already pass their message, so the drop is fixed there; removing the
     defaults breaks **232 test call sites**, each needing the right message *kind* (a backend
     receiver takes the cfg `user_message`, a frontend one the web `user_message`), and the receiver
     cannot be told apart statically with enough confidence — a receiver-name heuristic mis-reads
     `new formula_list_ui($t_msk->view_list_word()->api_json())` as a ui receiver. so it needs the
     test run in the loop, one test folder per commit, or it becomes trivial once the
     frontend/backend split makes the message kind unambiguous.
   **19 is a lower bound**: the coded check matches the class name, so a parameter typed with an
   alias is invisible to it, e.g. `frontend::set_type_cache(?string $api_msg = null,
   user_message_ui $msg_ui = new user_message_ui())` - `user_message_ui` does not match the
   `user_message` pattern. before this item is called done, `DEFAULT_PATTERN` (and `NULL_PATTERN`)
   need the frontend alias names too, and the count has to be measured again.

3. **remove the remaining `?user_message $msg = null` parameters** — the rule is in coding.md and
   `docs/llm/state-and-messages.md` ("$msg is never null"), and
   `code_user_message_exceptions` now lists every hit in its own report section, so this is
   measured the same way the defaults were. a nullable message is the same drop as a default,
   only written out honestly: `$msg?->add(...)` reports nothing at exactly the call sites that
   pass none. the parameter becomes **required**, and a caller without a message gets one itself,
   which is why each family is a cascade and not a rename.
   three lessons from the done families, they repeat in every remaining one:
   - php deprecates a required parameter after an optional one, so `$msg` moves **in front of** the
     optional parameters, which changes the argument order at every call site.
   - a message parameter with no caller that can use it is **not** a reason to delete the
     parameter and fall back to a plain `log_err` string - that trades a translatable msg_id for a
     hardcoded english one and moves the campaign backwards. thread it, or stop the cascade with a
     named local buffer, but keep the msg_id.
   - never insert an argument by **function name**: `del` has 21 declarations, so a name-based pass
     turned 50 correct `->del($msg)` calls into `->del($msg, $msg)` across 49 files. only resolve
     the receiver class (from the file's `use` imports, the enclosing class for `$this->`, or a
     `new X()` assignment) and look up **that** class's signature.

   **the section is empty** - the last one, the backend `sandbox_list_named::add_by_name_direct`,
   is done: `$msg` is required and second (before `$allow_duplicates`), the internal `$add_msg`
   buffer is gone, and the `missing_ids` family (all four declarations, for the override
   compatibility), `triples_to_add_to_db` and `triple_list::phrase_lst_of_names` thread the
   message from the save-block buffers (`$msg_chk` resp. `$msg`); only the cache getter
   `data_object::phrase_list()` stops the cascade with a read-and-log buffer, because a cache
   refresh has no caller message (the frontend hooks have the same shape).
   the three web `__construct(?string $api_json = null, ?user_message $msg = null)` are done: the
   decision was the plain constructor plus the existing `set_from_json($json, $msg)`, because
   building an **empty** list needs no message at all and a required parameter would force every
   `new verb_list()` to fill it with something; the 11 callers that pass an api json now hand over
   their message.
   **the same shape one level up is still open**: `web/sandbox/ListBase::__construct(?string
   $api_json = null)` calls `set_from_json($api_json)` and drops the `user_message` it returns, so
   every `*_ui` list built from an api json (`word_list`, `phrase_list`, `value_list`, ...) loses
   its mapping problems. the coded check does not see it, because no `new user_message(` appears
   there - it is the return value that is thrown away. same treatment: an empty constructor plus an
   explicit `set_from_json($json, $msg)` at the callers that have json; count the call sites first,
   it is the biggest family of the three.

4. **the deferred items of the log/buffer audit** — each needs a test run or a decision, not a quick
   edit:
   - `sandbox_named.php` ~215 and its twin `type_object.php` ~211 guard the missing-name log with
     "no NAME and no NAME_GIVEN and no ID", so the false positives are gone; the remaining step is
     to SURFACE a genuine no-name-at-all submit to `$msg` (`add(MANDATORY_FIELD_NAME_MISSING)` in
     the guarded branch) — deferred until a test run confirms no test posts a nameless url expecting
     success
   - `web/element/element_group.php` ~159 `dsp_values` returns HTML, so surfacing its dropped buffer
     risks a snapshot break (two such surfacings were already reverted: the import.php
     "not yet implemented" notices and the `sandbox_named` url_mapper name check); defer until it
     can be run against the tests
   - `cfg/value/value_base.php` ~2108 `save_field_trigger_update` is dead code (no callers), so its
     dropped job-save buffer has no runtime effect — surface it only when the function is wired up
   - deliberately NOT surfaced (they belong in the admin log, not the user message):
     `cfg/group/group.php` ~1156 "save of group description not yet implemented" and the import
     "not yet implemented" sections — both are dev limitations of the same category

5. **the `$msg->is_ok()` gate defect**, found by the import regression (the trap itself is written
   up in state-and-messages.md): 7 places gate a loop or a branch on `db_ready($msg)` /
   `can_be_ready($msg)` with a **passed in** message — `triple` ~513/541, `component_list` ~458,
   `list_db_write` ~187/217, `formula_map` ~1406, `sandbox_list_named` ~1351
   (`ref_list`, `add_by_key`, `formula_list::get_ready` and `formula::generate_ref_text` now judge
   with a local `$rdy_msg` resp. `$conv_msg` and are the pattern to copy; the formula pair was
   fixed because the country.json import chained formulas across levels and the shared level
   buffer blocked every formula after the first not-yet-ready one).
   the trap also sits inside the expression parser: `term_from_symbol`, `phrase_from_symbol` and
   `element_from_symbol` (cfg/formula/expression.php ~494/539/614) skip the symbol resolution
   once the **passed in** message is not ok, which is why the `formula_map` term loaders give the
   speculative pre-load conversion of the factory an own buffer - a report from that expected
   failure would switch off the very load that resolves it (found by the time_definition.json
   import: "increase" needs the predefined "this" and "prior" of the same file).
   those functions end with `return $msg->is_ok()`, so once one
   object fails every later one is skipped silently. they work today only because their callers
   happen to pass a message that is still ok. the fix makes more objects pass the gate, so it needs
   its own commit with a test run.

6. **migrate the bare `log_err` calls to `log_err_msg`** (the rule is coding.md and
   docs/llm/structure.md "log_err alone is the transitional channel"): today 514 bare `log_err`
   against 63 `log_err_msg`, and 203 `log_warning` against 2 `log_warning_msg` — so an internal
   error is still logged for the admin while the user sees a page that silently did nothing.
   this is explicitly **not** a sweep: it happens whenever a function that contains a `log_err` is
   touched for another reason, by adding the `user_message $msg` parameter and switching that call.
   the two documented carve-outs stay bare: no caller can hold a `$msg` (entry point, bootstrap,
   cron, HTML-only display), or the message fires on a normal path.
   **the cheap subset is ~216 of those 514**: they already sit in a function that HAS a `$msg`
   parameter, so they need no signature change and no caller touched - only `log_err($txt)` ->
   `log_err_msg($txt, $msg)`. that subset is also the natural coded check for
   unit/coding_rule_tests.php (a bare `log_err` inside a function with a `user_message` parameter),
   and it can be turned on the moment the subset is empty.

optional caller-side follow-ups found while evaluating the setter families (no signature change, so
each is a small standalone commit):
- `fill` keeps returning a `user_message`, but the few DISCARDING callers that already hold a
  threaded `$msg` should merge its return — `cfg/sandbox/sandbox.php:3029` and
  `cfg/helper/object_mapper.php:137/191`; leave the recursive / row-mapper / test callers as-is
- `sql_db` setup ~1249 still calls `import_system_data($usr)` and `import_sample_view_data($usr)`
  without the `$sys_msg` it holds — passing it would surface install-time failures
- a `set_type_id_db` no-check variant (like `set_code_id_db`) would let the test factories and the
  row-sync/fill paths drop their throwaway messages
- move the save bookkeeping off the user message: `db_row_id_lst`, `checksum` and
  `added_depending` belong to `sql_message` (cfg/db/sql_message.php already has the same fields),
  not to the message the user reads. today `$msg_ui->merge($msg)` drops exactly these plus the
  `msg_id_lst` at the frontend boundary (state-and-messages.md "Crossing the boundary is a
  merge()"), which is accepted until they have moved - so do not repair the frontend `merge()` by
  copying the db ids over
- `web/user/user.php::dsp_errors` has no caller and would fatal if it got one: `$err_lst` is the
  **frontend** `sys_log_list`, which has `load_by_user()` but no `load()`; the page it once served
  is the user view rework further down in this file, so delete it there instead of repairing it
- in `test_lib::ui_test_cache` the `$base_msg` of the base view import is also handed to
  `list_all_ui`, so its name no longer says what it collects - split it when that function is
  touched again; the two test runners also name the same web class differently
  (`all_unit_tests` must alias it as `user_message_ui`, `all_ui_tests` uses `user_message`)

## general code cleanup to prevent future issues

fix the user type and status export/import round trip: the export writes the type display name under json_fields::TYPE ('type_id', see user::export_json using type_name()) but import_mapper reads json_fields::TYPE_NAME ('type'), so an exported type is silently ignored on import and the guest default fills it (the unit fixture user_import.json only passes because its value "Guest" equals the default); additionally set_type expects the code_id ('guest') while the export writes the name ("Guest"), so even with matching keys the value would not resolve (user_type_list has usr_can_add = false); decide whether the export switches to the code id under the 'type' key (json format change, which stays in the version 0.0.3 until its launch, see docs/llm/versions.md) or the import accepts both; the status has the same name-vs-code-id issue (status_name() exported, usr_sta->id() on import)

### complete the frontend backend split — implementation steps

check if all fields and functionality from the old 'dsp_edit' and 'dsp_del' functions is transfered to the new system_views.json and view.php based views and create prompst to add missing fields or functions and remove the old e.g. 'src/main/php/web/component/component.php::dsp_edit' function

make the ui formatting function unit testable so that they don't reload data from the backend an instead use a preloaded data cache

the goal (docs/llm/frontend.md): frontend (web/ and http/) and backend (cfg/ and api/) are two
independent apps talking only over the api; code needed by both lives in shared/. the temporary
bridges are the backend paths include at the top of web/const/paths.php and the html_paths::MODEL_*
/ DB / API_OBJECT copies in the same file — they fall step by step with the prompts below. done so
far: env.php moved from cfg/const to shared/const (read by both apps); api/word/index.php reads the
request body via the backend controller::request_json instead of the frontend rest_call class. run
the steps one at a time, each as its own commit with tests written first:

1. move the pure text logging classes cfg/log_text/text_log.php, text_log_format.php and
   text_log_level.php to shared/log_text (check first that they have no db or model dependency);
   web/log_text/text_log.php then extends the shared class; the model-dependent
   text_log_functions.php (log_err writes to sys_log in the db) stays in the backend for now

2. give the frontend its own error reporting: the web/ code calls log_err / log_warning / log_debug
   from cfg/log_text/text_log_functions.php, which is backend code (db write to sys_log); create
   frontend log functions that report problems via the existing sys_log api endpoint (rest_call)
   and echo to standard io, then remove the text_log_functions include from web/init_ui.php

3. replace the backend $sys usage in web/ with a frontend-owned equivalent on $ui_sys: the timing
   (web/helper/config.php load($sys) and the api call timing TODO in web/html/rest_call.php) and
   the preloaded type list access (web/system/sys_log.php $sys->typ_lst->sys_log_sta) move to
   $ui_sys; then web/init_ui.php no longer creates the cfg system_object and $sys becomes a
   backend-only global in docs/code_object_name_exceptions.md

4. after steps 1-3 remove the remaining cfg includes from web/init_ui.php, remove the backend paths
   include from the top of web/const/paths.php and drop every html_paths::MODEL_* copy that only
   web/init_ui.php used; add the coded check to unit/coding_rule_tests.php that web/init_ui.php and
   web/const/paths.php include no cfg file

5. replace the deprecated direct-db bootstrap of web/frontend.php (start / open_db / end /
   load_cache) with api calls per the TODO in coding_rule_tests::php_web_only_allowed_globals_tests;
   then remove the 'frontend.php' exception from that rule, remove the db and model includes from
   frontend.php and drop the html_paths::DB and now unused html_paths::MODEL_* copies

6. remove the test path block from http/const.php (its TODO Prio 2), because no web file uses
   test_paths any more

7. migrate the remaining direct-db web files to api calls or delete the deprecated functions:
   web/log/user_log_display.php creates its own sql_db, and
   web/word/word.php still builds sql; afterwards no web file references sql_db and the
   html_paths::DB copy falls if not already removed in step 5

8. extend coding_rule_tests::php_cfg_no_web_tests to also scan paths::API, paths::API_OBJECT and
   the /api scripts, so a backend file using a web class (like the api/word/index.php rest_call
   use fixed above) is caught by the unit tests

## to be sorted

fix the last violation of the default-value rule (docs/llm/constants.md "Default values are resolved at the point of use, never fabricated in a mapper"): user::api_mapper still fabricates user_profiles::NORMAL_ID for a missing PROFILE_ID (cfg/user/user.php ~515) and the profile branch in db_fields_changed (~3653) has no null guard, so a json-born user without the profile field saved by an admin requester silently demotes the stored profile to normal (enforce_profile_privilege only blocks unprivileged requesters, an admin passes can_set_profile(normal); the frontend api_array omits PROFILE_ID unless is_profile_valid()). Apply the same treatment as for the type and status: map a missing profile to null in api_mapper, add the !== null guard in db_fields_changed, let enforce_profile_privilege treat null as "keep stored" (its int $req_profile_id parameter needs ?int or an early guard), and add the matching negative and positive tests to the "preserved on save" blocks in src/test/php/unit/user_tests.php; also backfill profile_id in the user exception block of horizontal_ui_tests.php like type_id and status_id, because the add url does not transport the profile and the round trip only passes today because the fabricated normal profile matches the filled test user

cosmetic alignment with the default-value rule (no data-loss risk, round trip is safe): web/user/user.php api_mapper defaults profile_id, type_id and status_id to 0 instead of null (api_array drops them via the >0 and is_profile_valid() checks) and web/component/component.php api_mapper sets pos_type_id to position_types::DEFAULT_ID (the property is declared non-nullable with that default and api_array suppresses the default), so the frontend mirrors cannot express "not specified"; align them to nullable properties mapping to null when the field is missing

fix as many TODO Prio 1 as possible

if the cache type (with or without phrases / context) or the message type (with or without header) changes, clear the complete cache to make sure that the messages from cache are always correct but on the other hand keep the cache read and write as simple as possible.

Add to admin yaml a list of term that should be added on start to the document route. Add a "en" folder with static pages that store each request to a file that is read, executed and cleaned by the sceduled job runner. For non en languages use e.g de subfolder

### change log table deterministic order (carry the change id through the api)

the change log table rows still swap between runs: two changes that fall in the same wall-clock second are ordered only by change_log_list::sort_by_time_and_what, whose tie-break is the what text (alphabetical), not the insertion order. e.g. the initial `added "System Test Word"` and the later `added description "..."` flip depending on whether they land in the same second - alphabetical puts the name-add above the description-add even though the description was written later. the whole-second bucketing added for test mode makes this worse because it deliberately collapses the sub-second difference, so the what-text tie-break decides every same-second group. the root cause is that the change entries carry no unique key: change_log::api_json_array (src/main/php/cfg/log/change_log.php ~683) sends action_id, table_id, field_id, row_id and change_time but not the entry's own change_id (change_log::FLD_ID), so the frontend change_log_named entries all have id 0 (see the "api change entries carry no own id" note in change_log_list::head, which is why add() is called with allow-duplicates).

fix: the change id is sent with the api json and used as the tie-break after the time; change change_log_list::sort_by_time_and_what to order by the change id descending as the primary key (the change id is monotonic with the db insert, so it is the true insertion order and never collides), keeping change_time only for the display; the test-mode whole-second bucketing and the what-text tie-break then become unnecessary and can be removed, and change_log_list::head can drop the allow-duplicates flag once the entries have real ids so the id-dedup of add() works normally. write the test first: extend the change_word workflow write snapshot so the `added "System Test Word"` and `added description` rows keep the insertion order regardless of the wall-clock second. note the docs/llm/frontend.md deterministic-order rule and the still-open change_log_list TODO Prio 1 about the write order.

### change log table paging (implement the prepared forward/back buttons)

the change log table pure already renders a forward button (icons::PAGE_FORWARD) when the row limit is reached and has a prepared back button (icons::PAGE_BACK) in change_log_list::tr_page_nav; the buttons are only icons so far and do not navigate yet. implement the actual paging with the prompts below in order.

add a change log page url parameter (a new url_var const, '9'-prefix rules do not apply as this is not a back param) that carries the zero-based page number of the change log table pure; read it in http/view.php resp. the word/triple page controller and pass it down as an explicit parameter (never a superglobal) to ui_log::change_log_table_pure.

thread the page number from ui_log::change_log_table_pure into change_log_list::tbl_when_who_what as a new $page parameter (default 0) next to $max_rows; replace the hard coded $first_page = true with $first_page = ($page == 0) and compute $more_rows from the page window (the list has more changes than $page * $max_rows + $max_rows), so the back button shows from page 1 on and the forward button hides on the last page.

show only the rows of the current page: instead of head($max_rows) use an offset+limit slice of the sorted list (add change_log_list::page(int $page, int $max_rows) returning the $max_rows changes starting at $page * $max_rows, mirroring head()); keep the newest-first sort from ui_log::prepared_change_log. note that prepared_change_log currently head()s the list to the 'word changes' row limit (20) before the pure table is rendered, which would cap paging at those 20 rows - remove that head() for the pure table (or raise it) so the paging can reach all changes of the object.

turn the prepared icons in change_log_list::tr_page_nav into real links: the forward button links to the same page with the change log page url param increased by one, the back button decreased by one, built via html_base::url_new / ref like ref::refresh_job_link; add a msg_id + en/de translation for the 'next page' and 'previous page' tooltip and pass it as the ref title.

add a unit workflow snapshot test for the change log paging under unit_ui: render the change log table pure for page 0 (forward only), page 1 (back and forward) and the last page (back only) from a change log longer than two pages, and assert the correct buttons and the correct row window per page; extend src/test/resources/web/html/object_pages/sys_log.html accordingly.

### reduce response time

if no prepared cached page is found, repeat the previous page with a 'processing' message and 'processing since 1 second', 2, 3 ... up to the timeout limit

include in the install.sh script the creation of a crontab job

create a job that checks for some users (the number of users to check should be defined in the config.yaml) if the 'uses_sandbox' is still valid and if not switch off the flag and set the 'last_update' time so that always the least updated users are checked with the next job run

set 'uses_sandbox' also when a user saves an own value: `sandbox_multi::save` inserts the user row without `set_uses_sandbox`, so a user who has changed only values may still get the standard page of the cache

**4. Backend job: sandbox page generation**
> Implement a backend job (queue-based) that regenerates the sandboxed HTML for a given user+view+object. On completion, write the result to the cache store keyed appropriately for that user's sandbox context, and mark it available for the frontend to fetch on next poll. Include a check to avoid enqueuing a duplicate job if one is already in flight for the same key.

**5. Reactive cache invalidation**
> Implement reactive invalidation: when a request finds the cached HTML for a view+object is stale (define staleness check — e.g. compare object's last-modified timestamp to cache timestamp), trigger the backend regeneration job instead of serving straight from cache, following the same stale-serve-with-refresh-flag pattern as sandbox users.

**6. Proactive invalidation via object dependency index**
> Implement a reverse index mapping object_id → list of dependent view cache keys. When an object is updated, look up dependents and enqueue regeneration jobs for each. Add a configurable limit on the number of dependent views invalidated per object update in a single pass, to prevent fan-out overload for widely-referenced objects (e.g. batch/throttle beyond the limit).

**7. Frontend polling with backoff**
> Implement frontend polling for pages served with the "refresh coming" flag: poll for the updated page with increasing interval (define starting interval and growth factor), up to a configured maximum number of attempts/time limit. On limit reached, fall back to [describe your auto-user/IP-whitelist fallback mechanism here — needs your existing spec, since I don't have those details].

**8. Request logging**
> Add a lightweight insert into the request log table for each page request, capturing at minimum: user_id, view_id, object_id, timestamp, and whether served from cache or freshly generated/regenerated.

Fill the gap: Compare with the actual spec for your existing "auto user and IP whitelist fallback" mechanism, so prompt 7's fallback description is a placeholder — you'll want to fill that in from your existing plan before comparing.

add to the config.yaml the size and age limit for the cache tables and use it to clean up the cache if needed

#### loading start of a slow page

`http/view.php` sends the start of the page (`frontend::send_loading_start`) before the page is
created, and the complete page follows it, so the document repeats the doctype, `<html>`,
`<head>` and `<body>` of the page. The browsers merge them by the html error recovery, but the
page is not valid html. Target: `render_url` returns the page without its document start when
the loading start has been sent, and the cached page keeps the complete document.

### prepare denial-of-service protection

limit the number of read requests per time unit by the webbrowser and auto switch to ip whitelist mode

count the number of db write requests by user and ip

add to config.yaml the max age for each db_cache_type

after each write to db_cache check if there are row older than defined in the setting and delete them using a prepared query

### denial of service test

The goal of this block is an end-to-end test that a flood of change requests first blacklists the abusing user and, if the abuse continues from more than one user, automatically raises the pod to user whitelist mode. The current protection is only the manual, file based whitelist in `src/main/php/web/server_guard.php` toggled from `http/server_admin.php` (state in `server_admin/state.json`); the automatic per-user rate limit, the database blacklist and the auto-switch to whitelist mode still have to be wired up. Build the prompts below in order: the first ones add the enforcement and the make-it-testable config knobs, the later ones are the actual DoS test that lowers those knobs, simulates the flood and asserts the reaction.

wire the existing `max change` config (config.yaml at `zukunft.com > system configuration > user > default > backend > max change > daily > ip user`, currently 1000 and only defined) to real enforcement: count the change requests a user has made in the configured period and reject a change that would exceed the limit. Add a second daily limit `logged in user` next to `ip user` so a registered user has its own threshold, and read both through the normal config accessor (the same path used for other `system configuration` values) instead of a hard coded number. Confirm no superglobals are read inside the enforcement method - the requesting user must be passed in as a parameter.

when a user exceeds its `max change` daily limit add that user to the database blacklist (the fallback that `server_guard.php` and `http/server_admin.php` already refer to as "the database based blacklist") and from then on reject every further change request from that user with a clear user_message that tells the user why the change was refused and how to contact the admin. Keep the blacklist in the database, not in the file based `user_whitelist.txt`, so the manual whitelist and the automatic blacklist stay independent.

add a new system configuration knob `user whitelist auto switch` = the number of distinct blacklisted users within the detection period that automatically activates the user whitelist mode (the same `user_whitelist_active` flag in `server_admin/state.json` that the admin page toggles). Default it to a high, production-safe value. When the number of freshly blacklisted users reaches this threshold, set `user_whitelist_active` to true exactly as the admin page would, and log a warning so the admins see why the pod switched to whitelist mode.

write the denial of service test itself (a dedicated test, e.g. under `src/test/php/` following the existing test structure, runnable via `php test_unit.php`, admin via the IP_ADMIN fallback on the CLI). As the first step the test must lower the two knobs to test values and remember the previous values so it can restore them at the end: set the `max change` daily limit for `ip user` and for `logged in user` to a very low number (e.g. 2 changes per period) and set `user whitelist auto switch` to 2 users. Assert that reading the knobs back returns the lowered values before continuing.

in the same test simulate one user that sends more change requests than the lowered `max change` limit in a short period. Assert that after crossing the limit the user is added to the database blacklist, and assert that the next change request from that already-blacklisted user is rejected (the change is not stored and the returned user_message says the request was refused). The user whitelist mode must still be inactive at this point because only one user has been blacklisted (threshold is 2).

extend the test with a second user that also sends too many change requests in a short period. Assert that once the second distinct user is blacklisted the `user whitelist auto switch` threshold of 2 is reached and `user_whitelist_active` in `server_admin/state.json` flips to true automatically. Then assert that an ip user (anonymous, not logged in) change request is now rejected by `server_guard.php` with the `optional/user_reject.html` reject page, and assert that the server admin page (`http/server_admin.php`) reports the user whitelist as active - check the rendered state that the page reads via `read_state()` / shows as "User whitelist: active".

as the final step of the test reset everything to the pre-test state: restore the `max change` daily limits and the `user whitelist auto switch` knob to their remembered default values, clear the two test users from the database blacklist, and switch the user whitelist mode off again through the same code path the server admin page uses to deactivate it (the `toggle user whitelist` POST action in `http/server_admin.php`), leaving `user_whitelist_active` false in `server_admin/state.json`. Assert that after the reset a normal change request from a fresh user succeeds again, so the test is self-cleaning and leaves no active whitelist or blacklist behind.

### distributed denial of service test

This block is the IP based sibling of the denial of service test above: instead of one logged in user flooding change requests, many different IP addresses each send too many requests in a short period, and the pod must blacklist each abusing IP and, once more than one IP is abusing, automatically raise the pod to IP whitelist mode. The existing pieces are the IP branch of `src/main/php/web/server_guard.php` (`ip_whitelist_active`, `server_admin/ip_whitelist.txt`, `ip_allowed()` with CIDR matching, `optional/ip_reject.html`), the IP toggle in `http/server_admin.php`, and the initial `ip_blacklist.json` (see `src/main/php/cfg/const/files.php::IP_BLACKLIST_FILE` and the `ip_ranges` test constants). The automatic per-IP request rate limit and the auto-switch to IP whitelist mode still have to be wired up. Build the prompts below in order, same as for the single-user test: enforcement and testable config knobs first, then the actual distributed test.

add a per-IP request rate limit: count the requests coming from one client IP (`$_SERVER['REMOTE_ADDR']`, passed in as a parameter, never read as a superglobal inside the enforcement method) within a configured period and reject requests from an IP that exceeds the limit. Add the knob to config.yaml next to the existing `max change` values, e.g. `zukunft.com > system configuration > user > default > backend > max requests > per minute > ip` for the raw request flood limit (distinct from `max change` which counts stored changes), and read it through the normal config accessor. Note that a DDoS is about request volume, not only stored changes, so this limit must also cover anonymous read/GET requests that never reach the change logic.

when an IP exceeds its request rate limit add that IP (or its /32 resp. /128 range) to the database IP blacklist that `server_guard.php` and `http/server_admin.php` already refer to as the fallback, reusing the same blacklist storage that `ip_blacklist.json` seeds. From then on reject every further request from that IP early in `server_guard.php` with `optional/ip_reject.html`, the same page an active IP whitelist uses for a non-listed IP. Keep the automatic IP blacklist independent of the file based `ip_whitelist.txt` so the manual whitelist and the automatic blacklist do not overwrite each other.

add a system configuration knob `ip whitelist auto switch` = the number of distinct blacklisted IPs within the detection period that automatically activates the IP whitelist mode (the `ip_whitelist_active` flag in `server_admin/state.json` that the admin page toggles). Default it to a high, production-safe value. When the number of freshly blacklisted IPs reaches the threshold, set `ip_whitelist_active` to true exactly as the admin page would, and log a warning so the admins see why the pod switched to IP whitelist mode. Note that activating an empty IP whitelist locks everyone out (the warning already emitted by `server_guard::warn_if_empty_ip_whitelist`), so on the auto-switch the current admin / server IPs must be seeded into `ip_whitelist.txt` first.

write the distributed denial of service test itself (a dedicated test under `src/test/php/`, runnable via `php test_unit.php`, admin via the IP_ADMIN fallback on the CLI). As the first step lower the two knobs to test values and remember the previous values for restore at the end: set the per-IP `max requests` limit to a very low number (e.g. 2 requests per period) and set `ip whitelist auto switch` to 2 IPs. Assert that reading the knobs back returns the lowered values before continuing. Since the CLI has no real remote address, drive the requests through a helper that lets the test set the client IP per request (the same value `server_guard.php` reads from `REMOTE_ADDR`), so the test can simulate distinct source IPs.

in the same test simulate one IP address that sends more requests than the lowered per-IP limit in a short period. Assert that after crossing the limit that IP is added to the database IP blacklist, and assert that the next request from that already-blacklisted IP is rejected by `server_guard.php` with the `optional/ip_reject.html` page (403). The IP whitelist mode must still be inactive at this point because only one IP has been blacklisted (threshold is 2).

extend the test with a second, different IP address that also sends too many requests in a short period. Assert that once the second distinct IP is blacklisted the `ip whitelist auto switch` threshold of 2 is reached and `ip_whitelist_active` in `server_admin/state.json` flips to true automatically. Then assert that a request from a further, non-whitelisted IP is now rejected with `optional/ip_reject.html`, that a request from an allowed IP in `ip_whitelist.txt` still passes, and that the server admin page (`http/server_admin.php`) reports the IP whitelist as active - check the rendered state it reads via `read_state()` and shows as "IP whitelist: active".

as the final step reset everything to the pre-test state: restore the per-IP `max requests` limit and the `ip whitelist auto switch` knob to their remembered default values, clear the test IPs from the database IP blacklist, and switch the IP whitelist mode off again through the same code path the server admin page uses to deactivate it (the `toggle ip whitelist` POST action in `http/server_admin.php`; note that only a full-access admin may switch the IP whitelist off, restricted admins may not), leaving `ip_whitelist_active` false in `server_admin/state.json`. Assert that after the reset a normal request from a fresh IP succeeds again, so the test is self-cleaning and leaves no active whitelist or blacklist behind.

## fine-tuning for next launch

add to the .env (and sample) parameter for the api to allow the cache (or deny) so that e.g. the api for the config just reads the env file checks the user / token and than returns the message from cache one-to-one. Review the debug call so that &debug=9 basically shows only these main steps

### security with low prio

still open (deliberately skipped as too risky / too large to change safely without a test run):
Content-Security-Policy is not set - needs an audit of the frontend inline styles first (the other
headers are in place). [the api-write anti-csrf gap and the in_array method detection are now FIXED -
see "security before go live" 2026-07-21; the api write path is enabled with origin + X-CSRF-Token +
checked code_id setters, but was previously dead code so it needs an end-to-end write test before
production.] the bcrypt DUMMY_PW_HASH is pinned at cost 12 while real hashes use the runtime default
cost - equal on
php 8.4 (default 12) but diverges on any php where the default is 10, re-opening the timing oracle the
dummy prevents; derive the dummy from the same cost (skipped: touches auth timing, wants a careful
test). save_user() has no general can_change() gate (safe today because no write caller passes an
attacker-influenced target, latent defense-in-depth; skipped: a guard risks breaking a normal user
saving their own profile without a test run). api/job (api/job/index.php) and api/changeLogList are
gated only by `id > 0` and leak another user's job / change-history metadata; api/job wants an owner
filter (skipped: job ownership model unclear), api/changeLogList is largely intended for the public
graph (needs an explicit access decision). login and the password-reset email have no throttle -
covered by the planned rate limiter, ensure it also bounds the reset endpoint. informational
(injection review): sql_par_field_list::par_sql() (line 785) builds inline unescaped sql but only into
`$qp->call`, the documented never-executed sample string - add a guard/comment so it is never routed
into exe(); finish deprecating sql_db::sf() in favour of bound parameters.

### Prio 2

allow at least admin users to overwrite the impact and usage via GUI

add to /docs/llm/* that instead of "is instance of" a const array should be used for a more specific selections

### fine-tuning for the next launch — backlog moved out of pending.md to keep the high-prio list small

before the program or database upgrade script are started the actual program version should be check and the execution should be rejected if there is no mathing script or no new version

before the database upgrade is executed the program should always be updated first, because the upgrade script is part of the program

if ip and user whitelist configuration are switched off and the server is back to the normal stat copy the backup /optional/index.html page to the www root to restore the normal frontpage.

create release scripts for major, main, minor and micro releases, which increase the specific release number and reset the minor release number e.g. main changes from 1.2.3.4 to 1.3.0.0

Create a page named 'create_release.php' that can be started on a development pc and starts test.php and if successful, increase the version and created a merge request to the release branche. This script can only be started if the development branch is checked out

Create a page named 'deploy_to_prod.php' that can be started on a test environment instance that starts test.php and if successful, deletes all test script (/test/* and /src/test/), creates a merge request to the master branche. This script can only be started if the .env ENV=test .

add to the 'create_release.php' page a refresh of the prod database to the test server

### tutorial

add a few tutorial pages that explain:

The main start page shows the "most relevant" global problems with the solution that most likely can fix these issues

"Most relevant" is defined by an extended UN DALY Index that includes physical needs and security called "Happy Time Point". Click on the blue Links for more details.

If you wonder how the list is calculated you can click on the number to see more details. The calculation is based on many assumptions and yes, they can be wrong.

Ich you create an account and log in, you can change the assumptions. The list is than adjusted based on your personal assumptions, but only for you.

Other user still see the original list, but they can see, that you have done some changes and they can also use your assumptions if they want.

So each your has its own "sandbox", that never changes, but can see everything that other users have done.

### fill the screen

for big screens add more data so that the screen is filled or increase the font size

### speed

check why the database loading takes longer if more data ist added and increase the cache usage

### workflow

add a formula add fail workflow to add a formula similar to src/test/resources/web/html/workflow/add_triple_fail_wf11

add a formula change fail workflow to change a formula similar to src/test/resources/web/html/workflow/chnage_triple_fail_wf12

add a formula del workflow fail similar to delete the added formula similar to src/test/resources/web/html/workflow/del_word_fail_wf10

add a value change workflow to change a value similar to src/test/resources/web/html/workflow/change_triple_wf5

add a value del workflow similar to delete the added value similar to src/test/resources/web/html/workflow/del_triple_wf6

add a value add fail workflow to add a value similar to src/test/resources/web/html/workflow/add_triple_fail_wf11

add a value change fail workflow to change a value similar to src/test/resources/web/html/workflow/chnage_triple_fail_wf12

add a value del workflow fail similar to delete the added value similar to src/test/resources/web/html/workflow/del_word_fail_wf10

reduce the number of load and save calls

check that save() never fails add() silently (the rule is coding.md line 56 "never fail silently"; what is still missing is the audit that every save/del path complies)

in test_triples base the fill_url_array on the a ..._filled() function that returns an object and create the url_array using a object_to_url function. Note

for each positiv workflow test create a negativ with the test cases that can fail, like 'add_word_fail_wf9' for 'add_word_wf1'.

make sure that all selectors create a hidden form field with the original values as done in sandbox::share_type_selector

create function like src/main/php/shared/helper/Translator.php::text_db_field for alle types that are part of src/main/resources/db_code_links

see /docs/llm/coding.md and in union queries created by the sql_creator the parameters are added to the par array, but if the parameter name matches, the parameter should not be repeated.

write a coded check in unit/coding_rule_tests.php that the $test_names are unique for all tests (the rule itself is coding.md "Keep $test_name short but unique")

after adding a word the word as it has been saved in the database should be shown. Because the db id is not yet known, that word name should be used to load the word. this implies that the url for /src/test/resources/web/html/workflow/add_word_wf1/wf1_edit_back_edit_save_cancel_edit_save_add_confirmed_url.txt should contain '"url_part_back": {"mask_id": "word_default", "name": "System Test Word"}' using the short url var for the name 'k'

update the confirm change view to shows the user changes (based on the '8' prefixed values) and call the page when in the word edit view save is pressed

complete the 'to_url_array' function for all word fields e.g. the sandbox fields and add a TODO that this should be moved the test object because it will probably only be used for testing. But this can only be decided after the workflows are complete

add a snap timestamp to the change log. The snap timestamp is the time when the user has called the edit view that he used to apply the changes so the db snap that has been the base for the change. Even if live update of the edit view would be possible, this is not recommended not tp break the user workflow. The max would be to show a refresh icon so that the user could refresh the edit view, but this is prio 4.

in the view 'Change word' adjust the url on the save button so that it fix the error messages 'url key "mask_id" is missing, url mapper for "mask" is missing, url mapper for "id" is missing, url mapper for "back" is missing, url mapper for "confirm" is missing, url mapper for "Name" is missing, url mapper for "py" is missing, url mapper for "Description" is missing, url mapper for "Plural" is missing, url mapper for "d" is missing, url mapper for "s" is missing, url mapper for "sp" is missing' caused by calling the url 'http://localhost/http/view.php?mask=3&id=259&back=259&confirm=1&Name=USD&py=3&Description=ISO+4217+alphabetic+code+for+the+United+States+dollar.&Plural=&d=0&s=1&sp=1' ; the expected result is that it should show the "Confirm update" view with the changes that the user has done and after pressing confirm that database row should be updated and the user should see th original page again, but with the updates , create first unit tests for the workflow using src/test/php/unit_workflow/all_workflow_tests.php

test.php gates this call under the WORKFLOW_TEST const, while the other DB-write tests run under a separate WRITE_TEST const. By folding the write workflow into all_workflow_tests::run, the write workflow now runs whenever WORKFLOW_TEST is on — independent of WRITE_TEST. That matches your "never differ" goal (it's how test_workflow.php already behaves — no WRITE_TEST gate there), but it does mean a WORKFLOW_TEST=true, WRITE_TEST=false run will now touch the DB.

move the field name const for all objects that might use the change_confirm view to src/main/php/shared/const/fields similar to src/main/php/shared/const/fields and use the shared ALL_FIELDS const to order the fields in the confirm_change view e.g. user_db, component_links

create a const for all db field comments e.g. move 'the user-specific geolocation change' in sandbox_value to a VALUE_GEO_COM const

fill in all placeholder

add all missing

use the '8' prefixed values (urlVar::PRE) to create a complex parallel change workflow. To detect the real user change requests and prevent overwriting other user change during the edit view is shown
-> test wordflow
1. user_a opens the edit view
2. user_b open the edit view and changes the phrase type
3. user_b press save and the changed phrased type is written to the database
4. user_a changes the description and press save
5. the changes of user_a are checked against the status when the edit mask has been opened and only the description is updated
6. the phrase type is left as user_b has changed it

check that all api interfaces can load user specific data independent of the session user

check the open api definition and the openapi check script and suggest updates in the definition and the script

### frontend requests

If the frontend requests data from the backend, the backend sends cached data without refresh whenever possible

but the backend adds a refresh trigger th the cache

the triggers are picked up by the crontab job and the cache is refreshed

a pure html frontend tries retries after an increasing time period to get the updated cache from the backend and stops the retry if it has received the update

a js frontend can use subscribe to get the updated cache data

additional the cache can be updated by time or by trigger words without frontend request

separate the api $db_con var from the frontend and backend

### word frontend

add a 'Word all values' view that show the values related to a word in up to 4 columns. For the column headline the four phrases with the most number of related values

apply the use of the html_base

add the component "formulas of parents" (the formulas of the parent object connected with the verb 'is a') also to the triple default view below the direct linked formulas, as in the word default view

rename component "change log word" to "change log term" or add "change log triple"

show the description of the word in the word default page on the left 1/3 of the screen

The default view for a word should have four columns for width screens > 2800 pixel (config parameter):
1. a group of components with the description, the aliases / symbols and other related phrases
2. a group with the most relevant value by impact and if it exists a chart on the top and the position type 'side_or_first_below'
3. a group with the most relevant formulas and results (and later a result charts, just create a TODO) and the position type 'side_or_last_below'
4. the tab switch itself is done (ui_list::view_tab_box renders the Views / Changes / My / Others
   tabs with the preview placeholder and the view and switch buttons); what is missing is the
   miniature preview instead of the placeholder and the position type 'side_or_last_below'

add the values as a table where the word ist used to the word_default view using 2/3 of the screen width where often used phrases are column heads and the phrases are shown using a tree view

mainly copy the word default view to the triple default view

### word add view (missing parts of the retired http_old/word_add.php)

the legacy controller http_old/word_add.php has been replaced by the word_add view (views::WORD_ADD_ID). The plain "create a word" case is fully covered by the new view (it even adds description, plural, default view, share and protection type plus the confirm step), but the following features of the old controller have no equivalent yet. Add them to the new view.

allow the user to link the new word to an existing word while adding it, as the old controller did with the url parameters 'add', 'verb' and 'word': add a verb and a target phrase selector to the word_add form, read them in web/word/word.php::url_mapper via url_var::VERB and url_var::WORD and, after the word has been created, save the corresponding triple. Without this the link parameters are silently dropped

the "Add similar word" button of the words linked to a word (see "## lists that no frontend function shows") presets the verb, the word and the phrase type of the word_add view with the url_var codes (url_var::VERB 'b', url_var::WORD 'w', url_var::TYPE 'y' resp. url_var::PHRASE_TYPE 'py'), never with human readable keys. The preset of the phrase type via the url is part of this

add the alternative "link an existing word" path of the old controller: a submit without a new name but with an existing word, a verb and a target word must create only the triple and not a new word. Extend web/word/word.php::input_valid with the old combined check "Either enter a name for the new word or select an existing word to link" instead of only the empty name warning of sandbox_named::input_valid

add the duplicate name pre-check of the old controller to web/word/word.php::input_valid: check via the term namespace (word, triple, formula and verb) if the name is already used and show the message of cfg/phrase/term.php::id_used_msg_text on the edit form. At the moment a name collision is only detected by the backend during the save, so the user gets the error only after the confirm step

add the duplicate and reverse link check of the old controller to web/word/triple.php::input_valid (which today only checks that both phrases are set): warn with '... already exists' if the triple exists in the same direction and with 'The reverse of ... already exists. Do you really want to add both sides?' if only the reverse link exists. This is needed for the triple_add view as well, not only for the word_add view

### word edit view (missing parts of the retired http_old/word_edit.php)

the legacy controller http_old/word_edit.php has been replaced by the word_edit view (views::WORD_EDIT_ID). All fields of the old controller (name, plural, description, phrase type and default view) are part of the new edit form and the save now runs through the confirm step. Its only remaining caller was the 'switch' button of the view box (web/view/view.php::switch_link, used by web/component/execute/ui_list.php::view_tab_box), which called /http/word_edit.php?id=<word>&d=<view>&confirm=1 and wrote the new default view with one click. The switch now opens the edit view of the object with the target view preset (url_var::VIEW, the edit view id given by the caller) and saves it through the confirm step, so the following parts are still missing.

the unused one-click path: frontend.php::url_to_html still calls $dbo->save_view($new_view_id) for rest_ctrl::PAR_VIEW_NEW_ID 'new_id', but web/sandbox/sandbox_named.php::save_view is an empty stub that returns an ok user_message without writing anything; remove the stub and the 'new_id' path, because the switch writes through the confirm step. Add a test that the default view of the word is really changed in the database after the confirmed switch

the old controller answered an empty name with the hint 'An empty name should never be saved. Please delete the word instead.'; the new flow only shows the generic msg_id::NAME_EMPTY warning of sandbox_named::input_valid. Add the hint to delete the object instead to the empty name warning of an edit view (not of an add view)

### view add view (missing parts of the retired http_old/view_add.php)

the legacy controller http_old/view_add.php has been replaced by the view_add view (views::VIEW_ADD_ID), which the 'add view' button of the navbar already uses. The new form has all fields of the old controller (name, description and view type) plus the view style, the share and the protection type, and it saves through the confirm step. The remaining callers of the old controller were the legacy render path web/view/view.php::dsp_navbar_html (only used if html_base::UI_USE_BOOTSTRAP is false) and the 'add view component' button of view.php resp. view_exe.php::linked_components; both now call url_new(views::VIEW_ADD_ID, ...). The following parts of the old controller have no equivalent yet.

after a new view has been created open the view edit view (views::VIEW_EDIT_ID) for it, so the user can directly add the components: the old controller showed the new view with its component list (view::dsp_edit) instead of just returning to the calling page, and it carried the TODO to set the new view as the default view of the sample term. Today the view add view only creates the view and goes back, so a new view stays empty and the user has to find it again to add any component

add the sample word of the old controller ('word' url parameter, used to simulate how the new view looks for a real term) to the view add and the view edit view. Without it the user creates a view without seeing its effect

the phrase type resp. view type could be preset via the url ('type') in the old controller. This is not possible in the new view for the same reason as for the word add view (frontend::url_has_object_values, see the word edit view section above)

### view edit view (missing parts of the retired http_old/view_edit.php)

the legacy controller http_old/view_edit.php has been replaced by the view_edit view (views::VIEW_EDIT_ID), which the 'change view' link of the navbar and the 'design the view' button of the view selector already use. The new form has all fields of the old controller (name, description and view type) plus the view style, the share and the protection type, and it saves through the confirm step. But the old controller was not only a form for these fields, it was the view designer, and that part is completely missing in the new view.

complete the component list of the view edit view (views::VIEW_EDIT_ID): it links an existing component, unlinks one and changes its order number, but the old controller could also create a new component and link it ('entry_name' plus 'new_entry_type') and move a component up or down ('move_up' / 'move_down', using view::entry_up and entry_down). Reuse the component add view (views::COMPONENT_ADD_ID) with the view preset and add a test per step

add the sample word to the view edit view as well ('word' url parameter of the old controller, the term used to simulate how the view looks with real data), see the view add view section above

remove what is left of the legacy view designer code: the DSP_COMPONENT_* consts in shared/api.php, which no code uses since view::dsp_edit and linked_components are deleted, view::dsp_navbar_no_view without caller and view::dsp_navbar_html (only used if html_base::UI_USE_BOOTSTRAP is false)

### view del view (missing parts of the retired http_old/view_del.php)

the legacy controller http_old/view_del.php has been replaced by the view_del view (views::VIEW_DEL_ID), which the 'delete the view' button of the view selector already uses. The new view shows the name of the view to delete and writes the delete through the confirm step, so it covers the yes/no dialog of the old controller completely. No feature of the old controller is missing, but the delete itself is not protected.

add an in-use check to the delete of a view: web/view/view.php has no input_valid override, so unlike web/word/word.php::input_valid (msg_id::DELETE_IN_USE via is_in_use) a view can be deleted even if it is still the default view of a word or a triple, or if components are still linked to it. Add the check to the frontend view object (and the matching negative test) so the user gets a warning instead of dangling references. The old controller did not check this either, so this is not a regression of the migration but a gap of both

### component edit view (missing parts of the legacy web/component/component.php::dsp_edit)

The following parts have no equivalent yet and block the removal (see the TODO Prio 1 at component.php:883).

the preview of the component edit view renders the component for the sample phrase of the url (`url_var::SAMPLE_PHRASE`, posted again as a hidden field); open: no page link carries the sample phrase yet (e.g. the component list of the view edit view or a word page that opens a component), and the title does not name it ('Edit the view component "<name>" (used for <word>)' of the old page)

add the list of the views that use a component to the component edit view: dsp_edit showed it with component::linked_views (component.php:1024) as a table with one row per view (view::name_linked), an unlink button per row and an 'add new' button that reopened the edit mask with 'add_link=1&word=<id>' to link a further view. The component_edit view has no such component, and the 'system form linked views' component of component_add is not a replacement, because component_types::FORM_TABLE_LINKED_VIEWS resolves via system_form::form_table_linked_view to sandbox::view_selector, i.e. to a single dropdown to pick one view. Reuse the component_link views (views::COMPONENT_LINK_ADD_ID ff) for the link and the unlink step and add a test per step. The unlink button of the old function was a placeholder anyway, see the component::btn_unlink entry in the '$back parameter' section above

add the change log to the component edit view: dsp_edit showed it with component::dsp_hist (component.php:1084) in a 'Changes' box with the fallback text 'Nothing changed yet.'. The component 'change log component' (component type change_log, code id change_log_component) is already defined in src/main/resources/messages/system_views.json but is used by no view, so it is enough to add it to the component_edit view together with the 'system sub title log' heading, the same way word_edit pairs the two

add the link change log to the component edit view: dsp_edit showed it with component::dsp_hist_links (component.php:1106) in a 'Link changes' box with the fallback text 'No component have been added or removed yet.'. Unlike the change log this has no component at all: shared/types/component_types.php has no const and web/component/component_exe.php has no match entry for web/log/user_log_display::dsp_hist_links. Add the component type, the executor entry and the component in system_views.json. The same is missing for the view, the value and the formula, so add one component type that reads the object from the db_object of the view instead of one per class

add a delete button to the component edit view: dsp_edit rendered it via dsp_form_end with url_back(views::COMPONENT_DEL_ID, ...) (component.php:899), the component_edit view ends with the cancel and the save button only. This is not only a missing button: the only other links to views::COMPONENT_DEL_ID are in view.php resp. view_exe.php::linked_components, which are dead as well (see the view edit view section above), so the component del view has no live caller and a component cannot be deleted from the frontend at all

remove web/component/component.php::dsp_hist and dsp_hist_links once the parts above are part of the component_edit view (linked_views and btn_unlink are deleted; the unlink button of a linked view is written like `word::btn_unlink($link_id, $url_arr)`); dsp_hist and dsp_hist_links of the component have no caller

### formula add view (missing parts of the retired http_old/formula_add.php)

the legacy controller http_old/formula_add.php has been replaced by the formula_add view (views::FORMULA_ADD_ID). The new form has all fields of the old controller (name, formula expression, description, formula type and the 'need all values' flag) plus the latex expression, the default view, the share and the protection type, and it saves through the confirm step. The old controller had no caller left in the program code, only in a commented out block of src/test/php/unit_ui/formula_ui_tests.php that calls the page of the productive server via file_get_contents. The following parts have no equivalent yet.

assign the new formula to a phrase while adding it, as the old controller did with the 'word' url parameter (formula::link_phrase_and_save after the save): a formula that is not assigned to any phrase is not shown anywhere, so today a formula added via the formula add view disappears for the user. The add link of the formula list of a word or triple (web/component/execute/ui_list.php::formula_add_link) already carries the phrase as url_var::PHRASE, but web/formula/formula.php::url_mapper does not read it. Add the phrase selector to the formula add form, read it in web/formula/formula.php::url_mapper and save the formula link after the formula. The old check 'Word missing; Internal error, because a formula should always be linked to a word or a list of words.' belongs to this, but as a user warning of formula::input_valid, not as an internal error

add the missing input checks to web/formula/formula.php::input_valid, which today does not exist, so only the empty name warning of sandbox_named::input_valid is shown: warn if the formula expression is empty ('Formula text missing; Please define how the calculation should be done.') and if the name is already used by a word, verb, triple or formula (the term namespace check of the old controller via formula::get_term and term::id_used_msg_text, see also the word add view section above)

show the phrase the new formula is created for in the title of the formula add view: the old page opened with 'Add new formula for <word>' (web/formula/formula.php::dsp_edit at :831, using the word of the calling page), the new view has the fixed title 'Add a new formula'. This is part of the phrase assignment above: as long as the view does not know the phrase, neither the title nor the preselection of the phrase selector can show it

### formula edit view (missing parts of the retired http_old/formula_edit.php)

the legacy controller http_old/formula_edit.php has been replaced by the formula_edit view (views::FORMULA_EDIT_ID), which the 'change formula' button already uses (web/formula/formula.php::VIEW_EDIT). The new form has all fields of the old controller (name, formula expression, description, formula type and the 'need all values' flag) plus the default view, the share and the protection type, it shows the assigned words and triples, the results, the related formulas and the change log, and it saves through the confirm step. The old controller had no caller left in the program code, only in commented out blocks of src/test/php/unit_ui/formula_ui_tests.php and src/test/php/unit_write/formula_write_tests.php. What is missing is the maintenance of the phrase assignments.

make the assigned words and triples of the formula edit view (views::FORMULA_EDIT_ID) changeable: today they are only shown as links. The old controller could link another phrase to the formula (url_var::LINK_PHRASE 'fl' -> formula::link_phrase_and_save), unlink a phrase (url_var::UNLINK_PHRASE -> formula::unlink_phrase) and show a phrase selector to pick the phrase to link ('add_link'). Add an unlink button per assigned phrase and one add button with a phrase selector, both writing through the standard confirm flow, and add a test per step. This is the same missing assignment as in the formula add view above, so solve both together

restore the guard that a special formula may only be changed by an admin: the old page hid the expression field if formula::is_special (a formula like 'this' or 'next', whose result is hardcoded) and the user is no admin (web/formula/formula.php::dsp_edit at :869), the new form always shows it, because web/component/execute/system_form.php::form_formula_expression has no such check. Found while checking http_old/formula_add.php, which rendered its form with the same dsp_edit, but a new formula is never special, so this affects the edit view only

after a formula has been changed the results that depend on it must be updated: the old controller had the trigger for it (formula::needs_res_upd -> assign_phr_lst, with the calc call already commented out). Check whether the backend save of a formula updates the depending results and if not, add the update and a test that a changed formula expression changes the result of an assigned phrase

### formula del view (missing parts of the retired http_old/formula_del.php)

the legacy controller http_old/formula_del.php has been replaced by the formula_del view (views::FORMULA_DEL_ID), which the 'delete formula' button already uses (web/formula/formula.php::VIEW_DEL). The new view shows the name of the formula to delete and writes the delete through the confirm step. The old controller had no caller left in the program code, only in the commented out block of src/test/php/unit_ui/formula_ui_tests.php. What is missing is that the user is told what really happens with the formula.

tell the user in the formula del view (views::FORMULA_DEL_ID) if the formula is only excluded and not removed: the old controller asked 'Exclude "<name>"?' instead of 'Delete "<name>"?' if formula::is_used() was true, because a formula that is still used by another user or by a result can only be excluded, not deleted. The new view always says 'delete'. Show the exclude wording (and the reason) if the object is still in use, best as a shared solution for all del views, because the same applies e.g. to the view del view (see the section above) and to the word del view, where web/word/word.php::input_valid already warns with msg_id::DELETE_IN_USE via is_in_use

### value add view (missing parts of the retired http_old/value_add.php)

the legacy controller http_old/value_add.php has been replaced by the value_add view (views::VALUE_ADD_ID), which the 'add value' button already uses (web/html/button.php::add_value with url_new(views::VALUE_ADD_ID)). The new form has the value, the description, the source, the value type, the view style, the default view, the share and the protection type and it saves through the confirm step, so it has more fields than the old controller. But the phrases of the value, which are its key, are only a free text 'group' field, and the conversion of the user entry is lost.

give the value add view (views::VALUE_ADD_ID) the phrases of the new value: the old controller took them from the url ('phrase1', 'phrase2', ... with the matching 'type1', 'type2', ... to preselect the phrase type, or 'phrases' as a comma separated id list) and preloaded the value with them, so that 'add a new value similar to <phrase list>' really preselected the phrases of the calling page. The new view has only the free text field url_var::GROUP_NAME ('gn'), and the prefill is switched off in the button itself (web/html/button.php::add_value, '// TODO Prio 2 activate  //$url_phr = $phr_lst->id_url_long();'). Add a phrase selector to the value add form, fill it from the url of the calling page and activate the prefill in the button

call the value conversion again when a value is saved: cfg/value/value_base.php::convert() (it removes spaces and thousand separators from the user entry and sets the number) is no longer called by any live code, only the retired controllers called it. Check where the user entry of the value form (url_var::VALUE 'v') is converted to the database number today, add the conversion to the write path of the value if it is missing and add a test with a user entry like "1'000"

### value edit view (missing parts of the retired http_old/value_edit.php)

the legacy controller http_old/value_edit.php has been replaced by the value_edit view (views::VALUE_EDIT_ID), which the 'change value' button already uses (web/value/value.php::VIEW_EDIT_ID). The new form has the same fields as the value add view (value, description, source, value type, view style, default view, share and protection type) and it saves through the confirm step. The old controller had no caller left in the program code, only in commented out blocks of the value tests (and in the meanwhile deleted dead class web/user/user_display_old.php). The missing parts are the same as for the value add view plus the check of an empty value.

show and change the phrases of a value in the value edit view (views::VALUE_EDIT_ID): the old controller loaded the value by id including its phrases and let the user add or remove a phrase ('phrase1', 'phrase2', ... with the matching 'type1', 'type2', ...), showing the form again after each change. The new view has only the free text field url_var::GROUP_NAME ('gn'), which is even empty in the rendered page, so the phrases of a value can neither be seen nor changed. Solve it together with the phrase selector of the value add view (see the section above)

select the time of a value in the value edit view (views::VALUE_EDIT_ID), which the old controller offered as a time selector next to the phrases: the default selection follows the time phrase of the value, e.g. for Q1 as the first quarter of a year the four quarters of that year, for the triple "Q1 of 2018" the triples of this year, and for a Q1 that is a wikidata qualifier a general time selector. Solve it together with the phrases of the value (see above)

add web/value/value.php::input_valid, which does not exist today, so an empty number is saved without any warning: the old controller answered an empty value with 'An empty number should not be saved. Please delete/exclude the value instead.' and used the value from the database as a fallback if only the phrases had been changed. Add both, with a negative test for the empty value

### view select page (missing parts of the retired http_old/view_select.php)

the legacy controller http_old/view_select.php ('Select the display format for "<word>"') has no mask of its own in the new frontend. Its replacement is the list of the alternative views in the edit icon menu of the navbar (sandbox::menu_view_items_ui), which offers each view of the object to open and to switch to; the change log that the old page appended via word::log_view is a tab of the view tab box (web/component/execute/ui_list.php::view_tab_box). The switch of an alternative view opens the edit view of the object with the view preset and saves it through the confirm step. What is missing:

add the 'design the view' and the 'delete the view' entry to each alternative view of the edit menu: the old page offered them per view (view::selector_page), so a view could be edited or deleted directly from the object page. Use the standard views views::VIEW_EDIT_ID and views::VIEW_DEL_ID and remember that a delete must only be offered if the user may delete the view

the 25 snapshots of `views_by_object/` show the alternative views nowhere, because the test render (`test_base::assert_view_html`) does not pass the type cache and the page object to the edit menu; the menu of these snapshots has only the "customize" entries

the description of the component type "view tab box" still says "tab box with the related views (preview plus open and switch buttons) and the change log" (`component_types::VIEW_TAB_BOX_COM`, `db_code_links/component_types.csv`, `base_views.json`, `system_views.json`); the tab box now has only the change log, so the description and its seed rows should say so

### verb list view (missing parts of the retired http_old/verbs.php)

the legacy controller http_old/verbs.php ('Word link types', the list of all verbs for the admin user) has a mask in the new frontend: the verbs view (views::VERBS_ID). But the view is defined in src/main/resources/messages/system_views.json with a name, a description and the code_id 'verbs' only and has no components, so the verbs view shows an empty page and the verb list is nowhere visible. The old page had no caller in the program code either, so the verbs can currently not be seen or maintained in the frontend at all.

add a component to the verbs view (views::VERBS_ID) that shows the list of all verbs with the name, the reverse name, the description and the usage of each verb, and give each row an edit and a delete button plus one add button for the list, using the existing verb masks views::VERB_ADD_ID, views::VERB_EDIT_ID and views::VERB_DEL_ID. Only an admin may change a verb, so show the buttons only for an admin user. Add a page test with the html snapshot of the view

remove or rewrite web/verb/verb_list.php::dsp_list, the renderer of the old page: it has no caller any more since http_old/verbs.php is retired, it builds the item urls from a hard coded script name ('link_type_edit.php' and 'link_type_add.php'), and these two scripts do not exist in the program at all, so even in the old page the links were dead. The new list component must build its urls with html_base::url_new and the views consts

### user settings view (missing parts of the retired http_old/user.php)

the legacy controller http_old/user.php (the settings page of the user) has a mask in the new frontend: the user view (views::USER_ID), which the user reaches with the 'settings' link of the navbar (api::SETTINGS_REL). The new view shows 'Open issues related to you' (the same as the old dsp_errors of the user), but the main component is only the text 'user_setting placeholder' (see the snapshot src/test/resources/web/html/views_by_id/user/74_user.html). The old controller had no caller in the program code any more, only in the meanwhile deleted dead class web/user/user_display_old.php, and it would fail anyway, because it calls user_ui::dsp_sandbox, which existed only in that dead class. So the following parts of the old page have to be built in the new view.

replace the 'user_setting placeholder' component of the user view (views::USER_ID) with the real user settings form: web/user/user.php::form_edit already creates it (name, email, ...). Save the change through the standard confirm flow and add a page test

show the user sandbox in the user view (views::USER_ID): the old page listed under 'Your changes, which are not standard' all objects that the user has changed for himself only (words, triples, values, formulas, formula links, views and components) and offered an undo per object that removed the user overwrite (del_usr_cfg, called via the url parameters 'undo_word', 'undo_triple', 'undo_value', 'undo_formula', 'undo_formula_link', 'undo_view', 'undo_component'). Without this the user can no longer see or revert his own overwrites. There is already a views::UNDO_ID mask that can be used for the confirmation of the undo. The all user overwrites column of the user page (web/component/execute/ui_log.php::all_user_overwrites) lists these overwrites today and offers the undo per row, so what is left of this entry is only the check that every url parameter of the old page has an equivalent

show 'Your latest changes' in the user view (views::USER_ID) with web/user/user.php::dsp_changes, the change log of the user

show the link to the json import (http/import.php) in the user view (views::USER_ID) for a user that may import (user::can_import), as the old page did. Do not bring back the links to /test/test.php and the other test scripts that the old page showed to an admin, because the tests must not be startable over the web; the admin functions belong to http/server_admin.php

show all open program issues to an admin user in the user view (views::USER_ID): the old page called dsp_errors with the type 'other' for an admin, the new view shows only the issues of the user himself

### result explain view (missing parts of the retired http_old/formula_result.php)

the legacy controller http_old/formula_result.php ('explains one formula result') has a mask in the new frontend: the result explain view (views::RESULT_EXPLAIN_ID). But the component of the view is a stub: web/component/execute/system_page.php::result_explain() returns the text 'result_explain placeholder' and carries the TODO Prio 1 'fill with real code' (see the snapshot src/test/resources/web/html/views_by_id/result/70_result_*.html). The old page had no caller in the program code, but it was the only place that really explained a result, so the explanation of a result is currently not available.

fill web/component/execute/system_page.php::result_explain() with the real code: web/result/result.php::explain($lead_phr_id, $back) already creates the explanation (which values and which formula lead to the result) and has no caller any more since http_old/formula_result.php is retired. Read the result of the view from the url (the old page took the result id, and alternatively the formula id, the leading phrase to sort the explanation and the time phrase) and add a page test with the html snapshot

the same TODO Prio 1 placeholders exist for the other system body components of web/component/execute/system_page.php: value_details, formula_test, sandbox and undo (and 'user_setting' in the user view, see the section above). Fill them all with the real code, so that the views that replace the retired controllers really show their content, and add a page test per component

### formula test view (missing parts of the retired http_old/formula_test.php)

the legacy controller http_old/formula_test.php ('to debug the formula results') has a mask in the new frontend: the formula test view (views::FORMULA_TEST_ID). But as for the result explain view its component is a stub: web/component/execute/system_page.php::formula_test() returns 'formula_test placeholder' (see the snapshot src/test/resources/web/html/views_by_id/formula/71_formula_formula_test.html). The only caller of the old page were the 'Test' and 'Refresh results' buttons of web/formula/formula.php::dsp_test_and_samples, which is reached only via formula::dsp_edit, i.e. only from the retired formula_add.php and formula_edit.php, so the buttons are in dead code. This means that the formula calculation can currently not be tested from the frontend at all.

fill web/component/execute/system_page.php::formula_test() with the real code of the old page: for the formula given by the url show the phrases used, the values found and the calculated result step by step, with the 'more details' link that increases the debug level, and respect the configured frontend response time (the old page stopped the drill down when the response time was reached). Add the 'refresh' function of the old page (delete all results of the formula and calculate them again) as an own button that writes through the standard confirm flow, and add a page test

decide if the 'user' url parameter of the old formula test page is still wanted (it showed the formula calculation as another user sees it, to debug a user specific overwrite). If yes, allow it only for an admin user, because it shows the data of another user

remove the last part of the dead formula edit render path: web/formula/formula.php::dsp_test_and_samples with its links to the retired formula_test.php has no caller

### import view (missing parts of the retired http_old/import.php)

the upload of the import view (views::IMPORT_ID) imports the json file for a user with user::can_import (import::put_upload, called by frontend::action_import_upload) and the import result view (views::IMPORT_RESULT_ID) names the number of the imported objects per type (docs/llm/dev-log/2026-11-12_http_old_phase2.md). Open:

the import preview view (views::IMPORT_PREVIEW_ID) of an upload: show the counters and the clashes of the file before anything is written, with the confirm of the import

the import result view shows only the summary message; its description asks for the objects of the import with their warnings and the links to the added objects

the counters of the import object (import::words_done ...) are filled only by import::put, not by import::put_json, which the api and the upload use (import::counts is filled from the data object instead); decide whether the old counters and import::status_text go

the import view has the component "system form button import" next to the upload form, which is no part of the form and has no function, because the upload form has its own submit

the put of api/json (the import of the calculator editor) does not check user::can_import (decided by the developer for the upload of the import view); decide whether a normal user may import only into the own sandbox

### json export (missing parts of the retired http_old/get_json.php)

api/json answers a get with the export of the phrases given by name (url_var::WORDS) or by id (url_var::PHRASE_LIST) with all related phrases that the user may read, as json or xml, or the csv of the results of the formulas given by name (url_var::EXPORT_FORMAT), and the export views offer it as a download (export::file_text, frontend::export_file, docs/llm/dev-log/2026-11-12_http_old_phase2.md). Open:

the ods export: the view views::EXPORT_ODS_ID has no format (views::EXPORT_FORMATS), so its export button says that the format is not available; an ods writer is needed, e.g. from the rows of the csv

the export views select one phrase (url_var::PHRASE), while the api exports a list of phrases; a multi phrase select would export several phrases with one file

the save button of the export views has no function: the selection name, the group and the text are meant to be saved as an export selection of the user (views::EXPORT_SELECTIONS_ID shows "this page is not yet available")

the placeholder components "Export JSON", "Export XML", "Export CSV" and "Export ODS" (ui_im_export::json_export ... ods_export, which return the component name) are linked to no view any more; decide whether the components with their types and code ids go

### data load

are there any database or object fields that are not yet filled or set by one of the json import tests

add a table licences and add the field licence to the json message header with the possibility to overwrite the licence for each object

add the licence to the subtitle if not the standard cc0

in the footer add dynamically other licences if used

### backend

in src/main/php/shared/json_fields.php rename 'view-validation' to 'view_validations' and 'calc-validation' to 'calc_validations' and 'value-list' to 'value_list' and 'ip-blacklist' to 'ip_blacklist' to always use '_" instead of '-' for json field names

add a config section to the json import format that can be used to overwrite the system and user config for the import and add positive and negative unit tests for the overwrite of the number of decimals

add in the float value object the var 'precision' which defines how accurate the value is. include this field not only in the database (but not for standard values), the api, the frontend and also in the im- end export json

add to the json import a 'view_validation' section that contains some relevant screen outputs in the '.md' format based on a given human readable url

add to the json import a 'jobs_starts' section where jobs starts could be triggered before or after the import e.g. request adding a verb or creating a wikipedia article

add a job to add or link a new verb

add a script that updates the verb section in docs/llm/json_structure.md based on docs/llm/json_structure.md

split the jobs_starts into jobs_before and jobs_after

add a job to create a wikipedia article

if type_list_check fails update the json and reload the config and try again

create a phrase_value_key table that contains the phrase_id and the value_table_id and the value key for a fast (db index based) selection of all values related to a phrase

add the default date format 'd-m-Y H:i' to the config.yaml that the user can overwrite to display a date and use the config value where 'd-m-Y H:i' is used until now. For any system tests used a fixed const to replace 'd-m-Y H:i'

move time zone setting to .env

create a job to update the usage of a word

add a config parameter that the api message should include the message header (or not) and apply this to the api

Allow the users to define their own workflow → which view follow which under which conditions

Add the component type 'form validation' that checks based on phrase list and formulas the changed form values and create an info, warning or error message and redirects the workflow if needed

add the user types 'corporation', 'government', ...

add the table 'user_relation' that defines the relation between two users e.g. if user_a has a high trust level for user_b

add the table 'user_relation_types' with the entires 'is part of', 'high trust', 'medium trust', 'low trust', 'ignores', ...

### import

create a copy of all words and triples used for system testing before the config import, so that adding a new config value with a new word or triple does not break the test cases

in json import a calc_validation list is created. Use this list to reproduce the results after the import for the user

in json import add a view_validation part that contains the views in the pure text format created by the html_to_text function. use this to check if after the import the expected views for the user can be reproduced

fix the '// TODO add json_fields::VIEW_VALIDATION' in src/main/php/cfg/import/import.php (view-validation as the rendering twin of calc-validation). suggested steps (adjust as needed):
1. decide the format of one "view-validation" entry: the view selection (view name, or the human-readable url of pending line 93/95) plus the expected ".md" output; document it in docs/llm/json_structure.md next to calc-validation
2. add a view-check list to data_object (view_check_list + add_view_validation), filled at the TODO via a new dto_get_view_validation() that maps each entry to a view and stores its expected markdown (mirror dto_get_results(..., use_to_check=true) and result_check_list)
3. add data_object::validate_views(user_message) (mirror validate_results): render each imported view to HTML via its *_ui display function, normalise it with html_to_markdown, compare to the expected markdown and on a difference add a translatable msg_id error (new VIEW_VALIDATION_MISMATCH / VIEW_VALIDATION_VIEW_MISSING cases with en/de)
4. call validate_views at the end of get_data_object next to the validate_results block and count view_validations_done / view_validations_failed
5. add a small sample import file with a view-validation section and a $dto unit test in import_tests.php: one positive (the rendered view matches) and one negative (a wrong expected ".md" reports the mismatch via $msg)
   open questions for review: render the view against the imported $dto only or the database; which user context; is html_to_markdown the right normalisation or should both text and markdown be supported

a triple whose "from" is a triple defined later in the same json file fails the import: e.g. "PV installation assumption PV in Switzerland" "has a" "calculator label" placed before the triple "PV installation assumption PV in Switzerland" in pv_lifetime_balance.json logs "triple phrase from id is 0" (triple.php, TRIPLE_PHRASE_WITHOUT_DB_ID) and "Cannot find word or triple" (triple_list::report_missing). `triple_list::save` already repeats the add in levels up to `$max_trp_levels`, so a forward reference should be resolved by a later level; find why the triple of the later level is not linked to the referencing triple (`triples_to_add_to_db`, `fill_by_name` with the cache, `get_ready`) and add a unit test with a forward reference between two triples. Until then a referenced triple must be placed before the triple that uses it.

### user frontend

fill the placeholders

dsp_sandbox_* family → one generic "user changes vs. standard" component

Add to src/test/php/unit_ui/user_ui_tests.php tests for a new frontend component user_sandbox that shows, per object type (value, formula, formula link, word, triple, view, component, view link, source), the user's changes that differ from the standard, with columns "your value / common value / other users" and an undo button (icon from web/const/icons.php, undo URL built from named url_var consts with the '9'-prefixed back param). Implement it once as a generic renderer over a list of sandbox-difference rows delivered by the backend API as JSON; the per-type functions reduce to thin typed wrappers, or better, to one parameter. Requirements implied:

1. Backend API endpoint (e.g. api/user/sandbox) that returns the user-vs-standard-vs-others diff list per object type — move all eight inline SQL statements out of web/ into prepared, parameterized SQL in the model layer (the current string-concatenated WHERE u.user_id = $id is also an injection risk).
2. The "if user value equals standard, call del_usr_cfg()" logic is a DB consistency cleanup, not display logic: move it to a backend job/check (e.g. into the system consistency checks) and remove it from the frontend entirely.
3. Column headers and the "deleted" marker become msg_id cases in messages.php with en/de translations.
4. Unit test first, per type one positive (a factory-built diff list renders the expected object_pages/user_sandbox.html fragment) and one negative (empty diff list → documented empty output); factories named like test_words::sandbox_diff_ui() without repeating the class object word.

or smaller tasks like:

- dsp_sandbox_wrd → "show words the user renamed vs. the common name, with an undo-to-standard button"
- dsp_sandbox_wrd_link → "show triples the user changed (name/excluded) vs. standard and other users' versions, undo button"
- dsp_sandbox_frm → "show formulas where the user's expression text differs from the standard, undo button"
- dsp_sandbox_frm_link → "show formula↔phrase link changes (link type/excluded) vs. standard and others, undo button"
- dsp_sandbox_val → "show values the user overrode (number/source/excluded) vs. standard and others, value linked to value_edit, undo button"
- dsp_sandbox_view → "show view changes (name/description/type/excluded) vs. standard and others, undo button" — note the old code has a real bug here (if ($usr_ui->set_name(...)) instead of a comparison) which the rewrite must not carry over
- dsp_sandbox_component → "show component changes vs. standard and others, undo button"
- dsp_sandbox_view_link → "show component-link changes (order/position) vs. standard and others, undo button" — the old function has dead code (if (SQL_DB_TYPE != POSTGRES) wrapping an if (== POSTGRES)), so on Postgres it currently renders nothing; treat the behaviour as new, not as a port
- dsp_sandbox_source → "show source changes (name/url/description/type) vs. standard and others, undo button" — resolve the open TODO whether sources get a real del_usr_cfg() in the backend instead of the frontend del() call

### remove the database access from src/main/php/web (load via the API only)

scan of 2026-06-13: the frontend must never open or query the database (see docs/llm/frontend.md "The frontend never accesses the database — load via the API"). The markers are `new sql_db` / `new sql_creator` / `global $db_con`; the coded check is coding_rule_tests::php_web_only_allowed_globals_tests. Remaining cases, solve step by step:

1. (live) web/frontend.php open_db()/start() bootstrap opens the database connection directly (already marked "TODO Prio 1 to be deprecated and use the api only for the frontend"); it is the only file excluded from coding_rule_tests::php_web_only_allowed_globals_tests. Move the bootstrap behind the API so web/ no longer needs $sys/$db_con/$cac/$cfg, then remove the 'frontend.php' exception from that coded check.

3. fix web/log/user_log_display.php::dsp_hist(): it builds $result from change_log_list::tbl() and then returns '' (left over from the api migration of dsp_hist / dsp_hist_links), so the change history is loaded and thrown away.

after each step src/main/php/web must stay free of `new sql_db` / `new sql_creator` / `global $db_con`.

### fix error and warnings

### general

check where in the frontend a parameter / configuration values is used that is not yet taken from the config.yaml / user_configuration and at least mark it with a TODO Prio 1

create a script that updates all caches e.g. src/test/resources/api/type_lists/type_lists.json and src/test/resources/api/ui_config/ui_config.json after a change of any parameter in src/main/resources/db_code_links

cover the log_err_msg_ui guard branches of web/component/execute/ui_list.php (triple_list,
formula_list, values_by_source, result_list: missing selection object, missing cache list,
unexpected selection class) with unit tests: each branch is reached today only by calling the
function with a null $dbo, a null cache or a foreign class, and log_err_msg_ui writes a sys_log
row via log_msg, which needs $db_con and therefore cannot run in the unit_ui tier; either add a
test-mode short circuit to the log writer or move these tests to unit_write

### remaining potential security issues

add TOTP authentification for SERVER_ADMIN2 and 3, so that the first login can be done with the pure user name and password and than a page shows the QR code e.g. for an App like FreeOTP+ to add a second factor

status of the security check re-run on 2026-07-22, ordered by exploitability; only issues that are
NOT yet solved are listed here - the fixed ones (the 2026-07-17, 2026-07-20 and 2026-07-21 findings,
fix #334 parts 1-23, and the stored xss of the condensed change-log render) live in the git history,
and the reusable rules distilled from them - output encoding, the api read-access gate, privileged
fields via a checked setter, the write-path csrf + method-detection, never build a filesystem path
from a user name, env-gated debug, gitignored runtime files - live in docs/code_guidelines.md
("security" section). each open item below was verified against the code with file:line evidence.

no open finding at critical / high: the rest of the surface is clean. write path (now enabled for api/word only): all
three write methods (post/put/delete) go through controller::change_permitted (same-origin +
X-CSRF-Token + not-blocked) before any db access; put_json trusting the client id is safe because
sandbox::save routes a non-owner change to a user overlay (never the shared row); the checked
code_id/profile/protection setters hold and owner_id is not mappable from client json; the 256-bit
csrf token is compared with hash_equals with no bypass. access control / idor: every read endpoint
gates with is_readable_by / filter_readable_by (single, list and embedded INCL_RELATED lists),
sysLogList is admin-gated, api/user is admin-or-self, data_user impersonation is admin/system-only,
admin masks are centrally gated. injection: sql parameterised via sql_creator, no reachable exec /
unserialize / dynamic-include / xxe, mail recipient is a loaded address. secrets/config: no committed
real secret, docker uses env refs, .htaccess default-deny holds.

lower / latent (below the critical bar today, recorded for completeness, NOT counted as unsolved
critical): (1) button::html() (web/html/button.php:113) emits $this->title
raw into alt="..."; all current callers pass constant/translated titles so it is not reachable with
user data today (the html_fa() add/edit/del path escapes via ref()); escape the alt as defense in
depth. (2) formula::dsp_text() (web/formula/formula.php:686) emits usr_text raw, reachable only from
legacy display()/result-explain paths that are effectively dead (the live render uses name_link());
latent stored xss if revived. (3) object-level admin/no-change protection is enforced only for changes to the protection field
itself (check_protection_change), not consulted in the general edit/delete authz - not exploitable
today (a normal user's edit of an admin-protected system-owned object is routed to their own overlay),
becomes relevant only when a pod-level config must be read from the system value not the user overlay
(the pending rate-limiter work); same defense-in-depth character as the save_user() latent item.

### fermi live-adjust (the sign-flip loop)

Goal of this whole block: a visitor changes ONE assumed input value of a Fermi
estimate and sees the dependent result — and its sign — recompute live, without
a page reload and without a developer rebuilding anything. Success metric is not
"feature complete" but "one conversation partner changes the sign-determining
value and does not stall". Build the smallest path that delivers that loop;
defer everything generic. Work the prompts in order — each is independently
shippable and testable, and each starts by writing the unit test first
(`src/test/php/unit_ui/...` for rendering, `src/test/php/unit_workflow/...` for
the edit path), per `docs/llm/testing.md`. Use the `fermi_discussion.json`
import fixture (the status-quo-harm / rollback / VoI chains) as the live data —
the sign-determining input is the value tagged `overstimulation gap` + `factor`
+ `assumed value`, whose change flips `rollback net balance` between a wash and
  a clear win.

1. Write a unit test in `src/test/php/unit_ui/fermi_ui_tests.php` that asserts a
   single result value renders together with its full input chain: build a
   `result_ui` from a `create/test_result::sign_flip_chain_ui()` factory (do not
   repeat the class object name in the factory method), positive test asserts
   the snapshot fragment in `object_pages/fermi_chain.html` shows the result
   number, the formula name, and each input value with its provenance qualifier
   (`measured value` / `assumed value`) visible; negative test asserts an empty
   input chain reports the documented empty result, not just "no exception".
   Reuse `web/value/value.php::value()` and `web/result/result.php::display()`
   for the rendering — do not duplicate their html.

2. Add to `web/result/result.php` a `chain_ui(phrase_list $context, string $back = '')`
   method that returns the html of one result plus the list of input values it
   was computed from, each input rendered via the existing
   `value::value_edit($back)` so the input is already a click-to-edit link. Read
   the "how many inputs to show" limit from `$ui->cfg` (new pod config value,
   never `new config()`); pass `$size`/`$page` as explicit parameters, never
   from superglobals. Single-exit: assemble into one `$result` string and return
   it once. Provenance marker comes from the value's qualifier phrase, taken
   from the `words` group — never from a free-text note field.

3. Extend the value-edit workflow (the `mask`/`confirm` path already sketched in
   the "workflow" block above, the `view.php?mask=...&confirm=1` url) so that on
   confirm of a value that is an INPUT to at least one formula, the affected
   results are recomputed and their new numbers returned in the same response.
   Write the workflow test first in
   `src/test/php/unit_workflow/fermi_recalc_tests.php`: set the `overstimulation
   gap` input, confirm, assert that `rollback net balance` is recomputed to the
   expected reproduced number (use the value from the `calc-validation` block of
   the import fixture as the oracle, so the test fails loudly if the engine and
   the fixture ever diverge). Recompute uses the existing
   `web/formula/expression.php` element evaluation against the backend
   `cfg/formula/formula.php::calc` path — do not write a second evaluator in the
   frontend. On any reproduction mismatch, route a translatable error via `$msg`
   (new `msg_id` case in `messages.php` with en/de text), do not silently show a
   stale number.

4. Add an async (no full page reload) recompute endpoint: a thin arm on the
   existing `api/value` / `api/resultList` controllers that accepts one changed
   input value and returns the recomputed dependent results as json (the api
   json the frontend view-model already consumes). Move any inline SQL out of
   `web/` into prepared, parameterized statements in the model layer (a
   string-concatenated `WHERE ... = $id` is an injection risk). Test first:
   positive asserts the changed input yields the reproduced result number,
   negative asserts an unknown input phrase returns the documented `$msg` error,
   not a DB fallback (`import_mapper` rule: resolve only from the passed-in data
   object, never read the DB to paper over a missing reference).

5. Wire the front-end so editing an `assumed value` input in the `chain_ui`
   posts to the recompute endpoint and swaps in the new result number and its
   sign in place. Keep it to the one chain — no four-column layout, no tab
   switch, no miniature preview (those stay in the generic `word frontend` block
   and are NOT on this critical path). The only visible state that must change
   live is: the edited input number, the dependent result number, and a sign
   indicator (e.g. result styled differently when it crosses zero). Reuse the
   existing user-vs-standard styling (`styles::STYLE_USER`) so a visitor's
   override is visually distinct from the stored standard, mirroring
   `value::value()`.

6. Self-test the loop before inviting anyone: load the imported
   `fermi_discussion.json`, open the `rollback net balance` chain, and change the
   `overstimulation gap` input from 100 down through 30 to 10. Assert (manually
   and as a final workflow test) that the net result moves from ~2.2M HTP toward
   ~59.8M HTP and that the sign indicator changes as the wash becomes a clear
   win. If the change is visible and immediate, the live-adjust loop is done —
   independent of how much of the rest of `pending.md` is finished. If it is not
   immediate, the latency-killing gap is in one of steps 2–5; fix that before
   adding any generic feature.

## review

check first if these prompts are still needed

#### general

design and apply the "write only the changed fields" save flow in one deliberate change (the display side of the phantom 'added view id ""' rows is already fixed by resolving the view name from the cache in change_log_named::value_to_show): a description-only word edit still writes a view assignment because (1) word::view_selector preselects the default view (d=90) for a word without a stored view and fabricates the '8'-prefixed baseline from the same value, (2) ui_preview::popup_changes re-posts every field but drops the '8'-prefixed baselines, so action_crud cannot tell "unchanged" from "chosen" and the backend compares the full posted object against the db row; the fix needs an agreed null convention first: in a save request null must mean "field not carried, keep the stored value" while the user must still be able to set a value back to null with the normal save (e.g. an explicit empty string as the clear request that the write converts to null), and before changing anything the import null handling must be audited (import_mapper maps missing fields to null; the no_update re-import round-trips and sandbox::save fill/get_similar rely on the current compare semantics), then carry the '8' baselines through the confirm submit, drop the unchanged fields before the write, add the matching null guards to db_fields_changed (description, usage, plural, impact, view) plus positive and negative unit tests per field, and check the same pattern for triple, source, view and component edit forms

#### formula

add non latex formula to formula view

add the positive and negative unit tests of web/formula/formula.php db_fld_to_url for the latex, the
formula type and the all_values_needed field (docs/llm/testing.md)

make every string in url_var.php unique (see "Url field names and field values, and why both are
unique" in docs/llm/state-and-messages.md): about 20 of the 315 consts still share a string,
nearly all of them a url field name and a value of another field, e.g. ACTION 'a' with
CRUD_CREATE 'a', VIEW 'd' with CRUD_DELETE 'd', RESULT 'r' with CRUD_READ 'r' and USER 'u' with
CRUD_UPDATE 'u'; those urls are unambiguous (a create reads '?a=a') but hard to read and to
search, so give each value its field name as a prefix (CRUD_CREATE 'aa', ...); the only real
field name clash is STEP_HUMAN 'step' with STEP_POD 'step', which is the same field in the long
and in the pod url format and may stay as it is; renaming changes the url contract, so it needs
its own change with the url mapper, the workflow url fixtures and the snapshots of every add,
edit and delete view regenerated

note for the review: the other formula db fields are absent from the edit view by design -
formula_text (internal {f1} expression) is derived from the posted user expression on save,
last_update is set by the calculation, usage is shown read-only as the usage number sub title,
impact and usage overwrites are the separate admin GUI pending entry, and excluded is handled by
the delete workflow

## related values of a value keyed by a symbol triple

the related values column of the value default view lists the values of the same 'is a' category
(see value::load_values_similar and phrase_list::categories), which is one hop: the phrase that
names the value must itself be the 'is a' triple (e.g. "Pi (math)" = Pi is a mathematical
constant). a value keyed by a symbol triple like "π (unit symbol)" (π is symbol for Pi) reaches
the category only with a second hop through the symbol link (π → Pi → is a mathematical constant),
so its page shows no related values. this was the deliberate choice when the e value was re-keyed
from the symbol to the math triple instead of adding the extra hop; if values keyed by a symbol
should show their siblings too, categories() needs to follow 'is symbol for' and 'name of' before
the 'is a' step (see verbs::CATEGORY_VERBS)

## a user value without source cannot be stored in the non-prime user value tables

the user value tables use the source as part of the unique key, and a user value without source has a
null source_id; the where part compares it null-safe (sql_par_type::INT_NULL_SAFE), but the non-prime
user tables (user_values, user_values_big, user_values_text*, user_values_time*, user_values_geo, ...)
declare PRIMARY KEY (group_id, user_id, source_id), which makes source_id NOT NULL in postgres, so the
insert of a user value without source fails there while the prime user tables allow it; replace these
primary keys with a unique index that allows a null source (postgres 15+: UNIQUE NULLS NOT DISTINCT)
in zukunft_structure.sql, the table creation code (sandbox_value::FLD_USER_SOURCE) and a db upgrade

## the linked component of a component has no form field

the component page now shows the linked component with its link type (components.linked_component_id
and components.component_link_type_id, base_views.json "system show field linked component"), and
the two fields travel over the database, the api and the page url like every other component field,
but neither the component add nor the component edit view has a select for them, so today only an
api or url call can set the link. the same gap exists for the older link_type_id, so both fields
need one change that adds a component selector and a component link type selector to the component
form and covers them in the add and change component workflow tests

## the change log sql generator emits an empty field at the new_id position

two committed fixtures contain a double comma, which is invalid sql:
src/test/resources/db/triple/triple_insert_log_111150000000001_user.sql has
'INSERT INTO changes (..., new_value, new_id,, row_id)' (7 column slots for 6 values) and
src/test/resources/db/log/change_values_big_insert.sql has the parameter list
'(bigint,smallint,smallint,numeric,,text)' (6 type slots for 5 parameters). in both the empty
slot sits exactly where the new_id of a typed field is written, so a field is added to the column
resp. the parameter list with an empty name or type while its value is not added.

library::sql_format is not the source: formatting the same statement with the stray comma removed
produces a correct aligned line. change::db_field_values_types adds every field with a real name,
so the empty entry appears further down, where sql_par_field_list is turned into the column and
parameter lists of the insert (see sql_creator::sql_insert_log and var_name_new_id).

since the fix of the sql_format_insert fatal, sql_format keeps the malformed statement on one line
instead of placing it on the column grid, like every other statement it cannot parse, so the
broken sql is visible in the fixture itself; fixing the generator changes the two fixtures and
needs its own change

## the column style of a read only show component is not applied

view_exe::dsp_entries appends a 'side' component to the current row without a wrapper and uses
its style only as the style of the whole row (the last component of the row wins), so a per
component column style works for a form component, which wraps itself in its style div in
html_base::form_field, but not for a read only 'system show ...' component, whose renderer
returns plain text.

the visible effect is in src/test/resources/web/html/views_by_id/ref/17_ref_del_29.html, where
'Reference type: wikidataExternal key: Q167' and 'source: URL:' are glued into one line although
the ref_del components carry col-md-4 and col-md-8. the same symptom in view_relation_del was
fixed by dropping the 'side', because its show components carry no style at all and were never
meant to share a row; ref_del instead wants the two column layout, so the fix is to let a show
component wrap its own style div like a form field does, which changes every page that gives a
show component a style and needs its own change

### view change workflow

The write snapshot shows the round-1 confirm preview and the round-1 write disagreeing:

- preview: View style | not set | 2/3 width
- change log: changed view style to "2/3 width" from "1/3 width" and deleted description "System Test View Description"

The _url.txt fixture confirms the cause: the round-1 save url is …&cs=2&8k=…&8id=994 — it carries 8k/8id but no 8cs (opening style) and no o (description) at all. So the preview diffs against an empty baseline, and the save treats the absent description as "set to null" —  
which contradicts the rule that a save writes only fields differing from the '8' baseline. Round 2 carries 8cs=2 and behaves correctly.

This is not introduced here: the committed change_source_wf20 write baseline shows the identical pattern (it deletes both the description and the doi on the url-only change). The new test faithfully mirrors the reference, so it is a second witness rather than a regression —
but it is the kind of thing the reference workflow was presumably meant to surface.

Two smaller consistency notes, both matching the change_source sibling so I would not change them: change_view_workflow runs ~90 lines (over the ~50-line guideline, as change_source_workflow does), and the file header still says "each step of the add_view workflow" now that
there are two.        

## change value view: given group name and the phrases of the fixture value

the change value view (value_edit) now shows only a name that a user has given to the group and
writes it to the group row on save (value_base::save), but these gaps remain:

- since 2026-09-18 value_base::api_json_array sends the given group name and the frontend
  value::api_mapper takes it, so a saved name is shown again in the value views and in the group
  field of the edit form. the name is only loaded by value_base::load_objects (load_grp_by_id
  reads the group row), so a value loaded without it (e.g. the rows of a value list) still has
  no given name. the backend add path is covered by value_write_tests ('given group name'),
  but no write workflow types a group name in the detailed add form: add_value_details (wf34)
  cannot be extended, because its phrases are the ones of add_value_with_phrase (wf32), so the
  value exists already in a write run; a workflow of its own with other phrases is needed
- since 2026-09-18 the value export and import carry the given group name as the optional json
  field `name` (value_base::export_json / import_mapper). this is an addition to the json format,
  for which docs/llm/versions.md asks for a minor version bump with a database upgrade script;
  not done, because the upgrade path has the open defects listed under "database upgrade path".
  the developer decides if an optional field needs the bump. the value list import format
  (value_list::import_obj, one context for many values) has no group name
- a stored given group name or value description cannot be cleared: the frontend drops an emptied
  field before sending (value::api_array filters empty entries), and sandbox_multi::save fills every
  field that the request does not carry from the database row, so "emptied" and "not sent" look
  the same. the source of a value has the same gap: selecting no source drops the source in the
  frontend (value::set_source_id) and value_base::set_source_id ignores the id 0, so a stored
  source stays. to close the gap compare the field with its '8'-prefixed opening value
  (url_var::PRE) and send an explicit empty value for a field that the user has emptied, which
  fill must then keep instead of taking the stored value
- the group list of the backend data_object (data_object::add_group, group_list()) is only
  filled, e.g. by horizontal_tests for the value import, but never read: no import_mapper takes a
  group from it and the frontend data_object does not map the json field `groups` that
  data_object::api_json_array sends (like `sources` and `references`). either the value import
  resolves a given group name via this cache or the developer retires the list and the json field
- the value of the views_by_id fixtures (test_values::value_16_filled, group_16) is built from
  artificial phrase ids (word1 = 1, triple7 = 106841477, ...) of which only word 1 is in the test
  request cache, so the page title of views_by_id/value/30_value_update_*.html reads
  'mathematics - Change value with details' but the form title stays 'Change value' without the
  phrases, because system_form::form_title_text names them only if all are named
  (sandbox_value::has_named_phrases). use a value
  with cached phrases (e.g. value_pi_math) for the value views by id or add the phrases of
  group_16 to the cache of test_lib; both change the fixture file names, because they carry the id
- a value has no reference (decided 2026-09-17), so the reference selector was removed from the
  value add and edit views; value::ref_selector and value::phrase_ref_id in web/value/value.php
  are now unused by any view

## given group name: two producers of TN_READ and a generic name that is always empty

found 2026-09-18 while fixing the double name of the e group in
all_unit_read_tests::init_unit_db_tests (the e group is now created without a given name):

- groups::TN_READ is given to two different phrase lists: groups::TEST_GROUPS_CREATE creates it
  for the words [PI, MATH], but all_unit_read_tests::init_unit_db_tests and
  value_read_tests (add_phrase_group) give it to the group of the triple 'Pi (math)'. since
  value_base::save writes a given group name to the group row, the second one is refused with
  NAME_ALREADY_EXISTS as soon as its value is not yet in the database (e.g. after a reset).
  the developer decides which phrase list owns the name; the other producer gets its own
  reserved name or no given name
- group::generic_name always returns '', because the block that sets $result is commented out,
  so the check `$name != $this->generic_name($msg)` in group::get_by_phrase_list takes every
  non-empty name as given by the user, also one that equals the name generated from the phrases,
  which then is written to the group row. compare with group::name_generated instead or let
  generic_name return the generated name

## database upgrade path

two defects for the next minor version bump: sql_db::add_column pluralises its table argument via
get_table_name, so it cannot take a real table name like values_standard_prime (a column for all
value tables needs a variant that takes the name as in the database), and the version match in
db_check::db_check has no arm for a 0.0.3 database (def::NEXT_VERSION maps a 0.0.4 database to
db_upgrade_0_0_4), so the first start after the bump would end in an UnhandledMatchError

## log function names taken from the log writer itself

log_err without a function name derives it via library::php_function_from_exception from an
Exception created inside text_log_functions.php, so the first trace frame is the log writer and the
saved sys_log_function is "text_log_functions" or "src/main/php/cfg/log_text/text_log_functions"
instead of the caller; the dedup in the log writer does not catch it either, so a test db load
holds eight rows named text_log_functions. test_app::write_time adds the script path as a further
log function. The type list compare of the tests drops sys_log_functions since 2026-09-17
(test_api::json_remove_volatile), so this only pollutes the sys_log_functions table

## unstable test baselines and a test gap of the one form value add view

found 2026-09-18 in the review of the change that posts the phrases, the value and its type of the
pure html value add view with one form (ui_select::value_add_fields):

- src/test/resources/unit/user/list.csv contains the row of the localhost ip user ('13,::1') only
  if the pod has been opened from localhost without login before the test run, so the baseline
  flips with the environment. exclude the ip users from the user list baseline
- no test posts the find and next request like a browser does since the one form change: with the
  hidden confirmed step (z=2) and the back mask (9m=5), but without url_var::POST_SUBMIT, and
  asserts that nothing is written and the pure add view is shown again. today this is covered
  only by the generic frontend::request_triggers_action logic; add the step to the add_value
  workflows (value_url_tests) and a negative test of request_triggers_action for such a url
- the more details link of the pure html value add view takes the value and its type to the
  detailed form only if a find and next has posted them before (ui_select::typed_value_url_par),
  because a link never posts the form; a value typed just before the click is still lost. to
  close the gap without javascript make more details a named submit button of the one form that
  switches the mask to views::VALUE_ADD_DETAIL_ID without triggering url_to_action
- url_test_base::assert_step runs url_to_action for every step, while http/view.php runs it only
  for a form submit or a get action mask (frontend::request_triggers_action); only the
  signup_confirm workflow passes $submit_acts = true so far. make the view.php gate the default
  for all workflows and regenerate their snapshots in one change
- the world GDP of 110.047109 trillion EUR 2024 (110047109 million EUR in solution_prio.json and
  one copy per start_page/problem_*.json) is sourced to the IMF World Economic Outlook 2024, which
  states it in USD, so the EUR label is probably wrong: 110 trillion USD are about 101 trillion EUR.
  fix the unit or the number and regenerate the start page chains, because every potential loss of
  the ranking is calculated from it
- the low and high bounds of the world GDP and of the global human population in
  solution_prio.json (factor 1.5 on the centre) are stated values marked "assumed"; they could be
  replaced by range factor results like the bounds of the problem files, so that the factor is
  stated once and the bounds follow the centre
- sandbox_value::quality_mark finds "assumed" and "peer reviewed by quality journal" by their name
  (words::ASSUMED, triples::PEER_REVIEWED), so a user who renames the phrase loses the mark; give
  both a code_id in solution_prio.json, make sure the api sends the code_id of the group phrases
  and check by the code_id instead
- test_words::word_assumed has no phrase type, while solution_prio.json gives "assumed" the type
  value_quality, so in the unit tests sandbox_value::name_link still names "assumed" as a phrase
  link next to its "a" mark; set phrase_types::VALUE_QUALITY there, add the negative test that
  value_ui_tests no longer shows the ">assumed</a>" link and re-baseline the fixtures it changes

## the term view that the database reset creates

found 2026-10-14 while fixing the used by box of views_by_object/view/view_edit_view_1.html:

- sql_db (after the import, "TODO Prio 1 review") saves a term view of the word mathematics to the
  start view with the test description 'add usage and log of a word' as the system user, while
  test_db_load::test_term_view_unlink says that no term view is expected after a reset; decide
  whether the reset should create it (then move it to an import file) or not (then remove it and
  re-baseline unit/term_view/list.csv and view_edit_view_1.html)
- a test user exclusion of a link is not removed by the test cleanup, so a test that excludes a
  seed link (like the save of a fixture with the id of another row did) changes the snapshots of
  every later run until the next reset

## user log

found 2026-10-14 when the user_log table and its writer in application::end_api were added:

- the html frontend saves its changes with the backend objects directly (the api_post / api_put /
  api_del calls of web/sandbox/db_object.php are still a TODO), so a change done in the html
  frontend is not counted in updated and update_time until these calls go through the api
- requests counts api requests, so one html page counts as the number of api calls it needs;
  a page count needs the frontend to tell the api which call is the page request
- the user of an own pod call is the id of url_var::USER without a load (user::data_user_id), so
  an unknown id is only rejected by the foreign key of the insert, which is logged as an end_api
  error instead of being reported before the write; the user is loaded only if the pod has
  switched off the log of the ip users and the counted user is not the session user
  (user_log::allowed)
- each api request now reads and writes one user log row and checks the two pod switches, which
  rebuilds config_numbers::exact_lookup() once per switch, because the map is not kept between
  calls; if this shows up in the response times, keep the map until the config values change and
  collect the counts in the session to write them once per minute

## view relations

- the "view_relations" list of an import json is read only by the data_object import
  (import::get_data_object); the direct import (import::put) still reports it as an unknown element,
  because there each view is saved on its own and no import cache holds the views of the file
- only the system views get their editor (view_sys_list::load_list), so a user view with an editor
  relation does not yet show the editor in the navbar
- view_relation_list::view_ids() and names() are copies of the component link list and call
  get_view() and get_component(), which a view relation does not have; nothing calls them yet,
  but they should return the parent and child view ids and names
- the db comment view_relation_db::FLD_TYPE_COM names only the types 1 and 2 and not the editor (3);
  changing it changes the table create sql and its fixture
- view_relation_list::load_sql() selects no user number fields, so a load by ids gives the row mapper
  no start_pos (PHP warning "Undefined array key"); the load by parent ids adds them on its own,
  the common load_sql should add them like component_link_list, which changes the by_ids fixtures

## result id

`cfg/group/result_id::two_int_group_id` builds the 128 bit key from `array_slice($id_lst, 0, 3)` and
`array_slice($id_lst, 4, 7)`, so the phrase at position 3 is never part of the key, e.g. the year of
"Zurich (city), Geneva (city), inhabitants, 2020"; two results that differ only in that phrase get the same
id. The two 64-bit parts are joined as decimal texts without a fixed length, so the key cannot be split
again. The fix changes the stored result ids; `group_tests` "128 bit result_id" pins the current key.

## api mapper

found while adding the api_mapper unit tests (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- not testable without a change: `web/sandbox/combine_object::api_mapper` and
  `web/sandbox/ListBase::api_mapper` are stubs that call `log_err`, so a unit test would count a
  system error; ListBase::api_mapper also returns a user_message and takes no `$msg`
- not testable without a change: `cfg/element/element::api_mapper` returns true for a missing id,
  class or formula (only `log_warning`, nothing on `$msg`), and `validate_type` calls `dsp_id()` on a
  null term for an unknown class, which is a fatal error
- `cfg/sandbox/sandbox_value::api_mapper` passes the last update string to `set_last_update(?DateTime)`
  (TypeError for a json with a last update) and the following `sandbox_multi::api_mapper` resets it
- `cfg/value/value_time`: `api_json_array` writes a DateTime into TIME_VALUE, `api_mapper` expects a text
- `cfg/formula/figure::api_mapper` and `cfg/phrase/phrase::api_mapper` select value/result resp.
  word/triple by the sign of the id only, although the json names the class; a phrase without id is
  only logged and the message stays ok
- `cfg/component/component_link::api_mapper` ignores `json_fields::LINK_ID`, so the single layer json
  of a link sets the link id to the component id
- a missing key is read without a check: `cfg/language/language` (LOCAL_NAME, USAGE),
  `cfg/formula/formula_link_type` (PHRASE_TYPE_ID), `cfg/formula/figure` (ID), `web/phrase/term`
  (OBJECT_CLASS), `web/view/view_base` (checks the id of the outer json instead of the nested one)
- `web/types/type_object::api_mapper` sets the not nullable name and code id to null for a json
  without them (TypeError)
- `cfg/user/user` json_mapper maps a null date as now, because `user_message::api_array` and
  `sql_message::api_array` send the unfiltered user json; `sql_message::api_mapper` keeps the user only
  if the message of the caller is ok
- `cfg/sandbox/sandbox_value_list::api_mapper` passes the json array as a message text var
  (Array to string conversion)
- `cfg/value/value_base::api_mapper` resets again after the parent mapper
- `web/sandbox/ListBase::api_mapper_list` adds an object even if its mapping failed
- `web/group/group::api_array` sends the name only if the description is set
- `cfg/phrase/phrase_type::row_mapper_typ_obj` assigns instead of compares the scale
  (`if ($db_row[self::FLD_SCALE] = 'NULL')`)

## functions with one unit test call

found while adding the missing negative tests (see docs/llm/pending.md, test coverage);
each point needs a source change before the second test can be written

- the failure is only a `log_err`, which a unit test counts as a system error, instead of a
  message on `$msg`: `cfg/db/sql_creator::create_db_role` (unknown db type),
  `cfg/word/word_list::get_grp` (empty list)
- `cfg/import/import_convert_xbrl::convert_folder_to_file` throws a RuntimeException for a missing
  folder or a failed write instead of reporting it
- `cfg/import/import_file::import_config_yaml` returns the message unchanged for a user who is
  neither admin nor system, so the refusal is not reported
- `cfg/formula/formula_map::get_ref_text` converts only if the dirty flag is set, which only
  `set_user_text` sets while it already runs and reports the same conversion
- the counter counts a call in a commented-out line or block, so `cfg/view/view::load_by_term`
  (`unit_read/view_read_tests.php`) and `cfg/word/word_list::get_grp` (`unit_ui/value_ui_tests.php`)
  look tested but have no active test

## api json array

found while adding the api_json_array unit tests (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- not testable without a change: `cfg/user/user_list::api_json_array` passes the requesting user
  as the `user_message` of `user::api_json_array`, so every non-empty list throws a TypeError
- not testable without a change: `cfg/helper/db_object_multi::api_json_array` is never reached,
  because `cfg/sandbox/sandbox_multi::api_json_array` does not call the parent; either call it or
  remove the override
- not testable without the database: `cfg/sandbox/sandbox_value_list::api_json_array` loads the
  phrase names even with `TEST_MODE`, and for a list with loaded phrases the output is the same
- `cfg/sandbox/sandbox_named::api_json_array`: the `TEST_MODE` branch sends `description` instead of
  `get_description()`, which is the same value for every class, so the branch can be removed
- `cfg/component/component_link::api_json_array` sends the position and the position type as null
  for a new link without a position, because `null != START_ORDER_NBR` is true
- `cfg/helper/type_object::api_json_array` merges `get_object_vars`, so a child sends its fields
  under the property name (`status_id`, `prio`, `scale`) in addition to the `json_fields` key
- `cfg/phrase/phrase_type::export_json` checks the scale instead of the symbol before it adds the
  symbol
- `cfg/helper/combine_object::api_json_array` sends no object class for an excluded term requested
  with `WITH_EXCLUDED_ID`, so the frontend cannot tell which kind of term has been excluded
- untested for a missing fixture: the condition of `cfg/word/triple::api_json_array` (no factory
  sets a `condition_id`) and the action of `cfg/system/sys_log_status` (no const for an action text)

## export json

found while adding the export_json unit tests (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- not testable without a change: `cfg/phrase/phrase_list::export_json` compares `get_class` of
  each entry with word and triple, but the list holds phrase objects, so every entry is logged as
  an error and the export is always empty
- not testable without a change: the refs of `cfg/word/triple::export_json` (`ref_lst` is private
  without a setter)
- `$do_load = false` is not passed on: the nested term, view and source of
  `cfg/user/user::export_json` (so the view loads its components), the refs of
  `cfg/word/word::export_json` and `cfg/word/triple::export_json`, and the condition formula of
  `cfg/word/triple::export_json`, which is always loaded by id
- `cfg/helper/data_object::export_json` takes no `$exp_typ` and `$do_load` like the other
  export functions and always exports its objects without a load
- a null position is exported as `POSITION => null`, because `null >= 0` is true:
  `cfg/view/view_relation::export_json`, `cfg/component/component::export_json` and
  `cfg/component/component_link::export_json`
- the default view style differs: `view_style_list::default_id` is COL_SM_8, which
  `cfg/view/view::export_json` leaves out, while `cfg/component/component_link::export_json`
  compares with `view_styles::DEFAULT` (COL_SM_4)
- `cfg/view/view_relation::export_json` uses `$do_load` to choose between the parent and child as
  names or as objects, but loads nothing
- empty fields are exported as null: the name and description of `cfg/group/group::export_json`
  and the formula name of `cfg/result/result::export_json` for a result without a formula
- `cfg/verb/verb::export_json` writes the description a second time after
  `type_object::export_json`
- `cfg/value/value_time::export_json` exports the time as a DateTime object instead of a text
- not testable without the database (`$do_load = true` only): the reload by group of
  `sandbox_value`, the phrases of `group`, the source of `value_base`, the assigned phrases of
  `formula_map`, the view reload of `source` and the phrase reload of `component`

## add

found while adding the add unit tests of the lists (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- a double is not detected, because the check searches the list positions instead of the ids:
  `cfg/sandbox/sandbox_value_list::add` (`in_array` on `id_lst()`)
- web `group::name_pos_lst` and the `lst_dirty` flag that only it reads are no longer used, since
  `group::add` checks the phrase ids; remove them
- `add` returns true although the double is refused and only reported on the message:
  `cfg/log/change_log_list::add`, `cfg/log/change_log_link_list::add`, web `ListBase::add`; and
  `cfg/sandbox/sandbox_list_named::add` skips a double or an entry without id on a non-empty list
  silently and ignores `$allow_duplicates`
- `cfg/sandbox/sandbox_value_list::add` with `$allow_duplicates` adds the value but returns false
- a null entry, which the signature allows, is a fatal error: `cfg/element/element_list::add`
  (passes it to `add_direct`), `cfg/result/result_list::add` (`dsp_id()` in the debug log),
  `cfg/sandbox/sandbox_list_named::add` (`$to_add::class`), web `figure_list::add` and
  `value_list::add` (`id()`); `cfg/db/sql_field_list::add`, `sql_par_list::add` and
  `sql_where_list::add` append the null entry, and `sql_par_list::add_by_name` reads its name
- `shared/helper/ListOfIdObjects::add_obj` checks a double by the id only, so a second unsaved
  object with id 0 (e.g. an ip range or a sys log entry) is refused as a double
- `cfg/system/job_list::has_similar` overwrites `$chk_phr_lst_ids` instead of appending, and calls
  `phr_lst->id()` without a null check, so adding a job to a list with a base import job fails
- `cfg/formula/figure_list::add` has a dead "no id and no name" guard (`figure::name()` is never
  empty) and returns `$msg->is_ok()`, so an earlier error on the same message refuses the figure
- web `group_list::dsp_id` counts the not yet set `time_lst`, which fails on the first refused add
- `cfg/system/sys_log_list::add` is documented to return a bool but returns nothing

## dsp id

found while adding the dsp_id unit tests (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- not testable without a change: `cfg/db/sql_type_list::dsp_id` implodes the `sql_type` enum
  cases, which cannot become a string, so a list with any entry fails; and the shared
  `CombineObject::dsp_id` is never reached, because every child overrides it without the parent
- a missing guard is a fatal error: web `term::dsp_id` calls `obj()->dsp_id()` without the null
  check of `combine_object::dsp_id`, and `cfg/system/sys_log::dsp_id` and
  `cfg/log/change_log::dsp_id` format the time without a check for null
- web `type_list::dsp_id` always returns an empty text, so a log message of a type list carries
  no information (the unit test pins the empty text with a `TODO Prio 2`); web `group_list::dsp_id`
  lists the group names only for a debug level above 0
- `cfg/helper/type_list::dsp_id` writes the list position instead of the database id
- `cfg/db/sql_par_list::dsp_id` adds `', '` for every entry after the length limit
- `cfg/log/change::dsp_id` and `cfg/log/change_value::dsp_id` have no space before `'to '`
- dead branches: the id-only else of `cfg/system/ip_range::dsp_id` (the class name is never empty),
  the `for phrases` part of `cfg/group/group::dsp_id` and the id-only branch of
  `cfg/formula/figure_list::dsp_id` (`name()` never returns `'""'`)
- `cfg/word/triple::dsp_id` closes the bracket of the link ids only for a triple with id
- `cfg/sandbox/sandbox_value::dsp_id` shows the number 0 as null
- `cfg/helper/db_object_multi::dsp_id` joins an array id field without an id to a string
- `shared/calc/expression::get_ref_text` passes a null user text to `strpos`, and
  `cfg/formula/expression::dsp_id` creates a message that is never reported
- web `db_object::dsp_id` and shared `CombineObject::dsp_id` return the `int|string` id as string
  only through the implicit cast

## library

found while adding the unit tests of `shared/library` (see docs/llm/pending.md, test coverage);
each point needs a source change and a test that shows the bug first

- not testable without a change: the private helpers `str_sep`, `str_split_add_sep`,
  `str_word_len_normal`, `str_diff_list`, `str_diff_list_next_array_match`,
  `str_diff_list_next_match` and the private static `sort_by_class_and_id`; either test them
  through their public caller or remove them from the public function list of the report
- not tested: the positive case of `dir_remove` (it would need a folder that the test creates and
  removes) and `env_to_log` (it reads the process environment)
- an empty or null maker loops forever: `str_left_of_or_all` and `str_right_of_or_all`
- `str_right($text, 0)` returns the whole text instead of an empty text
- `count_recursive` raises the level inside the loop, so each sibling after the first is counted
  one level deeper and a level limit undercounts
- `array_get_first_two_col` implodes the nested array for its error message
- `key_num_sort` renumbers the numeric keys through `array_merge`
- `json_clean` filters without a callback, so it also removes `0`, `"0"` and `false`; after that
  `json_contains` reads the missing `id` key of an entry with id 0
- `json_merge_str` passes the decoded json without a check, so an invalid json is a fatal error
- `explain_missing` writes `gettype($target)` twice instead of the type of the result, and
  `array_explain_missing` compares `!$result[$key] == $value` instead of `!=`
- `dsp_var` shows `0` and `'0'` as an empty text, and `dsp_array_keys([])` returns `null` while
  `dsp_array([])` returns an empty text
- `php_code_use` and its sorted and converted variants take every line that starts with `use`
  (e.g. `user…`), and `php_code_function` skips the `public` and `private` functions
- the doc comments of `ids_not_empty` (negative ids are dropped) and `array_merge_by_key`
  (numeric keys are merged) do not match the code

## code id of a triple

the save of a triple writes its code id, but `phrase_data::keyword_ids` still selects its keywords by
the name (`load_by_names`); switch it to `triple_list::load_by_code_ids`, whose statement still needs
its sql fixture and unit test

## circular includes of the web classes

the web classes include each other in a circle, so an entry point works only if it includes
`web/frontend.php` before any other web class: `web/sandbox/sandbox_list_named.php` includes
`word.php` before its own class is defined, and that chain (word, change_log_named, component_exe,
system_form) reaches `web/component/component_list.php`, which extends the still undefined
`sandbox_list_named` and stops php with a fatal; e.g. `a_selected_test.php` loaded the web package
first via test_db_load, test_pinned_ids, test_cleanup, test_api and change_log_list and failed, so
it now includes `web/frontend.php` first; no include_once is removed until the includes are
changed to a proper dynamic loading (docs/llm/file-layout.md), which also removes this order
dependency; until then a coded check could load each web class file alone in a fresh php process
and report the files that fail

## theme: font, dark or light mode and colours

- split the long lines into named steps (coding.md rule 2 and 110): the cast, `?->` and `??` of the
  mode read in `html_base::theme_mode`, the inline `array_intersect($without, …) == []` of
  `config::get_by_names_specific` (e.g. a named `value::has_none($names)`) and the ternary in the
  `list_item` call of `html_base::theme_switch_item`
- `html_base::theme_switch_item` builds its `<button>` inline, because neither `button()` nor
  `button_submit_text()` takes a tooltip; add the tooltip to one of them and use it (coding.md 187)
- `coding_rule_tests::config_yaml_theme_fallback_tests` names the dark group by the literal
  `' dark '` instead of `words::DARK`
- `html_base::theme_mode` scans the whole frontend config up to three times per page (`theme_css`,
  `theme_switch`, `lang`) and once more per chart, and every chart repeats its 18 colour lookups;
  read the mode and the chart colours once per request, which also reports an invalid chart colour
  once and not once per chart
- check by a write or workflow test that a mode saved by the switch of the user menu reaches the
  `$ui_sys->cfg` of that user on the next request, so the page is then shown in the chosen mode

## qlever import

`src/main/php/cfg/rdf/qlever.php` came with the merge of the wikidata branch (#220) as a stub:
`qlever::import()` only returns a new `user_message` and nothing calls it, so the unit test coverage
report lists it as called nowhere; either implement the import of the qlever nt and tsv files with a
positive and a negative unit test or remove the class; when implemented, `import()` gets the
`user_message $msg` of the caller instead of creating its own, and the predicate const `VIEW = 'is-a'`
gets a name that says what it is

## word rdf mapping

`src/main/php/cfg/word/word_rdf.php` came with the same merge as a stub of the word mapping to RDF:
it only holds the predicate consts `WORD_TYPE` and `PLURAL`, which no code uses, and includes and uses
`cfg/db/sql.php` without needing it; either implement the RDF mapping of a word (e.g. for the qlever
import above) with a positive and a negative unit test or remove the class; its header still says
`model/word/word_rdf.php` instead of `cfg/word/word_rdf.php`

## values with more than one number type phrase

`docs/json_findings.md` still lists 105 main data entries with more than one measure unit, percent or factor
phrase: `"percent","HTP"` (65), `"HTP","factor"` (25) and `"percent","factor"` (13) in the `problem_*.json` files
and `"person","km2"` (2) in `zurich.json`. Each pair needs one triple with the one type, but the pairs are also
the operands and results of the formulas of these files, e.g. `"potential loss","percent","HTP"`, and of the test
fixtures in `test_values.php`, so all of them change together in one step with a test run, and the column and unit
logic of `value_list` has to show the new triple like the two phrases before.

## size of the json seeds

The `<script type="application/json">` seeds of the use case pages reach about 1.2 MB each, e.g. in
`table_editor_global_warming_solution.html` and `portfolio_split_calculator_no_js.html`. A lazy pcre regex over
a seed hits `pcre.backtrack_limit` (1,000,000) and returns null, so `library::format_html`,
`coding_rule_tests::without_script_code` and `headless_browser::element_text` use a string search. Review
which parts of a seed the page really needs, drop the rest and split the seed into smaller parts, e.g. one
script element per phrase list, value list and formula list, so that a seed stays well below the limit, the
page loads faster and a snapshot diff shows only the part that has changed.

## review of the Italian and translation check changes

2. The regenerated `src/test/resources/api/language_list/language_list.json` has no `usage` field any more
   (German had `95000000`) and is indented with 4 instead of 2 spaces, but `language::api_json_array`
   (`src/main/php/cfg/language/language.php`) still writes `usage` and `test_languages::language_translate`
   still sets `languages::TRANSLATE_USAGE`, so the fixture probably fails the next run. Check from which code
   state it was generated.
3. Besides the expected `Italiano` entry of the navbar, about 800 of the html snapshots also reformat the inline
   `:root { … }` style from one line to one line per css var, which no code change explains: probably the same
   cause as in point 2 (generated by another checkout e.g. `/var/www/html`). Check before the commit, because it
   adds about 28k lines of noise.
4. The new order of `src/main/resources/db_code_links/languages.csv` (Italian 4, French 5 … Arabic 8) makes the
   code link import update the existing rows, so in an existing database the language id 4 (French) becomes
   Italian and so on, and every row saved with the language ids 4 to 7 points to another language. Add a
   `db_check` upgrade or confirm that no database has these rows yet.
5. The import sample of `docs/llm/pending.md` is no valid json: `"translations": [ "de": { { … } } ]` has a key
   in a list and doubled braces; probably meant is
   `"translations": { "de": { "name": "Problem", "description": "Ein Problem ist ..." } }`.
6. `markdown::doc_translations` reports with `log_warning` without `$msg`, while `pdf_writer` and `pdf_font` use
   `log_*_msg_ui($msg)`; it is only called by tests, but the same change is inconsistent.

## calculator editor preview leftovers

The page preview of the calculator editor is now built by `calculator_json.js` (docs/llm/frontend.md), so the texts
and styles of the old preview are no longer used: the `TXT` entries `legendClick`, `legendNumbers`, `noInputs`,
`noAssumptions`, `otherOperands`, `noRowGroups`, `noRows`, `rowsNote`, `formulasNote`, `noValue`, `noOptions`,
`result`, `details`, `sources`, `measured` and `assumed` of `calculator_editor.js` with their message ids, and the
rules `.legend`, `.use-case .legend`, `.use-case .derived`, `.use-case .miss`, `.use-case .is-sel` and
`.use-case .empty-list` of `calculator_editor.css`; decide if the message ids are retired. A click in the preview
selects only the parts that `calculator_json.js` marks with `data-part` (header, hideable lead text, arguments,
verdict, sensitivity table, result table, fields, preset buttons, detail tables, formula notes, sources, notes). A
renamed source changes only the `{source:…}` texts that the editor manages; a text of another triple that names the
source keeps the old name.

## exclude of a value or result as its own prepared statement

`sandbox::del()` excludes a word, triple or other sandbox object that is still used with `sandbox::sql_exclude()`,
one prepared sql function with its change log. `sandbox_multi::del()` excludes a value or a result with the general
user row statements `sql_update_user` / `sql_insert_user`; give it the same exclude statement per value and result
table, with its fixtures and a unit test that compares the two.

## owner change before an exclude

`sandbox::set_owner()` sets the user of the object to the new owner, so if the owner removes an object that other
users still use, `del()` excludes it afterwards for the new owner and not for the user who removed it. Keep the
requesting user for the exclude and add a write test with a second user that uses the object.

`sandbox::del()` and `sandbox_multi::del()` also remove the user row of the new owner without writing its content to
the standard row, so the new owner loses the own number or name, and if no third user has changed the object, the object
is deleted for all (question 1 of `docs/llm/pending.md`).

## change log of an exclude without a user row

`sandbox::sql_exclude()` logs the exclude of an object with a user row as the excluded flag and the name of the
object (e.g. `word_update_log_excluded_…_user`), which the change log shows as `deleted user "…"`. The exclude of
an object without a user row (`word_insert_log_…_user`) logs only the excluded flag, so the change log of the
object shows no delete by this user. Log the name in both cases and check both in `assert_sql_exclude`.

## error limit for independent import entries

`docs/llm/dependent-errors.md` stops every following action once `$msg` carries an error, except for fully
independent entries such as the rows of an imported list, which are tried until a configured number of errors.
Neither the `config.yaml` key for this number (a default that each user can overwrite) nor the stop at the limit
exists yet: the import loops try every entry. Add the key, read it via the config of the requesting user, stop
the loop at the limit with a notice that the rest was not checked, and test both sides of the limit.
## wikipedia refresh leftovers

The refresh icon of a wikipedia reference (`url_var::REFRESH_WIKIPEDIA`, `cfg/ref/ref_link_wikipedia.php`,
`web/phrase/phrase::wikipedia_confirm_url`) has these known gaps:
1. Only the english wikipedia is read, because the wikipedia reference type links to `en.wikipedia.org`; a phrase
   of another language would need the language of the reference.
2. A pronunciation is detected by its markers (ipa in `/…/` or `[…]`, "pronounced", "pronunciation", "listen",
   "IPA"), so a bracket that only mentions e.g. "listen" is removed as well.
3. If neither the description nor the wikidata id differs, the confirm page shows no change and no message.
4. The write workflow `wikipedia_refresh` (wf42, `ref_url_tests::wikipedia_refresh_workflow`) reads the live
   wikipedia page, so only the triple page of Geneva (city) before the refresh is a snapshot and the confirm page
   and the saved description are checked by asserts; a hand made summary would need a way to answer the backend
   call offline. The workflow writes the description as a user overlay of usr1 on the base triple and removes the
   overlay afterwards, but the change log entries of that overlay stay with the base triple, because no test helper
   removes the change log of one user on a row that is not deleted. The same is true for the write workflow
   `ref_rows` (wf43) on Zurich (canton): the change log of the description, the changed wikidata id and the
   exclusion of the wikipedia reference of usr1 stays with the base rows after its cleanup.
5. The confirm url of the refresh (`phrase::confirm_url_of_refresh`) carries the complete stored phrase with its
   '8' values and not only the description, so it also carries the name (`k`) and for a triple the from, verb and
   to. The confirm writes the frontend object that `frontend::action_crud` builds from the url alone, without
   loading the stored object first: without the from and the to the backend answers "triple to phrase is
   missing", and without the name `triple::set_names` removes the given name of e.g. "Geneva (city)". The
   carried name equals the stored one, so it is no change and is not logged. A confirm url with only the
   description and its '8' value needs an update path that loads the stored object and maps only the posted
   fields onto it. The undo link of the 'my' tab (`db_object::field_change_confirm_url`) carries one field only,
   so it has the same gap for a triple.
6. The refresh offers the description and the added or changed wikidata reference with one confirm
   (`phrase::confirm_url_of_refresh`, the reference as a '6'-prefixed row, see `url_var::REF_ROW`). Later the user
   should select on the confirm page what is written, e.g. by a checkbox per reference row
   (`url_var::REF_ROW_SELECTED` as a row var) and one for the description, and adjust a value before it is written.
   The confirm form sends the rows by get, so many rows with long texts can exceed the url length of the server;
   the values are never cut, so such a confirm would need the post method.
7. The external key of a wikipedia reference is the slug of the direct url ("Canton_of_Zurich", see the one
   external key rule in `docs/llm/json_structure.md`), and the import json uses only the slug. A key with spaces
   from an import file or a form is still a different key for the backend, so the same page can get a second
   reference and a key comparison misses the match; and `ref::name_link` adds the key to the url without
   encoding, so e.g. "Zürich" or a key with `?` or `#` gives a wrong href. Map a space to `_` when a wikipedia
   reference is read from an import or a form, build the url (`rawurlencode` of the slug) in one function used by
   the link and by `ref_link_wikipedia::summary`, and add a unit test that both spellings give the same key and
   the same url.
8. A wikipedia refresh with the related data (`api/triple/?id=143&fr=frw&ir=1`, Bern (city) without wikipedia
   reference) ended in the fatal error `ref::get_predicate_code_id(): Return value must be of type string, null
   returned`, also after a complete rebuild of the database; the same call without `ir=1` and the call with `ir=1`
   but without `fr=frw` answered correctly. The api now skips the json of a failed refresh, because the answer is
   the message only, and `ref::type_name` no longer reads the code id of a reference without type. The cause is not
   found yet: the suspicion is that a load after the failed refresh step behaves differently, because e.g.
   `ref::row_mapper` returns `$msg->is_ok()` of the shared message instead of its own result, so a reference
   without type reaches the api json. The trace of the fatal is in the system log, which only an admin can read.
9. A create row of the confirm is refused if the phrase has a reference of the same type already
   (`phrase::add_ref_of_row`), because the backend `ref::save` would change that reference instead (see
   `ref::get_similar`), which the import relies on. Open: a confirm that deletes a reference of a type and adds a
   new one of the same type, e.g. to replace the wikipedia page, passes the check when the delete is only an
   exclusion of the user, but the backend then finds the excluded reference as similar and changes it.
10. A backend object that `MapObject::convertToDb` builds from the api json of the frontend has no owner if the
    api json carries none, as the answer of `api/reference` does, and `sandbox::can_change` lets any user change
    the standard row of an object without owner (`save_fields_func`). `ref::save` now takes over the owner of the
    loaded standard row; the generic `sandbox::save` should do the same for every class, and the api answer could
    name the owner, so that no request object can change the standard row of another owner.

## the sign of a phrase id in phrase::set_id

`phrase::set_id()` takes a phrase id, whose sign says word (positive) or triple (negative), but sets only its
absolute value on the object (`set_obj_id(abs($id))`). A new phrase holds a dummy word, so `set_id(-142)` makes
the word 142 out of the triple 142 without any message. `ref::api_mapper`, `triple::phrase_from_api_json` and
`formula_link::set_phrase_from_id` have been switched to `set_obj_from_id()`, but only after the write workflows
ref_rows (wf43) and ref_row_confirm (wf44) had linked a reference of a triple to a word (see "the wikidata
reference of Zurich (canton) moved by the write workflows" below). Still calling `set_id()` with a phrase id that can
be negative:
`data_object::get_phrase_by_id` (the dto branch of `formula_link::set_phrase_from_id`), `data_object::set_phrase_id`
and `phrase_list::add_id`. Make `set_id()` keep the sign like `set_obj_from_id()`, or remove it and switch every
caller, with a unit test per caller that a negative id gives a triple and a positive id a word.

## no mapping after an earlier error for the multi key objects

The row mappers of the objects with a sequence id (`db_object_seq_id::row_mapper` and every child, `phrase`,
`term` and `type_object`) do not start if `$msg` already carries an error and return true only if they have
mapped the row (`docs/llm/dependent-errors.md`). The mappers of the objects with a group id or a text key do not
have this guard yet: `db_object_key::row_mapper`, `db_object_multi::row_mapper_multi`,
`sandbox_multi::row_mapper_sandbox_multi` with `value_base`, `value_time_series`, `sandbox_value` and `result`,
`group::row_mapper` and `figure::row_mapper`. Their list loops already map each row with an own message, so a
list is not affected; a single load after an earlier error still maps the row. Add the same guard and the same
return, with the tests of `test_base::assert_row_mapper_guard` for a value, a result and a group.
`group_list::rows_mapper` calls `rows_mapper_obj` with a group, which has no `row_mapper_sandbox`, so it would
fail on its first row; the group lists are loaded by `load_by_phr` today, which maps the rows itself.

## expected internal errors in tests only via the test-only flag of the message

A test that expects an internal error calls `test_base::assert_log_err` with the message of the call, which sets
`Message::log_test_only`, so that `log_err_msg` resp. `log_err_msg_ui` keep the text of the error in the message and
neither write it to the system log nor count it as an internal error of the run, and the test asserts the text
(first used by the csv row without id of `type_tests`). A bare `log_err` has no message and is always an error of
the run, so a function whose error a test expects reports it with `log_err_msg`. Align the other cases that handle
an expected or an absent internal error in their own way:

1. `math_function_report::backend_result` saves and restores `$sys->errors`, `$sys->error_texts` and
   `$sys->error_links` and sets `$sys->log_writing`, whose purpose is to stop the log writer from calling itself;
   set `log_test_only` on the message it hands to `calc_internal::parse` instead, once the parser reports its
   errors with `log_err_msg`.
2. `term::row_has_ids` is public only "so that the check can be tested without the error log of the row
   mapper" (`term_tests` 233-238); test the corrupted row with `term::row_mapper_sandbox` and
   `assert_log_err` instead, so that the `TERM_ROW_ID_MISSING` and the logged text are checked too.
3. `math_tests` (around line 179) says in a comment that "no cannot parse error is logged", but no assert
   checks it; add an assert that no internal error is logged, e.g. a `test_base::assert_no_log_err`.

These cases have been found by a search for the comments that name the error log; a test that triggers an
internal error without saying so shows up as an internal error in the summary of a test run.

## a triple whose own name is cleared is reported as a duplicate of itself

If a user clears the own name of a triple (`set_name('')`, so that the generated name is used), `sandbox::save`
reports "A triple that links … already exists" about the triple itself: `sandbox_link_named::is_key_updated`
compares the raw `name` ('' against the stored name) and starts `get_similar`, which finds the same triple, but
the rename branch of `save` compares `name()`, which falls back to the generated name, so both names are equal
and the save ends in the last `else` with the duplicate message. Use the same name comparison in both places,
so that clearing the own name is saved as a rename, with a write test for it; found by the second user test of
`triple_write_tests`, which therefore saves an own object of the second user.

## the reference write workflows change the change log of a seed triple

`ref_write_url_tests` runs `ref_rows_workflow` and the six cases of `ref_row_confirm_workflow` on the seed triple
"Zurich (canton)" (`triple_names::CANTON_ZURICH_ID`): each writes an overlay of `usr1` and removes it with the
logged `del_usr_cfg`, so that every run adds "deleted user" and protection rows to the change log of the seed
triple. The snapshots that show this change log therefore depend on the runs since the last `reset_db`:
`views_by_object/triple/triple_default_triple_142.html` (since fbf6fa381 with the rows of one run) and the six
confirmed pages of `workflow_write/ref_row_confirm_wf44/`. Move both workflows to a test triple:

1. **Test triple:** `create_test_db_entries` creates a triple with a reserved test name (`System Test …`) of
   another user than `usr1`, e.g. `usr2`, with a description, a wikipedia and a wikidata reference, so that the
   changes of `usr1` stay overlays; the cleanup deletes the triple and its references through `del()`, and
   `cleanup_change_log_deleted` removes the change log rows that carry the test name.
2. **Fixed ids:** the snapshots contain the id of the triple and of both references (today 142, 276 and 277 in
   the reference rows), but a created triple gets a new id each run and `wf_fixed_id` pins only the main
   object; find how the reference ids of the rows are pinned in the snapshots before the move.
3. **Workflow:** `ref_rows_workflow`, `ref_row_confirm_workflow`, `ref_row_confirm_url`, `ref_row_of_case`,
   `assert_ref_row_written` and `cleanup_ref_rows` use the test triple and its references instead of
   `CANTON_ZURICH_ID`, `ZURICH_CANTON_WIKIDATA_*` and `ZURICH_CANTON_WIKIPEDIA_*`; `ref_rows_form_workflow`
   moves too and gets its write version in `ref_write_url_tests`, which checks the three references in the
   database after the confirm, because today it only renders on Zurich (canton).
4. **Snapshots:** the existing snapshots of `ref_row_confirm_wf44` (12 html and 12 url files each in `workflow/`
   and `workflow_write/`) show triple 142 and are rewritten by the developer with a run with `test_files::AUTO_UPDATE_TEST_FILES`;
   `triple_default_triple_142.html` goes back to the seed history only (as before fbf6fa381).
5. **Check the other two:** `wikipedia_refresh_workflow` ("Geneva (city)") and `wikidata_refresh_workflow`
   ("health") write overlays on seed objects too; move them as well if a snapshot shows the change log of
   these objects.

## one message for all steps of a workflow stops a later write after an earlier error

`url_test_base::wf_start` creates one message and one `user_request` for all steps of a workflow, and the frontend
`db_object::add_via_api`, `update` and `del` convert this whole message into the backend message
(`MapObject::convertMsgToDb`). So an error of an earlier step, e.g. of a render, stops the row mappers of a later
write step (`docs/llm/dependent-errors.md`): e.g. the reload at the start of `sandbox::del` maps nothing, and
the delete only logs a warning and deletes nothing, without a message for the step. Found by
`word_write_url_tests::url_to_action_write_tests`, where the add and the delete url shared one message; that test
now runs the delete with an own request. Fix it for all workflows:

1. **Per step:** each step of `assert_step` that sends a url (like a new http request) gets an own message,
   and the message of each step is asserted, so that the step that has the problem is named.
2. **Frontend writes:** check whether `db_object::add_via_api`, `update` and `del` should give the backend an
   own message with only the requesting user and merge the result into the frontend message, so that a
   message of an earlier step of the same request does not stop the write.
3. **Tests:** a write test with a not ok message before a confirmed delete url, which deletes the object and
   still reports the earlier message.

## the plain message texts in the api json of a user message

The backend `user_message::api_array` carries only the message ids (`json_fields::USER_MESSAGES`), the messages
with vars and the status, so a plain text of `add_message_text`, e.g. "Delete of … failed due to …" of
`sql_db::delete` or the texts of `sandbox::del`, is lost on the way to the frontend: the frontend message is not
ok and has no text. Today the frontend writes call the backend directly (the REST call of `db_object::del`,
`update` and `add_via_api` is still a TODO), so `MapObject::convertMsgToUi` copies the plain texts; the json
of the REST answer does not carry them. Before the REST call is activated:

1. **Json field:** add a json field for the plain texts, e.g. `json_fields::USER_MESSAGES_TEXT`, which the
   backend `api_array` fills from `get_all_messages()` and the frontend `api_mapper` reads with
   `add_message_text`; the backend `api_mapper` and the frontend `api_array` the same way, so that both
   directions keep the texts.
2. **Remove the workaround:** remove the copy of the plain texts in `MapObject::convertMsgToUi`, because the
   api array then carries them.
3. **Text:** the shared `Message::text()` ("TODO Prio 1 fill up") includes the last plain text if there is no
   message id, so that `test_base::assert_msg` no longer needs its fallback to `get_last_message()`; or the
   plain texts are replaced by message ids, as the TODO of the frontend `user_message::api_array` asks.
4. **Tests:** a unit test that a backend message with a plain text keeps the text through `api_array` and
   `api_mapper` in both directions.

## the value and result groups by phrase for the formula update

`group_list::get_grp_by_phr` should select the value and result groups that contain at least one phrase that a
formula is assigned to and one phrase that it uses, so that `result_list::frm_upd_lst` knows which results to
recalculate after a formula change. The old raw sql read `group_phrase_links`, a table that the current database
setup does not create, so it now reports that the selection is not implemented (`log_err_msg`) and returns no rows.
`frm_upd_lst` has no caller yet. Before it gets one:

1. **Builder:** a `load_sql_*` builder with the sql creator for the current value and result tables, whose
   group id contains the phrase ids (`docs/llm/group_id.md`), with a fixture for Postgres and MySQL.
2. **Time words:** decide whether the time words are still separated from the phrases, as the commented out time
   selection of the old sql did.
3. **Tests:** a unit test of the builder and a write test that a formula change selects the results of a value
   with an assigned and a used phrase, and its negative: no result without a used phrase.

## the median user of a group is selected without where

`sql_creator::select_by_id_not_owner` adds the id, the owner and the excluded condition with `add_par` but
without a where entry, so `sql_creator::where` leaves them out and the statement selects all user rows of the
table. It is reached by `sandbox_multi::load_sql_median_user` for a group (`median_user`, used by `not_used` and
`del`); values and results override the builder in `sandbox_value`.

1. **Builder:** `load_sql_median_user` of `sandbox_multi` uses `add_where` for the id and the owner and the
   excluded condition like the other builders, so `select_by_id_not_owner` of `sql_creator` has no caller left
   and goes.
2. **Tests:** a unit test with a fixture for Postgres and MySQL of the median user of a group, with and without
   an owner.

## the dead links of the verb list

`web/verb/verb_list.php::dsp_list` builds the links `/http/link_type_edit.php?id=` itself, but `http/` has no
such script, so every verb link of `verb_list.html` leads nowhere; its unused `$add_script` names the same kind of
script.

1. **Links:** the link of a verb uses the edit view of the verb, like the other lists, and `$add_script` goes,
   because the add button is built by `btn_add`.
2. **Tests:** the snapshot `object_pages/verb_list.html` is updated by the developer and a ui test checks that a verb
   link names the verb edit view.

## the source selector of each reference row lists all sources

The reference rows of the word and triple edit form (`system_form::form_ref_rows`, `system_form.php:2468`) write
for each row a source selector with every source (`ref_row_source`, `:2600`), because the sources are loaded
without a pattern (`source_list::load_for_selector`, `:2482`, `source_list.php:97`). In a write run these are about
520 options per row: the edit page of a word with only the add row grows by 1612 lines
(`workflow_write/change_word_wf2/wf2_show_edit.html`), and each stored reference adds the same list again, so
every word and triple edit page carries a multiple of the source list.

1. **Decide:** either all rows share one list of the sources that is written once per page, e.g. one datalist
   that the source field of each row names, or each row shows only its stored source and a search field that
   loads the matching sources by a pattern, like the phrase selector; the posted value stays the source id, so the
   compare with the '86' value of `url_var::is_ref_row_change` is unchanged.
2. **Tests:** the snapshot `object_pages/reference_form_rows.html` and the edit view snapshots are regenerated, and
   a ui test checks that the number of source options of the form does not grow with the number of rows.

## the change list of a norm or big value or result misses its changes

`change_log_list::load_sql_obj_fld` filters the changes of a value or result by the change table and field of
`values` resp. `results` (`change_table_id`), but a norm or big value or result writes its changes with the table
`values_norm`, `values_big`, `results_norm` or `results_big` (`sandbox_multi::log_norm` and `log_big`), so the
query finds none of them; and both `load_sql_obj_fld` and `load_sql_obj_last` read only the numeric value change
tables, never `change_values_time_*`, `change_values_text_*` or `change_values_geo_*`.

1. **Table:** the table filter of a value or result uses the table that the log object of its key type sets, e.g.
   one named function that returns the change table name of a class and a group id, used by the write and the
   read, so that both can no longer differ.
2. **Value type:** the change class of a value is chosen from its value type as well as from its key type, which
   the list load needs as a parameter, because the group id alone does not say if a value is a number or a text.
3. **Tests:** a write test reads the change list of a norm value and of a big value and finds the change it has
   written; the sql fixtures of the changed queries are regenerated.

## the leftover check of the write tests reads only the standard table of a class

`test_db_load::csv_leftover_check` compares the rows of each class of `def::MAIN_CLASSES` after the write tests with
the rows after the reset, but it reads each class with `sql_creator::sql_all`, which selects only the standard table
of the class, e.g. `results`, `values` and `groups`. A row that a write test leaves in another table of the same
class is never reported: the prime, main and big tables of the results, the prime and big tables of the values, the
time, text and geo value tables of each key type, the prime and big tables of the groups, and the user overlay
tables, e.g. `user_words` or `user_values`. E.g. the result of the seed formula "increase" that
`formula_trigger_tests` saved stayed unseen in the main result table until its group got a text key and the result
moved to `results`.

1. **Tables:** the check reads every table of a class, e.g. one named function per class that lists the tables
   with their key type and value type, the same list that the reset and the table creation use, so that a new table
   is checked without a change of the check.
2. **Report:** a leftover row names its table as well as its class, because the same key can be in several tables.
3. **Tests:** a unit test checks that the table list of value, result and group contains every table of the
   database setup of the class; the expected csv files of the added tables are created from the reset database.

## the cleanup of an unnamed test triple fails without a report

`test_db_load::del_triple` returns `true` as soon as it has found the triple, ignores the result of `triple::del`,
and deletes always as `usr1`, because its message is a new `user_message($this->env->usr1)` and not a
`clone_reset()` of the given message. It finds the triple by the ids of its two words, which `load_word` loads for the
user of the message, so it finds nothing once one of the words is excluded for that user, e.g. after a word that a
triple still uses has been excluded instead of deleted. `test_cleanup::cleanup_unnamed_test_triples` ignores the
result of each call. E.g. "mathematics (System Test Word Parent)" (math is test parent), which `word_write_tests`
adds with `add_child`, stays in the database after a write test run that has stopped before the final cleanup, and the
next run neither removes it nor reports it, until the phrase list api test of the read phase finds the extra triple.

1. **User:** `del_triple` uses a `clone_reset()` of the given message, so that each run of `write_named_cleanup`
   deletes as its own user, and returns the result of `triple::del` and the state of its message.
2. **Load:** the triple is found even if one of its words is excluded for the user, e.g. by the standard words or by
   the generated triple name, and a triple that is not found is no error, because most runs have nothing to remove.
3. **Report:** `cleanup_unnamed_test_triples` checks each found triple with `assert_true` like the named cleanups
   above it, so a failed delete names the triple in the test run.
4. **Tests:** a write test adds the test parent triple, excludes the test parent word for the user and checks that
   the cleanup removes the triple; `del_triple_by_name` gets the same message and result handling.

## the external key of a reference in the user overlay row without log

The user overlay row of a reference keeps its external key, because `ref::link_key_fields` names only the phrase
(see `sandbox::sql_insert_with_log`). The insert without log in `sandbox::sql_insert_switch` has no check whether the
key is a real change, so the overlay row of an exclusion written this way also gets the stored key;
`save_fields_func` always writes with the log, so only a direct `sql_insert` call is affected.

## the wikidata reference of Zurich (canton) moved by the write workflows

Before the sign fix of the phrase id and the owner fix of `ref::save`, the write workflows ref_rows (wf43) and
ref_row_confirm (wf44) moved the wikidata reference 277 of Zurich (canton) to the word with id 142 and changed its
standard row; a database that has not been rebuilt since then still has these rows, which the cleanups cannot
repair, because they only look at the references of the triple.

## wikidata ids that are the reference of more than one seed phrase

The wikidata import never guesses a phrase for an id with more than one phrase (`import_wikidata::phrase_of`,
`WIKIDATA_ID_TWICE`), so the values of these ids are not imported until the seed keeps the reference at one phrase
only. Step 3 of the wikidata import has removed Q4917 from "U.S. dollar"; the other 33 ids of the seed
(`src/main/resources/messages`) need a review, because some look like synonyms or symbols and some like wrong ids:

- probably a symbol or a synonym, which keeps the reference only at the named phrase: Q25344 (Swiss franc, CHF),
  Q8146 (Japanese yen, Yen), Q25224 (Pound (sterling), Sterling), Q82435 (Euler's number, e), Q122894 (Planck
  constant, h), Q325519 (acid dissociation constant, pKa), Q901344 (global warming potential, CO2eq), Q8134
  (economic, economics), Q39297 (volume, volumetric), Q83147 (chemical formula, molecular formula), Q58702 (death
  rate, mortality rate), Q76005 (tensile strength, ultimate strength), Q216320 (fluid flow, flow), Q1134348 (flow
  rate, volumetric flow rate, discharge), Q186509 (mathematical constant, constant), Q179179 (interest rate,
  interest), Q11188 (world population, world), Q35852 (are, hectare), Q180618 (genetic code, codon)
- probably a wrong id at one of the phrases: Q44432 (heat, sine), Q41509 (cylinder, mole), Q9021 (Planck,
  Schrödinger), Q170804 (NA, Weber), Q175854 (ideal gas law, phobia), Q331769 (complexity, mood), Q173817
  (perimeter, radius), Q11570 (gigatonne, kilogram), Q11408 (electric field, magnetic field), Q13048280
  (heterozygous, homozygous), Q19615136 (dominant allele, recessive allele), Q515905 (gross primary production, net
  primary production), Q159375 (standard deviation, fraction), Q11412 (Newton's law of gravitation, gravity)

## wikidata import preview as a job

The import preview of the values of wikidata (`cfg/import/import_wikidata_preview.php`, decided by the developer on
2026-11-11 as a later step) reads the entity json and, for each unit and criterion without a phrase of the pod, its
label while the user waits for the page. If these reads make the page wait longer than
`import_wikidata::READ_TIMEOUT`, the read should become a job: the refresh icon creates the job, the user sees it in
the own jobs, and the preview is opened from the job result. Until then a label that cannot be read is reported per
claim and the claim is not imported.

## the job buttons write through an api put without the token of the session

Found 2026-11-11 with the wikidata import: `web/system/job.php::change` sends the priority change or the cancel of a
job as an api put to `api/job`, whose `controller::change_permitted` requires the anti csrf token of the session
(`server_guard::csrf_token_valid`). The frontend calls the api server to server, and `rest_call` sends a token only
in a test run (`test_base::api_login`), so in production the change is probably always refused with
`msg_id::CHANGE_BLOCKED_SESSION_TOKEN`. The wikidata import confirm had the same problem and now writes in the process
of the frontend like `db_object::update` (`frontend::import_confirmed`). To decide: the job change does the same, or
the api accepts a server to server call of the own pod (`server_guard::from_own_pod`) without the token, which needs a
security review.

## review of the uncommitted http_old phase 2 change

Review of 2026-11-13 of the working tree on top of `60ea05136` (last used default, export api, import upload and the
deletion of 10 `http_old` scripts and the 2 `dev` experiments, see `docs/llm/dev-log/2026-11-12_http_old_phase2.md`).
No code was changed by the review.

1. **Line balance:** the change adds 2011 lines and deletes 1747, of which about 1510 are the deleted scripts; so
   about 1750 lines of new code remain for the defaults, the export and the upload. Candidates for the step by step
   undo, from the least needed: the preselect of a saved value (point 2), the csv of the formula results as an own
   export format (`export::formula_result_csv`, `formula_result_rows`, `library::csv_text`, the format `efc` with its
   view test), the five refusal messages of the upload (`import::upload_refused`) and the counters per object type
   (`data_object::counts_by_table`, `frontend::import_summary`).
2. **Preselect of a saved value:** `web/value/value.php::source_selector` (`:732`) preselects the last used source
   for every value without a source, also on the edit view of a saved value (e.g. wf35 `change_value_group`), because
   the id of a new value can be its group id; the request was to preselect only for a new object. The triple
   (`web/word/triple.php:953`) preselects only without a verb, which is a new triple. To decide: a value preselects
   only on the add view, e.g. by the view id of the form.
4. **One json key with two meanings:** the user json sends the last used verb id as `json_fields::VERB`
   (`verb_id`, `cfg/user/user.php:802`, `web/user/user.php:788`), while the triple json sends the whole verb object
   under the same key (`cfg/word/triple.php:885`); the source uses its own `json_fields::SOURCE_ID`. To decide: a
   `json_fields::VERB_ID` for the id, like the source.
5. **Helper without instance:** `source::del_links` and `verb::del` create an empty `new user()` only to call
   `clear_last_used`, which uses no field of the user (it updates every user row); a static function or a function
   of the user list says that no user is meant.
6. **Leftovers:** `test_base::assert_api_get_json` (`test_base.php:1433`) has no caller; the fixture
   `test/resources/api/json/word.json` is read by no test (the developer removes it, test resources are add only).
7. **Counters of the upload:** `data_object::counts_by_table` counts every object of the uploaded json after the
   save, also the ones that existed already and are unchanged, while `msg_id::IMPORT_UPLOAD_DONE` names them as
   imported; either the text says "in the file" or the counters count only the added and changed objects.
8. **Backend import in the frontend process:** `frontend::action_import_upload` creates the backend `import` in the
   frontend like `import_confirmed`, a second direct backend write path next to `db_object::add_via_api`; it moves to
   the api together with the other frontend writes (TODO Prio 2 of `db_object::add_via_api`).
9. **Before the commit:** `test/php/const/files.php:46` has `AUTO_UPDATE_TEST_FILES = true` (also in the last
   commit); `a_selected_test.php` has twelve test classes switched on for this change; the generated docs
   (`docs/code_*.md`) and the snapshots written by the auto update are checked with the diff.
10. **Ids after the reset:** `test/resources/unit/user/list.csv` has the four env users at 11-14 instead of 9-12;
    the next `/test/reset_db.php` shows if the shift is stable (then a setup import uses up two user ids) or a
    leftover of the database before the reset.

## the sys_log id shown to the user

The user never sees a database id if it can be avoided (`docs/llm/frontend.md`), so the error log entry by the url
id of the retired `http_old/error_log.php` is declined, and a critical error tells the user that the admin is informed
without a link. One place still shows the sys_log id to the user:

- **The admin dashboard prompt of `pending.md`** ("fill the sys_log_detail view ...", "## admin dashboard" →
   "### errors"): the page of one sys_log entry is opened by its id from the dashboard tables, which is fine for an
   admin, but "a normal user may only see their own errors" opens it for a normal user too; the page of one entry
   is only for an admin, and a normal user sees the own errors only in the list of the user view.

## an edit or del view without an id (missing part of the retired http_old/source_edit.php)

The source edit and del view (`views::SOURCE_EDIT_ID`, `SOURCE_DEL_ID`) without an id or with an unknown id tell the
user that the source is missing, as the retired page did with "No source found to change because the id is missing".
An unknown id already gives the message `msg_id::OBJECT_NOT_FOUND` (`db_object::load_by_id`, checked for a word in
`unit_write/word_write_tests.php:674`), but an edit view without an id renders an empty form (`frontend::url_to_html`,
the object is only filled from the url). The empty form is the same for every edit and del view of a db object, so
ask the developer whether the check is generic for all edit and del views (e.g. by the view type, with one message
that names the object) or only for the source.

Tests: a unit ui test of the source edit view without an id and with an unknown id, each shows its message; the
negative: with a known id the form is shown; the snapshot of the edit view without an id. Test runs: no import and no
id changes, so a `test/test_part.php` run with the ui tests and `run_html_snapshots`, then the full `test/test.php`.

## the verbs view lists the verbs (missing part of the retired http_old/verbs.php)

The verbs view (`views::VERBS_ID`, code id `verbs` in `messages/system_views.json`) has no component, so the page is
empty (snapshot `views_by_id/verb/170_verb_2.html`). It gets a component that lists all verbs with the name, the
reverse name, the description and the usage, an edit and a delete button per row and one add button
(`views::VERB_ADD_ID`, `VERB_EDIT_ID`, `VERB_DEL_ID`), the buttons only for an admin, because only an admin may change
a verb. The component builds its urls with `html_base::url_new` and the view consts, and
`web/verb/verb_list.php::dsp_list`, which has no caller and builds dead links, is removed or rewritten for it; the
details are in "### verb list view" and "## the dead links of the verb list" above. The workflow `change_verb` (wf48)
and the snapshots `70_verb_add_1.html`, `71_verb_update_2.html` and `72_verb_del_2.html` already cover the other verb
views.

Tests: the snapshot of the verbs view for an admin with the buttons and for a user without them;
`object_pages/verb_list.html` with the links to the verb views. Test runs: a new component type and component shift
the component ids, so `/test/reset_db.php` and the full run with re-pin.

## the remaining parts of the retired http_old scripts

All scripts of `http_old/` are retired. The following parts of the scripts `value_edit.php`, `value_add.php`,
`user.php`, `formula_result.php`, `formula_test.php`, `view_add.php`, `view_select.php`, `view_edit.php`,
`async_process.php` and `calculate.php` have no generic view yet and have a low priority. The more detailed
sections `### <view> (missing parts of the retired http_old/<script>.php)` above describe the same gaps; the line
numbers below are those of the files when the suggestions were written (commit `8b60ac85d`).

### value edit and value add view

The value views get what the old pages did (`### value edit view`, `### value add view`): the edit view shows and
changes the phrases of the value and refuses an empty number (`web/value/value.php::input_valid`) and the time
selector; the add view takes the phrases of the new value from the calling page and converts the user entry
(`value_base::convert`). The phrase selector of the edit and the add view is the main effort.

A new value gets its phrases step by step in the simple add view (`views::VALUE_ADD_ID`, workflows `add_value` wf31
to `add_value_details` wf34), whose 'more details' link opens the detail add view (`views::VALUE_ADD_DETAIL_ID`) with
the chosen phrases (`url_var::PHRASE_LIST`, `ui_select.php:510-513`). Open:
- the add button of the old value tables (`button::add_value`, `web/html/button.php:270-296`, called by
  `value_list.php:4081`, `:4114`) still has the prefill switched off (`// TODO Prio 2 activate`), so its title
  "add new value similar to ..." opens the add view without these phrases
- a typed number like `1'000` is refused as not numeric (`web/sandbox/sandbox_value.php:192-199`,
  `msg_id::URL_VALUE_NOT_NUMERIC`), and `value_base::convert` (`cfg/value/value_base.php:1786`), which removed the
  spaces and the thousand separators for the old pages, has no caller; an empty number is ignored by the url
  mapping (`$number != null`), and the frontend value has no own `input_valid`
- the edit view (`views::VALUE_EDIT_ID`) shows the phrases in its title, but only the group name field
  (`url_var::GROUP_NAME`) can be changed, not the phrases; the time selector is noted in `### value edit view`

Three changes, each with its own log file:

#### step 1: the add button with the phrases of the table

`button::add_value` builds its url with the phrase ids of the table row as `url_var::PHRASE_LIST`, like the
'more details' link (`ui_select.php:510`), instead of the switched off `id_url_long`. Update the two sections
`### value edit view` and `### value add view`: the done parts go, what stays open is named with the steps below.

Tests: a ui test of `button::add_value` with a phrase list gives the url with the phrase ids and its title, and
without a phrase list the url without them; the snapshot of a value table with the add button.

#### step 2: the number as the user types it

The url mapping of a value (`sandbox_value.php:192`) accepts the number in the format of the user: the thousand
separator and the decimal point of the frontend config (`$ui_sys->cfg`, like the display of a number) are taken
out before the check, so `1'000` gives 1000, and a text that is still no number gets the message as today. An empty
number of the edit view gives the message of the old page ("An empty number should not be saved. Please
delete/exclude the value instead.") instead of a save, in a frontend `value::input_valid` (the input check of the
other objects is `input_valid`, e.g. `web/word/word.php:246`). `value_base::convert` is removed, because the
conversion is done before the backend, or it is used by the backend api for a number sent as text; ask the
developer which.

Tests: a unit test of the url mapping with `1'000`, `1'000.5` and ` 12 ` (the number) and `abc` (the message); a
ui test of the edit view with an empty number (the message, no confirm page) and its negative with a number; the
workflow `add_value` with a number with a thousand separator.

#### step 3: change the phrases of a value

Decided by the developer: changing the phrases of a value creates a new value and deletes the old. The phrases are
the key of a value (the group id), so a value with other phrases is another value, like a triple with another from,
verb or to is another triple: the edit view shows the phrases with a selector to add and remove one, and the
confirm excludes the value of the old phrases for the user and creates or updates the value of the new ones, never
a change of the key of the old value. The time selector of the value (`### value edit view`) is a part of the same
selector.

Tests: a workflow `change_value_phrases` (and its write version on the value of the `add_value` workflow, never
on a seed value): show the edit view, remove one phrase and add another, save, confirm with the preview of the old
and the new phrases, confirmed, and check that the old value is excluded and the new one exists; its negative: a
change to the phrases of an existing other value tells the user that this value exists instead of overwriting it.

Test runs: no import and no id changes, so each step needs a `test/test_part.php` run with its ui, unit and
workflow tests and `run_html_snapshots`, then the full `test/test.php` before its commit.

### user view

The user view (`views::USER_ID`) gets the settings form instead of `'user_setting placeholder'`, the latest changes
of the user, the import link for a user with `user::can_import` and all open issues for an admin
(`### user settings view`).

The user view is `views::USER_ID` (123, snapshot `views_by_id/user/123_user_9.html`), the import view is
`IMPORT_ID` (145). Today the user view shows the title, the placeholder `'user_setting placeholder'`
(`system_page::user_setting`, `system_page.php:805-808`), the issues of the user (`user system errors`) and the
overwrites of the user with their undo (`all user overwrites`, which covers the sandbox list of the old page); the
settings form exists (`web/user/user.php::form_edit`, `:933-958`), but has no caller and posts to the view
`views::USER_EDIT`, which is only a code id of "views to be created" (`shared/const/views.php:605-612`);
`dsp_changes` (`:965`) and `dsp_errors` (`:975`) exist; the "own changes" view (`views::CHANGE_LOG_USER_ID`, 119)
shows "this page is not yet available".

Two changes, each with its own log file:

#### step 1: the settings form of the user view

`system_page::user_setting` gets the user of the view and shows `form_edit`; the form posts to the user view with
the confirm step like the edit views of the other objects, and the confirm writes the change of the own user (an
admin may change any user) the way the signup writes a new user (`frontend.php:2317`); `views::USER_EDIT` goes from
the list of the views to be created, or becomes a real view if the form needs its own page (ask the developer).
The changed email needs the confirmation of the new address before it is used for a login, like the signup; ask
the developer whether this is part of this step or a gap of its own.

Tests: the snapshot `123_user_9.html` with the form; a ui test of the form for the own user and its negative, the
form of another user for a user who is no admin is not shown; a write workflow that changes the first name of a
test user (never of a seed user), confirms and checks the database.

#### step 2: the latest changes, the import link and the issues for an admin

- the user view shows the latest changes of the user (`dsp_changes` with a small size) with a link to the "own
  changes" view, and the "own changes" view (`CHANGE_LOG_USER_ID`) shows the change log of the user with paging
  instead of its placeholder
- the user view shows the link to the import view (`views::IMPORT_ID`, not `http/import.php` as
  `### user settings view` says) for a user with `user::can_import`
- the issues component shows all open program issues for an admin (as the old `dsp_errors` with the type 'other')
  and the own issues for any other user

Tests: the snapshot of the user view for a normal user (no import link, own issues) and for an admin (import link,
all issues); the snapshot of the "own changes" view with the changes of a test user.

Test runs: no import and no id changes, so a `test/test_part.php` run with the user ui and write tests and
`run_html_snapshots`; the full `test/test.php` before each commit.

### result explain and formula test view

The result explain view (`views::RESULT_EXPLAIN_ID`) explains a result with `web/result/result.php::explain` and
the leading and the time phrase of the url (`### result explain view`); the formula test view
(`views::FORMULA_TEST_ID`) shows the calculation step by step with the 'more details' level and the response time
limit, the 'refresh results' button and maybe the admin only 'user' parameter (`### formula test view`); today both
are placeholders of `system_page`.

The result explain view is `views::RESULT_EXPLAIN_ID` (63, snapshot `views_by_id/result/63_result_*.html`), the
formula test view `views::FORMULA_TEST_ID` (59, snapshot `views_by_id/formula/59_formula_formula_test.html`). Both
components return their placeholder (`system_page::result_explain` and `formula_test`, `system_page.php:781-790`),
and no page links to the two views. The frontend has no explain function, and `element_grp_lst` exists only in the
backend (`cfg/formula/expression.php`); the backend has the data (`result::$src_grp`,
`cfg/result/result.php:198`, the formula, its element groups and `phrase_list::assume_time`). The old formula test
calculated a formula with `formula::calc` (`cfg/formula/formula.php:1573`) for the given phrases or for its whole
calculation queue in the request, with a debug level per 'more details' link and the frontend response time
(`triples::RESPONSE_TIME`) as the limit, and its 'refresh' deleted all results of the formula (`res_del`) and
calculated them again in the request. The job type `job_types::FORMULA_UPDATE` exists. Two changes, each with its
own log file:

#### step 1: the result explain view

- the backend api of a result (`api/result`) answers on request (a new url var, e.g. `url_var::EXPLAIN`) with the
  explanation: the formula with its expression, the source phrases of the result, and per element group of the
  expression its names, the assumed time and the values used, each with its id for a link
- a new frontend `result::explain` shows this answer: the title with the phrases and the number of the result, the
  formula with a link, and per element group the names and the values with a link; the leading and the time phrase
  of the old url sort and limit the explanation, ask the developer whether they are still wanted
- `system_page::result_explain` gets the result of the view from the url id and shows the explanation, or a
  message if the id is missing, unknown or names a result without explanation
- the result page gets a link to the explain view

Tests: an api test of the explanation of a seed result with its element groups and values; a ui test of the
explain view with the explanation of a test result (in test mode without a backend call) and its negative, an
unknown id gives the message; the snapshot `63_result_*.html`.

#### step 2: the formula test view

- the backend api of a formula calculates on request (e.g. `url_var::CALC_TEST`) the formula for the given
  phrases without saving and answers with the steps: the phrases used, the values found and the result, with the
  details of the given debug level; without phrases it calculates only the first entries of the calculation queue
  that fit into the response time and says how many are left, because the whole queue is a job, never a long
  running request (the same rule as for the recalculation of all results below)
- `system_page::formula_test` shows these steps for the formula of the url with the 'more details' link to the
  next debug level, or a message if the formula is missing or unknown
- the 'refresh results' button creates a `job_types::FORMULA_UPDATE` job for the formula through the confirm flow,
  and the job control view shows its progress, instead of deleting and calculating all results in the request
- the 'user' url parameter of the old page (the calculation as another user sees it): ask the developer whether it
  is still wanted; if yes, only for an admin
- the formula page gets a 'test' link to the view, and `web/formula/formula.php::dsp_test_and_samples` goes, the last
  part of the dead formula edit render path, whose links still point to the retired `formula_test.php`

Tests: an api test of the calculation steps of a seed formula for given phrases, compared with the stored result,
and that nothing is written; a ui test of the test view with the steps and of the 'more details' link; a write test
that the refresh button creates one formula update job and its negative, a user without the right to change the
formula gets the message; the snapshot `59_formula_formula_test.html`.

Test runs: no import and no id changes, so each step needs a `test/test_part.php` run with its api, ui and write
tests and `run_html_snapshots`, then the full `test/test.php` before its commit.

### view add, view select and view edit

The view add view opens the view edit view after the add and takes the sample word and the view type from the url
(`### view add view`); the alternative views of the edit icon menu get the 'design the view' and the 'delete the
view' button per view (`### view select page`); the view edit view becomes the view designer, which creates and
moves the components and shows the sample word (`### view edit view`). The missing in-use check of the view del
view is `### view del view`.

The views are `views::VIEW_ADD_ID` (84), `VIEW_EDIT_ID` (85, snapshot `views_by_id/view/85_view_update_1.html`) and
`VIEW_DEL_ID` (86). The view edit view shows the components of the view with a link to change the component link
(m=93, with the order number, `views::COMPONENT_LINK_EDIT_ID`), to remove the component (m=94) and the selector
"select to add" of the component link add form, and the switch icon of an alternative view in the edit menu
(`view::switch_link`, `web/view/view.php:783`) opens the edit view of the object with this view preset and saves it
through the confirm step. Open:
- no button creates a new component from the view edit view and links it to the view, and moving a component
  up or down is only possible by its order number
- the add of a view goes back to the calling page instead of opening the view edit view of the new view; the
  sample word ('word' url var of the old pages) and the type preset via the url (blocked by
  `frontend::url_has_object_values`) are missing
- the frontend view has no `input_valid`, so a view that is the default view of a word or a triple can be
  deleted (the check of a word: `web/word/word.php:246-270`, `msg_id::DELETE_IN_USE`)
- the edit menu (`sandbox::menu_view_items_ui`, `web/sandbox/sandbox.php:314`) has no 'design the view' and no
  'delete the view' entry per alternative view, and the snapshots of `views_by_object/` show no alternative view,
  because the test render does not pass the type cache and the page object to the menu
- the description of the component type "view tab box" still names the related views and their buttons
  (`component_types::VIEW_TAB_BOX_COM`, `shared/types/component_types.php:495`, `db_code_links/component_types.csv:26`,
  `messages/base_views.json:48`, `system_views.json:1098`), but the tab box shows only the change log
- what is left of the legacy designer code has no caller of the frontend: `view::dsp_navbar_no_view`, `dsp_hist` and
  `dsp_hist_links` of `view` and `view_exe`, and the then unused `api::DSP_COMPONENT_*` consts (`shared/api.php:183-187`);
  `dsp_navbar_html` and `dsp_navbar_html_no_view` are reached only if `html_base::UI_USE_BOOTSTRAP` is false

Four changes, each with its own log file:

#### step 1: the delete of a view in use and the entries of the edit menu

- the frontend view gets `input_valid` like the word: the delete of a view that is the default view of a word or
  a triple of another user is refused with `msg_id::DELETE_IN_USE`; ask the developer whether the components
  linked to the view also block the delete or are unlinked with it
- the edit menu gets per alternative view a 'design the view' entry (`views::VIEW_EDIT_ID`) and a 'delete the view'
  entry (`views::VIEW_DEL_ID`), the delete only for a user who may delete the view; the test render
  (`test_base::assert_view_html`) passes the type cache and the page object, so that the snapshots show the menu
- the description of the "view tab box" says that it shows the change log, in all four places

Tests: a ui test of the delete of a view used by a word (the message) and its negative, an unused view gives the
confirm page; the snapshots of `views_by_object/` with the alternative views and their entries, and for a user
who may not delete a view without the delete entry.

#### step 2: the view add and the sample word

- after the confirmed add of a view the view edit view of the new view is shown, so that the user adds the
  components right away
- ask the developer whether the sample word is still wanted: if yes, the view edit view gets a term selector and a
  preview of the view for this term below the form, and the 'word' url var presets it; the type preset via the url
  is solved together with the same gap of the word add view (`frontend::url_has_object_values`,
  `### word edit view`)

Tests: the workflow `add_view` (wf22) ends on the edit view of the new view; with the sample word a ui test of the
preview for a seed word, and its negative without a word shows no preview.

#### step 3: create a component from the view and move it

- the component list of the view edit view gets an add button that opens the component add view
  (`views::COMPONENT_ADD_ID`) with the view preset, and the confirmed add links the new component to the view at
  the last position
- each component row gets a move up and a move down button, which write the order number of the two component
  links through the confirm step (the old `view::entry_up` and `entry_down`); ask the developer whether the order
  number of the link edit view is enough instead

Tests: a workflow that creates a component from the edit view of a test view and finds it at the end of the list,
and one that moves a component up and checks the order; the negatives: the first component cannot move up, the
last one not down.

#### step 4: remove the legacy designer code

Remove `dsp_navbar_no_view`, `dsp_hist` and `dsp_hist_links` of `view` and `view_exe` and the `api::DSP_COMPONENT_*`
consts, if no caller is left after step 3; ask the developer whether the render without bootstrap
(`UI_USE_BOOTSTRAP` false, `dsp_navbar_html`) is kept, else it goes too.

Tests: the coding rule tests (the generated function list) and a full run show that nothing calls the removed
functions.

Test runs: no import and no id changes, so each step needs a `test/test_part.php` run with its ui and workflow
tests and `run_html_snapshots`, step 1 with the snapshots of `views_by_object/`, then the full `test/test.php` before
its commit; of the description change of step 1 the code link fill writes the csv row at the start of the
selected run, the component description of `base_views.json` and `system_views.json` reaches the database only
with their import (the full run or `a_selected_test::SELECTED_IMPORT_FILES`).

### the import of the system data and the recalculation of all results as admin jobs

An admin starts the import of the system data and the recalculation of all results as jobs and sees the progress
on the job control view (`views::JOB_CONTROL_ID`), never as a long running request: an admin button creates the
existing `job_types::BASE_IMPORT` job (`import_file::import_system_data`), and a new job type recalculates the
results of all formulas in blocks with the progress shown every response time (`RESPONSE_TIME` config). This is
also a part of the admin dashboard prompt of `pending.md`.

The old scripts ran in the request: `async_process.php` imported the system data for an admin
(`import_file::import_system_data`), `calculate.php` loaded all formulas in blocks (`formula_list::calc_blocks`,
`cfg/formula/formula_list.php:778`), built the calculation queue per formula (`result_list::frm_upd_lst`),
calculated it (`formula::calc`) and printed the progress every response time. Today:
- the jobs run in `bin/job_runner.php` (`cfg/system/job_runner.php`), started once per minute by systemd: it takes
  the new jobs in the order of priority and request time and runs one after the other within a time budget
  (`run`); a `VALUE_UPDATE` job of many values stops at the end of the budget and the next run continues it (`run_job`)
- `job::exe` (`cfg/system/job.php`) runs only `VALUE_UPDATE`, `CACHE_REFRESH`, `DB_CLEANUP`, `STATUS_REPORT` and
  `CRITICAL_CHECK`; a job of any other type, e.g. `BASE_IMPORT` (`job_types::BASE_IMPORT_ID` 11) or
  `FORMULA_UPDATE`, ends with `msg_id::JOB_TYPE_INVALID`
- the setup imports the system data itself and sets its `BASE_IMPORT` job to done (`sql_db::setup_db`), so the runner
  never imports it a second time
- a job has no field for its progress (`job.php:171-190`: status, request, start and end time, parameter, row id)
- `api/job` changes the priority of a job or cancels it (PUT), but creates none
- the job control view (`views::JOB_CONTROL_ID`, 142) shows only the placeholder `process_list`, the async view
  (`views::JOB_ASYNC_ID`, 141, linked from `ref::refresh_job_link`) only `process_progress` and the job check view
  (`views::JOB_CHECK_ID`, 143) only `process` (`web/component/execute/system_page.php`); the all jobs view
  (`views::ALL_JOBS_ID`, 138) lists the jobs for an admin (`system_page::all_jobs`)

Two changes, each with its own log file:

#### step 1: the import of the system data as a job of an admin

- `job::exe` gets the `BASE_IMPORT` branch, which imports the system data as the system user like the setup
  (`import_file::import_system_data`), in its own handler class like `job_cache_refresh`
- `api/job` creates a job with POST, only for an admin and only for the job types that an admin may start, with
  the request user as the owner; add it to `src/main/resources/openapi/zukunft_com_api.yaml`
- the job control view shows an admin button that creates the import job and the list of the jobs with their
  status, start and end time instead of its placeholder (reusing the list of `all_jobs`); a user who is no
  admin sees neither

Tests: a write test that the button resp. the api creates one `BASE_IMPORT` job for an admin and that the
runner runs it (`job_runner::run_job`) without a second import of the setup job; the negatives: a user who is no
admin gets the message and no job, and a job type that an admin may not start is refused; the snapshot of the job
control view for an admin and for a user.

#### step 2: the recalculation of all results as a job in blocks

- a new job type, e.g. `job_types::RESULTS_UPDATE` ("recalculate the results of all formulas"), in
  `job_types`, `job_type_list` and `db_code_links`
- its handler takes the formulas block by block (`calc_blocks`, `formula_list::load_all` with the page), builds and
  calculates the queue of each formula, and stops before the time budget of the runner is spent; it saves the
  position and the total on the job and leaves the job working, so that the next run continues it, and sets it to
  done after the last block; the same handler runs a `FORMULA_UPDATE` job for one formula (the 'refresh results'
  button of the formula test view)
- the job gets the progress fields, e.g. `progress_done` and `progress_total`, in the setup sql and in
  `db_check::db_upgrade_0_0_4`; the runner continues a working job of this type that it has stopped (today it takes
  only new jobs, `run`, `:115`)
- the job control view shows the progress of a running job in percent and an admin button that creates the job

Tests: a unit test of the block handler with a small formula list and a short budget: the first run stops with
the position saved, the next run continues and ends with done; a write test that the results of a seed formula are
the same after the recalculation; the negative: a second request while a recalculation job is working gives the
message that one is running and creates no second job; `test/reset_db.php` for the new fields.

Test runs: step 1 changes no import and no id, so a `test/test_part.php` run with the job write and ui tests and
`run_html_snapshots`; step 2 adds a job type (code link row) and db fields, so a `test/reset_db.php` and the full
run; the full `test/test.php` before each commit.

### the legacy code of the retired http_old scripts

Remove the legacy code that only the retired scripts used (e.g. `dsp_edit`, `linked_components`, `btn_yesno`,
`dsp_go_back`, after a search for every caller), and keep every `include_once` that might still define a class.

## lists that no frontend function shows

Rebuilt only on request, each on the current frontend objects and with a ui test:
- the words linked to a word: one block per verb with the plural or the reverse name of the verb, per word its
  edit and unlink button, and per block an "Add similar word" button
- the values of a word as a table: per row the phrases without the word and without the common phrases, the results
  that use the value and its edit and delete button; above the table the common phrases and below it an "add value"
  button with the common phrases
- the explanation of a result: see "### result explain and formula test view"

## what is left of the legacy *_old functions

No legacy `*_old` function is defined any more; the seven functions with an `_old` in their name are domain names
that stay (`docs/llm/coding.md`, the `_old` rule): `sql_par_field_list::get_old`, `sandbox::sql_key_fields_text_old`
and `sql_key_fields_id_old` with their `sandbox_link` versions, `user_log::load_sql_old` and
`job_db_cleanup::is_old`. Left are code parts that still name a removed legacy function:

1. **the test class `triple_old`** (`src/test/php/unit/triple_old.php`): no file includes or calls it, so its tests
   never run; it carries `TODO Prio 2 combine with triple_unit_test`. Move what `triple_tests` does not test yet (the
   sql of the load by id, by name and by link ids with `assert_sql_by_obj_vars`, `assert_sql_not_changed`,
   `assert_sql_user_changes` and the json file of a triple) to `triple_tests`, then delete the file.
2. **the dead group loader:** `group::get_by_wrd_lst` (private, no caller) calls the removed `sql_db::get1_old`, and
   `group::get_by_wrd_lst_sql`, which only it uses, has no other caller either; delete both.
3. **commented blocks that call a removed legacy function:** delete them, or rewrite them with the current function
   if the test is still wanted:
   - `src/test/php/unit_ui/base_ui_tests.php` (the commented selector test, `html_selector::display_old`, today
     `display`)
   - `src/test/php/unit_write/test_word_display.php` (the commented block of `run_word_display_test`, also
     `display_old`)
   - `cfg/result/result.php::update_depending` (no caller) and `cfg/value/value_list.php::check_all`, each with a
     commented block that reads with the removed `sql_db::get_old`
   - `cfg/group/group.php::generic_name` (`sql_db::update_old`) is part of "## given group name: two producers of
     TN_READ and a generic name that is always empty"

Tests: the coding rule tests (the generated function list) show that nothing calls the deleted functions, and the
moved triple tests run in `unit/triple_tests.php` with their sql fixtures.

## open points of "fix Prio 0" steps 1 to 3

Found while solving the disabled tests, the stubs and the deprecate step of "## fix Prio 0" (`pending.md`); each
one is less urgent than a Prio 0:

1. **the sandbox page** (`system_page::sandbox`, view 118) shows one table per object type, but not yet the count per
   type, the paging and the "all rows" version: `change_log_list::load_by_user` asks only for the row limit, an
   offset over its merged per-table queries is not correct, and the count per table needs a prepared statement in
   `user_list` (from `load_sql_count_all_rows`) with its fixture and an api field
2. **the change history of the value detail page** (view 117) has no paging: `api/changeLogList` does not read
   `url_var::LOG_PAGE`, and `change_log_list::tr_page_nav` has no links yet (see "### change log table paging")
3. **the setup page** (view 168) and **the full search** (view 108) stay placeholders with a Prio 2: the setup status
   without passwords, and the filter parameters term type, share and protection of the term list api
4. **the exclusion log of a value or result:** `sandbox_multi::sql_update_named_and_log` writes the removal entry
   whenever the object is excluded, also for an update of an already excluded one, and its link branch appends the
   last field log a second time; the same changed-field check as `sandbox::sql_update_named_and_log`
5. **`FULL_LOAD_FILES`** still lists `zurich_htp_impact.json`, which `SYSTEM_DATA_FILES` imports now, so a full load
   would import it twice
6. **`phrase::description_url_of_refresh`** combines urls with `array_merge`, which renumbers the integer keys of
   `url_var::EXCLUDED` ('0') and of the pre values ('80'); for an excluded phrase the refresh confirm url loses the
   exclusion; `array_replace` or `+` keeps them
7. **the sql creation test of `triple_norm_by_link_ids`:** `unit/triple_tests.php` tests the standard by type link,
   not by link (`assert_sql_standard_by_link`)
8. **the leftovers of the activated write tests:** the xbrl import of `usr1` may write user overlay rows on system
   owned base words, which its cleanup and `check_cleanup` do not see, and its names are no reserved test names
9. **now callerless frontend functions** that no TODO names: `html_base::dsp_link_hist_box`, `dsp_form_id`,
   `dsp_form_hidden`, `verb::dsp_edit`, and the `use` of `view_relation_write_tests` in `test_db_load.php`
10. **`values::SALES_INCREASE_2017_FORM`** has no user since the fallback of `formula_trigger_tests` is gone
11. **`expression::phr_verb_lst`:** a triple element that passes the phrase selection falls into the "unexpected type"
    branch, and the formula and verb branches can never be reached

## the undo and the error log page

The system views "Undo" (`views::UNDO_ID`, 104) and "Error Log" (`views::ERROR_LOG_ID`, 133) stay, and their
bodies `system_page::undo` and `system_page::error_log` (`web/component/execute/system_page.php`) are placeholders
that the developer fills with more details later:

- **Undo:** shows the last changes of the user and offers a selective undo
- **Error Log:** the confirm page for a new error that has been logged in the database; the page does not show the
  sys_log id to the user ("## the sys_log id shown to the user")

## which phrase of a currency is the measure unit

Define how a currency is set up as a measure unit: is the ISO 4217 code e.g. `USD` the word with the type
`measure_unit`, or the currency triple e.g. `US dollar` (dollar of US)? The rule then applies to all import
files, the XBRL converter and the docs, and the other phrase links to the measure unit e.g. by a "symbol" or "code"
verb, so that a value with `US dollar` and a value with `USD` have the same unit.

Where a currency is a measure unit today:

- `system_unit_test_data/currencies.json`: `USD` has the type `measure_unit`, `US dollar` is a triple without a
  phrase type, and `US$` is a word of its own
- `solution_prio.json`: `EUR` has the type `measure_unit`
- `import_convert_xbrl::build_data`: the reported currency of the facts e.g. `USD` gets the type `measure_unit`,
  which writes it into `import/xbrl/abb-2013-xbrl_fileset-20131231/abb-2013-xbrl_fileset-20131231.json`
- the other import files e.g. `use_cases/portfolio_split_calculator.json` and the `start_page/problem_*.json` files
  name `USD` without a phrase type

## the XBRL converter does not know the triples of the pod

Found 2026-11-14 with the ABB 2013 fileset: `import_convert_xbrl::decompose_concept` joins every two token concept
with "and", e.g. "ExchangeRate" gives the triple `exchange` `and` `rate` with the name "exchange rate". The seed
defines 18 of these names as a triple with another link, e.g. "exchange rate" as `rate` `of` `exchange`
(`economics.json`), "net income" as `income` `kind of` `net` (`accounting.json`) and "cash flow" as `cash` `can`
`flow`. The import finds the seed triple by its name and refuses to change its link (`sandbox::refuse_link_change`),
so the import of the fileset failed. The 18 triples are now listed in `import_convert_xbrl::CONCEPT_TRIPLES` with the
link of the seed, like "gross profit" and "cost of revenue" before, and `xbrl_write_tests` checks "exchange rate" and
that "equity method" is no word.

The gap: the list covers only the concepts of this fileset. Another fileset, or a seed triple added later, gives a
concept with the name of a triple of the pod and another link again, and the import refuses it. The seed has no rule
for such a compound (of, kind of, can, on), so the two token rule cannot be changed to fit all of them. A complete
solution gives the converter the triples of the pod by name, like the wikidata import gets the phrases of the pod
(`import_wikidata_preview::pod_phrases`): the caller loads the triples whose name is a concept of the fileset with one
prepared query, and a concept with a known name re-declares the triple of the pod instead of creating its own link;
`CONCEPT_TRIPLES` then goes. This needs a database read before the convert, a new parameter of
`convert_folder_to_file` and the tests for a known and an unknown concept name.
The use case `share_buy_sell_abb.json` is imported before the fileset too, so its "order backlog" and "shares
outstanding" are in `CONCEPT_TRIPLES` as well.

A second gap of the same converter: two concepts can create the same link with two names, e.g. "cash" "and" "cash"
of "CashAndCash" (no name) and "cash cash" of "CashCashEquivalents". `import_convert_xbrl::unique_triples` keeps one
triple per link, and an entry without a name now takes the name of the removed one. If both have a different name, or
the kept name differs from the generated name that another triple uses, one name is still lost and the import
reports the triples that use it as "Cannot find word or triple". A complete solution replaces the lost name with
the kept one in every triple and value of the converted json and tells the user about the merge.

A third gap: a dimension member with the name of the concept gives the phrase twice, e.g. the fact
"ShortTermInvestments" with the member "ShortTermInvestmentsMember" gives the json value `ABB`, `short term
investments`, `short term investments`, `USD`, `2013` (9000000). `facts_json` builds the value key from the names with
the repeated phrase, so it does not see that the import stores it with the same group as the total `ABB`, `short term
investments`, `USD`, `2013` (464000000), and the later fact overwrites the total. Removing the repeated name only
moves the problem into a fact conflict (`report_fact_conflict` marks the convert message as not ok). A complete
solution names the member differently from the concept, e.g. with the axis of the member, so that both facts keep
their own phrase group.

## open points of the add word suggestions

The add word button of a search fills the add view with the suggestions of wikipedia and conceptnet
(`docs/llm/dev-log/2026-11-20_add_word_suggest.md`). Open:

- **adjust the rows:** the add view carries the suggested reference and triple rows as hidden fields, so the user can
  change the name and the description, but can remove a suggested reference or triple only by not confirming at all;
  the add view should show the rows with a remove checkbox like `system_form::form_ref_rows`, with a test that a removed
  row is not written.
- **conceptnet without answer:** the conceptnet api answered with a http 502 on 2026-11-20, so the groups of Hamburg
  come from the "instance of" items of wikidata instead; the conceptnet part has never got a live answer, and a saved
  answer as fallback like the wikidata answers (`import_wikidata` fallback path) would make the workflow independent of
  the api.
- **speed of the wikidata groups:** the fallback reads the item of the word and one item per group, e.g. 11 requests for
  Hamburg, while the user waits for the add view; a single `wbgetentities` request for all labels would be faster.
- **leftover parent words:** the cleanup of the workflow removes Bremen with its triples and references and the
  parent words that the same run has added; a parent word added by an earlier run that stopped before its cleanup is
  not removed, because the next run does not know whether the pod had the word before.

## write test of a cleared description per object type

Since 2026-11-19 a user can clear the description of a word, source, formula, component, view, triple and ref. Only
the word has a write test (the last round of the workflow `change_word_all_sandbox_fields`); the other types have unit
tests of their frontend `api_array` and, for the triple and the ref, of their own backend mapper and delta
(`sandbox_tests`). Add a write test per type that a description cleared by a second user stays empty for that user and
the owner keeps the description, and negative: a save with an unchanged empty field creates no user row.

## change the from, verb or to of a triple

The edit view of an existing triple shows the from phrase, the verb and the to phrase read only (since 2026-11-19,
`system_form::form_link_read_only`), because the backend refuses a changed link on purpose
(`sandbox::refuse_link_change`, `LINK_CHANGE_REFUSED`): the link is what the triple is. The user should be able to
change them, but the change is then no update of the triple: the previous triple is deleted or excluded with its change
log, and a new triple with the new link is created.

### suggested code changes

- the edit view offers the from, verb and to selection again and the confirm view tells the user that the change
  replaces the triple by a new one
- decide what happens with the values, formulas and refs that use the previous triple: keep them on the excluded
  triple or move them to the new one; a delete is only possible if nothing uses the triple (`docs/llm/delete.md`)
- the replace as one step for the user, so that a failed add of the new triple does not leave the previous one
  excluded
- test: a changed from of an existing triple creates the new triple and excludes the previous one, and negative: an
  unchanged link updates the triple without a new one; a write test that a changed `pf` without the replace still
  gives `LINK_CHANGE_REFUSED`

## the group id of a result after its phrases have changed

Found on 2026-11-22 with the copy of a result without its time phrase: `result::save_if_updated` adds the formula name
phrase and, for a division, removes the measure phrases in the phrase list of the result group itself, but the group id
is not created again, so `result::save` writes the result with the group id of the phrases before the change. The copy
without time takes its group from the changed list, so for such a result the two rows do not fit together. Create the
group id again from the changed list before the save (e.g. with `phrase_list::get_grp_id`), with a write test of a
division result whose measure phrase is removed, and negative: a result without a change keeps its group id.

## the group without time changes the group itself

Found on 2026-11-22 with the "switch back to error" of `get_grp_id`: `group::get_ex_time` calls `ex_time` on
`$this->phrase_list()`, which is the phrase list of the group itself, so the group loses its time phrases but keeps
its id; its only caller `group::result` does not use the returned group and loads again with `$this`. Remove the time
phrases from a clone, use the returned group in `group::result` for the load of a result of any time, with a unit test
that the group keeps its time phrase, and negative: the returned group has none.

## the verb name of a triple reports to the user

Found on 2026-11-23 with the new verb of an imported triple: `triple::get_verb_name` and `get_verb_code_id` log a verb
id that is missing in the verb cache with a bare `log_err`, so the user is not told (rule 121 of
`docs/llm/coding.md`). Add the `user_message $msg` parameter and switch to `log_err_msg`, which changes the 16 callers
of `get_verb_name` and, via `triple::predicate_name`, the 21 callers of `sandbox_link::predicate_name`; with a unit
test of a triple with a verb id that is not in the cache, and negative: a cached verb gives its name and no message.

## the callers of the frontend api json with cache

Added on 2026-11-23 for the TODO of `web/sandbox::api_mapper`: `web/helper/data_object::api_json_with_cache` completes
an api message with only the id from the request cache, but no frontend caller uses it yet, because the known id-only
cases are solved object by object (`sandbox_link::named_from_cache`, `phrase_list::cached_phrase`). Use it where a run
reports an empty link (`coding_rule_tests::html_no_empty_link_tests`) or an id-only api message, and then check
whether the object helpers can call it instead; with a unit test per caller.

## the result of a row phrase with a named unit

Added on 2026-11-23 with the unit that a formula names on the left side (`"annual production" "TWh" = ...`, see
`formula::apply_result_phrases`): `web/formula/formula_calc::calculates_phrase` and `phraseResult` of
`calculator_json.js` take a result as the number of a row phrase of a detail table only if its formula has the phrase
alone left of the `=`, so a formula that also names its unit is never taken for a row phrase. Let both take the first
term of the left side as the phrase if the other terms are units, with a unit test of `calculates_phrase` for a left
side with a unit, and negative: a left side with two phrases that are no units is still not the result of one phrase.

## the views_by_object snapshots named without the pinned id

Added on 2026-11-23: `test_base::assert_view` names the snapshot of a view with an object by `<class>_<id>`, and the
callers pass pinned seed ids, so every new seed object before them renames the snapshots at each re-pin, e.g. with the
units of `units.json` `formula/formula_default_formula_21` and `_27` became `_46` and `_52`, and the eight page states
of `triple/entry_view_triple_139` became `_170`; the first run after the re-pin reports each new name as "does not
exist". `system_view_ui_tests::view_id_to_file_info` already names the `views_by_id` snapshots of result, group and
the table view without the id (`SNAPSHOT_WITHOUT_ID_CLASSES`, `SNAPSHOT_WITHOUT_ID_VIEWS`). Let `assert_view` name a
snapshot by a stable name instead, e.g. the code id of the object or a name that the caller passes, and keep the id
only for test objects with a fixed id e.g. `word_1`; with a test that two callers of the same view and class still get
two different snapshot names.

## a page unit test of the operand with the fewest foreign phrases

Added on 2026-11-24: `formula_calc::value_of` and `calculator_json.js::operandEntry` take the number with the fewest
phrases that neither the operand nor the result names, like `data_object::number_by_names` of the import, which
`calc_validation_operand_choice.json` tests. On the page only `use_case_ui_tests` covers two numbers in the context
(`test_values::value_list_operand_choice_ui`) and the PV payback snapshot the case that a number names the operand but
is about something else (the gross avoided emission over the lifetime); `result_zh_sum_ui` has no context phrase of
the result outside `zh`, so add a result with such a phrase and a unit test that a number with more phrases of the
result but a foreign phrase loses against the plain value, and negative: on a tie the first number of the list.

## a unit test of the javascript selection of the calculator page

Added on 2026-11-24: `calculator_json.js` repeats the selection rules of `ui_list` and `formula_calc`, but only the
html snapshots of the use cases and their case reports test it, because no test runs the script on a seed without a
browser. Two rules of 2026-11-24 have no test of the script of their own: `fieldEntry` takes the first of the values of
the same rank in the order of `sandbox_value::sorted` (`sortedEntries`, e.g. CHF per DKK of the six exchange rates) and
no value for an option whose numbers differ, and `listEntries` takes the results of the operand without a second result
of the phrases of a value and without a result of the formula that is calculated, and the numbers of a kind of a
wanted phrase over several levels of `is a` (`hasAllKinds`, `withKinds`). Add a node test that loads the
script with a small seed, positive and negative for each, like the php tests in `unit_ui/use_case_ui_tests.php`.
Added on 2026-11-26: also `shownNumber` of `calculator.js` and `calculator_json.js`, the number as its cell rounds it,
whose sign decides the style of a signed cell (positive: -0.004 with two decimals is no negative number, negative:
-0.006 is), because only `ui_list::calculator_cell_shown` has a unit test.

## a share that rounds to zero is shown as -0 by sandbox_value::val_formatted

Added on 2026-11-26: `val_formatted` writes a percent as `(string)round($number * 100, $percent_decimals)`, so a
small negative share e.g. -0.00004 with one percent decimal becomes the text `-0 %`, while `calculator.js` and
`calculator_json.js` write `0 %`; the same `(string)round($number, 2)` holds for a number below 1000. Decision 4 of
the portfolio split (`docs/llm/pending.md`) says a number that rounds to zero is never shown with a sign. The style
of the sign already follows the rounded number (`ui_list::calculator_cell_shown`), but the text of the cell does not.
`val_formatted` is used on many pages, so the fix needs its own change: a test with such a share in
`unit_ui/use_case_ui_tests.php`, positive (`0 %`) and negative (-0.0006 is `-0.1 %`), and a check of the snapshots.

## array_explain_missing never reports a different value at the same key

Added on 2026-11-28: `library::array_explain_missing` (`src/main/php/shared/library.php`) checks a key that both
arrays have with `if (!$result[$key] == $value)`, which compares `!$result[$key]` (a bool) with the value, because `!`
binds tighter than `==`; so a value that differs at the same key is never named, and for two lists, which are compared
by their index, the message names only the indexes beyond the shorter list, e.g. "225//-stock price|is a|price//" for
a list with 5 more entries, which need not be the extra ones (the run of "... and to the triples of the import file"
of `phrase_data_read_tests`). No test passes wrongly, because `diff_msg` runs `array_diff_msg` after an empty
explanation, but the message misleads. The fix `if ($result[$key] != $value)` changes the message of every failing
array assert, so it needs its own change: a unit test of `diff_msg` with a different value at the same key (positive:
the key and both values are named) and two equal arrays (negative: empty message), and a check whether a list should
be explained by its values instead of its index, e.g. by `array_diff` of the values.

## the options of the portfolio currency by their value in the portfolio

Added on 2026-11-28: the sample `portfolio_split_calculator_sample.html` orders the currencies of the selector
"Portfolio currency" by their value in the portfolio currency, the biggest first (CHF, EUR, USD, GBP, JPY, DKK, SEK),
and alphabetic for the same value; the generated page shows them alphabetic, because the options without a follower
chain are sorted by their label (section 15 of `docs/llm/dev-log/2026-11-25_csv_child_shares.md`). The order by value
needs the sum of the holding values per currency, e.g. a formula with a result per currency, and a rule of the
selector that orders its options by such a result, in `ui_list` and in `calculator_json.js`, with a positive and a
negative test; the case reports do not show the difference, because the compare reads only the selected option.

## a number input without a step accepts only the steps of 1 from its value

Added on 2026-11-28: `html_base::input_number` writes no `step` if the step is null, although its docblock says "null
for any number"; a browser then uses the step 1 counted from the shown value, so a field that shows 0.1304 refuses
0.13 and the whole form is not sent, e.g. an exchange rate of the portfolio split page since its limits moved to the
ABB item (section 11 of `docs/llm/dev-log/2026-11-25_csv_child_shares.md`). The fix writes `step="any"` for null in
`input_number` and in `calculator_json.js limitAttrs`, which changes the snapshots of every page with a number field
without a step, so it needs its own change with a positive and a negative test.

## the system log insert without the id of the function

Added on 2026-12-10 (task "localhost user", `docs/llm/dev-log/2026-12-10_pod_secret.md`): the insert of a `sys_log` row
fails, because `sys_log_function_id` is null if the name of the function is not yet a row of `sys_log_function`; the
logger should add the missing function row or use a fixed id of an unknown function instead of inserting null, with a
positive and a negative test.

## the text log files inside the web root

Added on 2026-12-10 (task "localhost user"): the fallback of the text log writes `files::ERROR_LOG`,
which is built from `ROOT_PATH`, into the folder above `http/`, which is inside the web
root; the paths should come from the `.env` like the secrets and point outside of the docroot, e.g. one level above
the web root like the deployed `.env`.

## a signup with a name that looks like an ip

Added on 2026-12-10 (`docs/llm/dev-log/2026-12-10_pod_secret.md`): `user::get` tells the row of the anonymous user of an
ip from a row with a login by the name, which is the ip for the anonymous user (`user::is_anonymous_of`); a user who
signs up with a name that is an ip and logs in from this ip would look like the anonymous user of the ip, so the
signup should refuse a name that is an ip address, with a positive and a negative test.

## the api urls of the test helpers without the trailing slash

Added on 2026-12-10 (`docs/llm/dev-log/2026-12-10_pod_secret.md`): the frontend builds every api url with
`html_base::url_api`, which ends with the slash, but `test_api::assert_api_get_list`, `test_api::class_to_url`,
`update_put_write_tests` (the phrase data url) and `test_base::assert_api_get_json` build it without, so the web
server redirects these calls; the callers of `class_to_url` add the slash in part themselves (`$url . '/'`), so the
fix changes every caller, and the unused `shared/api::class_to_url` has the same gap.

## the short url page of a pinned view that is removed from config.yaml

Added on 2026-12-11 (`docs/llm/dev-log/2026-12-11_pinned_pages.md`): `pinned_pages::outdated_pages` removes the page of
an inactive pinned view, which is still in `config.yaml`, but the page of a url name that is removed from `config.yaml`
stays in the docroot and in the `.htaccess`; the removed url names could be found by the extensionless files of the
docroot that are no forward page of `api::FORWARD_VIEWS` and no url name of `config.yaml`, with a positive and a
negative test.

## the pages of the pinned views of a pod in the program update

Added on 2026-12-11 (`docs/llm/dev-log/2026-12-11_pinned_pages.md`): `bin/pinned_pages.php` writes the start pages and the
short url pages with the ids of the pod, so they differ from the repository; `script/update.sh` stashes them before the
merge and pops them after it, which leaves a stash entry and a warning if the update changes one of the pages, although
`server_admin.sh update-program` writes them again right after; `update.sh` could restore these pages from the
repository before the merge like the maintenance page instead of stashing them.

## the automatic update of the pinned pages by a job

Added on 2026-12-20: a job that writes the pinned pages after a change of a pinned config value needs a small root
service, because `zukunft-jobs.service` blocks `sudo` (`NoNewPrivileges=true`).

## the docker install and the test run in the install docs

Added on 2026-12-11 (`docs/llm/dev-log/2026-12-11_initial_setup_full_load.md`): the docker path of `script/install.sh`
(`installZukunftInDocker`) runs only `reset_db.php`, so a docker pod gets neither the full load nor the pages of the
pinned views with its own ids (`install_steps_tests` compares only the debian path with the ansible role); and the
ansible role (`main.yml`, `defaults/main.yml`, `README.md`) says that `test/test.php` recreates the database, which it
does only on a dev pod (`all_tests::db_reset_allowed`, `RESET_DB` is false for a test pod).

## the id in the api path

the api takes the id as the url var `id` e.g. `api/word/?id=1` for the read, the update and the delete of a word, because
apache has no rule that passes a path like `api/word/1` to `api/word/index.php`

- llm: `rest_call::api_put` sends the id only in the body, so add it to the url before `db_object::update` calls the api
  ("TODO Prio 2 activate api call")
- llm: name the id and the name in `zukunft_com_api.yaml` as query parameters instead of the paths `/word/{id}` and
  `/word/{name}`, also for the other objects

## the pod secret on a redirect of the own pod

Added on 2026-12-11 (`docs/llm/dev-log/2026-12-10_pod_secret.md`): `rest_call::frontend_headers` sends the pod secret
only to the server of `THIS_URL`, but `rest_call::api_call` follows a redirect (`CURLOPT_FOLLOWLOCATION`) with the
same headers, so a redirect of the own pod to another server would take the secret along. Today the own pod
redirects only to itself (`server_guard::enforce_tls`), and the secret alone does not name a visitor, because
`server_guard::from_own_frontend` also needs the ip of the pod. To close it: follow a redirect only to the server of
`THIS_URL`, e.g. by following it in `api_call` itself instead of by curl.

## the errors of the install that no summary line names

Added on 2026-12-11 (`docs/llm/dev-log/2026-12-11_install_result.md`): `script/install.sh` and the ansible role count the
"test errors" and "internal errors" of the summary of the php scripts, because the scripts end with the exit code 0
also after an error. Not counted: `reset_db.php` writes the summary only on a dev pod, so on a test or prod pod an
error of the reset is only in its output e.g. "Only admin users are allowed to reset the database"; and
`test_full_load.php` writes the errors of the import of the base and the test data after its summary as text without
a count. To close it: let the php scripts end with an exit code other than 0 after an error, which both installs
already count, or write a summary line also for these errors.

## the fields of the test data that the import does not read

Added on 2026-12-14 from the section "field not read by the import" of `docs/json_findings.md`; the developer
decided to keep these four as pending (the fifth, `warning_and_error_test.json`, breaks the rule on purpose and is
skipped by `json_validation::SKIP_PATHS`). The full load imports these files (`TEST_DATA_FILES_NOT_REVIEWED`), so
their data is silently dropped there:

- `unit_tests/verbs_undo.json` sets `"excluded": true` for "System Test Verb", but `verb::import_mapper` does not
  read it, because a verb has no exclusion; so the undo import of `import_write_tests` leaves the verb, and the test
  skips that check with a TODO. To close it: `"excluded": true` on a verb is its logged `del()`, like for the other
  objects: an unused verb is deleted, a used one is refused with a message, and the TODO becomes a check.
- `electricity_prices.json` uses `value-time-series`, which `docs/exchange_json.md` documents, but no import code
  reads it, although `value_time_series` has `add()` and `save()`. To close it, as a task of its own: the json
  fields, the list of the data object, the mapper, the save of the series and its points, the export and the tests.
- `v_dem/v_dem_sample.json` has its own `time_series` format with nine numbers per year (the model estimate with its
  interval and sd, the 0..4 value with its interval and the number of coders) for Switzerland and Senegal. To close
  it: convert it to `value-time-series` together with the import above.
- `heat_and_climate_politics.json` has all its content inside a "zukunft.com" key, and its 17 values are claims in a
  format of their own: `"value": true` or `false` with a `predicate` and a `triple` instead of a number, and
  `notes_replaced_by_words`. Removing the wrapper alone would let the full load import its words and triples and
  fail at each value. To close it: model each claim as a triple of the main data verbs (e.g. "is increased by") and
  each confidence as a value with a number, then remove the wrapper.

## the envelope of an import file

Added on 2026-12-18: the import accepts the envelope keys `pod`, `time`, `selection`, `description` and `user` of
every import file (`docs/llm/json_structure.md`), but does not use them (`import::put` and `import::message_check`).
To close it: the source pod and the export user are kept for the change log of the import, the time of the export
decides whether a row of the pod is newer, the selection is the context of the import and the description is shown
in the import log.

## one hand over for both sandbox classes

`hand_over()` of `sandbox.php:3909` and `sandbox_multi.php:3750` is nearly the same. One shared function needs a
trait and the same signature of `set_owner()` and `del_usr_cfg_exe()`. They stay separate until the owner hand over
has passed the full run.

## the pinned views message without the file name

`msg_id::PINNED_VIEWS_NOT_FOUND` names the config key "system view startup" but not the file. Check whether the
admin finds the pinned views by the key alone or whether the message should also name config.yaml.

## the events that cause no mail to the admin

Added on 2026-12-25 (`docs/deployment.md`, "mails to the admin"):

- an uncaught error of an api call is only in `error.log` (`log_php_exception_to_error_log`), but the critical check
  counts the fatal errors of the `sys_log` (`pod_numbers`). To close it: count also the new entries of `error.log`
- the disk use is the one of the program (`pod_numbers::load_server`), so a database on another disk is not checked
- without a writable cache folder the job runner writes an error and sends no mail (`job_critical_check::inform`),
  because it could not save the time of the mail and would send one every minute

## the settings with "days" that are never found

Added on 2026-12-25: the import saves the name "days" of `config.yaml` as the plural of the word "day", so
`user_log::MAX_AGE_NAMES` and `user_log_sum_list::DAYS_NAMES`, which contain `words::DAYS`, find no value in the
database. The program uses the fallback of `def.php`, so a change by the admin has no effect, and the job runner writes
the warning for the max age once per minute. To close it: the names of the max age without `words::DAYS`, and for the
dashboard one more name in `config.yaml` like `period` of `access_log::DAYS_NAMES`, because the other names also match
`top` and `threshold`; with a test that reads both settings from the database like the one of `system_read_tests` for
`status_mail_tests::SETTINGS`.

## the warning of the cache refresh job for the cache of a user

Added on 2026-12-25: `job_cache_refresh::invalidate_if_outdated` loads the newest cache row of a type, which can be the
one of any user, with the system user, so the job runner writes the warning "object user id 1 does not match db row
user id ..." once per minute, and the older rows of the other users are kept until the newest one is outdated. To close
it: delete the outdated rows of all users with one statement like `db_cache::del_by_types`.

## the warning for each request of a visitor with the ip of a user with login

Added on 2026-12-25: a visitor whose ip is the last ip of a user with login, e.g. after the logout, causes the warning
"ip based access to ... blocked" with each page and api request (`user::get`), and each time one more row with the same
name in `sys_log_functions`, because `sys_log::set_function_by_name` searches only the loaded types, which are not yet
loaded at this moment. To close it: no warning for this normal case, and a search in the database if the types are not
loaded, with a positive and a negative test.

## two requests that create the same sql function

Added on 2026-12-25: if two requests create the same sql function at the same time, postgres refuses the second one
with "tuple concurrently updated" or a duplicate key of `pg_proc_proname_args_nsp_index`, so the row of this request is
not written, e.g. an entry of the `sys_log`, or the page shows an internal error. To close it: a lock around the
creation (`pg_advisory_xact_lock`) or one repeat of the refused statement.

## the change of a word by the api without an id

Added on 2026-12-25: `PUT` and `DELETE` of `api/word/` without an id end with an uncaught TypeError, because
`api/word/index.php` passes the last part of the url as the id to `controller::put_json` and `controller::delete`. The
answer is empty with the status 200. To close it: the status 400 with a message like `api/source` and `api/view`.

## the views that ask for an api that does not exist

Added on 2026-12-25: with an id the views `error_log`, `sys_log_detail` and `system_log` ask for `api/sysLog` and the
views `about` and `setup` for `api/dbObject`. Both do not exist, so the page shows "the answer of the pod to sysLog
cannot be read (Syntax error), so this page misses its data".

## the change log of a link

Added on 2026-12-25: `change_log_list::table_field_to_query_name` writes the error "table name ... not expected" for
`component_link`, `formula_link`, `term_view` and `view_relation`, which `sandbox_related` asks for, so the page misses
these changes and the daily report counts the errors. Related to "component page tabs" of `pending.md`.

## the api urls that are too long for the cached answers

Added on 2026-12-25: `db_cache_pages_url_idx` is an index on the complete url, but an index row of postgres has at most
8191 bytes, so the answer of e.g. `valueList` for many phrase ids is not cached and each of these requests writes an
error. To close it: an index on the hash of the url, and the comparison of the complete url as now.

## small gaps of the database classes

Added on 2026-12-25:

- `sql_db::set_default_owner`: the catch block replaces the parameter `$msg` by a text, so the caller gets no reason
- `sql_db::db_check_missing_owner` returns only the result of the last repaired class
- `db_check::check_version` runs the consistency check also for a database that is newer than the program, and the check
  writes the version of the program to `config` (`sql_db::db_fill_code_links`), so the warning comes only once
- `sql_db::close` keeps `prepared_sql_names`, so after the next `open` of the same object the statements are missing
- `db/setup/mysql/db_create_database.sql` changes the table `config` instead of creating the database
- the trigger on `users` protects only the profile, so the user of the pod can change the password and the email of an
  admin
- `sandbox::changer` and `sandbox_multi::changer` return 0 also after a failed read, so e.g. `hand_over` and
  `used_by_someone_else` assume that no other user has changed the object

## a switch for the user row of a new ip

Added on 2026-12-25: the first request of a new ip adds a row to `users`, because the limits, the user log and the
critical users are counted per ip; maybe later a switch on the server admin page (`http/server_admin.php`) turns this
off, which needs an own counter per ip for the limits.
