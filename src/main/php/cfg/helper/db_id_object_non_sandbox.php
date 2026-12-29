<?php

/*

    model/helper/db_id_object_non_sandbox.php - a base object for not user-specific database id objects
    -----------------------------------------

    used for the user, ip_range, pod and job

    The main sections of this object are
    - set and get:       to capsule the single variables from unexpected changes
    - load:              database access object (DAO) functions
    - del:               database access object (DAO) functions
    - sql:               create the crud sql statements based on the sql creator
    - overwrite:         declared functions that must be overwritten by the child objects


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

include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Exception;

class db_id_object_non_sandbox extends db_object_seq_id
{

    /*
     * construct and map
     */

    /**
     * fill the vars with this db id object based on the given api json array
     * @param array $api_json the api array e.g. from the frontend with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        if (array_key_exists(json_fields::ID, $api_json)) {
            $this->id = $api_json[json_fields::ID];
        }
        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * get the most relevant unique value of the object
     * e.g. the ip address of a user if the username an email are missing
     *
     * @return string with the most relevant unique key
     */
    function unique_value(): string
    {
        return strval($this->id());
    }

    /**
     * set the vars of this object based on json string from the frontend object
     * @param string $api_json
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function set_from_api(string $api_json, user_message $msg): bool
    {
        $decoded = json_decode($api_json, true);
        $result = false;
        if (is_array($decoded)) {
            $result = $this->api_mapper($decoded, $msg);
        } else {
            log_err_msg('Invalid API JSON passed to ' . static::class . '->set_from_api', $msg);
        }
        return $result;
    }


    /*
     * settings
     */

    /**
     * @return bool true if this sandbox object is a value or result
     * final function overwritten by the child object
     */
    function is_value_obj(): bool
    {
        return false;
    }


    /*
     * load
     */

    /**
     * load the object by the given unique key
     *
     * @param string $key the unique value the select one db row
     * @param string $key_name the name of the key as defined by object const
     * @return bool true if the object has been loaded
     */
    function load_by_key(string $key, string $key_name, user_message $msg): bool
    {
        if ($this:: class == user::class) {
            if ($key_name == user::KEY_IP) {
                return $this->load_by_ip($key, $msg);
            } elseif ($key_name == user::KEY_NAME) {
                return $this->load_by_name($key, $msg);
            } elseif ($key_name == user::KEY_EMAIL) {
                return $this->load_by_email($key, $msg);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


    /*
     * del
     */

    /**
     * delete the related db row and log the deletion
     *
     * @param user_message $msg if the deletion cannot be done the reason why for the user
     * @return bool true if everything has been fine
     */
    function del(user_message $msg): bool
    {
        $usr = $msg->usr;
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        if ($this->id() == 0) {
            $msg->add(msg_id::ID_MISSING_FOR_DEL, [
                msg_id::VAR_CLASS_NAME => $class_name,
                msg_id::VAR_NAME => $this->dsp_id()
            ]);
        } else {
            // refresh the object with the database to include all updates utils now
            $reloaded = false;
            $reloaded_id = $this->load_by_id($this->id(), $msg);
            if ($reloaded_id != 0) {
                $reloaded = true;
            }
            if (!$reloaded) {
                log_warning('Reload of for deletion has failed',
                    $class_name . '->del',
                    'Reload of ' . $class_name . ' ' . $this->dsp_id()
                    . ' for deletion has failed.',
                    (new Exception)->getTraceAsString(), $usr);
            } else {
                log_debug('reloaded ' . $this->dsp_id());
                // check if the object is still valid
                if ($this->id() <= 0) {
                    log_warning('Delete failed',
                        $class_name . '->del',
                        'Delete failed, because it seems that the ' . $class_name . ' ' . $this->dsp_id()
                        . ' has been deleted in the meantime.', (new Exception)->getTraceAsString(), $usr);
                } else {
                    // TODO Prio 1 check if there are related log entries and if yes exclude it instead of delete
                    $this->del_exe($msg);
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * delete the complete object (the calling function del must have checked that no one uses this object)
     * @param user_message $msg with the user who has requested the deletion and for the message that should be shown to the user if something went wrong or an empty string if everything is fine
     * @returns bool true if everything is fine
     */
    protected function del_exe(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
        if ($qp !== null) {
            $db_con->delete($qp, 'del and log ' . $this->dsp_id(), $msg);
        }

        return $msg->is_ok();
    }


    /*
     * sql
     */

    /**
     * create the sql statement to delete or exclude a named sandbox object e.g. word to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user with the user set who has requested the deletion
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL update statement, the name of the SQL statement, and the parameter list
     */
    function sql_delete(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        if ($this->can_delete($msg)) {
            // clone the sql parameter list to avoid changing the given list
            $sc_par_lst_used = clone $sc_par_lst;
            // set the sql query type
            $sc_par_lst_used->add(sql_type::DELETE);
            // make the query name unique depending on the log entry
            $ext = '';
            if ($this::class == user::class) {
                $ext = sql::NAME_SEP . $this->log_name_field();
            }
            // set the query name
            $qp = $this->sql_common($sc, $sc_par_lst_used, $ext);
            $sc->set_name($qp->name);
            // delete the user overwrite
            // but if the excluded user overwrites should be deleted the overwrites for all users should be deleted
            if ($sc_par_lst_used->incl_log()) {
                // log functions must always use named parameters
                $sc_par_lst_used->add(sql_type::NAMED_PAR);
                $qp = $this->sql_delete_and_log($sc, $qp, $msg->usr, $msg, $sc_par_lst_used);
            } else {
                $par_lst = [$this->id()];
                $qp->sql = $sc->create_sql_delete($this->id_field(), $this->id(), $sc_par_lst_used);
                $qp->par = $par_lst;
            }
            return $qp;
        } else {
            return null;
        }
    }

    /**
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param user $usr_req the user who has requested the deletion
     * @param sql_type_list $sc_par_lst
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    private function sql_delete_and_log(
        sql_creator   $sc,
        sql_par       $qp,
        user          $usr_req,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;
        $table_id = $sc->table_id($this::class);

        // set some var names to shorten the code lines
        $ext = sql::NAME_SEP . sql_creator::FILE_DELETE;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;
        $key_fld = $this->key_field();

        // list of parameters actually used in order of the function usage
        $fvt_lst_out = new sql_par_field_list();

        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = clone $sc_par_lst;
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_sub->add(sql_type::NAMED_PAR);
        $sc_par_lst_sub->add(sql_type::DELETE_PART);
        $sc_par_lst_log = $sc_par_lst_sub->remove(sql_type::LOG);
        $sc_par_lst_log->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst_log->add(sql_type::REQUESTING_USER);

        // create the queries for the log entries
        $func_body_change = '';

        // add the user_id if needed
        $fvt_lst_out->add_field(
            sql::FLD_LOG_REQ_USER,
            $usr_req->id(),
            sql_par_type::INT);

        // add the change_action_id if needed
        $fvt_lst_out->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::DELETE),
            sql_par_type::INT_SMALL);

        if ($key_fld != '') {
            // add the field_id of the field actually changed if needed
            $fvt_lst_out->add_field(
                sql::FLD_LOG_FIELD_PREFIX . $key_fld,
                $sys->typ_lst->cng_fld->id($table_id . $key_fld),
                sql_par_type::INT_SMALL);

            // add the db field value of the field actually changed if needed
            $fvt_lst_out->add_field(
                $key_fld,
                $this->unique_value(),
                sql_par_type::TEXT);
        }

        // create the insert log statement
        $sc_log = clone $sc;
        if ($key_fld != '') {
            $log = new change($usr_req);
            $log->set_class($this::class, $msg);
            $log->set_field($key_fld, $msg);
            $log->old_value = $this->unique_value();
            $log->new_value = null;
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $key_fld, '', $key_fld, $id_val);
        } else {
            $qp_log = new sql_par($this::class, $sc_par_lst);
            log_warning('No key found for the logging in db_id_object_non_sandbox::sql_delete_and_log');
        }

        // TODO Prio 2 get the fields used in the change log sql from the sql
        $func_body_change .= ' ' . $qp_log->sql . ';';

        // add the row id of the standard table for user overwrites
        $fvt_lst_out->add_field(
            $this->id_field(),
            $this->id(),
            sql_par_type::INT);

        $sql .= ' ' . $func_body_change;

        // create the actual delete or exclude statement
        $sc_delete = clone $sc;
        $sc_par_lst_del = clone $sc_par_lst;
        $sc_par_lst_del->add(sql_type::DELETE);
        $sc_par_lst_del->add(sql_type::NAMED_PAR);
        $qp_delete = $this->sql_common($sc_delete, $sc_par_lst_log);
        $qp_delete->sql = $sc_delete->create_sql_delete(
            $id_fld, $id_val, $sc_par_lst_sub);
        // add the delete statement to the function body
        $sql .= ' ' . $qp_delete->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the call
        $sc_par_lst_func = clone $sc_par_lst;
        $sc_par_lst_func->add(sql_type::FUNCTION);
        $sc_par_lst_func->add(sql_type::DELETE);
        $sc_par_lst_func->add(sql_type::NO_ID_RETURN);
        if ($sc_par_lst->exclude_sql()) {
            $sc_par_lst_func->add(sql_type::EXCLUDE);
        }
        $qp_func = $this->sql_common($sc_delete, $sc_par_lst_func);
        $qp_func->sql = $sc->create_sql_delete(
            $id_fld, $id_val, $sc_par_lst_func, $fvt_lst_out);
        $qp_func->par = $fvt_lst_out->values();

        // merge all together and create the function
        $qp->sql = $qp_func->sql . ' ' . $sql . ';';
        $qp->par = $fvt_lst_out->values();

        // make the query name unique depending on the log entry
        $ext = '';
        if ($this::class == user::class) {
            $ext = sql::NAME_SEP . $this->log_name_field();
        }

        // create the prepared function call
        // the values e.g. the stored name are given by pg_execute and never become part of the sql (sql injection)
        return $sc->sql_call($qp, $qp_func->name . $ext, $fvt_lst_out);
    }

    /**
     * the common part of the sql_insert, sql_update and sql_delete functions
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the query name extension to differ the queries based on the fields changed
     * @return sql_par prepared sql parameter object with the name set
     */
    protected function sql_common(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list(),
        string        $ext = ''): sql_par
    {
        $qp = new sql_par($this::class, $sc_par_lst, $ext);

        // update the sql creator settings
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);

        return $qp;
    }


    /*
     * overwrite
     */

    function load_by_ip(string $ip, user_message $msg): bool
    {
        log_err_msg('load_by_ip used but not overwritten in ' . $this::class, $msg);
        return false;
    }

    function load_by_email(string $email, user_message $msg): bool
    {
        log_err_msg('load_by_email used but not overwritten in ' . $this::class, $msg);
        return false;
    }

    function key_field(): string
    {
        log_err('key_field used but not overwritten in ' . $this::class);
        return '';
    }

    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        $msg_txt = 'import_mapper used but not overwritten in ' . $this::class;
        log_err_reported($msg_txt);
        $msg->add_message_text($msg_txt);
        return $msg->is_ok();
    }

}
