<?php

/*

    model/formula/formula_link.php - link a formula to a word
    ------------------------------

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - set and get:       to capsule the vars from unexpected changes
    - preloaded:         select e.g. types from cache
    - load:              database access object (DAO) functions
    - save:              manage to update the database
    - sql write fields:  field list for writing to the database
    - message:           add message function that might be overwritten by a child object for a more precise message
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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_LOG . 'change_table_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'formula_link_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';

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
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;

class formula_link extends sandbox_link
{

    /*
     * db const
     */

    // object specific database and JSON object field names
    const string TBL_COMMENT = 'for the link of a formula to phrases e.g. if the term pattern of a value matches this term pattern';
    // the database and JSON object field names used only for formula links
    const string FLD_ID = 'formula_link_id';
    const string FLD_TYPE = 'formula_link_type_id';
    const string FLD_ORDER = fields::FLD_ORDER_NBR;
    const sql_par_type FLD_ORDER_SQL_TYP = sql_par_type::INT;
    // the names of the linked objects as the list query joins them; the suffix is the position
    // of the join, so both must match the join order of formula_link_list::load_sql
    const string FLD_PHRASE_NAME_JOINED = phrase::FLD_NAME . '1';
    const string FLD_FORMULA_NAME_JOINED = formula_fields::FLD_NAME . '2';

    // all database field names excluding the id
    const array FLD_NAMES = array(
        formula_fields::FLD_ID,
        phrase::FLD_ID,
        user_db::FLD_ID,
        formula_link_type::FLD_ID,
        self::FLD_ORDER,
        fields::FLD_DESCRIPTION,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // list of the link database field names
    const array FLD_NAMES_LINK = array(
        formula_fields::FLD_ID,
        phrase::FLD_ID
    );
    // all text database field names that the user can change
    const array FLD_NAMES_USR = array(
        fields::FLD_DESCRIPTION
    );
    // all numeric database field names that the user can change
    const array FLD_NAMES_NUM_USR = array(
        formula_link_type::FLD_ID,
        self::FLD_ORDER,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // all database field names excluding the id used to identify if there are some user-specific changes
    const array ALL_SANDBOX_FLD_NAMES = array(
        formula_link_type::FLD_ID,
        self::FLD_ORDER,
        fields::FLD_DESCRIPTION,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // the must fields of the user table only: the language is part of the key of the user table,
    // so a user row can be the translation of the description
    const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = array(
        [language::FLD_ID, sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ONE, sql::INDEX, language::class, language::FLD_ID_USR_COM],
    );
    // list of fields that CAN be changed by the user
    const array FLD_LST_USER_CAN_CHANGE = array(
        [formula_link_type::FLD_ID, type_object::FLD_ID_SQL_TYP, sql_field_default::NULL, sql::INDEX, formula_link_type::class, '', formula_link_type::FLD_ID],
        [self::FLD_ORDER, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [fields::FLD_DESCRIPTION, sql_db::FLD_DESCRIPTION_SQL_TYP, sql_field_default::NULL, '', '', ''],
    );
    // list of fields that CANNOT be changed by the user
    const array FLD_LST_NON_CHANGEABLE = array(
        [formula_fields::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, formula::class, ''],
        [phrase::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, '', ''],
    );

    // overwrite the parent link const
    const string FLD_FROM = formula_fields::FLD_ID;
    const string FLD_PREDICATE = formula_link_type::FLD_ID;
    const string FLD_TO = phrase::FLD_ID;


    /*
     * object vars
     */

    // database fields additional to the user sandbox_link fields
    public ?int $order_nbr = null;    // to set the priority of the formula links
    // why the formula applies to the phrase e.g. which time period the increase is for
    public ?string $description = null;


    /*
     * construct and map
     */

    /**
     * formula_link constructor that set the parameters for the _sandbox object
     */
    function __construct(user $usr)
    {
        parent::__construct($usr);
        $lib = new library();
        $this->from_name = $lib->class_to_name(formula::class);
        $this->to_name = $lib->class_to_name(phrase::class);

        $this->reset(true);
        global $sys;
        $this->set_predicate_id($sys->typ_lst->frm_lnk_typ->id(formula_link_types::DEFAULT));
    }

    function reset(bool $keep_user = false): void
    {
        if ($keep_user) {
            $usr = $this->get_user();
        } else {
            $usr = new user();
        }
        parent::reset($keep_user);

        $this->reset_objects($usr);

        $this->order_nbr = null;
        $this->description = null;
        $this->predicate_id = null;
    }

    /**
     * reset the in memory fields used e.g. if some ids are updated
     */
    private function reset_objects(user $usr): void
    {
        $this->set_formula(new formula($usr));
        $this->set_phrase(new phrase($usr));
    }

    /**
     * map the database fields to the object fields
     *
     * @param array|null $db_row with the data directly from the database
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @return bool true if the formula link is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = self::FLD_ID
    ): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, self::FLD_ID);
        if ($result) {
            // TODO Prio 2 load by if from cache?
            if (key_exists(formula_fields::FLD_ID, $db_row)) {
                $this->formula()->id = $db_row[formula_fields::FLD_ID];
                // set_obj_from_id (not set_id) so a negative phrase id is mapped to a triple
                // and a positive id to a word; otherwise the to object stays a word with the
                // triple id and is_same() wrongly reports the link as different on re-import
                $this->phrase()->set_obj_from_id($db_row[phrase::FLD_ID]);
                $this->predicate_id = $db_row[formula_link_type::FLD_ID];
                $this->order_nbr = $db_row[formula_link::FLD_ORDER];
                if (key_exists(fields::FLD_DESCRIPTION, $db_row)) {
                    $this->description = $db_row[fields::FLD_DESCRIPTION];
                }
                // the list query joins the names of both linked objects, so that the link can
                // name them e.g. in the change log; a load by id has no join and no names
                if (array_key_exists(self::FLD_FORMULA_NAME_JOINED, $db_row)) {
                    $msg->merge($this->formula()->set_name($db_row[self::FLD_FORMULA_NAME_JOINED]));
                }
                if (array_key_exists(self::FLD_PHRASE_NAME_JOINED, $db_row)) {
                    $this->phrase()->set_name($db_row[self::FLD_PHRASE_NAME_JOINED]);
                }
            } else {
                log_warning('formula id missing for ' . $this->dsp_id());
            }
        }
        return ($result and $msg->is_ok());
    }

    /**
     * map a formula link api json to this model formula link object
     * @param array $api_json the api array with the values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @param data_object|null $dto the data object that contains the already imported formulas
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(
        array        $api_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        global $sys;

        parent::api_mapper($api_json, $msg);

        // the parent mapper resets the default type set by the constructor and the frontend sends
        // no type for a simple link, so a link without a type is the default link like a new one
        if ($this->predicate_id() == null) {
            $this->set_predicate_id($sys->typ_lst->frm_lnk_typ->id(formula_link_types::DEFAULT));
        }
        if (array_key_exists(json_fields::FORMULA_ID, $api_json)) {
            $this->set_formula_from_id($api_json[json_fields::FORMULA_ID], $msg, $dto);
        }
        if (array_key_exists(json_fields::FORMULA, $api_json)) {
            $this->set_formula_from_api_json($api_json[json_fields::FORMULA], $msg);
        }
        if (array_key_exists(json_fields::PHRASE_ID, $api_json)) {
            $this->set_phrase_from_id($api_json[json_fields::PHRASE_ID], $msg, $dto);
        }
        if (array_key_exists(json_fields::PHRASE, $api_json)) {
            $this->set_phrase_from_api_json($api_json[json_fields::PHRASE], $msg);
        }
        if (array_key_exists(json_fields::PRIORITY, $api_json)) {
            $this->order_nbr = $api_json[json_fields::PRIORITY];
        }
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            $this->description = $api_json[json_fields::DESCRIPTION];
        }

        return $msg->is_ok();
    }

    /**
     * set the vars of this formula link object based on the given json without writing to the database
     * the code_id is not expected to be included in the im- and export because the internal views are not expected to be included in the ex- and import
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the data object that contains the already imported formulas
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        // reset the all parameters for these formula link object but keep the user
        $this->reset(true);

        parent::import_mapper($in_ex_json, $msg, $dto);

        // import the formula
        if (array_key_exists(json_fields::FORMULA, $in_ex_json)) {
            $frm_json = $in_ex_json[json_fields::FORMULA];
            if (is_array($frm_json)) {
                if (count($frm_json) == 1 and array_key_exists(json_fields::NAME, $frm_json)) {
                    $frm_json = $frm_json[json_fields::NAME];
                }
            }
            if (is_string($frm_json)) {
                $frm = $dto?->get_formula_by_name($frm_json, $msg);
                if ($frm == null) {
                    $msg->add(msg_id::FORMULA_MISSING_IMPORT, [
                        msg_id::VAR_FORMULA => $frm_json,
                        msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                    ]);
                    $frm = new formula($msg->usr);
                    $frm->set_name($frm_json);
                }
                $this->set_formula($frm);
            } elseif (is_array($frm_json)) {
                $frm = new formula($msg->usr);
                $frm->import_mapper($frm_json, $msg, $dto);
                if ($msg->is_ok()) {
                    $this->set_formula($frm);
                }
            }
        } else {
            $msg->add_info_with_vars(msg_id::FORMULA_CREATED, [
                msg_id::VAR_FORMULA_NAME => $in_ex_json[json_fields::NAME] ?? ''
            ]);
            $frm = new formula($msg->usr);
            $frm->import_mapper($in_ex_json, $msg, $dto);
            $this->set_formula($frm);
        }

        // import the phrase
        if (array_key_exists(json_fields::PHRASE, $in_ex_json)) {
            $phr_json = $in_ex_json[json_fields::PHRASE];
            if (is_array($phr_json)) {
                if (count($phr_json) == 1 and array_key_exists(json_fields::NAME, $phr_json)) {
                    $phr_json = $phr_json[json_fields::NAME];
                }
            }
            if (is_string($phr_json)) {
                $phr = $dto?->get_phrase_by_name($phr_json, $msg);
                if ($phr == null) {
                    $msg->add(msg_id::PHRASE_MISSING_IMPORT, [
                        msg_id::VAR_PHRASE => $phr_json,
                        msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                    ]);
                    $phr = new phrase($msg->usr);
                    $phr->set_name($phr_json);
                }
                $this->set_phrase($phr);
            } elseif (is_array($phr_json)) {
                $phr = new phrase($msg->usr);
                $phr->import_mapper($phr_json, $msg, $dto);
                if ($msg->is_ok()) {
                    $this->set_phrase($phr);
                }
            }
        } else {
            $msg->add_info_with_vars(msg_id::PHRASE_CREATED, [
                msg_id::VAR_PHRASE_NAME => $in_ex_json[json_fields::NAME] ?? ''
            ]);
            $phr = new phrase($msg->usr);
            //$phr->import_mapper($in_ex_json, $usr_msg, $dto);
            $this->set_phrase($phr);
        }

        if (array_key_exists(json_fields::PREDICATE, $in_ex_json)) {
            global $sys;
            $this->predicate_id = $sys->typ_lst->frm_lnk_typ->id($in_ex_json[json_fields::PREDICATE]);
        }

        if (array_key_exists(json_fields::PRIORITY, $in_ex_json)) {
            $this->order_nbr = $in_ex_json[json_fields::PRIORITY];
        }
        if (array_key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }
        // after the links, because the messages of the translations name the link
        if (array_key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->import_translations($in_ex_json[json_fields::TRANSLATIONS], $msg);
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

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        if ($this->formula_id() != 0) {
            if ($typ_lst->include_phrases()) {
                $vars[json_fields::FORMULA] = $this->formula()->api_json_array($typ_lst, $msg, $usr);
            } else {
                $vars[json_fields::FORMULA_ID] = $this->formula_id();
            }
        }
        if ($this->phrase_id() != 0) {
            if ($typ_lst->include_phrases()) {
                $vars[json_fields::PHRASE] = $this->phrase()->api_json_array($typ_lst, $msg, $usr);
            } else {
                $vars[json_fields::PHRASE_ID] = $this->phrase_id();
            }
        }

        // priority is the api name of the order_nbr db field
        if ($this->order_nbr != null) {
            $vars[json_fields::PRIORITY] = $this->order_nbr;
        }
        if ($this->description != null) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }

        // a page request needs the names of the linked objects for the link title subtitle
        if ($typ_lst->incl_related()) {
            $vars = $this->api_json_array_linked(
                $vars, json_fields::FORMULA, json_fields::PHRASE, $msg, $usr);
            // the owner, changes and overwrites of the formula link default page
            if (!$typ_lst->test_mode()) {
                $owner_name = $this->owner_api_name($msg);
                if ($owner_name != null) {
                    $vars[json_fields::OWNER] = $owner_name;
                }
            }
            $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
            $vars = array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
        }

        return $vars;
    }


    /*
     * set and get
     */

    // TODO Prio 2 add function "formula()" that returns the "From_OBject (fob)"
    // TODO Prio 2 check that all link objects have a self speaking interface function for the "From_OBject (fob)" and "To_OBject (tob)"

    /**
     * set the main vars with one function
     * @param int $id the database id of the link
     * @param formula $frm the formula that should be linked
     * @param phrase $phr the phrase to which the formula should be linked
     * @return void
     */
    function set(int $id, formula $frm, phrase $phr): void
    {
        $this->id = $id;
        $this->set_formula($frm);
        $this->set_phrase($phr);
    }

    /**
     * set the formula of this link based on the formula array
     * @param int|array $api_msg_part either the id itself or an array with the id and the formula details
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return void true if setting the formula has been successful
     */
    private function set_formula_from_api_json(
        int|array    $api_msg_part,
        user_message $msg
    ): void
    {
        $frm = new formula($this->get_user());
        if (is_array($api_msg_part)) {
            $frm->api_mapper($api_msg_part, $msg);
        } else {
            $msg->add(msg_id::FORMULA_JSON_MISSING, [
                msg_id::VAR_JSON_TEXT => json_encode($api_msg_part)
            ]);
        }
        if ($msg->is_ok()) {
            $this->set_formula($frm);
        }
    }

    /**
     * set the formula of this link based on the id
     * and fill the formula based on the cache if possible
     * @param int|array $api_msg_part the id itself or an array which leads to an user error message
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @param data_object|null $dto the data object that contains the already imported formulas
     * @return void true if setting the formula has been successful
     */
    private function set_formula_from_id(
        int|array    $api_msg_part,
        user_message $msg,
        ?data_object $dto = null
    ): void
    {
        $frm = new formula($this->get_user());
        if (is_int($api_msg_part)) {
            if ($dto != null) {
                $frm = $dto->get_formula_by_id($api_msg_part, $frm);
            } else {
                $frm->id = $api_msg_part;
            }
        } else {
            $msg->add(msg_id::FORMULA_ID_MISSING, [
                msg_id::VAR_JSON_TEXT => json_encode($api_msg_part)
            ]);
        }
        if ($msg->is_ok()) {
            $this->set_formula($frm);
        }
    }

    /**
     * rename and cast the parent from object function
     * @param formula|formula_map $frm the formula that should be linked
     * @return void
     */
    function set_formula(formula|formula_map $frm): void
    {
        $this->set_fob($frm);
    }

    /**
     * set the phrase of this link based on the phrase array
     * @param int|array $api_msg_part either the id itself or an array with the id and the phrase details
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return void true if setting the phrase has been successful
     */
    private function set_phrase_from_api_json(
        int|array    $api_msg_part,
        user_message $msg
    ): void
    {
        $phr = new phrase($this->get_user());
        if (is_array($api_msg_part)) {
            $phr->api_mapper($api_msg_part, $msg);
        } else {
            $msg->add(msg_id::FORMULA_JSON_MISSING, [
                msg_id::VAR_JSON_TEXT => json_encode($api_msg_part)
            ]);
        }
        if ($msg->is_ok()) {
            $this->set_phrase($phr);
        }
    }

    /**
     * set the phrase of this link based on the id
     * and fill the phrase based on the cache if possible
     * @param int|array $api_msg_part the id itself or an array which leads to an user error message
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @param data_object|null $dto the data object that contains the already imported phrases
     * @return void true if setting the phrase has been successful
     */
    private function set_phrase_from_id(
        int|array    $api_msg_part,
        user_message $msg,
        ?data_object $dto = null
    ): void
    {
        $phr = new phrase($this->get_user());
        if (is_int($api_msg_part)) {
            if ($dto != null) {
                $phr = $dto->get_phrase_by_id($api_msg_part, $phr);
            } elseif ($api_msg_part != 0) {
                // with the sign, because a formula can be linked to a triple
                $phr->set_obj_from_id($api_msg_part);
            }
        } else {
            $msg->add(msg_id::FORMULA_ID_MISSING, [
                msg_id::VAR_JSON_TEXT => json_encode($api_msg_part)
            ]);
        }
        if ($msg->is_ok()) {
            $this->set_phrase($phr);
        }
    }

    /**
     * rename and cast the parent from object function
     * @param phrase $phr the phrase to which the formula should be linked
     * @return void
     */
    function set_phrase(phrase $phr): void
    {
        $this->set_tob($phr);
    }

    function formula(): combine_named|sandbox_named|formula
    {
        return $this->fob();
    }

    function phrase(): combine_named|sandbox_named|phrase
    {
        return $this->tob();
    }

    /**
     * @return int the formula id and null if the formula is not set
     */
    function formula_id(): int
    {
        $result = 0;
        if ($this->fob() != null) {
            if ($this->fob()->id() > 0) {
                $result = $this->fob()->id();
            }
        }
        return $result;
    }

    /**
     * @return int the phrase id and null if the phrase is not set
     */
    function phrase_id(): int
    {
        $result = 0;
        if ($this->tob() != null) {
            if ($this->tob()->id() != 0) {
                $result = $this->tob()->id();
            }
        }
        return $result;
    }

    /**
     * expose the order number as pos
     * @return int|null
     */
    function pos(): ?int
    {
        return $this->order_nbr;
    }

    /**
     * overwrite the link type function
     * @return string|null the code id of the verb
     */
    function get_predicate_code_id(): ?string
    {
        global $sys;
        $id = $this->predicate_id();
        $typ = $sys->typ_lst->frm_lnk_typ->get($this->predicate_id());
        if ($typ != null) {
            return $typ->get_code_id();
        } else {
            $msg = 'formula link type with id ' . $id . ' is missing';
            log_err($msg);
            return $msg;
        }
    }


    /*
     * preloaded
     */

    /**
     * get the name of the formula link type
     * @return string the name of the formula link type
     */
    function predicate_name(): string
    {
        global $sys;
        return $sys->typ_lst->frm_lnk_typ->name($this->predicate_id);
    }


    /*
     * load
     */

    /**
     * create an SQL statement to retrieve the user-specific formula link from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. standard for values and results
     * @return sql_par the SQL statement base on the parameters set in $this
     */
    function load_sql_user_changes(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        return parent::load_sql_user_changes($sc, $sc_par_lst);
    }

    /**
     * create the common part of an SQL statement to retrieve the parameters of a formula link from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class): sql_par
    {
        $qp = new sql_par($class);
        $qp->name .= $query_name;

        $sc->set_class($class);
        $sc->set_name($qp->name);
        // the description in the language of the request (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(self::FLD_NAMES_LINK);
        $sc->set_usr_fields(self::FLD_NAMES_USR);
        $sc->set_usr_num_fields(self::FLD_NAMES_NUM_USR);

        return $qp;
    }

    /**
     * @return string the query name extension to make the query name unique and parameter specific
     */
    private function load_sql_name_extension(): string
    {
        $result = '';
        if ($this->id() != 0) {
            $result .= sql_db::FLD_ID;
        } elseif ($this->is_unique()) {
            $result .= 'link_ids';
        } else {
            log_err("Either the database ID (" . $this->id() . ") or the link ids must be set to load a word.", "formula_link->load");
        }
        return $result;
    }

    /**
     * load a named user sandbox object by name
     * @param formula|formula_map $frm the formula that is supposed to be linked
     * @param phrase $phr the phrase that is linked to the formula
     * @param string $class the name of the child class from where the call has been triggered
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_link(formula|formula_map $frm, phrase $phr, user_message $msg, string $class = self::class): int
    {
        global $sys;
        $id = parent::load_by_link_id( $frm->id(), $msg, $sys->typ_lst->frm_lnk_typ->default_id(), $phr->id(), $class );
        // no need to reload the linked objects, just assign it
        if ($id != 0) {
            $this->set_formula($frm);
            $this->set_phrase($phr);
        }
        return $id;
    }

    /**
     * load the object parameters for all users by the standard formula link from the database
     *
     * @param int $from_id the id of the from link object
     * @param int $to_id the id of the to link object
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_standard_by_link(
        int $from_id,
        int $to_id,
        user_message $msg
    ): bool
    {
        return parent::load_standard_by_link_parent(
            formula_fields::FLD_ID, $from_id,
            phrase::FLD_ID, $to_id, $msg
        );
    }

    /**
     * to load the formula and the phase object
     * if the link object is loaded by an external query like in user_display to show the sandbox
     * @param user_message $msg to collect the message due to missing links
     * @return bool true if the loading of the linked objects has been successful
     */
    function reload_objects(user_message $msg): bool
    {
        if ($this->formula_id() > 0) {
            $frm = new formula($this->get_user());
            $frm->load_by_id($this->formula_id(), $msg);
            if ($frm->id() > 0) {
                $this->set_formula($frm);
            } else {
                $msg->add(msg_id::LOAD_FORMULA_BY_ID_FAILED, [
                    msg_id::VAR_FORMULA => $this->formula()->dsp_id()
                ]);
            }
        }
        // the phrase is loaded even if the message already reports a problem, because e.g. the
        // delete log names the phrase and its sql function is created only once per name
        if ($this->phrase_id() <> 0) {
            $phr = new phrase($this->get_user());
            $phr_msg = new user_message($msg->usr); // a buffer, because the load does not start on the problem already reported, merged below
            $phr->load_by_id($this->phrase_id(), $phr_msg);
            $msg->merge($phr_msg);
            if ($phr->id() != 0) {
                $this->set_phrase($phr);
            } else {
                $msg->add(msg_id::LOAD_PHRASE_BY_ID_FAILED, [
                    msg_id::VAR_PHRASE => $this->phrase()->dsp_id()
                ]);
            }
        }
        return parent::reload_objects($msg);
    }

    function from_field(): string
    {
        return formula_fields::FLD_ID;
    }

    function to_field(): string
    {
        return phrase::FLD_ID;
    }

    function type_field(): string
    {
        return formula_link_type::FLD_ID;
    }

    /**
     * @return string the field name of the name db field as a function for complex overwrites
     */
    function name_field(): string
    {
        return '';
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields of this component
     * which does not include the internal database id
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load true if any missing data should be loaded while creating the array
     * @return array with the json fields
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);
        if ($this->formula()?->name() != null) {
            $vars[json_fields::FORMULA] = $this->formula()->export_json($msg, $exp_typ, $do_load);
        }
        if ($this->phrase()?->name() != null) {
            $vars[json_fields::PHRASE] = $this->phrase()->export_json($msg, $exp_typ, $do_load);
        }

        // do not include the default link type in the export
        global $sys;
        if ($this->predicate_id == $sys->typ_lst->frm_lnk_typ->id(formula_link_types::DEFAULT)) {
            unset($vars[json_fields::PREDICATE]);
        }
        if ($this->order_nbr != null) {
            $vars[json_fields::PRIORITY] = $this->order_nbr;
        }
        if ($this->description != null) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }

        return $vars;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param formula_link|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param formula_link|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return formula_link|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        formula_link|CombineObject|db_object_seq_id $std_obj,
        formula_link|CombineObject|db_object_seq_id $result
    ): formula_link|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->formula_id() !== $this->formula_id()) {
            $result->set_formula($this->formula());
        }
        if ($std_obj->phrase_id() !== $this->phrase_id()) {
            $result->set_phrase($this->phrase());
        }
        if ($std_obj->order_nbr !== $this->order_nbr) {
            $result->order_nbr = $this->order_nbr;
        }
        if ($std_obj->description !== $this->description) {
            $result->description = $this->description;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this formula_link object based on the given object
     *
     * @param formula_link|CombineObject|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(formula_link|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->order_nbr === null and $obj->order_nbr !== null) {
            $this->order_nbr = $obj->order_nbr;
        }
        if ($this->description === null and $obj->description !== null) {
            $this->description = $obj->description;
        }
        return $msg;
    }


    /*
     * save
     */

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if no one has used this formula
     */
    function not_used(user_message $msg): bool
    {
        log_debug('formula_link->not_used (' . $this->id() . ')');

        // to review: maybe replace by a database foreign key check
        return $this->not_changed($msg);
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if no other user has modified the formula link
     */
    function not_changed(user_message $msg): bool
    {
        log_debug($this->id() . ' by someone else than the owner (' . $this->owner_id() . ')');

        global $db_con;
        $lib = new library();
        $result = true;
        $qp = $this->not_changed_sql($db_con->sql_creator());
        $db_con->usr_id = $this->get_user()->id;
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            if ($db_row[user_db::FLD_ID] > 0) {
                $result = false;
            }
        }
        log_debug('for ' . $this->dsp_id() . ' is ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     *                 to check if no one else has changed the formula link
     */
    function not_changed_sql(sql_creator $sc): sql_par
    {
        $sc->set_class(formula_link::class);
        return $sc->load_sql_not_changed($this->id(), $this->owner_id());
    }

    /**
     * set the main log entry parameters for updating one display word link field
     * e.g. that the user can see "moved formula list to position 3 in word view"
     * @param user_message $msg to collect the message e.g. if the field cannot be changed
     * @return change the change log object with the presets for formula links
     */
    function log_upd_field(user_message $msg): change
    {
        $log = new change($this->get_user());
        $log->set_action(change_actions::UPDATE, $msg);
        if ($this->can_change($msg)) {
            $log->set_class(formula_link::class, $msg);
        } else {
            $log->set_table(change_tables::FORMULA_LINK_USR, $msg);
        }

        return $log;
    }


    protected function all_sandbox_fields(): array
    {
        return self::ALL_SANDBOX_FLD_NAMES;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_all_fields_link($sc_par_lst),
            [
                self::FLD_ORDER,
                fields::FLD_DESCRIPTION,
            ],
            parent::db_fields_all_sandbox()
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param formula_link|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        formula_link|db_object_seq_id $obj,
        user_message                  $msg,
        sql_type_list                 $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        // for the standard table the type field should always be included because it is part of the prime index
        if ($obj->predicate_id() !== $this->predicate_id() or (!$usr_tbl and $sc_par_lst->is_insert())) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . formula_link_type::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . formula_link_type::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            if ($this->predicate_id() < 0) {
                $msg->add(msg_id::FORMULA_LINK_TYPE_MISSING, [
                    msg_id::VAR_TYPE => $this->predicate_id(),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                formula_link_type::FLD_ID,
                type_object::FLD_NAME,
                $this->predicate_id(),
                $obj->predicate_id(),
                $sys->typ_lst->frm_lnk_typ
            );
        }
        if ($obj->pos() !== $this->pos()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . self::FLD_ORDER,
                    $sys->typ_lst->cng_fld->id($table_id . self::FLD_ORDER),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                self::FLD_ORDER,
                $this->pos(),
                self::FLD_ORDER_SQL_TYP,
                $obj->pos()
            );
        }
        if ($obj->description !== $this->description) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_DESCRIPTION,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_DESCRIPTION),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_DESCRIPTION,
                $this->description,
                sql_db::FLD_DESCRIPTION_SQL_TYP,
                $obj->description
            );
        }
        return $lst->merge($this->db_changed_sandbox_list($obj, $sc_par_lst));
    }


    /*
     * message
     */

    function message_from_invalid(user_message $msg): void
    {
        $msg->add(msg_id::MANDATORY_FORMULA_IN_LINK_INVALID, [
            msg_id::VAR_FORMULA_NAME => $this->formula()->dsp_id(),
            msg_id::VAR_NAME => $this->phrase()->dsp_id(),
        ]);
    }

    function message_to_invalid(user_message $msg): void
    {
        $msg->add(msg_id::MANDATORY_PHRASE_IN_LINK_INVALID, [
            msg_id::VAR_PHRASE_NAME => $this->phrase()->dsp_id(),
            msg_id::VAR_NAME => $this->formula()->dsp_id(),
        ]);
    }


    /*
     * debug
     */

    /**
     * @return string the html code to display the link name
     */
    function name(): string|null
    {
        $result = null;

        if ($this->formula() != null) {
            $result = $this->formula()->name();
        }
        if ($this->phrase_id() != 0) {
            // append, because the name of a link is the name of both linked objects
            $result .= ' to ' . $this->phrase()->name();
        }

        return $result;
    }

}