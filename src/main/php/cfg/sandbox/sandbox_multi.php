<?php

/*

    model/sandbox/sandbox_multi.php - the superclass for handling user-specific objects including the database saving
    -------------------------------

    This superclass is used by the classes values and results to enable user-specific changes
    similar to sandbox.php but for database objects that have custom prime id
    TODO Prio 3 should be merged once php allows aggregating extends e.g. sandbox extends db_object, db_user_object

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this multi table sandbox object
    - construct and map: including the mapping of the db row to this formula object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - set and get:       to capsule the vars from unexpected changes
    - sql write fields:  field list for writing to the database
    - sql helper:        support function for the sql creation
    - load:              database access object (DAO) functions
    - load types:        load related types
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - delete:            manage to remove from the database
    - log:               write the changes to the log
    - internal:          internal info functions
    - internal check:    for testing during development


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

// TODO Prio 2 align the function return types with the source (ref) object
// TODO Prio 2 use the user sandbox also for the word object
// TODO Prio 2 check if handling of negative ids is correct
// TODO Prio 2 split into a link and a named user sandbox object to always use the smallest possible object

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'db_object_multi_user.php';
//include_once paths::MODEL_COMPONENT . 'component.php';
//include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_ELEMENT . 'element.php';
//include_once paths::EXPORT . 'export_type_list.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_FORMULA . 'formula_db.php';
//include_once paths::MODEL_FORMULA . 'formula_link.php';
//include_once paths::MODEL_FORMULA . 'formula_link_type.php';
//include_once paths::MODEL_GROUP . 'group.php';
//include_once paths::MODEL_GROUP . 'group_db.php';
//include_once paths::MODEL_GROUP . 'group_id.php';
//include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
include_once paths::MODEL_HELPER . 'type_object.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_LOG . 'change_value.php';
include_once paths::MODEL_LOG . 'change_values_big.php';
include_once paths::MODEL_LOG . 'change_values_time_big.php';
include_once paths::MODEL_LOG . 'change_values_text_big.php';
include_once paths::MODEL_LOG . 'change_values_geo_big.php';
include_once paths::MODEL_LOG . 'change_values_norm.php';
include_once paths::MODEL_LOG . 'change_values_time_norm.php';
include_once paths::MODEL_LOG . 'change_values_text_norm.php';
include_once paths::MODEL_LOG . 'change_values_geo_norm.php';
include_once paths::MODEL_LOG . 'change_values_prime.php';
include_once paths::MODEL_LOG . 'change_values_time_prime.php';
include_once paths::MODEL_LOG . 'change_values_text_prime.php';
include_once paths::MODEL_LOG . 'change_values_geo_prime.php';
include_once paths::MODEL_LOG . 'changes_big.php';
include_once paths::MODEL_LOG . 'changes_norm.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
//include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::MODEL_SANDBOX . 'sandbox_related.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_list.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value_db.php';
include_once paths::MODEL_VERB . 'verb.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi_user;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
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
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types as protect_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\share_types as share_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Exception;

class sandbox_multi extends db_object_multi_user
{

    /*
     * db const
     */

    // database and JSON object field names used in many user sandbox objects
    // the id field is not included here because it is used for the database relations and should be object specific
    // e.g. always "word_id" instead of simply "id"
    // *_SQL_TYP is the sql data type used for the field
    const sql_field_type FLD_EXCLUDED_SQL_TYP = sql_field_type::BOOL;
    const sql_field_type FLD_SHARE_SQL_TYP = sql_field_type::INT_SMALL;
    const sql_field_type FLD_PROTECT_SQL_TYP = sql_field_type::INT_SMALL;
    // database fields used for user values and results
    const string FLD_VALUE = 'numeric_value';

    // dummy arrays that should be overwritten by the child object
    const array FLD_NAMES = array();
    const array FLD_NAMES_USR = array();
    // combine FLD_NAMES_NUM_USR_SBX and FLD_NAMES_NUM_USR_ONLY_SBX just for shorter code
    const array FLD_NAMES_NUM_USR = array(
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // all database sandbox field names used to identify if there are some user-specific changes so excluding the id fields
    const array ALL_SANDBOX_FLD_NAMES = array(
        fields::FLD_LAST_UPDATE,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );

    // list of all user sandbox database types with a standard ID
    // so exclude values and result TODO Prio 2 check missing owner for values and results
    const array DB_TYPES = array(
        word::class,
        triple::class,
        formula::class,
        formula_link::class,
        view::class,
        component::class,
        component_link::class
    );


    /*
     * object vars
     */

    // overwrite the id set method to keep the group id in sync
    public string|int $id {
        set {
            $this->id = $value;
            if ($this->grp()->id != $value) {
                $this->grp()->set_id($value);
            }
            $this->set_modified();
        }
    }
    // fields to define the object; should be set in the constructor of the child object
    public bool $rename_can_switch = True; // true if renaming an object can switch to another object with the new name

    // database fields that are used in all objects and that have a specific behavior
    public ?int $usr_cfg_id = null;    // the database id if there is already some user-specific configuration for this object
    public ?int $owner_id = null;      // the user id of the person who created the object, which is the default object
    private ?int $share_id = null;      // id for public, personal, group or private
    private ?int $protection_id = null; // id for no, user, admin or full protection
    public ?bool $excluded = null;       // the user sandbox for object is implemented, but can be switched off for the complete instance
    // but for calculation, use and display an excluded should not be used
    // when loading the word and saving the excluded field is handled as a normal user sandbox field,
    // but for calculation, use and display an excluded should not be used

    /*
     * dummy var because many child objects use a type_id and to enable to add the common code here
     *
     * could and should be moved to a user_sandbox_type_extension object
     * as soon as php allows something like 'extends _sandbox_named and user_sandbox_type_extension'
     *
     * database id of the type used for named user sandbox objects with predefined functionality
     * such as words, formulas, values, terms and view component links
     * because all types are preloaded with the database id the name and code id can fast be received
     * the id of the source type, view type, view component type or word type
     * e.g. to classify measure words
     * the id of the source type, view type, view component type or word type e.g. to classify measure words
     * or the formula type to link special behavior to special formulas like "this" or "next"
     */
    public ?int $type_id = null;

    // the recent changes for the changes tab, filled by load_changes_related()
    public ?change_log_list $changes_related = null;

    // the language of the user row that this object writes, which is not the default only for a translation
    // e.g. of the name of a group (translation_object)
    public int $lan_id = languages::DEFAULT_ID;
    // the texts in other languages e.g. of an import (sandbox_translation), null if the import has none
    public ?translation_list $trl_lst = null;
    // the translations in the database by the user id and the language id if read in one block for the save of a list
    // (sandbox_translation::load_for_save), null if the save has to read them
    public ?array $db_trl_lst = null;
    // ... with the translated names of all objects of this list, null if the save has to read who has the names
    public ?sandbox_translation $sbx_trl = null;


    /*
     * construct and map
     */

    /**
     * all user sandbox object are user-specific, that's why the user is always set
     * and most user sandbox objects are named object
     * but this is in many cases be overwritten by the child object
     * @param user $usr the user how has requested to see his view on the object
     */
    function __construct(user $usr)
    {
        parent::__construct($usr);
    }

    /**
     * reset all object vars of this object to the null or default value
     * used e.g. the cleanup the object before the import mapping
     * @param bool $keep_user set to true to keep the original user
     */
    function reset(bool $keep_user = false): void
    {
        $this->id = 0;
        $this->usr_cfg_id = null;
        $this->set_owner_id(null);
        $this->set_share_id(null);
        $this->set_protection_id(null);
        $this->excluded = null;
        $this->lan_id = languages::DEFAULT_ID;
        $this->trl_lst = null;
        $this->db_trl_lst = null;
        $this->sbx_trl = null;
    }

    /**
     * map the database fields to the object fields
     * to be extended by the child object
     * the parent row_mapper function should be used for all db_objects
     * this row_mapper_sandbox function should be used for all user sandbox objects
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as set in the child class
     * @param bool $one_id_fld false if the unique database id is based on more than one field and due to that the database id should not be used for the object id
     * @return bool true if the user sandbox object is loaded and valid
     */
    function row_mapper_sandbox_multi(
        ?array       $db_row,
        user_message $msg,
        string       $ext,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = '',
        bool         $one_id_fld = true
    ): bool
    {
        if ($id_fld == '') {
            $id_fld = $this->id_field();
        }
        $result = parent::row_mapper_multi($db_row, $msg, $ext, $id_fld, $one_id_fld);
        if ($result) {
            $this->set_owner_id($db_row[user_db::FLD_ID]);
            // e.g. the list of names does not include the field excluded
            // TODO Prio 2 instead the excluded rows are filtered out on SQL level
            if (array_key_exists(fields::FLD_EXCLUDED, $db_row)) {
                $this->set_excluded($db_row[fields::FLD_EXCLUDED]);
            }
            if (!$load_std) {
                if (array_key_exists(sandbox::FLD_CHANGE_USER, $db_row)) {
                    $this->usr_cfg_id = $db_row[sandbox::FLD_CHANGE_USER];
                }
            }
            if ($allow_usr_protect) {
                $this->row_mapper_usr($db_row, $msg, $id_fld);
            } else {
                $this->row_mapper_std($msg);
                // the share type of the owner, because else the change from private back to public is never saved
                $this->share_id = $db_row[fields::FLD_SHARE] ?? $this->share_id;
            }
        }
        // return if the row has been mapped so that e.g. the value mapper does not read the
        // value fields of a missing row and does not skip them due to an unrelated prior error
        return $result;
    }

    /**
     * map the standard user sandbox database fields to this user-specific object
     *
     * @param array $db_row with the data loaded from the database
     * @return void
     */
    function row_mapper_usr(array $db_row, user_message $msg): void
    {
        if (array_key_exists(fields::FLD_SHARE, $db_row)) {
            $this->share_id = $db_row[fields::FLD_SHARE];
        }
        if (array_key_exists(fields::FLD_PROTECT, $db_row)) {
            $this->protection_id = $db_row[fields::FLD_PROTECT];
        }
    }

    /**
     * map the standard user sandbox database fields to this default object for all users
     *
     * @return void
     */
    function row_mapper_std(user_message $msg): void
    {
        global $sys;
        $this->share_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
        $this->protection_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT);
    }

    /**
     * fill the vars with this sandbox object based on the given api json array
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        // make sure that there are no unexpected leftovers
        $usr = $this->get_user();
        $this->reset();
        $this->set_user($usr);

        if (array_key_exists(json_fields::SHARE, $api_json)) {
            $this->share_id = $api_json[json_fields::SHARE];
        }
        if (array_key_exists(json_fields::PROTECTION, $api_json)) {
            $this->protection_id = $api_json[json_fields::PROTECTION];
        }

        return $msg->is_ok();
    }

    /**
     * function to import the core user sandbox object values from a json string
     * e.g. the share and protection settings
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
        global $sys;

        parent::import_mapper($in_ex_json, $msg, $dto);

        if (key_exists(json_fields::SHARE, $in_ex_json)) {
            $this->share_id = $sys->typ_lst->shr_typ->id(
                $in_ex_json[json_fields::SHARE]);
            if ($this->share_id < 0) {
                $lib = new library();
                $msg->add(msg_id::SHARE_TYPE_NOT_EXPECTED, [
                    msg_id::VAR_NAME => $in_ex_json[json_fields::SHARE],
                    msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
                ]);
            }
        }
        if (key_exists(json_fields::PROTECTION, $in_ex_json)) {
            $this->protection_id = $sys->typ_lst->ptc_typ->id(
                $in_ex_json[json_fields::PROTECTION]);
            if ($this->protection_id < 0) {
                $lib = new library();
                $msg->add(msg_id::PROTECTION_TYPE_NOT_EXPECTED, [
                    msg_id::VAR_NAME => $in_ex_json[json_fields::PROTECTION],
                    msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
                ]);
            }
        }

        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * create the array for the api message
     * which is on this level the same as the export json array
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        global $sys;

        $vars = [];

        // add the share type
        if ($this->share_id != null
            and $this->share_id > 0
            and $this->share_id <> $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC)) {
            $vars[json_fields::SHARE] = $this->share_id;
        }

        // add the protection type
        if ($this->protection_id != null
            and $this->protection_id > 0
            and $this->protection_id <> $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT)) {
            $vars[json_fields::PROTECTION] = $this->protection_id;
        }

        return $vars;
    }

    /**
     * the changes of this object for the changes tab of the object page
     * @param api_type_list $typ_lst the test mode keeps the list set by the caller instead of loading
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the change entries of the api json array
     */
    protected function api_changes_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        return new sandbox_related()->changes_array($this, $typ_lst, $msg, $usr);
    }

    /**
     * fill changes_related for api_changes_array()
     * @param user_message $msg to collect any problem while loading the changes
     * @return void
     */
    function load_changes_related(user_message $msg): void
    {
        new sandbox_related()->load_changes($this, $msg);
    }

    /**
     * the user sandbox overwrites of this object for the 'my' and 'others' tab
     * @param api_type_list $typ_lst the test mode reads no overlay rows
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the overwrite entries of the api json array
     */
    protected function api_overwrites_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        return new sandbox_related()->overwrites_array($this, $typ_lst, $msg, $usr);
    }

    /**
     * the fields that the user of this object has overwritten in the user sandbox (overlay)
     * table e.g. user_values, each with the user value and the value of the standard object;
     * used by the 'my' tab of the object page (see the web ui_preview::user_overwrites_table)
     *
     * @param user_message $msg to collect the error messages for the calling user
     * @return array one entry per overwritten field with the db field name, the user value
     *               and the standard value
     */
    function user_overwrites_api_array(user_message $msg): array
    {
        return new sandbox_related()->user_overwrites($this, $msg);
    }

    /**
     * the fields that users other than the user of this object have overwritten in the user
     * sandbox (overlay) table e.g. user_values, each with the name of the overwriting user, the
     * user value and the value of the standard object; overwrites that the other user does not
     * share (the personal and private share types) are never included; used by the 'others'
     * tab of the object page (see the web ui_preview::other_overwrites_table)
     *
     * @param user_message $msg to collect the error messages for the calling user
     * @return array one entry per overwritten field and user, sorted by user name and field
     */
    function other_overwrites_api_array(user_message $msg): array
    {
        return new sandbox_related()->other_overwrites($this, $msg);
    }


    /*
     * set and get
     */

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

    /**
     * set the excluded field from a database value
     * with postgres and MySQL this is pretty strait forward so more to prevent future issues
     *
     * @param bool $db_val the value from the database row array
     * @return void
     */
    function set_excluded(?bool $db_val): void
    {
        if ($db_val == null) {
            $this->excluded = false;
        } else {
            $this->excluded = $db_val;
        }
    }

    /**
     * set excluded to 'true' to switch off the usage of this user sandbox object
     * @return void
     */
    function exclude(): void
    {
        $this->excluded = true;
    }

    /**
     * set excluded to 'false' to switch on the usage of this user sandbox object
     * @return void
     */
    function include(): void
    {
        $this->excluded = false;
    }

    /**
     * @return bool|null true if the user does not want to use this object at all
     */
    function is_excluded(): ?bool
    {
        return $this->excluded;
    }

    /**
     * @return group an empty group in this parent object, but overwritten by the child objects
     */
    function grp(): group
    {
        log_err('dummy grp() function called in sandbox_multi, which should never happen');
        return new group($this->get_user());
    }

    /**
     * the group id that selects the table of this value, result or group: the database id if it is set,
     * else the id created from the phrase list, so that the table name, its key fields and the
     * matching change log table are always derived from the same id (see group::id_or_phrase_list_id)
     * e.g. a result with a phrase list but without a group id is not a prime result with zero
     * phrases, because the table of its group is selected by the phrase list
     *
     * @return int|string the group id used to select the table and the key fields
     */
    function grp_key_id(): int|string
    {
        return $this->grp()->id_or_phrase_list_id();
    }

    function set_owner_id(?int $id): void
    {
        $this->owner_id = $id;
    }

    function owner_id(): ?int
    {
        return $this->owner_id;
    }

    /**
     * TODO Prio 2 use a user list cache
     * @return user|null the person who has the permission to change the standard object
     */
    function owner(user_message $msg): ?user
    {
        $owner = null;
        if ($this->owner_id != null) {
            $owner = new user();
            $owner->load_by_id($this->owner_id, $msg);
        }
        return $owner;
    }

    function set_share_id(?int $id): void
    {
        $this->share_id = $id;
    }

    function share_id(): ?int
    {
        return $this->share_id;
    }

    function set_protection_id(?int $id): void
    {
        $this->protection_id = $id;
    }

    function set_protection_by_code_id(?string $code_id): void
    {
        global $sys;
        $this->set_protection_id($sys->typ_lst->ptc_typ->id($code_id));
    }

    function protection_id(): ?int
    {
        return $this->protection_id;
    }

    function set_source(source|null $src): void
    {
        log_warning('missing overwrite for set_source in ' . $this::class);
    }

    function source_id(): ?int
    {
        return null;
    }

    /**
     * @return bool true if the excluded field is set
     */
    function is_exclusion_set(): bool
    {
        if ($this->excluded == null) {
            return false;
        } else {
            return true;
        }
    }


    /*
     * load
     */

    /**
     * load one database row e.g. word, triple, formula, view or component from the database
     * for values and result the db key might be an 512-bit id or even a string
     * so for values and results the load_non_int_db_key function is used instead of this load function
     *
     * @param sql_par $qp the query parameters created by the calling function
     * @return int|string the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int|string
    {
        global $db_con;
        global $sys;

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $sys->times->switch(system_time_type::DB_MAP);
            $this->row_mapper_sandbox_multi($db_row, $msg, $qp->ext);
            $sys->times->switch();
            return $this->id;
        } else {
            return 0;
        }
    }

    /**
     * load the value parameters for all users
     * @param int|string $id the database row id to select the standard row
     * @param user_message $msg to collect the user messages
     * @return bool true if the standard object has been loaded
     */
    function load_standard(int|string $id, user_message $msg): bool
    {
        global $db_con;

        // apply the requested id to this object, because the table selection and the where
        // condition are based on the object vars and the calling function usually loads the
        // standard row into a just reset object where e.g. the group is empty
        if ($this->id() != $id) {
            $this->set_id($id);
        }

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_standard($id, $sc);

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            if (!$this->row_mapper_sandbox_multi(
                $db_row, $msg, $qp->ext, true, false)) {
                $lib = new library();
                // include the requested id because the object is reset if no db row has been found
                $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                    msg_id::VAR_NAME => $this->dsp_id() . ' requested by id ' . $id,
                ]);
            }
        } else {
            $lib = new library();
            // report the missing standard row with the requested id and the query name
            // so that the failing object and sql can be identified from the log
            $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => 'no database row found for id "' . $id
                    . '" using query ' . $qp->name,
            ]);
        }
        return $msg->is_ok();
    }

    /**
     * create the SQL to load the single default value always by the id
     *
     * @param int|string $id the unique group id
     * @param sql_creator $sc with the target db_type set
     * @param array $fld_lst list of fields for the value, result or group
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard(
        int|string  $id,
        sql_creator $sc,
        array       $fld_lst = []
    ): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add(sql_type::NORM);
        if ($this::class == group::class) {
            $id_ext = '';
        } else {
            $id_ext = $this->table_extension();
        }
        $qp = new sql_par($this::class, $sc_par_lst, '', $id_ext);
        $qp->name .= sql_db::FLD_ID;

        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_id_field($this->id_field());
        $sc->set_fields($fld_lst);
        $sc->set_usr($this->get_user()->id);
        $sc->add_where($this->id_field(), $this->id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        $qp->ext = $id_ext;

        return $qp;
    }

    /**
     * create the SQL to load the default values of many rows of one table at once
     *
     * all given ids must be of the same table as this object, because a value is stored in the
     * table that matches its value type and the size of its group id; the caller therefore groups
     * the ids and calls this once per table (see change_log_list::values_by_id)
     *
     * a group id that fits into the prime table is a composite of up to four phrase ids and cannot
     * be selected with one id list, so each prime id gets an own sub-query and the sub-queries are
     * combined with UNION, like value_list::load_sql_by_ids does
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the group ids of the rows to select, all of the table of this object
     * @param array $fld_lst the fields to select, empty for the default fields of the table
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by_ids(sql_creator $sc, array $ids, array $fld_lst = []): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        // the value type selects the table of the value e.g. values_text (see sandbox_value)
        $sc_par_lst->add($this->value_type());
        $sc_par_lst->add(sql_type::NORM);
        $id_ext = $this::class == group::class ? '' : $this->table_extension();

        $qp = new sql_par($this::class, $sc_par_lst, '', $id_ext);
        $qp->name .= 'ids' . sql::NAME_SEP . count($ids);

        return $this->load_sql_by_ids_union($sc, $qp, $sc_par_lst, $ids, $fld_lst);
    }

    /**
     * create an SQL statement to get the users that have ever changed one of the given rows of one
     * table; the same query as load_sql_of_users_that_changed but for many rows at once
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the group ids of the rows to select, all of the table of this object
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_of_users_that_changed_by_ids(sql_creator $sc, array $ids): sql_par
    {
        $sc_par_lst = new sql_type_list([$this->table_type(), $this->value_type()]);
        $id_ext = is_array($this->id_field()) ? $this->table_extension() : '';

        // the query name ends like the sandbox query of the same name, so the user table is added
        // to the parameters only after the name has been created
        $qp = new sql_par($this::class, $sc_par_lst, '', $id_ext);
        $qp->name .= 'user_list_by_ids' . sql::NAME_SEP . count($ids);
        $sc_par_lst->add(sql_type::USER);

        // the excluded flag is selected and not used as a where condition, because one parameter
        // per sub-query for the same value is not what the sql creator builds for a union
        $fld_lst = [];
        if ($this->has_excluded_field()) {
            $fld_lst[] = fields::FLD_EXCLUDED;
        }
        return $this->load_sql_by_ids_union($sc, $qp, $sc_par_lst, $ids, $fld_lst, true);
    }

    /**
     * @return bool false if the user tables of this object have no excluded field e.g. of a group
     */
    private function has_excluded_field(): bool
    {
        return in_array(fields::FLD_EXCLUDED, $this->all_sandbox_fields());
    }

    /**
     * @return bool true if the table has one key field per phrase e.g. values_prime, but not groups_prime
     */
    private function has_phrase_id_key(): bool
    {
        return is_array($this->id_field());
    }

    /**
     * the shared union builder of the two by ids queries: one sub-query per prime id and one
     * sub-query with an id list for a table that is selected by the group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par $qp the query parameters with the class and the name already set
     * @param sql_type_list $sc_par_lst the table parameters of the query
     * @param array $ids the group ids of the rows to select
     * @param array $fld_lst the fields to select, empty for the default fields of the table
     * @param bool $with_user true to join the user that has changed the row
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private function load_sql_by_ids_union(
        sql_creator   $sc,
        sql_par       $qp,
        sql_type_list $sc_par_lst,
        array         $ids,
        array         $fld_lst = [],
        bool          $with_user = false
    ): sql_par
    {
        $grp_id = new group_id();
        $par_offset = 0;
        $par_types = array();
        // a prime row is selected by its phrase id fields, so each id needs an own sub-query,
        // whereas all other rows of one table are selected by one group id list
        $prime = $this->has_phrase_id_key();
        $sub_id_lst = $prime ? $ids : [$ids];
        // the key of a prime group is a number and the one of a bigger group a text
        $ids_typ = is_int(reset($ids)) ? sql_par_type::INT_LIST : sql_par_type::TEXT_LIST;
        foreach ($sub_id_lst as $sub_ids) {
            $sc->set_class($this::class, $sc_par_lst);
            $sc->set_name($qp->name);
            $sc->set_id_field($this->id_field());
            $sc->set_fields($fld_lst);
            if ($with_user) {
                // only the user table query needs the user, the standard query reads the row that
                // is the same for all users (see sandbox_value::load_sql_standard)
                $sc->set_usr($this->get_user()->id);
                $sc->set_join_fields(
                    array(user_db::FLD_ID, user_db::FLD_NAME),
                    user::class,
                    user_db::FLD_ID,
                    user_db::FLD_ID);
            }
            if ($prime) {
                $this->add_where_prime_id($sc, $grp_id, $sub_ids, $par_offset);
            } else {
                $sc->add_where(group_fields::FLD_ID, $sub_ids,
                    $ids_typ, null, '', $par_offset);
            }
            if ($with_user) {
                // the users that have changed the rows count the row of the default language only
                // (no condition for values and results without a language key)
                $sc->add_where_default_language();
            }
            $qp_tbl = new sql_par($this::class, $sc_par_lst);
            $qp_tbl->sql = $sc->sql($par_offset, true, false);
            $qp_tbl->par = $sc->get_par();
            $par_offset = $par_offset + count($qp_tbl->par);
            $par_types = array_merge($par_types, $sc->get_par_types());
            $qp->merge($qp_tbl, false, $sc_par_lst);
        }
        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);

        return $qp;
    }

    /**
     * the database rows with the standard values of the given ids of one table, by group id
     *
     * @param array $ids the group ids of the rows to select, all of the table of this object
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return array the database row with the standard values by the group id
     */
    function load_standard_rows_by_ids(array $ids, user_message $msg): array
    {
        global $db_con;

        if ($ids == []) {
            return [];
        }
        $qp = $this->load_sql_standard_by_ids($db_con->sql_creator(), $ids);
        $db_rows = $db_con->get($qp, $msg, 'standard by ids');
        $result = [];
        foreach ($this->rows_by_group_id($db_rows, $ids) as $id => $rows) {
            $result[$id] = reset($rows);
        }
        return $result;
    }

    /**
     * the users that have changed one of the given rows of one table, by group id
     *
     * @param array $ids the group ids of the rows to select, all of the table of this object
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return array the user_list of the users that have changed the row, by group id
     */
    function changed_by_ids(array $ids, user_message $msg): array
    {
        global $db_con;

        $result = [];
        if ($ids == []) {
            return $result;
        }
        $qp = $this->load_sql_of_users_that_changed_by_ids($db_con->sql_creator(), $ids);
        $db_rows = $db_con->get($qp, $msg, 'sandbox user list by ids');
        $usr_ids = [];
        $usr_ids_by_row = [];
        foreach ($this->rows_by_group_id($db_rows, $ids) as $id => $rows) {
            foreach ($rows as $db_row) {
                // a row that the other user has excluded is not an overwrite any more, which the
                // single query excludes in the where condition
                $excluded = $db_row[fields::FLD_EXCLUDED] ?? null;
                $usr_id = $db_row[user_db::FLD_ID] ?? 0;
                if ($usr_id > 0 and ($excluded == null or $excluded == 0)) {
                    $usr_ids[] = $usr_id;
                    $usr_ids_by_row[$id][] = $usr_id;
                }
            }
        }
        // load the users of all rows with one query instead of one query per row
        $usr_lst = new user_list($this->get_user());
        $usr_lst->load_by_ids($db_con, array_unique($usr_ids), $msg);
        foreach ($usr_ids_by_row as $id => $row_usr_ids) {
            $row_lst = new user_list($this->get_user());
            foreach ($usr_lst->lst() as $usr) {
                if (in_array($usr->id(), $row_usr_ids)) {
                    $row_lst->add($usr);
                }
            }
            $result[$id] = $row_lst;
        }
        return $result;
    }

    /**
     * group the rows of a by ids query by the group id that has been requested
     *
     * a prime row carries its phrase ids and not the group id, so the rows are matched by the
     * phrase ids of the requested group id and never by re-encoding them
     *
     * @param array|bool $db_rows the rows as the database has returned them
     * @param array $ids the requested group ids
     * @return array the list of rows by the requested group id
     */
    private function rows_by_group_id(array|bool $db_rows, array $ids): array
    {
        $result = [];
        if (!is_array($db_rows)) {
            return $result;
        }
        $grp_id = new group_id();
        $prime = $this->has_phrase_id_key();
        // the phrase id signature of each requested id, so that a row is matched without a lookup
        $id_by_signature = [];
        if ($prime) {
            foreach ($ids as $id) {
                $id_by_signature[$this->phrase_signature($grp_id->get_array($id, true))] = $id;
            }
        }
        foreach ($db_rows as $db_row) {
            if ($prime) {
                $phr_ids = [];
                foreach ($this->id_names(true) as $field) {
                    $phr_ids[] = $db_row[$field] ?? 0;
                }
                $id = $id_by_signature[$this->phrase_signature($phr_ids)] ?? null;
            } else {
                $id = $db_row[group_fields::FLD_ID] ?? null;
            }
            if ($id !== null) {
                $result[$id][] = $db_row;
            }
        }
        return $result;
    }

    /**
     * @param array $phr_ids the phrase ids of a prime group
     * @return string the phrase ids as one text, so that two prime groups can be compared
     */
    private function phrase_signature(array $phr_ids): string
    {
        $clean = [];
        foreach ($phr_ids as $phr_id) {
            $clean[] = ($phr_id == '' or $phr_id == null) ? '0' : (string)$phr_id;
        }
        return implode(',', $clean);
    }

    /**
     * add the where condition of one prime group id, which is a composite of up to four phrase ids
     *
     * @param sql_creator $sc with the target db_type set
     * @param group_id $grp_id the helper that splits a group id into its phrase ids
     * @param int|string $id the group id of the row to select
     * @param int $par_offset the number of parameters of the sub-queries before this one
     * @return void
     */
    private function add_where_prime_id(
        sql_creator $sc,
        group_id    $grp_id,
        int|string  $id,
        int         $par_offset
    ): void
    {
        $phr_ids = $grp_id->get_array($id);
        $fields = $this->id_names(true);
        $pos = 0;
        foreach ($fields as $field) {
            // a group of less than four phrases fills the remaining id fields with zero
            $phr_id = $phr_ids[$pos] ?? 0;
            if ($phr_id == '') {
                $phr_id = 0;
            }
            $sc->add_where($field, $phr_id, sql_par_type::INT, null, '', $par_offset);
            $pos++;
        }
    }

    /**
     * set the where condition and the final query parameters
     * for a value, result or group query
     *
     * @param sql_par $qp the query parameters fully set without the sql, par and ext
     * @param sql_creator $sc the sql creator with all parameters set
     * @param string $ext the table extension
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql_set_where(sql_par $qp, sql_creator $sc, string $ext): sql_par
    {
        $this->load_sql_where_id($qp, $sc, true);

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        $qp->ext = $ext;

        return $qp;
    }

    /**
     * set the where condition and the final query parameters
     * for a value, result or group query
     *
     * @param sql_par $qp the query parameters fully set without the sql, par and ext
     * @param sql_creator $sc the sql creator with all parameters set
     * @param bool $all true if all id fields should be used independent from the number of ids
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql_where_id(sql_par $qp, sql_creator $sc, bool $all = false): sql_par
    {
        if ($this->is_prime() or $this->is_main()) {
            $fields = $this->id_names($all);
            $values = $this->id_lst();
            $pos = 0;
            foreach ($fields as $field) {
                $val_used = 0;
                if (array_key_exists($pos, $values)) {
                    $val_used = $values[$pos];
                }
                $sc->add_where($field, $val_used);
                $pos++;
            }
        } else {
            $sc->add_where(group_fields::FLD_ID, $this->grp_where_id());
        }
        return $qp;
    }

    /**
     * the group key used to select the row of a table keyed by the group id; overwritten by the
     * result, whose source group may have moved it to a table keyed by the text key
     * @return int|string the group id as the table of this object uses it
     */
    protected function grp_where_id(): int|string
    {
        return $this->grp()->id;
    }

    /**
     * create the SQL to load the single default value always by something else than the main id
     * @param sql_creator $sc with the target db_type set
     * @param sql_par $qp the query parameters with the class and name already set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by(sql_creator $sc, sql_par $qp): sql_par
    {
        $qp->name .= '_std';
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * function that can be overwritten or extended by the child object
     * @return array with all field names of the user sandbox object excluding the prime id field
     */
    protected function all_sandbox_fields(): array
    {
        return self::ALL_SANDBOX_FLD_NAMES;
    }

    /**
     * prepare the SQL parameter to load a single user-specific value
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the selection fields to make the query name unique
     * @param array $fields list of the fields from the child object
     * @param array $usr_fields list of the user specified fields from the child object
     * @param array $usr_num_fields list of the fields from the child object
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_fields(
        sql_creator $sc,
        string      $query_name,
        array       $fields,
        array       $usr_fields,
        array       $usr_num_fields,
    ): sql_par
    {
        $qp = parent::load_sql($sc, $query_name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($fields);
        $sc->set_usr_fields($usr_fields);
        $sc->set_usr_num_fields($usr_num_fields);

        return $qp;
    }

    /**
     * create the SQL to load a sandbox object with numeric user-specific fields
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_multi $sbx the name of the child class from where the call has been triggered
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_usr_num(sql_creator $sc, sandbox_multi $sbx, string $query_name): sql_par
    {
        $lib = new library();

        $qp = new sql_par($sbx::class);
        $qp->name .= $query_name;

        $sc->set_class($lib->class_to_name($sbx::class));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($sbx::FLD_NAMES);
        $sc->set_usr_fields($sbx::FLD_NAMES_USR);
        $sc->set_usr_num_fields($sbx::FLD_NAMES_NUM_USR);

        return $qp;
    }

    /**
     * create the SQL to load a single user-specific value
     * TODO Prio 2 replace by load_sql_usr or load_sql_usr_num
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_obj_vars(sql_creator $sc, string $class): sql_par
    {
        return new sql_par($class);
    }

    function load_owner(user_message $msg): bool
    {
        global $db_con;
        $result = false;

        if ($this->is_id_set()) {

            // TODO Prio 2 try to avoid using load_test_user
            if ($this->owner_id() > 0) {
                $usr = new user;
                if ($usr->load_by_id($this->owner_id(), $msg)) {
                    $this->set_user($usr);
                    $result = true;
                }
            } else {
                // take the ownership if it is not yet done. The ownership is probably missing due to an error in an older program version.
                $result = $this->set_owner($this->get_user()->id, $msg);
            }
        }
        return $result;
    }

    /**
     * dummy function to get the missing objects from the database that is always overwritten by the child class
     * @returns bool  false if the loading has failed
     */
    function load_objects(user_message $msg): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'load_objects',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        sandbox_multi|db_object_multi $std_obj,
        sandbox_multi|db_object_multi $result
    ): sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
        if ($std_obj->share_id !== $this->share_id) {
            $result->share_id = $this->share_id;
        }
        if ($std_obj->protection_id !== $this->protection_id) {
            $result->protection_id = $this->protection_id;
        }
        if ($std_obj->excluded !== $this->excluded) {
            $result->excluded = $this->excluded;
        }
        return $result;
    }

    function has_id(): bool
    {
        if (is_integer($this->id())) {
            if ($this->id() != 0) {
                return true;
            } else {
                return false;
            }
        } else {
            if ($this->id() != '') {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * @return bool true if a record is the standard for users that have not changed this object
     */
    function is_default(): bool
    {
        $result = false;
        if ($this->usr_cfg_id === null) {
            $result = true;
        }
        return $result;
    }



    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     * if the given type is not set (null) the type is not removed
     * if the given type is zero (not null) the type is removed
     *
     * @param sandbox_multi|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(sandbox_multi|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        // e.g. if the import contains the information that this object is excluded for one user this excluded setting should also be imported
        if ($this->excluded === null and $obj->excluded != null) {
            $this->set_excluded($obj->is_excluded());
        }
        if ($this->owner_id() === null and $obj->owner_id() != null) {
            $this->set_owner_id($obj->owner_id());
        }
        if ($this->share_id() === null and $obj->share_id() != null) {
            $this->set_share_id($obj->share_id());
        }
        if ($this->protection_id() === null and $obj->protection_id() != null) {
            $this->set_protection_id($obj->protection_id());
        }
        return $msg;
    }


    /*
     *  check functions
     */

    /*
    // check if the owner is set for all records of a user sandbox object
    // e.g. if the owner of a new triple is set correctly at creation
    //      if not changes of another can overwrite the standard and by that influence the setup of the creator
    function chk_owner ($type, $correct) {
      zu_debug($this::class.'->chk_owner for '.$type);

      global $db_con;
      $msg = '';

      //$db_con = New mysql;
      $db_con->set_type($this::class);
      $db_con->set_usr($this->get_user()->id);

      if ($correct === True) {
        // set the default owner for all records with a missing owner
        $change_txt = $db_con->set_default_owner();
        if ($change_txt <> '') {
          $msg = 'Owner set for '.$change_txt.' '.$type.'s.';
        }
      } else {
        // get the list of records with a missing owner
        $id_lst = $db_con->missing_owner();
        $id_txt = implode(",",$id_lst);
        if ($id_txt <> '') {
          $msg = 'Owner not set for '.$type.' ID '.$id_txt.'.';
        }
      }

      return $id_lst;
    }
    */


    /*
     * load types
     */

    /**
     * @returns string the share type code id based on the database share type id
     */
    function share_type_code_id(): string
    {
        global $sys;
        return $sys->typ_lst->shr_typ->code_id($this->share_id);
    }

    /**
     * @returns string the share type name based on the database share type id
     */
    function share_type_name(): string
    {
        global $sys;

        // use the default share type if not set
        if ($this->share_id <= 0) {
            $this->share_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
        }

        return $sys->typ_lst->shr_typ->name($this->share_id);
    }

    /**
     * check if the requesting user may read this user sandbox object (value or result)
     * a value/result is confidential unless it is shared publicly: only the owner, an admin or a
     * system user may read a private, personal or group object. the standard row is the owner's,
     * so a non-public object loaded by id belongs to its owner; without a user-group membership
     * model yet a group-shared object is treated like personal (owner only) - deny is the safe
     * direction. used at the api read boundary to close the idor read of another user's non-public
     * value by iterating the object id; internal flows (save, calculation) are not gated by this.
     * TODO Prio 2 extend the group case with a real group-membership check once user groups exist
     *
     * @param user|null $usr the user who has requested to read this object
     * @return bool true if the object may be disclosed to the given user
     */
    function is_readable_by(?user $usr): bool
    {
        global $sys;

        $result = false;
        // an admin or system user may read every object e.g. for the admin data views
        if ($usr != null and ($usr->is_admin() or $usr->is_system())) {
            $result = true;
        } else {
            // a public object (the default) is readable by everyone
            $public_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
            if ($this->share_id == null or $this->share_id == $public_id) {
                $result = true;
            } elseif ($usr != null and $this->owner_id != null and $this->owner_id == $usr->id) {
                // only the owner may read their own non-public object
                $result = true;
            }
        }
        return $result;
    }

    /**
     * remove what the user may not read from this object before it is shown, which only a value can do in parts:
     * the own number of the user is left of the private value of another user (see value_base)
     *
     * @param user|null $usr the user who has requested to read this object
     * @param user_message $msg to report a problem of the database read
     * @return bool true if there is something left that can be shown to the user
     */
    function reduce_to_readable(?user $usr, user_message $msg): bool
    {
        return $this->is_readable_by($usr);
    }

    /**
     * @return string the protection type code id based on the database id
     */
    function protection_type_code_id(): string
    {
        global $sys;
        return $sys->typ_lst->ptc_typ->code_id($this->protection_id);
    }

    /**
     * @return string the protection type name based on the database id
     */
    function protection_type_name(): string
    {
        global $sys;

        // use the default share type if not set
        if ($this->protection_id <= 0) {
            $this->protection_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT);
        }

        return $sys->typ_lst->ptc_typ->name($this->protection_id);
    }

    /**
     * make sure that only an admin or system user changes the protection level beyond the user level;
     * the value/result twin of sandbox::check_protection_change - the two sandbox class branches share
     * no parent, so the protection api is duplicated here just like protection_type_name() and
     * can_change() already are. a protection reduction is denied for a normal user and the database
     * protection level is kept; setting the admin protection (or higher) is also denied for a normal
     * user - for a change and for a new object - because otherwise a user could self-lock a value so
     * that only an admin can change it; in both cases the protection is limited and a warning is
     * added to the given message. the protection ids are in rising order e.g. 1 no protection to 4 no change
     *
     * @param sandbox_multi|null $db_obj the object as saved in the database or null for a new object
     * @param user_message $msg with the user who has requested the change and to report a denied protection change
     * @return void because the adjusted protection of this object and the message are the result
     */
    function check_protection_change(
        ?sandbox_multi $db_obj,
        user_message   $msg
    ): void
    {
        global $sys;

        // the admin permission is based on the requesting user of the message and never on the
        // object user, because e.g. an admin owned value must not allow a normal user to change
        // the protection
        $usr_req = $msg->usr;

        if ($this->protection_id != null) {
            if ($usr_req == null) {
                // a missing requesting user is an internal inconsistency (already reported by
                // set_requesting_user of save), so fail closed and deny the protection change
                // like for a normal user instead of applying it unchecked
                $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            }
            if ($usr_req == null or (!$usr_req->is_admin() and !$usr_req->is_system())) {
                $db_protect_id = $db_obj?->protection_id();

                // only an admin or system user may set the admin protection or higher
                $admin_protect_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN);
                $is_raise = ($db_protect_id == null or $this->protection_id > $db_protect_id);
                if ($this->protection_id >= $admin_protect_id and $is_raise) {
                    $requested_name = $this->protection_type_name();
                    if ($db_protect_id != null) {
                        $this->set_protection_id($db_protect_id);
                    } else {
                        // for a new object fall back to the highest level a normal user may set
                        $this->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::USER));
                    }
                    $msg->add_finding_with_vars(msg_id::PROTECTION_RAISE_DENIED, [
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_PROTECT => $this->protection_type_name(),
                        msg_id::VAR_PROTECT_CHK => $requested_name
                    ]);
                }

                // only an admin or system user may reduce the protection level
                if ($db_protect_id != null and $this->protection_id < $db_protect_id) {
                    $msg->add_finding_with_vars(msg_id::PROTECTION_REDUCE_DENIED, [
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_PROTECT => $db_obj->protection_type_name(),
                        msg_id::VAR_PROTECT_CHK => $this->protection_type_name()
                    ]);
                    $this->set_protection_id($db_protect_id);
                }
            }
        }
    }


    /*
     * info
     */

    /**
     * create human-readable messages of the differences between the sandbox objects
     * @param sandbox_multi|db_object_multi $obj which might be different to this sandbox object
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the sandbox objects
     */
    function diff_msg(sandbox_multi|db_object_multi $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        $lib = new library();
        // TODO Prio 2 check owner is sometimes null on load?
        if ($this->owner_id() != $obj->owner_id()
            and $this->owner($msg) != null
            and $obj->owner($msg) != null) {
            $msg->add(msg_id::DIFF_OWNER, [
                msg_id::VAR_USER => $obj->owner($msg)->dsp_id(),
                msg_id::VAR_USER_CHK => $this->owner($msg)->dsp_id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        if ($this->share_id() != $obj->share_id()) {
            $msg->add(msg_id::DIFF_SHARE, [
                msg_id::VAR_SHARE => $obj->share_type_name(),
                msg_id::VAR_SHARE_CHK => $this->share_type_name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        if ($this->protection_id() != $obj->protection_id()) {
            $msg->add(msg_id::DIFF_PROTECTION, [
                msg_id::VAR_PROTECT => $obj->protection_type_name(),
                msg_id::VAR_PROTECT_CHK => $this->protection_type_name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        if ($this->is_excluded() != $obj->is_excluded()) {
            $msg->add(msg_id::DIFF_EXCLUSION, [
                msg_id::VAR_EXCLUDE => $obj->is_excluded(),
                msg_id::VAR_EXCLUDE_CHK => $this->is_excluded(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        }
        return $msg;
    }


    /*
     * im- and export
     */

    /**
     * function to import the core user sandbox object values from a json string
     * e.g. the share and protection settings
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
        // the mapper reads the share and the protection type with key_exists and reports an unknown type
        $this->import_mapper($in_ex_json, $msg);


        // try to get the ownership if requested
        // TODO Prio 2 check where and in which cases this is needed probably if json_fields::PROTECTION != protect_type_shared::NO_PROTECT
        //if ($get_ownership) {
        //    $this->take_ownership();
        //}

        return $msg->is_ok();
    }

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        global $sys;

        $vars = [];

        // add the share type
        if ($this->share_id != null
            and $this->share_id > 0
            and $this->share_id <> $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC)) {
            $vars[json_fields::SHARE] = $this->share_type_code_id();
        }

        // add the protection type
        if ($this->protection_id != null
            and $this->protection_id > 0
            and $this->protection_id <> $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT)) {
            $vars[json_fields::PROTECTION] = $this->protection_type_code_id();
        }

        return $vars;
    }

    /**
     * set the translations of this object from the json of an import like sandbox::import_translations
     * @param mixed $trl_json the json of json_fields::TRANSLATIONS with the texts by the language code
     * @param user_message $msg to report an unknown language or a translation to the default language
     */
    protected function import_translations(mixed $trl_json, user_message $msg): void
    {
        new sandbox_translation()->import($this, $trl_json, $msg);
    }

    /**
     * the translations of the export like sandbox::export_translation_list
     * @param user_message $msg to report a failed read
     * @param export_type_list|array $exp_typ with export_type::EXCL_TRANSLATIONS for an export without translations
     * @param bool $do_load false to export the translations in memory e.g. in a unit test without database
     * @return translation_list the translations to export, empty if the object has none
     */
    protected function export_translation_list(
        user_message           $msg,
        export_type_list|array $exp_typ,
        bool                   $do_load
    ): translation_list
    {
        return new sandbox_translation()->export_list($this, $msg, $exp_typ, $do_load);
    }

    private function common_json(): array
    {
        global $sys;

        $vars = [];

        // add the share type
        if ($this->share_id != null
            and $this->share_id > 0
            and $this->share_id <> $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC)) {
            $vars[json_fields::SHARE] = $this->share_type_code_id();
        }

        // add the protection type
        if ($this->protection_id != null
            and $this->protection_id > 0
            and $this->protection_id <> $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT)) {
            $vars[json_fields::PROTECTION] = $this->protection_type_code_id();
        }

        return $vars;
    }


    /*
     * info
     */

    /**
     * @param sql_creator $sc
     * @return sql_par sql parameter to get the user id of the most often used link (position) beside the standard (position)
     */
    function load_sql_median_user(sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= sql::NAME_EXT_MEDIAN_USER;
        if ($this->owner_id() > 0) {
            $qp->name .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        $sc->set_class($this::class);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(array(user_db::FLD_ID));
        $qp->sql = $sc->select_by_id_not_owner($this->id());

        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @returns int the user id of the most often used link (position) beside the standard (position)
     * TODO Prio 1 review, because the median is not taking into account the number of standard used values
     */
    function median_user(user_message $msg): int
    {
        log_debug($this->dsp_id() . ' beside the owner (' . $this->owner_id() . ')');

        global $db_con;
        $result = 0;

        $qp = $this->load_sql_median_user($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row[user_db::FLD_ID] > 0) {
            $result = $db_row[user_db::FLD_ID];
        } else {
            if ($this->owner_id() > 0) {
                $result = $this->owner_id();
            } else {
                if ($this->get_user()->id > 0) {
                    $result = $this->get_user()->id;
                }
            }
        }
        log_debug('for ' . $this->dsp_id() . ': ' . $result);
        return $result;
    }

    /**
     * TODO Prio 2 review (add ...)
     * @return bool true if no user has changed the value and no parameter beside the value is set
     */
    function is_standard(): bool
    {
        if ($this->usr_cfg_id == null
            and $this->owner_id() == null
            and !$this->excluded) {
            return true;
        } else {
            return false;
        }
    }


    /*
     * save helper - ownership and access
     */

    /**
     * to be overwritten by the child object
     * @return bool true if the value has been at least once saved to the database
     */
    function is_saved(): bool
    {
        return true;
    }

    /**
     * dummy function to be overwritten by the group object
     * mark that the object matches a database row e.g. if a similar object has been found
     */
    function set_saved(): void
    {
    }

    /**
     * @return bool true if a similar object must be checked before adding this object to the database
     */
    function needs_similar_check(): bool
    {
        return $this->id() == 0;
    }

    /**
     * if the user is an admin the user can force to be the owner of this object
     * TODO Prio 2 review
     */
    function take_ownership(user_message $msg): bool
    {
        $result = false;
        log_debug($this->dsp_id());

        if ($this->get_user()->is_admin()) {
            // the standard translations are the rows of the owner, so the old owner is read before the change
            $old_owner_id = 0;
            if ($this->is_translatable()) {
                $old_owner_id = new sandbox_translation()->owner_id_loaded($this, $msg);
            }
            $new_owner = $this->get_user();
            // TODO Prio 3 activate $result .= $this->usr_cfg_create_all();
            $result = $this->set_owner($new_owner->id, $msg); // TODO Prio 2 remove double getting of the user object
            if ($result and $old_owner_id != 0 and $old_owner_id != $new_owner->id) {
                $result = new sandbox_translation()->move($this, $old_owner_id, $new_owner, $msg);
            }
            // TODO Prio 3 activate $result .= $this->usr_cfg_cleanup();
        }

        log_debug($this->dsp_id() . ' done');
        return $result;
    }

    /**
     * change the owner of the object
     * any calling function should make sure that taking setting the owner is allowed
     * and that all user values
     * TODO Prio 2 review sql and object field compare of user and standard
     * @param int $new_owner_id the id of the user who gets the object
     * @param user_message $msg with the user who has requested the change and to report a failed write
     * @param bool $must_exist if false no error message is created if the value or result does not exist
     * @param bool $with_content true to write this object as the new owner sees it to the standard row too
     * @return bool true if the owner is succesful set
     */
    function set_owner(
        int          $new_owner_id,
        user_message $msg,
        bool         $must_exist = true,
        bool         $with_content = false
    ): bool
    {
        log_debug($this->dsp_id() . ' to ' . $new_owner_id);

        $result = false;
        // the verdict of this owner change, merged into $msg right away, because a message that
        // the caller has collected before must not turn a successful owner change into a failure
        $own_msg = new user_message($msg->usr);
        if ($this->has_id() > 0 and $new_owner_id > 0) {
            // load the standard db row
            $get_msg = new user_message($msg->usr); // the verdict of the load, not reported if the row may be missing
            $db_std = $this->standard_row($get_msg);

            // a standard row that cannot be loaded cannot get a new owner, and the load problem
            // is only an error for the caller if the row is expected to exist (see must_exist)
            if (!$get_msg->is_ok()) {
                if ($must_exist) {
                    $own_msg->merge($get_msg);
                }
            } else {
                $new_owner = new user();
                $is_written = false;
                if ($new_owner->load_by_id($new_owner_id, $own_msg) == 0) {
                    $own_msg->add(msg_id::OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => new library()->class_to_name(user::class),
                        msg_id::VAR_ID => (string)$new_owner_id
                    ]);
                } elseif ($db_std->owner_id() == $new_owner_id) {
                    // the standard row has already this owner, so there is nothing to write
                    $is_written = true;
                } else {
                    $is_written = $this->write_owner($new_owner, $db_std, $with_content, $own_msg);
                }

                // update the current object and continue as the new owner like sandbox::set_owner,
                // so that e.g. del removes the user row of the new owner and not of the requester
                if ($is_written and $own_msg->is_ok()) {
                    $this->owner_id = $new_owner_id;
                    if ($this->get_user()->id() != $new_owner_id) {
                        $this->set_user($new_owner);
                    }
                    $result = true;
                }
            }

        }
        $msg->merge($own_msg);
        return $result;
    }

    /**
     * write the new owner to the standard row with the change log entry
     *
     * @param user $new_owner the user who gets the object
     * @param sandbox_multi $db_std the standard row before the change, which gets the old owner as the user
     * @param bool $with_content true to write this object as the new owner sees it to the standard row too
     * @param user_message $msg with the user who has requested the change and to report a failed write
     * @return bool true if the new owner has been written
     */
    private function write_owner(
        user          $new_owner,
        sandbox_multi $db_std,
        bool          $with_content,
        user_message  $msg
    ): bool
    {
        global $db_con;

        $result = false;
        // the owner is the user of the standard row, so the change is written like a
        // change of the user (see db_fields_changed) and not via save, which compares
        // with a db row of the same user and would never detect the owner change;
        // a missing owner is compared as an empty user, so that the new owner is written
        $db_std->set_user($db_std->owner($msg) ?? new user());
        $std = $with_content ? clone $this : clone $db_std;
        $std->set_user($new_owner);
        $qp = $std->sql_update_owner($db_con->sql_creator(), $db_std, $msg);
        if ($qp != null) {
            $result = $db_con->update($qp, 'set owner of ' . $this->dsp_id(), $msg);
        } elseif ($msg->is_ok()) {
            $this->report_empty_write('owner change', $msg);
        }
        return $result;
    }

    /**
     * overwritten by a result, whose row is selected by the formula and the phrases
     * @param user_message $msg to report that the row cannot be loaded
     * @return sandbox_multi the standard row of this object as it is in the database
     */
    protected function standard_row(user_message $msg): sandbox_multi
    {
        $result = $this->clone_reset();
        $result->load_standard($this->id(), $msg);
        return $result;
    }

    /**
     * create the sql function that writes the user of this object as the new owner of the standard row;
     * the change log names the requesting user of the message, e.g. the admin, and not the new owner
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_multi $db_std the standard row before the change, whose user is the old owner
     * @param user_message $msg with the requesting user and to report that this user is missing
     * @return sql_par|null the sql function and its call or null if only the key fields differ or the user is missing
     */
    function sql_update_owner(sql_creator $sc, sandbox_multi $db_std, user_message $msg): sql_par|null
    {
        $result = null;
        if ($msg->has_user_for($this->dsp_id())) {
            $sc_par_lst = new sql_type_list([sql_type::LOG, sql_type::UPDATE, sql_type::REQUESTING_USER]);
            // the owner is written to the standard row, so a user row of e.g. the changer must not drop the owner field
            $std = clone $this;
            $std->usr_cfg_id = null;
            $result = $std->sql_write($sc, $db_std, $std->db_fields_all(), $msg, $sc_par_lst);
        }
        return $result;
    }

    /**
     * true if no other user has modified the object
     * assuming that in this case no confirmation from the other users for an object change is needed
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function not_changed(user_message $msg): bool
    {
        $result = true;
        log_debug($this->id() . ' by someone else than the owner ' . $this->owner_id());

        $lib = new library();
        $other_usr_id = $this->changer($msg);
        if ($other_usr_id > 0) {
            $result = false;
        }

        log_debug($this->id() . ' is ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * true if no one has used the object
     * TODO Prio 1 if this has been used for calculation, this is also used
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function not_used(user_message $msg): bool
    {
        $result = true;
        log_debug($this->id());

        $lib = new library();
        $using_usr_id = $this->median_user($msg);
        if ($using_usr_id > 0) {
            $result = false;
        }

        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * create the sql statement to get the users that has changed to sandbox object
     * used for a group, because the values and results use sandbox_value::load_sql_changer
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the sql statement and the parameters to get the users that have changed the sandbox object
     */
    function load_sql_changer(sql_creator $sc): sql_par
    {
        $ext = 'changer';
        if ($this->owner_id() > 0) {
            $ext .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        // e.g. a group is stored in one table per id type, so the user table e.g. user_groups_prime is selected
        // and the user parameter is added only after the name has been created like in load_sql_user_changes
        $sc_par_lst = new sql_type_list([$this->table_type()]);
        $qp = new sql_par($this::class, $sc_par_lst, $ext);
        $sc_par_lst->add(sql_type::USER);
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(array(user_db::FLD_ID));
        $sc->add_where($this->id_field(), $this->id());
        if ($this->owner_id() > 0) {
            $sc->add_where(user_db::FLD_ID, $this->owner_id(), sql_par_type::INT_NOT);
        }
        if ($this->has_excluded_field()) {
            $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        }
        // a translation e.g. of a group name is no change, so only the row of the default language counts
        $sc->add_where_default_language();
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * if the object has been changed by someone else than the owner the user id is returned
     * but only return the user id if the user has not also excluded it
     * @param user_message $msg to enrich with problems and suggested solutions
     * @returns int the user id of someone who has changed the object, but is not owner
     */
    function changer(user_message $msg): int
    {
        log_debug($this->dsp_id());

        global $db_con;

        $user_id = 0;
        $db_con->set_class($this::class);
        $db_con->set_usr($this->get_user()->id);
        $qp = $this->load_sql_changer($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row) {
            $user_id = $db_row[user_db::FLD_ID];
        }

        log_debug('is ' . $user_id);
        return $user_id;
    }

    /**
     * create an SQL statement to get a list of all user that have ever changed the object
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_of_users_that_changed(sql_creator $sc): sql_par
    {
        // a value or result is stored in one table per id field count and value type,
        // so both select the user sandbox table e.g. user_values_prime
        $sc_par_lst = new sql_type_list([$this->table_type(), $this->value_type()]);

        // a prime value has one id field per phrase, whereas every group is selected by its
        // group id, so the id fields decide the query name, the select and the where condition
        $id_flds = $this->id_field();
        $id_ext = is_array($id_flds) ? $this->table_extension() : '';

        // the query name ends with 'user_list' like the sandbox query of the same name, so the
        // user table is added to the parameters only after the name has been created
        $qp = new sql_par($this::class, $sc_par_lst, '', $id_ext);
        $qp->name .= 'user_list';
        $sc_par_lst->add(sql_type::USER);

        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_id_field($id_flds);
        // not e.g. the email of the user, which the read user of the database cannot read (db_grants_read.sql)
        $sc->set_join_fields(
            array(user_db::FLD_ID, user_db::FLD_NAME),
            user::class,
            user_db::FLD_ID,
            user_db::FLD_ID);
        if (is_array($id_flds)) {
            $this->load_sql_where_id($qp, $sc, true);
        } else {
            $sc->add_where($id_flds, $this->id());
        }
        if ($this->has_excluded_field()) {
            $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        }
        // a translation is no change of the object e.g. of a group name, so like sandbox::load_sql_of_users_that_changed
        // only the row of the default language counts (no condition for values and results without a language key)
        $sc->add_where_default_language();

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * @return user_list a list of all user that have ever changed the object
     */
    function changed_by(user_message $msg): user_list
    {
        log_debug($this->dsp_id());

        global $db_con;

        $usr_id_lst = array();
        $result = new user_list($this->get_user());

        // add object owner, but only a known one, because an empty id breaks the id list of the user load
        if ($this->owner_id() > 0) {
            $usr_id_lst[] = $this->owner_id();
        }
        $qp = $this->load_sql_of_users_that_changed($db_con->sql_creator());
        $db_usr_lst = $db_con->get($qp, $msg, 'sandbox user list');
        foreach ($db_usr_lst as $db_usr) {
            if ($db_usr[user_db::FLD_ID] > 0) {
                $usr_id_lst[] = $db_usr[user_db::FLD_ID];
            }
        }
        $result->load_by_ids($db_con, $usr_id_lst, $msg);

        return $result;
    }

    /**
     * true if no else one has used the object
     * TODO Prio 2 if this should be true if no one else has been used this object e.g. for calculation
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function used_by_someone_else(user_message $msg): bool
    {
        $result = true;
        log_debug($this->id());

        $lib = new library();
        log_debug('owner is ' . $this->owner_id() . ' and the change is requested by ' . $this->get_user()->id);
        if ($this->owner_id() == $this->get_user()->id or $this->owner_id() <= 0) {
            $changer_id = $this->changer($msg);
            // removed "OR $changer_id <= 0" because if no one has changed the object jet does not mean that it can be changed
            log_debug('changer is ' . $changer_id . ' and the change is requested by ' . $this->get_user()->id);
            if ($changer_id == $this->get_user()->id or $changer_id <= 0) {
                $result = false;
            }
        }

        log_debug(': ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * @return bool true if the user is the owner and no one else has changed the object
     *              because if another user has changed the object and the original value is changed,
     *              maybe the user object also needs to be updated
     */
    function can_change(): bool
    {
        $result = false;

        $lib = new library();
        // if the user who wants to change it, is the owner, he can do it
        // or if the owner is not set, he can do it (and the owner should be set, because every object should have an owner)
        log_debug('owner is ' . $this->owner_id() . ' and the change is requested by ' . $this->get_user()->id);
        if ($this->owner_id() == $this->get_user()->id or $this->owner_id() <= 0) {
            $result = true;
        }

        log_debug($this::class . $lib->dsp_bool($result));
        return $result;
    }


    /*
     * save helper - user sandbox
     */

    function is_numeric(): bool
    {
        return false;
    }

    function is_time_value(): bool
    {
        return false;
    }

    function is_text_value(): bool
    {
        return false;
    }

    function is_geo_value(): bool
    {
        return false;
    }

    /**
     * @return bool true if a record for a user-specific configuration already exists in the database
     */
    function has_usr_cfg(): bool
    {
        $result = false;
        $lib = new library();
        if ($this->usr_cfg_id > 0) {
            $result = true;
        }

        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * simply remove a user adjustment without check
     * log a system error if a technical error has occurred
     *
     * @return bool true if user sandbox row has successfully been deleted
     */
    function del_usr_cfg_exe($db_con): bool
    {
        log_debug($this->dsp_id() . ' und user ' . $this->get_user()->name);
        $lib = new library();
        // a local buffer, because this function reports a failed delete only to the admin log;
        // TODO Prio 2 take the user_message of the caller like the sandbox twin del_usr_cfg_exe
        $usr_msg = new user_message();
        $class_name = $lib->class_to_name($this::class);

        $result = false;
        $action = 'Deletion of user ' . $class_name . ' ';
        $msg_failed = $this->id() . ' failed for ' . $this->get_user()->name;

        $db_con->set_class($this::class, true);
        try {
            // with the change log entry (e.g. value_delete_log_user), like del_usr_cfg
            $qp = $this->sql_delete_user_row($db_con->sql_creator(), $usr_msg, new sql_type_list([sql_type::LOG]));
            $db_con->delete($qp, $this::class . ' user exclusions', $usr_msg);
            $msg = $usr_msg->get_message();
            if ($msg == '') {
                $this->usr_cfg_id = null;
                $result = true;
                // after removing the user sandbox row switch off the sandbox usage
                // of the user if no user sandbox row is left
                $this->get_user()->check_sandbox_usage($db_con, $usr_msg);
            } else {
                log_err($action . $msg_failed . ' because ' . $msg);
            }
        } catch (Exception $e) {
            log_err($action . $msg_failed . ' because ' . $e);
        }
        return $result;
    }

    /**
     * remove user adjustment and log it (used by user.php to undo the user changes)
     * the log entry and the delete are one sql function (e.g. value_delete_log_user), see del_exe
     * @param user_message $msg to report to the requesting user why the undo has failed
     */
    function del_usr_cfg(user_message $msg): bool
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        global $db_con;

        if ($this->is_id_set() and $this->get_user()->id() > 0) {
            $db_con->usr_id = $this->get_user()->id();
            $qp = $this->sql_delete_user_row($db_con->sql_creator(), $msg, new sql_type_list([sql_type::LOG]));
            $db_con->delete($qp, 'del and log user ' . $this->dsp_id(), $msg);
            if ($msg->is_ok()) {
                $this->usr_cfg_id = null;
                // after removing the user sandbox row switch off the sandbox usage
                // of the user if no user sandbox row is left
                $this->get_user()->check_sandbox_usage($db_con, $msg);
            }
        } else {
            log_err('The database ID and the user must be set to remove a user-specific modification of ' . $class_name . '.', $this::class . '->del_usr_cfg');
        }

        return $msg->is_ok();
    }

    /**
     * create a database record to save user-specific settings for a user sandbox object
     * TODO Prio 2 combine the reread and the adding in a commit transaction; same for all db change transactions
     * @return bool false if the creation has failed and true if it was successful or not needed
     */
    protected function add_usr_cfg(user_message $msg, string $class = self::class): bool
    {
        global $db_con;
        $result = true;
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);


        if (!$this->has_usr_cfg()) {
            $lib = new library();
            $class = $lib->class_to_name($class);

            if ($this->is_named_obj()) {
                log_debug('for "' . $this->dsp_id() . ' und user ' . $this->get_user()->name);
            } elseif ($this->is_link_obj()) {
                if (isset($this->fob) and isset($this->tob)) {
                    log_debug('for "' . $this->fob->name . '"/"' . $this->tob->name . '" by user "' . $this->get_user()->name . '"');
                } else {
                    log_debug('for "' . $this->id() . '" and user "' . $this->get_user()->name . '"');
                }
            } else {
                log_err('Unknown user sandbox type ' . $class_name . ' in ' . $class, $class . '->log_add');
            }

            // check again if there ist not yet a record
            $db_con->set_class($class, true);
            $qp = new sql_par($class);
            $qp->name = $class . '_add_usr_cfg';
            $db_con->set_name($qp->name);
            $db_con->set_usr($this->get_user()->id());
            $db_con->set_where_std($this->id());
            $qp->sql = $db_con->select_by_set_id();
            $qp->par = $db_con->get_par();
            $db_row = $db_con->get1($qp, $msg);
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                $this->usr_cfg_id = $db_row[$this->id_field()];
            }
            if (!$this->has_usr_cfg()) {
                // create an entry in the user sandbox
                $db_con->set_class(sql_db::TBL_USER_PREFIX . $class);
                $db_con->set_usr($this->get_user()->id);
                $qp = $this->sql_insert($db_con->sql_creator(), $msg, new sql_type_list([sql_type::USER]));
                $db_con->insert($qp, 'add user-specific value', $msg);
                if (!$msg->is_ok()) {
                    log_err_msg('Insert of ' . sql_db::USER_PREFIX . $class . ' failed.', $msg);
                    $result = false;
                } else {
                    $this->usr_cfg_id = $msg->get_row_id();
                }
            }
        }
        return $result;
    }

    /**
     * check again if there is not yet a record
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if the user has done some personal changes on this object
     */
    protected function check_usr_cfg(user_message $msg): bool
    {
        global $db_con;
        $result = false;

        log_debug('for "' . $this->dsp_id() . ' und user ' . $this->get_user()->dsp_id());

        // check again if there ist not yet a record
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_user_changes($sc);
        $db_con->usr_id = $this->get_user()->id;
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->usr_cfg_id = $db_row[$this->id_field()];
            if ($this->has_usr_cfg()) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * check if the database record for the user-specific settings can be removed
     * TODO Prio 2 separate the query parameter creation and add a unit test
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool false if the deletion has failed and true if it was successful or not needed
     */
    protected function del_usr_cfg_if_not_needed(user_message $msg): bool
    {

        global $db_con;
        $result = true;

        // TODO Prio 2 check if next line is working
        //if ($this->has_usr_cfg) {

        // check again if there ist not yet a record
        $qp = $this->load_sql_user_changes($db_con->sql_creator());
        $db_con->usr_id = $this->get_user()->id;
        $usr_cfg_row = $db_con->get1($qp, $msg);
        if ($usr_cfg_row) {
            log_debug('check for "' . $this->dsp_id() . ' und user ' . $this->get_user()->name . ' with (' . $qp->sql . ')');
            $id = $this->id_field();
            if (is_array($id)) {
                $id_used = $id[0];
            } else {
                $id_used = $id;
            }
            if ($usr_cfg_row[$id_used] > 0) {
                if ($this->no_usr_fld_used($this->all_sandbox_fields(), $usr_cfg_row)) {
                    $result = $this->del_usr_cfg_exe($db_con);
                }
            }
        }
        //}

        // don't throw an error message if another account has removed the user sandbox row in the meantime
        if (!$this->has_usr_cfg()) {
            $result = true;
        }

        return $result;
    }

    /**
     * check if the database row with the user-specific data is still needed
     *
     * @param array $fld_lst all potential user-specific fields of the object
     * @param array $db_row the database record of the user table
     * @return bool true if no field contain any user overwrite
     */
    protected function no_usr_fld_used(array $fld_lst, array $db_row): bool
    {
        $result = true;
        foreach ($fld_lst as $field_name) {
            if ($db_row[$field_name] != '') {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * remove all user setting that are not needed any more based on the new standard object
     * TODO Prio 2 review
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function usr_cfg_cleanup(sandbox_multi $std, user_message $msg): string
    {
        $result = '';
        log_debug($this->dsp_id());

        // get a list of users that have a user cfg of this object
        $usr_lst = $this->changed_by($msg);
        foreach ($usr_lst as $usr) {
            // remove the usr cfg if not needed any more
            $this->del_usr_cfg_if_not_needed($msg);
        }

        log_debug('for ' . $this->dsp_id() . ': ' . $result);
        return $result;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new value or result to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        // clone the parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::INSERT);
        // create an empty sandbox object but of the same type and with the same user to detect the fields that should be written
        $sbx_empty = $this->cloned(null);
        // TODO Prio 1 activate next line for a new sandbox object the owner should be set, so remove the user id to force writing the user
        $sbx_empty->set_user($this->get_user()->clone_reset());
        // get a list of all fields that could potentially be updated
        $all_fields = $this->db_fields_all();
        return $this->sql_write($sc, $sbx_empty, $all_fields, $msg, $sc_par_lst_used);
    }


    /*
     * log
     */

    /**
     * create and fill a change log entry for adding a multi table object
     * for all not named objects like links, this function is overwritten
     * e.g. that the user can see "added formula 'scale millions' to word 'mio'"
     *
     * @param user_message $msg to report a failed change log write to the requesting user
     * @return change|change_value|changes_norm|changes_big the change log object with the basic parameters set
     */
    function log_add(user_message $msg): change|change_value|changes_norm|changes_big
    {
        log_debug($this->dsp_id());
        $log = $this->log_object($msg);
        return $this->log_add_common($log, $msg);
    }

    /**
     * set the common parameters to log an insert of a value, result or group object and execute it
     * @param change|change_value $log with the target table set
     * @param user_message $msg to report a failed change log write to the requesting user
     * @return change|change_value with the log id set
     */
    protected function log_add_common(change|change_value $log, user_message $msg): change|change_value
    {
        $lib = new library();
        $log->set_action(change_actions::ADD, $msg);
        // a value, result or group is always identified by the group name
        $log->set_field($lib->class_to_name(group::class) . '_name', $msg);
        $log->old_value = null;
        $log->new_value = $this->name();
        $log->row_id = 0;
        $log->add($msg);
        return $log;
    }

    /**
     * set the log entry parameter for a new link object
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_link_add(user_message $msg): change_link
    {
        log_err_msg('The dummy parent method log_link_add has been called for '
            . $this::class . ', which should never happen', $msg);
        return new change_link($this->get_user());
    }

    /**
     * create a log object for an update of an object field
     */
    function log_upd_field(user_message $msg): change
    {
        log_debug($this->dsp_id());
        $log = new change($this->get_user());
        return $this->log_upd_common($log, $msg);
    }

    /**
     * create a log object for an update of an object field
     * e.g. that the user can see >value name change from "inhabitants, Switzerland" to "Swiss inhabitants"<
     * @return change|change_value|changes_norm|changes_big with the settings to log the changes of this object
     */
    function log_upd(user_message $msg): change|change_value|changes_norm|changes_big
    {
        log_debug($this->dsp_id());
        $log = $this->log_object($msg);
        return $this->log_upd_common($log, $msg);
    }

    /**
     * @param user_message $msg to report a change log entry that cannot be written
     * @return change|change_value|changes_norm|changes_big the log object matching the value type
     */
    function log_object(user_message $msg): change|change_value|changes_norm|changes_big
    {
        if ($this->is_prime()) {
            $log = $this->log_prime($msg);
        } elseif ($this->is_big()) {
            $log = $this->log_big($msg);
        } else {
            $log = $this->log_norm($msg);
        }
        return $log;
    }

    function log_named_id_object(): change|change_value|changes_norm|changes_big
    {
        if ($this->is_prime()) {
            $log = new change($this->get_user());
        } elseif ($this->is_big()) {
            $log = new changes_big($this->get_user());
        } else {
            $log = new changes_norm($this->get_user());
        }
        return $log;
    }

    /**
     * set the log entry parameter for a group object with a bigint key
     * for all not named objects like links, this function is overwritten
     * e.g. that the user can see "added formula 'scale millions' to word 'mio'"
     *
     * @param user_message $msg to report a change log entry that cannot be written
     * @return change|change_value the change log object with the basic parameters set
     */
    private function log_prime(user_message $msg): change|change_value
    {
        if ($this::class == group::class) {
            $log = new change($this->get_user());
        } else {
            if ($this->is_numeric()) {
                $log = new change_values_prime($this->get_user());
            } elseif ($this->is_time_value()) {
                $log = new change_values_time_prime($this->get_user());
            } elseif ($this->is_text_value()) {
                $log = new change_values_text_prime($this->get_user());
            } elseif ($this->is_geo_value()) {
                $log = new change_values_geo_prime($this->get_user());
            } else {
                $log = new change_values_prime($this->get_user());
            }
        }
        $class = (new library())->class_to_name($this::class);
        $log->set_table($class . sql_db::TABLE_EXTENSION, $msg);
        return $log;
    }

    /**
     * similar to log_prime but ...
     * ... set the log entry parameter for a group object with a 512bit key
     *
     * @param user_message $msg to report a change log entry that cannot be written
     * @return change|change_value the change log object with the basic parameters set
     */
    private function log_norm(user_message $msg): change|change_value
    {
        log_debug($this->dsp_id());

        if ($this::class == group::class) {
            $log = new changes_norm($this->get_user());
        } else {
            if ($this->is_numeric()) {
                $log = new change_values_norm($this->get_user());
            } elseif ($this->is_time_value()) {
                $log = new change_values_time_norm($this->get_user());
            } elseif ($this->is_text_value()) {
                $log = new change_values_text_norm($this->get_user());
            } elseif ($this->is_geo_value()) {
                $log = new change_values_geo_norm($this->get_user());
            } else {
                $log = new change_values_norm($this->get_user());
            }
        }
        $class = (new library())->class_to_name($this::class);
        $log->set_table($class . sql_db::TABLE_EXTENSION . sql_type::NORM->extension(), $msg);
        return $log;
    }

    /**
     * similar to log_prime but ...
     * * ... set the log entry parameter for a group object with a text key
     *
     * @param user_message $msg to report a change log entry that cannot be written
     * @return changes_big|change_values_big|change_values_time_big|change_values_text_big|change_values_geo_big the change log object with the basic parameters set
     */
    private function log_big(user_message $msg): changes_big|change_values_big|change_values_time_big|change_values_text_big|change_values_geo_big
    {
        log_debug($this->dsp_id());

        if ($this::class == group::class) {
            $log = new changes_big($this->get_user());
        } else {
            if ($this->is_numeric()) {
                $log = new change_values_big($this->get_user());
            } elseif ($this->is_time_value()) {
                $log = new change_values_time_big($this->get_user());
            } elseif ($this->is_text_value()) {
                $log = new change_values_text_big($this->get_user());
            } elseif ($this->is_geo_value()) {
                $log = new change_values_geo_big($this->get_user());
            } else {
                $log = new change_values_big($this->get_user());
            }
        }
        $class = (new library())->class_to_name($this::class);
        $log->set_table($class . sql_db::TABLE_EXTENSION . sql_type::BIG->extension(), $msg);
        return $log;
    }

    /**
     * set the main log entry parameters for updating one field
     * @param user_message $msg to report why the change is logged to the user overlay table
     */
    private function log_upd_common($log, user_message $msg)
    {
        $lib = new library();
        $class = $lib->class_to_name($this::class);
        log_debug($this->dsp_id());
        $log->set_user($this->get_user());
        $log->set_action(change_actions::UPDATE, $msg);
        if ($this->can_change()) {
            // TODO Prio 2 add the table exceptions from sql_db
            $log->set_table($class . sql_db::TABLE_EXTENSION, $msg);
        } else {
            $log->set_table(sql_db::TBL_USER_PREFIX . $class . sql_db::TABLE_EXTENSION, $msg);
        }

        return $log;
    }

    /**
     * dummy function definition that will be overwritten by the child object
     * check if the user requested a preserved name and if yes return a message to the user
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check_preserved(user_message $msg): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'check_preserved',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }

    /**
     * @return change_log the object that is used to log the user changes
     */
    function log_value_object(): change_log
    {
        if ($this->is_prime()) {
            return new change_values_prime($this->get_user());
        } elseif ($this->is_big()) {
            return new change_values_big($this->get_user());
        } else {
            return new change_values_norm($this->get_user());
        }
    }


    /*
     * save helper - save fields
     */

    /**
     * check if the sandbox can be added to the database
     * @param user_message|Message $msg including suggested solutions if something is missing e.g. the user
     * @return  bool true if the value or result can be added to the database
     */
    function db_ready(user_message|Message $msg): bool
    {
        if ($this->id == null) {
            $msg->add(msg_id::VALUE_ID_MISSING,
                [msg_id::VAR_VALUE => $this->dsp_id()]);
        }
        if ($this->get_user() == null) {
            $msg->add(msg_id::USER_MISSING,
                [msg_id::VAR_NAME => $this->dsp_id()]);
        }
        return $msg->is_ok();
    }

    /**
     * dummy function to save all updated word fields, which is always overwritten by the child class
     */
    function save_fields(sql_db $db_con, sandbox_multi $db_rec, sandbox_multi $std_rec): string
    {
        return log_missing_overwrite('save_fields', $this::class);
    }

    /**
     * create the sql statement to update a value in the database
     * to be overwritten by a child object
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $fld_val_typ_lst list of field names, values and sql types additional to the standard id and name fields
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update_multi(
        sql_creator   $sc,
        array         $fld_val_typ_lst = [],
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $sc->set_class($this::class, $sc_par_lst);
        $qp = new sql_par($this::class, $sc_par_lst);
        $qp->name .= sql::NAME_SEP . sql_creator::FILE_UPDATE;
        $sc->set_name($qp->name);
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->set($fld_val_typ_lst);
        $qp->sql = $sc->create_sql_update($this->id_field(), $this->id(), $fvt_lst);
        $values = $sc->get_values($fld_val_typ_lst);
        $values[] = $this->id();
        $par_values = [];
        foreach (array_keys($values) as $i) {
            if ($values[$i] != sql::NOW) {
                $par_values[$i] = $values[$i];
            }
        }

        $qp->par = $par_values;
        return $qp;
    }

    /**
     * create the sql statement to delete a value in the database
     * similar to sandbox/sql_delete, but additional for prime or big tables
     * TODO Prio 2 check if user-specific overwrites can be deleted
     * TODO Prio 2 check if can be moved to sandbox_value object
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_delete(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::DELETE);
        // set the query name
        $qp = $this->sql_common($sc, $sc_par_lst_used);
        // the removal of a translation without name is logged with the description, which is another function
        $is_trl_log = ($sc_par_lst_used->incl_log() and $this->is_translation());
        if ($is_trl_log and $this->translation_log_field() != $this->name_field()) {
            $qp->name .= sql::NAME_SEP . $this->translation_log_field();
            $sc->set_name($qp->name);
        }
        // delete the user overwrite
        // but if the excluded user overwrites should be deleted the overwrites for all users should be deleted
        if ($sc_par_lst_used->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst_used->add(sql_type::NAMED_PAR);
            $qp = $this->sql_delete_and_log($sc, $qp, $msg, $sc_par_lst_used);
        } else {
            $id_lst = $this->id_or_lst();
            if ($sc_par_lst_used->is_usr_tbl() and !$sc_par_lst_used->exclude_sql()) {
                if (is_array($id_lst)) {
                    $id_lst[] = $this->get_user_id();
                } else {
                    $id_lst = [$id_lst, $this->get_user_id()];
                }
                $qp->sql = $sc->create_sql_delete(
                    [$this->id_field(), user_db::FLD_ID], $id_lst, $sc_par_lst_used);
            } else {
                $qp->sql = $sc->create_sql_delete($this->id_field(), $id_lst, $sc_par_lst_used);
            }
            if (is_array($id_lst)) {
                $qp->par = $id_lst;
            } else {
                $qp->par = [$id_lst];
            }
            // the language of a translation is the last parameter (sql_creator::and_language)
            if ($this->is_translation() and $sc_par_lst_used->is_usr_tbl()) {
                $qp->par[] = $this->lan_id;
            }
        }
        return $qp;
    }

    /**
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    private function sql_delete_and_log(
        sql_creator   $sc,
        sql_par       $qp,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        // set some var names to shorten the code lines
        $ext = sql::NAME_SEP . sql_creator::FILE_DELETE;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;
        // the removal of a translation is logged with its name or, without name, with its description
        $name_fld = $this->translation_log_field();
        $log_txt = $this->translation_log_text();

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

        // use for prime the standard log table and for up to 16 phrases the norm table
        if ($sc_par_lst_log->is_prime()) {
            $sc_par_lst_log = $sc_par_lst_log->remove(sql_type::PRIME);
        } elseif (!$sc_par_lst_log->is_big()) {
            $sc_par_lst_log->add(sql_type::NORM_EXT);
        }

        // create the queries for the log entries
        $func_body_change = '';

        // the user who has requested the delete of the row of another user e.g. the admin who sets a new owner
        $log_usr = $msg->log_user($sc_par_lst, $this->get_user());
        if ($sc_par_lst->has_requesting_user()) {
            $fvt_lst_out->add_field(sql::FLD_LOG_REQ_USER, $log_usr->id(), sql_par_type::INT);
        }

        // create the insert log statement for the field of the loop
        $log = new change($log_usr);
        $log->set_class($this::class, $msg);
        // the language of a translation, which a value never has (sql_creator::log_language)
        if ($this->is_translation()) {
            $log->language_id = $sc->log_language();
        }
        if ($this->is_named_obj()) {
            $log->set_field($name_fld, $msg);
            $log->old_value = $log_txt;
            $log->new_value = null;
        }

        $sc_log = clone $sc;
        // TODO Prio 2 replace dummy value table with an enum value
        if ($this->is_named_obj()) {
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $name_fld, '', $name_fld, $id_val);
        } else {
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst_log, $ext, '', '', $id_val);
        }

        // TODO Prio 2 get the fields used in the change log sql from the sql
        $func_body_change .= ' ' . $qp_log->sql . ';';

        // add the user_id if needed
        $fvt_lst_out->add_field(
            user_db::FLD_ID,
            $this->get_user_id(),
            sql_par_type::INT);

        // add the change_action_id if needed
        $fvt_lst_out->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::DELETE),
            sql_par_type::INT_SMALL);

        if ($this->is_named_obj()) {
            // add the field_id of the field actually changed if needed
            $fvt_lst_out->add_field(
                sql::FLD_LOG_FIELD_PREFIX . $name_fld,
                $sys->typ_lst->cng_fld->id($table_id . $name_fld),
                sql_par_type::INT_SMALL);

            // add the db field value of the field actually changed if needed
            $fvt_lst_out->add_field(
                $name_fld,
                $log_txt,
                sql_par_type::TEXT);
        }

        // the language of a translation selects the user row to delete and is part of the change log entry
        if ($this->is_translation()) {
            $fvt_lst_out->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
        }

        // add the row id of the standard table for user overwrites
        if ($sc_par_lst->is_big()) {
            $id_typ = sql_par_type::TEXT;
        } elseif ($sc_par_lst->is_prime()) {
            $id_typ = sql_par_type::INT;
        } else {
            $id_typ = sql_par_type::TEXT;
        }
        $fvt_lst_out->add_field(
            $this->id_field(),
            $this->id(),
            $id_typ);

        $sql .= ' ' . $func_body_change;

        // create the actual delete or exclude statement
        $sc_delete = clone $sc;
        $sc_par_lst_del = clone $sc_par_lst;
        $sc_par_lst_del->add(sql_type::DELETE);
        $sc_par_lst_del->add(sql_type::NAMED_PAR);
        $qp_delete = $this->sql_common($sc_delete, $sc_par_lst_sub);;
        $qp_delete->sql = $sc_delete->create_sql_delete(
            $id_fld, $id_val, $sc_par_lst_sub);
        // add the insert row to the function body
        $sql .= ' ' . $qp_delete->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the call
        $qp_func = clone $qp;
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

        // create the prepared function call with the name of the function, which can have the field of the log as suffix
        // e.g. for the removal of a translation without name (sql_delete)
        // the values e.g. the stored name are given by pg_execute and never become part of the sql (sql injection)
        return $sc->sql_call($qp, $qp->name, $fvt_lst_out);
    }

    /**
     * the common part of the sql_insert, sql_update and sql_delete functions
     * in most cases overwritten by the child object
     * TODO Prio 2 include the sql statements to log the changes
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par prepared sql parameter object with the name set
     */
    protected function sql_common(sql_creator $sc, sql_type_list $sc_par_lst): sql_par
    {
        $qp = new sql_par($this::class, $sc_par_lst);

        // update the sql creator settings
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);

        return $qp;
    }


    /*
     * translation
     */

    // the load, save and ownership change of the translations are in sandbox_translation like for sandbox,
    // which uses the texts of a child object given here e.g. the name and description of a group;
    // the sql_common of the child object adds the language to the statement e.g. group::sql_common

    /**
     * @return bool true if this object writes the user row of another language than the default
     *              e.g. the German name of a group (translation_object)
     */
    function is_translation(): bool
    {
        return $this->lan_id != languages::DEFAULT_ID;
    }

    /**
     * @return array the json fields of the texts that can be translated; empty for an object without texts
     *               e.g. a value, so the code of the translations does nothing for it; overwritten e.g. by group
     */
    function translation_fields(): array
    {
        return [];
    }

    /**
     * @return bool true if this object has texts to translate and its user table has a row per language
     */
    function is_translatable(): bool
    {
        return new sandbox_translation()->is_translatable($this);
    }

    /**
     * @return bool true if this object has texts in another language to save e.g. of an import
     */
    function has_translations(): bool
    {
        return ($this->trl_lst != null and !$this->trl_lst->is_empty());
    }

    /**
     * create the sql statement to load the translations of this object of all users,
     * which are the rows of the user table of its table type in another language than the default
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the ids of many objects of the same table to load them with one query, empty for this object only
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_translations(sql_creator $sc, array $ids = []): sql_par
    {
        return new sandbox_translation()->load_sql($this, $sc, new sql_type_list([$this->table_type()]), $ids);
    }

    /**
     * save the translations of this object e.g. of the import like sandbox::save_translations
     * @param user_message $msg to report a failed write
     * @return bool true if all translations have been saved
     */
    function save_translations(user_message $msg): bool
    {
        // used only once, because the save changes the rows
        $db_trl_lst = $this->db_trl_lst;
        $sbx_trl = $this->sbx_trl ?? new sandbox_translation();
        $this->db_trl_lst = null;
        $this->sbx_trl = null;
        return $sbx_trl->save($this, $msg, $db_trl_lst);
    }

    /**
     * @param translation $trl the texts of one language
     * @return sandbox_multi a copy of this object with only the id, the user, the language and the texts set,
     *                       which writes the user row of the language (is_translation)
     */
    function translation_object(translation $trl): sandbox_multi
    {
        return new sandbox_translation()->translation_object($this, $trl);
    }

    /**
     * set the texts of this object from a translation
     * overwritten by an object with texts e.g. group; nothing for an object without texts
     * @param translation $trl the texts of one language
     */
    function set_translation(translation $trl): void
    {
    }

    /**
     * @param array $db_row a row of load_sql_translations
     * @return translation the texts of the row; only the language for an object without texts
     */
    function translation_from_row(array $db_row): translation
    {
        return new translation($db_row[language::FLD_ID]);
    }

    /**
     * @return array the database fields of the texts that can be translated, which a child object sets
     */
    function translation_db_fields(): array
    {
        return [];
    }

    /**
     * @return string the field whose change log entry names a removed row, which a child object with a
     *                translation without name overwrites e.g. group
     */
    function translation_log_field(): string
    {
        return $this->name_field();
    }

    /**
     * @return string|null the text that the change log entry of a removed row shows
     */
    function translation_log_text(): ?string
    {
        return $this->name();
    }

    /*
     * dummy sql related function that are overwritten by the child objects
     */

    /**
     * dummy function that should always be overwritten by the child object
     * @return string
     */
    function name_field(): string
    {
        return log_missing_overwrite('name_field', $this::class);
    }

    /**
     * @return string the name given by a user, '' for an object without such a name; overwritten by a group
     */
    function name_given(): string
    {
        return '';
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


    /*
     * save helper - check id
     */

    /**
     * dummy function definition that will be overwritten by the child objects
     * check if the id parameters are supposed to be changed
     * @param sandbox_multi $db_rec the object data as it is now in the database
     * @return bool true if one of the object id fields have been changed
     */
    function is_id_updated(sandbox_multi $db_rec): bool
    {
        log_missing_overwrite('is_id_updated', $this::class);
        return false;
    }

    /**
     * check if the target key value already exists
     * overwritten in the word class for formula link words
     *
     * @return sandbox_multi object with id zero if no object with the same id is found
     */
    function get_obj_with_same_id_fields(user_message $msg): sandbox_multi
    {
        log_debug('check if target already exists ' . $this->dsp_id());
        $db_chk = clone $this;
        $db_chk->load_standard($this->id(), $msg); // TODO Prio 2 should not ADDITIONAL the user-specific load be called
        return $db_chk;
    }

    /**
     * @return string text that requests the user to use another name
     * overwritten in the word class for formula link words
     */
    function msg_id_already_used(): string
    {
        $msg = 'ERROR: msg_id_already_used not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }


    /*
     * save helper - check similar
     */

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * check if the unique key (not the db id) of two user sandbox object is the same if the object type is the same, so the simple case
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the objects represent the same
     */
    function is_same_std(object $obj_to_check): bool
    {
        log_missing_overwrite('is_same_std', $this::class);
        return false;
    }

    /**
     * check that the given object is by the unique keys the same as the actual object
     * handles the specials case that for each formula a corresponding word is created (which needs to be checked if this is really needed)
     * so if a formula word "millions" is not the same as the standard word "millions" because the formula word "millions" is representing a formula which should not be combined
     * in short: if two objects are the same by this definition, they are supposed to be merged
     */
    function is_same($obj_to_check): bool
    {
        global $sys;

        $result = false;

        /*
        if ($this::class == word::class and $obj_to_check::class == formula::class) {
            // special case if word should be created representing the formula it is a kind of same at least the creation of the word should be allowed
            if ($this->name == $obj_to_check->name) {
                $result = true;
            }
        } elseif ($this::class == word::class and $obj_to_check::class == word::class) {

        */
        if ($this::class == word::class) {
            // special case a word should not be combined with a word that is representing a formulas
            if ($this->name() == $obj_to_check->name()) {
                if (isset($this->type_id) and isset($obj_to_check->type_id)) {
                    if ($this->type_id == $obj_to_check->type_id) {
                        $result = true;
                    } else {
                        if ($obj_to_check::class == formula::class
                            and $this->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
                            // if one is a formula and the other is a formula link word, the two objects are representing the same formula object (but the calling function should use the formula to update)
                            $result = true;
                        } elseif ($this->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)
                            or $obj_to_check->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
                            // if one of the two words is a formula link and not both, the user should ge no suggestion to combine them
                            $result = false;
                        } else {
                            // a measure word can be combined with a measure scale word
                            $result = true;
                        }
                    }
                } else {
                    log_debug('The type_id of the two objects to compare are not set');
                    $result = true;
                }
            }
        } elseif ($this::class == $obj_to_check::class) {
            $result = $this->is_same_std($obj_to_check);
        }
        return $result;
    }

    /**
     * just to double-check if the get similar function is working correctly
     * so if the formulas "millions" is compared with the word "millions" this function returns true
     * in short: if two objects are similar by this definition, they should not be both in the database
     * @param null|object $obj_to_check the object used for the comparison
     * @return bool true if the objects represent the same
     */
    function is_similar(?object $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check != null) {
            //
            if ($this::class == $obj_to_check::class) {
                $result = $this->is_same_std($obj_to_check);
            } else {
                // create a synthetic unique index over words, phrase, verbs and formulas
                if (in_array($this::class, def::TERM_CLASSES)) {
                    if ($this->name() == $obj_to_check->name()) {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * check if an object with the unique key already exists
     * returns null if no similar object is found
     * or returns the object with the same unique key that is not the actual object;
     * any warning or error message needs to be created in the calling function
     * e.g. if the user tries to create a formula named "millions"
     *      but a word with the same name already exists, a term with the word "millions" is returned
     *      in this case the calling function should suggest the user to name the formula "scale millions"
     *      to prevent confusion when writing a formula where all words, phrases, verbs and formulas should be unique
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @returns sandbox_multi|null a filled object that has the same name or links the same objects
     *                  or null if nothing similar has been found
     */
    function get_similar(user_message $msg): sandbox_multi|null
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'get_similar',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return new sandbox_multi($this->get_user());
    }


    /*
     * add
     */

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * @param user_message $msg with status ok
     *                      or if something went wrong
     *                      the message that should be shown to the user
     *                      including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'add',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }

    /**
     * central ip user change block for the multi-user object branch (values), matching the
     * sandbox::save/del guard so a data change without login is refused on every write path
     * (frontend, api and import), not only per entry point; the requesting user is read from
     * the message where the entry point has set it (docs/llm/state-and-messages.md)
     *
     * @param user_message $msg with the user who has requested the change; the reject reason is added here
     * @return bool true if the change is blocked and the caller must abort the save or delete
     */
    protected function change_blocked(user_message $msg): bool
    {
        // a missing or empty requesting user means an entry point has missed the assignment,
        // which is an internal inconsistency and not a user error
        if ($msg->usr == null or $msg->usr->id() <= 0) {
            log_err('requesting user missing on the message for the change of ' . $this->dsp_id(),
                'change_blocked');
        }
        $blocked = false;
        if ($msg->usr != null and $msg->usr->is_blocked()) {
            $msg->add(msg_id::CHANGE_BLOCKED_FOR_IP_USER, []);
            $blocked = true;
        }
        return $blocked;
    }

    /*
     * save
     * TODO Prio 2 review and combine with value and result save functions
     *
     */

    function save(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        // init
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        // check the preserved names (only used for group names)
        if ($this->check_preserved($msg)) {

            // load the objects if needed
            if ($this->is_link_obj()) {
                $this->load_objects($msg);
            }

            // configure the global database connection object for the select, insert, update and delete queries
            $db_con->set_class($this::class);
            $db_con->set_usr($this->get_user()->id);

            // create an object to check possible duplicates
            $similar = null;

            // if a new object is supposed to be added check upfront for a similar object to prevent adding duplicates
            if ($this->needs_similar_check()) {
                log_debug('check possible duplicates before adding ' . $this->dsp_id());
                $similar = $this->get_similar($msg);
                if ($similar !== null) {
                    if ($similar->id() <> 0) {
                        // check that the get_similar function has really found a similar object and report potential program errors
                        if (!$this->is_similar($similar)) {
                            $msg->add(msg_id::SANDBOX_NOT_SIMILAR, [
                                msg_id::VAR_ID => $this->dsp_id(),
                                msg_id::VAR_ID_CHK => $similar->dsp_id()
                            ]);
                        } else {
                            // if similar is found set the id to trigger the updating instead of adding
                            $similar->load_by_id($similar->id, $msg); // e.g. to get the type_id
                            // prevent that the id of a formula is used for the word with the type formula link
                            if (get_class($this) == get_class($similar)) {
                                if ($this->is_same($similar)) {
                                    $this->id = $similar->id();
                                    $this->set_saved();
                                } else {
                                    // e.g. a group name that is already used for another phrase list
                                    $msg->merge($similar->id_used_msg($this));
                                }
                            } else {
                                if (!((get_class($this) == word::class and get_class($similar) == formula::class)
                                    or (get_class($this) == triple::class and get_class($similar) == formula::class))) {
                                    $msg->merge($similar->id_used_msg($this));
                                }
                            }
                        }
                    } else {
                        $similar = null;
                    }
                }
            }
        }

        // create a new object if nothing similar has been found
        if ($msg->is_ok()) {
            if (!$this->is_saved()) {
                log_debug('add');
                $this->add($msg);
            } else {
                // if the similar object is not the same as $this object, suggest renaming $this object
                if ($similar != null) {
                    log_debug('got similar and suggest renaming or merge');
                    // e.g. if a source already exists update the source
                    // but if a word with the same name of a formula already exists suggest a new formula name
                    if (!$this->is_same($similar)) {
                        $msg->merge($similar->id_used_msg($this));
                    }
                }

                // update the existing object
                if ($msg->is_ok()) {
                    log_debug('update');

                    // read the database values to be able to check if something has been changed;
                    // done first, because it needs to be done for user and general object values;
                    // clone_all, because the id hook of the reset would also reset the shared group of this object
                    $db_rec = $this->clone_all();
                    $db_rec->reset();
                    $db_rec->set_user($this->get_user());
                    if ($db_rec->load_by_id($this->id(), $msg) != $this->id()) {
                        $msg->add(msg_id::FAILED_RELOAD_OBJECT, [
                            msg_id::VAR_CLASS_NAME => $class_name,
                            msg_id::VAR_VAL_ID => $this->id()
                        ]);
                    } else {
                        log_debug('reloaded from db');
                        // a request carries only the fields it changes, e.g. a value change without the
                        // group description, so the other fields are taken over from the database row;
                        // fill never overwrites a field that the request has set (see sandbox::save)
                        $msg->merge($this->fill($db_rec, $this->get_user()));
                        if ($this->is_link_obj()) {
                            if (!$db_rec->load_objects($msg)) {
                                $msg->add(msg_id::FAILED_RELOAD_OBJECT, [
                                    msg_id::VAR_VALUE => $class_name,
                                    msg_id::VAR_NAME => $this->name()
                                ]);
                            }
                            // configure the global database connection object again to overwrite any changes from load_objects
                            $db_con->set_class($this::class);
                            $db_con->set_usr($this->get_user()->id);
                        }
                        // relevant is if there is a user config in the database
                        // so use this information to prevent
                        // the need to forward the db_rec to all functions
                        if ($db_rec->has_usr_cfg() and !$this->has_usr_cfg()) {
                            $this->usr_cfg_id = $db_rec->usr_cfg_id;
                        }
                    }

                    // load the common object
                    $std_rec = $this->clone_reset(true); // user must also be set to allow to take the ownership
                    $std_rec->set_user($this->get_user());
                    if ($msg->is_ok()) {
                        if (!$std_rec->load_standard($this->id(), $msg)) {
                            $msg->add(msg_id::DEFAULT_VALUES_RELOADING_FAILED, [msg_id::VAR_VALUE => $class_name]);
                        }
                    }

                    // for a correct user setting detection (function can_change) set the owner even if the object has not been loaded before the save
                    if ($msg->is_ok()) {
                        log_debug('standard loaded');

                        if ($this->owner_id() <= 0) {
                            $this->set_owner_id($std_rec->owner_id());
                        }
                    }

                    // if a problem has appeared up to here, don't try to save the values
                    // the problem is shown to the user by the calling interactive script
                    // TODO Prio 2 add function based saving
                    if ($msg->is_ok()) {
                        $this->save_changes($db_con, $db_rec, $std_rec, $msg);
                    }
                }
            }
            if (!$msg->is_ok()) {
                log_err($msg->get_last_message(), 'user_sandbox_' . $class_name . '->save');
            }
        }

        // the rows of the other languages after the row of the default language like sandbox::save
        if ($msg->is_ok()) {
            $this->save_translations($msg);
        }

        return $msg->is_ok();
    }


    /*
     * delete
     */

    /**
     * delete the complete object (the calling function del must have checked that no one uses this object)
     * the change log entry and the delete are one sql function (e.g. value_delete_log),
     * so a delete is never done without its log entry
     * @param user_message $msg to report a failed delete to the requesting user
     * @return bool true if the object has been deleted
     */
    private function del_exe(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        // TODO Prio 1 activate
        // $msg_txt = $this->del_links();
        // $msg->merge($msg_txt);

        // a group has its own del() and results are removed without log by result_list::db_delete_no_log,
        // so only the numeric, text, time and geo values reach this point
        if ($this instanceof value_base) {
            $db_con->usr_id = $this->get_user()->id;
            $sc = $db_con->sql_creator();
            // delete first all user configuration that have also been excluded
            $qp = $this->sql_delete($sc, $msg, new sql_type_list([sql_type::USER, sql_type::EXCLUDE]));
            $db_con->delete($qp, $this::class . ' user exclusions', $msg);
            if ($msg->is_ok()) {
                $qp = $this->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
                $db_con->delete($qp, 'del and log ' . $this->dsp_id(), $msg);
            }
        } else {
            log_err('Delete of ' . $this::class . ' not yet defined');
        }

        return $msg->is_ok();
    }

    /**
     * remove the user rows of the users who may not read this object before the owner deletes it, so that a non-public
     * object is never handed over to a user who could not read it, like sandbox::del_unreadable_usr_rows
     *
     * @param user_message $msg with the owner as the requesting user and to report a failed write
     * @return bool false if a user row could not be removed, so the object must neither be handed over nor deleted
     */
    private function del_unreadable_usr_rows(user_message $msg): bool
    {
        global $db_con;

        $result = true;
        // without a user only a public object is readable, and a public object can go to any user
        if ($this->owner_id() == $this->get_user()->id and !$this->is_readable_by(null)) {
            $last_id = 0;
            $usr_id = $this->changer($msg);
            while ($result and $usr_id > 0) {
                $usr = new user();
                // the same user again means that the row is still there, which would never end the loop
                $result = ($usr_id != $last_id and $usr->load_by_id($usr_id, $msg) != 0);
                $last_id = $usr_id;
                $usr_id = 0;
                if ($result and !$this->is_readable_by($usr)) {
                    $obj = $this->clone_reset();
                    $obj->set_user($usr);
                    $result = ($obj->load_by_id($this->id(), $msg) != 0);
                    // with the change log entry of the removed user row
                    $result = ($result and $obj->del_usr_cfg_exe($db_con));
                    $usr_id = $this->changer($msg);
                }
            }
            if (!$result) {
                $class_name = new library()->class_to_name($this::class);
                $msg_txt = 'Removing the user rows while deleting ' . $class_name . ' failed';
                $msg->add_message_text($msg_txt);
                log_err_reported($msg_txt, $this::class . '->del');
            }
        }
        return $result;
    }

    /**
     * the owner removes an object that another user has changed, so the other user gets it: the object as this user
     * sees it becomes the standard and the user row with the changes is removed, like sandbox::hand_over
     *
     * @param user_message $msg with the old owner as the requesting user and to report a failed write
     * @param bool $must_exist if false no error message is created if the object does not exist
     * @return bool true if the new owner is written or if no other user has changed the object
     */
    private function hand_over(user_message $msg, bool $must_exist): bool
    {
        global $db_con;

        $result = true;
        $new_owner_id = $this->changer($msg);
        if ($new_owner_id > 0) {
            $class_name = new library()->class_to_name($this::class);
            $old_owner_id = $this->owner_id();
            $new_owner = new user();
            $obj = $this->clone_reset();
            $result = ($new_owner->load_by_id($new_owner_id, $msg) != 0);
            $obj->set_user($new_owner);
            $result = ($result and $obj->load_by_id($this->id(), $msg) != 0);
            $result = ($result and $obj->set_owner($new_owner_id, $msg, $must_exist, true));
            if ($result and $obj->is_translatable()) {
                $result = new sandbox_translation()->move($obj, $old_owner_id, $new_owner, $msg);
            }
            if (!$result) {
                $msg_txt = 'Setting of owner while deleting ' . $class_name . ' failed';
                $msg->add_message_text($msg_txt);
                log_err_reported($msg_txt, $this::class . '->del');
            } elseif (!$obj->del_usr_cfg_exe($db_con)) {
                // with the change log entry of the removed user row
                $result = false;
                $msg->add_message_text('Deleting of ' . $class_name . ' failed');
            } else {
                // the standard row has changed, so that the caller compares with the new one
                $this->load_by_id($this->id(), $msg);
            }
        }
        return $result;
    }

    /**
     * exclude or delete an object
     * similar to the sandbox del function but for more than one table
     *
     * @param user_message with status ok
     *                     or if something went wrong
     *                     the message that should be shown to the user
     *                     including suggested solutions
     * @param sql_type_list $sc_par_lst with sql_type::NO_USER_SANDBOX if the object must never be
     *                                  excluded for one user e.g. because it is deleted together
     *                                  with a phrase of its group (see word::del_links)
     * @return bool true if the value has been deleted without issues
     *
     * TODO Prio 2 check if all have deleted the object
     *      does not remove the user excluding if no one else is using it
     */
    function del(
        user_message  $msg,
        bool          $must_exist = true,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        // an object without a group id can never be addressed in the database, so there is
        // nothing to delete; report the inconsistency to the admin and let the caller continue
        // e.g. with the deletion of a linked word instead of failing the complete request
        if (!$this->is_id_set()) {
            log_err('delete of ' . $class_name . ' ' . $this->dsp_id()
                . ' skipped, because the group of the object is not set');
            return $msg->is_ok();
        }

        global $db_con;
        $msg_txt = '';

        // refresh the object with the database to include all updates utils now (TODO Prio 2 start of lock for commit here)
        // TODO Prio 1 it seems that the owner is not updated
        $reloaded = false;
        $reloaded_id = $this->load_by_id($this->id(), $msg);
        if ($reloaded_id != 0) {
            $reloaded = true;
        }

        if (!$reloaded) {
            log_warning('Reload of for deletion has lead to unexpected', $this::class . '->del', 'Reload of ' . $class_name . ' ' . $this->dsp_id() . ' for deletion or exclude has unexpectedly lead to ' . $msg_txt . '.', (new Exception)->getTraceAsString(), $this->get_user());
        } else {
            log_debug('reloaded ' . $this->dsp_id());
            // check if the object is still valid
            // never compare the id with a number, because the text id of a main or big table
            // row such as '/x-' is less than 0 for php, which has skipped the delete of
            // every value with more than four phrases (see db_object_multi::is_id_set)
            if (!$this->is_id_set()) {
                log_warning('Delete failed', $this::class . '->del', 'Delete failed, because it seems that the ' . $class_name . ' ' . $this->dsp_id() . ' has been deleted in the meantime.', (new Exception)->getTraceAsString(), $this->get_user());
            } else {
                // reload the objects if needed
                if ($this->is_link_obj()) {
                    if (!$this->load_objects($msg)) {
                        $msg_txt .= 'Reloading of linked objects ' . $class_name . ' ' . $this->dsp_id() . ' failed.';
                    }
                }
                // check if the object simply can be deleted, because it has never been used
                // del_exe reports any problem on $msg, so the bool return can be ignored here
                if (!$this->del_unreadable_usr_rows($msg)) {
                    log_debug('not deleted, because a user row is left: ' . $this->dsp_id());
                } elseif (!$this->used_by_someone_else($msg)) {
                    $this->del_exe($msg);
                } elseif ($sc_par_lst->no_user_sandbox()) {
                    // an object that is removed together with a phrase of its group can never be
                    // excluded for one user, because after the delete of the phrase no user can
                    // select the row any more; the caller is expected to check the usage before,
                    // so a still used object is an internal inconsistency and not a user decision
                    log_err_msg('delete of ' . $class_name . ' ' . $this->dsp_id()
                        . ' refused, because it is still used by another user than '
                        . $this->get_user()->dsp_id() . ' and it cannot be excluded for one user'
                        . ' (owner id ' . $this->owner_id()
                        . ', changed by user id ' . $this->changer($msg) . ')',
                        $msg);
                } else {
                    // the object of an owner goes to the user who has changed it
                    $is_free = true;
                    if ($this->owner_id() == $this->get_user()->id) {
                        $is_free = $this->hand_over($msg, $must_exist);
                    }
                    // the other users keep the object, so it is excluded only for the user who deletes it
                    if ($is_free) {
                        log_debug('exclude ' . $this->dsp_id());
                        // the exclude save below can only work with the reloaded id, so report
                        // an id lost e.g. by the owner change as internal inconsistency
                        if ($this->id() != $reloaded_id) {
                            log_err('id of ' . $class_name . ' ' . $this->dsp_id()
                                . ' changed during delete from ' . $reloaded_id
                                . ' to ' . $this->id());
                        }
                        $this->exclude();

                        // simple version TODO Prio 2 combine with save function

                        // clone_all, because the id hook of the reset would also reset the shared group of this object
                        $db_rec = $this->clone_all();
                        $db_rec->reset();
                        $db_rec->set_user($this->get_user());
                        if ($db_rec->load_by_id($this->id(), $msg)) {
                            log_debug('reloaded ' . $db_rec->dsp_id() . ' from database');
                        }
                        $std_rec = $this->clone_reset();
                        $std_msg_txt = '';
                        if ($msg->is_ok()) {
                            $std_msg = clone $msg;
                            $std_rec->set_user($this->get_user()); // must also be set to allow to take the ownership
                            if (!$std_rec->load_standard($this->id(), $std_msg)) {
                                $std_msg_txt = 'Reloading of standard ' . $class_name . ' ' . $this->dsp_id() . ' failed.';
                            }
                            if ($must_exist) {
                                $msg->merge($std_msg);
                                $msg_txt .= $std_msg_txt;
                            }
                        }
                        if ($std_msg_txt == '') {
                            log_debug('loaded standard ' . $std_rec->dsp_id());
                            // the exclusion is always a write of the user row, because another user uses the object
                            $sc = $db_con->sql_creator();
                            if ($db_rec->has_usr_cfg()) {
                                $qp = $this->sql_update_user($sc, $db_rec, $msg);
                                if ($qp != null) {
                                    $db_con->update($qp, 'exclude ' . $this->dsp_id(), $msg);
                                }
                            } else {
                                $qp = $this->sql_insert_user($sc, $db_rec, $msg);
                                if ($qp != null) {
                                    $db_con->insert($qp, 'exclude ' . $this->dsp_id(), $msg, new sql_message(), true, true);
                                    // like sandbox::exclude_exe, because the standard page cache still shows the value
                                    $this->get_user()->set_uses_sandbox($msg);
                                }
                            }
                        }
                    }
                }
            }
            // TODO Prio 2 end of db commit and unlock the records
            log_debug('done');
        }

        $msg->add_message_text($msg_txt);
        return $msg->is_ok();
    }

    /**
     * write the changes of a value, result or group either to the standard row, if the user may change it
     * e.g. because no other user has used it, or to the user row
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox_multi $db_rec the database row as the user sees it before the saving
     * @param sandbox_multi $std_rec the database row defined as standard because it is used by most users
     * @param user_message $msg with the description of any problems for the user and the suggested solution
     */
    protected function save_changes(
        sql_db        $db_con,
        sandbox_multi $db_rec,
        sandbox_multi $std_rec,
        user_message  $msg
    ): void
    {
        if ($this->can_change()) {
            $this->save_standard_row($db_con, $db_rec, $std_rec, $msg);
        } else {
            $this->save_user_row($db_con, $db_rec, $std_rec, $msg);
        }
    }

    /**
     * write the changes to the standard row and remove the user row that is not needed any more
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox_multi $db_rec the database row as the user sees it before the saving
     * @param sandbox_multi $std_rec the database row defined as standard because it is used by most users
     * @param user_message $msg with the description of any problems for the user and the suggested solution
     */
    private function save_standard_row(
        sql_db        $db_con,
        sandbox_multi $db_rec,
        sandbox_multi $std_rec,
        user_message  $msg
    ): void
    {
        $sc = $db_con->sql_creator();
        $log_lst = new sql_type_list([sql_type::LOG]);
        // TODO Prio 1 check if the update of the standard db row will lead to unexpected changes for other users
        // TODO Prio 1 get a list of all user that have used the standard more than the threshold
        // TODO Prio 1 create a user db row for all these users that undo the expected changes of the standard db row
        $no_diff = $this->no_diff($std_rec, $msg);
        $fvt_lst = $this->db_fields_changed($db_rec, $msg, $log_lst);
        $is_changed = !$fvt_lst->is_empty_except_internal_fields();
        if (!$no_diff and $is_changed) {
            // TODO Prio 3 maybe check of other user have used the object and if yes keep or inform
            $qp = $this->sql_update($sc, $db_rec, $msg, $log_lst);
            // no statement if only the key fields differ, like in the user row branches
            if ($qp != null) {
                $obj_name = new library()->class_to_name($this::class);
                $db_con->update($qp, 'update ' . $obj_name . $this->dsp_id(), $msg);
            } else {
                $this->report_empty_write('update', $msg);
            }
        }
        // the user row is not needed any more after the update of the standard row or if it has no difference
        if ($this->has_usr_cfg() and ($no_diff or $is_changed)) {
            // logged with the user row as stored, so that the log shows the number that the user had
            $qp = $db_rec->sql_delete_user_row($sc, $msg, $log_lst);
            $db_con->delete($qp, 'remove user overwrites of ' . $this->dsp_id(), $msg);
        }
        if ($msg->is_ok()) {
            // check if some user overwrites can be removed
            $this->del_usr_cfg_if_not_needed($msg); // don't care what the result is, because in most cases it is fine to keep the user sandbox row
        }
    }

    /**
     * write the changes of a user, who may not change the standard row, to the user row
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox_multi $db_rec the database row as the user sees it before the saving
     * @param sandbox_multi $std_rec the database row defined as standard because it is used by most users
     * @param user_message $msg with the description of any problems for the user and the suggested solution
     */
    private function save_user_row(
        sql_db        $db_con,
        sandbox_multi $db_rec,
        sandbox_multi $std_rec,
        user_message  $msg
    ): void
    {
        $sc = $db_con->sql_creator();
        $obj_name = new library()->class_to_name($this::class);
        $log_lst = new sql_type_list([sql_type::LOG]);
        // TODO Prio 2 review if $this or $db_rec must be used here because in sandbox $this is used
        if ($db_rec->has_usr_cfg()) {
            if ($this->no_diff($std_rec, $msg)) {
                // logged with the user row as stored, so that the log shows the number that the user had
                $qp = $db_rec->sql_delete_user_row($sc, $msg, $log_lst);
                $db_con->delete($qp, 'remove user overwrites of ' . $this->dsp_id(), $msg);
            } else {
                // null e.g. if a leftover user row already matches the request
                $qp = $this->sql_update_user($sc, $db_rec, $msg, $log_lst);
                if ($qp != null) {
                    $db_con->update($qp, 'update user ' . $obj_name, $msg);
                }
            }
        } elseif (!$this->no_diff($std_rec, $msg)) {
            // compared with the database row as the user sees it like the branch before the split, which has
            // no user row here; if the standard row is the right one is open (docs/llm/dev-log/2026-11-09_save_fields_multi.md)
            $qp = $this->sql_insert_user($sc, $db_rec, $msg, $log_lst);
            // no statement if only the key fields differ e.g. the placeholder source of the user row
            if ($qp != null) {
                $db_con->insert($qp, 'add user ' . $obj_name, $msg, new sql_message(), true, true);
            } else {
                // the fields of the compare with the standard row show why the save expected a change
                $std_diff = $this->diff_fields($std_rec, $msg);
                $this->report_empty_write('user overwrite', $msg, $std_diff->names());
            }
        }
    }

    /**
     * set the source that the user row is stored with, which only a value has (value_base)
     */
    protected function set_user_table_source(): void
    {
    }

    /**
     * @return bool true if a source is set, which only a value can have
     */
    function has_source(): bool
    {
        return $this->source_id() > 0;
    }

    /**
     * @return bool true if the source is "my estimates", which a user row without external source is stored with
     */
    function has_placeholder_source(): bool
    {
        global $sys;
        // a value without source is never the placeholder, so the id is read only for a value with a source
        return $this->has_source() and $this->source_id() == $sys->no_source_id();
    }

    /**
     * the delete of the user row of this object, which for a value names the source that the
     * user row is stored with (set_user_table_source), because the source is part of its key
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg to collect the problems of the sql creation
     * @param sql_type_list $sc_par_lst e.g. with sql_type::LOG to log the delete
     * @return sql_par the delete statement of the user row
     */
    function sql_delete_user_row(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $this->set_user_table_source();
        $del_par_lst = clone $sc_par_lst;
        $del_par_lst->add(sql_type::USER);
        return $this->sql_delete($sc, $msg, $del_par_lst);
    }

    /**
     * create the sql statement to update the user row of this value, result or group
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_multi $usr_db the user row as it is in the database
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     * @return sql_par|null the sql statement or null if only the key fields differ
     */
    function sql_update_user(
        sql_creator   $sc,
        sandbox_multi $usr_db,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list([sql_type::LOG])
    ): sql_par|null
    {
        $this->set_user_table_source();
        // cloned, because sql_write adds the table types to the given list
        $par_lst = clone $sc_par_lst;
        $par_lst->add(sql_type::USER);
        // e.g. a leftover user row of a previous test run can already match the request,
        // and an update without any changed field would be an invalid sql
        $fvt_lst = $this->db_fields_changed($usr_db, $msg, $par_lst);
        $result = null;
        if (!$fvt_lst->is_empty_except_internal_fields()) {
            $par_lst->add(sql_type::UPDATE);
            $result = $this->sql_write($sc, $usr_db, $this->db_fields_all(), $msg, $par_lst);
        }
        return $result;
    }

    /**
     * create the sql statement to insert the user row of this value, result or group
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_multi $db_row the row that the user row is compared with
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     * @return sql_par|null the sql statement or null if only the key fields differ
     */
    function sql_insert_user(
        sql_creator   $sc,
        sandbox_multi $db_row,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list([sql_type::LOG])
    ): sql_par|null
    {
        $this->set_user_table_source();
        // cloned, because sql_write adds the table types to the given list
        $par_lst = clone $sc_par_lst;
        $par_lst->add(sql_type::USER);
        $par_lst->add(sql_type::INSERT);
        $par_lst->add(sql_type::NO_ID_RETURN);
        return $this->sql_write($sc, $db_row, $this->db_fields_all(), $msg, $par_lst);
    }

    /**
     * create a sql statement to insert or update a sandbox object in the database
     * similar to sandbox_multi->sql_insert_switch and ->sql_update_switch but as a combined function not to repeat the id field creation
     * TODO Prio 2 move the code to an object used by sandbox and sandbox_value
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_multi|null $db_obj the user sandbox object with the database values before the update or the standard db_row
     * @param array $fld_lst_all list of field names of the given object
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write(
        sql_creator        $sc,
        sandbox_multi|null $db_obj,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        // set the target sql table type for this value
        $sc_par_lst->add($this->table_type());
        // set the target sql table type for numeric, text or geo values
        $sc_par_lst->add($this->value_type());
        // get the name indicator how many id fields are user
        $id_ext = $this->table_extension();
        // get the prime db key list for this sandbox object
        $fvt_lst_id = $this->id_fvt_lst($sc_par_lst);
        // clone to keep the db key list unchanged
        $fvt_lst = clone $fvt_lst_id;
        // add the list of the changed fields to the id list
        $fvt_lst->add_list($this->db_fields_changed($db_obj, $msg, $sc_par_lst));
        // get the list of all fields that can be changed by the user
        $fld_lst_ex_id = array_diff($fld_lst_all, $fvt_lst_id->names());
        // get the changed fields
        $chg_lst_ex_id = array_diff($fvt_lst->names(), $fvt_lst_id->names());

        if (count($chg_lst_ex_id) > 0) {
            // make the query name unique based on the changed fields
            $lib = new library();
            $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_ex_id, $msg);

            // create the main query parameter object and set the query name
            $qp = $this->sql_common($sc, $sc_par_lst, $ext, $id_ext);

            // overwrite the standard auto increase id field name (added for multi tables)
            $sc->set_id_field($this->id_field($sc_par_lst));
            // use the query name for the sql creation (added for multi tables)
            $sc->set_name($qp->name);

            // actually create the sql statement
            if ($sc_par_lst->incl_log()) {
                // log functions must always use named parameters
                $sc_par_lst->add(sql_type::NAMED_PAR);
                $qp = $this->sql_write_with_log($sc, $qp, $fvt_lst_id, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
            } else {
                if ($sc_par_lst->is_insert()) {
                    $qp->sql = $sc->create_sql_insert($fvt_lst);
                    // set the parameters for the query execution
                    $qp->par = $fvt_lst->db_values();
                } else {
                    $qp->sql = $sc->create_sql_update_fvt($fvt_lst_id, $fvt_lst, $sc_par_lst);
                    // and remember the parameters used
                    $qp->par = $sc->par_values();
                }
            }
        } else {
            $qp = null;
        }
        return $qp;
    }

    /**
     * report a write without a statement, because the caller has found a change that sql_write
     * does not see e.g. a field that is not part of the write, so the change is not saved
     *
     * @param string $write the name of the skipped write e.g. 'update'
     * @param user_message $msg to show the link to the system log entry
     * @param array $found_names the fields in which the caller has found the change e.g. ['source_id']
     * @return void
     */
    private function report_empty_write(string $write, user_message $msg, array $found_names = []): void
    {
        $found_txt = '';
        if ($found_names != []) {
            $found_txt = ', although the compare with the standard row names ' . implode(', ', $found_names);
        }
        log_warning_msg('the ' . $write . ' of ' . $this->dsp_id()
            . ' is not saved, because sql_write finds no changed field' . $found_txt, $msg);
    }

    /**
     * create the sql statement to add a new value and log the changes
     *
     * @param sql_creator $sc sql creator with the target db_type already set
     * @param sql_par_field_list $fvt_lst_id list of id field names, values and sql types additional to the standard id fields
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id fields
     * @param array $fld_lst_all list of all potential field names of the given object that can be changed by the user
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write_with_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst_id,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst->add(sql_type::NO_ID_RETURN);
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::SUB);
        $sc_par_lst_sub->add(sql_type::SELECT_FOR_INSERT);
        // the log has no main table, so the change of a main result is in the same log table as of a normal value
        $sc_par_lst_log = $sc_par_lst_sub->remove(sql_type::STANDARD)->remove(sql_type::MAIN);

        // add the change action field to the field list for the log entries
        global $sys;
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::ADD),
            type_object::FLD_ID_SQL_TYP
        );

        // get the fields for the value log entry
        // TODO Prio 2 review check why a different list for the log is needed; instead use the field names like in sandbox
        $fvt_lst_log = clone $fvt_lst;
        // the change log names the row by the same group id as the key fields of the data table
        // (see sandbox_value::id_fvt_lst and grp_key_id), e.g. the text key of a result moved by its source group
        $fvt_lst_log->add_field(group_fields::FLD_ID, $this->grp_key_id());
        $fvt_lst_log->add_field(user_db::FLD_ID, $this->get_user_id(), sql_par_type::INT);

        // create the log entry for the value
        $log_usr = $msg->log_user($sc_par_lst_log, $this->get_user());
        if ($fvt_lst_log->has_name($this::FLD_VALUE)) {
            $qp_log = $sc->sql_func_log_value($this, $log_usr, $fvt_lst_log, $sc_par_lst_log, $msg);
            $sql .= ' ' . $qp_log->sql;
        } else {
            // TODO Prio 2 review
            $qp_name = $sc->name();
            $qp_log = $sc->sql_par($this::class, $sc_par_lst_log);
            $qp_log->par_fld_lst = new sql_par_field_list();
            $qp_log->name = $qp_name;
            $qp_log->sql = ' ';
            $sc->set_name($qp_name);
        }

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();
        $par_lst_out->add_list($qp_log->par_fld_lst);

        // get the data fields and move the unique db key field to the first entry
        $fld_lst_ex_log = array_intersect($fvt_lst->names(), $fld_lst_all);

        // check if other vars than the value have been changed
        $fld_lst_ex_id = array_diff($fld_lst_ex_log, $fvt_lst_id->names());
        $fld_lst_ex_id_and_val = array_diff($fld_lst_ex_id, [
            change_action::FLD_ID,
            sandbox_multi::FLD_VALUE,
            value_fields::FLD_VALUE_TIME,
            value_fields::FLD_VALUE_TEXT,
            value_fields::FLD_VALUE_GEO,
            fields::FLD_LAST_UPDATE
        ]);

        // ... and log the value parameter changes if needed
        if (count($fld_lst_ex_id_and_val) > 0) {
            $qp_log = $sc->sql_func_log($this::class, $log_usr, $fld_lst_ex_id_and_val, $fvt_lst_log, $msg, $sc_par_lst_log, $this);
            $sql .= ' ' . $qp_log->sql;
            $par_lst_out->add_list($qp_log->par_fld_lst);

            // add the group_id to the parameter list if it has not yet been added e.g. because the number has not been changed
            if ($this->is_prime()) {
                $par_lst_out->add_field(
                    group_fields::FLD_ID,
                    $this->grp_key_id(),
                    sql_par_type::INT);
            } else {
                $par_lst_out->add_field(
                    group_fields::FLD_ID,
                    $this->grp_key_id(),
                    sql_par_type::TEXT);
            }
        }

        // insert a new row
        $sc_write = clone $sc;
        $qp_write = $this->sql_common($sc_write, $sc_par_lst_sub);
        $sc_write->set_name($qp_write->name);

        // collect the fields that should be written to the database
        $fvt_lst_write = new sql_par_field_list();
        // add the id to the changes
        // TODO Prio 3 maybe net out with calling function and / or make list correct from beginning
        $fvt_lst_all = clone $fvt_lst;
        if ($sc_par_lst->is_update()) {
            $fvt_lst_all->add_list($fvt_lst_id);
        }
        if ($sc_par_lst->is_insert()) {
            foreach ($fvt_lst_id->names() as $fld) {
                $fvt_lst_write->add($fvt_lst_all->get($fld, $msg));
            }
        }
        // add the changed group fields
        if ($this::class == group::class) {
            foreach ($fld_lst_ex_id as $fld) {
                $fvt_lst_write->add($fvt_lst_all->get($fld, $msg));
            }
        }
        // add the user id only if a new user sandbox row is created
        if (!$sc_par_lst->is_standard()) {
            if ($fvt_lst_all->has_name(user_db::FLD_ID)) {
                if ($sc_par_lst->is_insert()) {
                    $fvt_lst_write->add($fvt_lst_all->get(user_db::FLD_ID, $msg));
                } elseif ($sc_par_lst->is_update()
                    and $fvt_lst_all->get_old_id(user_db::FLD_ID) != $fvt_lst_all->get_id(user_db::FLD_ID))  {
                    // ... or if the owner is updated
                    $fvt_lst_write->add($fvt_lst_all->get(user_db::FLD_ID, $msg));
                }
            }
        }
        if ($this->is_numeric()) {
            $val_fld = $fvt_lst_all->get(sandbox_multi::FLD_VALUE, $msg, true);
        } elseif ($this->is_time_value()) {
            $val_fld = $fvt_lst_all->get(value_fields::FLD_VALUE_TIME, $msg, true);
        } elseif ($this->is_text_value()) {
            $val_fld = $fvt_lst_all->get(value_fields::FLD_VALUE_TEXT, $msg, true);
        } elseif ($this->is_geo_value()) {
            $val_fld = $fvt_lst_all->get(value_fields::FLD_VALUE_GEO, $msg, true);
        } else {
            $val_fld = $fvt_lst_all->get(sandbox_multi::FLD_VALUE, $msg, true);
        }
        if ($val_fld != null) {
            $fvt_lst_write->add($val_fld);
        }

        // add the source field if it has changed, e.g. a source-only update of an existing value,
        // so that the update SET clause is not empty (the source is part of the changed field list,
        // but it is not one of the value/share/protect/last_update fields added above);
        // skip it for the user table where the source id is part of the unique key and therefore
        // used in the WHERE clause instead of the SET clause
        if (!in_array(source_fields::FLD_ID, $fvt_lst_id->names())) {
            $src_fld = $fvt_lst_all->get(source_fields::FLD_ID, $msg, true);
            if ($src_fld != null) {
                $fvt_lst_write->add($src_fld);
            }
        }

        // sandbox fields
        // the excluded field must be written like share and protect, because otherwise the exclude
        // of a value only writes the change log entry and the row still says that the value is used,
        // so the next delete would try to add the same user row again (see del and value_list::del)
        $fvt_lst_write->add($fvt_lst_all->get(fields::FLD_EXCLUDED, $msg, true));
        $fvt_lst_write->add($fvt_lst_all->get(fields::FLD_SHARE, $msg, true));
        $fvt_lst_write->add($fvt_lst_all->get(fields::FLD_PROTECT, $msg, true));

        if (!$sc_par_lst->is_standard()) {
            $fvt_lst_write->add($fvt_lst_all->get(fields::FLD_LAST_UPDATE, $msg, true));
        }

        // the language of a translation is part of the key of its new user row
        if ($this->is_translation() and $sc_par_lst->is_insert()) {
            $fvt_lst_write->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
        }

        if ($sc_par_lst->is_insert()) {
            // create the sql to actually add the value to the database
            $qp_write->sql = $sc_write->create_sql_insert($fvt_lst_write, $sc_par_lst_sub);
        } else {
            // create the sql to actually update the value to the database
            $qp_write->sql = $sc_write->create_sql_update_fvt($fvt_lst_id, $fvt_lst_write, $sc_par_lst_sub);
        }
        // add the insert row to the function body
        $sql .= ' ' . $qp_write->sql . ' ';
        // add the fields used to the parameter list except the sql Now() function call
        $fvt_lst_write->del(fields::FLD_LAST_UPDATE);
        $par_lst_out->add_list($fvt_lst_write);
        if ($sc_par_lst->is_update()) {
            $par_lst_out->add_list($fvt_lst_id);
            // the language of a translation selects the user row to update (sql_creator::and_language)
            if ($this->is_translation()) {
                $par_lst_out->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
            }
        }

        // close the sql function statement
        $sql .= $sc->sql_func_end();

        // create the query parameters for the actual change
        $qp_chg = clone $qp;
        $qp_chg->sql = $sc->create_sql_insert($par_lst_out, $sc_par_lst);

        // merge all together and create the function
        $qp->sql = $qp_chg->sql . $sql . ';';
        $qp->par = $par_lst_out->values();

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * dummy function to get the list of all id fields
     * to be overwritten by the child objects
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the id fields, values and types for this value or result object
     */
    function id_fvt_lst(sql_type_list $sc_par_lst = new sql_type_list()): sql_par_field_list
    {
        log_missing_overwrite('id_fvt_lst', $this::class);
        return new sql_par_field_list;
    }

    /**
     * detects if this object has be changed compared to the given object
     *
     * @param sandbox_multi $db_obj the user database or standard record for compare
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @return bool true if any of the fields does not match
     */
    function no_diff(
        sandbox_multi $db_obj,
        user_message  $msg
    ): bool
    {
        $fvt_lst = $this->diff_fields($db_obj, $msg);
        $result = $fvt_lst->is_empty_except_internal_fields();
        return $result;
    }

    /**
     * the fields that differ from the given object in the compare of no_diff, which names e.g. the fields
     * that made the save expect a change of the user row
     *
     * @param sandbox_multi $db_obj the user database or standard record for compare
     * @param user_message $msg collect the messages of the compare
     * @return sql_par_field_list the changed fields including the internal fields e.g. the last update
     */
    function diff_fields(
        sandbox_multi $db_obj,
        user_message  $msg
    ): sql_par_field_list
    {
        // for the check it is not relevant if only the user differs
        $chk_obj = clone $this;
        $chk_obj->set_user($db_obj->get_user());
        // if this object does not yet have a db key ignore this
        if ($chk_obj->id() == 0) {
            $chk_obj->set_id($db_obj->id());
        }
        // "my estimates" and no source both mean that the user is the source (set_user_table_source),
        // e.g. the undo of a change takes it over from the user row and matches the standard row again
        if ($chk_obj->has_placeholder_source() and !$db_obj->has_source()) {
            $chk_obj->set_source(null);
        }
        $fvt_lst = $chk_obj->db_fields_changed($db_obj, $msg);
        return $fvt_lst;
    }

    /**
     * detects if this object has been changed compared to the given object,
     * excluding changes on internal fields like last_update
     *
     * @param sandbox_multi $db_obj the user database or standard record for compare
     * @return bool true if any of the fields does not match
     */
    function no_non_id_diff(
        sandbox_multi $db_obj,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        $fvt_lst = $this->db_fields_changed($db_obj, $msg, $sc_par_lst);
        return $fvt_lst->is_empty_except_id_and_internal_fields();
    }


    /*
     * sql write fields
     */

    /**
     * list of all fields that can be changed by the user in this object
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array with the field names of the object and any child object
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        $fields = [];

        $fields[] = user_db::FLD_ID;
        // the share and protection fields are added at the end

        return $fields;
    }

    /**
     * get a list of database field names, values and types that have been updated
     * dummy function overwritten by the child object
     *
     * @param sandbox_multi $sbx the same named sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox_multi $sbx,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $lst = new sql_par_field_list();
        $do_log = $sc_par_lst->incl_log();
        $sc = new sql_creator();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        // to update the owner
        if ($this->is_default()) {
            if ($sbx->get_user()->id() !== $this->get_user()->id()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . user_db::FLD_ID,
                        $sys->typ_lst->cng_fld->id($table_id . user_db::FLD_ID),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                $lst->add_field(
                    user_db::FLD_ID,
                    $this->get_user()->name(),
                    sql_field_type::NAME,
                    $sbx->get_user()->name(),
                    user_db::FLD_NAME,
                    $this->get_user()->id(),
                    $sbx->get_user()->id(),
                    sql_field_type::INT
                );
            }
        }

        return $lst;
    }

    /**
     * create the sql statement to add a new value or result to the database
     * TODO Prio 2 review
     * TODO Prio 2 check if it can be merged with the sandbox function
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all list of field names of the given object
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_switch(
        sql_creator        $sc,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()): sql_par
    {
        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        if ($sc_par_lst->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst->add(sql_type::NAMED_PAR);
            $qp = $this->sql_insert_with_log($sc, $qp, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
        } else {
            // add the child object specific fields and values
            $qp->sql = $sc->create_sql_insert($fvt_lst);
            $qp->par = $fvt_lst->db_values();
        }

        return $qp;
    }

    /**
     * create the sql statement to change or exclude a sandbox object e.g. value to the database
     * either via a prepared SQL statement or via a function that includes the logging
     * similar to sandbox->sql_update_switch but for objects that are stored in several tables like values or results
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all list of field names of the given object
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL update statement, the name of the SQL statement, and the parameter list
     */
    function sql_update_switch(
        sql_creator        $sc,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        if ($sc_par_lst->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst->add(sql_type::NAMED_PAR);
            $sc_par_lst->add(sql_type::NO_ID_RETURN);
            $qp = $this->sql_update_named_and_log($sc, $qp, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
        } else {
            if ($sc_par_lst->is_usr_tbl()) {
                $qp->sql = $sc->create_sql_update(
                    [$this->id_field(), user_db::FLD_ID], [$this->id(), $this->get_user_id()], $fvt_lst);
            } else {
                $qp->sql = $sc->create_sql_update($this->id_field(), $this->id(), $fvt_lst);
            }
            $qp->par = $sc->par_values();
        }

        return $qp;
    }

    /**
     * create the sql statement to add a new value or result to the database
     * TODO Prio 2 review
     * TODO Prio 2 add qp merge
     *
     * @param sql_creator $sc sql creator with the target db_type already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id fields
     * @param array $fld_lst_all list of all potential field names of the given object that can be changed by the user
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    private function sql_insert_with_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // set some var names to shorten the code lines
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $id_field = $sc->id_field_name();
        $var_name_row_id = $sc->var_name_row_id($sc_par_lst);

        // add the change action field to the field list for the log entries
        global $sys;
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::ADD),
            type_object::FLD_ID_SQL_TYP
        );

        // init the function body
        $id_fld_new = $sc->var_name_new_id($sc_par_lst);
        $sql = $sc->sql_func_start($id_fld_new, $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_log = clone $sc_par_lst_sub;
        $sc_par_lst_log->add(sql_type::INSERT_PART);

        // create sql to set the prime key upfront to get the sequence id
        $qp_id = clone $qp;
        if (!$usr_tbl) {
            $qp_id = $this->sql_insert_key_field($sc, $qp_id, $fvt_lst, $id_fld_new, $msg, $sc_par_lst_sub);
            $par_lst_out->add($qp_id->par_fld);
            $sql .= $qp_id->sql;
        }

        // get the data fields and move the unique db key field to the first entry
        $fld_lst_ex_log = array_intersect($fvt_lst->names(), $fld_lst_all);
        if ($usr_tbl) {
            $key_fld_pos = array_search($this->id_field(), $fld_lst_ex_log);
            unset($fld_lst_ex_log[$key_fld_pos]);
            $key_fld_pos = array_search(user_db::FLD_ID, $fld_lst_ex_log);
            unset($fld_lst_ex_log[$key_fld_pos]);
            $fld_lst_ex_log_and_key = $fld_lst_ex_log;
        } else {
            $key_fld_pos = array_search($this->name_field(), $fld_lst_ex_log);
            unset($fld_lst_ex_log[$key_fld_pos]);
            $fld_lst_ex_log_and_key = array_merge([$qp_id->par_fld->name], $fld_lst_ex_log);
        }

        // remove the internal last update field from the list of field that should be logged
        $fld_lst_log = array_diff($fld_lst_ex_log_and_key, [
            fields::FLD_LAST_UPDATE
        ]);

        // create the query parameters for the log entries for the single fields
        $qp_log = $sc->sql_func_log($this::class, $this->get_user(), $fld_lst_log, $fvt_lst, $msg, $sc_par_lst_log, $this);
        $sql .= ' ' . $qp_log->sql;
        $par_lst_out->add_list($qp_log->par_fld_lst);


        if (!$sc_par_lst->is_call_only()) {
            if ($usr_tbl) {
                // insert a new row in the user table
                $fld_lst_ex_log_and_key = array_merge([$this->id_field(), user_db::FLD_ID], $fld_lst_ex_log);
                $fvt_lst_ex_log_and_key = $fvt_lst->get_intersect($fld_lst_ex_log_and_key);
                $sc_insert = clone $sc;
                $qp_insert = $this->sql_common($sc_insert, $sc_par_lst_sub);
                $sc_par_lst_sub->add(sql_type::NO_ID_RETURN);
                $qp_insert->sql = $sc_insert->create_sql_insert($fvt_lst_ex_log_and_key, $sc_par_lst_sub);
                // add the insert row to the function body and close the with statement with an ";"
                $sql .= ' ' . $qp_insert->sql . ';';
            } else {
                // update the fields excluding the unique id
                $update_fvt_lst = new sql_par_field_list();
                foreach ($fld_lst_ex_log as $fld) {
                    $update_fvt_lst->add($fvt_lst->get($fld, $msg));
                }
                $sc_update = clone $sc;
                $sc_par_lst_upd = $sc_par_lst;
                $sc_par_lst_upd->add(sql_type::UPDATE);
                $sc_par_lst_upd_ex_log = $sc_par_lst_upd->remove(sql_type::LOG);
                $sc_par_lst_upd_ex_log->add(sql_type::SUB);
                $qp_update = $this->sql_common($sc_update, $sc_par_lst_upd_ex_log);

                $qp_update->sql = $sc_update->create_sql_update(
                    $id_field, $var_name_row_id, $update_fvt_lst, [], $sc_par_lst_upd_ex_log);
                // add the insert row to the function body
                $sql .= ' ' . $qp_update->sql . ' ';
            }
        }

        if ($sc->db_type == sql_db::POSTGRES) {
            if ($id_fld_new != '' and !$usr_tbl) {
                $sql .= sql::RETURN . ' ' . $id_fld_new . '; ';
            }
        } elseif ($sc->db_type == sql_db::MYSQL) {
            if ($id_fld_new != '' and !$usr_tbl) {
                $sql .= sql::SELECT . ' ' . sql::PAR_PREFIX_MYSQL . $id_fld_new . '; ';
            }
        }

        // create the query parameters for the actual change
        $qp_chg = clone $qp;

        if (!$sc_par_lst->is_call_only()) {
            $sql .= $sc->sql_func_end();

            $qp_chg->sql = $sc->create_sql_insert($par_lst_out, $sc_par_lst);

            // merge all together and create the function
            $qp->sql = $qp_chg->sql . $sql . ';';
        }
        $qp->par = $par_lst_out->values();

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * create the sql statement to update a value or result in the database
     * similar to sandbox->sql_update_named_and_log but for objects that are stored in several tables like values or results
     *
     * TODO Prio 2 review
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst
     * @return sql_par
     */
    private function sql_update_named_and_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;

        // set some var names to shorten the code lines
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $ext = sql::NAME_SEP . sql_creator::FILE_INSERT;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;

        // add the change action field to the list for the log entries
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::UPDATE),
            type_object::FLD_ID_SQL_TYP
        );

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_log = clone $sc_par_lst_sub;
        $sc_par_lst_log->add(sql_type::INSERT_PART);
        if ($this->excluded) {
            $sc_par_lst_log->add(sql_type::EXCLUDE);
        }

        // get the fields actually changed
        $fld_lst = $fvt_lst->names();
        $fld_lst_chg = array_intersect($fld_lst, $fld_lst_all);

        // for the user sandbox table remove the primary key fields from the list
        if ($usr_tbl) {
            $key_fld_pos = array_search($id_fld, $fld_lst_chg);
            unset($fld_lst_chg[$key_fld_pos]);
            $key_fld_pos = array_search(user_db::FLD_ID, $fld_lst_chg);
            unset($fld_lst_chg[$key_fld_pos]);
        }

        // remove the internal last update field from the list of field that should be logged
        $fld_lst_log = array_diff($fld_lst_chg, [
            fields::FLD_LAST_UPDATE
        ]);

        // add the row id
        $fvt_lst->add_field(
            $sc->id_field_name(),
            $this->id(),
            $this->id_field_type());

        // create the query parameters for the log entries for the single fields
        $qp_log = $sc->sql_func_log_update(
            $this::class, $this->get_user(), $fld_lst_log, $fvt_lst, $sc_par_lst_log, $this->id(), $msg, $this);
        $sql .= ' ' . $qp_log->sql;
        $par_lst_out->add_list($qp_log->par_fld_lst);

        // add the name field if it is missing and the object should be excluded
        if ($this->excluded and $sc_par_lst->is_update()) {
            if ($this->is_named_obj()) {
                if (!$par_lst_out->has_name($this->name_field())) {
                    $table_id = $sc->table_id($this::class, $sc_par_lst);
                    $par_lst_out->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . $this->name_field(),
                        $sys->typ_lst->cng_fld->id($table_id . $this->name_field()),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                    $par_lst_out->add_field(
                        $this->name_field() . change::FLD_OLD_EXT,
                        $this->name(),
                        sandbox_named::FLD_NAME_SQL_TYP
                    );
                }
            }
        }

        // add additional log entry if the row has been excluded
        if ($this->excluded) {
            // TODO Prio 2 use a common function for this part with in sql_delete_and_log
            $sc_par_lst_log = clone $sc_par_lst_sub;
            $sc_par_lst_log->add(sql_type::EXCL_NAME_ONLY);
            $sc_par_lst_log->add(sql_type::SELECT_FOR_INSERT);
            $sc_par_lst_log->add(sql_type::UPDATE_PART);
            $sc_log = clone $sc;
            if ($this->is_named_obj()) {
                $log = new change($this->get_user());
                $log->set_class($this::class, $msg);
                $log->set_field($this->name_field(), $msg);
                $log->old_value = $this->name();
                $log->new_value = null;
                $qp_log = $log->sql_insert_log(
                    $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $this->name_field(), '', $this->name_field(), $id_val);
                $sql .= ' ' . $qp_log->sql . ';';
            } elseif ($this->is_link_obj()) {
                /*
                $qp_log = $sc->sql_func_log_link($this, $this, $this->get_user(), $par_lst_out, $sc_par_lst_log, $msg);
                $par_lst_out->add_list($qp_log->par_fld_lst);
                // TODO Prio 2 use these functions more often
                $par_lst_out->add_list($this->sql_key_fields_text_old($fvt_lst));
                $par_lst_out->add_list($this->sql_key_fields_id_old($fvt_lst));
                */
                $sql .= ' ' . $qp_log->sql;
            } else {
                log_err_msg('Only named and link objects are supported in sandbox::sql_delete_and_log', $msg);
            }
        }

        // update the fields excluding the unique id
        $update_fvt_lst = new sql_par_field_list();
        foreach ($fld_lst_chg as $fld) {
            $update_fvt_lst->add($fvt_lst->get($fld, $msg));
        }
        $sc_update = clone $sc;
        $sc_par_lst_upd = new sql_type_list([sql_type::NAMED_PAR, sql_type::UPDATE, sql_type::UPDATE_PART]);
        $sc_par_lst_upd_ex_log = $sc_par_lst_upd->remove(sql_type::LOG);
        if ($usr_tbl) {
            $sc_par_lst_upd_ex_log->add(sql_type::USER);
        }
        $qp_update = $this->sql_common($sc_update, $sc_par_lst_upd_ex_log);
        if ($usr_tbl) {
            $sc_par_lst_upd->add(sql_type::USER);
        }
        $qp_update->sql = $sc_update->create_sql_update(
            $id_fld, $id_val, $update_fvt_lst, [], $sc_par_lst_upd, true, '', $id_fld);
        // add the insert row to the function body
        $sql .= ' ' . $qp_update->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the actual change
        $qp_chg = clone $qp;
        $qp_chg->sql = $sc->create_sql_update(
            $id_fld, $id_val, $par_lst_out, [], $sc_par_lst);
        $qp_chg->par = $fvt_lst->values();

        // merge all together and create the function
        $qp->sql = $qp_chg->sql . $sql . ';';
        $qp->par = $par_lst_out->values();

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * create the sql statement to add a new value or result to the database
     * TODO Prio 2 review
     * TODO Prio 2 add qp merge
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
        $usr_tbl = $sc_par_lst_sub->is_usr_tbl();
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
        if ($sc->db_type == sql_db::MYSQL and !$usr_tbl) {
            $sql .= ' ' . sql::LAST_ID_MYSQL . $sc->var_name_row_id($sc_par_lst_sub) . '; ';
        }

        $qp->sql = $sql;
        $qp->par_fld = $fvt_insert;

        return $qp;
    }

    /**
     * @return user_message a message to use a different name
     */
    function id_used_msg(sandbox_multi $obj_to_add): user_message
    {
        $lib = new library();
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        // the message asks for another name like the named sandbox objects do, so the value is
        // the name key and not the class name, which would read "use another group group"
        $msg->add(msg_id::NAME_ALREADY_EXISTS, [
            msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
            msg_id::VAR_NAME => $obj_to_add->dsp_id(),
            msg_id::VAR_VALUE => msg_id::KEY_TYPE_NAME->value
        ]);
        return $msg;
    }

    /**
     * overwritten by the child objects
     * TODO Prio 2 to be overwritten by the sandbox value function
     * @return bool true if the db table for up to 4 phrases with a 8bit int key can be used
     */
    function is_prime(): bool
    {
        log_err('dummy is_prime() function called in sandbox_multi, which should never happen');
        return true;
    }

    /**
     * overwritten by the child objects
     * TODO Prio 2 to be overwritten by the sandbox value function
     * @return bool true if the db table for up to 4 phrases with a 8bit int key can be used
     */
    function is_main(): bool
    {
        log_err('dummy is_main() function called in sandbox_multi, which should never happen');
        return true;
    }

    /**
     * overwritten by the child objects
     * TODO Prio 2 to be overwritten by the sandbox value function
     * @return bool true if the db table key of 512bit is not enough
     */
    function is_big(): bool
    {
        log_err('dummy is_big() function called in sandbox_multi, which should never happen');
        return true;
    }

    /**
     * TODO Prio 2 create a function max_phrases that is overwritten by the result object
     * @param bool $all
     * @return array
     */
    function id_names(bool $all = false): array
    {
        if ($this::class == value::class) {
            return $this->grp()->id_names($all);
        } else {
            if ($this->is_main()) {
                if ($this->is_standard()) {
                    return $this->grp()->id_names($all, group_id::MAIN_PHRASES_STD);
                } else {
                    return $this->grp()->id_names($all, result_id::MAIN_PHRASES_ALL);
                }
            } else {
                return $this->grp()->id_names($all);
            }
        }
    }

    function id_lst(): array
    {
        return $this->grp()->id_lst();
    }

    /**
     * @return int|array|string the database id as used for the unique selection of one value
     *                          either the string with the id for the group id
     *                          or an 0 filled array with the phrase ids
     */
    function id_or_lst(): int|array|string
    {
        if ($this->is_prime() and $this::class != group::class) {
            $grp_id = new group_id();
            $id_lst = $grp_id->get_array($this->id());
            for ($i = count($id_lst); $i < group_id::PRIME_PHRASES_STD; $i++) {
                $id_lst[] = 0;
            }
            return $id_lst;
        } else {
            return $this->id();
        }
    }

    /**
     * dummy function to remove depending on objects, which needs to be overwritten by the child classes
     */
    function del_links(): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'del_links',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of database field names, values and types that have been changed compared to a given object
     * to add to the list with the list of the child object e.g. word
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_multi $sbx the same sandbox as this to compare which fields have been changed
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_changed_sandbox_list(sandbox_multi $sbx, sql_type_list $sc_par_lst): sql_par_field_list
    {
        global $sys;

        $lst = new sql_par_field_list();
        $sc = new sql_creator();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        if ($sbx->excluded <> $this->excluded) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_EXCLUDED,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_EXCLUDED),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_EXCLUDED,
                $this->excluded,
                sql_db::FLD_EXCLUDED_SQL_TYP,
                $sbx->excluded
            );
        }
        // an unset share or protection of e.g. an update put message does not remove the database setting
        // and matches the defaults that the standard row is loaded with (row_mapper_std)
        // to remove a share or protection setting the type e.g. no_protection must be given
        if ($this->share_id != null and $sbx->share_id != $this->share_id) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_SHARE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_SHARE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            // the share type of the user row is used before the one of the owner, so public is saved as unset in the
            // user row, because else the value stays readable for the user if the owner makes it private
            $is_public = ($this->share_id == $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC));
            $lst->add_field(
                fields::FLD_SHARE,
                ($sc_par_lst->is_usr_tbl() and $is_public) ? null : $this->share_id,
                self::FLD_SHARE_SQL_TYP,
                $sbx->share_id
            );
        }
        if ($this->protection_id != null and $sbx->protection_id <> $this->protection_id) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_PROTECT,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_PROTECT),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_PROTECT,
                $this->protection_id,
                self::FLD_PROTECT_SQL_TYP,
                $sbx->protection_id
            );
        }
        return $lst;
    }


    /*
     * type field
     *
     * functions that are not used in this object, but in many child objects
     * and that is predefined in the main parent object to avoid code redundancy
     *
     * could and should be moved to a user_sandbox_type_extension object
     * as soon as php allows something like 'extends _sandbox_named and user_sandbox_type_extension'
     */

    /**
     * dummy function that should be overwritten by the child object
     * @return string the name of the object type
     */
    function type_name(): string
    {
        return log_missing_overwrite('type_name', $this::class);
    }


    /*
     * sql write fields
     */

    /**
     * list of all fields that might be saved to the database
     * excluding internal object vars like the usr_cgf_id
     *
     * @return array with the field names of the object and any child object
     */
    function db_fields_all_sandbox(): array
    {
        return [fields::FLD_EXCLUDED, fields::FLD_SHARE, fields::FLD_PROTECT];
    }

    /**
     * list of fields that have been changed compared to a given object
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_multi $sbx the same sandbox as this to compare which fields have been changed
     * @return array with the field names of the object and any child object
     */
    function db_fields_changed_sandbox(sandbox_multi $sbx): array
    {
        $lst = [];
        if ($sbx->excluded <> $this->excluded) {
            $lst[] = [
                fields::FLD_EXCLUDED,
                $this->excluded,
                sql_db::FLD_EXCLUDED_SQL_TYP
            ];
        }
        // an unset share or protection matches the defaults, like in db_changed_sandbox_list
        if ($this->share_id != null and $sbx->share_id <> $this->share_id) {
            $lst[] = [
                fields::FLD_SHARE,
                $this->share_id,
                self::FLD_SHARE_SQL_TYP
            ];
        }
        if ($this->protection_id != null and $sbx->protection_id <> $this->protection_id) {
            $lst[] = [
                fields::FLD_PROTECT,
                $this->protection_id,
                self::FLD_PROTECT_SQL_TYP
            ];
        }
        return $lst;
    }


    /*
     * sql helper
     */

    function table_type(): sql_type
    {
        log_err('dummy table_type() function called in sandbox_multi, which should never happen');
        return sql_type::MAIN;
    }

    function value_type(): sql_type
    {
        log_err('dummy value_type() function called in sandbox_multi, which should never happen');
        return sql_type::NUMERIC;
    }

    public function sql_field_type(): sql_field_type
    {
        log_err('overwrite for sql_field_type() missing for ' . $this->dsp_id());
        return sql_field_type::NUMERIC_FLOAT;
    }

    function table_extension(): string
    {
        $msg = 'ERROR: dummy table_extension() function called in ' . $this::class . ', which should never happen';
        log_err($msg);
        return $msg;
    }

    /**
     * TODO Prio 2 review and add unit tests for all cases
     * @return sql_field_type with the type of the id
     */
    function id_field_type(): sql_field_type
    {
        if ($this->is_prime()) {
            return sql_field_type::INT;
        } elseif ($this->is_main()) {
            return sql_field_type::INT;
        } elseif ($this->is_big()) {
            return sql_field_type::TEXT;
        } else {
            return sql_field_type::KEY_512;
        }
    }

    /**
     * @param bool $usr_tbl true if also the user group id field should be returned
     * @param bool $usr_only true if only the user table field should be returned
     * @return string|array with the id field for a none prime value
     */
    function id_field_group(bool $usr_tbl = false, bool $usr_only = false): string|array
    {
        $lib = new library();
        $fld_name = $lib->class_to_name(group::class) . sql_db::FLD_EXT_ID;
        if (!$usr_tbl) {
            if ($usr_only) {
                return sql_db::TBL_USER_PREFIX . $fld_name;
            } else {
                return $fld_name;
            }
        } else {
            $id_fields = array();
            $id_fields[] = $fld_name;
            $id_fields[] = sql_db::TBL_USER_PREFIX . $fld_name;
            return $id_fields;
        }
    }


    /*
     * internal
     */

    /**
     * @return bool true if this sandbox object has a name as unique key
     * final function overwritten by the child object
     */
    function is_named_obj(): bool
    {
        return true;
    }

    /**
     * @return bool true if this sandbox object links two objects
     * final function overwritten by the child object
     */
    function is_link_obj(): bool
    {
        return false;
    }

    /**
     * @return bool true if this sandbox object is a value or result
     * final function overwritten by the child object
     */
    function is_value_obj(): bool
    {
        return true;
    }


    /*
     * internal check
     */

    /**
     * TODO Prio 2 deprecate because using the object const is actually faster in execution
     * return the expected database id field name of the object
     * should actually be static, but seems to be not yet possible
     * TODO Prio 2 check if it can be combined with id_field()
     */
    function fld_id(string $class = self::class): string
    {
        $lib = new library();
        return $lib->class_to_name($class) . sql_db::FLD_EXT_ID;
    }

    function fld_usr_id(string $class = self::class): string
    {
        $lib = new library();
        return sql_db::USER_PREFIX . $lib->class_to_name($class) . sql_db::FLD_EXT_ID;
    }

    function fld_name(string $class = self::class): string
    {
        $lib = new library();
        return $lib->class_to_name($class) . sql_db::FLD_EXT_NAME;
    }

    /**
     * @param object $api_obj frontend API object filled with the database id
     */
    function fill_api_obj(object $api_obj): void
    {
        $api_obj->set_id($this->id());
    }

    /**
     * TODO Prio 2 deprecate
     * fill a similar object that is extended with display interface functions
     *
     * @param object $dsp_obj the object that should be filled with all user sandbox values
     */
    function fill_ui_obj(object $dsp_obj): void
    {
        $dsp_obj->set_id($this->id());
        $dsp_obj->usr_cfg_id = $this->usr_cfg_id;
        $dsp_obj->usr = $this->get_user();
        $dsp_obj->set_owner_id($this->owner_id());
        $dsp_obj->excluded = $this->is_excluded();
    }

    /*
      these functions differ for each object, so they are always in the child class and not this in the superclass

      private function load_standard() {
      }

      function load() {
      }

    */

}


