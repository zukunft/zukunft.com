<?php

/*

    shared/helper/MapObject.php - temp helper object to map the frontend to backend objects until the api is fast enough
    ---------------------------

    $map is the suggested var name

    TODO Prio 2 add the suggested var name to all classes and check automatically if all objects are named according to the suggestion
    $ui_map is the suggested var name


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

namespace Zukunft\ZukunftCom\main\php\shared\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::MODEL_HELPER . 'db_object.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once paths::MODEL_IMPORT . 'update_put.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi_user;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\import\update_put;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\web\ref\ref as ref_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link as formula_link_ui;
use Zukunft\ZukunftCom\main\php\web\result\result as result_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\web\component\component as component_ui;
use Zukunft\ZukunftCom\main\php\web\component\component_link as component_link_ui;
use Zukunft\ZukunftCom\main\php\web\view\term_view as term_view_ui;
use Zukunft\ZukunftCom\main\php\web\view\view_relation as view_relation_ui;

class MapObject
{

    // the translated texts that the api json of a frontend object does not carry if they are empty,
    // with the url var of the form field
    const array CLEARED_TEXTS = [
        json_fields::NAME => url_var::NAME,
        json_fields::PLURAL => url_var::PLURAL
    ];

    /**
     * get the corresponding backend object to the given frontend object
     *
     * @param db_object_ui $ui_obj the frontend object
     * @param user|null $usr the user of the frontend already converted to a backend user object
     * @return db_object_seq_id|db_object_multi_user the empty backend object with the user set
     */
    function dbObject(db_object_ui $ui_obj, ?user $usr = null): db_object_seq_id|db_object_multi_user
    {
        if ($ui_obj::class == user_ui::class) {
            return new user();
        } elseif ($ui_obj::class == word_ui::class) {
            return new word($usr);
        } elseif ($ui_obj::class == verb_ui::class) {
            return new verb();
        } elseif ($ui_obj::class == triple_ui::class) {
            return new triple($usr);
        } elseif ($ui_obj::class == source_ui::class) {
            return new source($usr);
        } elseif ($ui_obj::class == ref_ui::class) {
            return new ref($usr);
        } elseif ($ui_obj::class == value_ui::class) {
            return $this->dbValue($ui_obj, $usr);
        } elseif ($ui_obj::class == formula_ui::class) {
            return new formula($usr);
        } elseif ($ui_obj::class == result_ui::class) {
            return new result($usr);
        } elseif ($ui_obj::class == view_ui::class) {
            return new view($usr);
        } elseif ($ui_obj instanceof component_ui) {
            // instanceof, because the frontend builds the component_exe renderer for the component
            // masks (see frontend::view_id_to_dbo_ui) and a confirmed add converts that subclass
            return new component($usr);
        } elseif ($ui_obj::class == view_relation_ui::class) {
            return new view_relation($usr);
        } elseif ($ui_obj::class == formula_link_ui::class) {
            return new formula_link($usr);
        } elseif ($ui_obj::class == component_link_ui::class) {
            return new component_link($usr);
        } elseif ($ui_obj::class == term_view_ui::class) {
            return new term_view($usr);
        } else {
            // a base object has no name field, so the following save would fatal without a hint
            log_err('no backend class mapped for the frontend class ' . $ui_obj::class);
            return new db_object_seq_id();
        }
    }

    /**
     * get the corresponding frontend object to the given backend object
     *
     * @param db_object_seq_id|db_object_multi_user $obj the backend object to select the frontend object
     * @return db_object_ui the empty frontend object corresponding to the frontend object
     */
    /**
     * the empty backend value object that matches the type of the frontend value, because the text, time and
     * geolocation of a value are saved in their own tables
     *
     * @param value_ui $val the frontend value with the number, text, time or geolocation
     * @param user|null $usr the user of the frontend already converted to a backend user object
     * @return value|value_text|value_time|value_geo the empty backend value object with the user set
     */
    private function dbValue(value_ui $val, ?user $usr): value|value_text|value_time|value_geo
    {
        $result = new value($usr);
        if ($val->text_value() !== null) {
            $result = new value_text($usr);
        } elseif ($val->time_value() !== null) {
            $result = new value_time($usr);
        } elseif ($val->geo_value() !== null) {
            $result = new value_geo($usr);
        }
        return $result;
    }

    function uiObject(db_object_seq_id|db_object_multi_user $obj): db_object_ui
    {
        // the text, time and geo values are shown and changed with the same frontend value object as a number
        if (in_array($obj::class, [value_text::class, value_time::class, value_geo::class])) {
            return new value_ui();
        }
        if ($obj::class == user::class) {
            return new user_ui();
        } elseif ($obj::class == word::class) {
            return new word_ui();
        } elseif ($obj::class == verb::class) {
            return new verb_ui();
        } elseif ($obj::class == triple::class) {
            return new triple_ui();
        } elseif ($obj::class == source::class) {
            return new source_ui();
        } elseif ($obj::class == ref::class) {
            return new ref_ui();
        } elseif ($obj::class == value::class) {
            return new value_ui();
        } elseif ($obj::class == formula::class) {
            return new formula_ui();
        } elseif ($obj::class == result::class) {
            return new result_ui();
        } elseif ($obj::class == view::class) {
            return new view_ui();
        } elseif ($obj::class == component::class) {
            return new component_ui();
        } elseif ($obj::class == view_relation::class) {
            return new view_relation_ui();
        } elseif ($obj::class == formula_link::class) {
            return new formula_link_ui();
        } elseif ($obj::class == component_link::class) {
            return new component_link_ui();
        } elseif ($obj::class == term_view::class) {
            return new term_view_ui();
        } else {
            return new db_object_ui();
        }
    }

    /**
     * convert a frontend object to a backend object via api json
     * @param db_object_ui $ui_obj the filled frontend object
     * @param user_message $msg the backend message that carries the requesting user who owns the created backend object
     * @param user_message $lan_msg the message with the language of the page, which is $msg itself for a page in the
     *                             default language; in another language the texts of a changed object become the
     *                             translation of the user
     * @return db_object_seq_id|db_object_multi_user|user the backend object filled with the value from the frontend object
     */
    function convertToDb(
        db_object_ui $ui_obj,
        user_message $msg,
        user_message $lan_msg
    ): db_object_seq_id|db_object_multi_user|user
    {
        // the requesting user of the message becomes the owner of the backend object; without
        // a user only a user object itself can be converted, so report the missing user and
        // return an empty base object instead of a fatal in the backend object constructor
        $usr = $msg->usr;
        if ($usr == null and $ui_obj::class != user_ui::class) {
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $ui_obj::class]);
            return new db_object_seq_id();
        }
        $db_obj = $this->dbObject($ui_obj, $usr);
        $msg_ui = new user_message_ui();
        $api_json = $ui_obj->api_array([], $msg_ui);
        if ($lan_msg->lan_id == languages::DEFAULT_ID) {
            $db_obj->api_mapper($api_json, $msg);
        } else {
            $this->map_in_language($db_obj, $ui_obj, $api_json, $msg, $lan_msg);
        }
        return $db_obj;
    }

    /**
     * fill a backend object with the changes of a page in another language than the default: the changed texts become
     * the translation of the user and the standard row keeps its texts, like in the api put (controller::put_json)
     * @param db_object_seq_id|db_object_multi_user $db_obj the empty backend object with the user set
     * @param db_object_ui $ui_obj the changed frontend object with its database id
     * @param array $api_json the api json of the frontend object with the texts in the language of the page
     * @param user_message $msg the message of the save in the default language (update_put::in_default_language)
     * @param user_message $lan_msg the message with the language of the page
     * @return void
     */
    private function map_in_language(
        db_object_seq_id|db_object_multi_user $db_obj,
        db_object_ui                          $ui_obj,
        array                                 $api_json,
        user_message                          $msg,
        user_message                          $lan_msg
    ): void
    {
        // an empty name is only a name that the url does not carry ...
        if (($api_json[json_fields::NAME] ?? null) === '') {
            unset($api_json[json_fields::NAME]);
        }
        // ... unless the user has emptied it to remove the translation
        if ($db_obj instanceof sandbox and $db_obj->is_translatable()) {
            foreach (self::CLEARED_TEXTS as $fld => $url_key) {
                if ($ui_obj->is_cleared($url_key) and in_array($fld, $db_obj->translation_fields(), true)) {
                    $api_json[$fld] = '';
                }
            }
        }
        $upd = new update_put();
        $trl_lst = new translation_list();
        $std_json = $upd->texts_in_language($db_obj, $ui_obj->id(), $api_json, $trl_lst, $lan_msg);
        $db_obj->api_mapper($std_json, $msg);
        // set after the mapper, which starts from an object without translation
        if ($db_obj instanceof sandbox and !$trl_lst->is_empty()) {
            $db_obj->trl_lst = $trl_lst;
        }
        $upd->expression_in_language($db_obj, $lan_msg);
    }

    /**
     * convert a frontend object to a backend object via api json
     * @param db_object_seq_id|db_object_multi_user|user $obj the backend object filled with the value from the frontend object
     * @param user_message_ui $msg the frontend user used to define the owner of the backend object
     * @return db_object_ui|user_ui the filled frontend object
     */
    function convertToUi(db_object_seq_id|db_object_multi_user|user $obj, user_message_ui $msg): db_object_ui|user_ui
    {
        // a backend message, because the backend api_json_array cannot take the frontend one;
        // merged into $msg (both extend Message) so a failed mapping is not lost at the boundary
        $db_msg = new user_message();
        $ui_obj = $this->uiObject($obj);
        $ui_obj->api_mapper($obj->api_json_array(new api_type_list([]), $db_msg), $msg);
        $msg->merge($db_msg);
        return $ui_obj;
    }

    /**
     * convert a frontend message object to a backend message object via api json
     * @param user_message_ui $ui_msg the filled frontend object
     * @return user_message the backend object filled with the value from the frontend object
     */
    function convertMsgToDb(user_message_ui $ui_msg): user_message
    {
        $db_msg = new user_message(); // the converted message IS the return value of this function
        $db_msg->api_mapper($ui_msg->api_array([], $ui_msg));
        return $db_msg;
    }

    /**
     * @param user_message $lan_msg the backend message with the user and the language of the page
     * @return user_message an empty message of the same user in the default language for the save of the standard row,
     *                      so that the frontend does not use the backend class update_put itself
     */
    function msgInDefaultLanguage(user_message $lan_msg): user_message
    {
        return new update_put()->in_default_language($lan_msg);
    }

    /**
     * convert a backend message object to a frontend message object via api json
     * @param user_message $db_msg the filled backend object
     * @return user_message_ui the frontend object filled with the value from the backend object
     */
    function convertMsgToUi(user_message $db_msg): user_message_ui
    {
        $ui_msg = new user_message_ui();
        $ui_msg->api_mapper($db_msg->api_array($db_msg), $ui_msg);
        // the api array has no plain texts yet, e.g. the sql error of a failed delete, which must not get lost
        foreach ($db_msg->get_all_messages() as $msg_text) {
            $ui_msg->add_message_text($msg_text);
        }
        return $ui_msg;
    }

}