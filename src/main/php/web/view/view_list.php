<?php

/*

    web/view/view_list.php - a list function to create the HTML code to display a view list
    ----------------------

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

include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::REF . 'ref.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::RESULT . 'result.php';
include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SYSTEM . 'language.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::VERB . 'verb.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'CombineObject.php';
include_once html_paths::SHARED_HELPER . 'IdObject.php';
include_once html_paths::SHARED_HELPER . 'TextIdObject.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_TYPES . 'view_types.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\sandbox\ListBase;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class view_list extends ListBase
{

    /*
     * set and get
     */

    /**
     * set the vars of the view list based on the given json
     * @param array $json_array an api single object json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        return parent::api_mapper_list($json_array, new view());
    }

    function get_by_code_id(string $code_id): view|sandbox|IdObject|TextIdObject|CombineObject|null
    {
        // TODO Prio 2 use a hash list
        $result = new view();
        foreach ($this->lst() as $dsp) {
            if ($dsp->code_id == $code_id) {
                $result = $dsp;
            }
        }
        return $result;
    }


    /*
     * load
     */

    function load_by_pattern(user_message $msg, string $pattern = '%'): bool
    {
        $result = false;

        $data = array(url_var::PATTERN => $pattern);
        $rest = new rest_call();
        $json_body = $rest->api_get(view_list::class, $data, $msg);
        $this->api_mapper($json_body);
        if (!$this->is_empty()) {
            $result = true;
        }
        return $result;
    }

    /**
     * get the views that use this component from the backend
     *
     * @param int $id of the component
     * @return bool true if the load has been successful
     */
    function load_by_component_id(int $id, user_message $msg): bool
    {
        $result = false;

        $data = array(url_var::COMPONENT => $id);
        $rest = new rest_call();
        $json_body = $rest->api_get(view_base::class, $data, $msg);
        $this->api_mapper($json_body);
        if (!$this->is_empty()) {
            $result = true;
        }
        return $result;
    }


    /*
     * base
     */

    /**
     * the components used by the views of this list, each one only once and sorted by name, e.g.
     * to offer every component that the frontend cache knows in a selector (see
     * ui_list::component_add_row); the id and the name are returned instead of the objects,
     * because a component_list here would include the component renderer and so the view list
     * into itself (see the include block of component_list and component)
     *
     * @return array the name of every component of the views of this list keyed by its id
     */
    function component_names(): array
    {
        $result = [];
        foreach ($this->lst() as $msk) {
            foreach ($msk->get_component_list()->lst() as $cmp) {
                $result[$cmp->id()] = $cmp->name();
            }
        }
        natsort($result);
        return $result;
    }

    /**
     * @return array the names of the views of this list in the list order
     */
    function names(): array
    {
        $result = [];
        foreach ($this->lst() as $msk) {
            $result[] = $msk->name();
        }
        return $result;
    }

    /**
     * @return string with a list of the view names with html links
     * ex. names_linked
     */
    function name_tip(): string
    {
        $views = array();
        foreach ($this->lst() as $msk) {
            $views[] = $msk->name_tip();
        }
        return implode(', ', $views);
    }

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string with a list of the view names with html links
     * ex. names_linked
     */
    function name_link(array $url_arr = []): string
    {
        return implode(', ', $this->names_linked($url_arr));
    }

    /**
     * sort the views by name like the named lists (natural and case-insensitive), so that e.g. the
     * edit menu of the navbar does not depend on the api/db row order
     */
    function sort_by_name(): void
    {
        $sorted = $this->lst();
        usort($sorted, fn($msk_a, $msk_b) => strnatcasecmp($msk_a->name() ?? '', $msk_b->name() ?? ''));
        $this->set_lst($sorted);
    }

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @return array with a list of the view names with html links
     */
    private function names_linked(array $url_arr = []): array
    {
        // key by name and sort so the rendered order is deterministic and independent
        // of the api/db row order (see the frontend list-sorting rule)
        $views = array();
        foreach ($this->lst() as $msk) {
            $views[$msk->name()] = $msk->name_link($url_arr);
        }
        ksort($views, SORT_NATURAL);
        return array_values($views);
    }


    /*
     * info
     */

    /**
     * get the default view
     * TODO Prio 2 if a phrase can be ranked use the ranking view
     * @param sandbox $sbx the object to which the default view should be found
     * @return int the view id if no view has been selected until now
     */
    function default_id(sandbox $sbx): int
    {
        return url_var::view_id($this->default_code_id($sbx));
    }

    /**
     * @param sandbox $sbx the object to which the default view should be found
     * @return string the code id of the view if no view has been selected until now
     */
    function default_code_id(sandbox $sbx): string
    {
        return match ($sbx::class) {
            word::class => views::WORD,
            verb::class => views::VERB,
            triple::class => views::TRIPLE,
            source::class => views::SOURCE,
            ref::class => views::REF,
            language::class => views::LANGUAGE,
            value::class => views::VALUE,
            formula::class => views::FORMULA,
            result::class => views::RESULT,
            default => views::START_CODE
        };
    }


    /*
     * filter
     */

    public function ex_system(user_message $msg): view_list
    {
        return $this->ex_type(view_types::SYSTEM_TYPES, $msg);
    }

    public function ex_non_phrase(user_message $msg): view_list
    {
        return $this->ex_type(view_types::NON_PHRASE_TYPES, $msg);
    }

    /**
     * excludes the views of the given types from the list
     * @param array $typ_lst list of view_types
     * @return view_list this list excluding the views of the given types
     */
    private function ex_type(array $typ_lst, user_message $msg): view_list
    {
        $views = new view_list();
        foreach ($this->lst() as $msk) {
            $code_id = $msk->type_code_id($msg);
            if (!in_array($code_id, $typ_lst)) {
                $views->add($msk, $msg);
            }
        }
        return $views;
    }

    /**
     * get only the views of the given type from the list
     * @param string $typ the view_type to select the views
     * @return view_list with the views of the given type
     */
    function only_type(string $typ, user_message $msg): view_list
    {
        $views = new view_list();
        foreach ($this->lst() as $msk) {
            $code_id = $msk->type_code_id($msg);
            if ($code_id == $typ) {
                $views->add($msk, $msg);
            }
        }
        return $views;
    }


    /*
     * select
     */

    /**
     * add the view list default values to the selector function
     *
     * @param string $form the html form name which must be unique within the html page
     * @param int|string|null $selected the unique database id of the object that has been selected
     * @param string $name the name of this selector which must be unique within the form
     * @param msg_id $label_id the text show to the user
     * @param string $style the formatting code to adjust the formatting
     * @returns string the html code to select a word from this list
     */
    function selector(
        string          $form = '',
        int|string|null $selected = null,
        string          $name = url_var::VIEW,
        msg_id          $label_id = msg_id::FORM_SELECT_VIEW,
        string          $style = view_styles::COL_SM_4,
        string          $type = html_selector::TYPE_SELECT
    ): string
    {
        return parent::selector($form, $selected, $name, $label_id, $style, $type);
    }

}
