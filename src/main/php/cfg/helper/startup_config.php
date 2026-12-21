<?php

/*

    model/helper/startup_config.php - the configuration of the start page read directly from the database
    -------------------------------

    $cfg_sta is the suggested var name

    the texts and the pinned views of the start page as an array in the form of config.yaml below "startup", so that
    the pages are built the same way from the database (bin/pinned_pages.php) and from config.yaml (the unit tests)

    always the standard value, which every visitor gets, without the config cache and without the api, because the
    static pages are written rarely and always need the value that has just been changed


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

class startup_config
{

    // the config.yaml keys of one pinned view, of which the texts are repeated below each language
    const array PIN_FIELDS = [
        words::LANGUAGES,
        words::URL,
        triples::VIEW_NAME,
        triples::PHRASE_NAME,
        words::NAME,
        words::TOOLTIP,
        words::DESCRIPTION,
    ];


    /*
     * load
     */

    /**
     * @param user_message $msg to report a view or a phrase of a pinned view that a visitor cannot open
     * @return array the part "startup" of the configuration of this pod in the form of config.yaml, where each pinned
     *               view without url has also the ids of its view and phrase, [] if the pod has no such configuration
     */
    function load(user_message $msg): array
    {
        $val_lst = $this->load_standard_values($msg);
        $result = $this->startup_of($val_lst);
        $pin_lst = $result[triples::PINNED_VIEWS] ?? [];
        foreach ($pin_lst as $url_name => $pin) {
            $ids = $this->load_ids($pin, $msg);
            $result[triples::PINNED_VIEWS][$url_name] = $pin + $ids;
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the database
     * @return array the values below startup with their phrases and the standard value
     */
    private function load_standard_values(user_message $msg): array
    {
        $usr = user::system();
        $val_lst = new value_list($usr);
        // by the phrase of the complete config, because load_by_phr reads the texts only if the phrase has also numbers
        $phr = new phrase($usr);
        $phr->load_by_name(triples::SYSTEM_CONFIG, $msg);
        if ($phr->id() != 0) {
            $val_lst->load_by_phr($phr, $msg);
            $val_lst->load_phrases($msg);
        }
        $result = [];
        foreach ($val_lst->lst() as $val) {
            if (array_diff(triples::CONFIG_STARTUP_PATH, $val->phr_names()) == []) {
                // the list has the values of the system user, who may have an own overwrite
                $std = $val->clone_all();
                $std->reset();
                $std->load_standard($val->id(), $msg);
                if (!$std->is_excluded()) {
                    $val->set_value($std->get_value());
                    $result[] = $val;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $pin a pinned view in the form of config.yaml
     * @param user_message $msg to report a view or a phrase that the pod does not have or that a visitor may not read
     * @return array the ids of the view and the phrase from which the url is created, [] if the url is given or if the
     *               pinned view has no target
     */
    private function load_ids(array $pin, user_message $msg): array
    {
        $result = [];
        $url = $pin[words::URL] ?? '';
        $msk_name = $pin[triples::VIEW_NAME] ?? '';
        if ($url == '' and $msk_name != '') {
            $msk = new view(user::system());
            $msk->load_by_name($msk_name, $msg);
            if ($msk->id() == 0 or !$msk->is_readable_by(null)) {
                $msg->add(msg_id::VIEW_NAME_NOT_FOUND, [msg_id::VAR_NAME => $msk_name]);
            }
            $result[json_fields::VIEW_ID] = $msk->id();
            $phr_name = $pin[triples::PHRASE_NAME] ?? '';
            if ($phr_name != '') {
                $phr = new phrase(user::system());
                $phr->load_by_name($phr_name, $msg);
                if ($phr->id() == 0 or !$phr->is_readable_by(null)) {
                    $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => $phr_name]);
                }
                $result[json_fields::PHRASE_ID] = $phr->id();
            }
        }
        return $result;
    }


    /*
     * convert
     */

    /**
     * @param array $val_lst the values below startup with their phrases, in any order
     * @return array the values in the form of config.yaml below "startup" e.g.
     *               ["welcome text" => ["sys-conf-value" => "Welcome …"], "pinned views" => ["pv" => ["name" => "PV …"]]]
     */
    function startup_of(array $val_lst): array
    {
        $result = [];
        $pin_lst = [];
        $pin_order = [];
        foreach ($val_lst as $val) {
            $text = (string)$val->get_value();
            $keys = array_values(array_diff($val->phr_names(), triples::CONFIG_STARTUP_PATH));
            $pin_path = $this->pin_path($keys);
            if ($pin_path != []) {
                [$url_name, $lan, $field] = $pin_path;
                if ($lan == '') {
                    $pin_lst[$url_name][$field] = $text;
                } else {
                    $pin_lst[$url_name][$lan][$field] = $text;
                }
                $pin_order[$url_name] = $this->phrase_id($val, $url_name);
            } elseif (count($keys) == 1) {
                $result[$keys[0]][words::SYS_CONF_VALUE] = $text;
            } else {
                // e.g. a pinned view with an unknown field, which the pages cannot show
                log_warning('the start page has no place for the config value ' . $val->dsp_id());
            }
        }
        // the import creates the words of the url names in the order of config.yaml, which is the order of the links
        uksort($pin_lst, fn(string $a, string $b) => $pin_order[$a] <=> $pin_order[$b]);
        if ($pin_lst != []) {
            $result[triples::PINNED_VIEWS] = $pin_lst;
        }
        return $result;
    }

    /**
     * @param array $keys the phrase names of a value below startup in any order e.g. ["de", "pv", "pinned views", "name"]
     * @return array the url name, the language, which is empty for the default language, and the field of the pinned
     *               view e.g. ["pv", "de", "name"], [] if the value is no field of a pinned view
     */
    function pin_path(array $keys): array
    {
        $result = [];
        $fields = array_intersect($keys, self::PIN_FIELDS);
        $lan_lst = array_intersect($keys, languages::MENU_LANGUAGES);
        $url_names = array_diff($keys, [triples::PINNED_VIEWS], $fields, $lan_lst);
        $is_pin = in_array(triples::PINNED_VIEWS, $keys, true);
        if ($is_pin and count($fields) == 1 and count($lan_lst) <= 1 and count($url_names) == 1) {
            $result = [(string)reset($url_names), (string)reset($lan_lst), (string)reset($fields)];
        }
        return $result;
    }

    /**
     * @param value_base $val a value of a pinned view with its phrases
     * @param string $name the name of one of the phrases e.g. "pv"
     * @return int the id of the phrase
     */
    private function phrase_id(value_base $val, string $name): int
    {
        $result = 0;
        foreach ($val->phrase_list()->lst() as $phr) {
            if ($phr->name() == $name) {
                $result = $phr->id();
            }
        }
        return $result;
    }

}
