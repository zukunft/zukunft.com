<?php

/*

    api/api_config.php - combine the objects for the config api message
    ------------------

    target is to reduce the traffic between the frontend and the backend
    this object combines all objects used for the initial response to the frontend
    so the steps are:
    1. the frontend ask for the user-specific frontend configuration and data cache
    2. the backend returns one "big" message created by this object as json or if stable as compressed yaml
    3. the backend remembers what the frontend might have cached and sends push messages in case of updates
       until the frontend confirms the cache dismiss or a connection reset
    the suggested var name in the backend is $ui_cfg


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

namespace Zukunft\ZukunftCom\main\php\api;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::SERVICE . 'config.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use DateTime;
use Exception;

class ui_config
{

    // true if the last get has read the api message from the types cache, e.g. for the debug cache header
    public bool $from_cache = false;

    /**
     * create a user-specific api json message string of this combine object for the frontend
     * that contains at the moment the preloaded types and the system views.
     * target is to include the data cache with the objects most often used by the user.
     * the final message should be cached in the backend for faster response.
     * in a first step in the database later maybe as a file if it is faster
     * and if possible cached in the frontend in a cookie if possible
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the error messages; the user is not named in the header, because the message is shared
     * @returns string the api json message for the object as a string
     */
    function api_json(
        api_type_list|array $typ_lst,
        user_message        $msg
    ): string
    {
        global $sys;
        global $db_con;
        global $cac;

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars = $sys->typ_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::LIST_SYSTEM_VIEWS] = $cac->sys_msk->api_json_array($typ_lst, $msg);
        // the phrases of the initial cache load carry their linked phrases, because a symbol
        // triple is useless without the phrase it stands for (see data_object::load_system_phrases)
        $vars[json_fields::LIST_SYSTEM_PHRASES] = $cac->sys_phr->api_json_array(
            new api_type_list([api_types::INCL_PHRASES]), $msg);
        // the formulas in the default language like the phrases, because every language reads the same cached
        // message and the frontend finds the units of a formula by the names of the system phrases
        $frm_msg = $cac->system_load_message($msg);
        $vars[json_fields::LIST_SYSTEM_FORMULAS] = $cac->sys_frm->api_json_array($typ_lst, $frm_msg);
        $msg->merge($frm_msg);
        $api_msg = new api_message();
        $pod_name = $api_msg->api_site_name($db_con);
        // without the user in the header, because every user reads the same cached message (see get)
        return $api_msg->api_json($pod_name, $this::class, $vars, $typ_lst);
    }

    /**
     * TODO Prio 1 include user_message and return bool and reload only if triggered
     * @param user_message $msg with the user for whom the api message should be created which can differ from the session user
     * @return void
     */
    function reload(user_message $msg): void
    {
        global $sys;
        global $db_con;
        global $cac;

        // force the reload of the data
        $sys->load_type_lists($db_con, $msg);
        if ($cac == null) {
            $cac = new data_object($msg->usr);
        }
        $cac->load_system_views($db_con, $msg);
        // the verbs are needed to select the phrases, so this load is after the type lists
        $cac->load_system_phrases($msg);
        $cac->load_system_formulas($msg);
    }

    /**
     * get the cache or reloaded ui type json message
     * @param api_type_list|array $typ_lst
     * @param user_message $msg
     * @return string
     */
    function get(
        api_type_list|array $typ_lst,
        user_message        $msg
    ): string
    {
        global $cfg;

        // the pod setting that decides if the types api message is cached in the database;
        // a pod without the switch (or before the config is loaded) uses the cache
        $use_cache = $cfg?->cache_allowed(db_cache_types::TYPES) ?? true;
        $result = false;
        if ($use_cache) {
            $result = $this->read_db_cache($msg);
        }
        $this->from_cache = ($result !== false);
        if ($result === false) {
            // the snap is taken before the types are read, so a change during the read outdates the entry
            $snap_time = new DateTime();
            $this->reload($msg);
            $result = $this->api_json($typ_lst, $msg);
            // the message just created is cached, because the only caller api/typeLists always
            // requests the same message types and read_db_cache returns the row for any type list
            if ($use_cache) {
                $this->write_db_cache($result, $snap_time);
            }
        }
        return $result;
    }


    /*
     * cache
     */

    private function read_db_cache(user_message $msg): string|bool
    {
        // the types cache row is written by the system user and is the same for everybody
        $cac = new db_cache(user::system());
        $cac->load_by_type_id(db_cache_types::TYPES_ID, $msg);
        if ($cac->data !== null) {
            // TODO Prio 1 add trigger check
            $cut_time = new DateTime;
            try {
                $lib = new library();
                $time_offset = $lib->unquote(CACHE_MAX_AGE);
                $cut_time->modify($time_offset);
            } catch (Exception $e) {
                // not sent to the client, because a text in front of the answer makes the json unreadable
                log_err('cannot apply the max cache age ' . CACHE_MAX_AGE . ': ' . $e->getMessage());
            }
            if ($cac->last_update >= $cut_time) {
                if (is_string($cac->data)) {
                    return $cac->data;
                } else {
                    return json_encode($cac->data);
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    /**
     * the types cache row for the given api message
     *
     * @param string $json the types api message that has just been sent to the frontend
     * @param DateTime $snap_time when the types of the message have started to be read, which is the age of the row
     * @return db_cache the cache row that is not yet saved
     */
    function cache_entry(string $json, DateTime $snap_time): db_cache
    {
        // the cache row is written as the system user because filling the cache is a system
        // action that must also work for an ip user who cannot change data (like the html
        // page cache, see frontend::save_html_page)
        $cac = new db_cache(user::system());
        $cac->type_id = db_cache_types::TYPES_ID;
        $cac->data = $json;
        $cac->usr = user::system();
        $cac->status_id = db_cache_statuum::CLEAN_ID;
        $cac->last_update = $snap_time;
        return $cac;
    }

    /**
     * @param string $json the types api message that has just been sent to the frontend
     * @param DateTime $snap_time when the types of the message have started to be read
     * @return void a failed cache write is only logged
     */
    private function write_db_cache(string $json, DateTime $snap_time): void
    {
        $cac = $this->cache_entry($json, $snap_time);
        // use a local message with the system user as the requester, because filling the cache
        // is a system action that must also work when the request comes from an ip user who
        // cannot change data; a refused or failed cache write is only logged and must never
        // enrich the request message, because that would replace the types json of the response
        // with the reject message and e.g. break the frontend of a user without login
        $cac_msg = new user_message(user::system());
        if (!$cac->save($cac_msg)) {
            log_warning('caching the types api message failed because ' . $cac_msg->all_message_text());
        }
    }

}
