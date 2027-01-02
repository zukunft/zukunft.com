# Coding rules

Guidance for Claude Code working in this repository. This file is the always-on
rule index: read it fully every session. The rules below are imperative and
non-negotiable. The "why", worked examples, and edge cases live in `docs/llm/` —
open the linked file only when a rule applies to the change you are making.

**zukunft.com** is a PHP 8.4+ / PostgreSQL "Giant Global Graph" browser: users
build personal OLAP cubes from words, triples, formulas, and values
("calculating with words"). Architecture, source layout, and domain
terminology: `docs/llm/architecture.md`. Read it before navigating unfamiliar code.

## The six rules above all others

1. **Reduce to the max.** This is about the **resulting code**, so that a human
   reads it easily: fewer lines, functions, assertions, parameters. When in
   doubt, leave it out — every rule below is subordinate to this one,
   correctness excepted: shorter is never worth a wrong answer. (Saint-Exupéry:
   perfection is reached not when there is nothing left to add, but when there
   is nothing left to remove.) The size of the **change** is a separate rule,
   see rule 6.
2. **One logical element per line — three at most** (one assignment, one call,
   one condition). When a line packs more, split it into named steps or push a
   chain behind a well-named helper. Fewer lines are not better in themselves:
   one clear task per line beats a short line the reader has to unpack, and a
   named function beats a short logical symbol (`!==`, `?->`, `??`, a ternary).
   Don't pad a simple expression across many lines either. Worked examples and
   the companion ~50-line function-body limit: `docs/llm/structure.md`.
3. **100% correct — never a shortcut.** The target of this code is to be correct
   for every input the type allows, not for the data seen so far. A comparison
   uses the complete value: never compare a prefix, a cut, a hash or a rounded
   copy, and never use a shortened text as a map key, and never stop a check
   after the first N entries. Shortening is for the **display** only — a report
   line may be cut, the value behind it never is. If the complete job takes
   longer, **do it completely and tell the user that it takes longer** — cost is
   never a reason to cut. Where a complete solution is out of reach in this
   change, say so and record the gap in `docs/llm/pending_prio_2.md`; a visible
   gap is honest, a quiet approximation is not. Worked example and the review
   question: `docs/llm/structure.md`.
4. **Never a plain delete without change log.** Every database row is removed
   through the object's logged delete (`del()` → `sql_type::LOG`), so that who
   removed what and when can always be reconstructed and the row can be undone.
   This holds for test cleanups too: a cleanup that needs a plain delete is a
   bug in the logged delete, not a reason to bypass it. The only rows that may
   go without a log entry are derived data that the next read recreates (cache
   rows, formula elements) and the change log rows of deleted test rows — and
   every such exception is guarded by more than one layer at once: the class is
   listed in `def::CLASSES_NO_CHANGE_LOG`, the sql builder says so in its name
   (`del_sql_list_without_log`, `del_all`), and a unit test with the sql
   fixture covers the statement. A plain delete that misses one layer is
   rejected in review. Details and the current exceptions:
   `docs/llm/architecture.md`; when a delete only excludes and which dependent
   rows go with it: `docs/llm/delete.md`.
5. **Every database access uses a prepared sql statement.** Every read and every
   write goes through one named, prepared statement (or one sql function that
   wraps the writes and their change log), created by the sql creator and covered
   by an sql fixture in `src/test/resources/db/<class>/`. Never assemble a
   statement per field at runtime: `sandbox_multi::save_fields_func()` and the
   remaining `*_fields_func` code are legacy and must not be called any more. A
   new write needs its own prepared statement (e.g. an exclude of a user value),
   its fixture and a unit test that compares the two (see `docs/llm/testing.md`),
   so the statement is reviewable before it ever touches the database. This is
   what rule 4 relies on: a delete or exclusion that is not one prepared statement
   together with its change log entry cannot be audited.
6. **Less risk and fewer changes are the main target of every change.** This is
   about the **change** itself, so that a human can review it: of two ways to
   fulfil the task, take the one with the lower risk and fewer changed lines and
   files, because every changed line has to be read, understood and tested by the
   developer before the commit. This includes text: fewer changed texts and
   fewer comments, because less text is better. A change never widens a right
   on its own, e.g. a file or folder of the docroot that the web user may
   write, and never extends a fix to another installer, docker or any other
   sibling that touches rights or security: such a sibling is reported, and the
   developer decides.
   The more mature the project gets, the more a change costs: each change can
   cause many time consuming side effects, e.g. a changed import file changes
   generated snapshots, pinned ids and hand made samples. So what is there stays,
   unless the task needs it gone: e.g. a source that no value uses any more is
   kept, not removed. A change that the task does not need waits for its own
   task, and a large task is split into several small changes (see the log file rule under "Understanding
   the request"). Correctness and rule 3 come first: fewer changes are never worth
   a wrong or an incomplete result.

## Build / test / commit

```bash
docker-compose up -d          # app: http://localhost:8080/http/view.php  adminer: :8081
composer install              # dependencies
composer dump-autoload        # refresh PSR-4 autoloader
```

The test scripts are in `test/`: `test_unit.php` (unit, no DB), `test.php` (all),
`test_part.php` (the tests that `a_selected_test::run` switches on),
`test_coding_rules.php` (consistency checks), `test_horizontal.php` and
`test_installation.php` (an installed pod checked without a database change).
`test.php` runs on a prod or test pod only once, as part of the initial `script/install.sh`, and is refused after it
(`test_app::is_allowed`), so that no test changes the data of a live pod; a live pod is checked with e.g.
`test_installation.php` or `test_unit.php`. All tests with their environment and impact: `docs/test_overview.md`.
**PHPUnit is the preferred way of testing**: a new test that needs no database and no api is a PHPUnit test in
`src/test/php/PHPUnit/`, which an LLM may run by `vendor/bin/phpunit`. It runs only with `phpunit.xml.dist`, never with
`--no-configuration`. → `docs/llm/testing.md`

**An LLM never runs the predefined test scripts in `/test/*` — especially not
`test/test.php`.** They need a local deployment (served checkout, database,
admin session), and deploying is never an LLM task. Write and review tests,
then ask the developer to run them and report the results. → `docs/llm/testing.md`

Branches: `feature/*` → `develop` → `release` → `master`. Commit messages
reference issues, e.g. `fix auth flow as part of fix #232`.

**An LLM never commits — not even when asked to "commit".** Every commit needs a review
by a human first, so the LLM leaves the changes in the working tree, may suggest a commit
message, and the developer reviews and commits. This also excludes `git commit --amend`,
`git push`, a merge and a rebase.

The request `check pull requests #<number>, #<number>` means: review each one, apply it to the working tree if there is
no blocker, and fix and test it. → `docs/llm/check-pull-requests.md`

## Always-on rules

Each rule is one line. When one governs your current edit, open the linked
detail file. Order is by how often they fire, not importance.

### Understanding the request
- If the request's target is ambiguous ("here", "this", a name that matches several places), name the candidates and ask which is meant before changing anything; a pasted error trace, file path or line number counts as unambiguous. Investigating to narrow the candidates is fine, but the question comes before the fix — stating the chosen reading in the final report is not a substitute.
- The target is error-free code, not just the reported issue gone: when fixing a defect, apply the corrected rule to every place that shares the same structure — the symmetric branch, the sibling class, the same pattern in the other list — in the same change. A fix that leaves an unexplained asymmetry (the from side checked, the to side not) is a latent copy of the bug; if a counterpart is deliberately left different, the code comment says why; a counterpart that touches rights, an installer or security is only reported (rule 6). → `docs/llm/structure.md`
- Deliver the **smallest diff** that fulfils the task: never rename, move or delete an existing function, const, variable, db field, code_id or file that the task did not ask about, and never tidy up code the task merely touched — a better name found while working nearby goes into the final report or `docs/llm/pending_prio_2.md`, not into the diff. "Nothing references it any more" is not proof that a url var, code_id, message id or json field is dead; those are external contracts and retiring one is the developer's decision. This never weakens the rule above: a *defect* travels to every place sharing the broken structure, an *improvement* does not travel at all. → `docs/llm/structure.md`
- Every non-trivial change that is not a bug fix gets a log file `docs/llm/dev-log/<start date>_<one to three words>.md` (the date first, so that the folder lists the logs in their order) that is started **before** the first edit with the request and two tables (file, old and new line range or the function before and after, reason): "Expected changes" lists the changes that the humans want, at most three (a request that needs more is split into several changes, each with its own log file), and "Changes that the expected changes might cause" lists the side effects that the LLM expects from them. "Unexpected changes" stays empty until the human developer has run the tests, and is then filled with the changes that neither table names, followed by the lessons learned from the difference. Once the first test has started, the two tables are never changed again: every change after that goes into "Unexpected changes", because the difference to the first plan is what the log has to show; examples: `docs/llm/dev-log/2026-11-07_ref_row_confirm.md`, `docs/llm/dev-log/2026-11-08_exclude_used_phrase.md`. The number of log files should be low: a follow-up request of the same feature (e.g. a change that the developer asks for after looking at the result) gets no new log file, but a "Follow-up request of <date>" subsection under "Request" with its text and decisions and its changes as rows of "Unexpected changes" of the log of that feature; example: `docs/llm/dev-log/2026-11-20_add_word_suggest.md`. The output of a test run e.g. of `test/test.php` is kept
  in `docs/llm/exe-log/<date>_test_log.txt`. The mail addresses in `docs/llm/exe-log/2026-12-27_install_log.txt` are more
  or less public and the hostname `wohnzimmer` in the install logs is fine, so they are no issue in a review; passwords
  and other secrets never belong in a log.
- `docs/llm/pending.md` is worked task by task: a task (a `###` section) is one commit that ends with one error free `test/test.php`, so it groups all changes that can be tested together without a separate full run; its "Questions to the developer" and its "can be deleted after next full test.php" list are `####` subsections of that task, never at the top of the file.
- A text for the developer (report, review, `docs/llm/*`) is short and relevant: an action is one line without its reason e.g. "set `AUTO_UPDATE_TEST_FILES` to `false`", and below a heading is only what the heading says e.g. no "nothing else is affected" below "Must be fixed before the commit".

### Structure & style
- Comments are short: the best one is a single line saying **why** the code is there, because the *what* is in the code below it. A comment that restates the next line is deleted; a rule that holds for the whole class goes into the class docblock and a decision goes into `docs/` with one line pointing there. → `docs/llm/structure.md`
- A condition uses `and` / `or` and never `&&` / `||`; wherever precedence decides the result, brackets say what binds to what — `$prime = ($this->is_prime() or $this->is_main());`, because `and` / `or` bind looser than `=` and without the brackets the assignment silently keeps only the first operand. A plain `if ($a and $b)` needs none, an assignment and a mix of both operators always do. → `docs/llm/structure.md`
- One `return` per function, at the end, into a named variable; no `break` / `continue` in loops; top-of-function guard clauses excepted. → `docs/llm/structure.md`
- Explicit is better than implicit: whether a process continues is decided by a bool made for that purpose (e.g. the result of a mapper, `if ($result)` in `triple::row_mapper_sandbox`), never by a value that only happens to go along with it like the database id, because e.g. a table with only a timestamp has no id.
- An unexpected fall-through branch calls `log_err(...)` before the default; a normal-empty one does not. → `docs/llm/structure.md`
- Whatever happens (corrupted db, bad input, missing config), an uncaught PHP fatal is avoided — guard the value before the call that would fatal and catch exceptions at the layer boundary — because a fatal prevents the three duties of error handling: sys_log entry, admin info, user message. → `docs/llm/structure.md`
- A `Throwable` never travels: it is not a return value and never handed to the caller (no `@throws`), so the `try` wraps the **single statement** that can raise one and the handler turns it into a translatable `msg_id` on `$msg` — and if the cause is unexpected (the user can neither have caused nor fix it) into `log_err_msg($txt, $msg)`, which informs the user, the admin and the system log in one call; the entry point handlers are the last safety net for a missed catch, not the place to handle exceptions. → `docs/llm/structure.md`
- Never fail silently: a function carrying a `user_message $msg` that rejects or aborts must record the reason on `$msg` (a `msg_id` that renders to real text) and let it propagate to the UI — never return a failure with `$msg` unchanged, empty, or hidden by an `is_ok()` gate. → `docs/llm/structure.md`
- Every error is reported with a unique and self-explaining text — **no exception**: an input that a function cannot handle is never declared a "normal case" to skip the report; if a caller produces such input on purpose, the caller is fixed, not the report. → `docs/llm/structure.md`
- An error message is always as specific as possible: each error case has its own report with its own text that names the object, the place and the cause; two cases are never merged into one condition with a shared or composed text, also not to keep the single return of a function — the specific message wins. → `docs/llm/structure.md`
- **NEVER EVER remove an error message that might occur, or make it less specific.** Even if a fix makes the error unlikely, the message stays; a message is only replaced by one that names at least the same object, place and cause (e.g. the class, the csv file and the row), never by a more general one further away. If a message looks obsolete, ask the developer instead of removing it.
- A helper that can produce a *user-actionable* error takes a `user_message $msg` parameter (thread it from the callers) so it can return the specific problem and its solution; reserve `log_err` (no `$msg`) for internal inconsistencies the user cannot fix. E.g. `triple::verb_from_api_json`. → `docs/llm/structure.md`
- Long term almost every `log_err` becomes `log_err_msg($txt, $msg)` (admin log **and** a generic internal notice with the log link for the user), so **when you change anything in a function that still has a bare `log_err`, add the `user_message $msg` parameter and switch that call** — an error nobody tells the user about is not acceptable. Keep the bare `log_err` only where no caller can hold a `$msg` (entry point, bootstrap, cron, HTML-only display) or where the message would fire on a normal path. → `docs/llm/structure.md`
- Function bodies fit on one screen page (~50 lines); extract named helpers (`save_results`, `save_components`) when an orchestrator outgrows that. → `docs/llm/structure.md`
- Validate inside the called function (a top-of-function guard clause), never at the call site, so the call stays short and the check lives in one place for every caller. → `docs/llm/structure.md`
- A condition says what it checks with a named function of up to three parameters, because a human reads `if ($result == '' and $this->qualifies($conf_val, $val, $msg))` at once, but has to decode `if ($result == '' and array_diff($conf_names, $subjects[spl_object_id($val)]) == [])`; also a speed-up keeps the named call, e.g. it passes the names created upfront to a named function instead of inlining the array operation. → `docs/llm/structure.md`
- Every parameter gets a `@param` line stating its purpose and the effect of each meaningful value.
- `@param` / `@return` descriptions stay on one line where possible; longer rationale belongs in a `docs/` file the docblock can point to.

### Architecture & naming
- A cache entry's `last_update` is the time of the data snap (taken *before* reading the data), never the time of the cache write; a cache is keyed by type *and* user unless it is provably the same for everybody, and it is used only if `is_outdated()` says no. → `docs/llm/architecture.md`
- An object without its own db id can be normal, not invalid: a list holds what is not yet written, so membership and duplicate detection go by the object's key (the name, the linked objects of a link, or a generated key), never by its own id. `can_be_ready()` = may be held in a list, `db_ready()` = every *linked* object has an id so the row can be written now (its own id is not required, the insert assigns it), `is_valid()` / `id() != 0` = already written. In an import "not ready yet" is a normal intermediate state and only an error if it survives the last pass. → `docs/llm/architecture.md`
- A list is not automatically a set: a view uses the same component several times and a verb list counts the verb usages of a triple list, so whether a repeat is a double or the data is the **caller's** decision, passed as `$allow_duplicates` to `add_obj` — `false` refuses and reports `LIST_DOUBLE_ENTRY`, `true` adds it and reports nothing; never hard-code the check in the list class and test both branches. → `docs/llm/architecture.md`
- A db read returns `false` only when the query itself failed (e.g. corrupted or outdated database) — distinct from null = no row; the load caller guards the `false` before `row_mapper()` to show a helpful message, and the db layer never converts it to null. → `docs/llm/architecture.md`
- Loading and saving are separated: every function reached from `save()` (e.g. `db_fields_changed`, `add_user`) works only on in-memory objects + the initial `$db_rec`/`get_similar` reload and never calls a `load_*`; fix an incomplete object at its load, not in the save path. → `docs/llm/architecture.md`
- Configuration values are sandbox values that a normal user can change too (only pod-level keys are admin protected) — a config write takes the requesting user from the caller, never assumes e.g. the system user. → `docs/llm/architecture.md`
- Main object files follow the standard section order; functions use the standard names. → `docs/llm/architecture.md`
- Within a section, order functions top down: public / often-used entry points first, rarely-used private helpers last (`load_by_phrase` before `load_sql_by_phrase`). → `docs/llm/architecture.md`
- The domain nouns are not interchangeable: a part of a view is a **component**, never an *element*, because `element` is a part of a formula — in the code, in a comment and in every text shown to the user; only an html tag and a list entry may stay an "element". → `docs/llm/architecture.md`
- Variable names are the 3-letter abbreviations (or combinations); only `$i` may be single-char. → `docs/llm/architecture.md`
- Function names are spelled out in full (`load_by_phrase_list`, not `load_by_phr_lst`); the abbreviations are for variables only. → `docs/llm/architecture.md`
- A function name says the specific thing it does (`url_var::show_variance`, not a generic `url_var::flag($url, $var)`), so that a code search for the purpose finds every caller; a generic helper is only added when several specific functions share it. → `docs/llm/architecture.md`
- The suffix `_old` marks a legacy function that a newer one replaces and that goes once its callers have moved; but "old" is also a word of the domain, the value **before a change** or an **age**, and a function named after that is current code that is never deprecated or removed for its name: `sql_par_field_list::get_old` and `get_old_id` (the value of a field before the change, written to the old side of a change log row), `sandbox::sql_key_fields_text_old` and `sql_key_fields_id_old` with their `sandbox_link` versions (the `old_*` fields of a link change row, next to the `new_*` fields of `sql_key_fields_text` and `sql_key_fields_id`), `user_log::load_sql_old` (the sessions that have ended before a cut-off time, for the archive) and `job_db_cleanup::is_old` (a job that has finished before the cut-off). So before a `*_old` function is deprecated, its docblock and callers show which of the two it is: a legacy function has a replacement, a domain function has none and its "old" names what it selects or returns.
- Every class file declares its suggested `$abbr` var name in the opening docblock. → `docs/llm/architecture.md`
- Use a class's suggested var name everywhere an instance of it is held; deviate only for a strong reason (e.g. two instances of the same class live in one scope). The generated `docs/code_object_name_exceptions.md` lists every deviation and must stay short — a `user_message` is always `$msg`. → `docs/llm/architecture.md`
- A `sys_log` row insert is never written to the change log; an update of an existing `sys_log` row is always written to the change log. → `docs/llm/architecture.md`
- The csv type files in `src/main/resources/db_code_links/` are internal resource files with very few rows: every row is checked completely, and a row that cannot be read is a program error that is reported with the file and the row, never skipped or tolerated. → `docs/llm/architecture.md`
- Every field written with `sql_type::LOG` needs a row in `db_code_links/change_fields.csv` (field name + `change_tables.csv` table id); a per-field change log error usually means that row is missing. → `docs/llm/architecture.md`

### Constants & files
- No magic literals: every value with a named constant is referenced by it (IDs, URL params, field names, icons). → `docs/llm/constants.md`
- SQL keywords in hand-built queries use the `sql::*` consts (`sql::SELECT`, `sql::FROM`, `sql::GROUP_BY`, `sql::FUNCTION_COUNT`, …), never inline `'SELECT'` / `'GROUP BY'` strings, so a `sql::CONST` search instantly finds every generator using a feature (scoping a change or test); add the const to `cfg/db/sql.php` if one is missing. → `docs/llm/constants.md`
- Definitional data (the set/list/map that defines a behaviour — allowed profiles, required fields, field order) lives as a `const` on the owning const/enum class; functions keep only the logic and reference the const, never inline the literal array. → `docs/llm/constants.md`
- A const array that spreads another const names its class (`...views::EDIT_MASKS_CODE_IDS`), never `...self::`, so a search for the const finds every use. → `docs/llm/constants.md`
- A class name passed as a parameter or map key uses the `::class` constant (e.g. `$dbo::class`), never a bare name string, so a rename is one edit. → `docs/llm/constants.md`
- Link code to DB rows by the `code_id` const only; `*_NAME` / `*_ID` siblings are test-only. → `docs/llm/constants.md`
- Boolean db fields are `sql_field_type::BOOL` with `sql_field_default::NULL` (null reads as false, like `excluded`); never `ZERO` or `NOT_NULL`. → `docs/llm/constants.md`
- A nullable typed field stores null when the default applies; the default is resolved at the point of use via the type list's `default_id()` (and filled by `import_mapper`), never fabricated in `row_mapper`/`api_mapper`/`url_mapper` or written by the save path — a partial object must never overwrite fields it does not carry. → `docs/llm/constants.md`
- Icons come from `web/const/icons.php` constants, never inline `fas fa-*` strings. → `docs/llm/constants.md`
- Filesystem paths are consts in a `paths.php` (cfg / web / test), composed from existing path consts; never inline a directory string. → `docs/llm/constants.md`
- Every resource file read or written is a const in the `files.php` of its layer (cfg / shared / test), so the three `files.php` stay the complete overview of all resource files; never inline a file name at the call site. → `docs/llm/constants.md`
- Files order `use`/`include_once` in three blocks (path-`use` → `include_once` → class-`use`, alphabetic). → `docs/llm/file-layout.md`
- Never remove an `include_once` that looks unused: without an autoloader it may be what defines a class before another file extends it, and the fatal shows up elsewhere. Leave it until the includes are changed to proper dynamic loading. → `docs/llm/file-layout.md`
- Include every class a file uses in block 2, never lazily inside a function; if the include order matters, include the file that loads the package first and say why. → `docs/llm/file-layout.md`

### DRY / reduce to the max (critical)
- Logic lives in exactly one place: call the existing function, never copy its body. → `docs/llm/dry.md`
- Ask an existing predicate/getter (`is_triple()`) instead of re-deriving it inline. → `docs/llm/dry.md`
- A call chain of 3+ steps belongs behind a dedicated function on the owning class. → `docs/llm/dry.md`
- Shared sibling-class logic is pushed to the parent; children call `parent::fn()` then extend. → `docs/llm/dry.md`
- Prefer the smallest code that works: remove duplication, dead code, redundant guards, needless indirection.

### State & messages
- Mutable state passes as explicit parameters (`&` only when the variable itself is reassigned); never via globals or return side effects. → `docs/llm/state-and-messages.md`
- A stateless, freshly-constructed helper (`new html_base()`) is instantiated locally, not threaded as a parameter. → `docs/llm/state-and-messages.md`
- Only the fixed global set is allowed (`$sys $db_con $cfg $cac $ui_sys $mtr $t $t_sys $debug`); introduce no others. → `docs/llm/state-and-messages.md`
- `$msg` (the single `user_message` from `http/view.php`) is append-only: never overwrite, reset, or re-create it; use a local buffer + `merge()`. → `docs/llm/state-and-messages.md`
- Outside tests a `user_message` is created **once per request, at the http / api entry point**; every other creation below it carries a comment **behind it on the same line** that says why (a buffer that is merged back, a message of another user), and the generated `docs/code_user_message_exceptions.md` lists every unexplained one and must shrink, never grow. → `docs/llm/state-and-messages.md`
- A created `user_message` never gets lost: what it collects is merged, returned, read (`is_ok()`) or kept in an object field; never create one only to fill a required parameter (`set_type_id($id, new user_message($usr))`) but thread the caller's `$msg`, and an intended drop says `not reported` behind the creation. → `docs/llm/state-and-messages.md`
- A `user_message` parameter is **required** — never `?user_message $msg = null` and never a `new user_message()` default, because both drop what the function reports; a caller without a message gets one from its own caller. → `docs/llm/state-and-messages.md`
- A function that only *builds and returns* a `user_message` takes `user_message $msg` as a parameter instead and returns `bool` (`$msg->is_ok()`); before threading, check per call site which message belongs there and whether the callee's reporting is wanted at all. → `docs/llm/state-and-messages.md`
- The http entry point (`http/view.php`) is the only place that determines the requesting user; it sets `$msg->usr` as early as possible (before the blocked-request branch and the cached-page fast path) and every function below takes `$msg` as a parameter and reads the requesting user from `$msg->usr` — never a second user parameter, never a global, never `$_SESSION`. A user the function operates *on* (`take_ownership`, `no_diff`) stays its own parameter. → `docs/llm/state-and-messages.md`
- If `$msg` carries an error, no following action is started and an action already started is completed: a mapping does not start on an earlier error, returns true only if it has mapped the row (a child mapper continues with `if ($result)`), and an entry whose mapping has failed is neither saved nor added to a list to save. The exception are fully independent entries, e.g. the rows of an imported list: each try gets a fresh message up to the error limit of `config.yaml`. → `docs/llm/dependent-errors.md`
- Within that exception, a step whose errors would only be a **consequence** of an earlier error is guarded with `if (<the message of the step it depends on>->is_ok())`, never by the request message; a step with **independent** errors is never guarded, and the `else` branch says that the step was skipped. → `docs/llm/dependent-errors.md`
- User-facing messages use `$msg->add(msg_id::X, [])` with a `messages.php` case + en/de translations; never `add_message(string)`. → `docs/llm/state-and-messages.md`
- A db field / table / action name shown to the user is translated via `$mtr->text_db_field`/`_table`/`_action` (the `code_id` → message id lookup), called as late as possible (at display, not when storing/passing the raw `code_id`). → `docs/llm/state-and-messages.md`
- A json field name shown to the user is translated via `$mtr->text_json_field` (which maps the json field to its db field translation), called as late as possible (at display, not when storing/passing the raw field name). → `docs/llm/state-and-messages.md`

### URLs
- `u` (`url_var::USER`) in a page url is always the logged-in user, added centrally (`html_base::ref` / `form_user`, `frontend::redirect_url`, `rest_call::data_with_user`) and never by a url builder; a user that is shown or changed is `ue` (`url_var::USER_TO_EDIT`), and a page url with another `u` is cleaned by `frontend::url_without_foreign_user` before any link is built. In an api call `u` is the data user, answered only if the session user allows it (`user::data_user`). → `docs/llm/state-and-messages.md`
- Back-navigation is `'9'`-prefixed URL params (`url_var::BACK` is a prefix char), never a standalone `BACK` field. → `docs/llm/state-and-messages.md`
- Edit views carry each field's opening DB value as `'8'`-prefixed URL params (`url_var::PRE` is a prefix char); on save write only fields that differ from that baseline, so a concurrent edit by another user is not overwritten. → `docs/llm/state-and-messages.md`
- `url_var.php` names two things: a **url field** (`ACTION = 'a'`, `REFRESH = 'fr'`) and a **value one field can carry** (`CRUD_CREATE` is a value of `ACTION`, so a create reads `?a=a`); a new value const still gets a unique string built by repeating its field name (`REFRESH_EXPRESSION = 'fre'`, never a bare `'e'`), so that a url stays readable and a code search finds one place. → `docs/llm/state-and-messages.md`
- A group id is always the compact key (only the significant chars of each phrase id, each ended by its sign char, no fixed slots and no `.` padding); a url writes the same key with `_` instead of the `+` of a word (`shared/group_id_url.php`), converted once on the way out and once on the way in (`url_mapper::url_to_standard`); everything below works with the database key. → `docs/llm/group_id.md`
- A new url var is only half done without its human format: add the `*_HUMAN` twin and the `HUMAN_TO_STD` row for a field, plus a `HUMAN_TO_STD_<FIELD>_VAL` map and the two `url_mapper.php` branches for a value — else `standard_url_to_human()` reports the key as `URL_MAP_MISSING`. → `docs/llm/state-and-messages.md`

### Users & code ids
- A user's permissions derive from the `profile_id` only (`is_admin`, `is_system`, `can_set_*`, …); the user `code_id` merely *selects* a specific user (e.g. system test user 1 vs 2) and never grants or removes a right. → `docs/llm/state-and-messages.md`
- The code id of an object is only *shown* to an admin or a developer (`can_see_code_id`) and only *editable* for a profile that passes `can_set_code_id`; every other profile — including the system and test users — never sees it, so the rendered snapshots stay free of the field. → `docs/llm/state-and-messages.md`
- Saving a code id follows one rule for every object, triples included (`sandbox::save_code_id`): only a profile that passes `can_set_code_id` (system, test, developer) can set a missing code id; only a profile that passes the stricter `can_overwrite_code_id` (system, test) can replace an existing one; an object without a code id never clears the one in the database, so an import file can repeat a triple without its code id. → `docs/llm/constants.md`

### Frontend (`web/`)
- `web/` renders pure HTML + CSS, **no JavaScript**: interactivity uses native form posts, links and CSS state selectors (`:target`, `:checked`); never emit a `<script>` or inline handler. The only exception is the calculator page and its editor if `config.yaml` allows javascript for it: the page adds `calculator.js` with its calculation as json data, never formula text as code, and the editors `calculator_editor.js`, `formula_editor.js` and `table_editor.js` with the phrase data as json. A separate JS frontend (Vue/React) may come later as its own app. → `docs/llm/frontend.md`
- `web/` class properties are `public`; custom set/get uses PHP 8.4 inline property hooks, not `get_x()`/`set_x()` methods. → `docs/llm/frontend.md`
- The user never sees a database id if it can be avoided: pages, messages, titles and tooltips name the object, a feature that needs the user to read or type an id is not built, and the id stays in hidden fields and urls. → `docs/llm/frontend.md`
- Keep the number of css entries as small as possible: a new page or layout first reuses an existing class (e.g. puts the existing class on its own element) before a new css rule is added, and a fix for one page never changes the rule that other pages share. → `docs/llm/frontend.md`
- **Double calculation check**: a page with inputs calculates its results in the frontend from the loaded values and formulas and never stores a result; a save starts a backend job that recalculates on the complete database, and every difference between the two is shown to the user as a message, never swallowed. → `docs/llm/frontend.md`
- Any function returning/operating on a frontend object ends in `_ui` (`_dsp` is the display-class suffix only). → `docs/llm/frontend.md`
- Frontend config values always come from the request cache `$ui_sys->cfg`; never `new config()` in `web/`. → `docs/llm/frontend.md`
- `web/` never accesses the database; request all data via the API (`rest_call`/`api_get` + `api_mapper`), never SQL (`sql_db`/`sql_creator`) or a backend `cfg/` load. Only exception: `web/frontend.php`'s deprecated direct-DB bootstrap (being migrated to the API). → `docs/llm/frontend.md`
- An api url always ends with a slash (`/api/updatePut/`), also in javascript, because the redirect of the web server to the api directory turns a post into a get without its body. → `docs/llm/frontend.md`
- An api call without a result after `behaviour > response time > target` of `config.yaml` (1 s) sends a status message with its current step and the seconds so far, again after each period until the result, which the client shows to the user; a status message carries no data, and a fast call sends none. → `docs/llm/frontend.md`
- Frontend and backend are two independent apps talking only over the API: `web/frontend.php` boots the html frontend (`http/view.php`, …), `cfg/application.php` boots the backend api scripts; never cross them. They overlap today (session, tls, db open, timing) and their same-named `start()` methods have different signatures, so a change to the request lifecycle goes into **both** until the split is done. → `docs/llm/frontend.md`
- Behaviour that describes a phrase rather than a word (parents, children, similar, ...) lives once on `web/phrase/phrase.php`; `web/word/word.php` and `web/word/triple.php` keep a one-line delegate each, so a triple page can do everything a word page can. Never push it up into `sandbox_code_id` (views/formulas/components have no `phrase()`) and never use a trait (the project has none). A page-object fixture stuck on the wrong class is the symptom of a missing delegate. → `docs/llm/frontend.md`
- A value quality phrase is never named before a number; it is shown as a grey superscript behind the number with a translated tooltip (`a` assumed, `-` source missing, `+` peer reviewed) via `sandbox_value::quality_mark`, so every display of a number goes through `value_edit`, `name_link` or `links_and_measure`. → `docs/llm/frontend.md`
- Every list rendered on a frontend page is sorted by a deterministic key (impact, name, id, …) before output, so the HTML order never depends on API/DB row order and snapshot tests stay stable; values and results are sorted by the bigger impact first, then within the same unit by the bigger number, then by name, unless the page names another order. → `docs/llm/frontend.md`
- Every frontend list has three versions — short (5 entries), more (20) and all (paged, prev/next, from the screen cache, only below the 2'000 max frontend list size); both counts come from `config.yaml` via `$ui_sys->cfg`, never as a literal. → `docs/llm/frontend.md`
- A page must not fill the screen, because the user messages are shown below the view and would else be hidden below the fold; so every list is limited **on its own** — each group of a grouped list gets the configured limit and its own "… and n more", not only the ungrouped rest. → `docs/llm/frontend.md`
- A truncated list's "… and n more" tail is always a link to the next version of the list (short → more → all, e.g. the values tail links to the `phrase_values` view), never dead text; `n` is the number of extra items. → `docs/llm/frontend.md`
- A link always shows a text: a link to a phrase, verb or other object without its name is a mapping bug (usually an id-only stub or a phrase without id, see `docs/llm/testing.md`), never a display choice; `coding_rule_tests::html_no_empty_link_tests` reports every such link in the html snapshots.
- A text is escaped exactly once: `html_base::ref` escapes the name of a link itself, so the caller passes the raw name (or `$name_is_html` for a built html name); `coding_rule_tests::html_no_double_escape_tests` reports every text escaped twice in the html snapshots.
- An HTML input's `name` is the url var (the submitted key the url mapper reads); the human label goes in `id` / `<label for>`, never in `name`. → `docs/llm/frontend.md`
- Any paired tag (`<form>…</form>`, `<div>…</div>`, …) is emitted by an `html_base` function that builds both tags from a tag const; never inline a raw open/close tag at the call site. → `docs/llm/frontend.md`

### Unit-testability
- No PHP superglobals inside functions (`$_GET/$_POST/$_SESSION/$_SERVER/...`); the allowed fixed globals are the only exception. → `docs/llm/state-and-messages.md`
- Any global not in the allowed set is passed as an explicit parameter.

## Domain & import rules

These fire only when touching domain objects or import JSON. JSON import
file-format detail and worked examples: `docs/llm/json_structure.md` (envelope,
words, triples, formulas, sources), `docs/llm/json_values.md` (values and
calc-validation) and `docs/llm/json_views.md` (views, components,
view-validation). Domain noun definitions: `docs/llm/architecture.md`.

- Use the domain nouns exactly: word, verb, triple, source, ref, value, group, formula, result, view, component. `phrase` = word|triple; `term` = word|verb|triple|formula. Every phrase is a term; a verb/formula is a term but not a phrase.
- Change an import json only as far as the task asks: never reformat, re-indent or re-order a file, and never add or remove an object that the task did not name, because every insert or delete shifts the db id of all later objects. An id shift that the task needs is not avoided: put the object where it belongs and name the shift in the report, because the re-pin process updates the pinned `*_ID` consts and the `list.csv` baselines. → `docs/llm/json_structure.md`
- `percent`-measure formulas auto-scale: never add `* 100` to a ratio assigned to `percent`. A stored `percent` value is the decimal ratio too — 18 % is `"0.18"`, 0.5 % is `"0.005"` — so no `/ 100` in the consumer either; sanity-check the magnitude, a small number can be either form. → `docs/llm/json_structure.md`
- Symbols/abbreviations may alias several phrases on purpose (`m` = metre = million); only flag genuine unintended collisions, never force-uniquify. A new ambiguous symbol gets one named `is symbol for` triple per meaning (`tn (scaling)`, `tn (weight)`) and a `can be symbol for` triple from the symbol to each; a page uses the symbol for one meaning only, the one it shortens most. → `docs/llm/json_structure.md`
- Disambiguate an ambiguous *word* with qualifier triples via the `must be one of` verb — define the word once, reference the triples; display the bare word, qualifier in the tooltip. → `docs/llm/json_structure.md`
- A triple's `from`/`verb`/`to` key is unique within an import; split a clashing key with an intermediate building-block triple. → `docs/llm/json_structure.md`
- A triple whose `from`/`to` is a *named* triple must carry its own explicit `name` — but never repeat the auto-generated `<from> <verb> <to>` as the `name` (the importer builds that for you; only set `name` when it differs or would clash). → `docs/llm/json_structure.md`
- An unnamed triple *is* its auto-generated name — `<from> (<to>)` for the `is` verb, `<from> <verb> <to>` for every other one: nothing can reference it by a shorter phrase, so give it the explicit `name` a value or formula needs. → `docs/llm/json_structure.md`
- A use case file (`files::USE_CASE_FILES`, `files::USE_CASE_FILES_APPENDED`) **never** carries a `code_id` and always imports for a **normal** user: a borrowed system triple is repeated without its code id, a refused code id refuses the whole file, and every row of a use case is selected by its **name** (`assert_view_by_name`), never by a code id or a database id. → `docs/llm/json_structure.md`
- Word and triple share one phrase namespace: never declare the same name as both (qualify the triple, e.g. the word `km` plus the triple `km (unit symbol)`) — the classic leftover after splitting a multi-word word. → `docs/llm/json_structure.md`
- A source name belongs in `value.source`, never in the value's `words`; the phrase group names the claim the number is about. → `docs/llm/json_structure.md`
- A borrowed triple cannot be re-declared name-only — repeat the home file's `from`/`verb`/`to` verbatim, or the last import silently wins. → `docs/llm/json_structure.md`
- Phrase names start lower-case unless the first token is a proper noun / ticker / acronym; sentence-case caption copies (`"Gross profit"`) split the same concept in two. A `ref` is the exception: its external key follows the external source's casing (Wikipedia/Wikidata capitalise, e.g. `Zurich (City)`), never the internal phrase name. → `docs/llm/json_structure.md`
- Import files are self-consistent: every assigned phrase, and every triple `from`/`to`, is defined in the same file (re-declare base words name-only). → `docs/llm/json_structure.md`
- The home file of a phrase is the one imported **first** (`cfg/const/files.php`: `SYSTEM_DATA_FILES` → `BASE_DATA_FILES` → `BASE_DATA_PATH_FILES`), so `solution_prio.json` owns `probability`/`score`/`return` and `math`/`economics` re-declare them name-only; a growing domain file is imported last to keep the test-pinned ids stable. → `docs/llm/json_structure.md`
- If a formula calculation fails, the stored result is overwritten with nothing and never kept, so that the problem is obvious instead of hidden behind an outdated number; the user is told why by a message. → `docs/json_structure.md`
- Assign an import formula to its *input* phrase(s) (`assigned_word` / `assigned`), never to its result. → `docs/llm/json_structure.md`
- Give a formula the most *general* name (`growth rate`, not `canton growth rate`) and assign it to the most *parent* phrase it applies to (`bid-ask spread absolut` → `currency`, not each single currency); assignments from several imports are cumulative. → `docs/llm/json_structure.md`
- Qualify a value as specifically as the data allows, globally unique — name the actual entity (`Zurich (canton)`, not bare `canton`); build qualifiers as triples from single words; omit `"share":"public"` (the default). → `docs/llm/json_values.md`
- Never add a `measured value` qualifier (to a value, to a calc-validation `context`, or as a word/triple): every value is assumed to be measured. Mark only the deviation with the word `assumed` (never an `assumed value` triple, because the phrases of a value are its words) and name a `source` for the measured ones. → `docs/llm/json_values.md`
- Every number has an external `source` that states it, or is calculated from numbers that have one. An `assumed` number is a gap until such a source is found: it names the study it leans on in its `description`, never as `source`, because a value with a `source` is shown as measured. → `docs/llm/json_values.md`
- A study that contradicts an `assumed` value becomes a second value: the same phrases without `assumed`, plus one reason phrase that says why the numbers differ (`Germany`, `safely managed`), the study as `source` and a description that ends with what it contradicts. Never change the assumed value; add the second value only if the study number has the same meaning and unit. → `docs/llm/json_values.md`
- A value quality (phrase type `value_quality`, `solution_prio.json`) is grouped by `is a` into the ladder `conjecture` < `report` < `science` < `convention`. A calculated value inherits the **lowest** quality of its inputs — never a higher one, and never `calculated` ranked on its own. → `docs/llm/json_values.md`
- A value status (`disputed`, `retracted`, `superseded`, `outdated`; phrase type `value_status`) is **never** a rung of the quality ladder: tag it next to the quality, never instead of it. A calculated value carries every status of its inputs. → `docs/llm/json_values.md`
- The default confidence of a value quality is a normal value `[<quality>, "confidence", "percent", "assumed"]` with a description of the reason (`solution_prio.json`), never a fixed number in the code, so that a user can overwrite it and a single value can carry its own confidence; `calculated` takes the confidence of its weakest input. → `docs/llm/json_values.md`
- `import_mapper` maps from the `$dto` only — never reads the DB; a missing reference adds a `msg_id` error, no DB load, no placeholder. → `docs/llm/json_structure.md`
- A component's `ui_msg_code_id` is globally unique; re-declare an existing component by its canonical `code_id` to merge, never borrow its `ui_msg_code_id` on a new `code_id`. → `docs/llm/json_views.md`
- A seed component's (or view's) database id is its import position, so a new one is **appended at the end** of the `components` block of the latest-imported file — inserting mid-sequence shifts every later id and churns the generated `list.csv` baselines; where a test needs the numeric id, pin it as a `*_ID` const re-baselined from the regenerated `list.csv`, never guessed. → `docs/llm/json_views.md`

## Testing rules

Detail and worked examples: `docs/llm/testing.md`.

- Write the tests first — before the function body — for *every* function (including new ones). Cover *every* feature (each behaviour / branch / meaningful input), each with a positive *and* a negative test; one happy-path test, or testing only some features, counts as untested. → `docs/llm/testing.md`
- The negative test asserts the *reported* outcome (`msg_id` / empty / `false`), never merely "no exception thrown".
- Pick the tier by what the function does: pure → `PHPUnit/` (preferred); DB read → `unit_read/`; DB write/REST/cache → `unit_write/`.
- Reading the local test database is allowed for every table, e.g. a `SELECT` for a diagnosis, but only while no test runs (see the next rules); writing to it is never allowed (no `INSERT`, `UPDATE`, `DELETE` or DDL, no `psql` or ad-hoc PHP probe that writes), because the program code always creates and fills the local test database completely, so every write goes through the standard model interface and the existing scripts in `/test`. → `docs/llm/testing.md`
- When a cleanup deletes a test row it first deletes the row's change log entries via the `test_base` `cleanup_change_log*` helpers (core: `delete_change_log_of_obj`); a change log entry must never point to a deleted test row. → `docs/llm/testing.md`
- Each change is tested upfront with `test/test_part.php`, because a full `test/test.php` run takes almost an hour on a normal pc: the report of a change always suggests `test/test_part.php` as the next run, after `test/reset_db.php` and `test/test_re_pin.php` if the change may shift an id, and the final run before a commit is always an error free `test/test.php`; activate the tests that are likely to break by the change in `a_selected_test::run`, one switchable line per test, so that every potential fail of the uncommitted changes is covered, and deactivate the tests of committed changes. → `docs/llm/testing.md`
- While `test/test.php` runs, no other call reaches the database (no page of the local webserver, no api call, no second test script, no database client), because it interferes with the run and changes the regenerated fixtures. → `docs/llm/testing.md`
- The test log gets a new entry at least after twice the `behaviour > response time > target` of `config.yaml` (2 s), so that the own progress lines of a step e.g. an import are not interrupted: a longer test step logs its progress with the step and the seconds so far, never more often than `response time > target`, and a much longer gap is a missing progress entry that is fixed with priority. → `docs/llm/testing.md`
- Target for every change: the test log writes a line at least every 2 s and not much more often than the response time target, and no timeout lines; a test may take its time limit times the test groups that run at the same time (`test_base::timeout_limit`).
- `test/test.php` recreates the database before the write tests, so a test row that exists before its test adds it comes from a failed delete of the same run; find it by reading the test code backwards, not by querying the database. → `docs/llm/testing.md`
- The full load (`import_base_data` / `import_test_data` of `test/test_full_load.php`) imports with the normal test user, so no file of its lists may carry a `code_id` or a `ui_msg_code_id`; that data needs a system user and belongs in `files::SYSTEM_DATA_FILES`. → `docs/llm/testing.md`
- A phrase fixture sets `set(<id>, <name>)`, never `set_name()` alone: `combine_object::api_json_array` emits `OBJECT_CLASS` only for a non-zero id, so an id-less phrase nested as a triple's `from`/`to` arrives empty at the frontend and renders as `<a href="…"></a>`. → `docs/llm/testing.md`
- When a split turns a word into a triple the fixture changes class with it — const from `word_names` to `triple_names`, factory from `test_words` to `test_triples`; a word-typed stand-in carrying the right name is not a substitute. → `docs/llm/testing.md`
- An unnamed import triple is pinned by its **generated** name, which is `<from> (<to>)` for the `is` verb and `<from> <verb> <to>` for every other one; read it out of `list.csv` next to the id instead of composing it. → `docs/llm/testing.md`
- A `*_COM` description const is the owning import file's text pasted verbatim; a shorter hand-written summary makes the unit test and the database read disagree. → `docs/llm/testing.md`
- A phrase id const (`word_names`, `triple_names`, …) is re-baselined from the regenerated `src/test/resources/unit/<class>/list.csv` after a reset, never guessed: adding or removing a phrase in a seed import (the default `config.yaml` included, whose keys become words) shifts every later id, and `diff_msg` compares keys only, so the reported drift understates the real one. → `docs/llm/testing.md`
- A fixture mismatch is fixed by first listing **every** producer of that fixture (in-memory factory, import data → db row, ui round trip) and making them agree at the source — never by patching the side the current error report shows; the same test failing twice with the diff direction inverted (`//+x//` then `//-x//`) is the signature of two disagreeing producers, not of a half-applied fix. → `docs/llm/testing.md`
- All test objects come from a `create/test_*.php` factory — single objects and populated lists alike, never inline construction; the factory types per object are listed in the generated `docs/test_object_overview.md`. → `docs/llm/testing.md`
- A test url array is built from the `url_var` keys and the consts of the test object (e.g. `[url_var::ID => word_names::MATH_ID, url_var::NAME => word_names::MATH]`), never with `to_url_array($msg)`, so one test checks the url contract and the mapping together and one url checks several fields; adjusting such tests when a key or const changes is accepted, and `to_url_array` is only called in its own round-trip test. → `docs/llm/testing.md`
- The user of a test comes from the test environment (`$t->usr1`, `$t->usr2`, `$t->usr_admin`, … resp. `$this->env->usr1` in a factory, `test_users::*` in a static one); never `global $usr`. → `docs/llm/testing.md`
- A test object is created by the normal user `$t->usr1`; `$t->usr2` only to test a second user's sandbox, `$t->usr_admin` only for an admin-only privilege, and never `$t->usr_system`, except for permanent fixture data that is never cleaned up. → `docs/llm/testing.md`
- Factory method names don't repeat the class's object word (`test_phrases::list_chf_symbol_ui`, not `phrase_list_...`).
- Named test objects use only `RESERVED_NAMES` consts; DB ids in tests are `*_ID` consts; add the const + reserved entry before writing the test if none fits.
- `$test_name` is a named variable declared first (top of the block), reused before each later assertion.
- In a test the `user_message $msg` is created **once** at the block's init (like `$test_name`) and reused for every call; `$msg->reset()` is **test-only** and belongs **after every assert that has checked the result**, so that the next call starts without the previous reports. Production code never resets `$msg`. → `docs/llm/testing.md`
- A test block reads top-to-bottom as name → prepare → call → assert: `$test_name` is its first line and an `assert*()` its last; the fixture prep and the call of the function under test sit in between, and nothing follows the assert except the next block's `$test_name`. → `docs/llm/testing.md`
- Keep `$test_name` short but unique; don't repeat context the enclosing `$t->subheader(...)` (or `$t->name`) already shows.
- Pass only `$test_name` to `$t->assert*()`; let the helper prepend `$t->name` — don't concatenate it.
- Use the specific `assert_*` variant (`assert_text_contains`, `assert_key_exists`, ...), not a generic `assert_true(str_contains(...))` or `assert_false(array_key_exists(...))`: the preferred assert receives the compared values themselves, so that a failure reports what is missing where; a missing variant is added to `test_base` first. → `docs/llm/testing.md`
- The assert line compares two plain values (top rule 2): a nested key, a list index, a `??`, a `count()` or a call chain is read into a named variable in the line before, and the expected value is a const, never a value read from the object under test. → `docs/llm/testing.md`
- Every error message explains itself: a failing test shows the values it compared (the loaded id and name, the names found, the message of the call), never a bare "expected true, got false" or the "-1 != 1" of a lookup that has found nothing, so the reader sees the cause without a debugger; the same holds for a user message, which names the object, the problem and the solution. → `docs/llm/testing.md`
- To read a `user_message` result, prefer `$msg->text()` (the single most-useful/last message) over `all_message_text()`; asserting the concatenation of every accumulated message is brittle — an unrelated message added on another code path breaks the assert and couples the test to code it does not exercise. → `docs/llm/testing.md`
- `$t->subheader(...)` labels are as short as possible while staying unique.
- Data-file-dependent tests recreate the artifact from a shared const (one point of change), e.g. import-JSON names from a reserved test word.
- Every component-type renderer arm in `component_exe.php` has a page-based test in `unit_ui/<topic>_ui_tests.php`.
- Every HTML-returning function in `web/` contributes a fragment to an `object_pages/<name>.html` snapshot; cross-object renderers go through a `test_base` helper.
- A use case view (`files::USE_CASE_FILES_APPENDED`) is rendered into `resources/web/html/use_cases/<file name>.html` next to the hand made target `<file name>_sample.html` (`test_paths::USE_CASES`, `assert_view_by_name` with the snapshot path); the developer compares the two, helped by a markdown report of their differences where a test writes one (`html_page_diff`). → `docs/llm/testing.md`
- A use case page shows no test object: a test formula is linked to its own test word and never to a seed phrase of a page (e.g. year), because the ids of the test rows depend on the tests that have run before; `coding_rule_tests::use_case_no_test_formula_tests` reports every test formula in the use case snapshots.
- A unit workflow test snapshots the HTML after every step into `resources/web/html/workflow/<name>_wf<id>/`, files named by the cumulative user actions (`wf2_show_edit_save_confirm`); each step's action is a named const passed as the first `url_user_reaction` arg. Write workflows (`unit_write_workflow/`, `do_it=true`) mirror the same structure under `workflow_write/`. → `docs/llm/testing.md`
- In a horizontal round-trip test a field that no form transports is backfilled from the original only when the refilled value is null, so the diff still catches a mapper that fabricates or distorts the field. → `docs/llm/testing.md`
- A html snapshot page (`src/test/resources/web/html/`) gets its styles and icon fonts from the local pod at `http://localhost/`; the icon glyphs additionally need the font CORS header of `external_lib/.htaccess`, because `@font-face` is CORS-gated. → `docs/llm/testing.md`
- A generated file (it says `do not edit manually`, e.g. `docs/code_test_coverage.md`, `docs/test_differences.md`, `docs/test_object_overview.md`) and every regenerated baseline (`list.csv`, the html snapshots, the api fixtures) is never edited by hand and never by the LLM; a test that reports such a file as outdated points to the code or the data that produced the difference. → `docs/llm/testing.md`
- Never modify an existing file under `src/test/resources/` (e.g. the `workflow/*.html` snapshots and `_url.txt` siblings); only *add* new resource files. The committed baseline is the developer's audit trail of what the code change altered, so a failing snapshot stays failing for the existing scripts or a human reviewer to regenerate. → `docs/llm/testing.md`
- Each math operation has one symbol: a formula uses `*`, `/`, `-` and `sum`, never `×`, `÷`, `−` or `Σ`; `coding_rule_tests` reports every second spelling in the expressions of the data (`math_function_report::SYMBOLS_TO_REPLACE`).
- A new math function or operator is added to all five evaluators (`calc_internal.php`, `arithmetic.php`, `calculator.js`, `calculator_json.js`, `formula_editor.js`) and to `math_function_report::FUNCTIONS` with a tested example; `php bin/math_functions.php` writes `docs/math.md` with every function missing in an evaluator and every edge case with a different result.
- Every machine-checkable coding rule (e.g. frontend code may only read `$ui_sys`/`$mtr`) has a coded check in `unit/coding_rule_tests.php`; reviewer attention is not a substitute. → `docs/llm/testing.md`

## Pre-commit checklist

What the LLM checks before it hands the changes over for the human review and commit.

- Do **not** raise the micro version yet: raising the fourth part of `CODE_VERSION` / `UI_VERSION` in `version.txt` with every commit starts only after the next production release, which has not happened yet — until then `version.txt` stays unchanged. → `docs/llm/versions.md`
- Raise the **minor** version (`0.0.3` → `0.0.4`, micro back to `.0`) whenever the json format or the database structure changes, because the minor version is the version of the exports and of the database (`def::PRG_VERSION` = `SYSTEM_MINOR_VERSION`); a raised minor version needs a matching database upgrade script in `db_check`. → `docs/llm/versions.md`
- `version.txt` is the single source of the program version — never write a version literal anywhere else in the code; the database version at runtime comes from the config table, never from `config.yaml` or the config numbers. → `docs/llm/versions.md`
- Never change `files::AUTO_UPDATE_TEST_FILES` (`src/test/php/const/files.php`); it must be `false` before every commit. An error free `test/test.php` with `true` is a valid final run, because each update of an expected file is reported as an error; a silent update is acceptable only for an internal non-code file, if explicitly requested and listed in `docs/llm/testing.md`. → `docs/llm/testing.md`
- No real secrets anywhere (source, fixtures, config, commit messages). Dummy passwords must be explicitly labelled; remove an accidentally-staged secret before committing, not in a follow-up.
- `test/test_coding_rules.php` and `test/test.php` must run without error before committing, and the error free `test/test.php` is the final run before the commit; the developer runs them and the LLM fixes what they report.
