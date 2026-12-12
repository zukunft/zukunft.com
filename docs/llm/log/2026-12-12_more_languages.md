# the languages of Wikipedia with at least 50 million speakers, only in the view of all languages (2026-12-12)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and based on wikipedia add more languages but do not yet start with the translation and do not
include the languages in the main languages so that they are not shown in the navbar world menu which contains at the
moment 'English, US English, Deutsch, Italiano, Français, Español, 漢語, العربية, ... more' but the additional languages
should be shown in http://localhost/http/view.php?m=158&q=fr"

### What exists already

- `src/main/resources/db_code_links/languages.csv` has the eight languages; the consistency check of `db_check`
  (`sql_db::db_fill_code_links`, at most once a day and after a setup) adds a new row of the csv to the database, and
  the unit tests read the csv as the dummy language list (`language_list::load_dummy`).
- the world menu of the navbar (`web/types/language_list::select_list_item`) shows every language of the database,
  and so does the list of the view "Language selection" (`start_page_links`, view 158), which the "... more" entry
  opens.
- the footer of the static start pages shows `cfg/language/language_list::major_languages`: every language of the
  database but a regional variant, so a new language would be added to the footer of every start page as well.
- `languages::MAIN_LANGUAGES` (en, de) are the languages with every translation, `languages::DATA_LANGUAGES` (de, it,
  fr, es, zh, ar) the languages of the translated data and of the start pages; the menu shows English, US English and
  exactly the data languages.
- a language without translation file has no start page: `html_base::start_page_url` links it to the start view
  with the language in the url e.g. `/http/view.php?q=hi`, whose texts fall back to the configured language
  (`frontend::ui_language`), so a new language needs no translation to be listed.
- nothing loops over the languages of the database to fetch or to store a name, so a new row starts no translation.

### Decisions of the lead

- the source: the table "Most spoken languages, Ethnologue, 2026" of the English Wikipedia page "List of languages by
  total number of speakers" (read as wikitext on 2026-12-12), every row with at least 50 million speakers (38 rows)
  that is not yet in the database (31) and has an active Wikipedia edition of its own (29); left out: Levantine
  Arabic (58 million) and Sudanese Arabic (54 million), which have no Wikipedia edition
- the fields of a new row:
  - the id in the order of the table, 9 for Hindi to 37 for Bhojpuri, because the view lists the languages by id
  - the name: the name of the English Wikipedia "List of ISO 639 language codes" for a language with a two-letter
    code, else the name of the speaker table e.g. Nigerian Pidgin, Yue Chinese
  - the code id: the ISO 639-1 code, else the ISO 639-3 code of the speaker table e.g. pcm, arz, pnb, yue, wuu, bho;
    Swahili (swh) and Iranian Persian (pes) by the two-letter code of their macrolanguage, sw and fa, which their
    Wikipedia edition uses too
  - the wikimedia code: the subdomain of the Wikipedia edition (Wikimedia site matrix), which differs for Yue
    Chinese (zh-yue) and Bhojpuri (bh)
  - the local name: the name of the language in the site matrix, with the first letter in upper case like the
    existing rows e.g. Italiano, because each name starts a link of a list e.g. Português, Русский
  - the usage: the total number of speakers of the table
  - no description, because a description in the language would be a start of the translation; an empty text and
    not NULL, because the csv load writes NULL as text and the unit test read takes it as the description
- the menu: a new const `languages::MENU_LANGUAGES` (English, US English and `DATA_LANGUAGES`), the languages of the
  world menu of the navbar and of the footer of the start pages; `MAIN_LANGUAGES` is not used, because it names the
  languages with every translation (en, de) and the frontend picks the ui language by it; a language of the database
  that is not listed is shown only in the view of all languages, until its translation has started
- the footer of the start pages follows the menu (`major_languages` only of `MENU_LANGUAGES`), because else every
  start page would get the 29 new links, also without a translation
- the test language: Hindi as `languages::EXTRA` (id 9), a language that the view of all languages lists, but the
  menu not; the consts of the name and the id match the csv row, which `coding_rule_tests` checks

### Follow-up request of 2026-12-12

"add at least all european languages"; the developer has chosen the scope "with own Wikipedia" of three: the table
of the section "List of languages" of the English Wikipedia article "Languages of Europe" lists every language
variety of Europe with an ISO 639 code (174 codes, in two tables, the second for Armenia, Azerbaijan, Cyprus,
Georgia and Turkey); 9 of them are in the database already.

Decisions of the lead:

- added: every language of both tables that has an active Wikipedia edition of the same code, or one that the
  Wikimedia site matrix names with the same English name or autonym (Norman nrm, Zazaki diq), and the national
  languages without an edition (Montenegrin, Livonian): 111 languages
- a row of several languages is split into its codes: Frisian (West, North and Saterland Frisian), Rhaeto-Romance
  (Friulian, Ladin, Romansh), Sorbian (Upper and Lower Sorbian), Mari (Eastern and Western Mari) and Low German (nds,
  wep); a three-letter code with a two-letter one is the language of the two-letter code e.g. lim of li
- the question to the developer named Emilian as a national language without edition, which was a parse mistake (an
  empty cell): the table gives Emilian no national status, so it is left out like Romagnol; the edition eml
  "Emiliàn e rumagnòl" of both matches neither name
- left out, without a Wikipedia edition of their code or name (54): Abaza, Aghul, Akhvakh, Andi, Archi, Bagvalal,
  Batsbi, Bezhta, Botlikh, Chamalal, Cimbrian, Dargwa, Elfdalian, Emilian, Fala, Godoberi, Ingrian, Istriot,
  Istro-Romanian, Judeo-Italian, Juhuri, Kaitag, Karata, Karelian, Khwarshi, Kubachi, Kumyk, Kurmanji, Kven, Laz,
  Westphalian (wep), Ludic, Mainfränkisch, Mari (the macrolanguage chm), Megleno-Romanian, Minderico, Nenets, Nogai,
  Romagnol, Romani, Domari, Rutul, Silesian German, Svan, Swabian German, Tabasaran, Tat, Tindi, Tsez, Upper Saxon,
  Votic, Walser German, Wymysorys, Yenish; some have an edition of a related code e.g. Romani rmy (Vlax Romani),
  Karelian olo (Livvi-Karelian), Kurmanji in the Kurdish ku
- the fields follow the rules of the first request:
  - the name: the ISO 639-1 name, else the name of the table, for a language of a split row the English name of the
    site matrix; Scottish Gaelic instead of the ISO name "Gaelic", which names Irish too
  - the local name: the autonym of the site matrix, for Montenegrin and Livonian the native name of the infobox of
    their article; the first letter in upper case only in the Latin, Greek and Cyrillic script, because e.g. the
    Georgian upper case letters (Mtavruli) are not used for a name
  - the usage: the field means "the number of speakers worldwide", but the table counts the speakers in Europe
    only, e.g. Kazakh 1 million, and the worldwide list of the first request starts at 50 million speakers; so the
    usage is the larger of two numbers:
    - the speakers in Europe of the table: the total, else the native speakers; for a language of both tables the
      sum, because the second table counts other countries (Azerbaijani 0.5 + 9.74 million); for a language of a
      split row the speakers of the infobox of its article, because the table gives one number for the row; for
      Latin 100, the "no more than 100" of the footnote of the table instead of "few"
    - the speakers worldwide of Wikidata (P1098): of the statements without a place qualifier and not for second
      language speakers only, dated 1990 to 2026 or undated, the preferred one, else the latest; this leaves out
      the old numbers e.g. Yiddish 11 million of 1910
    - so e.g. Kazakh 12.9 million, Azerbaijani 23 million; a number of both sources is taken as it is, also if the
      article of the language names another e.g. Moksha 2,025
  - the order: by the usage, ids 38 (Polish) to 148 (Latin)

### Follow-up request of 2026-12-12 (the diff of the ui_config fixture)

"does this need to be fixed?" about the error "ui_config API GET" of the test run, whose diff names eleven lists of
the body ("pos 18" to "pos 28"), and then "yes, add it to pending_prio_2.md".

- no fix of the code: the api answer has the 148 languages of the database, the expected file
  `api/ui_config/ui_config.json` still had the eight committed ones, because the 29 languages of the first request
  had not reached it yet; the failed compare has written the answer to the file with the auto update flag, and the
  file differs from the committed one only by the 140 added languages, whose ids and names are the rows of
  `languages.csv`
- the diff names eleven lists, because `library::array_diff_msg` sorts the lists of the body before the compare and
  PHP sorts arrays first by their number of entries: the languages move from the place 18 (8 entries) to the place 28
  (148 entries), so each list in between is compared with its neighbour; only "pos 28" (Erzya, id 125, and 23 more) is
  about the languages
- the misleading message is a gap of the test tools: recorded in `pending_prio_2.md`, not fixed now

### Follow-up request of 2026-12-12 (the review of the uncommitted changes)

"fix the issues 2 to 7" of the review; of this feature:

- issue 2: the test run has written `api/type_lists/type_lists.json` with the 148 languages, but without any `usage`
  or `ref_text` (414 fields of the committed file), because `test_api::assert_api_compare` removes the fields that
  only the frontend gets (`json_fields::UNIDIRECTIONAL`) from the answer before the auto update writes it; the file
  is also the type list cache of the ui tests (`test_files::TYPE_LISTS_CACHE`), whose formulas now miss the ref text
- issue 4: the test of the major languages uses `assert_true(array_key_exists(...))` and
  `assert_false(array_key_exists(...))` instead of `assert_key_exists` and `assert_key_not_exists`
- issue 5: the wish of the developer in `pending_prio_2.md` ("### the view of all languages") has two typos, is
  longer than 120 chars and names the order by the number of speakers as the one of now, but the list is sorted by
  the id, which follows the speakers only from the id 9 on (the review named the ids 38 to 148, but only the first
  eight languages are not in the order of their speakers)
- issue 7: the generated `docs/code_object_name_exceptions.md` names `$ui_extra` too, which no log names; the four
  frontend language lists of `language_tests` have four names

Decisions of the lead:

- `assert_api_compare` writes the answer without the volatile fields, but with the fields that only the frontend
  gets; only the compare leaves them out, as before
- the committed `type_lists.json` is not changed by the llm: the compare of the next run ignores the missing fields,
  so the developer restores the file of the last commit before the next run, which the api test then writes again
  with the 148 languages and their usage, because the eight languages of the committed file differ
- tests first in `lib_tests`: the type list cache of the ui tests has the usage of a language and the ref text of a
  formula, and the compare of an api answer leaves the usage out (negative); `lib_tests` switched on
- each block of `language_tests` that needs a frontend language list builds it as `$ui_lst`, also the block of the
  code ids, which read the list of the first block, so that the generated file names `$lst` and `$ui_lst` again
- the wish of the developer is kept with its content: the typos corrected, wrapped and the order of now named

### Follow-up request of 2026-12-12 (the errors of the type list cache)

"does this need to be fixed?" with the two errors of the next run: "the type list cache of the ui tests has the usage
of a language" (actual: no key `usage`) and "... and the ref text of a formula" (actual: no key `ref_text`)

- the two positive tests of issue 2 find what they were written for: the file without the fields only to the
  frontend; no code is changed
- the file has been committed with the 148 languages and without `usage` and `ref_text` in `ad85e9035`, so the file of
  the last commit is the wrong one; the last commit with both fields is `40b42ca62` (eight languages)
- the developer restores the file of `40b42ca62` before the next run with the auto update flag; the api test then
  finds the eight instead of the 148 languages and writes the file with the fields only to the frontend (fixed
  `test_api::assert_api_compare`); in this one run the ui tests that read the cache at the start have the eight
  languages, so a snapshot changed by this run is restored or written again by a second run
- result of the run after the restore: the file is the one of `ad85e9035` plus 518 `usage` and 35 `ref_text`
  fields; the error "language_select view" of this run (expected eight, actual 148 languages) is the side effect
  above: a ui test with the eight languages of the cache wrote the snapshot `158_language_select.html` and a later
  test with the languages of the database wrote it back, so the snapshot is again the one of the last commit

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the 29 languages | `src/main/resources/db_code_links/languages.csv` | after the next consistency check or reset the database has 37 languages, e.g. Hindi in the view of all languages |
| 2 | the menu and the footer only of the menu languages | `src/main/php/shared/enum/languages.php` (`MENU_LANGUAGES`, `EXTRA`), `src/main/php/web/types/language_list.php` (`select_list_item`), `src/main/php/cfg/language/language_list.php` (`major_languages`) | the navbar menu and the footer show the same eight resp. seven languages as before |
| 3 | the tests (written first) | `src/test/php/create/test_languages.php` (`extra`, `list_with_extra`), `src/test/php/unit/language_tests.php` (the menu, the view of all languages and the major languages of the dummy list of `languages.csv`) | the menu shows German, but not Hindi; the view of all languages shows Hindi; Arabic, but not Hindi is a major language of the footer |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `docs/llm/pending_prio_2.md` ("### the view of all languages") | the eight languages fit on one page | the 37 languages are more than the 20 of the more version | the gap of the paging is open now |
| the snapshots of the view of all languages (`views_by_id/search/158_language_select.html`, `object_pages/all_component_types.html`) | eight languages | 37 languages | written by the next test run with the auto update flag |
| the api fixtures of the type lists e.g. the types cache of the test resources | eight languages | 37 languages | generated from the languages of the csv or the database by the test run |
| the snapshots with the navbar e.g. `object_pages/word.html` | — | unchanged | the menu shows the same languages |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/main/resources/db_code_links/languages.csv` | 37 languages | 148 languages: the 111 languages of Europe with ids 38 to 148 | follow-up: all European languages |
| `docs/llm/pending_prio_2.md` ("### the view of all languages") | the 37 languages | the 148 languages | follow-up: the paging of the view is needed more |
| the snapshots of the view of all languages and the api fixtures of the type lists (see the changes that the expected changes might cause) | 37 languages | 148 languages | follow-up: written by the next test run with the auto update flag; the menu and the footer stay unchanged |
| `src/test/resources/api/ui_config/ui_config.json` | the eight committed languages | 148 languages | follow-up: written by the test run with the auto update flag; the 29 languages of the first request had not reached the file, so both requests change it in one run |
| `docs/llm/pending_prio_2.md` (new "## the diff of a test names the neighbours of a grown list") | — | the gap of the misleading diff message | follow-up: the diff of the ui_config fixture named eleven lists for one grown list |
| `src/test/resources/api/type_lists/type_lists.json` | the eight committed languages with `usage`, the formulas with `ref_text` | 148 languages, but no `usage` and no `ref_text` | written by the test run with the auto update flag; follow-up review issue 2: restored by the developer and written again by the next run |
| `src/test/php/utils/test_api.php` (`assert_api_compare`) | the answer written to the expected and the actual file without the fields only to the frontend | the answer written with them, the compare without them | follow-up review issue 2 |
| `src/test/php/unit/lib_tests.php` (json remove volatile fields) | — | the type list cache of the ui tests has the usage and the ref text, the compare leaves the usage out | follow-up review issue 2, tests first |
| `src/test/php/unit_write/a_selected_test.php` | `lib_tests` switched off | switched on | follow-up review issue 2 |
| `src/test/php/unit/language_tests.php` (the major languages and the frontend lists) | `assert_true` / `assert_false` of `array_key_exists`, the lists `$ui_no_local`, `$ui_rev`, `$ui_extra`, the code ids of the list of the first block | `assert_key_exists` / `assert_key_not_exists`, each list `$ui_lst` built in its block, also for the code ids | follow-up review issues 4 and 7 |
| `docs/code_object_name_exceptions.md` | `language_list: $lst, $ui_lst` | `$lst, $ui_extra, $ui_lst, $ui_no_local, $ui_rev`, after the next run again `$lst, $ui_lst` | regenerated by the test run; follow-up review issue 7 |
| `docs/llm/pending_prio_2.md` ("### the view of all languages") | the wish of the developer with typos in one line | corrected and wrapped, with the order of now | follow-up review issue 5 |

### Lessons learned

- follow-up: an advice to restore a file "of the last commit" names the commit, because the developer may commit the
  wrong file before the next run; here the last commit had the file without the fields

- follow-up: read the definition of a field (`language::FLD_USAGE_COM` "the number of speakers worldwide") before
  choosing the source of its values; the first rows used the speakers in Europe of the table, which were
  regenerated with the larger number of Wikidata before the csv was changed
- follow-up: check a parsed cell against the raw row before naming it in a question to the developer; an empty
  cell of Emilian was read as a national status
- follow-up: before reading each position of a long diff, compare the number of entries of each list of the actual
  and the expected message; one grown list explains the diff of many positions
- follow-up: a fixture written by the auto update is compared with the committed one field by field, not only by
  the change of the test, because the writer may lose fields that the compare ignores
