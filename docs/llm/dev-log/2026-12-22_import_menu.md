# import json and import users in the edit menu (2026-12-22)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are
the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"only admin users should be allowed to do a user mass import. For normal users this should be rejected. so the
normal user should have in the edit icon navbar menu a section import with import json which opens a view where the
user can select the json file to import. for admin users there should be a second entry import users."

### What exists already

- the save refuses a user (`user::import_permitted`), an ip range (`ip_range::save`) and a verb (`verb::save`) of a
  user who is no admin, also without the check of the api ("security finding 3", `import_write_tests::run_import_rights`)
- but the upload of the import view (`import::upload_refused`) and the api (`import::put_permitted`) refuse every user
  who is no admin before the file is read, so a normal user cannot import a json at all
- the view `import` (145) with the file selector exists, but no menu links to it

### Decisions of the developer

1. "import users" opens a new admin view with its own title and the same file selector and upload as "import json";
   the backend rule "users only by an admin" holds for both entries
2. a json of a normal user with users or ip ranges next to e.g. words: the save refuses only these parts with a
   message (as today) and imports the rest, so no new check before the save
3. the api (PUT api/json) gets the same right as the upload: every user who may change data

### Decisions of the llm

- the right to import is the right to change data: a known user, and an ip user only if the pod permits the changes
  of an ip user (`user::is_blocked`); "import json" is grey with the request to log in like the editor entry
- the new view is appended to `calculator_views.json` after the formula editor like it (`docs/llm/json_views.md`
  "append, never insert"), so it gets the id 202 and moves no pinned id; it moves to `system_views.json` next to the
  import view with the next re-baseline; only the views and the new components of the later files
  `portfolio_split_calculator.json`, `wind_investment.json` and `theses_complex_simple.json` move by one, of which
  none is pinned (the highest pinned component `SOLUTION_PRIO_TITLE_ID` 431 is imported before)

### Follow-up request of 2026-12-22

""import users" should use the same file selector"

- asked back, because the new view already showed the same component; the developer chose to open the import view:
  "import users" links to the existing view `import` like "import json", so the new view `import_users`, its title
  component and text, the id 202 and the one stale `type_lists.json` run are not needed; a new view exists in the
  database only after a reset, so on a pod without one its link would have shown no file selector
- the two entries differ only in who sees them: "import users" is offered to an admin, because the save refuses the
  users of every other user (`user::import_permitted`)

## Expected changes

| file | old lines | new lines | target / reason |
|---|---|---|---|
| `cfg/import/import.php` | `put_permitted`: `can_import`; `upload_refused`: `can_import` | `put_permitted`: a user with an id who is not blocked; `upload_refused` calls `put_permitted` | a normal user may import a json by the import view and the api; the save still refuses its users, ip ranges and verbs |
| `web/html/html_base.php`, `shared/enum/messages.php`, `resources/translations/*.yaml` | `view_change_list` without import | + `import_items`; `NAVBAR_IMPORT`, `NAVBAR_IMPORT_JSON`, `NAVBAR_IMPORT_USERS` | the edit menu gets the sub header "import" with "import json" for every user and "import users" for an admin |
| `resources/messages/calculator_views.json`, `shared/const/views.php`, `web/frontend.php`, `shared/enum/messages.php`, `resources/translations/*.yaml` | — | the view `import_users` (202) with the component "system title import users"; `IMPORT_USERS`, `IMPORT_USERS_ID`; the upload of `import_users` like of `import`; `FORM_TITLE_IMPORT_USERS` | the admin view of "import users"; admin only by `views::ADMIN_MASK_CODE_IDS` |

## Changes that the expected changes might cause

| file | old lines | new lines | why a change is expected |
|---|---|---|---|
| `test/php/unit/import_tests.php` | a normal user may not import by the api | a normal user may, a user without id may not | the new right of `put_permitted` |
| `test/php/unit_write/import_write_tests.php` | `run_import_rights`: the api refuses a normal user | the api permits a normal user, the save still refuses its ip range and user | the new right; the save checks stay the security barrier |
| `test/php/unit_write/import_upload_write_tests.php` | the normal user gets `IMPORT_UPLOAD_NOT_PERMITTED` | a user without login gets it | the new right; the text asks to log in instead of asking an admin |
| `test/php/unit_ui/base_ui_tests.php` | — | the import entries of a normal user and of an admin | positive and negative: "import users" only for an admin |
| `shared/const/views.php` | the lists of the views | `IMPORT_USERS` in `ADMIN_MASK_CODE_IDS`, `IP_BLOCKED_MASKS_CODE_IDS`, `PROCESS_STEP_MASKS_CODE_IDS`, `IM_EXPORT_MASKS_IDS`, `TEST_VIEW_IDS` | admin only, changes data, never cached and the snapshot of the view |
| `test/php/create/test_pinned_ids.php` | — | `[views::IMPORT_USERS, views::IMPORT_USERS_ID]` | the id 202 is checked against the regenerated `list.csv` |
| the html snapshots with the edit menu (978 files) | — | changed once | generated: the sub header "import" with "import json"; the snapshot of the new view |
| `test/resources/unit/view/list.csv`, `.../component/list.csv`, `docs/code_*.md` | — | — | generated: the new view and component and the moved ids of the three later files |
| `test/resources/api/type_lists/type_lists.json` | — | + the view 202 | generated by the reset after the unit tests, so the first run reports it as stale in `system_view_ui_tests` ("the views of type_lists.json have the ids of views::TEST_VIEW_IDS") and skips the view snapshots once |

## Unexpected changes

| file | old lines | new lines | what and why |
|---|---|---|---|
| `resources/messages/calculator_views.json`, `shared/const/views.php`, `web/frontend.php`, `test/php/create/test_pinned_ids.php` | the planned view `import_users` (202), its component, consts, lists, upload route and pinned id | unchanged | follow-up of 2026-12-22: "import users" opens the import view, so none of it is needed |
| `shared/enum/messages.php`, `resources/translations/*.yaml` | `FORM_TITLE_IMPORT_USERS` | — | the title of the dropped view; `NAVBAR_IMPORT_USERS` of the menu entry stays |
| `web/html/html_base.php` | `import_items`: "import users" links to `views::IMPORT_USERS` | links to `views::IMPORT` | the same file selector as "import json" |
| `test/php/unit_ui/base_ui_tests.php` | the entries checked by their urls | by their texts and the two links to the import view of an admin | both entries have the same url |
| `test/php/create/test_users.php` | `user_sys_normal`: `user_profiles::NORMAL` | `user_profiles::EMAIL` | found by the unit test "... and a normal user" (`import_tests`, put_permitted false) of the first run: `NORMAL` is an alias of `IP_ONLY`, so the unit test user was a user without login, whose changes the test config blocks, while the same user of `users.json` has the email profile; the other unit tests of this user check only the admin and developer rights and the id, so none changes |

## Lessons learned by llm

- `user_profiles::NORMAL` is the ip only profile, not a logged in user; a right that depends on the login
  (`user::is_blocked`) needs a test user with the email profile like the one of `users.json`.

## Lessons learned by human
