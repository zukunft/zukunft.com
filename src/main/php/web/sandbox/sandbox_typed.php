<?php

/*

    web/sandbox/sandbox_typed.php - extends the superclass for named html objects with the type id
    ------------------------------

    The main sections of this object are
    - object vars:       the variables of this frontend sandbox typed object
    - construct and map: the mapping of a url to this object or an api json message
    - api:               create an api array for the json message to the backend
    - set and get:       set and get the vars of the object for faster detection if a db update is needed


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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\sandbox;

use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class sandbox_typed extends sandbox_named
{

    /*
     * object vars
     */

    // all named objects can have a type that links predefined functionality to it
    // e.g. all value assigned with the percent word are per default shown as percent with two decimals
    // the frontend object just contains the id of the type
    // because the type can be fast selected from the preloaded type list
    private ?int $type_id = null;


    /*
     * construct and map
     */

    /**
     * set the vars of this object bases on the url array
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        parent::url_mapper($url_array, $msg, $dto);
        if (array_key_exists(url_var::TYPE, $url_array)) {
            $this->set_type_id(is_numeric($url_array[url_var::TYPE]) ? (int)$url_array[url_var::TYPE] : null);
        } else {
            $this->set_type_id();
        }
        return $msg;
    }

    /**
     * set the vars of this object bases on the api json array
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::TYPE, $json_array)) {
            $this->set_type_id($json_array[json_fields::TYPE]);
        } else {
            $this->set_type_id();
        }
        return $msg->is_ok();
    }

    /**
     * @return array parent url array extended with the type id
     */
    function to_url_array(user_message $msg): array
    {
        $url_array = parent::to_url_array($msg);
        $url_array[url_var::TYPE] = $this->type_id($msg);
        return $url_array;
    }


    /*
     * api
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::TYPE] = $this->type_id($msg);
        return $vars;
    }


    /*
     * set and get
     */

    function set_type_id(?int $type_id = null): void
    {
        $this->type_id = $type_id;
    }

    function type_id(user_message $msg): ?int
    {
        return $this->type_id;
    }

}


