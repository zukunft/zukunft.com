<?php

/*

  api/word/index.php - the word API controller: send a word to the frontend
  ------------------
  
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

include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::MODEL_REF . 'ref_link_wikipedia.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_link_wikipedia;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\url_var;

// init api app and open database
$app = new application();
$msg = new user_message(); // for api
$db_con = $app->start_api("word", $msg);

if ($db_con->is_open()) {

    // load the session user parameters
    $usr = new user;
    $msg->add_message_text($usr->get($msg));
    // store the requesting user on the single message of this request as early as possible,
    // so every function below reads the requesting user from $msg->usr
    // (docs/llm/state-and-messages.md)
    $msg->usr = $usr;

    $ctrl = new controller();
    $result = ''; // reset the json message string

    // read the http method and request body of a real web request; array_key_exists (not in_array)
    // because REQUEST_METHOD is a $_SERVER *key*, so the previous in_array (which searched the values)
    // was always false and every request silently fell through to the GET debug branch, disabling all
    // writes. the else branch stays the cli / test default where $_SERVER has no REQUEST_METHOD
    if (array_key_exists(rest_ctrl::REQUEST_METHOD, $_SERVER)) {
        $method = $_SERVER[rest_ctrl::REQUEST_METHOD];
        $uri = $_SERVER[rest_ctrl::REQUEST_URI] ?? '';
        // only a write (post/put/delete) carries a json body; a GET has none, so reading php://input
        // for a GET would be pointless (and used to be unreachable while the method detection was broken)
        if ($method !== rest_ctrl::GET) {
            $json_body = $ctrl->request_json();
        } else {
            $json_body = [];
        }
    } else {
        // cli / test default (no REQUEST_METHOD in $_SERVER)
        $method = rest_ctrl::GET;
        $json_body = [];
        $uri = '/api/word';
        //$method = rest_ctrl::POST;
        //$json_body = json_decode('{"id":0,"share":3,"protection":2,"name":"System Test Word","description":"Mathematics is an area of knowledge that includes the topics of numbers and formulas","type_id":7,"code_id":"mathematics","plural":"mathematics"}', true);
        //$uri = '/api/word/';
        //$method = rest_ctrl::PUT;
        //$json_body = json_decode('{"id":1295,"share":3,"protection":2,"name":"System Test Word","description":"Mathematics Updated Description"}', true);
        //$uri = '/api/word/1298';
        //$method = rest_ctrl::DELETE;
        //$json_body = [];
        //$uri = '/api/word/1298';
    }

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($usr->id > 0) {

        // the session user may differ from the data user e.g. an admin wants to see the data
        // of a user or the own html frontend requests the data for the browsing user whose
        // session it has validated itself; the data user is included in the request in
        // url_var::USER and honored for a server-to-server call of this pod, so that e.g.
        // a description changed by the browsing user is shown in the word and edit views
        $load_usr = $usr->data_user($_GET[url_var::USER] ?? 0, $msg, server_guard::from_own_frontend());

        $wrd = new word($load_usr);

        if ($method === rest_ctrl::GET) {
            // get the parameters
            $wrd_id = $_GET[url_var::ID] ?? 0;
            $wrd_name = $_GET[url_var::NAME] ?? '';
            // INCL_RELATED is opt-in via the ?incl_related=1 url param so the default
            // single-word fetch stays cheap (no extra triple_list query); callers that
            // need the related phrases (e.g. the default word view) add the flag
            $typ_lst = api_type_list::from_url_array($_GET, [api_types::HEADER]);

            if ($wrd_id > 0) {
                $wrd->load_by_id($wrd_id, $msg);
                if ($wrd->is_readable_by($load_usr)) {
                    // the refresh icon of a wikipedia reference asks for the description of the wikipedia page
                    new ref_link_wikipedia()->refresh_from_url($wrd, $_GET, $msg);
                    // a failed refresh is answered with its message only (see controller::get_json)
                    if ($msg->is_ok()) {
                        $result = $wrd->api_json($typ_lst, $msg, $load_usr);
                    }
                } else {
                    $msg->add_message_text('word id or name is missing');
                }
            } elseif ($wrd_name != '') {
                $wrd->load_by_name($wrd_name, $msg);
                // the add word button of a search asks for the suggestions of a word that does not exist yet
                new ref_link_wikipedia()->suggest_from_url($wrd, $wrd_name, $_GET, $msg);
                if ($wrd->is_readable_by($load_usr)) {
                    $result = $wrd->api_json($typ_lst, $msg, $load_usr);
                } else {
                    $msg->add_message_text('word id or name is missing');
                }
            } else {
                $msg->add_message_text('word id or name is missing');
            }

            // return either the api json to fill the frontend object
            // or the message why the api json could not be created
            $ctrl->get_json($result, $msg);
        } elseif ($method === rest_ctrl::POST) {
            $ctrl->post_json($json_body, $wrd, $msg);
        } elseif ($method === rest_ctrl::PUT) {
            $path = parse_url($uri, PHP_URL_PATH);
            $last_seg = is_string($path) ? basename($path) : '';
            $path_id = ctype_digit($last_seg) ? (int)$last_seg : (int)($_GET[url_var::ID] ?? 0);
            $ctrl->put_json($path_id, $json_body, $wrd, $msg);
        } elseif ($method === rest_ctrl::DELETE) {
            $path = parse_url($uri, PHP_URL_PATH);
            $last_seg = is_string($path) ? basename($path) : '';
            $path_id = ctype_digit($last_seg) ? (int)$last_seg : (int)($_GET[url_var::ID] ?? 0);
            $ctrl->delete($path_id, $wrd, $msg);
        }

    } else {
        $ctrl->not_permitted($msg);
    }

    $app->end_api($db_con, $msg);
}