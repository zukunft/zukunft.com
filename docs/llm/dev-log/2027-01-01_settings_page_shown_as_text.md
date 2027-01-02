# the settings page shown as text after an install by ansible (2027-01-01)

On branch `681-ansible-install-show-the-progress-log-the-test-output-and-avoid-the-error-of-ansible-galaxy`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and can this also be fixed: The settings page is not shown after a ansible installation on
debian. ... Click on settings in the NAVBAR menu, instead of the settings page this is shown as text: <!DOCTYPE html>
<script>const p = new URLSearchParams(location.search); p.set('m', 'system_config'); ..."

### Findings of the llm

- the link opens the short url `/settings`, a static forward page in the docroot without file extension
  (`html_base::FORWARD_PAGE`), like the other forward pages and short urls of the pinned views: `login`,
  `login_activate`, `logout`, `signup`, `find`, `problems`, `pv`, `nnp`, `akw`, `nucleaire`, `nucleare`,
  `portfolio_split`, `company_sheet`
- apache sends a file without a known extension without a `Content-Type`; the local apache sends no
  `X-Content-Type-Options`, so the browser guesses html (`curl -I http://localhost/settings` has no type), but the
  apache config of the ansible role and of install.sh (`apache_zukunft.conf.j2`) sets
  `Header setifempty X-Content-Type-Options "nosniff"`, so the browser must not guess and shows the code as text
- reproduced with a private apache in the scratchpad (`AllowOverride All` and the nosniff header like the template),
  once with the `.htaccess` of HEAD and once with the new one: before `/settings`, `/login` and `/pv` had no type, after
  the change `text/html`; a `secret.json` stays refused (403)
- `bin/pod_check.php` read the forward pages by curl, which reads html without a type, so the check of the install
  passed with this bug
- a `<meta http-equiv="Content-Type">` in the page would not help, because a browser reads it only after it has decided
  to parse the answer as html

### Decisions of the llm

- `ForceType text/html` in the block of the `.htaccess` that allows the files without extension by their names, so the
  list of the names stays in one place; it needs the override FileInfo, which the `RedirectMatch` rules of the same file
  need already, so no pod that reads this `.htaccess` now gets a 500 error
- `pod_check::forward_check` names a short url without the html type (`type_issue`, with its own text for a missing and
  for another type), also if its target is fine; `get` returns also the content type of the last answer (`content_type`,
  the type of a redirect does not count)

## Changes

| file | change | reason |
|---|---|---|
| `.htaccess` | + `ForceType text/html` for the files without extension | the forward pages were shown as text |
| `src/test/php/utils/pod_check.php` | + `content_type`, `type_issue`, `ISSUE_NO_TYPE`, `ISSUE_TYPE`, `CONTENT_TYPE_HEADER`, `HTML_TYPE`; `get` returns the type; `forward_check` names a wrong type | the check of the pod missed it |
| `src/test/php/unit/pod_check_tests.php` | + the type after a redirect and not the one of the redirect, html is fine, no type and another type are named | a positive and a negative test |
| `src/test/php/unit_ui/base_ui_tests.php` | + the `.htaccess` sends each file without extension as html, and a block without the type is found; + `forward_page_type` | a positive and a negative test; the `.htaccess` of HEAD fails it |

### Checks of the llm

- the new functions with the sample consts and the real `.htaccess` in a scratch script: all as expected, also that
  the `.htaccess` of HEAD gives no type
- `forward_check` against the private apache: with the old `.htaccess` it names "is sent without a content type", with
  the new one not
- PHPUnit: OK (2283 tests); not run: `test/test_unit.php` with `pod_check_tests` and `base_ui_tests` (the developer)

## Blast radius

Every pod that serves the docroot with this `.htaccess`, also prod: only the files without extension of the list get
the type `text/html`, which all of them are. A pod with the old `.htaccess` is now named by `bin/pod_check.php` with one
error per short url until its program is updated.

## Unexpected changes

| file | change | reason |
|---|---|---|
