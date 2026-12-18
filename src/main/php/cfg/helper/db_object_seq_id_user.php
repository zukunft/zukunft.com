<?php

/*

    model/helper/db_object_seq_id_user.php - a base object for all user-specific database id objects
    --------------------------------------

    same as db_object_user but for database objects that have an auto sequence prime id
    TODO Prio 3 should be merged once php allows aggregating extends e.g. sandbox extends db_object, db_user_object

    The main sections of this object are
    - object vars:       the variables of this seq id object
    - construct and map: including the mapping of the db row to this seq id object
    - set and get:       to capsule the single variables from unexpected changes
    - info:              functions to make code easier to read
    - modify:            change potentially all variables of this seq id object with one function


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\library;

class db_object_seq_id_user extends db_object_seq_id
{

    /*
     * object vars
     */

    private user $usr; // the person for whom the object is loaded, so to say the viewer


    /*
     * construct and map
     */

    /**
     * @param user $usr the user how has requested to see his view on the object
     */
    function __construct(user $usr)
    {
        parent::__construct();
        $this->set_user($usr);
    }

    /**
     * reset the vars of this element
     * @param bool $keep_user set to true to keep the original user for sandbox objects
     */
    function reset(bool $keep_user = false): void
    {
        if ($keep_user) {
            $usr = $this->usr;
        } else {
            $usr = new user();
        }
        parent::reset();
        $this->usr = $usr;
    }

    /**
     * clone this object and all linked objects
     * @return $this a complete clone including a clone of all child objects
     */
    function clone_all(): db_object_seq_id_user
    {
        $obj = parent::clone_all();
        $obj->usr = $this->usr->clone_all();
        return $obj;
    }

    /**
     * create a fresh copy of this object
     * used to avoid detecting again which object is used
     *
     * @return $this a cloned object including a clone of all child objects
     *               with all vars set to the default value
     *               except the owner if requested
     */
    function clone_reset(bool $keep_user = false): db_object_seq_id_user
    {
        $obj_cpy = $this->clone_all();
        $obj_cpy->reset($keep_user);
        return $obj_cpy;
    }

    /**
     * public only so that the unit tests can check it (see sandbox_tests)
     * @return bool true if the user id of a database row is the owner of the object, who can differ from the
     *              user who sees it, and false if it is the user of the object e.g. of a job
     */
    function row_user_is_owner(): bool
    {
        return false;
    }

    /**
     * set the user based on the id from the database row array
     * to be extended by the child functions
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg an earlier error stops the mapping before the id is set (see db_object_seq_id::row_mapper)
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool $msg->is_ok(), so that a child mapper continues with if ($result)
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $result = parent::row_mapper($db_row, $msg, $id_fld);
        // a mapped row implies that $db_row is an array, because the id is only set from a row
        if ($result and array_key_exists(user_db::FLD_ID, $db_row)) {
            $obj_usr_id = $this->get_user_id();
            $db_usr_id = $db_row[user_db::FLD_ID];
            if ($obj_usr_id != $db_usr_id) {
                if (!$this->row_user_is_owner()) {
                    log_warning('object user id ' . $obj_usr_id
                        . ' does not match db row user id ' . $db_usr_id);
                }
                if ($obj_usr_id == 0) {
                    $usr = null;
                    global $sys;
                    if (!$sys->sys_usr_lst->is_empty()) {
                        $usr = $sys->sys_usr_lst->get_by_id($db_usr_id);
                        if ($usr != null) {
                            $this->set_user($usr);
                        }
                    }
                    if ($usr == null) {
                        // TODO Prio 2 try to get the user from cache
                        $usr = new user();
                        if ($usr->load_by_id($db_usr_id, $msg)) {
                            $this->set_user($usr);
                        } else {
                            log_err_msg('db user id ' . $obj_usr_id . ' not found', $msg);
                        }
                    }
                }
            }
        }
        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * set the user of the user sandbox object
     *
     * @param user $usr the person who wants to access the object e.g. the word
     * @return void
     */
    function set_user(user $usr): void
    {
        $this->usr = $usr;
    }

    /**
     * return the user from a function to enable function overwrite in combine objects like phrase and term
     * @return user the person who wants to see a word, verb, triple, formula, view or result
     */
    function get_user(): user
    {
        return $this->usr;
    }

    /**
     * return the user id from a function to enable function overwrite in combine objects like phrase and term
     * @return int the id of the user or 0 if the user is not set
     */
    function get_user_id(): int
    {
        return $this->usr->id;
    }

    /**
     * verify that the user who has requested the change is set on the message,
     * because the permission checks of save and del are based on the requesting user
     *
     * the requesting user lives on the message from the entry point onwards
     * (docs/llm/state-and-messages.md); user_message->reset() keeps it by default, so a missing
     * user here means an entry point has missed the assignment, which is an internal
     * inconsistency and logged rather than silently patched with the object owner
     *
     * @param user_message $msg with the user who has requested the change
     * @return void
     */
    protected function set_requesting_user(user_message $msg): void
    {
        if ($msg->usr == null or $msg->usr->id() <= 0) {
            log_err('requesting user missing on the message for the change of ' . $this->dsp_id(),
                'set_requesting_user');
        }
    }


    /*
     * load
     */

    /**
     * load a cache from the database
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
        // TODO Prio 2 reduce the possible return cases to false for error or null for empty
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper($db_row, $msg);
            return $this->id();
        } else {
            return 0;
        }
    }


    /*
     * info
     */

    /**
     * create human-readable messages of the differences between the db id objects
     * @param CombineObject|db_object_seq_id_user|db_object_seq_id $obj which might be different to this db id object
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the db id objects
     */
    function diff_msg(CombineObject|db_object_seq_id_user|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        if ($this->get_user_id() != $obj->get_user_id()) {
            $lib = new library();
            $msg->add(msg_id::DIFF_USER, [
                msg_id::VAR_USER => $obj->get_user()->dsp_id(),
                msg_id::VAR_USER_CHK => $this->get_user()->dsp_id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        return $msg;
    }

    /**
     * if the db id is set, they must be the same to make the check valid if the objects are the same
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the id is not yet set or the ids match
     */
    function is_same_std(object $obj_to_check): bool
    {
        if ($this->id() == 0) {
            return true;
        } else {
            if ($this->id() == $obj_to_check->id()) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param db_object_seq_id_user|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param db_object_seq_id_user|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return db_object_seq_id_user|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        db_object_seq_id_user|CombineObject|db_object_seq_id $std_obj,
        db_object_seq_id_user|CombineObject|db_object_seq_id $result
    ): db_object_seq_id_user|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->get_user_id() !== $this->get_user_id()) {
            $result->set_user($this->get_user());
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this db user object based on the given object
     * if the given user id is not set (null) the user id is set
     *
     * @param CombineObject|db_object_seq_id_user|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(CombineObject|db_object_seq_id_user|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->get_user_id() === null and $obj->get_user_id() != null) {
            $this->set_user($obj->get_user());
        }
        return $msg;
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
                user_db::FLD_ID,
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param db_object_seq_id_user|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        db_object_seq_id_user|db_object_seq_id $obj,
        user_message                           $msg,
        sql_type_list                          $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        // do not include the id field for insert statements
        $sc_par_lst_id = clone $sc_par_lst;
        if ($sc_par_lst->is_insert()) {
            $sc_par_lst_id->add(sql_type::NO_ID_FIELD);
        }
        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst_id);
        if ($sc_par_lst->is_insert()) {
            if ($sc_par_lst->incl_log()) {
                // only for the log, because e.g. the elements have no table in the change log
                $sc = new sql_creator();
                $table_id = $sc->table_id($this::class, $sc_par_lst);
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . user_db::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . user_db::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            if ($obj->get_user_id() == 0) {
                $old_user_id = null;
            } else {
                $old_user_id = $obj->get_user_id();
            }
            $lst->add_field(
                user_db::FLD_ID,
                $this->get_user_id(),
                db_object_seq_id::FLD_ID_SQL_TYP,
                $old_user_id
            );
        }
        return $lst;
    }


    /*
     * debug
     */

    /**
     * @returns string best possible identification for this object mainly used for debugging
     */
    function dsp_id_user(): string
    {
        global $debug;
        $result = '';
        if ($debug > def::DEBUG_SHOW_USER or $debug == 0) {
            if ($this->get_user() != null) {
                $result .= ' for user ' . $this->get_user()->id . ' (' . $this->get_user()->name . ')';
            }
        }
        return $result;
    }

}
