<?php

/*

    test/create/test_jobs.php - create the test jobs entries
    ----------------------------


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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\create;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_list.php';
include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once test_paths::CREATE . 'test_users.php';
include_once test_paths::UNIT . 'sys_log_tests.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_list;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;

class test_jobs
{

    /*
     * init
     */

    // use the global test environment
    private test_cleanup $env;

    function __construct(test_cleanup $env)
    {
        $this->env = $env;
    }


    /*
     * map
     */

    /**
     * @return job a batch job entry with some dummy values
     */
    function job(): job
    {
        $t_usr = new test_users();
        $sys_usr = $t_usr->system_user();
        $job = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job->id = 1;
        // the user who has requested the job like the seeded job row, so the api json names the same owner
        $job->owner = test_users::user_sys_test();
        $job->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job->start_time = new DateTime(sys_log_tests::TV_TIME);
        $job->priority = job_statuum::PRIO_HIGHEST;
        return $job;
    }

    /**
     * @return job a batch job entry with all fields set
     */
    function job_filled(): job
    {
        $t_usr = new test_users($this->env);
        $t_src = new test_sources($this->env);
        $t_ref = new test_refs($this->env);
        $sys_usr = $t_usr->system_user();
        $job = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job->id = 2;
        $job->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job->set_status(job_types::BASE_IMPORT, $sys_usr);
        $job->start_time = new DateTime(sys_log_tests::TV_TIME);
        $job->end_time = new DateTime(sys_log_tests::TV_TIME_TWO);
        $job->parameter = '1';
        $job->change_field = 2;
        $job->row_id = 3;
        $job->src = $t_src->source_reserved();
        $job->ref = $t_ref->reference();
        $job->priority = job_statuum::PRIO_HIGHEST;
        return $job;
    }

    /**
     * @return job a value update job without the formula that it needs to be added to a job list
     */
    function job_value_update(): job
    {
        $t_usr = new test_users($this->env);
        $job = $this->job();
        $job->set_type(job_types::VALUE_UPDATE, $t_usr->system_user());
        return $job;
    }

    /**
     * @return job_list a list of batch job entries with some dummy values
     */
    function job_list(): job_list
    {
        $t_usr = new test_users($this->env);
        $sys_usr = $t_usr->system_user();
        $job_lst = new job_list($sys_usr);
        $job_lst->add($this->job());
        return $job_lst;
    }

    /**
     * fixture for admin_jobs_delayed and similar consumers; mixes open jobs with different request
     * times against one already-closed job so callers can verify both the "open only" filter and the
     * "longest delay first" ordering; the jobs are appended in non-sorted insertion order on purpose
     * so any caller that sorts by request_time has to actually do the work
     *
     * @return job_list two delayed (open, end_time null) jobs and one not-delayed (closed) job
     */
    function job_list_delayed(): job_list
    {
        $t_usr = new test_users($this->env);
        $sys_usr = $t_usr->system_user();
        $job_lst = new job_list($sys_usr);

        // delayed job, requested later and already started but never ended → shorter delay
        $job_newer = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME_TWO));
        $job_newer->id = 2;
        $job_newer->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_newer->start_time = new DateTime(sys_log_tests::TV_TIME_ASSIGNED);
        $job_newer->priority = job_statuum::PRIO_LOWEST;
        $job_lst->add_obj($job_newer);

        // not-delayed job, end_time set → must be filtered out by admin_jobs_delayed
        $job_closed = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME_ASSIGNED));
        $job_closed->id = 3;
        $job_closed->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_closed->start_time = new DateTime(sys_log_tests::TV_TIME_ASSIGNED);
        $job_closed->end_time = new DateTime(sys_log_tests::TV_TIME_CLOSED);
        $job_closed->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_closed);

        // delayed job, requested first and never started → longest delay; added last to exercise the sort
        $job_oldest = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_oldest->id = 1;
        $job_oldest->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_oldest->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_oldest);

        return $job_lst;
    }

    /**
     * fixture for the job dashboard of a user: two running jobs, of which the one requested later has started
     * later, so that the order of the start differs from the order of the request, one waiting job requested
     * first and two ended jobs; the jobs are appended in a non-sorted order so the dashboard has to sort them
     *
     * @return job_list the running jobs 41 and 42, the waiting job 43 and the ended jobs 44 and 45
     */
    function job_list_dashboard(): job_list
    {
        $t_usr = new test_users($this->env);
        $sys_usr = $t_usr->system_user();
        $job_lst = new job_list($sys_usr);

        // ended first
        $job_ended_first = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_ended_first->id = 44;
        $job_ended_first->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_ended_first->start_time = new DateTime(sys_log_tests::TV_TIME);
        $job_ended_first->end_time = new DateTime(sys_log_tests::TV_TIME_ASSIGNED);
        $job_lst->add_obj($job_ended_first);

        // running, requested later and started later
        $job_started_later = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME_TWO));
        $job_started_later->id = 42;
        $job_started_later->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_started_later->start_time = new DateTime(sys_log_tests::TV_TIME_ASSIGNED);
        $job_lst->add_obj($job_started_later);

        // waiting, requested first but not yet started
        $job_waiting = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_waiting->id = 43;
        $job_waiting->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_lst->add_obj($job_waiting);

        // ended last
        $job_ended_last = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_ended_last->id = 45;
        $job_ended_last->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_ended_last->start_time = new DateTime(sys_log_tests::TV_TIME_TWO);
        $job_ended_last->end_time = new DateTime(sys_log_tests::TV_TIME_CLOSED);
        $job_lst->add_obj($job_ended_last);

        // running, requested first and started first
        $job_started_first = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_started_first->id = 41;
        $job_started_first->set_type(job_types::BASE_IMPORT, $sys_usr);
        $job_started_first->start_time = new DateTime(sys_log_tests::TV_TIME_TWO);
        $job_lst->add_obj($job_started_first);

        return $job_lst;
    }

    /**
     * fixture for the job_runner due-job selection: two new jobs with a request time in the past (due)
     * with a different priority, one new job scheduled in the future (not due) and one already done job
     * (not due); the status is set to the loaded status id so it matches what due_jobs compares against;
     * the jobs are appended in a non-sorted order so the caller has to sort by priority
     *
     * @return job_list the mixed jobs for the due selection test (ids 11, 12, 14, 15)
     */
    function job_list_due_mix(): job_list
    {
        global $sys;
        $t_usr = new test_users($this->env);
        $sys_usr = $t_usr->system_user();
        $new_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_NEW);
        $done_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_DONE);
        $job_lst = new job_list($sys_usr);

        // new and due, lowest priority
        $job_low = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_low->id = 11;
        $job_low->status_id = $new_id;
        $job_low->priority = job_statuum::PRIO_LOWEST;
        $job_lst->add_obj($job_low);

        // done and therefore not due
        $job_done = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_done->id = 15;
        $job_done->status_id = $done_id;
        $job_done->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_done);

        // new and due, highest priority
        $job_high = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_high->id = 12;
        $job_high->status_id = $new_id;
        $job_high->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_high);

        // new but scheduled in the future and therefore not yet due
        $job_future = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME_CLOSED));
        $job_future->id = 14;
        $job_future->status_id = $new_id;
        $job_future->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_future);

        return $job_lst;
    }

    /**
     * fixture for the job_runner due-job selection tie-break: two new and due jobs with the same
     * priority but a different request time, added newest first, so the selection has to break the
     * priority tie by the request time (oldest first)
     *
     * @return job_list two same-priority due jobs for the tie-break test (ids 21, 22)
     */
    function job_list_due_same_priority(): job_list
    {
        global $sys;
        $t_usr = new test_users($this->env);
        $sys_usr = $t_usr->system_user();
        $new_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_NEW);
        $job_lst = new job_list($sys_usr);

        // requested later, added first
        $job_newer = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME_TWO));
        $job_newer->id = 21;
        $job_newer->status_id = $new_id;
        $job_newer->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_newer);

        // requested earlier, added second
        $job_older = new job($sys_usr, new DateTime(sys_log_tests::TV_TIME));
        $job_older->id = 22;
        $job_older->status_id = $new_id;
        $job_older->priority = job_statuum::PRIO_HIGHEST;
        $job_lst->add_obj($job_older);

        return $job_lst;
    }

}