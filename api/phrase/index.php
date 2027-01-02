<?php

/*

    api/phrase/index.php - the phrase API controller: send a phrase to the frontend
    --------------------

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

include_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'api_const.php';

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::SHARED_TYPES . 'api_types.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

// init api app and open database
$app = new application();
$msg = new user_message(); // for api
$db_con = $app->start_api("phrase", $msg);

if ($db_con->is_open()) {

    // load the session user parameters store the requesting user on the single message
    $usr = new user;
    $usr->get($msg);
    $msg->usr = $usr;

    $result = ''; // reset the json message string

    // get the parameters
    $phr_id = $_GET[url_var::ID] ?? 0;
    $phr_name = $_GET[url_var::NAME] ?? '';

    $ctrl = new controller();

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($usr->id > 0) {

        $phr = new phrase($usr);
        if ($phr_id > 0) {
            $phr->load_by_id($phr_id, $msg);
        } elseif ($phr_name != '') {
            $phr->load_by_name($phr_name, $msg);
        } else {
            $msg->add_message_text('phrase id or name is missing');
        }

        // do not serialize or disclose another user's private phrase loaded by id/name (idor); neutral message
        if ($phr_id > 0 or $phr_name != '') {
            if ($phr->is_readable_by($usr)) {
                $result = $phr->api_json([api_types::HEADER], $msg, $usr);
            } else {
                $result = '';
                $msg->add_message_text('phrase id or name is missing');
            }
        }

        // add, update or delete the phrase
        $ctrl->get_json($result, $msg);

    } else {
        $ctrl->not_permitted($msg);
    }

    $app->end_api($db_con, $msg);
}