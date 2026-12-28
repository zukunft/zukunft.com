<?php

/*

    web/verb/verb.php - the display extension of the api verb object
    -----------------

    $vrb is the suggested var name

    The main sections of this object are
    - object vars:       the variables of this word object
    - set and get:       to capsule the vars from unexpected changes
    - api:               set the object vars based on the api json message and create a json for the backend
    - cast:              create related frontend objects e.g. the phrase of a triple
    - base:              html code for the single object vars
    - buttons:           html code for the buttons e.g. to add, edit, del, link or unlink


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

namespace Zukunft\ZukunftCom\main\php\web\verb;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::PHRASE . 'term.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::WORD . 'triple_list.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'view_types.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class verb extends sandbox_named
{

    /*
     * const
     */

    // curl views
    const string VIEW_ADD = views::VERB_ADD;
    const string VIEW_EDIT = views::VERB_EDIT;
    const string VIEW_DEL = views::VERB_DEL;

    // curl message id
    const msg_id MSG_ADD = msg_id::VERB_ADD;
    const msg_id MSG_EDIT = msg_id::VERB_EDIT;
    const msg_id MSG_DEL = msg_id::VERB_DEL;


    /*
     * object vars
     */

    // this id text is unique for all code links and is used for system im- and export
    public ?string $code_id = null;
    public ?string $plural = null;
    public ?string $reverse = null;
    public ?string $rev_plural = null;
    // short name of the verb for the use in formulas
    // because there both sides are combined
    public ?string $frm_name = null;
    public float $impact = 0.0;
    // the triples that use this verb, filled only if the verb has been loaded for its page
    // (see load_by_id_with_related), otherwise null
    public ?triple_list $trp_lst = null;


    /*
     * construct and map
     */

    /**
     * set the vars of this verb frontend object bases on the url array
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
            // the code id is not set by the url and cannot be changed by the frontend
            if (array_key_exists(url_var::PLURAL, $url_array)) {
                $this->plural = $url_array[url_var::PLURAL];
            } else {
                $this->plural = null;
            }
            if (array_key_exists(url_var::REVERSE, $url_array)) {
                $this->reverse = $url_array[url_var::REVERSE];
            } else {
                $this->reverse = null;
            }
            if (array_key_exists(url_var::REVERSE_PLURAL, $url_array)) {
                $this->rev_plural = $url_array[url_var::REVERSE_PLURAL];
            } else {
                $this->rev_plural = null;
            }
            if (array_key_exists(url_var::NAME_IN_FORMULA, $url_array)) {
                if ($url_array[url_var::NAME_IN_FORMULA] != null) {
                    $this->frm_name = $url_array[url_var::NAME_IN_FORMULA];
                }
            }
            if (array_key_exists(url_var::IMPACT, $url_array)) {
                if ($url_array[url_var::IMPACT] != null) {
                    $this->impact = $url_array[url_var::IMPACT];
                }
            }
        }
        return $msg;
    }


    /*
     * set and get
     */

    function set_code_id(string $code_id): void
    {
        $this->code_id = $code_id;
    }

    function get_code_id(): ?string
    {
        return $this->code_id;
    }

    /**
     * the verb itself is a type
     * this function is only used as an interface mapping for the term
     * @return int|null
     */
    function type_id(user_message $msg): ?int
    {
        return $this->id;
    }

    function get_plural(): ?string
    {
        return $this->plural;
    }

    function reverse(): ?string
    {
        return $this->reverse;
    }

    function plural_reverse(): ?string
    {
        return $this->rev_plural;
    }

    function formula_name(): ?string
    {
        return $this->frm_name;
    }

    function impact(): float
    {
        return $this->impact;
    }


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
        if (array_key_exists(json_fields::CODE_ID, $json_array)) {
            $this->set_code_id($json_array[json_fields::CODE_ID]);
        } else {
            $this->set_code_id('');
        }
        if (array_key_exists(json_fields::IMPACT, $json_array)) {
            if ($json_array[json_fields::IMPACT] != null) {
                $this->impact = $json_array[json_fields::IMPACT];
            } else {
                $this->impact = 0.0;
            }
        } else {
            $this->impact = 0.0;
        }
        if (array_key_exists(json_fields::PLURAL, $json_array)) {
            $this->plural = $json_array[json_fields::PLURAL];
        } else {
            $this->plural = '';
        }
        if (array_key_exists(json_fields::REVERSE, $json_array)) {
            $this->reverse = $json_array[json_fields::REVERSE];
        } else {
            $this->reverse = '';
        }
        if (array_key_exists(json_fields::REV_PLURAL, $json_array)) {
            $this->rev_plural = $json_array[json_fields::REV_PLURAL];
        } else {
            $this->rev_plural = '';
        }
        if (array_key_exists(json_fields::NAME_IN_FORMULA, $json_array)) {
            $this->frm_name = $json_array[json_fields::NAME_IN_FORMULA];
        } else {
            $this->frm_name = '';
        }
        // only the verb page asks for the triples, so a missing list is not an empty list
        if (is_array($json_array[json_fields::TRIPLES] ?? null)) {
            $trp_lst = new triple_list();
            $trp_lst->api_mapper($json_array[json_fields::TRIPLES]);
            $this->trp_lst = $trp_lst;
        } else {
            $this->trp_lst = null;
        }
        return $msg->is_ok();
    }

    /**
     * load the verb by id AND ask the backend to include the triples that use this verb, which
     * the 'verb triples' component of the verb default page shows
     *
     * the api handler sets api_types::INCL_RELATED and verb::api_json_array() emits the triples
     * that the api_mapper above picks up into trp_lst
     *
     * @param int|string $id the verb id to load
     * @param int $usr_id the id of the session user to load the verb for, 0 for the default
     * @return bool true on a successful load (mirrors load_by_id)
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [url_var::INCL_RELATED => url_var::TRUE], $usr_id);
    }

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::CODE_ID] = $this->get_code_id();
        $vars[json_fields::PLURAL] = $this->plural;
        $vars[json_fields::REVERSE] = $this->reverse;
        $vars[json_fields::REV_PLURAL] = $this->rev_plural;
        $vars[json_fields::NAME_IN_FORMULA] = $this->frm_name;
        return $vars;
    }


    /*
     * cast
     */

    function term(): term
    {
        $trm = new term();
        $trm->set_obj($this);
        return $trm;
    }


    /*
     * base
     */

    /**
     * display the verb with a link to the main page for the verb
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style the CSS style that should be used
     * @param int|string $msk_id database id or code id of the view that should be shown
     * @returns string the html code
     */
    function name_link(
        array  $url_arr = [],
        string $style = '',
        int|string $msk_id = views::VERB,
        string $base_url = ''
    ): string
    {
        return parent::name_link($url_arr, $style, $msk_id, $base_url);
    }


    /*
     * select
     */

    /**
     * create the HTML code to select a view usable for a source
     * @param string $form the name of the html form
     * @param view_list $msk_lst with all suggested views
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function view_selector(
        string       $form,
        view_list    $msk_lst,
        user_message $msg,
        string       $name = url_var::VIEW,
        msg_id       $msg_id = msg_id::FORM_SELECT_VIEW
    ): string
    {
        $view_id = $this->view_id();
        if ($view_id == null) {
            $view_id = $msk_lst->default_id($this);
        }
        $msk_lst = $msk_lst->only_type(view_types::VERB, $msg);
        return $msk_lst->selector($form, $view_id, $name, $msg_id);
    }


    /*
     * deprecate
     */

    // show the html form to add or edit a new verb
    /**
     * @param array $url_arr the url vars of the calling page for the back link
     */
    function dsp_edit(array $url_arr = []): string
    {
        $html = new html_base();
        log_debug('verb->dsp_edit ' . $this->dsp_id());
        $result = '';

        if ($this->id() <= 0) {
            $script = "verb_add";
            $result .= $html->dsp_text_h2('Add verb (word link type)');
        } else {
            $script = "verb_edit";
            $result .= $html->dsp_text_h2('Change verb (word link type)');
        }
        $result .= $html->dsp_form_start($script);
        $result .= $html->dsp_tbl_start_half();
        $result .= '  <tr>';
        $result .= '    <td>';
        $result .= '      verb name:';
        $result .= '    </td>';
        $result .= '    <td>';
        $result .= '      <input type="' . html_base::INPUT_TEXT . '" name="name" value="' . htmlspecialchars($this->name, ENT_QUOTES) . '">';
        $result .= '    </td>';
        $result .= '  </tr>';
        $result .= '  <tr>';
        $result .= '    <td>';
        $result .= '      verb plural:';
        $result .= '    </td>';
        $result .= '    <td>';
        $result .= '      <input type="' . html_base::INPUT_TEXT . '" name="plural" value="' . htmlspecialchars($this->get_plural(), ENT_QUOTES) . '">';
        $result .= '    </td>';
        $result .= '  </tr>';
        $result .= '  <tr>';
        $result .= '    <td>';
        $result .= '      reverse:';
        $result .= '    </td>';
        $result .= '    <td>';
        $result .= '      <input type="' . html_base::INPUT_TEXT . '" name="reverse" value="' . htmlspecialchars($this->reverse, ENT_QUOTES) . '">';
        $result .= '    </td>';
        $result .= '  </tr>';
        $result .= '  <tr>';
        $result .= '    <td>';
        $result .= '      plural_reverse:';
        $result .= '    </td>';
        $result .= '    <td>';
        $result .= '      <input type="' . html_base::INPUT_TEXT . '" name="plural_reverse" value="' . htmlspecialchars($this->rev_plural, ENT_QUOTES) . '">';
        $result .= '    </td>';
        $result .= '  </tr>';
        // the calling page travels with the form as the '9'-prefixed hidden fields
        foreach (html_base::back_url_array($url_arr) as $key => $val) {
            $result .= '  <input type="' . html_base::INPUT_HIDDEN . '" name="' . htmlspecialchars((string)$key, ENT_QUOTES) . '" value="' . htmlspecialchars((string)$val, ENT_QUOTES) . '">';
        }
        $result .= '  <input type="' . html_base::INPUT_HIDDEN . '" name="confirm" value="1">';
        $result .= $html->dsp_tbl_end();
        $result .= $html->dsp_form_end('', $url_arr);

        log_debug('verb->dsp_edit ... done');
        return $result;
    }

}
