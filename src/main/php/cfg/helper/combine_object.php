<?php

/*

    model/helper/combine_object.php - parent object to combine two or four sandbox objects
    -------------------------------

    e.g. to combine value and result to figure
    or word and triple to phrase
    or word, triple, verb and formula to term

    TODO Prio 2 use it for figure
    TODO Prio 2 use it for phrase
    TODO Prio 2 use it for term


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::API_OBJECT . 'api_message.php';
include_once paths::DB . 'sql_db.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_RESULT . 'result.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VERB . 'verb.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;

class combine_object extends CombineObject
{

    /*
     * construct and map
     */

    /**
     * a combine object always covers an existing object
     * e.g. used to combine word and triple to a phrase
     * @param IdObject|TextIdObject|word|triple|verb|formula|value_base|result|sandbox_named|null $obj the object that should be covered by a common interface
     */
    function __construct(IdObject|TextIdObject|word|triple|verb|formula|value_base|result|sandbox_named|null $obj)
    {
        parent::__construct($obj);
    }


    /*
     * set and get
     */

    function set_obj(IdObject|TextIdObject|word|triple|verb|formula|value_base|result|sandbox_named|null $obj): void
    {
        $this->obj = $obj;
    }

    function obj(): IdObject|TextIdObject|word|triple|value_base|null
    {
        return $this->obj;
    }

    function isset(): bool
    {
        return ($this->obj()?->isset() ?? false);
    }


    /*
     * api
     */

    /**
     * create the api json message string of this combine object for the frontend
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @returns string the api json message for the object as a string
     */
    function api_json(api_type_list|array $typ_lst = [], user_message $msg = new user_message(), user|null $usr = null): string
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
     * create an array for the api json message
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @returns array with the json fields to create an api message
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $lib = new library();
        $obj = $this->obj();
        $vars = [];
        if ($obj !== null) {
            $vars = $obj->api_json_array($typ_lst, $msg, $usr);
            if ($obj->id() != 0) {
                $class = $lib->class_to_name($obj::class);
                if ($obj::class == verb::class) {
                    $vars[json_fields::OBJECT_CLASS] = $class;
                } else {
                    if (!$obj->is_excluded() or $typ_lst->test_mode() or $typ_lst->with_excluded()) {
                        $vars[json_fields::OBJECT_CLASS] = $class;
                    }
                }
            }
        }
        return $vars;
    }


    /*
     * info
     */

    /**
     * @return string the field name of the unique id of the combine database view
     */
    function id_field(): string
    {
        $lib = new library();
        return $lib->class_to_name($this::class) . sql_db::FLD_EXT_ID;
    }

    /**
     * checks if the combine object can be added to the database
     *
     * @param user_message $msg the explanation for the user why the link cannot yet be added to the database
     * @return true if all vars of the underlying object are set and the phrase can be stored in the database
     */
    function db_ready(user_message $msg): bool
    {
        return ($this->obj()?->db_ready($msg) ?? false);
    }

}
