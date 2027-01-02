# a script that creates passwords with their hash for the .env files (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are
the plan; "Unexpected changes" stays empty until the developer has run the script.

## Request

"see /docs/llm/coding.md and ## create a password script" of `docs/llm/pending.md`: "create a script in /test/*
that creates a list of passwords with the corresponding hash that could be used in the .env files e.g. for
SERVER_ADMIN_2_PW="

### What exists already

- `SERVER_ADMIN_PW`, `SERVER_ADMIN_2_PW` and `SERVER_ADMIN_3_PW` hold a bcrypt hash (`shared/const/env.php`), which
  `http/server_admin.php` checks with `password_verify`; `ADMIN_PW`, `CO_ADMIN_PW`, `USER_PW` and `CO_USER_PW` hold
  the plain password, which `user::set_password` hashes with bcrypt and accepts with 8 to 72 characters
  (`user::PW_MIN_LEN`, `user::PW_MAX_LEN`)
- `server_admin/hashpw.php` turns one password, read from a hidden prompt, into its bcrypt hash
- both readers of the `.env` (`shared/const/env.php` and `read_env` of `http/server_admin.php`) cut a line at the
  first `#` and split it at the first `=`; docker-compose does not pass these values and the ansible template
  `env.j2` writes the vault value unchanged, so the `$` of a bcrypt hash needs no quotes

### Decisions of the lead

1. a standalone cli script like `server_admin/hashpw.php`, without the test environment, because it needs neither
   the database nor a class of the project
2. the passwords are drawn by `random_int` (a cryptographically secure generator) from the letters and digits
   without the lookalikes 0, O, 1, l and I, 20 characters (about 116 bits): no `#`, no `=`, no quote and no space,
   so the plain password also fits `ADMIN_PW` and the login form, and it is within the 8 to 72 characters of
   `user::set_password`
3. each hash is checked with `password_verify` before it is printed, and the script stops with a message if one
   fails
4. the number of passwords is the only argument (default 10); one line per password, the password and its hash
   separated by a tab

## Expected changes

| # | file | old | new | reason |
| --- | --- | --- | --- | --- |
| 1 | `test/create_passwords.php` | | new | prints a list of random passwords with their bcrypt hash for the `.env` files |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `test/test_coding_rules.php` resp. the coding rule tests | | possibly a finding for the new script | the tests may check every php file of `test/`, e.g. its header or its literals |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
