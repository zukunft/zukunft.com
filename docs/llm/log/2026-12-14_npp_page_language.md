# the NPP vote page in the language of its short url (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"check if 'create and use the translation e.g. for new_ch_npp' so if the translation is complete and if yes remove
the TODO from docs/todo.md", then "solve the open 3 issues" of the check:

1. the 114 value descriptions of `use_cases/npp_ch_vote.json` stay English (94 of them are the hints of the page);
   the developer adds: "no upgrade script" and "yes, add a language field to the user_groups table"
2. the short urls `akw`, `nucleaire` and `nucleare` open the English page, although each is the short url of one
   language (open point "the single-language short urls open the English view" of `docs/llm/pending.md`)
3. no test shows the NPP page in another language

Issue 1 is split off as its own task of `docs/llm/pending.md` ("the descriptions of the values in every language"),
because it needs more than three changes: the column that the developer asks for exists already (the language is
part of the key of `user_groups`, `user_groups_prime` and `user_groups_big` since wave 3 of the language
translations), so no structure change and no upgrade script is needed, but the group, which holds the description
of a value, has none of the translation code of a `sandbox` object (import, save, load in a language, export).

### What exists already

- `pinned_pages::urls` gives every active pinned view the url of `pinned_url`, which is the same in every language;
  `pages` writes the short url page of each with `html_base::forward_url_page`, so the four short urls of the NPP vote
  carry the same url without a language
- `html_base::start_link_url` sets the language of the start page on the link of a pinned view
  (`html_base::url_set_par`), so the German start page links `akw` with `q=de` already
- `pinned_pages::pin_languages` gives the languages of a pinned view of config.yaml e.g. `["de"]` for `akw`
- `system_views_read_tests::run_npp_ch_vote` writes the snapshots of the NPP page in English with and without
  javascript (`test_base::assert_view_by_name`), but builds the api message with a backend message in the default
  language, so it cannot show a page in another language
- `language_ui_tests::run_page_language_pod` fetches the start page in German from the pod and compares it with a
  snapshot; the page writes a warning to the system log for each name without translation
  (`translation::log_missing`, only if no open warning of the same name exists), which the test closes again

## Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/html/pinned_pages.php` | `urls` gives every pinned view the url of `pinned_url` | `urls` adds the language with the new `url_in_own_language` if the pinned view lists only one language that is not the default | `zukunft.com/akw` opens the NPP vote in German, `nucleaire` in French, `nucleare` in Italian |
| `src/test/php/unit/pinned_pages_tests.php` | | "short url": a pinned view of one language gets its language, one of several languages none | the positive and the negative test of `url_in_own_language` |
| `src/test/php/unit_ui/language_ui_tests.php` | the start page is the only page in German fetched from the pod | `run_npp_ch_vote_pod`: the NPP page in German without javascript compared with a snapshot, with the German and not the English label and without a new warning of a missing translation | the translation of the page is seen in a snapshot, and a name without German translation is found |

## Changes that the expected changes might cause

| file | old | new | reason |
|---|---|---|---|
| `akw`, `nucleaire`, `nucleare` (docroot) | the url without language | the url with `&q=de`, `&q=fr`, `&q=it` | the short url pages are snapshots that the run with `AUTO_UPDATE_TEST_FILES` writes |
| `src/test/resources/web/html/use_cases/npp_ch_vote_de.html` | | new | the first run writes the snapshot; its hints of the values stay English until the task "the descriptions of the values in every language" is done |
| `language_ui_tests` "... every name of the page has a German translation" | | may fail | if a name of the page has no German translation, e.g. a phrase of another file that the page shows; the message of the assert names them |
| `index_de.html`, `index_fr.html`, `index_it.html` | | unchanged | `start_link_url` sets the same language again |

## Unexpected changes

- first run: `run_npp_ch_vote_pod` gets after 69 seconds only the loading part of the page, so the written snapshot
  `npp_ch_vote_de.html` is not the page and "... and shows the label in German" fails; not caused by the language,
  because the pod ends the page without javascript also in English: fetched with curl on 2026-12-14 the English page
  ended after 71 and the German after 72 seconds, both after the loading step `phrase_data_export` at about 42 seconds,
  without the page and without an error text; the error log of apache changed at the same time, probably the
  `max_execution_time` of 30 seconds of the pod, which the English snapshot of `run_npp_ch_vote` never meets, because
  the test builds it in its own process
- retest on 2026-12-15: the same cut page (the snapshot of 2026-12-14 22:37 is unchanged), so not caused by other
  tests; the stack trace of the error log ends in `ui_list::calculator_best_values` → `has_field_value_phrases` →
  `phrase_list::children`, which scans the 889 phrases of the page twice for each value of each field
- fix of 2026-12-15 ("yes, go ahead"): the new `ui_list::field_value_phrases` finds the field value phrases of a
  field once, and `has_field_value_phrases` only checks a value against them; its three callers (the number fields,
  `calculator_read_only_result`, `calculator_best_values`) find them once per field before their loop, the number
  fields after `add_field_links`, which adds them to the cache; tested in `use_case_ui_tests` (the inhabitants field
  has the field value phrase 2019, Zurich none); not yet tested on the pod, the next candidate if the page is still
  too slow is `page_operands`, which `calculator_best_values` also calls for every field
- test run after the fix (2026-12-15): the pod sends the whole German page in 57 seconds, so the run has replaced the
  cut snapshot by the page (1.1 MB, the German label three times, the English one never); the loading steps, whose
  seconds change, are removed by the compare

- review of 2026-12-15 ("fix the issues 1 to 5"): `bin/pod_check.php` expected the English phrase name in the title of
  `akw`, `nucleaire` and `nucleare`, which open in German, French and Italian, so every install would have ended with
  three errors; the new `pinned_pages::own_language` is used by `url_in_own_language` and by `pod_check::pin_title`,
  which accepts any title for such a pinned view, because only the database of the pod knows the phrase name in its
  language (tests in `pinned_pages_tests` and `pod_check_tests`); the full German snapshot is staged
- test run of 2026-12-15: the German page differs from the snapshot in each run by the token of its form and the time
  of its phrase data, which the pod creates new for each call; `run_npp_ch_vote_pod` replaces both by the fixed test
  values (`test_const::DUMMY_SESSION_TOKEN`, `test_base::fix_volatile_phrase_data_time`) like the snapshots that the
  test builds itself; lesson: a snapshot of a page fetched from the pod needs the same fixes of the volatile parts as
  one built in the test process
