<?php

/*

  api/log/index.php - the change log API controller: send a list of user changes to the frontend
  -----------------
  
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

include_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'api_const.php';

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED . 'group_id_url.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\library;

// init api app and open database
$app = new application();
$msg = new user_message(); // for api
$db_con = $app->start_api("change log entries", $msg);

if ($db_con->is_open()) {

    // load the session user parameters store the requesting user on the single message
    $usr = new user;
    $usr->get($msg);
    $msg->usr = $usr;

    $result = ''; // reset the json message string

    // get the parameters
    $class = $_GET[url_var::LOG_CLASS] ?? '';
    // the frontend names the group of a value or result in its short form
    $id = group_id_url::from_url($_GET[url_var::ID] ?? 0);
    $fld = $_GET[url_var::LOG_FIELD] ?? '';
    // the user whose changes should be listed e.g. for the user page
    $chg_usr_id = $_GET[url_var::USER] ?? 0;
    // the number of log entries the frontend wants to show, so that the backend does not read and
    // send the complete change log of a user just to fill a list of a few rows
    $log_size = (int)($_GET[url_var::LOG_SIZE] ?? 0);

    // TODO Prio 2 deprecate
    $wrd_id = $_GET[url_var::WORD] ?? 0;
    $wrd_fld = $_GET[url_var::LOG_FIELD] ?? '';

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($usr->id > 0) {

        if ($chg_usr_id != 0) {
            // the overwrites done by one user e.g. for the all user overwrites
            // column of the user page; the change log is public like on the
            // object pages, so no extra permission check is needed here
            $chg_usr = new user();
            $chg_usr->load_by_id((int)$chg_usr_id, $msg);
            $lst = new change_log_list();
            if ($log_size > 0) {
                $lst->limit = $log_size;
            }
            $lst->load_by_user($chg_usr, $msg);
            // this change log spans the objects of the user, so unlike the change log of one object
            // it must name the changed object and show the value of the shared standard object;
            // the names are the ones the requesting user may see
            $lst->load_changed_objects($usr, $msg);
            $result = $lst->api_json([], $msg);
        } elseif ($class != '') {
            $lib = new library();
            $class = $lib->api_name_to_class($class);
            $lst = new change_log_list();
            if (is_numeric($id)) {
                $id = (int)$id;
            }
            // the changes in the language of the request, because a translation is no change of the object
            $lst->load_by_obj_fld($class, $msg, $id, $usr, $fld, $msg->lan_id);
            $result = $lst->api_json([], $msg);
        } else {
            // TODO Prio 2 deprecate
            if ($wrd_id != 0) {
                $wrd = new word($usr);
                $wrd->load_by_id($wrd_id, $msg);
                $lst = new change_log_list();
                $lst->load_by_fld_of_wrd($wrd, $usr, $wrd_fld);
                $result = $lst->api_json([], $msg);
            } else {
                $msg->add_message_text('word id missing');
            }
        }
    }

    $ctrl = new controller();
    $ctrl->get_json($result, $msg);

    $app->end_api($db_con, $msg);
}
