# Build Process

GitHub starts these tests, each on a new empty database:

| event | database test (`db-tests.yml`) | full test (`full-tests.yml`) |
|---|---|---|
| push to `develop` or pull request to `develop` | yes | no |
| pull request to `release` or `master` | yes | yes |
| start by hand (Actions, "Run workflow") | yes | yes |

- the database test runs `test/reset_db.php`, `test/test_unit.php` and `test/test_coding_rules.php`
- the full test runs `test/reset_db.php` and `test/test.php`
- a test error, an internal error or a missing summary stops the merge; a timeout is only a warning
- the complete logs are in the artifact `test-logs` of the run
- the setup of both is in `db-tests.yml`, which `full-tests.yml` calls

## Branch settings

A pull request to `release` or `master` can only be merged if both tests are successful. For each of the two branches
this is set on GitHub in Settings, Branches:

1. switch on "Require status checks to pass before merging" and "Require branches to be up to date before merging"
2. select the checks `PostgreSQL 17 DB Unit & Coding Rules` and `Full test / PostgreSQL 17 Full Test`
3. switch on "Do not allow bypassing the above settings", because otherwise an admin can merge despite a failed test

## Deployment (planned)

1. if the full test is fine the code changes will be merged to the release branch and deployed to the user acceptance servers that contains a copy of the production data. Developers have no privileged access to the release deployment, so they must test using the development release that contains only public data.
2. if all relevant users have accepted the new version the update will automatically be deployed to the production pods.
