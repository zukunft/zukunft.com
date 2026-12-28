# config answer cache (2026-12-18)

Part of task 6 of `docs/llm/pending.md` (the NPP page within the 30 s of php), #267.

## Request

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

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `api/config/index.php` | the config part branch | | the answer of the frontend part is read from and written to the api answer cache (`db_cache_page`), with the age of the config values it is built from |
| `cfg/helper/config_numbers.php`, `web/frontend.php`, `cfg/import/import_file.php` | `read_db_cache`, `read_file_cache`, `load_cfg`, `drop_cached_pages`, `drop_config_cache` | | `snap_time` of the held config values; the cached answer is dropped wherever the config cache is dropped |
| `unit_write/import_write_tests.php` | `assert_config_cache_drop` | | the snap time of a load and the drop of the cached answer by the config import |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `unit_write/a_selected_test.php` | | | switch on the import write tests for `test_part.php` |

## Unexpected changes

