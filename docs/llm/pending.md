# pending - list of planned llm prompts with prio 1

## language

### import sample

make here a plan how to add other languages. this should include

allow in import json files to import a translation for where a name is used a translation section like this

```json
"words": [
    {
        "name": "problem",
        "description": "A problem is ...",
        "translations": {
            "de": {
                "name": "Problem",
                "description": "Ein Problem ist ..."
            },
            "fr": {
                "name": "problème",
                "description": "Un problème est ..."
            }
        }
    }
]
```

where 'translations' is the json field name and 'de' is the code_id as saved in the table languages

add the translations to src/main/resources/messages/solution_prio.json

add how translations can be imported to json_structure.md

import the translation and save it to user_words. define how the standard translation should be saved.
If possible without a user or a default user or the owner of the related object.

add the translations to the read queries but only if needed, so probably almost all sql statements will be dublicated with an '*_lan' extentions.
So additional to src/test/resources/db/word/word_by_id.sql there will be a word_by_id_lan.sql file which loads the word in a given language

apply the translation to all objects that have language specific fields

add the translations to the export and check where changes due to translations might be useful
e.g. test if the Calculator Editor can be used with translated data including write tests of translation changes

and finally show the translated page if the url has something link =de

if done remove this prompt from pending.md

### review of the language prompt (2026-12-05)

findings of the review of the prompt above against the code; the plan below is built on them

1. "json_structure.md" is `docs/llm/json_structure.md` (the import rules); `docs/json_structure.md` is the json of the
   calculator editor, which gets the translations only with the phrase data (task "language 8")
2. the existing reads do not filter the language: `sql_creator::set_user_join` joins `user_words u ON s.word_id =
   u.word_id AND u.user_id = $1`, and so do the db views `user_phrases`, `user_prime_phrases`, `user_terms` and
   `user_prime_terms`; the first translation row of a user would give a second row to every load of that object, so
   the existing reads must read the default language first (task "language 1"); this changes 122 sql fixtures
   (41 `user_words`, 52 `user_triples`, 36 `user_views`, postgres and mysql)
3. no code is duplicated for the `*_lan` statements: the user join is built in one place
   (`sql_creator::set_user_join`), so one language switch of the sql creator builds every `*_lan` statement; only the
   fixtures are added, one per statement that a translated page uses, and the English statements keep their names
4. not every field of a user row is language specific: `excluded`, `phrase_type_id`, `view_id`, `share_type_id`,
   `protect_id`, `usage` and `impact` must be the same in every language, so a row of another language carries only
   the text fields (name, plural, description) and the other fields stay null and are read from the default language
5. the change log has no language: `changes` names table, field, row and user, so a German name change could not be
   told from an English one (top rule 4); `changes` needs a `language_id` (null = the default language)
6. the uniqueness of a name holds per language: a translated name must be unique within the terms (word, triple,
   formula, verb) of its language, so the import and the save check it in the language of the name
7. only `user_words`, `user_triples` and `user_views` have `language_id` in their primary key; the texts of
   `user_formulas`, `user_sources`, `user_components`, `user_groups`, `user_refs`, `user_formula_links`,
   `user_view_relations` and `user_term_views` have no language yet, and the verbs have no user table at all; the
   generated name of a triple (`<from> <verb> <to>`) needs the translated verb
8. the url var exists: `?q=de` (`url_var::LANGUAGE`, the code id); `frontend.php` reads it only for the page cache
   key and the api parameter `rest_ctrl::LANGUAGE` is unused, so no load knows the language of the request yet
9. adding translations to `solution_prio.json` adds no object, so no id shifts; the generated export baselines of
   that file change
10. the prompt is larger than one commit: a `###` task of this file is one commit with one error free `test/test.php`,
    so the plan is split into the tasks below; each gets its own log file in `docs/llm/log/` when it is started

#### the standard translation

a sandbox object has the standard in its own table (`words`) and the deviation of a user in the user table
(`user_words`); the standard of another language needs a place too. Options:

- A (recommended): the row of the **owner** of the object in the user table (`user_words` with `user_id` =
  `words.user_id` and the language) is the standard translation; no new table and no artificial user, the same
  principle as for the default language (the owner's version is the standard); the import of the seed (system user)
  and of a use case (its owner) writes the standard; a change of the owner (`sandbox::take_ownership`) moves the
  translation rows of the old owner to the new owner
- B: a translation user (a new user `code_id`) whose rows are the standard; needs no owner join, but an artificial
  user that owns texts it has not written, and the uniqueness of a standard name can only be checked in the code
- C: a standard translation table per object (`word_translations`, ...); a unique index on language and name is
  possible, but one new table per object with texts, and the prompt asks for `user_words`

#### Questions to the developer

1. the standard translation: A (owner row, recommended), B or C? -> A (owner row)
2. the language of the request: a field of the user message set at the entry point next to `$msg->usr`
   (recommended, because every load already gets `$msg`) or a new parameter of the load functions? -> yes field of user message
3. `changes.language_id` (null = default language) for the log of a translation: ok? (a new db field goes into the
   setup sql and `db_upgrade_0_0_4`, without a version raise) -> yes a new field but still without db_upgrade process, because there is now prod version yet
4. `solution_prio.json`: translate all 185 words and 194 triples into German, or a sample (e.g. the words of the
   first problem) first? -> translate all 185 words and 194 triples, no sample
5. the verbs: a table `verb_translations` (verb_id, language_id and the name fields, imported from `translations`
   in `verbs.json`) or the ui translation files `translations/de.yaml` keyed by the verb code_id? A verb without code
   id cannot use the yaml, so the table is recommended -> a ui translation because thw few verbs anyway needs program code
6. a name without translation is shown in English: mark it (e.g. a grey superscript like the value quality mark) or
   show it plain? show it plain, but create a warning log entry once so that the missing translation can be listed and be fixed

### language agents: the tasks in four waves of parallel agents

the nine tasks below cannot be done by several agents at once in one go: tasks 2, 3 and 5 build on each other and
change the same files (`sql_creator.php`, `sandbox.php`, `sandbox_named.php`), and only the developer runs the tests,
so the result of a wave is checked before the next wave builds on it; the plan therefore runs in four waves; the
agents of one wave work in parallel on separate files, and each wave ends with a test gate of the developer and one
commit

#### brief for every agent (copy it into each agent prompt)

- read the section `## language` of `docs/llm/pending.md` (the prompt, the findings, the standard translation and the
  answers after `->`) and `docs/llm/coding.md`; your task is only the named bullets of the named task section
- change only the files you own (table below); the shared files `shared/enum/messages.php`,
  `shared/json_fields.php`, `translations/en.yaml` and `translations/de.yaml` you only append to, each edit after a
  fresh read, because the other agents of the wave append there too; a change needed in any other file of another
  agent or outside your list: stop and report it, never edit it
- every change with the Edit or Write tool, never with sed or a python rewrite; `php8.4 -l <file>` is allowed as a
  syntax check
- never run a `/test/*` script, never set `AUTO_UPDATE_TEST_FILES`, never hand-edit a generated file (sql and api
  fixtures, html snapshots, `list.csv`, `docs/code_*`), never commit; write the tests first, the developer runs them
- write the log `docs/llm/log/<date>_language_<agent>.md`: what is done, what is open, every changed file
- the final report names the changed files, the new `msg_id`s and what the developer must run or review

#### wave 1: four agents, no dependency between them

| agent | task bullets | owns |
| --- | --- | --- |
| L1a default language reads | task 1, all bullets | `cfg/db/sql_creator.php`, the user row checks in `cfg/sandbox/sandbox.php`, the views in the postgres and mysql setup sql, the unit tests of the sql builders |
| L1b duplicate json keys | task 3, the bullet "`json_decode` silently keeps the last of two equal keys" | a new helper class for the raw text scan, `src/test/php/utils/json_validation.php`, `cfg/import/import_file.php` |
| L1c language of the request | task 2, the bullet "the language of the request on `$msg`"; task 9, the bullets on `rest_call` and `$mtr` | `cfg/user/user_message.php`, the api entry point that creates the request message, `web/html/rest_call.php`, the `Translator` creation in `web/frontend.php` and `cfg/application.php` |
| L1d verb names | task 6, the bullet on the verb names, only the yaml data | the verb block of `translations/en.yaml` and `translations/de.yaml` |

gate 1: the developer sets `AUTO_UPDATE_TEST_FILES`, runs `/test/reset_db.php` and `/test/test.php`, reviews the 122
rewritten sql fixtures and the duplicate key report of all resource files (an existing duplicate is fixed as its own
task before wave 2), then commits

wave 1 result (2026-12-07, logs `docs/llm/log/2026-12-07_language_L1a.md` to `_L1d.md`): all four agents done, not
yet tested; added after the agents: the phrase and term view generator `combine_named::sql_create_view` writes the
same default language condition as the setup sql (else `db_setup_tests` fails), the duplicate key check also for an
upload (`import::put_upload`, via `json_key_scan::has_unique_keys`) and the registration of `json_key_scan_tests`;
the open points that the later waves take over:

- L2a: the legacy `sql_db` builders with their own user join without the language, `verb_list::load_by_linked_phrases_sql`
  (`user_triples`) and `word::view_sql` (counts `user_words`), and the unused `phrase::sql_list`; decide whether a
  translation counts as a change of the object for `load_sql_changer`, `load_sql_not_changed`,
  `load_sql_of_users_that_changed` (and `_by_ids`), `sql_creator::count_sql` and `user_list_by_count_*`; the user row
  update `sql_update` with `USER` still updates the rows of all languages, so the save of a translation adds the
  language
- L2a: an end to end write test of `import_file::json_file` with a duplicate key file in
  `src/test/resources/import/inconsistency_tests/`
- L3a: `api/json/index.php` creates a new `user_message` for the export without the language: copy `lan_id`
- L3c: `group::load_sql_user_changes` builds its own statement and needs `$sc->add_where_default_language()` once
  `user_groups` has the language key
- L4c: the page links do not carry `q` yet (`html_base::ref` adds only `u`), so a click on a German page leads to an
  English one; the human url form `language=de` is not read, because `frontend::url_language` reads the raw url
  before `url_mapper`; the frontend shows no own message for an unknown `q`; the TODO in `http/view.php:84` is done
  by `frontend::open_db` and can be removed
- for the developer to decide: the German verb texts at the end of `de.yaml` (unsure: `can_be`/`can_have`/`can_use`/
  `can_cause` with "möglicherweise", `has` "hat ein" and `is a` "ist ein" without the gender, `to` "bis", `issue`
  "emittiert", `must_be_one_of`, `by_parts`, `measure_type`, `term_jump`, `term_needed` and the reverses of
  `expected_from`, `lowers_barrier`, `on`, `can_be_made_of`, `can_be_packed_in`); whether `IMPORT_STEP_SKIPPED` is
  wanted after the duplicate key message; the language set centrally in `application::start_api` and the
  `instanceof` guard in `frontend::start`

#### wave 2: two agents

| agent | task bullets | owns |
| --- | --- | --- |
| L2a word in a language | task 2 (without the `$msg` bullet of L1c) and task 3 (without the bullet of L1b); one agent, because task 3 checks the unique name with the load of task 2 and both change the same files | `cfg/db/sql_creator.php`, `cfg/sandbox/sandbox.php`, `cfg/sandbox/sandbox_named.php`, `cfg/sandbox/sandbox_multi.php` (`take_ownership`), `cfg/word/word.php`, the word, phrase and term list loads, the new `cfg/language/translation.php` and `translation_list.php`, `cfg/log/change.php` and the change log, `changes.language_id` in the setup sql, `docs/llm/json_structure.md`, the tests |
| L2b German data of the words | task 4 for the 186 words | `src/main/resources/messages/solution_prio.json` only |

L2b translates all words (question 4); its file is valid only together with the mapper of L2a, so both are checked
by the same gate; the 194 triples follow in wave 3 (L3d), because a triple is a `sandbox_link_named`, not a
`sandbox_named`, so its translations are read only after L3b

gate 2: the developer runs `/test/reset_db.php` and `/test/test.php` (with `AUTO_UPDATE_TEST_FILES` for the new `_lan`
fixtures and the export baselines of `solution_prio.json`), reviews and commits

wave 2 result (2026-12-07, logs `docs/llm/log/2026-12-07_language_L2a.md` and `_L2b.md`): both agents done, not yet
tested; L2a also deletes the translation rows with their log when the standard row of a word, triple or view is
deleted, and runs every import in the default language (`import::import_message`); L2b translated 183 of 186 words
(`global`, `marginal`, `m` skipped as identical); decided by L2a: a translation is no change of the object, so the
changer, not changed, changed by and count reads use the default language only, but `user_list_by_count_*` counts
all rows, because a translation is the work of the user; the open points that the later waves take over:

- L3b: the triple and view loads ask for the language (`add_language()`, like `sandbox::load_sql_usr_num` and
  `word_list::load_sql`)
- L4a: `word::view_sql` counts `user_words` of every language; its count join is built in `sql_db.php`
  (`set_join_usr_count_fields`), so either `sql_db` adds the default language or the function moves to the sql
  creator; the non-log delete of a standard row (`sql_delete` without `LOG`) does not remove the translation rows
- L4a: the uniqueness of a translated name is checked within words only, and an English name of a word without
  translation counts as a name of the language (e.g. the German "Tonne" of `tonne` and the English word "Tonne" of
  the ABB XBRL test file); decide whether the fallback name takes part in the check
- L4a: the change log language is read only from `changes`, because `changes_norm` and `changes_big` have no
  `language_id`; `take_ownership` logs the move with the new owner as the changing user, not the requesting admin;
  no db test yet for the missing translation warning
- L4a: the `_lan` statements repeat the `?` placeholder for the user and the language in mysql, like the existing
  `TEXT_USR` where; a positional mysql execute cannot bind that
- L4a: `word_list_by_names_lan` selects with `WHERE s.word_name IN (...)`, so a list load by names in a language
  finds only the names of the default language; the single load `word_by_name_lan` already searches the
  translated names first (`lu`, then `lo`, then `u`, then `s`), and the list load should do the same
- L4a: the `*_translated` flag is per row since gate 2 (a row of the language exists for the user or the owner),
  so `word_name_translated`, `plural_translated` and `description_translated` carry the same expression; one flag
  per row is enough
- L4a: the change log of an object shows the change of a translation like a change of the object, e.g. the word page of
  the workflow `wikidata_refresh_wf45` lists `added user description "der körperliche und geistige Zustand…"` without
  the language; decided by L2a, a translation is no change of the object, so the change log list of an object either
  leaves the translations out or names their language (`changes.language_id`)
- L4b: a save from a page with `q=de` (e.g. an api put) still writes the request language into the default row; the
  edited German name must be saved as the translation
- for the developer to decide: ß (L2b, `solution_prio.json`) or the Swiss ss (L1d, `de.yaml`) for all German texts;
  whether a German name must also differ from the English name of another word (L2b followed this stricter rule,
  e.g. `trillion` → "Billion (Skalierung)", `pre` → "vorab") or only within German (finding 6); the word `mayor` is
  probably a misspelling of "major" (`mayor column (system)`); the German word names L2b was unsure about (log)

gate 2 fix (2026-12-08), not caused by the language changes: the start page snapshot
`views_by_id/start_page/1_start_page_details.html` lost the 13 tooltips of the potential loss in about every second
test run, because a slow api call could send a status line behind its json answer: `application::end_api` writes the
`system_times` rows of a slow request after the answer, each of these database calls switches the time category, and
`api_status::send` sent the next due status line; the frontend strips the status lines only before the answer
(`rest_call::status_split`), so `json_decode` failed and `controller::check_api_msg(null)` dropped the world GDP values
without a message; reproduced with 22 parallel fresh `valueList` calls, of which 3 ended with `{"api_status":...}`

- fixed: `controller::send_answer` ends the status lines before it sends the answer (`get_response`, `curl_response`
  and the csv and xml export of `api/json`), and `rest_call::json_of_answer` tells the user `API_ANSWER_UNREADABLE`
  instead of dropping the answer; tests in `base_ui_tests` next to the status line tests
- fixed: the formula pages have called the api `formulaLinkList` since 2025-11, which did not exist, so the 404 page was
  dropped silently; reported as an error, it stopped the save of the same request (`db_object::update` hands the
  request message to the backend save), so the formula workflows wf15, wf16 and wf37 to wf40 stayed on the confirm
  view; now `api/formulaLinkList` answers with `formula_link_list::load_by_frm_id` and the readable links
  (`sandbox_link_list::filter_readable_by`, api test `formula_link_list_by_formula`), and an answer that cannot be
  read is a warning, which never stops an action
- open: the five copies of `filter_readable_by` (`sandbox_list_named`, `sandbox_link_list`, `ref_list`,
  `figure_list`, `sandbox_value_list`) could be one function of `sandbox_list` with a `static` return type
- open: `ListBase::set_from_json` and `combine_object::set_from_json` pass an answer that cannot be read as null to
  `api_mapper(array)`, which is a php fatal instead of a message; `phrase_data::load_from_walk` reports an answer that
  cannot be read as `API_MESSAGE_EMPTY` ("has not returned any response"); `api/config` with the debug time report
  echoes the report behind the json answer
- open, cause not found: after each `test/test_part.php` run of 2026-12-08 (12:04 and 12:17) the start page lost the
  ", ..." of the 13 cells of the effect column (e.g. "GDP per capita change" linked to its own page `m=4&id=1312`
  instead of the row page `m=2&id=-1578` with ", ..."), for every visitor and every url until about 12:23, and was
  complete again from 12:25 without any change (four renders); a broken render takes another api path: the first
  `valueList` of the 15 problems in `ui_list::add_start_page_cache` returns its full answer, but the phrase list loaded
  next (`phraseList?il=406,...`) has only the phrases of the results, so `$dto->val_lst` holds no usable value, the
  table finds no value in `value_related_list` and falls back to `child_values` (a second `valueList` with 28 ids),
  whose values set no `phr_cells_more`; ruled out: an unreadable answer (no `API_ANSWER_UNREADABLE`, the fresh answers
  decode to `phrases` and `values`), the type lists, the url (`dlp`, `nc`, `q`), a new guest user, a job and a new
  query plan (`pg_stat_user_tables`); the self-healing points to a time limit, e.g. the cache age `CACHE_TIME`;
  next step: render the start page with a debug level within 15 minutes after a `test_part` run

#### wave 3: four agents

| agent | task bullets | owns |
| --- | --- | --- |
| L3a export | task 5; the wave 1 point on `api/json/index.php` (decided by L3a: the export runs in the default language, set explicitly, because since wave 2 a load in another language returns the translated names and every import runs in the default language, so an export in the language of the request would break the round trip) | in `cfg/sandbox/sandbox_named.php` only `export_json` and new helpers placed directly after it, `export_json` of `cfg/word/word.php`, the export functions appended to `cfg/language/translation.php` and `translation_list.php`, `api/json/index.php`, `openapi/zukunft_com_api.yaml`, the round trip test (`unit_write/export_write_tests.php`, a new hand written input file in `src/test/resources/`) |
| L3b triples and views | task 6, the load, import and save of tasks 2 and 3 for `triple` and `view`, the verb name lookup from the yaml of L1d and the generated triple name in a language; the wave 2 point: the triple and view loads ask for the language (`add_language()`) | `cfg/sandbox/sandbox.php`, `cfg/sandbox/sandbox_named.php` (all but `export_json`), `cfg/sandbox/sandbox_link_named.php`, `cfg/db/sql_creator.php`, `cfg/word/triple.php`, `triple_list.php`, `cfg/verb/verb.php`, `verb_list.php`, `cfg/view/view.php`, `view_list.php`, `src/test/php/utils/json_validation.php` (only if the triple translations need it), the tests `unit/triple_tests.php`, `triple_list_tests.php`, `view_tests.php`, `view_list_tests.php`, `verb_tests.php`, `unit_write/triple_write_tests.php`, `view_write_tests.php` |
| L3c user tables of the other objects | task 7, the first bullet: `language_id` in the key of the other user tables and the default language reads of task 1 for them; the wave 1 point: `group::load_sql_user_changes` | the postgres and mysql setup sql (these tables only), the field lists of `formula`, `source`, `component`, `group`, `ref`, `formula_link`, `view_relation` and `term_view` (`formula_db.php`, `source_db.php`, `component_db.php`, `group_db.php`, `ref_db.php`, `view_relation_db.php`, else the class itself: `formula_link.php`, `term_view.php`), `cfg/group/group.php`, `cfg/sandbox/sandbox_multi.php`, the unit tests of their sql builders (`formula_tests`, `source_tests`, `component_tests`, `group_tests`, `ref_tests`, `formula_link_tests`, `term_view_tests`, `component_link_tests`) |
| L3d German data of the triples | task 4 for the 194 triples: a translated `name` only for the 115 triples with an explicit name (the generated name of the others is built from the translated from, verb and to), and the description | `src/main/resources/messages/solution_prio.json` only |

ownership adjusted at the start of wave 3 (2026-12-08): the translation code of wave 2 is in `sandbox_named`, but
`triple` extends `sandbox_link_named` and the link objects of wave 4 (`formula_link`, `view_relation`, `term_view`,
`ref`) extend `sandbox_link`; so L3b moves the generic translation functions from `sandbox_named` up into `sandbox`
(the common parent, which already holds `$lan_id`, `is_translation()` and `sql_common`), without a copy and without a
trait (the project has none); `sandbox_named.php` is shared by L3a (`export_json`) and L3b (the rest), each edit
after a fresh read. Shared and append-only in this wave, as `messages.php`, `json_fields.php` and the two yaml files:
`src/test/php/const/files.php`, `docs/llm/json_structure.md`, `unit/sql_tests.php`, `unit/language_tests.php`,
`unit/all_unit_tests.php`. L3c reports (never edits) a change needed in `sandbox.php` or `sql_creator.php`, e.g. a
generic `has_language_key` path such as `sql_delete_translations` that does not fit a link object without a name

gate 3: as gate 1 (the sql fixtures of the other objects change), then commit

wave 3 result (2026-12-08, logs `docs/llm/log/2026-12-08_language_L3a.md` to `_L3d.md`): all four agents done, not
yet tested; L3b moved the translation code up to `sandbox` (`is_translatable()`: translation fields and the language
key, which also guards the translation delete of the link objects); L3a's export opts out for the phrase data
(`export_type::EXCL_TRANSLATIONS`, task 8 decides the phrase data in a language) and exports a word whose only
setting is a translation; L3d translated 116 of 194 triples (113 names, 107 descriptions); added by the coordinator:
the default language in the legacy user join `sql_db::set_user_join` (it is used by the legacy reads of words,
triples, phrases and terms too, which could return a second row per translated word since wave 2), the user id in
`group::id_fvt_lst` (the user row update of a group renamed the row of every user, older than the language plan),
the triple assertion in `sql_tests` turned positive, the legacy sql tests of `sandbox_tests` on
`assert_sql_and_update` (so that their `db/sql_creator/` fixtures are rewritten by the developer's run), and the
language of the change list of an object (the wave 2 point for L4a: the triple page listed the German translation
"15-jährig" as a change of the English name): `change_log_list::load_sql_obj_last` and `load_sql_obj_fld` read only
the changes of the language of the request (`language_id` compared null-safe, null for the default language, one
`_lan` statement for every language), while the cleanup of a test row still reads every language; the open points
that wave 4 takes over:

- L4a: formula, component and ref build `_lan` statements already (`sandbox::load_sql_usr_num`), so a page in German
  logs the missing translation of every formula and component shown until their translations exist
- L4a: the export of triple and view reuses `translation_list::add_seen_by_user` and `export_json`, and
  `sandbox_named::export_translation_list` then moves up to `sandbox`; a triple, formula or source whose only setting
  is a translation needs the `has_cfg` fix of `word`; the export reads the translations once per object, a list
  load would be faster
- L4a: the `save_translations` loops of `word_list`, `triple_list` and `view_list` move to `sandbox_list_named`
- L4a: the generated name of a triple in a language is not stored, so `load_by_name` in a language finds a triple
  only by an explicit translated name; in the triple list a from or to that is itself a triple keeps its default
  name inside the generated name
- L4a: the new `language_id` columns have no comment; a central `language::FLD_ID_USR_COM` for all user tables
- open, not part of the plan: `sandbox_multi::load_sql_of_users_that_changed` selects `excluded`, which the group
  tables do not have (no caller for a group); `test_verbs::verb_part()` passes the name as its code id
  (`verbs::PART_NAME` instead of `verbs::PART`)
- for the developer to decide (L3d): the triples use "Studie" for trial and "Standard-" for default, the words of
  L2b "Versuch" and "Vorgabe"; "zeitgewichtete Punkte" for time points, but the German description of the word `htp`
  says "glückliche Zeitpunkte"; five explicit English triple names repeat their generated name (`EUR per person
  year`, `range bars of potential loss`, `potential gain and initial effort`, `scatter plot of potential gain and
  initial effort`, `numeric descending of potential loss`) and could be removed

gate 3 review hints: the phraseData api fixtures and the use case snapshots with phrase data must not change (else
the opt-out is broken); the delete log fixtures of `ref`, `formula_link`, `term_view` and `view_relation` must not
contain a translation delete; expected: about 150 fixtures of the L3c tables, the new `_lan` and `_by_translations`
fixtures of triple and view, `u.language_id = 1` in the legacy statements, `user_id` in the group user row update,
the export baselines of `solution_prio.json`

#### wave 4: five agents

L4a of the first plan held task 7, the export of triple and view, the formula text and the open points of waves 2 and
3, which is too much for one agent and one review; so it is split into L4a (the objects with texts), L4d (the lists
and the sql statements) and L4e (the formula text), each with the open points of its files

| agent | task bullets | owns |
| --- | --- | --- |
| L4a other objects in a language | task 7, tasks 2, 3 and 5 for `source`, `component`, `ref`, `formula_link`, `view_relation` and `term_view` (a link has only a description); task 5 for `triple` and `view` (`export_translation_list` up to `sandbox`, the `has_cfg` of an object whose only setting is a translation); the wave 2 points: the translated name unique also within the formulas and verbs of the language, the translation rows of a standard row deleted without log, the change log of `take_ownership` with the requesting admin, a db test of the missing translation warning | `cfg/sandbox/sandbox.php`, `sandbox_named.php`, `sandbox_link.php`, `sandbox_link_named.php`, `cfg/language/translation.php`, `translation_list.php`, `cfg/ref/source.php`, `ref.php`, `cfg/component/component.php`, `cfg/view/view.php`, `view_relation.php`, `term_view.php` and `cfg/formula/formula_link.php` (not their field list line of the language), in `cfg/word/triple.php` only `export_json` and `has_cfg`; the tests `unit/source_tests`, `component_tests`, `ref_tests`, `formula_link_tests`, `term_view_tests`, `view_tests`, `unit_read/language_read_tests`, `unit_write/export_write_tests`, `source_write_tests`, `component_write_tests`, `ref_write_tests`, `formula_link_write_tests`, `view_relation_write_tests`, `view_write_tests` |
| L4b calculator editor | task 8; the wave 2 point: a save from a page with `q=de` writes the translation, never the default row | `cfg/export/phrase_data.php`, `export_type.php`, `export_type_list.php`, `cfg/import/update_put.php`, `api/phraseData/`, `api/updatePut/`, `api/controller.php`, the editor scripts in `src/main/resources/script/`, `docs/json_structure.md`; in `sandbox.php` only new functions at the end of the section `translation`; the tests `unit_read/phrase_data_read_tests`, `unit_ui/phrase_data_ui_tests`, `unit_write/update_put_write_tests` |
| L4c page in a language | task 9, the bullets on the caches and the `?q=de` snapshot; the wave 1 points: `q` in the page links, the human url form `language=de`, a message for an unknown `q`, the done TODO in `http/view.php` | `web/html/html_base.php`, `web/frontend.php`, `http/view.php`, `web/helper/url_mapper.php`, `web/component/execute/ui_list.php` (the start page cache), `cfg/helper/db_cache.php`, `cfg/helper/data_object.php`; the tests `unit_ui/use_case_ui_tests`, `language_ui_tests`, `base_ui_tests` |
| L4d lists and sql statements | the wave 2 points: `word::view_sql`, the repeated mysql `?`, `word_list_by_names_lan`, one translated flag per row, the language of `changes_norm` and `changes_big`; the wave 3 points: the `save_translations` loops to `sandbox_list_named`, the generated name of a triple in a language, `language::FLD_ID_USR_COM`; the translations of `group` (a `sandbox_multi`: decide or report); the optional `user_message` of `triple::generate_name` | `cfg/db/sql_creator.php`, `sql_db.php`, `cfg/sandbox/sandbox_list_named.php`, `sandbox_multi.php`, `cfg/word/word.php`, `word_list.php`, `triple_list.php`, in `triple.php` all but `export_json` and `has_cfg`, `cfg/view/view_list.php`, `cfg/verb/`, `cfg/language/language.php`, `cfg/group/`, `cfg/log/`, the postgres and mysql setup sql, the `*_db.php` field lists of the L3c objects and the field list line of the language in `formula_link.php` and `term_view.php`; the tests `unit/word_tests`, `word_list_tests`, `triple_tests`, `triple_list_tests`, `view_list_tests`, `verb_tests`, `group_tests`, `change_log_tests`, `unit_write/word_write_tests`, `word_list_write_tests`, `triple_write_tests`, `group_write_tests` |
| L4e formula text in a language | task 7, the bullet on the formula text: the text shown from the translated names, the parser of a formula typed in a language; the import, save and export of the formula translations (the `has_cfg` of a formula) | `cfg/formula/formula.php`, `formula_map.php`, `formula_db.php` (not the field list line of the language), `formula_list.php`, `expression.php`, `shared/calc/expression.php`, `cfg/phrase/term_list.php`; the tests `unit/formula_tests`, `formula_list_tests`, `expression_tests`, `formula_calc_tests`, `unit_write/formula_write_tests` |

shared and append-only in this wave, each edit after a fresh read: `shared/enum/messages.php`, `shared/json_fields.php`,
`translations/en.yaml` and `de.yaml`, `src/test/php/const/files.php`, `docs/llm/json_structure.md`,
`unit/sql_tests.php`, `unit/language_tests.php`, `unit/all_unit_tests.php` and the other test registries,
`utils/test_base.php` (a new assert only); a file used by two agents (`sandbox.php`, `triple.php`, `formula_link.php`,
`term_view.php`, `formula_db.php`) is changed only in the functions or lines of the table

gate 4: the full test run with re-pin below, then commit and remove the section `## language` from this file; the open
points of the wave 4 result move to `docs/llm/pending_prio_2.md` before the section is removed

wave 4 result (2026-12-09, logs `docs/llm/log/2026-12-09_language_L4a.md` to `_L4e.md`): all five agents done, not yet
tested; decided by the developer during the wave: a load by name in a language finds the default name as the fallback,
and a name that an object has in the language wins over the same default name of another object (`sql_creator::
where_language` with a `NOT EXISTS` sub-select, the same in memory in `sandbox_list_named::get_by_name`); a translated
name equal to the default name of another object is refused (`sandbox::translated_name_is_free`), so a German page
never shows two objects with the same name; in the data only the German "Tonne" of `tonne` equals the English word
"Tonne" of the ABB XBRL file, which is imported later and so not found by that name in German; added by the
coordinator: the source assertion of `sql_tests` turned positive with a component link as the negative

review fixes of the coding rules (2026-12-09, after the wave, before gate 4): `sql::NOT_EXISTS` instead of a const in
`sql_creator`; `language_write_tests` closes the warnings of the test like an admin (`sys_log::save` of the loaded row
with the status closed, fixture `sys_log_update_log_10000000008`) instead of a plain delete without fixture, and checks
that the warning is closed again; for that (decided by the developer) `sys_log` gets its `check`, without which every
`sys_log::save` has reported `MISSING_FUNCTION_OVERWRITE`, and `frontend::action_error_update` (the close of an error
by an admin) loads the row before the save, so that the save no longer writes null to the text, the description and
the update time, and saves with a message of the admin, whose id the change log entry needs; the word or triple by its name in a language is one function
`phrase::load_by_name_in_language` for `triple::load_by_name` and `update_put`; `phrase_data::fixed_names` and
`unique_names` report a loop stopped by `def::MAX_LOOP` like the walk; `phrase_data::loaded_name` and `source_ids`,
`expression::has_verb_list` split long lines; `test_base::assert_null` also takes an object, so the unit tests use
`assert_null`, `assert_key_not_exists` and `assert_text_ends` instead of `assert_true` / `assert_false`

#### gate 4 review hints

- English unchanged: the English html snapshots, the phraseData api fixtures and the use case snapshots must not change
  (only `q` of another language adds a link parameter or a cache key part)
- new: the `_lan`, `_by_translations` and translation insert, update and delete fixtures of source, component, ref,
  formula, formula_link, term_view and view_relation (`*_lan_user`, `component_delete_log_lan_user_description`),
  `formula_list_by_frm_ids_lan`, `source_list_by_ids_lan`, the snapshot `use_cases/start_page_details_de.html`
- changed: every `*_lan` fixture keeps only the flag of the name (`<name>_translated`); every `*_by_name_lan` and
  `*_list_by_names_lan` and `ref_by_ex_key_lan` get the fallback where; `word_view_most_used` gets `AND l.language_id
  = 1`; the `*_create` fixtures of the 11 objects get the comment of the language column; the `*_delete_log` of ref,
  formula_link, term_view and view_relation remove the translations with log
- generated docs: `docs/code_user_message_exceptions.md` shrinks by 18 (the web buffers are `clone_reset` copies now)
- to review in the code: a translatable standard row is always deleted with log (`sandbox::sql_delete` forces `LOG`;
  the only callers without log, result and element, have no translations); the phrase data in a language is a walk in
  the default language plus a rename pass with `phrase_data::FIXED_NAMES`; the save from a German page splits the texts
  into the translation (`update_put::texts_in_language`, also used by `controller::put_json`, which therefore includes
  `update_put.php`); `sandbox_list_named::name_pos_lst` prefers the name of the language; one `save_translations` call
  at the end of `sandbox_list_named::save_block_wise`; `language_write_tests` simulates a second request through
  `$sys->log_msg_lst` and closes its warnings as the admin, so the change log gets a status change of `sys_log` by
  the admin user per run; `sys_log::check` and the load before the save in `frontend::action_error_update` are
  production changes outside the plan (review fixes)
- two producers of one fixture (found in the first run): since the forced `LOG` the delete without log of the unit
  test of each translatable class wrote the same `*_delete_log` fixture as `horizontal_tests` with another test object,
  so source, ref, formula, view, term_view and component flipped with every run; the unit tests no longer create it,
  and the next run writes the version of `horizontal_tests` again, which is the committed one
- the removal of a translation without name (found in the first run, `source_write_tests`): the function got the
  log field as suffix (`*_delete_log_lan_user_description`), but the call used the name without it, so the db
  rejected the call; `sandbox::sql_delete_and_log` calls the function by its own name now, with a unit test in
  `component_tests`; the run rewrites `component_delete_log_lan_user_description*.sql`, which pinned the wrong call
- the description translation write test of a ref failed on `assert(null, null)`, because the test ref has no
  description in the default language; `run_description_translation` compares the default text with `assert_same`,
  which accepts null now; the same for the test triple of `update_put_write_tests` ("... but the English
  description is unchanged")
- the guest user `::1` could not be removed by the cleanup (`sys_log_user_fk`): the German start page of
  `language_ui_tests::run_page_language_pod` is fetched as guest, and `translation::log_missing` wrote its warnings
  with the user of the request; they are written with the system user now, tested in `run_log_missing`; the rows of
  the failed run stay until `test/reset_db.php`
- the same German start page left its warnings open, so the next run without reset found them as leftovers:
  `sys_log_read_tests` (read tests run before the ui tests) did not find the four setup entries on the first page of
  100 open entries; `run_page_language_pod` closes them now like an admin (decided by the developer), found by the
  function `translation::LOG_MISSING_FUNCTION` and by an id above the newest open entry before the fetch, with the
  existing `sys_log_list` load and `sys_log::save`, so without a new statement
- the same error came again in the next run (817 s); to find the source the read test checks now that the page is
  not full (`assert_below`, which got the optional comment of the other asserts) and its error names the function of
  each open entry with its count, and the check of an api answer that should contain a file names the parts of the
  file that the answer does not have (`library::json_missing`)
- the next run (1455 s) named the source: 99 open warnings of `translation->log_missing` and one `user_login_failed`;
  besides the German start page other loads in German leave their warnings open, e.g. the German loads of the write
  tests (`word_write_tests`, `triple_write_tests`, `formula_write_tests`, `view_write_tests`,
  `word_list_write_tests`, `update_put_write_tests`) and `phrase_data_read_tests`; so the warnings are now closed
  once for the whole run: `test_cleanup::set_log_start` remembers the newest open entry at the start of the run
  (`all_tests`, `a_selected_test`) and again after the db recreate, and `test_cleanup::cleanup` closes every
  `log_missing` warning above it; the helpers of `language_ui_tests` moved to `test_cleanup`, the German page test
  still closes its own warnings and asserts that, also for a run of selected tests; the warnings that are open now
  are older than the start of the next run, so the next run without `test/reset_db.php` reports this error once
  more
- the error came twice more (977 s, 1060 s): the close at the end of the write tests helps only a run that gets
  there; the German phrase data of `phrase_data_read_tests::run_language` (read tests, after `sys_log_read_tests`)
  writes its warnings before the db recreate, so a run that stops before the recreate (stopped by hand or more errors
  than `ERROR_LIMIT`) leaves them to the next run, and as a warning is written only once per open text, no later run
  writes them again inside its own window; `run_language` closes them now itself like the German start page and
  asserts that; the warnings that are open now stay until a run gets to the db recreate or `test/reset_db.php`
- found on the way and fixed (asked by the developer): `library::array_recursive_diff` missed an entry of a list with
  an id when a later entry of the needle was found, because `$haystack_key` was not reset per entry, so
  `json_contains` could be true although an entry was missing; each entry of a list is now found by its own id
  (`array_key_by_id`), an entry without id by its position; the diff lists a missing or changed entry once at its
  position in the needle, so the expected results of "array_recursive_diff - diff expected" and "... - without
  match" in `lib_tests` are changed from the old flattened form; the only api check with "contains" is
  `sys_log_read_tests`, so no other api check can change its result
- `type_lists.json` was rewritten by that run with the leftover test word "System Test Measure Word e.g. CHF"
  (id 3575) in `system_phrases`; not to be committed in this state, the cause of the leftover is still open; the
  next run without `test/reset_db.php` rewrote 15 html snapshots with the word in the phrase selectors (`triple_add`,
  `ref_add`, `component_add`, `component_edit_component_1`, `object_pages/all_component_types` and 11 under
  `use_cases/`), also not to be committed
- suggested first run: `test/reset_db.php` (the setup sql has the new column comments), then `test/test_part.php` with
  `sql_tests`, `language_tests`, the unit tests of word, triple, view, verb, formula, expression, source, component, ref,
  formula_link and term_view, `db_setup_tests`, `language_ui_tests`, `phrase_data_read_tests`, `export_write_tests`,
  `language_write_tests`, `word_list_write_tests`, `triple_write_tests`, `formula_write_tests` and
  `update_put_write_tests`, then the full run below

#### can be deleted after next full test.php

- the sql fixtures without log that no test reads any more since L4a (`assert_sql_delete` builds `*_delete_log` for a
  translatable object): `*_delete.sql` and `*_delete_mysql.sql` of word, triple, formula, source, component, view, ref,
  formula_link and term_view, after the review of the run

#### open points of wave 4 (to `docs/llm/pending_prio_2.md` at gate 4)

- the change log of `take_ownership` names the new owner instead of the requesting admin, also in `set_owner`; the
  sql functions use `_user_id` as the row key and the log user, so a separate log user parameter is needed (L4a)
- a page in German: an empty text does not remove the German text; a new object gets its German texts in the standard
  row; the editor builds the names of new items with English parts ("option", "side result", ...); the source names in
  `refs` stay English; the types cache keeps units, symbols and view names in English until `db_cache` has a language
  column; the page refresh job must take the language from the cache key (L4b, L4c)
- the formula: the latex and its linked terms stay in the default language; the verb forms (plural, reverse) of a term
  list stay in the default language; the formula word is not translated with the formula; `resolved_text` loses the
  spaces between terms after a save in another language; `formula::generate_usr_text` is dead code that converts the
  wrong way (L4e)
- the lists: terms added to a list after it was named in a language (`term_list::load_additional_by_id`) are found
  only by the name in the language; `name_pos_lst_all` does not prefer the name in the language; no production code
  uses `*_list_by_names_lan`, because `sandbox_list_named::load_by_names` must stay in the default language for
  `save_block_wise`; an excluded object still hides the default name of another object in the `NOT EXISTS` check; the
  generated name search of a triple in a language costs up to five reads per candidate split (L4d, L4e)
- `group` has no translations: a proposal is a translation helper class used by `sandbox` and `sandbox_multi`, then
  `json_fields::TRANSLATIONS` in the group mappers and `language_id` in `changes_norm` and `changes_big` (L4d)
- found, older than the plan: the mysql parameter order of `triple_list_by_*` (the user of the phrase joins is added
  after the where parameters) and `sql_db::exe_mysql` binds only one or two parameters; `word::view_sql` binds the
  user id to `s.word_id`; `source_list::load_sql` never calls `set_usr`; `htp` and `HTP` are one name in the case
  insensitive mysql collation (L4d)
- `sys_log::check` rejects nothing, so it has no negative unit test; a check e.g. that an update keeps the text of the
  entry needs a new message id with its translations; the close of an error by an admin has no write test of its own,
  only `language_write_tests::close_log` uses the same save (review fixes)
- for the developer to decide: whether `db_cache_page::api_key` gets a required language parameter (L4c); the names
  `html_base::form_user` and `url_with_user`, which now also add `q` (L4c)

### language 1: the existing reads read the default language

no change of a result; prepares that a user table may hold a row of another language

- `sql_creator::set_user_join`: for a user table with `language::FLD_ID` in its key (`word_db`, `triple_db`,
  `view_db` `FLD_LST_MUST_BUT_USER_CAN_CHANGE`) add `AND u.language_id = ` `languages::DEFAULT_ID`; the same for
  the user joins of `set_join_usr_fields` and the second to fourth join
- the db views `user_phrases`, `user_prime_phrases`, `user_terms`, `user_prime_terms`: `WHERE language_id =` the
  default id, in the postgres and mysql setup sql only; no `db_upgrade_0_0_4` step and no version raise, because
  there is no prod version yet (question 3); the same for every db and json format change of the tasks below
- the user row checks (`sandbox::has_usr_cfg`, `del_usr_cfg_if_not_needed`, `load_sql_user_changes`) read and delete
  the row of the default language only
- tests: one unit test per changed builder that the statement names the language; the write tests unchanged
- the 122 sql fixtures: the LLM never sets `AUTO_UPDATE_TEST_FILES` and never runs a `/test/*` script; the task ends
  with the code change and the list of the changed builders, then the developer sets the flag, runs the tests,
  reviews the rewritten fixtures and reports the result

### language 2: the load of a word in a language

- `sql_creator::set_language(int $lan_id)`: for a language other than the default it adds two joins, the text row of
  the user `ul` (`ul.user_id` = the user, `ul.language_id` = the language) and of the owner `ol` (`ol.user_id =
  s.user_id`, same language), and reads each text field as the first of `ul`, `ol`, `u`, `s` that is set; the other
  fields as today from `u` and `s`; the statement name gets the suffix `_lan` and the language is a parameter, so
  one statement serves every language
- the `_lan` statement also returns per text field whether a row of the language (`ul` or `ol`) was found; a name
  without translation is shown plain in the default language (question 6) and written once as a warning to the
  system log, with the object, its name and the language in the text, so that the missing translations can be
  listed and fixed; "once" holds across requests: no new entry while an open `sys_log` entry with the same text
  exists, because the dedup of `log_msg` (`$sys->log_msg_lst`) holds only within one request
- `word::load_sql_by_id`, `sandbox_named::load_sql_by_name`, the word list loads by ids and by names, the phrase and
  term list loads that a page uses: call `set_language` with the language of the request
- the language of the request on `$msg` (question 2), set from `rest_ctrl::LANGUAGE` at the api entry point
- tests first: the fixtures `word_by_id_lan.sql`, `word_by_name_lan.sql`, ... (postgres and mysql); positive: a
  non-default language builds the `_lan` statement; negative: the default language builds the unchanged statement

### language 3: import and save the translations of a word

- `json_fields::TRANSLATIONS = 'translations'`; `json_validation` allows it as soon as a mapper reads it
- the format is the sample of the prompt: an object keyed by the language, not a list of objects with a `language`
  field, so that the format itself allows only one translation per language and `json_decode` gives the map
  `code_id => fields` directly; the key is the `code_id` of the language (`de`, `en_us`), the same as the url var `q`
  (`url_var::LANGUAGE`) and `languages::DEFAULT` / `languages::TRANSLATE`, never the `wikimedia_code`, which is not
  unique (`en` and `en_us` both have `en` in `languages.csv`)
- an entry holds only the text fields (`name`, `plural`, `description`, finding 4); any other field is reported
- `json_decode` silently keeps the last of two equal keys, so the json check of the test run reports a duplicate
  language key instead of losing a translation without an error; no such check exists yet and `json_validation`
  sees only the decoded array, which no longer holds the duplicate, so the check scans the raw text of the file
  before `json_decode` (a small tokenizer that tracks the keys of each open object and reports a second equal key
  with the file, the object and the key); the import runs the same check, so a user file with a duplicate language
  key gets a `msg_id` error instead of a lost translation
- a new class `cfg/language/translation.php` (language, name, plural, description) and `translation_list`, a member
  of `sandbox_named`, because every named object can be translated
- `sandbox_named::import_mapper` reads the translations (name, description), `word::import_mapper` the plural; the
  language from the type cache (`$sys->typ_lst->lan`, no db read); an unknown code is a new `msg_id` that names the
  code, the object and the known codes; the default language as a translation is reported as well
- `sandbox::save` saves the translations after the object: one prepared insert, update and delete per field set with
  `sql_type::LOG` and the language in the change log: the new field `changes.language_id` (null = the default
  language) in the postgres and mysql setup sql (question 3); the owner writes the standard row (question 1),
  another user their own row; a row of another user equal to the standard translation is not needed and removed
  like an unneeded user row today, but the row of the owner is never removed by this check, because it is the
  standard itself
- `sandbox::take_ownership` (and `sandbox_multi::take_ownership`) moves the translation rows of the old owner to the
  new owner, so that the standard translation stays the row of the owner; if the new owner has an own row of that
  language, it becomes the standard and the row of the old owner is kept as a normal user row
- the check that a translated name is unique within the terms of its language, with `load_sql_by_name` of task 2
- `docs/llm/json_structure.md`: a section "Translations" in "Words" with the format, the key and who writes the
  standard
- tests first: unit (`import_mapper` with a valid, an unknown and the default code; the insert, update and delete
  fixtures with the language); read (a word imported with `de` is loaded in German, the English load unchanged, the
  own translation of usr2 not seen by usr1); write (add, change and remove a translation, the change log with the
  language, the owner row is the standard and stays when it equals the default, a change of the owner moves the
  standard); negative: a file with a duplicate language key is reported by the json check and by the import

### language 4: the German translations of solution_prio.json

- the translations of question 4 in `src/main/resources/messages/solution_prio.json`, each with name and the
  description of the German Wikipedia lead where a `refs` Wikipedia link exists
- no id shift; the export baselines of the file change

### language 5: the export with the translations

- `sandbox_named::export_json` writes `translations` with each language that has a row the exporting user sees (their
  own row, else the standard), `word::export_json` adds the plural
- `openapi/zukunft_com_api.yaml`: the `translations` object and the `language` parameter
- tests first: the round trip import, export and compare of a file with translations; negative: an object without
  translation exports no `translations` key

### language 6: triples and views

- the same as tasks 2, 3 and 5 for `triple` and `view` (their user tables have the language already)
- the verb names in the ui translation files (`translations/de.yaml`, question 5), keyed by the verb `code_id`
  (all 62 verbs of `verbs.json` have one) with the name, the reverse and their plurals; no verb table and no
  `translations` in `verbs.json`
- the generated name of a triple in a language from the translated from, verb and to

### language 7: the other objects with texts

- `language_id` in the key of `user_formulas`, `user_sources`, `user_components`, `user_groups`, `user_refs`,
  `user_formula_links`, `user_view_relations`, `user_term_views` (postgres and mysql setup sql only, question 3),
  then tasks 1, 2, 3 and 5 for each
- the formula text in a language: the stored `ref_text` uses ids, so the text shown is built from the translated
  names; the parser of a formula typed in a language resolves the names in that language

### language 8: phrase data and the calculator editor in a language

- `phrase_data::export_json` in the language of the request (the names and descriptions of every phrase, formula
  and source); `docs/json_structure.md` names the language of the data
- the calculator editor shows the translated names; `update_put` resolves a name in the language of the request
- tests: the phrase data of the example PV installation in German; write: a name changed in the German editor is
  saved as the translation (owner: the standard, other user: their own row) and the English name is unchanged

### language 9: a page in the language of the url

- the frontend passes `q` (`url_var::LANGUAGE`) as `rest_ctrl::LANGUAGE` to every api call (`rest_call`), the api
  entry point sets the language of the request (task 2)
- the backend caches that hold names (e.g. the term cache) are keyed by the language, the page cache is already
  (`frontend.php`)
- the ui texts of `$mtr` follow the same `q`
- tests: a use case page with `?q=de` as a new snapshot next to the English one; negative: without `q` the English
  snapshot is unchanged

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## static start page in the language of the user

target: on http://localhost/index.html the footer link "Deutsch" opens the same static start page in German,
http://localhost/index_de.html, and its link "English" opens index.html again; the same for every other language
that has a ui translation file

decided by the developer (2026-12-09): a static start page is written only for a language with a translation file
in `src/main/resources/translations/` (now `en.yaml` and `de.yaml`), because only these have all texts; the links of
the other major languages (it, fr, es, zh, ar) keep opening `/http/view.php?q=<code>` until their file exists, and a
new translation file adds its page with the next test run

as it is now:
- `index.html` is a hand-written template whose blocks between html comments (`html_base::WELCOME_BEGIN`,
  `PINNED_VIEWS_BEGIN`, `SEARCH_TEXT_BEGIN`, `PINNED_LINKS_BEGIN`, `LOGIN_TEXT_BEGIN`, `LANGUAGES_BEGIN`, `THEME_BEGIN`)
  the test run rewrites: `system_views_read_tests::run_pinned_views` reads `test_files::START_PAGE`, fills it by
  `html_base::start_page` and writes it back with `assert_file`
- the texts come from config.yaml in English only (`test_base::start_texts`, the name and tooltip of
  `test_base::pinned_views`), the languages of the footer from the database (`test_base::start_languages`)
- `html_base::start_languages` links every language to `/http/view.php?q=<code>`
- outside the blocks the page is English by hand: `<html lang="en">`, the title, the label, placeholder, button and
  suggestions of the search field, "signup", "or", "login", "About", "Privacy Policy" and the licence paragraph
- the search field of index.html is named `q`, which is `url_var::LANGUAGE` since wave 4 reads it
  (`frontend::known_language`): a search for "decision" opens the start view with the message that the language
  "decision" is unknown; the search field of the page header uses `url_var::PATTERN_HUMAN` with the find view
- the login and signup links of index.html return to `api::START_PAGE` (`url_var::START_PAGE`,
  `frontend::redirect_url`), which is the English page also for a German user

suggested changes:
1. the file name of a start page by its language in one place, e.g. `html_base::start_page_url(string $lan)`:
   `/index.html` for the default language and `/index_<code>.html` for a language with a translation file, else
   `api::MAIN_SCRIPT` with `q=<code>`; `test_files::START_PAGE` stays the template and a new
   `test_files::start_page_file(string $lan)` names the written file
2. `html_base::start_languages` links each language by `start_page_url`; the link of the language of the page is
   marked as the current one (no link, `aria-current`)
3. the English texts outside the blocks become blocks of their own (or one block per area), filled from message ids
   of `en.yaml` and `de.yaml` (reuse `navbar_search`, `navbar_search_placeholder`, `privacy_policy`; new ids for the
   title, "signup", "or", "login", "About", the licence paragraph and the search suggestions); `start_page` gets the
   language and sets `<html lang="...">`, so that index_de.html is completely generated from the template
   index.html and never edited by hand
4. in a page of another language every link carries the language: the logo, the pinned views, signup and login
   (`q=<code>`), the search form (hidden `q`); About only if `about.php` reads `q`, the privacy policy stays the
   English static page
5. the search field of index.html is renamed to `url_var::PATTERN_HUMAN` with the hidden find view like the search of
   the page header, so that a search is no unknown language any more (also needed for the English page)
6. the back target of the login from a static start page returns to the start page of the language of the request
   (`frontend::redirect_url` with `start_page_url($lan)` instead of `api::START_PAGE`)
7. `run_pinned_views` writes one page per language with a translation file by `assert_file`, and removes a written
   page of a language without one by `assert_no_file`

open question to the developer: where do the German texts of config.yaml live (welcome text, intro link, search
text, login text, name and tooltip of each pinned view)?
- a) suggested: a `translations` entry next to each `sys-conf-value` of config.yaml, e.g.
  `translations: de: "Willkommen bei zukunft.com ..."`, like the `translations` object of the json import, so the
  texts of one key stay together; `test_base::start_texts` and `pinned_views` get the language
- b) message ids in `en.yaml` and `de.yaml`, like the other ui texts; config.yaml keeps the English text, so both
  have to be kept in sync

tests first (`base_ui_tests` for `start_page`, `system_views_read_tests` for the written files):
- the English page links "Deutsch" to `/index_de.html` and "Italiano" to `/http/view.php?q=it`; negative: no link
  of the English page points to `/http/view.php?q=en`
- the German page has `lang="de"`, the German welcome text and the German labels, links "English" to `/index.html`
  and marks "Deutsch" as the current language; its pinned views, signup and login links carry `q=de`
- negative: the English page is unchanged apart from the language links and the search field
- a search from the start page opens the find view with the pattern and no unknown language message
- the login from index_de.html returns to index_de.html
- no `index_it.html` is written while `it.yaml` does not exist

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## add entry to table

### javascript add view

#### move existing views

the existing add word view should be called if the url contains the 'no_js' parameter

do the same 'no_js' for all other add views

do the same 'no_js' for all other edit and del views

### create js views

create a js version of the add word and triple view that e.g. reloads the from and to phrases based on the typed pattern

use the mandatory and suggested field triples for phrases, values and formulas to request the related triples, values and formulas:
- the phrases come from web phrase_list::add_view_phrases e.g. the potential loss of a new global problem
- a measure phrase (potential loss) asks for a value of the new phrase with that measure, the unit and scaling taken from a value of a sibling (another global problem); any other phrase asks for a triple from the new phrase to the target, the verb taken from the link of a sibling; a formula needs nothing new, because a formula assigned to the parent phrase is calculated for each child (to verify in formula_link)
- first the new word is saved with its triple to the parent phrase, then the javascript saves the triples and values of the rows: one required row per mandatory phrase and one per suggested phrase that the user can remove; the backend does not block a phrase without them, because an import may add the value after the phrase
- every user adds a row in their own sandbox

### add button to table

waits for the js add view of "### create js views", whose url the button opens

target: "global problem add row" = {global problem has a add row (system)} shows an add button below the last row of every table whose rows are the children of global problem, which opens the add view of a global problem with its potential loss; without the triple no button is shown

where:
- the start table of http://localhost/http/view.php?m=1&dla=table_chart&dls=20 is the component type CALC_SHEET of the start view (views::START_ID): ui_list::start_list, value_list::table_by_related_columns, value_list::table_html; its rows are the child phrases of "global problem" (ui_list::start_page_phrase, phrase_list::child_phrases); dla=table_chart is table_forms::TABLE_AND_CHART and dls the row limit
- phrase::btn_add and db_object::btn_add exist, only the old value_list::dsp_table uses them
- the keywords 'add row (system)' and 'delete row (system)' and their use "global problem add row" and "global problem delete row" are seeded (editor_views.json, triples::ADD_VIEW_KEYWORDS); script/table_editor.js reads the other table flags such as triples::SYSTEM_ROW_FROZEN

suggested code changes:
1. value_list::table_html: if the row parent phrase has the add row triple (phrase_list lookup of the loaded triples, no extra db read), one last row with phrase::btn_add, whose url opens the add view with the triple row "<new word> is a global problem" already filled (url_var::TRIPLE_ROW); the parent phrase is handed down from ui_list::start_list
2. script/table_editor.js reads the same flag for the js tables
3. tests first: a ui test that the start table shows the add button with the flag and, negative, none without it

other system triples that the add view might use:
- 'delete row (system)' (seeded) - the counterpart of the add button: a delete button per row, only for the rows that the user has added; use: "global problem delete row"
- 'field limit down' and 'field limit up' - refuse an impossible number in the add view e.g. a negative potential loss; so far only for process catch fields (ui_list::field_property), use: "potential loss has a field limit down" with the value 0
- 'suggests' to a calculator page phrase - offers a new global problem a copy of the calculator of a sibling with its own numbers (phrase_list::calculator_url); use: "global problem suggests global problem calculator"
- 'needs' to 'source' - a value of the measure is saved only with a source, the json_validation rule "value without a valid source" as data for the add view; use: "potential loss needs source"
- 'is ranked by' (exists) - puts a new row at the place of its value instead of at the end; use: "global problem is ranked by potential loss"

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## pinned views

add a view link type to pin suggested views e.g. if the 'Potential loss of market power' calculator is linked to the 'market power solution' table the other should be shown to the user as a suggested altervative view. This way if the default view is the calculator for the potential gain of the top 'market power reduction' the user can switch easy to the other potential 'market power reduction' solutions.

## table <-> calculator compare

create a script that checks if the value in a table matches the result of the linked calculator. E.g. in the 'global problems' the pontential loss of populism is 4 trillien EUR, which should match with the result of the linked calculator.

## Calculator editor

### portfolio split page compared with its sample

**Prompt:** portfolio split page compared with its sample (size L; re-pin, if a formula or a seed object of
`portfolio_split_calculator.json` is added). The remaining steps fix
src/test/resources/web/html/use_cases/portfolio_split_calculator_js.html and the related reports.

**Decisions of the developer (2026-11-25)**, no open question:
1. the rounding of a tie: keep the stored numbers, which are just below the tie (e.g. 420.499999), and avoid the
   rounding noise in the calculation (12 decimals), so that a tie is a tie in all five evaluators
2. the position of the "Import" button: keep it below Save, as the generated page has it; the sample is not followed
3. the font of the diagram scale: a monospace font, as in the sample
4. a deviation that rounds to zero: shown as `0.00`, never as `-0.00`, so without the sign and without the style of
   a negative number; the sample is not followed in this point

The open tasks in the suggested order, each with its own log section and a run before the next one:

#### 3. the rows of the import of a bank report (step 7 (13))

"Import" reads a bank report as csv of the bank or as zukunft.com json into the number fields of the holdings and
names the positions that are only in the file or only on the page (section 67 of
`docs/llm/log/2026-11-25_csv_child_shares.md`). Decisions of the developer (2026-12-02): nothing is written until
"Save"; a position of the file that the page does not have gets a row and a holding that the file does not have is
removed; a bank csv is converted by the server: the page sends the csv to a read-only api that returns the import
json of `convert_csv` with the kinds of the asset classes and the assumed lot sizes of `bank_position_csv.json`, and the
script imports that json, so the csv format stays in one place; a csv of "Download" (its first line is the label of a
table) is not imported, but named in a message, and "Download" stays as it is.

The open steps, each with its own log section and a run before the next one:
- the read-only api that converts a bank csv to the import json (`convert_csv`) and its use by the import of the page
  instead of reading the csv in the script; a "Download" csv refused with a message
- a row on the page for a new position: its word, its is a and is part of triples, its place in the walk
  (`is follower of`, ranked by the lot value) and the results of its row, calculated by the script, with the hint
  that it is added on the page only until the save; the kind and the round lot come from the json
- the remove of a holding that the file has not, with the hint that it is removed on the page only until the save,
  like the remove of a child (`removedHint`)
- the save of an added row with its new word and triples, which needs the new kind of save var of task 5, and of a
  removed row by the exclude of `gx`

#### 4. the source option of a repeated input in the calculator editor

A number of an added instance gets the source of the first instance only if the input item has the keyword
`calculator source` (section 30 of `docs/llm/log/2026-11-25_csv_child_shares.md`); the calculator editor has no
options of a repeated input yet, so the keyword is set in the json only. Also a test page with the keyword, because no
use case has it yet.

#### 5. save FX rates to the database without a full reload and import FX rates

Decisions of the developer (2026-11-29 and 2026-11-30):
- "Save FX rates" saves the rates to the database and updates the page without a complete reload, if possible;
  "Download FX" gives the csv of the page without a save
- "Import FX" reads a csv file in the format of "Download FX",
  `src/test/resources/export/use_cases/portfolio_split_fx_rates_pip.csv`
  (`from_ccy,to_ccy,pip,number,timestamp,source`, the number as the rate per pip units of the foreign currency), on
  the page and sets the rate fields: a new currency gets a field, a missing one is removed and a changed rate is
  changed; nothing is written until "Save FX rates"
- `src/main/resources/messages/use_cases/fx_rate_convention.json` is the base of the conversion between the file
  (`pip`, the rate per 1 or 100 units) and the value of the database
- the save also creates the word and the unit triple (e.g. `NOK` and `CHF per NOK`) of a currency of the file that
  the database does not know: the save form gets a new kind of var for a new word and triple

Open before the code:
- the save without a complete reload needs an answer that the script can read, because today the save answers with
  the whole page and its messages (`frontend::action_calculator_save`), e.g. the answer of the save as json with the
  messages and the ids of the new values, so that a second save updates the same values
- the remove of a rate by the import uses the exclude of `gx` of the save form
- a write workflow test with an adjusted file `src/test/resources/import/use_cases/portfolio_split_fx_rates.csv` that
  adds one currency, removes another and changes the rate of a third compared to the export file

### Swiss NPP

**Prompt:** id check, use cases of the calculator editor and the sample compare (size L; re-pin, because the ahv vat
use case gets new data). One phase, three agents in parallel:
- agent id check: "ID check", the api fixtures like `phrase_data_pv_install.json` in the re-pin check
- agent ahv vat: "ahv vat", the other targets, their weights and the combined index rating in the use case json
- agent samples: "config yaml", "more sample" and "compare" of the calculator section below: the pinned views, one
  check script that every `*_sample.html` has a generated page and is part of the compare and the generation build

#### add costs of CO2-eq reduction to the npp

### add to the calculator a 'Share assumptions and vote' button

and to the "Calculator Editor" a share Calculator vie Mastodon, email, Nostr, ...button

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## csv import defined by phrases

A csv format e.g. of another bank is a definition json of words, triples and values, which `convert_csv` reads
(`docs/llm/log/2026-11-26_csv_format_phrases.md`). Still open:
- the message `import_csv_unknown_kind` names the asset class of the bank csv, which a second format needs in
  general words
- a page or an api that converts an uploaded csv (the "Import" button of step 7)

What the phrases cannot define, because it is a calculation and not a fact of the csv, each a task of its own by
the decisions of 2026-11-26:
- the walk by the lot value: `convert_csv` writes no `is follower of` chain, so the walk of an imported portfolio
  needs the order by the lot value in the backend, e.g. by `is ranked by lot value`, which the page uses for its rows
- the bond fund that the bank lists with the bonds but prices per unit (`LU0854923223`): `convert_csv` keeps the
  asset class of the bank, so a formula of the page should flag a holding whose holding value differs from its
  `holding value, expected`

## user menu

### to add

#### missing parents

add to the user menu in the navbar a 'to add' view that lists the words that have no linked triple and suggest to use wikipedia, wikidata and conceptnet.io to add triples

missing descriptions

### to check

missing sources

### to correct

contradicting values / results

## create JavaScript based add, edit and del views

a view that gets a JavaScript version is added to `views::JAVASCRIPT_PAGES`, so that the url parameter
`url_var::JAVASCRIPT` ('sc') selects its pure HTML or its JavaScript version

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## ID check

the definition pdf test of `phrase_data_ui_tests` reads the hand made samples `phrase_data_pv_install.json` and
`phrase_data_portfolio_split.json` together with the system phrases of the pod
(`calculator_definition_report::page_cache`), so a sample id that is the id of another system phrase breaks the
page e.g. `kWh` 122 = `l`. `phrase_data_read_tests` compares the ids of both samples with the phrase data of the
database (`test_base::assert_sample_ids`) and, if `AUTO_UPDATE_TEST_FILES` is true, writes the ids of the database
into the text of the sample. Still open:
- an object of the sample without an id gets the next id of its list (`calculator_definition_report::with_ids`),
  which can be the id of a system phrase; give it an id above the ids of the system phrases
- an object whose name, link or phrases are not unique in the sample or in the database keeps its id

## Calculator editor

### pdf creation parameter

which section should start a new page in the pdf report and which section should be printed in 
portrait or landscape format should be a parameter that the user can select in the editor

### use cases

#### ahv vat

Add other targets e.g. distribution of money from the rich to the poor and from the old to the young and add the
possibility to set the weight of the targets and combine them with the personal gain to one index rating

#### config yaml

add the AHV vat vote and the table editor to the config.yaml at 'pinned views' (the PV, the NPP vote, the portfolio
split and the ABB share as company sheet are pinned)

#### selection calculator and editor

create a selection calculator with editor for the Swiss National Science Fund (snsf) to select projects to fund

#### more sample

write a script that for all *_sample.html files within src/test/resources/web/html/use_cases
a generated file exists and is generated

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** calculator: evaluators, functions, tests, phraseData load and the json page (size L, two phases; re-pin,
because `math.json` gets the law type and the IRF formula changes). "compare" is part of the prompt above. The lead
asks the developer the rename of point 3 of "base on json" first.
- phase 1, five agents in parallel:
  - agent evaluators: "differences between the evaluators" and the function `C` of step 3 of "functions used in the
    data but not calculated" in all five evaluators
  - agent law: steps 1 and 2 of "functions used in the data but not calculated": the law formula type, the skip in
    `math_function_report` and the IRF formula in the data
  - agent tests: "list functions" and "saved result of a failed calculation"
  - agent load once: "load the phrase data once per step", the fix of `phrase_list::get_by_ids` with its test first
  - agent conversions: point 1 of "base on json", the open tests of `number_format::unit_conversions` and of the
    page settings
- phase 2, three agents in parallel, after the agent evaluators:
  - agent formula editor: "formula editor", the blocked save and the test of the "... more" buttons
  - agent json script: points 5 and 6 of "base on json" and "PV calculator page compared with its sample": the shared
    script code, the plain match instead of the ranking, the json rule fixtures for PHP and the script, the sub texts
  - agent json page: points 4 and 7 of "base on json", the page without the related objects and without the unused
    embedded data; point 2 follows from point 5 and is checked by the lead

## calculator

### calculator panel right

the seeded keyword 'calculator panel right' (calculator_keywords.json, triples::CALCULATOR_PANEL_RIGHT) moves the panel of a calculator view where the user enters the assumptions from the left side to the right side of the result box; the calculator renderers and the calculator editor read it

### differences between the evaluators

fix the edge cases that `docs/math.md` marks as a diff:
- the backend loses precision, because it turns intermediate results into text with 14 digits: `( 1 / 3 ) * 3` gives 0.99999999999999 and the page 1
- the page evaluators reject a number in scientific notation and a number without digits on both sides of the point (`5E3`, `1.5E-5 * 2`, `.5`, `2.`), so check if a page writes a small value in this form, which then gives no number
- the backend rejects a double sign (`--3`), the page evaluators give 3
- only the backend calculates the short if form `if( 1 ) 5`, all page evaluators and the formula editor give no number

### list functions

- the unit_read test of `formula::fill_list_element_group` has no stored value with a variance or a confidence, so the exclusion of `words::LIST_FUNCTION_EXCLUDED` is only tested on the page (`use_case_ui_tests`)

### functions used in the data but not calculated

`docs/math.md` lists `C`, `IRF`, `d`, `integral` and `lim`. Except `IRF` they are in laws of `math.json`, where the letters stand for any number, so most of them are no calculation at all.

Recommended, in this order:
1. **Mark a law as not calculated** for `d`, `integral` and `lim`: add a formula type e.g. "law" (`formula_type`), which is shown with its latex and never calculated, so no user gets an error for a formula that only documents a rule. `math_function_report::used_functions` skips this type, so that the report lists only real gaps. This needs a data change of the math.json formulas and possibly a raise of the minor version, if the json format changes.
2. **`IRF`**: rewrite the formula in the data with what is already calculated, because `exp` exists and the coefficients are values: `"IRF" = "IRF coefficient a0" + "IRF coefficient a1" * exp( 0 - "time" / "IRF time scale tau1" ) + ...`. Then it is a real result and the name IRF is a phrase instead of a function.
3. **`C`**: add it as a function of two numbers to all five evaluators, because a binomial coefficient is a plain calculation of numbers: reject a negative or a non-integer argument with a message and take care of the overflow of a big `n`. The law of the binomial theorem in math.json still gets the type of step 1, because its `sum` runs over an index, which the list functions do not have.

Alternatives, only if a real calculation needs them:
- `integral` and `d` as numbers: a numeric calculation over a table of values, e.g. the trapezoid rule over the values of a time row, under a new name such as `area( "y" ; "x" )`; a symbolic calculation would need a computer algebra system, which is not worth the dependency
- `lim`: no numeric form that is reliable, so it stays a law

Keep the error message for a formula without the law type, because a function that does not exist must never give a wrong number.

### formula editor

- a function inserted by the "... more" buttons gives no number until its arguments are filled, and like a single open bracket such an expression can be saved: block the save of an expression that is no valid calculation
- add a test of the "... more" buttons, which so far only the math report covers for the calculation

### PV calculator page compared with its sample

the remaining differences of `pv_lifetime_balance_diff.md`:
- the numbers in a row sub text are not updated by `calculator.js` of the server page when an input changes, like the number in a row label; `calculator_json.js` builds them again

### saved result of a failed calculation

a failed formula calculation overwrites the stored result with nothing (`docs/json_structure.md`); add a test that `formula::calc_result` and `result::save_if_updated` really write the empty number, and fix the save path if they do not

### compare

add the other *_sample.html files in src/test/resources/web/html/use_cases in the compare (ahv_vat_vote,
CBAM_tree_calculator, calculator_editor and formula_editor; pv_lifetime_balance, portfolio_split, npp_ch_vote,
table_editor and share_buy_sell_abb are compared with `assert_sample_diff`) and add a check script that all
*_sample.html files are part of the compare and generation build

### base on json

the calculator page e.g. http://localhost/http/view.php?m=16&id=-2757 is built in the browser by
`calculator_json.js` from one /api/phraseData answer (the seed) and the page settings
(`system_page::calculator_json`, docs/llm/frontend.md "Javascript only for the calculator"); with
`&sc=0` the page of the server is shown; the snapshots are `use_cases/pv_lifetime_balance_js.html`
and `use_cases/pv_lifetime_balance_no_js.html`; every "which value, which format" decision lives in the
data, the code only applies plain rules (phrase match, the arithmetic, the number format)

open points of the review:
1. `number_format::unit_conversions` is tested in both directions (`number_format_ui_tests`), but not that a
   formula that is no conversion e.g. "t" = ln( 2 ) / "η" is left out; the page settings
   (`system_page::calculator_page_settings`, `calculator_type_names`) are only checked indirectly
2. the open differences of the two snapshots: the server numbers the operand sources by the results
   in the preferred order of numbers (`sandbox_value::sorted`, first by the `impact`), which the
   phraseData answer does not carry, so the script numbers e.g. the monthly mixes of treeze 2025
   before the Swissolar fact sheet 2024; for the same reason a field whose value no result uses
   and that two values fit equally shows the first value of the preferred order on the server,
   while the script leaves the field empty with a warning (`onlyOne`), until the ranking of
   point 5 is replaced; the use case fixes such a tie by naming the field value
3. `system_page::CALC_EDITOR_SEED_ID` and `CALC_EDITOR_TYPES_ID` are also the ids of the calculator
   page, so a name without "editor" fits better (a rename is the developer's decision)
4. the page object: the calculator view loads its phrase with the related objects
   (`frontend::page_api_par`, `views::VIEWS_WITHOUT_RELATED`), which the page does not use; load it
   without them or take it from the selection of the phraseData answer, and count the api calls of
   the page in a database read test, so that the page needs only the view, one phraseData answer
   and the typeLists and config of the session
5. `calculator_json.js` repeats code: `evaluate` the arithmetic of `calculator.js`, `readJson` the
   big id handling of `calculator_editor.js`, the reader of the calculator triples and the layout
   the editor preview (`calculator_editor.js::previewPage`), and `fieldEntry` the ranking of
   `ui_list::calculator_value`; share the script code in one file, and replace the ranking after
   the first rank, the value that a result of the page uses, which the formulas of the data decide,
   by a plain match of the data: where two values fit a field equally, the use case gets the missing
   qualifier phrase or a calculator triple that names the used value, and a tie is reported by the
   calc validation of the use case
6. `calculator_json.js` has no test, because the repository has no javascript runtime; one json
   test fixture per rule (seed and settings in, field values, cell texts, operand fields, notes and
   sources out), read by the PHP unit test and by a check of the script, so that the PHP and the
   javascript implementation of the plain rules cannot drift
7. the page of the server (`sc=0`) embeds the seed and the verbs and units of the type cache
   (`system_page::calculation_result` → `calculator_page_data`, about 100 KB), which its script
   `calculator.js` never reads; the `fields` plan and the `digits` of the `calc-data`
   (`ui_list::calculator_script`) are not read either; remove all three and move the test
   "... the phrase data of the page as the seed" of `use_case_ui_tests` to the json page tests

### load the phrase data once per step

`cfg/export/phrase_data.php` collects the data by the phrase ids and loads it once per step, but two
places load per object:
- `value_phrase_ids` calls `load_phrases()` for each value; take the phrase ids from the group key
  (`$val->grp()->id_lst()`) like `result_phrase_ids`, because `complete_phrases` loads them once with
  all other phrases
- `with_ids` calls `export_json($msg)` with the default `$do_load = true`, which reloads each value and
  result by its id and loads its phrases; set the phrase lists of the value and result groups (incl. the
  source group of a result, whose names `result::export_json` exports as context) from the completed
  phrase list and export with `$do_load = false`

`phrase_list::get_by_ids` reads each id from the new empty list instead of `$this`, so it always returns
an empty list; fix it and add a unit test before it is used to set the group phrase lists

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** new words in the calculator editor, the math operators, external links, the names a user has given and the
phrase selector of the settings (size L; re-pin, because the settings selector gets a system triple with a code id).
The power sign `^` is already calculated (`chars::POW`, `calculator.js`), so "power sign" is only the other operators
and the formula editor buttons. One phase, five agents in parallel:
- agent new words: "add new words", the offer to add the missing words and triples and the wikipedia references
- agent operators: "power sign", the missing usual math operators in all evaluators and the formula editor
- agent dependencies: "external links", the script that writes `docs/dependencies.md`
- agent user names: the four tasks of "names that a user has given" one after the other, the tests first; the sql
  fixtures are regenerated by the developer
- agent selector: "settings" and "check past changes again", the pattern based phrase selector by the triple
  `phrase selector (system)` and the same for the view selector and the other db row fields

## Calculator editor

### add new words

if with the load not matching word or triple is found, offer the user to add a word with the standard parameters.
if the search pattern contains spaces suggest to add the single words separated by spaces and triples for the combined words.
search in wikipedia for all words and triples and suggest to include these as references. 

### power sign

add other usual math operators that are missing (e.g. tan, mod, ceil, factorial), next to the power sign '^'
(`chars::POW` and the operator button of the formula editor)

## calculator page without javascript

From the ABB share page (`docs/llm/log/2026-11-28_share_buy_sell_abb_structure.md` section 5):
1. the preset links of the page of the server (`ui_list::calculator_presets`) put the numbers of the preset into the
   url, which fill the number fields, but the results are still calculated from the stored values only
   (`system_page::calculation_result` gets no url and `ui_list::calculator_numbers` ignores it), so a preset changes
   the fields but not the results until the save; pass the numbers of the url to `calculation_result` and calculate
   the page with them by `ui_list::calculated_with`, like the sensitivity cell and the pdf scenario
2. the calculator editor keeps the `calculator sources` triple of a page unchanged but cannot edit it (`KW.sources`
   of `calculator_editor.js` is not read), so a renamed source (`renameSourceRefs`) changes its `{source:name}`
   placeholders in every text of the editor except the text of `calculator sources`, which is where the ABB and the
   NPP page have them; add it to the page settings like `calculator more`
3. the page of the server fills the cells of the sensitivity table with the stored numbers, but its script
   `calculator.js` empties them after an input (`clearSensitivity`), because it does not calculate them, so the user
   sees an empty table without a hint; this is the page of the server with the url var that refuses the javascript
   page (`view_exe::is_javascript_page`) while the config allows javascript for the calculator
   (`system_page::calculator_uses_javascript`, default true); either calculate the cells in `calculator.js` like `calculator_json.js`
   (`sensitivity`) or show a translated hint in the emptied table, with a test of the hint

## external links

create a script that collects or potential external links and dependencies and list the in '/docs/dependencies.md'

## names that a user has given

a user who renames a word, triple, formula, source, view or component sees the own name, so every load by
name must find the object by that name: `(u.<x>_name = $2 OR (s.<x>_name = $2 AND u.<x>_name IS NULL))`
(`sql_par_type::TEXT_USR`, see `sandbox_named::load_sql_by_name` and `phrase::load_sql_by_name`);
the `*_norm_by_name` loads select the standard row by design and stay as they are

- see /docs/llm/coding.md and let `term::load_sql_by_name` find a term by the name that the user has given it
  like `phrase::load_sql_by_name` (`sql_par_type::TEXT_USR`); add a positive and a negative test in
  `term_tests` like the phrase test; `term_by_name.sql` and its mysql twin are regenerated by the developer
- see /docs/llm/coding.md and let the lists by names (`phrase_list_by_names`, `word_list_by_names`,
  `formula_list_by_names`, `WHERE s.<x>_name = ANY ($2)`) find the names that the user has given: add a
  user-specific list parameter type next to `sql_par_type::TEXT_USR` that creates
  `(u.<x>_name = ANY ($2) OR (s.<x>_name = ANY ($2) AND u.<x>_name IS NULL))` and use it in the lists; e.g. a
  value of an update put message that names a phrase renamed by the user is not found yet; tests first
- see /docs/llm/coding.md and let the name searches (`*_names_like` and `*_list_by_name_like` of word, triple,
  phrase, term, formula, source, view and component, `WHERE s.<x>_name ilike $2`) find the names that the user
  has given, so that the selector of the calculator editor suggests a renamed phrase by its new name; the order
  by name uses the shown name; tests first
- see /docs/llm/coding.md and let `group::load_sql_by_name` find a group by the name that the user has given
  it in `user_groups`, like the other named objects; tests first

## settings

for phrase names used in the settings page e.g. http://localhost/http/view.php?m=126&u=9 e.g. for  'user
    default
        backend
            impact
                phrase
                    happy time points'

use a pattern base phrase search for the 'happy time points' phrase and all other phrases. 
Select it by triples linked to a triple 'phrase selector (system)' with the  code_id 'phrase_select'

like for the phrase selector do the same for view selector and other fields where a db row should be selected

### check past changes again

dark / light mode switch, phrase selector, view selector, colour picker, font selector

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** calculation editor messages, code rules and api security (size M). The save of the calculator editor sends
its message to the existing `api/updatePut` (`update_put_write_tests`), and `unitNames` is read from the seed
(`typeUnits()`) already. One phase, four agents in parallel:
- agent rules: "general" and "javascript" as rules in `docs/llm/`, and the documented options of "unitNames"
- agent verbs: "verb names", the verb names of `script/calculator_editor.js` written by a php script
- agent save cases: the open points of "test case": the new triples in `triple_names::TEST_TRIPLES` and the sub-item
  scenarios
- agent security: "api security": the predefined api session login with a key pair

## calculation editor

### test case

create test cased for all possible change types in the calculation editor.
For each change type do the change in the frontend and write / compare the message that is sent to /api/updatePut

`src/test/js/calculator_editor_scenarios.js` acts like a user in a copy of the calculator editor snapshot in a
headless LibreWolf, Firefox or chromium, the first one found, and `use_case_ui_tests` compares the sent message with `src/test/resources/web/calculator_editor/`
for a formula expression, a description, a renamed, a new and a removed triple, a new word, a new, a changed and a
removed value, an undo and an input, a row and a row group moved up or down. The write test saves and undoes the
description, the formula, the renamed triple, the changed number, the new limit, the new input field and the moved
row and row group. Open:
- the triples of a new input field are not in `triple_names::TEST_TRIPLES`, so the global cleanup does not remove
  them if a run stops before the undo
- scenarios for the sub-items: a row filter, a detail column, a side result, a value phrase and the options of a phrase selector


### general

add to /docs/llm/* that no concrete word, triple, formula or any other name should be never part of the code.
The ONLY link between production code and concrete database rows is the code_id. This is way it is named code id.
This is a general rules that does not allow ANY exception. 

For testing the name, id and other fields can be used. But ONLY for testing!

### javascript

add to /docs/llm/* that js files should not have any const that is not takes from a php const to fulfill the "on point of change" rule
this implies that all js files must be written by a php script

#### unitNames

the unitNames of src/main/resources/script/calculator_editor.js are taken from the seed json (`typeUnits()`); the
other options with the pros and cons should be documented in /docs/*: a units json that is included if the seed
takes too long, or the script updated automatically by a php script every time a unit is updated, which can be
detected by a parent phrase with a code_id

#### verb names

src/main/resources/script/calculator_editor.js contains verb names (e.g. '        if (t.verb === "is symbol for") {')
to cover the case that a verb name changes the js script should be created by a php script that updated the js script
every time a verb is renamed. for the moment it is fine if the script is updated with the full test run because 
adding or changing a verb is at the moment a code change which requires a full test run

## api security

the test that an api change outside of a session is refused and the login link of the calculator editor are done
(`docs/llm/log/2026-11-28_api_session_relogin.md`); open: a session can only be created either via a proper session
start via gui or using a predefined api session login that uses e.g. a public / private key pair and other extra
security

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** system triple ids in production and the view and component editor (size L, three phases like the table
editor; re-pin, because the editor adds system views). The table editor is the prompt at the top, and the process
editor is part of the process catch prompt ("process catch views and the process editor") below.
- phase 1, lead: the solution concept of "other editors" for system triples whose id differs in production, as a
  section of `docs/llm/architecture.md`, and a hand made `use_cases/view_editor_sample.html` with its use case json,
  built like `calculator_editor_sample.html`
- phase 2, three agents in parallel: agent script (`script/view_editor.js`, its css and messages, the save with the
  `updatePut` body), agent server (the system view, its page and the generated `use_cases/view_editor.html` with the
  diff to the sample) and agent docs (`docs/llm/frontend.md`)
- phase 3, two agents in parallel: agent js tests (the scenarios per action) and agent save tests (the `updatePut`
  fixtures and their write tests)

## other editors

be aware (or better create a solution concept) for the case that in production the id of system triples used for testing will differ from the id in the development databases

### view editor

uss the calculation editor as a base and create a view and component editor

### process editor

uss the calculation editor as a base and process editor, so multi step input views

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** phraseData cache, the open API script, the server busy view and the id usage check (size M). One phase,
four agents in parallel:
- agent cache: "speed up user data creations", the phraseData answer from the api cache with the user overwrites
- agent openapi: "open API update", the generator script, the diff test and the generated yaml
- agent busy: "server busy", the waiting view and the parallel cache check
- agent id usage: "id usage", the code test that a pinned `*_ID` const is used by tests only

## phrase data api

### speed up user data creations

if the phraseData for a user is requested and the cache contains the standard data already 
get the standard data from the cache, read the user overwrites from the database 
and overwrite the standard data with the user overwrites

### open API update

write a script that recreates the open API yaml based on the code and create a test that reports the differences between
the created openAPI and src/main/resources/openapi/zukunft_com_api.yaml and writes the created to src/main/resources/openapi/zukunft_com_api_generated.yaml

## cleanup

### server busy

similar to the 'collecting data' waiting view if the response takes longer
add to all pages a 'server busy' view if the server has not finished the page view

is it possible that at least the check if a view is already in the cache is done in parallel 
even if the server is collection data for another view?

### id usage

create a code test script that checks that the pinned word, triple, ... id (*_ID) are never used in the real code and only used for testing

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** test coverage (size L, three phases). The rules of "steps" stay: one class per agent, so each agent owns
the test files of its classes and every diff stays reviewable per class.
- phase 1, up to six agents in parallel, each with a disjoint set of test files: step 1, the shared functions of its
  classes; stop for a run: `/test/test.php`
- phase 2, up to six agents in parallel, each with a disjoint set of classes: steps 2 and 3; stop for a run:
  `/test/test.php`
- phase 3, three agents in parallel: agent db with step 4, agent unreachable with step 5 (the exception list is a
  decision of the developer) and agent guard with step 6

### test coverage

#### steps

goal: every public function of `docs/code_test_coverage.md` has at least two unit test calls
(a positive and a negative test, see `docs/llm/coding.md`); the report is generated by
`bin/code_test_coverage.php` and is never edited by hand, so each step below changes the tests
(or the counter) and the developer regenerates the report to see the gap shrink

starting point: 1126 of 6200 public functions are covered; of the 4869 gaps 3275 are in the
main backend, 1414 in the frontend and 180 in shared, 381 functions have one call (359 of
them share their name and need two calls per class, see step 1), and the 205 functions
that no code calls are listed in the
section "never called" at the end of the report, for the developer to decide per function
whether it is removed or kept

rules for every step:
- one class (or one shared function name) per prompt, so that each diff stays reviewable
- the tests are added to the existing test file of the class (e.g. `unit/word_tests.php`,
  `unit_ui/value_list_ui_tests.php`), the objects come from the test factories
  (`test_words`, `test_values`, …) and the users from `$t->usr1`, `$t->usr2`
- every feature gets a positive and a negative test, and the negative test asserts the
  reported outcome (`msg_id`, empty or `false`)
- a call counts only between a `$test_name = …` line and the last `$t->assert…` of the same
  block, so the tested call stays inside that block and never inside a `$t->assert_…` helper;
  the counter itself stays as simple as it is (`docs/llm/testing.md`, "The test coverage
  counter stays simple"): a function that only a harness helper calls or that shares its
  name with other classes gets its own explicit test instead of a smarter counter
- no source function is changed to make it testable in the same prompt; a function that
  cannot be tested without a change is listed in `docs/llm/pending_prio_2.md` instead
- the LLM never runs the tests; the developer runs them and regenerates the report

1. cover the functions that many classes share, in the order of the number of classes:
   `default_id` (46 classes), `load_sql` (45),
   `db_fields_changed` (44), `db_fields_all` (43), `import_mapper` (38), `load_dummy` and
   `api_array` (37), `name_field` and `fill` (36), `delta` (32), `diff_msg` (28), `url_mapper`
   and `save` (27); one prompt per function name, which adds one positive and one negative
   block per class to the test file of that class; `reset` (67 classes) is not listed as a
   gap, because the counter also counts every `$msg->reset()` of the test blocks, so the reset
   of each class still gets its own positive and negative test
2. cover the classes without database and frontend first, because their tests are fast and
   need no fixture: `html_base` (114 gaps), `sql_creator` (80),
   `sql_type_list` (50), then the frontend forms and lists (`system_form` 87, `db_object` 66,
   `phrase_list` 53, `triple` 52, `phrase` 48)
3. cover the backend model classes with the unit test factories (no database): `sandbox`
   (134), `sandbox_multi` (123), `triple` (97), `user` (95), `phrase_list` (92), `phrase`
   (78), `group` (72), `word` (69), `sandbox_value` (69), `sandbox_link` (69), `ref` (60),
   `data_object` (58), `formula_map` (57), `component` (55), `value_base` (55)
4. cover the functions that need the database in `unit_read` / `unit_write`: `sql_db` (122),
   the `load_*` functions that are left after step 1 and the functions with one call that
   need the database for the second: `value_base::save_as_default`, `view::load_by_term`, web
   `db_object::add_via_api`, `component::log_link`, `config_numbers::load_cfg`,
   `db_cache_page::del_all`, `type_lists::load_cached`, `system_object::system_user` and
   `user_log`, and the `add` that writes the object to the database: `sandbox`,
   `sandbox_named`, `sandbox_link`, `sandbox_multi`, `value_base`, `value_time_series`,
   `triple`, `verb`, `group`, `ref`, `formula_map`, `ip_range`, `change_log` and `change_link`
5. decide on the functions that a unit test cannot reach, e.g. the bootstrap of
   `application` (`start`, `start_api`, `open_db`, `end`) and the functions with one call
   that have no failure branch for a negative test (`frontend::activation_url`,
   `html_base::p`, `import_convert_xbrl::instance_file_name`,
   `change_log_list::load_sql_by_user_value`, `phrase::value_selection`): either a test of
   the request lifecycle covers them, or the counter gets a named exception list with the
   reason per function, which `docs/llm/testing.md` documents and which must stay short
6. keep the gain: a test in `coding_rule_tests.php` compares the covered count of the report
   with a const in `src/test/php/const/` and fails if it drops, so a new function without
   tests is reported at once; the const is raised after each step

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** no `TODO Prio 1` left and the test clean up (size L). The file lists of the first steps are done (they
named the `TODO Prio 0` comments, none is left), so the lead makes the steps again from `git grep "TODO Prio 1"`. The
rules of "TODO" stay; a file that two steps name belongs to the agent of the lower step, which takes the TODO of the
other step as well.

### TODO

goal: no `TODO Prio 1` is left in the code; each one is either solved (the comment is removed
together with the fix) or, if the work shows that it is less urgent, given a Prio 1, 2 or 3
with a concrete text

starting point: 398 `TODO Prio 1` in src, http and api (`git grep "TODO Prio 1"`, 2026-12-09)

rules for every step:
- one step or one class per prompt, so that each diff stays reviewable
- the test comes first: a fix gets a positive and a negative unit test (`docs/llm/coding.md`,
  "Testing rules"); a fix that cannot be tested without the database goes to `unit_read` /
  `unit_write`
- a solved TODO is removed, never rewritten to "done"; a TODO that is only partly solved keeps
  the open part with a new priority
- an activated test that fails is not switched off again: the cause is fixed, or the test gets
  a `TODO Prio 1` with the reported diff
- the LLM never runs the tests; the developer runs them and reports the result
- Edit/Write only, never a shell edit; the LLM and its agents never commit
- each step gets the log file that `docs/llm/coding.md` asks for, and every change after the first test of the step
  goes into its "Unexpected changes"
- the report of each prompt names the number of solved and re-prioritised TODOs, the number left (counted with
  `git grep "TODO Prio 1"`), the line balance, the tests to run and a short commit message

#### clean up

1. The new 'assert should use most specific parameters' rule has no coded check. coding.md says every machine-checkable coding rule gets a check in unit/coding_rule_tests.php. "No assert_true / assert_false / assert(…, false) around array_key_exists" is machine-checkable, but there is no such test, so a new wrapped assert would go unnoticed.
2. The assert-line rule is only partly applied. The new testing.md section says to read keys without ?? and to read nested values on the line before. About 80 asserts in the tests committed in 0dc5b8100 still break it, for example sys_log_tests.php:214 ($vars[json_fields::DESCRIPTION] ?? '') and component_tests.php (($vars[…] ?? null)?->value).
3. Duplicated logic in the two new helpers. assert_key_exists and assert_key_not_exists in test_base.php share their first three steps (lookup, key list, diff). A small private function returning the key list would remove the copy. This is minor.
4. The new helpers have no $exe_max_time parameter, unlike assert_text_contains and the other helpers. So they always use the default timeout, which is fine for array lookups but differs from their siblings. Low priority.
5. Two consts hold the same text: test_const::TERM_VIEW_COM and VIEW_RELATION_COM are both 'add usage and log of a word'. Keeping them separate is right as long as the two fixtures are meant to be independent; just be aware of it.
6. A second message is created mid-test in user_ui_tests.php ("the api url of the system user…"): $sys_msg = new user_message($sys_ui). This only names what was already inline before. The test needs a message for the system user, but the rule says to create $msg once.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** the calculator page in less than 3 seconds (size L, two phases). The rules of "calculator" stay; the
developer measures the debug=9 url before the prompt and in each stop, and the lead writes the times into the report.
- phase 1, three agents in parallel: agent values with step 1 and 1c (step 1b only if the developer's `EXPLAIN` shows
  the regex scans as the bigger part, because it needs a database upgrade), agent bootstrap with step 6 and agent
  page cache with step 8; stop for a run: `/test/test.php` and the debug=9 url
- phase 2, one agent: agent php with step 5

### calculator

goal: `view.php?m=16&id=-2573` (pv lifetime balance) is created in less than 3 seconds; the
debug=9 log shows 59 seconds (77 before the request cache of the values, commit 5f63abe8b),
of which about 52 are spent waiting for about 120 api calls

where the time goes (debug=9 log):
- 34 s: the 40 `api/valueList/?phrase_ids=…` calls of the cells (13.7 s → 47.5 s), each set
  once now; the 14 sets that contain phrase 289 take 1.2 to 1.4 s each (18 s), the other 26
  take 0.43 to 0.76 s each (16 s), while a `phraseList` call takes 0.13 s, so the value
  query is slow on its own, not only with phrase 289
- 11 s: the 13 input names are looked up three times with
  `api/phraseList/?k=<input name>&pd=up&px=2` (6.9 s → 12.8 s with the 13 single `valueList`
  calls of their values, 48.2 s → 50.6 s and 55.4 s → 57.7 s), because
  `ui_list::add_field_links` loads the related phrases of a name without a cache check; the
  values of the names are loaded once already
- 6.5 s: frontend php between the calls: 3.6 s between "calculator input" rendered (51.7 s) and
  the first call of "calculation result" (55.4 s), 1.1 s and 1.2 s after the last call of each
  of the two components, 0.5 s before the second input name pass
- 4.1 s: the frontend bootstrap: the components of the 195 system views (1.2 s),
  `api/config/?1=frontend` (1.4 s) and `api/triple/?ir=1&id=2573` (1.0 s)
- 2.5 s: the 6 `api/phraseList/?il=…&pd=up|down` calls of the phrase tree of the page, one per
  level (4.2 s → 6.7 s)
- 0.6 s: `api/resultList/?phrase_ids=-2573`
- the page is written to the cache as `db_cache_page_id 0`

rules for every step:
- one step per prompt; measure before and after with the same debug=9 url and write the two
  times into the commit message
- every cache entry is keyed by the complete key (all sorted phrase ids, the full name), never
  a prefix or a hash, and by the user; a known empty answer is cached too, so it is not asked
  again (`docs/llm/coding.md`, cache rule)
- the double calculation check stays: the cached numbers are the numbers of this request only,
  a save still recalculates in the backend
- a new api parameter gets its `url_var` with the `*_HUMAN` twin, an api fixture and a unit
  test with a positive and a negative case
- the LLM never runs the tests; the developer runs them and the debug=9 url

the times above were measured before the page was filled from one phraseData answer (commit
`a91b57529`, `phrase_data::load_from_walk` in `view_exe.php`, which sets
`data_object::page_data_complete`, so the cells, the input names and the phrase tree are no
longer loaded with their own api calls); the developer measures the debug=9 url again before
step 1

analysed: the value query (`api/valueList/index.php` → `value_list::load_by_phr_lst` with
`$or = true` → `sandbox_value_list::load_sql_by_phr_lst_multi`, fixture
`db/value/value_list_by_phr_lst_all_p5.sql`) returns every value of **any** of the given
phrases, but `formula_calc::value_of` keeps only a value whose phrases are all in the context,
so a set with `annual` (289, about 350 seeded values) loads, names, serialises and caches about
400 rows for the handful the page uses; the statement is a union of 5 tables and the 3 group id
tables (`values_standard`, `values`, `values_big`) are filtered with a regex (`group_id ~`), which
no btree index serves, so they are scanned on every call; the api logs no step at debug level 9,
so the split between query, phrase names, json and cache insert is not visible yet

1. load only the values that the context can use: a new statement
   `load_sql_by_phr_lst_subset` returns the values whose phrases are **all** in the given list:
   prime tables `phrase_id_1 IN (ids) AND phrase_id_2 IN (ids, 0) AND …` (uses the existing
   per-column indexes), group id tables one regex `^(key1|key2|…)+$` per row instead of one per
   phrase; the api gets a url var for the subset mode (with its `*_HUMAN` twin, api fixture and
   unit test), and only `ui_list::add_context_values` uses it, because the field values and the
   table loads need any value of a phrase; the developer confirms the cause first with
   `EXPLAIN (ANALYZE, BUFFERS)` of the prepared statement of the fixture with the ids
   `289,-2573,807,-2529,-2542` and the row count of the result; expected: 34 s → about 10 s
   1b. if the regex scans stay the bigger part of the plan: a trigram index
   (`CREATE EXTENSION pg_trgm; CREATE INDEX … USING gin (group_id gin_trgm_ops)`) on the three
   group id tables and their `user_values*` twins, which postgres uses for `~`; goes into the setup
   sql and into `db_check::db_upgrade_0_0_4` (`docs/llm/versions.md`)
   1c. api timing: `log_debug(…, url_var::DEBUG_LEVEL_MAIN_STEP)` after the load, the phrase
   names, the json and the cache insert of `api/valueList/index.php`, so that
   `api/valueList/?phrase_ids=…&debug=9` shows the split like `view.php` does; `api/valueList`
   already books its steps into the time sections (`system_time_type::API_CACHE` …)
5. frontend php: find out what the 3.6 s between "calculator input" rendered and the first
   call of "calculation result" do (probably `calculator_numbers` and `calculation_table`
   repeating the page calculation for the cells, `formula_calc::result` per cell) and the
   1.1 s and 1.2 s after the last call of each component; a number that is calculated more
   than once per page is calculated once; expected: 6.5 s → 1 s
6. frontend bootstrap: load the components of the system view of the request only, not of all
   195 system views, and find out why `api/config/?1=frontend` and `api/triple/?ir=1` take more
   than 1 s each (the other calls take 0.13 s); expected: 4.1 s → 1 s
8. page cache: find out why the page is inserted as `db_cache_page_id 0` and whether the next
   request of the same url gets the page from the cache; if not, fix the insert, so that a
   second request takes less than 0.2 s

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** PV lifetime balance page matches its sample (size L, two phases; re-pin, because `pv_lifetime_balance.json`
changes). The lead asks the developer the decision of step 2 of "general" (retire or keep the component types)
first.
- phase 1, four agents in parallel:
  - agent save: step 1 of "remaining" and step 4 of "general"
  - agent data: step 6 of "remaining" and the replacement mix and the context load of "open for the calculator page"
  - agent texts: steps 4 and 5 of "remaining" (the formula sample and the notes)
  - agent checks: the value ranking and the repeated loads of "open for the calculator page"
  - stop for a run with re-pin
- phase 2, one agent: step 7 of "remaining" and step 5 of "general", the comparison of the page with the sample

## PV lifetime balance page

### remaining

the differences of `pv_lifetime_balance_no_js.html` to `pv_lifetime_balance_sample.html`, as steps in
the order of the page; each step is fixed in the data of `pv_lifetime_balance.json` or in the
renderer, never by adapting the sample

1. save - the parts after the save of the changed numbers (docs/llm/frontend.md "The save of a
   calculator page"):
    - write test: `value_write_url_tests::calculator_save_write` saves a calculator number of test
      words; a test on the pv page as the overwrite of `$t->usr1` also checks the change log and
      removes the overwrite again by the logged `del()`
    - api: the save writes through `db_object::update`, which converts the frontend value to the
      backend object; the PUT api call is the open TODO of `db_object::update` for every edit
    - user without login: the save button could say "login to save" before the user enters numbers
    - the selected option of a phrase selector (e.g. the replacement mix) is not saved, because a
      selector names a phrase and not a value; saving it needs a value or a triple of the user
5. notes: only the three notes of the page with their own titles and sources ("How the CO₂
   saving is counted.", "Seasonal Swiss mix. … [3]", "Self-consumption model.") in `strong`,
   instead of the description of every formula (19 notes with the formula name in `b`)
6. sources - more sources is an excepted difference: the seven sources with their full citation
   are shown; open is `target="_blank" rel="noopener"` on the source links
7. the comparison: `system_views_read_tests::run_pv_lifetime_balance_diff` compares the normalised
   page with the sample and writes `pv_lifetime_balance_diff.md`, which has no difference left;
   open: the test asserts zero differences instead of the report file

### general

the generated page `src/test/resources/web/html/use_cases/pv_lifetime_balance_no_js.html` should
match the hand made sample `pv_lifetime_balance_sample.html` without hardcoding, generated
from the database of the use case json; the calculation follows the double calculation check
of `docs/llm/frontend.md`. the sample is the target and is never adapted to the renderer.

the page is the system view `Calculator` with the components `title calculator`,
`calculator input` and `calculation result` for `example PV installation`, configured by the
calculator triples of `pv_lifetime_balance.json` (guide: `docs/llm/new_view_sample_pv_balance.md`).

run the steps one at a time, each as its own commit with the tests written first, and ask for
the test run after each step (an llm never runs test/*, docs/llm/coding.md).

2. delete `docs/llm/samples/new_view_sample_pv_balance.json` and point the links of the guide
   and of `docs/llm/json_views.md` to `calculator_keywords.json` and
   `pv_lifetime_balance.json`; decide whether the component types that only the old view used
   (`view_title`, `name_sub_title`, `details_start`, `details_end`, `assumption_fields`,
   `formula_notes`, `sources_used`, `table_with_own_columns`) are retired or kept for other
   use case views, because retiring them shifts the component type ids
4. the save: the inputs are written as values by their group id and a stored result that differs
   from the page is shown (`msg_id::RESULT_DIFFERS_FROM_PAGE`); open are the start of the backend
   calculation job after the save and the comparison of the job results with the frontend
   results, each difference shown as a message
5. see step 7 of "remaining"

open for the calculator page:

- judge the page only after a database recreation: `test_part.php` imports into the existing
  database and never removes an object that a newer json left out
- inputs: the maximum of the three number fields
- context load: an api that answers with the values within a phrase set would be leaner than
  loading the derived assumptions and the sources by any phrase of a result
- notes: only the notes meant for the page, with their own titles (open point of the guide:
  a `calculator note` list or notes as descriptions of the row groups)
- value ranking: `ui_list::context_count` has no unit test, only the `run_pv_lifetime_balance`
  snapshot covers it; add a case in `use_case_ui_tests`: a general value against a value with a
  place phrase
- repeated loads: `view_exe::add_page_cache` runs twice per request (in `frontend::render_url`
  and in `view_exe::show`); the `is_calculator()` guard stops the second run only if the first
  has found calculator triples, so for a phrase without them that is opened with the
  `Calculator` view all api loads run twice

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** navbar menus and the order of the start page problems (size M; re-pin, because the problem files change).
The column entries are in the edit icon menu already and are named "+ variance" (see the table page snapshots), so
the lead checks "view edit" for the "... more" limit only. One phase, three agents in parallel:
- agent menu: the rest of "view edit" and "import / export", the import and export entries of the user menu
- agent problem order: "start page", the numbers of the problem json files in the listed order
- agent menu test: the snapshot and the negative test of the "... more" limit from `config.yaml`

## view edit

move the entries like 'main + variance' from the '...' menu in the table component to the 'edit icon' menu in the navbar
if there are more than 5 (config.yaml value) entries in one group show a '... more' entry in the menu

## import / export

add to the user menu in the navbar an import and an export entry that links to the import and export view (id 145 and 150)

## start page

adjust the numbers in the json data files so that the problem / solution are in this order

1. Establish and enforce rules against disinformation
2. Enable effective climate protection through a public carbon border tax
3. Use a neutral knowledge base for decision-making
4. Cap wealth on ethical grounds and use it to fund a basic income
5. Don’t use AI for complex problems or for interpersonal communication
6. Prevent monopolies with a market-share tax
7. Accept that health matters and finance it in a socially fair way
8. Achieve digital sovereignty through free software
9. Use smartvote for initiatives and build a liquid democracy
10. Measure the economy’s actual benefit instead of relying on GDP

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** process catch views and the process editor (size L, two phases; re-pin, because the PV calculator use
case is added). "LLM KI prompt suggestion" is the plan; the "process editor" of "other editors" is phase 2.
- phase 1, two agents in parallel: agent model with step 2 and agent components with step 3; stop for a run:
  `/test/test.php`
- phase 2, three agents in parallel: agent views with step 4, agent use case with step 5 and agent editor with the
  process editor built on the calculator editor; the lead writes step 6, the docs, after the three

### LLM KI prompt suggestion

the goal is a guided calculation for a question phrase like "PV calculator": four process catch
views (start, main, detail, result) whose fields are not coded but defined as data, so that any
question phrase gets its own calculator by a json import. the views and the component types are
system data (system_views.json, code_id, docs/llm/json_views.md), the fields of a question are use
case data without a code_id (docs/llm/json_structure.md "Use case files never carry a code_id")
and the numbers are calculated by the formulas of pv_yield.json. the entered numbers are saved as
values of the user with the existing value save, so the result page is the calculator view of the
question phrase and every page is url state without javascript (docs/llm/frontend.md). run the
steps one at a time, each as its own commit with the tests written first, and ask for the test run
after each step (an llm never runs test/*, docs/llm/coding.md). the system phrases of a field
definition (`process_catch_fields.json`, `triples.php`), the four views (`process_catch_views.json`,
`views.php`) with the fields, tab, next, back and refresh component types and the geolocator exist.

2. the field model of the frontend: a class web/component/catch_field.php that is built from
   the request cache only (docs/llm/frontend.md "The frontend never accesses the database"): for
   a question phrase and a step (start, main, detail tab n, result tab n) it returns the fields
   assigned to that step by the triples of step 1, each with its label, value phrases, type,
   unit, limits, step and suggestion. the fields of a step keep the order of their phrase ids.
   unit tests with a test_phrases factory list for every property, a missing property and a
   field assigned to two steps (shown on both).

3. the component type 'process catch results' (the results of the question phrase as the table
   with related columns of the calculator view) in shared/types/component_types.php and the
   system component data, with its object_pages snapshot (docs/llm/testing.md "Every
   HTML-returning function ... contributes to an object_pages snapshot").

4. the next button of the four process catch views submits the form (today it is a link,
   docs/llm/json_views.md): the frontend saves each entered number as a value with the value
   phrases of the field plus the question phrase for the logged in user (the existing value save
   api, docs/llm/frontend.md "Form field name is the url var"), reports a rejected number on the
   $msg of the request and redirects to the next view with the question phrase as id. an
   anonymous user gets the ip user rules like every other change.

5. the PV calculator use case: a new use_cases/pv_calculator.json appended to
   files::USE_CASE_FILES with the question word 'PV calculator' and its fields: start 'place of
   the PV installation' (location selector, value phrase postal code, which selects the
   irradiation of pv_yield_by_country.json); main 'PV installation size' (number with limits in
   m2, suggestion 10), 'panel type' (pre-selection) and 'electricity consumption per year'
   (number in kWh, suggestion 4500); detail tabs 'orientation' (horizontal and vertical angle of
   the panels), 'self-consumption' (self-consumption share), 'prices' (household electricity
   price and feed-in remuneration preset from the country data); result 'PV return' in EUR per
   year by the formula 'PV return by self-consumption share' of pv_yield.json. the file imports
   for a normal user and names no code_id and no id. tests: assert_view_by_name for every step
   with the use case data and a workflow test under src/test/php/unit_workflow (next free
   workflow id in test/php/const/workflows.php) that walks start, main, detail and result and
   snapshots every page (docs/llm/testing.md "Unit workflow tests snapshot every step"), plus
   the write workflow that checks the saved values of the user.

6. docs: json_structure.md gets the pv_calculator.json example of the field triples and
   frontend.md the catch process rule: one easy
   question on the start page, at most three fields on the main page, the fine tuning in tabs
   on the detail page and the money on the result page; pending.md loses this section.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** new use cases, the code id rule, the calculator data, config value 0, the import time, the job list and
the phrase default view (size L; re-pin, because new use case files are imported). "to recheck" is a review note of
an old change: the lead fixes it if still open. One phase, five agents in parallel:
- agent use cases: "use cases", the company sheet use case and the pinned views of CBAM and the company sheet in
  `config.yaml` (portfolio split is pinned already)
- agent code id: the first part of "clean up", the coding rule test that production code selects a db row by its
  code id only
- agent config: "config value 0 is treated as missing", backend and frontend
- agent import time: "unlink import chain time measurement", the counters reset per import file
- agent pages: "job list" and "phrase default view" (the jobs entry of the user menu and the pie chart)

## use cases

add the company sheet use case and pin it and the CBAM calculation (`use_cases/cbam_calculator.json`) on the start
page; the two pins of `config.yaml` (startup > pinned views) have an empty view and phrase name

## clean up

db row identification should not be based on the database id instead the code_id should be used. *_ID pinned db rows e.g. words should only be used for tests.

### config value 0 is treated as missing

`config_numbers::get_by` (backend) returns the fallback if the config value is 0, so an explicit 0 or `false` in `config.yaml` is ignored whenever the fallback is not null (e.g. a switch with a true fallback). The workaround is `get_by_names` (see `config_numbers::pod_switch`).
Suggestion: only a missing value (null) is missing, so `get_by` uses the fallback only if the value is null and returns a configured 0 as 0. The guard against an unwanted 0 (e.g. a zero list limit) moves to the getters that need it. Align the frontend `web/helper/config::get_by` to the same rule. It already keeps 0 only by chance, because `$val->value($msg)` returns the formatted text "0" and PHP 8 does not treat "0" as equal to null. Then remove the workaround note in `docs/llm/architecture.md` (*Using a config.yaml setting in a script*, step 3).

## unlink import chain time measurement

If more than one json is imported make it optional either to count the percent load of all import files or per json file.
As the log below shown it seems that at the moment the elapse time is nor resetted for each import json. In a first step reset all count parameters for each json import file so that the percent ist always the person of load per json file.

455.2125 import time_definition.json (5 kBytes)
455.7386 import time_definition.json 100% 18.77s / 18.77s  check 4739 formulas (42975.6 formulas per sec vs. 5)
455.7386 import time_definition.json done: 4739 byte
455.7397 import base_phrases.json (6 kBytes)
456.1197 import base_phrases.json done: 6144 byte
456.1209 import base_views.json (10 kBytes)
456.4491 import base_views.json done: 9884 byte
456.4501 import solution_prio.json (105 kBytes)
456.9500 import solution_prio.json 54.6% 19.981s / 36.629s  count 9 results (665.8 results per sec vs. 480) e.g. poverty,reward ratio,trillion,EUR per person year,high: 0.025 (group_id ) for user 1 (zukunft.com system)
457.7437 import solution_prio.json 60.3% 20.775s / 34.426s  Add 155 words (324.2 words per sec vs. 340)
458.3303 import solution_prio.json 64.2% 21.361s / 33.279s  Add 68 triples (240.9 triples per sec vs. 300)
458.8901 import solution_prio.json 67.7% 21.921s / 32.383s  Add 20 triples (314.7 triples per sec vs. 300)
459.4951 import solution_prio.json 70% 22.526s / 32.192s  check 176 triples (38451.8 triples per sec)
460.0975 import solution_prio.json 77.6% 23.129s / 29.795s  save 1 values (100.3 values per sec vs. 300) e.g. global,human,population,billion: 8.5 (phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 273,198,159,14) for user 1 (zukunft.com system)
460.6002 import solution_prio.json 79.5% 23.631s / 29.709s  Add 4 words (429.6 words per sec vs. 340)
461.1050 import solution_prio.json 79.6% 24.136s / 30.306s  save 33 results (214.1 results per sec vs. 210) e.g. citizen participation,reward ratio,trillion,EUR per person year,high: 0.225 (group_id 10-0M-06-2H+32+) for user 1 (zukunft.com system)
461.1681 import solution_prio.json done: 104746 byte
461.1695 import country.json (9 kBytes)
461.8019 import country.json 100% 24.833s / 24.833s  load 9 formulas (2744 formulas per sec vs. 4000)
462.3377 import country.json 100% 25.369s / 25.369s  load 1 components (1149.4 components per sec vs. 4000)
462.3548 import country.json done: 8542 byte


## to recheck

Extra backend call. In normal mode, frontend::phrase_view_id loads the phrase from the backend for every url with id and without m. It isn't served from the request cache.

## job list

the job dashboard of a user (views::USER_JOBS_ID, linked by 'Jobs' in the user menu) shows the jobs of one page of
cfg job_list::load_sql_by_user, the newest request first: an active job that has more newer jobs of the user than
one page (sql_db::ROW_LIMIT) is not shown; load the active jobs of the user and the last ended jobs
(job_list::ended_limit) in two queries, each with its sql fixture, so that every active job is shown

## phrase default view

add e.g. a pie chart to the default phrase page with the top impact on the phrase e.g. for the 'global warming' default page show the 'co2-eq emissions by sector'

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** admin dashboard (size L, two phases; re-pin, because new job types and statuses are seeded). The admin
jobs of the retired http_old scripts (`pending_prio_2.md` "### the import of the system data and the recalculation
of all results as admin jobs") and the `sys_log_detail` view of "fill the language, log, import, ..." are done here. All agents add their own functions to
`web/component/execute/system_page.php`; the lead merges the dashboard layout.
- phase 1, five agents in parallel:
  - agent health: "system health", the read only button, the ip and email lists, the health section and the sanity api
  - agent errors: "errors", the backend selection, the sys log detail page and the summary line
  - agent logins: "failed logins", the ip address from the entry point, the db test and the retry delay
  - agent usage: "usage and settings"
  - agent security: "security", the whitelist state and the blacklist with the change log
  - stop for a run with re-pin
- phase 2, one agent: "jobs", the job views, the recalculation job, the reload of the base configuration, the config
  change requests and the calc status, each start refused for a non admin

## admin dashboard

### system health

add after each user of the admin dashboard column "Server time per user" (system_page::admin_user_load)
a button that sets the user status to user_statuum::READ_ONLY: enforce the read only status in
cfg user::is_blocked, add an admin only status change to api/user (refuse system users) and a frontend
action like action_job; check before that the server-to-server put sends the csrf header
(rest_call::set_session_token is only called in the tests)

add to the admin dashboard a list of top 10 (config.yaml value) ip-address ranges that have done most requests
and one list with ip-address ranges that have done most db updates (the threshold for a critical number is also a config.yaml value)
after each user should be a button that moves the ip_address to the blacklist

add to the admin dashboard a list of top 10 (config.yaml value) email servers that have done an account opening
(the threshold for a critical number is also a config.yaml value)
after each user should be a button that moves the email server to the blacklist

add to the admin dashboard a system health section with the release number
(read from the git versioned file of pending_prio_2.md "move the release number in a file"),
the db version, the result of cfg/db/db_check, the age of the config cache
and whether config.yaml is newer than the cache, and the number of cached pages;
use the same data for an admin only sanity api that monitor tools like checkMK can call
(docs/todo.md "create a sanity API for monitor tools")

add to the admin dashboard the number of user sandbox rows that are equal to the standard value and can be removed (the del_usr_cfg() cleanup of the dsp_sandbox_* family that belongs to the system consistency checks, see pending_prio_2.md) and the number of possible duplicates (input of find_duplicates), each with a link to the cleanup job resp. the list

### errors

move the selection of the unassigned errors and the pending error fixes from the frontend to the backend: add to cfg/system/sys_log_list::load_sql a filter by status and by solver (none = unassigned), let api/sysLogList use the requested type instead of ignoring it, add the sql fixture for each new query and replace in web/component/execute/system_page.php::admin_errors_unassigned() and admin_errors_delayed_fix() the client side filtered() on the newest sys_log_list::ADMIN_READ_SIZE entries by the backend selection, so that an older open error of a pod with many open errors is also shown

fill the sys_log_detail view (the link target of error_log, error_update and the admin dashboard) and web/component/execute/system_page.php::error_log() with the page of one sys log entry: error_log() of the error log view (m=65, views::ERROR_LOG_ID, linked from the critical error message of cfg/log_text/text_log_functions.php as /http/view.php?m=65&id=<sys_log id>) returns only 'error_log placeholder' (snapshot src/test/resources/web/html/views_by_id/sys_log/65_sys_log_2.html), while web/system/sys_log.php::page_view already creates the page of one error entry and has no caller any more since http_old/error_log.php is retired; load the sys log entry by the id from the url, show it and add a page test; link each row of the dashboard error tables to it and allow the admin to assign the error to themselves, to set the status and to add a solution text; a normal user may only see their own errors

add to the admin dashboard a small summary line above the error tables with the number of open errors per sys log level (fatal, error, warning), the number of new errors in the last 24 hours and the number of error emails sent and suppressed today (see the system@zukunft.com email account in the section 'email accounts', max 5 per day by config.yaml)

### failed logins

user::login writes each failed login as a forced warning to sys_log (text sys_log_functions::LOGIN_FAILED_TEXT, the typed name as description) and the admin dashboard groups them by the typed name; still missing: the ip address (sys_log has no field for it and user::login must not read $_SERVER, so the entry point has to pass it), a db test that a failed login writes the sys_log row, the increasing login retry delay of docs/todo.md ("add an increasing login retry delay to avoid brute force attacts") based on these rows, and a selection of the failed logins in the backend instead of the newest sys_log_list::ADMIN_READ_SIZE entries

### jobs

link each job of the delayed jobs column to the job_detail view

fill the job control view (m=83, views::JOB_CONTROL_ID, process_list placeholder) and the job async view (m=82, views::JOB_ASYNC_ID, process_progress placeholder) in web/component/execute/system_page.php with the job list, the status of each job and the progress in percent of the running job (this replaces the ob_flush progress stream of the retired http_old/calculate.php), link them from the admin dashboard and add a page test

add a job type that recalculates all formula results (shared/types/job_types.php has only the per object triggers like value_update and formula_update; the queue building of the retired http_old/calculate.php with result_list::frm_upd_lst and formula::calc can be taken over) and let the admin start it from the job control view (m=83); it must run as an async job and not block the http request; the old controller was a denial of service target, because any user, even an ip user without a login, could start it by a GET request, so the new job must be startable only by an admin and needs a test for the negative case

add the 'reload the base configuration' action for an admin (import_file::import_system_data, the action of the retired http_old/async_process.php and the 'Force reloading the base configuration e.g. to check that the units definition are still OK' of http_old/user.php; see also the TODO in cfg/import/import_file.php) to http/server_admin.php or as a job type, with a confirm step, because the import overwrites the system objects; run it as an async job whose progress is shown in the job async view (m=82), not synchronously in the http request as the old page did, and add a test that a normal user cannot start it

add to the admin dashboard the open 'config change request' jobs of the users (see the section 'fill the configuration and quarantine views') with the config phrase, the requested value, the current value and an accept and a reject button; an accepted request changes the default of all users like the admin setting change of the settings page

add the calc_status view (outdated results and calculation progress) and show on the admin dashboard the number of outdated results with a link to it

### usage and settings

add to the admin dashboard a section with the x (config.yaml) most changed user settings: the config phrases with the most user overwrites, the number of users who changed it, the default and the most used user value, so that the admin can decide to change the default (docs/todo.md "the admin dashboard the x most changed user settings")

add to the admin dashboard a usage section with the number of active users today, in the last 7 and 30 days, the new signups and the number of changes per day by object type, read from the change log by one backend load with its sql fixture

add a section with the number of connected pods, their usage and the most likely and the latest SPAM posts (docs/todo.md "create an admin page with the numbner of connected pods, the usage an the most likely and latest SPAM posts"); show "not yet recorded" as long as the pod connection is not implemented

### security

add to the admin dashboard a security section that shows the state of the ip and user whitelist mode (server_admin/state.json), the newest entries of the database user and ip blacklist with the reason and the time and a remove button for each entry, and an input to add an ip address or range to the blacklist (docs/todo.md "allow admin users to change IP blacklist"); every change is written with the change log

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** group id follow ups, email accounts, the value and word edit views and two import and triple details (size
L; re-pin, because the value line component is split into new system components). "todo from group id change" are
review notes, whose points 1 to 5 are fixed. One phase, five agents in parallel:
- agent group id: points 1 to 5 of "todo from group id change"
- agent email: "email accounts", the two accounts in `.env.example` and the error mail limit of `config.yaml`
- agent value line: "add value", the split of `system form phrase value line`
- agent edit mode: "word default view", the edit mode url vars with their numeric prefix, the inline edit and add of
  values, the formula unlink and the triple list with its add icon
- agent names: "json import: word and triple names", the import check with its exceptions

## todo from group id change

Things to fix or check
1. result_id.php docblocks are stale. get_id() and alpha_num_result() still say "512-bit key as 112 chars or list of more than 16 keys with 6 chars" and "the 512 bit db key …", next to the new compact-key line (your on-disk edit kept both). The old lines are now wrong.
2. group_id.php header typo: the table list numbers values_big as "1." instead of "3.". It's in the comment I edited, but the typo was already there.
3. The unit majority counts every number. split_by_unit counts low/high range numbers as well, so a unit stored with ranges counts up to three per row against one per row for another unit. That's fine for the start page today; counting distinct rows would be exact.
4. The MySQL search needs MySQL 8. REGEXP_LIKE(…, 'c') doesn't exist in MariaDB, which docs/todo.md names as a possible target.
5. pg_unpadded does a little per-row work. It checks the field types of every Postgres row. PHP caches the type names, so it's cheap, but the char columns could be found once per result instead.


## email accounts

add to .env (.env.example) a system@zukunft.com email account that is used to email admin@zukunft.com any time a system error has accused but max 5 (config.yaml parameter) emails per day.

add to .env (.env.example) a noreply@zukunft.com email account that is used to send non signup messages to the user e.g. if they have reached a top ranking in the user trust list 

## add value

split the 'system form phrase value line' component into separate components if possible e.g. one component for the 'selected phrases', the 'add phrase selector' the 'find and select phrase button' and the 'value type selector' 

## word default view

in the values column of the word and triple default view show after the column title 'values' additional an edit icon that is grey if no user is logged in. If a user is logged in the section of the values will change to "edit mode" which means that after each value an edit icon is shown, that can be used to inline change the value. This probably implies that an editional set of edit mode parameters needs to be added to the url_var. The suggestion is to use a numeric prefix for the edit mode parameters

if in the word and triple default view the edit mode add a plus icon at the end of each value group that can be used to inline add new values. if the puls icon is pressed the group header plus all common phrases of the group are shown in one additional line in the table. Another additional line shows a phrase selector to add additionalal phrases for the new value. the next additional lines show a field for the values and the value type and a cancel and save button. 

edit icon for formulas that allow to unlink formulas

add a list with the triples and a plus sign to add a new triple

## json import: word and triple names

add to the JSON import check that word and triple names in English start always with a small letter with a few exceptions based on triples on the same json import file: if the name is a symbol or a country 

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the open points of the start page results (size M; re-pin, because the problem files change). Every
problem file follows the pattern of the global warming row. One phase, two agents in parallel: agent percent with
the '%' format of a percent column with an empty cell and agent meanings with the qualifier triples of `power` and
`displacement`, if the developer accepts the changed phrase groups

## start page

if in the component 'table with related columns' all values of the column are in 'percent' the values of this column are formatted with '%', but if one cell is empty, that default format is used. Change it, so that all 'percent' values use the '%' format independent from the other values of the table.

the global warming row of `start_page/problem_global_warming.json` is the pattern of all problem
files: seventeen of the eighteen numbers of the row are results, five target
values and their twelve bounds, and the file states only the inputs behind them; the loss reduction
of the public CBAM calculation is an assumed input. a calc validation may use a
result that the same file has reproduced before it, so the entries are ordered target first, range
afterwards, and a result that did not reproduce is never an operand.

the chain of the row, each step an own formula:

| result | from |
| --- | --- |
| potential loss in trillion EUR | world GDP * annual damage share |
| loss reduction in percent | an assumed input: 72.73 percent of the public CBAM calculation, so the gain is 1.6 trillion EUR |
| potential loss in GDP percent | minus the annual damage share * the long run growth factor |
| potential loss in htp percent | the GDP share * the htp to GDP damage factor |
| initial effort in person year | the annual damage in money * the effort per trillion EUR |
| potential gain in billion htp | minus the htp share * the world htp * the loss reduction |
| each low and high bound | the target * an own probability range factor |

four rules that the pattern depends on:

- the range formula selects the target by the word `assumed` and the factor by
  `probability range factor`, so a factor value never carries `assumed` and every target does
- a factor value must carry no phrase that names a column of the ranking (`potential`, `loss`,
  `gain`, `initial effort`, `loss reduction`), else the table sorts it into that column and shows it
  as the bound of the cell. it is scoped by the units and the subject instead, e.g.
  `global warming, trillion, EUR, probability range factor, low`
- the factor of each measure must be the only factor whose phrases fit the context of that measure
- the two bounds are calculated separately, so a range may be asymmetric; a loss stated as a
  negative share simply gets the two factors the other way round

what is still open:

- three inputs are placeholders for a real model, and every problem uses them: the long run growth
  factor of 16, the htp to GDP damage factor of 1.15625 and the world htp of 1189.19 billion. the
  growth factor should become a damage function of the expected warming and the world htp the
  population times the horizon of the ranking
- the world htp of 1189.19 billion does not fit the other htp numbers of the pod: the global welfare
  baseline of theses_complex_simple.json is 8 billion people * 0.6 waking welfare fraction = 4.8
  billion HTP per year, and `htp = htp percent * global human population` of solution_prio.json
  gives 8.5 billion, so the tuned number is about 250 times bigger. it is the horizon that is
  missing, and until it is stated the gain column of every problem file carries the same open factor
- the probability range factor is stated per measure. it is a step function of the confidence in the
  view-validation table of solution_prio.json, and `factor = 0.5 / confidence` reproduces every row
  of that table, so it could be calculated from the confidence value instead

the 46 climate solutions of the former `start_page/co2_eq_reduction_ranking.json` live in
`problem_global_warming.json` since 2026-09-25, because the ranking of the solutions and the
problem row are one topic: each solution has its reduction potential, fulfillment probability and
initial effort in billion USD, the expected return and effort return score of the co2 ranking, and
as parts of the solution "reduce climate gas emissions" the expected return centre, loss reduction,
gain and initial effort in the measures of the start page ranking, with bounds, 10 results per
solution. the file is self-consistent again, so no import order and no database is needed to check
it. what is still open:

- the emissions 52.4 and 65.6 (`minimum`/`maximum` of `global greenhouse gas emissions 2019`) would
  make every context with `minimum` or `maximum` ambiguous, so the chain computes the expected
  return centre without the emissions first and divides by the emissions in a context without the
  two words; the bounds use one probability range factor per solution for the loss reduction and
  the gain
- four expected return centres (nuclear energy, soil carbon buildup, green hydrogen, supply chain
  laws) are exact halves at the third decimal, e.g. 0.225: `calc_internal` passes the result of
  a bracket through a string, which rounds 0.44999999999999996 to 0.45, so the parser yields the
  exact 0.225 and the plain number reproduces; a check that calculates with floats only (e.g. a
  python replay) gets 0.22499999999999998 and rounds the other way, so a replay must use the php
  parser; a calc validation that compares with a tolerance instead of rounding would end the issue
- the co2 entries keep their style (numbers as json numbers, `"assigned"` lists) next to the
  problem entries (numbers as strings, `"assigned_word"`); the repo formatter can unify them
- the `expected return` bounds of all 46 climate solutions are calc-validations of the
  `expected return formula` (minimum times minimum, maximum times maximum) since 2026-09-25; the
  stated values stay next to the results, as the coal phase-out entries did before

the 44 populism solutions of `problem_populism.json` (since 2026-09-25) follow the climate solutions:
a triple `populism solution` (solution of populism), `populism solution is part of avoid wrong
decisions`, one word plus `<name> is a populism solution` per measure, and per measure the assumed
reduction potential (share of the GDP decline it avoids when fully in place), fulfillment probability
and cost in billion USD, from which the loss reduction (potential times probability), the gain (the
gain formula of the problem, so a measure's gain is its share of the 34.1) and the effort (cost times
the 0.054545 person years per billion USD of the carbon border tariff) are calculated with bounds by
one range factor pair 0.4 / 2.5 per measure, 9 results per solution. what is still open:

- no source has such numbers for populism: every potential, probability and cost is an own
  estimate, marked `assumed` and reasoned in the value description, and the potentials are not
  additive (they sum to about 3.3, because the measures overlap)
- values and results use the qualified name `fact-checking (populism solution)` for every measure,
  because fact-checking, media literacy, prebunking etc. are measures of the disinformation problem
  too and the same user must not state two numbers for one phrase group; the climate solutions
  qualify only the names that clashed at the time (`research (climate solution)`)
- a measure with a space is a composition triple of single word atoms (`civic education` =
  education kind of civic, `campaign finance reform` = reform of `campaign finance`), the head noun
  as from, an adjective joined by `kind of`, a noun by `of`, a preposition of the name by its verb
  (`access to electricity`, `step-up in basis`); a measure whose name has no preposition that a
  verb covers is rephrased (`taxing capital gains as income` = `income tax` on `capital gains`,
  `privacy by design` = design with privacy, `safety evaluations before deployment` = safety
  evaluations of deployment, because `before` is a word and no verb); the same table serves all
  problem files, so a shared building block is declared verbatim in every file that uses it
- `open data` is merged into `transparent government data` and `local self-government` into
  `decentralization`; the merged names are only mentioned in the descriptions
- the costs are in billion USD next to the EUR of the problem row, so that the climate calibration
  of the effort is reused verbatim
- the gain factor 0.102411 is shared by the solution and its parts, so its phrase group no longer
  names `avoid wrong decisions`

the 35 biased information solutions of `problem_biased_information.json` (since 2026-09-25) follow
the same pattern as parts of the Delphi method: `biased information solution`, `<name> (biased
information solution)`, assumed reduction potential, fulfillment probability and cost in billion USD,
9 results per solution, the gain factor 1.00909 shared with the solution. what is still open:

- own estimates without a source, as for populism; the potentials sum to about 2, so they are not
  additive either
- `wisdom of crowds` is merged into `independent judgment aggregation` and `inoculation` into
  `prebunking`; the Delphi method itself is the whole and has no part of its own
- `prebunking` and `fact-checking` are re-declared name-only and `media literacy` as the verbatim
  triple, because `problem_populism.json` imports first and owns them; each problem qualifies its
  own copy
- the five problem files share one general formula pair `loss reduction of a solution part` /
  `initial effort of a solution part`: the home is `problem_populism.json` (the first import), the
  other four repeat the two formulas verbatim, so the import merges them by name

the 31 wealth concentration solutions of `problem_wealth_concentration.json` (since 2026-09-25)
follow the same pattern as parts of the basic income, the gain factor 0.29899 shared with the
solution. what is still open:

- own estimates without a source; the potentials sum to about 2.4
- `universal basic income` is the solution `basic income` itself and has no part of its own;
  `estate tax` is merged into `inheritance tax` and `baby bonds` into `universal basic capital`
- `wealth cap at the value of a statistical life` is built on the `wealth surcharge` of the file
  (`wealth surcharge` on `value of a statistical life`), so the measure of the list and the concept
  paper phrase are linked
- `affordable housing`, `anti-corruption measures` and `minimum wage` are re-declared as the
  verbatim triples without description, because `problem_populism.json` resp. `problem_poverty.json`
  import first and own them

the 34 poverty solutions of `problem_poverty.json` (since 2026-09-25) follow the same pattern as
parts of the poverty research, the gain factor 17.92188 shared with the solution. what is still open:

- own estimates without a source; the potentials sum to about 2.6
- `negative income tax` is merged into `universal basic income` and `mobile money` into `financial
  inclusion`; `anti-corruption` of the list is the existing word `anti-corruption measures`
- `anti-corruption measures`, `social safety nets` and `affordable housing` are re-declared as the
  verbatim triples of problem_populism.json without description; `economic growth` is the triple
  of economics.json (growth kind of economic), which imports later, so the poverty file is its home
  and carries the description

the 35 black-box AI solutions of `problem_black_box_ai.json` (since 2026-09-25) follow the same
pattern as parts of the public AI, the gain factor 0.294318 shared with the solution. what is still
open:

- own estimates without a source; the potentials sum to about 2.1
- `EU AI Act` is merged into `risk-based regulation` and `model cards` into `open model
  documentation`; `red teaming` is re-declared as the verbatim triple, because
  `problem_biased_information.json` owns it
- `open-source models` and `public AI infrastructure` are parts of the definition of the solution
  `public AI` (open source availability, public good), so they overlap with the whole more than the
  other parts do

two words carry two concepts in the main data and lost the later description on 2026-09-25, because
the import merges by name and the home file wins: `power` (the exponent of
math_propagation_of_uncertainty.json, the energy per time of economics.json) and `displacement`
(the pushed out generation of pv_switzerland_co2.json, the vector of physics.json); a `must be one
of` qualifier triple per meaning (`power (math)`, `power (physics)`) would give each its description
back, but changes the phrase groups of the values that use the bare word

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** open review notes of earlier changes (size M). "temp", "add formula" and "start page temp" are review
notes: the lead asks the developer the decisions they name ("Worth a decision" 1 to 4, the judgement call of
"temp") and removes what is done or declined. One phase, three agents in parallel:
- agent triple fixtures: the not found triple 998 of `del_triple_wf6` and `change_triple_wf5` in "add formula", the
  cause first, with a test
- agent messages: "Nice to have" of "add formula": the error workflows that assert the reason and the word name of
  `SYSTEM_TEST_INVALID_EXP`
- agent result page: "start page temp" 1 and 4: the tests of the three loaders and the include order

## temp

One judgement call to confirm in the fix itself. REFRESH looks like a render var but is deliberately not in CONTROL_VARS, because formula::url_mapper() reads it, so it does influence the mapping. If you disagree, that is the place to say so.

## add formula

Nine triple fixtures gained a warning that needs your judgement. workflow_write/del_triple_wf6/* (8 files) and the last step of change_triple_wf5 now render: the triple with id 998 cannot be found; it may have been deleted That is a direct consequence of the api fix: before, end_api() appended an html error page behind the json, json_decode() failed, api_curl_call() returned an empty array and load_by_id() did nothing — the backend's answer was silently dropped. Now the body is clean json, so the frontend reads it and reports. The message itself is the pre-existing OBJECT_NOT_FOUND path, so the question is whether that load should fail in those steps. My suspicion is the triple id changes during the write run (a rename by a non-owner writes a new row), and del_triple_wf6 then opens the old id. Worth one look before the fixtures are accepted — it is the kind of signal the snapshot baseline exists for.

Worth a decision

1. The page cache has no age check: a write deletes the cached pages of the user (frontend::drop_cached_pages), but db_cache_page::html_by_url() still returns the stored row regardless of age, unlike json_by_key. The coding rules ask for is_outdated() on a cache.

2. end_api() no longer writes a NOK message to sys_log. That is the fix for the corrupted json and the false "end_api error" rows, but a backend rejection that is not an error now leaves no admin trace at all. If you want to keep the trace, a log_warning on the non-error branch would do it without touching the response.

3. The ip guard trusts the name. An anonymous row is recognised by name == ip, so an account that registers under a name that looks like an ip could still be identified by ip. Signup does not forbid such a name today. The alternative — the profile — is not available that early, as the 500 showed.

4. test_mappers::formula_url() still emits the generic url_var::TYPE while the form posts fy. It only builds render urls, and the word does the same, so it is consistent within that file — but it no longer matches the mapper.

Nice to have

- frontend::session_user_id() reads $_SESSION inside a function. It follows the documented boundary pattern of session_token() right above it, but

2. The error workflows cannot fail. They only snapshot, so the silent no-message state above passes as "correct". Once the message works, each error workflow should assert the reason (assert_text_contains), which is also what makes them a regression test rather than a recording.
3. url_var::REFRESH_TERMS now has no producer in the frontend (only refresh_from_url still accepts it). It is a url contract, so I left it — your call whether to retire it.
4. formula_names::SYSTEM_TEST_INVALID_EXP names a word ("System Test Word Never Added") from formula_names; a reserved-but-never-added name would sit better in word_names.

## start page temp

The new snapshot does not actually show a longer list. 1_start_page_more.html is line-for-line identical to 1_start_page.html apart from the 9dls=20 back targets and the dls=20 carried into the full-table link — same six table rows. So the test pins the url and mapping contract, which is the regression, but not the "more rows" behaviour, because the test cache's value list is shorter than the short limit. The _more name may mislead a later reader; making it a real witness needs a start-page fixture with more rows than the short limit.

1. Should fix — the three backend loaders are untested. The regenerated coverage doc lists load_values_used, load_results_used and load_formulas_used each with 0 unit test calls (code_test_coverage.md:1512-1523). The three renderers and name_link are covered (2 → 4 calls), but the new selection rule — source-group phrases matched with and, fallback to the result phrases matched with or — is the core behaviour of this change and nothing exercises it. The project's pattern for a db loader is an sql-creation test (result_list_tests::assert_sql_by_val), which would fit here.

3. Nice to have — the result changes query has no table filter. The new fixture change_value_by_res_prime_last.sql selects change_values_prime by group_id alone (inherited from the value path), so a value change with the same id would show up in a result's changes tab. Result ids carry the formula id, so the id spaces do not collide today — worth a comment or an explicit table filter if that ever changes.

4. Nice to have — web/result/result.php:47: the two new includes make the local alphabetical run PHRASE → RESULT → VALUE → USER; VALUE belongs after USER.

5. Nice to have — docs/code_object_name_exceptions.md gained $res_tab (the tab-box test variable, mirroring $val_tab on the value side).

6. For the record: a result built from an url renders the three columns as nothing — no message, no error (the choice documented in the renderers, following ui_list::formula_list() for a word). An empty column therefore means either "nothing used" or "not loaded"; only the loaded page distinguishes them via the info messages. And system show result value is now linked by no view, left defined so the component ids do not shift again.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** fill the configuration, job and skeleton views (size L, two phases; re-pin, because the view ids are pinned
after the reset). `sys_log_detail` is part of the admin dashboard prompt; quarantine stays postponed. Each agent adds
its own functions to `web/component/execute/system_page.php` and a page test per view.
- phase 1, five agents in parallel: agent config with the user and the admin configuration view and the config change
  request job, agent language, agent log with the change log views, agent import export and agent find lists with the find
  and object list views of "fill the language, log, ..."
- phase 2, two agents in parallel: agent jobs with `job_detail`, `calc_status` and the job placeholders, and agent
  placeholders with `search_full`, `undo`, `error_log` and `system_log` (fill or remove); the lead pins the view ids
  after the re-pin run

## fill the configuration and quarantine views

the views user_config, admin_config, user_quarantine and all_quarantine still show only the "system body not yet
available" hint

user configuration - show the standard user configuration and the overwrites of the user (config_numbers::load_usr_cfg via api/config)

system configuration - the system configuration is shown read only (`config_tree`); add the possibility to request
changes: a change request is saved as a job of a new job type 'config change request' with the config phrase and the
requested value as parameter, so that the admin sees and handles it in the all jobs view

admin system configuration - show the full system configuration to an admin with the possibility to adjust it (api/config
has no write path yet)

user quarantine and all quarantine - postponed until it is defined what quarantine is and how data is moved there

the existing job views job_async, job_control and job_check still show placeholders

## fill the language, log, import, export, process, find and list skeleton views

these system views show only the "system body not yet available" hint:
- language: phrase_translations, language_forms (api/languageForm), translations_missing, list_languages
- system log: sys_log_detail (link target of error_log, error_update and the admin dashboard)
- change log: change_log_user (with undo per row), change_log_recent, object_history (incl. api/changeLogLinkList),
  change_detail (old and new value with revert)
- import: import_result (linked from user_jobs, today only its title), import_url
- export: export_selections (the saved selections of the export forms), export_object, export_ready (download of a job)
- process: job_detail (link target of user_jobs and all_jobs), calc_status (outdated results and calculation progress)
- find: value_find (api/valueList), ref_find (by external id), find_duplicates (admin, input for quarantine)
- object lists: list_words, list_triples, list_sources, list_refs, list_formulas, list_views, list_components

job_detail and calc_status use a user as the main object in the view mapping, because the unit test url mapper has no
show url for a job yet

also fill or remove the existing placeholder views search_full, undo, error_log (the entry by its id is declined, see
the end of `pending_prio_2.md`) and system_log (no components); the verbs view is noted at the end of
`pending_prio_2.md`

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the missing workflows and small page fixes (size L; re-pin, because the confirm pages add system views).
"maybe to fix" is decided by the lead (a load before the sort is either fixed for all three loaders or moved to
prio 2). One phase, five agents in parallel, each with its workflow snapshots:
- agent links: the link and unlink workflows of "general" with the fa-plus icon and the confirm page of a formula
- agent quick: the quick workflows of "general"
- agent groups: the group add, change and del workflows
- agent views check: "views", which `views_by_id` snapshots are useful, as a list for the developer
- agent pages: "admin" (the system errors entry of the admin menu) and "main pages" (the logout page)

## workflows

### general

add the missing workflows link workflows such as

- link a formula to a phrase
- unlink a formula from a phrase
- link a component to a view
- unlink a component from a view
- link a view to a term
- unlink a view from a term
- add a child view to a view
- remove a child view from a view

add a fa-plus icon at the end of the phrases linked to a formula in the formula default view and add and edit view that,
based on url_to_action, call a confirm page that shows something like 'link phrase xxx to formula xxx' with a cancel and
confirm button

add the missing workflows quick workflows such as

- add a word or select a phrase
- change a value
- change a result
- select a term and add it to a formula

add group add, change and del workflows

## views

check if the views_by_id are 'useful'

## admin

add to the admin menu a page that shows the system errors

## main pages

in the logout page (`system_page::logout_body`) label the back button 'OK' instead of `FORM_FIELD_BACK` and make the
"you have been logged out" bigger than a plain `p`

## maybe to fix:

Limit before sort — load_values_similar () reads with value_list::read_limit (), but the impact sort happens in the
   renderer (list_most_relevant). With more matches than the limit, the highest-impact similar values can be cut before
   sorting. Same pattern as word/source::load_values_related, so consistent — just noting it.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** cleanup scripts, value_base abstract and the open points of the object pages (size L). One phase, six
agents in parallel:
- agent scripts: the check scripts of "cleanup" (default page of each main class, the shown fields, the queries
  without a limit) and the open API check in `/test/test.php`
- agent docs speed: why the diff of `docs/code_functions_all.md` takes long
- agent views menu: the edit link of each alternative view in the edit icon menu and the view selector link of the
  word default page
- agent value: `value_base` abstract
- agent counts: the count query of "verb default view" and "user page", and whether the triple name fields are needed
- agent change log: the empty field name of `change_log_list::table_field_to_query_name` for all branches, with the
  renamed prepared statements and their fixtures

## cleanup
check why diff for docs/code_functions_all.md still takes very long

write a php script that checks that a default page for all main classes exists and that the default pages show all
fields that are not explicitly defined as not_show

create a script that checks that all fields of the main classes are shown on the related default view, add and edit view
except the fields that are explicitly excluded

create a script loops over the resources that lists all queries '*.sql' that does not have a limit and that does not
have a unique db id in the where condition.

complete the check of the open_api specification in /test/test.php: `api_tests::run_openapi_test` checks only that a
controller exists for each tag, the reverse check is a `TODO Prio 2`

in the edit icon menu add after the name of each alternative view a link to edit the view and make the view name a
link to the view default page

remove the component of the view selector link (`RELATED_SYSTEM_VIEW_SELECTOR`) from the word_default view: it renders
nothing since the view versions are part of the edit menu of the navbar

make value_base abstract: value_base is only the shared parent of value, value_time, value_text, value_geo and
value_time_series, but it can still be created, and because the table name is derived from the class a value_base
object queries the not existing table value_bases_main (e.g. test_values::cleanup used new value_base() until the test
value cleanup was activated). declare the class abstract, turn the functions that each child must overwrite into
abstract functions (e.g. value(), which sandbox_value today only reports at runtime as 'expected to be overwritten'),
check if sandbox_value can be abstract as well, and replace any remaining creation of value_base or class based
creation from def::VALUE_CLASSES (e.g. in the test mappers) with the matching concrete value class

### verb default view

a cut list shows that it continues, but not by how much: the verb page ends the triples with '...' without a number,
because the loaded list is itself cut by the read limit, so the number of the remaining triples is not known (unlike
value_list::more_tail, which knows the count within the loaded list). the exact number needs its own count query, the
same open point as the per type count of the user page

triple_fields::FLD_NAME_GIVEN and FLD_NAME_AUTO are null for all 971 triples of the test database, although the import
sets a name for each of them: the generated name lands in triple_name only, so a query that needs to know whether the
user has given an own name cannot tell. check if the import should fill name_generated and if the two fields are needed
at all beside triple_name

## user page

a group of the 'all_user_overwrites' column shows only the changes of the shown page and not how many overwrites of that
type the user has: change_log_actions::GROUP_BY_TYPE splits the rows into one table per object type, but the list is cut
to the configured row limit before the split, so a group holds the newest changes of its type and not all of them. a
count per type needs its own query that counts the user sandbox rows per table; user_list::load_sql_count_all_rows
already builds that union per user and would only have to keep the per-table counts instead of summing them

## component page tabs

change_log_list::table_field_to_query_name returns '_of_cmp' for a component changes tab (leading underscore) and logs
it although an empty field name is the normal case of load_obj_last; the same wart exists for the triple, verb, group,
value, formula ('_of_frm'), source, view and component branches, whereas the word, result, ref, user and type branches
handle the empty field name properly - fixing all of them renames the prepared statements and churns the committed
fixtures, so it needs its own change

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** triage of "more" (size L, two phases). The section mixes open tasks and review notes of old changes.
- phase 1, lead: check each item against the code, remove what is done or no longer true and sort the rest into the
  groups of phase 2; ask the developer the items of "Worth deciding"
- phase 2, up to five agents in parallel, each with one group: agent reset (the silent not-ok of the forced reset,
  the type of a no update import and the dropped fill results), agent buttons (the button review,
  `dsp_edit`, the tooltips with the object name and the dead code in `web/`), agent lists (the verb list add button,
  the docblocks, `text_h4`, the sort test), agent fixtures (the snapshot that was never regenerated) and agent views
  (the last component without `div_row`, the owner field, the view relation position, the empty changes tab)

### more

find and fix the silent not-ok on the fresh-database reset path: during reset_db_forced the request message reached the
config check of db_check with status NOK but without any error text (only the DONE and 'finished successful' infos), so
a sub step of the fresh-db startup (user creation, type fill or base import) returns a failed message without recording
the reason - a 'never fail silently' violation; the broken-sql side effect is fixed (db_object_seq_id::sql_write now
uses a build-scoped message), so the next forced reset should surface which step it is

decide how a no update import should treat the object type: sandbox_typed::diff_msg skips the type when $ex_def is set,
so a re-declaration with another type is never reported and the later import file silently wins; company.json declares
the components "Cash Flow Statement" and "company with ratios" as calc_sheet and companies.json declares the same names
as values_related resp. word_value_list, so today companies.json overwrites the type of company.json without a message;
either report the type like the other fields or give the two files their own component names resp. one code_id to merge
(see docs/llm/json_views.md)

thread the two fill () results of the no update import in sandbox_list_named::update: both $sbc->fill ($dbo, ...)
and $dbc->fill ($sbx, ...) drop the returned user_message, so a permission problem of a fill setter (e.g. component::
set_ui_msg_code_id for a user without can_set_ui_msg_id) is lost instead of being reported

review buttons

deprecate dsp_edit

review $msg

repeat the check of the fields in the default page, the my tab and the fill of 'all_user_overwrites' for refs,
term_views and any missing main or link class

Worth fixing
formula button tooltips lost their object name
button is now btn_edit () with no $url_arr at view.php:171 and word.php:751.
Unused additions in tests: graph_tests.php:60-62 adds $base_url, $
lan, $url_arr — none used in the file; languages is imported unused in both graph_tests.php and horizontal_ui_tests.php.
Tooltip regression, visible in base_ui_tests.php:512: the delete title went from delete this formula of scale minute to sec to delete this formula — the object name dropped out of the button title. Intentional?
Nit: shared/const/words.php:335 inserts SOLUTION after STATEMENT, breaking the alphabetical order of that list.
docs/llm/pending.md drops the self:: vs $this:: item (correctly — db_object::btn_add
uses $this::VIEW_ADD_ID) but keeps the AUTO_UPDATE_TEST_FILES item, which is still open per point 1.              
horizontal_ui_tests:106-111 calls these for many classes but only asserts the icon is present, not the url — so nothing catches it.
dsp_list () drops the add button on an empty list. $vrb is assigned inside the foreach, so it stays null when there are
no verbs and the if
($vrb != null) block is skipped — a user looking at an empty verb list has no way to add the first one. The old free btn_add () was unconditional. The button also now belongs to whichever verb happened to be last in the list, which reads oddly for an "add new verb" action.
$add_script in dsp_list () is now dead (verb_list.php:131) — nothing consumes it since btn_add () builds its own url.
Two url styles on one page, visible in the new snapshot: list () emits m=verb_edit / m=verb_add (code ids, via
html_base::list ()'s url_back) while the migrated dsp_list () button emits m=6 (view id). Same page, same action, two
conventions — the html_base::list () side has not been through the #247 migration yet.
My architecture.md section pins the wrong parameter order. It writes add_obj ($obj, $
allow_duplicates, $msg), which matches ListOfIdObjects and sandbox_list_named but not the new type_list::add_obj ($
obj, $msg, $allow_duplicates). The new order is the one the rules actually require (a user_message parameter must be
required, so it cannot follow an optional one) — the two older siblings still have
Message $msg = new Message (). The doc should either not name an order or say the new one is the target.
sort_by_name ()'s docblock is now false (type_list.php:403). It justifies returning a copy with "because get () maps the position in the hash to the position in the list" — but get () no longer does that, it was changed in this same diff. Returning a copy is still right (a preloaded type list is shared for the whole request and must not be reordered under other holders), but the stated reason has to be the new one.
text_h4 () breaks the pattern of its siblings. text_h1/2/3 pass the matching level as the non-bootstrap tag (H2,H1 / H4,H2 / H5,H3); text_h4 passes self::H6, self::H3, so with UI_USE_BOOTSTRAP = false an h4 renders as <h3>. Invisible today because bootstrap is on — the snapshot correctly shows <h6>.
The snapshot does not actually exercise sort_by_impact (). Every verb from load_dummy () has impact 0.0, so the short and more versions fall through to the name tie-break and render alphabetically — identical to what sort_by_name () would produce. The new sort is unproven by the committed test; a fixture with distinct impacts (or an assert on sort_by_impact () directly) would close that.
$url_arr is unused in both verb_list_ui_tests.php:64 and word_list_ui_tests.php:57. Nothing on either page takes one.
word_list_ui_tests.php / word_list.html are unrelated to this change. The only effect is that the three stylesheet hrefs
became absolute (http://localhost/…) because $base_url, $lan were added to its html_page_test call. Fine in itself, but
it is a separate concern riding along — worth a glance that you want it in this commit.
The component insertion point causes ~1,600 lines of avoidable churn. I placed system title user directly after system
title user settings, which lands it at component id 98 and shifts every later component id by one:
unit/component/list.csv 450 changed lines, unit/component_link/list.csv 1,866. Appending both new components at the end
of their components blocks would have given the same result with a two-line fixture diff. I checked the pinned consts in
shared/const/components.php — the highest is FORM_PLURAL_ID = 92, below the insertion point, so nothing is silently
mis-pinned. But if you would rather not carry that renumbering, moving the two definitions to the end of their blocks
and re-running is cheap now and awkward later.
Seven user snapshots were renamed, not edited — 74_user.html → 74_user_9.html, and likewise 49, 50, 62, 85, 87, 89. The
filename carries the dbo id, which is now 9 instead of 0. Correct consequence of user_filled_loaded, but it makes the
diff read as delete+add; worth confirming the deletions are the paired old files and that the runner's "remove test
files not used any more" pass did not drop anything else.
component_types.csv gains a seeded row, so the database needs the new type. I read that as data rather than structure
and left version.txt alone — your call if it should carry the minor bump plus a db_check step.
The new component is not wrapped in the row col-md-12 column div — visible in 74_user_9.html: the first four components
each sit in <div class="row col-md-12">, the fifth does not. Since the request was specifically "in a fixed column",
this defeats the point of the placement.
The cause is pre-existing, not introduced here: view_exe::show () wraps a row only when it reaches the next component
($result .= $html->div_row ($row, $row_style) in the BELOW branch), and the final flush at line 271-273 is a
bare $result .= $row; with no div_row (). So the last component of any view has always been unwrapped — in the committed
snapshot it was user system errors that lacked the div, and now it is the new one. Fixing the flush to use div_row ()
with the same style resolution would wrap both, and would change the tail of many view snapshots.
The files also switched from 2-space to 4-space indentation, confirming a different writer than whatever produced the
committed versions.
rest_call::api_call ()
gained $extra_headers for a test-only need. The parameter exists solely so assert_api_get_not_permitted () can send X-Forwarded-For and reach the rejection arm — no production caller passes it. Defensible (the local test runner is an own-pod call, so there is no other way to exercise that branch), but it is production API surface added for a test.
The two skip-guards in assert_api_get / assert_api_get_by_text got looser. They now also skip when the response lacks an email field. That correctly absorbs the new core-json response when the admin login fails — but it also means a genuine regression that drops the email from the admin response would be silently skipped rather than failing. Narrower would be to check for the msg key or an explicit core-shape match rather than "email missing".
load_by_id_with_related () ignores the load_by_user result. The $msg is threaded and merged, so problems do reach the
user; but a failed change-log call leaves chg_log as an empty list, which the renderer cannot distinguish from "this
user has no changes" — the page then says "This user has not changed anything." even when the load failed.
The changeLogList branch has no permission check, justified in the comment as "the change log is public like on the
object pages". That is consistent with the existing by-object branch, which is equally unguarded — worth being
deliberate about, since this is the first endpoint keyed on a user id rather than an object id.
The budget can overshoot by design. A group renders whole once started, so the last group may push the total past the
limit — with your 20 and a 15-member group starting at budget 1, the page shows 21. The comment says so, and it follows
from your "cap each group / keep groups whole" choice, but the limit is a target rather than a hard ceiling. If you want
a hard cap, the last group would have to be truncated mid-way.
impact_group no longer defaults to the configured limit. Its $budget is now required and it uses max (0, $budget). Every
caller passes a real value today, but a future caller that passes 0 gets a section with no rows and a tail counting
everything — silently correct-looking, easy to get wrong. A
?int $budget = null defaulting to configured_limit () would be safer.
The per-group cap re-reads the config per section. time_groups () and relevant_phrase_groups () each call configured_limit () for $
per_group, and group_block () calls it again per group. Correct, just repeated work on a hot path; passing it down with
the budget would do.
The word pages moved too — word.html, word_api.html, word_default_word_1/197, word_del, word_edit, value_list.html all
changed. Expected (the same renderer), but they are the pages to eyeball for over-truncation, since the fixtures there
are small and now render against a limit of 6 in tests.
The owner is still not rendered — the task is incomplete. No snapshot anywhere contains ow=. url_mapper::url_par ()
drops null values,
so $obj->get_user ()->name () is null when the test url is built, and the system show field owner component renders nothing on both 116_formula_link_1.html and 115_component_1.html. The transport chain exists end to end; the test fixture just never supplies the name.
view_relation start position is now an empty field. Removing the 'position missing missing' placeholder was right, but test_mappers::view_relation_url doesn't carry url_var::POSITION (and view_relation has no to_url_array override), so 43_view_relation_update_1.html renders the field with no value. Component link works (value="1"), formula link is fully wired. That is exactly the "unexplained asymmetry" the fix-the-pattern rule warns about — one of the three is wired, one reads from an existing url var, one can't.
Empty "Changes" tab on the formula link page. change_log_table_pure returns a table with when / who / what headers even with zero rows, so tab_box doesn't drop it. 116_formula_link_1.html shows a Changes tab containing only headers.
Seed component ids shifted. The three new components in base_views.json pushed Cash Flow Statement 344→347 and company with ratios 345→348. list.csv is regenerated and no *_ID const pins either, so nothing broke — reporting it rather than absorbing it silently, as the json rules require.
Two include_once lines commented out (yours): sandbox_named.php no longer includes its own parent sandbox.php, and type_list.php drops change_table_field.php. Same shape in web/sandbox/sandbox.php, where change_log_list.php is commented out while api_mapper does new change_log_list (). All load today, but each now depends on some other file loading the class first — the same class of fragility as the sandbox_link fatal.
Minor: $url_arr is declared but unused in source_ui_tests.php and user_ui_tests.php (used 4× in component_ui_tests.php).
And code_object_name_exceptions.md grew for formula_link — my test vars $lnk_fld_url, $
lnk_plain, $lnk_tab — against the rule that the list stays short.
Not a defect: the coverage doc lists show_link_type, show_order_nbr and link_type as "0 unit test calls". They are tested, but in unit_ui/, which that generator doesn't count.     
api/ui_config/ui_config.json — timestamp-only diff. Only the header timestamp changed. Consider reverting; it's pure churn.
load_sql_by_user_value () is public but has no external caller. load_by_user () is the only user. Its sibling load_sql_by_user () is public too, and the test calls it directly, so this matches the local convention — just noting it.
sort_by_time_and_cut () duplicates the web twin. The frontend web/log/change_log_list already has sort_by_time_and_what () + head (). The two apps are deliberately independent (docs/llm/frontend.md), so this is the accepted pattern rather than a DRY violation — but the backend now sorts and the frontend re-sorts the same list.
The changes table comment is the load contract. load_by_user () reading 13 tables rests entirely on that comment ("all tables except value and link changes"). If a value change ever lands in changes, it would be listed twice. Not currently possible, but nothing asserts it.
version.txt correctly untouched — no json format or db structure change.
Generated docs: code_user_message_exceptions.md only shifts a line number, doesn't grow. code_test_coverage.md adds the three new functions.
The fold is duplicated verbatim in the backend and the frontend std_table* function. That mirrors the existing prefix-strip duplication rather than adding a new pattern, so it is consistent, but both copies now have to move together.
Verification: start page and user page render without a fatal; a script replaying both std_table* functions over every row of change_tables.csv shows all fifteen user_values* folding to values while user_value_links, value_ts_data, the change_values_* log tables and the *_standard* tables stay untouched; and a text group id round-trips through the api mapper into …?m=19&id=PmS%2BXk9wQzR0dGVzdA&n=&8n=123456&z=1. No sql fixtures need regenerating — the l2.table_id  filter travels as a bound parameter (= ANY ($
2) / IN (?)), so the longer list does not change the prepared-statement text. No secrets in the diff.
A caller I missed, already fixed by you: test_words::zh_full_ui () calls the web word's set_type, so it needed
user_message_ui not user_message. My caller scan mis-classified it because zh_ui () returns a word_ui. I re-checked —
that was the only one; every other set_type call is on a backend word, a component, element or sql_db.
The fixtures are now coherent: component 352 = the new field, link 1013 = verb view position 7, sub-title 8, triples 9 —
exactly as computed; the api type-list fixtures carry only the new system_show_field_name_in_formulas, none of the old
colliding name. The verb snapshot's triples are in ascending id order, confirming the tie-break landed.
change_log_list_word_1.json shifted by +3 (ids 6885→6888 …) — the re-import wrote three more change rows. That fixture
pins absolute change-log ids, so it will drift on every re-import; not caused by this change, but worth knowing.
docs/code_user_message_exceptions.md now reports db_object_seq_id.php:350 - user_message $msg = new user_message (),
instead of the full signature — the generator matches a single line and your reformat of api_json split the signature
across lines. Cosmetic, but the entry is now less readable than its siblings.
Checked and clean: no &&/|| in added code, no secrets, includes and use blocks alphabetically placed, log_err only on
genuine programming-error paths.

Worth deciding
Button tooltips lost their object detail. formula::btn_edit ()/btn_del () were renamed to *_back, so the formula page
now uses the generic db_object::btn_edit (), which passes
no $explain. Visible in formula.html: title="change formula for scale minute to sec" → "change formula", and "delete this formula of scale minute to sec" → "delete this formula". If that's intended, fine; if not, the new generic variants need an $
explain path too.
api/.htaccess — <FilesMatch
"^[A-Za-z0-9_]+$"> re-allows every extensionless name under /api, which is what the routes need. Worth noting it also re-allows any other dot-free file that lands there; a tighter alternative is listing the route names, at the cost of maintenance. Your call — the current form is the one I proposed.
src/test/resources/unit/user/list.csv and api/ui_config/ui_config.json changed too — presumably from a reset_db run; worth a glance that they belong in this commit.
code_object_name_exceptions.md grows by two: $lst_dbl
and $lst_empty are added to the verb_list line. Three instances in one scope is a legitimate deviation, but the file is supposed to shrink — $
vrb_lst, $vrb_lst_dbl, $vrb_lst_empty in the test would keep it flat.
test_verbs::list_short ()
mixes $this->verb_is () with self::verb_part () (the factory declares that one static) — harmless, just uneven.
In the base type_list::set_from_json_array (), the verb arm calls $vrb->api_mapper ($value, $msg) and ignores the
returned bool, while verb_list's override guards on it. Pre-existing, but the two now sit side by side.
ames_one_line () / the sort closures type the entries as verb|type_object while get () uses verb|ref_type|type_object.
ref_type extends type_object, so it works, but the two unions should read the same.
name_tip () entries without a description render as a bare <span>name</span> — a wrapper with neither class nor title.
Only "is a" carries a tooltip in the snapshot, since load_dummy () sets no descriptions.

- workflow/change_triple_by_name_wf8/wf8_show_edit.html still shows Used 0 times and was never regenerated.

api/formula/formula_body.json lost "usage": 7 and "ref_text" while gaining need_all_val. Nothing in this batch removes
either; both are db-state dependent (usage is written by a batch job, ref_text on save), so this may flip back on the
next regeneration — worth confirming it is intended.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** alias direction check and the test data set (size M). One phase, two agents in parallel:
- agent alias: `triple_list::validate_alias_direction` with a positive and a negative test
- agent test data: the filled `$dto` of `solution_prio.json` from the `/test/create/` factories

## prepare

create in triple list a 'validate_alias_direction' function that checks if the alias verb always leads to the same main
phrase

based on the /test/create/ class function and the solution_prio.json create a set of test data (a filled $dto object
where the database id is taken from the /test/create/ class functions and the rest e.g. the val); the factories of the
parts exist (`test_values::value_list_solution_prio`, `test_results::result_list_solution_prio*`,
`test_terms::term_list_solution_prio`, `test_formulas::list_solution_prio`), one factory that returns the filled `$dto`
is missing

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

# move to Prio 2

**Prompt:** the condition formula of a word and a triple, the user picture and the language fields (size L, two phases;
re-pin, because the database structure changes in the setup sql and in `db_check::db_upgrade_0_0_4`).
- phase 1, one agent: "word db table" and "triple db table", the field `condition_formula_id` of both tables with the
  rename, the sql fixtures and the upgrade; stop for a run with re-pin
- phase 2, four agents in parallel: agent triple view ("triple add and edit view" and "triple" of "language"), agent
  word view ("word add and edit view" and "word" of "language"), agent picture ("log in") and agent default view (the
  language line of the word default view)

## triple add and edit view

reduce the size of the triple description field to 8/12 and add after the description a formula selector for the
conditional formula

## word db table

similar to the triple table field 'triple_condition_id' add a field 'condition_formula_id' to the word table

## word add and edit view

reduce the size of the word description field to 8/12 and add after the description a formula selector for the
conditional formula

## triple db table

rename the triples table field 'triple_condition_id' to 'condition_formula_id'

## log in

if no picture of the user is uploaded create a random picture and show it in the top write corner if the user is logged
in

## language

### word

add the missing db fields to the word add and edit views: a language selection (language_id, preselected with the user
language) and, for users whose profile passes can_set_code_id, the code_id field; show the non-changeable fields impact
and inactive as display-only info in the edit view next to the existing usage component

show the missing db fields in the word default view the language e.g. as a small info line next to the description

### triple

add the missing db fields to the triple add and edit views: a language selection (language_id, preselected with the user
language), the given name (name_given) as its own field beside the generated name (name_auto, display-only) so the user
sees the difference and can empty the given name to fall back to the generated one, the condition formula selection
(triple_condition_id) and, for users whose profile passes can_set_code_id, the code_id field; show the non-changeable
fields impact and inactive as display-only info in the edit view next to the existing usage component

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the word splitter (size S). One agent: "later", the word splitter in `convert_wikipedia_table.php` with a
positive and a negative test.

## later

add the word splitter to convert_wikipedia_table.php

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

**Prompt:** the error limit for independent import entries (size M; re-pin, because the new `config.yaml` key
becomes a seed word and shifts the ids after it). One agent: "error limit", see `docs/llm/dependent-errors.md` and
the entry of the same name in `docs/llm/pending_prio_2.md`.

## error limit

1. **Config key:** add the number of errors after which the tries of fully independent import entries stop to
   `config.yaml` under `import`, with a default and a tooltip-comment that says each user can overwrite it.
2. **Read it:** read the value via the config of the requesting user (`$msg->usr`), so that a user overwrite wins
   over the default.
3. **Stop at the limit:** in the import loops over independent entries, stop when the per-row errors reach the
   limit and add a notice with `ok = true` that the rest was not checked (`docs/llm/dependent-errors.md`, rule 3).
4. **Tests:** a positive and a negative test on both sides of the limit, and a test that a user overwrite of the
   limit is used instead of the default.
5. **Finish:** remove the entry "error limit for independent import entries" from `docs/llm/pending_prio_2.md`.

if done remove this prompt from pending.md

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

## the delete rules of docs/llm/delete.md that the code does not follow yet

1. **`del_links` only for system and admin users:** `sandbox::del_exe` calls `del_links()` only if the requesting
   user is a system or admin user; for any other user an object with dependent rows (section 5 of
   `docs/llm/delete.md`) is refused with a new message that names the dependent rows, so that the user removes
   them first. Add the message to `messages.php` and the translations.
2. **An excluded word excludes its results:** if `del()` excludes a word for the user (`exclude_exe`), all results
   with the word in their group are excluded for this user too.
3. **Tests:** a write test that a normal user cannot delete a word with own values (refused, word and values kept)
   and that an admin user can (word and values deleted); and a write test that the results of a word excluded by
   usr2 are hidden for usr2 and still shown for usr1.

if done remove this prompt from pending.md

**next prompt**

**full test run: /test/test.php**

## expected errors of the next test.php run

The write section of `test.php` is not expected to run without errors yet. Open after the last fixes:

1. **Formula write flow not run yet:** the `assert_write_named` call of `formula_write_tests.php` is switched on
   again after a long time with the included `formula_filled_add`. The flow deletes the formula as `usr2`, then as
   `usr1`, re-adds it and deletes it again; a formula delete also removes the formula word, its links and
   elements, so follow-up errors are expected there, e.g. a formula word that survives or a name in use from the
   word of the previous add.
2. **View write flow after the include fix:** the exclude check of `view_write_tests.php` should pass with the
   included `view_filled_add`, but the later steps of `assert_write_named` for views (ownership transfer, all
   delete, re-add) have never been reached before.
3. **Cleanups unconfirmed:** `cleanup_without_created` and the remembered rows of `create_test_db_entries` in
   `check_cleanup` are not confirmed by a full run; the remembered ids also skip a real leftover that existed
   before the create, so such a leftover is not reported.
4. **Timeout of 182 seconds:** only made measurable, the cause is unknown.
5. **Final cleanup order:** words hidden by a cleanup may block the delete of the rows that use them.
6. **Delete rules not implemented:** see the delete rules of `docs/llm/delete.md` at the end of this file.
7. **`exclude_exe` guard:** returns ok when the object is already excluded for the user; reasonable, but it
   also hid the excluded standard row of the view until the log check caught it.

The next step is a `test_part.php` run with the active word, triple, value, formula, job and view write tests
and to fix what it reports, starting with the formula write flow.

**next prompt**

**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**

**Prompt:** the pinned ids of the production and user acceptance test environment (size L; about 180 files use a
pinned id const, so split the replacement by class). One agent: "pinned ids per environment".

## pinned ids per environment

1. **Prod const:** for each id const listed in `src/test/php/create/test_pinned_ids.php::PINNED_IDS` add a const
   with the id in the production and user acceptance test environment, e.g. `word_names::ONE_ID_PROD` next to
   `word_names::ONE_ID`.
2. **Pinned list:** add the prod const as third entry of each row, e.g. `[word_names::ONE, word_names::ONE_ID]`
   becomes `[word_names::ONE, word_names::ONE_ID, word_names::ONE_ID_PROD]`.
3. **Lookup function:** add a function e.g. `get_test_object_id(word::class, $env, word_names::ONE)` that gets the
   class, the environment and the name or code id, finds the row in `PINNED_IDS` and returns the `*_ID_PROD` for
   production (`ENV_PROD`) and user acceptance test (`ENV_UA`) and the `*_ID` in all other cases; an unknown class or
   name is reported with an error message that names both.
4. **No direct use:** replace each direct use of a pinned id const by a call of the lookup function, so that the id
   const is only used in `PINNED_IDS`.
5. **Re-pin:** the re-pin of `test_pinned_ids` rewrites only the `*_ID` consts, never a `*_ID_PROD` const.
6. **Tests:** a unit test that the lookup returns the prod id for `ENV_PROD` and `ENV_UA`, the test id for `ENV_DEV`
   and an error for an unknown name.

Open before the start, ask the developer: where the `*_ID_PROD` values come from, and how the consts of
`src/main/php/shared/const/` in `PINNED_IDS` (e.g. `words::POD_ID`, `views::START_ID`) that the production code
uses are handled, because a test function should not be called from `src/main/`.

if done remove this prompt from pending.md

## coding rules that a php check can test

The rules of `docs/llm/coding.md` that `coding_rule_tests` (run by `test/test_coding_rules.php`) does not check yet,
easiest first. Each check is a function of `coding_rule_tests` like `php_path_const_tests`; a rule with accepted
exceptions writes them to a generated `docs/code_*.md` that must shrink, like `docs/code_user_message_exceptions.md`.
The hits are a rough grep count of `src/main/php` on 2026-11-10, not the result of the check.

### a regex per line

| # | rule | check | hits |
|---|---|---|---|
| 1 | pre-commit: the auto update switches are off | `AUTO_UPDATE_TEST_FILES`, `AUTO_UPDATE_HTML` and `AUTO_RE_PIN_OBJECT_ID` are `false` in `test/php/const/files.php` | 1 |
| 2 | a condition uses `and` / `or` | `&&` or `\|\|` outside a string and a comment | 36 |
| 3 | a `Throwable` never travels | no `@throws` in a docblock | 4 |
| 4 | a spread const names its class | no `...self::` | 6 |
| 5 | icons come from `web/const/icons.php` | no `fas fa-` in `web/` outside `icons.php` | 6 |
| 6 | user-facing messages use a `msg_id` | no `->add_message(` with a string, only `->add(msg_id::` | 6 |
| 7 | `web/` emits no JavaScript | no `<script` and no `on[a-z]+=` in `web/` except the calculator page and its editors | 7 |
| 8 | test users from the test env | no `global $usr` in `src/test/php` | 1 |
| 9 | sql keywords use the `sql::*` consts | no `'SELECT `, `'FROM `, `'WHERE `, `'GROUP BY`, `'ORDER BY` literal outside `cfg/db/sql.php` | 18 |
| 10 | a part of a view is a component | no `element` in the user texts of `messages.php` and the translation files, except a formula element | 4 |

### the php tokenizer

These reuse the token helpers of `coding_rule_tests` (`brace_end`, `next_code_idx`, `msg_params_of`).

| # | rule | check | hits |
|---|---|---|---|
| 11 | a function body fits on one screen page | body longer than 50 lines, listed in a generated `docs/code_long_functions.md` | — |
| 12 | every parameter has a `@param` line | parameter of the signature without a `@param` with the same name in the docblock | — |
| 13 | no superglobals in methods | `$_GET`, `$_POST`, `$_SESSION`, `$_REQUEST` only in the entry points and the listed bootstrap classes (`server_guard`, `application`, `frontend`) | 32 |
| 14 | no `break` / `continue` in loops | `break` or `continue` whose next enclosing block is a `for`, `foreach` or `while`, not a `switch` | — |
| 15 | an error reported on the message is not sent again with the api answer | a bare `log_err(` followed by an add to a message in the same function must be `log_err_reported` (a review of each hit is needed, because the later add can belong to another error; the reported hits are listed in the `log_err_reported` row of the unexpected changes of `docs/llm/log/2026-11-09_save_fields_multi.md`) | 13 to review |
| 16 | a function with a message reports to the user | a bare `log_err(` in a function with a `user_message $msg` parameter, listed in a generated `docs/code_log_err_exceptions.md` that must shrink | — |
| 17 | every class declares its suggested var name | the opening docblock of a class file names `$abbr` | — |
| 18 | one `return` per function | a `return` that is neither the last statement nor in a guard clause at the top of the function | — |

### the code and the data together

| # | rule | check | hits |
|---|---|---|---|
| 19 | every logged field has a change field | each field of `db_fields_all()` of a class written with `sql_type::LOG` has a row in `db_code_links/change_fields.csv` with the table id of `change_tables.csv` | — |
| 20 | every resource file is a `files.php` const | no string literal ending with `.csv`, `.json`, `.yaml` or `.sql` outside the three `files.php` | — |
| 21 | a new url var has its human format | each field const of `url_var` has a `*_HUMAN` twin and a `HUMAN_TO_STD` row, each value const a `HUMAN_TO_STD_<FIELD>_VAL` entry | — |
| 22 | every prepared statement has a fixture | each sql name of the `assert_sql_*` calls has a file in `src/test/resources/db/<class>/` and each fixture file is used by a test | — |

## error message reporting

### use $msg_txt for text and $msg for the message object

rename all text message vars like this (in src/test/php/utils/test_base.php):

$msg = 'File ' . $file_name . ' with the expected SQL statement is missing.';
log_err($msg);

from $msg to $msg_txt to avoid confusion with the message object vars like this (in src/main/php/cfg/component/component_link.php):

$msg_txt = 'unexpected component link json format';
log_err_msg($msg_txt, $msg);

so that the example look like

$msg_txt = 'File ' . $file_name . ' with the expected SQL statement is missing.';
log_err($msg_txt);

### message reporting check script

write a php check that all text messages are unique; that every msg_id has a text in each main language is checked
by `coding_rule_tests::translation_file_tests`

## this document

**How to use this file:** each block from a `**Prompt:**` line to the next `**next prompt**` marker is one multi agent
prompt together with the sections it names, which follow the block. Every prompt follows the same rules:
- see `/docs/llm/coding.md`; the lead reads the sections of the prompt, checks first which part is already done and
  removes it from this file, asks the developer the decisions that the sections name, starts the agents of a phase in
  parallel and waits for all of them before the next phase
- a phase that says "stop for a run" ends with the lead asking the developer for the named test run; the lead continues
  with the next phase only after the developer has reported the result
- each agent gets the prompt, the sections of its task and the result of the earlier phases as context, changes only
  the files of its task (a change that another agent of the same phase owns goes as a note to the lead), uses
  Edit/Write only, never commits, never runs a `/test/*` script and reports the changed files and the open points
- in the end the lead reviews the whole change as one (one style, no doubled code, lint clean), keeps every open point
  here or moves it to `docs/llm/pending_prio_2.md`, removes the done sections and reports the id shift, the tests to
  run and a short commit message
- the size is S (one agent, a few files), M (two or three agents) or L (four or more agents or several phases)
- the marker after `**next prompt**` is the test run of the developer before the next prompt:
    - `**full test run: /test/test.php**` if no seed data changes
    - `**full test run with re-pin: first /test/reset_db.php, then at least twice /test/test.php**` if a json of the
      seed data or the database structure changes, so that the ids shift; the first `/test/test.php` with
      `files::AUTO_RE_PIN_OBJECT_ID` and `files::AUTO_UPDATE_TEST_FILES` true, the last with both false

**Prompt:** Swiss NPP and the share buttons (size L; re-pin, because the NPP data gets the CO2-eq costs). One phase,
three agents in parallel:
- agent editor: the share button of the calculator editor in `script/calculator_editor.js`
- agent npp: "Swiss NPP": the CO2-eq reduction costs in the NPP use case json
- agent share: the "Share assumptions and vote" button of the calculator page

