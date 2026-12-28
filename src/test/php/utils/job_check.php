<?php

/*

    test/php/utils/job_check.php - check that the scheduler of a pod runs the backend jobs
    ----------------------------

    $job_chk is the suggested var name

    creates a job as the system user and waits until the scheduler of the pod, which is the systemd timer zukunft-jobs
    or the docker service jobs, has executed it by bin/job_runner.php (see bin/job_check.php); the check itself never
    executes the job, because only the scheduler is tested

    the job is a cleanup of the database, which the job runner does anyway once per minute, so that the check is safe on
    a production pod; the row of the executed job is removed, so that the check changes nothing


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

namespace Zukunft\ZukunftCom\test\php\utils;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'job_types.php';

use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;

class job_check
{

    // the scheduler starts each minute, systemd up to 70 seconds later (AccuracySec and RandomizedDelaySec), and only
    // after the end of the last run, which may take longer than a minute e.g. for the first status report
    const int WAIT_SEC = 300;
    // the seconds between two reads of the job, each with a line for the progress of install.sh
    const int POLL_SEC = 10;
    // the lines of the check
    const string START = 'check the job scheduler with the job ';
    const string PROGRESS = 'progress waiting for the job scheduler, %d sec';
    const string DONE = 'the job scheduler has executed the job after %d sec';
    // the start of the line that script/install.sh shows on the terminal
    const string ERROR = 'ERROR ';
    // what is named for a job that has not been executed
    const string ISSUE_NOT_SAVED = 'the job for the check of the job scheduler cannot be created: ';
    const string ISSUE_NOT_STARTED = 'the job scheduler has not started the job within %d sec, see '
        . '"check the job status" in docs/deployment.md';
    const string ISSUE_NOT_DONE = 'the job of the job scheduler has after %d sec the status "%s" instead of "'
        . job_statuum::STATUS_DONE . '"';
    const string ISSUE_NOT_REMOVED = 'the executed job cannot be removed: ';
    // the last line of the check, which script/install.sh and the ansible role count, the same text as
    // test_base::SUMMARY_TEST_ERRORS, which is not loaded by bin/job_check.php
    const string SUMMARY_ERRORS = ' test errors';


    /*
     * run
     */

    /**
     * create a job, wait until the scheduler has executed it and name what is wrong
     *
     * @param user $usr the system user, who requests the job
     * @param user_message $msg with the system user, to report a problem of the database
     * @return int the number of errors: zero if the scheduler has executed the job, else one
     */
    function run(user $usr, user_message $msg): int
    {
        $job = $this->job($usr);
        if ($job->save($msg)) {
            $this->line(self::START . $job->dsp_id());
            $start = time();
            $status = $this->wait($job, $start, $msg);
            $seconds = time() - $start;
            $issue = $this->issue($status, $seconds);
            // a job that is not done stays for the analysis and is removed later by the cleanup of the database
            if ($issue == '') {
                $this->line(sprintf(self::DONE, $seconds));
                if (!$job->del($msg)) {
                    $issue = self::ISSUE_NOT_REMOVED . $msg->all_message_text();
                }
            }
        } else {
            $issue = self::ISSUE_NOT_SAVED . $msg->all_message_text();
        }
        $errors = 0;
        if ($issue != '') {
            $this->line(self::ERROR . $issue);
            $errors = 1;
        }
        return $errors;
    }


    /*
     * check
     */

    /**
     * @param user $usr the system user, who requests the job
     * @return job the new job, with the highest priority, so that other waiting jobs do not delay the check
     */
    function job(user $usr): job
    {
        $job = new job($usr);
        $job->set_type(job_types::DB_CLEANUP, $usr);
        $job->priority = job_statuum::PRIO_HIGHEST;
        return $job;
    }

    /**
     * @param string $status the code id of the last status of the job
     * @param int $seconds how long the check has waited
     * @return string what is wrong, '' if the scheduler has executed the job without an error
     */
    function issue(string $status, int $seconds): string
    {
        $result = '';
        if ($status == job_statuum::STATUS_NEW) {
            $result = sprintf(self::ISSUE_NOT_STARTED, $seconds);
        } elseif ($status != job_statuum::STATUS_DONE) {
            $result = sprintf(self::ISSUE_NOT_DONE, $seconds, $status);
        }
        return $result;
    }

    /**
     * @param string $status the code id of the status of the job
     * @param int $seconds how long the check has waited
     * @return bool true if the job is not yet completed and the time of the check is not yet over
     */
    function is_waiting(string $status, int $seconds): bool
    {
        return (!in_array($status, job_statuum::CLOSED_STATUUM) and $seconds < self::WAIT_SEC);
    }


    /*
     * internal
     */

    /**
     * @param job $job the saved job
     * @param int $start the unix time when the check has started to wait
     * @param user_message $msg to report a problem of the load
     * @return string the code id of the last status of the job
     */
    private function wait(job $job, int $start, user_message $msg): string
    {
        $status = $this->status($job, $msg);
        while ($this->is_waiting($status, time() - $start)) {
            sleep(self::POLL_SEC);
            $status = $this->status($job, $msg);
            $this->line(sprintf(self::PROGRESS, time() - $start));
        }
        return $status;
    }

    /**
     * @param job $job the saved job
     * @param user_message $msg to report a problem of the load
     * @return string the code id of the status that the job has now in the database, '' if the job is missing
     */
    private function status(job $job, user_message $msg): string
    {
        global $sys;
        $result = '';
        $job_db = new job($job->get_user());
        if ($job_db->load_by_id($job->id(), $msg) != 0) {
            $result = (string)$sys->typ_lst->job_sta->code_id($job_db->status_id());
        }
        return $result;
    }

    /**
     * @param string $text a line of the check e.g. what is wrong
     * @return void
     */
    private function line(string $text): void
    {
        echo $text . PHP_EOL;
    }

}
