# the post of the calculator editor pdf ends before the pdf (2026-12-31)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '916.0775 ERROR the pdf of the calculator editor is created from the posted
data of the page: diff: number 0 != 200 ... took 3.0037 seconds ... expected: %PDF- ... timeout: ... but not without
the token of the session, took 1.8451 of max 0.03 sec ... timeout: ... and not with another token, took 0.1 of max
0.03 sec' if needed"

### Findings of the llm

- `test_base::post_with_session` ends the curl request after `TIMEOUT_LIMIT_LONG` (3 s), but the assert of the pdf
  allows `TIMEOUT_LIMIT_IMPORT` (12 s): after 3.0 s curl has no status (0) and no answer
- `http/calculator_pdf.php` keeps the php session from `$app->start` to `$app->end`, so the pdf request that curl has
  ended runs on and locks the session: the next request of the same session waits 1.8 s, about 4.8 s after the start
  of the pdf

### Decisions of the llm

- `post_with_session` gets the seconds of curl as parameter, by default the 3 s as before; the pdf post passes the
  limit of its assert, so the pdf is complete before the negative requests and they do not wait for the session
- `http/calculator_pdf.php` stays as it is: the release of the session before the pdf (like
  `frontend::report_release_session` of the report in `http/view.php`) and its time limit are questions to the
  developer

## Changes

| file | change | reason |
|---|---|---|
| `src/test/php/utils/test_base.php` | `post_with_session` + `int $timeout = self::TIMEOUT_LIMIT_LONG` for `CURLOPT_TIMEOUT` | curl ended the pdf request after 3 s |
| `src/test/php/unit_api/api_tests.php` | the pdf post passes `$t::TIMEOUT_LIMIT_IMPORT` | the same |

## Open

- `http/calculator_pdf.php` locks the session of the user while the pdf is created, so the other pages of the user
  wait; and it has no `set_time_limit` like the report pdf (`calculator_report::MAX_TIME_SEC`), so a big pdf such as
  the NPP vote editor (93 s in the read test) may end at the 30 s of `max_execution_time`

## Unexpected changes

| file | change | reason |
|---|---|---|
