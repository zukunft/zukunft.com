<?php

/*

    model/system/job.php - object to combine all parameters for one calculation or cleanup request
    --------------------

    $job is the suggested var name

    This may lead to several results,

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

/*

Changes on these objects can trigger a batch job:
  1. values
  2. formulas
  3. formula links
  4. word links
  
To update the formula results the main actions are
  A) create the formula results (or delete formula results not valid anymore)
  B) calculate und update the formula results
  C) create the depending on formula results (or delete if not valid anymore)
  D) calculate und update the depending on formula results
  
add, update or delete on an object always triggers all action from A) to D)
  except the update of a value, which for which A) is not needed
  
If the change influences the standard result additional to the user value the standard value needs to be updated
If the user has done no modifications only the standard value needs to be updated
Because the calculation dependencies can be complex always both cases (user-specific and standard) are calculated but only the result needed is saved


One Sample

A user updates a formula
 -> update the formula results for this user and this formula
    -> get all values and create a calculation request (group_list->get_by_val_with_one_phr_each)
      -> get based on the assigned words and used words
    -> get all formula results and create a calculation request
      -> get all depending formulas
      -> based on the formula
      -> exclude / delete formula results????
    -> create all calculation depending on requests
    -> sort the calculation request by dependency and priority
    -> execute the calculation requests

*/

namespace Zukunft\ZukunftCom\main\php\cfg\system;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_REF . 'ref.php';
include_once paths::MODEL_REF . 'ref_db.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::MODEL_SYSTEM . 'job_db.php';
include_once paths::MODEL_SYSTEM . 'job_status.php';
include_once paths::MODEL_SYSTEM . 'job_status_list.php';
include_once paths::MODEL_SYSTEM . 'job_type.php';
include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
// after formula.php, which includes it already, so that value_base is declared before value extends it
include_once paths::MODEL_VALUE . 'value.php';
// after value.php, because db_cache_page includes value_list.php, which includes this file
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'ref_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id_user;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_db;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use DateTime;
use DateTimeInterface;

class job extends db_object_seq_id_user
{

    /*
     * database link
     */

    // object specific database object field names and comments
    const string TBL_COMMENT = 'for each concrete job run';

    // forward the const to enable usage of $this::CONST_NAME
    const string FLD_ID = job_db::FLD_ID;
    const array FLD_NAMES = job_db::FLD_NAMES;
    const array FLD_LST_ALL = job_db::FLD_LST_ALL;


    /*
     * object vars
     */

    // database fields
    private ?int $type_id;                  // id of the job type e.g. "update value", "add formula", ... because getting the type is fast from the preloaded type list
    public ?int $status_id;                 // id of the job status e.g. "new", "running", "done", ...
    public ?DateTime $request_time = null;  // time when the job has been requested
    public ?DateTime $start_time = null;    // start time of the job execution
    public ?DateTime $end_time = null;      // end time of the job execution
    public ?string $parameter = null;       // id of the phrase with the snapped parameter set for this job start
    public ?int $change_field = null;       // if of e.g. for undo jobs the id of the field that should be changed
    public int|string|null $row_id = null;  // the id of the related object e.g. if a value has been updated the group_id
    public array $row_ids = [];             // the ids of the related objects of a job for several rows e.g. the group ids of the values of an import
    public source|null $src = null;         // used for import to link the source
    public ref|null $ref = null;            // used for import to link the reference
    public int|null $priority = 0;
    public ?user $owner = null;             // the user who has requested the job

    // in memory only fields
    public ?object $obj = null;             // the updated object
    public bool $has_rest = false;          // true if the time was over before all row ids are done

    // for calculation request a simple phrase list is used
    // not phrase groups and time because the phrase group and time splitting should only be used to save to the database
    public ?formula $frm = null;           // the formula object that should be used for updating the result
    public ?phrase_list $phr_lst = null;   //


    /*
     * construct and map
     */

    /**
     * always set the type and the user
     * @param user $usr the user who requested to see this term
     * @param DateTime $request_time the time when the job has been requested
     */
    function __construct(user $usr, DateTime $request_time = new DateTime())
    {
        parent::__construct($usr);
        $this->request_time = $request_time;
        $this->status_id = job_statuum::STATUS_NEW_ID;
        $this->priority = job_statuum::PRIO_LOWEST;
        $this->type_id = null;
    }

    /**
     * clear all job object values e.g. to detect the changed fields
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->type_id = null;
        $this->status_id = null;
        $this->request_time = null;
        $this->start_time = null;
        $this->end_time = null;
        $this->parameter = null;
        $this->change_field = null;
        $this->row_id = null;
        $this->row_ids = [];
        $this->src = null;
        $this->ref = null;
        $this->priority = null;
    }

    /**
     * map the database fields to one change log entry to this log object
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool true if a job is found
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $lib = new library();
        // the user who has requested the job is kept as the owner and not mapped by the parent, because the job
        // list of all users is loaded by an admin, whose user id differs from the owner of most jobs
        $row_ex_owner = $db_row;
        if ($db_row != null and array_key_exists(user_db::FLD_ID, $db_row)) {
            $this->owner = $this->owner_by_id((int)$db_row[user_db::FLD_ID], $msg);
            unset($row_ex_owner[user_db::FLD_ID]);
        }
        $result = parent::row_mapper($row_ex_owner, $msg, job_db::FLD_ID);
        if ($result) {
            if (array_key_exists(job_db::FLD_TYPE, $db_row)) {
                $this->type_id = $db_row[job_db::FLD_TYPE];
            }
            if (array_key_exists(job_db::FLD_STATUS, $db_row)) {
                $this->status_id = $db_row[job_db::FLD_STATUS];
            }
            if (array_key_exists(job_db::FLD_TIME_REQUEST, $db_row)) {
                $this->request_time = $lib->get_datetime($db_row[job_db::FLD_TIME_REQUEST], $this->dsp_id());
            }
            // a job that has not been started or completed has no time
            if (($db_row[job_db::FLD_TIME_START] ?? null) !== null) {
                $this->start_time = $lib->get_datetime($db_row[job_db::FLD_TIME_START], $this->dsp_id());
            }
            if (($db_row[job_db::FLD_TIME_END] ?? null) !== null) {
                $this->end_time = $lib->get_datetime($db_row[job_db::FLD_TIME_END], $this->dsp_id());
            }
            $this->parameter = $db_row[job_db::FLD_PARAMETER];
            $this->change_field = $db_row[job_db::FLD_CHANGE_FIELD];
            // the text field gives also a prime group id as text, which selects another table than its int
            $row_id = $db_row[job_db::FLD_ROW];
            if (is_numeric($row_id)) {
                $row_id = (int)$row_id;
            }
            $this->row_id = $row_id;
            $this->row_ids = self::row_ids_of_text($db_row[job_db::FLD_ROW_IDS] ?? null);
            if (array_key_exists(source_fields::FLD_ID, $db_row)) {
                $this->set_source_id($db_row[source_fields::FLD_ID]);
            }
            if (array_key_exists(ref_fields::FLD_ID, $db_row)) {
                $this->set_ref_id($db_row[ref_fields::FLD_ID]);
            }
            $this->priority = $db_row[job_db::FLD_PRIO];
            log_debug('Batch job ' . $this->id() . ' loaded');
        }
        return $msg->is_ok();
    }

    /**
     * @param int $usr_id the id of the user who has requested the job
     * @param user_message $msg to report that the user cannot be loaded
     * @return user the user who has requested the job, which is the user of this job unless an admin loads it
     */
    private function owner_by_id(int $usr_id, user_message $msg): user
    {
        global $sys;
        $result = $this->get_user();
        if ($usr_id != $result->id) {
            $result = null;
            if (!$sys->sys_usr_lst->is_empty()) {
                $result = $sys->sys_usr_lst->get_by_id($usr_id);
            }
            if ($result == null) {
                $result = new user();
                $result->load_by_id($usr_id, $msg);
            }
        }
        return $result;
    }


    /*
     * set and get
     */

    /**
     * set the database id of the type
     *
     * @param int|null $type_id the database id of the type
     * @param user_message $msg with the requesting user; enriched with a warning if the permission is missing
     * @return bool true if the type has been set, false if the requesting user is not permitted
     */
    function set_type_id(?int $type_id, user_message $msg): bool
    {
        $result = false;
        $usr_req = $msg->usr;
        if ($usr_req != null and $usr_req->can_set_type_id()) {
            $this->type_id = $type_id;
            $result = true;
        } else {
            // the type of a job can be set once if not defined already
            if ($this->type_id === null) {
                $this->type_id = $type_id;
                $result = true;
            } else {
                $lib = new library();
                $msg->add(msg_id::NOT_ALLOWED_TO, [
                    msg_id::VAR_USER_NAME => $usr_req?->name() ?? '',
                    msg_id::VAR_USER_PROFILE => $usr_req?->profile_code_id() ?? '',
                    msg_id::VAR_NAME => fields::FLD_TYPE_NAME,
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
                ]);
            }
        }
        return $result;
    }

    /**
     * set the database id of the status
     *
     * @param int|null $sta_id the database id of the status
     * @param user_message $msg with the requesting user; enriched with a warning if the permission is missing
     * @return bool true if the status has been set, false if the requesting user is not permitted
     */
    function set_status_id(?int $sta_id, user_message $msg): bool
    {
        $result = false;
        $usr_req = $msg->usr;
        if ($usr_req != null and $usr_req->can_set_type_id()) {
            $this->status_id = $sta_id;
            $result = true;
        } else {
            // the status of a job can be set once if not defined already
            if ($this->status_id === null) {
                $this->status_id = $sta_id;
                $result = true;
            } else {
                $lib = new library();
                $msg->add(msg_id::NOT_ALLOWED_TO, [
                    msg_id::VAR_USER_NAME => $usr_req?->name() ?? '',
                    msg_id::VAR_USER_PROFILE => $usr_req?->profile_code_id() ?? '',
                    msg_id::VAR_NAME => fields::FLD_TYPE_NAME,
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
                ]);
            }
        }
        return $result;
    }

    function type_id(user_message $msg): ?int
    {
        return $this->type_id;
    }

    function status_id(): ?int
    {
        return $this->status_id;
    }

    function set_type(string $code_id, user $usr_req): void
    {
        global $sys;
        $this->set_type_id($sys->typ_lst->job_typ->id($code_id), new user_message($usr_req)); // not reported: only for the permission check
    }

    function set_status(string $code_id, user $usr_req): void
    {
        global $sys;
        $this->set_status_id($sys->typ_lst->job_sta->id($code_id), new user_message($usr_req)); // not reported: only for the permission check
    }

    /**
     * start a job that the caller executes itself e.g. the import of the setup, so that the job runner never starts it
     * @param user $usr_req the user who executes the job, who must have the right to change the status
     * @return void
     */
    function set_working(user $usr_req): void
    {
        $this->set_status(job_statuum::STATUS_WORKING, $usr_req);
        $this->start_time = new DateTime();
    }

    /**
     * complete a job that the caller has executed itself
     * @param user $usr_req the user who has executed the job, who must have the right to change the status
     * @return void
     */
    function set_done(user $usr_req): void
    {
        $this->set_status(job_statuum::STATUS_DONE, $usr_req);
        $this->end_time = new DateTime();
    }

    function type_code_id(): string
    {
        global $sys;
        $result = '';
        if ($this->type_id != 0) {
            $type = $sys->typ_lst->job_typ->get($this->type_id);
            if ($type != null) {
                $result = $type->get_code_id();
            }
        }
        return $result;
    }

    /**
     * @param int|null $id the id of the source use by the job
     */
    function set_source_id(int|null $id): void
    {
        if ($id == null) {
            $this->src = null;
        } else {
            if ($this->src == null) {
                $this->src = new source($this->get_user());
            }
            $this->src->id = $id;
        }
    }

    /**
     * @return int the id of the source for this job or zero if no source is defined
     */
    function get_source_id(): int
    {
        if ($this->src == null) {
            return 0;
        } else {
            return $this->src->id();
        }
    }

    /**
     * @param int|null $id the id of the reference use by the job
     */
    function set_ref_id(int|null $id): void
    {
        if ($id == null) {
            $this->ref = null;
        } else {
            if ($this->ref == null) {
                $this->ref = new ref($this->get_user());
            }
            $this->ref->id = $id;
        }
    }

    /**
     * @return int the id of the reference for this job or zero if no reference is defined
     */
    function get_ref_id(): int
    {
        if ($this->ref == null) {
            return 0;
        } else {
            return $this->ref->id();
        }
    }


    /*
     * load
     */

    /**
     * create the common part of an SQL statement to retrieve the parameters of a batch job from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the selection fields to make the query name unique
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class): sql_par
    {
        $qp = parent::load_sql_multi($sc, $query_name, $class, new sql_type_list([sql_type::MOST]));
        $sc->set_class(job::class);

        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        // the user who has requested the job is selected too, so that a job list can show the owner
        // and the backend can check that only the owner or an admin changes the job
        $sc->set_fields(array_merge([user_db::FLD_ID], job_db::FLD_NAMES));

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a batch job by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the user sandbox object
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(sql_creator $sc, int $id): sql_par
    {
        return parent::load_sql_by_id($sc, $id);
    }

    /**
     * load a batch job from the database
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int
    {
        global $db_con;

        // reset the id first so that a missing database row is reported with id 0
        // also within the object and never with a stale id (see db_object_seq_id::load)
        $this->id = 0;
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper($db_row, $msg);
            return $this->id();
        } else {
            return 0;
        }
    }

    /**
     * TODO Prio 2 align the field name with the object
     * @return string job_id instead of a job object
     */
    function id_field(): string
    {
        return job_db::FLD_ID;
    }


    /*
     * api
     */

    /**
     * create an array for the api json creation
     * differs from the export array by using the internal id instead of the names
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = [];

        $vars[json_fields::ID] = $this->id();
        // the user who has requested the job, which differs from the user of the list in the job list of an admin
        $vars[json_fields::USER_NAME] = $this->owner?->name() ?? $this->get_user()->name();
        if ($this->owner != null) {
            $vars[json_fields::USER_ID] = $this->owner->id;
        }
        $vars[json_fields::TYPE] = $this->type_id($msg);
        $vars[json_fields::STATUS] = $this->status_id();
        // TODO Prio 3 use time zone?
        $vars[json_fields::TIME_REQUEST] = $this->request_time?->format(DateTimeInterface::ATOM);
        if ($this->start_time != null) {
            $vars[json_fields::TIME_START] = $this->start_time->format(DateTimeInterface::ATOM);
        }
        if ($this->end_time != null) {
            $vars[json_fields::TIME_END] = $this->end_time->format(DateTimeInterface::ATOM);
        }
        $vars[json_fields::JOB_PARAMETER] = $this->parameter;
        $vars[json_fields::FIELD_ID] = $this->change_field;
        $vars[json_fields::ROW_ID] = $this->row_id;
        $vars[json_fields::SOURCE_ID] = $this->src?->id();
        $vars[json_fields::REFERENCE] = $this->ref?->id();
        $vars[json_fields::PRIORITY] = $this->priority;

        return $vars;
    }


    /*
     * modify
     */

    /**
     * change the priority of this job or cancel it and save the change
     *
     * @param string $action the job action e.g. url_var::ACTION_JOB_CANCEL
     * @param user $usr_req the user who requests the change
     * @param user_message $msg to report why the change is not permitted or failed
     * @return bool true if the job has been changed
     */
    function change_by_user(string $action, user $usr_req, user_message $msg): bool
    {
        if ($this->apply_change($action, $usr_req, $msg)) {
            $this->save($msg);
        }
        return $msg->is_ok();
    }

    /**
     * change the priority of this job or cancel it without saving: the user who has requested the job can downgrade
     * or cancel it, an admin can also upgrade it and a completed job cannot be changed anymore
     *
     * @param string $action the job action e.g. url_var::ACTION_JOB_CANCEL
     * @param user $usr_req the user who requests the change
     * @param user_message $msg to report why the change is not permitted
     * @return bool true if the change is permitted and has been applied to this job
     */
    function apply_change(string $action, user $usr_req, user_message $msg): bool
    {
        global $sys;
        $closed_ids = [];
        foreach (job_statuum::CLOSED_STATUUM as $code_id) {
            $closed_ids[] = $sys->typ_lst->job_sta->id($code_id);
        }
        $is_admin = $usr_req->is_admin();
        $prio = (int)$this->priority;
        // a job that has not been found would be added as a new job by the save
        if ($this->id() == 0) {
            $msg->add(msg_id::JOB_ROW_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif (!$is_admin and $this->owner?->id != $usr_req->id) {
            $msg->add(msg_id::JOB_CHANGE_NOT_PERMITTED, []);
        } elseif ($this->end_time != null or in_array($this->status_id, $closed_ids)) {
            $msg->add(msg_id::JOB_ALREADY_CLOSED, []);
        } elseif ($action == url_var::ACTION_JOB_UPGRADE and !$is_admin) {
            $msg->add(msg_id::JOB_UPGRADE_ONLY_ADMIN, []);
        } elseif ($action == url_var::ACTION_JOB_UPGRADE) {
            // a priority outside the range, e.g. the default zero, is never moved further away from it
            if ($prio < job_statuum::PRIO_HIGHEST) {
                $this->priority = $prio + 1;
            }
            $this->status_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_FORCED);
        } elseif ($action == url_var::ACTION_JOB_DOWNGRADE) {
            if ($prio > job_statuum::PRIO_LOWEST) {
                $this->priority = $prio - 1;
            }
            $this->status_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_DELAYED);
        } elseif ($action == url_var::ACTION_JOB_CANCEL) {
            $this->status_id = $sys->typ_lst->job_sta->id(job_statuum::STATUS_CANCELLED);
            $this->end_time = new DateTime();
        } else {
            $msg->add(msg_id::JOB_ACTION_UNKNOWN, []);
        }
        return $msg->is_ok();
    }

    /**
     * update the chain of results that depend on one value (value_base::update_depending)
     *
     * @param user_message $msg to report why a result cannot be updated
     * @param float|null $run_until the unix time after which no other value is started, null to run to the end
     * @return bool true if the values of this run have been calculated without a problem
     */
    function exe_val_upd(user_message $msg, ?float $run_until = null): bool
    {
        $std_changed = false;
        if ($this->row_ids != []) {
            // the values of an import, each with its own chain (value_list::save_recalc_job);
            // at least one per run, so that a job always gets to its end
            $rest = $this->row_ids;
            do {
                // a message per value, so that the problem of one value does not stop the next values
                $val_msg = $msg->clone_reset();
                $val = $this->value_of_row(array_shift($rest), $val_msg);
                if ($val !== null and $val->update_depending($val_msg)) {
                    $std_changed = true;
                }
                $msg->merge($val_msg);
            } while ($rest != [] and !self::is_time_over($run_until));
            if ($rest != [] and !$msg->is_ok()) {
                $rest = $this->move_rest($rest, $msg);
            }
            $this->keep_rest($rest);
        } else {
            if (!isset($this->obj)) {
                $this->obj = $this->value_of_row($this->row_id, $msg);
            }
            if (isset($this->obj)) {
                $std_changed = $this->obj->update_depending($msg);
            }
        }
        $this->drop_cached_data($std_changed);

        if (!$this->has_rest) {
            $this->end_time = new DateTime();
        }
        $this->save($msg);

        log_debug('done with ' . $msg->all_message_text());
        return $msg->is_ok();
    }

    /**
     * @param float|null $run_until the unix time at which the time budget of the run is spent, null without a budget
     * @return bool true if no other value should be started in this run
     */
    static function is_time_over(?float $run_until): bool
    {
        return ($run_until !== null and microtime(true) >= $run_until);
    }

    /**
     * move the values that are not yet calculated to an own job, so that this job with an error ends as failed and is
     * counted e.g. by the status report
     *
     * @param array $rest the row ids that this run has not calculated
     * @param user_message $msg to report that the other job cannot be saved
     * @return array the row ids that stay in this job: none or all if the other job cannot be saved
     */
    private function move_rest(array $rest, user_message $msg): array
    {
        $result = $rest;
        $job_msg = new user_message($msg->usr); // a buffer, because after an error the job would not be saved
        if ($this->rest_job($rest)->save($job_msg)) {
            $this->row_ids = array_slice($this->row_ids, 0, -count($rest));
            $result = [];
        }
        $msg->merge($job_msg);
        return $result;
    }

    /**
     * @param array $rest the row ids that this run has not calculated
     * @return job a new job for these rows with the start of this job, so that it follows the waiting jobs
     */
    function rest_job(array $rest): job
    {
        $job = new job($this->owner ?? $this->get_user(), $this->request_time);
        $job->type_id = $this->type_id;
        $job->priority = $this->priority;
        $job->start_time = $this->start_time;
        $job->row_ids = $rest;
        return $job;
    }

    /**
     * keep the values that are not yet calculated for the next run; a completed job keeps its last values, because a
     * job without a row cannot be saved
     *
     * @param array $rest the row ids that this run has not calculated
     * @return void
     */
    function keep_rest(array $rest): void
    {
        $this->has_rest = ($rest != []);
        if ($this->has_rest) {
            $this->row_ids = $rest;
        }
    }

    /**
     * the pages and the api answers cached e.g. between the save of the value and the end of this job show the
     * results of before, which a save of the frontend cannot drop, because it is done before the job;
     * like the drop of the frontend a failure is only logged, because a page cleared too late is stale, not a lost change
     *
     * @param bool $std_changed true if the standard results may have changed, so the pages of all users are outdated
     * @return void
     */
    private function drop_cached_data(bool $std_changed): void
    {
        $usr = $this->owner ?? $this->get_user();
        $del_msg = new user_message(user::system()); // not reported, see above
        new db_cache_page()->del_data_answers($del_msg, $std_changed ? 0 : $usr->id());
        if (!$del_msg->is_ok()) {
            log_warning('removing the cached pages after the value update job ' . $this->dsp_id()
                . ' failed because ' . $del_msg->get_message());
        }
    }

    /**
     * the value of a job that the runner has loaded, as the user who has requested the job, so that e.g. a user value
     * is the start of the chain
     *
     * @param int|string|null $row_id the group id of the value e.g. the row id of the job or one of its row ids
     * @param user_message $msg to report that the value is not found
     * @return value|null the changed value or null if it is not found
     */
    private function value_of_row(int|string|null $row_id, user_message $msg): ?value
    {
        $result = null;
        if (self::is_row_id($row_id)) {
            $usr = $this->owner ?? $this->get_user();
            $val = new value($usr);
            if ($val->load_by_id($row_id, $msg) != 0) {
                $result = $val;
            } else {
                $result = $this->value_removed($row_id, $usr, $msg);
            }
        }
        if ($result === null) {
            $msg->add(msg_id::JOB_VALUE_MISSING, [msg_id::VAR_ID => (string)$row_id]);
        }
        return $result;
    }

    /**
     * the value of a job that the user has excluded or deleted after the request (value_base::del), so that the results
     * that have used it are calculated again: for an exclude the standard row, which the user may not change, so only
     * the results of the user change; for a delete a value with only the group id, which has no owner any more, so the
     * standard results change (sandbox_multi::can_change); a row id without the delete in the change log has never been
     * a value
     *
     * @param int|string $row_id the group id of the value that the user cannot load
     * @param user $usr the user who has requested the job
     * @param user_message $msg to report a problem of the change log read
     * @return value|null the standard row, the value with only the group id or null if it has never been a value
     */
    private function value_removed(int|string $row_id, user $usr, user_message $msg): ?value
    {
        $result = new value($usr);
        $std_msg = new user_message($usr); // not reported: a missing standard row means that the value is deleted
        if (!$result->load_standard($row_id, $std_msg)) {
            $result = new value($usr);
            $result->set_id($row_id);
            $log_lst = new change_log_list();
            // the latest changes first, so the delete is in the first page
            $log_lst->load_obj_last($result, $usr, $msg);
            if (!self::has_delete($log_lst->lst())) {
                $result = null;
            }
        }
        return $result;
    }

    /**
     * public and static, because the decision is unit tested without a database
     *
     * @param change_log[] $chg_lst the latest changes of a value
     * @return bool true if one of the changes is a delete
     */
    static function has_delete(array $chg_lst): bool
    {
        return array_any($chg_lst, fn(change_log $chg) => $chg->action() == change_actions::DELETE);
    }

    /**
     * @param array $row_ids the group ids of the values of a job e.g. of an import
     * @return string|null the ids as the json list of the database field, null for a job of one row
     */
    static function row_ids_text(array $row_ids): ?string
    {
        $result = null;
        if ($row_ids != []) {
            $result = json_encode(array_values($row_ids));
        }
        return $result;
    }

    /**
     * @param string|null $text the json list of the database field
     * @return array the group ids of the values of the job, empty for a job of one row
     */
    static function row_ids_of_text(?string $text): array
    {
        $result = [];
        if ($text !== null and $text !== '') {
            $result = json_decode($text, true) ?? [];
        }
        return $result;
    }

    /**
     * @return bool true if the job names the row of its object e.g. the int or text group id of a value
     */
    function has_row_id(): bool
    {
        return self::is_row_id($this->row_id);
    }

    /**
     * @return bool true if the job needs a row, but names none, neither in the row id nor, like a job of an import, in
     *              the list of row ids
     */
    function is_row_missing(): bool
    {
        return (!in_array($this->type_code_id(), job_types::NO_ROW)
            and !$this->has_row_id() and $this->row_ids == []);
    }

    /**
     * @param int|string|null $row_id the row id of a job or one of its row ids
     * @return bool true if the id names a row e.g. the int or text group id of a value
     */
    private static function is_row_id(int|string|null $row_id): bool
    {
        return ($row_id !== null and $row_id !== '' and $row_id !== 0);
    }

    /**
     * @return string|null the row id as it is saved in the text field, e.g. a prime group id as text, null if not set
     */
    private function row_id_text(): ?string
    {
        $result = null;
        if ($this->row_id !== null) {
            $result = (string)$this->row_id;
        }
        return $result;
    }

    /**
     * execute this job by dispatching it to the handler of its job type
     * @param float|null $run_until the unix time after which a job of many values stops, null to run to the end
     * @return user_message the result of the execution so the caller (job_runner) can mark the job done or failed
     */
    function exe(?float $run_until = null): user_message
    {
        $usr_req = $this->owner ?? $this->get_user();
        $msg = new user_message($usr_req); // one message per job, because a job is its own request (bin/job_runner.php)

        $this->start_time = new DateTime();
        $this->save($msg);

        $code_id = $this->type_code_id();
        if ($code_id == job_types::VALUE_UPDATE) {
            $this->exe_val_upd($msg, $run_until);
        } elseif ($code_id == job_types::CACHE_REFRESH) {
            // the handlers are included here (not at the top) to avoid a circular include with job
            include_once paths::MODEL_SYSTEM . 'job_cache_refresh.php';
            new job_cache_refresh()->execute($msg);
        } elseif ($code_id == job_types::DB_CLEANUP) {
            include_once paths::MODEL_SYSTEM . 'job_db_cleanup.php';
            new job_db_cleanup()->execute($msg);
        } elseif ($code_id == job_types::STATUS_REPORT) {
            include_once paths::MODEL_SYSTEM . 'job_status_report.php';
            new job_status_report()->execute($msg);
        } elseif ($code_id == job_types::CRITICAL_CHECK) {
            include_once paths::MODEL_SYSTEM . 'job_critical_check.php';
            new job_critical_check()->execute($msg);
        } else {
            $msg->add_err(msg_id::JOB_TYPE_INVALID, [msg_id::VAR_NAME => $this->dsp_id()]);
            log_err('Job type "' . $code_id . '" not defined.', 'job->exe');
        }

        return $msg;
    }

    /**
     * remove this job row from the database (used by the database cleanup job for old completed jobs)
     * a job row carries no user history worth logging, so the delete is done without a change log entry
     * @param user_message $msg the message that collects the reason if the delete failed
     * @return bool true if the job row has been deleted
     */
    function del(user_message $msg): bool
    {
        global $db_con;
        $result = false;
        $sc = $db_con->sql_creator();
        $qp = $this->sql_delete($sc, $msg);
        if ($qp !== null) {
            $db_con->delete($qp, 'del ' . $this->dsp_id(), $msg);
            $result = $msg->is_ok();
        }
        return $result;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_fields_all(),
            [
                job_db::FLD_TYPE,
                job_db::FLD_STATUS,
                job_db::FLD_TIME_REQUEST,
                job_db::FLD_TIME_START,
                job_db::FLD_TIME_END,
                job_db::FLD_PARAMETER,
                job_db::FLD_CHANGE_FIELD,
                job_db::FLD_ROW,
                job_db::FLD_ROW_IDS,
                source_fields::FLD_ID,
                ref_fields::FLD_ID,
                job_db::FLD_PRIO,
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param job|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        job|db_object_seq_id $obj,
        user_message         $msg,
        sql_type_list        $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        // only for the log, because the jobs have no table in the change log (def::CLASSES_NO_LOG)
        $table_id = 0;
        if ($do_log) {
            $table_id = $sc->table_id($this::class);
        }

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        if ($obj->type_id($msg) !== $this->type_id($msg)) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_TYPE,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_TYPE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            if ($this->type_id($msg) < 0) {
                $msg->add(msg_id::JOB_TYPE_MISSING, [
                    msg_id::VAR_TYPE => $this->type_id($msg),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                job_db::FLD_TYPE,
                type_object::FLD_NAME,
                $this->type_id($msg),
                $obj->type_id($msg),
                $sys->typ_lst->job_typ);
        }
        if ($obj->status_id() !== $this->status_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_STATUS,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_STATUS),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            if ($this->status_id() < 0) {
                $msg->add(msg_id::JOB_STATUS_MISSING, [
                    msg_id::VAR_TYPE => $this->status_id(),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                job_db::FLD_STATUS,
                type_object::FLD_NAME,
                $this->status_id(),
                $obj->status_id(),
                $sys->typ_lst->job_sta);
        }
        // TODO Prio 2 maybe add the time zone to the formatting and move the format to a SQL const
        if ($obj->request_time != $this->request_time) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_TIME_REQUEST,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_TIME_REQUEST),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_TIME_REQUEST,
                $this->request_time?->format(sql_db::DATE_FORMAT),
                sql_field_type::TIME,
                $obj->request_time?->format(sql_db::DATE_FORMAT)
            );
        }
        if ($obj->start_time != $this->start_time) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_TIME_START,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_TIME_START),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_TIME_START,
                $this->start_time?->format(sql_db::DATE_FORMAT),
                sql_field_type::TIME,
                $obj->start_time?->format(sql_db::DATE_FORMAT)
            );
        }
        if ($obj->end_time != $this->end_time) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_TIME_END,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_TIME_END),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_TIME_END,
                $this->end_time?->format(sql_db::DATE_FORMAT),
                sql_field_type::TIME,
                $obj->end_time?->format(sql_db::DATE_FORMAT)
            );
        }
        if ($obj->parameter !== $this->parameter) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_PARAMETER,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_PARAMETER),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_PARAMETER,
                $this->parameter,
                sql_field_type::INT,
                $obj->parameter
            );
        }
        if ($obj->change_field !== $this->change_field) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_CHANGE_FIELD,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_CHANGE_FIELD),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_CHANGE_FIELD,
                $this->change_field,
                sql_field_type::INT,
                $obj->change_field
            );
        }
        if ($obj->row_id !== $this->row_id) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_ROW,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_ROW),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_ROW,
                $this->row_id_text(),
                sql_field_type::TEXT,
                $obj->row_id_text()
            );
        }
        // without a log field, because the jobs have no table in the change log (def::CLASSES_NO_LOG)
        if ($obj->row_ids !== $this->row_ids) {
            $lst->add_field(
                job_db::FLD_ROW_IDS,
                self::row_ids_text($this->row_ids),
                sql_field_type::TEXT,
                self::row_ids_text($obj->row_ids)
            );
        }
        if ($obj->get_source_id() !== $this->get_source_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . source_fields::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . source_fields::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_link_field(
                source_fields::FLD_ID,
                source_fields::FLD_NAME,
                $this->src,
                $obj->src
            );
        }
        if ($obj->get_ref_id() !== $this->get_ref_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . ref_fields::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . ref_fields::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_link_field(
                ref_fields::FLD_ID,
                ref_fields::FLD_EX_KEY,
                $this->ref,
                $obj->ref
            );
        }
        if ($obj->priority !== $this->priority) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . job_db::FLD_PRIO,
                    $sys->typ_lst->cng_fld->id($table_id . job_db::FLD_PRIO),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                job_db::FLD_PRIO,
                $this->priority,
                sql_field_type::INT_SMALL,
                $obj->priority
            );
        }
        return $lst;
    }


    /*
     * db helper
     */

    /**
     * check if the user can add this object to the database
     * e.g. reject if a reserved name is used and the user is not a system test user or an admin user
     * to be overwritten by the child objects
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check(user_message $msg): bool
    {
        // the job type must be valid
        if ($this->type_id($msg) <= 0) {
            $msg->add_err(msg_id::JOB_TYPE_INVALID, [
                msg_id::VAR_NAME => $this->dsp_id()
            ]);
        } elseif ($this->is_row_missing()) {
            $msg->add_err(msg_id::JOB_ROW_MISSING, [
                msg_id::VAR_NAME => $this->dsp_id()
            ]);
        }
        return $msg->is_ok();
    }


    /*
     * debug
     */

    /**
     * @return string best possible identification for this formula mainly used for debugging
     */
    function dsp_id(): string
    {
        $result = $this->type_code_id();

        if ($this->has_row_id()) {
            $result .= ' for id ' . $this->row_id;
        }
        if (isset($this->frm)) {
            if (get_class($this->frm) == formula::class) {
                $result .= ' ' . $this->frm->dsp_id();
            } else {
                $result .= ' ' . get_class($this->frm) . ' ' . $this->frm->dsp_id();
            }
        }
        if (isset($this->phr_lst)) {
            if (get_class($this->phr_lst) == phrase_list::class) {
                $result .= ' ' . $this->phr_lst->dsp_id();
            } else {
                $result .= ' ' . get_class($this->phr_lst) . ' ' . $this->phr_lst->dsp_id();
            }
        }
        if ($this->id() > 0) {
            $result .= ' (' . $this->id() . ')';
        }
        $result .= $this->dsp_id_user();
        return $result;
    }

    function name(): string|null
    {
        $result = $this->type_code_id();

        if (isset($this->frm)) {
            if (get_class($this->frm) == formula::class) {
                $result .= $this->frm->name();
            } else {
                $result .= get_class($this->frm) . ' ' . $this->frm->name();
            }
        }
        if (isset($this->phr_lst)) {
            if (get_class($this->phr_lst) == phrase_list::class) {
                $result .= ' ' . $this->phr_lst->dsp_name();
            } else {
                $result .= ' ' . get_class($this->phr_lst) . ' ' . $this->phr_lst->dsp_name();
            }
        }
        return $result;
    }

}