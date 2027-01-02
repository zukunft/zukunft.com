# the check of the translations in json_validation (2026-12-11)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are the
plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

The task "json_validation and translations" of `docs/llm/pending.md`: "add to the json_validation.php script a check
that reports if there are contradicting or duplicate translations to other languages of the name or the description.
The target is that the translation is include in the json that is first reported". The second item of the task, the
missing translations in the main languages, is not part of this request.

### What exists already

- `test/json_validation.php` writes `docs/json_findings.md` with the checks of `utils/json_validation.php`; the cross
  checks of the main data (`cross_description_hits`, `cross_source_hits`) compare the files of
  `src/main/resources/messages` only, because the test data has alternative versions of a scenario on purpose.
- `CHK_CROSS_DESC` reports a name with two English descriptions and says that the description belongs in the home
  file, the one imported first (`docs/llm/json_structure.md` "The home file is the one imported first"); it lists the
  files in the order of the folder scan and does not name the home file.
- The translations of an object are in `translations`, keyed by the language code, with `name` and `description`
  (`docs/llm/json_structure.md` "Translations"); the translation waves T1 to T3 put them into the first declaration in
  import order (decision 1 of T1); a translated name is unique within its language, and the import refuses the second
  object e.g. "The translation "nucleare" to it is not saved, because ... already has this name in it", which stops
  the import of the file (`docs/llm/dev-log/2026-12-11_data_translation_T2.md`).
- The import order is in `cfg/const/files.php` (the lists) and `sql_db::setup_db` (the order of the lists); no check
  knows it yet.

### Decisions of the developer (2026-12-11)

1. reported are the contradicting translations (the same object, language and field with two texts), the repeated
   ones (the same text in more than one file) and the clashing names (two objects with the same name in a language)
2. the right place of a translation is the home file of the object, the file that is imported first

### Decisions of the lead

- the three checks compare the main data like the other cross checks; the files are ordered by the import lists in
  the order of `sql_db::setup_db` and of the full load (new `IMPORT_ORDER`), a file of no list at the end, so the first
  file that declares an object is its home, which each finding names
- an object is a name in its namespace (`NAMED_SECTIONS`: a word and a triple are one phrase), a triple without an
  explicit name by its from, verb and to; the compared fields are `name` and `description`, by the complete text
- a clash also counts an object without a translation, because it shows its English name in the language (the case of
  "nucleare"); a triple without an explicit name is not compared, because its name in a language is generated
- a file is named by its path below the message folder e.g. `base_data/health.json`, so that two files with the same
  name in two folders stay apart
- the words of `config.yaml` are no json file, so a clash with them is not found (the "nucleare" of word 880 was one);
  named in the report text

### Follow-up request of 2026-12-11

"the check should report the translation that in the main languages that are missing" (the second item of the task in
`docs/llm/pending.md`). A read-only count in the scratchpad: 12,181 of the 20,708 objects of the main data miss a
translation, in 70 of the 136 files, each in all six languages, e.g. 2,978 of the XBRL fileset and 665 of
`use_cases/npp_ch_vote.json`. Decisions of the developer:

1. the main languages are de, it, fr, es, zh and ar, the languages of the translation waves and of the start pages,
   named by a new const `languages::DATA_LANGUAGES`, and not `languages::MAIN_LANGUAGES`, which is only en and de
2. one line per home file in `docs/json_findings.md` with the number of its objects without translation per language
   and the first of them, about 70 lines; a work list of every object is left for a later change

Decisions of the lead:

- missing is the name of an object in a language, except of a triple without an explicit name, whose name is
  generated, and its description, if the object has an English description in one of its files (decision 4 of T2)
- an object counts for its home file, the first file that declares it, where its translations belong
- a line names the home file, the objects without translation in at least one language of all objects of the file,
  the number per language and the first three of them

### Follow-up request of 2026-12-12

"fix the issues 1 to 5" of the review of the uncommitted changes; for this feature:

- issue 3: the docblocks of `json_validation::cross_translation_hits`, `translation_hits` and
  `coding_rule_tests::json_translation_tests` named three checks, not the missing translations
- issue 5: coding.md rule 2, five lines of `json_validation` packed a condition with a ternary, a `??` or a second
  condition; now split into named steps, the translations and their texts behind the new `translation_list` and
  `translation_text`, without a change of the result

### Second follow-up request of 2026-12-12

"fix the issues 1 to 9" of the second review of the uncommitted changes; for this feature:

- issue 8: `translation_text` still had a ternary and a `??` (coding.md rule 2); now a condition per step, and the
  report of a read-only run of the check in the scratchpad is byte-identical before and after

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the three checks and their report sections | `src/test/php/utils/json_validation.php` | `docs/json_findings.md` lists the differing, the repeated and the clashing translations with the home file |
| 2 | the tests of the checks | `src/test/php/unit/coding_rule_tests.php` | a positive and a negative per check |
| 3 | the docs | `docs/llm/json_structure.md` (Translations) | the rule "the translation is in the home file" is written down |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| the tests (written first) | — | `coding_rule_tests::json_translation_tests` | coding.md |
| `docs/json_findings.md` | — | the three new sections, written by the next run of `test/json_validation.php`: by a read-only run of the check in the scratchpad 6 repeated descriptions of "EUR per person year" (`solution_prio.json` and `start_page/problem_global_warming_solutions.json`), the German "Tonne" of "tonne" next to the word "Tonne" of the XBRL fileset, and no differing translation | generated |
| `docs/llm/pending.md` | the task "json_validation and translations" | unchanged | the developer removes the first item; the missing translations stay open |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
| `unit/coding_rule_tests.php` (`json_translation_tests`, new `word_all_languages`) | the three checks | also the missing translation: an object without a name or a description in a main language is listed, an object with both and a triple without an explicit name are not | follow-up of 2026-12-11, tests first |
| `shared/enum/languages.php` | — | `DATA_LANGUAGES` (de, it, fr, es, zh, ar) | follow-up of 2026-12-11, decision 1 |
| `utils/json_validation.php` (`translation_hits`, `add_translation_texts`, `translation_object`, new `translation_missing_hits`, `missing_languages`, `CHK_TRL_MISSING`, `OBJ_DESC`, `MISSING_SAMPLES`, the section of the report) | three checks | four, the missing translations per home file | follow-up of 2026-12-11, decision 2 |
| `docs/llm/json_structure.md` (Translations) | the differing, repeated and clashing translations | also the missing ones per home file | follow-up of 2026-12-11 |
| `docs/json_findings.md` | — | about 70 lines of missing translations, written by the next run of `test/json_validation.php` | generated |
| `utils/json_validation.php` (the docblocks of `cross_translation_hits` and `translation_hits`) | three checks | also the missing translations | follow-up of 2026-12-12, issue 3 |
| `unit/coding_rule_tests.php` (the docblock of `json_translation_tests`) | three checks | also the missing translations | follow-up of 2026-12-12, issue 3 |
| `utils/json_validation.php` (`translation_object`, `add_translation_texts`, `missing_languages`, new `translation_list`, `translation_text`) | five lines with a condition and a ternary, a `??` or a second condition | named steps and two helpers, the same result | follow-up of 2026-12-12, issue 5 |
| `utils/json_validation.php` (`translation_text`) | a ternary and a `??` | one condition per step, the same result | second follow-up of 2026-12-12, issue 8 |
