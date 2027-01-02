# Named constants — no magic literals

Detail for the constant rules in `CLAUDE.md` → "Structure & style".

## Always use named constants

Every numeric or string value that has a defined constant is referenced via that
constant, never as a literal — IDs, URL parameters, field names, any value with
a canonical name in the codebase.

- **Wrong**: `'61'`, `'m'`, `'?'`, `'/http/view.php'`
- **Right**: `views::LOGIN`, `url_var::MASK`, `url_var::PAR`, `api::MAIN_SCRIPT`

When a constant from another class cannot yet be referenced (missing `use` or
include chain), add a `// TODO: replace literal with ConstClass::CONST_NAME`
comment so the gap is tracked.

## SQL keywords come from the `sql` consts, never inline strings

Every SQL keyword in a hand-built query string uses the matching `sql::*`
constant — `sql::SELECT`, `sql::FROM`, `sql::WHERE`, `sql::GROUP_BY`,
`sql::AS`, `sql::UNION`, `sql::FUNCTION_COUNT`, `sql::FUNCTION_SUM`, … — never a
literal `'SELECT'` / `'GROUP BY'` / `'COUNT'`. If a keyword has no const yet, add
it to `cfg/db/sql.php` first, then reference it.

The reason is auditability: a query is spread across many string fragments, so
there is no reliable text search for "every query that groups" or "every place a
`COUNT` is generated". A `sql::CONST` search is exact and fast — it finds every
generator that uses a feature, which is how you scope a change or a test to the
queries it actually affects. An inline `'GROUP BY'` is invisible to that search
and drifts (spacing, casing, `GROUP  BY`) across copies.

- **Wrong**: `$sql = 'SELECT ' . $fld . ' FROM ' . $tbl . ' GROUP BY ' . $fld;`
- **Right**: `$sql = sql::SELECT . ' ' . $fld . ' ' . sql::FROM . ' ' . $tbl . ' ' . sql::GROUP_BY . ' ' . $fld;`

This is the general "no magic literals" rule applied to SQL; prefer the
`sql_creator` API where it already builds the clause for you, and drop to
const-built strings only for the parts it does not cover (e.g. a `UNION` of
per-table counts).

## Definitional data lives in a const, not inlined in a function

A fixed set, list or map that *defines* behaviour — which profiles may do
something, which fields are required, the order of fields, the classes that get a
feature — belongs as a `const` on the owning const / enum class and is referenced
by the functions that need it. Never declare such a literal array inside a
function body: it then has to be repeated in every sibling that needs the same
rule (backend *and* frontend), and the definition drifts.

The function keeps only the *logic* (the loop, the comparison); the *data* it
operates on is the const. This is the constant rule applied to a collection, and
the DRY rule (`docs/llm/dry.md`) applied to its definition — one edit changes the
rule everywhere.

- **Wrong** — the profile list is a literal in the function, and the backend copy
  of `is_unique` repeats the same seven profiles as an `or`-chain:
```php
function is_unique(): bool
{
    $unique = [user_profiles::EMAIL, user_profiles::HUMAN, /* …5 more… */];
    foreach ($unique as $prf) { … }
}
```
- **Right** — the set is one const on the enum, both `is_unique` copies loop over it:
```php
// shared/enum/user_profiles.php
const array CAN_CHANGE = [self::EMAIL, self::HUMAN, self::SYS_LINK,
    self::ADMIN, self::DEV, self::TEST, self::SYSTEM];

// cfg/user/user.php and web/user/user.php
foreach (user_profiles::CAN_CHANGE as $prf) { … }
```

If no const class owns the data yet, add the const to the most relevant
const / enum class first, then reference it.

## A const array spreads another const by its class name, never by `self::`

When a const array is built from another const array with the spread operator,
the spread names the class (`...views::EDIT_MASKS_CODE_IDS`), not `...self::`. A search
for `views::EDIT_MASKS_CODE_IDS` then finds every place that depends on the list, also
the ones inside the owning class, so a change of the list shows all its users at
once; a `...self::` spread is invisible to that search.

- **Wrong**: `const array CONFIG_SYSTEM_PATH = [...self::CONFIG_ROOT, words::SYSTEM];`
- **Right**: `const array CONFIG_SYSTEM_PATH = [...triples::CONFIG_ROOT, words::SYSTEM];`

## Pass a class name as `::class`, never as a string literal

When a value identifies a class — a parameter, a `match`/`switch` key, a lookup
key into a class→x map — use the `::class` constant of the class, never the bare
name string. The `::class` form is checked by the IDE and updated automatically
on a rename, so renaming a class is one edit instead of a hunt for every `'word'`
string. Derive the short name from it with `library::class_to_name($dbo::class)`
rather than writing the noun out.

- **Wrong** — bare class noun, silently breaks if the class is renamed:
```php
$name = 'word';
$base = $views->object_to_base('triple');
```
- **Right** — the class constant, follows the rename:
```php
$name = library::class_to_name($dbo::class);   // 'word'
$base = $views->object_to_base(library::class_to_name($dbo::class));
```

A `match`/`switch` that maps a class to something keys on `$obj::class` (the FQN)
where it can; the few places that must compare against the short noun (e.g. a map
keyed by `class_to_name` output) are the documented exception and should carry a
`// TODO` to key on `::class` instead.

## Use a named icon constant — no inline icon literals

Every frontend icon css class string (Font Awesome `fas`/`far`/`fab` or any
other set) is a constant in `src/main/php/web/const/icons.php` (the `icons`
class). Use the constant so an icon-set change is one place and every icon is
greppable by its constant name.

- **Wrong**: `'<i class="fas fa-edit"></i>'`
- **Right**: `'<i class="' . icons::EDIT . '"></i>'`

When a needed icon is not yet declared, add a constant first (one per full css
class string, e.g. `const string EDIT = 'fas fa-edit';`) then use it.

## All filesystem paths live in a `paths.php` const file

Every directory or path fragment the code uses is a constant in one of the three
`paths.php` files, never an inline string literal:

- `src/main/php/cfg/const/paths.php` — backend php script paths
- `src/main/php/web/const/paths.php` — frontend php script paths
- `src/test/php/const/paths.php` — test script and test resource paths

Build a longer path by composing the existing consts (`self::HTML . 'workflow' .
DIRECTORY_SEPARATOR`) so a moved folder is one edit and every path is greppable.

- **Wrong**: `test_paths::HTML . 'workflow/' . $name`
- **Right**: add `const string WORKFLOW = self::HTML . 'workflow' . DIRECTORY_SEPARATOR;`
  then `test_paths::WORKFLOW . $name`

Only a leaf file name or a folder segment built from a runtime value (e.g. a
folder named after a test object) may stay inline at the call site.

## Every resource file read or written has a const in a `files.php`

The sibling rule to `paths.php`: every resource *file* the code reads or writes
is a constant in the `files.php` of its layer, never an inline file name at the
call site:

- `src/main/php/cfg/const/files.php` — resource files used by the backend
  (e.g. the import file lists `SYSTEM_DATA_FILES` → `BASE_DATA_FILES`)
- `src/main/php/shared/const/files.php` — resource files used by backend and frontend
- `src/test/php/const/files.php` — all test resource files (fixtures, snapshots,
  import samples)

The point is not only the single edit on a rename: the three `files.php` are the
**complete, easy-to-check inventory of every resource file the system uses**. An
inline file name at a call site is invisible in that overview, so a reviewer can
no longer see from one place which files exist, which code layer owns them and
which are orphaned.

A file const is composed from a `paths.php` const plus the base name; a shared
extension stays a const too, appended by the caller:

- **Wrong**: `file_get_contents(test_paths::IMPORT_UNIT . 'offline_is_better_than_online1.json')`
- **Right**: add `CONST string IMPORT_MERGE_1 = test_paths::IMPORT_UNIT . 'offline_is_better_than_online1';`
  then `file_get_contents(test_files::IMPORT_MERGE_1 . test_files::JSON)`

The same applies to writing: a script that creates a file (e.g. a generated
export or a merged import file) names its target via a const, so the overview
also covers the files the system produces. Only a file name built from a runtime
value (e.g. an output name given on the command line) stays at the call site.

## Link code to DB rows by `code_id` only — `*_NAME` / `*_ID` are test-only

Every record in `src/main/php/shared/types/verbs.php` and
`src/main/php/shared/const/*` (words, triples, views, formulas, sources, refs)
comes with sibling consts. For the verb "is symbol for":

| const | example | meaning |
|---|---|---|
| `SYMBOL` | `"symbol"` | the **code_id** — canonical, install-stable lookup key |
| `SYMBOL_NAME` | `"is symbol for"` | user-facing display name |
| `SYMBOL_ID` | `29` | DB row id from the **initial seed** |
| `SYMBOL_COM` | `"…"` | tooltip / description |
| `SYMBOL_PLURAL` / `_REVERSE` / ... | various | language-specific declensions |

**Rule**: to link to a concrete DB row at runtime — load it, filter by it,
compare against it — reference the **`code_id` const only** (`verbs::SYMBOL`,
`words::CHF`, `triples::CITY_ZH`, `views::WORD`). Look the row up through the
cached resolver and read id/name/type from the returned object. The `*_NAME`,
`*_ID`, `*_COM`, `*_PLURAL`, `*_REVERSE` siblings are reserved for **system
tests** asserting against seed data — never production code.

- **Right** — look up by code_id, read the runtime id from the resolved object:
```php
$symbol_vrb = $sys->verb(verbs::SYMBOL);
$trp_lst->load_by_phr($phr, $symbol_vrb, foaf_direction::BOTH);
```
- **Wrong** — hardcoded numeric id couples to the seed, breaks on any re-seeded / imported pod:
```php
if ($phr->verb_id === verbs::SYMBOL_ID) { … }   // SYMBOL_ID is test-only
```
- **Wrong** — display name as a lookup key breaks on rename/translation:
```php
$wrd->load_by_name(verbs::SYMBOL_NAME);   // SYMBOL_NAME is the user-facing label
```
- **Right (test)** — fixtures may assert the seed matches expected siblings:
```php
$t->assert($wrd->id(), words::CHF_ID);
$t->assert($wrd->name(), words::CHF);
```

**Why**: `_ID` is the id the initial seed assigns; `_NAME` is the current display
name. Both drift per pod — the id when seeded under a different version, the name
on rename/translation. The `code_id` is the stable identity that survives
migrations, renames, and pod-to-pod import/export, because the import resolver
matches by code_id alone. So a missing re-pin of the ids can break a test, but not
the program.

**Speed**: the code_id is also used in a loop e.g. `calculator::kinds`, which
compares `get_verb()?->get_code_id() == verbs::IS`. It is as fast as the id,
because
- the verb of a triple is an object of the type cache that has the id and the
  code_id, so `get_code_id()` only returns a field, without a search or a database read
- the code_ids are short, so the text compare takes about as long as the number
  compare: both about 45 ns with the call

Measured 2026-12-20 offline with the NPP page: 8,160 compares in `kinds` take less
than 1 ms of about 1.1 s cpu, and the page needs the same time with both (median of
24 runs each). Only a lookup of the code_id inside a loop would be slow e.g.
`$sys->typ_lst->vrb->id(verbs::IS)` per row: do it once before the loop.

Keep the const name `sources::TRUST_ME_BRO_ID` (the source "my estimates"):
never rename it, even if a re-pin or a cleanup suggests a more formal name.

A value has either an external source or the user is its source, and then its
source is "my estimates" (seed `sources.json`, code id
`sources::TRUST_ME_BRO_CODE`, read by `system_object::no_source_id`). There is no
other placeholder source: a user value row without external source is stored
with "my estimates", because the source is part of the key of the user row
(`value_base::set_user_table_source`); the load shows the source of the user row
as it is stored; "my estimates" and no source are equal for the undo of a change
(`sandbox_multi::no_diff`); and the source selector offers "my estimates" like
any other source.

Because a code id connects program code to a row, saving it is restricted the same
way for words, triples, formulas, sources, views and components (`sandbox::save_code_id`):

| action | who |
|---|---|
| read the code id | everyone; the permission is checked on the write |
| set a missing code id | `can_set_code_id`: system, test and developer users |
| replace an existing code id | `can_overwrite_code_id`: system and test users |
| save without a code id | keeps the code id of the database, for every user |

## Boolean db fields are nullable smallint — null reads as false

A boolean database field is defined with `sql_field_type::BOOL` (which maps to
`smallint` for both PostgreSQL and MySQL) and **`sql_field_default::NULL`** —
never `ZERO` or `NOT_NULL`. A missing or null value reads as false, so a
database upgrade can add the column without rewriting the existing rows, and
the row mapper casts with `(bool)` (null, `0` and `'0'` all become false). The
sandbox field `excluded` is the pattern; `users.uses_sandbox` follows it.

- **Right** (`user_db::FLD_LST_ALL`):
```php
[self::FLD_USES_SANDBOX, sql_field_type::BOOL, sql_field_default::NULL, '', '', self::FLD_USES_SANDBOX_COM],
```
- **Wrong** — the only field of the table with a non-NULL default breaks the
  convention and the upgrade path:
```php
[self::FLD_USES_SANDBOX, sql_field_type::BOOL, sql_field_default::ZERO, '', '', self::FLD_USES_SANDBOX_COM],
```

Side effect to know for the change log: if the matching object property
defaults to `false` (e.g. `public bool $uses_sandbox = false`) instead of
`?bool = null` (like `excluded`), the old value is **not null** even on an
insert, so the generated insert-log SQL includes the old value
(`_uses_sandbox_old`) — the insert-log test fixtures must match that.

## Default values are resolved at the point of use, never fabricated in a mapper

A nullable typed db field (e.g. `users.user_type_id`, `users.user_status_id`,
the share and protection type of a sandbox object) stores **null** when the
default applies; the default itself is defined in exactly one place, the
`default_id()` function of the owning type list (e.g.
`user_type_list::default_id()` = guest, `user_status_list::default_id()` =
active, `share_type_list`, `protect_type_list`).

Where the default **is** applied:

- **At the point of use** — a display, a selector preselection or a behaviour
  decision resolves a null id via `$typ_lst->...->default_id()` when it needs
  an effective value (the share and protection selectors in
  `web/sandbox/sandbox.php` are the pattern). The resolved default is never
  written back to the object or the database.
- **In `import_mapper`** — an import file is a self-contained declaration of
  the target state, so a missing field there *means* the default and the
  mapper fills it explicitly (e.g. user profile normal, type guest, status
  active).
- **In the database insert** — a new row simply keeps null and the nullable
  column default, so no code sets it.

Where the default is **never** fabricated:

- **In `row_mapper`, `api_mapper` and `url_mapper`** — these carry partial
  state, so a missing field maps to **null** meaning "not specified". A
  fabricated default is indistinguishable from a real value and a later save
  of the object writes it over the stored value (this reset user passwords,
  types and statuum via json-born user objects before it was fixed).
- **In the save path** — `db_fields_changed` treats a null in-memory value of
  such a field as "not loaded / not specified" and skips the field, so a
  partial object can be saved without destroying the fields it does not carry
  (see the password, activation key, type and status guards in
  `user::db_fields_changed`).
- **In `export_json` / `api_json_array`** — a null field is omitted (not
  exported as the default), so the export stays faithful and the import
  default fills it on the other side.

## config.yaml keys are at most two space-separated words

Every key in `src/main/resources/config.yaml` imports as a **word** (one token)
or a **triple** (exactly two tokens, from-verb-to). Three or more tokens cannot
be auto-imported — `import::yaml_data_object_map_triple` fails with
`"<key>" is unexpect number of words for a triple (max 2 words are expected)`.

**Rule**: split a 3+-token key into nested parent/child levels, each one or two
tokens, and register the matching const in `shared/const/words.php` (one token)
or `shared/const/triples.php` (two tokens). The runtime lookup
(`$cfg->get_by([leaf, …, root])`) walks the same path.

- **Wrong** — three-token key, fails on import:
```yaml
related per verb:
  sys-conf-value: 2
```
- **Right** — nested one-token + two-token keys:
```yaml
related:
  per verb:
    sys-conf-value: 2
```
with `words::RELATED = 'related'` and `triples::PER_VERB = 'per verb'` registered
so the coding-rule test (`src/test/php/unit/coding_rule_tests.php`) keeps passing.

Meta keys consumed by the loader itself (`tooltip-comment`, `sys-conf-value`,
`source-name`, `source-description`, `pod-user-config`) are skipped by the check
and may contain dashes and multiple tokens.
