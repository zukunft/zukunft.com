<?php

/*

    web/view/view_base.php - the main frontend view object for the link to the backend
    ----------------------

    to create the HTML code to display a view

    The main sections of this object are
    - object vars:       the variables of this view base object used to use (view_exe.php) or change a view (view.php)
    - construct and map: the mapping of a url to this object or an api json message
    - api:               set the object vars based on the api json message and create a json for the backend
    - set and get:       to capsule the vars from unexpected changes
    - load:              get an api json from the backend and
    - base:              html code for the single object vars
    - select:            html code to select parameter like the type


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

namespace Zukunft\ZukunftCom\main\php\web\view;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::COMPONENT . 'component_list.php';
include_once html_paths::EXECUTE . 'calculator.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::PHRASE . 'term_list.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox_code_id.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'component_types.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

class view_base extends sandbox_code_id
{

    /*
     * const
     */

    // curl views
    const string VIEW_ADD = views::VIEW_ADD;
    const string VIEW_EDIT = views::VIEW_EDIT;
    const string VIEW_DEL = views::VIEW_DEL;

    // curl message id
    const msg_id MSG_ADD = msg_id::VIEW_ADD;
    const msg_id MSG_EDIT = msg_id::VIEW_EDIT;
    const msg_id MSG_DEL = msg_id::VIEW_DEL;


    /*
     * object vars
     */

    // code_id is used for system views
    protected component_list $cmp_lst;

    // the terms that use this view, filled only if the view has been loaded for its page
    // (see load_by_id_with_related), otherwise null
    public ?term_list $terms_related = null;

    // objects that should be displayed (only one is supposed to be not null)
    // the word, triple or formula object that should be shown to the user
    protected ?db_object $dbo;

    // the style e.g. to define the width
    protected ?int $style_id = null;

    // the view id of the editor of this view, which the edit menu of the navbar offers
    public ?int $editor_id = null;


    /*
     * construct and map
     */

    function __construct(?string $api_json = null)
    {
        $this->code_id = null;
        $this->cmp_lst = new component_list();
        $this->dbo = null;
        $this->style_id = null;
        parent::__construct($api_json);
    }

    /**
     * set the vars of this view bases on the url array
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        parent::url_mapper($url_array, $msg, $dto);
        if (array_key_exists(url_var::STYLE, $url_array)) {
            $this->set_style_id($url_array[url_var::STYLE]);
        }
        return $msg;
    }

    /**
     * set the vars this view bases on the api json array
     * public because it is reused e.g. by the phrase group display object
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        // the root view object
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::STYLE, $json_array)) {
            $this->set_style_id($json_array[json_fields::STYLE]);
        }
        $this->editor_id = $json_array[json_fields::EDITOR_ID] ?? null;
        // set the components
        $cmp_lst = new component_list();
        if (array_key_exists(json_fields::COMPONENTS, $json_array)) {
            $cmp_lst->api_mapper($json_array[json_fields::COMPONENTS]);
        }
        // only a page request asks for the terms that use the view, and the backend leaves out
        // an empty list, so a missing list means no terms (see value::api_mapper for the pattern)
        if (is_array($json_array[json_fields::TERMS] ?? null)) {
            $trm_lst = new term_list();
            $trm_lst->api_mapper($json_array[json_fields::TERMS]);
            $this->terms_related = $trm_lst;
        } else {
            $this->terms_related = null;
        }
        // set the objects (e.g. word)
        if (array_key_exists(api::API_WORD, $json_array)) {
            $this->dbo = new word();
            $dbo_json = $json_array[api::API_WORD];
            $id = 0;
            if (array_key_exists(json_fields::ID, $json_array)) {
                $id = $dbo_json[json_fields::ID];
            }
            if ($id != 0) {
                $this->dbo->api_mapper($dbo_json, $msg);
            }
        }
        if (array_key_exists(api::API_TRIPLE, $json_array)) {
            $this->dbo = new triple();
            $dbo_json = $json_array[api::API_TRIPLE];
            $id = 0;
            if (array_key_exists(json_fields::ID, $json_array)) {
                $id = $dbo_json[json_fields::ID];
            }
            if ($id != 0) {
                $this->dbo->api_mapper($dbo_json, $msg);
            }
        }
        $this->cmp_lst = $cmp_lst;
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::STYLE] = $this->get_style_id();
        $vars[json_fields::COMPONENTS] = $this->cmp_lst->api_array($typ_lst, $msg);
        return $this->api_array_set($vars);
    }


    /*
     * set and get
     */

    function get_component_list(): component_list
    {
        return $this->cmp_lst;
    }

    /**
     * @param type_lists $typ_lst the frontend cache with the component types
     * @param user_message $msg to report a component type that cannot be found
     * @return bool true if a component of this view shows a value table e.g. the start page, so that
     *              the edit menu of the navbar offers the column and form selection of the table
     */
    function shows_value_table(type_lists $typ_lst, user_message $msg): bool
    {
        $result = false;
        foreach ($this->cmp_lst->lst() as $cmp) {
            if (in_array($cmp->type_code_id($typ_lst, $msg), component_types::TABLE_MENU_TYPES)) {
                $result = true;
            }
        }
        return $result;
    }

    function set_style_id(?int $style_id = null): void
    {
        $this->style_id = $style_id;
    }

    function get_style_id(): ?int
    {
        return $this->style_id;
    }

    function type_code_id(user_message $msg): ?string
    {
        global $ui_sys;
        $msk_typ_lst = $ui_sys->typ_lst_cache->msk_typ;
        $id = $this->type_id($msg);
        if ($id != null) {
            return $msk_typ_lst->get($this->type_id($msg))?->get_code_id();
        } else {
            return '';
        }
    }


    /*
     * load
     */

    /**
     * load the view via api
     * @param int $id
     * @return bool
     */
    function load_by_id_with(int $id, user_message $msg): bool
    {
        $data = [];
        $data[url_var::LEVELS] = 1;
        return parent::load_by_id($id, $msg, $data);
    }


    /*
     * base
     */

    /**
     * create the html code to show the component name with the link to change the component parameters
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style the CSS style that should be used
     * @param int|string $msk_id database id or code id of the view that should be shown
     * @returns string the html code
     */
    function name_link(
        array  $url_arr = [],
        string $style = '',
        int|string $msk_id = views::VIEW_EDIT,
        string $base_url = ''
    ): string
    {
        return parent::name_link($url_arr, $style, $msk_id, $base_url);
    }

    /**
     * @param db_object|type_object|combine_named|sandbox_list $dbo the object of the page
     * @param user_message $msg to report a problem of the title name
     * @param data_object|null $dto the request cache e.g. with the calculator triples of the page phrase
     * @return string the title of the page: the object name and the view name, or for the
     *                calculator the calculator label of the page phrase if it has one
     */
    function title(
        db_object|type_object|combine_named|sandbox_list $dbo,
        user_message                                     $msg,
        ?data_object                                     $dto = null
    ): string
    {
        // the object name comes first, then the view name, joined by the configured title separator
        $html = new html_base();
        $name = $dbo->name();
        // a value or a result is named by all its phrases, which is too long for a tab title
        if ($dbo instanceof sandbox_value) {
            $name = $dbo->title_name($msg);
        }
        $view_name = $this->name();
        $is_calculator = in_array($this->code_id, views::CALCULATOR_VIEWS);
        if ($is_calculator and $dto != null and ($dbo instanceof word or $dbo instanceof triple)) {
            $calc = new calculator($dbo->phrase(), $dto->phr_lst);
            $label = $this->code_id == views::SIMPLE_CALCULATOR ? $calc->simple_label($calc->simple_page()) : '';
            $view_name = $label ?: $calc->page_label() ?: $view_name;
        }
        return $html->concat_title_text($name, $view_name, $msg);
    }


    /*
     * select
     */

    /**
     * create the HTML code to select a view type
     * overrides db_object::view_type_selector so that form_view_type returns a real selector for view objects
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    public function view_type_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            $this->log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        return $this->type_selector_with_pre($typ_lst->msk_typ, $form, $this->type_id($msg));
    }

    public function style_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            $this->log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        // the style is part of db_fld_to_url, so like the type it needs the opening value as pre value
        return $this->type_selector_with_pre($typ_lst->msk_sty, $form, $this->get_style_id());
    }

    function log_err(string $msg): void
    {
        echo $msg;
    }

    function log_debug(string $msg): void
    {
        echo '';
    }


    /*
     * overwrite
     */

    function dsp_navbar(?data_object $cfg = null, array $url_arr = []): string
    {
        $msg = 'ERROR: dsp_navbar is expected to be overwritten by the child object ' . $this::class;
        log_err($msg);
        return $msg;
    }

}
