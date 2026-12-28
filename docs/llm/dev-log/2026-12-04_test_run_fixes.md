# test run fixes (2026-12-04)

Fixes of the errors and differences of the test runs of 2026-12-04 and 2026-12-05, part of #247. Not committed yet.
The developer asked for this log after the changes, so the tables below were written after the edits, but before
the next test run.

## Request

"can this be fixed": three import errors of the db setup:

1. `use_cases/npp_ch_vote.json`: "triple phrase from id is 0", "Cannot find word or triple "Ethiopia"" /
   "Indonesian rupiah" / "ETH (Ethiopia)" for the new `is symbol for` and `can be symbol for` triples of `ETH` and `Rp`
2. `base_data/abb-2013-xbrl_fileset-20131231.json`: "The triple with the id 802 cannot be linked from "number" to
   "shares"" and the same for 5461 from "earnings" to "share", because a triple with another link is another triple

Decisions:
- error 1 is a missing declaration in the use case file: the file declares every phrase that a triple of it links
  (self-consistent import file), and a borrowed triple repeats the from / verb / to of its home file
- error 2 needs no code change: the converted XBRL json was written at 11:43, before the `known_phrases` lookup of
  `import_convert_xbrl` (20:36), so it still declares "number of shares" and "earnings per share" with the old link,
  whereas `accounting.json` and `companies.json` now link both to `share (equity)`; the json is a converter result,
  so it is renewed by `xbrl_write_tests` and not by hand

### Follow-up request of 2026-12-05: fatal error in update_put_write_tests

"fix": `update_put_write_tests::message(): Return value must be of type array, null returned` (line 2016), called by
`scenario_message` via `source_message` of `run_source`.

Cause: `AUTO_UPDATE_TEST_FILES` is `true` in the working tree, the scenarios `source_description` and `source_rename`
of the calculator editor have not ended in the headless browser, and `use_case_ui_tests` has written its text
"the scenario has not ended in the headless browser" as the baseline `update_put_source_description.json` and
`update_put_source_rename.json`; `update_put_preset_value_cleared.json` is empty for the same reason or by intent.

Decisions:
- the helper reports a message file that is no json by `log_err` with the file and the fix, instead of a fatal
- the developer restores the overwritten message files, because test resources are not changed by the LLM

### Follow-up request of 2026-12-05: the guard in use_case_ui_tests

"yes, add the guard in use_case_ui_tests": a scenario that has not ended never becomes a baseline, also with the
auto update.

### Follow-up request of 2026-12-05: differences of npp_ch_vote.html to the sample

"these differences can be fixed in the sample as an exception": the hint of "Lifetime of onshore wind" (text and
source number) and the source number of the hint of "Share of large rooftop PV".

### Follow-up request of 2026-12-05: the source number without style

"add the small difference ... to the pending_prio_2 and note that the check should be improved". The reported
difference did not exist: the generated page cites `[6]` in both hints like the sample, but writes the second as plain
text (`ui_list::calculator_hint`) and the first in the ref span (`ui_list::calculator_text`); the entry records this.

### Follow-up request of 2026-12-05: load_by_pattern

"fix if needed": `load_by_pattern` of `word_read_tests` expects `S,September,Share,Sv`, but reads `S,September,Sv`.
The word `Share` is gone by intent: the import files of the working tree write it as `share` and the triple
`share (equity)`, and `word_list::load_like` matches the case, so the test expectation is outdated, not the code.

### Follow-up request of 2026-12-05: the definition pdf of the calculator editor

"fix if needed": `phrase_data_ui_tests` reports a timeout of 9.18 of max 0.03 sec for "the definition pdf of the
calculator editor has portrait pages" and the error "... the number of an input field with its unit" with the
binary pdf as the actual result.

Cause of the timeout: the first assert after the build of the whole calculator pdf books the build with the default
limit of a normal function; the editor pdf of the NPP vote (`system_views_read_tests`) has `TIMEOUT_LIMIT_IMPORT`.
Cause of the missing number: not found by reading the code; the fixture `phrase_data_pv_install.json` is unchanged
since the last commit and still has the value 976, the page without javascript still shows `976 kWh/kWp·a`, and the
editor pdf text of the NPP vote shows its field lines as before. The next run shows the readable text of the pdf.

### Follow-up request of 2026-12-05: formula link left behind

"fix": "the write tests have not left the formula_links as they were: left behind: 693,3,1,,,49,364,,,", a link of
the user 3 (system test, `$t->usr1`) from the formula 49 `global happy time points` to the word 364 `htp`.

Cause: the working tree assigns the formula in the seed (`solution_prio.json`, `start_page/problem_global_warming.json`)
to its input `population` instead of its result `htp`, but the hand made test import `unit_tests/formulas.json`, which
`import_write_tests` imports as `$t->usr1`, still assigned it to `htp`. The assignments of several imports are
cumulative, so the import added a new link of the test user that no cleanup removes. The re-declared seed formula
repeats the seed assignment. Three other test imports assign a seed formula to another phrase (`car_costs.json` "scale
km to 100 km", `electricity_prices.json` "definition of joule", `inconsistency_tests/formula_double.json` "scale
million to one"); no write test imports them as a test user, so they are left as they are.

### Follow-up request of 2026-12-05: debug id of the formula link and the element list

"fix if needed": "debug id for formula_link" and "debug id for element_list" of the unit tests expect the word id 100
of "minute", but get 101.

Cause: the id shift of the working tree has moved "minute" from 100 to 101; the re-pin has updated
`word_names::MINUTE_ID`, but the expected texts wrote the id as a literal, which no re-pin finds. The same literal is
in `element_list_tests` (the element list of the same formula) and in `base_object_tests`, which expects the word id
136 of "2020", whereas `word_names::YEAR_2020_ID` and the factory `word_2020` give 137; all four texts now use the
const. The literal ids of "mathematics", "constant", "π" and "𝑒" (1, 2, 5, 6) in `system_tests` are kept, because
the first words of the seed do not move.

### Follow-up request of 2026-12-05: the input field missing in the definition pdf

"fix if needed": the plain text check added above fails, so the number `976 kWh/kWp·a` is missing in the text of the
definition pdf and not only encoded otherwise.

Cause: `calculator_definition_report::page_cache` fills the page from the hand made sample
`api/phrase_data/phrase_data_pv_install.json` and adds the type lists of the pod with its system phrases. The sample
keeps the database ids of an older setup; a sample id is harmless as long as it is not the id of another system
phrase. The id shift of the working tree has moved `kWh` from 122 to 123 and `gram` from 123 to 124, so the sample
`kWh` 122 is now the system phrase `l` and the sample `gram` 123 the system `kWh`, and the unit `kWh/kWp·a` is not
built. The two word ids of the sample are set to the current ids (`unit/word/list.csv`, the actual file). Not done: 517
ids of the sample differ from the current database and 43 hit another system phrase (e.g. `zukunft.com` 227 =
`percent`), which no test has reported yet; the complete update is the pending task "ID check" (`docs/llm/pending.md`),
which now names this case.

### Follow-up request of 2026-12-05: the input field still missing in the definition pdf

"does this need to be fixed": yes. The same failure remains after the fix above, because the unit of the number is
`kWh per kWp` per `year`, and the sample `year` 105 is now the system word `month` (`year` is 106 since the shift). Not
noted above: the cache holds triples too, and 17 month triples of the sample (e.g. `January (month)` 105) had the id of
a system triple (`square kilometre`). Fixed now for every collision of the same kind, not only for `year`:

- the 22 words of the sample that are system words get their current id from `unit/word/list.csv`, e.g. `day`,
  `month`, `year`, the twelve months, `percent`, `zukunft.com`, `type`, `value`;
- the 5 other words with the id of a system word get their current id: `Jan`, `Feb`, `Mar`, `factor`, `lifetime`;
- the 17 triples with the id of a system triple get their current id from `unit/triple/list.csv`.

Checked by a scratch script that reads only the files: no sample word or triple has the id of another system phrase,
no system phrase of the sample has an old id, and no id is used twice. The words and triples that are not system phrases
keep their old ids; they do not reach the system cache, so they stay in the pending task "ID check".

### Follow-up request of 2026-12-05: the description of each word of the phrase data

"does this need to be fixed": yes, but not `year`. `assert_contains` passed the found needles renumbered from 0 to the
diff, which reports by key, so it named the last two positions of the expected list (`year`, `zukunft.com`) instead of
the two words that are really missing. Compared with `phrase_data_pv_install_actual.json`, these are `column` and
`group`: the working tree gives both a general description in `base_phrases.json` (e.g. `group` "a number of persons or
things that belong together ..." instead of "the social source of external information ..."), and the hand made sample
keeps the old one. Fixed:

- `assert_contains` passes the found needles with the key of the needle, so the diff names each missing needle;
- the two descriptions in `phrase_data_pv_install.json` and in `phrase_data_portfolio_split.json`, which has the same
  two words, follow the seed; both samples are edited in place.

Checked by a script that reads only the files: every word and description of the sample is in the last written actual
file.

### Follow-up request of 2026-12-05: the value check of array_explain_missing

"fix the array_explain_missing bug too": `if (!$result[$key] == $value)` negates the result before the compare, so an
entry that the result has with another value was never reported. `diff_msg` calls the function in both directions and
leaves the values to `array_diff_msg`, which ignores the order; reporting the values there would fail two lists that
differ only in the order. So the value check is a parameter `with_values`: `explain_missing` (contains) sets it and
reports e.g. `b: 2 is not 3`, a nested array by its key and the missing nested entry; `diff_msg` keeps its result as
before. The value of an array is written by `str_diff_part_text`, so a value that is an array on one side only gives no
"Array to string conversion". Four unit tests in `lib_tests`; checked by a scratch script that loads only
`library.php`.

### Follow-up request of 2026-12-05: the findings of the review before the commit

"fix the known_phrases declared_name bug and for calculated in XBRL result: the result should not be marked with
calculated because all results are calculated by definition", plus the silent skip and the speed of
`known_phrases::main_data`, the rule 2 points and the comment of `assert_contains`. Decisions:

- `known_phrases::declared_name` names an unnamed triple like the import (`triple::generate_name`): `<from> (<to>)`
  for the verb `is a`, else `<from> <verb> <to>`; before, an unnamed `is a` triple of the main data was kept under the
  name of its link, so neither its name nor its declaration matched the phrase of the import
- the XBRL check result has the phrases of the reported parent fact without `calculated`, and `add_calc_check` no
  longer adds the word
- a json file of the main data that cannot be read is reported by `log_err` with the file and the json error, because
  the main data is part of the program and the converters have no user message in every caller (e.g.
  `convert_wikipedia_table::convert`), like a broken csv of `db_code_links`; the cache is not written then, so the
  report repeats until the file is fixed
- `known_phrases::main_data` reads the words and triples from `cache/known_phrases.json` (`files::CACHE_KNOWN_PHRASES`,
  in `.gitignore`), which is outdated if a json file or `known_phrases.php` has changed since the snap time of the
  cache or if the list of the json files differs; a scratch script measured 0.24 s for the 136 files and 0.02 s for
  the cache (3 MB), with the same words and triples
- rule 2: no ternary in `known_phrases::add_json` (`word_name`), `convert_csv::result_words` and
  `test_base::timeout_explain`; the code id of a cached phrase behind `phrase_list::cached_code_id`

### Follow-up request of 2026-12-06: the initial effort in million person year

The test "the table of the populism solutions shows its own columns only" found the extra column "initial effort in
million person year", because the start page formula `initial effort of a solution` now states its result in million
person year, while the solution parts state theirs in person year. "go with option 1": the table converts the scaling
instead of the data or the test being changed. Decisions:

- a scaling with a preloaded formula to one (`"one" = "million" * 1000000`) is no unit of a column
  (`value_list::unit_key`), so the numbers of one measure share a column; a scaling without such a formula keeps a
  column of its own, because its numbers cannot be converted
- a number of another scaling than most numbers of its column is replaced by a converted copy
  (`value_list::convert_to_column_scaling`), so that the cell, the csv, the sorting and the charts read the same number;
  the copy keeps the page cache unchanged
- the different efforts of one-click hide (16.433 million against 20'000 person years) are a data question, written to
  `docs/llm/pending_data.md`

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `resources/messages/use_cases/npp_ch_vote.json` | words after `Rappen`, after `Eidgenössische Technische Hochschule`; triples before `Rp (Swiss Rappen)` | words `rupiah` 25, `Indonesian` 28, `Ethiopia` 396; triple `Indonesian rupiah` 625-628 | the phrases that `Rp (Indonesian rupiah)` and `ETH (Ethiopia)` link are declared in the file; `Indonesian rupiah` repeats `rupiah` `kind of` `Indonesian` of `currencies.json` |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `resources/unit/*/list.csv`, the pinned `*_ID` consts | — | — | three words and one triple more in a file of `USE_CASE_FILES_APPENDED` shift the ids of the later phrases; `test/reset_db.php` and `test/test_re_pin.php` before the next `test/test_part.php` |
| `resources/messages/base_data/abb-2013-xbrl_fileset-20131231.json`, `resources/import/xbrl/abb-2013-xbrl_fileset-20131231/abb-2013-xbrl_fileset-20131231.json` | "number of shares", "earnings per share" without name, to `shares` / `share` | named, to `share (equity)`, plus the declaration of `share (equity)` | written again by `xbrl_write_tests` with the converter of the working tree; not checked by a run yet |
| `resources/web/html/use_cases/npp_ch_vote.html` | — | — | the snapshot of the page, if the new phrases change a name or an id in it |

## Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `test/php/unit_write/update_put_write_tests.php` | `message` 2014-2017 | 2014-2024 | follow-up request of 2026-12-05: a message file that is no json is reported by `log_err` with the file, the json error and the hint to run `use_case_ui_tests` again, and the test continues with an empty message instead of a fatal |
| `test/php/unit_ui/use_case_ui_tests.php` | the `assert_file` of the scenario results 2916, 3135, 3260, 3270 | `assert_scenario_file` 2916, 3135, 3260, 3270; the helper after `scenario_message` from 3378 | follow-up request of 2026-12-05: the result `SCENARIO_NOT_ENDED` is compared with the baseline by `assert`, which fails and writes nothing; every other result goes to `assert_file` as before; all four loops that save a scenario result, the json messages of the two editors and the csv exports |
| `resources/web/html/use_cases/npp_ch_vote_sample.html` | 944, 958, the source list 1411-1435 | 944, 958, 1416-1420 | follow-up request of 2026-12-05, a hand made sample edited in place as an exception: the wind lifetime hint as in `npp_ch_vote.json` with `[19]`, the large rooftop PV hint with `[20]`, and `PSI electricity generation costs 2017` moved from the 22nd to the 19th source, because the generated page numbers the sources by their first citation; without the move `[19]` and `[20]` of the sample would name other sources |
| `docs/llm/pending_prio_2.md` | — | 706-715 | follow-up request of 2026-12-05: the source number of a field hint is always in the ref span, and a check that reports a source number of a generated use case page outside the ref span, because `html_page_diff` compares only the text |
| `test/php/unit_read/word_read_tests.php` | 334 | 334 | follow-up request of 2026-12-05: `Share` removed from the expected names of `load_by_pattern`, because the seed has no word `Share` any more; no other test names it |
| `test/php/unit_ui/phrase_data_ui_tests.php` | 626-636, 643 | 626-645 | follow-up request of 2026-12-05: the definition pdf via `writer()`, so that its `plain_text()` is readable; `TIMEOUT_LIMIT_IMPORT` for the first assert after the pdf of the PV page and of the portfolio split page (the same structure); the number of the input field is checked in the plain text before the glyph ids, so that a failure shows the text |
| `resources/import/unit_tests/formulas.json` | 88 `"assigned_word": "htp"` | 88 `"assigned_word": "population"` | follow-up request of 2026-12-05: the hand made import repeats the assignment of the seed formula `global happy time points`, so that `import_write_tests` adds no formula link of the test user; edited in place as a hand made import json |
| `test/php/unit/system_tests.php`, `test/php/unit/element_list_tests.php`, `test/php/unit/base_object_tests.php` | 240, 242; 105; 281, 332 | the same lines | follow-up request of 2026-12-05: the expected debug ids and messages build the word id of "minute" and "2020" from `word_names::MINUTE_ID` and `word_names::YEAR_2020_ID` instead of the literals 100 and 136, so that an id shift is fixed by the re-pin |
| `resources/api/phrase_data/phrase_data_pv_install.json` | `gram` 123, `kWh` 122; 27 more word ids and 17 triple ids | `gram` 124, `kWh` 123; the current ids | two follow-up requests of 2026-12-05: the hand made sample uses the current ids of its system phrases, and no word or triple of it has the id of another system phrase, so that its `kWh` is no longer the system `l` and its `year` no longer the system `month`; edited in place |
| `test/php/utils/test_base.php` | `assert_contains` 1497-1501 | 1497-1500 | follow-up request of 2026-12-05: the found needles keep the key of the needle, so that a failure names the missing needles and not the last positions of the needle list |
| `resources/api/phrase_data/phrase_data_pv_install.json`, `resources/api/phrase_data/phrase_data_portfolio_split.json` | the description of `column` and `group` | the same lines | follow-up request of 2026-12-05: the hand made samples use the general descriptions that `base_phrases.json` gives the two words in the working tree; edited in place |
| `main/php/shared/library.php` | `explain_missing`, `array_explain_missing` 2819-2885 | the same functions | follow-up request of 2026-12-05: the value check of `array_explain_missing` works and is used only by `explain_missing`, so that `diff_msg` still ignores the order of a list |
| `test/php/unit/lib_tests.php` | — | 4 tests after `explain_missing nothing` | follow-up request of 2026-12-05: a value that differs, a missing nested entry, a nested result with more entries and a list in another order for `diff_msg` |
| `main/php/cfg/import/known_phrases.php` | `main_data`, `add_files`, `add_json`, `declared_name` | `main_data`, `load_main_data`, `json_files`, `add_files`, `add_file`, `add_json_text`, `add_json`, `declared_name`, `generated_name`, `word_name`, `is_outdated`, `from_cache`, `write_cache` | follow-up request of 2026-12-05 (review): the generated name of an `is a` triple, the reported json file that cannot be read and the cache of the main data |
| `main/php/cfg/const/files.php`, `test/php/const/files.php`, `.gitignore` | — | `CACHE_KNOWN_PHRASES` each, two ignored cache files | follow-up request of 2026-12-05 (review): the cache file of the main data and the one of its unit test |
| `main/php/cfg/import/import_convert_xbrl.php` | `add_calc_check` with `$words` and `calculated` | `add_calc_check` without both | follow-up request of 2026-12-05 (review): a result is calculated by definition |
| `main/php/cfg/import/convert_csv.php`, `test/php/utils/test_base.php`, `main/php/web/phrase/phrase_list.php` | `result_words`, `timeout_explain`, `add_view_link` | the same functions and `cached_code_id` | follow-up request of 2026-12-05 (review): one logical element per line; the comment of `assert_contains` |
| `test/php/unit/import_tests.php` | the known phrases tests | 10 more tests | follow-up request of 2026-12-05 (review): the name of an unnamed `is a` triple, the json text that cannot be read and the cache |
| `docs/llm/pending.md` | the task "ID check" | 5 more lines | follow-up request of 2026-12-05: the definition pdf test depends on the ids of the sample, with the numbers of the differing and the colliding ids |
| `main/php/web/value/value_list.php` | `table_model_of_columns`, `value_columns`, `unit_key`, `split_by_unit` | the same functions and `is_convertible_scaling`, `convert_to_column_scaling`, `lead_scalings`, `in_scaling`, `scaling_of`, `to_one`, `group_in_scaling` | follow-up request of 2026-12-06: one scaling per column |
| `main/php/web/helper/number_format.php`, `main/php/shared/const/words.php` | — | `scaling_to_one`, `scaling_factors`, `words::ONE` | follow-up request of 2026-12-06: the factor of a scaling to one from the preloaded scaling formulas |
| `test/php/unit_ui/number_format_ui_tests.php`, `test/php/unit_ui/phrase_ui_tests.php`, `test/php/create/test_formulas.php`, `test/php/create/test_values.php` | — | 3 + 3 tests, `formula_list_scaling_ui`, `value_list_solution_prio_mixed_scaling_ui` | follow-up request of 2026-12-06: the factor, the converted column and the column of a scaling without a formula |
| `docs/llm/frontend.md`, `docs/llm/pending_data.md` | — | one paragraph, one finding | follow-up request of 2026-12-06: the rule and the two efforts of one-click hide |

## Next runs

1. restore `update_put_source_description.json`, `update_put_source_rename.json` and, if its empty content is no
   intent, `update_put_preset_value_cleared.json` of `src/test/resources/web/calculator_editor/` with `git checkout`
2. `test/test_part.php` with `xbrl_write_tests` and `use_case_ui_tests`: the XBRL json is renewed and the main
   resources copy updated; the source scenarios report why they do not end, without changing a baseline
3. `test/reset_db.php`, `test/test_re_pin.php`, `test/test_part.php`
4. `AUTO_UPDATE_TEST_FILES` back to `false` before the commit

## Lessons learned

1. **A generated file is older than the code that writes it.** The XBRL error looked like a converter bug, but the
   converter was already fixed; comparing the time of the file with the time of the converter change found it.
2. **The auto update turns a failure into a baseline.** With `AUTO_UPDATE_TEST_FILES` on, every text that a test
   returns on a failure is written as the expected result, and the next test reads it as data; a test that saves the
   result of a browser run keeps its failure text out of the baseline.
3. **Count the source numbers by the text, not by the markup.** The `[6]` difference was a counting error of the
   LLM: the count matched only the numbers in the ref span and missed the plain text one.

## Lessons learned by human

tests and check scripts help to check even bigger changes. And it helps if the concept is correct and used. Let's see if this preliminary result will be confirmed.
