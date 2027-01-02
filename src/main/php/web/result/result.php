<?php

/*

    web/result/result.php - the display extension of the api result object
    ---------------------

    $res is the suggested var name

    to create the HTML code to display a formula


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

namespace Zukunft\ZukunftCom\main\php\web\result;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::FIGURE . 'figure.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::GROUP . 'group.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\figure\figure;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;


class result extends sandbox_value
{

    /*
     * const
     */

    // put before the group id in the html id of a result (see sandbox_value::html_id)
    const string HTML_ID_PREFIX = 'res-';
    // the grey superscript behind the number of a result whose input has been deleted (outdated_mark)
    const string OUTDATED_MARK = '!';

    // curl views
    const string VIEW_EDIT = views::RESULT_EDIT;
    const string VIEW_DEL = views::RESULT_DEL;

    // curl message id
    const msg_id MSG_EDIT = msg_id::RESULT_EDIT;
    const msg_id MSG_DEL = msg_id::RESULT_DEL;


    /*
     * object vars
     */

    // the phrase group used that selected the numbers to calculate this result
    public ?group $src_grp = null;

    // the formula object used to calculate this result
    public ?formula $frm = null;

    // the values, formulas and results used for the calculation, filled only if the result has
    // been loaded for its page (see load_by_id_with_related), otherwise null
    public ?value_list $values_used = null;
    public ?formula_list $formulas_used = null;
    public ?result_list $results_used = null;
    // the right side of the formula as operator texts and the figures used, only for the result page
    public ?array $expression_parts = null;
    // the formula expression with the numbers used and with the term names, set by the table that has repeated the calculation (see ui_list::check_results)
    public string $expression_numbers = '';
    // true if the number is from before an input has been deleted, so it cannot be calculated again
    public bool $outdated = false;


    /*
     * set and get
     */

    /**
     * set the vars of this result bases on the api json array
     * public because it is reused e.g. by the phrase group display object
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        // the backend sends the flag only for an outdated result
        $this->outdated = (bool)($json_array[json_fields::OUTDATED] ?? false);

        if (array_key_exists(json_fields::FORMULA, $json_array)) {
            // the nested formula with the name is sent for a page request,
            // so the result default page can link the formula that calculated the result
            $frm = new formula();
            $frm->api_mapper($json_array[json_fields::FORMULA], $msg);
            $this->frm = $frm;
        } elseif (array_key_exists(json_fields::FORMULA_ID, $json_array)) {
            $frm = new formula();
            $frm->set_id($json_array[json_fields::FORMULA_ID]);
            $this->frm = $frm;
        }

        // the phrases of the values used, so that the page can repeat the calculation (formula_calc)
        if (array_key_exists(json_fields::CONTEXT, $json_array)) {
            $grp = new group();
            $grp->api_mapper($json_array[json_fields::CONTEXT], $msg);
            $this->src_grp = $grp;
        }

        // only the result page asks for the values, formulas and results used for the calculation,
        // so a missing list is not an empty list (see value::api_mapper for the same pattern)
        if (is_array($json_array[json_fields::VALUES] ?? null)) {
            $val_lst = new value_list();
            $val_lst->api_mapper($json_array[json_fields::VALUES]);
            $this->values_used = $val_lst;
        } else {
            $this->values_used = null;
        }
        if (is_array($json_array[json_fields::FORMULAS] ?? null)) {
            $frm_lst = new formula_list();
            $frm_lst->api_mapper($json_array[json_fields::FORMULAS]);
            $this->formulas_used = $frm_lst;
        } else {
            $this->formulas_used = null;
        }
        if (is_array($json_array[json_fields::RESULTS] ?? null)) {
            $res_lst = new result_list();
            $res_lst->api_mapper($json_array[json_fields::RESULTS]);
            $this->results_used = $res_lst;
        } else {
            $this->results_used = null;
        }
        if (is_array($json_array[json_fields::EXPRESSION_PARTS] ?? null)) {
            $this->expression_parts = $this->expression_parts_mapper($json_array[json_fields::EXPRESSION_PARTS], $msg);
        } else {
            $this->expression_parts = null;
        }

        /* TODO Prio 2 add all result fields that are not part of the sandbox value object
        if (array_key_exists(json_fields::USER_TEXT, $json_array)) {
            $this->set_usr_text($json_array[json_fields::USER_TEXT]);
        } else {
            $this->set_usr_text(null);
        }
        */
        return $msg->is_ok();
    }

    /**
     * set the phrases and the context of this result that a list answer names only once
     * @param array $phr_of_fld the phrase objects by json field e.g. json_fields::CONTEXT, which are shared with other results
     * @return void
     */
    function set_phrases_of_fields(array $phr_of_fld): void
    {
        parent::set_phrases_of_fields($phr_of_fld);
        if (array_key_exists(json_fields::CONTEXT, $phr_of_fld) and $this->src_grp != null) {
            $this->src_grp->set_lst($phr_of_fld[json_fields::CONTEXT]);
        }
    }

    /**
     * @param array $parts_json the api json of the formula parts: a text or a figure each
     * @param user_message $msg to report a figure that cannot be mapped
     * @return array the operator texts as string and the numbers used as figure in the formula order
     */
    private function expression_parts_mapper(array $parts_json, user_message $msg): array
    {
        $parts = [];
        foreach ($parts_json as $part_json) {
            if (array_key_exists(json_fields::OBJECT_CLASS, $part_json)) {
                $fig = new figure();
                $fig->api_mapper($part_json, $msg);
                // a class other than value or result is reported by the figure mapper and left
                // out here, because only a number can be shown and linked (no php fatal)
                if ($fig->obj() instanceof sandbox_value) {
                    $parts[] = $fig;
                }
            } else {
                $parts[] = $part_json[json_fields::TEXT] ?? '';
            }
        }
        return $parts;
    }

    function formula_id(): ?int
    {
        return $this->frm?->id;
    }

    /**
     * to select the results of a formula e.g. for the list of results on the formula page
     * @param formula $frm the formula that may have calculated this result
     * @return bool true if the given formula has calculated this result
     */
    function calculated_by_formula(formula $frm): bool
    {
        return ($this->formula_id() != null and $this->formula_id() == $frm->id());
    }

    /**
     * load the result by id AND ask the backend to include the names of the result phrases
     * and of the formula that calculated the result, which the result default page shows as
     * links (see the incl_related emit of the backend cfg/result/result::api_json_array)
     *
     * @param int|string $id the group id of the result to load
     * @param int $usr_id the id of the session user to load the object for, 0 for the default
     * @return bool true on a successful load (mirrors load_by_id)
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [url_var::INCL_RELATED => url_var::TRUE], $usr_id);
    }


    /*
     * display
     */

    /**
     * @param phrase_list|null $phr_lst_header list of phrases that are shown already in the context e.g. the table header and that should not be shown again
     * @returns string the html code to display the phrase group with reference links
     */
    function display(?phrase_list $phr_lst_header = null): string
    {
        return $this->grp->name_tip($phr_lst_header);
    }

    /**
     * @return string interface function to align the value with the other sandbox objects
     */
    function name(): string|null
    {
        return $this->grp->name();
    }

    /**
     * @return string the phrase names in alphabetic order followed by the formula name, because
     *                two results of different formulas can have the same phrases
     */
    function name_key(): string
    {
        return parent::name_key() . ' ' . ($this->frm?->name() ?? '');
    }

    /**
     * a result is shown by its own page, which names the formula that has calculated it
     * @return string the code id of the default page of a result
     */
    protected function default_view_code_id(): string
    {
        return views::RESULT;
    }

    /**
     * the formula expression with the numbers used, below it with the term names (see
     * formula_calc::expression_with_numbers) and the hint that the link shows the details on the page of the result
     *
     * @return string the tooltip of the link to the result, empty if the calculation is not known
     */
    protected function link_title(): string
    {
        $result = '';
        if ($this->expression_numbers != '') {
            $result = $this->expression_numbers . "\n" . msg_id::RESULT_TOOLTIP_DETAILS->text();
        }
        return $result;
    }

    /**
     * the quality marks of the number and behind them the outdated mark, so that a table cell shows that the number
     * cannot be calculated again
     *
     * @return string the html code of the marks, empty if the result has none
     */
    function quality_mark(): string
    {
        return parent::quality_mark() . $this->outdated_mark();
    }

    /**
     * @return string the html code of the grey "!" with the explanation as the tooltip, empty for a current result
     */
    function outdated_mark(): string
    {
        $result = '';
        if ($this->outdated) {
            $html = new html_base();
            $result = $html->sup($html->span(self::OUTDATED_MARK, styles::STYLE_GREY, msg_id::RESULT_OUTDATED->text()));
        }
        return $result;
    }

    /**
     * @return string interface function to align the value with the other sandbox objects
     */
    function get_description(): string
    {
        return $this->grp->get_description();
    }

    /**
     * @param phrase_list|null $phr_lst_header list of phrases that are shown already in the context e.g. the table header and that should not be shown again
     * @returns string the html code to display the phrase group with reference links
     */
    function display_linked(?phrase_list $phr_lst_header = null): string
    {
        return $this->grp->name_link_list($phr_lst_header);
    }

    /**
     * the right side of the formula with each number used linked to its value or result page,
     * e.g. "5*60" with the 5 linked to the minutes; empty if the numbers used are not known
     *
     * @param user_message $msg to report a problem while formatting a number
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code of the formula with the linked numbers
     */
    function expression_figures_link(user_message $msg, array $url_arr = []): string
    {
        $html = new html_base();
        $result = '';
        foreach ($this->expression_parts ?? [] as $part) {
            if ($part instanceof figure) {
                // value_edit() returns the safe html of the linked number
                $result .= $part->obj()->value_edit($msg, $url_arr);
            } else {
                $result .= $html->esc($part);
            }
        }
        return $result;
    }

    /**
     * @return string the latex of the formula that has calculated this result with a link per term
     */
    function expression_latex_link(): string
    {
        return $this->frm?->expression_latex_link() ?? '';
    }

    /**
     * create the HTML code to select a formula
     * @param string $form the name of the html form
     * @param formula_list $frm_lst with the suggested formulas
     * @param string $name the unique html field name for the selection of the formula
     * @return string the html code to select a formula
     */
    public function formula_selector(
        string       $form,
        formula_list $frm_lst,
        string       $name = url_var::FORMULA
    ): string
    {
        $frm_id = $this->formula_id();
        if ($frm_id == null) {
            $frm_id = $frm_lst->default_id($this);
        }
        return $frm_lst->selector($form, $frm_id, $name, msg_id::FORM_SELECT_VIEW);
    }



    /*
     * cast
     */

    /**
     * @returns figure the figure display object base on this value object
     */
    function figure(): figure
    {
        $fig = new figure();
        $fig->set_obj($this);
        return $fig;
    }


    /*
     * interface
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        if ($this->frm != null) {
            $vars[json_fields::FORMULA_ID] = $this->frm->id();
        }
        //$vars[json_fields::PHRASES] = $this->grp()->phr_lst()->api_array($typ_lst, $msg);
        $vars[json_fields::NUMBER] = $this->number();
        return array_filter($vars, fn($value) => !is_null($value) && $value !== '');
    }


    /*
     * buttons
     */

    /**
     * overwrite because results should not be added via the user interface by the user
     * @param array $url_arr the previous url with the back part
     * @param string $base_url to set an absolut html path for urls
     * @return string an empty string
     */
    function btn_add(array $url_arr = [], string $base_url = ''): string
    {
        return '';
    }

}
