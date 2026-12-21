# ui translation files for Italian, French, Spanish and Chinese (2026-12-09)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"to prepare the translation e.g. of index.html to the other main languages create
src/main/resources/translations/de.yaml for Italiano · Français · Español and 漢語 (using the wikipedia letters so e.g.
'fr.yaml'). You can use agents to do the translations"

### What exists already

- `en.yaml` (the texts that differ from their message id) and `de.yaml` (a text for every message id, about 2400
  lines with the nested `text` / `tooltip` entries and the verb names at the end)
- `Translator::has_language_file` decides which language gets a static start page (`html_base::start_page_url`), so
  the test run writes `index_<code>.html` for every major language of the database with a translation file
  (`system_views_read_tests::run_start_pages`); the tests use Arabic as the language without a file
- `coding_rule_tests::translation_file_tests` checks only `languages::MAIN_LANGUAGES` (en, de); `MAIN_LANGUAGES` also
  decides which url language the dynamic pages accept (`frontend::known_language`) and that each about document has a
  translation (`doc_translation_tests`)
- the code ids are the wikimedia codes of `db_code_links/languages.csv`: it, fr, es, zh (consts `languages::EMOTIONAL`,
  `NICE`, `OFTEN`, `LONG_CHAR`)

### Decisions of the developer (2026-12-09)

1. `zh.yaml` is in Simplified Chinese for most readers; the Traditional local name 漢語 of `languages.csv` stays for
   now (`docs/llm/pending_prio_2.md`)
2. every translation file must have a text for every message id, not only the files of the main languages;
   `MAIN_LANGUAGES` stays en, de, so the new files are used by the static start pages only and no about document
   needs a translation yet

### Decisions of the lead

- the same formal address as the German "Sie": Italian "Lei", French "vous", Spanish "usted", Chinese "您"
- one glossary of the domain nouns per language (word, triple, verb, phrase, term, formula, result, value, view,
  component, source, ref, group), a part of a view is a component and never an element

### Agents (one phase, four agents in parallel)

- **it**, **fr**, **es**, **zh**: each writes its `<code>.yaml` from the keys of `de.yaml` and the English text of
  `en.yaml` (or the message id itself), and checks it against `de.yaml`
- the lead: the check of every translation file (tests first), the comment of the start page test, the note

### Follow-up request of 2026-12-10

"similar to src/main/resources/translations/zh.yaml add a translation for arabic"

Decisions of the lead:

- one agent writes `ar.yaml` in Modern Standard Arabic like the four files before and returns the Arabic name and
  tooltip of the pinned views, which the lead adds to `config.yaml` (since 2026-12-09 the texts of a pinned view are in
  `config.yaml`, log `docs/llm/dev-log/2026-12-09_pinned_view_languages.md`): `ar` is listed by every pinned view that
  lists `zh`, so the NPP vote is `nnp` like in Chinese
- the tests used Arabic as the major language without a translation file; now every major language has one, so the
  negative tests use US English (`en_us` of `languages.csv`, a regional variant without a file), and the test of the
  start pages has no major language without a file any more
- the pages have no right-to-left direction (`dir="rtl"`) yet, so the Arabic page is written left to right; the gap
  goes to `docs/llm/pending_prio_2.md`

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | a translation file for Italian, French, Spanish and Simplified Chinese with a text for every message id of `de.yaml`, the same keys, nesting, placeholders (`z$VarObjName$z`, `{intro}`, `{version}`) and html tags | `src/main/resources/translations/it.yaml`, `fr.yaml`, `es.yaml`, `zh.yaml` (new) | the static start page of each of the four languages has all its texts |
| 2 | `translation_file_tests` checks the main languages and every other language with a translation file | `src/test/php/unit/coding_rule_tests.php` | a message id added later without its text in e.g. `it.yaml` is reported |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `index_it.html`, `index_fr.html`, `index_es.html`, `index_zh.html` (new) | — | the static start page of the language | written by the test run (`run_start_pages`), the first run with `AUTO_UPDATE_TEST_FILES` |
| `index.html`, `index_de.html` | the footer links Italiano, Français, Español, 漢語 to `/http/view.php?q=<code>` | to `/index_<code>.html` | `start_page_url` of a language with a translation file |
| the generated translation findings report | the rule names the main languages | also every other translation file | header text of `coding_rule_tests::TRANSLATION_FINDINGS_HEADER` |
| `unit_read/system_views_read_tests.php` | the comment "no index_it.html while it.yaml does not exist" | Arabic as the example | it.yaml exists now |
| `docs/llm/pending_prio_2.md` | — | the Traditional local name 漢語 next to a Simplified page | decision 1 |
| the dynamic pages, the about documents, the ids of the seed | — | unchanged | `MAIN_LANGUAGES` stays en, de; no seed change, so no re-pin |

## Review of the lead

The four agents wrote their file with Write and Edit only and checked it against `de.yaml`; the lead checked each
file again with a read-only php8.4 script (keys, order, placeholders, html tags, values left as in en or de,
Traditional characters in zh):

| file | key paths | missing / extra | placeholder or tag diff | same as en or de |
| --- | --- | --- | --- | --- |
| `it.yaml` | 2395 | 0 / 0 | 0 | 40, names, codes and words spelled the same e.g. formula, password |
| `fr.yaml` | 2395 | 0 / 0 | `link_change_refused` names the class 3 instead of 4 times | 75, e.g. Format, Version, Type |
| `es.yaml` | 2395 | 0 / 0 | 0 | 38, e.g. DOI, total, error |
| `zh.yaml` | 2395 | 0 / 0 | `link_change_refused` names the class 4 times like en.yaml | 18, codes and placeholders only; no Traditional character |

- the footer is joined from fixed parts (`html_base::foot_text` and the footer of the dynamic pages), so the word
  "licence" moved between the parts where the language puts it before the name: es and fr by the agents, it by the
  lead ("sotto la licenza Creative Commons CC0 salvo diversa indicazione, … sotto la licenza AGPL3 di GNU")
- the search examples of `start_page_search_placeholder` stay English in every language, because they are the names
  of the English sample words (like `de.yaml`)
- found by the agents and moved to `docs/llm/pending_prio_2.md`: `en.yaml` titles the confirm form of a change and of
  a delete "Confirm adding" (the new files follow the German), and `verb_name_is` has no gender ("ist ein", "è un",
  "es un", "est un")
- for the developer to check: the reverse of "is" in Chinese is 包括 ("includes"), which reads better than a literal
  "are"; the Italian agent once wrote a read-only note to the scratchpad with a shell redirection

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/main/resources/translations/ar.yaml` (new) | — | 2381 key paths like `de.yaml`, no placeholder or tag difference, 15 values left as names and codes | follow-up of 2026-12-10 |
| `src/main/resources/config.yaml` (`pinned views`) | — | `ar` in the languages of each pinned view that lists `zh`, with its Arabic name and tooltip (the NPP vote by `nnp`, "محطة نووية سويسرية جديدة" without the latin CH) | the texts of a pinned view are in `config.yaml`; a new word `ar` of the seed |
| `shared/enum/languages.php` (`US_ENGLISH`, `US_ENGLISH_LOCAL_NAME`), `unit_ui/base_ui_tests.php`, `unit/coding_rule_tests.php`, `unit_read/system_views_read_tests.php` (comment) | Arabic as the language without a translation file | US English | every major language has a translation file now; `system_views_read_tests::LANGUAGE_US_ENGLISH` is a second const of `en_us` |
| `docs/llm/pending_prio_2.md` | — | "the Arabic pages are written left to right" | no page sets `dir="rtl"` |
| `index_ar.html` (new), the footer of every `index*.html` | Arabic links `/http/view.php?q=ar` | `/index_ar.html` | written by the next run with `AUTO_UPDATE_TEST_FILES` |
| `unit_ui/base_ui_tests.php` ("... but no link to the start view in the language of the page") | no `q=en` in the English start page | no `<a href="/http/view.php?q=en"` | the test run of 2026-12-10 failed: `q=en` is also the start of the US English link `q=en_us`, which the test lists since the change from Arabic |
