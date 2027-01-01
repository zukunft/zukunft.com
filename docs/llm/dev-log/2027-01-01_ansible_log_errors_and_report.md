# the errors of the ansible log of 2027-01-01 and a report of each script (2027-01-01)

On branch `681-ansible-install-show-the-progress-log-the-test-output-and-avoid-the-error-of-ansible-galaxy`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix the errors in docs/llm/exe-log/2027-01-01_ansible_log.txt and add more info to
the log if possible. it would be fine if the log contains much more informations."

### Findings of the llm

- **2 errors without a text**: the install ended with "finished with 2 error(s)", but the task "Show the errors of the
  scripts" showed `"msg": []`. The role counts the errors by the summary lines e.g. "2 test errors", which have no
  prefix, but it found the texts with `^ERROR`, while a test writes each line after the seconds since the start of the
  script, e.g. `42251.8770 ERROR the pdf ...:` and `42251.8770 actual: 403,`. Checked with the output of the install of
  2026-12-31: the old pattern finds 0 of the 6 errors of a sample, the new one all 6. Which script had the 2 errors, and
  why, cannot be read from this log; the next run names them.
- **a cut task name**: "TASK [zukunft : Check that no secret contains a]", because yaml reads the unquoted ` #` of the
  name as the start of a comment. No other task name of the role has this.
- **7.5 hours of the installation check**: "Check the installed pod without a change of its database" (test/test_installation.php)
  took 27026 s, from 03:35:03 to 11:05:29, while it took 112 to 145 s in the installs by install.sh of 2026-12-28 to
  2026-12-31. Its output was only in the memory of ansible (no log on the pod, no task that shows it), so the reason is
  unknown. This laptop was suspended from 03:58 to 12:18 (journal: "Suspend key pressed short"), but the pod ran on and
  finished at 11:53, so the pod is another machine; a suspend of the pod itself in that time would explain it, see
  `journalctl --since "2027-01-01 03:35" --until "2027-01-01 11:06" | grep -i suspend` on the pod.
- install.sh counts the errors of the ansible output itself (`runAndCountErrors`): each line `^[0-9]+ (test|internal)
  errors` and "installation finished with N error"; so a new line of the log must never start with a number of errors,
  which the json lines of the debug output never do, because each is indented and quoted.

### Decisions of the llm

- the patterns as vars of the block without quotes, so that no escape of yaml and jinja changes them and the unit test
  applies the same patterns: `zukunft_error_pattern` with the seconds as an optional prefix of each line, the line break
  with the seconds of the next line, the seconds of the first line, the timeout line and the summary block
- `zukunft_php_error_lines`: if errors are counted but no line is found, one line says so and points to the report,
  so that the list is never empty again
- `report.yml`, imported in the block and in the rescue: for each script that has run, in the order of the install, where
  its output is, its exit code, start, end and duration, the counts of error texts, timeouts, lines of the output and
  lines on stderr, and its summary (from "... seconds for testing zukunft.com" to the end, with the times by section),
  or else the last 20 lines of stdout and stderr; the loop runs over the position of a run (`zukunft_php_ran`) and the
  label is the script, because the result of a test has the stdin with the password
- the installation check with a log on the pod (`/var/log/zukunft/test_installation.log`, 0600 like the others) by the
  new `zukunft_output_to_log`, which reads no stdin, and async with a poll every minute like the tests; its name has the
  log, so that install.sh shows the last line of the log as the progress (`outputEnd`); no `failed_when`, so an exit code
  other than 0 stops the install as before
- `zukunft_summary_runs` in the order of the install (the check before the full load), which changes no count
- at the start the settings of the install (env, branch, initial install, tests, database, url, managed parts) and after
  the clone the commit of the installed program (`zukunft_clone.after`)
- the task name with the `#` quoted

### Checks of the llm

- ansible-core 2.19 (as on the pod) in the scratchpad with the real vars of `main.yml` and the real `report.yml`, and
  fake results of the scripts with the output of 2026-12-31 and a password in their stdin: the report and the error
  texts as intended, the password in no line of the output, and the count of install.sh equal to the result of the role
  (17 and, for errors without a text, 2 with the new line); `--syntax-check` and `--list-tasks` of `test.yml` with the
  collections of `requirements.yml` pass; `prod.yml` was not called
- the new helpers of `install_steps_tests` with its sample consts, and the unchanged checks of the steps, their order and
  their conditions, in a scratch script: all 17 as expected; PHPUnit: OK (2283 tests)
- not run: `test/test_unit.php`, which runs `install_steps_tests` (the developer runs it)

## Changes

| file | change | reason |
|---|---|---|
| `deploy/ansible/roles/zukunft/tasks/main.yml` | + the pattern vars, `zukunft_php_error_lines`, `zukunft_php_ran`, `zukunft_output_to_log`; `zukunft_php_error_texts` with the new patterns; `zukunft_summary_runs` in the order of the install; + "Show the settings of this install"; the installation check with its log and async; + the import of `report.yml` in the block and the rescue | the errors were counted but not shown, the check had no output |
| `deploy/ansible/roles/zukunft/tasks/report.yml` (new) | the report of each script that has run | more info in the log |
| `deploy/ansible/roles/zukunft/tasks/program.yml` | the name of the check of the secrets quoted; `register: zukunft_clone` and "Show the commit of the installed program" | the cut name; more info |
| `deploy/ansible/README.md` | the log of the installation check, the one line per error and the report | the docs of the role |
| `src/test/php/unit/install_steps_tests.php` | + the error texts after the seconds and not a timeout, the summary and none, no cut task name and a cut sample, the log of the installation check and no password, `zukunft_output_to_log` with the exit code, the log and no login; + `step_task` (also used by `step_condition`), `task_logs`, `role_error_texts`, `role_summary`, `cut_task_names` and their consts | a positive and a negative test of each change |

## Blast radius

The role is used by `test.yml` and `prod.yml`. The new tasks only show values; the installation check runs in each
initial install, also on prod, and now also writes its log on the pod and waits by async; the rest of the install is
unchanged.

## Unexpected changes

| file | change | reason |
|---|---|---|
