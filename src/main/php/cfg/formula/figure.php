<?php

/*

    model/formula/figure.php - combine object for value and result
    ------------------------

    $fig is the suggested var name

    either a value of a formula result object or a value if a user has overwritten a formula result

    The main sections of this object are
    - db const:          const for the database link
    - construct and map: including the mapping of the db row to this word object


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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'combine_object.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'group_id_url.php';

use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_object;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use DateTime;

class figure extends combine_object
{

    /*
     * db const
     */

    // the database and JSON object duplicate field names for combined value and result mainly to link figures
    const string FLD_ID = 'figure_id';

    // the common figure database field names excluding the id and excluding the user-specific fields
    const array FLD_NAMES = array(
        group_fields::FLD_ID
    );


    /*
     * construct and map
     */

    /**
     * a figure is either created based on a user value or formula result
     * @param user|value_base|result|null $obj
     */
    function __construct(user|value_base|result|null $obj)
    {
        if ($obj !== null and $obj::class == user::class) {
            // create a dummy value object to remember the user
            parent::__construct(new value($obj));
        } else {
            parent::__construct($obj);
        }
    }

    /**
     * map the common value and result database fields to the figure fields
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @return bool true if the triple is loaded and valid
     */
    function row_mapper(?array $db_row, user_message $msg, string $ext, string $id_fld = self::FLD_ID): bool
    {
        $result = false;
        $this->set_id(0);
        if ($db_row !== false and $db_row !== null and $db_row !== [] and array_key_exists($id_fld, $db_row)) {
            if ($db_row[$id_fld] > 0) {
                $this->set_obj_id($db_row[$id_fld]);
                // map a user value
                $val = new value($this->get_user());
                $val->row_mapper_sandbox_multi($db_row, $msg, $ext);
                $this->set_obj($val);
                $result = true;
            } elseif ($db_row[$id_fld] < 0) {
                $this->set_obj_id($db_row[$id_fld]);
                // map a formula result
                $res = new result($this->get_user());
                $res->row_mapper($db_row, $msg);
                $this->set_obj($res);
                $result = true;
            } else {
                log_warning('figure with id 0 is not expected');
            }
        }
        return ($result and $msg->is_ok());
    }

    /**
     * map a figure api json to this model figure object
     * @param array $api_json the api array with the figure values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        if (array_key_exists(json_fields::ID, $api_json)) {
            $id = $api_json[json_fields::ID];
            $is_prefixed_result = (is_string($id) and str_starts_with($id, group_id_url::FIGURE_RESULT_PREFIX));
            $is_negative_result = (is_numeric($id) and $id < 0);
            if ($is_prefixed_result or $is_negative_result) {
                $res = new result($this->get_user());
                if ($is_prefixed_result) {
                    $api_json[json_fields::ID] = substr($id, strlen(group_id_url::FIGURE_RESULT_PREFIX));
                } else {
                    $api_json[json_fields::ID] = $id * -1;
                }
                if ($res->api_mapper($api_json, $msg)) {
                    $this->obj = $res;
                }
            } else {
                $val = new value($this->get_user());
                if ($val->api_mapper($api_json, $msg)) {
                    $this->obj = $val;
                }
            }
        }
        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * set the object id based on the given term id
     * must have the same logic as the api and the frontend
     *
     * @param int $id the term (not the object!) id
     * @return void
     */
    function set_id(int $id): void
    {
        // TODO Prio 2 check if not set_id should be used
        $this->set_obj_id(abs($id));
    }

    /**
     * @param int $id the id of the object
     * the id of the value or result is
     * created dynamically by the child class
     */
    function set_obj_id(int $id): void
    {
        $this->obj()->id = $id;
    }

    /**
     * the figure id based on the value or result id: the result id is negated, and a text key,
     * which cannot be negated, gets a leading "-", which never starts a group id (see docs/llm/group_id.md)
     * must have the same logic as the database view and the frontend
     *
     * @return int|string the unique id of the value or result within the figure list
     */
    function id(): int|string
    {
        $id = $this->obj_id();
        if ($this->is_result()) {
            $id = is_string($id) ? group_id_url::FIGURE_RESULT_PREFIX . $id : $id * -1;
        }
        return $id;
    }

    /**
     * @return int|string the id of the value or result id (not unique!) e.g. the compact text key of the group
     * must have the same logic as the database view and the frontend
     */
    function obj_id(): int|string
    {
        return $this->obj()->id();
    }

    /**
     * @return user the person who wants to see a word, verb, triple, formula or view
     */
    function get_user(): user
    {
        return $this->obj()->get_user();
    }

    /**
     * check if the requesting user may read this figure by delegating to its underlying value or
     * result (both share the sandbox_multi read scope); used at the api read boundary so a figure
     * list cannot disclose another user's non-public value/result (see sandbox_multi::is_readable_by)
     *
     * @param user|null $usr the user who has requested to read this figure
     * @return bool true if the figure may be disclosed to the given user
     */
    function is_readable_by(?user $usr): bool
    {
        $obj = $this->obj();
        if ($obj instanceof sandbox_multi) {
            $result = $obj->is_readable_by($usr);
        } else {
            // a figure not backed by a value or result is public
            $result = true;
        }
        return $result;
    }

    /**
     * remove what the user may not read from the value of this figure (see value_base::reduce_to_readable)
     *
     * @param user|null $usr the user who has requested to read this figure
     * @param user_message $msg to report a problem of the database read
     * @return bool true if there is something left that can be shown to the user
     */
    function reduce_to_readable(?user $usr, user_message $msg): bool
    {
        $obj = $this->obj();
        return ($obj instanceof sandbox_multi) ? $obj->reduce_to_readable($usr, $msg) : $this->is_readable_by($usr);
    }

    /**
     * @return float|null with the value either from the formula result or the db value from a user or source
     */
    function number(): ?float
    {
        return $this->obj()->number();
    }

    /**
     * set by the formula element that has be used to get this figure
     * @param string $symbol the reference text either from the formula result or the db value from a user or source
     */
    function set_symbol(string $symbol): void
    {
        $this->obj()->set_symbol($symbol);
    }

    /**
     * @return string the reference text either from the formula result or the db value from a user or source
     */
    function get_symbol(): string
    {
        return $this->obj()->get_symbol();
    }

    /**
     * @return DateTime|null the timestamp of the last update either from the formula result or the db value from a user or source
     */
    function last_update(): ?DateTime
    {
        return $this->obj()->last_update();
    }

    /**
     * @return bool true if the user of the number has no row of its own for it, so that a result calculated of it is
     *              the standard result of all users (result::save); false for a figure without its value or result
     */
    function is_std(): bool
    {
        $obj = $this->obj();
        $result = false;
        if ($obj === null) {
            log_err('the figure ' . $this->dsp_id() . ' has no value or result, so it is not taken as standard');
        } else {
            $result = !$obj->has_usr_cfg();
        }
        return $result;
    }


    /*
     * classification
     */

    /**
     * @return bool true if the value has been calculated and not set by a user
     */
    function is_result(): bool
    {
        $obj = $this->obj();
        return ($obj !== null and $obj::class == result::class);
    }


    /*
     * debug
     */

    /**
     * @return string the unique id fields of a figure mainly for debugging
     */
    function dsp_id(): string
    {

        $result = '';
        if ($this->is_result()) {
            $result .= 'result figure ';
        } else {
            $result .= 'value figure ';
        }
        if (isset($this->obj)) {
            $result .= $this->obj->dsp_id();
        }
        if ($this->last_update() != null) {
            $result .= ' ' . $this->last_update()->format('Y-m-d H:i:s');
        }

        return $result;
    }

    /**
     * @return string the created name of a figure
     */
    function name(): string
    {

        $result = ' ' . $this->number();
        $result .= ' ' . $this->get_symbol();
        if (isset($this->obj)) {
            $result .= $this->obj->name();
        }

        return $result;
    }

}