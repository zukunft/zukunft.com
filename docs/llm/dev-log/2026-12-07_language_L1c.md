# language of the request (2026-12-07, agent L1c)

Wave 1 of the language plan of `docs/llm/pending.md` (section `## language`, "language agents"), agent L1c.

## Request

- task "language 2", the bullet "the language of the request on `$msg` (question 2), set from `rest_ctrl::LANGUAGE`
  at the api entry point"
- task "language 9", the bullet "the frontend passes `q` (`url_var::LANGUAGE`) as `rest_ctrl::LANGUAGE` to every api
  call (`rest_call`)" and the bullet "the ui texts of `$mtr` follow the same `q`"

Checked before the first edit:
- every api script (`api/*/index.php`, 45 files) creates the request message and calls `application::start_api`
  (`start_api_core` is the variant without the cached type lists); the type cache `$sys->typ_lst->lan` is loaded
  there, so the language is set once in both, right after the type load, instead of in each of the 45 scripts
- the language is the `code_id` (`de`, `en_us`), resolved to the id by the type cache without a db read; a request
  without the parameter keeps `languages::DEFAULT_ID`
- an unknown code is a user-facing `msg_id` with the code and the known codes; it is a warning and not an error, so
  the status of `$msg` stays ok and the request is answered in the default language (an error or not ok status would
  stop the following steps of the request, see `docs/llm/dependent-errors.md`); no sys log entry, because a wrong url
  of a user is no problem of the admin
- the frontend: `rest_call::api_call` is the one function that every api call of the frontend passes (`api_get`,
  `api_post`, `api_put`, `api_del` and the direct calls of `change_log_list`, `phrase_data` and `frontend`); the
  language is appended to the url of the call for every method, because a put sends its data as json body
- the language of the page url is kept on the frontend message (`web/user/user_message::$lan`, null if the url names
  none), like the user `u` is taken from `$msg->usr`; it is set in `frontend::start`, which every http entry point
  (`view.php`, `about.php`, `calculator_pdf.php`) calls with its message and url right after creating the message
- `$mtr` of the page is created in `frontend::open_db` from the configured language; it now takes `q` if the ui
  texts exist in that language (`languages::MAIN_LANGUAGES`: `en`, `de`), else the configured language as today; the
  `$mtr` of `application.php` stays English, because the backend uses it only for the English text of a message id
  (`docs/llm/state-and-messages.md`, allowed globals)

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/cfg/user/user_message.php` (new field `lan_id`, new `set_language_by_code_id`, `clone_reset`), `src/main/php/cfg/application.php` (`start_api`, `start_api_core`), `src/main/php/shared/enum/messages.php` (`LANGUAGE_UNKNOWN`), `en.yaml`, `de.yaml` | no language on the backend message | `$msg->lan_id` with the default language, set from `rest_ctrl::LANGUAGE` | language 2: the language of the request on `$msg` |
| `src/main/php/web/user/user_message.php` (new field `lan`), `src/main/php/web/html/rest_call.php` (new `url_with_language`, `api_call`), `src/main/php/web/frontend.php` (`start`, new `url_language`) | the api calls name no language | every api call of a page with `q` names it as `rest_ctrl::LANGUAGE` | language 9: `rest_call` |
| `src/main/php/web/frontend.php` (`open_db`, new `ui_language`) | `$mtr` in the configured language | `$mtr` in the language of `q` if the ui texts exist in it | language 9: `$mtr` |
| `src/test/php/unit/language_tests.php` | — | the unit tests of the field, the setter, the url and the ui language | tests first |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| the html snapshots and api fixtures | — | unchanged | a page without `q` sends the same api calls and uses the same `$mtr` |
| `docs/code_functions_all.md`, `docs/code_test_coverage.md` | — | the new functions | generated reports |

## Unexpected changes

(filled after the test run of the developer)

## Done

- the new field `user_message::$lan_id` (backend, the language id, default `languages::DEFAULT_ID`), set by the new
  `user_message::set_language_by_code_id` in `application::start_api` and `start_api_core` from
  `$_GET[rest_ctrl::LANGUAGE]` right after the type cache load, so every api script has it; `clone_reset` copies it
- the new `msg_id::LANGUAGE_UNKNOWN` (`language_unknown`, en and de) with the given code (`VAR_LANGUAGE`) and the known
  codes (`VAR_NAME_LIST`), added as a warning: the status stays ok and the request continues in the default language
- the new field `$lan` of the frontend message (code id or null), set by `frontend::start` from the page url (new
  `frontend::url_language`); `rest_call::api_call` appends it as `rest_ctrl::LANGUAGE` to the url of every api call
  (new `rest_call::url_with_language`), and only if the page url has `q`
- `$mtr` of the page: `frontend::open_db` creates it with the new `frontend::ui_language`: `q` if it is one of
  `languages::MAIN_LANGUAGES` (`en`, `de`, the languages with a ui translation file), else the configured language
  as today; the api `$mtr` of `application.php` stays English (the backend uses it only for the English text)
- tests: `language_tests` section "unit language of the request" (default, absent, unknown, valid, the buffer, the
  page url, the ui language and the url of the api call with and without `q`)

Changed files:
- `src/main/php/cfg/user/user_message.php`
- `src/main/php/cfg/application.php`
- `src/main/php/web/user/user_message.php`
- `src/main/php/web/html/rest_call.php`
- `src/main/php/web/frontend.php`
- `src/main/php/shared/enum/messages.php` (one case, inserted before the verb block of L1d)
- `src/main/resources/translations/en.yaml`, `de.yaml` (one entry each, before the verb block of L1d)
- `src/test/php/unit/language_tests.php`
- `docs/llm/dev-log/2026-12-07_language_L1c.md`

## Open

- nothing reads `$msg->lan_id` yet: the loads use it in wave 2 (L2a)
- `api/json/index.php` creates the export message of the data user with `new user_message($load_usr)`, which keeps the
  default language; the export in a language (task 5, L3a) has to copy `lan_id` there
- the links of a page do not carry `q` yet (`html_base::ref` adds `u`, not `q`), so a click on a German page leads to
  an English page; and the human url name `language=de` (`url_var::LANGUAGE_HUMAN`) is not read by
  `frontend::url_language`, which sees the url before `url_mapper::url_to_standard`; both belong to task 9 (L4c)
- the frontend shows no message for a `q` that is not known; the backend warning reaches the page only if the
  frontend shows the messages of the api answer
- `http/view.php` still creates `$mtr = new Translator()` before `frontend::start` and has the TODO "if the lan is
  given use it for $mtr", which is done by `frontend::open_db` now; the TODO line is left for the developer, because
  the file is not owned by L1c
