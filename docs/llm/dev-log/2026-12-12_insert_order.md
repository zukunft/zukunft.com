# the objects of a list inserted in its order also into a new database (2026-12-12)

task 1 of `docs/llm/pending.md` ("### 1. the same ids on every new pod")

## Request

"see /docs/llm/coding.md and start with task 1"; the task: on zukunft.com, a new pod, view 3 is the Calculator and
the views 3 to 15 of the development pod have the next id, so every link and form with a pinned id opens the wrong
view; the development pod keeps its ids; and so that it does not happen again and can be tested, the reset of the
database drops the sql functions of the program too (decision of the developer of 2026-12-12: both, the order of
the insert first)

### What exists already

- `sandbox_list_named::insert`, which `save_block_wise` (words, sources, views, ...), `triple_list` and
  `component_list` call, creates the missing sql functions first, each with the insert of its first object, and only
  then inserts the other objects (`sql_par_list::exe` runs the statements one after the other, so the order of the
  statements is the order of the ids); `system_views.json` starts with the Start view (type and protection), the
  Table (type only) and has as its 16th view the Calculator, the first view with a `style`: a new database has no
  function, so these three get the ids 1, 2 and 3, and the views 3 to 15 the next id; the development database has
  all functions, so there the ids follow the order of the file
- a statement that only calls a function (`sql_type::CALL_AND_PAR_ONLY`) has no sql of its own, only the prepared
  call, so it needs its function before; in the order of the list the first object of a function always comes
  before the other objects of the same function
- `sandbox_list_named::update` has the same structure, but an update gives no id
- `sql_db::reset_db_core` drops the views and the tables; it is called only by `sql_db::setup_db`, which runs only
  without the config table, and by the retry of the setup script; `run_db_recreate` of `test.php` and `reset_db.php`
  calls `setup_db`; the ansible role drops the whole schema `public` with its functions anyway
- `sql_db::has_query` remembers the names of the functions and prepared statements that the connection has created
  (`prepared_sql_names`), so a function dropped by the same connection would not be created again
- `test_installation.php` at the end of every install compares the pinned view ids and every row with a code id with
  the database, e.g. "login is 12 Login not 11 Login"

### Decisions of the lead and the developer

- `sandbox_list_named::insert` executes one list of statements in the order of the list: the call of each object,
  but for the first object of a sql function that the database does not have yet the statement that creates the
  function and inserts the object (new `sandbox_list_named::sql_insert_in_order`); without a missing function the
  calls are used as they are
- tests first in `unit/view_list_tests.php` with the views of `system_views.json`: without any sql function in the
  database the statements keep the order of the file and the Calculator creates its function at its own place
  (positive); with all functions no view moves and the Calculator only calls its function (negative)
- `sql_db::reset_db_core` drops also the sql functions of the program: in postgres the functions of the schema
  `public` by their signature, because a name may be used with other parameters, without those of an extension; in
  mariadb the procedures of the database; the dropped names are removed from `prepared_sql_names`; the statements
  that select them are resource files like `routines.sql`
- `update` keeps its order with a comment why: the order of the updates gives no id
- the counterpart `list_db_write::db_save` (e.g. the values) stays: `sql_db::add_missing_prepared` only prepares the
  missing statements without an insert and `exe_direct` then runs all of them in the order of the list
- the developer has decided to leave out the planned check of `views::TEST_VIEW_IDS` after the db setup, because
  `test_installation.php` checks the same at the end of every install and the reset without functions makes every
  `test.php` a check of the order of a new database
- not tested by a unit test: the drop of the functions needs a database; `test.php` tests it as a whole, because
  every recreate then starts without functions and the ids must stay those of the `list.csv` files and the pinned
  `*_ID` consts

### Follow-up request of 2026-12-12 (the test words left by the formula write test)

"does this need to be fixed?" with the error of the next `test_part.php`: "there have been unexpected system test rows
in the database that could habe been removed: There is formula "System Test Word Earnings (3458)" remaining ...", ten
test words in all; then "yes, do option 1"

- not caused by this task: `9e0c49aa2` has switched on `formula_write_tests()->run()` in `a_selected_test`, but not
  `create_test_db_entries`, so the test words that the formula test creates itself (`create_test_formulas` and the
  Share and CHF of its formula link test) are not remembered by `remember_created_rows` and its own `check_cleanup`
  names them; the ids 3458 to 3476 follow the order of `create_test_formulas`, and "formula" is the test section of
  the check, not the type of the rows; the cleanup has removed them, so the database was clean afterwards
- decision of the developer (option 1): `a_selected_test` creates the test rows with `create_test_db_entries` before
  its write tests like `test.php`, which takes a few seconds more; the final cleanup of `a_selected_test` removes them

### Follow-up request of 2026-12-12 (the view of a triple logged twice)

the review of the uncommitted changes, item 1: the snapshots of triple 1
(`views_by_object/triple/triple_default_triple_1.html`, `..._del_...`, `..._edit_...`) list
`added view id "Mathematical constant"` twice, but each other field once; then "yes, fix item 1"

- cause: `sandbox_list_named::update` executes for the first object of each missing sql function the statement that
  creates the function and updates the object, and then the calls of all objects of the list, so this object is
  updated and logged a second time; the development database had all functions, so it was not seen, but it happens on
  every new pod, and since the reset drops the functions also after every reset (`pending_prio_2.md` "## the update
  of a list with a missing sql function", where it was named as probable)
- the same structure as the insert (coding.md, defects travel): new `sandbox_list_named::sql_update_in_order`, which
  takes the calls of all objects and replaces the call of the first object of each missing function by the statement
  that creates the function and updates this object; `update` executes only this list
- the replacement of both moves to `sql_par_list::with_functions_created`, which matches the create statement by the
  function name and the object, so that the create statement of one object never takes the place of another object
  with the same function (review item 3)
- tests first in `unit/word_list_tests.php` (switched on in `a_selected_test`): the update of two words with the same
  changed field and without any sql function gives one statement per word, in the order of the list, the first one
  creates the function (positive); with all functions the same two calls without a create statement (negative)
- the three snapshots are written again by the next run with one row; the item of `pending_prio_2.md` moves to task 1
  of `pending.md` as done

### Follow-up request of 2026-12-13 (the update test that cannot fail)

the review of the uncommitted changes, item 2: because each update call carries the create of its function,
`sql_update_in_order` replaces a call by a statement with the same content, so its positive and its negative test
assert the same and would pass also with `return $upd_calls;`, and no unit test fails if `update` executes the create
statements before the calls again; then "fix item 1 and 2 and add the smaller issues to pending_prio_2"

- `update` executes only the calls of all objects, because each call creates its sql function while the connection
  has not yet prepared it (`sql_db::exe_postgres`); so the update no longer needs `sql_update_in_order` and the read of
  the functions of the database (`db_functions`), which are removed from it; `with_functions_created` stays for the
  insert
- with it the progress of the preparation starts and ends with the number of the sql functions, and the first object
  of a missing function is checked once, so that its problem is reported once (smaller review item 5)
- tests first in `unit/word_list_tests.php`, of what `update` relies on: each changed word once by its call in the
  order of the list, and the call of the first word creates the missing function (positive); a word without a change
  gets no call (negative); that the call of an insert creates no function is the negative of `view_list_tests`
  ("... and the Calculator only calls its function")
- that `update` itself writes each object once is checked by the snapshots of triple 1 of the next run, which then
  list `added view id` once (the committed snapshots still list it twice)

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the insert in the order of the list | `src/main/php/cfg/sandbox/sandbox_list_named.php` (`insert`, new `sql_insert_in_order`, a comment in `update`) | on a new database the objects of a list get their ids in the order of the list, e.g. the Calculator 16 |
| 2 | the reset of the database without the sql functions of the program | `src/main/php/cfg/db/sql_db.php` (`reset_db_core`, new `drop_functions`), `src/main/php/cfg/db/sql.php` (`DROP_FUNCTION`), `src/main/php/cfg/const/files.php`, new `src/main/resources/db/select/postgres/functions_to_drop.sql` and `.../mysql/functions_to_drop.sql` | every `test.php` and `reset_db.php` starts with a database like a new pod |
| 3 | the tests (written first) and the docs | `src/test/php/unit/view_list_tests.php`, `docs/llm/pending.md` (task 1) | the order with and without functions is tested; the task names what is done and the left out check |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/php/unit_write/a_selected_test.php` | `view_list_tests` switched off | switched on | the new tests in the next `test_part.php` |
| `sql_db::setup_db` (the message of the dropped objects) | "Removed n tables and views" | "Removed n tables, views and functions" | the count includes the functions |
| the list.csv files, the pinned `*_ID` consts, the snapshots | — | unchanged | with the order of the list a new database has the ids of the development pod; a change shows an order that still depends on the functions |
| the time of `reset_db.php` and of the recreate of `test.php` | — | longer by the creation of each function | the developer sees it in the next run |
| `docs/llm/pending_prio_2.md` | — | the update of the first object of a missing update function twice and the column `specific_schema` of `db/select/mysql/routines.sql`, which the routines of mariadb do not have | found while reading the code, coding.md rule 3 |
| `docs/code_test_coverage.md`, `docs/code_functions_all.md` | — | the new functions | generated by the next test run |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/php/unit_write/a_selected_test.php` (the db write tests) | `create_test_db_entries` switched off, the formula write test on | switched on before the write tests | follow-up: the formula write test named its own test words as leftovers |
| `src/test/resources/web/html/views_by_object/triple/triple_{default,del,edit}_triple_1.html` | `added view id "Mathematical constant"` once | twice, written by the run after the reset without functions; again once after the next run | follow-up: the update of the first object of a missing function was executed twice |
| `src/main/php/cfg/sandbox/sandbox_list_named.php` (`update`, new `sql_update_in_order`, `sql_insert_in_order`) | the create statements first, then the calls of all objects | one list with each object once | follow-up: the view of a triple logged twice |
| `src/main/php/cfg/db/sql_par_list.php` (new `with_functions_created`) | — | the replacement of the first call of a missing function for the insert and the update | follow-up: the view of a triple logged twice |
| `src/test/php/unit/word_list_tests.php` (update of the database) | — | the update in the order of the list with and without functions | follow-up, tests first |
| `docs/llm/pending_prio_2.md`, `docs/llm/pending.md` (task 1) | the double update as a gap of prio 2 | done in task 1 | follow-up |
| `src/test/php/unit/word_list_tests.php` (update of the database) | "... and only the first word creates the function", "... and no word creates a function" | removed; each word once in the order of the list is still asserted with and without functions | the first run failed: unlike `sandbox::sql_insert`, `sandbox::sql_update_switch` and `sql_delete` ignore `CALL_AND_PAR_ONLY`, so each update statement carries the create of its function, which `sql_db::exe_postgres` runs only while the function is not yet prepared (`has_query`); the code is right, the delete list even needs it, because it has no create step of its own; the test had assumed the insert |
| `src/test/php/unit/word_list_tests.php` (update of the database) | each word once by `sql_update_in_order` with and without functions | each changed word once by its call, and its call creates the missing function; a word without a change gets no call | follow-up of 2026-12-13, tests first: the test could not fail |
| `src/main/php/cfg/sandbox/sandbox_list_named.php` (`update`, `sql_update_in_order` removed) | the list of `sql_update_in_order` after the read of the functions of the database | the calls of all objects | follow-up of 2026-12-13: each update call creates its function, so the replacement had no effect |
| `docs/llm/pending_prio_2.md` | — | the create statement that `with_functions_created` drops without a report and its missing test | follow-up of 2026-12-13, the smaller review items, coding.md rule 3 |

### Lessons learned

- a statement that creates something and also writes a row belongs at the place of the row in the list, not before
  the list, because the place gives the id; a test of the order needs the state of a new pod, here no sql function
- a cache of what the database has (`prepared_sql_names`) is cleared for what a reset drops, otherwise the same
  connection skips the creation
- follow-up: a counterpart with the same structure is fixed with the defect, unless every effect of the structure is
  harmless; "the order of the updates gives no id" was true, but the same structure also wrote one object twice
- a test of a counterpart checks what the counterpart builds, not what the original builds: a call statement of an
  insert has no sql, but one of an update or a delete has the create of its function
- follow-up: before a counterpart gets the structure of the original, check that the reason of the structure exists
  there too; the insert needs the create statement at the place of the first call, because its call has no create,
  but the update call has it, so only the double execution was the defect of the update
- a positive and a negative test that assert the same value show that the tested code has no effect
