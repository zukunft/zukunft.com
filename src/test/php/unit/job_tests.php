<?php

/*

    test/unit/job_tests.php - unit testing of the batch task functions
    -----------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_SYSTEM . 'job_db.php';
include_once paths::MODEL_SYSTEM . 'job_list.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once test_paths::CREATE . 'test_log.php';
include_once test_paths::UNIT . 'sys_log_tests.php';
include_once test_paths::UTILS . 'job_check.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\cfg\system\job_time;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\test\php\create\test_jobs;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\utils\job_check;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;
use DateTimeInterface;

class job_tests
{
    // a prime group id and a text group id of the values of an import job
    const int ROW_ID_PRIME = 12;
    const string ROW_ID_TEXT = '...1+...2-';

    function run(test_cleanup $t): void
    {
        global $sys;


        // init
        $sc = new sql_creator();
        $t_job = new test_jobs($t);
        $msg = new user_message();
        $t->name = 'job->';
        $t->resource_path = 'db/job/';

        $ts = 'unit job ';
        $t->header($ts);

        $t->subheader($ts . 'time sql setup');
        $job_tim = new job_time('');
        $t->assert_sql_table_create($job_tim);
        $t->assert_sql_index_create($job_tim);
        $t->assert_sql_foreign_key_create($job_tim);

        $t->subheader($ts . 'sql setup');
        $job = new job($t->usr1);
        $t->assert_sql_table_create($job);
        $t->assert_sql_index_create($job);
        $t->assert_sql_foreign_key_create($job);


        $t->subheader($ts . 'sql read');

        // sql to load one batch job
        $job = new job($t->usr1);
        $t->assert_sql_by_id($sc, $job);

        // sql to load a list of open batch jobs
        $t_usr = new test_users($t);
        $sys_usr = $t_usr->system_user();
        $job_lst = new job_list($sys_usr);
        $t->assert_sql_list_by_type($sc, $job_lst, job_types::BASE_IMPORT);

        // sql to load the jobs of one user and the jobs of all users
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($job_lst->load_sql_by_user($sc), $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($job_lst->load_sql_by_user($sc), $sc->db_type);
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($job_lst->load_sql_all($sc), $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($job_lst->load_sql_all($sc), $sc->db_type);

        // sql to load the new jobs for the job runner, the highest priority first
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($job_lst->load_sql_next($sc), $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($job_lst->load_sql_next($sc), $sc->db_type);

        $t->subheader($ts . 'sql write');
        $job = $t_job->job();
        // for job a log is not needed because the table rows are never expected to be deleted
        $t->assert_sql_insert($sc, $job);
        $job = $t_job->job_filled();
        $job_db = $job->clone_reset();
        $t->assert_sql_update($sc, $job, $job_db);
        // the job runner closes a job by its status and the table has only the id of the status
        $test_name = 'the status of a job is saved by its id';
        $job_db = $t_job->job();
        $job = clone $job_db;
        $job->status_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_DONE);
        $sc->reset(sql_db::POSTGRES);
        $qp = $job->sql_update($sc, $job_db, new user_message($t->usr1));
        $t->assert($test_name, $qp->par, [$job->id(), $job->status_id, $job->id()]);
        $test_name = '... but a field without a type by its value';
        $job = clone $job_db;
        $job->parameter = '1';
        $sc->reset(sql_db::POSTGRES);
        $qp = $job->sql_update($sc, $job_db, new user_message($t->usr1));
        $t->assert($test_name, $qp->par, [$job->id(), $job->parameter, $job->id()]);

        $t->subheader($ts . 'api');

        $t_job = new test_jobs($t);
        $job = $t_job->job();
        $job->priority = job_statuum::PRIO_HIGHEST;
        $t->assert_api($job);

        $job_lst = $t_job->job_list();
        $t->assert_api($job_lst);

        $t->subheader($ts . 'api json array');

        // the id of the user who has requested the job is sent if the owner is known
        $test_name = 'user id of the owner';
        $job = $t_job->job();
        $vars = $job->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::USER_ID] ?? 0, users::SYSTEM_TEST_ID);
        $msg->reset();

        // negative: a job without an owner sends no user id
        $test_name = 'no user id without owner';
        $job = $t_job->job_filled();
        $vars = $job->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::USER_ID, $vars);
        $msg->reset();

        // the start time is sent if the job has been started
        $test_name = 'start time of a started job';
        $job = $t_job->job();
        $start = new DateTime(sys_log_tests::TV_TIME)->format(DateTimeInterface::ATOM);
        $vars = $job->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::TIME_START] ?? '', $start);
        $msg->reset();

        // negative: a job that has not been started sends no start time
        $test_name = 'no start time if not started';
        $job = $t_job->job();
        $job->start_time = null;
        $vars = $job->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::TIME_START, $vars);
        $msg->reset();

        // the end time is sent if the job has been completed
        $test_name = 'end time of a completed job';
        $job = $t_job->job_filled();
        $end = new DateTime(sys_log_tests::TV_TIME_TWO)->format(DateTimeInterface::ATOM);
        $vars = $job->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::TIME_END] ?? '', $end);
        $msg->reset();

        // negative: a running job sends no end time
        $test_name = 'no end time of a running job';
        $job = $t_job->job();
        $vars = $job->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::TIME_END, $vars);
        $msg->reset();


        // the user who has requested a job can downgrade or cancel it, an admin can also upgrade it
        $t->subheader($ts . 'priority change');
        $usr_normal = $t_usr->user_sys_normal();
        $usr_admin = $t_usr->user_sys_admin();
        $chg_msg = new user_message();

        $test_name = 'the user who has requested the job can downgrade it';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_JOB_DOWNGRADE, $usr_normal, $chg_msg);
        $t->assert_true($test_name, $chg_msg->is_ok());
        $chg_msg->reset();
        $test_name = '... which reduces the priority by one';
        $t->assert($test_name, $job->priority, job_statuum::PRIO_HIGHEST - 1);

        $test_name = 'the user who has requested the job cannot upgrade it';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_JOB_UPGRADE, $usr_normal, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'another user who is not an admin cannot cancel the job';
        $job = $t_job->job();
        $job->owner = $usr_admin;
        $job->apply_change(url_var::ACTION_JOB_CANCEL, $usr_normal, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'an admin can upgrade the job of another user';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->priority = job_statuum::PRIO_LOWEST;
        $job->apply_change(url_var::ACTION_JOB_UPGRADE, $usr_admin, $chg_msg);
        $t->assert_true($test_name, $chg_msg->is_ok());
        $chg_msg->reset();
        $test_name = '... which increases the priority by one';
        $t->assert($test_name, $job->priority, job_statuum::PRIO_LOWEST + 1);

        $test_name = 'the priority of a job with the highest priority is not increased further';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_JOB_UPGRADE, $usr_admin, $chg_msg);
        $t->assert($test_name, $job->priority, job_statuum::PRIO_HIGHEST);
        $chg_msg->reset();

        $test_name = 'a cancelled job gets an end time';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_JOB_CANCEL, $usr_normal, $chg_msg);
        $t->assert_true($test_name, $job->end_time != null);
        $chg_msg->reset();

        $test_name = 'an admin can cancel the job of another user';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_JOB_CANCEL, $usr_admin, $chg_msg);
        $t->assert_true($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'an unknown job action is reported';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->apply_change(url_var::ACTION_CANCEL, $usr_normal, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'a job with a completed status cannot be changed';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->status_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_DONE);
        $job->apply_change(url_var::ACTION_JOB_CANCEL, $usr_normal, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'a job with the default priority zero is not raised by a downgrade';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->priority = 0;
        $job->apply_change(url_var::ACTION_JOB_DOWNGRADE, $usr_normal, $chg_msg);
        $t->assert($test_name, $job->priority, 0);
        $chg_msg->reset();

        $test_name = 'a job without a database id cannot be changed';
        $job = $t_job->job();
        $job->owner = $usr_admin;
        $job->id = 0;
        $job->apply_change(url_var::ACTION_JOB_UPGRADE, $usr_admin, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();

        $test_name = 'the job list of an admin shows the user who has requested the job';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job_json = $job->api_json_array([], $chg_msg);
        $t->assert($test_name, $job_json[json_fields::USER_NAME], $usr_normal->name());
        $chg_msg->reset();

        $test_name = 'a completed job cannot be changed anymore';
        $job = $t_job->job();
        $job->owner = $usr_normal;
        $job->end_time = new DateTime(sys_log_tests::TV_TIME_CLOSED);
        $job->apply_change(url_var::ACTION_JOB_DOWNGRADE, $usr_normal, $chg_msg);
        $t->assert_false($test_name, $chg_msg->is_ok());
        $chg_msg->reset();


        $t->subheader($ts . 'list add');

        // a base import job needs no formula and is added to the list
        $test_name = 'add a job';
        $job_lst = new job_list($sys_usr);
        $job_lst->add($t_job->job());
        $cnt = $job_lst->count();
        $t->assert($test_name, $cnt, 1);

        // negative: a value update job without formula is refused and the message names the job
        $test_name = 'add a job without formula';
        $job_lst = new job_list($sys_usr);
        $add_msg = $job_lst->add($t_job->job_value_update());
        $t->assert_msg_false($test_name, $add_msg, job_types::VALUE_UPDATE);

        // the job of a value that the user cannot load is closed only if the change log has the delete of the value
        $t->subheader($ts . 'deleted value');
        $t_log = new test_log($t);
        $test_name = 'a value with a delete in its change log has been deleted';
        // the action of the factory entry is the add of the value, so the delete is set here
        $log_del = $t_log->log_value_delete();
        $log_del->set_action(change_actions::DELETE, $msg);
        $t->assert_true($test_name, job::has_delete([$t_log->log_value(), $log_del]));
        // negative: without the delete the row id has never been a value, which is reported
        $test_name = '... but not a value with only an add';
        $t->assert_false($test_name, job::has_delete([$t_log->log_value()]));
        $msg->reset();

        $t->subheader($ts . 'times of a loaded job');
        $db_row = array_fill_keys(job_db::FLD_NAMES, null);
        $db_row[job_db::FLD_ID] = $t_job->job()->id();
        $db_row[job_db::FLD_TIME_REQUEST] = sys_log_tests::TV_TIME_DB;
        $job = new job($t->usr1);
        $job->row_mapper($db_row, $msg);
        $test_name = 'a waiting job is loaded without a start';
        $t->assert_true($test_name, $job->start_time === null);
        $test_name = '... and without an end';
        $t->assert_true($test_name, $job->end_time === null);
        // negative: the times of a completed job are kept
        $test_name = '... but a completed job with its start';
        $db_row[job_db::FLD_TIME_START] = sys_log_tests::TV_TIME_DB;
        $db_row[job_db::FLD_TIME_END] = sys_log_tests::TV_TIME_DB;
        $job->row_mapper($db_row, $msg);
        $t->assert($test_name, $job->start_time?->format(sql_db::DATE_FORMAT), sys_log_tests::TV_TIME_DB);
        $test_name = '... and its end';
        $t->assert($test_name, $job->end_time?->format(sql_db::DATE_FORMAT), sys_log_tests::TV_TIME_DB);
        $msg->reset();

        // one job for the values of an import keeps their group ids in one text field
        $t->subheader($ts . 'row ids of an import');
        $test_name = 'the int and text group ids of an import are kept';
        $row_ids = [job_tests::ROW_ID_PRIME, job_tests::ROW_ID_TEXT];
        $t->assert($test_name, job::row_ids_of_text(job::row_ids_text($row_ids)), $row_ids);
        // negative: a job of one row writes no list
        $test_name = '... but a job of one row has none';
        $t->assert_null($test_name, job::row_ids_text([]));
        $test_name = '... and reads none';
        $t->assert($test_name, job::row_ids_of_text(null), []);

        // a job of many values stops when the time budget of the run is spent
        $t->subheader($ts . 'time budget');
        $job_run = new job_runner($sys_usr);
        $test_name = 'the time of a run is over when its budget is spent';
        $t->assert_true($test_name, job::is_time_over(microtime(true)));
        // negative: within the budget and without a budget the job goes on
        $test_name = '... but not within the budget';
        $t->assert_false($test_name, job::is_time_over(microtime(true) + job_runner::RUN_BUDGET_SEC));
        $test_name = '... and never without a budget';
        $t->assert_false($test_name, job::is_time_over(null));
        $test_name = 'the start line names the user who has requested the job and the number of values';
        $job = $t_job->job_value_update();
        $job->owner = $t_usr->user_sys_normal();
        $job->row_ids = $row_ids;
        $line = $job_run->start_text($job);
        $t->assert_text_contains($test_name, $line, 'requested by user ' . $job->owner->id() . ' with 2 value(s)');
        // negative: the name of a user without login is the ip address
        $test_name = '... but not the name of the user';
        $t->assert_text_not_contains($test_name, $line, $job->owner->name());
        $test_name = 'the values that are not yet calculated are kept for the next run';
        $job = $t_job->job_value_update();
        $job->row_ids = $row_ids;
        $job->keep_rest([job_tests::ROW_ID_TEXT]);
        $t->assert($test_name, $job->row_ids, [job_tests::ROW_ID_TEXT]);
        $test_name = '... and the job is new again';
        $t->assert($test_name, $job_run->end_status($job, true), job_statuum::STATUS_NEW);
        $test_name = '... also with an error, because the values left could not be moved to another job';
        $t->assert($test_name, $job_run->end_status($job, false), job_statuum::STATUS_NEW);
        $test_name = 'the other job has only the values left';
        $job->owner = $t_usr->user_sys_normal();
        $job->start_time = new DateTime(sys_log_tests::TV_TIME_TWO);
        $rest_job = $job->rest_job([job_tests::ROW_ID_TEXT]);
        $t->assert($test_name, $rest_job->row_ids, [job_tests::ROW_ID_TEXT]);
        $test_name = '... of the user who has requested the job';
        $t->assert($test_name, $rest_job->get_user()->id(), $job->owner->id());
        $test_name = '... as a new job of the same type';
        $t->assert($test_name, $rest_job->type_id($msg), $job->type_id($msg));
        $t->assert($test_name, $rest_job->status_id(), job_statuum::STATUS_NEW_ID);
        $t->assert($test_name, $rest_job->id(), 0);
        $test_name = '... that follows the waiting jobs';
        $t->assert_true($test_name, $rest_job->start_time == $job->start_time);
        // negative: a job without a rest is not started again
        $test_name = '... but a job without a rest is done';
        $job->keep_rest([]);
        $t->assert($test_name, $job_run->end_status($job, true), job_statuum::STATUS_DONE);
        $test_name = '... or failed';
        $t->assert($test_name, $job_run->end_status($job, false), job_statuum::STATUS_FAILED);
        $test_name = '... and can still be saved with its last values';
        $t->assert_false($test_name, $job->is_row_missing());

        $t->subheader($ts . 'user and type of a recalc job');
        $test_name = 'a user without confirmed email can request the recalc job of a changed value';
        $usr_name_only = $t_usr->user_signed_up(user_profiles::NAME_ONLY);
        $job = new job($usr_name_only);
        $job->set_type(job_types::VALUE_UPDATE, $usr_name_only);
        $t->assert($test_name, $job->type_code_id(), job_types::VALUE_UPDATE);
        // negative: only the first type is accepted
        $test_name = '... but not change the type of the job';
        $job->set_type(job_types::DB_CLEANUP, $usr_name_only);
        $t->assert($test_name, $job->type_code_id(), job_types::VALUE_UPDATE);
        $test_name = 'the job of a user with only an id is saved like the job of the loaded user';
        $usr_id_only = new user();
        $usr_id_only->id = $usr_normal->id();
        $sql_par = $this->insert_par($usr_id_only, $usr_normal, $msg);
        $t->assert($test_name, $sql_par, $this->insert_par($usr_normal, $usr_normal, $msg));
        // negative: the job of another user is another row
        $test_name = '... but not like the job of another user';
        $t->assert_false($test_name, $sql_par == $this->insert_par($usr_admin, $usr_normal, $msg));
        $msg->reset();


        $t->subheader($ts . 'due job selection');

        $sys_usr = new test_users($t)->system_user();
        $job_run = new job_runner($sys_usr);
        $now = new DateTime(sys_log_tests::TV_TIME_ASSIGNED);

        // new and past-due jobs are returned in descending priority order,
        // while a not-new job and a future job are filtered out
        $test_name = 'due jobs are returned in priority order';
        $jobs = $t_job->job_list_due_mix();
        $due = $job_run->due_jobs($jobs, $now);
        $due_ids = array_map(fn(job $due_job) => $due_job->id(), $due);
        $t->assert($test_name, implode(',', $due_ids), '12,11');

        $test_name = 'a job that is not new is not due';
        $t->assert_false($test_name, in_array(15, $due_ids));

        $test_name = 'a job scheduled in the future is not yet due';
        $t->assert_false($test_name, in_array(14, $due_ids));

        // a priority tie is broken by the request time (oldest first)
        $test_name = 'due jobs with the same priority run oldest first';
        $jobs = $t_job->job_list_due_same_priority();
        $due = $job_run->due_jobs($jobs, $now);
        $due_ids = array_map(fn(job $due_job) => $due_job->id(), $due);
        $t->assert($test_name, implode(',', $due_ids), '22,21');

        $test_name = '... but a job that is continued follows the waiting jobs of its priority';
        $job_older = $due[0];
        $job_newer = $due[1];
        $job_older->start_time = new DateTime(sys_log_tests::TV_TIME_TWO);
        $due_ids = array_map(fn(job $due_job) => $due_job->id(), $job_run->due_jobs($jobs, $now));
        $t->assert($test_name, implode(',', $due_ids), '21,22');
        // negative: the priority counts more
        $test_name = '... and not those of a lower priority';
        $job_newer->priority = job_statuum::PRIO_LOWEST;
        $due_ids = array_map(fn(job $due_job) => $due_job->id(), $job_run->due_jobs($jobs, $now));
        $t->assert($test_name, implode(',', $due_ids), '22,21');

        // an empty job list has no due jobs
        $test_name = 'an empty job list has no due jobs';
        $empty_lst = new job_list($sys_usr);
        $due = $job_run->due_jobs($empty_lst, $now);
        $t->assert_true($test_name, count($due) == 0);


        // the setup executes its import itself (sql_db::setup_db)
        $t->subheader($ts . 'job of the setup');
        $job = $t_job->job();
        $jobs = new job_list($sys_usr);
        $jobs->add_obj($job);
        $test_name = 'the job runner does not start the import job while the setup runs';
        $job->set_working($sys_usr);
        $t->assert($test_name, count($job_run->due_jobs($jobs, $now)), 0);
        $test_name = '... and not after the setup';
        $job->set_done($sys_usr);
        $t->assert($test_name, count($job_run->due_jobs($jobs, $now)), 0);
        $test_name = '... because the job is done';
        $t->assert($test_name, $job->status_id(), $sys->typ_lst->job_sta->id(job_statuum::STATUS_DONE));
        $test_name = '... and has an end';
        $t->assert_true($test_name, $job->end_time !== null);
        // negative: an import job that nobody has executed is started
        $test_name = '... but a new import job is started';
        $jobs = new job_list($sys_usr);
        $jobs->add_obj($t_job->job());
        $t->assert($test_name, count($job_run->due_jobs($jobs, $now)), 1);


        // the check at the end of an install that the scheduler executes a job (bin/job_check.php)
        $t->subheader($ts . 'scheduler check');
        $job_chk = new job_check();
        $test_name = 'the job of the scheduler check needs no row';
        $job = $job_chk->job($sys_usr);
        $t->assert_false($test_name, $job->is_row_missing());
        // negative: a job without the changed row has nothing to calculate
        $test_name = '... but the update of a value does';
        $job = $t_job->job_value_update();
        $t->assert_true($test_name, $job->is_row_missing());
        $test_name = 'an executed job is fine';
        $t->assert($test_name, $job_chk->issue(job_statuum::STATUS_DONE, job_check::POLL_SEC), '');
        // negative: e.g. the timer has not been enabled
        $test_name = '... but a job that is still new is named';
        $issue = $job_chk->issue(job_statuum::STATUS_NEW, job_check::WAIT_SEC);
        $t->assert($test_name, $issue, sprintf(job_check::ISSUE_NOT_STARTED, job_check::WAIT_SEC));
        $test_name = '... and a failed job';
        $issue = $job_chk->issue(job_statuum::STATUS_FAILED, job_check::POLL_SEC);
        $expected = sprintf(job_check::ISSUE_NOT_DONE, job_check::POLL_SEC, job_statuum::STATUS_FAILED);
        $t->assert($test_name, $issue, $expected);
        $test_name = 'the check waits for a running job';
        $t->assert_true($test_name, $job_chk->is_waiting(job_statuum::STATUS_WORKING, job_check::POLL_SEC));
        $test_name = '... but not for a failed job';
        $t->assert_false($test_name, $job_chk->is_waiting(job_statuum::STATUS_FAILED, job_check::POLL_SEC));
        $test_name = '... and not without an end';
        $t->assert_false($test_name, $job_chk->is_waiting(job_statuum::STATUS_NEW, job_check::WAIT_SEC));


        $t->subheader($ts . 'debug id');

        // the debug id shows the type of the job
        $test_name = 'job with type';
        $job = $t_job->job();
        $dsp = $job->dsp_id();
        $t->assert_text_contains($test_name, $dsp, job_types::BASE_IMPORT);

        // negative: a reset job shows no type
        $test_name = 'job without type';
        $job = $t_job->job();
        $job->reset();
        $dsp = $job->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, job_types::BASE_IMPORT);

    }

    /**
     * @param user $job_usr the user whose results the job calculates
     * @param user $usr_req the user who sets the type of the job
     * @param user_message $msg to report a problem of the sql creation
     * @return array the parameters of the sql that adds the recalc job of the user
     */
    private function insert_par(user $job_usr, user $usr_req, user_message $msg): array
    {
        $job = new job($job_usr, new DateTime(sys_log_tests::TV_TIME));
        $job->set_type(job_types::VALUE_UPDATE, $usr_req);
        $job->row_id = self::ROW_ID_PRIME;
        $qp = $job->sql_insert(new sql_creator(), $msg, new sql_type_list([sql_type::NO_LOG]));
        return $qp->par;
    }

}
