# verb names in the ui translation files (2026-12-07, agent L1d)

Wave 1 of the language plan of `docs/llm/pending.md` (section `## language`, "language agents"), agent L1d.

## Request

- task "language 6", the bullet "the verb names in the ui translation files (`translations/de.yaml`, question 5),
  keyed by the verb `code_id` ... with the name, the reverse and their plurals", only the yaml data; no lookup code,
  no change of `verbs.json`, no verb table (the lookup is built in wave 3 by L3b)

Checked before the first edit:
- `Translator::txt` takes a `msg_id` (the enum `shared/enum/messages.php`), so a yaml key is only reachable with an
  enum case of the same value; the dynamic lookup of a db field, table or action works the same way: a prefix const
  plus the code id (`Translator::DB_FIELD_PREFIX . $code_id`), resolved by `Translator::get`
- `coding_rule_tests::translation_file_tests` checks that every `msg_id` case has a text in each main language
  (`languages::MAIN_LANGUAGES`: `en`, `de`); `en` is the system language and is not checked, because the translator
  shows the id then; no test checks the other direction (a yaml key without enum case)
- so each verb text got an enum case, which also makes the test report a missing German verb text

## Key scheme

`verb_` . <field> . `_` . <verb code_id>, with <field> the field name of `verbs.json` and `verb_db`:

| field of verbs.json / verb_db | verb member | key, e.g. for `is` | enum case |
| --- | --- | --- | --- |
| `name` | `name` | `verb_name_is` | `VERB_NAME_IS` |
| `name_plural` (`verb_db::FLD_PLURAL`) | `plural` | `verb_name_plural_is` | `VERB_NAME_PLURAL_IS` |
| `name_reverse` (`verb_db::FLD_REVERSE`) | `reverse` | `verb_name_reverse_is` | `VERB_NAME_REVERSE_IS` |
| `name_plural_reverse` (`verb_db::FLD_PLURAL_REVERSE`) | `rev_plural` | `verb_name_plural_reverse_is` | `VERB_NAME_PLURAL_REVERSE_IS` |

- a field that is empty or missing in `verbs.json` has no key and no case (e.g. the reverse of `per`, `to`, `in`);
  `formula_name` is not translated (it is a formula keyword, not a text of the triple name)
- for the wave-3 lookup: build the key from a prefix const (e.g. `Translator::VERB_PREFIX = 'verb_'` plus the field
  name and `_`, like `DB_FIELD_PREFIX`) and the code id; use `msg_id::tryFrom($key)` (not `Translator::get`, which
  writes a warning to the sys log for an unknown id) and fall back to the db text of the verb when there is no case,
  i.e. for a verb without code id, a verb added later or an empty field; a code id is never `plural_*` or `reverse_*`,
  so the four prefixes cannot collide (checked for all 62)

## Done

- `src/main/resources/translations/en.yaml`: 219 entries appended (62 verbs), the texts exactly as in `verbs.json`
- `src/main/resources/translations/de.yaml`: the same 219 keys appended with the German texts
- `src/main/php/shared/enum/messages.php`: 219 cases `VERB_NAME_*` appended after the last case
  (`SYSTEM_DB_FIELD_WORDS`)
- checks (read only): `php8.4 -l messages.php` ok; both yaml parse; every non-empty field of the 62 verbs has its key
  in en (equal text) and de (non-empty) and its enum case; no key or case value existed before; no duplicate value

German rules used: the text must read correctly in `<from> <verb> <to>`, so a modal verb with a direct object is
turned around with "möglicherweise" (`can be` -> `ist möglicherweise`, `can have` -> `hat möglicherweise`, `can get`
-> `wird möglicherweise`, `can cause` -> `verursacht möglicherweise`, `can use` -> `nutzt möglicherweise`), while a
modal verb with a preposition keeps it at the end (`kann Teil sein von`, `kann bestehen aus`); lower case except the
nouns (German orthography, e.g. `ist Teil von`, `Art von`); Swiss spelling with ss as in the rest of de.yaml
(`heisst`, `Masseinheit`)

## Open / to review

- translations to review by the developer: `can_be`, `can_have`, `can_use`, `can_cause` ("möglicherweise" reads as
  "maybe" rather than "is able to"); `must_be_one_of` (`muss eines sein von`); `kind_of` and `name_of` (start with a
  noun: `Art von`, `Name von`); `has` (`hat ein`, gender: `einen`/`eine` would be needed); `by_parts` (`partiell`);
  `to` (`bis`, fits the year ranges, not "net to net"); `measure_type` (`ist Masseinheit für`, from the usage "newton
  is measure type for force"); `expected_from` reverse (`hat den Erwartungswert`); `lowers_barrier` reverse
  (`wird erleichtert durch`, not literal); `issue` (`emittiert`, fits the securities, not "issues a report");
  `can_be_made_of` / `can_be_packed_in` reverse (`kann Material sein für`, `kann Verpackung sein für`); `term_jump`
  (`ist Begriffssprung für`); `term_needed` (`Begriffstyp benötigt`); `on` reverse (`verteilt auf`)
- the lookup and the translated triple name: wave 3 (L3b)

## Changed files

- `src/main/resources/translations/en.yaml` (appended)
- `src/main/resources/translations/de.yaml` (appended)
- `src/main/php/shared/enum/messages.php` (appended)
- `docs/llm/dev-log/2026-12-07_language_L1d.md` (this log)

## Developer

- run `/test/test.php` (no reset needed): `translation_file_tests` must stay green with the 219 new cases
- review the German texts in the verb block of `de.yaml`, above all the list of "Open / to review"
