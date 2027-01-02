<?php

/*

    model/value/value.php - the main numeric value object using the prime, norm and big value keys
    ---------------------

    $val is the suggested var name

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - set and get:       to capsule the vars from unexpected changes
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - im- and export:    create an export object and set the vars from an import object
    - sql helper:        object specific parameters for creating the sql statements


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

include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_SANDBOX . 'sandbox_related.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VIEW . 'view_list.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'api_types.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'view_types.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_related;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use DateTime;
use DateTimeInterface;

class value extends value_base
{

    /*
     * db const
     */

    // object specific database and JSON object field names
    const string FLD_VALUE = 'numeric_value';
    const string FLD_COM = 'the numeric given by the user';
    const string FLD_USER_COM = 'the user-specific numeric value change';

    // database field with the sql type specification
    const array FLD_NAMES_STD = value_db::FLD_NAMES_STD;
    const array FLD_ALL_VALUE = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NOT_NULL, '', '', self::FLD_COM],
    );
    const array FLD_ALL_VALUE_USER = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NULL, '', '', self::FLD_USER_COM],
    );


    /*
     * object vars
     */

    // database related variables
    private ?float $number = null;

    // the views that can show a value; populated lazily by load_views_related() and only emitted
    // via api_json_array() under the INCL_RELATED flag, so the edit menu of the default value
    // view can offer the views to switch to
    public ?view_list $views_related = null;

    // the values of the same category as this value e.g. the other math constants of pi;
    // populated lazily by load_values_similar() and emitted like views_related, so the related
    // values column of the default value view can list them
    public ?value_list $values_similar = null;

    // the results that use this value e.g. the increase calculated from it; populated lazily by
    // load_results_related() and emitted like views_related, so the results column of the
    // default value view can list them
    public ?result_list $results_related = null;


    /*
     * construct and map
     */

    /**
     * set the user, which is needed in all cases and the main vars with the object creation
     * @param user $usr the user who requested to see this value
     * @param float|null $val the numeric value that should be set on creation
     * @param group|null $grp the phrases for unique identification of this value
     */
    function __construct(
        user       $usr,
        float|null $val = null,
        ?group     $grp = null
    )
    {
        parent::__construct($usr, $val, $grp);
    }

    /**
     * map a numeric value api json to this model value object
     * @param array $api_json the api array with the values that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::NUMBER, $api_json)) {
            $value = $api_json[json_fields::NUMBER];
            if (is_numeric($value)) {
                $this->set_value($value);
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_NUMERIC, [
                    msg_id::VAR_VALUE => is_scalar($value) ? (string)$value : gettype($value),
                    msg_id::VAR_GROUP => $this->grp()->dsp_id()
                ]);
            }
        }

        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * overwrite the sandbox_value set_value() function to set the numeric value
     * @param float|DateTime|string|null $val
     * @return void
     */
    function set_value(float|DateTime|string|null $val): void
    {
        if ($val === null) {
            $this->set_num_value(null);
        } elseif (is_numeric($val)) {
            $this->set_num_value((float)$val);
        } else {
            log_err('numeric value expected, got ' . (is_object($val) ? $val::class : gettype($val)), self::class . '->set_value');
        }
    }

    /**
     * overwrite the sandbox_value value() function to return the numeric value
     * @return float|null the numeric value
     */
    function get_value(): float|null
    {
        return $this->number;
    }

    /**
     * accept only numeric values
     * @param float|null $num_val a numeric value
     * @return void
     */
    private function set_num_value(?float $num_val): void
    {
        $this->number = $num_val;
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

        // add the numeric string itself
        $vars[json_fields::NUMBER] = $this->get_value();

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        // the source is nested with its name, url and doi for the value default page and for a table, which
        // shows it as the tooltip of the number, so the frontend needs no extra load; only on request, so that
        // the plain api message stays small (see triple::api_json_array for the same pattern with the condition)
        if (($typ_lst->incl_related() or $typ_lst->include_sources()) and $this->get_source_id() > 0) {
            // a list has loaded the readable sources of all its values upfront (see value_list::load_sources),
            // so only the value default page loads the source of its single value
            if ($typ_lst->incl_related() and $this->get_source()->name() == '' and !$typ_lst->test_mode()) {
                $this->load_source($msg);
            }
            if ($this->get_source()->name() != '' and $this->get_source()->is_readable_by($usr)) {
                $vars[json_fields::SOURCE] = $this->get_source()->api_json_array([], $msg, $usr);
            }
        }

        // the views, changes and overwrites tabs of the value default page
        if ($typ_lst->incl_related()) {
            // the value default page also shows the time of the last update; only for a page
            // request, so that the volatile timestamp does not make the api test fixtures unstable
            if ($this->last_update() != null) {
                $vars[json_fields::LAST_UPDATE] = $this->last_update()->format(DateTimeInterface::ATOM);
            }
            if ($this->views_related == null and !$typ_lst->test_mode()) {
                $this->load_views_related($msg);
            }
            $vars = array_merge($vars,
                new sandbox_related()->views_array($this->views_related, $msg, $usr));
            // a value that is not yet written has no phrases to compare, so it has no similar
            // values and no results, whereas the views above are the same for every value
            if ($this->values_similar == null and !$typ_lst->test_mode() and $this->id() != 0) {
                $this->load_values_similar($msg);
            }
            // drop the values the requester may not read, so the list cannot disclose another
            // user's private value (idor), the same gate that source::api_json_array uses;
            // dropped before the empty check, else a list of only unreadable values is emitted
            // as an empty json list, which tells the frontend that the value has been asked
            $this->values_similar?->filter_readable_by($usr, $msg);
            if ($this->values_similar != null and !$this->values_similar->is_empty()) {
                // INCL_PHRASES so each value carries its group phrases, which the frontend
                // needs for the value name
                $vars[json_fields::VALUES] = $this->values_similar->api_json_array(
                    new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
            }
            if ($this->results_related == null and !$typ_lst->test_mode() and $this->id() != 0) {
                $this->load_results_related($msg);
            }
            // a result can be based on a value the requester may not read, so the same
            // idor gate as for the similar values above
            $this->results_related?->filter_readable_by($usr, $msg);
            if ($this->results_related != null and !$this->results_related->is_empty()) {
                $vars[json_fields::RESULTS] = $this->results_related->api_json_array(
                    new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
            }
            // both name the number of the owner, which may be private
            if (!$this->is_own_only()) {
                $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
                $vars = array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
            }
        }

        return $vars;
    }

    // TODO Prio 2 test set_by_api_json

    /**
     * load the views that can show this value into the in-memory views_related list so that
     * api_json_array() can emit them under the INCL_RELATED flag; unlike a word a value has no
     * view of its own, so the related views are all views of the value view type, which is
     * what the edit menu offers the user to switch to
     *
     * @param user_message $msg to collect any problem while loading the views
     * @return void
     */
    function load_views_related(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $msk_lst = new view_list($this->get_user());
        $msk_lst->load_by_type($sys->typ_lst->msk_typ->id(view_types::VALUE), $msg);
        $this->views_related = $msk_lst;
        $sys->times->switch();
    }

    /**
     * load the values of the same category into the in-memory values_similar list so that
     * api_json_array() can emit them under the INCL_RELATED flag, which the 'similar values'
     * component of the value default page shows: for pi these are the other mathematical
     * constants, because the phrase "Pi (math)" that names the pi value is a mathematical
     * constant and so is the phrase "𝑒 (math)" that names the 𝑒 value
     *
     * the category is the 'is a' parent of the phrases of this value (see phrase_list::categories,
     * which also covers a value named by an 'is a' triple like pi), so the siblings are the
     * members of that category (see phrase_list::category_members, which returns the 'is a'
     * triples that carry the values and keeps the category itself, so a value assigned to the
     * category is related too)
     *
     * the values are selected with 'or', because a value of one category is already related;
     * this value itself is removed, because a page never lists what it shows
     *
     * @param user_message $msg to collect any problem while loading the values
     * @return void
     */
    function load_values_similar(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $cat_lst = $this->phr_lst()->categories($msg);
        $val_lst = new value_list($this->get_user());
        // without a category nothing is related, and loading by the own phrases would list every
        // value that happens to share a phrase instead of the values of the same kind
        if (!$cat_lst->is_empty()) {
            $val_lst->load_by_phr_lst($cat_lst->category_members($msg), $msg, true, value_list::read_limit());
            $val_lst->remove($this);
            $val_lst->load_names_related($msg);
        }
        $this->values_similar = $val_lst;
        $sys->times->switch();
    }

    /**
     * load the results that use this value into the in-memory results_related list so that
     * api_json_array() can emit them under the INCL_RELATED flag, which the 'results of value'
     * component of the value default page shows e.g. the increase calculated from this value
     *
     * @param user_message $msg to collect any problem while loading the results
     * @return void
     */
    function load_results_related(user_message $msg): void
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_RELATED);
        $res_lst = new result_list($this->get_user());
        $res_lst->load_by_val($this, $msg);
        $this->results_related = $res_lst;
        $sys->times->switch();
    }

    /*
     * im- and export
     */

    /**
     * create an array with the export json fields
     * differs from the api array by NOT using the internal id
     * instead of the names for a complete independent recreation
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        // add the numeric value itself
        $vars[json_fields::NUMBER] = $this->get_value();

        return $vars;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param value|sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param value|sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return value|sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        value|sandbox_multi|db_object_multi $std_obj,
        value|sandbox_multi|db_object_multi $result
    ): value|sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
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
     * if the given description is not set (null) the description is not removed
     * if the given description is an empty string (not null), the description is removed
     *
     * @param value|sandbox_multi|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(value|sandbox_multi|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->number === null and $obj->number !== null) {
            $this->number = $obj->number;
        }
        return $msg;
    }


    /*
     * sql helper
     */

    public function sql_field_type(): sql_field_type
    {
        return sql_field_type::NUMERIC_FLOAT;
    }

}