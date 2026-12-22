# the plain text of the editor pdf of the NPP vote as a test resource

## Request

"see /docs/llm/coding.md and add to the tests that from src/test/resources/web/html/use_cases/npp_ch_vote_editor.pdf a
pure text file src/test/resources/web/html/use_cases/npp_ch_vote_editor.txt created so that git can use it for the pure
text differences"

Decision of the developer (2026-12-02): the text comes from the own `pdf_writer`, which keeps each text that it draws,
not from `pdftotext` in the test, so that the text is the same on every machine and needs no tool.

Found before the first edit:
1. `pdf_writer` writes each text as glyph ids of the embedded font subset, so the pdf file itself has no readable text;
   only `draw_text` sees the utf-8 text, with its position
2. the footers are drawn by `output()` after all pages are finished, so the text of a page is complete only after
   `output()`
3. a table row draws one text per cell at the same height, so the texts of the same height of a page are one line

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/php/web/html/pdf_writer.php` (`draw_text`, `new_page`, `add_footers`, new `plain_text`) and its unit test in `src/test/php/unit_ui/phrase_data_ui_tests.php` (`report_tests`) | only the pdf file | per page the drawn texts by their height, and `plain_text()`: per page its lines from the top, the cells of a line separated by `TEXT_CELL_SEP`, an empty line between two pages | the text of a pdf for git |
| `src/main/php/web/component/execute/calculator_definition_report.php` (`pdf`, new `writer`) | `pdf()` builds the report and returns the file | `writer()` builds the report and returns the `pdf_writer`, `pdf()` returns its output | the test needs the file and the text of the same report |
| `src/test/php/unit_read/system_views_read_tests.php` (`run_npp_ch_vote_pdf`) and the new `src/test/resources/web/html/use_cases/npp_ch_vote_editor.txt` | the pdf compared with its test resource | the pdf and its plain text compared with their test resources | the request |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `src/test/resources/web/html/use_cases/npp_ch_vote_editor.txt` | — | written by the first run with `AUTO_UPDATE_TEST_FILES` | the file does not exist before, so the first run reports once that it is missing and then writes it |
| `npp_ch_vote_editor.pdf` and the other pdf tests | — | unchanged | the text is only kept beside the content stream, the pdf bytes stay the same |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
