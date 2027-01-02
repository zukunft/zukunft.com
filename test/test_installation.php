<?php

/*

    test_installation.php - check an installed pod without a change of its database
    ---------------------

    checks the pinned ids and the rows with a code id, runs the unit tests and the db read tests that need no test
    row, and shows at the end each fixed row that a test of the run has changed; without an api or a page call,
    because a login writes a session and the type list api writes the type cache
    checks that only developers and local admin can start the tests
    script/install.sh and the ansible role run it before the full load and the start of the job scheduler, because it
    expects the rows of the setup, and count the errors of its summary and an exit code other than 0, which it gives if
    the check could not run e.g. without the admin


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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

// load the base testing functions
include_once test_paths::UTILS . 'test_base.php';

// load the main test control class
include_once test_paths::UTILS . 'all_tests.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';

use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_format;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\test_app;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use const Zukunft\ZukunftCom\test\php\utils\ERROR_LIMIT;

global $db_con;
global $cac;
global $sys;

// open database and display header
$app = new test_app();
$msg = new user_message();
$db_con = $app->start(test_app::INSTALLATION_TESTS, $msg);
// an error for the install if the check could not run, because then no summary names the errors
$exit_code = job_runner::EXIT_OK;

if ($db_con->is_open()) {

    // the admin of the command line by its ip, the user that user::get finds, but without adding a missing one
    $start_usr = new user;
    $admin_found = $start_usr->load_by_ip(users::SYSTEM_ADMIN_IP, $msg);
    $cac->set_user($start_usr);

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if (!$admin_found) {
        echo 'The system admin is missing, so the installation is not complete. ' . $msg->all_message_text() . "\n";
        $exit_code = job_runner::EXIT_ERROR;
    } else {
        // the user of each query, as user::get sets it, so that the read tests read as in test.php
        $db_con->usr_req = $start_usr;
        if ($start_usr->is_admin()) {

            // init tests
            $t = new all_tests();
            $t->set_users();
            $t->header('Start the zukunft.com installation tests');
            // so that the system log read test names each open entry that this run has written
            $t->set_log_start();

            // first, because a moved id is the cause of the read tests that fail after it,
            // and the rows read here are compared with the rows at the end of the run
            $t_db = new test_db_load($t);
            $t_db->installation_check($msg);

            $ui = new frontend('installation tests');
            $usr_ui = new user_ui($t->usr1->api_json());
            $msg_ui = new user_message_ui($usr_ui);
            $ui->load_dummy_cache_from_test_resources($msg_ui, file_get_contents(test_files::TYPE_LISTS_CACHE));
            $t->run_unit($ui);

            if ($sys->errors <= ERROR_LIMIT) {
                $t->run_installation_db_tests($t, $ui);
            }

            // also after the error limit, because the tests that have run may have changed a row
            $t_db->csv_leftover_check($msg, test_db_load::TESTS_INSTALLATION);

            // display the test results
            if ($t->format == text_log_format::HTML) {
                $t->dsp_result_html();
            } else {
                $t->dsp_result();
            }

        } else {
            echo 'Only admin users are allowed to start the system testing. '
                . 'Login as an admin for system testing.' . "\n";
            $exit_code = job_runner::EXIT_ERROR;
        }
    }

    // closed without test_app::end, because it writes the time of a run longer than two seconds to the database
    $db_con->close();

} else {
    // never end silently, because the install would else end with "finished successfully" without any check
    echo 'The installation check has not been started, because the database connection could not be opened: '
        . $msg->all_message_text() . "\n";
    $exit_code = job_runner::EXIT_ERROR;
}

exit($exit_code);
