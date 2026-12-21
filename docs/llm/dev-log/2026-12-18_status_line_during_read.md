# status line during a read (2026-12-18)

Task "the status line of a slow api call during one long step" of `docs/llm/pending.md`, part 1, #267.

## Request

"'058.1679 progress 14.2 sec: Daten von Abstimmung über neue KKW 2027 werden geladen (6 Sek.)
060.1700 progress 16.2 sec: Daten von Abstimmung über neue KKW 2027 werden geladen (6 Sek.)' should show an indication
to the user which data are loaded like it has been the case until a few changes ago, so something like '... and 306
more'."

The lines with "… and 306 more" were the texts of the false warnings "Trying to add …", whose sys_log inserts switched
the time category in the middle of the long loops (log `2026-12-18_pod_cache_warm_up.md`); without them the phrase
data call runs a read of seconds without a switch, and a status line is only sent at a switch.

The developer decided on 2026-12-18: "start with B (async postgres) and at the end of the line would be a more
technical indication of the actual query that has been called"; mysql stays blocking.

## Expected changes

1. a postgres read of an api call whose client has asked for the status lines waits for its rows with
   `pg_send_execute` and sends the due status line after each period (`sql_db`, `system_time_list::progress`)
2. a read of the values, results or triples of a phrase list names its data in the status line e.g.
   `values of "PV capacity", "Switzerland", "nuclear power plant" ... and 306 more` (`system_time_list::start_read`)
3. the sql name is the last part of the status line

## Changes that the expected changes might cause

- a status line also during a slow write of such an api call, because the write uses the same execute
- a failed read of such an api call writes no php warning "Query failed", because `pg_get_result` gives the error
  as a result; the exception with `pg_last_error` is thrown as before
- every query of a test run takes the new way, because the test log listens to the steps
  (`test_base::attach_progress`), so the test log can show a progress line also during a long read, and a fault of
  the new way shows up in the whole run
- `docs/llm/pending.md`: part 1 of the task is marked as done and the question about mysql is removed

## Unexpected changes

| file | before | after | reason |
|------|--------|-------|--------|
