<?php

/*

    model/formula/formula_link_type.php - the formula link type object with the ENUM values for hardcoded formulas
    ---------------------------------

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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
// not included, because formula_map includes this file and formula extends formula_map,
// so the include would declare formula before its parent; the export loads a formula only at runtime
//include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_type.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;

class formula_link_type extends type_object
{

    /*
     * code links
     */

    // the database and JSON object field names used only for formula links
    const string FLD_ID = 'formula_link_type_id';


    /*
     * database link
     */

    // comments used for the database creation
    const string TBL_COMMENT = 'to assign predefined behaviour to a formula link';

    // field lists for the table creation of phrase type
    const array FLD_LST_EXTRA = array(
        [formula_fields::FLD_ID, sql_field_type::INT, sql_field_default::NULL, '', formula::class, ''],
        [phrase::FLD_TYPE, phrase::FLD_TYPE_SQL_TYP, sql_field_default::NULL, '', phrase_type::class, ''],
    );


    /*
     * object vars
     */

    // this formula link type only applies to this formula (id only because all statuum are always in the $sys object)
    public ?int $frm_id = null;
    // this formula link type only applies to phrases of this type (id only because all statuum are always in the $sys object)
    public ?int $phr_id = null;


    /*
     * construct and map
     */

    /**
     * set the additional vars of this formula link type object to the default values
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        parent::reset();
        $this->frm_id = null;
        $this->phr_id = null;
    }

    /**
     * set the additional vars of this formula link type object
     * based on an array of fields from the database
     * @param array $db_row with the data from the database
     * @param string $class the type class name that should be filled
     * @return bool true if all expected object vars have been set
     */
    function row_mapper_typ_obj(array $db_row, user_message $msg, string $class): bool
    {
        $result = parent::row_mapper_typ_obj($db_row, $msg, $class);
        if ($result) {
            if (array_key_exists(formula_fields::FLD_ID, $db_row)) {
                if ($db_row[formula_fields::FLD_ID] != '') {
                    $this->frm_id = $db_row[formula_fields::FLD_ID];
                }
            }
            if (array_key_exists(phrase::FLD_TYPE, $db_row)) {
                if ($db_row[phrase::FLD_TYPE] != '') {
                    $this->phr_id = $db_row[phrase::FLD_TYPE];
                }
            }
        }
        return ($result and $msg->is_ok());
    }

    /**
     * map the additional vars of a formula link type api json
     * to this formula link type object
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @param bool $trusted true if the api_json is from the cache
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg, bool $trusted = false): bool
    {
        parent::api_mapper($api_json, $msg, $trusted);

        if (array_key_exists(json_fields::FORMULA_ID, $api_json)) {
            if ($api_json[json_fields::FORMULA_ID] <> '') {
                $this->frm_id = $api_json[json_fields::FORMULA_ID];
            }
        }
        if (array_key_exists(json_fields::PHRASE_TYPE_ID, $api_json)) {
            if ($api_json[json_fields::PHRASE_TYPE_ID] <> '') {
                $this->phr_id = $api_json[json_fields::PHRASE_TYPE_ID];
            }
        }

        return $msg->is_ok();
    }

    /**
     * function to import the core formula link type values from a json string
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     *                          including the user who has initiated the import
     *                          mainly used to add the code id to the database
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        parent::import_mapper($in_ex_json, $msg, $dto);

        if ($msg->usr === null) {
            log_err_reported('user not set in user_message', 'import_mapper');
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif ($msg->usr->is_admin() or $msg->usr->is_system()) {
            if (key_exists(json_fields::FORMULA_NAME, $in_ex_json)) {
                // TODO Prio 2 check that for import always the name or code id is converted to the id
                $this->frm_id = $this->formula_id_by_name($in_ex_json, $msg, $dto);
            }
            if (key_exists(json_fields::PHRASE_TYPE, $in_ex_json)) {
                // TODO Prio 2 check that for import always the name or code id is converted to the id
                global $sys;
                $this->phr_id = $sys->typ_lst->phr_typ->id($in_ex_json[json_fields::PHRASE_TYPE]);
            }
        }

        return $msg->is_ok();
    }

    /**
     * the id of the formula that the import names, taken from the formulas of the same import
     * @param array $in_ex_json the json of the formula link type with the formula name e.g. "increase"
     * @param user_message $msg to report a formula that the import does not contain or has not yet saved
     * @param data_object|null $dto the formulas imported until now, without them every named formula is missing
     * @return int|null the formula id or null if the link type is valid for all formulas or the formula is missing
     */
    private function formula_id_by_name(array $in_ex_json, user_message $msg, ?data_object $dto): ?int
    {
        $frm_id = null;
        $frm_name = $in_ex_json[json_fields::FORMULA_NAME];
        // an empty name like the empty formula of formula_link_types.csv is valid for all formulas
        if ($frm_name != '') {
            $frm = $dto?->get_formula_by_name($frm_name, $msg);
            if ($frm == null or $frm->id() <= 0) {
                $lib = new library();
                $msg->add(msg_id::FORMULA_MISSING_IMPORT, [
                    msg_id::VAR_FORMULA => $frm_name,
                    msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
                ]);
            } else {
                $frm_id = $frm->id();
            }
        }
        return $frm_id;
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
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = parent::api_json_array($typ_lst, $msg, $usr);
        $vars[json_fields::FORMULA_ID] = $this->frm_id;
        $vars[json_fields::PHRASE_TYPE_ID] = $this->phr_id;
        return $vars;
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        global $sys;

        $vars = parent::export_json($msg, $exp_typ, $do_load);
        // by name and code id like the import reads them, because an export has no database id
        $frm_name = $this->formula_name($msg, $do_load);
        if ($frm_name != null) {
            $vars[json_fields::FORMULA_NAME] = $frm_name;
        }
        if ($this->phr_id !== null) {
            $vars[json_fields::PHRASE_TYPE] = $sys->typ_lst->phr_typ->code_id($this->phr_id);
        }
        return $vars;
    }

    /**
     * the name of the formula that this link type is limited to
     * @param user_message $msg with the requesting user and to report a formula id that is not in the database
     * @param bool $do_load false for the unit tests, which have no database to load the formula name from
     * @return string|null the formula name or null if the link type is valid for all formulas or not loaded
     */
    private function formula_name(user_message $msg, bool $do_load): ?string
    {
        $frm_name = null;
        if ($this->frm_id !== null and $do_load) {
            // the formula is loaded for the requesting user, so without user the export would lose the formula silently
            if ($msg->usr === null) {
                $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            } else {
                $frm = new formula($msg->usr);
                if ($frm->load_by_id($this->frm_id, $msg) > 0) {
                    $frm_name = $frm->name();
                } elseif ($msg->is_ok()) {
                    // only if the load has not reported another reason
                    $lib = new library();
                    $msg->add(msg_id::OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name(formula::class),
                        msg_id::VAR_ID => (string)$this->frm_id
                    ]);
                }
            }
        }
        return $frm_name;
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
                formula_fields::FLD_ID,
                phrase::FLD_TYPE,
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param formula_link_type|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        formula_link_type|db_object_seq_id $obj,
        user_message                    $msg,
        sql_type_list                   $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        if ($obj->frm_id !== $this->frm_id) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . formula_fields::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . formula_fields::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                formula_fields::FLD_ID,
                $this->frm_id,
                sql_field_type::INT,
                $obj->frm_id
            );
        }
        if ($obj->phr_id !== $this->phr_id) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . phrase::FLD_TYPE,
                    $sys->typ_lst->cng_fld->id($table_id . phrase::FLD_TYPE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            // TODO Prio 2 use this check for all type field
            // skip when phr_typ has not been loaded yet (e.g. initial code-link seeding before phrase_types.csv)
            if ($this->phr_id !== null
                and !$sys->typ_lst->phr_typ->is_empty()
                and !$sys->typ_lst->phr_typ->has($this->phr_id)) {
                $msg->add(msg_id::PHRASE_TYPE_MISSING, [
                    msg_id::VAR_TYPE => $this->phr_id,
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                phrase::FLD_TYPE,
                type_object::FLD_NAME,
                $this->phr_id,
                $obj->phr_id,
                $sys->typ_lst->phr_typ);
        }
        return $lst;
    }

}
