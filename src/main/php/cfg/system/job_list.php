<?php

/*

    model/system/job_list.php - a list of calculation request
    -------------------------

    This list in "in memory only" to wrap the communication between the classes
    E.g. if a formula is updated it may lead to many single formula result calculations,
       which may lead to other batch jobs
       to have consistent results no updates after the cut-off time are included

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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\system;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SYSTEM . 'list_db_write.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::MODEL_SYSTEM . 'list_db_write.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_status_list.php';
include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'job_types.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use DateTime;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;

class job_list extends list_db_write
{

    /*
     * object vars
     */

    // array $lst is the list of the batch jobs e.g. calculation requests
    protected user $usr; // the user who has done the request and whose data needs to be updated
    public ?DateTime $cut_off_time = null;  //


    /*
     * construct and map
     */

    /**
     * always set the user because a job list either user-specific or linked to the system user
     * @param user $usr the user who requested to see the formulas
     */
    function __construct(user $usr)
    {
        parent::__construct();
        $this->reset();
        $this->usr = $usr;
    }


    /*
     * load interface
     */

    /**
     * load a list of batch jobs of the given type
     * @param string $type_code_id the code id of the job type that should be loaded
     * @return bool true if at least one open job found
     */
    function load_by_type(string $type_code_id, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_type($db_con->sql_creator(), $type_code_id);
        return $this->load($qp, $msg);
    }

    /**
     * load a list of batch jobs of the given status
     * @param string $status_code_id the code id of the job status that should be loaded
     * @return bool true if at least one open job found
     */
    function load_by_status(string $status_code_id, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_status($db_con->sql_creator(), $status_code_id);
        return $this->load($qp, $msg);
    }

    /**
     * load the new batch jobs that the job runner executes next
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one new job found
     */
    function load_next(user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_next($db_con->sql_creator());
        return $this->load($qp, $msg);
    }

    /**
     * load the batch jobs that the user of this list has requested
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one job found
     */
    function load_by_user(user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_user($db_con->sql_creator());
        return $this->load($qp, $msg);
    }

    /**
     * load the batch jobs of all users e.g. for the job overview of an admin;
     * the caller checks that the requesting user is an admin
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one job found
     */
    function load_all(user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_all($db_con->sql_creator());
        return $this->load($qp, $msg);
    }


    /*
     * load internals
     */

    /**
     * prepare sql to get all open jobs of one type
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $type_code_id the code id of the job type that should be loaded
     * @return sql_par
     */
    function load_sql_by_type(sql_creator $sc, string $type_code_id = ''): sql_par
    {
        global $sys;
        $type_id = $sys->typ_lst->job_typ->id($type_code_id);
        $job = new job($this->usr);
        $qp = $job->load_sql($sc, 'job_type', self::class);
        $sc->add_where(job_db::FLD_TYPE, $type_id);
        $sc->set_page($this->limit, $this->offset());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * prepare sql to get all open jobs of one status
     *
     * @param sql_creator $sc with the target db_status set
     * @param string $status_code_id the code id of the job status that should be loaded
     * @return sql_par
     */
    function load_sql_by_status(sql_creator $sc, string $status_code_id = ''): sql_par
    {
        global $sys;
        $status_id = $sys->typ_lst->job_sta->id($status_code_id);
        $job = new job($this->usr);
        $qp = $job->load_sql($sc, 'job_status', self::class);
        $sc->add_where(job_db::FLD_STATUS, $status_id);
        $sc->set_page($this->limit, $this->offset());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * prepare sql to get the new jobs in the order of the job runner (job_runner::due_jobs), so that a job with a high
     * priority is on the page also if more jobs are waiting
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par
     */
    function load_sql_next(sql_creator $sc): sql_par
    {
        global $sys;
        $job = new job($this->usr);
        $qp = $job->load_sql($sc, 'next', self::class);
        $sc->add_where(job_db::FLD_STATUS, $sys->typ_lst->job_sta->id(job_statuum::STATUS_NEW));
        $sc->set_order_text(job_db::FLD_PRIO . ' ' . sql::ORDER_DESC . ', '
            . job_db::FLD_TIME_REQUEST . ', ' . job_db::FLD_ID);
        $sc->set_page($this->limit, $this->offset());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * prepare sql to get the jobs requested by the user of this list, the newest request first, so that the page
     * holds the active and the last ended jobs of the job dashboard of the user and not the oldest jobs
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par
     */
    function load_sql_by_user(sql_creator $sc): sql_par
    {
        $job = new job($this->usr);
        $qp = $job->load_sql($sc, 'user', self::class);
        $sc->add_where(user_db::FLD_ID, $this->usr->id);
        $sc->set_order(job_db::FLD_TIME_REQUEST, sql::ORDER_DESC, '', job_db::FLD_ID);
        $sc->set_page($this->limit, $this->offset());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * prepare sql to get the jobs of all users
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par
     */
    function load_sql_all(sql_creator $sc): sql_par
    {
        $job = new job($this->usr);
        $qp = $job->load_sql($sc, 'all', self::class);
        $sc->set_page($this->limit, $this->offset());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * load this list of jobs
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @return bool true if at least one change found
     */
    private function load(sql_par $qp, user_message $msg): bool
    {
        global $db_con;
        $result = false;

        if ($qp->name == '') {
            log_err('The query name cannot be created to load a ' . self::class, self::class . '->load');
        } else {
            $db_rows = $db_con->get($qp, $msg, 'job list');
            if ($db_rows != null) {
                foreach ($db_rows as $db_row) {
                    $job = new job($this->usr);
                    $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                    if ($job->row_mapper($db_row, $row_msg)) {
                        $this->add_obj($job);
                        $result = true;
                    }
                    $msg->merge($row_msg);
                }
            }
        }

        return $result;
    }


    /*
     * modify
     */

    /**
     * add another job to the list, but only if needed
     * @param job $job the batch job, that should be added to the list
     * @return user_message either the status ok or the error message that should be shown to the user
     */
    function add(job $job): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        log_debug('job_list->add');

        // check if the job to add has all needed parameters
        if ($job->type_code_id() != job_types::BASE_IMPORT) {
            if (!isset($job->frm)) {
                $msg->add(msg_id::JOB_FORMULA_MISSING, [msg_id::VAR_ID => $job->dsp_id()]);
            } elseif (!isset($job->phr_lst)) {
                $msg->add(msg_id::JOB_WORD_MISSING, [msg_id::VAR_ID => $job->dsp_id()]);
            }
        }

        // do not add similar jobs
        if ($msg->is_ok()) {
            $msg->merge($this->has_similar($job));
        }

        // finally add the job to the list if everything has been fine
        if ($msg->is_ok()) {
            $this->add_obj($job);
        }

        log_debug('done');
        return $msg;
    }

    /**
     * check if a similar job is already in the list
     * @param job $job the batch job, that should be checked
     * @return user_message ok if no similar job has been in the list
     *                      or the message for the user
     */
    private function has_similar(job $job): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $job_frm_id = $job->frm?->id() ?? 0;
        $job_usr_id = $job->get_user()?->id() ?? 0;
        $job_phr_id = $job->phr_lst?->id() ?? '';

        foreach ($this->lst() as $chk_job) {
            $same_frm = (($chk_job->frm?->id() ?? 0) === $job_frm_id);
            $same_usr = (($chk_job->get_user()?->id() ?? 0) === $job_usr_id);
            $same_phr = (($chk_job->phr_lst?->id() ?? '') === $job_phr_id);
            if ($same_frm and $same_usr and $same_phr) {
                $msg->add(msg_id::JOB_ALREADY_ACTIVE, [msg_id::VAR_NAME => $chk_job->phr_lst?->name() ?? '']);
            }
        }
        return $msg;
    }

    /**
     * merge all jobs of the given batch job list to this list
     */
    function merge(job_list $job_lst): void
    {
        foreach ($job_lst->lst() as $job) {
            $this->add($job);
        }
    }

}