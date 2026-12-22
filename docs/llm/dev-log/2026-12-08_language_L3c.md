# language L3c: the language in the key of the other user tables (2026-12-08)

Agent L3c of wave 3 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task "language 7", first bullet, and "language 1" for these tables: `language_id` in the key of `user_formulas`,
  `user_sources`, `user_components`, `user_groups` (+ `user_groups_prime`, `user_groups_big`), `user_refs`,
  `user_formula_links`, `user_view_relations` and `user_term_views`, in the field lists like `word_db.php` and in the
  postgres and mysql setup sql only (no `db_upgrade_0_0_4`, no version raise); the setup sql must equal the sql
  that the code creates (`db_setup_tests`); check that the seed and import data fit
- every read of these user tables reads the default language only: the sql builders, hand-built statements, the
  legacy `sql_db` builders, `group::load_sql_user_changes` (`add_where_default_language`), the user row checks of
  these classes and of `sandbox_multi`, the db views that join these tables
- check the generic language paths in `sandbox.php` and `sql_creator.php` that start running for these classes and
  report each misfit with the exact proposed change (no edit of these files)
- tests first: one unit test per changed builder, positive and negative; list every sql fixture that the
  developer's run writes or changes
- no translation load, import, save or export of these objects (wave 4, L4a)

Decisions taken before the first edit:

- the language field is the first entry of `FLD_LST_MUST_BUT_USER_CAN_CHANGE` like in `word_db.php`, so the column
  follows `user_id` and the primary key is `(<id>, user_id, language_id)`
- the link objects (`formula_link`, `term_view`, `ref`, `view_relation`) and `group` get the language in the same
  const; `group` and `formula_link` and `view_relation` have no such const yet: `group_db` and `view_relation_db` get
  a new `FLD_LST_MUST_BUT_USER_CAN_CHANGE`, `formula_link.php` gets it in the class because it has no `*_db` class,
  `group.php` forwards it and merges it into the user tables of `sql_one_tbl`
- the column has no comment (empty sixth entry): the name comment that `word_db`, `triple_db` and `view_db` use
  (e.g. "the text used for searching") does not describe a language and the link objects have no name comment;
  proposed: a central `language::FLD_ID_USR_COM` for all user tables in a later wave (`language.php` is not mine)
- `sandbox_multi` gets the default language in the "who has changed" reads like `sandbox` (L2a decision), which is
  a no-op for values and results that have no language key

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `formula_db.php`, `source_db.php`, `component_db.php`, `group_db.php`, `ref_db.php`, `view_relation_db.php`, `formula_link.php`, `term_view.php`, `group.php` | the user tables of these objects have one row per object and user | the language is part of the key of the user table | language 7, first bullet |
| `group.php` (`load_sql_user_changes`), `sandbox_multi.php` (`load_sql_of_users_that_changed`, `load_sql_by_ids_union`) | the user row check of a group reads every row of the user | only the row of the default language | language 1 for these tables |
| postgres and mysql `zukunft_structure.sql` | the 10 user tables without `language_id`, `user_terms` and `user_prime_terms` read every user formula row | the column, the primary key, the index and the foreign key; the formula part of the two views reads the default language | setup sql equals the created sql (`db_setup_tests`) |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/db/{formula,ref,component,group,view}/..._create*.sql`, `_index*.sql`, `_foreign_key*.sql` | without `language_id` | with the column, key, index and foreign key | generated: the table setup |
| the fixtures of the reads that join or select these user tables (`*_by_id`, `*_by_name`, `*_by_usr_cfg`, `*_by_not_changed*`, `*_by_user_list_by_ids`, the lists) | `u.user_id = $n` | `... AND u.language_id = 1` | generated: the generic default language of `sql_creator` starts for these classes |
| the fixtures of the user row deletes and updates (`*_delete_user`, `*_delete_log_user`, `*_update_*_user`) and `term/term_view*.sql` | — | `AND language_id = 1` | generated: the user row write and the db view read the default language only |

## Unexpected changes

(filled after the developer has run the tests)

## Done

- the language is the first entry of `FLD_LST_MUST_BUT_USER_CAN_CHANGE` of formula, source, component, ref and term
  view; `formula_link.php` gets the const, `group_db` and `view_relation_db` get a new const with the language only;
  `group.php` forwards it and merges it into the three user tables in `sql_one_tbl`; with it the generic language
  paths of `sql_creator` start for these classes: the user join `u.language_id = 1`, the user row check, the
  "who has changed" reads, the not changed read, the count, the user row delete and update, the db views
  `user_terms` and `user_prime_terms` (formula part) and the `_lan` statements of `load_sql_usr_num`
- `group::load_sql_user_changes` reads the default language (`add_where_default_language`)
- `sandbox_multi::load_sql_of_users_that_changed` and the user branch of `load_sql_by_ids_union` read the default
  language; a no-op for values and results, whose user tables have no language key
- postgres and mysql setup sql: the column `language_id smallint NOT NULL DEFAULT 1` after `user_id`, the primary
  key with the language, the index `<tbl>_language_idx` and the foreign key `<tbl>_language_fk` of the 10 user tables;
  the formula part of `user_prime_terms` (`AND f.language_id = 1`) and `user_terms` (`WHERE f.language_id = 1`)
- checked with a db-free probe (`php8.4`, scratchpad, no database): the created table, index and foreign key sql of
  formula, source, component, group, ref, formula link and term view and the term db view are part of both setup
  files; the view relation matches both setup files once `view_relation.php` forwards the const (simulated in the
  probe with a child class); the statements of the user row check, the user join, the user row delete name the
  default language and the standard reads and the component link do not
- seed and import data: no setup or seed sql inserts into these user tables (`grep` of `src/main/resources`), and the
  code inserts name their fields, so the default 1 fits every existing row and insert
- `ref_db.php` does not include `language.php`: `change_log.php` includes `ref_db.php` before `change_log` is
  declared and the include chain of `language.php` reaches `change_value extends change_log` (fatal error found
  with the probe); the `use` is enough because the const list is evaluated when it is used, and `sql_db.php`
  includes `language.php`
- tests (positive and negative) in `formula_tests`, `source_tests`, `component_tests`, `group_tests`, `ref_tests`,
  `formula_link_tests`, `term_view_tests`, `component_link_tests` (subheader "default language") and a new block in
  `sql_tests` (view relation, component link)

### Generic paths that start for these classes (checked, reported, no edit)

1. `sandbox::sql_delete_and_log` (L3b, `sandbox.php` ~line 4130): the translation delete runs for every class with
   the language key, but a link object has no name (`name_field()` is ''), so `ref`, `formula_link`, `term_view` and
   `view_relation` get `_field_id__user`, a change field id of the table id only and a select with an empty field
   (`SELECT ..., , ref_id, language_id`); the horizontal test `assert_sql_delete($sc, $obj, [sql_type::LOG])` of
   these classes fails, and the developer's run must not regenerate `ref_delete_log.sql`,
   `formula_link_delete_log.sql`, `term_view_delete_log.sql`, `view_relation_delete_log.sql` before the fix;
   proposed: `if ($sc->has_language_key($this::class)) {` becomes
   `if ($sc->has_language_key($this::class) and $this->is_named_obj()) {` with the comment "a link object has no
   name, the translations of its texts are deleted by the wave 4 translation of links"
2. `sql_creator::create_sql_update_fvt` (L3b): the update of a user row of a group (`sandbox_multi::sql_write`,
   `group_prime_update_user_100.sql`) has no language and, already before wave 3, no `user_id` in the positional
   branch (`UPDATE user_groups_prime SET group_name = $1 WHERE group_id = $2` renames the row of every user);
   proposed: after the where of the id like in `create_sql_update`:
   `if ($this->is_usr_table_with_language() and !$sc_par_lst->incl_log()) { $sql_where .= $this->and_language($use_named_par); }`
   and in the positional branch of a user table the `user_id` like the named branch (`sql_where_no_par([$id_field,
   user_db::FLD_ID], ...)` or the user id in the id list of `group::id_fvt_lst` for a user table); the new group test
   "the update of the user row of a group changes the default language" fails until then
3. `sandbox::load_sql_usr_num` calls `add_language()`, so `formula`, `component` and `ref` get the `_lan` statement
   (joins `lu` and `lo` of their user table) when `sandbox_named::load_by_id` / `load_by_name_in_language` set a
   language other than the default; the statement is well-formed (probe), falls back to the default texts while no
   translation row exists, but `sandbox_named::log_missing_translation` then logs a missing translation once per
   formula and component shown in another language; decision for the coordinator: keep it (L4a adds the
   translations and the fixtures `formula_by_id_lan` etc.) or guard it until L4a (e.g. in `formula_map::load_sql`
   and `component::load_sql` pass on a creator without language)
4. `combine_named::sql_create_view` adds `f.language_id = 1` to the formula part of the two user term views; the
   setup sql is adjusted, no change needed

## Open

- `view_relation.php` (not mine, L3b): `view_relation` does not forward `FLD_LST_MUST_BUT_USER_CAN_CHANGE`, so
  `has_language_key(view_relation::class)` stays false; needed line after `const array FLD_LST_MUST_BUT_STD_ONLY = ...`:
  `const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = view_relation_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE;`
  without it `db_setup_tests` fails for `user_view_relations` (the setup sql has the language) and the new test in
  `sql_tests` fails
- `src/test/php/unit/sql_tests.php` (shared, existing lines of L1a/L2a, not changed by me) assert that a source and
  a joined user component have no language; these five tests fail now; proposed replacements:
  - `$test_name = '... but not the one of a source'; $t->assert_false($test_name, $sc->has_language_key(source::class));`
    becomes `$test_name = '... but not the one of a component link'; $t->assert_false($test_name, $sc->has_language_key(component_link::class));`
  - add `$cmp_lnk = new test_components($t)->component_link();` after `$src = ...` (keep `$src` for the test "a
    source in a language reads as before") and use `$cmp_lnk` instead of `$src` in "... but the user join of a
    source has no language", "... but the user row check of a source has no language" and "... but the delete of
    the user row of a source has no language" (rename "source" to "component link")
  - "... but a joined user component has no language" becomes `'... and a joined user component as well'` with
    `$t->assert_text_contains($test_name, $qp->sql, $lan_cond);`
  - optional: "a source in a language reads as before, because it has no row per language" still passes, the
    reason becomes "because its load is not yet prepared for it" (`source::load_sql` uses `load_sql_fields`)
- legacy builders that read these user tables without the language (not mine, fine while no translation row
  exists, i.e. until L4a): `formula_list::load_sql_all` (`sql_db::select_all` with the user fields of
  `user_formulas`), `view::load_components_sql` (L3b, `set_join_usr_fields` of `user_components`),
  `formula_map::load_sql_user_changes_frm` (test only, `formula_user_sandbox.sql`), `sandbox::load_sql_median_user`
  and `sandbox_multi::changer_sql` (`sql_db::select_by_id_not_owner` on the user table; `sandbox_multi` is mine,
  but the legacy builder is in `sql_db.php`), `sandbox_multi::add_usr_cfg` (not called for a group); proposed: move
  them to the sql creator with `add_where_default_language` (like `verb_list` in L2a) or let `sql_db` add the
  default language to its user join for classes with the language key
- `sandbox_multi::load_sql_of_users_that_changed` selects `excluded`, which the group tables do not have; the
  default language is added there for a group too, but no code calls it for a group (only the value negative test)
- the comment of the new column is empty (decision above); a central `language::FLD_ID_USR_COM` would also replace
  the name comments of `user_words`, `user_triples` and `user_views`

## Changed files

- `src/main/php/cfg/formula/formula_db.php`, `src/main/php/cfg/ref/source_db.php`,
  `src/main/php/cfg/component/component_db.php`, `src/main/php/cfg/group/group_db.php`,
  `src/main/php/cfg/ref/ref_db.php`, `src/main/php/cfg/view/view_relation_db.php`,
  `src/main/php/cfg/formula/formula_link.php`, `src/main/php/cfg/view/term_view.php`
- `src/main/php/cfg/group/group.php`, `src/main/php/cfg/sandbox/sandbox_multi.php`
- `src/main/resources/db/setup/postgres/zukunft_structure.sql`, `src/main/resources/db/setup/mysql/zukunft_structure.sql`
- `src/test/php/unit/formula_tests.php`, `source_tests.php`, `component_tests.php`, `group_tests.php`,
  `ref_tests.php`, `formula_link_tests.php`, `term_view_tests.php`, `component_link_tests.php`, `sql_tests.php`
  (new block and two `use` lines only)
- `docs/llm/dev-log/2026-12-08_language_L3c.md`

## Fixtures the developer's run writes or changes

Each with its `_mysql` twin; the run decides, this is the expected list (from the statements and a `grep` of the
user tables in `src/test/resources/db`).

- table setup (column, key, index, foreign key): `formula/formula_create`, `_index`, `_foreign_key`;
  `formula/formula_link_create`, `_index`, `_foreign_key`; `ref/source_create`, `_index`, `_foreign_key`;
  `ref/ref_create`, `_index`, `_foreign_key`; `component/component_create`, `_index`, `_foreign_key`;
  `group/group_create`, `_index`, `_foreign_key`; `view/term_view_create`, `_index`, `_foreign_key`;
  `view_relation/view_relation_create`, `_index`, `_foreign_key` (after the forward in `view_relation.php`)
- db view: `term/term_view.sql`
- user row check: `formula/formula_by_usr_cfg`, `formula/formula_link_by_usr_cfg`, `ref/source_by_usr_cfg`,
  `component/component_by_usr_cfg`, `view/term_view_by_usr_cfg`, `group/group_by_usr_cfg`,
  `group/group_prime_by_usr_cfg`, `group/group_big_by_usr_cfg`
- user join (`u.language_id = 1` or the joined `ul`): `formula/formula_by_id`, `formula_by_name`,
  `formula_link_by_id`, `formula_link_by_id_other_user`, `formula_link_by_link_type_ids`, `formula_names`,
  `formula_names_like`, `formula_list_by_frm_ids`, `_by_frm_ref`, `_by_name_like`, `_by_names`, `_by_phr`,
  `_by_phr_lst`, `_by_trp_ref`, `_by_vrb_ref`, `_by_wrd_ref`, `formula_link_list_by_frm_id`, `_by_ids`;
  `ref/ref_by_id`, `ref_by_ex_key`, `ref_by_link_ids`, `ref_by_link_type_ids`, `ref_list_by_ids`, `_by_phr`,
  `_by_type_keys`, `source_by_id`, `source_by_name`, `source_by_code_id`, `source_list_by_ids`,
  `source_list_by_name_like`; `component/component_by_id`, `component_by_name`, `component_names`,
  `component_names_like`, `component_list_by_view_id`, `components_by_view_id`, `component_link_list_by_ids`,
  `component_link_list_by_view_id`, `component_link_list_by_view_ids`; `view/term_view_by_id`,
  `term_view_by_link_type_ids`, `term_view_list_by_ids`, `_by_term`, `_by_view`; `view_relation/view_relation_by_id`,
  `view_relation_list_by_ids`, `_by_parent_ids`, `_by_view_id` (after the forward); `term/term_list_by_name_like_without_view`
  if it joins `user_formulas`
- not changed, users that changed, count: `formula/formula_by_not_changed`, `_not_owned`,
  `formula_link_by_not_changed`, `_not_owned`, `ref/source_by_not_changed`, `_not_owned`,
  `formula/formula_by_user_list_by_ids`, `formula_link_by_user_list_by_ids`, `ref/source_by_user_list_by_ids`,
  `component/component_by_user_list_by_ids`, `view/term_view_by_user_list_by_ids`,
  `view_relation/view_relation_by_user_list_by_ids` (after the forward), `formula/formula_count`
- user row delete and update: `formula/formula_delete_user`, `formula_delete_log_user`,
  `formula_link_delete_log_user`, `ref/source_delete_user`, `source_delete_log_user`, `source_delete_excluded_user`,
  `source_delete_log_excluded_user`, `ref/ref_delete_log_user`, `component/component_delete_log_user`,
  `view/term_view_delete_user`, `term_view_delete_log_user`, `term_view_delete_excluded_user`,
  `view_relation/view_relation_delete_log_user` (after the forward), `group/group_delete_log_user`,
  `group_big_delete_log_user`, `group_big_delete_user`; `formula/formula_update_00200000000100000_user`,
  `formula_update_log_00200000000100000_user`, `formula_link_update_0001000_user`,
  `formula_link_update_log_0000100_user`, `_0001000_user`, `_0020000_user`, `ref/ref_update_00000002000_user`,
  `ref_update_log_00000002000_user`, `source_update_0000000500000_user`, `source_update_0022002020000_user`,
  `source_update_log_0000000500000_user`, `_0022002020000_user`, `source_update_log_excluded_0000000000100_user`,
  `_0022002020100_user`, `component/component_update_log_0022004000000000000000_user`,
  `component_update_log_00220040000000000000_user`, `view/term_view_update_001000000_user`,
  `term_view_update_log_000005000_user`, `_000010000_user`, `_001000000_user`
- standard delete with the change log, now with the translation delete and the parameter
  `_field_id_<name>_user`: `formula/formula_delete_log`, `ref/source_delete_log`, `component/component_delete_log`;
  `ref/ref_delete_log`, `formula/formula_link_delete_log`, `view/term_view_delete_log`,
  `view_relation/view_relation_delete_log` only after the guard in `sandbox::sql_delete_and_log` (else broken sql)
- expected unchanged: all `*_insert_*`, `group/group_prime_update_user_100` (until `create_sql_update_fvt`),
  `group/group_truncate`, `formula/formula_user_sandbox`, `formula/formula_list_all`, `component/component_by_view_id`
  (legacy builders), `sql_creator/*`, `format_test/*` (legacy `sql_db` tests), `user/user_list_by_count_*` (counts
  every row, L2a decision)

## Follow-up (second round, request of the coordinator)

Request: finish the points in my area; `sandbox::sql_delete_and_log`, `sql_creator::create_sql_update_fvt`,
`view::load_components_sql` and `sandbox::load_sql_median_user` went to L3b and are not touched here. This round
supersedes the first two bullets of "Open", the `formula_map` and `sandbox_multi` part of the legacy builder bullet
and the `formula/formula_user_sandbox` entry of "expected unchanged".

### Done

1. `view_relation.php` (now mine) forwards `FLD_LST_MUST_BUT_USER_CAN_CHANGE` from `view_relation_db` (the include
   was already there); `has_language_key(view_relation::class)` is true and the db-free probe finds the created
   table, index and foreign key sql of all user tables, the view relation included, in both setup files
2. `sql_tests.php`: the five failing assertions use the component link as the negative example
   (`$cmp_lnk = new test_components($t)->component_link();`, include and `use` of `test_components` added, the now
   unused `use ...\ref\source;` removed, `$src` stays for the test "a source in a language"); the joined user component
   is a positive `assert_text_contains($test_name, $qp->sql, $lan_cond)` ("... and a joined user component as
   well"); the reason of the source in a language test is "because its load is not yet prepared for it"; checked
   with the probe: the component link has no language in the key, by id, user row check and the user row delete,
   and the joined `user_components` of the component link list has `ul.language_id = 1` and `ul2.language_id = 1`
3. `formula_map::load_sql_user_changes_frm` is built with the sql creator (the legacy `sql_db` builder cannot add a
   where of a constant) and reads the default language: the same name, fields and order as before, only
   `AND language_id = 1` is new (probe); the signature is `sql_creator $sc` instead of `sql_db $db_con`, it is called
   by `formula_tests::assert_sql_user_changes_frm` only, which now uses a `sql_creator`; the unused
   `use ...\db\sql_par_type;` of `formula_map.php` is removed (the include stays)
4. `sandbox_multi::changer_sql(sql_db)` is replaced by `sandbox_multi::load_sql_changer(sql_creator)`, the name and
   signature of `sandbox::load_sql_changer` and `sandbox_value::load_sql_changer` (which overrides it for values
   and results); `changer()` calls it with `$db_con->sql_creator()`; only a group runs it: the user table of the id
   type (e.g. `user_groups_prime`, the legacy builder always used `user_groups` and an `int` id), the default
   language, no `excluded` (the group user tables have none, the legacy builder filtered on it), the excluded where
   only if the sandbox fields of the class have it; probe: `group_prime_by_changer` /
   `group_prime_by_changer_ex_owner` / `group_by_changer` with `WHERE group_id = $1 [AND user_id <> $2] AND
   language_id = 1` for postgres and mysql
5. `sandbox_multi::load_sql_of_users_that_changed`: no caller uses it for a group (`changed_by` is called by
   `usr_cfg_cleanup`, whose call is commented out, and by `sandbox_related::other_overwrites`, which a group never
   reaches: `other_overwrites_api_array` has no caller and the change log lists have no group list); left as it is,
   the note in "Open" stays

### Not possible in my files: `formula_list::load_sql_all`

The legacy `sql_db` builder has no hook for a condition in the user join, and the sql creator cannot build the
query of all users (`sql_creator::$all_query` is private and only reset to false). A where `u.language_id = 1`
would be wrong: with the left join it drops a formula whose only user row is a translation. Exact change needed in
`src/main/php/cfg/db/sql_db.php`, `set_user_join()`, after the `if (!$this->all_query) { ... }` block and before
`$this->join_usr_added = true;`:

```php
                // the other rows of a user are the translations of the texts (see sql_creator::set_user_join)
                if ($this->sql_creator()->has_language_key($this->class)) {
                    $this->join .= ' AND ' . sql_db::USR_TBL . '.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID;
                }
```

with `include_once paths::SHARED_ENUM . 'languages.php';` and
`use Zukunft\ZukunftCom\main\php\shared\enum\languages;` (`language` is already included and used). It also adds the
default language to the other legacy user joins of a class with the language key, e.g. the legacy triple statements
in `sandbox_tests.php` (~lines 1400-1420), whose fixtures change with it. Alternative: a public
`sql_creator::set_all()` (`$this->all_query = true;`) and `load_sql_all` with the sql creator, which already adds
the language outside of the `all_query` check. The positive test to add with the change, in
`formula_list_tests.php` after `assert_sql_all_paged`:
`$t->assert_text_contains('the list of all formulas reads the default language', $frm_lst->load_sql_all($db_con, 10, 2)->sql, sql_db::USR_TBL . '.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID);`
(not added now, it would fail until then).

### Changed files (this round)

- `src/main/php/cfg/view/view_relation.php` (one const and its comment)
- `src/main/php/cfg/formula/formula_map.php` (`load_sql_user_changes_frm`, one `use` removed)
- `src/main/php/cfg/sandbox/sandbox_multi.php` (`changer_sql` replaced by `load_sql_changer`, `changer`)
- `src/test/php/unit/sql_tests.php` (the five assertions, one test name, the include and `use` of
  `test_components`, the `use` of `source` removed)
- `src/test/php/unit/formula_tests.php` (one positive test, `assert_sql_user_changes_frm` with the sql creator)
- `src/test/php/unit/group_tests.php` (the changer test, positive and negative, include and `use` of `fields`)
- `docs/llm/dev-log/2026-12-08_language_L3c.md`

### Fixtures of this round (each with its `_mysql` twin)

- changes now: `formula/formula_user_sandbox` (only `AND language_id = 1`)
- certain now, because the view relation has the language key: `view_relation/view_relation_create`, `_index`,
  `_foreign_key`, `view_relation_by_id`, `view_relation_list_by_ids`, `_by_parent_ids`, `_by_view_id`,
  `view_relation_by_user_list_by_ids`, `view_relation_delete_log_user`; `view_relation_delete_log` only after the
  guard in `sandbox::sql_delete_and_log` (L3b)
- no new fixture: the group changer and the new tests check the text only
- still unchanged: `formula/formula_list_all` (until the `sql_db` change above)
