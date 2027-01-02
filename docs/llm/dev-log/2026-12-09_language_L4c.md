# language L4c: a page in the language of the url (2026-12-09)

Agent L4c of wave 4 of the language plan (`docs/llm/pending.md`, section `## language`, "language agents").

## Request

- task "language 9": a page in the language of the url (`q`, `url_var::LANGUAGE`) plus the wave 1 points of L4c
- check that every api call of the frontend sends `q` as `rest_ctrl::LANGUAGE`, that `application::start_api` sets
  the language of the request and that the ui texts (`$mtr`) follow `q`; fix only a gap
- key the backend caches that hold names by the language (a default language entry keeps its key)
- the links and forms of a page carry its `q`, only for a language that is not the default one
- read the human url form `language=de` through the url mapper
- an unknown `q` shows a message with the code and the known languages and the page is in the default language
- confirm that `frontend::open_db` does the TODO "if the lan is given use it for $mtr" of `http/view.php`, then
  remove the TODO line
- tests: the German start page as a new snapshot next to the English one, the negatives without `q`

Checked and decided before the first edit:

- task 1 has no gap in `rest_call`: `rest_call::api_call` adds `rest_ctrl::LANGUAGE` with `url_with_language` for
  every method and every frontend api call goes through it; `application::start_api` and `start_api_core` call
  `set_language_by_code_id`; `$mtr` is created in `frontend::open_db` with `ui_language` (en, de)
- gap outside my files: a buffer message of the frontend made with `new user_message($msg->usr)` loses `lan`, so
  its api calls are in the default language (e.g. `web/phrase/phrase.php` `phrase_of_row`); reported
- task 6 is done by `frontend::open_db` (line `new Translator(self::ui_language($url_lan, ...))`), so only the TODO
  line of `http/view.php` is removed
- the language of a page is the url language only if it is known (`$sys->typ_lst->lan`, loaded by `open_db`);
  an unknown code gives the existing `msg_id::LANGUAGE_UNKNOWN` as a notice (the backend uses it for the api), the
  message language stays null, so no api call and no link carries the unknown code; no new msg_id
- the links read the page language from the request cache (`$ui_sys->lan`) like the user (`$ui_sys->usr`),
  because a url builder gets no message; the field is in `web/helper/data_object.php`, which is not mine (reported)
- `html_base::url_with_user` and `form_user` add the language, so every caller that adds `u` adds `q` too; a url
  that has its `q` already (the language menu) keeps it; a static page (`ref(..., with_user: false)`) gets none
- caches: the page cache of `frontend::url_cache_key` has the language already; the backend `data_object` and the
  start page cache of `ui_list` live for one request, which has one language, so they need no language key; the
  types row of the db cache (`api/ui_config::get`, keyed by the type only) is filled by the system loads of the
  backend `data_object`, so these loads use the default language: the row is the same for every language and
  needs no language column; the api answer cache (`db_cache_page::api_key`) has no language and is not mine
  (reported, must be done before the German start page test runs)
- the German snapshot is in `use_cases/`, because the system view test removes every snapshot of
  `views_by_id/start_page/` that it has not written

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `src/main/php/web/html/html_base.php` (`url_with_user`, `form_user`, new `url_with_language`), `src/main/php/web/frontend.php` (`start`, `url_language`, new `known_language`, `url_without_unknown_language`, `redirect_url`, `render_url`) | links, forms and the redirect without the page language; the raw `q` | `q` of a known non default language on every page link, form and redirect; the message for an unknown code | language 9: links, unknown language |
| `src/main/php/web/helper/url_mapper.php` (new `language_of_url`), `http/view.php`, `src/main/php/cfg/helper/data_object.php` (system loads) | `q` only in the standard url; the TODO; system objects in the request language | `language=de` of a human url; TODO removed; system objects in the default language | human url, task 6, the types cache |
| `src/test/php/unit_ui/language_ui_tests.php` | — | unit tests of the page language and the German start page from the pod | tests |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/start_page_details_de.html` | — | the German start page | new snapshot written by the developer's run |
| the English snapshots | — | — | none expected: without `q` no link changes and the html `lang` stays `en` |
| the types row of the db cache | the names of a request in another language could be cached | always the default language | the system loads of `data_object` use the default language |

## Unexpected changes

Follow-up of the coordinator before the test run (points 1, 2, 4 and 5 of the first report):

| file | old lines | new lines | why |
|---|---|---|---|
| `src/main/php/web/helper/data_object.php` | — | `public ?string $lan = null;` with a comment, next to `$usr` | the field that `render_url`, `http/view.php`, `html_base::url_language` and the tests use |
| `src/main/php/cfg/helper/db_cache_page.php` (`api_key`) | key by api, parameters and user | new last parameter `int $lan_id = languages::DEFAULT_ID`; a language that is not the default adds `rest_ctrl::LANGUAGE=<code>` before the user part | a cache is keyed by everything that changes its content (coding.md); the English keys stay the same and the drop by user (`LIKE_L` on the user part) still finds a German key |
| `api/phraseList/index.php`, `api/valueList/index.php`, `api/resultList/index.php`, `api/phraseData/index.php` | `api_key(..., $usr->id)` | `api_key(..., $usr->id, $msg->lan_id)` | the language of the request is part of the key |
| `src/main/php/web/user/user_message.php` | — | new `clone_reset()` (same user and same `lan`, no messages), like the backend one | the copy that keeps the language of the page |
| `src/main/php/web/phrase/phrase.php` (3), `web/phrase/phrase_data.php`, `web/word/word.php`, `web/word/triple.php`, `web/user/user.php`, `web/verb/verb.php`, `web/formula/formula.php`, `web/formula/formula_link.php`, `web/ref/ref.php`, `web/ref/source.php`, `web/value/value.php`, `web/sandbox/sandbox_link.php`, `web/sandbox/sandbox_value.php`, `web/component/component_link.php`, `web/view/view_relation.php`, `web/view/term_view.php` | `new user_message($msg->usr)` | `$msg->clone_reset()` with the same comment behind it | every buffer of the request message keeps the language of the page; all 18 are changed, also the mapping buffers, because a parent mapping passes its buffer on to loads by id (e.g. `sandbox_value::url_mapper` to `set_phrases_by_is_list`) |
| `docs/llm/state-and-messages.md` | — | one line on `$ui_sys->lan` next to `$ui_sys->usr` and on `$msg->clone_reset()` | point 5 |
| `src/test/php/unit_ui/language_ui_tests.php` | — | subheaders "api cache key" and "buffer message" with a positive and a negative test each | tests of the follow-up |
| `docs/code_user_message_exceptions.md` (generated) | 254 creations, 226 explained | 18 creations fewer, all of them explained ones | the 18 buffers are now copies (`clone_reset`), which the scan does not count; regenerated by the developer's run |

## Done

- task 1 checked: no gap in `rest_call::api_call` and `application::start_api`; `$mtr` follows `q` (task 6)
- `frontend::start`: the url language is read before the db open (for `$mtr`) and checked after it against
  `$sys->typ_lst->lan` with the new `frontend::known_language`; only a known code is set on `$msg_ui->lan`, an unknown
  one adds `msg_id::LANGUAGE_UNKNOWN` (code and known codes) as a notice and leaves the language null
- `frontend::url_language` reads the url through the new `url_mapper::language_of_url`, which detects the url format
  like `url_to_standard` (human url: `language`, standard url: `q`, pod url: none) without mapping the other keys
- new `frontend::url_without_unknown_language`, called in `http/view.php` after `url_without_foreign_user`, so that
  an unknown code is neither part of the page cache key nor of a link
- `html_base::url_with_user` adds the language with the new public `url_with_language` (only a page url of this pod,
  only a known language that is not the default one, never a second `q`); `form_user` adds the hidden `q`; the
  language is read with the new private `url_language` from `$ui_sys->lan`
- `frontend::render_url` sets `$dto->lan` for every render and takes the html `lang` from the known language instead
  of the raw url; `http/view.php` sets `$ui_sys->lan` next to the debug level, so that the links of the message of
  an action have it too; `frontend::redirect_url` adds the language of the page
- `http/view.php`: the TODO "if the lan is given use it for $mtr" removed
- caches: the backend `data_object` loads the system views, phrases and formulas with the new public
  `system_load_message` (a buffer of the request in the default language, merged back), so the types row of the db
  cache is the same for every language; the request caches (`data_object`, the start page cache of `ui_list`) need
  no language key; `db_cache.php` needs no change (the config rows are built with a default language message)
- tests in `src/test/php/unit_ui/language_ui_tests.php`: new `run_page_language` (human url, known and unknown
  language, url without unknown language, redirect, links and forms, the types cache message) and
  `run_page_language_pod` (the German start page with the new snapshot, its `lang` and its links; the login page
  with `q=xx`: the message, `lang="en"`, no `q=xx` link)
- no new msg_id (the existing `LANGUAGE_UNKNOWN` with its en and de text is reused)

## Open

- the field of the web `data_object`, the api cache key, the frontend buffers and the doc line are done (see
  "Unexpected changes")
- for the developer (taken there by the coordinator): the start page finds its phrases by the English const names
  (`ui_list::start_page_phrase` with `triples::GLOBAL_PROBLEM`, `phrase_list::load_column_definitions` with
  `triples::SYSTEM_COLUMN`, the column tiers of `triples::SYSTEM_COLUMN_TIERS`); the backend name search in a
  language (`word_by_name_lan`) matches only the translated name if a translation exists, so the German start page
  is expected to have no rows
- the types row of the db cache holds the system names in the default language, so a German page shows e.g. the
  unit and symbol words in English until the db cache has a language column
- the page refresh job (`job_types::PAGE_REFRESH`) is only requested, not yet run; once it renders a cached page
  again it must set the language of the message from the cache key
- the buffers made with `new user_message()` without the user (e.g. the property hooks of the web `data_object`,
  the tooltip lookup of `web/value/value.php`) make no api call, so they are unchanged

## Changed files

- `docs/llm/dev-log/2026-12-09_language_L4c.md` (this log)
- `http/view.php`
- `src/main/php/web/frontend.php`
- `src/main/php/web/html/html_base.php`
- `src/main/php/web/helper/url_mapper.php`
- `src/main/php/cfg/helper/data_object.php`
- `src/test/php/unit_ui/language_ui_tests.php`
- follow-up: `src/main/php/web/helper/data_object.php`, `src/main/php/cfg/helper/db_cache_page.php`,
  `api/phraseList/index.php`, `api/valueList/index.php`, `api/resultList/index.php`, `api/phraseData/index.php`,
  `src/main/php/web/user/user_message.php` (`clone_reset` only), `docs/llm/state-and-messages.md` and the 16
  frontend files of the buffers: `web/phrase/phrase.php`, `web/phrase/phrase_data.php`, `web/word/word.php`,
  `web/word/triple.php`, `web/user/user.php`, `web/verb/verb.php`, `web/formula/formula.php`,
  `web/formula/formula_link.php`, `web/ref/ref.php`, `web/ref/source.php`, `web/value/value.php`,
  `web/sandbox/sandbox_link.php`, `web/sandbox/sandbox_value.php`, `web/component/component_link.php`,
  `web/view/view_relation.php`, `web/view/term_view.php`
