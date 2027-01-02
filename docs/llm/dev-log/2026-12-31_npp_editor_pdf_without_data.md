# the editor pdf of the NPP vote without its data (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '120.7626 ERROR the editor pdf of the NPP vote with its scenarios is
unchanged: ... actual: 1253489 bytes instead of 46089 ... updated .../npp_ch_vote_editor.pdf ... ERROR ... and its
text: ... actual: Calculator definition of new NPP vote 2027' if needed"

### Findings of the llm

- the pdf and the text of this run are the same as in HEAD (1253489 and 248388 bytes), so the code is right
- the file on disk before the run was the pdf of an empty walk: the title ends after "Calculator definition of "
  (no page name) and the page title field is missing (no calculator), so 2 pages with only the title and the setup
- an earlier run got no data from the phraseData api and, with `AUTO_UPDATE_TEST_FILES = true`, wrote that pdf as
  expected file; this run wrote the right one back; the reason: the apache log has "Maximum execution time of 30
  seconds exceeded" in `phrase_data->export_json` of the NPP vote (phrase -4109) at 10:43:57 and 10:44:01, see
  `2026-12-31_page_cache_after_api_timeout.md`

### Decisions of the llm

- `run_npp_ch_vote_pdf` checks the load of the data with a message of its own and compares the pdf and its text only
  if the data is loaded (`docs/llm/dependent-errors.md`); else a warning says that the pdf is not compared, so a
  missing answer of the api shows as the failed load and never changes the expected files
- the negative test of the pdf without a calculator does not depend on the load and stays outside the guard

## Changes

| file | change | reason |
|---|---|---|
| `src/test/php/unit_read/system_views_read_tests.php` | `run_npp_ch_vote_pdf`: + the assert of the load, the pdf and text compare in `if ($load_msg->is_ok())`; the line of the negative wrapped to 120 chars | an empty walk wrote its pdf over the expected file |

## Unexpected changes

| file | change | reason |
|---|---|---|
