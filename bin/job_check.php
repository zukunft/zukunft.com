#!/usr/bin/env php
<?php

/*

    bin/job_check.php - check that the scheduler of this pod runs the backend jobs
    -----------------

    creates a job and waits up to five minutes until the scheduler, which is the systemd timer zukunft-jobs or the
    docker service jobs, has executed it (see src/test/php/utils/job_check.php); safe on a production pod
    the last step of script/install.sh and of the ansible role, which count the errors of its last line and an exit
    code other than 0, which it gives if the database cannot be opened

    usage: php bin/job_check.php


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

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\utils\job_check;

// refuse to run via a web request, because the check may only be started from the command line
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('job_check.php can only be started from the command line' . PHP_EOL);
}

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend bootstrap (mirrors bin/job_runner.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL . 'application.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';

// set the path const for the test code (mirrors bin/pod_check.php)
const TEST_PATH = paths::SRC . 'test' . DIRECTORY_SEPARATOR;
const TEST_PHP_PATH = TEST_PATH . 'php' . DIRECTORY_SEPARATOR;
const TEST_CONST_PATH = TEST_PHP_PATH . 'const' . DIRECTORY_SEPARATOR;
include_once TEST_CONST_PATH . 'paths.php';
include_once test_paths::UTILS . 'job_check.php';

// test the connection before the start, because the start of a script tries to set up a database that cannot be opened
$db_tst = new sql_db();
$db_tst->db_type = SQL_DB_TYPE;
if ($db_tst->open()) {
    $db_tst->close();
    $app = new application();
    $usr = user::system();
    $msg = new user_message($usr);
    try {
        $db_con = $app->start('job_check', false, true);
        $errors = new job_check()->run($usr, $msg);
        // closed without application::end, because it would write the time of the wait as a slow call
        $db_con->close();
        echo $errors . job_check::SUMMARY_ERRORS . PHP_EOL;
        $exit_code = job_runner::EXIT_OK;
    } catch (\Throwable $e) {
        fwrite(STDERR, 'job_check failed: ' . $e->getMessage() . PHP_EOL);
        $exit_code = job_runner::EXIT_ERROR;
    }
} else {
    fwrite(STDERR, 'the job scheduler cannot be checked, because the database cannot be opened' . PHP_EOL);
    $exit_code = job_runner::EXIT_ERROR;
}
exit($exit_code);
