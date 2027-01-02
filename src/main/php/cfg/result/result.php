<?php

/*

    model/result/result.php - the calculated numeric result of a formula
    -----------------------

    $res is the suggested var name

    TODO Prio 2 add these function
    TODO Prio 2 rename to result
    TODO Prio 2 create a separate table for the time series results

    set_dirty_on_value_update  - set all formula result value to dirty that are depending on an updated values via Apache Kafka messages not via database
    set_dirty_on_result_update - set all formula result value to dirty that are depending on an updated formula result
    set_cleanup_prio           - define which formula results needs to be updated first
    cleanup                    - update/calculated all dirty formula results
                               do the cleanup calculations always "in memory"
                               drop the results in blocks to the database

    The main sections of this object are
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message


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

namespace Zukunft\ZukunftCom\main\php\cfg\result;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_ELEMENT . 'element_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_FORMULA . 'figure.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::MODEL_FORMULA . 'formula_db.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'element_types.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'result_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\expression;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\result_fields;
use DateTime;
use DateTimeInterface;

class result extends sandbox_value
{

    /*
     * db const
     */

    const string TBL_COMMENT = 'to cache the formula ';
    const string TBL_COMMENT_PRIME = 'to cache the formula most often requested ';
    const string TBL_COMMENT_STD = 'to cache the formula public unprotected ';
    const string TBL_COMMENT_USER = 'to cache the user-specific changes of ';

    // forward the const to enable usage of $this::CONST_NAME
    const array FLD_NAMES = result_db::FLD_NAMES;
    const array FLD_NAMES_NUM_USR = result_db::FLD_NAMES_NUM_USR;
    const array FLD_NAMES_USR_ONLY = result_db::FLD_NAMES_USR_ONLY;

    const array FLD_ALL_TIME_SERIES = result_db::FLD_ALL_TIME_SERIES;
    const array FLD_ALL_TIME_SERIES_USER = result_db::FLD_ALL_TIME_SERIES_USER;

    const array TBL_LIST = result_db::TBL_LIST;

    const array FLD_KEY_PRIME = result_db::FLD_KEY_PRIME;
    const array FLD_KEY_PRIME_USER = result_db::FLD_KEY_PRIME_USER;
    const array FLD_ALL_CHANGED = result_db::FLD_ALL_CHANGED;
    const array FLD_ALL_SOURCE = result_db::FLD_ALL_SOURCE;
    const array FLD_ALL_SOURCE_GROUP = result_db::FLD_ALL_SOURCE_GROUP;
    const array FLD_ALL_SOURCE_GROUP_PRIME = result_db::FLD_ALL_SOURCE_GROUP_PRIME;
    const array FLD_ALL_SOURCE_GROUP_BIG = result_db::FLD_ALL_SOURCE_GROUP_BIG;
    const array FLD_ALL_OWNER = result_db::FLD_ALL_OWNER;
    const array FLD_ALL_CHANGER = result_db::FLD_ALL_CHANGER;

    // the type of the source_group_id field by the result table: the bigint of the prime and main
    // table, char(112) of the standard table and text of the big table; by the table and not by
    // the source group, so that each prepared insert of a table has always the same field types
    const array SRC_GRP_FIELD_TYPES = [
        sql_type::PRIME->value => sql_field_type::INT,
        sql_type::MAIN->value => sql_field_type::INT,
        sql_type::MOST->value => sql_field_type::KEY_512,
        sql_type::BIG->value => sql_field_type::TEXT,
    ];

    // the tables that a source group can move a result to, each with the tables of the own
    // phrases that are smaller, in the order of the fallback load (see load_moved)
    const array MOVED_FROM_TABLE_TYPES = [
        sql_type::MOST->value => [sql_type::PRIME, sql_type::MAIN],
        sql_type::BIG->value => [sql_type::PRIME, sql_type::MAIN, sql_type::MOST],
    ];

    // the decimals that a recalculation repeats: a stored number has six, e.g. the calc-validation numbers of an
    // import, and may be cut, so a difference below one unit of the fifth decimal is no change (differs_from_stored)
    const int UPDATE_DECIMALS = 5;
    // the significant digits of a float calculation, below which the difference of a big number is only noise
    const int UPDATE_SIGNIFICANT_DIGITS = 12;


    /*
     * object vars
     */

    // database fields
    public ?group $src_grp = null;      // the phrase group used that selected the numbers to calculate this result
    public formula $frm;                // the formula object used to calculate this result
    // TODO Prio 2 use the is_std of the sandbox_value object
    public ?bool $is_std = True;        // true as long as no user-specific value, formula or assignment is used for this result
    public bool $outdated = false;      // true if the number is from before an input has been deleted (save_outdated)

    // database related variables
    private ?float $number = null;


    // in memory only fields (all methods except load and save should use the wrd_lst object not the ids and not the group id)
    public ?bool $val_missing = False;         // true if at least one of the results is not set which means is NULL (but zero is a value)
    public ?bool $is_updated = False;          // true if the result has been calculated, but not yet saved
    // the description of this result e.g. the numbers used by a calc validation; not named
    // description, because get_description() of sandbox_value is the description of the phrase
    // group, which is shared by every value and result of the same phrases
    // TODO Prio 2 save it in an own "add_info" table that contains only the result id and this
    //      text: the result tables are expected to have many rows, so an additional field would
    //      grow the heavy tables for an info that only few results have
    public ?string $add_info = null;
    public ?string $ref_text = null;           // the formula text in the database reference format on which the result is based
    public ?string $num_text = null;           // the formula text filled with numbers used for the result calculation
    public ?DateTime $last_val_update = null;  // the time of the last update of an underlying value, formula result or formula
    //                                            if this is later than the last update the result needs to be updated
    private string $symbol = '';               // the symbol of the related formula element

    // the values, formulas and results that the calculation of this result has used, filled only
    // if the result has been loaded for its page (see api_json_array), otherwise null
    public ?value_list $values_used = null;
    public ?formula_list $formulas_used = null;
    public ?result_list $results_used = null;
    // the right side of the formula split into parts, each the shown text and the figure used or
    // null for an operator text, filled only for the result page like the used lists above
    public ?array $expression_parts = null;
    // the phrases that select the numbers used and if any of them is enough, decided once per
    // result, because each used list of the page asks for it (see used_phrase_selection)
    private ?array $used_selection = null;
    // the phrase ids of the source group as the keys of a set and the group id that they are decoded of
    private ?array $src_ids = null;
    private int|string|null $src_ids_of = null;
    // the bigger table in which the fallback load looks for a result that its source group has
    // moved there (see load_moved), null if the result is in the table of its source group
    private ?sql_type $moved_table_type = null;


    /*
     * construct and map
     */

    function __construct(user $usr)
    {
        parent::__construct($usr);
        $this->last_val_update = new DateTime();
        $this->reset();
    }

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->frm = new formula($this->get_user());
        $this->set_grp(new group($this->get_user()));
        $this->src_grp = new group($this->get_user());
        $this->add_info = null;
        $this->outdated = false;
        $this->moved_table_type = null;
        $this->used_selection = null;
        $this->set_id(0);
    }

    /**
     * map the database fields to the object fields
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param string $id_fld the name of the id field as set in the child class
     * @param bool $one_id_fld false if the unique database id is based on more than one field and due to that the database id should not be used for the object id
     * @return bool true if a result has been loaded and is valid
     */
    function row_mapper_multi(?array $db_row, user_message $msg, string $ext, string $id_fld = '', bool $one_id_fld = true): bool
    {
        $lib = new library();
        $result = false;
        if ($db_row !== null and $db_row !== []) {
            // a row of the group keyed result tables carries the text group key, a row of the
            // prime and main tables the phrase id columns, and a union of both kinds shows an
            // empty key for the latter, so the key decides the group (see set_grp_by_row);
            // without the phrase names, because a result list loads them for all rows with one
            // query and a single result after the mapping (see row_mapper_with_phrases)
            $one_id_fld = $this->set_grp_by_row($db_row, $msg, result_fields::FLD_ID,
                $this->id_fields_main(1, result_id::MAIN_PHRASES_ALL), false);
            $result = parent::row_mapper_multi($db_row, $msg, $ext, result_fields::FLD_ID, $one_id_fld);
        }
        if ($result) {
            // only the id is mapped, because the result row does not carry the formula name
            // (see api_json_array for the on demand load of the name)
            $this->frm = new formula($this->get_user());
            $this->frm->set((int)$db_row[formula_fields::FLD_ID]);
            // a result imported without a context has no source group in the database
            $src_grp_id = $db_row[result_fields::FLD_SOURCE_GRP] ?? null;
            if ($src_grp_id !== null and $src_grp_id !== '') {
                if (substr($ext, 0, 2) == group_id::TBL_EXT_PHRASE_ID) {
                    $this->src_grp->set_id((int)$src_grp_id);
                } else {
                    $this->src_grp->set_id($src_grp_id);
                }
            }
            $this->set_number($db_row[sandbox_multi::FLD_VALUE]);
            $this->set_owner_id($db_row[user_db::FLD_ID]);
            // a list joins the row of the user, whose number is then the number above (save_user_row)
            $this->usr_cfg_id = null;
            if (isset($db_row[sandbox::FLD_CHANGE_USER])) {
                $this->usr_cfg_id = (int)$db_row[sandbox::FLD_CHANGE_USER];
            }
            // only a list joins the user row with the flag (result_db::FLD_NAMES_USR_ONLY)
            $this->outdated = !empty($db_row[result_fields::FLD_OUTDATED] ?? null);
            $this->set_last_update($lib->get_datetime($db_row[fields::FLD_LAST_UPDATE]));
            $this->last_val_update = $lib->get_datetime($db_row[fields::FLD_LAST_UPDATE]);
            // the groups of the row may differ from a previous load of this object
            $this->used_selection = null;
        }

        return $msg->is_ok();
    }

    /**
     * map a result row of a single result load and load the result and the source phrases,
     * whereas a result list loads the phrases of all its results with one query (result_list::load)
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg to collect the mapping and loading problems
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param phrase_list|null $phr_lst the known phrases of the result, so that no phrase is loaded, also not the
     *                                  source phrases, null to load both
     * @return bool true if the result has been mapped without problems
     */
    private function row_mapper_with_phrases(
        ?array       $db_row,
        user_message $msg,
        string       $ext,
        ?phrase_list $phr_lst = null
    ): bool
    {
        $result = $this->row_mapper_multi($db_row, $msg, $ext);
        if ($result and $phr_lst !== null) {
            $this->grp()->set_phrase_list(clone $phr_lst);
        } elseif ($result) {
            // the mapper has just set the groups, so the phrases are reloaded for them
            $this->load_phrases($msg, true);
        }
        return $result;
    }

    /**
     * TODO Prio 2 move the common parts to the parent object
     * map a result api json to this model result object
     * @param array $api_json the api array with the values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        // make sure that there are no unexpected leftovers but keep the user
        $this->reset(true);

        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::ID, $api_json)) {
            $this->set_id($api_json[json_fields::ID]);
        }
        // the phrases define the result, so their group id wins over the id 0 sent for a new result;
        // an empty list (the api to the frontend omits the phrases by default) keeps the given id
        if (array_key_exists(json_fields::PHRASES, $api_json)) {
            $phr_lst = new phrase_list($this->get_user());
            $mapped = $phr_lst->api_mapper($api_json[json_fields::PHRASES], $msg);
            if ($mapped and !$phr_lst->is_empty()) {
                $this->set_id($this->grp()->set_phrase_list($phr_lst));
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

        if ($dto != null) {
            $frm_lst = $dto->formula_list();
        } else {
            $frm_lst = new formula_list($this->get_user());
        }
        parent::import_mapper($in_ex_json, $msg, $dto);

        if (key_exists(json_fields::WORDS, $in_ex_json)) {
            $phr_lst = new phrase_list($this->get_user());
            $phr_lst->import_mapper($in_ex_json[json_fields::WORDS], $msg, $dto);
            if ($msg->is_ok()) {
                $phr_grp = $phr_lst->get_grp_id($msg, false);
                $this->set_grp($phr_grp);
            }
        }

        if (key_exists(json_fields::CONTEXT, $in_ex_json)) {
            $src_phr_lst = new phrase_list($this->get_user());
            $src_phr_lst->import_mapper($in_ex_json[json_fields::CONTEXT], $msg, $dto);
            if ($msg->is_ok()) {
                $src_grp = $src_phr_lst->get_grp_id($msg, false);
                // an empty context has no group, which get_grp_id reports
                if ($src_grp != null) {
                    $this->set_src_grp($src_grp);
                }
            }
        }

        if (key_exists(json_fields::FORMULA_NAME, $in_ex_json)) {
            $frm_name = $in_ex_json[json_fields::FORMULA_NAME];
            $frm = $frm_lst->get_by_name($frm_name, $msg);
            if ($frm == null) {
                if ($db_con->is_open()) {
                    $msg->add(msg_id::FORMULA_MISSING_IMPORT, [
                        msg_id::VAR_FORMULA => $frm_name,
                        msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                    ]);
                }
                $frm = new formula($this->get_user());
                $frm->set_name($frm_name);
                $frm_lst->add_by_key($frm);
            }
            $this->frm = $frm;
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
                $this->set_last_update($lib->get_datetime($value, $this->dsp_id(), 'JSON import'));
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

        // the note of a calc validation says how the expected number has been derived, so it is
        // the description of this result; it is only kept in memory until the add_info table
        // exists, see the TODO Prio 2 of the add_info field
        if (key_exists(json_fields::NOTE, $in_ex_json)) {
            $this->add_info = $in_ex_json[json_fields::NOTE];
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
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        // add the source phrases if requested
        if ($typ_lst->include_phrases() or $typ_lst->phrase_names()) {
            $phr_lst = $this->source_group()->phrase_list();
            $vars[json_fields::CONTEXT] = $phr_lst->api_json_array($this->phrase_typ_lst($typ_lst), $msg);
        }

        // add the formula that has created the result
        if ($this->formula_id() != 0) {
            $vars[json_fields::FORMULA_ID] = $this->formula_id();
        }

        // add the numeric string itself
        $vars[json_fields::NUMBER] = $this->get_value();
        // only if set, so that the message of a current result stays as short as before
        if ($this->outdated) {
            $vars[json_fields::OUTDATED] = true;
        }

        // the result default page shows the result phrases, a link to the formula that
        // calculated the result and the time of the last calculation
        if ($typ_lst->incl_related()) {
            if (!$typ_lst->include_phrases() and !$typ_lst->phrase_names()) {
                if (!$this->grp()->phrase_list()->loaded()) {
                    $this->grp()->load_phrase_names($msg);
                    // with the from and to of its triples like the phrases of a value
                    $this->grp()->phrase_list()->load_triple_sides($msg);
                }
                $vars[json_fields::PHRASES] = $this->grp()->phrase_list()->api_json_array($this->phrase_typ_lst($typ_lst), $msg);
            }
            if ($this->formula_id() != 0) {
                // the result row only carries the formula id, so the name is loaded on demand
                if ($this->frm->name() == '' and !$typ_lst->test_mode()) {
                    $this->frm->load_by_id($this->formula_id(), $msg);
                }
                if ($this->frm->name() != '' and $this->frm->is_readable_by($usr)) {
                    // with the terms of the latex, which the page shows with a link per term
                    $vars[json_fields::FORMULA] = array_merge(
                        $this->frm->api_json_array([], $msg, $usr),
                        $this->frm->api_latex_terms_array($typ_lst, $msg, $usr));
                }
            }
            if ($this->expression_parts === null and !$typ_lst->test_mode() and $this->id() != 0) {
                $this->load_expression_parts($msg);
            }
            if (!empty($this->expression_parts)) {
                $vars[json_fields::EXPRESSION_PARTS] = $this->expression_parts_json($msg, $usr);
            }
            if ($this->last_update() != null) {
                $vars[json_fields::LAST_UPDATE] = $this->last_update()->format(DateTimeInterface::ATOM);
            }
            // the used lists are slow to build, so only the result views that show them ask for them
            if ($typ_lst->incl_used()) {
                $vars = array_merge($vars, $this->api_used_array($typ_lst, $msg, $usr));
            }
            // the changes and the overwrites tabs of the result default page
            $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
            $vars = array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
        }

        return $vars;
    }

    /**
     * what the number is based on: the values, the formulas and the results used for the
     * calculation; a loaded list is emitted even if it is empty, because only the empty list tells
     * the page that nothing has been used, whereas a missing list says that the result has not
     * been asked for it and the page then shows no column instead of a wrong "nothing used"
     * (see ui_list::values_used); each list is filtered by the read permission first, so that a
     * list of only unreadable entries reads like an empty one (idor, see value::api_json_array)
     *
     * @param api_type_list $typ_lst configuration for the api message
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the used lists entries of the api json array
     */
    private function api_used_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        $vars = [];
        if ($this->values_used == null and !$typ_lst->test_mode() and $this->id() != 0) {
            $this->load_values_used($msg);
        }
        $this->values_used?->filter_readable_by($usr, $msg);
        if ($this->values_used != null) {
            // INCL_PHRASES so each value carries its group phrases, which the frontend
            // needs for the value name
            $vars[json_fields::VALUES] = $this->values_used->api_json_array(
                new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
        }
        if ($this->results_used == null and !$typ_lst->test_mode() and $this->id() != 0) {
            $this->load_results_used($msg);
        }
        $this->results_used?->filter_readable_by($usr, $msg);
        if ($this->results_used != null) {
            $vars[json_fields::RESULTS] = $this->results_used->api_json_array(
                new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
        }
        if ($this->formulas_used == null and !$typ_lst->test_mode() and $this->id() != 0) {
            $this->load_formulas_used($msg);
        }
        $this->formulas_used?->filter_readable_by($usr);
        if ($this->formulas_used != null) {
            $vars[json_fields::FORMULAS] = $this->formulas_used->api_json_array([], $msg, $usr);
        }
        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the unique database id of a database object
     * @param int|string $id used in the row mapper and to set a dummy database id for unit tests
     */
    function id(): int|string
    {
        return $this->text_key_if_moved($this->grp()->id());
    }

    /**
     * the key of the result in the database, which is the text key also for a prime group if the
     * source group has moved the result to the standard or the big table (see table_type)
     * @return int|string the database key of the result
     */
    function grp_key_id(): int|string
    {
        return $this->text_key_if_moved(parent::grp_key_id());
    }

    /**
     * @return int|string the group id that selects the row, the text key if the result has been moved
     */
    protected function grp_where_id(): int|string
    {
        return $this->text_key_if_moved(parent::grp_where_id());
    }

    /**
     * @param int|string $key the key of the result phrases as the group uses it
     * @return int|string the text key of a prime group if the result has been moved to a text table
     */
    private function text_key_if_moved(int|string $key): int|string
    {
        $result = $key;
        if ($this->src_grp_moves_table() and is_int($key) and $key != 0) {
            $result = new group_id()->int2key($key);
        }
        return $result;
    }


    /*
     * table selection
     */

    /**
     * the source group is written to the source_group_id column of the result table, which is a
     * bigint in the prime and main table, char(112) in the standard table and text in the big table,
     * so the result table must be big enough also for the source group, not only for the result
     * @return bool true if the source group has moved the result to a bigger table
     */
    private function src_grp_moves_table(): bool
    {
        return $this->moved_to_table_type() != sql_type::PRIME;
    }

    /**
     * @return sql_type the bigger table type that the source group or the fallback load has
     *                  moved the result to, or PRIME if the table of the own phrases is used
     */
    private function moved_to_table_type(): sql_type
    {
        $typ = $this->src_table_type();
        if ($this->moved_table_type == sql_type::BIG) {
            $typ = sql_type::BIG;
        } elseif ($this->moved_table_type == sql_type::MOST and $typ == sql_type::PRIME) {
            $typ = sql_type::MOST;
        }
        return $typ;
    }

    /**
     * @return sql_type the smallest result table type whose source_group_id column fits the source group
     */
    private function src_table_type(): sql_type
    {
        $typ = sql_type::PRIME;
        if ($this->src_grp !== null and !$this->src_grp->is_prime()) {
            $typ = sql_type::MOST;
            if ($this->src_grp->is_big()) {
                $typ = sql_type::BIG;
            }
        }
        return $typ;
    }

    /**
     * public because the field type decides how the source group is written, so it is unit tested
     * @return sql_field_type the type of the source_group_id column of the result table
     */
    function src_grp_field_type(): sql_field_type
    {
        return self::SRC_GRP_FIELD_TYPES[$this->table_type()->value];
    }

    /**
     * the key fields of the insert: the text key if the source group has moved the result to a
     * text table, because the group itself would give the phrase id columns of the prime table
     * @param user_message $msg to collect the problems of the key creation
     * @return sql_par_field_list the key fields of the insert statement
     */
    protected function id_fvt_insert(user_message $msg): sql_par_field_list
    {
        if ($this->src_grp_moves_table()) {
            $lst = new sql_par_field_list();
            $key_typ = $this->is_big() ? sql_field_type::TEXT : sql_field_type::KEY_512;
            $lst->add_field(group_fields::FLD_ID, $this->grp_key_id(), $key_typ);
        } else {
            $lst = parent::id_fvt_insert($msg);
        }
        return $lst;
    }

    /**
     * a text key is never prime, because it is the key of the standard or the big table
     * e.g. the key that id() returns for a result moved by its source group
     * @return bool true if the result is saved in the prime table
     */
    function is_prime(): bool
    {
        $grp_id = new group_id();
        return (!$this->src_grp_moves_table()
            and parent::is_prime()
            and $grp_id->is_prime($this->grp_key_id()));
    }

    function is_main(): bool
    {
        return (!$this->src_grp_moves_table() and parent::is_main());
    }

    function is_big(): bool
    {
        return ($this->moved_to_table_type() == sql_type::BIG or parent::is_big());
    }

    /**
     * public because the fallback load depends on it, so it is unit tested
     * @return array the bigger tables that a source group may have moved this result to, in the
     *               order of the fallback load, empty for a result that is already in the big table
     */
    function moved_table_types(): array
    {
        $own_typ = $this->table_type();
        $types = [];
        foreach (self::MOVED_FROM_TABLE_TYPES as $typ => $from_types) {
            if (in_array($own_typ, $from_types)) {
                $types[] = sql_type::from($typ);
            }
        }
        return $types;
    }

    function table_type(): sql_type
    {
        $typ = parent::table_type();
        if ($this->src_grp_moves_table()) {
            $typ = sql_type::MOST;
            if ($this->is_big()) {
                $typ = sql_type::BIG;
            }
        }
        return $typ;
    }

    function table_extension(): string
    {
        $ext = parent::table_extension();
        // like group_id::table_extension the standard and the big table have no extension,
        // because the table type already adds e.g. "_big" to the query name
        if ($this->src_grp_moves_table()) {
            $ext = '';
        }
        return $ext;
    }

    function set_value(float|DateTime|string|null $val): void
    {
        $this->number = $val;
    }

    function get_value(): float|DateTime|string|null
    {
        return $this->number;
    }

    function set_src_grp(group $grp): void
    {
        $this->src_grp = $grp;
        // the source group decides which numbers have been used
        $this->used_selection = null;
    }

    function source_group(): group
    {
        return $this->src_grp;
    }

    function src_grp_id(): int|string
    {
        return $this->source_group()->id();
    }

    function set_formula(formula $frm): void
    {
        $this->frm = $frm;
    }

    function formula_id(): int
    {
        return $this->frm->id();
    }

    function set_symbol(string $symbol): void
    {
        $this->symbol = $symbol;
    }

    /**
     * use a function to enable overwrite in the combined figure class
     * @return string t
     */
    function get_symbol(): string
    {
        return $this->symbol;
    }

    function is_std(): bool
    {
        return $this->is_std;
    }


    /*
     * reduce code line length
     */

    /**
     * @return phrase_list the phrase list of this value from the phrase group
     */
    function phr_lst(): phrase_list
    {
        return $this->grp()->phrase_list();
    }

    /**
     * @return array with the phrase names of this value from the phrase group
     */
    function phr_names(): array
    {
        return $this->grp()->phrase_list()->names();
    }


    /*
     * load
     */

    /**
     * create the SQL to load the single default result always by the id
     *
     * @param int|string $id the unique result id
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
        $fld_lst = array_merge(result_db::FLD_NAMES, array(user_db::FLD_ID));
        return parent::load_sql_standard($id, $sc, $fld_lst);
    }

    /**
     * fill the sql creator with the parameter the SQL to load results
     * from one of the tables with results
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the unique name of the query e.g. id or name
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

        // overwrite the standard id field name (result_id) with the main database id field for results "group_id"
        $sc->set_id_field($this->id_field($sc_par_lst));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        // with the mark of the standard result, which a single result shows like a list (load_by_id)
        $sc->set_fields(array_merge(result_db::FLD_NAMES, [result_fields::FLD_OUTDATED]));

        return $qp;
    }

    /**
     * create the SQL to load a results by phrase group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $grp the group used for the selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_grp(sql_creator $sc, group $grp): sql_par
    {
        return parent::load_sql_by_grp($sc, $grp);
    }

    /**
     * prepare the query parameter to load a results by phrase group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $grp the group used for the selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private function load_sql_by_grp_prepare(sql_creator $sc, group $grp): sql_par
    {
        $qp = $this->load_sql($sc, 'grp');
        $sc->set_name($qp->name);
        $sc->add_where(result_fields::FLD_GRP, $grp->id());
        return $qp;
    }

    /**
     * create the SQL to load a default results for all users by phrase group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $grp the group used for the selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_std_by_grp(sql_creator $sc, group $grp): sql_par
    {
        $sc->set_class(self::class);
        // overwrite the standard id field name (result_id) with the main database id field for results "group_id"
        $sc->set_id_field($this->id_field());
        $sc->set_fields(array_merge(result_db::FLD_NAMES, array(user_db::FLD_ID)));

        $qp = $this->load_sql_by_grp_prepare($sc, $grp);
        return parent::load_sql_standard_by($sc, $qp);
    }

    /**
     * create the SQL to load a results by formula id and phrase group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param formula $frm the formula used for the selection
     * @param group $grp the group used for the selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_frm_grp(sql_creator $sc, formula $frm, group $grp): sql_par
    {
        $qp = $this->load_sql($sc, 'frm_grp');
        $sc->set_name($qp->name);
        $sc->add_where(formula_fields::FLD_ID, $frm->id());
        $sc->add_where(result_fields::FLD_GRP, $grp->id());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * create the SQL to load a results by formula id and phrase group id
     *
     * @param sql_creator $sc with the target db_type set
     * @param formula $frm the formula used for the selection
     * @param group_list $lst the group used for the selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_frm_grp_lst(sql_creator $sc, formula $frm, group_list $lst): sql_par
    {
        $qp = $this->load_sql($sc, 'frm_grp_lst');
        $sc->set_name($qp->name);
        $sc->add_where(formula_fields::FLD_ID, $frm->id());
        $sc->add_where(result_fields::FLD_GRP, $lst->ids());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * load (or force reload from database of) a result by the id
     *
     * @param int|string $id the unique database id of the result that should be loaded
     * @param ?sql_type $typ if known the value data type to preselect the table
     * @return int|string true if result has been loaded
     */
    function load_by_id(
        int|string   $id,
        user_message $msg,
        ?sql_type    $typ = null
    ): int|string
    {
        global $db_con;
        $result = 0;

        if ($id != 0) {
            // if the id is given load the result from the database
            $this->reset(true);
            $this->set_id($id);
        } else {
            // if the id is not given, refresh the object based pn the database
            if ($this->id() != 0) {
                $id = $this->id();
                $this->reset(true);
                $this->set_id($id);
            } else {
                log_err('The result id and the user must be set ' .
                    'to load a ' . $this::class, $this::class . '->load_by_id');
            }
        }
        $qp = $this->load_sql_by_id($db_con->sql_creator(), $id);
        if ($qp->name != '') {
            $db_row = $db_con->get1($qp, $msg);
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                $this->row_mapper_with_phrases($db_row, $msg, $qp->ext);
                $result = $this->id();
            }
        }
        // a result that its source group has moved to a bigger table has no row in its own table
        if ($result === 0 and $id != 0) {
            $load_sql = fn(sql_creator $sc, sql_type $typ) => $this->load_sql_by_id_moved($sc, $id, $typ);
            if ($this->load_moved($load_sql, $msg)) {
                $result = $this->id();
            }
        }
        // only the outdated mark of the user row, because the save compares the standard number (save)
        if ($result !== 0) {
            $this->load_user_row($msg, false);
        }

        return $result;
    }

    /**
     * the row also from the table that the source group has moved the result to
     * @param user_message $msg to report that the row is missing or of another formula, which must not be changed
     * @return result the standard row of this result as it is in the database
     */
    protected function standard_row(user_message $msg): result
    {
        $result = $this->clone_reset(true);
        $row_id = $result->load_by_id($this->id(), $msg);
        if ($row_id === 0 or $result->formula_id() != $this->formula_id()) {
            $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                msg_id::VAR_CLASS_NAME => new library()->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id()
            ]);
        }
        return $result;
    }

    /**
     * the query of the fallback load by id in a table that the source group may have moved the
     * result to; public, because the query must match its fixture, so it is unit tested
     *
     * @param sql_creator $sc with the target db_type set
     * @param int|string $id the id of the result as the table of its own phrases uses it
     * @param sql_type $tbl_typ the bigger table to look in e.g. MOST for the standard result table
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id_moved(sql_creator $sc, int|string $id, sql_type $tbl_typ): sql_par
    {
        $this->moved_table_type = $tbl_typ;
        return $this->load_sql_by_id($sc, $id);
    }

    /**
     * the query of the fallback load by group in a table that the source group may have moved the
     * result to; public, because the query must match its fixture, so it is unit tested
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $grp the phrase group of the result
     * @param sql_type $tbl_typ the bigger table to look in e.g. MOST for the standard result table
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_grp_moved(sql_creator $sc, group $grp, sql_type $tbl_typ): sql_par
    {
        $this->moved_table_type = $tbl_typ;
        return $this->load_sql_by_grp($sc, $grp);
    }

    /**
     * load the row from a bigger table that the source group may have moved the result to, if the
     * table of its own phrases has no row (see table_type); the tables are tried in the order of
     * MOVED_FROM_TABLE_TYPES, so the smaller table that fits is found first
     *
     * @param callable $load_sql creates the query for the given sql creator and table type
     * @param user_message $msg to collect the problems of the load
     * @param phrase_list|null $phr_lst the known phrases of the result, null to load them (row_mapper_with_phrases)
     * @return bool true if the result has been found in one of the bigger tables
     */
    private function load_moved(callable $load_sql, user_message $msg, ?phrase_list $phr_lst = null): bool
    {
        global $db_con;
        $loaded = false;
        foreach ($this->moved_table_types() as $tbl_typ) {
            if (!$loaded) {
                $qp = $load_sql($db_con->sql_creator(), $tbl_typ);
                $db_row = $db_con->get1($qp, $msg);
                if ($db_row !== false and $db_row !== null and $db_row !== []) {
                    $this->row_mapper_with_phrases($db_row, $msg, $qp->ext, $phr_lst);
                    $loaded = true;
                }
            }
        }
        // a result that is in none of the tables keeps the table of its own phrases
        if (!$loaded) {
            $this->moved_table_type = null;
        }
        return $loaded;
    }

    /**
     * load all a result by the phrase group id and time phrase
     *
     * @param group $grp to select the result
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id
     * @param bool $with_phrases false to take the phrases of the given group and leave out the source phrases, if
     *                           only the number is needed e.g. of an operand of a value update job
     * @return bool true if result has been loaded
     */
    function load_by_grp(group $grp, user_message $msg, bool $by_source = false, bool $with_phrases = true): bool
    {
        global $db_con;
        $result = false;
        $phr_lst = $with_phrases ? null : $grp->phrase_list();

        if (!$grp->is_id_set()) {
            log_err('The result phrase group id and the user must be set ' .
                'to load a ' . self::class, self::class . '->load_by_grp');
        } else {
            $this->reset(true);
            $qp = $this->load_sql_by_grp($db_con->sql_creator(), $grp);
            if ($qp->name != '') {
                $db_row = $db_con->get1($qp, $msg);
                if ($db_row !== false and $db_row !== null and $db_row !== []) {
                    $this->row_mapper_with_phrases($db_row, $msg, $qp->ext, $phr_lst);
                    $result = true;
                }
            }
            // a result that its source group has moved to a bigger table has no row in its own table
            if (!$result) {
                $load_sql = fn(sql_creator $sc, sql_type $typ) => $this->load_sql_by_grp_moved($sc, $grp, $typ);
                $result = $this->load_moved($load_sql, $msg, $phr_lst);
            }
            // e.g. an operand of the formula of the user reads the result of the user (element_group::add_figure)
            if ($result) {
                $this->load_user_row($msg);
            }
        }

        return $result;
    }

    /**
     * load all a default results for all users by the phrase group id and time phrase
     *
     * @param group $grp to select the result
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if result has been loaded
     */
    function load_std_by_grp(group $grp, user_message $msg): bool
    {
        global $db_con;
        $result = false;

        if (!$grp->is_id_set()) {
            log_err('The result phrase group id and the user must be set ' .
                'to load a ' . self::class, self::class . '->load_std_by_grp');
        } else {
            $this->reset(true);
            $qp = $this->load_sql_std_by_grp($db_con->sql_creator(), $grp);
            if ($qp->name != '') {
                $db_row = $db_con->get1($qp, $msg);
                if ($db_row !== false and $db_row !== null and $db_row !== []) {
                    $this->row_mapper_with_phrases($db_row, $msg, $qp->ext);
                    $result = true;
                }
            }
        }

        return $result;
    }

    /**
     * load all a result by the phrase group id and time phrase
     *
     * @param formula $frm to select the result
     * @param group $grp to select the result
     * @return bool true if result has been loaded
     */
    function load_by_formula_and_group(formula $frm, group $grp, user_message $msg): bool
    {
        global $db_con;
        $result = false;

        if ($frm->id() <= 0) {
            log_err_msg('The formula id must be set to load a ' . self::class, $msg);
        } elseif (!$grp->is_id_set()) {
            log_err_msg('The phrase group id must be set to load a ' . self::class, $msg);
        } else {
            $this->reset(true);
            $qp = $this->load_sql_by_frm_grp($db_con->sql_creator(), $frm, $grp);
            if ($qp->name != '') {
                $db_row = $db_con->get1($qp, $msg);
                if ($db_row !== false and $db_row !== null and $db_row !== []) {
                    $this->row_mapper_with_phrases($db_row, $msg, $qp->ext);
                    $result = true;
                }
            }
        }

        return $result;
    }

    /**
     * load all a result by the phrase group id and time phrase
     *
     * @param formula $frm to select the result
     * @param group_list $lst the group used for the selection
     * @return bool true if result has been loaded
     */
    function load_by_formula_and_group_list(formula $frm, group_list $lst, user_message $msg): bool
    {
        global $db_con;
        $result = false;

        if ($frm->id() <= 0) {
            log_err_msg('The formula id must be set to load a ' . self::class, $msg);
        } else {
            $this->reset(true);
            $qp = $this->load_sql_by_frm_grp_lst($db_con->sql_creator(), $frm, $lst);
            if ($qp->name != '') {
                $db_row = $db_con->get1($qp, $msg);
                if ($db_row !== false and $db_row !== null and $db_row !== []) {
                    $this->row_mapper_with_phrases($db_row, $msg, $qp->ext);
                    $result = true;
                }
            }
        }

        return $result;
    }

    /**
     * load all a result by a give phrase list and if set the time phrase
     *
     * @return bool true if result has been loaded
     */
    function load_by_phr_lst(phrase_list $phr_lst, user_message $msg): bool
    {
        $result = false;

        if ($phr_lst->is_valid()) {
            $this->reset(true);
            $grp = $phr_lst->get_grp_id($msg);
            $result = $this->load_by_grp($grp, $msg);
        } else {
            log_err('The result phrase list and the user must be set ' .
                'to load a ' . self::class, self::class . '->load_by_phr_lst');
        }

        return $result;
    }

    /**
     * create the SQL to load a results by a given where statement
     *
     * @param sql_db $db_con the db connection object as a function parameter for unit testing
     * @param string $sql_where the ready to use SQL where statement
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_where(sql_db $db_con, sql_par $qp, string $sql_where = ''): sql_par
    {
        $db_con->set_name($qp->name);
        $db_con->set_usr($this->get_user()->id);
        $db_con->set_fields(result_db::FLD_NAMES);
        $db_con->set_where_text($sql_where);
        $qp->sql = $db_con->select_by_set_id();
        $qp->par = $db_con->get_par();

        return $qp;
    }

    /**
     * load the record from the database
     * in a separate function, because this can be called twice from the load function
     *
     * @param sql_par $qp the ready to use SQL where statement with the name and the parameters
     * @return bool true if one database record has been loaded
     */
    private function load_rec(sql_par $qp, user_message $msg): bool
    {
        global $db_con;
        $result = false;

        $val_rows = $db_con->get($qp, $msg, 'result values');
        if ($val_rows !== false and $val_rows !== null and $val_rows !== []) {
            if (count($val_rows) > 0) {
                $val_row = $val_rows[0];
                if ($val_row !== false and $val_row !== null and $val_row !== []) {
                    $result = $this->row_mapper_with_phrases($val_row, $msg, $qp->ext);
                }
            }
        }
        return $result;
    }


    /*
     * phrase loading methods
     */

    /**
     * update the source phrase list based on the source phrase group id
     * @param bool $force_reload set to true if a loaded phrase list should refresh with database values
     */
    private function load_phr_lst_src(user_message $msg, bool $force_reload = false): void
    {
        if ($this->src_grp->is_id_set()) {
            if ($this->src_grp->phrase_list() == null or $force_reload) {
                log_debug('for source group "' . $this->src_grp->id() . '"');
                $phr_grp = new group($this->get_user());
                $phr_grp->load_by_id($this->src_grp->id(), $msg);
                if (!$phr_grp->phrase_list()->empty()) {
                    $this->src_grp->set_phrase_list($phr_grp->phrase_list());
                    log_debug('source phrases ' . $this->src_grp->phrase_list()->dsp_name() . ' loaded');
                } else {
                    log_debug('no source words found for ' . $this->dsp_id());
                }
            }
        }
        // a result imported without a context has no source words to miss, so only a set group is checked
        if ($this->src_grp->is_id_set()) {
            if ($this->src_grp->phrase_list() != null) {
                if ($this->src_grp->phrase_list()->empty()) {
                    log_warning("Missing source words for the calculated value " . $this->id() . ' (group id ' . $this->src_grp->dsp_id() . ').', "result->load_phr_lst_src");
                }
            } else {
                log_warning("Missing source words for the calculated value " . $this->id() . ' (group id ' . $this->src_grp->dsp_id() . ').', "result->load_phr_lst_src");
            }
        }
    }

    /**
     * update the phrase list based on the word group id
     * @param bool $force_reload set to true if a loaded phrase list should refresh with database values
     */
    private function load_phr_lst(user_message $msg, bool $force_reload = false): void
    {
        if ($this->grp()->is_id_set()) {
            if ($this->grp()->phrase_list() == null or $force_reload) {
                log_debug('for group "' . $this->grp()->id() . '"');
                $phr_grp = new group($this->get_user());
                $phr_grp->load_by_id($this->grp()->id(), $msg);
                if (!$phr_grp->phrase_list()->empty()) {
                    $this->grp()->set_phrase_list($phr_grp->phrase_list());
                    log_debug('phrases ' . $this->grp()->phrase_list()->dsp_name() . ' loaded');
                } else {
                    log_debug('no result phrases found for ' . $this->dsp_id());
                }
            }
        }
        if ($this->grp()->phrase_list() != null) {
            if ($this->grp()->phrase_list()->empty()) {
                log_warning("Missing result phrases for the calculated value " . $this->id(), "result->load_phr_lst");
            }
        } else {
            log_warning("Missing result phrases for the calculated value " . $this->id(), "result->load_phr_lst");
        }
    }

    /**
     * update the phrase objects based on the phrase group ids
     * (usually done after loading the formula result from the database)
     */
    function load_phrases(user_message $msg, bool $force_reload = false): void
    {
        // isset() and not "> 0", because the text key of a result e.g. "/x-" is no number
        if ($this->isset()) {
            log_debug('for user ' . $this->get_user()->name);
            $this->load_phr_lst_src($msg, $force_reload);
            $this->load_phr_lst($msg, $force_reload);
        }
    }

    /**
     * the phrases that name the numbers used to calculate this result: the source phrases that the
     * calculation has saved with the result, or the phrases of the result itself if the source group
     * is not set, e.g. because the result has been imported without a context,
     * so that the result page can always show what the number is based on; returned with the
     * selection type, because only the saved source phrases name the numbers exactly
     *
     * public because the selection rule is the base of the three used lists, so it is unit tested
     *
     * @param user_message $msg to collect any problem while loading the phrases
     * @return array the phrases that select the numbers used for the calculation and true if a
     *               number with any of them is related, which is the case for the fallback
     */
    function used_phrase_selection(user_message $msg): array
    {
        if ($this->used_selection === null) {
            $this->load_phrases($msg);
            $phr_lst = $this->src_grp?->phrase_list();
            // the source phrases name exactly the numbers used, so a number must carry all of them;
            // the result phrases of the fallback name the result, so any of them makes a number related
            $any_phrase = false;
            if ($phr_lst == null or $phr_lst->empty()) {
                $phr_lst = $this->grp()->phrase_list();
                $any_phrase = true;
            }
            $phr_lst = $phr_lst ?? new phrase_list($this->get_user());
            // shows with '&debug=…' which result selects its used numbers by the fallback, because
            // a fallback with a common phrase e.g. EUR selects many numbers
            $selection = $any_phrase ? 'any of the ' : 'all ';
            log_debug($this->dsp_id() . ' selects the used numbers by ' . $selection
                . $phr_lst->count() . ' phrases ' . $phr_lst->dsp_name());
            $this->used_selection = [$phr_lst, $any_phrase];
        }
        return $this->used_selection;
    }

    /**
     * load the values used for this calculation into the in-memory values_used list so that
     * api_json_array() can emit them under the INCL_RELATED flag, which the 'values used'
     * component of the result default page shows e.g. the inhabitants of Switzerland in 2020
     *
     * @param user_message $msg to collect any problem while loading the values
     * @return void
     */
    function load_values_used(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $val_lst = new value_list($this->get_user());
        [$phr_lst, $any_phrase] = $this->used_phrase_selection($msg);
        if (!$phr_lst->empty()) {
            $val_lst->load_by_phr_lst($phr_lst, $msg, $any_phrase, value_list::read_limit());
        }
        $this->values_used = $val_lst;
        $sys->times->switch();
    }

    /**
     * load the results used for this calculation into the in-memory results_used list so that
     * api_json_array() can emit them under the INCL_RELATED flag, which the 'results used'
     * component of the result default page shows e.g. the increase used by a growth rate;
     * this result itself is removed, because a page never lists what it shows
     *
     * @param user_message $msg to collect any problem while loading the results
     * @return void
     */
    function load_results_used(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $res_lst = new result_list($this->get_user());
        [$phr_lst, $any_phrase] = $this->used_phrase_selection($msg);
        if (!$phr_lst->empty()) {
            $res_lst->load_by_phrase_list($phr_lst, $msg, $any_phrase);
            $res_lst->unset_by_id($this->id());
        }
        $this->results_used = $res_lst;
        $sys->times->switch();
    }

    /**
     * load the formulas that have calculated the used results into the in-memory formulas_used list
     * so that api_json_array() can emit them under the INCL_RELATED flag, which the 'formulas used'
     * component of the result default page shows; the formula of this result is not repeated,
     * because the page title already names it
     *
     * @param user_message $msg to collect any problem while loading the formulas
     * @return void
     */
    function load_formulas_used(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $frm_lst = new formula_list($this->get_user());
        if ($this->results_used == null) {
            $this->load_results_used($msg);
        }
        $frm_ids = [];
        foreach ($this->results_used->lst() as $res) {
            $frm_id = $res->formula_id();
            if ($frm_id != 0 and $frm_id != $this->formula_id() and !in_array($frm_id, $frm_ids)) {
                $frm_ids[] = $frm_id;
            }
        }
        if ($frm_ids != []) {
            $frm_lst->load_by_ids($frm_ids, $msg);
        }
        $this->formulas_used = $frm_lst;
        $sys->times->switch();
    }

    /**
     * load the right side of the formula with the figures used into expression_parts, so that the
     * result page can show e.g. 5 * 60 with the 5 linked to the minutes; each figure is selected by
     * element_group::figures() like the calculation does, and only for the saved source phrases,
     * because the fallback of used_phrase_selection names related numbers, not the numbers used
     *
     * @param user_message $msg to collect any problem while selecting the figures
     * @return void
     */
    function load_expression_parts(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $parts = [];
        [$src_phr_lst, $any_phrase] = $this->used_phrase_selection($msg);
        if (!$any_phrase and $this->formula_id() != 0) {
            $exp = $this->frm->expression($msg);
            $grp_parts = $this->element_group_parts($exp, $src_phr_lst, $msg);
            $parts = $this->expression_parts($exp->r_part($msg), $grp_parts);
        }
        $this->expression_parts = $parts;
        $sys->times->switch();
    }

    /**
     * split the right side of a formula at each element group symbol into the texts and figures
     * e.g. "{w104}*60" with the figure of the minutes for "{w104}" into the figure and "*60"
     * public because the split is the base of the formula line of the result page, so it is unit tested
     *
     * @param string $ref_text the right side of the formula in the database reference format
     * @param array $grp_parts the part of each element group by its symbol: the name and the figure or null
     * @return array the ordered parts, each the shown text and the figure or null for an operator text
     */
    function expression_parts(string $ref_text, array $grp_parts): array
    {
        $parts = [];
        $rest = $ref_text;
        $next = $this->next_group_symbol($rest, $grp_parts);
        while ($next !== null) {
            [$pos, $symbol] = $next;
            if ($pos > 0) {
                $parts[] = [substr($rest, 0, $pos), null];
            }
            $parts[] = $grp_parts[$symbol];
            $rest = substr($rest, $pos + strlen($symbol));
            $next = $this->next_group_symbol($rest, $grp_parts);
        }
        if ($rest != '') {
            $parts[] = [$rest, null];
        }
        return $parts;
    }

    /**
     * the part of each element group of the expression for the source phrases of this result:
     * the group name and the figure, which is null if not exactly one figure is found, because
     * the calculation then creates one result per figure and this result names none of them
     *
     * @param expression $exp the expression of the formula that has calculated this result
     * @param phrase_list $src_phr_lst the source phrases that have selected the numbers
     * @param user_message $msg to collect any problem while selecting the figures
     * @return array the name and the figure or null by the element group symbol
     */
    private function element_group_parts(expression $exp, phrase_list $src_phr_lst, user_message $msg): array
    {
        $grp_parts = [];
        foreach ($exp->element_grp_lst($msg)->lst() as $elm_grp) {
            $elm_grp->phr_lst = clone $src_phr_lst;
            $symbol = $elm_grp->build_symbol();
            $fig_lst = $elm_grp->figures($msg);
            $fig = null;
            if (count($fig_lst->lst()) == 1) {
                $fig = $fig_lst->lst()[0];
                $this->load_figure_phrases($fig, $msg);
            }
            $grp_parts[$symbol] = [$elm_grp->name(), $fig];
        }
        return $grp_parts;
    }

    /**
     * load the phrase names of a figure, which the page needs to format the number e.g. as percent
     * @param figure $fig the figure selected for an element group
     * @param user_message $msg to collect any problem while loading the phrases
     * @return void
     */
    private function load_figure_phrases(figure $fig, user_message $msg): void
    {
        $grp = $fig->obj()->grp();
        if (!$grp->phrase_list()->loaded()) {
            $grp->load_phrase_names($msg);
        }
    }

    /**
     * the position and the symbol of the element group symbol that comes first in the text,
     * the longest one if two start at the same position
     *
     * @param string $text the remaining text of the formula
     * @param array $grp_parts the part of each element group by its symbol
     * @return array|null the position and the symbol or null if no symbol is in the text
     */
    private function next_group_symbol(string $text, array $grp_parts): ?array
    {
        $next = null;
        foreach (array_keys($grp_parts) as $symbol) {
            // an empty symbol would be found at every position and never shorten the text
            if ($symbol != '') {
                $pos = strpos($text, $symbol);
                if ($pos !== false and $this->is_before($pos, $symbol, $next)) {
                    $next = [$pos, $symbol];
                }
            }
        }
        return $next;
    }

    /**
     * @param int $pos the position of the symbol found
     * @param string $symbol the symbol found
     * @param array|null $next the position and the symbol found so far or null
     * @return bool true if the symbol found starts before the one so far or is longer at the same position
     */
    private function is_before(int $pos, string $symbol, ?array $next): bool
    {
        $before = true;
        if ($next !== null) {
            $before = ($pos < $next[0] or ($pos == $next[0] and strlen($symbol) > strlen($next[1])));
        }
        return $before;
    }

    /**
     * the expression parts as api json: an operator text as text and a figure with its phrases,
     * but a figure the requester may not read only by the name of its element group (idor)
     *
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the json array of each part in the order of the formula
     */
    private function expression_parts_json(user_message $msg, ?user $usr): array
    {
        $parts_json = [];
        foreach ($this->expression_parts as [$text, $fig]) {
            if ($fig !== null and $fig->is_readable_by($usr)) {
                $parts_json[] = $fig->api_json_array(new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
            } else {
                $parts_json[] = [json_fields::TEXT => $text];
            }
        }
        return $parts_json;
    }


    /*
     * im- and export
     */

    /**
     * validate a formulas value by comparing the external object result with the calculated result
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

        $this->import_mapper($in_ex_json, $msg);

        if ($db_con->is_open()) {
            $do_save = true;
        } else {
            $do_save = false;
        }

        // the phrases of the result, with the group saved if the database is open, which the mapper does not
        if (array_key_exists(json_fields::WORDS, $in_ex_json)) {
            $phr_lst = new phrase_list($this->get_user());
            if ($phr_lst->import_lst($in_ex_json[json_fields::WORDS], $msg)) {
                $phr_grp = $phr_lst->get_grp_id($msg, $do_save);
                // an empty list has no group, which get_grp_id reports
                if ($phr_grp != null) {
                    log_debug('got word group ' . $phr_grp->dsp_id());
                    $this->set_grp($phr_grp);
                    log_debug('set grp id to ' . $this->grp_id());
                }
            }
        }

        // the phrases used to calculate the result
        if (array_key_exists(json_fields::CONTEXT, $in_ex_json)) {
            $phr_lst = new phrase_list($this->get_user());
            if ($phr_lst->import_lst($in_ex_json[json_fields::CONTEXT], $msg)) {
                $phr_grp = $phr_lst->get_grp_id($msg, $do_save);
                // an empty context has no group, which get_grp_id reports
                if ($phr_grp != null) {
                    log_debug('got context ' . $phr_grp->dsp_id());
                    $this->set_src_grp($phr_grp);
                    log_debug('set grp id to ' . $this->src_grp_id());
                }
            }
        }

        /*
        if ($key == exp_obj::FLD_TIMESTAMP) {
            if (str_to_time($res)) {
                $this->time_stamp = get_datetime($res, $this->dsp_id(), 'JSON import');
            } else {
                log_err('Cannot add timestamp ' . $res . ' when importing ' . $this->dsp_id(), 'value->import_obj');
            }
        }
        */

        if (array_key_exists(json_fields::NUMBER, $in_ex_json)) {
            $this->set_number($in_ex_json[json_fields::NUMBER]);
        }

        // save the result in the database
        if ($db_con->is_open()) {
            if ($msg->is_ok()) {
                $this->save($msg);
                log_debug($this->dsp_id());
            } else {
                log_debug($msg->all_message_text());
            }
        }

        return $msg->is_ok();
    }

    /**
     * create an array with the export json fields of the result
     * to enable the validation of the results during import
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        // the reload by id maps only the formula id, so the name is loaded on demand
        if ($do_load and $this->frm->name() == '' and $this->formula_id() != 0) {
            $this->frm->load_by_id($this->formula_id(), $msg);
        }
        // the formula that has created the result
        $vars[json_fields::FORMULA_NAME] = $this->frm->name();

        // the phrases that select the values used for the calculation, as the import reads them,
        // e.g. so that a client of the phrase data can explain a result by its operands
        $ctx = $this->source_group()->phrase_list()->names();
        if ($ctx != []) {
            $vars[json_fields::CONTEXT] = $ctx;
        }

        // add the value itself
        $vars[json_fields::NUMBER] = $this->number();

        return $vars;
    }


    /*
       methods to prepare the words for saving into the database
       ---------------------------------------------------------
    */

    // update the source word group id based on the word list ($this->grp()->phrase_list())
    private function save_prepare_phr_lst_src(user_message $msg): void
    {
        if (!$this->src_grp->phrase_list()->is_empty() and !$this->src_grp->is_id_set()) {
            // TODO Prio 2 check if the phrases are already loaded
            // $this->src_grp->phrase_list()->load();
            // get the word group id (and create the group if needed)
            // TODO Prio 2 include triples
            if (count($this->src_grp->phrase_list()->id_lst()) > 0) {
                log_debug("source group for " . $this->src_grp->phrase_list()->dsp_id() . ".");
                $grp = new group($this->get_user());
                $grp->load_by_phr_lst($this->src_grp->phrase_list(), $msg);
                $this->src_grp->set_id($grp->get_id($msg));
            }
            log_debug("source group id " . $this->src_grp->dsp_id() . " for " . $this->src_grp->phrase_list()->dsp_name() . ".");
        }
    }

    // update the word group id based on the word list ($this->grp()->phrase_list())
    private function save_prepare_phr_lst(user_message $msg): void
    {
        if (!$this->grp()->phrase_list()->is_empty() and !$this->grp()->is_id_set()) {
            // get the word group id (and create the group if needed)
            // TODO Prio 2 include triples
            $grp = new group($this->get_user());
            $grp->load_by_phr_lst($this->grp()->phrase_list(), $msg);
            $this->grp()->set_id($grp->get_id($msg));
            log_debug("group id " . $this->grp()->id() . " for " . $this->grp()->phrase_list()->dsp_name() . ".");
        }
    }

    /**
     * update the word ids based on the word objects
     * (usually done before saving the formula result to the database)
     */
    private function save_prepare_words(user_message $msg): void
    {
        log_debug();
        $this->save_prepare_phr_lst_src($msg);
        $this->save_prepare_phr_lst($msg);
        log_debug("done.");
    }

    /**
     * depending on the phrases format the numeric value
     * e.g. if the result phrases contains a word of type percent format the value per default as percent
     * similar to the corresponding function in the "value" class
     *
     * @returns string with the value in the most useful format for humans
     */
    function val_formatted(user_message $msg): string
    {
        $result = '';

        if (!is_null($this->number())) {
            log_debug('result->val_formatted');
            if ($this->grp()->phrase_list() == null) {
                $this->load_phrases($msg);
                log_debug('result->val_formatted loaded');
            }
            log_debug('result->val_formatted check ' . $this->dsp_id());
            if ($this->grp()->phrase_list()->has_percent($msg)) {
                $result = round($this->number() * 100, $this->get_user()->percent_decimals) . ' %';
                log_debug('result->val_formatted percent of ' . $this->number());
            } else {
                if ($this->number() >= 1000 or $this->number() <= -1000) {
                    log_debug('result->val_formatted format');
                    $result .= number_format($this->number(), 0, $this->get_user()->dec_point, $this->get_user()->thousand_sep);
                } else {
                    log_debug('result->val_formatted round');
                    $result = round($this->number(), 2);
                }
            }
        }
        log_debug('result->val_formatted done');
        return $result;
    }

    /**
     * create and return the figure object for the value
     */
    function figure(): figure
    {
        return new figure($this);
    }

    /**
     * @returns array with the ids of the phrases related to this formula result
     */
    function phr_ids(): array
    {
        $id_lst = [];
        if ($this->grp()->phrase_list() != null) {
            $id_lst = $this->grp()->phrase_list()->id_lst();
        }
        return $id_lst;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param result|sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param result|sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return result|sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        result|sandbox_multi|db_object_multi $std_obj,
        result|sandbox_multi|db_object_multi $result
    ): result|sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
        if ($std_obj->src_grp_id() !== $this->src_grp_id()) {
            $result->set_src_grp($this->source_group());
        }
        if ($std_obj->formula_id() !== $this->formula_id()) {
            $result->set_formula($this->frm);
        }
        if ($std_obj->number !== $this->number) {
            $result->number = $this->number;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     *
     * @param result|sandbox_value|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(result|sandbox_value|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->src_grp_id() == 0 and $obj->src_grp_id() != 0) {
            $this->set_src_grp($obj->source_group());
        }
        if ($this->formula_id() == 0 and $obj->formula_id() != 0) {
            $this->set_formula($obj->frm);
        }
        if ($this->get_value() === null and $obj->get_value() != null) {
            $this->set_value($obj->get_value());
        }
        return $msg;
    }


    /*
     * display
     */

    /**
     * this function is called from dsp_id, so no other call is allowed
     * @return string the best possible name for the object
     */
    function name(): string
    {
        $result = '';

        if (!$this->grp()->phrase_list()->is_empty()) {
            $result .= $this->grp()->phrase_list()->dsp_name();
        }

        return $result;
    }

    function name_linked(): string
    {
        $result = '';

        if (!$this->grp()->phrase_list()->is_empty()) {
            $result .= $this->grp()->phrase_list()->name_linked();
        }

        return $result;
    }

    // update (calculate) all results that are depending
    // e.g. if the PE ratio for ABB, 2018 has been updated,
    //      the target price for ABB, 2018 needs to be updated if it is based on the PE ratio
    // so:  get a list of all formulas, where the result is used
    //      based on the frm id and the word group
    function update_depending(user_message $msg): array
    {
        global $sys;
        global $db_con;

        $lib = new library();
        log_debug("(f" . $this->frm->id() . ",t" . $lib->dsp_array($this->phr_ids()) . ",v" . $this->number() . " and user " . $this->get_user()->name . ")");

        $result = array();

        // get depending formulas
        $typ_lst = $sys->typ_lst->elm_typ;
        $frm_typ_id = $typ_lst->id(element_types::FORMULA_SELECTOR);
        $frm_elm_lst = new element_list($this->get_user());
        $frm_elm_lst->load_by_frm_and_type_id($this->frm->id(), $frm_typ_id, $msg);
        $frm_ids = array();
        foreach ($frm_elm_lst as $frm_elm) {
            if ($frm_elm->obj != null) {
                $frm_ids[] = $frm_elm->obj->id();
            }
        }
        // get formula results that may need an update (maybe include also word groups that have any word of the updated word group)
        // TODO Prio 2 review
        /*
        if (!empty($frm_ids)) {
            $sql_in = $lib->sql_array($frm_ids, ' formula_id IN (', ') ');
            $sql = "SELECT group_id, formula_id
                FROM results 
               WHERE " . $sql_in . "
                 AND group_id = " . $this->grp()->id() . "
                 AND user_id         = " . $this->get_user()->id() . ";";
            //$db_con = New mysql;
            $db_con->usr_id = $this->get_user()->id;
            $val_rows = $db_con->get_old($sql);
            foreach ($val_rows as $val_row) {
                $res_upd = new result($this->get_user());
                $res_upd->load_by_id($val_row[result_fields::FLD_ID]);
                $res_upd->update();
                // if the value is really updated, remember the value is to check if this triggers more updates
                $res_upd->save($usr_msg);
                $result[] = $usr_msg->get_last_message();
            }
        } */

        return $result;
    }

    /**
     * calculate this stored result again and save only its own number, so that e.g. a check result of the import
     * keeps its group (job::exe_val_upd); calculated of a user value or user result, the number is saved as the
     * row of the user, and a row of the user that the standard numbers give again is removed
     *
     * @param bool $std_changed true if the standard value has changed, so the standard result may be saved; false for
     *                          the job of a user value, which saves or removes only the row of its user
     * @param formula_cache $frm_cac the formulas, their terms and the candidates of an operand read once per job
     * @param user_message $msg to report why the result cannot be calculated
     * @return void
     */
    function update(bool $std_changed, formula_cache $frm_cac, user_message $msg): void
    {
        if ($this->phr_lst()->is_empty()) {
            log_err_msg('the result ' . $this->dsp_id() . ' is not calculated again, because its phrase list is missing', $msg);
        } elseif ($this->frm->id() <= 0) {
            log_err_msg('the result ' . $this->dsp_id() . ' is not calculated again, because its formula id is missing', $msg);
        } else {
            $this->load_phrases($msg);
            $this->frm = $frm_cac->formula($this->frm->id(), $msg);
            $was_outdated = $this->outdated;
            $calc = $this->calculated($frm_cac, $msg);
            if ($calc !== null) {
                $this->save_calculated($calc, $std_changed, $msg);
            } elseif ($this->outdated and !$was_outdated) {
                $this->save_outdated($std_changed, $msg);
            }
        }
    }

    /**
     * save the calculated number only for a real difference or if the row of the user is not needed any more, and a
     * standard number only for a change of the standard value, so that the job of a user value leaves the standard
     * results of the other users as they are
     *
     * @param result $calc the result calculated again with its number and whether it uses a number of the user
     * @param bool $std_changed true if the standard result may be saved, false if only the row of the user
     * @param user_message $msg to report a problem of the save
     * @return void
     */
    private function save_calculated(result $calc, bool $std_changed, user_message $msg): void
    {
        $is_std = $calc->is_std();
        $user_row_obsolete = ($is_std and $this->has_usr_cfg());
        if ($is_std and !$std_changed) {
            // the standard numbers give the standard result again e.g. after the user has removed the user value
            if ($user_row_obsolete) {
                $this->del_user_row($msg);
            }
        } elseif ($user_row_obsolete or $this->outdated or $this->differs_from_stored($calc->number())) {
            // the number is calculated again, so the outdated mark of the user row is cleared
            $this->outdated = false;
            $this->set_number($calc->number());
            $this->is_std = $is_std;
            $this->save($msg);
            // also if the job user has not seen the mark, because the own row of the user has been current
            if (self::mark_of_all(true, $is_std, $std_changed) === false) {
                $this->save_mark_of_all(false, $msg);
            }
        }
    }

    /**
     * public and static, because the decision is unit tested without a database
     *
     * @param bool $has_number true if the recalculation has given a number, false if its input is lost
     * @param bool $is_std true if the number is the standard result
     * @param bool $std_changed true if the job may change the standard result
     * @return bool|null true to mark the result of all users as outdated, false to clear the mark of all and null to
     *                   change only the row of the user
     */
    static function mark_of_all(bool $has_number, bool $is_std, bool $std_changed): ?bool
    {
        $result = null;
        if (!$has_number and $std_changed) {
            $result = true;
        } elseif ($has_number and $is_std) {
            $result = false;
        }
        return $result;
    }

    /**
     * keep the number of this result, which cannot be calculated any more because an input has been deleted, marked as
     * outdated: for a deleted standard value the standard result and the rows of all users, else the row of the user
     *
     * @param bool $std_changed true if the standard result has lost its input, false if only the result of the user
     * @param user_message $msg to report a problem of the save
     * @return void
     */
    private function save_outdated(bool $std_changed, user_message $msg): void
    {
        if (self::mark_of_all(false, false, $std_changed) === true) {
            $this->save_mark_of_all(true, $msg);
        } else {
            $this->is_std = false;
            $this->save_user_row($msg);
        }
    }

    /**
     * set or clear the outdated mark of the standard result, which a user without an own row reads, and of the rows
     * of all users with one update each; not logged, because a result can be calculated again
     *
     * @param bool $outdated true to mark the result as outdated, false to clear the mark
     * @param user_message $msg to report a problem of the update
     * @return void
     */
    private function save_mark_of_all(bool $outdated, user_message $msg): void
    {
        global $db_con;
        $db_con->set_class(result::class);
        foreach ([false, true] as $usr_rows) {
            $qp = $this->sql_mark_of_all($db_con->sql_creator(), $outdated, $usr_rows);
            $db_con->update($qp, 'mark result ' . $this->dsp_id() . ' as outdated ' . ($outdated ? 'yes' : 'no'), $msg);
        }
    }

    /**
     * public, because the statement must match its fixture, so it is unit tested
     *
     * @param sql_creator $sc with the target db_type set
     * @param bool $outdated true to mark the result as outdated, false to clear the mark
     * @param bool $usr_rows true for the rows of all users, false for the standard result
     * @return sql_par the update of the outdated mark without a user selection
     */
    function sql_mark_of_all(sql_creator $sc, bool $outdated, bool $usr_rows): sql_par
    {
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(result_fields::FLD_OUTDATED, $outdated ? 1 : null, sql_field_type::INT_SMALL);
        $sc_par_lst = new sql_type_list();
        if ($usr_rows) {
            $sc_par_lst->add(sql_type::USER_TBL);
        }
        return $this->sql_update_fields($sc, $fvt_lst, $sc_par_lst);
    }

    /**
     * compared by the difference like the import validation (data_object::CALC_VALIDATION_DECIMALS), because a stored
     * number may be cut e.g. the walk target of SCHP just below the tie, and a big number carries the noise of a float
     *
     * @param float|null $calculated the number of this result calculated again
     * @return bool true if the calculated number is a real change of the stored number of this result
     */
    function differs_from_stored(?float $calculated): bool
    {
        $stored = $this->number();
        $result = true;
        if (is_numeric($stored) and $calculated !== null) {
            $decimals_limit = pow(10, -self::UPDATE_DECIMALS);
            $noise_limit = abs((float)$stored) * pow(10, -self::UPDATE_SIGNIFICANT_DIGITS);
            $result = (abs($calculated - (float)$stored) >= max($decimals_limit, $noise_limit));
        }
        return $result;
    }

    /**
     * the stored results that use this result: those of its own row whose source group has all phrases of this result
     * (result_list::load_depending) and those of each follower row whose formula reads it with "prior", e.g. the walk
     * target and the deviation of LISN for the deviation of LISP, but not the walk target of LISP
     *
     * @param formula_cache $frm_cac the formulas and their results read once per value update job
     * @param user_message $msg to report a problem of the load
     * @return result_list the results that a change of this result calculates again (value_base::update_depending)
     */
    function res_lst_depending(formula_cache $frm_cac, user_message $msg): result_list
    {
        $res_lst = new result_list($this->get_user());
        $res_lst->load_depending($this->phr_lst(), false, $frm_cac, $msg);
        foreach ($this->follower_rows($frm_cac, $msg) as $row_lst) {
            $res_lst->load_depending($row_lst, true, $frm_cac, $msg);
        }
        return $res_lst;
    }

    /**
     * @param array $phr_ids the phrase ids of a changed value or result
     * @return bool true if the source group of this result has all the phrases, so the result is calculated of them
     */
    function has_source_phrases(array $phr_ids): bool
    {
        $result = false;
        if ($this->src_grp->is_id_set()) {
            // decoded once per source group, because a value update job asks each result of a formula many times
            $src_id = $this->src_grp->id();
            if ($this->src_ids === null or $this->src_ids_of !== $src_id) {
                $this->src_ids = array_flip(new group_id()->get_array($src_id));
                $this->src_ids_of = $src_id;
            }
            $result = (array_diff_key(array_flip($phr_ids), $this->src_ids) == []);
        }
        return $result;
    }

    /**
     * @param formula_cache $frm_cac the "is follower of" triples read once per value update job
     * @param user_message $msg to report a problem of the load
     * @return array per phrase of this result that has a follower in its "is follower of" chain the phrases of this
     *               result with the follower instead, e.g. LISN, cumulative deviation, first child portfolio and CHF
     *               for the deviation of LISP
     */
    private function follower_rows(formula_cache $frm_cac, user_message $msg): array
    {
        $phr_lst = $this->phr_lst();
        $result = [];
        foreach ($frm_cac->followers($phr_lst, $msg) as $trp) {
            $before = $trp->get_to();
            $follower = $trp->get_from();
            if ($phr_lst->does_contain($before) and !$phr_lst->does_contain($follower)) {
                $before_lst = new phrase_list($this->get_user());
                $before_lst->add($before);
                $row_lst = clone $phr_lst;
                $row_lst->remove($before_lst);
                $row_lst->add($follower);
                $result[] = $row_lst;
            }
        }
        return $result;
    }

    /**
     * the number of this result calculated with its row as the context, so that the result gets its group again, and
     * with its stored source group as the limit of the selection, because the numbers of e.g. a walk row are not all
     * of the row
     *
     * @param formula_cache $frm_cac the terms of the formula and the candidates of an operand read once per job
     * @param user_message $msg to report why the row gives not one number
     * @return result|null the one result with a number that the formula gives for the row, with is_std false if a
     *                     number of the user is used, null if the row gives none or several
     */
    private function calculated(formula_cache $frm_cac, user_message $msg): ?result
    {
        $limit = $this->src_grp->phrase_list();
        if ($limit->is_empty()) {
            $limit = null;
        }
        $res_add_phr_lst = null;
        $has_result_phrases = false;
        $row = $this->calc_row($msg, $frm_cac);
        $res_lst = $this->frm->build_result_list($row, $msg, $res_add_phr_lst, $has_result_phrases, $limit, $frm_cac);
        $with_number = [];
        foreach ($res_lst->lst() as $res) {
            if (!$res->val_missing and $res->number() !== null) {
                $with_number[] = $res;
            }
        }
        // a result whose input has been deleted ends without a number and without an error (job::value_removed)
        $result = null;
        if (count($with_number) == 1) {
            $result = $with_number[0];
        } elseif (self::lost_input($res_lst->lst())) {
            $this->outdated = true;
        } else {
            $msg->add(msg_id::RESULT_RECALC_NOT_ONE_NUMBER, [
                msg_id::VAR_NAME => $this->name() . ' (' . $this->frm->name() . ')',
                // with the number of built results e.g. 0/0 if the formula finds no phrases and 0/3 if it finds no numbers
                msg_id::VAR_COUNTER => count($with_number) . '/' . $res_lst->count()
            ]);
        }
        return $result;
    }

    /**
     * public and static, because the decision is unit tested without a calculation
     *
     * @param result[] $res_lst the results that a recalculation has built for the row of a stored result
     * @return bool true if every result misses a needed value e.g. because the value has been deleted
     */
    static function lost_input(array $res_lst): bool
    {
        $missing = array_filter($res_lst, fn(result $res) => $res->val_missing);
        return ($res_lst != [] and count($missing) == count($res_lst));
    }

    /**
     * the context of a recalculation of this result: its phrases without those that the formula adds to a result,
     * which are the phrases left of the equation sign and the name word of the formula (formula::save_calc_result),
     * e.g. LISN, first child portfolio and CHF for the cumulative deviation of LISN
     *
     * @param user_message $msg to report a problem of the load
     * @param formula_cache|null $frm_cac the added phrases read once per value update job, null to read them here
     * @return phrase_list the phrases of the row of this result
     */
    function calc_row(user_message $msg, ?formula_cache $frm_cac = null): phrase_list
    {
        $frm_cac = $frm_cac ?? new formula_cache($this->get_user());
        $result = clone $this->phr_lst();
        $result->remove($frm_cac->added_phrases($this->frm, $msg));
        return $result;
    }

    /**
     * save a copy of this result as the result without time, which is shown if the user asks e.g. for the
     * inhabitants of a city without a year; called by save_if_updated if the time of this result is the
     * default time or if no result without time is saved yet for its phrase group
     * @param phrase_list $lst_ex_time the phrases of this result without the time phrases
     * @param user_message $msg to collect the problems of the save
     * @return bool true if the result without time has been saved
     */
    private function save_without_time(phrase_list $lst_ex_time, user_message $msg): bool
    {
        $res_no_time = $this->clone_all();
        $res_no_time->set_grp($lst_ex_time->get_grp_id($msg));
        return $res_no_time->save($msg);
    }

    /**
     * @param phrase_list $lst_ex_time the phrases of this result without the time phrases
     * @return bool true if this result has a time phrase and at least one other phrase, so that it can be saved without time
     */
    private function can_be_saved_without_time(phrase_list $lst_ex_time): bool
    {
        $has_time = ($lst_ex_time->count() < $this->grp()->phrase_list()->count());
        return ($has_time and !$lst_ex_time->is_empty());
    }

    /**
     * @param phrase_list $lst_ex_time the phrases of this result without the time phrases
     * @param user_message $msg to collect the problems of the load
     * @return bool true if no result without time is saved yet
     *
     * e.g. if the user asks for the inhabitants of the city of zurich and does not specify the time
     *      the guess is that the user wants the latest reported number
     *      so this function will return true if the latest reported number is not yet saved in the database
     */
    // TODO Prio 2 add check
    private function has_no_time_value(phrase_list $lst_ex_time, user_message $msg): bool
    {
        $res_check = new result($this->get_user());
        return !$res_check->load_by_phr_lst($lst_ex_time, $msg);
    }

    // check if a single formula result needs to be saved to the database
    // TODO Prio 1 add a job trigger to update the depending results
    function save_if_updated(user_message $msg, bool $has_result_phrases = false): bool
    {
        global $debug;
        $result = true;

        // don't save the result if some needed numbers are missing
        if ($this->val_missing) {
            log_debug('Some values are missing for ' . $this->dsp_id());
        } else {
            // save only if any parameter has been updated since last calculation
            if ($this->last_val_update <= $this->last_update()) {
                if (isset($this->last_val_update) and $this->last_update() != null) {
                    log_debug($this->dsp_id()
                        . ' not saved because the result has been calculated at '
                        . $this->last_update()?->format('Y-m-d H:i:s')
                        . ' and after the last parameter update '
                        . $this->last_val_update->format('Y-m-d H:i:s'));
                } else {
                    log_debug($this->dsp_id()
                        . ' not saved because the result has been calculated after the last parameter update ');
                }
                //zu_debug('result->save_if_updated -> save '.$this->dsp_id().' not saved because the result has been calculated at '.$this->last_update.' which is after the last parameter update at '.$this->last_update);
            } else {
                if (isset($this->last_val_update) and $this->last_update() != null) {
                    log_debug('save ' . $this->dsp_id()
                        . ' because parameters have been updated at '
                        . $this->last_val_update->format('Y-m-d H:i:s')
                        . ' and the formula result update is from '
                        . $this->last_update()->format('Y-m-d H:i:s'));
                } else {
                    if (isset($this->last_val_update)) {
                        log_debug('save ' . $this->dsp_id()
                            . ' and result update time is set to '
                            . $this->last_val_update->format('Y-m-d H:i:s'));
                        $this->set_last_update($this->last_val_update);
                    } else {
                        log_debug('save ' . $this->dsp_id() . ' but times are missing');
                    }
                }
                // check the formula result consistency
                if ($this->grp()->phrase_list()->is_empty()) {
                    log_warning('The result phrases for ' . $this->dsp_id() . ' are missing.', 'result->save_if_updated');
                }
                if ($this->src_grp->phrase_list()->is_empty()) {
                    log_warning('The source phrases for ' . $this->dsp_id() . ' are missing.', 'result->save_if_updated');
                }

                // add the formula name word, but not is the result words are defined in the formula
                // e.g. if the formula "country weight" is calculated the word "country weight" should be added to the result values
                if (!$has_result_phrases) {
                    log_debug('add the formula name ' . $this->frm->dsp_id() . ' to the result phrases ' . $this->grp()->phrase_list()->dsp_id());
                    if ($this->frm != null) {
                        if ($this->frm->name_phr != null) {
                            $this->grp()->phrase_list()->add($this->frm->name_phr);
                        }
                    }
                }

                // the measure words of a division are removed by formula::apply_result_phrases before the result
                // phrases are added, so that a unit that the formula names stays the unit of the result

                // build the formula result object
                //$this->frm_id = $this->frm->id();
                //$this->get_user()->id() = $frm_result->result_user;
                log_debug('save "' . $this->number() . '" for ' . $this->grp()->phrase_list()->dsp_id());

                // get the default time for the phrases e.g. if the increase for ABB sales is calculated the last reported sales increase is assumed
                // a copy, because ex_time removes the time phrases from the list itself
                $lst_ex_time = clone $this->grp()->phrase_list();
                $lst_ex_time->ex_time($msg);
                $res_default_time = $lst_ex_time->assume_time($msg); // must be the same function called used in 2num
                if (isset($res_default_time)) {
                    log_debug('save "' . $this->number() . '" for ' . $this->grp()->phrase_list()->dsp_id() . ' and default time ' . $res_default_time->dsp_id());
                } else {
                    log_debug('save "' . $this->number() . '" for ' . $this->grp()->phrase_list()->dsp_id());
                }

                if ($this->number() == null) {
                    log_info('No result calculated for "' . $this->frm->name() . '" based on ' . $this->src_grp->phrase_list()->dsp_id() . ' for user ' . $this->get_user()->id . '.', "result->save_if_updated");
                } else {
                    // save the result
                    $result = $this->save($msg);
                    $res_id = $this->id();

                    // and a copy without time e.g. the inhabitants of a city without the year, but only if the time
                    // of this result is the "newest" or if no result without time is saved yet for the phrase group
                    if ($result and $this->can_be_saved_without_time($lst_ex_time)) {
                        $is_newest = ($res_default_time != null and $this->grp()->time($msg)->id() == $res_default_time->id());
                        if ($is_newest or $this->has_no_time_value($lst_ex_time, $msg)) {
                            $result = $this->save_without_time($lst_ex_time, $msg);
                        }
                    }

                    if ($debug > 0) {
                        $debug_txt = 'result = ' . $this->number() . ' saved for ' . $this->grp()->phrase_list()->name_linked();
                        if ($debug > 3) {
                            $debug_txt .= ' (group id "' . $this->grp()->id() . '" as id "' . $res_id . '" based on ' . $this->src_grp->phrase_list()->name_linked() . ' (group id "' . $this->src_grp->dsp_id() . ')';
                        }
                        if (!$this->is_std) {
                            $debug_txt .= ' for user "' . $this->get_user()->name . '"';
                        }
                        log_debug($debug_txt);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * save the formula result to the database
     * TODO Prio 2 check if user-specific result needs to be added
     * for the word selection the id list is the lead, not the object list and not the group
     *
     * @param user_message $msg the message that should be shown to the user in case something went wrong
     * @return bool true if everything has been fine
     */
    function save(user_message $msg): bool
    {

        global $db_con;
        global $debug;

        // check the parameters e.g. a result must always be linked to a formula
        if ($this->frm->id() <= 0) {
            log_err("Formula id missing.", "result->save");
        } elseif ($this->grp()->phrase_list()->is_empty()) {
            log_err("No words for the result.", "result->save");
        } elseif ($this->src_grp->phrase_list()->is_empty()) {
            log_err("No words for the calculation.", "result->save");
        } elseif ($this->get_user() == null) {
            log_err("User missing.", "result->save");
        } else {
            if ($debug > 0) {
                $debug_txt = 'result->save (' . $this->number() . ' for formula ' . $this->frm->id() . ' with ' . $this->grp()->phrase_list()->dsp_name() . ' based on ' . $this->src_grp->phrase_list()->dsp_name();
                if (!$this->is_std) {
                    $debug_txt .= ' and user ' . $this->get_user()->id;
                }
                $debug_txt .= ')';
                log_debug($debug_txt);
            }

            // build the database object because the is anyway needed
            //$db_con = new mysql;
            $db_con->set_usr($this->get_user()->id);
            $db_con->set_class(result::class);

            // build the word list if needed to separate the time word from the word list
            $this->save_prepare_words($msg);
            log_debug("group id " . $this->grp()->id() . " and source group id " . $this->src_grp->dsp_id());

            // check if a database update is needed
            // or if a second results object with the database values
            // the row may be in the table of the own phrases or in a bigger table that a source
            // group has moved it to, so the load starts with the group id (see load_moved)
            $res_db = new result($this->get_user());
            $row_id = $res_db->load_by_id($this->grp()->id(), $msg);
            $db_val = $res_db->number();
            $row_found = ($row_id !== 0 and $row_id !== '');
            // a row in another table than the one that fits the source group now is moved there
            if ($row_found and $this->row_in_other_table($res_db)) {
                $this->del_row_of_other_table($res_db, $msg);
                $row_found = false;
            }

            // if value exists, check it an update is needed
            // updates of results are not logged because they could be reproduced
            if ($row_found and $this->usr_cfg_id === null) {
                $this->usr_cfg_id = $res_db->usr_cfg_id;
            }
            if (!$this->is_std and $row_found) {
                // calculated of a number of the user, so the standard result of all other users stays; without a
                // standard row the result of the user is the first one and so the standard result, because the lists
                // read a row of a user only together with its standard row
                $this->save_user_row($msg);
            } elseif ($row_found) {
                if ($db_con->sf($db_val) <> $db_con->sf($this->number())) {
                    $msg_txt = 'update result ' . sandbox_multi::FLD_VALUE . ' to ' . $this->number()
                        . ' from ' . $db_val . ' for ' . $this->dsp_id();
                    log_debug($msg_txt);
                    $db_con->set_class(result::class);
                    $sc = $db_con->sql_creator();
                    $qp = $this->sql_update($sc, $res_db, $msg);
                    if ($db_con->update($qp, $msg_txt, $msg)) {
                        $msg->set_db_row_id($row_id);
                    }
                } else {
                    $msg_txt = 'update of result ' . sandbox_multi::FLD_VALUE . ' ' . $this->dsp_id() . ' not needed';
                    log_debug($msg_txt);
                    $this->id = $row_id;
                    $msg->set_db_row_id($row_id);
                }
            } else {
                $msg_txt = 'insert result ' . $this->number() . ' for ' . $this->dsp_id();
                $db_con->set_class(result::class);
                $sc = $db_con->sql_creator();
                $qp = $this->sql_insert($sc, $msg);
                if ($db_con->insert($qp, $msg_txt, $msg)) {
                    $msg->set_db_row_id($this->id());
                }
            }
            // the standard numbers give the standard result again e.g. after the user has removed the user value
            if ($this->is_std and $this->has_usr_cfg()) {
                $this->del_user_row($msg);
            }
        }

        log_debug("id (" . $msg->get_row_id() . ")");
        return $msg->is_ok();

    }

    /**
     * save the number of this result as the row of its user, which overwrites the standard result only for this user
     * (result_list::load_by_frm, load_by_grp); not logged, because a result can be calculated again
     *
     * @param user_message $msg to report a problem of the save
     * @return void
     */
    private function save_user_row(user_message $msg): void
    {
        global $db_con;
        $db_con->set_class(result::class);
        $sc = $db_con->sql_creator();
        $sc_par_lst = new sql_type_list([sql_type::USER]);
        if ($this->has_usr_cfg()) {
            // compared with the same result without a number, so that only the number and its time are updated
            $db_row = clone $this;
            $db_row->set_number(null);
            // and the other mark, because the save does not load the stored mark, so it is set or cleared every time
            $db_row->outdated = !$this->outdated;
            $qp = $this->sql_update($sc, $db_row, $msg, $sc_par_lst);
            $db_con->update($qp, 'update user result ' . $this->dsp_id(), $msg);
        } else {
            $qp = $this->sql_insert($sc, $msg, $sc_par_lst);
            if ($db_con->insert($qp, 'insert user result ' . $this->dsp_id(), $msg)) {
                $this->usr_cfg_id = $this->get_user()->id;
            }
        }
    }

    /**
     * remove the row of the user, because the user gets the standard result again; without a change log, because the
     * row is derived: it is only removed for its own user and only after the calculation has given the standard
     * result (update)
     *
     * @param user_message $msg to report a problem of the delete
     * @return void
     */
    private function del_user_row(user_message $msg): void
    {
        global $db_con;
        $db_con->set_class(result::class);
        $sc = $db_con->sql_creator();
        $qp = $this->sql_delete_user_no_log($sc, $msg);
        $db_con->delete($qp, 'del user result ' . $this->dsp_id(), $msg);
        if ($msg->is_ok()) {
            $this->usr_cfg_id = null;
        }
    }

    /**
     * the delete of the row of the user without change log, an exception of docs/llm/architecture.md: the row is
     * derived data (def::CLASSES_NO_CHANGE_LOG user_result*); public, because the statement must match its fixture
     * result_delete_user.sql, so it is unit tested
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg to collect the problems of the sql creation
     * @return sql_par the delete of the row of the user of this result
     */
    function sql_delete_user_no_log(sql_creator $sc, user_message $msg): sql_par
    {
        return $this->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
    }

    /**
     * apply the row of the user to this standard result e.g. the deviation of LISP calculated of the stock price of
     * the user (save_user_row)
     *
     * @param user_message $msg to report a problem of the load
     * @param bool $with_number false to take only the outdated mark of the user row and keep the number of this result
     * @return void
     */
    private function load_user_row(user_message $msg, bool $with_number = true): void
    {
        global $db_con;
        $qp = $this->load_sql_user_changes($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $usr_number = $db_row[sandbox_multi::FLD_VALUE] ?? null;
            if ($usr_number !== null and $with_number) {
                $this->set_number((float)$usr_number);
                $this->usr_cfg_id = $this->get_user()->id;
            }
            $this->outdated = self::outdated_of_rows($this->outdated, $db_row[result_fields::FLD_OUTDATED] ?? null);
        }
    }

    /**
     * public and static, because the decision is unit tested without a database
     *
     * @param bool $std_outdated the mark of the standard result
     * @param int|string|null $usr_mark the mark of the row of the user: 1 outdated, 0 current, null not set
     * @return bool true if the user sees the result as outdated: by the own mark or else by the standard mark
     */
    static function outdated_of_rows(bool $std_outdated, int|string|null $usr_mark): bool
    {
        $result = $std_outdated;
        if ($usr_mark !== null) {
            $result = ((int)$usr_mark == 1);
        }
        return $result;
    }

    /**
     * @return array the fields of the row of a user, with the number, which is the reason of the row (load_user_row)
     */
    protected function all_sandbox_fields(): array
    {
        return [sandbox_multi::FLD_VALUE, ...parent::all_sandbox_fields(), result_fields::FLD_OUTDATED];
    }

    /**
     * public because the save decides by it if the saved row must move, so it is unit tested
     * @param result $res_db the result as it has been loaded from the database
     * @return bool true if the saved row is in another table than the one that fits this result now
     */
    function row_in_other_table(result $res_db): bool
    {
        return $res_db->table_type() != $this->table_type();
    }

    /**
     * remove the row of the table that does not fit the source group any more, so that the save
     * inserts the result into the fitting table and no second row remains; without change log,
     * because a result is derived data that the calculation recreates (def::MAIN_CLASSES_NO_CHANGE_LOG)
     *
     * @param result $res_db the result as it has been loaded from the other table
     * @param user_message $msg to collect the problems of the delete
     * @return void
     */
    private function del_row_of_other_table(result $res_db, user_message $msg): void
    {
        $res_lst = new result_list($this->get_user());
        $res_lst->add($res_db);
        $res_lst->db_delete_no_log($msg, null, result::class);
    }

    /**
     * refuse the delete of a single result, because the delete of the sandbox deletes only values
     * (see sandbox_multi::del_exe) and a result is derived data that is removed without change log
     * by result_list::db_delete_no_log e.g. via formula::delete_results
     *
     * @param user_message $msg to report the refused delete to the requesting user
     * @param bool $must_exist not used, because nothing is deleted
     * @param sql_type_list $sc_par_lst not used, because nothing is deleted
     * @return bool always false, because the result is not deleted
     */
    function del(
        user_message  $msg,
        bool          $must_exist = true,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        log_err_msg('delete of ' . $this->dsp_id() . ' refused, because a result is removed'
            . ' without change log by result_list::db_delete_no_log', $msg);
        return false;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of database fields that have been updated
     * excluding the internal only last_update and is_std fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of the database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        $fields = parent::db_fields_all();
        if (!$sc_par_lst->is_standard()) {
            $fields[] = result_fields::FLD_SOURCE . group_fields::FLD_ID;
            $fields[] = formula_fields::FLD_ID;
            $fields = array_merge($fields, $this->db_fields_all_sandbox());
        }
        return $fields;
    }

    /**
     * get a list of database field names, values and types that have been updated
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_multi|sandbox_value|result $sbx the same value sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox_multi|sandbox_value|result $sbx,
        user_message                       $msg,
        sql_type_list                      $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        $lst = parent::db_fields_changed($sbx, $msg, $sc_par_lst);
        if (!$sc_par_lst->is_standard()) {
            if ($sbx->src_grp_id() !== $this->src_grp_id()) {
                $lst->add_field(
                    result_fields::FLD_SOURCE . group_fields::FLD_ID,
                    $this->src_grp_id(),
                    $this->src_grp_field_type()
                );
            }
            if ($sbx->formula_id() !== $this->formula_id()) {
                $lst->add_field(
                    formula_fields::FLD_ID,
                    $this->formula_id(),
                    formula_db::FLD_ID_SQL_TYP
                );
            }
            // a user row says 0 for current, so that it does not get the mark of the standard result, which is null
            // for current (result_db::FLD_ALL_OUTDATED); also for a new user row, which is current by its calculation
            $usr_tbl = $sc_par_lst->is_usr_tbl();
            $current = $usr_tbl ? 0 : null;
            if ($sbx instanceof result
                and ($sbx->outdated !== $this->outdated or ($usr_tbl and $sc_par_lst->is_insert()))) {
                $lst->add_field(
                    result_fields::FLD_OUTDATED,
                    $this->outdated ? 1 : $current,
                    sql_field_type::INT_SMALL,
                    $sbx->outdated ? 1 : $current
                );
            }
            // if any field has been updated, update the last_update field also
            if (!$lst->is_empty_except_internal_fields() or $this->last_update() == null) {
                $lst->add_field(
                    fields::FLD_LAST_UPDATE,
                    sql::NOW,
                    sql_field_type::TIME
                );
            }
        }
        return $lst->merge($this->db_changed_sandbox_list($sbx, $sc_par_lst));
    }


    /*
     * sql helper
     */

    public function sql_field_type(): sql_field_type
    {
        return sql_field_type::NUMERIC_FLOAT;
    }

}