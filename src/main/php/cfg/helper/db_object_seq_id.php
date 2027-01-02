<?php

/*

    model/helper/db_object_seq_id.php - a base object for all database objects which have a unique id based on an int sequence
    ---------------------------------

    similar to db_object_seq_id

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this object
    - construct and map: including the mapping of the db row to this word object
    - set and get:       to capsule the vars from unexpected changes
    - sql create:        to create the database objects
    - load:              database access object (DAO) functions
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - modify:            change potentially all variables of this word object
    - info:              functions to make code easier to read
    - to overwrite:      functions that should always be overwritten by the child objects
    - debug:             internal support functions for debugging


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::API_OBJECT . 'api_message.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
//include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
//include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_HELPER . 'db_object.php';
//include_once paths::MODEL_LOG . 'change.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
//include_once paths::MODEL_PHRASE . 'term.php';
//include_once paths::MODEL_SANDBOX . 'sandbox.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;

class db_object_seq_id extends db_object
{

    /*
     * db const
     */

    // database fields and comments
    // *_SQL_TYP is the sql data type used for the field
    const sql_field_type FLD_ID_SQL_TYP = sql_field_type::INT; // this default type is changed e.g. if the id is part of and index

    // the requested change used for the log message of the permission checks
    const string ACTION_ADD = 'adding';
    const string ACTION_CHANGE = 'changing';
    const string ACTION_DELETE = 'deleting';


    /*
     * construct and map
     */

    /**
     * map the database fields to the object fields
     * to be extended by the child functions
     *
     * @param array|null $db_row with the data directly from the database; the caller maps only a found row
     * @param user_message $msg an earlier error stops the mapping before the id is set (docs/llm/dependent-errors.md)
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool $msg->is_ok(), so that a child mapper continues with if ($result); a missing row or a row without id is reported
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $this->id = 0;
        if ($msg->is_ok()) {
            parent::row_mapper($db_row, $msg, $id_fld);
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                if (array_key_exists($id_fld, $db_row)) {
                    // TODO Prio 2 check that $this->reset() is removed from all load function and only this reset is used
                    $this->reset(true);
                    if ($db_row[$id_fld] != 0) {
                        $this->id = $db_row[$id_fld];
                    }
                }
            }
            // also a missing row, because the caller maps only a found row; reported, so that the child
            // mappers stop and a list does not add an empty object
            if ($this->id == 0) {
                $msg->add(msg_id::DB_ROW_ID_MISSING, [
                    msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                    msg_id::VAR_NAME => $id_fld,
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * fill the vars with this database id object based on the given api json array
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     *                              including the user who has requested the mapping e.g. to check permissions to set code id or profiles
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
     * sql write
     */

    /**
     * the common part of the sql_insert and sql_update functions
     * TODO Prio 2 include the sql statements to log the changes
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the query name extension to differ the queries based on the fields changed
     * @return sql_par prepared sql parameter object with the name set
     */
    protected function sql_common(sql_creator $sc, sql_type_list $sc_par_lst = new sql_type_list(), string $ext = ''): sql_par
    {
        $qp = new sql_par($this::class, $sc_par_lst, $ext);

        // update the sql creator settings
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);

        return $qp;
    }


    /*
     * sql create
     */

    /**
     * the sql statement to create the table
     * is e.g. overwritten for the user sandbox objects
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_table_create($sc);
        return $sql;
    }

    /**
     * the sql statement to create the database indices
     * is e.g. overwritten for the user sandbox objects
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices
     */
    function sql_index(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_index_create($sc);
        return $sql;
    }

    /**
     * the sql statements to create all foreign keys
     * the function is e.g. overwritten for the user sandbox objects
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the foreign keys
     */
    function sql_foreign_key(sql_creator $sc): string
    {
        return $this->sql_foreign_key_create($sc, new sql_type_list());
    }

    /**
     *  create a list of fields with the parameters for this object
     *
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @return array[] with the parameters of the table fields
     */
    protected function sql_all_field_par(sql_type_list $sc_par_lst): array
    {
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $small_key = $sc_par_lst->has_key_int_small();
        $use_sandbox = $sc_par_lst->use_sandbox_fields();
        if (!$usr_tbl) {
            if ($use_sandbox) {
                $fields = array_merge($this->sql_id_field_par(false, $small_key), sandbox::FLD_ALL_OWNER);
                $fields = array_merge($fields, $this::FLD_LST_MUST_BE_IN_STD);
            } else {
                $fields = array_merge($this->sql_id_field_par(false, $small_key), $this::FLD_LST_NAME, $this::FLD_LST_ALL);
                $fields = array_merge($fields, $this::FLD_LST_EXTRA);
            }
        } else {
            $fields = array_merge($this->sql_id_field_par(true, $small_key), sandbox::FLD_ALL_CHANGER);
            $fields = array_merge($fields, $this::FLD_LST_MUST_BUT_USER_CAN_CHANGE);
        }
        $fields = array_merge($fields, $this::FLD_LST_USER_CAN_CHANGE);
        if (!$usr_tbl) {
            $fields = array_merge($fields, $this::FLD_LST_NON_CHANGEABLE);
        }
        if ($use_sandbox) {
            $fields = array_merge($fields, sandbox::FLD_LST_ALL);
        }
        return $fields;
    }

    /**
     * @return array[] with the parameters of the table key field
     */
    protected function sql_id_field_par(bool $usr_table = false, bool $small_key = false): array
    {
        if ($usr_table) {
            $fld_typ = sql_field_type::KEY_PART_INT;
            if ($small_key) {
                $fld_typ = sql_field_type::KEY_PART_INT_SMALL;
            }
            return array([
                $this->id_field(),
                $fld_typ,
                sql_field_default::NOT_NULL,
                sql::INDEX, $this::class,
                'with the user_id the internal unique primary index']);
        } else {
            $fld_typ = sql_field_type::KEY_INT;
            if ($small_key) {
                $fld_typ = sql_field_type::KEY_INT_SMALL;
            }
            return array([
                $this->id_field(),
                $fld_typ,
                sql_field_default::NOT_NULL,
                '', '',
                'the internal unique primary index']);
        }
    }


    /*
     * load
     */

    /**
     * load one database row e.g. word, triple, value, formula, result, view, component or log entry from the database
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int
    {
        // reset the id first, so that a missing database row is reported with id 0 as documented
        // and never with the stale id of e.g. a row that another user has deleted in the meantime,
        // because e.g. del() decides between delete and user exclude based on the reloaded id
        // (a found row sets the id again in the row_mapper, but only if the message carries no earlier error)
        $this->id = 0;
        parent::load_without_id_return($qp, $msg);
        return $this->id();
    }

    /**
     * create an SQL statement to retrieve a user sandbox object by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the user sandbox object
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(sql_creator $sc, int $id): sql_par
    {
        return parent::load_sql_by_id_str($sc, $id);
    }


    /*
     * api
     */

    /**
     * create the api json message string of this database object for the frontend
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @returns string the api json message for the object as a string
     */
    function api_json(
        api_type_list|array $typ_lst = [],
        user_message $msg = new user_message(),
        user|null $usr = null
    ): string
    {
        global $db_con;
        $api_msg = new api_message();
        $pod_name = $api_msg->api_site_name($db_con);
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = $this->api_json_array($typ_lst, $msg, $usr);
        return $api_msg->api_json($pod_name, $this::class, $vars, $typ_lst, $usr);
    }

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
        return $vars;
    }


    /*
     * im- and export
     */

    /**
     * the import_mapper fills the vars with this object based on the given im-/export json array.
     * the import_mapper never reads of writes to the database, which is done by dto_save() or import_obj()
     * instead the given data object cache is used and filled.
     * the data object cache is given as a parameter to be able to test different used cases
     *
     * this is the general part to import a database object from a JSON array object
     * has been the setting of a dummy sequence id
     * kept for future use
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        $msg->start_time = microtime(true);
        return $msg->is_ok();
    }

    /**
     * import a single json object
     *
     * @param array $in_ex_json an array with the data of the json object but without any database ids
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_obj(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        global $db_con;

        // map the json to the object
        $this->import_mapper($in_ex_json, $msg, $dto);

        // save the object and the related objects in the database
        if ($db_con->is_open()) {
            if ($msg->is_ok()) {
                $this->save($msg);
            } else {
                $lib = new library();
                $msg->add(msg_id::IMPORT_NOT_SAVED, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                    msg_id::VAR_ID => $this->dsp_id()
                ]);
            }
        }

        return $msg->is_ok();
    }


    /*
     * info
     */

    function has_id(): bool
    {
        if ($this->id() !== null and $this->id() !== 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * dummy function definition that will be overwritten by the child objects
     * check if the id parameters are supposed to be changed
     * @param db_object_seq_id $db_rec the object data as it is now in the database
     * @return bool true if one of the object id fields has been changed
     */
    function is_key_updated(db_object_seq_id $db_rec): bool
    {
        $result = false;
        if ($this->id() != 0) {
            if ($this->id() != $db_rec->id()) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * true if the changed key fields identify the database row, so the change cannot be saved
     * as a field update or a user overlay and the row must be deleted and recreated (see
     * sandbox::save); by default every key field is part of the row identity, a named object
     * overwrites this because its name is a normal sandbox field with a user overlay column
     *
     * @param db_object_seq_id $db_rec the database record before the saving
     * @return bool true if the changed fields identify the database row
     */
    function is_id_key_updated(db_object_seq_id $db_rec): bool
    {
        return $this->is_key_updated($db_rec);
    }

    /**
     * @return bool true if the object has a valid database id
     */
    function is_loaded(): bool
    {
        if ($this->id() == null) {
            return false;
        } else {
            if ($this->id() != 0) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     * Used to get the database fields that need to be updated in the user sandbox row
     * E.g. if the user has renamed a word and changes the name now back to the standard name,
     *      the name of the user sandbox row is supposed to be null
     * $this is usually the target user object
     * $obj is the norm object as saved in the database
     * $result is the user object that should be used to write the user sandbox db row
     *
     *
     * @param CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        CombineObject|db_object_seq_id $std_obj,
        CombineObject|db_object_seq_id $result
    ): CombineObject|db_object_seq_id
    {
        // TODO Prio 2 move to the calling function
        // $result = $this->clone_reset(true);
        // the database id mus always be identical to the original db row
        $result->id = $std_obj->id();
        return $result;
    }

    /**
     * create human-readable messages of the differences between the db id objects
     * @param CombineObject|db_object_seq_id $obj which might be different to this db id object
     * @return user_message the human-readable messages of the differences between the db id objects
     */
    function diff_msg(CombineObject|db_object_seq_id $obj): user_message
    {
        // a local buffer, because this is one step of the recursive fill / diff_msg chain
        // whose caller merges the result; see the evaluated decision in pending_prio_2.md
        // not to thread the ~28 diff_msg / ~35 fill definitions through their 70+ callers
        $msg = new user_message();
        if ($this->id() != $obj->id()) {
            $lib = new library();
            $msg->add(msg_id::DIFF_ID, [
                msg_id::VAR_ID => $obj->id(),
                msg_id::VAR_ID_CHK => $this->id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        return $msg;
    }

    /**
     * add a human-readable message to $msg if the given field value of this object
     * differs from the value of the reference object loaded from the database
     * used by the diff_msg functions of the sandbox objects to cover a field
     * that has no dedicated difference message
     *
     * @param user_message $msg the message collection the difference is added to
     * @param string $field_name the database field name shown to the user
     * @param mixed $this_val the field value of this object e.g. from the import
     * @param mixed $obj_val the field value of the reference object e.g. from the database
     * @return void
     */
    protected function diff_field_msg(
        user_message $msg,
        string       $field_name,
        mixed        $this_val,
        mixed        $obj_val
    ): void
    {
        if ($this_val != $obj_val) {
            $lib = new library();
            $msg->add(msg_id::DIFF_FIELD, [
                msg_id::VAR_FIELD_NAME => $field_name,
                msg_id::VAR_VALUE => $obj_val,
                msg_id::VAR_VALUE_CHK => $this_val,
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_SANDBOX_NAME => $this->dsp_id(),
            ]);
        }
    }


    /*
     * modify
     */

    /**
     * fill this seq id object based on the given object
     * if the given id is zero, the id is never overwritten
     * if the given id is not zero the id is set if not yet done
     * similar to db_object_multi->fill
     *
     * @param CombineObject|db_object_seq_id $obj object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        // a local buffer, because this is one step of the recursive fill / diff_msg chain
        // whose caller merges the result; see the evaluated decision in pending_prio_2.md
        // not to thread the ~28 diff_msg / ~35 fill definitions through their 70+ callers
        $msg = new user_message();
        if ($obj::class == phrase::class or $obj::class == term::class) {
            $id = $obj->obj_id();
        } else {
            $id = $obj->id();
        }
        if ($id != 0) {
            if ($this->id() == 0) {
                $this->id = $id;
            } elseif ($id != $this->id()) {
                $msg->add(msg_id::CONFLICT_DB_ID, [msg_id::VAR_ID => $this->dsp_id()]);
            }
        }
        return $msg;
    }


    /*
     * overwrite
     */

    /**
     * get the name of the database object (only used by named objects)
     *
     * @return string the name from the object e.g. word using the same function as the phrase and term
     */
    function name(): string|null
    {
        $msg_txt = 'ERROR: name function not overwritten by child object ' . $this::class;
        log_err($msg_txt);
        return $msg_txt;
    }

    /**
     * get the name of the database object which can be null if db object does not yet exist (only used by named objects)
     *
     * @return string|null the name from the object e.g. word using the same function as the phrase and term
     */
    function name_or_null(): ?string
    {
        $msg_txt = 'ERROR: name_or_null function not overwritten by child object ' . $this::class;
        log_err($msg_txt);
        return $msg_txt;
    }

    /**
     * load a row from the database selected by id
     * @param int $id the id of the word, triple, formula, verb, view or view component
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_id(int $id, user_message $msg): int
    {
        global $db_con;

        log_debug($id);
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_id($sc, $id);
        return $this->load($qp, $msg);
    }

    /**
     * load a row from the database selected by id AND populate the "most often used
     * related objects" view-models that the page-title renderer expects (e.g. the
     * phrases_related list on a word, which feeds the "(city, canton, ...)" inline and
     * the "is symbol for <X>" symbol-line layout in title_of_named_with_edit_link)
     *
     * the base implementation is a no-op beyond the plain load_by_id, so any object
     * type that does NOT publish a related-objects view-model gets the same behaviour
     * as load_by_id and the caller can use this method polymorphically without a
     * class check; concrete classes that DO publish such view-models (currently word)
     * override this to populate them as part of the same call
     *
     * @param int $id the id of the row to load
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_id_with_related(int $id, user_message $msg): int
    {
        return $this->load_by_id($id, $msg);
    }

    /**
     * load a row from the database selected by name (only used by named objects)
     * @param string $name the name of the word, triple, formula, verb, view or view component
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int
    {
        return 0;
    }


    /*
     * debug
     */

    /**
     * @return string with the unique database id mainly for child dsp_id() functions
     */
    function dsp_id(): string
    {
        if ($this->id() != 0) {
            return ' (' . $this->id_field() . ' ' . $this->id() . ')';
        } else {
            return ' (' . $this->id_field() . ' no set)';
        }
    }


    /*
     * save
     */

    /**
     * add or update a row in the database
     *
     * @param user_message $msg to collect the problem messages and solution for the requesting user
     * @param sql_type_list|array $sc_par_lst the parameters for the sql statement creation
     * @return bool true if everything has been fine
     */
    function save(
        user_message        $msg,
        sql_type_list|array $sc_par_lst = []
    ): bool
    {
        global $db_con;

        log_debug($this->dsp_id());

        // by default all changes are logged
        if (is_array($sc_par_lst)) {
            if ($sc_par_lst == []) {
                if (in_array($this::class, def::CLASSES_NO_LOG)) {
                    $sc_par_lst = new sql_type_list([sql_type::NO_LOG]);
                } else {
                    $sc_par_lst = new sql_type_list([sql_type::LOG]);
                }
            } else {
                $sc_par_lst = new sql_type_list($sc_par_lst);
            }
        }

        // check e.g. if another unique key is already exists or a preserved name is used
        $this->check($msg);

        // create a new database row or update an existing
        if ($msg->is_ok()) {
            if (!$this->has_db_id()) {
                $this->db_add($msg, $db_con, $sc_par_lst);
            } else {
                $this->db_update($msg, $db_con, $sc_par_lst);
            }
        }

        return $msg->is_ok();
    }

    function db_add(
        user_message  $msg,
        sql_db        $db_con,
        sql_type_list $sc_par_lst
    ): bool
    {
        log_debug('add ' . $this->dsp_id());
        // if the user has the right to change the database row ...
        if ($this->can_be_added_by($msg)) {
            // ... create the prepared sql function ...
            $sc = $db_con->sql_creator();
            $qp = $this->sql_insert($sc, $msg, $sc_par_lst);

            // ... and add the database row
            $db_con->insert($qp, 'insert ' . $this->dsp_id(), $msg);

            // ... set the id of the object
            if ($this->id == 0) {
                $this->id = $msg->get_row_id();
            }

            log_debug('all fields for ' . $this->dsp_id() . ' has been saved');
        }
        // the reject message for the user is added by can_be_added_by

        // TODO Prio 1 review
        /*
        $usr_msg->add_err_with_vars(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'db_add',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        */
        return $msg->is_ok();
    }

    /**
     * updated all changed fields in the database with one sql function
     * and log the changes if needed
     *
     * @param user_message $msg to collect the problem messages and solution for the requesting user
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return bool true is the database row has been updated
     */
    function db_update(
        user_message  $msg,
        sql_db        $db_con,
        sql_type_list $sc_par_lst
    ): bool
    {
        log_debug('update ' . $this->dsp_id());

        // read the database values to be able to check if something has been changed
        // TODO Prio 2 to be added also to the prepared SQL statement
        $db_rec = $this->load_db($msg);

        return $this->db_update_row($db_rec, $msg, $db_con, $sc_par_lst);
    }

    /**
     * read the database values to be able to check if something has been changed;
     * done first, because it needs to be done for user and general object values
     * @param user_message $msg
     * @return db_object_seq_id
     */
    protected function load_db(user_message $msg): db_object_seq_id
    {
        // prepare
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        // read the database values to be able to check if something has been changed;
        // done first, because it needs to be done for user and general object values
        $db_rec = clone $this;
        // with the user, because the mapper compares it with the user of the row e.g. of a cached config
        $db_rec->reset(true);
        if ($db_rec->load_by_id($this->id(), $msg) != $this->id()) {
            $msg->add(msg_id::FAILED_RELOAD_CLASS, [
                msg_id::VAR_CLASS_NAME => $class_name
            ]);
        }
        return $db_rec;
    }

    /**
     * updated all changed fields in the database with one sql function
     * and log the changes if needed
     *
     * @param db_object_seq_id $db_rec the object as it is in the database before the update
     * @param user_message $msg to collect the problem messages and solution for the requesting user
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return bool true is the database row has been updated
     */
    function db_update_row(
        db_object_seq_id $db_rec,
        user_message     $msg,
        sql_db           $db_con,
        sql_type_list    $sc_par_lst
    ): bool
    {
        log_debug('update row ' . $this->dsp_id());

        // if the user has the right to change the database row ...
        if ($this->can_be_changed_by($msg)) {
            // ... create the prepared sql function ...
            $sc = $db_con->sql_creator();
            $qp = $this->sql_update($sc, $db_rec, $msg, $sc_par_lst);

            // ... and update the database row
            $db_con->update($qp, 'update ' . $this->dsp_id(), $msg);

            log_debug('all fields for ' . $this->dsp_id() . ' has been saved');
        }
        // the reject message for the user is added by can_be_changed_by

        return $msg->is_ok();
    }

    /**
     * delete or exclude an object from or in the database
     * to be overwritten by the child object
     *
     * @param user_message $msg the message that should be shown to the user in case something went wrong
     * @return bool true if everything has been fine
     */

    function del(user_message $msg): bool
    {
        $msg->add(msg_id::MISSING_OVERWRITE, [
            msg_id::VAR_NAME => 'del in db_object_seq_id',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new row to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the sql parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::INSERT);
        // get the fields and values that are filled and should be written to the db
        // if the changes are not added to the change log that user must be part of the changed fields;
        // via clone_reset, because e.g. a triple would else first clone its linked phrases (see sandbox_link::clone_all)
        $row_empty = $this->clone_reset(!$sc_par_lst_used->no_log());
        if ($sc_par_lst_used->do_log()) {
            return $this->sql_write($sc, $row_empty, $msg, $sc_par_lst_used);
        } else {
            $sc_par_lst_used->add(sql_type::NO_ID_FIELD);
            return $this->sql_write_no_log($sc, $row_empty, $msg, $sc_par_lst_used);
        }
    }

    /**
     * create the sql statement to update a row in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param type_object $db_row the sandbox object with the database values before the update
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update(
        sql_creator      $sc,
        db_object_seq_id $db_row,
        user_message     $msg,
        sql_type_list    $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        if ($this->can_update($msg)) {
            // clone the parameter list to avoid changing the given list
            $sc_par_lst_used = clone $sc_par_lst;
            // set the sql query type
            $sc_par_lst_used->add(sql_type::UPDATE);
            if ($sc_par_lst_used->do_log()) {
                return $this->sql_write($sc, $db_row, $msg, $sc_par_lst_used);
            } else {
                return $this->sql_write_no_log($sc, $db_row, $msg, $sc_par_lst_used);
            }
        } else {
            return null;
        }
    }

    /**
     * create the sql statement to delete a database object with an id as prime index
     * but only if it does not have a code_id and is never used
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL update statement, the name of the SQL statement, and the parameter list
     */
    function sql_delete(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        $qp = null;
        if ($this->can_delete($msg)) {

            // clone the sql parameter list to avoid changing the given list
            $sc_par_lst_used = clone $sc_par_lst;

            // set the sql query type
            $sc_par_lst_used->add(sql_type::DELETE);

            // set the query name
            $qp = $this->sql_common($sc, $sc_par_lst_used);
            $sc->set_name($qp->name);

            if ($sc_par_lst_used->do_log()) {
                // fields and values that the word has additional to the standard named user sandbox object
                // for a new sandbox object the owner should be set, so remove the user id to force writing the user
                $sbx_empty = $this->clone_reset(true);
                // to get the list of the changed fields,
                // the list of all fields is not needed because only the id fields are written to the log in case of a delete
                $fvt_lst = $sbx_empty->db_fields_changed($this, $msg, $sc_par_lst_used);
                // actual create the sql statement to delete the type object
                // and log who has deleted it and when
                $sc_par_lst_used->add(sql_type::NAMED_PAR);

                $qp = $this->sql_delete_and_log($sc, $qp, $fvt_lst, $msg, $sc_par_lst_used);
            } else {
                $qp = $this->sql_delete_no_log($sc, $qp, $sc_par_lst_used);
            }
        }

        return $qp;
    }

    /**
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types for the log entry what has been deleted
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst
     * @return sql_par
     */
    private function sql_delete_and_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;
        $table_id = $sc->table_id($this::class);

        // set some var names to shorten the code lines
        $ext = sql::NAME_SEP . sql_creator::FILE_DELETE;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;
        $name_fld = $this->name_field();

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

        // create the queries for the log entries
        $func_body_change = '';

        // add the user_id to log who requested the deletion
        $fvt_lst_out->add_field(
            user_db::FLD_ID,
            $msg->usr->id(),
            sql_par_type::INT);

        // add the change_action_id if needed
        $fvt_lst_out->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::DELETE),
            sql_par_type::INT_SMALL);

        // add the field_id of the field actually changed if needed
        $fvt_lst_out->add_field(
            sql::FLD_LOG_FIELD_PREFIX . $name_fld,
            $sys->typ_lst->cng_fld->id($table_id . $name_fld),
            sql_par_type::INT_SMALL);

        // add the db field value of the field actually changed if needed
        $fvt_lst_out->add_field(
            $name_fld,
            $this->name(),
            sql_par_type::TEXT);

        // create the insert log statement
        $sc_log = clone $sc;
        $log = new change($msg->usr);
        $log->set_class($this::class, $msg);
        $log->set_field($name_fld, $msg);
        $log->old_value = $this->name();
        $log->new_value = null;
        $qp_log = $log->sql_insert_log(
            $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $name_fld, '', $name_fld, $id_val);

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

        // create the prepared function call
        // the values e.g. the stored name are given by pg_execute and never become part of the sql (sql injection)
        return $sc->sql_call($qp, $qp_func->name, $fvt_lst_out);
    }

    /**
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_type_list $sc_par_lst
     * @return sql_par
     */
    private function sql_delete_no_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $qp->sql = $sc->create_sql_delete($this->id_field(), $this->id(), $sc_par_lst);
        $qp->par = [$this->id()];
        return $qp;
    }

    /**
     * create the sql statement to add or update an object in the database
     * all fields are always included in the query to be able to remove overwriting with a null value
     *
     * TODO Prio 1
     * split
     * sql_write_add_key - create the sql to add the db row and add the main sql_write_add_key
     *
     * review check($msg) - create an error if a mandatory field is missing
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write(
        sql_creator      $sc,
        db_object_seq_id $db_row,
        user_message     $msg,
        sql_type_list    $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;

        // get a list of all fields that could potentially be updated
        $fld_lst_all = $this->db_fields_all();

        // get the list of all fields that can be changed by the user
        $fvt_lst = $this->db_fields_changed($db_row, $msg, $sc_par_lst);

        // TODO Prio 1 move the line from here to the end to a sql_write function and move it to the parent object
        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        // log functions must always use named parameters
        $sc_par_lst->add(sql_type::NAMED_PAR);

        // set some var names to shorten the code lines
        $id_fld = $sc->id_field_name();
        if ($sc_par_lst->is_insert()) {
            $var_name_row_id = $sc->var_name_row_id($sc_par_lst);
        } else {
            $var_name_row_id = '_' . $id_fld;
        }

        // add the change action field to the field list for the log entries
        // matching the sql type, because this function is used for insert and update
        if ($sc_par_lst->is_insert()) {
            $cng_act_id = $sys->typ_lst->cng_act->id(change_actions::ADD);
        } else {
            $cng_act_id = $sys->typ_lst->cng_act->id(change_actions::UPDATE);
        }
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $cng_act_id,
            type_object::FLD_ID_SQL_TYP
        );

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // init the function body
        if ($sc_par_lst->is_insert()) {
            $id_fld_new = $sc->var_name_new_id($sc_par_lst);
        } else {
            $id_fld_new = '';
        }
        $sql = $sc->sql_func_start($id_fld_new, $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);

        // the next build steps must only be skipped if a *previous build step* has failed, never
        // because the request message already carries an unrelated problem - otherwise an
        // unrelated earlier message would let this function return a broken sql function without
        // a body (see docs/llm/dependent-errors.md)
        $sql_msg = new user_message($msg->usr); // a buffer of this sql build that is merged into the request message below

        // create sql to set the prime key upfront to get the sequence id
        $qp_id = clone $qp;
        if ($sc_par_lst->is_insert()) {
            $qp_id = $this->sql_insert_key_field($sc, $qp_id, $fvt_lst, $id_fld_new, $sql_msg, $sc_par_lst_sub);
            if ($sql_msg->is_ok()) {
                $par_lst_out->add($qp_id->par_fld);
                $sql .= $qp_id->sql;
            }
        }

        // get the data fields and move the unique db key field to the first entry
        $fld_lst_chg = array_intersect($fvt_lst->names(), $fld_lst_all);
        $key_fld_pos = array_search($this->id_field(), $fld_lst_chg);
        unset($fld_lst_chg[$key_fld_pos]);

        // add the user to the field list so that the id can be used for the log
        $fvt_lst->add_field(
            user_db::FLD_ID,
            $msg->usr->id(),
            db_object_seq_id::FLD_ID_SQL_TYP
        );

        // create the query parameters for the log entries for the single fields
        if ($sql_msg->is_ok()) {
            $qp_log = $this->sql_write_log($sc, $sql_msg, $fvt_lst, $fld_lst_chg, $sc_par_lst_sub);
            $sql .= ' ' . $qp_log->sql;
            $par_lst_out->add_list($qp_log->par_fld_lst);
        }

        // add the update row SQL to the function body
        if ($sql_msg->is_ok()) {
            $sql_upd = $this->sql_write_update(
                $sc, $sql_msg, $id_fld, $var_name_row_id, $fvt_lst, $fld_lst_chg, $sc_par_lst);
            if ($sql_upd != '') {
                $sql .= ' ' . $sql_upd . ' ';
            }
        }

        // report the problems of this sql build to the caller
        $msg->merge($sql_msg);

        // create the call sql statement
        return $this->sql_write_call($sc, $qp, $sql, $id_fld_new, $par_lst_out, $sc_par_lst);
    }

    function sql_write_log(
        sql_creator        $sc,
        user_message       $msg,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_chg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // don't use the log parameter for the sub queries
        $sc_par_lst_log = clone $sc_par_lst;
        if ($sc_par_lst->is_insert()) {
            $sc_par_lst_log->add(sql_type::INSERT_PART);
        } else {
            $sc_par_lst_log->add(sql_type::UPDATE_PART);
        }

        // create the query parameters for the log entries for the single fields
        if ($sc_par_lst->is_insert()) {
            $qp_log = $sc->sql_func_log($this::class, $msg->usr, $fld_lst_chg, $fvt_lst, $msg, $sc_par_lst_log);
        } else {
            $qp_log = $sc->sql_func_log_update($this::class, $msg->usr, $fld_lst_chg, $fvt_lst, $sc_par_lst_log, $this->id, $msg);
        }
        return $qp_log;
    }

    /**
     * create SQL statement to update a list of fields in a table.
     * the list of fields should bot include the unique id field,
     * and the created statement does not include the logging of the changes.
     * the SQL statement is used to update a db row but also as part of the insert SQL statement
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param string $id_fld the inner part of sql statement
     * @param string $var_name_row_id the name of the id field
     * @param sql_par_field_list $fvt_lst fields with parameters in order of usage in the query function
     * @param array $fld_lst_chg list of field names that have been changed
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string the SQL update statement
     */
    function sql_write_update(
        sql_creator        $sc,
        user_message       $msg,
        string             $id_fld,
        string             $var_name_row_id,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_chg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): string
    {
        // exclude the main unique index field from the list of updated the fields
        // but only for insert statements where the main unique index field (e.g. the name)
        // has been used to get the new db row id
        if ($sc_par_lst->is_insert()) {
            $key_fld_pos = array_search($this->name_field(), $fld_lst_chg);
            unset($fld_lst_chg[$key_fld_pos]);
        }

        // collect the field values and types for the update statement
        $update_fvt_lst = new sql_par_field_list();
        foreach ($fld_lst_chg as $fld) {
            $update_fvt_lst->add($fvt_lst->get($fld, $msg));
        }

        if (!$update_fvt_lst->is_empty()) {

            // prepare the update query parameter object
            $sc_update = clone $sc;
            $sc_par_lst_upd = $sc_par_lst;
            $sc_par_lst_upd->add(sql_type::UPDATE);
            $sc_par_lst_upd_ex_log = $sc_par_lst_upd->remove(sql_type::LOG);
            $sc_par_lst_upd_ex_log->add(sql_type::SUB);
            $qp_update = $this->sql_common($sc_update, $sc_par_lst_upd_ex_log);

            // create the SQL update statement
            $qp_update->sql = $sc_update->create_sql_update(
                $id_fld, $var_name_row_id, $update_fvt_lst, [], $sc_par_lst_upd_ex_log);

            return $qp_update->sql;
        } else {
            return '';
        }
    }

    /**
     * combine the sql parts and
     * create the sql call statement to add or update an object in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par $qp the query parameter with the table name set
     * @param string $sql the inner part of sql statement
     * @param string $id_fld_new the name of the id field
     * @param sql_par_field_list $par_lst_out fields with parameters in order of usage in the query function
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write_call(
        sql_creator        $sc,
        sql_par            $qp,
        string             $sql,
        string             $id_fld_new,
        sql_par_field_list $par_lst_out,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        if ($sc->db_type == sql_db::POSTGRES) {
            if ($id_fld_new != '') {
                $sql .= sql::RETURN . ' ' . $id_fld_new . '; ';
            }
        } elseif ($sc->db_type == sql_db::MYSQL) {
            if ($id_fld_new != '') {
                $sql .= sql::SELECT . ' ' . sql::PAR_PREFIX_MYSQL . $id_fld_new . '; ';
            }
        }

        // create the query parameters for the actual change
        $qp_chg = clone $qp;

        $sql .= $sc->sql_func_end();

        if (!$sc_par_lst->is_insert()) {
            $sc_par_lst->add(sql_type::NO_ID_RETURN);
        }
        $qp_chg->sql = $sc->create_sql_insert($par_lst_out, $sc_par_lst);

        // merge all together and create the function
        $qp->sql = $qp_chg->sql . $sql . ';';
        $qp->par = $par_lst_out->values();

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * create the sql statement to add or update an object in the database without logging the changes
     * all fields are always included in the query to be able to remove overwriting with a null value
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write_no_log(
        sql_creator      $sc,
        db_object_seq_id $db_row,
        user_message     $msg,
        sql_type_list    $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // get a list of all fields that could potentially be updated
        $fld_lst_all = $this->db_fields_all();
        // get the list of all fields that can be changed by the user
        $fvt_lst = $this->db_fields_changed($db_row, $msg, $sc_par_lst);

        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        // add the child object specific fields and values
        if ($sc_par_lst->is_insert()) {
            $qp->sql = $sc->create_sql_insert($fvt_lst);
            $qp->par = $fvt_lst->db_values();
        } else {
            $qp->sql = $sc->create_sql_update(
                $this->id_field(), $this->id(), $fvt_lst);
            // the ids of the types like for the insert and not their names e.g. of the job status, and at the end
            // the where id that create_sql_update has added
            $qp->par = [...$fvt_lst->db_values(), $this->id()];
        }

        return $qp;
    }

    /**
     * create the sql statement to add a row to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par $qp
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param string $id_fld_new
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst_sub the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_key_field(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        string             $id_fld_new,
        user_message       $msg,
        sql_type_list      $sc_par_lst_sub = new sql_type_list()
    ): sql_par
    {
        // set some var names to shorten the code lines
        $ext = sql::NAME_SEP . sql_creator::FILE_INSERT;

        // list of parameters actually used in order of the function usage
        $sql = '';
        $fvt_insert = $fvt_lst->get($this->name_field(), $msg);

        // create the sql to insert the row
        $fvt_insert_list = new sql_par_field_list();
        $fvt_insert_list->add($fvt_insert);
        $sc_insert = clone $sc;
        $qp_insert = $this->sql_common($sc_insert, $sc_par_lst_sub, $ext);
        $sc_par_lst_sub->add(sql_type::SELECT_FOR_INSERT);
        if ($sc->db_type == sql_db::MYSQL) {
            $sc_par_lst_sub->add(sql_type::NO_ID_RETURN);
        }
        $qp_insert->sql = $sc_insert->create_sql_insert(
            $fvt_insert_list, $sc_par_lst_sub, true, '', '', '', $id_fld_new);
        $qp_insert->par = [$fvt_insert->value];

        // add the insert row to the function body
        $sql .= ' ' . $qp_insert->sql . '; ';

        // get the new row id for MySQL db
        if ($sc->db_type == sql_db::MYSQL) {
            $sql .= ' ' . sql::LAST_ID_MYSQL . $sc->var_name_row_id($sc_par_lst_sub) . '; ';
        }

        $qp->sql = $sql;
        $qp->par_fld = $fvt_insert;

        return $qp;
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
        if ($sc_par_lst->no_id_field()) {
            return [];
        } else {
            return [
                $this->id_field(),
            ];
        }
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        db_object_seq_id $obj,
        user_message     $msg,
        sql_type_list    $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        $lst = new sql_par_field_list();
        if (!$sc_par_lst->no_id_field()) {
            $lst->add_field(
                $this->id_field(),
                $obj->id(),
                db_object_seq_id::FLD_ID_SQL_TYP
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
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'check',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }

    function has_db_id(): bool
    {
        if ($this->id() != 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * true if the requesting user is permitted to change any data of this pod
     * the base check for adding, changing and deleting an object
     * a user without login (an ip user) is blocked if this pod does not permit the changes of an ip user
     * (config.yaml: system configuration > system > pod > permissions > database change > ip user > allowed)
     *
     * @param user_message $msg the user who has requested the change and the object to collect the potential reject messages
     * @param string $action the requested change used for the log message e.g. 'adding'
     * @return bool true if the user is permitted to change data
     */
    private function user_can_change(user_message $msg, string $action): bool
    {
        $can_change = false;
        $lib = new library();
        $class = $lib->class_to_name($this::class);

        if ($msg->usr == null) {
            // TODO Prio 2 set the requesting user in all calls of db_add and db_update and turn this into a log_err
            log_err_reported('user missing while ' . $action . ' of ' . $class);
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif ($msg->usr->is_blocked()) {
            global $sys;
            // tell the user why the change has been rejected and how to solve it
            $msg->add(msg_id::CHANGE_BLOCKED_FOR_IP_USER, []);
            // the block can only be caused by the user profile matching the ip profile, so both
            // ids are logged to make an unexpected block (e.g. a wrong profile row) analysable
            log_warning($action . ' of ' . $class . ' ' . $this->dsp_id()
                . ' by user ' . $msg->usr->dsp_id() . ' is blocked'
                . ' (user profile id ' . ($msg->usr->profile_id ?? 'null')
                . ' = ip profile id ' . $sys->typ_lst->usr_pro->id(user_profiles::IP_ONLY, false) . ')');
        } else {
            $can_change = true;
        }

        return $can_change;
    }

    /**
     * true if the requesting user is allowed to add this object
     *
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return bool true if the is allowed to add the object
     */
    function can_be_added_by(user_message $msg): bool
    {
        // any user that is not blocked can add data
        return $this->user_can_change($msg, self::ACTION_ADD);
    }

    /**
     * true if the requesting user is allowed to change this object
     *
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return bool true if the is allowed to change the object
     */
    function can_be_changed_by(user_message $msg): bool
    {
        return $this->can_be_modified_by($msg, self::ACTION_CHANGE);
    }

    /**
     * true if the requesting user is allowed to delete or exclude this object
     * a delete needs the same permissions as a change of an existing object
     *
     * @param user_message $msg the user who has requested the deletion and the object to collect the potential reject messages
     * @return bool true if the is allowed to delete the object
     */
    function can_be_deleted_by(user_message $msg): bool
    {
        return $this->can_be_modified_by($msg, self::ACTION_DELETE);
    }

    /**
     * true if the requesting user is allowed to change or delete an existing object
     *
     * @param user_message $msg the user who has requested the change and the object to collect the potential reject messages
     * @param string $action the requested change used for the log message e.g. 'deleting'
     * @return bool true if the user is allowed to change the existing object
     */
    private function can_be_modified_by(user_message $msg, string $action): bool
    {
        $can_change = false;
        $lib = new library();
        $class = $lib->class_to_name($this::class);

        if ($this->user_can_change($msg, $action)) {
            // an existing row can be changed by a user with a login (so with a unique id e.g. the email)
            // or by an ip user, if this pod permits the changes of an ip user (checked by user_can_change)
            if ($msg->usr->is_unique() or $msg->usr->is_ip_user()) {
                $can_change = true;
                log_info($class . ' ' . $this->dsp_id() . ' is change by user ' . $msg->usr->dsp_id());
            } else {
                $msg->add(msg_id::NO_UPDATE_PRIVILEGES, [
                    msg_id::VAR_CLASS_NAME => $class,
                    msg_id::VAR_NAME => $this->dsp_id(),
                    msg_id::VAR_USER_NAME => $msg->usr->name(),
                    msg_id::VAR_USER_PROFILE => $msg->usr->profile_name()
                ]);
            }
        }

        return $can_change;
    }


    /*
     * sql fields
     */

    function name_field(): string
    {
        return '';
    }


    /*
     * similar
     */

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * check if an object with the unique key already exists.
     * returns null if no similar object is found
     * or returns the object with the same unique key that is not the actual object,
     * any warning or error message needs to be created in the calling function
     * e.g. if the user tries to create a formula named "millions"
     *      but a word with the same name already exists, a term with the word "millions" is returned
     *      in this case the calling function should suggest the user to name the formula "scale millions"
     *      to prevent confusion when writing a formula where all words, phrases, verbs and formulas should be unique
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @returns db_object|null a filled object that has the same name or links the same objects
     *                         or null if nothing similar has been found
     */
    function get_similar(user_message $msg): db_object|null
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'get_similar',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $this;
    }

}
