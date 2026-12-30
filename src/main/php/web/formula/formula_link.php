<?php

/*

    web/formula/formula_link.php - create HTML code to display a formula link
    ----------------------------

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

namespace Zukunft\ZukunftCom\main\php\web\formula;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::SANDBOX . 'sandbox_link.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class formula_link extends sandbox_link
{

    /*
     * const
     */

    // crud views
    const string VIEW_ADD = views::FORMULA_LINK_ADD;
    const string VIEW_EDIT = views::FORMULA_LINK_EDIT;
    const string VIEW_DEL = views::FORMULA_LINK_DEL;

    // crud message id
    const msg_id MSG_ADD = msg_id::FORMULA_LINK_ADD;
    const msg_id MSG_EDIT = msg_id::FORMULA_LINK_EDIT;
    const msg_id MSG_DEL = msg_id::FORMULA_LINK_DEL;


    /*
     * object vars
     */

    // database fields additional to the user sandbox_link fields
    public ?int $order_nbr = null;    // to set the priority of the formula links
    // why the formula applies to the phrase e.g. which time period the increase is for
    public ?string $description = null;


    /**
     * TODO Prio 1 review and add else error message
     * return the html code to display the link name
     * @return string|null the generated link name or an empty string e.g. for a new link of an add form
     */
    function name(): string|null
    {
        $result = '';
        // a new formula link of an add form has no linked objects or names yet,
        // which is a normal state and not an error
        if ($this->formula() != null and $this->phrase() != null) {
            if ($this->formula()->name() <> null and $this->phrase()->name() <> null) {
                $result .= '"' . $this->phrase()->name() . '" in "'; // e.g. "minute" in
                $result .= $this->formula()->name() . '"';     // e.g. "scale minute to sec"
            }
        }
        return $result;
    }

    /**
     * TODO Prio 1 review and add else error message
     * return the html code to display the link name with the hyperlink to the link
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the linked names or an empty string e.g. for a new link of an add form
     */
    function name_linked(array $url_arr = []): string
    {
        $result = '';
        // a new formula link of an add form has no linked objects yet,
        // which is a normal state and not an error
        if ($this->formula() != null and $this->phrase() != null) {
            global $mtr;
            $result = $this->formula()->name_link($url_arr) . ' ' . $mtr->txt(msg_id::LOG_TO) . ' ' . $this->phrase()->name_link($url_arr);
        }
        return $result;
    }


    /*
     * construct and map
     */

    /**
     * set the vars of this word frontend object bases on the url array
     * public because it is reused e.g. by the phrase group display object
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        $map_msg = $msg->clone_reset(); // the problems of the parent mapping, merged into $msg right away
        parent::url_mapper($url_array, $map_msg, $dto);
        $msg->merge($map_msg);
        // the own fields depend on the parent mapping e.g. of the id, not on an unrelated earlier error
        if ($map_msg->is_ok()) {
            // the page url carries only the ids of the linked objects, so the names for the
            // link title come from the request cache
            if (array_key_exists(url_var::FORMULA, $url_array)
                and (is_int($url_array[url_var::FORMULA]) or is_string($url_array[url_var::FORMULA]))) {
                $frm = new formula();
                $frm->set_id($url_array[url_var::FORMULA]);
                $this->set_formula($this->named_from_cache($frm, $dto?->formula_list()));
            }
            if (array_key_exists(url_var::PHRASE, $url_array) and is_numeric($url_array[url_var::PHRASE])) {
                $phr = new phrase();
                $phr->set_id((int)$url_array[url_var::PHRASE]);
                $this->set_phrase($this->named_from_cache($phr, $dto?->phrase_list()));
            }
            if (array_key_exists(url_var::FORMULA_LINK_PRIO, $url_array)) {
                $this->order_nbr = is_numeric($url_array[url_var::FORMULA_LINK_PRIO])
                    ? (int)$url_array[url_var::FORMULA_LINK_PRIO]
                    : null;
            }
            if (array_key_exists(url_var::DESCRIPTION, $url_array)) {
                $this->description = is_string($url_array[url_var::DESCRIPTION])
                    ? $url_array[url_var::DESCRIPTION]
                    : null;
            }
        }
        return $msg;
    }

    /**
     * set the vars this formula link bases on the api json array
     * public because it is reused e.g. by the phrase group display object
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::FORMULA, $json_array) and is_array($json_array[json_fields::FORMULA])) {
            $frm = new formula();
            $frm->api_mapper($json_array[json_fields::FORMULA], $msg);
            $this->set_formula($frm);
        } elseif (array_key_exists(json_fields::FORMULA_ID, $json_array) and is_numeric($json_array[json_fields::FORMULA_ID])) {
            $frm = new formula();
            $frm->set_id((int)$json_array[json_fields::FORMULA_ID]);
            // TODO Prio 2 get from cache (or api)
            $this->set_formula($frm);
        }
        if (array_key_exists(json_fields::PHRASE, $json_array) and is_array($json_array[json_fields::PHRASE])) {
            $phr = new phrase();
            $phr->api_mapper($json_array[json_fields::PHRASE], $msg);
            $this->set_phrase($phr);
        } elseif (array_key_exists(json_fields::PHRASE_ID, $json_array) and is_numeric($json_array[json_fields::PHRASE_ID])) {
            $phr = new phrase();
            $phr->set_id((int)$json_array[json_fields::PHRASE_ID]);
            // TODO Prio 2 get from cache (or api)
            $this->set_phrase($phr);
        }
        // priority is the api name of the order_nbr db field
        if (array_key_exists(json_fields::PRIORITY, $json_array)) {
            $this->order_nbr = $json_array[json_fields::PRIORITY];
        }
        if (array_key_exists(json_fields::DESCRIPTION, $json_array)) {
            $this->description = $json_array[json_fields::DESCRIPTION];
        }
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * create an api json array for the backend based on this frontend object
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);

        $vars[json_fields::FORMULA_ID] = $this->formula()?->id();
        // an unset phrase is an empty phrase with the id 0, which the filter below would keep,
        // so a link without a phrase sends no phrase id at all
        $phr_id = $this->phrase()->id();
        $vars[json_fields::PHRASE_ID] = $phr_id == 0 ? null : $phr_id;
        // priority is the api name of the order_nbr db field
        $vars[json_fields::PRIORITY] = $this->order_nbr;
        $vars[json_fields::DESCRIPTION] = $this->description;
        return array_filter($vars, fn($value) => !is_null($value) && $value !== '');
    }


    /*
     * url
     */

    /**
     * @return array parent url array extended with the order number and the description, without empty strings
     */
    function to_url_array(user_message $msg): array
    {
        $url_array = parent::to_url_array($msg);
        $url_array[url_var::FORMULA_LINK_PRIO] = $this->order_nbr;
        $url_array[url_var::DESCRIPTION] = $this->description;
        return array_filter($url_array, fn($val) => !is_null($val) && $val !== '');
    }

    /**
     * the pending formula link in one line for the confirm page, e.g.
     * "Link formula 'increase' to phrase 'GDP'"
     *
     * the confirm page builds the link from the url, so the names are missing if the request
     * cache has neither formula nor phrase (see sandbox_link::named_from_cache) and are read
     * by id in that case, like the view name of the change preview
     *
     * @param user_message $msg to report a problem while reading the names of the linked objects
     * @param bool $test_mode true to name the link without a backend call
     * @return string the text of the pending link, empty if one of the two names is missing
     */
    function link_preview(user_message $msg, bool $test_mode = false): string
    {
        global $mtr;
        $lib = new library();

        $this->load_linked($this->formula(), $msg, $test_mode);
        $this->load_linked($this->phrase(), $msg, $test_mode);
        $frm_name = $this->formula_name() ?? '';
        $phr_name = $this->phrase_name() ?? '';
        $result = '';
        if ($frm_name != '' and $phr_name != '') {
            $text = $lib->msg_var_replace(
                $mtr->txt(msg_id::INFO_LINK_FORMULA_TO_PHRASE),
                msg_id::VAR_FORMULA_NAME, $frm_name);
            $result = $lib->msg_var_replace($text, msg_id::VAR_PHRASE_NAME, $phr_name);
        }
        return $result;
    }

    /**
     * read a linked object that the url carries only by id, so that the link can be named even if
     * the request cache does not know the formula or the phrase; this fills the complete object
     * and not only its name, like reload_objects of the backend
     *
     * @param formula|phrase|null $obj the linked object that may be known by its id only
     * @param user_message $msg to report a problem while reading the object
     * @param bool $test_mode true to keep a reproducible render, which never calls the backend
     * @return void
     */
    private function load_linked(formula|phrase|null $obj, user_message $msg, bool $test_mode): void
    {
        if ($obj != null and !$test_mode) {
            if ($obj->name() == '' and $obj->id() != 0) {
                $obj->load_by_id($obj->id(), $msg);
            }
        }
    }

    /**
     * @return array the db field names mapped to their url var for the change preview and undo links
     */
    function db_fld_to_url(): array
    {
        return [
            fields::FLD_ORDER_NBR => url_var::FORMULA_LINK_PRIO,
            fields::FLD_DESCRIPTION => url_var::DESCRIPTION,
            fields::FLD_EXCLUDED => url_var::EXCLUDED,
            fields::FLD_SHARE => url_var::SHARE,
            fields::FLD_PROTECT => url_var::PROTECTION,
        ];
    }


    /*
     * interface
     */

    function set_formula(formula $frm): void
    {
        $this->fob = $frm;
    }

    function formula(): formula|null
    {
        return $this->fob;
    }

    function set_phrase(phrase $phr): void
    {
        $this->tob = $phr;
    }

    /**
     * @return phrase the linked phrase, or an empty phrase if it is not yet set e.g. for a new
     *                link of an add form; never null, because db_object::phrase() promises a
     *                phrase to every caller (like ref::phrase)
     */
    function phrase(): phrase
    {
        return $this->tob ?? new phrase();
    }

    /**
     * @return type_object|null the formula link type object from the preloaded cache
     */
    function link_type(): ?type_object
    {
        global $ui_sys;
        $result = null;
        if ($this->predicate_id != null) {
            $result = $ui_sys->typ_lst_cache->frm_lnk_typ->get($this->predicate_id);
        }
        return $result;
    }

    /**
     * @return string the description of this formula link or an empty string if not set
     */
    function get_description(): string
    {
        return $this->description ?? '';
    }

    function formula_name(): ?string
    {
        return $this->formula()?->name();
    }

    function phrase_name(): ?string
    {
        return $this->phrase()?->name();
    }


    /*
     * select
     */

    /**
     * create the html code to select the linked formula
     * overrides db_object::formula_selector for formula_link objects
     * @param string $form the name of the html form
     * @param formula_list $frm_lst with the suggested formulas
     * @param string $name the unique html form field name
     * @return string the html code to select a formula
     */
    public function formula_selector(
        string       $form,
        formula_list $frm_lst,
        string       $name = url_var::FORMULA
    ): string
    {
        $frm_id = $this->formula()?->id();
        if ($frm_id == null) {
            $frm_id = $frm_lst->default_id($this);
        }
        return $frm_lst->selector($form, $frm_id, $name, msg_id::FORM_SELECT_FORMULA);
    }

    /**
     * create the html code to select the formula link type
     * overrides db_object::formula_link_type_selector; uses the predicate_id as current value
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the preloaded formula link types
     * @return string the html code to select the formula link type
     */
    public function formula_link_type_selector(string $form, ?type_lists $typ_lst): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        $used_id = $this->predicate_id;
        if ($used_id == null) {
            $used_id = $typ_lst->frm_lnk_typ->default_id();
        }
        return $typ_lst->frm_lnk_typ->selector($form, $used_id);
    }


    /*
     * display
     */

    /**
     * @return string that best describes this object
     */
    function display(): string
    {
        global $mtr;
        $result = $mtr->txt(msg_id::KEY_TYPE_LINK) . ' ' . $this->formula_name() . ' ' . $mtr->txt(msg_id::LOG_TO) . ' ' . $this->phrase_name();
        return $result;
    }

}
