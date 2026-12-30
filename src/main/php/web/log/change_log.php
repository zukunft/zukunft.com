<?php

/*

    web/log/change_log.php - the common change log object for the frontend API
    ----------------------

    $cng is the suggested var name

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

namespace Zukunft\ZukunftCom\main\php\web\log;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use DateTime;
use Exception;

class change_log extends sandbox
{

    // a change log entry has no edit view of its own (see sandbox::HAS_EDIT_VIEW)
    const bool HAS_EDIT_VIEW = false;


    /*
     * object vars
     */

    // public because they should never be changed by the user
    public ?user $usr = null;  // the user who has done the change
    public ?int $action_id = null;   // database id for the change type (add, change or del)
    public ?int $table_id = null;    // database id of the table used to get the name from the preloaded hash
    public ?int $field_id = null;    // database id of the table used to get the name from the preloaded hash
    // the database key of the row that has been changed; a text for a value, because the id of a
    // value is its group id, which is a text for a group of more than four phrases (like the
    // backend change_log::$row_id, so that a big value id survives the api mapping)
    public int|string|null $row_id = null;
    public DateTime $change_time;    // the time of the change


    /*
     * api
     */

    /**
     * set the vars of this object bases on the api json array
     * public because it is reused e.g. by the phrase group display object
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        $this->change_time = new DateTime();
        if (array_key_exists(json_fields::CHANGE_TIME, $json_array)
            and is_string($json_array[json_fields::CHANGE_TIME])) {
            try {
                $this->change_time = new DateTime($json_array[json_fields::CHANGE_TIME]);
            } catch (Exception $e) {
                $msg->add_message_text($json_array[json_fields::CHANGE_TIME]
                    . ' has wrong change time format because ' . $e->getMessage());
            }
        }
        if (array_key_exists(json_fields::USR, $json_array)) {
            $usr = new user(json_encode($json_array[json_fields::USR]));
            $this->usr = $usr;
        }
        if (array_key_exists(json_fields::ACTION_ID, $json_array)) {
            $this->action_id = $json_array[json_fields::ACTION_ID];
        } else {
            $this->action_id = null;
        }
        if (array_key_exists(json_fields::TABLE_ID, $json_array)) {
            $this->table_id = $json_array[json_fields::TABLE_ID];
        } else {
            $this->table_id = null;
        }
        if (array_key_exists(json_fields::FIELD_ID, $json_array)) {
            $this->field_id = $json_array[json_fields::FIELD_ID];
        } else {
            $this->field_id = null;
        }
        if (array_key_exists(json_fields::ROW_ID, $json_array)) {
            $this->row_id = $json_array[json_fields::ROW_ID];
        } else {
            $this->row_id = null;
        }
        return $msg->is_ok();
    }


    /*
     * info
     */

    /**
     * @return string the change field code id (the change table id followed by the field name)
     *                from the preloaded type cache or '' if the field is unknown
     */
    function field_code_id(): string
    {
        global $ui_sys;
        $result = '';
        if ($this->field_id != null) {
            $field = $ui_sys?->typ_lst_cache?->cng_fld?->get($this->field_id);
            if ($field != null) {
                $result = $field->code_id ?? '';
            }
        }
        return $result;
    }

    /**
     * @return string the pure field name of the change e.g. 'impact',
     *                i.e. the change field code id without the leading change table id
     */
    function field_name(): string
    {
        return ltrim($this->field_code_id(), '0123456789');
    }

}
