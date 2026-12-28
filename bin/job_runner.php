#!/usr/bin/env php
<?php

/*

    bin/job_runner.php - command line dispatcher for the non-interactive backend jobs
    ------------------

    started by the systemd zukunft-jobs.service (see deploy/systemd/) once per minute to execute the
    pending backend jobs (e.g. proactive cache refresh sweeps, database cleanup and the mails to the admin)
    without a user interaction; the reactive cache updates triggered by a user request stay out of the runner

    this entry point only bootstraps the backend and hands over to the job_runner class,
    so that the job selection logic can be unit tested without the command line bootstrap;
    without a usable database no job can be loaded, so only a mail is sent to the admin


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
use Zukunft\ZukunftCom\main\php\cfg\system\job_critical_check;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;

// refuse to run via a web request; the dispatcher may only be started from the command line
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('job_runner.php can only be started from the command line' . PHP_EOL);
}

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend bootstrap (mirrors api/api_const.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL . 'application.php';
include_once paths::MODEL_SYSTEM . 'job_critical_check.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Translator.php';

$app = new application();
$usr = user::system();
// the messages of the run, which the job runner and the end of the script report to the system user
$msg = new user_message($usr);

// test the connection before the start, because the start of a script tries to set up a database that cannot be opened,
// also if it is closed only for a moment e.g. by a restart of the database server
$closed_id = null;
$db_tst = new sql_db();
$db_tst->db_type = SQL_DB_TYPE;
if ($db_tst->open()) {
    $db_tst->close();
    try {
        // open the backend database connection without a web session (restart = true skips session_start)
        $db_con = $app->start('job_runner', false, true);
    } catch (Throwable $e) {
        // the check of the database has failed, e.g. because the database needs an upgrade
        fwrite(STDERR, 'job_runner start failed: ' . $e->getMessage() . PHP_EOL);
        $closed_id = msg_id::STATUS_CHECKS_FAILED;
    }
} else {
    $closed_id = msg_id::STATUS_DB_CLOSED;
}

if ($closed_id === null) {
    // execute the due jobs as the system user and report the result to systemd via the exit code
    $job_run = new job_runner($usr);
    try {
        $exit_code = $job_run->run($msg);
    } catch (Throwable $e) {
        log_err('job_runner run failed: ' . $e->getMessage(), 'bin/job_runner');
        fwrite(STDERR, 'job_runner run failed: ' . $e->getMessage() . PHP_EOL);
        $exit_code = job_runner::EXIT_ERROR;
    }
    $app->end($db_con, $msg);
} else {
    // with the texts of the program, because the language of the pod is part of the database
    $mtr = new Translator();
    new job_critical_check()->execute_without_db($closed_id, $msg);
    // the errors go to journald only, because the system log is part of the database
    fwrite(STDERR, implode(PHP_EOL, [$msg->all_message_text(), ...$sys->error_texts]) . PHP_EOL);
    $exit_code = job_runner::EXIT_ERROR;
}
exit($exit_code);
