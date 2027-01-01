# the empty type lists of the database setup (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix 'ERROR internal src/main/php/cfg/helper/type_list: Type id not found for
name "default" in ... ERROR internal src/main/php/cfg/import/import_file: import of .../use_cases/
contact_tracing_app_effectiveness.json failed due to phrase missing: ... The translation of "contact" to de is not
imported, because the language code is not known; please use one of . ... ERROR internal ... the job type for job
for user 1 (zukunft.com system) is not valid ...'"

### Findings of the llm

- the list of known names after "in" and after "please use one of" is empty: every backend type list
  (`$sys->typ_lst`) is empty while the db setup (`sql_db::setup_db_empty`) imports the system data and the use cases
- `sys_log` of the setup at 15:26 (read only): one root error, entry 3, "phrase type 4 for time period
  based/time_period_based (formula_link_type_id 2) not found"; all other entries are the empty type lists
- cause: the merged commit `8744f5a47` (#628) has corrected the inverted check of
  `formula_link_type::db_fields_changed` from `has` to `!has($this->phr_id)`; the setup writes the code links in the
  order of `def::BASE_CODE_LINK_FILES`, where `formula_link_type` comes before `phrase_types`, and loads the type
  lists only after them, so the corrected check finds no phrase type and adds `PHRASE_TYPE_MISSING` to the setup
  message; before, the inverted check stayed silent with the empty list
- the following `$sys->load_type_lists($db_con, $sys_msg)` gets this message, and `type_object::row_mapper_typ_obj`
  maps a row only if the message is ok (`docs/llm/dependent-errors.md`), so no type list gets any row; the setup
  ignores the result of `load_type_lists` and imports all data with empty type lists
- none of the three merged pull requests has changed the loading of the types itself

### Decisions of the llm

- `sql_db::db_fill_code_links` writes the phrase types first and reloads them (`$sys->typ_lst->phr_typ->load`),
  like the change log types before it; the order of `def::BASE_CODE_LINK_FILES` stays, because four other places use
  the list (`type_list`, `sql_tests`, `test_types`, `pod_check`)
- only the phrase types and not a generic list of referenced types, because the reload must match the list and today
  only the formula link type names another code link type
- the corrected check of the merged commit stays

## Changes

| file | change | reason |
|---|---|---|
| `src/main/php/cfg/db/sql_db.php` | `db_fill_code_links`: the code links of `phrase_types` first, then `$sys->typ_lst->phr_typ->load`, and the loop skips them; + `use cfg\phrase\phrase_types` | the save of a formula link type checks its phrase type against the loaded phrase types |

checked: lint; PHPUnit unchanged (the one failure of `WebApiArrayTest` comes from the merged #632); the setup itself
runs only in the test run of the developer

**Removed again (review of request 4):** the merged #698 (commit `1ce423ccd`) skips the check of
`formula_link_type::db_fields_changed` while the phrase types are not loaded, and the merged `13f86c2c0` tests exactly
this case ("the setup saves a phrase type before the phrase types are loaded"), so the order of the code links in
`db_fill_code_links` is again the one of HEAD.

## Request 2

"add the type list check to the setup"

### Findings of the llm

- no caller reads the result of `$sys->load_type_lists` (`test_app` has its check commented out with a TODO), so it
  was not proven that a correct setup returns true: all 28 lists of the chain of `type_lists::load` are filled by a
  csv of `def::BASE_CODE_LINK_FILES` with at least two rows, which `db_fill_code_links` writes before the load
- the verbs are loaded after the chain and imported only later (`import_verbs`); an empty verb list adds no message
  and falls back to the dummy verbs, so it does not change the result
- `term_view::save` reads `$msg->usr` for its view and term, and the message of the caller can have another user
  than the system user of the setup message

### Decisions of the llm

- the type lists with their own message `$typ_msg`, because a type row is mapped only with an ok message, so an
  earlier error of a code link row no longer empties every type list
- the guard is the result of the load (`$typ_ok`), not `$typ_msg->is_ok()`, so an error of one verb row with
  complete type lists still imports the data as before
- an incomplete load gets its own error that names the empty lists (`type_lists::empty_lists`); the imports are then
  skipped with `IMPORT_STEP_SKIPPED` for `base_import` (ok = true, it only explains the skip)
- the steps of the data moved unchanged into `sql_db::setup_db_data` (compared with HEAD line by line), incl. the
  save of the math start view with the message of the caller; the steps after it (reload of the session user, the
  consistency timestamp) stay unguarded

## Changes 2

| file | change | reason |
|---|---|---|
| `src/main/php/cfg/db/sql_db.php` | `setup_db_empty`: the type load with `$typ_msg`, its result `$typ_ok`, an error with the empty lists, the data only if `$typ_ok`, else `IMPORT_STEP_SKIPPED`; new private `setup_db_data` with the moved steps | one specific error instead of hundreds of dependent errors |
| `src/main/php/cfg/helper/type_lists.php` | new `empty_lists()`: the class names of the lists without entry; + `library` | the error names exactly which types are missing |
| `src/test/php/PHPUnit/CfgTypeListTest.php` | `test_empty_lists`: a fresh phrase type list is named, a list with entries is not | positive and negative test |

checked: lint; moved block equal to HEAD; `CfgTypeListTest` OK (11 tests); PHPUnit 2281 tests with the same one
failure of `WebApiArrayTest`; the setup itself runs only in the test run of the developer

## Open

- the error names all empty lists in the order of the properties, not the list where the chain of
  `type_lists::load` stopped; naming the first would need a change of `type_lists::load` and its callers
- `setup_db_data` has no unit test, because each step writes to the database; it is covered by the db setup of
  the test run

## Request 3

"give WebApiArrayTest a frontend cache with the user profiles"

- cause of the failure: the merged #632 (commit `1956d9606`) sends the profile id of a frontend user only if the
  profile is known by the frontend cache (`web user::is_profile_valid`), and `WebApiArrayTest` had no cache
- the cache `WebUserFixture::type_cache()` only in `test_user_and_message`, not in `setUp` for the whole class,
  because eleven web classes of the other api arrays read `$ui_sys`; `setUp`/`tearDown` keep and restore `$ui_sys`
  like `WebTermHtmlTest`, so the cache does not leak into the next test class

| file | change | reason |
|---|---|---|
| `src/test/php/PHPUnit/WebApiArrayTest.php` | `setUp`/`tearDown` keep and restore `$ui_sys`; `test_user_and_message` sets the cache with the user profiles | the admin user sends its profile id only with a known profile |

checked: lint; `WebApiArrayTest` OK (7 tests); PHPUnit OK (2281 tests, no failure, no warning)

## Request 4

"see /docs/llm/coding.md and review the uncomitted changes and suggest a short commit message and remove code
changes that might not be needed any more due to the merges from the develop branch"

- the uncommitted work started at `5ad98e905`; the 17 commits up to `7f8c45849` share only generated reports,
  `pending.md` (another section), `http/view.php` (another branch), `files.php` and the `*_recalc_times.md` with it
- removed: the order of the code links in `db_fill_code_links` (request 1), see above
- kept: the type list check of the setup (request 2), because it reports any incomplete type load, not only this cause;
  the cache of `WebApiArrayTest` (request 3), because #632 is the cause
- the merged `FigIdsTest` tests the constructor of `fig_ids`, the new `CfgFigIdsTest` its `set_by_txt`, so both stay
- the merged `e4a5a39aa` has fixed the web `ref::has_phrase` on null of the suspected bugs of
  `2026-12-30_phpunit_missing_tests.md`, which is noted there
- restored to HEAD on request of the developer (`git restore`): the 6 api fixtures, which a test run had written from
  the database with the empty type lists of the setup at 15:26, and the 10 `*_recalc_times.md` of a run in firefox,
  which would have undone the merged `d68368f51` (back to librewolf)

## Unexpected changes

| file | change | reason |
|---|---|---|
