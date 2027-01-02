# language L1b: duplicate json keys (2026-12-07)

Agent L1b of wave 1 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

Task "language 3", the bullet "`json_decode` silently keeps the last of two equal keys": translations are
imported as an object keyed by the language code (`"translations": {"de": {...}, "fr": {...}}`), so a duplicate
key would lose a translation without an error. Build

- a helper that scans the raw json text before `json_decode` (a tokenizer that tracks the keys of each open
  object, handles strings with escapes, nested objects and arrays) and returns each second equal key with the
  object and the key; the check is general and applies to every object of a json file
- the json check of the test run (`src/test/php/utils/json_validation.php`) reports a duplicate key with the
  file, the object and the key
- the import (`cfg/import/import_file.php`) runs the same check before decoding and reports a duplicate key with
  a new `msg_id` naming the key and where it is
- tests first: unit tests of the helper and a negative test of the import

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/import/json_key_scan.php` | — | new file (1-250) | the raw text scan `json_key_scan::duplicate_keys`: path of the object (`$.words[1].translations`), decoded key, line of the second key; an invalid json gives no finding, because its decode error is the cause |
| `src/main/php/cfg/import/import_file.php` | `json_file` 159-164 | `json_file` 159-168, new `has_unique_keys` 207-229 | the import checks the raw text before the decode, reports each duplicate with `IMPORT_JSON_KEY_DOUBLE` and skips the file with the `IMPORT_STEP_SKIPPED` notice (docs/llm/dependent-errors.md rule 3) |
| `src/test/php/utils/json_validation.php` | `check_file` 917, `md` 377 | 49, 66, 164, `md` 384-388, `check_file` 925-937 | the new check `CHK_KEY_DOUBLE` lists each duplicate key as `<file> - <object path> - "<key>" in line <n>` |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/php/unit/json_key_scan_tests.php` | — | new file | the unit tests of the scan and of `import_file::has_unique_keys` |
| `src/main/php/shared/enum/messages.php`, `translations/en.yaml`, `de.yaml` | after `IMPORT_UPLOAD_DONE` | 1 line each (+1 comment line in `messages.php`) | the new `msg_id::IMPORT_JSON_KEY_DOUBLE` |
| `docs/json_findings.md` | — | — | generated: a new section only if a resource file has a duplicate key; the read-only scan of all 325 json files of `src/main/resources/messages` and `src/test/resources/import` found none, so no change is expected |
| `docs/code_*.md` | — | — | generated overviews follow the new class and functions |

## Done

- `json_key_scan::duplicate_keys` with `strcspn` jumps (the 1.4 MB xbrl file takes about 0.1 s, its decode 0.005 s)
- the import check in `import_file::json_file` via the public `has_unique_keys`
- the json check of the test run in `json_validation::check_file` and its report section in `md`
- the unit tests in `src/test/php/unit/json_key_scan_tests.php`: no duplicate, top level, nested object, list
  entry, equal keys in different objects, a key inside a string value, escaped quotes, escaped backslash, unicode
  escape, invalid json; the import: unique keys accepted, a duplicate refused with the message text

## Open

- registration of the new unit test (files of other owners, not edited):
  `src/test/php/utils/test_base.php` needs `include_once test_paths::UNIT . 'json_key_scan_tests.php';` next to
  `import_tests.php` and `src/test/php/unit/all_unit_tests.php` needs `new json_key_scan_tests()->run($this);`
  after `new import_tests()->run($this);`
- the upload of the import view (`import::put_upload` → `import::put_json` in `cfg/import/import.php`) and the api
  put do not pass `import_file::json_file`, so a user upload is not checked yet; the same call of
  `has_unique_keys` belongs in `import::put_upload` (or in `put_json` / `put_json_direct` before `json_decode`)
- no end to end test of `json_file` with a duplicate key file: it would need a new resource file in
  `src/test/resources/import/inconsistency_tests/` with its const in `src/test/php/const/files.php` and a write
  test in `unit_write/import_write_tests.php`

## Changed files

- `src/main/php/cfg/import/json_key_scan.php` (new)
- `src/main/php/cfg/import/import_file.php`
- `src/main/php/shared/enum/messages.php` (appended `IMPORT_JSON_KEY_DOUBLE`)
- `src/main/resources/translations/en.yaml` (appended `import_json_key_double`)
- `src/main/resources/translations/de.yaml` (appended `import_json_key_double`)
- `src/test/php/utils/json_validation.php`
- `src/test/php/unit/json_key_scan_tests.php` (new)
- `docs/llm/dev-log/2026-12-07_language_L1b.md` (this log)

## Unexpected changes

(filled after the developer has run the tests)
