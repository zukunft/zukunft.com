# Build Process

GitHub starts these tests, each on a new empty database:

| event | database test (`db-tests.yml`) | full test (`full-tests.yml`) |
|---|---|---|
| pull request to `develop`, `release` or `master` | yes | yes |
| push to `develop` or `release` | yes | yes, then the pull request to the next branch is created |
| start by hand (Actions, "Run workflow") | yes | yes |

- the database test runs `test/reset_db.php`, `test/test_unit.php` and `test/test_coding_rules.php`
- the full test runs `test/reset_db.php` and `test/test.php`
- a test error, an internal error or a missing summary stops the merge; a timeout is only a warning
- the complete logs are in the artifact `test-logs` of the run
- the setup of both is in `db-tests.yml`, which `full-tests.yml` calls

## Branch settings

A pull request can only be merged if both tests are successful. For `develop`, `release` and `master`
this is set on GitHub in Settings, Branches:

1. switch on "Require status checks to pass before merging", but not "Require branches to be up to date before merging",
   because each merge to `release` or `master` would then need a backward merge
2. select the checks `PostgreSQL 17 DB Unit & Coding Rules` and `Full test / PostgreSQL 17 Full Test`
3. switch on "Do not allow bypassing the above settings", because otherwise an admin can merge despite a failed test
4. for `master` switch on "Require review from Code Owners", so that the owner confirms each new production version

In Settings, Actions, General switch on "Allow GitHub Actions to create and approve pull requests".
Merge to `release` and `master` with "Create a merge commit", because a squash would cause conflicts.

## Deployment (planned)

1. if the full test is fine the code changes will be merged to the release branch and deployed to the user acceptance servers that contains a copy of the production data. Developers have no privileged access to the release deployment, so they must test using the development release that contains only public data.
2. if all relevant users have accepted the new version the update will automatically be deployed to the production pods.
