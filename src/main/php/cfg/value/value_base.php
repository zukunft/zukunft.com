<?php

/*

    model/value/value.php - the main number object
    ---------------------

    TODO Prio 3 split the group_id key into single phrase keys for faster db index based selection
    TODO Prio 2 always use the phrase group as master and update the value phrase links as slave

    TODO Prio 3 to read a value
          first check the fastest and least used cache pod for the given phrase (not phrase list or group!)
          second check inside the pod for the expected value table oder OLAP cube
          e.g. a classic table e.g. for swiss addresses
          or an OLAP cube for XBRL values
          or a key-value table for a group of 1, 2, 4, 8, 16 and more phrases (or s standard table if public)


    TODO Prio 2 move the time word to the phrase group because otherwise a geo tag or an area also needs to be separated

    TODO Prio 2 what happens if a user (not the value owner) is adding a word to the value
    TODO Prio 3 split the object to a time term value and a time stamp value for memory saving
    TODO Prio 3 create an extreme reduced base object for effective handling of mass data with just phrase group (incl. time if needed) and value with can be used for key value noSQL databases
    TODO Prio 2 remove PRIMARY KEY creation for prime tables aor allow null column in primary key
    TODO Prio 2 split the number, text and geo value object
    TODO Prio 2 split and move the dto_read and dto_write parts to separate objects

    Common object for the tables values, user_values,
    in the database the object is save in two tables
    because it is expected that there will be much less user values than standard values

    A value is usually assigned to exact one phrase group, exceptions are time-series, geo-series or other phrase series values


    if the value is not used at all the adding of the new word is logged and the group change is updated without logging
    if the value is used, adding, changing or deleting a word creates a new value or updates an existing value
     and the logging is done according new value (add all words) or existing value (value modified by the user)

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - set and get:       to capsule the vars from unexpected changes
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - sql:               to create sql statements e.g. for load
    - sql fields:        field names for sql
    - info:              functions to make code easier to read
    - check:             functions to check the consistency
    - im- and export:    create an export object and set the vars from an import object
    - save:              manage to update the database
    - sql write fields:  field list for writing to the database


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

namespace Zukunft\ZukunftCom\main\php\cfg\value;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_FORMULA . 'figure.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_HELPER . 'db_cache_status_list.php';
include_once paths::MODEL_HELPER . 'db_cache_type_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_table_list.php';
include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'changes_big.php';
include_once paths::MODEL_LOG . 'changes_norm.php';
include_once paths::MODEL_LOG . 'change_value.php';
include_once paths::MODEL_LOG . 'change_values_prime.php';
include_once paths::MODEL_LOG . 'change_values_norm.php';
include_once paths::MODEL_LOG . 'change_values_big.php';
include_once paths::MODEL_LOG . 'change_value_text.php';
include_once paths::MODEL_LOG . 'change_values_text_prime.php';
include_once paths::MODEL_LOG . 'change_values_text_norm.php';
include_once paths::MODEL_LOG . 'change_values_text_big.php';
include_once paths::MODEL_LOG . 'change_value_time.php';
include_once paths::MODEL_LOG . 'change_values_time_prime.php';
include_once paths::MODEL_LOG . 'change_values_time_norm.php';
include_once paths::MODEL_LOG . 'change_values_time_big.php';
include_once paths::MODEL_LOG . 'change_value_geo.php';
include_once paths::MODEL_LOG . 'change_values_geo_prime.php';
include_once paths::MODEL_LOG . 'change_values_geo_norm.php';
include_once paths::MODEL_LOG . 'change_values_geo_big.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_status_list.php';
include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::MODEL_SYSTEM . 'log.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SERVICE_MATH . 'calc_internal.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\system\log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\service\math\calc_internal;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types as protect_type_shared;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\expression;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use DateTime;

class value_base extends sandbox_value
{

    /*
     * db const
     */

    // forward the const to enable usage of $this::CONST_NAME
    const string FLD_ID = value_fields::FLD_ID;
    const string FLD_VALUE_TEXT = value_fields::FLD_VALUE_TEXT;
    const string FLD_VALUE_TIME = value_fields::FLD_VALUE_TIME;
    const string FLD_VALUE_GEO = value_fields::FLD_VALUE_GEO;

    // all database field names excluding the id and excluding the user-specific fields
    const array FLD_NAMES = value_db::FLD_NAMES;
    const array FLD_NAMES_STD = value_db::FLD_NAMES_STD;
    const array FLD_NAMES_USR = value_db::FLD_NAMES_USR;
    const array FLD_NAMES_NUM_USR = value_db::FLD_NAMES_NUM_USR;
    const array FLD_ALL_TIME_SERIES = value_db::FLD_ALL_TIME_SERIES;
    const array FLD_ALL_TIME_SERIES_USER = value_db::FLD_ALL_TIME_SERIES_USER;
    const array ALL_SANDBOX_FLD_NAMES = value_fields::ALL_NAMES;


    /*
     * object vars
     */

    // related to database fields
    // the source object from where the value is taken
    public ?source $source;
    // the symbol of the related formula element
    private string $symbol = '';

    // deprecated fields
    public ?DateTime $time_stamp = null;  // the time stamp for this value (if this is set, the time wrd is supposed to be empty and the value is saved in the time_series table)

    // field for user interaction
    public ?string $usr_value = null;     // the raw value as the user has entered it including formatting chars such as the thousand separator
    public bool $set_default = false;     // true if an admin saves the value as the default of all users (see save_as_default)
    public bool $recalc_on_save = true;   // false for an import, which brings the results with its file (see is_recalc_needed)

    // true if only the own fields of the user are left, because the value of the owner is private (see reduce_to_readable)
    private bool $own_only = false;


    /*
     * construct and map
     */

    /**
     * set the user sandbox type for a value object and set the user, which is needed in all cases
     * @param user $usr the user who requested to see this value
     * @param float|DateTime|string|null $val the numeric or text value that should be set on creation
     * @param group|null $grp the phrases for unique identification of this value
     */
    function __construct(
        user                       $usr,
        float|DateTime|string|null $val = null,
        ?group                     $grp = null
    )
    {
        parent::__construct($usr);

        $this->rename_can_switch = def::UI_CAN_CHANGE_VALUE;

        $this->reset();

        if ($val !== null) {
            $this->set_value($val);
        }
        if ($grp != null) {
            $this->set_grp($grp);
        }
    }

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);

        $this->set_grp(new group($this->get_user()));
        $this->source = null;

        // deprecated fields
        $this->time_stamp = null;

        $this->set_last_update(null);
        $this->set_share_id(null);
        $this->set_protection_id(null);

        $this->usr_value = '';
        $this->set_default = false;
        $this->recalc_on_save = true;
        $this->own_only = false;
    }

    /**
     * map the database fields to the object fields
     * for distributed tables where the data may be saved in more than one table
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @param bool $one_id_fld false if the unique database id is based on more than one field
     * @return bool true if the value is loaded and valid
     */
    function row_mapper_sandbox_multi(
        ?array       $db_row,
        user_message $msg,
        string       $ext,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = value_fields::FLD_ID,
        bool         $one_id_fld = true
    ): bool
    {
        $lib = new library();

        // the text group key of the row decides the group, else the phrase id fields of a
        // prime table row do (see set_grp_by_row), and the sandbox mapper gets the field used
        $phr_id_flds = $this->id_field();
        $one_id_fld = $this->set_grp_by_row($db_row, $msg, $id_fld, is_array($phr_id_flds) ? $phr_id_flds : []);
        if (!$one_id_fld and is_array($phr_id_flds)) {
            $id_fld = $phr_id_flds[0];
        }
        $result = parent::row_mapper_sandbox_multi($db_row, $msg, $ext, $load_std, $allow_usr_protect, $id_fld, $one_id_fld);
        if ($result) {
            // the row has again the fields of the owner
            $this->own_only = false;
            if (array_key_exists($this::FLD_VALUE, $db_row)) {
                $this->set_value($db_row[$this::FLD_VALUE]);
            } elseif (array_key_exists($this::FLD_VALUE_TEXT, $db_row)) {
                $this->set_value($db_row[$this::FLD_VALUE_TEXT]);
            } elseif (array_key_exists($this::FLD_VALUE_TIME, $db_row)) {
                $this->set_value($db_row[$this::FLD_VALUE_TIME]);
            } elseif (array_key_exists($this::FLD_VALUE_GEO, $db_row)) {
                $this->set_value($db_row[$this::FLD_VALUE_GEO]);
            } else {
                // the row is expected to contain one of the value fields, so a row without any
                // is an internal inconsistency; include the value and the loaded db fields
                // to identify the failing object and the sql from the log
                log_err_msg('Value for ' . $this::FLD_VALUE . ' is undefined'
                    . ' when loading ' . $this->dsp_id()
                    . ' from a db row with the fields "' . implode(', ', array_keys($db_row)) . '"', $msg);
            }
            // TODO Prio 2 check if phrase_group_id and time_word_id are user-specific or time series specific
            $this->set_source_id($db_row[source_fields::FLD_ID]);
            $this->set_last_update($lib->get_datetime($db_row[fields::FLD_LAST_UPDATE]));
        }
        return $msg->is_ok();
    }

    /**
     * map a value api json to this model value object
     * @param array $api_json the api array with the values that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        $lib = new library();

        // make sure that there are no unexpected leftovers before mapping, while keeping the user
        // TODO Prio 2 check that it is always moved to sandbox object
        // TODO Prio 2 use sand
        $this->reset(true);

        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::ID, $api_json)) {
            $this->set_id($api_json[json_fields::ID]);
        }
        // e.g. the undo of a removed value includes the value again for the user
        if (array_key_exists(json_fields::EXCLUDED, $api_json)) {
            $this->set_excluded($api_json[json_fields::EXCLUDED]);
        }
        // only the request, the save checks if the user is an admin
        $this->set_default = (($api_json[json_fields::SET_DEFAULT] ?? false) === true);
        // the phrases define the value, so their group id wins over the id 0 sent for a new value;
        // an empty list (the api to the frontend omits the phrases by default) keeps the given id
        if (array_key_exists(json_fields::PHRASES, $api_json)) {
            $phr_lst = new phrase_list($this->get_user());
            $mapped = $phr_lst->api_mapper($api_json[json_fields::PHRASES], $msg);
            if ($mapped and !$phr_lst->is_empty()) {
                $this->set_id($this->grp()->set_phrase_list($phr_lst));
            }
        }
        // the name that the user has given to the group of the value in the value form
        if (($api_json[json_fields::NAME] ?? '') != '') {
            $this->grp()->set_name($api_json[json_fields::NAME]);
        }
        // the description of a value is the description of its group (see sandbox_value::set_description)
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            $this->set_description($api_json[json_fields::DESCRIPTION]);
        }
        if (array_key_exists(json_fields::TIMESTAMP, $api_json)) {
            $time_stamp = $api_json[json_fields::TIMESTAMP];
            if (strtotime($time_stamp)) {
                $this->time_stamp = $lib->get_datetime($time_stamp, $this->dsp_id(), 'JSON import');
            } else {
                $msg->add(msg_id::CANNOT_ADD_TIMESTAMP, [
                    msg_id::VAR_VALUE => $time_stamp,
                    msg_id::VAR_ID => $this->dsp_id()
                ]);
            }
        }
        if (array_key_exists(json_fields::NUMBER, $api_json)) {
            $value = $api_json[json_fields::NUMBER];
            if (is_numeric($value)) {
                $this->set_value($value);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC, [
                    msg_id::VAR_VALUE => $value,
                    msg_id::VAR_GROUP => $this->grp()->dsp_id()
                ]);
            }
        }
        if (array_key_exists(json_fields::SHARE, $api_json)) {
            $this->set_share_id($api_json[json_fields::SHARE]);
        }
        if (array_key_exists(json_fields::PROTECTION, $api_json)) {
            $this->set_protection_id($api_json[json_fields::PROTECTION]);
            /* TODO Prio 2 review
            if ($api_json[json_fields::PROTECTION] <> protect_type_shared::NO_PROTECT) {
                $get_ownership = true;
            }
            */
        }
        // the source selected in the value form, which the frontend sends by its id (see api_json_array)
        if (array_key_exists(json_fields::SOURCE_ID, $api_json)) {
            $this->set_source_id((int)$api_json[json_fields::SOURCE_ID]);
        }
        if (array_key_exists(json_fields::SOURCE_NAME, $api_json)) {
            // the name is added to the source of the id above, so that a json with both keeps the id
            if ($this->source == null) {
                $this->source = new source($this->get_user());
            }
            $this->source->set_name($api_json[json_fields::SOURCE_NAME]);
        }

        return $msg->is_ok();
    }

    /**
     * set the vars of this value object based on the given json without writing to the database
     * TODO Prio 2 import the description and save it in the group description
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
        global $db_con;

        $lib = new library();

        if ($dto == null) {
            $dto = new data_object($this->get_user());
        }

        if (key_exists(json_fields::NUMBER, $in_ex_json)) {
            $value = $in_ex_json[json_fields::NUMBER];
            if (is_numeric($value)) {
                $this->set_value($value);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC, [
                    msg_id::VAR_GROUP => $this->grp()->dsp_id(),
                    msg_id::VAR_VALUE => $value
                ]);
            }
        }

        parent::import_mapper($in_ex_json, $msg, $dto);;

        if (key_exists(json_fields::WORDS, $in_ex_json)) {
            $phr_lst = new phrase_list($this->get_user());
            $phr_lst->import_mapper($in_ex_json[json_fields::WORDS], $msg, $dto);
            if ($msg->is_ok()) {
                $phr_grp = $phr_lst->get_grp_id($msg, false);
                $this->set_grp($phr_grp);
            }
        }

        // the name that a user has given to the group, mapped after the words, which create the group
        if (($in_ex_json[json_fields::NAME] ?? '') != '') {
            $this->grp()->set_name($in_ex_json[json_fields::NAME]);
        }

        // the description of a value is the description of its phrase group (see
        // sandbox_value::set_description), so it is mapped after the words, which create the group
        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->set_description($in_ex_json[json_fields::DESCRIPTION]);
        }

        // ... and so are the texts in other languages, mapped after the name, which the messages show
        if (key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->grp()->import_translations($in_ex_json[json_fields::TRANSLATIONS], $msg);
        }

        if (key_exists(json_fields::SOURCE_NAME, $in_ex_json)) {
            $src_name = $in_ex_json[json_fields::SOURCE_NAME];
            // a null source simply names no source; guard any other non-string type before the
            // calls that expect a name, because a source given as a json object would otherwise
            // end the whole import with an uncaught fatal
            if (!is_string($src_name)) {
                if ($src_name !== null) {
                    $msg->add(msg_id::IMPORT_SOURCE_NOT_A_NAME, [
                        msg_id::VAR_JSON_TEXT => json_encode($src_name)
                    ]);
                }
            } else {
                $src = $dto->source_list()?->get_by_name($src_name, $msg);
                if ($src == null) {
                    if ($db_con->is_open()) {
                        $msg->add(msg_id::SOURCE_MISSING_IMPORT,
                            [
                                msg_id::VAR_SOURCE_NAME => $src_name,
                                msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                            ],
                        );
                    }
                    $src = new source($this->get_user());
                    $src->set_name($src_name);
                    $dto->source_list()->add_by_key($src);
                }
                $this->source = $src;
            }
        }

        if (key_exists(json_fields::TIMESTAMP, $in_ex_json)) {
            $time_txt = $in_ex_json[json_fields::TIMESTAMP];
            if (strtotime($time_txt)) {
                $this->time_stamp = $lib->get_datetime($time_txt, $this->dsp_id(), 'JSON import');
            } else {
                $msg->add(msg_id::CANNOT_ADD_TIMESTAMP, [
                        msg_id::VAR_VALUE => $time_txt,
                        msg_id::VAR_ID => $this->dsp_id()
                    ]
                );
            }
        }

        return $this->common_mapper($in_ex_json, $msg);
    }

    /**
     * set the vars of this value object based on the given json
     * that are the same for the api and the import mapper
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg the user message object to remember the message that should be shown to the user
     * @return bool true if everything was fine
     */
    private function common_mapper(
        array        $in_ex_json,
        user_message $msg
    ): bool
    {
        $lib = new library();

        if (key_exists(json_fields::TIMESTAMP, $in_ex_json)) {
            $value = $in_ex_json[json_fields::TIMESTAMP];
            if (strtotime($value)) {
                $this->time_stamp = $lib->get_datetime($value, $this->dsp_id(), 'JSON import');
            } else {
                $msg->add(msg_id::CANNOT_ADD_TIMESTAMP,
                    [msg_id::VAR_VALUE => $value, msg_id::VAR_ID => $this->dsp_id()]
                );
            }
        }

        if (key_exists(json_fields::NUMBER, $in_ex_json)) {
            $value = $in_ex_json[json_fields::NUMBER];
            if (is_numeric($value)) {
                $this->set_value($value);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC,
                    [msg_id::VAR_VALUE => $value, msg_id::VAR_GROUP => $this->grp()->dsp_id()]
                );
            }
        }

        return $msg->is_ok();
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
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        // the name that a user has given to the group, never the name generated from the phrases (see api_mapper)
        if ($this->has_hidden_texts()) {
            unset($vars[json_fields::DESCRIPTION]);
        } elseif ($this->grp()->name_given() != '') {
            $vars[json_fields::NAME] = $this->grp()->name_given();
        }
        // add the source
        if ($this->source != null) {
            $vars[json_fields::SOURCE_ID] = $this->source->id();
        }

        return $vars;
    }

    /**
     * @return bool true if only the own fields of the user are left, so that e.g. the change log is not shown
     */
    function is_own_only(): bool
    {
        return $this->own_only;
    }

    /**
     * @return bool true if the name and the description may be from the owner of the private value
     */
    private function has_hidden_texts(): bool
    {
        return ($this->own_only and $this->grp()->owner_id() != $this->get_user()->id);
    }

    /**
     * reduce the private value of another user to the fields of the user row of the requesting user,
     * because the loaded value has the fields of the owner where the user has no own ones e.g. the source
     *
     * the owner id stays, because the save and the delete need it to decide which row is changed
     * if the user has no own number, no field is left
     *
     * @param user|null $usr the user who has requested to read this value
     * @param user_message $msg to report a problem of the database read
     * @return bool true if the value is readable or if the user has an own number
     */
    function reduce_to_readable(?user $usr, user_message $msg): bool
    {
        global $db_con;

        $result = $this->own_only ? $this->get_value() !== null : $this->is_readable_by($usr);
        if (!$result and !$this->own_only) {
            $own_row = [];
            // the user row is loaded for the user of this value
            if ($usr != null and $usr->id == $this->get_user()->id and $this->has_usr_cfg()) {
                $row = $db_con->get1($this->load_sql_user_changes($db_con->sql_creator()), $msg);
                $own_row = is_array($row) ? $row : [];
            }
            $this->own_only = true;
            $this->set_share_id(null);
            $this->set_protection_id($own_row[fields::FLD_PROTECT] ?? null);
            $this->set_excluded($own_row[fields::FLD_EXCLUDED] ?? null);
            $this->set_value($own_row[$this::FLD_VALUE] ?? null);
            $this->set_source(null);
            $this->set_source_id($own_row[source_fields::FLD_ID] ?? null);
            $last_update = $own_row[fields::FLD_LAST_UPDATE] ?? null;
            $this->set_last_update($last_update === null ? null : new library()->get_datetime($last_update));
            $result = ($this->get_value() !== null);
        }
        return $result;
    }
    // TODO Prio 2 test set_by_api_json


    /*
     * set and get
     */

    function id(): int|string
    {
        return $this->grp()->id();
    }

    function set_source(source|null $src): void
    {
        $this->source = $src;
    }

    function get_source(): source|null
    {
        return $this->source;
    }

    function source_id(): int
    {
        if ($this->source == null) {
            return 0;
        } else {
            return $this->source->id();
        }
    }

    /**
     * a value without external source has the user as source, so its user row is stored with the
     * source "my estimates" (see docs/llm/constants.md), because one user can link a value to more
     * than one source, so the source id is part of the user value prime key and cannot be null;
     * the insert, the update and the delete of a user row use it alike
     */
    protected function set_user_table_source(): void
    {
        global $sys;
        if (!$this->has_source()) {
            $src = new source($this->get_user());
            $src->id = $sys->no_source_id();
            $this->set_source($src);
        }
    }

    function set_symbol(string $symbol): void
    {
        $this->symbol = $symbol;
    }

    function get_symbol(): string
    {
        return $this->symbol;
    }

    function set_group_id_by_phrase_list(phrase_list $phr_lst): user_message
    {
        $msg = new user_message(); // the is_ok() gate below must judge only this value; caller merges it
        $db_phr_lst = new phrase_list($this->get_user());
        foreach ($this->phrase_list()->lst() as $phr) {
            if ($phr->id() == 0) {
                $db_phr = $phr_lst->get_by_name($phr->name(), $msg);
                if ($db_phr == null) {
                    $msg->add(msg_id::PHRASE_MISSING_MSG,
                        [msg_id::VAR_NAME => $phr->name()]);
                } else {
                    $db_phr_lst->add($db_phr);
                }
            }
        }
        if ($msg->is_ok()) {
            $grp = $this->grp();
            $id = $grp->set_id_from_phrase_list($db_phr_lst);
            $this->set_id($id);
        }
        return $msg;
    }


    /*
     * load
     */

    /**
     * load a value by the phrase group
     * @param group $grp the id of the phrase group
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id for results only
     * @return bool true if value has been found
     */
    function load_by_grp(group $grp, user_message $msg, bool $by_source = false): bool
    {
        global $db_con;

        log_debug($grp->dsp_id());
        $qp = $this->load_sql_by_grp($db_con->sql_creator(), $grp);
        $id = $this->load_non_int_db_key($qp, $msg);

        // use the given phrase list
        if ($this->phr_lst()->is_empty() and !$grp->phrase_list()->is_empty()) {
            $this->set_grp($grp);
        } else {
            // ... or fill up the missing vars
            if ($this->phr_lst()->names() != $grp->phrase_list()->names()) {
                $this->phr_lst()->fill_by_id($grp->phrase_list());
            }
        }

        if ($id != 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * load a value by the phrase ids
     * @param array $phr_ids with the phrase ids
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_phr_ids(array $phr_ids, user_message $msg): int
    {
        $result = 0;
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->load_names_by_ids((new phr_ids($phr_ids)), $msg);
        $grp = $phr_lst->get_grp_id($msg);
        if ($grp !== null) {
            $result = (int)$this->load_by_grp($grp, $msg);
        }
        return $result;
    }

    /**
     * load one database row e.g. value or result from the database
     * where the prime key is not necessary and integer
     * @param sql_par $qp the query parameters created by the calling function
     * @return int|string the id of the object found and zero if nothing is found
     */
    protected function load_non_int_db_key(sql_par $qp, user_message $msg): int|string
    {
        global $db_con;

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper_sandbox_multi($db_row, $msg, $qp->ext);
            return $this->id();
        } else {
            return 0;
        }
    }

    /**
     * get the best matching value, which is for now only the value of the group of the phrases
     * planned (see the TODO below):
     * 1. try to find a value with simply a different scaling e.g. if the number of share are requested, but this is in millions in the database use and scale it
     * 2. check if another measure type can be converted      e.g. if the share price in USD is requested, but only in EUR is in the database convert it
     *    e.g. for "ABB","sales","2014" the value for "ABB","sales","2014","million","CHF" will be loaded,
     *    because most values for "ABB", "sales" are in ,"million","CHF"
     *
     * @param phrase_list $phr_lst with the phrases used for the selection
     * @param user_message $msg to report a selection without phrases
     */
    function load_best(phrase_list $phr_lst, user_message $msg): void
    {
        log_debug('value->load_best for ' . $this->dsp_id());
        // an empty list has no group, which get_grp_id reports, and a list that has no value is a normal outcome
        // TODO Prio 2 if no value is found try the list without scaling and then with a converted measure,
        //      but only with the number converted to the requested scaling and measure, so never a wrong number;
        //      then check if there are any matching values at all, take the most often used phrase
        //      and repeat adding a phrase until a number is found
        $grp = $phr_lst->get_grp_id($msg);
        if ($grp != null) {
            $this->load_by_grp($grp, $msg);
        }
        log_debug('got ' . $this->get_value() . ' for ' . $this->dsp_id());
    }


    /*
     * sql
     */

    /**
     * create the common part of an SQL statement to retrieve the parameters of a value from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @param string $class the name of the child class from where the call has been triggered
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the query name extension e.g. to differentiate queries based on 1,2, or more phrases
     * @param string $id_ext the query name extension that indicated how many id fields are used e.g. "_p1"
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_multi(
        sql_creator   $sc,
        string        $query_name,
        string        $class = self::class,
        sql_type_list $sc_par_lst = new sql_type_list(),
        string        $ext = '',
        string        $id_ext = ''
    ): sql_par
    {
        $qp = parent::load_sql_multi($sc, $query_name, $class, $sc_par_lst, $ext, $id_ext);

        // overwrite the standard id field name (value_id) with the main database id field for values "group_id"
        $sc->set_id_field($this->id_field($sc_par_lst));

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(value_db::FLD_NAMES);
        if ($this->is_numeric()) {
            $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR);
        } elseif ($this->is_time_value()) {
            $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR_TIME);
        } elseif ($this->is_text_value()) {
            $sc->set_usr_fields(value_db::FLD_NAMES_USR_TEXT);
            $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR_TEXT);
        } elseif ($this->is_geo_value()) {
            $sc->set_usr_fields(value_db::FLD_NAMES_USR_GEO);
            $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR_GEO);
        } else {
            // fallback option
            $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR);
        }
        $sc->set_usr_only_fields(value_db::FLD_NAMES_USR_ONLY);

        return $qp;
    }

    /**
     * create the SQL to load the single default value always by the id
     *
     * @param int|string $id the unique value id
     * @param sql_creator $sc with the target db_type set
     * @param array $fld_lst list of fields either for the value or the result
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard(
        int|string  $id,
        sql_creator $sc,
        array       $fld_lst = []
    ): sql_par
    {
        return parent::load_sql_standard($id, $sc, $this->standard_field_list());
    }

    /**
     * the same as load_sql_standard but for many values of one table at once
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the group ids of the values to select, all of the table of this value
     * @param array $fld_lst overwritten by the fields of the value type of this value
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by_ids(
        sql_creator $sc,
        array       $ids,
        array       $fld_lst = []
    ): sql_par
    {
        return parent::load_sql_standard_by_ids($sc, $ids, $this->standard_field_list());
    }

    /**
     * the fields of the standard row of this value, which depend on the value type, because a text
     * value is stored in another table than a numeric value; shared by the single and the by ids
     * standard query
     *
     * @return array the db field names of the standard row of this value
     */
    private function standard_field_list(): array
    {
        if ($this->is_numeric()) {
            $fld_lst = array_merge(
                value_db::FLD_NAMES,
                value_db::FLD_NAMES_NUM_USR,
                array(user_db::FLD_ID)
            );
        } elseif ($this->is_time_value()) {
            $fld_lst = array_merge(
                value_db::FLD_NAMES,
                value_db::FLD_NAMES_NUM_USR_TIME,
                array(user_db::FLD_ID)
            );
        } elseif ($this->is_text_value()) {
            $fld_lst = array_merge(
                value_db::FLD_NAMES,
                value_db::FLD_NAMES_USR_TEXT,
                value_db::FLD_NAMES_NUM_USR_TEXT,
                array(user_db::FLD_ID)
            );
        } elseif ($this->is_geo_value()) {
            $fld_lst = array_merge(
                value_db::FLD_NAMES,
                value_db::FLD_NAMES_USR_GEO,
                value_db::FLD_NAMES_NUM_USR_GEO,
                array(user_db::FLD_ID)
            );
        } else {
            // fallback option
            $fld_lst = array_merge(
                value_db::FLD_NAMES,
                value_db::FLD_NAMES_NUM_USR,
                array(user_db::FLD_ID)
            );
        }
        return $fld_lst;
    }


    /*
     * sql fields
     */

    function all_sandbox_fields(): array
    {
        return $this::ALL_SANDBOX_FLD_NAMES;
    }


    /*
     * load object functions that extend the database load functions
     */

    /**
     * called from the user sandbox
     */
    function load_objects(user_message $msg, bool $names_only = false): bool
    {
        $this->load_phrases($msg, $names_only);
        return true;
    }

    /**
     * load the phrase objects for this value if needed
     * not included in load, because sometimes loading of the word objects is not needed
     * maybe rename to load_objects
     * NEVER call the dsp_id function from this function or any called function, because this would lead to an endless loop
     */
    function load_phrases(user_message $msg, bool $names_only = false): void
    {
        log_debug();
        // loading via word group is the most used case, because to save database space and reading time the value is saved with the word group id
        if ($this->grp()->is_id_set()) {
            $this->load_grp_by_id($msg, $names_only);
        }
        log_debug('done');
    }

    /**
     * load the source object
     * what happens if a source is updated
     */
    function load_source(user_message $msg): ?source
    {
        $src = null;
        log_debug('for ' . $this->dsp_id());

        if ($this->get_source_id() > 0) {
            $this->source->set_user($this->get_user());
            $this->source->load_by_id($this->get_source_id(), $msg);
            $src = $this->source;
        } else {
            $this->source = null;
        }

        if (isset($src)) {
            log_debug($src->dsp_id());
        } else {
            log_debug('done');
        }
        return $src;
    }

    /**
     * rebuild the word and triple list based on the group id
     */
    function load_grp_by_id(user_message $msg, bool $names_only = true): void
    {
        // if the group object is missing
        if ($this->grp()->is_id_set()) {
            // ... load the group related objects means the word and triple list
            $grp = new group($this->get_user()); // in case the word names and word links can be user-specific maybe the owner should be used here
            $grp->load_by_id($this->grp()->id(), $msg); // to make sure that the word and triple object lists are loaded
            if ($grp->is_id_set()) {
                $this->set_grp($grp);
            }
        }

        // if a list object is missing
        if ($names_only) {
            $this->grp()->load_phrase_names($msg);
        } else {
            $this->grp()->load_phrases($msg);
        }

        log_debug('done');
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param value_base|sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param value_base|sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return value_base|sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        value_base|sandbox_multi|db_object_multi $std_obj,
        value_base|sandbox_multi|db_object_multi $result
    ): value_base|sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
        if ($std_obj->source_id() !== $this->source_id()) {
            $result->set_source($this->source);
        }
        if ($std_obj->usr_value !== $this->usr_value) {
            $result->usr_value = $this->usr_value;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     *
     * @param value_base|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(value_base|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->get_source() === null and $obj->get_source() != null) {
            $this->set_source($obj->get_source());
        }
        if ($this->get_value() === null and $obj->get_value() != null) {
            $this->set_value($obj->get_value());
        }
        return $msg;
    }


    /*
     * info
     */

    /**
     * create and return the description for this value
     * TODO Prio 2 check if $this->load_phrases() needs to be called before calling this function
     */
    function name(): string
    {
        $result = '';
        if ($this->grp() != null) {
            $result .= $this->grp()->name();
        }

        return $result;
    }

    /**
     * @return int the id of the source or zero if no source is defined
     */
    function get_source_id(): int
    {
        $result = 0;
        if ($this->source != null) {
            $result = $this->source->id();
        }
        return $result;
    }

    /**
     * create the source object if needed and set the id
     * @param int|null $id the id of the source
     */
    function set_source_id(?int $id): void
    {
        if ($id != null) {
            if ($id <> 0) {
                if ($this->source == null) {
                    $this->source = new source($this->get_user());
                }
                $this->source->id = $id;
            }
        }
    }

    /**
     * load the source and return the source name
     * TODO Prio 2 avoid unneeded loading of sources
     */
    function source_name(user_message $msg): string
    {
        $result = '';
        log_debug($this->dsp_id());

        if ($this->get_source_id() > 0) {
            $this->load_source($msg);
            if (isset($this->source)) {
                $result = $this->source->name();
            }
        }
        return $result;
    }

    /**
     * @return phrase_list the phrase list of this value from the phrase group
     */
    function phr_lst(): phrase_list
    {
        return $this->phrase_list();
    }

    /**
     * @return array with the phrase names of this value from the phrase group
     */
    function phr_names(): array
    {
        return $this->phrase_list()->names();
    }

    /**
     * create human-readable messages of the differences between the value objects
     * TODO Prio 2 add time_stamp and user value if needed
     * @param value_base|db_object_multi $obj which might be different to this value object
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the value objects
     */
    function diff_msg(value_base|db_object_multi $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        if ($this->get_value() != $obj->get_value()
            and $obj->get_value() != null
            and $this->get_value() != null) {
            $lib = new library();
            $msg->add(msg_id::DIFF_VALUE, [
                msg_id::VAR_VALUE => $obj->get_value(),
                msg_id::VAR_VALUE_CHK => $this->get_value(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_VAL_ID => $this->name(),
            ]);
        }
        if ($this->source_id() != $obj->source_id()
            and $obj->get_source() != null
            and $this->get_source() != null) {
            $lib = new library();
            $msg->add(msg_id::DIFF_SOURCE, [
                msg_id::VAR_SOURCE => $obj->get_source()?->dsp_id(),
                msg_id::VAR_SOURCE_CHK => $this->get_source()?->dsp_id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_VAL_ID => $this->name(),
            ]);
        }
        if ($this->get_symbol() != $obj->get_symbol()
            and $obj->get_symbol() != null
            and $this->get_symbol() != null) {
            $lib = new library();
            $msg->add(msg_id::DIFF_SYMBOL, [
                msg_id::VAR_SYMBOL => $obj->get_symbol(),
                msg_id::VAR_SYMBOL_CHK => $this->get_symbol(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_VAL_ID => $this->name(),
            ]);
        }
        return $msg;
    }


    /*
     * select
     */


    /*
     * check
     */

    /**
     * check the data consistency of this user value
     * TODO Prio 3 move to test?
     * @return bool true if everything is fine
     */
    function check(user_message $msg): bool
    {
        $result = true;

        // reload the value by id
        $val_id = new value($this->get_user());
        $val_id->load_by_id($this->id(), $msg);
        if (!$this->is_same_val($val_id)) {
            $result = false;
        }

        // reload the value by group
        log_debug('value->check id ' . $this->id() . ', for user ' . $this->get_user()->name);
        $val_grp = new value($this->get_user());
        $val_grp->load_by_grp($this->grp(), $msg);
        if (!$this->is_same_val($val_grp)) {
            $result = false;
        }

        // reload the value by group
        /*
        log_debug('value->check load phrases');
        $val_phr = new value($this->get_user());
        $val_phr->load_by_phr_ids($this->phr_lst()->ids());
        if (!$this->is_same_val($val_phr)) {
            $result = false;
        }
        */

        log_debug('value->check done');
        return $result;
    }

    /**
     * check if the given value matches this value
     * TODO Prio 2 join with sandbox is_same and review
     *
     * @param value_base $val the value that should be checked
     * @return bool true if all parameters are the same
     */
    function is_same_val(value_base $val): bool
    {
        $result = true;
        if ($this->id() != $val->id()) {
            $result = false;
        }
        if ($this->get_user()->id != $val->get_user()->id) {
            $result = false;
        }
        if ($this->number() != $val->number()) {
            $result = false;
        }
        /*
         * TODO Prio 1 activate
        if ($this->phr_lst()->id() != $val->phr_lst()->id()) {
            $result = false;
        }
        */
        return $result;
    }

    /**
     * scale a value towards the target scaling
     * e.g. scale the inhabitants of Switzerland from millions to one
     *
     * @param phrase_list $phr_lst list of phrases that defines the target scaling e.g. "one"
     * @param user_message $msg to collect the problems and the suggested solutions for the user to select
     * @param term_list $trm_lst cache of the terms that are used to scale the value towards the target phrases
     * @return float|null the scaled number or the unscaled number if scaling is not possible
     */
    function scale_new(phrase_list $phr_lst, user_message $msg, term_list $trm_lst): ?float
    {
        $lib = new library();

        // fallback value
        $result = $this->get_value();

        // get the scaling phrase of this value e.g. "million"
        // and the scaling phrase of the target phrase list e.g. "one"
        $src_scale_lst = $this->phrase_list()->scaling_lst();
        $trg_scale_lst = $phr_lst->scaling_lst();

        if ($src_scale_lst->is_empty()) {
            $msg->add(msg_id::SCALING_WORD_MISSING, [
                msg_id::VAR_WORD_NAME => $this->phrase_list()->dsp_name()
            ]);
        } elseif ($trg_scale_lst->is_empty()) {
            $msg->add(msg_id::SCALING_WORD_MISSING, [
                msg_id::VAR_WORD_NAME => $phr_lst->dsp_name()
            ]);
        } else {
            // use the first scaling phrase of each list
            // because more than one scaling phrase per list is not yet supported
            $src_phr = $src_scale_lst->lst()[0];
            $trg_phr = $trg_scale_lst->lst()[0];
            $frm = $this->scaling_formula($src_phr, $trg_phr, $trm_lst, $msg);
            if ($frm == null) {
                log_warning('no scaling formula found to convert "' . $src_phr->name()
                    . '" to "' . $trg_phr->name() . '"', 'value->scale_new');
            } else {
                // replace the scaling word in the formula with the value and calculate the result
                $r_part = $lib->str_right_of($frm->ref_text, chars::CHAR_CALC);
                $wrd_symbol = chars::WORD_START . $src_phr->id() . chars::WORD_END;
                $r_part = str_replace($wrd_symbol, $this->get_value(), $r_part);
                $calc = new calc_internal();
                $result = $calc->parse($r_part, $msg);
            }
        }
        return $result;
    }

    /**
     * get the formula that scales the source to the target phrase e.g. from "million" to "one"
     *
     * @param phrase $src_phr the scaling phrase of this value e.g. "million"
     * @param phrase $trg_phr the requested target scaling phrase e.g. "one"
     * @param term_list $trm_lst cache of the terms that should contain the scaling formula
     * @return formula|null the formula that scales the source to the target phrase or null if no formula is found
     */
    private function scaling_formula(phrase $src_phr, phrase $trg_phr, term_list $trm_lst, user_message $msg): ?formula
    {
        $frm_found = null;
        foreach ($trm_lst->lst() as $trm) {
            if ($frm_found == null and $trm->is_formula()) {
                $frm = $trm->obj();
                if ($frm->ref_text != null and $frm->ref_text != '') {
                    $exp = new expression($frm);
                    // only the reference text like in scale_calc, because only the ids of both parts are compared
                    $exp->set_ref_and_user_text($frm->ref_text, null);
                    $res_ids = $exp->phr_id_lst($exp->res_part($msg));
                    $src_ids = $exp->phr_id_lst($exp->r_part($msg));
                    if (in_array($trg_phr->id(), $res_ids->lst ?? [])
                        and in_array($src_phr->id(), $src_ids->lst ?? [])) {
                        $frm_found = $frm;
                    }
                }
            }
        }
        return $frm_found;
    }


    /**
     * scale a value to the target scaling
     * e.g. if this value has the scaling word "millions" "2.1 mio" is converted to "2'100'000"
     * loads the scaling formula and the formula result phrases from the database
     * and lets scale_calc do the calculation without further database access
     * TODO Prio 1 scale the number to the scaling given by $target_wrd_lst e.g. convert "2'100'000" to "2.1 mio"
     *      once this is working switch on the call in word_list->value_scaled
     *
     * @param word_list|phrase_list|null $target_wrd_lst list of phrases that should define the target scaling (not yet used)
     * @param user_message $msg to collect the warnings and errors that might be shown to the user or admin
     * @return float|null the scaled number or the unscaled number if scaling is not possible
     */
    function scale(
        word_list|phrase_list|null $target_wrd_lst,
        user_message               $msg
    ): ?float
    {
        log_debug('value->scale ' . $this->get_value());

        // load the phrases of this value e.g. "Switzerland", "inhabitants" and "million"
        $this->load_phrases($msg);

        // load the scaling formula and the formula result phrases for each scaling word of this value
        $dto = new data_object($this->get_user());
        foreach ($this->phrase_list()->scaling_lst()->lst() as $scale_wrd) {
            if ($scale_wrd->id() > 0) {
                $frm = $scale_wrd->formula($msg);
                if ($frm->ref_text != null and $frm->ref_text != '') {
                    $dto->add_formula($frm, $msg);
                    $exp = new expression($frm);
                    $exp->set_ref_text($frm->ref_text, $msg);
                    foreach ($exp->load_result_phrases($msg)->lst() as $phr) {
                        $dto->add_phrase($phr, $msg);
                    }
                }
            }
        }

        // calculate the scaled number without further database access
        $result = $this->scale_calc($dto, $msg);
        return $result;
    }

    /**
     * scale this value to one based on the given data object without database access
     * e.g. if this value has the scaling word "millions" "2.1 mio" is converted to "2'100'000"
     *
     * @param data_object $dto cache with the scaling formulas and the formula result phrases
     * @param user_message $msg to collect the warnings and errors that might be shown to the user or admin
     * @return float|null the scaled number or the unscaled number if scaling is not possible
     */
    function scale_calc(data_object $dto, user_message $msg): ?float
    {
        // fallback value
        $result = $this->get_value();

        if (is_null($this->get_value())) {
            // a missing number is supposed to be checked by the calling function if needed
            log_debug('to scale a value the number should not be empty');
        } elseif (is_null($this->get_user()->id)) {
            $msg->add_warning_with_vars(msg_id::SCALING_USER_MISSING, [msg_id::VAR_VALUE => $this->dsp_id()]);
        } elseif ($this->phrase_list()->is_empty()) {
            $msg->add_warning_with_vars(msg_id::SCALING_PHRASES_MISSING, [msg_id::VAR_VALUE => $this->dsp_id()]);
        } elseif ($this->phrase_list()->has_scaling()) {
            $scale_wrd_lst = $this->phrase_list()->scaling_lst();
            if (count($scale_wrd_lst->lst()) > 1) {
                $msg->add_finding_with_vars(msg_id::SCALING_WORDS_AMBIGUOUS, [msg_id::VAR_NAME_LIST => $scale_wrd_lst->dsp_name()]);
            } else {
                $scale_wrd = $scale_wrd_lst->lst()[0];
                $frm = $this->scale_formula_of($scale_wrd, $dto, $msg);
                if ($frm == null) {
                    $msg->add_finding_with_vars(msg_id::SCALING_FORMULA_MISSING, [msg_id::VAR_WORD_NAME => $scale_wrd->name()]);
                } else {
                    // test if it is a valid scale formula
                    // which means that the result part must contain exactly one word of type scaling
                    $exp = new expression($frm);
                    // only the reference text, because the scaling needs the ids and not the user text, whose
                    // conversion would read a term of the formula that the data object does not contain
                    $exp->set_ref_and_user_text($frm->ref_text, null);
                    $res_ids = $exp->phr_id_lst($exp->res_part($msg));
                    $res_scale_lst = $dto->phrase_list()->filter_by_ids($res_ids)->wrd_lst_all($msg)->scaling_lst();
                    if (count($res_scale_lst->lst()) != 1) {
                        $msg->add(msg_id::SCALING_FORMULA_RESULT_INVALID, [msg_id::VAR_FORMULA_NAME => $frm->name()]);
                    } else {
                        // replace the scaling word in the formula with the value and calculate the result
                        $lib = new library();
                        $r_part = $lib->str_right_of($frm->ref_text, chars::CHAR_CALC);
                        $wrd_symbol = chars::WORD_START . $scale_wrd->id() . chars::WORD_END;
                        $r_part = str_replace($wrd_symbol, $this->get_value(), $r_part);
                        // TODO Prio 2 separate time from value words
                        $calc = new calc_internal();
                        $result = $calc->parse($r_part, $msg);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * get the formula from the given data object that scales this value to one
     * which means the formula where the source part uses the given scaling word
     *
     * @param phrase $scale_wrd the scaling word of this value e.g. "million"
     * @param data_object $dto cache with the scaling formulas
     * @return formula|null the formula to scale values of the scaling word to one or null if no formula is found
     */
    private function scale_formula_of(phrase $scale_wrd, data_object $dto, user_message $msg): ?formula
    {
        $frm_found = null;
        foreach ($dto->formula_list()->lst() as $frm) {
            if ($frm_found == null and $frm->ref_text != null and $frm->ref_text != '') {
                $exp = new expression($frm);
                // only the reference text like in scale_calc, because only the ids of the source part are compared
                $exp->set_ref_and_user_text($frm->ref_text, null);
                $r_ids = $exp->phr_id_lst($exp->r_part($msg));
                if (in_array($scale_wrd->id(), $r_ids->lst ?? [])) {
                    $frm_found = $frm;
                }
            }
        }
        return $frm_found;
    }


    /*
     * im- and export
     */

    /**
     * import a value from an external object
     * TODO Prio 2 import the description and save it in the group description
     *
     * @param array $in_ex_json an array with the data of the json object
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
        $this->import_mapper($in_ex_json, $msg, $dto);

        if ($db_con->is_open()) {
            $do_save = true;
        } else {
            $do_save = false;
        }


        // save the value in the database
        if ($do_save) {
            if ($msg->is_ok()) {
                $this->save($msg);
            }
        }


        return $msg->is_ok();
    }

    /**
     * import a simple value with just one related phrase
     *
     * @param string $phr_name the phrase name of the number value to add
     * @param float $value the numeric value that should be linked to the phrase
     * @param object|null $test_obj if not null the unit test object to get a dummy seq id
     * @return user_message the status of the import and if needed the error messages that should be shown to the user
     */
    function import_phrase_value(string $phr_name, float $value, ?object $test_obj = null): user_message
    {
        $msg = new user_message(); // a per value message, because the import counts ok and failed separately
        log_debug();

        if ($test_obj) {
            $do_save = false;
        } else {
            $do_save = true;
        }

        $get_ownership = false;
        $phr_lst = new phrase_list($this->get_user());
        $phr = new phrase($this->get_user());
        if ($do_save) {
            $phr->get_or_add($phr_name, $msg);
        } else {
            $phr->set_name($phr_name);
        }

        if ($msg->is_ok()) {
            $phr_lst->add($phr);
            $phr_grp = $phr_lst->get_grp_id($msg, $do_save);
            $this->set_grp($phr_grp);
            $this->set_value($value);

            // save the value in the database
            if ($do_save) {
                $this->save($msg);
            }
        }

        return $msg;
    }

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        // add the source name; load_by_grp above sets only the source id, so load the
        // source object first to get its name for the export (matching the import format)
        if ($do_load) {
            $this->load_source($msg);
        }
        if ($this->source != null) {
            $vars[json_fields::SOURCE_NAME] = $this->source->name();
        }
        if (!$this->has_hidden_texts()) {
            // the name that a user has given to the group, never the name generated from the phrases (see import_mapper)
            if ($this->grp()->name_given() != '') {
                $vars[json_fields::NAME] = $this->grp()->name_given();
            }
            // the description of the group, which the import sets from the value description (see import_mapper)
            if ($this->grp()->has_description()) {
                $vars[json_fields::DESCRIPTION] = $this->get_description();
            }
            // ... and its texts in other languages
            $trl_json = $this->grp()->export_translations($msg, $exp_typ, $do_load);
            if ($trl_json != []) {
                $vars[json_fields::TRANSLATIONS] = $trl_json;
            }
        }

        return $vars;
    }

    /**
     * set the value object vars based on an api json array
     * similar to import_obj but using the database id instead of the names
     * the other side of the api_obj function
     *
     * @param array $api_json the api array
     * @return user_message false if a value could not be set
     */
    function save_from_api_msg(array $api_json, user_message $msg, bool $do_save = true): user_message
    {
        global $sys;

        log_debug();

        $lib = new library();

        if (array_key_exists(json_fields::WORDS, $api_json)) {
            $grp = new group($this->get_user());
            $msg->merge($grp->save_from_api_msg($api_json[json_fields::WORDS], $do_save));
            if ($msg->is_ok()) {
                $this->set_grp($grp);
            }
        }

        if (array_key_exists(json_fields::TIMESTAMP, $api_json)) {
            if (strtotime($api_json[json_fields::TIMESTAMP])) {
                $this->time_stamp = $lib->get_datetime($api_json[json_fields::TIMESTAMP], $this->dsp_id(), 'JSON import');
            } else {
                $msg->add(msg_id::CANNOT_ADD_TIMESTAMP, [
                    msg_id::VAR_VALUE => $api_json[json_fields::TIMESTAMP],
                    msg_id::VAR_ID => $this->dsp_id()
                ]);
            }
        }

        if (array_key_exists(json_fields::NUMBER, $api_json)) {
            if (is_numeric($api_json[json_fields::NUMBER])) {
                $this->set_value($api_json[json_fields::NUMBER]);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC, [
                    msg_id::VAR_GROUP => $this->grp()->dsp_id(),
                    msg_id::VAR_VALUE => $api_json[json_fields::NUMBER]
                ]);
            }
        }

        if (array_key_exists(json_fields::SHARE, $api_json)) {
            $this->set_share_id($sys->typ_lst->shr_typ->id($api_json[json_fields::SHARE]));
        }

        if (array_key_exists(json_fields::PROTECTION, $api_json)) {
            $this->set_protection_id($sys->typ_lst->ptc_typ->id($api_json[json_fields::PROTECTION]));
            if ($api_json[json_fields::PROTECTION] <> protect_type_shared::NO_PROTECT) {
                $get_ownership = true;
            }
        }

        if (array_key_exists(json_fields::SOURCE_NAME, $api_json)) {
            $src = new source($this->get_user());
            $src->set_name($api_json[json_fields::SOURCE_NAME]);
            if ($msg->is_ok() and $do_save) {
                $src->load_by_name($api_json[json_fields::SOURCE_NAME], $msg);
                if ($src->id() == 0) {
                    $src->save($msg);
                }
            }
            $this->source = $src;
        }

        if ($msg->is_ok() and $do_save) {
            $this->save($msg);
        }

        return $msg;
    }

    /**
     * set the all model vars based on a json key value pair that are not a database id
     * used for the import_obj and save_from_api_msg function
     *
     * @param string $key the json key
     * @param string|array $value the value from the json message or an array of sub json
     * @param user_message $msg the user message object to remember the message that should be shown to the user
     * @param bool $do_save false only for unit tests
     * @return user_message the enriched user message
     */
    private function set_fields_from_json(
        string       $key,
        string|array $value,
        user_message $msg,
        bool         $do_save = true): user_message
    {
        global $sys;
        $lib = new library();

        if ($key == json_fields::TIMESTAMP) {
            if (strtotime($value)) {
                $this->time_stamp = $lib->get_datetime($value, $this->dsp_id(), 'JSON import');
            } else {
                $msg->add(msg_id::CANNOT_ADD_TIMESTAMP,
                    [msg_id::VAR_VALUE => $value, msg_id::VAR_ID => $this->dsp_id()]
                );
            }
        }

        if ($key == json_fields::NUMBER) {
            if (is_numeric($value)) {
                $this->set_value($value);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC, [
                    msg_id::VAR_GROUP => $this->grp()->dsp_id(),
                    msg_id::VAR_VALUE => $value
                ]);
            }
        }

        if ($key == json_fields::SHARE) {
            $this->set_share_id($sys->typ_lst->shr_typ->id($value));
        }

        if ($key == json_fields::PROTECTION) {
            $this->set_protection_id($sys->typ_lst->ptc_typ->id($value));
            if ($value <> protect_type_shared::NO_PROTECT) {
                $get_ownership = true;
            }
        }

        if ($key == json_fields::SOURCE_NAME) {
            $src = new source($this->get_user());
            $src->set_name($value);
            if ($msg->is_ok() and $do_save) {
                $src->load_by_name($value, $msg);
                if ($src->id() == 0) {
                    $src->save($msg);
                }
            }
            $this->source = $src;
        }

        return $msg;
    }


    /*
     *  get functions that return other linked objects
     */

    /**
     * create and return the figure object for the value
     */
    function figure(): figure
    {
        return new figure($this);
    }

    /**
     * convert a user entry for a value to a useful database number
     * e.g. remove leading spaces and tabulators
     * if the value contains a single quote "'" the function asks once if to use it as a comma or a thousand operator
     * once the user has given an answer it saves the answer in the database and uses it for the next values
     * if the type of the value differs the user should be asked again
     */
    function convert(): string
    {
        log_debug('value->convert (' . $this->usr_value . ',u' . $this->get_user()->id . ')');
        $result = $this->usr_value;
        $result = str_replace(" ", "", $result);
        $result = str_replace("'", "", $result);
        //$result = str_replace(".", "", $result);
        $this->set_value(floatval($result));
        return $result;
    }


    /*
     * Select functions
     */

    /**
     * the stored results that are calculated of this value: those whose source group has all phrases of this value
     * e.g. the holding value of LISP for the stock price of LISP (result_list::load_depending)
     *
     * @param formula_cache $frm_cac the formulas and their results read once per value update job
     * @param user_message $msg to report a problem of the load
     * @return result_list the results that a change of this value recalculates first (job::exe_val_upd)
     */
    function res_lst_depending(formula_cache $frm_cac, user_message $msg): result_list
    {
        $this->load_phrases($msg);
        $res_lst = new result_list($this->get_user());
        $res_lst->load_depending($this->grp()->phrase_list(), false, $frm_cac, $msg);
        return $res_lst;
    }

    /**
     * calculate again the chain of results that depend on this value e.g. the stock price of LISP gives the holding
     * value, the unit value and the walk results of LISP and of the follower rows; each result once and after the
     * results that it uses (result_list::load_chain), because e.g. the deviation of LISP reads the unit value and the
     * split count, which the chain reaches by paths of a different length; the standard results only if the change
     * is one of the standard value, so that the job of a user value never changes the results of the other users
     *
     * @param user_message $msg to report why a result cannot be calculated again
     * @return bool true if the standard results may have changed, false if only the results of the user
     */
    function update_depending(user_message $msg): bool
    {
        // the change of a user who can change the value is saved in the standard row (sandbox_multi::save_changes)
        $std_changed = $this->can_change();
        // what the job does not change is read once for all results of the chain
        $frm_cac = new formula_cache($this->get_user());
        $chain = new result_list($this->get_user());
        $chain->load_chain($this, $frm_cac, $msg);
        foreach ($chain->lst() as $res) {
            // a message per result, because an expression has no operands if the message has already an error
            $res_msg = $msg->clone_reset();
            $res->update($std_changed, $frm_cac, $res_msg);
            $msg->merge($res_msg);
            $frm_cac->set_calculated($res);
        }
        return $std_changed;
    }


    /*

    Save functions

    changer      - true if another user is using this record (value in this case)
    can_change   - true if the actual user is allowed to change the record
    log_add      - set the log object for adding a new record
    log_upd      - set the log object for changing this record
    log_del      - set the log object for excluding this record
    need_usr_cfg - true if at least one field differs between the standard record and the user-specific record
    has_usr_cfg  - true if a record for user-specific setting exists
    add_usr_cfg  - to create a record for user-specific settings
    del_usr_cfg  - to delete the record for user-specific settings, because it is not needed any more

    Default steps to save a value
    1. if the id is not set
    2. get the word and triple ids
    3. get or create a word group for the word and triple combination
    4. get the time (period) or time stamp
    5. check if a value for the word group and time already exist
    6. if not, create the value
    7.

    cases for user
    1) user A creates a value -> he can change it
    2) user B changes the value -> the change is saved only for this user
    3a) user A changes the original value -> the change is saved in the original record -> user is still the owner
    3b) user A changes the original value to the same value as b -> the user-specific record is removed -> user is still the owner
    3c) user B changes the value -> the user-specific record is updated
    3d) user B changes the value to the same value as a -> the user-specific record is removed
    3e) user A excludes the value -> b gets the owner and a user-specific exclusion for A is created

     * @param user_message $msg to enrich with problems and suggested solutions
    */

    function used(user_message $msg): bool
    {
        return !$this->not_used($msg);
    }

    /**
     * true if no one has used this value
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function not_used(user_message $msg): bool
    {
        log_debug('value->not_used (' . $this->id() . ')');
        $result = true;

        // to review: maybe replace by a database foreign key check
        return $this->not_changed($msg);
    }

    /**
     * true if no other user has modified the value
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function not_changed(user_message $msg): bool
    {
        log_debug('value->not_changed id ' . $this->id() . ' by someone else than the owner (' . $this->owner_id() . ')');

        global $db_con;
        $result = true;

        $lib = new library();
        if (!$this->is_id_set()) {
            log_err('The id must be set to check if the formula has been changed');
        } else {
            $qp = $this->not_changed_sql($db_con->sql_creator());
            $db_row = $db_con->get1($qp, $msg);
            // after a failed read the object may be used
            if ($db_row === false or ($db_row[user_db::FLD_ID] ?? 0) > 0) {
                $result = false;
            }
        }
        log_debug('value->not_changed for ' . $this->id() . ' is ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * TODO Prio 2 switch to sql creator
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     *                 to check if the value has been changed
     */
    function not_changed_sql(sql_creator $sc): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add($this->value_type());
        $sc->set_class($this::class, $sc_par_lst);
        $ext = $this->table_extension();
        return $sc->load_sql_not_changed_multi($this->id(), $this->owner_id(), $this->id_field(), $ext, $sc_par_lst);
    }

    /**
     * search for the median (not average) value
     */
    function get_std()
    {
    }

    /**
     * this value object is defined as the standard value
     */
    function set_std()
    {
        // if a user has been using the standard value utils now, just create a message, that the standard value has been changes and offer him to use the old standard value also in the future
        // delete all user values that are matching the new standard
        // save the new standard value in the database
    }

    /**
     * true if the loaded value is not user-specific
     * TODO Prio 2 check the difference between is_std and can_change
     */
    function is_std(): bool
    {
        $result = false;
        $lib = new library();
        if ($this->owner_id() == $this->get_user()->id or $this->owner_id() <= 0) {
            $result = true;
        }

        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * true if a record for a user-specific configuration already exists in the database
     * TODO Prio 2 for the user config it is relevant which user has the user config
     *      so the target user id must be added (or not?)
     */
    function has_usr_cfg(): bool
    {
        $has_cfg = false;
        if ($this->usr_cfg_id > 0) {
            $has_cfg = true;
        }
        return $has_cfg;
    }

    /**
     * create a database record to save a user-specific value
     * @param user_message $msg to collect the problem and suggested solutions
     */
    protected function add_usr_cfg(user_message $msg, string $class = self::class): bool
    {
        global $db_con;

        if (!$this->has_usr_cfg()) {
            log_debug('value->add_usr_cfg for "' . $this->id() . ' und user ' . $this->get_user()->name);

            // check again if there ist not yet a record
            $qp = $this->load_sql_user_changes($db_con->sql_creator());
            $db_con->usr_id = $this->get_user()->id;
            $db_row = $db_con->get1($qp, $msg);
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                $this->usr_cfg_id = $this->get_user()->id;
            }
            if (!$this->has_usr_cfg()) {
                // create an entry in the user sandbox
                $ext = $this->table_extension();
                $db_con->set_class($class, true, $ext);
                $qp = $this->sql_insert($db_con->sql_creator(), $msg, new sql_type_list([sql_type::USER]));
                $db_con->insert($qp, 'add user-specific value', $msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * set the log entry parameters for a value update
     * @return change_value actually a child object (prime, norm or big) with the parameters for this change
     */
    function log_upd(user_message $msg): change_value
    {
        log_debug('value->log_upd "' . $this->dsp_id());
        if ($this->is_text()) {
            if ($this->is_prime()) {
                $log = new change_values_text_prime($this->get_user());
            } elseif ($this->is_big()) {
                $log = new change_values_text_big($this->get_user());
            } else {
                $log = new change_values_text_norm($this->get_user());
            }
        } elseif ($this->is_time()) {
            if ($this->is_prime()) {
                $log = new change_values_time_prime($this->get_user());
            } elseif ($this->is_big()) {
                $log = new change_values_time_big($this->get_user());
            } else {
                $log = new change_values_time_norm($this->get_user());
            }
        } elseif ($this->is_geo()) {
            if ($this->is_prime()) {
                $log = new change_values_geo_prime($this->get_user());
            } elseif ($this->is_big()) {
                $log = new change_values_geo_big($this->get_user());
            } else {
                $log = new change_values_geo_norm($this->get_user());
            }
        } else {
            if ($this->is_prime()) {
                $log = new change_values_prime($this->get_user());
            } elseif ($this->is_big()) {
                $log = new change_values_big($this->get_user());
            } else {
                $log = new change_values_norm($this->get_user());
            }
        }
        $log->set_action(change_actions::UPDATE, $msg);
        if ($this->can_change()) {
            $log->set_table(change_tables::VALUE, $msg);
        } else {
            $log->set_table(change_tables::VALUE_USR, $msg);
        }
        // the log names the row by the same group id as the write (see sandbox_value::grp_key_id)
        $log->group_id = $this->grp_key_id();

        return $log;
    }

    /**
     * set the log entry parameters for value parameter updates
     * @param user_message $msg to report a change log entry that cannot be written
     * @return change actually a child object (prime, norm or big) with the parameters for this change
     */
    function log_update_parameter(user_message $msg): change
    {
        log_debug();
        if ($this->is_prime()) {
            $log = new change($this->get_user());
        } elseif ($this->is_big()) {
            $log = new changes_big($this->get_user());
        } else {
            $log = new changes_norm($this->get_user());
        }
        $log->set_action(change_actions::UPDATE, $msg);
        if ($this->can_change()) {
            $log->set_table(change_tables::VALUE, $msg);
        } else {
            $log->set_table(change_tables::VALUE_USR, $msg);
        }
        // the log names the row by the same group id as the write (see sandbox_value::grp_key_id)
        $log->row_id = $this->grp_key_id();

        return $log;
    }

    /*
    // set the log entry parameter to delete a value
    function log_del($db_type) {
    zu_debug('value->log_del "'.$this->id.'" for user '.$this->get_user()->name);
    $log = New user_log_named;
    $log->usr       = $this->get_user();
    $log->action    = user_log::ACTION_DELETE;
    $log->table     = $db_type;
    $log->field     = 'numeric_value';
    $log->old_value = $this->number;
    $log->new_value = null;
    $log->row_id    = $this->id();
    $log->add();

    return $log;
    }
    */

    /*
    // set the parameter for the log entry to link a word to value
    function log_add_link($wrd_id) {
    zu_debug('value->log_add_link word "'.$wrd_id.'" to value '.$this->id());
    $log = New user_log_link;
    $log->usr       = $this->get_user();
    $log->action    = user_log::ACTION_ADD;
    $log->new_from  = $this->id();
    $log->new_to    = $wrd_id;
    $log->row_id    = $this->id();
    $log->link_text = 'word';
    $log->add($msg);

    return $log;
    }

    // set the parameter for the log entry to unlink a word to value
    function log_del_link($wrd_id) {
    zu_debug('value->log_del_link word "'.$wrd_id.'" from value '.$this->id());
    $log = New user_log_link;
    $log->usr       = $this->get_user();
    $log->action    = user_log::ACTION_DELETE;
    $log->old_from  = $this->id();
    $log->old_to    = $wrd_id;
    $log->row_id    = $this->id();
    $log->link_text = 'word';
    $log->add($msg);

    return $log;
    }

    // link an additional phrase the value
    function add_wrd($phr_id) {
    zu_debug("value->add_wrd add ".$phr_id." to ".$this->name().",t for user ".$this->get_user()->name.".");
    $result = false;

    if ($this->can_change()) {
      // log the insert attempt first
      $log = $this->log_add_link($phr_id);
      if ($log->id() > 0) {
        // insert the link
        $db_con = new mysql;
        $db_con->usr_id = $this->get_user()->id();
        $val_wrd_id = $db_con->insert(array("group_id","phrase_id"), array($this->id(),$phr_id));
        if ($val_wrd_id > 0) {
          // get the link id, but updating the reference in the log should not be done, because the row id should be the ref to the original value
          // TODO Prio 2 call the word group creation
        }
      }
    } else {
      // add the link only for this user
    }
    return $result;
    }

    // unlink a phrase from the value
    function del_wrd($wrd) {
    zu_debug('value->del_wrd from id '.$this->id.' the phrase "'.$wrd->name.'" by user '.$this->get_user()->name);
    $result = '';

    if ($this->can_change()) {
      // log the delete attempt first
      $log = $this->log_del_link($wrd->id());
      if ($log->id() > 0) {
        // remove the link
        $db_con = new mysql;
        $db_con->usr_id = $this->get_user()->id();
        $result = $db_con->delete(array("group_id","phrase_id"), array($this->id(),$wrd->id()));
        //$result = str_replace ('1','',$result);
      }
    } else {
      // add the link only for this user
    }
    return $result;
    }
    */

    /**
     * @param value_base|null $db_rec the value as the user has seen it before the save, null for a new value
     * @return bool true if the results that use the value must be calculated again after the save
     */
    function is_recalc_needed(?value_base $db_rec): bool
    {
        $result = false;
        if ($this->recalc_on_save) {
            $result = ($db_rec === null or $db_rec->get_value() != $this->get_value());
        }
        return $result;
    }

    /**
     * @param bool $deleted true if the delete or exclude of the value has been done
     * @param sql_type_list $sc_par_lst with sql_type::NO_USER_SANDBOX if the value is deleted together with a phrase of
     *                                  its group, whose results are removed with the phrase
     * @return bool true if the results that have used the value must be calculated again without it
     */
    function is_recalc_needed_after_del(bool $deleted, sql_type_list $sc_par_lst): bool
    {
        return ($deleted and $this->is_id_set() and !$sc_par_lst->no_user_sandbox());
    }

    /**
     * @param value_base $std_rec the standard row of this value with its owner
     * @return user the owner of the standard row, whose value update job calculates the standard results again
     *              (sandbox_multi::can_change), or the requesting user for a standard row without owner, which every
     *              user can change
     */
    function standard_job_user(value_base $std_rec): user
    {
        $result = $this->get_user();
        if ($std_rec->owner_id() > 0) {
            // only the id, because the job saves only the id of its user and the job runner loads the user
            $result = new user();
            $result->id = $std_rec->owner_id();
        }
        return $result;
    }

    /**
     * request the job of the job runner that calculates again the results that use this value, as the user who has
     * saved it, so that the change of a user value changes only the results of this user (update_depending)
     * the time of the last update is written by the save itself
     *
     * @param user_message $msg to report why the job cannot be requested
     * @param user|null $job_usr the user whose results the job calculates, e.g. the owner of the standard row for the
     *                           standard results (standard_job_user), null for the user of this value
     * @return bool true if the job has been saved
     */
    function save_field_trigger_update(user_message $msg, ?user $job_usr = null): bool
    {
        $usr = $this->get_user();
        if ($this->is_id_set()) {
            $job = new job($job_usr ?? $usr);
            // the type is set with the permission of the requesting user
            $job->set_type(job_types::VALUE_UPDATE, $usr);
            $job->row_id = $this->id();
            $job->save($msg);
        } else {
            log_err_msg('initiating of value update job failed, because the value ' . $this->dsp_id()
                . ' has no id', $msg);
        }
        return $msg->is_ok();
    }

    /**
     * set to row id for the log
     * @param change_value|change_log $log
     * @return void
     */
    function save_set_log_id(change_value|change_log $log): void
    {
        $id = $this->id();
        if (is_string($id)) {
            $log->group_id = $id;
        } else {
            $log->row_id = $id;
        }
    }

    /**
     * add a new value
     * @param user_message $msg with status ok
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        log_debug();

        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $msg, new sql_type_list([sql_type::LOG]));
        $db_con->insert($qp, 'add and log ' . $this->dsp_id(), $msg, new sql_message(), false, true);

        return $msg->is_ok();
    }

    /**
     * insert or update a value in the database or save a user-specific number
     * similar to sandbox->save but does not return the id because the id is predefined by the group id
     *
     * @param user_message $msg in case of a problem, the message that should be shown to the user
     * @return bool true if everything has been fine
     */
    function save(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        // a value is user data, so a user without login may only change it if this pod permits it
        if ($this->change_blocked($msg)) {
            return false;
        }
        if ($this->is_pod_setting_denied($msg)) {
            $msg->add_id(msg_id::CONFIG_SYSTEM_ADMIN_ONLY);
        } elseif ($this->is_empty_text()) {
            $msg->add_id(msg_id::VALUE_TEXT_EMPTY);
        } elseif ($this->set_default) {
            // an admin changes the value for all users without an own overwrite and not the own overwrite
            $this->save_as_default($msg);
        } else {
            $this->save_for_user($msg);
        }
        return $msg->is_ok();
    }

    /**
     * @return bool true for a text value without text (see value_text), false for every other value
     */
    function is_empty_text(): bool
    {
        return false;
    }

    /**
     * check that each phrase of a new value is a word or triple of the database, because the
     * database has no foreign key on the phrases of a value; e.g. a url with the fixed snapshot id
     * of a test word would else add a number that each later page shows with a phrase without name
     * a phrase is reloaded even if it has a name, because a form sends the name next to the id
     * called where a new value is added from the phrase ids of the url (db_object::add_via_api) and
     * not by save, because loading and saving are separated
     *
     * @param user_message $msg to report the phrase that is not in the database
     * @return bool true if all phrases of the value can be loaded from the database
     */
    function phrases_in_db(user_message $msg): bool
    {
        $ids = $this->ids();
        $db_phr_lst = new phrase_list($this->get_user());
        $db_phr_lst->load_names_by_ids(new phr_ids($ids), $msg);
        $missing = false;
        $names = [];
        foreach ($ids as $id) {
            $phr = $db_phr_lst->get($id);
            if ($phr == null or $phr->name() == '') {
                $missing = true;
            } else {
                $names[] = $phr->name();
            }
        }
        if ($missing) {
            // the ids are never shown to the user, so the message names the phrases that are found
            $val_name = implode(', ', $names);
            // and if no phrase is found the name that the user has given to the value or its number
            if ($val_name == '') {
                $val_name = $this->grp()->name_given();
            }
            $val = $this->get_value();
            if ($val_name == '' and is_scalar($val)) {
                $val_name = (string)$val;
            }
            $msg->add(msg_id::VALUE_PHRASE_NOT_FOUND, [msg_id::VAR_NAME => $val_name]);
        }
        return !$missing;
    }

    /**
     * a setting of the pod below "system configuration > system" in config.yaml can only be changed by an
     * admin or the system user e.g. when importing config.yaml; the settings below "user" and "select"
     * can be changed by each logged-in user as the own overwrite
     *
     * @param user_message $msg to report why the phrases of the value could not be loaded
     * @return bool true if the user of this value is not allowed to change it, because it is a pod setting
     */
    function is_pod_setting_denied(user_message $msg): bool
    {
        $usr = $this->get_user();
        $result = false;
        if (!$usr->is_admin() and !$usr->is_system()) {
            $names = $this->phr_names();
            $result = (array_diff(triples::CONFIG_SYSTEM_PATH, $names) == []);
            // always check the database phrases when the id is set so caller-supplied phrase names
            // cannot bypass the system-setting check for a protected group id
            if (!$result and $this->is_id_set()) {
                $chk = $this->clone_all();
                // use the original names, because the user may have renamed a phrase for himself
                $sys_usr = user::system();
                $chk->set_user($sys_usr);
                $chk->grp()->set_user($sys_usr);
                $chk->load_phrases($msg, true);
                $db_names = $chk->phr_names();
                if ($db_names != []) {
                    $result = (array_diff(triples::CONFIG_SYSTEM_PATH, $db_names) == []);
                }
            }
        }
        return $result;
    }

    /**
     * insert the value or update it as the standard value of the owner or as the overwrite of the user
     *
     * @param user_message $msg in case of a problem, the message that should be shown to the user
     * @return bool true if everything has been fine
     */
    private function save_for_user(user_message $msg): bool
    {
        global $db_con;
        global $mtr;

        // init
        $msg_reload = $mtr->txt(msg_id::RELOAD);
        $msg_fail = $mtr->txt(msg_id::FAILED);
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        // the value as the user has seen it before the save, null for a new value
        $db_rec = null;

        // check if a new value is supposed to be added or updated
        // TODO Prio 2 combine this db call with the add or update to one SQL sequence with one commit at the end
        if (!$this->is_saved()) {
            log_debug('check if a value ' . $this->dsp_id() . ' is already in the database');
            // check if a value for these phrases is already in the database
            $db_chk = $this->clone_all();
            $db_chk->reset();
            $db_chk->set_user($this->get_user());
            $db_chk->load_by_id($this->grp()->id(), $msg);
            if ($db_chk->is_saved()) {
                $this->set_last_update($db_chk->last_update());
            }
        }

        // create a new object if nothing similar has been found
        if ($msg->is_ok()) {
            if (!$this->is_saved()) {

                // make sure that only an admin user sets the admin protection also on a new value
                $this->check_protection_change(null, $msg);
                log_debug('add ' . $this->dsp_id());
                // the phrases of a new value from ids are checked before the save (see phrases_in_db)
                $this->add($msg);
            } else {
                log_debug('update id ' . $this->id() . ' to save "' . $this->get_value() . '" for user ' . $this->get_user()->id());
                // update a value

                // read the database value to be able to check if something has been changed
                // done first, because it needs to be done for user and general values
                $db_rec = $this->clone_all();
                $db_rec->reset();
                $db_rec->set_user($this->get_user());
                // TODO Prio 2 for the user sandbox load by phrase group id and source because one user can say, that one value has different number from different sources
                $db_rec->load_by_id($this->grp()->id(), $msg);
                if ($db_rec->id() != $this->id()) {
                    $msg->add_message_text($msg_reload . ' ' . $class_name . ' ' . $this->dsp_id() . ' ' . $msg_fail);
                }
                log_debug("old database value loaded (" . $db_rec->get_value() . ") with group " . $db_rec->grp()->id() . ".");

                // load the common object
                $std_rec = $this->clone_all();
                $std_rec->reset();
                $std_rec->set_user($this->get_user()); // user must also be set to allow to take the ownership
                $std_msg = $msg->clone_reset();
                // without the standard row the decision would compare with an empty value
                if (!$std_rec->load_standard($this->id(), $std_msg)) {
                    $msg->merge($std_msg);
                }
                log_debug("standard value settings loaded (" . $std_rec->get_value() . ")");

                // for a correct user value detection (function can_change) set the owner even if the value has not been loaded before the save
                if ($msg->is_ok()) {
                    log_debug('standard loaded');

                    if ($this->owner_id() <= 0) {
                        $this->set_owner_id($std_rec->owner_id());
                    }
                }

                // the private value of the owner must not get into the change log of the user as the old value
                // and an own number that is the same must be saved, because the user does not see the other
                if ($msg->is_ok() and !$std_rec->is_readable_by($this->get_user())) {
                    $db_rec->reduce_to_readable($this->get_user(), $msg);
                    $std_rec->reduce_to_readable(null, $msg);
                    // only the owner can make the value public
                    if ($this->is_readable_by(null)) {
                        $this->set_share_id(null);
                    }
                }

                // if a problem has appeared up to here, don't try to save the values
                // the problem is shown to the user by the calling interactive script
                if ($msg->is_ok()) {
                    // make sure that only an admin user reduces or raises the protection level
                    $this->check_protection_change($db_rec, $msg);
                    // the standard row if the user is the owner and no other user has adjusted the value, else the user row
                    $this->save_changes($db_con, $db_rec, $std_rec, $msg);
                } else {
                    log_warning('value ' . $this->dsp_id() . ' not saved');
                }

            }

            // the texts given by the user are written to the group row, the name generated from the phrases never
            if ($msg->is_ok() and $this->grp()->has_texts()) {
                $this->grp()->save($msg);
            }

            if ($msg->is_ok() and $this->is_recalc_needed($db_rec)) {
                $this->save_field_trigger_update($msg);
            }

            if (!$msg->is_ok()) {
                log_err_msg($msg->text(), $msg);
            }
        }

        return $msg->is_ok();
    }

    /**
     * save the number as the standard value that every user without an own overwrite gets, e.g. the setting
     * of an admin for the whole pod; the owner of the standard row stays, so that e.g. a later import of
     * config.yaml by the system user still changes the standard row, and the own overwrite of the admin is
     * removed, so that the admin sees the new standard value
     *
     * @param user_message $msg to report that the user is no admin or why the save has failed
     * @return bool true if the standard value has been saved
     */
    function save_as_default(user_message $msg): bool
    {
        global $db_con;
        if (!$this->get_user()->is_admin()) {
            // without a name, because the dsp_id is technical and the user knows which value has been saved
            $msg->add_id(msg_id::VALUE_SET_DEFAULT_DENIED);
        } else {
            $std_rec = $this->clone_all();
            $std_rec->reset();
            $std_rec->set_user($this->get_user());
            $std_rec->load_standard($this->id(), $msg);
            // only the number of the standard row changes, so that no other field of the request overwrites it
            $new_std = $std_rec->clone_all();
            $new_std->set_value($this->get_value());
            $qp = $new_std->sql_update($db_con->sql_creator(), $std_rec, $msg, new sql_type_list([sql_type::LOG]));
            if ($msg->is_ok() and $qp != null) {
                $db_con->update($qp, 'update and log the default of ' . $this->dsp_id(), $msg);
            }
            $this->del_own_overwrite($msg);
            // the job of the owner, because a job of the admin would change only the results of the admin
            if ($msg->is_ok() and $this->is_recalc_needed($std_rec)) {
                $this->save_field_trigger_update($msg, $this->standard_job_user($std_rec));
            }
        }
        return $msg->is_ok();
    }

    /**
     * @param user_message $msg to report why the own overwrite could not be removed
     * @return void the own overwrite of the user of this value is removed with its change log, if there is one
     */
    private function del_own_overwrite(user_message $msg): void
    {
        if ($msg->is_ok()) {
            $db_rec = $this->clone_all();
            $db_rec->reset();
            $db_rec->set_user($this->get_user());
            $db_rec->load_by_id($this->id(), $msg);
            if ($db_rec->has_usr_cfg()) {
                $db_rec->del_usr_cfg($msg);
                // the own results of the user used the removed number until now
                if ($msg->is_ok() and $this->is_recalc_needed($db_rec)) {
                    $this->save_field_trigger_update($msg);
                }
            }
        }
    }

    /**
     * delete a value, but only if the requesting user is permitted to change data in this pod
     * so a user without login is refused here as well as in save (see sandbox_multi::change_blocked)
     *
     * @param user_message $msg the user who has requested the deletion and to collect the reject reason
     * @param bool $must_exist true if the value is expected to still exist in the database
     * @param sql_type_list $sc_par_lst with sql_type::NO_USER_SANDBOX if the value must never be
     *                                  excluded for one user e.g. because a phrase of its group
     *                                  is deleted (see word::del_links)
     * @return bool true if the value has been deleted or excluded
     */
    function del(
        user_message  $msg,
        bool          $must_exist = true,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        if ($this->change_blocked($msg)) {
            return false;
        }
        $result = parent::del($msg, $must_exist, $sc_par_lst);
        // the results that have used the value are calculated again without it (job::value_removed);
        // a job that cannot be requested is reported on $msg, but the value is deleted anyway
        if ($this->is_recalc_needed_after_del($result, $sc_par_lst)) {
            $this->save_field_trigger_update($msg);
        }
        return $result;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of database fields that might be used to create a sql insert or update statement
     *
     * @return array list of the database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        $fields = parent::db_fields_all();
        if (!$sc_par_lst->is_standard()) {
            $fields[] = source_fields::FLD_ID;
            $fields = array_merge($fields, $this->db_fields_all_sandbox());
        }
        return $fields;
    }

    /**
     * get a list of database field names, values and types that have been updated
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_multi|sandbox_value|value_base $sbx the same value sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox_multi|sandbox_value|value_base $sbx,
        user_message                           $msg,
        sql_type_list                          $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;
        $sc = new sql_creator();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($sbx, $msg, $sc_par_lst);
        $sbx_lst = $this->db_changed_sandbox_list($sbx, $sc_par_lst);

        // in the user table the source is part of the index to allow several sources for the same value
        // so a source change (including a source-only change of an existing value) must be written too,
        // but a user row that already matches gets no source either, because the source alone is no
        // change and an update of only the key fields is not a valid sql
        $changed = !($lst->is_empty_except_internal_fields() and $sbx_lst->is_empty_except_internal_fields());
        if ($sbx->source_id() !== $this->source_id() or ($sc_par_lst->is_usr_tbl() and $changed)) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . source_fields::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . source_fields::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                source_fields::FLD_ID,
                $this->source?->name(),
                sql_field_type::TEXT,
                $sbx->source?->name(),
                source_fields::FLD_NAME,
                // null and not zero, because a removed source is saved as unset and no source has the id zero
                $this->has_source() ? $this->source_id() : null,
                $sbx->source?->id(),
                sql_field_type::INT
            );
        }
        return $lst->merge($sbx_lst);
    }

}