<?php

/*

    api/config/index.php - the API controller to send the system and user configuration to the frontend
    --------------------

    It must be possible to send th backend configuration to the frontend so that it can be changed e.g. by an admin
    If the user changes something only the user config is send to the frontend using a subscribed trigger
    on startup be default only the frontend config is sent to the frontend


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

// TODO Prio 2 remove this speed testing code
$start_time = microtime(true);

global $debug;
global $sys;

include_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'api_const.php';

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::API_OBJECT . 'api_message.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'config_tree.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_CONST . 'users.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_tree;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\url_var;

// init api app and open database
$app = new application();
$msg = new user_message(); // for api
$db_con = $app->start_api_core("config", $msg);

if ($db_con->is_open()) {

    // get the parameter which config part is requested
    $part = $_GET[url_var::CONFIG_PART] ?? '';
    $with_phr = $_GET[url_var::WITH_PHRASES] ?? '';

    $result = ''; // reset the html code var

    // load the session user parameters
    $usr = new user;
    $msg->add_message_text($usr->get($msg));
    // store the requesting user on the single message of this request as early as possible,
    // so every function below reads the requesting user from $msg->usr
    // (docs/llm/state-and-messages.md)
    $msg->usr = $usr;
    // the frontend calls this api server-to-server, so the logged-in user whose overwrites are
    // shown is the data user in url_var::USER and not the session user of the call (see api/value)
    $load_usr = $usr->data_user($_GET[url_var::USER] ?? 0, $msg, server_guard::from_own_pod());

    // every page asks for the frontend config, so its answer is cached like the answer of a data api
    $cac_page = new db_cache_page();
    $cac_key = '';
    $cac_hit = false;
    if ($usr->id > 0 and $part == api::CONFIG_FRONTEND) {
        $cac_par = [url_var::CONFIG_PART => $part, url_var::WITH_PHRASES => $with_phr];
        $cac_key = db_cache_page::api_key(config_numbers::class, $cac_par, $load_usr->id, $msg->lan_id);
        $result = $cac_page->json_by_key($cac_key, $msg) ?? '';
        $cac_hit = ($result != '');
    }

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($usr->id > 0 and $part == api::CONFIG_TREE) {
        // the read only tree of config.yaml with the current values of the all part, also for an ip user
        $cfg_lst = new config_numbers($load_usr);
        // without the values the tree would show every setting as missing in the database, so the user gets the reason instead
        if ($cfg_lst->load_cfg($msg, null, $load_usr)) {
            $cft = new config_tree();
            $result = $cft->api_json($cfg_lst, $msg);
        } else {
            $msg->add_id(msg_id::CONFIG_NOT_LOADED);
        }
    } elseif ($usr->id > 0 and !$cac_hit) {
        $cfg_lst = new config_numbers($load_usr);
        if ($part == api::CONFIG_ALL or $part == '') {
            $cfg_lst->load_cfg($msg, null, $load_usr);
        } elseif ($part == api::CONFIG_FRONTEND) {
            $cfg_lst->load_frontend_cfg($load_usr, $msg);
        } elseif ($part == api::CONFIG_USER) {
            $cfg_lst->load_usr_cfg($load_usr, $msg);
        } else {
            $msg->add(msg_id::CONFIG_PART, [msg_id::VAR_PART => $part]);
        }
        // the api message needs the complete value objects,
        // so build them from the cached json if the load has used the cache
        $cfg_lst->fill_from_cache_json($msg);
        if (!$msg->is_ok()) {
            $msg->add_id(msg_id::CONFIG_NOT_LOADED);
        } else {
            if ($cfg_lst->is_empty()) {
                $msg->add_id(msg_id::CONFIG_EMPTY);
            }
        }
        $sys->times->switch(system_time_type::MAP_JSON);
        if ($with_phr == url_var::TRUE) {
            $result = $cfg_lst->api_json([api_types::INCL_PHRASES], $msg);
        } else {
            $result = $cfg_lst->api_json([], $msg);
        }
        // with the age of the config values, so that the answer is never younger than its data
        if ($cac_key != '' and $cfg_lst->snap_time !== null) {
            $cac_page->save_json($cac_key, $result, $cfg_lst->snap_time, $msg);
        }
    }

    // a finding, because the reason is sent to the user, and it can be a refusal e.g. of the config of another user
    if (!$msg->is_ok()) {
        log_finding('the config part "' . $part . '" of user ' . $load_usr->id
            . ' is not sent, because ' . $msg->all_message_text());
    }

    $sys->times->switch(system_time_type::API_CTRL);
    $ctrl = new controller();
    $ctrl->cache_header($cac_hit, $cac_page->not_saved);
    $ctrl->get_json($result, $msg);

    if ($debug == url_var::DEBUG_EXE_TIME_REPORT) {
        // TODO Prio 2 remove this speed testing code
        $end_time = microtime(true);
        $duration = $end_time - $start_time;
        $report = $sys->times->report($duration);
        echo $report;
    }

    $app->end_api($db_con, $msg);
}