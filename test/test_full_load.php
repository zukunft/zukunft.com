<?php

/*

    test_full_load.php - run all tests and then load the full initial setup data
    ------------------

    this runs the same unit, read, api and write tests as test.php and, if the tests
    are fine, additionally imports the complete initial setup data via
    all_unit_write_tests::import_base_data() to fully fill the local database.
    import_base_data() is deliberately not part of test.php because it loads a large
    amount of data that is not needed for the regular test run.
    checks that only developers and local admin can start the tests


    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script may only be run from the command line.');
}

include_once 'test_const.php';

// load the main test class to get the test environment
include_once TEST_PHP_PATH . 'test_app.php';

use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\test_app;

// load the base testing functions
include_once test_paths::UTILS . 'test_base.php';

// load the main test control class
include_once test_paths::UTILS . 'all_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_format;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\test\php\unit_ui\all_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\all_workflow_tests;
use Zukunft\ZukunftCom\test\php\unit_write\import_write_tests;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use const Zukunft\ZukunftCom\test\php\utils\ERROR_LIMIT;
use const Zukunft\ZukunftCom\test\php\utils\FRONTEND_TEST;
use const Zukunft\ZukunftCom\test\php\utils\WORKFLOW_TEST;

global $db_con;

// open database and display header
$app = new test_app();
// the start reports 'config is empty' on a pod where the config has not been imported yet, which is the case
// that this script fixes; a message with an error stops the row mappers (e.g. of the user), so the start gets
// its own message and the loading and the reports of the tests start with a clean one
$start_msg = new user_message();
$db_con = $app->start("unit and integration testing with full data load", $start_msg);
$msg = new user_message();

if ($db_con->is_open()) {

    // load the session user parameters
    $start_usr = new user;
    $result = $start_usr->get($msg);

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($start_usr->id > 0) {
        if ($start_usr->is_admin()) {

            global $sys;

            // run the same test suites as run_all_tests() but without the database
            // read and database write tests, with the unit tests upfront
            $sys->errors = 0;
            $t = new all_tests();
            $t->set_users();
            $t->header('Start zukunft.com tests without database read or write tests');

            // php test/test_full_load.php --data-only skips the tests and only imports the data, e.g. to repair a pod
            // where a failing test has stopped the script before the import
            $data_only = in_array('--data-only', $argv ?? [], true);
            if (!$data_only) {

            // login so that the api calls of the test scripts are permitted
            // also on a pod that blocks the changes of a user without login
            $t->api_login();

            // prepare the frontend dummy cache used by the unit and ui tests
            $ui = new frontend('full data load tests');
            $usr_ui = new user_ui($t->usr1->api_json());
            $msg_ui = new user_message_ui($usr_ui);
            $ui->load_dummy_cache_from_test_resources($msg_ui, file_get_contents(test_files::TYPE_LISTS_CACHE));

            // run the unit tests upfront (no database connection needed)
            $t->run_unit($ui);

            // create the html frontend pages based on the url (no database access)
            if ($sys->errors <= ERROR_LIMIT and FRONTEND_TEST) {
                $ui = new frontend('unit ui tests');
                $ui->load_dummy_cache_from_test_resources($msg_ui, file_get_contents(test_files::TYPE_LISTS_CACHE));
                new all_ui_tests()->run($t, $ui);
            }

            // run the workflow tests
            if ($sys->errors <= ERROR_LIMIT and WORKFLOW_TEST) {
                // reload the users from the database, because run_unit has replaced them with the
                // in-memory unit dummies whose profile can differ from the stored user row; the
                // workflow tests write to the database, and a profile mismatch blocks e.g. the
                // uses_sandbox user update as an escalation attempt (see user::enforce_profile_privilege),
                // which leaves half-written test words behind; test.php reloads the users the same
                // way via the db read tests that run before its workflow tests
                $t->set_users();
                $usr_msg_ui = new MapObject()->convertMsgToUi($msg);
                new all_workflow_tests()->run($t, $t->usr1, $usr_msg_ui);
            }

            // end the admin session used for the api calls of the test scripts
            $t->api_logout();

            // display the test results
            if ($t->format == text_log_format::HTML) {
                $t->dsp_result_html();
            } else {
                $t->dsp_result();
            }
            }

            // additionally load the complete initial setup data into the database
            $t->header('Load the full initial setup data');
            // the unit tests have replaced the users and the types by dummies, which miss e.g. most of the verbs
            $t->set_users();
            $msg->usr = $t->usr_system;
            $sys->load_type_lists($db_con, $msg);
            // the errors of the tests are already in the summary above
            $sys->errors = 0;
            $sys->error_texts = [];
            // as the owner of the system data, because the import of another user changes it only for this user
            $result = $t->import_base_data($t->usr_system);
            // the requesting user of the test data import like in test_re_pin.php, because a save refuses a change
            // without it
            $msg->usr = $t->usr1;
            $imp_msg = $msg->clone_reset(); // a buffer, because $msg holds the reports of the tests before
            if (!$t->import_test_data($t->usr1, $imp_msg)) {
                $result .= $imp_msg->all_message_text();
            }
            if ($result != '') {
                echo $result . "\n";
            }
            // the 0.0.2 sample as the data of its public users also on a tested pod without a reset in test.php,
            // until the real 0.0.2 users and their data are imported in prod (docs/llm/pending.md)
            new import_write_tests()->run_v002_sample($t);
            // install.sh counts the files that cannot be imported by this line
            $t->dsp_internal_errors();

        } else {
            echo 'Only admin users are allowed to start the system testing. Login as an admin for system testing.' . "\n";
        }
    } else {
        echo 'The full data load has not been started, because no user could be loaded: ' . $result
            . ' / user id ' . $start_usr->id . ' name "' . $start_usr->name . '" ip "' . $start_usr->ip_addr . '"'
            . ' / ' . $msg->all_message_text() . "\n";
    }

    // Closing connection
    $app->end($db_con, false);
} else {
    // never end silently, because the setup would continue without the sample data
    echo 'The full data load has not been started, because the database connection could not be opened: '
        . $start_msg->all_message_text() . "\n";
    exit(1);
}