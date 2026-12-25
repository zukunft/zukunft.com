<?php

/*

    test_group.php - run one group of the db read tests in a process of its own
    --------------

    started by test.php for each group of test_processes::ALL beside the unit tests, which reads the result file;
    without a result file the group is run alone with the summary at the end e.g. "php test/test_group.php npp"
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

use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

// load the base testing functions
include_once test_paths::UTILS . 'test_base.php';

// load the main test control class
include_once test_paths::UTILS . 'all_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\test_app;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use Zukunft\ZukunftCom\test\php\utils\test_processes;

$group = $argv[1] ?? '';
$result_file = $argv[2] ?? '';
if (!in_array($group, test_processes::ALL)) {
    exit('Please name one of the test groups ' . implode(', ', test_processes::ALL) . "\n");
}

global $db_con;

// open the database with the name of test.php, so that the pages of a group are the same as in one process
$app = new test_app();
$msg = new user_message();
$db_con = $app->start("unit and integration testing", $msg);

if ($db_con->is_open()) {

    // load the session user parameters
    $start_usr = new user;
    $start_usr->get($msg);

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($start_usr->id() > 0 and $start_usr->is_admin()) {

        // the same log of php notices, warnings and uncaught exceptions as in test.php
        set_error_handler('log_php_error_timestamped');
        set_exception_handler('log_php_exception_timestamped');

        $t = new all_tests();
        $t->header('Start the test group ' . $group);
        $t->set_users();
        // with a session of its own, because the api calls of a shared session wait for each other
        $t->api_login();
        if ($result_file != '') {
            file_put_contents($result_file, test_processes::STARTED);
        }

        $t->run_test_group($t, $group);

        $t->api_logout();
        if ($result_file != '') {
            file_put_contents($result_file, json_encode($t->results(), JSON_INVALID_UTF8_SUBSTITUTE));
        } else {
            $t->dsp_result();
        }

    } else {
        echo 'Only admin users are allowed to start the system testing. Login as an admin for system testing.' . "\n";
    }

    // closed without test_app::end, because it writes the time of a run longer than two seconds to the database
    $db_con->close();
}
