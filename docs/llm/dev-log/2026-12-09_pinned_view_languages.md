# pinned views per language (2026-12-09)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"add to the pinned views in config.yaml 'languages: ', so that e.g. 'languages: en, de' if the entry should be shown
for index.html and index_de.html. This way the start page can have diferent pinned views for each laguage. this
implies that from e.g. src/main/resources/translations/de.yaml the 'startup_pinned_views_…' are moved to config.yaml
'pinned views'"

### What exists already

- `config.yaml` `system > view > startup > pinned views` has seven pinned views by url name, each with `url` or
  `view name` and `phrase name`, the English `name` and `tooltip` (and the `description` of `problems`)
- the test run reads `config.yaml` directly (`test_base::pinned_views`) and writes the short url page of each active
  pinned view (`system_views_read_tests::run_pinned_views`) and the static start page of each language with a
  translation file (`run_start_pages`), every page with every active pinned view
- the name and the tooltip in another language are the message ids `startup_pinned_views_<url name>_name` / `_tooltip`
  (`messages.php`, repeated in `en.yaml`, translated in `de.yaml` and the new `it/fr/es/zh.yaml`)
- every `config.yaml` key becomes a word of the seed (a key with a space a triple) and every leaf a value
  (`import::get_data_object_yaml`); `config.yaml` is imported after the system data and before the pod configuration,
  the sample views and the base data (`sql_db::setup_db`)

### Decisions of the developer (2026-12-09)

1. the texts of a language are a block below the pinned view with the code id of the language as its key
   (`de: name: … tooltip: …`), like the code ids of `languages`; so the key `de` becomes the same word as "de" of
   `use_cases/npp_ch_vote.json` ("removes or reverses what follows"); word names compare case-sensitively, so the
   words "DE", "IT", "ES" and "FR" of the base data stay separate words
2. the seven pinned views get all six languages `en, de, it, fr, es, zh` with the texts of the translation files

### Decisions of the lead

- the default language has its texts in `name` and `tooltip` of the pinned view itself, so `en` has no block
- a pinned view is linked on the start page of each language its `languages` lists; a pinned view without a language
  is reported, because it would be linked on no start page
- every listed language has the name, and the tooltip if one listed language has a tooltip; a block of a language that
  `languages` does not list is reported, so a typo is never silently English or ignored
- the short url page of a pinned view does not depend on the language, so it is written for every active pinned view
- the check of the language blocks reads only `config.yaml`, so it is a unit test (`unit_ui/base_ui_tests.php` next to
  the other tests of the pinned views)

### Follow-up request of 2026-12-09

"add similar to the akw entry for de seperate entries for fr and it"

The developer had added the pinned view `akw` (languages `de`, the German texts of `nnp`) to `config.yaml`, the open
part of the pending task. Decisions of the developer:

1. the French and the Italian entry of the NPP vote are `nucleaire` and `nucleare`, so the short urls are
   zukunft.com/nucleaire and zukunft.com/nucleare (the abbreviation CN would be the same in both languages)
2. `nnp` lists only `en, es, zh`, so the German, the French and the Italian start page link the NPP vote once, by
   their own entry

### Follow-up request of 2026-12-10

"yes, add the check" (offered by the lead: no start page links the same view twice, which the first `akw` entry with
`nnp` still listing de would have done unreported). The check compares the urls of the pinned views of a start page
after the test run has created the url of a pinned view without url from the ids of its view and its phrase, so it
runs per start page in `run_start_pages` (db read); the function itself is tested without a database.

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | `languages` and a block of name and tooltip per language for each pinned view, the texts moved from the translation files; the tooltip comment of `pinned views` explains both | `src/main/resources/config.yaml` | the start page of a language links only the pinned views that list it, with the texts of `config.yaml` |
| 2 | the pinned views of a language with their texts from `config.yaml`, the short url page of every active pinned view, the check of the language blocks; the key check of `config.yaml` accepts the code ids a pinned view lists | `src/test/php/utils/test_base.php`, `unit_ui/base_ui_tests.php`, `unit_read/system_views_read_tests.php`, `unit/coding_rule_tests.php`, `shared/const/words.php` (`LANGUAGES`) | a missing or an unlisted text of a language is reported |
| 3 | the message ids of the pinned views removed | `src/main/php/shared/enum/messages.php`, `src/main/resources/translations/en.yaml`, `de.yaml`, `it.yaml`, `fr.yaml`, `es.yaml`, `zh.yaml` | a new pinned view needs no message id and no text in every translation file |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the seed: words `languages`, `de`, `it`, `fr`, `es`, `zh` and the text values of the blocks | — | created by the `config.yaml` import | every key becomes a word, so the ids of the later seed objects shift: `test/reset_db.php` and `test/test_re_pin.php` (pinned `*_ID` consts, `list.csv`) |
| the word "de" of `npp_ch_vote.json` | created by the use case import | created by the `config.yaml` import, the use case adds its description | decision 1 |
| the html snapshots of the views that show the configuration e.g. the system configuration | — | the new keys and values | generated by the next run with `AUTO_UPDATE_TEST_FILES` |
| `index.html`, `index_de.html`, `index_it/fr/es/zh.html` | — | unchanged, the same pinned views and texts | all six languages for every pinned view |
| `unit_read/system_views_read_tests.php` (`run_start_texts_translated`) | the message id of the name of a pinned view; a new pinned view without message id | only the texts of the start page; a new text of the start page without message id | the pinned views have no message id any more |
| `docs/llm/pending.md` | the open point of the German name of the NPP pin | it is in `config.yaml` now | text moved |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/main/resources/config.yaml` (`pinned views`) | `nnp` for all six languages | `akw` (added by the developer) for de, `nucleaire` for fr and `nucleare` for it, each with the English texts of `nnp` and its own block; `nnp` for en, es, zh without the de, fr and it blocks | follow-up: the start page of German, French and Italian links the NPP vote by a short url in its language, and only once |
| `.htaccess` (`FilesMatch` of the short urls) | `…\|pv\|nnp\|portfolio_split…` | `…\|pv\|nnp\|akw\|nucleaire\|nucleare\|portfolio_split…` | the docroot serves a short url without extension only by its exact name (`base_ui_tests` checks it) |
| the seed | — | the words `akw`, `nucleaire`, `nucleare` and their text values | the url name of a pinned view is a `config.yaml` key; the re-pin of the first change covers it |
| the docroot short url pages `akw`, `nucleaire`, `nucleare` | — | written by the next run with `AUTO_UPDATE_TEST_FILES` | `run_pinned_views` writes the page of every active pinned view |
| `utils/test_base.php` (new `pinned_view_doubles`), `unit_ui/base_ui_tests.php`, `unit_read/system_views_read_tests.php` (`run_start_pages`) | — | each start page links each url once | follow-up of 2026-12-10 |
