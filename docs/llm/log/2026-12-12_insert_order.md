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

### Lessons learned

- a statement that creates something and also writes a row belongs at the place of the row in the list, not before
  the list, because the place gives the id; a test of the order needs the state of a new pod, here no sql function
- a cache of what the database has (`prepared_sql_names`) is cleared for what a reset drops, otherwise the same
  connection skips the creation
