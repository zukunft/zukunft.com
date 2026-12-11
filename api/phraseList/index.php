<?php

/*

  api/phraseList/index.php - the phrase list API controller: send a list of phrases to the frontend
  ------------------------
  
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

include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_WORD . 'triple_list.php';

use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

global $sys;

// init api app and open database
$app = new application();
$msg = new user_message(); // for api
$db_con = $app->start_api("phraseList", $msg);

if ($db_con->is_open()) {

    // load the session user parameters store the requesting user on the single message
    $usr = new user;
    $usr->get($msg);
    $msg->usr = $usr;

    $result = ''; // reset the json message string

    // get the parameters
    $phr_ids = $_GET[url_var::ID_LST] ?? '';
    $phr_id = $_GET[url_var::PHRASE] ?? '';
    $phr_name = $_GET[url_var::NAME] ?? '';
    // e.g. the start view asks for the children of "global problem" by its code id, which is the same in every
    // language, while the name is the name in the language of the request
    $code_id = $_GET[url_var::CODE_ID] ?? '';
    $direction_text = $_GET[url_var::DIRECTION] ?? '';
    // one level loads the direct links only, more levels also follow the links of the phrases
    // just found; load_by_phr_levels bounds the requested number
    $levels_text = $_GET[url_var::LEVELS] ?? '';
    $levels = (int)($levels_text === '' ? 1 : $levels_text);
    $pattern = $_GET[url_var::PATTERN] ?? '';
    $vrb_id = $_GET[url_var::VERB] ?? '';

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    $cac_key = '';
    // an object also without a user, so that the cache header can read why nothing has been cached
    $cac_page = new db_cache_page();
    if ($usr->id > 0) {
        $cac_par = [
            url_var::ID_LST => $phr_ids,
            url_var::PHRASE => $phr_id,
            url_var::NAME => $phr_name,
            url_var::CODE_ID => $code_id,
            url_var::DIRECTION => $direction_text,
            url_var::LEVELS => $levels_text,
            url_var::PATTERN => $pattern,
            url_var::VERB => $vrb_id
        ];
        $cac_key = db_cache_page::api_key(phrase_list::class, $cac_par, $usr->id, $msg->lan_id);
        $cac_page = new db_cache_page();
        $result = $cac_page->json_by_key($cac_key, $msg);
    }
    // without a user the result stays empty, which is no cached answer
    $cac_hit = ($usr->id > 0 and $result !== null);
    if ($usr->id > 0 and $result === null) {
        $result = '';
        // the snap is taken before the phrases are read, so a change during the read outdates the entry
        $snap_time = new DateTime();

        $lst = new phrase_list($usr);
        // a related list is used structurally by the frontend, which reads the from, verb and to
        // of each linking triple (e.g. to find the table column definitions), so it needs the
        // phrase names; a list selected by id or by pattern only names its own entries
        $api_types = [];
        // a missing or unknown direction must not leave $dir unset, because the loads below
        // would then fail with a php error instead of returning the related phrases
        $dir = foaf_direction::BOTH;
        if ($direction_text != '') {
            try {
                $dir = foaf_direction::from($direction_text);
            } catch (ValueError $error) {
                $msg->add_message_text($error->getMessage());
            }
        }
        if ($vrb_id != '') {
            // the phrases on one side of the triples of a verb, each once, e.g. the categories that a
            // word can be defined as are the to side (up) of the "is a" triples
            $vrb = $sys->verb_by_id((int)$vrb_id);
            if ($vrb == null) {
                $msg->add(msg_id::VERB_MISSING, [
                    msg_id::VAR_TYPE => $vrb_id,
                    msg_id::VAR_NAME => $lst->dsp_id()
                ]);
            } else {
                $lst->load_by_verb($vrb, $dir, $msg);
            }
        } elseif ($phr_ids != '' and $direction_text != '') {
            // an id list with a direction asks for the phrases linked to any of the given
            // phrases, so that the frontend needs one call and not one call per phrase
            $phr_lst = new phrase_list($usr);
            $phr_lst->load_names_by_ids(new phr_ids(explode(",", $phr_ids)), $msg);
            $trp_lst = new triple_list($usr);
            $trp_lst->load_by_phr_lst($phr_lst, $msg, null, $dir);
            $lst->add_trp_lst($trp_lst);
            $api_types = [api_types::INCL_PHRASES];
        } elseif ($phr_ids != '') {
            $lst->load_names_by_ids(new phr_ids(explode(",", $phr_ids)), $msg);
            // e.g. the names of the phrases of the numbers of a table in the language of the page, because
            // api/valueList sends them in the default language
            $lst->translate($msg);
        } elseif ($phr_id != '' or $phr_name != '' or $code_id != '') {
            $phr = new phrase($usr);
            if ($phr_id != '') {
                $phr->set_id($phr_id);
            } elseif ($code_id != '') {
                // a system phrase is requested by its code id, because the frontend knows the code id from a shared
                // const e.g. "global_problem" and the code id does not depend on the language of the request
                $phr->load_by_code_id($code_id, $msg);
            } else {
                // a system phrase is requested by its name, because the frontend knows the name
                // from a shared const but not the database id e.g. "mayor column (system)"
                $phr->load_by_name($phr_name, $msg);
            }
            if ($phr->id() != 0) {
                $lst->load_by_phr_levels($phr, $msg, $dir, $levels);
                $api_types = [api_types::INCL_PHRASES];
            }
        } else {
            $lst->load_like($pattern, $msg);
        }
        // a related list is used structurally, so a triple nested in a link needs its own from
        // and to, which a list load does not fill (see phrase_list::load_linked_sides)
        if ($api_types != []) {
            $lst->load_linked_sides($msg);
        }
        // drop the phrases the requester may not read (idor); see phrase::is_readable_by
        $lst->filter_readable_by($usr);
        $result = $lst->api_json($api_types, $msg);
        $cac_page->save_json($cac_key, $result, $snap_time, $msg);
    }

    $ctrl = new controller();
    $ctrl->cache_header($cac_hit, $cac_page->not_saved);
    $ctrl->get_json($result, $msg);


    $app->end_api($db_con, $msg);
}