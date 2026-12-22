# the calculator editor pdf of the Swiss NPP vote with its scenarios

## Request

"see /docs/llm/coding.md and do the parts possible from '## calculator editor pdf of new ch npp: create a test that
writes the calculation editor pdf as a test resource so that changes in the pdf are tracked directly by git; include
the full extended scenario html pages for all scenarios to the pdf; include all used numbers with the source to the
pdf' and remove the tasks done"

Found before the first edit:
1. `pdf_writer` writes no creation date and no random id, so the pdf of the same data and the same time is the same
   file; a test with a fixed time can keep it as a resource next to the html snapshots
2. a scenario is a preset of the page (`calculator preset`), e.g. "Optimistic (5'000 CHF/kW)"; the server page sets
   its numbers only by a save, so the pdf calculates the page with the numbers of the preset like a cell of the
   sensitivity table does (set the numbers, calculate the results again, show the page, set each number back); the
   list of `values_and_results` is a shallow clone, so the results of the request cache get the new numbers and the
   double calculation check of the page reports no difference
3. the technical setup of the pdf already lists every value of the data with its number under a heading that names
   its source (`add_values`), also the values of the presets; so the third task is done without a change

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/component/execute/ui_list.php` (`calculator_preset_query`, `sensitivity_cell`, new `calculator_scenario`, `preset_values`, `calculated_with`) | the numbers of a preset only as url vars; the calculation with other numbers only in `sensitivity_cell` | `calculator_scenario` shows the page with the numbers of a preset; the preset numbers (`preset_values`) and the calculation with other numbers (`calculated_with`) each in one place for the link, the scenario and the sensitivity cell | task 2 |
| `src/main/php/web/component/execute/calculator_definition_report.php` (`pdf`, new `add_scenarios`) | the page once with the numbers of the inputs | after it each preset on a new page: its label, its hint, the inputs and the results with the filled sensitivity table | task 2 |
| `src/test/php/unit_read/system_views_read_tests.php` (new `run_npp_ch_vote_pdf`), `src/test/php/unit_ui/use_case_ui_tests.php` (the scenario tests), `src/test/php/const/files.php` (`PDF`), `a_selected_test.php` | no pdf resource; no test of a scenario | the pdf of the NPP vote with a fixed time as `npp_ch_vote_editor.pdf`; the scenario shows the number of the preset and sets it back | task 1 and the tests of task 2 |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/npp_ch_vote_editor.pdf` | — | the new resource, written by the first run (`AUTO_UPDATE_TEST_FILES`) | task 1 |
| the pdf of the PV editor in `phrase_data_ui_tests` | the page once | unchanged, because the PV page has no preset | the scenarios only for a page with presets |
| `docs/code_test_coverage.md` (generated) | — | unchanged: the new public `ui_list::calculator_scenario` has two unit test calls (the scenario and a preset without a number) | the coverage report lists a function only below two calls |
| the server pages with presets (NPP, AHV, ABB) and the filled sensitivity table | — | unchanged: the preset link and the sensitivity cell call the shared `preset_values` and `calculated_with` with the same steps as before | the refactoring for the scenario |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/create/test_values.php` (`value_list_calculator_scenario_ui`) | only the value of the preset `[2019, inhabitants] = 123456` next to the calculator values | also the own number of the field `[Zurich, inhabitants, 2019] = 415367` | the run failed with "... and sets the number of the field back afterward: value="123456" found": the inhabitants field shows only a value with its field value phrase 2019 (`has_field_value_phrases`), which is also the preset, so the value of the preset was the number of the field before and after the scenario; the field now ranks its own value first by the page phrase Zurich, and the preset still takes the value with the fewest phrases. Lesson: the number of a field in a scenario fixture must differ from the number of the preset |
| `src/test/php/unit_ui/use_case_ui_tests.php` ("... and sets the number of the field back afterward") | the page afterward without `value="123456"` | the page afterward with the own number of the field `value="415367"` | the old check also passed for a field without a number |
| `src/main/php/web/component/execute/ui_list.php` (`sensitivity_cell`) | the closure of the cell inline in the call of `calculated_with`, a line of about 135 characters | the closure as `$show` before the call | nit 3 of the review: the line was longer than 120 characters; same steps |
| `src/main/php/web/component/execute/system_page.php` (`calculator_input`), `calculator_definition_report.php` (`add_scenarios`), `use_case_ui_tests.php` | each scenario page of the pdf repeated the four preset links under "Your assumptions" | the new optional `$with_presets` (default true) is false for a scenario page; a test shows the inputs without the preset links; the editor pdf loses the links on its four scenario pages | nit 2 of the review: a link to another preset means nothing on the page of a preset in a pdf; the page itself and the main page of the pdf keep them |
| `.gitattributes` (new) and the local git config `diff.pdf.textconv` | `git diff` of the editor pdf only says "Binary files differ", because the pdf writes its text as glyph codes | the pdf files have the diff driver `pdf`, which `pdftotext -layout` converts to text, so a change of the pdf shows the changed lines | nit 1 of the review: task 1 wants the changes of the pdf tracked directly by git; the converter is a local git setting that each clone sets once (the command is in the comment of `.gitattributes`), without it git shows the pdf as binary as before |
| `src/main/php/web/component/execute/system_page.php` (the docblock of `calculator_input`) | the `@param` of `$with_presets` in one line of about 130 characters | the same text in two lines | the nit of the review after the run: the line was longer than 120 characters, like nit 3 |
| `docs/code_user_message_exceptions.md` (generated, the default message of `system_page.php`) | `system_page.php:2280` | `system_page.php:2281` | the docblock line added above moved the default `$msg` of `system_page.php` one line down; the report was regenerated only by the next run and so came with the commit of the NPP WACC options (3741b9089). Lesson: a line added in a file with an entry in a generated code report moves that entry, so the report is part of the same change |

