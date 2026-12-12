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

### Lessons learned

- follow-up: read the definition of a field (`language::FLD_USAGE_COM` "the number of speakers worldwide") before
  choosing the source of its values; the first rows used the speakers in Europe of the table, which were
  regenerated with the larger number of Wikidata before the csv was changed
- follow-up: check a parsed cell against the raw row before naming it in a question to the developer; an empty
  cell of Emilian was read as a national status
- follow-up: before reading each position of a long diff, compare the number of entries of each list of the actual
  and the expected message; one grown list explains the diff of many positions
