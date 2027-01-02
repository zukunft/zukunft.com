<?php

/*

    web/value/value_list.php - the display extension of the api value list object
    ------------------------

    to create the HTML code to display a list of values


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

namespace Zukunft\ZukunftCom\main\php\web\value;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HELPER . 'list_size.php';
include_once html_paths::HTML . 'button.php';
// TODO Prio 2 move phr_ids to shared objects
include_once html_paths::CONST . 'icons.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::GROUP . 'group.php';
include_once html_paths::GROUP . 'group_list.php';
include_once html_paths::EXECUTE . 'calculator.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::REF . 'source.php';
//include_once html_paths::RESULT . 'result_list.php';
// not included, because formula_calc and result include formula_list, which includes config, which extends this value_list
//include_once html_paths::FORMULA . 'formula_calc.php';
//include_once html_paths::RESULT . 'result.php';
// not included, because number_format includes formula_list too; ui_list includes it before any table is built
//include_once html_paths::HELPER . 'number_format.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'table_chart.php';
include_once html_paths::VALUE . 'table_model.php';
//include_once html_paths::VALUE . 'value.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::WORD . 'word_list.php';
include_once html_paths::MODEL_PHRASE . 'phr_ids.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_HELPER . 'Config.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_HELPER . 'CombineObject.php';
include_once html_paths::SHARED_HELPER . 'IdObject.php';
include_once html_paths::SHARED_HELPER . 'TextIdObject.php';
include_once html_paths::SHARED_ENUM . 'chart_types.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_ENUM . 'table_forms.php';
include_once html_paths::SHARED_ENUM . 'table_orders.php';
include_once html_paths::SHARED_TYPES . 'position_types.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_calc;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\group\group_list;
use Zukunft\ZukunftCom\main\php\web\helper\list_size;
use Zukunft\ZukunftCom\main\php\web\helper\number_format;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\ListBase;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\table_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\library;

class value_list extends ListBase
{

    // show every row of a table instead of the configured number (like type_list::LIMIT_ALL)
    const int LIMIT_ALL = 0;
    // the column tiers of a table to show: the number says how many tiers of
    // triples::SYSTEM_COLUMN_TIER_CODE_IDS are left out from the bottom, so a higher number is a
    // narrower table and zero shows every tier, every unit and the variance; the edit menu of
    // the navbar selects one of them (docs/llm/frontend.md)
    const int COLUMN_TIERS_ALL = 0;
    const int COLUMN_TIERS_EX_MARGINAL = 1;
    const int COLUMN_TIERS_EX_MINOR = 2;
    const int COLUMN_TIERS_EX_MAIN = 3;
    // the name of each column tier selection for the edit menu, the narrowest table first
    const array COLUMN_TIER_NAMES = [
        self::COLUMN_TIERS_EX_MAIN => msg_id::TABLE_COLUMNS_MAJOR,
        self::COLUMN_TIERS_EX_MINOR => msg_id::TABLE_COLUMNS_MAIN,
        self::COLUMN_TIERS_EX_MARGINAL => msg_id::TABLE_COLUMNS_MINOR,
        self::COLUMN_TIERS_ALL => msg_id::TABLE_COLUMNS_ALL,
    ];
    // the tooltip of each column tier selection
    const array COLUMN_TIER_TIPS = [
        self::COLUMN_TIERS_EX_MAIN => msg_id::TABLE_COLUMNS_MAJOR_TIP,
        self::COLUMN_TIERS_EX_MINOR => msg_id::TABLE_COLUMNS_MAIN_TIP,
        self::COLUMN_TIERS_EX_MARGINAL => msg_id::TABLE_COLUMNS_MINOR_TIP,
        self::COLUMN_TIERS_ALL => msg_id::TABLE_COLUMNS_ALL_TIP,
    ];
    // the tooltip of each column tier selection with the variance of each number
    const array COLUMN_TIER_VARIANCE_TIPS = [
        self::COLUMN_TIERS_EX_MAIN => msg_id::TABLE_COLUMNS_MAJOR_VARIANCE_TIP,
        self::COLUMN_TIERS_EX_MINOR => msg_id::TABLE_COLUMNS_MAIN_VARIANCE_TIP,
        self::COLUMN_TIERS_EX_MARGINAL => msg_id::TABLE_COLUMNS_MINOR_VARIANCE_TIP,
        self::COLUMN_TIERS_ALL => msg_id::TABLE_COLUMNS_ALL_VARIANCE_TIP,
    ];
    // the variance of a value is shown behind its centre value e.g. "2.2 (0.88 – 5.5)"
    const string VARIANCE_START = ' (';
    const string VARIANCE_SEP = ' – ';
    const string VARIANCE_END = ')';
    // joins the phrase id and a counter to the id of a further column of the same phrase in
    // another unit, so that the id can never clash with a phrase id
    const string UNIT_COLUMN_SEP = '|';

    // per phrase id true if the phrase is a unit (see is_unit), because a table asks it for each
    // phrase of each value in several steps, but the phrases of a table are only a few hundred
    private array $unit_by_id = [];

    // true if the list shows the variance behind each number (see variance_list), so that the
    // "... and n more" link opens the next version of the list with the variance too
    public bool $with_variance = false;

    // the column names per column tier selection of the last table or chart created from this
    // list (see table_model::tier_names), which the page hands to the column menu of the navbar
    public array $tier_names = [];
    // the csv of the table of this list if the url asks for the export, which the entry point sends as a download
    public string $table_csv = '';
    const string CSV_NUMBER_SEPARATOR = '; ';
    // the entries of the column menu per table design (def::TABLE_DESIGNS)
    const array TABLE_DESIGN_NAMES = [
        words::PLAIN => msg_id::TABLE_DESIGN_PLAIN,
        words::BORDERED => msg_id::TABLE_DESIGN_BORDERED,
    ];
    // true if the table of this list has own columns, so that the column menu offers the values that fit none of them
    public bool $own_columns = false;
    // the phrases of the numbers in the language of the page (see load_lan_phrases), which the table and its charts
    // show instead of the phrases of api/valueList in the default language; null for a page in the default language
    public ?phrase_list $lan_phr_lst = null;

    /*
     * set and get
     */

    /**
     * set the vars of a value object based on the given json
     * @param array $json_array an api single object json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $this->api_mapper_with_phrases($json_array, json_fields::VALUES, new value(), $msg);
        return $msg;
    }


    /*
     * load
     */

    /**
     * add the values of any of the given phrases to this list
     *
     * @param phrase_list $phr_lst the phrases whose values should be loaded
     * @param user_message $msg to report a problem of the api message to the user
     * @return bool true if at least one value has been loaded
     */
    function load_by_phr_lst(phrase_list $phr_lst, user_message $msg): bool
    {
        $result = false;
        $data = array();
        // comma separated like every other id list of the api e.g. url_var::ID_LST
        $data[api::JSON_LIST_PHRASE_IDS] = implode(',', $phr_lst->ids());
        $this->load_pages(self::class, $data, $msg, $phr_lst->short_names());
        if (!$this->is_empty()) {
            $result = true;
        }
        return $result;
    }


    /**
     * load the phrases of the numbers of this list and the sides of their triples (phrase_list_with_sides) in the
     * language of the page with one call by their ids, because
     * api/valueList sends them in the default language; the table and its charts show these names, while the checks
     * of a phrase by its name in the default language e.g. the variance bounds keep the phrases of the numbers
     *
     * @param user_message $msg with the language of the page, which the api call sends
     * @return bool true if at least one phrase has been loaded
     */
    function load_lan_phrases(user_message $msg): bool
    {
        $lst = new phrase_list();
        $result = $lst->load_by_ids($this->phrase_list_with_sides()->ids(), $msg);
        $this->lan_phr_lst = $lst;
        return $result;
    }

    /**
     * @return array per phrase id the phrase of a number in the language of the page (see load_lan_phrases)
     */
    private function lan_phrases_by_id(): array
    {
        $result = [];
        foreach ($this->lan_phr_lst?->lst() ?? [] as $phr) {
            $result[$phr->id()] = $phr;
        }
        return $result;
    }

    /**
     * the phrases that the values of this list carry
     *
     * @return phrase_list every phrase of every value group, each phrase only once
     */
    function phrase_list(): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $val) {
            foreach ($val->grp->phr_lst()->lst() as $phr) {
                if (!$result->has_id($phr->id())) {
                    $result->add_phrase($phr);
                }
            }
        }
        return $result;
    }

    /**
     * the phrases that the values of this list carry and the sides of their triples, because a column is named by
     * the other side of its triple if the table header names one side for every value (column_head), e.g. "loss" of
     * "potential loss", so that side needs a name in the language of the page too (load_lan_phrases)
     *
     * @return phrase_list every phrase of every value group and every side of these triples, each phrase only once
     */
    function phrase_list_with_sides(): phrase_list
    {
        $result = $this->phrase_list();
        foreach ($result->lst() as $phr) {
            if ($phr->is_triple()) {
                foreach ([$phr->obj()->get_from(), $phr->obj()->get_to()] as $side) {
                    if ($this->is_known($side) and !$result->has_id($side->id())) {
                        $result->add_phrase($side);
                    }
                }
            }
        }
        return $result;
    }


    /*
     * select
     */

    /**
     * get the first value of the list that is related to all given phrase names
     * TODO Prio 3 use a memory db
     * @param array $names list of phrase names
     * @return value|null this first matching value or null if no value is found
     */
    function get_by_names(array $names): ?value
    {
        $result = null;
        foreach ($this->lst() as $val) {
            // only a value, because add_results can add results to this list, which return no value here
            if ($result == null and $val instanceof value) {
                if ($val->match_all($names)) {
                    $result = $val;
                }
            }
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * add a value to the list
     * @param value|IdObject|TextIdObject|CombineObject|null $to_add the value that should be added
     * @param user_message $msg to report which entry is double
     * @returns bool true if the value has been added
     */
    function add(value|IdObject|TextIdObject|CombineObject|null $to_add, user_message $msg): bool
    {
        $result = false;
        // the id index of the list finds a double without scanning the list, and add_direct keeps
        // it up to date; a value without an id is not yet in the database and therefore never a double
        if ($to_add->id() == 0 or !$this->has_id($to_add->id())) {
            $this->add_direct($to_add);
            $result = true;
        }
        return $result;
    }

    /**
     * add the given results to this list, so that a table shows the calculated numbers of a row
     * next to the measured ones, e.g. the reward ratio next to the potential loss of a problem
     *
     * a result of the phrases of a value of this list has the same id, e.g. a measured GDP and the
     * sum of its expenditure parts, so the measured value is kept like the calculation takes the
     * values first (formula_calc::value_of), and the result is only reported if its number differs
     *
     * @param result_list $res_lst the results to show with the values of this list
     * @param user_message $msg to report a result that differs from the value of its phrases or a double result
     * @return void
     */
    function add_results(result_list $res_lst, user_message $msg): void
    {
        foreach ($res_lst->lst() as $res) {
            $val = $this->value_of_id($res->id());
            if ($val != null) {
                $this->report_differing_result($val, $res, $msg);
            } else {
                $this->add_obj($res, false, $msg);
            }
        }
    }

    /**
     * @param int|string $id the id of a result, which is the id of its phrase group
     * @return value|null the measured value of this list with the same id or null if the list has none
     */
    private function value_of_id(int|string $id): ?value
    {
        $result = null;
        if ($this->has_id($id)) {
            $held = $this->get($id);
            if ($held instanceof value) {
                $result = $held;
            }
        }
        return $result;
    }

    /**
     * the double calculation check of a measured value and the result of the same phrases
     *
     * @param value $val the measured value that is shown
     * @param result $res the result that its formula calculates for the same phrases
     * @param user_message $msg to report a difference of the two numbers
     * @return void
     */
    private function report_differing_result(value $val, result $res, user_message $msg): void
    {
        $val_num = $val->number();
        $res_num = $res->number();
        if ($val_num !== null and $res_num !== null and formula_calc::differs($val_num, $res_num)) {
            $msg->add_finding_with_vars(msg_id::RESULT_DIFFERS_FROM_VALUE, [
                msg_id::VAR_NAME => $res->name(),
                msg_id::VAR_VALUE => $val_num,
                msg_id::VAR_VALUE_CHK => $res_num
            ]);
        }
    }

    /**
     * get a list with the values related directly to the given word, triple, source or value
     *
     * @param word|triple|source|value|formula|db_object|type_object|null $dbo to filter the values
     * @return value_list with only the direct linked values
     */
    function filter(
        user_message $msg,
        word|triple|source|value|formula|db_object|type_object|null $dbo = null,
        ?phrase_list $ctx_lst = null
    ): value_list
    {
        $val_lst = new value_list();
        if ($dbo != null) {
            if ($dbo::class == word::class or $dbo::class == triple::class) {
                // a value of a child phrase belongs to the page phrase too, e.g. a "global warming"
                // value is shown on the "global problem" page, because the context list contains
                // the triple "global warming (global problem)"; by id, because the api sends the
                // phrases of a value in the default language and the context in the language of the page
                $child_ids = $ctx_lst?->row_ids($dbo->phrase()) ?? [];
                $child_id_set = array_flip($child_ids);
                foreach ($this->lst() as $val) {
                    if ($val->has_phrase($dbo->phrase(), $msg)) {
                        $val_lst->add($val, $msg);
                    } elseif ($child_id_set != [] and array_intersect_key($child_id_set, array_flip($val->grp->phr_lst()->ids())) != []) {
                        $val_lst->add($val, $msg);
                    }
                }
            }
            if ($dbo::class == source::class) {
                foreach ($this->lst() as $val) {
                    // a value without a source belongs to no source, so the null source id must not
                    // match the id 0 of a source that is not yet written to the database
                    if ($val->source_id() != null and $val->source_id() == $dbo->id()) {
                        $val_lst->add($val, $msg);
                    }
                }
            }
            if ($dbo::class == value::class) {
                // the backend selects the values of the same category (see value::load_values_similar),
                // but the category needs the 'is a' links, which the page cache does not carry and the
                // frontend must not read from the database, so a shared phrase is the fallback here;
                // the value itself is never similar to itself, so it is left out like the backend does
                $phr_name_set = array_flip($dbo->grp->phr_lst()->names());
                foreach ($this->lst() as $val) {
                    if ($val->id() != $dbo->id()
                        and $phr_name_set != []
                        and array_intersect_key($phr_name_set, array_flip($val->grp->phr_lst()->names())) != []) {
                        $val_lst->add($val, $msg);
                    }
                }
            }
        }
        return $val_lst;
    }

    /**
     * sort this value list in place in the preferred order of numbers (see sandbox_value::sorted):
     * the value with the highest impact first, then within the same unit the bigger number, then
     * by name; the impact of a value is the highest impact of the phrases it is assigned to
     *
     * @param user_message $msg to report a problem of the phrase types that name the unit
     * @return void
     */
    function sort_by_impact(user_message $msg): void
    {
        $this->set_lst(sandbox_value::sorted($this->lst(), $msg));
    }


    /*
     * display
     */

    /**
     * create the html code to show a list of values
     * TODO Prio 2 use a more general parent function
     *
     * @param phrase_list $context_phr_lst list of phrases that should be excluded from the value name because humans would assume these phrases
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style to define e.g. the width of the list
     * @param int|null $limit the max number of entries to show
     * @param int|null $page the offset if there are more entries that could be shown at once
     * @param bool $with_variance true to show the variance behind each number like the start page,
     *                         false to leave out the variance bounds and show the numbers only
     * @return string the html code to display the values to the user
     */
    function list(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $url_arr = [],
        string       $style = '',
        ?int         $limit = null,
        ?int         $page = null,
        bool         $with_variance = false
    ): string
    {
        $html = new html_base();

        $result = '';

        if (!$this->is_empty()) {
            // sort so the highest impact value is shown first and the order is always deterministic
            $this->sort_by_impact($msg);
            if ($limit == null) {
                $limit = $this->configured_limit($msg);
            }
            $val_lst = $this->variance_list($with_variance);
            $pool = $val_lst->without_shown_bounds();

            $i = 0;
            foreach ($pool as $val) {
                if ($i <= $limit) {
                    if ($i < $limit) {
                        $result .= $val_lst->value_line($val, $msg, $context_phr_lst, $url_arr);
                    } else {
                        $diff = count($pool) - $i;
                        if ($diff > 0) {
                            $result .= ' ' . $val_lst->more_tail($diff, $context_phr_lst);
                        }
                    }
                    $i++;
                }
            }
        }
        return $result;
    }

    /**
     * render one value as a line for a value list: the phrase link(s) on the left and the numeric
     * value (as an edit link) on the right; the shared line renderer of list() and list_most_relevant()
     *
     * @param value $val the value to render
     * @param user_message $msg to report a problem of the value display
     * @param phrase_list $context_phr_lst the phrases assumed by the reader and therefore left out of the line
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code of one value line
     */
    private function value_line(value $val, user_message $msg, phrase_list $context_phr_lst, array $url_arr): string
    {
        $html = new html_base();
        // keep the phrases and the value of one value on a single row (text-nowrap) so they are never
        // wrapped and the html snapshot keeps them on one line as well (see library::format_html)
        // a phrase with a symbol e.g. the factor is not named but shown behind the number as "x",
        // and the symbol link stays outside the value link (see sandbox_value::number_symbols)
        $line = $val->phrase_link_list($msg, $context_phr_lst) . ' ' . $val->value_edit($msg, $url_arr)
            . $val->number_symbols($msg) . $this->variance_of($val, $msg, $url_arr);
        $row = $html->span($line, styles::TEXT_NOWRAP) . $html->lf();
        return $row;
    }

    /**
     * create the html code to show the most relevant values grouped for a quick overview, ordered
     * - first the time groups (newest period first) where a time word (e.g. "2022") is shared by more
     *   than one value, each line showing the remaining phrase on the left and the number on the right
     * - then a group per phrase that is used by more than the configured minimum of values, the groups
     *   ordered by the aggregated impact of their values
     * - last the remaining values sorted by impact descending (with the usual limit and "... more" tail)
     * see docs/llm/pending_next_launch.md for the feature description
     *
     * @param phrase_list $context_phr_lst phrases assumed by the reader and left out of each value line
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style to define e.g. the width of the list
     * @param bool $with_variance true to show the variance behind each number like the start page,
     *                         false to leave out the variance bounds and show the numbers only
     * @return string the html code to display the grouped values to the user
     */
    function list_most_relevant(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $url_arr = [],
        string       $style = '',
        ?int         $limit = null,
        bool         $with_variance = false
    ): string
    {
        $result = '';
        $val_lst = $this->variance_list($with_variance);
        if (!$val_lst->is_empty()) {
            $html = new html_base();
            // the limit is a page total: however the values are grouped, the page never shows
            // more values than the configured number, so that the user messages below the view
            // stay visible (see docs/llm/frontend.md); the remaining budget is passed from
            // section to section and the values that do not fit are counted in one more tail
            if ($limit == null) {
                $limit = $this->configured_limit($msg);
            }
            // the values still to be placed; each section consumes the values it groups
            $pool = $val_lst->without_shown_bounds();
            [$time_html, $pool, $limit] = $val_lst->time_groups($pool, $context_phr_lst, $msg, $url_arr, $limit);
            [$phrase_html, $pool, $limit] = $val_lst->relevant_phrase_groups($pool, $msg, $context_phr_lst, $url_arr, $limit);
            $rest_html = $val_lst->impact_group($pool, $msg, $context_phr_lst, $url_arr, $limit);
            // the whole grouped list is one 'value-list' container div; the caller style (e.g. the
            // list width) is added as a second css class of that container
            $cls = $style != '' ? styles::VALUE_LIST . ' ' . $style : styles::VALUE_LIST;
            $result = $html->div($time_html . $phrase_html . $rest_html, $cls);
        }
        return $result;
    }

    /**
     * section one of list_most_relevant: group the values by their time phrase and render each time
     * word that is shared by more than one value as a group, newest period first
     *
     * @param array $pool the values still to be placed
     * @param phrase_list $context_phr_lst phrases left out of each value line
     * @param array $url_arr the url vars of the calling page for the back link
     * @param int $budget the number of values that may still be shown on the page
     * @return array [string the html of the time groups,
     *                array the values not put into a rendered time group,
     *                int the remaining budget]
     */
    private function time_groups(
        array        $pool,
        phrase_list  $context_phr_lst,
        user_message $msg,
        array        $url_arr,
        int          $budget
    ): array
    {
        // bucket the values by the id of their time phrase, keeping the time phrase per bucket
        $buckets = [];
        $time_phr = [];
        foreach ($pool as $val) {
            $tphr = $val->time_phrase($msg);
            if ($tphr != null) {
                $buckets[$tphr->id()][] = $val;
                $time_phr[$tphr->id()] = $tphr;
            }
        }
        // keep only the time words shared by more than one value, newest (name descending) first
        $ids = [];
        foreach ($buckets as $id => $vals) {
            if (count($vals) > 1) {
                $ids[] = $id;
            }
        }
        usort($ids, fn($a, $b) => strcmp($time_phr[$b]->name(), $time_phr[$a]->name()));

        $result = '';
        $grouped = [];
        $per_group = $this->configured_limit($msg);
        foreach ($ids as $id) {
            // render a group only while the page budget allows more values; a group is rendered
            // whole (up to the per group limit), so the last rendered group may overshoot the
            // budget slightly; the values of a skipped group stay in the pool, so the final
            // more tail of impact_group counts them
            if ($budget > 0) {
                $result .= $this->group_block($time_phr[$id], $buckets[$id], $context_phr_lst, $msg, $url_arr);
                $budget = $budget - min(count($buckets[$id]), $per_group);
                foreach ($buckets[$id] as $val) {
                    $grouped[$val->id()] = true;
                }
            }
        }
        $rest = array_values(array_filter($pool, fn(sandbox_value $val) => !isset($grouped[$val->id()])));
        return [$result, $rest, $budget];
    }

    /**
     * section two of list_most_relevant: group the remaining values by a phrase that is used by more
     * than the configured minimum of values, the groups ordered by the aggregated impact of the values
     *
     * @param array $pool the values still to be placed
     * @param phrase_list $context_phr_lst phrases left out of each value line
     * @param array $url_arr the url vars of the calling page for the back link
     * @param int $budget the number of values that may still be shown on the page
     * @return array [string the html of the phrase groups,
     *                array the values not put into a rendered phrase group,
     *                int the remaining budget]
     */
    private function relevant_phrase_groups(
        array        $pool,
        user_message $msg,
        phrase_list  $context_phr_lst,
        array        $url_arr,
        int          $budget
    ): array
    {
        $min = config::MIN_PHRASE_GROUP;
        [$phr_by_id, $val_phr_ids] = $this->phrase_ranking($pool, $msg, $context_phr_lst, $min);

        // greedily assign each still-remaining value to the highest-impact phrase group it belongs to
        $result = '';
        $remaining = $pool;
        $per_group = $this->configured_limit($msg);
        foreach ($phr_by_id as $id => $phr) {
            // render a group only while the page budget allows more values (like time_groups);
            // the values of a skipped group stay in the pool for the final more tail
            if ($budget > 0) {
                [$members, $rest] = $this->split_by_phrase($remaining, $id, $val_phr_ids);
                if (count($members) > $min) {
                    $result .= $this->group_block($phr, $members, $context_phr_lst, $msg, $url_arr);
                    $budget = $budget - min(count($members), $per_group);
                    $remaining = $rest;
                }
            }
        }
        return [$result, $remaining, $budget];
    }

    /**
     * show the values of this list in up to position_types::MAX_SIDE_COLUMNS columns that are shown
     * side by side on the widest screens and wrap onto fewer columns (down to one) as the screen gets
     * narrower, using the same wrapping row as the 'side or below' components of a view;
     * each column is headed by one of the phrases used most often within the values
     * (e.g. inhabitants for the city of Zurich) and lists the values that use this phrase;
     * if a column is still free, the values that share no column phrase fill it ordered by impact
     *
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param array $url_arr the url vars of the calling page for the back link
     * @param bool $with_variance true to show the variance behind each number like the start page,
     *                         false to leave out the variance bounds and show the numbers only
     * @return string the html code of the value columns or '' if this list is empty
     */
    function columns_by_phrase(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $url_arr = [],
        bool         $with_variance = false
    ): string
    {
        $result = '';
        $val_lst = $this->variance_list($with_variance);
        if (!$val_lst->is_empty()) {
            $html = new html_base();
            $pool = $val_lst->without_shown_bounds();
            // a column phrase needs to be used by at least two values, else the column shows one line
            [$phr_by_id, $val_phr_ids] = $val_lst->phrase_ranking(
                $pool, $msg, $context_phr_lst, config::MIN_PHRASE_GROUP - 1);
            $col_lst = [];
            $remaining = $pool;
            foreach ($phr_by_id as $id => $phr) {
                // no break in the loop, so the free column count is checked per phrase
                if (count($col_lst) < position_types::MAX_SIDE_COLUMNS) {
                    [$members, $rest] = $val_lst->split_by_phrase($remaining, $id, $val_phr_ids);
                    if ($members != []) {
                        $col_lst[] = $val_lst->group_block($phr, $members, $context_phr_lst, $msg, $url_arr);
                        $remaining = $rest;
                    }
                }
            }
            // the values that share no column phrase fill the last free column,
            // limited like every column to the configured number of values
            if ($remaining != [] and count($col_lst) < position_types::MAX_SIDE_COLUMNS) {
                $col_lst[] = $val_lst->impact_group(
                    $remaining, $msg, $context_phr_lst, $url_arr, $this->configured_limit($msg));
            }
            $result = $html->div_row_wrapping_cols($col_lst, $msg);
        }
        return $result;
    }

    /**
     * show the values of this list as a table with one column per phrase used most often within the
     * values (e.g. inhabitants and area for the city of Zurich) and one row per remaining phrase
     * combination (e.g. per year), so that the values of one row can be compared column by column;
     * the column phrases are ranked like the value columns (columns_by_phrase), but here the values
     * are lined up by their remaining phrases instead of listed below each other per column;
     * the values that share no column phrase are shown in a last column headed by "Values"
     *
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param array $col_order the defined column phrase ids, the most important column first; the table joins the
     *                         phrases of the numbers with the related phrases by id, because the api sends the
     *                         numbers in the default language and the related phrases in the language of the page
     * @param bool $with_header true to name the selected phrase centred above the table, false
     *                          where the page already says which phrase the table is about; a
     *                          table of several rows shows more than one item of the phrase, so
     *                          its header is the plural in a headline, while a table of one row
     *                          keeps the singular in the smaller label size
     * @param bool $with_border true for the bordered standard table, false for a table without
     *                          the lines between the cells e.g. within a page that groups tables
     * @param phrase_list|null $rel_lst the phrases related to the page phrase, which define the
     *                                  columns and say which phrase belongs into a phrase column
     * @param int|null $limit the max number of rows to show, null for the size named by the url
     *                        or else the configured limit, and self::LIMIT_ALL for every row
     * @param array $url_array the url parameters of the page that shows the table, so that the
     *                         "... more" tail can call the same page with the next list size,
     *                         the url can name the list size and the list page and the value
     *                         links can return to the page; an empty array if the page is not
     *                         known, e.g. for a table taken out of its page
     * @param bool $col_values_only true to leave out the values that share no column phrase, so
     *                              that the table stays a grid of its columns e.g. the ranking of
     *                              the start page; false to show them in a last "Values" column
     * @param int $col_tiers the number of column tiers left out by default,
     *                       self::COLUMN_TIERS_ALL for every column; a simple table shows the
     *                       tiers above with one unit each and the edit menu of the navbar
     *                       selects the columns
     * @param bool $with_variance true to show the variance behind each number by default,
     *                         false for the numbers only; the url of the page overrides both defaults
     * @param bool $value_rows_only true to leave out the rows without a number in a shown column,
     *                              so that the table has no empty row e.g. the ranking of the
     *                              start page; false to show such a row with its phrases
     * @param string $intro_html the html code of an explanation below the header and above the table e.g. of the
     *                           global problems of the start view, '' for none
     * @return string the html code of the value table or '' if this list is empty
     */
    function table_by_related_columns(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $col_order = [],
        bool         $with_header = false,
        bool         $with_border = true,
        ?phrase_list $rel_lst = null,
        ?int         $limit = null,
        array        $url_array = [],
        bool         $col_values_only = false,
        int          $col_tiers = self::COLUMN_TIERS_ALL,
        bool         $with_variance = true,
        bool         $value_rows_only = false,
        string       $intro_html = ''
    ): string
    {
        $result = '';
        // the url of the page says whether the variance is shown, e.g. after a click in the edit
        // menu, and wins over the default of the caller
        $with_variance = url_var::show_variance($url_array, $with_variance);
        if (!$this->is_empty()) {
            $html = new html_base();
            $model = $this->table_model($msg, $context_phr_lst, $col_order, $rel_lst, $limit,
                $url_array, $col_values_only, $col_tiers, $value_rows_only);
            $this->tier_names = $model->tier_names;
            if (url_var::is_csv_export($url_array)) {
                $this->table_csv = $this->table_to_csv($model);
            }
            $result = $intro_html . $this->table_html($model, $msg, $context_phr_lst, $rel_lst,
                $url_array, $with_variance, $with_border);
            if ($with_header) {
                $result = $this->table_header($model, $context_phr_lst) . $result;
            }
        }
        return $result;
    }

    /**
     * the complete table as csv: every row, also behind the limit of the page, and the numbers without rounding
     *
     * @param table_model $model the rows and columns of the table
     * @return string the csv text, the header in the first line
     */
    private function table_to_csv(table_model $model): string
    {
        $lib = new library();
        $rest_col = false;
        foreach ($model->all_keys as $row_key) {
            $rest_col = ($rest_col or ($model->cells[$row_key][''] ?? []) != []);
        }
        $header = [$model->row_col?->name() ?? ''];
        foreach ($model->col_ids as $col_id) {
            $phr = $model->col_phr[$col_id] ?? $model->phr_col[$col_id];
            $unit_lst = $model->col_unit[$col_id] ?? new phrase_list();
            $header[] = $lib->html_to_text($this->column_header($model, $this->column_head($phr, $model->tbl_phr), $unit_lst));
        }
        if ($rest_col) {
            $header[] = msg_id::FORM_SUB_TITLE_VALUES->text();
        }
        $rows = [$header];
        foreach ($model->all_keys as $row_key) {
            $row = [$lib->html_to_text($model->row_label[$row_key])];
            foreach ($model->col_ids as $col_id) {
                $row[] = $this->csv_cell($model, $row_key, $col_id);
            }
            if ($rest_col) {
                $row[] = $this->csv_numbers($model, $row_key, '');
            }
            $rows[] = $row;
        }
        return $lib->csv_text($rows);
    }

    /**
     * @param table_model $model the rows and columns of the table
     * @param string $row_key the key of the row
     * @param int|string $col_id the id of the column
     * @return string the numbers of a value column or the phrase of a phrase column, followed by ", ..." if the row has more of them
     */
    private function csv_cell(table_model $model, string $row_key, int|string $col_id): string
    {
        if (array_key_exists($col_id, $model->col_phr)) {
            return $this->csv_numbers($model, $row_key, $col_id);
        }
        $result = $model->shown($model->phr_cells[$row_key][$col_id] ?? null)?->name() ?? '';
        if ($model->phr_cells_more[$row_key][$col_id] ?? false) {
            $result .= ', ' . msg_id::THREE_POINTS->text();
        }
        return $result;
    }

    /**
     * @param table_model $model the rows and columns of the table
     * @param string $row_key the key of the row
     * @param int|string $col_id the id of the column, '' for the values without a column
     * @return string the numbers of the cell without their variance and confidence, several joined by a semicolon
     */
    private function csv_numbers(table_model $model, string $row_key, int|string $col_id): string
    {
        $numbers = [];
        foreach ($model->cell_centres($row_key, $col_id) as $val) {
            $numbers[] = (string)($val->number() ?? $val->text_value() ?? '');
        }
        return implode(self::CSV_NUMBER_SEPARATOR, $numbers);
    }

    /**
     * the header of the table of table_by_related_columns alone, e.g. above the charts of a
     * table that is shown as a chart only (the parameters are the ones of the table)
     *
     * @return string the html code of the header or '' if this list is empty
     */
    function table_header_by_related_columns(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $col_order = [],
        ?phrase_list $rel_lst = null,
        ?int         $limit = null,
        array        $url_array = [],
        bool         $col_values_only = false,
        bool         $value_rows_only = false
    ): string
    {
        $result = '';
        if (!$this->is_empty()) {
            $model = $this->table_model($msg, $context_phr_lst, $col_order, $rel_lst, $limit,
                $url_array, $col_values_only, self::COLUMN_TIERS_ALL, $value_rows_only);
            $this->tier_names = $model->tier_names;
            $result = $this->table_header($model, $context_phr_lst);
        }
        return $result;
    }

    /**
     * the header names the phrase that the reader has selected centred above the table, so that
     * a table taken out of its page still says what it is about; more than one row means more
     * than one item of the phrase, so the header names it in the plural
     *
     * @param table_model $model the rows and columns of the table
     * @param phrase_list $context_phr_lst the phrases of the page e.g. "global problem"
     * @return string the html code of the centred header
     */
    private function table_header(table_model $model, phrase_list $context_phr_lst): string
    {
        $html = new html_base();
        // a phrase of every value stays singular, because it describes the values of the
        // table and not its items, e.g. "global problems, potential"
        $tbl_lst = new phrase_list();
        $tbl_lst->set_lst($model->shown_lst($model->tbl_phr->lst()));
        $tbl_name = $tbl_lst->name_link_list();
        if ($tbl_name != '') {
            $tbl_name = ', ' . $tbl_name;
        }
        if (count($model->row_label) > 1) {
            // a table of several items is a list of its own, so its header is a headline; the plural is guessed for
            // the default language only, so that a German page shows no "globales Problems"
            $header_html = $html->text_h2($context_phr_lst->plural($model->lan) . $tbl_name);
        } else {
            // a table of one item only labels that item, so the header stays small
            $header_html = $html->text_h3($context_phr_lst->name_link_list() . $tbl_name);
        }
        return $html->div_center($header_html);
    }

    /**
     * the table of table_by_related_columns drawn as a chart (see table_chart)
     *
     * the chart shows the same rows as the table and names the numbers of every column of the
     * table in the tooltip of a row, so the parameters are the ones of the table; the range
     * bars plot one value column, the scatter plot two of them
     *
     * @param chart_types $type how the rows are drawn
     * @param user_message $msg to report a chart column that the table does not have
     * @param phrase_list $context_phr_lst the phrases of the page e.g. "global problem", which name the chart
     * @param array $col_order the defined column phrase ids, the most important column first
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param int|null $limit the max number of rows to show, null for the size named by the url
     *                        or else the configured limit, and self::LIMIT_ALL for every row
     * @param array $url_array the url parameters of the page that shows the chart
     * @param bool $col_values_only true to leave out the values that share no column phrase
     * @param bool $value_rows_only true to leave out the rows without a number in a shown column
     * @param array $chart_cols the phrases of the value columns to plot, the y axis first, e.g.
     *                          "gain" and "cost" for the gain against the cost; empty to plot the
     *                          first value columns of the table
     * @return string the svg code of the chart or '' if the table has nothing to plot
     */
    function table_to_svg(
        chart_types  $type,
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $col_order = [],
        ?phrase_list $rel_lst = null,
        ?int         $limit = null,
        array        $url_array = [],
        bool         $col_values_only = false,
        bool         $value_rows_only = false,
        array        $chart_cols = []
    ): string
    {
        $result = '';
        $model = $this->chart_model($msg, $context_phr_lst, $col_order, $rel_lst, $limit,
            $url_array, $col_values_only, $value_rows_only);
        if ($model != null) {
            $result = self::model_to_svg($model, $type, $msg, $context_phr_lst, $chart_cols);
        }
        return $result;
    }

    /**
     * the table model of the charts of table_to_svg, which is the same for every chart of the table,
     * so that the charts of one table can share it instead of each creating it again
     * (the parameters are the ones of table_to_svg)
     *
     * @return table_model|null the rows and columns of the table for every chart or null if the table has nothing to plot
     */
    function chart_model(
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $col_order = [],
        ?phrase_list $rel_lst = null,
        ?int         $limit = null,
        array        $url_array = [],
        bool         $col_values_only = false,
        bool         $value_rows_only = false
    ): ?table_model
    {
        $result = null;
        if (!$this->is_empty()) {
            // the tooltip of a row names every column of the table, so no tier is left out, not
            // even by the column selection of the page that shows the table beside the chart
            unset($url_array[url_var::DISPLAY_LIST_COLUMNS]);
            $result = $this->table_model($msg, $context_phr_lst, $col_order, $rel_lst, $limit,
                $url_array, $col_values_only, self::COLUMN_TIERS_ALL, $value_rows_only);
            $this->tier_names = $result->tier_names;
        }
        return $result;
    }

    /**
     * draw one chart of a table model created by chart_model; the model is only read,
     * so the same model can be drawn as several charts
     *
     * @param table_model $model the rows and columns of the table
     * @param chart_types $type how the rows are drawn
     * @param user_message $msg to report a chart column that the table does not have
     * @param phrase_list $context_phr_lst the phrases of the page e.g. "global problem", which name the chart
     * @param array $chart_cols the phrases of the value columns to plot, the y axis first (see table_to_svg)
     * @return string the svg code of the chart or '' if the table has nothing to plot
     */
    static function model_to_svg(
        table_model  $model,
        chart_types  $type,
        user_message $msg,
        phrase_list  $context_phr_lst = new phrase_list(),
        array        $chart_cols = []
    ): string
    {
        $chart = new table_chart();
        return $chart->svg($model, $type, $msg, $context_phr_lst, $chart_cols);
    }

    /**
     * the rows and columns of the table of table_by_related_columns before they are rendered,
     * shared by the html table and the svg chart (the parameters are the ones of the table)
     *
     * @return table_model the rows, columns, units and variance of the table
     */
    private function table_model(
        user_message $msg,
        phrase_list  $context_phr_lst,
        array        $col_order,
        ?phrase_list $rel_lst,
        ?int         $limit,
        array        $url_array,
        bool         $col_values_only,
        int          $col_tiers,
        bool         $value_rows_only
    ): table_model
    {
        // the table asks for the children of the same phrases many times and does not change
        // the related phrases, so they are linked once for the whole build
        $rel_lst = $rel_lst?->with_link_index();
        // an own column can name its unit e.g. "potential gain in EUR", but the values carry the phrase and the unit
        // a grid of its columns e.g. the ranking of the start page has fixed columns
        $own_cols = $col_values_only ? [] : $this->own_columns_of($context_phr_lst, $rel_lst);
        $this->own_columns = ($own_cols != []);
        $col_order = $this->columns_without_unit($col_order, $own_cols);
        // the phrase that names the rows, e.g. "reason" on the reasons page, heads the row column,
        // so it is no column of the values and a column of it with another phrase, e.g. "potential
        // loss of reason", is the column of the other phrase, e.g. the major column "potential loss"
        $row_col = $this->row_column($context_phr_lst, $col_order);
        $tbl_cols = $this->without_row_column($col_order, $row_col, $rel_lst);
        // a value that names the phrases of two phrase columns, e.g. the gain of the solution of a
        // reason, is about the first phrase and not about the row, so it is left to the table of
        // that phrase, e.g. the reasons page, before it can make a value column of a phrase column
        $own_lst = $this->without_values_of_two_phrase_columns($tbl_cols, $rel_lst, $msg);
        return $own_lst->table_model_of_columns($msg, $context_phr_lst, $row_col, $tbl_cols, $rel_lst,
            $limit, $url_array, $col_values_only, $col_tiers, $value_rows_only, $own_cols);
    }

    /**
     * @param phrase_list $context_phr_lst the phrases of the page e.g. the phrase of the table
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the table definition
     * @return array per own column phrase id e.g. of "potential gain in EUR" the phrase id of the column and the phrase
     *               id of the unit, 0 for any unit
     */
    private function own_columns_of(phrase_list $context_phr_lst, ?phrase_list $rel_lst): array
    {
        $result = [];
        if ($rel_lst != null) {
            foreach ($context_phr_lst->lst() as $phr) {
                foreach (new calculator($phr, $rel_lst)->table_column_phrases() as $col) {
                    [$col_phr, $unit] = $rel_lst->column_and_unit($col);
                    $result[$col->id()] = [$col_phr?->id() ?? $col->id(), $unit?->id() ?? 0];
                }
            }
        }
        return $result;
    }

    /**
     * @param array $col_order the defined column phrase ids, which can be an own column with its unit
     * @param array $own_cols the own columns of own_columns_of
     * @return array the defined column phrase ids without the units and without a double id
     */
    private function columns_without_unit(array $col_order, array $own_cols): array
    {
        $result = [];
        foreach ($col_order as $phr_id) {
            $col_id = $own_cols[$phr_id][0] ?? $phr_id;
            if (!in_array($col_id, $result)) {
                $result[] = $col_id;
            }
        }
        return $result;
    }

    /**
     * @param array $own_cols the own columns of own_columns_of
     * @param array $col_phr the value columns by column id
     * @param array $phr_col the phrase columns by column id, which have no unit
     * @param array $val_col per value id the id of its column
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array per column id the phrase id of the own column in the order of the definition
     */
    private function own_column_ids(array $own_cols, array $col_phr, array $phr_col, array $val_col, user_message $msg): array
    {
        if ($own_cols == []) {
            return [];
        }
        $result = [];
        $col_unit = $this->column_units($col_phr, $val_col, $msg);
        foreach ($own_cols as $own_id => [$col_phr_id, $unit_id]) {
            foreach ($col_phr + $phr_col as $col_id => $phr) {
                $unit_ids = isset($col_unit[$col_id]) ? $col_unit[$col_id]->ids() : [];
                $fits_unit = ($unit_id == 0 or in_array($unit_id, $unit_ids));
                if ($phr->id() == $col_phr_id and $fits_unit) {
                    $result[$col_id] = $own_id;
                }
            }
        }
        return $result;
    }

    /**
     * the table model of table_model for the values that belong to a row of the table
     *
     * @param user_message $msg to report a problem of the table
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param phrase|null $row_col the phrase that heads the row column e.g. "reason" on the reasons page
     * @param array $col_order the defined column phrase ids without the row column
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param int|null $limit the number of rows shown, null for the list size that the url names
     * @param array $url_array the url parameters of the page that shows the table
     * @param bool $col_values_only true to leave out the values that fit no column
     * @param int $col_tiers the number of column tiers left out from the bottom
     * @param bool $value_rows_only true to drop a row without a number in a shown column
     * @param array $own_cols the own columns of own_columns_of, which come first and without url_var::DISPLAY_LIST_UNMATCHED are the only ones
     * @return table_model the rows, columns, units and variance of the table
     */
    private function table_model_of_columns(
        user_message $msg,
        phrase_list  $context_phr_lst,
        ?phrase      $row_col,
        array        $col_order,
        ?phrase_list $rel_lst,
        ?int         $limit,
        array        $url_array,
        bool         $col_values_only,
        int          $col_tiers,
        bool         $value_rows_only,
        array        $own_cols
    ): table_model
    {
        $model = new table_model();
        $model->lan = $msg->lan ?? languages::DEFAULT;
        $model->lan_phr = $this->lan_phrases_by_id();
        // the url of the page names the column tiers, e.g. after a click in the edit menu,
        // and wins over the default of the caller
        if (array_key_exists(url_var::DISPLAY_LIST_COLUMNS, $url_array)) {
            $col_tiers = (int)$url_array[url_var::DISPLAY_LIST_COLUMNS];
        }
        // the row order follows the impact, so it never depends on the api/db row order
        $this->sort_by_impact($msg);
        // a phrase that every value carries describes the whole table, so the header names
        // it once and no row repeats it
        $tbl_phr = $this->phrases_of_every_value(
            $this->column_ids_with_parts($col_order, $rel_lst));
        // the unit and the phrases of the whole table say nothing about a single row, so
        // both are assumed like the phrase of the page
        $grp_ctx = $this->context_with_units($context_phr_lst, $msg, $tbl_phr);
        // a column phrase needs to be used by at least two values, else the column has one entry
        [$phr_by_id, $val_phr_ids] = $this->phrase_ranking(
            $this->lst(), $msg, $grp_ctx, config::MIN_PHRASE_GROUP - 1);
        // a phrase that the system column tiers define as a column wins over the impact
        // ranking and is used even if only one value carries it
        $all_by_id = $phr_by_id;
        if ($col_order != []) {
            [$all_by_id, $val_phr_ids] = $this->phrase_ranking(
                $this->lst(), $msg, $grp_ctx, 0);
            $phr_by_id = $this->columns_by_definition(
                $all_by_id, $phr_by_id, $col_order, $rel_lst);
        }
        // the preloaded scaling formulas e.g. "one" = "million" * 1000000
        $fmt = new number_format();
        [$col_phr, $col_parts, $val_col] = $this->value_columns(
            $phr_by_id, $all_by_id, $val_phr_ids, $col_order, $rel_lst, $fmt, $msg);
        // a column shows its numbers in one scaling, so a number of another scaling is converted to the scaling of
        // most numbers of the column e.g. 1'800 billion EUR to 1.8 trillion EUR, and the rows are ordered again
        if ($this->convert_to_column_scaling($val_col, $fmt, $msg)) {
            $this->sort_by_impact($msg);
        }
        // a defined column that no value carries names a phrase of the row instead of a
        // number, e.g. the "solution" column shows the solution of the problem row
        $phr_col = $this->phrase_columns($col_order, $col_phr, $rel_lst, $msg, $tbl_phr);
        // a table that is a grid of its columns leaves out the values that fit no column, e.g.
        // the measured figures of a problem that are no part of the ranking of the start page
        $vals = $this->lst();
        $own_ids = $this->own_column_ids($own_cols, $col_phr, $phr_col, $val_col, $msg);
        $own_value_ids = array_intersect_key($own_ids, $col_phr);
        // the own columns of a table say what it shows, so a value of another column is only shown if the url asks for
        // it; if no value fits an own column, all values stay visible, because an empty table would hide the problem
        $hide_unmatched = ($own_value_ids != [] and !url_var::show_unmatched($url_array));
        if ($hide_unmatched) {
            $val_col = array_filter($val_col, fn($col_id) => array_key_exists($col_id, $own_ids));
        }
        if ($col_values_only or $hide_unmatched) {
            $vals = array_filter($vals, fn($val) => array_key_exists($val->id(), $val_col));
        }
        [$row_label, $row_phr, $cells, $phr_cells, $phr_more] = $this->table_cells(
            $vals, $val_col, $col_parts, $all_by_id, $phr_col, $rel_lst, $grp_ctx);
        // the rows are named in the language of the page e.g. "Populismus", but found by the phrases of the numbers
        $row_label = $model->shown_labels($row_label, $row_phr);
        // a phrase column is defined like a value column, so both kinds are shown in one
        // order, e.g. the "solution" column between the "loss" and the "gain" column
        $col_ids = $this->column_id_order($col_order, $col_phr, $phr_col);
        $other_ids = $hide_unmatched ? [] : array_diff($col_ids, array_keys($own_ids));
        $col_ids = [...array_keys($own_ids), ...$other_ids];
        // a simple table shows the first tiers only, and the table of the major tier alone
        // one unit per column; the columns left out are still reachable via the edit menu of
        // the navbar
        // the unit describes the number of a whole column, so its own header names it and a
        // column can be defined per unit
        $col_unit = $this->column_units($col_phr, $val_col, $msg);
        // the tooltip of each entry of the column menu names the columns of its selection
        foreach (array_keys(self::COLUMN_TIER_NAMES) as $tiers) {
            $tier_ids = $this->columns_of_tiers($col_ids, $col_phr, $phr_col, $col_unit, $rel_lst, $tiers, $cells, $msg);
            $model->tier_names[$tiers] = $this->column_head_names($model, $tier_ids, $col_phr, $phr_col, $tbl_phr);
        }
        $col_ids = $this->columns_of_tiers($col_ids, $col_phr, $phr_col, $col_unit, $rel_lst, $col_tiers, $cells, $msg);
        // a row whose numbers are all in columns that this table does not show says nothing
        // to the reader, e.g. the reward ratio of a problem in a table of the major tiers,
        // so such a row is dropped before the cut and uses up none of the shown rows
        if ($value_rows_only) {
            $row_label = array_filter($row_label,
                fn($row_key) => $this->row_has_number($cells[$row_key], $col_ids),
                ARRAY_FILTER_USE_KEY);
        }
        $model->tbl_phr = $tbl_phr;
        $model->row_label = $row_label;
        $model->row_phr = $row_phr;
        $model->row_col = $row_col;
        $model->cells = $cells;
        $model->phr_cells = $phr_cells;
        $model->phr_cells_more = $phr_more;
        $model->col_ids = $col_ids;
        $model->col_phr = $col_phr;
        $model->phr_col = $phr_col;
        foreach ($col_phr as $col_id => $phr) {
            $model->col_head[$col_id] = $this->column_head($phr, $tbl_phr);
        }
        $model->col_unit = $col_unit;
        // the phrase ids are set before the orders, because a defined order names its column
        $model->col_phr_ids = $this->column_phrase_ids_of($col_phr, $model->col_head, $col_parts, $all_by_id);
        // an own sorting names the own column e.g. "numeric descending of potential gain in EUR"
        foreach ($own_value_ids as $col_id => $own_id) {
            $model->col_phr_ids[$col_id][] = $own_id;
        }
        // a page must not fill the screen, because the user messages are shown below the
        // view and would else be hidden below the fold, so the rows are cut to the number
        // named by the url or else the configured number before the header is built; the
        // url names the list page as well, so the cut starts at the first row of that page
        $model->row_limit = $limit ?? $this->row_limit($url_array, $msg);
        $model->shown_keys = array_keys($row_label);
        // the url or the definition can ask for another order than the impact, e.g. the rows by
        // the name of their solution, which is applied before the cut, so that the first page
        // shows the first rows of that order
        $model->orders = $this->row_orders($url_array, $model, $context_phr_lst, $rel_lst, $msg);
        $model->sort_rows($rel_lst);
        $model->all_keys = $model->shown_keys;
        if ($model->row_limit != self::LIMIT_ALL) {
            $model->first_row = $this->first_row($url_array, $model->row_limit);
            $model->shown_keys = array_slice($model->shown_keys, $model->first_row, $model->row_limit);
        }
        // the rows behind the shown ones, so a later page counts its own rest only
        $model->rows_behind = count($row_label) - $model->first_row - count($model->shown_keys);
        return $model;
    }

    /**
     * @param phrase_list $context_phr_lst the phrases of the page e.g. the phrase of the table
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param user_message $msg to report a condition word without the code id of a condition
     * @return array per order the condition and the phrase of the column: the own sorting of the table, else the orders of all tables
     */
    private function defined_orders(phrase_list $context_phr_lst, ?phrase_list $rel_lst, user_message $msg): array
    {
        $own = [];
        if ($rel_lst != null) {
            foreach ($context_phr_lst->lst() as $phr) {
                $orders = new calculator($phr, $rel_lst)->table_sorts();
                $own = [...$own, ...$rel_lst->sort_definitions_of($orders, $msg)];
            }
        }
        return $own ?: ($rel_lst?->sort_definitions($msg) ?? []);
    }

    /**
     * the orders of the rows, the prime order first: the orders that the url asks for, or else
     * the default orders of the table definition (phrase_list::sort_definitions)
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param table_model $model the rows and columns of the table
     * @param phrase_list $context_phr_lst the phrases of the page, whose own sorting wins over the defined orders of all tables
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param user_message $msg to warn of an order that names no column of the table or an unknown
     *                          condition, which keeps the table with the impact order
     * @return array per order the phrase id of the column and the condition (table_orders)
     */
    private function row_orders(array $url_array, table_model $model, phrase_list $context_phr_lst, ?phrase_list $rel_lst, user_message $msg): array
    {
        $result = [];
        $orders = [];
        foreach (table_orders::URL_VARS as $var) {
            if (array_key_exists($var, $url_array)) {
                // user input, which may also be an array e.g. from dlo[]=1
                $value = is_scalar($url_array[$var]) ? (string)$url_array[$var] : '';
                $orders[] = [$value, ...table_orders::parse($value)];
            }
        }
        // a url without any order shows the defined order, a url with a wrong order the impact order;
        // the defined order names its column by a phrase in the language of the page, so the id selects it
        if ($orders == []) {
            foreach ($this->defined_orders($context_phr_lst, $rel_lst, $msg) as [$cond, $col_phr]) {
                $col_id = $col_phr == null ? null : $model->col_id_of_phrase($col_phr);
                $orders[] = [$col_phr?->name() ?? '', $col_id ?? 0, $cond];
            }
        }
        foreach ($orders as [$value, $phr_id, $cond]) {
            if ($cond != null and $model->has_column($phr_id)) {
                $result[] = [$phr_id, $cond];
            } else {
                $msg->add_finding_with_vars(msg_id::TABLE_ORDER_UNKNOWN, [msg_id::VAR_VALUE => $value]);
            }
        }
        return $result;
    }

    /**
     * the columns that hold a value
     *
     * @param array $phr_by_id the column phrases keyed by phrase id in the order they should be shown
     * @param array $all_by_id every groupable phrase keyed by phrase id
     * @param array $val_phr_ids per value id the ids of its groupable phrases
     * @param array $col_order the defined column phrase ids, the most important column first
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param number_format $fmt with the scaling formulas, so that a convertible scaling opens no column of its own
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array per column id the phrase, per column id the phrase ids a value must carry
     *               to belong to it and per value id the id of its column
     */
    private function value_columns(
        array         $phr_by_id,
        array         $all_by_id,
        array         $val_phr_ids,
        array         $col_order,
        ?phrase_list  $rel_lst,
        number_format $fmt,
        user_message  $msg
    ): array
    {
        $col_phr = [];
        $col_parts = [];
        $val_col = [];
        $remaining = $this->lst();
        foreach ($phr_by_id as $id => $phr) {
            // a defined column is shown on the screens its tier says, so only the columns that
            // the data suggests are limited to the number that fit on the widest screen; no
            // break in the loop, so the free column count is checked per phrase
            $defined = in_array($phr->id(), $col_order);
            if ($defined or count($col_phr) < position_types::MAX_SIDE_COLUMNS) {
                $parts = $this->column_parts($phr, $all_by_id);
                [$members, $rest] = $this->split_by_parts($remaining, $parts, $val_phr_ids);
                // a value that names a phrase linked to the column phrase, e.g. the gain of the
                // solution of the climate gas emissions, which is a reason, is about that phrase,
                // so it is left to the phrase column, where the column phrase says only what kind
                // of phrase it names; a linked phrase that is a defined column names no row phrase
                [$members, $rest] = $this->without_values_of_children(
                    $members, $rest, array_diff($rel_lst?->child_ids($phr) ?? [], $col_order));
                // a column shows one measure, so a phrase with values in several units gets
                // one column per unit, the unit of the most relevant value first
                foreach ($this->split_by_unit($members, $phr->id(), $rel_lst, $fmt, $msg) as $unit_members) {
                    $col_id = $this->unit_column_id($id, $col_phr);
                    $col_phr[$col_id] = $phr;
                    $col_parts[$col_id] = $parts;
                    foreach ($unit_members as $val) {
                        $val_col[$val->id()] = $col_id;
                    }
                }
                if ($members != []) {
                    $remaining = $rest;
                }
            }
        }
        // the values that share no column phrase get a last column of their own, so that no
        // value of a shown row is silently dropped; whether that column is needed is decided
        // once the rows are cut, because a value behind the limit is not shown either
        return [$col_phr, $col_parts, $val_col];
    }

    /**
     * the rows of the table with the values of each cell
     *
     * @param array $vals the values shown by the table
     * @param array $val_col per value id the id of its column
     * @param array $col_parts per column id the phrase ids a value must carry to belong to it
     * @param array $all_by_id every groupable phrase keyed by phrase id
     * @param array $phr_col the columns that name a phrase of the row, keyed by column id
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param phrase_list $grp_ctx the phrases assumed by the reader, which name no row
     * @return array per row key the html link list of the row, per row key its phrases, per row
     *               key and column id the values of the cell, per row key and phrase column
     *               id the phrase shown and per row key and phrase column id true if the row
     *               names more than one phrase for that column
     */
    private function table_cells(
        array        $vals,
        array        $val_col,
        array        $col_parts,
        array        $all_by_id,
        array        $phr_col,
        ?phrase_list $rel_lst,
        phrase_list  $grp_ctx
    ): array
    {
        // the phrase ids that belong into each phrase column, read once for the whole table
        $phr_col_children = [];
        foreach ($phr_col as $phr_col_id => $phr) {
            $phr_col_children[$phr_col_id] = $rel_lst->child_ids($phr);
        }
        $row_label = [];
        $row_phr = [];
        $cells = [];
        $entries = [];
        foreach ($vals as $val) {
            $col_id = $val_col[$val->id()] ?? '';
            $ctx = clone $grp_ctx;
            if ($col_id !== '') {
                // the phrases that put the value into its column do not name the row, which
                // for a column of two phrases are both of them e.g. "potential" and "loss"
                foreach ($col_parts[$col_id] as $part_id) {
                    $ctx->add_phrase($all_by_id[$part_id]);
                }
            }
            // a phrase shown in a column of its own does not name the row any more, so it is
            // added to the context before the row key is built, and so is the column phrase,
            // which says only what kind of phrase it is, e.g. "reason" for the climate gas emissions
            $phr_cell = [];
            foreach ($phr_col as $phr_col_id => $col_phr) {
                $child = $this->phrase_of_column($val, $phr_col_children[$phr_col_id]);
                if ($child != null) {
                    $ctx->add_phrase($child);
                    $ctx->add_phrase($col_phr);
                    $phr_cell[$phr_col_id] = $child;
                }
            }
            // the row is named by the phrases that are left after the context and the column
            // phrase, e.g. the year if the columns are inhabitants and area
            $entries[] = [$val, $col_id, $ctx, $phr_cell, $val->grp->phrase_names($ctx)];
        }
        [$phr_cells, $phr_more] = $this->shown_phrases($entries);
        // per cell the most phrases shown that a value of the cell names, e.g. one for the gain of
        // a solution for the reason shown and none for the gain of the solution for the whole problem;
        // a confidence value qualifies a value and is no number of the cell, so it is not counted
        $specific = [];
        foreach ($entries as [$val, $col_id, , $phr_cell, $row_key]) {
            if (!$this->is_confidence($val)
                and !$this->names_other_phrase($phr_cell, $phr_cells[$row_key] ?? [])) {
                $specific[$row_key][$col_id] = max($specific[$row_key][$col_id] ?? 0, count($phr_cell));
            }
        }
        foreach ($entries as [$val, $col_id, $ctx, $phr_cell, $row_key]) {
            if (!key_exists($row_key, $row_label)) {
                $row_label[$row_key] = $val->grp->phrase_link_list($ctx);
                $row_phr[$row_key] = $val->grp->phr_lst()->remove($ctx)->lst();
                $cells[$row_key] = [];
            }
            // a value of a phrase that the row does not show, e.g. the gain of the second
            // solution, is left to the page of the row, so that a reader cannot take its number
            // for a number of the phrase shown, and a value of a wider scope than another value of
            // the cell, e.g. the gain of the solution for the whole problem beside the gain for
            // the reason shown, is left out, so that a cell never shows two numbers of one thing;
            // two values with the same row, column and phrases are shown in the same cell instead
            // of the second one replacing the first, because a variance bound is shown behind its centre;
            // a confidence value often names less than the value it qualifies, e.g. no solution,
            // so it stays in the cell to be the tooltip of that value (see qualifies)
            $other_phrase = $this->names_other_phrase($phr_cell, $phr_cells[$row_key] ?? []);
            $specific_enough = ($this->is_confidence($val)
                or count($phr_cell) == ($specific[$row_key][$col_id] ?? 0));
            if (!$other_phrase and $specific_enough) {
                $cells[$row_key][$col_id][] = $val;
            }
        }
        return [$row_label, $row_phr, $cells, $phr_cells, $phr_more];
    }

    /**
     * @param array $phr_cell per phrase column id the phrase that a value names
     * @param array $shown per phrase column id the phrase that the row shows
     * @return bool true if the value names a phrase that the row does not show, e.g. the second solution
     */
    private function names_other_phrase(array $phr_cell, array $shown): bool
    {
        $result = false;
        foreach ($phr_cell as $phr_col_id => $phr) {
            if ($shown[$phr_col_id]->id() != $phr->id()) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * the phrase that each phrase cell shows: a cell names one phrase, e.g. the solution once
     * although the row has the loss and the gain of the problem; if the values of a row name
     * several, e.g. several reasons of global warming, the phrase of the value with the biggest
     * number is shown, the first one if two numbers are equal, and the cell is marked for ", ..."
     *
     * @param array $entries per value the value, its column, its context, its phrase per phrase column and its row key
     * @return array per row key and phrase column id the phrase shown and per row key and phrase
     *               column id true if the row names more than one phrase for that column
     */
    private function shown_phrases(array $entries): array
    {
        $shown = [];
        $biggest = [];
        $more = [];
        foreach ($entries as [$val, , , $phr_cell, $row_key]) {
            // a text value has no number, so any number of another phrase is bigger
            $nbr = $val->number() ?? -INF;
            foreach ($phr_cell as $phr_col_id => $phr) {
                $current = $shown[$row_key][$phr_col_id] ?? null;
                if ($current != null and $current->id() != $phr->id()) {
                    $more[$row_key][$phr_col_id] = true;
                }
                if ($current == null or $nbr > $biggest[$row_key][$phr_col_id]) {
                    $shown[$row_key][$phr_col_id] = $phr;
                    $biggest[$row_key][$phr_col_id] = $nbr;
                }
            }
        }
        return [$shown, $more];
    }

    /**
     * per value column the phrase ids that select it for a chart or an order: the phrase of the
     * column, the phrase shown in its header and the parts of a triple column, e.g. of "potential
     * loss", "loss" and "potential"
     *
     * @param array $col_phr the columns that hold a value, keyed by column id
     * @param array $col_head per column id the phrase shown in the header of the column
     * @param array $col_parts per column id the phrase ids a value must carry to belong to it
     * @param array $all_by_id every groupable phrase keyed by phrase id
     * @return array per column id the phrase ids of the column
     */
    private function column_phrase_ids_of(array $col_phr, array $col_head, array $col_parts, array $all_by_id): array
    {
        $result = [];
        foreach ($col_phr as $col_id => $phr) {
            $ids = [$phr->id(), $col_head[$col_id]->id()];
            foreach ($col_parts[$col_id] as $part_id) {
                $ids[] = $all_by_id[$part_id]->id();
            }
            $result[$col_id] = array_values(array_unique($ids));
        }
        return $result;
    }

    /**
     * the html table of the rows and columns of table_model
     *
     * @param table_model $model the rows and columns of the table
     * @param user_message $msg to report a problem of the value display
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param array $url_array the url parameters of the page that shows the table
     * @param bool $with_variance true to show the variance behind each number
     * @param bool $with_border false for the borderless table
     * @return string the html code of the table
     */
    private function table_html(
        table_model  $model,
        user_message $msg,
        phrase_list  $context_phr_lst,
        ?phrase_list $rel_lst,
        array        $url_array,
        bool         $with_variance,
        bool         $with_border
    ): string
    {
        $html = new html_base();
        // a defined column is shown even if it is empty, because the reader has asked for
        // it, but the rest column only exists because of the data, so it is shown only if a
        // row that the table shows really has a value without a column
        $rest_col = false;
        foreach ($model->shown_keys as $row_key) {
            if (($model->cells[$row_key][''] ?? []) != []) {
                $rest_col = true;
            }
        }
        // the row column is headed by the phrase that the page phrase is built from, e.g.
        // "problem" for the page phrase "global problem", and stays empty if that phrase is
        // no defined column, because the row phrases differ per row
        $row_head = '';
        if ($model->row_col != null) {
            $row_head = $model->row_col->name_link() . $this->sort_icons($url_array, $model, $model->row_col->id(), false);
        }
        $header = $html->th($row_head);
        // only the color mode shows a bar behind each number, so the html of the other modes has none
        $is_color = $html->is_color_mode();
        $bar_max = $is_color ? $this->bar_scales($model, $msg) : [];
        // the tier of a defined column says on which screens it is shown
        $col_style = [];
        foreach ($model->col_ids as $col_id) {
            $phr = $model->col_phr[$col_id] ?? $model->phr_col[$col_id];
            // a phrase column names a phrase of the row, so it has no unit
            $unit_lst = $model->col_unit[$col_id] ?? new phrase_list();
            $tier = $this->column_tier($col_id, $phr->id(), $rel_lst, $unit_lst->ids());
            $col_style[$col_id] = $this->column_style($tier);
            if ($is_color and array_key_exists($col_id, $model->col_phr)) {
                $col_style[$col_id] = trim($col_style[$col_id] . ' ' . styles::NUMBER);
            }
            $head_phr = $this->column_head($phr, $model->tbl_phr);
            $col_head = $this->column_header($model, $head_phr, $unit_lst);
            // a further column of the same phrase in another unit has no icons, because the
            // url names a column by its phrase, which is the column of the first unit
            if (is_int($col_id)) {
                $col_head .= $this->sort_icons($url_array, $model, $col_id, array_key_exists($col_id, $model->col_phr));
            }
            $header .= $html->th($col_head, '', $col_style[$col_id]);
        }
        if ($rest_col) {
            $header .= $html->th(msg_id::FORM_SUB_TITLE_VALUES->text());
        }
        // the column menu is part of the edit menu of the navbar (columns_menu_items)
        $rows = $html->tr($header);
        // each number opens the calculator that explains it best, so what the calculators refine is read once
        $calc_refines = $rel_lst?->calculator_refines() ?? [];
        foreach ($model->shown_keys as $row_key) {
            $calc_url = $this->row_calculator_url($model, $row_key, $calc_refines, $url_array);
            $row = $html->td($this->row_label($model, $row_key, $calc_url));
            foreach ($model->col_ids as $col_id) {
                // a phrase column names a phrase of the row, a value column its values
                if (array_key_exists($col_id, $model->col_phr)) {
                    $val_lst = $model->cells[$row_key][$col_id] ?? [];
                    $bar = $this->bar_length($val_lst, $bar_max[$col_id] ?? 0.0, $msg);
                    $row .= $this->cell($val_lst,
                        $msg, $url_array, $col_style[$col_id], $with_variance, $calc_refines, $bar);
                } else {
                    $row .= $html->td($this->phrase_cell($model, $row_key, $col_id, $url_array, $rel_lst), $col_style[$col_id]);
                }
            }
            if ($rest_col) {
                $row .= $this->cell($model->cells[$row_key][''] ?? [], $msg, $url_array, '', $with_variance, $calc_refines);
            }
            $rows .= $html->tr($row);
        }
        if ($model->rows_behind > 0) {
            // the empty cells of the more row hide with their column like every other cell
            $pad_styles = array_values(array_intersect_key($col_style, array_flip($model->col_ids)));
            if ($rest_col) {
                $pad_styles[] = '';
            }
            $more_url = $this->more_url($url_array, $model->row_limit, $msg);
            $rows .= $this->tr_more($model->rows_behind, $context_phr_lst, $pad_styles, $more_url);
        }
        return $with_border ? $html->tbl_design($rows, $url_array, $msg) : $html->tbl($rows, styles::TABLE_PUR);
    }

    /**
     * the number of the longest bar per column: the biggest shown number of all columns with the same unit,
     * so that e.g. the bar of a gain can be compared with the bar of a loss
     *
     * @param table_model $model the rows and columns of the table
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array per value column id the biggest number, without the columns that have no common unit
     */
    private function bar_scales(table_model $model, user_message $msg): array
    {
        $unit_max = [];
        $col_unit = [];
        foreach ($model->value_col_ids() as $col_id) {
            $unit_lst = $model->col_unit[$col_id] ?? new phrase_list();
            $unit_ids = $unit_lst->ids();
            // numbers without a common unit cannot be compared
            if ($unit_ids != []) {
                sort($unit_ids);
                $unit = implode(',', $unit_ids);
                $col_unit[$col_id] = $unit;
                foreach ($model->shown_keys as $row_key) {
                    $nbr = $this->bar_number($model->cells[$row_key][$col_id] ?? [], $msg);
                    $unit_max[$unit] = max($unit_max[$unit] ?? 0.0, $nbr);
                }
            }
        }
        return array_map(fn($unit) => $unit_max[$unit] ?? 0.0, $col_unit);
    }

    /**
     * @param array $val_lst the values of the cell
     * @param float $max the number of the longest bar (see bar_scales), 0 for a column without bars
     * @param user_message $msg to report a problem of reading a phrase type
     * @return float|null the length of the bar from 0 to 1 or null if the cell has none
     */
    private function bar_length(array $val_lst, float $max, user_message $msg): ?float
    {
        $result = null;
        if ($max > 0) {
            $nbr = $this->bar_number($val_lst, $msg);
            if ($nbr > 0) {
                $result = $nbr / $max;
            }
        }
        return $result;
    }

    /**
     * @param array $val_lst the values of the cell
     * @param user_message $msg to report a problem of reading a phrase type
     * @return float the number that the bar of the cell shows, 0 for a negative number, a text or several numbers
     */
    private function bar_number(array $val_lst, user_message $msg): float
    {
        $result = 0.0;
        [$centre_lst] = $this->sort_cell_values($val_lst, $msg);
        if (count($centre_lst) == 1) {
            $result = max(0.0, (float)$centre_lst[0]->number());
        }
        return $result;
    }

    /**
     * the calculator that the phrases of a row open: the one of the first number of the row that
     * has one, e.g. the loss calculator of global warming, because the first number is the most
     * important one of the row; a row phrase with its own calculator view opens it by its name link
     *
     * @param table_model $model the rows and columns of the table
     * @param string $row_key the key of the row
     * @param array $calc_refines per phrase id of a calculator its view and the phrases that it refines (phrase_list::calculator_refines)
     * @param array $url_array the url parameters of the page that shows the table, for the back link
     * @return string the url of the calculator of the first number that has one, '' if none has
     */
    private function row_calculator_url(table_model $model, string $row_key, array $calc_refines, array $url_array): string
    {
        $result = '';
        // the numbers without a column are in the last column
        foreach ([...$model->col_ids, ''] as $col_id) {
            foreach ($model->cells[$row_key][$col_id] ?? [] as $val) {
                if ($result == '') {
                    $result = $val->phr_lst()->calculator_url($calc_refines, $url_array);
                }
            }
        }
        return $result;
    }

    /**
     * @param table_model $model the rows and columns of the table
     * @param string $row_key the key of the row
     * @param string $calc_url the calculator of the row, which every phrase of the row opens, '' for the page of each phrase
     * @return string the html code of the phrases that name the row
     */
    private function row_label(table_model $model, string $row_key, string $calc_url): string
    {
        $result = $model->row_label[$row_key];
        if ($calc_url != '') {
            $phr_lst = new phrase_list();
            $phr_lst->set_lst($model->shown_lst($model->row_phr[$row_key]));
            $result = $phr_lst->name_link_list(null, $calc_url);
        }
        return $result;
    }

    /**
     * the content of a phrase cell: the phrase of the row for the column with the biggest number,
     * e.g. the reason of global warming that causes the biggest loss, and ", ..." if the row
     * or the triple that lists them, e.g. "global warming solution", names more of them, which
     * links to the table of them if the definitions name one, e.g. the table page of "global
     * warming reason", else to the page of the row; the "..." is the more relevant link, but
     * small, so the phrase in front of it opens the same page
     *
     * @param table_model $model the rows and columns of the table
     * @param string $row_key the key of the row
     * @param int|string $col_id the id of the phrase column
     * @param array $url_array the url parameters of the page that shows the table, for the back link
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @return string the html code of the cell content, '' if the row names no phrase for the column
     */
    private function phrase_cell(
        table_model  $model,
        string       $row_key,
        int|string   $col_id,
        array        $url_array,
        ?phrase_list $rel_lst
    ): string
    {
        // the phrase in the language of the page, which has the id of the phrase of the number
        $cell_phr = $model->shown($model->phr_cells[$row_key][$col_id] ?? null);
        $result = $cell_phr?->name_link() ?? '';
        $row_phr = array_values($model->row_phr[$row_key] ?? [])[0] ?? null;
        $lst_phr = null;
        if ($result != '' and $row_phr != null) {
            $lst_phr = $this->column_list_phrase($rel_lst, $model->phr_col[$col_id], $row_phr);
        }
        // the list triple can name more phrases than the values of the row, e.g. a solution of
        // global warming whose gain belongs to a reason and is therefore no number of the row
        $more = ($model->phr_cells_more[$row_key][$col_id] ?? false);
        if ($lst_phr != null and count($rel_lst->child_ids($lst_phr)) > 1) {
            $more = true;
        }
        if ($more and $row_phr != null) {
            $html = new html_base();
            $url = $row_phr->phrase_page_url($url_array);
            if ($lst_phr != null) {
                // the table is a phrase page, so it is called with the phrase id, which is negative for a triple
                $url = $html->url_back(views::TABLE, $lst_phr->id(), $url_array);
            }
            $result = $cell_phr?->name_link_to($url) ?? '';
            $result .= ', ' . $html->ref($url, msg_id::THREE_POINTS->text(), msg_id::TABLE_MORE_PHRASES_TIP->text());
        }
        return $result;
    }

    /**
     * the triple that names the phrases of a column for one row, e.g. "global warming reason" for
     * the reasons of global warming, whose table page shows them
     *
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param phrase $col_phr the phrase of the column e.g. "reason"
     * @param phrase $row_phr the phrase of the row e.g. "global warming"
     * @return phrase|null the triple "<column phrase> of <row phrase>" or null if the list has none
     */
    private function column_list_phrase(?phrase_list $rel_lst, phrase $col_phr, phrase $row_phr): ?phrase
    {
        $result = null;
        // by id, because the row phrase is a phrase of a number, which the api sends in the default language
        foreach ($rel_lst?->column_list_phrases([$col_phr->id()])->lst() ?? [] as $lst_phr) {
            if ($result == null and $row_phr->id() != 0 and $lst_phr->obj()->get_to()?->id() == $row_phr->id()) {
                $result = $lst_phr;
            }
        }
        return $result;
    }

    /**
     * true if the phrase describes the number instead of the row or the column
     *
     * the scaling, the measure, the percent format and the factor all belong to the value, e.g.
     * "35.2 billion HTP", "10 percent" or "13.2 x", so such a phrase is shown once in the column
     * header behind the phrase that names the column and never heads a column of its own; the
     * same holds for what is measured e.g. the "GDP" of "0.3 percent GDP", which is no unit but
     * describes the number as well (phrase type "measure non unit")
     *
     * @param phrase $phr the phrase to check
     * @return bool true if the phrase is a unit of the number
     */
    private function is_unit(phrase $phr, user_message $msg): bool
    {
        // a phrase without an id is not yet in the database, so it cannot be told apart by its id
        $id = $phr->id();
        if ($id != 0 and array_key_exists($id, $this->unit_by_id)) {
            $result = $this->unit_by_id[$id];
        } else {
            $result = (
                $phr->is_scaling($msg)
                or $phr->is_measure($msg)
                or $phr->is_percent($msg)
                or $phr->is_factor($msg)
                or $phr->is_measure_non_unit($msg));
            if ($id != 0) {
                $this->unit_by_id[$id] = $result;
            }
        }
        return $result;
    }

    /**
     * the phrases that a table neither names a row nor a column by
     *
     * a unit describes the number and is shown with it (e.g. "35.2 billion HTP"), so like the
     * phrase of the page it says nothing about the row; the target layout in the view-validation
     * of solution_prio.json names the unit in the column header instead
     *
     * a marker like "low", "high" or "assumed" says how a number is stated and not what it is
     * about, so it names no row either; a variance bound is shown behind its centre value (see
     * cell) and the estimate qualifier as the tooltip of the cell
     *
     * a phrase that every value carries describes the whole table, so the header names it once
     * and it says as little about a single row as the phrase of the page
     *
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param phrase_list $tbl_phr the phrases that every value of this list carries
     * @return phrase_list the assumed phrases plus every unit, marker and all-value phrase
     */
    private function context_with_units(
        phrase_list  $context_phr_lst,
        user_message $msg,
        phrase_list  $tbl_phr
    ): phrase_list
    {
        $result = clone $context_phr_lst;
        foreach ($this->lst() as $val) {
            foreach ($val->grp->phr_lst()->lst() as $phr) {
                // the same unit is used by many values, so a repeat is expected and no double
                if (!$result->has_id($phr->id())) {
                    if ($this->is_unit($phr, $msg) or $this->is_marker($phr, $msg)) {
                        $result->add_phrase($phr);
                    }
                }
            }
        }
        foreach ($tbl_phr->lst() as $phr) {
            if (!$result->has_id($phr->id())) {
                $result->add_phrase($phr);
            }
        }
        return $result;
    }

    /**
     * the phrases that every value of this list carries, e.g. "potential" in a table of the
     * potential loss and the potential gain of each problem
     *
     * such a phrase cannot tell one row from another, so the table header names it once instead
     * of every row repeating it; a single value shares all its phrases with itself, which would
     * leave its row without a name, so a list of one value has no shared phrase
     *
     * a value carries a phrase also as a part of one of its triples, e.g. "potential" of the
     * triples "potential loss" and "potential gain" (see docs/llm/json_structure.md)
     *
     * @param array $col_order the defined column phrase ids, the leftmost column first
     * @return phrase_list the phrases of the first value that every other value carries too
     */
    private function phrases_of_every_value(array $col_order): phrase_list
    {
        $result = new phrase_list();
        if (count($this->lst()) > 1) {
            $shared = $this->phrases_of_all($this->lst());
            $candidates = clone $shared;
            foreach ($this->triple_parts_of_all($shared)->lst() as $part) {
                if (!$candidates->has_id($part->id())) {
                    $candidates->add_phrase($part);
                }
            }
            foreach ($candidates->lst() as $phr) {
                // a defined column shows its phrase in the column header already, so the reader
                // sees it there instead of in the table header
                if (!in_array($phr->id(), $col_order)) {
                    $result->add_phrase($phr);
                }
            }
        }
        return $result;
    }

    /**
     * the phrases that every value of this list carries as a part of one of its triples
     *
     * a triple that every value carries is named as a whole, so its parts are left out, else a
     * table of the values of "Zurich (city)" would also name "Zurich" and "city" in the header
     *
     * @param phrase_list $shared the phrases that every value carries as they are
     * @return phrase_list the parts of the triples of the first value that every other value carries too
     */
    private function triple_parts_of_all(phrase_list $shared): phrase_list
    {
        $result = new phrase_list();
        $val_lst = $this->lst();
        $first = array_shift($val_lst);
        if ($first != null) {
            // the parts of the first value that the values so far all carry; a value can only
            // remove a part, so the values after the last part are not split anymore
            $parts = $this->triple_parts($first, $shared);
            foreach ($val_lst as $val) {
                if ($parts != []) {
                    $parts = array_intersect_key($parts, $this->triple_parts($val, $shared));
                }
            }
            foreach ($parts as $part) {
                $result->add_phrase($part);
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result whose triples are split into their parts
     * @param phrase_list $shared the triples that every value carries and that are therefore not split
     * @return array the from and to phrases of the other triples of the value keyed by phrase id
     */
    private function triple_parts(sandbox_value $val, phrase_list $shared): array
    {
        $result = [];
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if ($phr->is_triple() and !$shared->has_id($phr->id())) {
                foreach ([$phr->obj()->get_from(), $phr->obj()->get_to()] as $part) {
                    // a triple sent with its name only has empty parts, which name nothing
                    if ($this->is_known($part) and !array_key_exists($part->id(), $result)) {
                        $result[$part->id()] = $part;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * the phrases that every one of the given values carries
     *
     * @param array $val_lst the values to compare e.g. the values of one column
     * @return phrase_list the phrases of the first value that every other value carries too
     */
    private function phrases_of_all(array $val_lst): phrase_list
    {
        $result = new phrase_list();
        $first = array_shift($val_lst);
        if ($first != null) {
            foreach ($first->grp->phr_lst()->lst() as $phr) {
                $shared = true;
                foreach ($val_lst as $val) {
                    if (!$val->grp->phr_lst()->has_id($phr->id())) {
                        $shared = false;
                    }
                }
                if ($shared) {
                    $result->add_phrase($phr);
                }
            }
        }
        return $result;
    }

    /**
     * per value column the scaling and measure phrases that every value of that column carries
     *
     * the unit describes the number and is the same for the whole column, so the column header
     * names it once instead of every row repeating it, e.g. "loss (trillion EUR)"
     *
     * @param array $col_phr the columns that hold a value, keyed by phrase id
     * @param array $val_col per value id the id of the column the value belongs to
     * @return array per column id the unit phrases of that column, the scaling first
     */
    private function column_units(array $col_phr, array $val_col, user_message $msg): array
    {
        $result = [];
        foreach (array_keys($col_phr) as $col_id) {
            $col_val_lst = [];
            foreach ($this->lst() as $val) {
                // a confidence value follows the value it qualifies into the column, but it
                // states a share and not the number of the column, so its unit is left out
                if (($val_col[$val->id()] ?? '') == $col_id and !$this->is_confidence($val)) {
                    $col_val_lst[] = $val;
                }
            }
            $shared = $this->phrases_of_all($col_val_lst);
            $unit_lst = new phrase_list();
            // the scaling comes first, so the header reads like the number e.g. "trillion EUR"
            foreach ($shared->lst() as $phr) {
                if ($phr->is_scaling($msg)) {
                    $unit_lst->add_phrase($phr);
                }
            }
            // every other unit follows the scaling, e.g. the measure "EUR" of "trillion EUR"
            foreach ($shared->lst() as $phr) {
                if ($this->is_unit($phr, $msg) and !$phr->is_scaling($msg)) {
                    $unit_lst->add_phrase($phr);
                }
            }
            $result[$col_id] = $unit_lst;
        }
        return $result;
    }

    /**
     * the names shown in the headers of the given columns, each name once, because a further
     * unit column of a phrase has the same header name as its first unit column
     *
     * @param table_model $model with the phrases in the language of the page
     * @param array $col_ids the ids of the columns in the order they are shown
     * @param array $col_phr the value column phrases by column id
     * @param array $phr_col the phrase column phrases by column id
     * @param phrase_list $tbl_phr the phrases that the table header names for every value
     * @return array the header names e.g. "loss" and "gain"
     */
    private function column_head_names(
        table_model $model,
        array       $col_ids,
        array       $col_phr,
        array       $phr_col,
        phrase_list $tbl_phr
    ): array
    {
        $names = [];
        foreach ($col_ids as $col_id) {
            $phr = $col_phr[$col_id] ?? $phr_col[$col_id];
            $names[] = $model->shown($this->column_head($phr, $tbl_phr))->name();
        }
        return array_values(array_unique($names));
    }

    /**
     * the phrase that heads the column of the given phrase
     *
     * a triple whose part the table header names already is headed by its other part, e.g. the
     * column of "potential loss" by "loss" if the header names "potential" for every value
     *
     * @param phrase $phr the phrase of the column
     * @param phrase_list $tbl_phr the phrases that the table header names for every value
     * @return phrase the phrase shown in the column header
     */
    private function column_head(phrase $phr, phrase_list $tbl_phr): phrase
    {
        $result = $phr;
        if ($phr->is_triple()) {
            $from = $phr->obj()->get_from();
            $to = $phr->obj()->get_to();
            if ($this->is_known($from) and $this->is_known($to)) {
                if ($tbl_phr->has_id($to->id())) {
                    $result = $from;
                } elseif ($tbl_phr->has_id($from->id())) {
                    $result = $to;
                }
            }
        }
        return $result;
    }

    /**
     * @param phrase|null $phr a part of a triple
     * @return bool true if the part is a phrase with an id and a name, so that it can name a table or a column
     */
    private function is_known(?phrase $phr): bool
    {
        return $phr != null and $phr->id() != 0 and $phr->name() != '';
    }

    /**
     * the content of one column header cell
     *
     * the unit is separated from the phrases that name the column by a translatable word, so
     * that the header reads like a sentence e.g. "cost in trillion EUR"
     *
     * @param table_model $model with the phrases in the language of the page
     * @param phrase $phr the phrase that heads the column
     * @param phrase_list $unit_lst the unit phrases of that column, empty if it has no common unit
     * @return string the html of the header cell e.g. 'cost in trillion EUR'
     */
    private function column_header(table_model $model, phrase $phr, phrase_list $unit_lst): string
    {
        $result = $model->shown($phr)->name_link();
        $unit_html = '';
        foreach ($unit_lst->lst() as $unit_phr) {
            // the parts of a unit are read as one term, so a space and not a comma joins them
            if ($unit_html != '') {
                $unit_html .= ' ';
            }
            // the column names a number, so the unit needs no qualifier e.g. "Billion" for "Billion (Skalierung)"
            $unit_html .= $model->shown($unit_phr)->name_link_short();
        }
        if ($unit_html != '') {
            $result .= ' ' . msg_id::VALUE_TBL_UNIT->text() . ' ' . $unit_html;
        }
        return $result;
    }

    /**
     * true if the phrase says how a number is stated instead of what it is about
     *
     * @param phrase $phr the phrase to check
     * @param user_message $msg to report a missing phrase type list
     * @return bool true for a variance bound tag, the confidence or a value quality, which is shown
     *              as a mark behind the number (see sandbox_value::quality_mark)
     */
    private function is_marker(phrase $phr, user_message $msg): bool
    {
        return in_array($phr->name(), words::VALUE_MARKERS) or $phr->is_value_quality($msg);
    }

    /**
     * one table cell with the values of one row and column
     *
     * a value tagged with a variance bound e.g. "variance low (system)" is a bound of the value
     * with the same other phrases, so it is shown behind that centre value as "centre (low – high)" instead of
     * as a value of its own (see the view-validation of solution_prio.json); a bound without a
     * centre is shown like a value, so that nothing is lost; the estimate qualifier of a value
     * is the tooltip of the cell, because the table is about the numbers and not about how they
     * have been stated
     *
     * a value tagged "confidence" says how sure the value it qualifies is, so it is the tooltip
     * of that value and no value of its own; one that qualifies no value of the cell is shown
     * like a value, so that nothing is lost
     *
     * @param array $val_lst the values of the cell
     * @param user_message $msg to report a problem of the value display
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style the css class of the column, which hides it on the screens its tier excludes
     * @param bool $with_variance false to leave out the variance bounds of the simple table
     * @param array $calc_refines per phrase id of a calculator its view and the phrases that it refines, so that each number opens the calculator that explains it best
     * @param float|null $bar the length of the bar behind the number from 0 to 1, null for no bar
     * @return string the html of the cell, the centre values separated by a comma
     */
    private function cell(
        array        $val_lst,
        user_message $msg,
        array        $url_arr,
        string       $style,
        bool         $with_variance = true,
        array        $calc_refines = [],
        ?float       $bar = null
    ): string
    {
        $html = new html_base();
        [$centre_lst, $bound, $conf_lst, $title_lst] = $this->sort_cell_values($val_lst, $msg);
        // a simple table shows the numbers only, so the variance bounds are left out here
        // and shown by the full table that the edit menu of the navbar links to
        if (!$with_variance) {
            $bound = [];
        }
        $txt_lst = [];
        $conf_used = [];
        foreach ($centre_lst as $val) {
            // each number has its own tooltip e.g. a bound its calculation, so that the reader
            // sees which number the tooltip explains; the cell title keeps only the qualifiers
            $txt = $val->value_edit($msg, $url_arr, $calc_refines);
            $key = $this->variance_key($val);
            if (array_key_exists($key, $bound)) {
                $txt .= $this->variance_html($bound[$key], $msg, $url_arr, $calc_refines);
                unset($bound[$key]);
            }
            foreach ($conf_lst as $conf_key => $conf_val) {
                if ($this->qualifies($conf_val, $val, $msg)) {
                    $title_lst[] = words::CONFIDENCE . ' ' . $conf_val->value($msg);
                    $conf_used[] = $conf_key;
                }
            }
            $txt_lst[] = $txt;
        }
        // a bound without a centre is shown like a value, so that nothing is lost
        foreach ($bound as $bound_by_word) {
            foreach ($bound_by_word as $val) {
                $txt_lst[] = $val->value_edit($msg, $url_arr, $calc_refines);
            }
        }
        // the same for a confidence value that qualifies no value of this cell
        foreach ($conf_lst as $conf_key => $conf_val) {
            if (!in_array($conf_key, $conf_used)) {
                $txt_lst[] = $conf_val->value_edit($msg, $url_arr, $calc_refines);
            }
        }
        $title = implode(', ', array_unique($title_lst));
        return $html->td(implode(', ', $txt_lst), $style, 0, $title, $bar);
    }

    /**
     * the variance shown behind a centre value e.g. " (-1.25% – -0.87%)", the shared format of the
     * table cells and the grouped value lists
     *
     * @param array $bound the bounds of one centre value keyed by the variance bound triple name
     * @param user_message $msg to report a problem of the value display
     * @param array $url_arr the url vars of the calling page for the back link
     * @param array $calc_refines per phrase id of a calculator its view and the phrases that it refines, so that each bound opens the calculator that explains it best
     * @return string the html of the variance in brackets
     */
    private function variance_html(array $bound, user_message $msg, array $url_arr, array $calc_refines = []): string
    {
        // a variance normally has both bounds, but a missing one leaves its place empty
        $low = $bound[triples::SYSTEM_VARIANCE_LOW] ?? null;
        $high = $bound[triples::SYSTEM_VARIANCE_HIGH] ?? null;
        // a bound has the quality of its centre value, which shows the mark once
        $low_txt = $low?->value_edit_link($msg, $url_arr, $calc_refines) ?? '';
        $high_txt = $high?->value_edit_link($msg, $url_arr, $calc_refines) ?? '';
        return self::VARIANCE_START . $low_txt . self::VARIANCE_SEP . $high_txt . self::VARIANCE_END;
    }

    /**
     * sort the values of a cell into the centre values, the variance bounds, the confidence values
     * and the qualifiers shown as the tooltip of the cell
     *
     * @param array $val_lst the values of the cell
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array [the centre values, the bounds keyed by variance key and variance bound,
     *                the confidence values, the qualifier names]
     */
    private function sort_cell_values(array $val_lst, user_message $msg): array
    {
        $centre_lst = [];
        $bound = [];
        $conf_lst = [];
        $qualifier_lst = [];
        foreach ($val_lst as $val) {
            $var_bound = $this->variance_bound($val);
            if ($this->is_confidence($val)) {
                $conf_lst[] = $val;
            } elseif ($var_bound == '') {
                $centre_lst[] = $val;
            } else {
                $bound[$this->variance_key($val)][$var_bound] = $val;
            }
            foreach ($val->grp->phr_lst()->lst() as $phr) {
                $is_new = !in_array($phr->name(), $qualifier_lst);
                if (in_array($phr->name(), words::QUALIFIERS) and $is_new) {
                    $qualifier_lst[] = $phr->name();
                }
            }
        }
        return [$centre_lst, $bound, $conf_lst, $qualifier_lst];
    }

    /**
     * @param sandbox_value $val the value or result to check
     * @param string $name the phrase name to look for
     * @return bool true if a phrase of the value has the given name
     */
    private function has_phrase_name(sandbox_value $val, string $name): bool
    {
        return in_array($name, $val->grp->phr_lst()->names());
    }

    /**
     * true if the value says how sure another value is instead of stating a number of its own
     *
     * such a value is shown as the tooltip of the value with the same subject (see cell), so it
     * is neither a value of a cell nor does its unit, which is always a share, name the column
     *
     * @param sandbox_value $val the value or result to check
     * @return bool true if the value states a confidence
     */
    private function is_confidence(sandbox_value $val): bool
    {
        return $this->has_phrase_name($val, words::CONFIDENCE);
    }

    /**
     * @param sandbox_value $val the value or result to describe
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array the phrase names of the value without the markers and units, which is what a
     *               value shares with its confidence value
     */
    private function subject_names(sandbox_value $val, user_message $msg): array
    {
        $names = [];
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if (!$this->is_marker($phr, $msg) and !$this->is_unit($phr, $msg)) {
                $names[] = $phr->name();
            }
        }
        return $names;
    }

    /**
     * true if the given confidence value says how sure the given value is
     *
     * the qualified value names all subject phrases of the confidence value and often more, e.g.
     * the confidence of the "initial effort" of a problem qualifies the effort of the solution of
     * that problem, which names the solution too (see solution_prio.json), so a confidence value
     * that names less than the value it qualifies is still matched
     *
     * @param sandbox_value $conf_val the confidence value
     * @param sandbox_value $val the value or result that the confidence value may qualify
     * @param user_message $msg to report a problem of reading a phrase type
     * @return bool true if the value carries all subject phrases of the confidence value
     */
    private function qualifies(sandbox_value $conf_val, sandbox_value $val, user_message $msg): bool
    {
        return array_diff(
                $this->subject_names($conf_val, $msg),
                $this->subject_names($val, $msg)) == [];
    }

    /**
     * @param sandbox_value $val the value or result to key
     * @param number_format $fmt with the scaling formulas
     * @return string the phrase ids of the unit phrases of the value, encoded like the variance key, so
     *                that the values of one measure share the key e.g. of "trillion EUR"; without a
     *                scaling that can be converted, because convert_to_column_scaling converts it; ids,
     *                because column_tier compares them with the units of a definition in the language of the page
     */
    private function unit_key(sandbox_value $val, number_format $fmt, user_message $msg): string
    {
        $ids = [];
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if ($this->is_unit($phr, $msg) and !$this->is_convertible_scaling($phr, $fmt, $msg)) {
                $ids[] = $phr->id();
            }
        }
        sort($ids);
        return json_encode($ids);
    }

    /**
     * @param phrase $phr a phrase of a value e.g. "billion"
     * @param number_format $fmt with the scaling formulas
     * @param user_message $msg to report a problem of reading a phrase type
     * @return bool true if the phrase is a scaling that a formula scales to one, so that its numbers can be converted
     */
    private function is_convertible_scaling(phrase $phr, number_format $fmt, user_message $msg): bool
    {
        return $phr->is_scaling($msg) and $fmt->scaling_to_one($phr) !== null;
    }

    /**
     * replace each number of a column whose scaling differs from the scaling of most numbers of the column by a copy
     * in that scaling, e.g. 1'800 billion EUR by 1.8 trillion EUR, so that the cells, the csv, the sorting and the
     * charts compare the numbers of a column directly; the values themselves stay unchanged for the page cache
     *
     * @param array $val_col per value id the id of its column
     * @param number_format $fmt with the scaling formulas
     * @param user_message $msg to report a problem of reading a phrase type
     * @return bool true if at least one number has been converted, so that the rows need to be ordered again
     */
    private function convert_to_column_scaling(array $val_col, number_format $fmt, user_message $msg): bool
    {
        $leads = $this->lead_scalings($val_col, $msg);
        $result = false;
        $lst = [];
        foreach ($this->lst() as $val) {
            $col_id = $val_col[$val->id()] ?? '';
            // a confidence value is a share, which has no scaling (see split_by_unit)
            if (array_key_exists($col_id, $leads) and !$this->is_confidence($val)) {
                $cnv = $this->in_scaling($val, $leads[$col_id], $fmt, $msg);
                if ($cnv != null) {
                    $val = $cnv;
                    $result = true;
                }
            }
            $lst[] = $val;
        }
        if ($result) {
            $this->set_lst($lst);
        }
        return $result;
    }

    /**
     * @param array $val_col per value id the id of its column
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array per id of a column with more than one scaling the scaling of most of its numbers, the first in
     *               the order of the impact if two scalings have as many numbers, null for the numbers without scaling
     */
    private function lead_scalings(array $val_col, user_message $msg): array
    {
        $counts = [];
        $scalings = [];
        foreach ($this->lst() as $val) {
            $col_id = $val_col[$val->id()] ?? '';
            if ($col_id !== '' and !$this->is_confidence($val)) {
                $scl = $this->scaling_of($val, $msg);
                $name = '';
                if ($scl != null) {
                    $name = $scl->name();
                }
                $counts[$col_id][$name] = ($counts[$col_id][$name] ?? 0) + 1;
                $scalings[$col_id][$name] = $scl;
            }
        }
        $result = [];
        foreach ($counts as $col_id => $by_name) {
            if (count($by_name) > 1) {
                $lead_name = array_search(max($by_name), $by_name);
                $result[$col_id] = $scalings[$col_id][$lead_name];
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a number of the column
     * @param phrase|null $target the scaling of the column e.g. "trillion", null for the numbers without scaling
     * @param number_format $fmt with the scaling formulas
     * @param user_message $msg to report a problem of reading a phrase type
     * @return sandbox_value|null a copy of the value in the target scaling e.g. 1.8 trillion EUR for 1'800 billion EUR
     *                            or null if the value has the target scaling, no number or no factor to one
     */
    private function in_scaling(sandbox_value $val, ?phrase $target, number_format $fmt, user_message $msg): ?sandbox_value
    {
        $result = null;
        $own = $this->scaling_of($val, $msg);
        $own_to_one = $this->to_one($own, $fmt);
        $target_to_one = $this->to_one($target, $fmt);
        $is_other = ($own?->name() != $target?->name());
        $can_convert = ($own_to_one !== null and $target_to_one !== null and $val->number() !== null);
        if ($is_other and $can_convert) {
            $result = clone $val;
            $result->number = $val->number() * $own_to_one / $target_to_one;
            $result->grp = $this->group_in_scaling($val->grp, $own, $target);
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value or result
     * @param user_message $msg to report a problem of reading a phrase type
     * @return phrase|null the scaling of the number e.g. "billion" or null if the number has none
     */
    private function scaling_of(sandbox_value $val, user_message $msg): ?phrase
    {
        $result = null;
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if ($result == null and $phr->is_scaling($msg)) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * @param phrase|null $scaling a scaling e.g. "billion" or null for a number without scaling
     * @param number_format $fmt with the scaling formulas
     * @return float|null the factor to one e.g. 1000000000 for billion, 1 without scaling and null if it is unknown
     */
    private function to_one(?phrase $scaling, number_format $fmt): ?float
    {
        $result = 1.0;
        if ($scaling != null) {
            $result = $fmt->scaling_to_one($scaling);
        }
        return $result;
    }

    /**
     * @param group $grp the phrases of a number
     * @param phrase|null $own the scaling of the number, null if it has none
     * @param phrase|null $target the scaling of the converted number, null for a number without scaling
     * @return group a copy of the phrases with the target scaling instead of the own scaling
     */
    private function group_in_scaling(group $grp, ?phrase $own, ?phrase $target): group
    {
        $phrases = [];
        foreach ($grp->lst() as $phr) {
            if ($own == null or $phr->name() != $own->name()) {
                $phrases[] = $phr;
            }
        }
        if ($target != null) {
            $phrases[] = $target;
        }
        $result = clone $grp;
        $result->set_lst($phrases);
        return $result;
    }

    /**
     * split the values of one column phrase into the values of each unit, e.g. the potential
     * loss in trillion EUR and the potential loss in percent HTP, because a column shows one
     * measure; the table with the major tier only shows the leading unit (see columns_of_tiers),
     * so the unit that a column definition puts in the higher tier leads, e.g. the potential
     * gain in EUR before the gain in HTP; among units of the same tier the unit with the most
     * values leads, e.g. the potential loss in trillion EUR of every problem and not the one
     * potential loss in HTP of a single problem, which has the bigger number; units with the
     * same tier and number of values keep the order of the impact
     *
     * a confidence value is a share whatever the unit of the value it qualifies, so it follows
     * the value with the same subject instead of its own unit (see cell)
     *
     * @param array $members the values of the column phrase in the order of the impact
     * @param int $phr_id the phrase id of the column phrase e.g. of "potential gain"
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the column definitions
     * @param number_format $fmt with the scaling formulas, so that a convertible scaling opens no column of its own
     * @param user_message $msg to report a problem of reading a phrase type
     * @return array per unit the values of that unit, the leading unit first
     */
    private function split_by_unit(
        array         $members,
        int           $phr_id,
        ?phrase_list  $rel_lst,
        number_format $fmt,
        user_message  $msg
    ): array
    {
        $result = [];
        $conf_lst = [];
        foreach ($members as $val) {
            if ($this->is_confidence($val)) {
                $conf_lst[] = $val;
            } else {
                $result[$this->unit_key($val, $fmt, $msg)][] = $val;
            }
        }
        $level = [];
        foreach (array_keys($result) as $unit_key) {
            $level[$unit_key] = $this->tier_level($rel_lst?->column_tier($phr_id, json_decode($unit_key)) ?? '');
        }
        // the higher tier first and then the most values; a stable sort, so units with the same
        // tier and number of values keep the impact order
        $lead_first = fn(string $a, string $b) => [$level[$a], count($result[$b])] <=> [$level[$b], count($result[$a])];
        uksort($result, $lead_first);
        // the subject names of each value are created once and not again for each confidence value
        $subjects = [];
        if ($conf_lst != []) {
            foreach ($result as $unit_members) {
                foreach ($unit_members as $val) {
                    $subjects[spl_object_id($val)] = $this->subject_names($val, $msg);
                }
            }
        }
        // a confidence value qualifies a value but never another confidence value, so the placed
        // confidence values are not added to the values that are searched
        $val_by_unit = $result;
        foreach ($conf_lst as $conf_val) {
            $found = $this->unit_of_qualified($val_by_unit, $conf_val, $subjects, $msg);
            // a confidence value that qualifies no value of the column keeps its own unit, where
            // it is shown like a value instead of a tooltip (see cell), so that it is not lost
            if ($found == '') {
                $found = $this->unit_key($conf_val, $fmt, $msg);
            }
            $result[$found][] = $conf_val;
        }
        return $result;
    }

    /**
     * the unit of the values that the given confidence value qualifies
     *
     * @param array $unit_lst per unit the values of that unit collected so far
     * @param sandbox_value $conf_val the confidence value to place
     * @param array $subjects per value object id the subject names of the value (see subject_names)
     * @param user_message $msg to report a problem of reading a phrase type
     * @return string the unit key of the qualified values or an empty string if none is qualified
     */
    private function unit_of_qualified(
        array         $unit_lst,
        sandbox_value $conf_val,
        array         $subjects,
        user_message  $msg
    ): string
    {
        $result = '';
        // the qualified value names all subject phrases of the confidence value (see qualifies)
        $conf_names = $this->subject_names($conf_val, $msg);
        // the first unit with a qualified value wins, so the confidence follows the leading unit
        foreach ($unit_lst as $unit_key => $unit_members) {
            foreach ($unit_members as $val) {
                if ($result == '' and $this->subject_qualifies($conf_names, $val, $subjects)) {
                    $result = $unit_key;
                }
            }
        }
        return $result;
    }

    /**
     * true if the given value carries all subject phrases of a confidence value, like qualifies
     * but with the subject names created upfront
     *
     * @param array $conf_names the subject names of the confidence value
     * @param sandbox_value $val the value that the confidence value may qualify
     * @param array $subjects per value object id the subject names of the value (see subject_names)
     * @return bool true if the value carries all subject phrases of the confidence value
     */
    private function subject_qualifies(array $conf_names, sandbox_value $val, array $subjects): bool
    {
        return array_diff($conf_names, $subjects[spl_object_id($val)]) == [];
    }

    /**
     * the id of the next column of the given phrase: the phrase id for the first column and the
     * phrase id joined with a counter for a further column of the same phrase in another unit
     *
     * @param int|string $id the phrase id of the column
     * @param array $col_phr the columns opened so far, keyed by column id
     * @return int|string the id of the column to open
     */
    private function unit_column_id(int|string $id, array $col_phr): int|string
    {
        $result = $id;
        $i = 1;
        while (array_key_exists($result, $col_phr)) {
            $result = $id . self::UNIT_COLUMN_SEP . $i;
            $i++;
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result to check
     * @return string the variance bound of the value e.g. "variance low (system)", or an empty string for a centre value
     */
    private function variance_bound(sandbox_value $val): string
    {
        $result = '';
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if (in_array($phr->name(), triples::VARIANCE_BOUNDS)) {
                $result = $phr->name();
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result to key
     * @return string the phrase names of the value without the variance bound, which a centre value
     *                shares with its bounds; encoded, so that a comma in a name cannot join two
     *                different phrase sets to the same key
     */
    private function variance_key(sandbox_value $val): string
    {
        $names = array_diff($val->grp->phr_lst()->names(), triples::VARIANCE_BOUNDS);
        sort($names);
        return json_encode(array_values($names));
    }

    /**
     * the phrase that heads the column with the row names
     *
     * the rows of a table are the children of the page phrase, so the page phrase says what they
     * are: the rows of "global problem" are problems, and because the triple "global problem" is
     * built from "problem", that word heads the row column as soon as it is a defined column
     *
     * @param phrase_list $context_phr_lst the phrases assumed by the reader e.g. the phrase of the page
     * @param array $col_order the defined column phrase ids, the most important column first
     * @return phrase|null the phrase to head the row column or null if the page phrase names none
     */
    private function row_column(phrase_list $context_phr_lst, array $col_order): ?phrase
    {
        $result = null;
        foreach ($context_phr_lst->lst() as $phr) {
            if ($result == null and $phr->is_triple()) {
                $from = $phr->obj()->get_from();
                if ($from != null and in_array($from->id(), $col_order)) {
                    $result = $from;
                }
            }
        }
        return $result;
    }

    /**
     * the defined columns without the phrase that names the rows and without the triples built
     * from it, e.g. without "reason" and "potential loss of reason" on the reasons page, so that
     * the loss of a reason is in the column "potential loss"
     *
     * @param array $col_order the defined column phrase ids, the most important column first
     * @param phrase|null $row_col the phrase that heads the row column or null to keep every column
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @return array the defined column phrase ids that can head a column of the table
     */
    private function without_row_column(array $col_order, ?phrase $row_col, ?phrase_list $rel_lst): array
    {
        $result = [];
        $col_phr_lst = $rel_lst?->column_phrases() ?? [];
        foreach ($col_order as $phr_id) {
            $phr = $col_phr_lst[$phr_id] ?? null;
            $parts = [$phr_id];
            if ($phr != null and $phr->is_triple()) {
                $parts[] = $phr->obj()->get_from()?->id();
                $parts[] = $phr->obj()->get_to()?->id();
            }
            if ($row_col == null or !in_array($row_col->id(), $parts)) {
                $result[] = $phr_id;
            }
        }
        return $result;
    }

    /**
     * this list without the values that name a linked phrase of two defined columns, e.g. without
     * the gain of the solution of a reason, which names a reason and a solution
     *
     * @param array $col_order the defined column phrase ids without the row column
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param user_message $msg to report a problem of copying an entry
     * @return value_list the values and results that belong to a row of this table
     */
    private function without_values_of_two_phrase_columns(
        array        $col_order,
        ?phrase_list $rel_lst,
        user_message $msg
    ): value_list
    {
        // the linked phrases of each defined column that has any, e.g. the reasons and the solutions;
        // a linked phrase that is a defined column itself names a column and not a row phrase, e.g.
        // "potential gain" of the chart triple "potential gain and potential loss"
        $col_children = [];
        $col_phr_lst = $rel_lst?->column_phrases() ?? [];
        foreach ($col_order as $phr_id) {
            $phr = $col_phr_lst[$phr_id] ?? null;
            $children = ($phr == null) ? [] : array_diff($rel_lst->child_ids($phr), $col_order);
            if ($children != []) {
                $col_children[] = $children;
            }
        }
        $result = new value_list();
        // the table model is built from this copy, so it needs the names of the page language too
        $result->lan_phr_lst = $this->lan_phr_lst;
        foreach ($this->lst() as $val) {
            // a phrase linked to two columns, e.g. a reason that is also a kind of loss, is named once
            $named = [];
            foreach ($col_children as $children) {
                $child = $this->phrase_of_column($val, $children);
                if ($child != null) {
                    $named[$child->id()] = true;
                }
            }
            if (count($named) < 2) {
                $result->add_obj($val, true, $msg);
            }
        }
        return $result;
    }

    /**
     * the defined columns that name a phrase of the row instead of a value
     *
     * e.g. the "solution" column of solution_prio.json: no value carries the phrase "solution",
     * but the solutions are linked to it, so the column can show the solution of the problem row
     *
     * @param array $col_order the defined column phrase ids, the most important column first
     * @param array $col_phr the columns that hold a value, keyed by phrase id
     * @param phrase_list|null $rel_lst the phrases related to the page phrase
     * @param user_message $msg to report a problem of reading the phrase type
     * @param phrase_list $tbl_phr the phrases that the table header names for every value
     * @return array the phrase columns keyed by phrase id in the order of the definition
     */
    private function phrase_columns(
        array        $col_order,
        array        $col_phr,
        ?phrase_list $rel_lst,
        user_message $msg,
        phrase_list  $tbl_phr
    ): array
    {
        $result = [];
        // a phrase that heads a value column already, e.g. "loss" for the column of "potential loss"
        $head_ids = [];
        foreach ($col_phr as $val_col_phr) {
            $head_ids[] = $this->column_head($val_col_phr, $tbl_phr)->id();
        }
        $col_phr_lst = $rel_lst?->column_phrases() ?? [];
        foreach ($col_order as $phr_id) {
            $phr = $col_phr_lst[$phr_id] ?? null;
            // a column that already holds the values of this phrase cannot name a phrase too,
            // and a unit describes the number, so it heads no column of its own either
            if ($phr != null and !array_key_exists($phr->id(), $col_phr)
                and !in_array($phr->id(), $head_ids) and !$this->is_unit($phr, $msg)) {
                if ($rel_lst->child_ids($phr) != []) {
                    $result[$phr->id()] = $phr;
                }
            }
        }
        return $result;
    }

    /**
     * merge the value columns and the phrase columns into one left to right column order
     *
     * both kinds are defined by the same column tiers, so the definition decides where a phrase
     * column stands between the value columns; a column that no definition names is shown behind
     * them, because only the data suggested it and its order is the impact ranking
     *
     * @param array $col_order the defined column phrase ids, the leftmost column first
     * @param array $col_phr the columns that hold a value, keyed by phrase id
     * @param array $phr_col the columns that name a phrase of the row, keyed by phrase id
     * @return array the ids of all columns of the table, the leftmost column first
     */
    private function column_id_order(array $col_order, array $col_phr, array $phr_col): array
    {
        // a phrase column is never a value column too, so the two lists share no id
        $all = $col_phr + $phr_col;
        $result = [];
        foreach ($col_order as $phr_id) {
            foreach ($all as $id => $phr) {
                if ($phr->id() == $phr_id and !in_array($id, $result)) {
                    $result[] = $id;
                }
            }
        }
        foreach (array_keys($all) as $id) {
            if (!in_array($id, $result)) {
                $result[] = $id;
            }
        }
        return $result;
    }

    /**
     * true if the given row shows at least one number
     *
     * a phrase column names a phrase of the row and no number, so a row that has only phrase
     * cells is empty for the reader; the values that fit no column are shown in the rest
     * column, so they count as a number of the row as well
     *
     * @param array $row_cells the values of the row, keyed by the id of their column
     * @param array $col_ids the ids of the columns that the table shows
     * @return bool true if one of the shown columns has a value of this row
     */
    private function row_has_number(array $row_cells, array $col_ids): bool
    {
        $col_ids[] = '';
        return array_intersect_key($row_cells, array_flip($col_ids)) != [];
    }

    /**
     * the phrase of the given value that belongs into a phrase column
     *
     * @param sandbox_value $val the value or result whose phrases are searched
     * @param array $child_ids the phrase ids of the phrases linked to the column phrase
     * @return phrase|null the first phrase of the value that the column covers or null if none
     */
    private function phrase_of_column(sandbox_value $val, array $child_ids): ?phrase
    {
        $result = null;
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if ($result == null and in_array($phr->id(), $child_ids)) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * put the phrases the system column tiers define first, in the order of the definition, and
     * append the impact ranked phrases that have no definition; so a table shows the columns a
     * user has decided on before the ones the data suggests
     *
     * @param array $all every groupable phrase keyed by phrase id, whatever its usage count
     * @param array $ranked the impact ranked phrases keyed by phrase id
     * @param array $col_order the defined column phrase ids, the most important column first
     * @return array the column phrases keyed by phrase id in the order they should be shown
     */
    private function columns_by_definition(
        array        $all,
        array        $ranked,
        array        $col_order,
        ?phrase_list $rel_lst
    ): array
    {
        $by_parts = [];
        $by_phrase = [];
        $col_phr_lst = $rel_lst?->column_phrases() ?? [];
        // the defined columns first, in the order of the definition
        foreach ($col_order as $phr_id) {
            $found = false;
            foreach ($all as $id => $phr) {
                if ($phr->id() == $phr_id and !array_key_exists($id, $by_phrase)) {
                    $by_phrase[$id] = $phr;
                    $found = true;
                }
            }
            // a defined triple that no value carries can still be a column if the values carry
            // its two parts (see column_parts); it takes its values before the column of one of
            // the parts, because it names more of the phrases of a value, so it comes first
            if (!$found) {
                $col_phr = $col_phr_lst[$phr_id] ?? null;
                if ($col_phr != null and count($this->column_parts($col_phr, $all)) > 1) {
                    $by_parts[$col_phr->id()] = $col_phr;
                }
            }
        }
        $result = $by_parts + $by_phrase;
        // then the phrases the data suggests, still ordered by the aggregated impact
        foreach ($ranked as $id => $phr) {
            if (!array_key_exists($id, $result)) {
                $result[$id] = $phr;
            }
        }
        return $result;
    }

    /**
     * the group phrase ids that a value must carry to belong to the column of the given phrase
     *
     * a column of a triple that no value carries stands for the values that carry both parts of
     * the triple, e.g. the "potential loss" column for values that name the measure with the two
     * words "potential" and "loss" instead of the triple (see docs/llm/json_structure.md)
     *
     * @param phrase $phr the phrase that heads the column
     * @param array $all every groupable phrase keyed by phrase id
     * @return array the ids of the phrases that a value must all carry to be in the column
     */
    private function column_parts(phrase $phr, array $all): array
    {
        $result = [$phr->id()];
        if (!array_key_exists($phr->id(), $all) and $phr->is_triple()) {
            $from_id = $phr->obj()->get_from()?->id() ?? 0;
            $to_id = $phr->obj()->get_to()?->id() ?? 0;
            if (array_key_exists($from_id, $all) and array_key_exists($to_id, $all)) {
                $result = [$from_id, $to_id];
            }
        }
        return $result;
    }

    /**
     * the phrase ids that a column definition names, directly or as a part of a defined column
     *
     * a column of a triple stands for the values that carry both parts of the triple (see
     * column_parts), so a part must stay groupable even if every value carries it; else the
     * "potential" of the "potential loss" column would describe the whole table and the column
     * of the two phrases could not be told apart from the column of one of them; if a value
     * carries the triple itself, the column takes it as it is and the parts stay free to name
     * the whole table (see column_head)
     *
     * @param array $col_order the defined column phrase ids, the leftmost column first
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @return array the defined column phrase ids plus the ids of the parts of the defined triple columns
     */
    private function column_ids_with_parts(array $col_order, ?phrase_list $rel_lst): array
    {
        $result = $col_order;
        $col_phr_lst = $rel_lst?->column_phrases() ?? [];
        foreach ($col_order as $phr_id) {
            $phr = $col_phr_lst[$phr_id] ?? null;
            if ($phr != null and $phr->is_triple() and !$this->is_carried($phr)) {
                foreach ([$phr->obj()->get_from(), $phr->obj()->get_to()] as $part) {
                    if ($part != null and !in_array($part->id(), $result)) {
                        $result[] = $part->id();
                    }
                }
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase to find in the phrase groups of the values
     * @return bool true if at least one value of this list carries the phrase itself
     */
    private function is_carried(phrase $phr): bool
    {
        $result = false;
        foreach ($this->lst() as $val) {
            if ($val->grp->phr_lst()->has_id($phr->id())) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * rank the phrases that can group the given values: per phrase the aggregated impact of the values
     * using it, highest first; the shared base of the grouped value list and of the value columns
     *
     * @param array $pool the values to group
     * @param phrase_list $context_phr_lst the phrases assumed by the reader and never used as a group
     * @param int $min the number of values a phrase must group to become a group phrase
     * @return array [array the group phrases keyed by phrase id ordered by the aggregated impact,
     *                array per value id the ids of its group phrases]
     */
    private function phrase_ranking(
        array        $pool,
        user_message $msg,
        phrase_list  $context_phr_lst,
        int          $min
    ): array
    {
        $ctx_ids = $this->phrase_id_set($context_phr_lst);

        // per value the ids of its groupable phrases, plus the count, phrase and aggregated impact per id
        $val_phr_ids = [];
        $count = [];
        $phr_by_id = [];
        $impact = [];
        foreach ($pool as $val) {
            $ids_of_val = [];
            foreach ($this->group_phrases($val, $msg, $ctx_ids) as $phr) {
                $id = $phr->id();
                $ids_of_val[$id] = true;
                $count[$id] = ($count[$id] ?? 0) + 1;
                $phr_by_id[$id] = $phr;
                $impact[$id] = ($impact[$id] ?? 0) + $val->impact();
            }
            $val_phr_ids[$val->id()] = $ids_of_val;
        }
        // the phrases used often enough, ordered by the aggregated impact of their values
        $ids = [];
        foreach ($count as $id => $cnt) {
            if ($cnt > $min) {
                $ids[] = $id;
            }
        }
        usort($ids, fn($a, $b) => $impact[$b] <=> $impact[$a]
            ?: strcmp($phr_by_id[$a]->name(), $phr_by_id[$b]->name()));
        $ranked = [];
        foreach ($ids as $id) {
            $ranked[$id] = $phr_by_id[$id];
        }
        return [$ranked, $val_phr_ids];
    }

    /**
     * split the given values into the values that use the given group phrase and the remaining values
     *
     * @param array $remaining the values still to be placed
     * @param int|string $phr_id the id of the group phrase
     * @param array $val_phr_ids per value id the ids of its group phrases
     * @return array [array the values using the group phrase, array the values still to be placed]
     */
    private function split_by_phrase(array $remaining, int|string $phr_id, array $val_phr_ids): array
    {
        return $this->split_by_parts($remaining, [$phr_id], $val_phr_ids);
    }

    /**
     * move the values that name one of the given linked phrases from the members to the rest
     *
     * @param array $members the values that carry the phrases of a column
     * @param array $rest the values still to be placed
     * @param array $child_ids the phrase ids of the phrases linked to the column phrase
     * @return array [array the members that name no linked phrase, array the values still to be placed]
     */
    private function without_values_of_children(array $members, array $rest, array $child_ids): array
    {
        $own = [];
        foreach ($members as $val) {
            if ($this->phrase_of_column($val, $child_ids) == null) {
                $own[] = $val;
            } else {
                $rest[] = $val;
            }
        }
        return [$own, $rest];
    }

    /**
     * split the given values into the values that use all the given group phrases and the rest
     *
     * @param array $remaining the values still to be placed
     * @param array $part_ids the ids of the group phrases that a value must all carry
     * @param array $val_phr_ids per value id the ids of its group phrases
     * @return array [array the values using all the phrases, array the values still to be placed]
     */
    private function split_by_parts(array $remaining, array $part_ids, array $val_phr_ids): array
    {
        $members = [];
        $rest = [];
        foreach ($remaining as $val) {
            $carries_all = true;
            foreach ($part_ids as $part_id) {
                if (!isset($val_phr_ids[$val->id()][$part_id])) {
                    $carries_all = false;
                }
            }
            if ($carries_all) {
                $members[] = $val;
            } else {
                $rest[] = $val;
            }
        }
        return [$members, $rest];
    }

    /**
     * section three of list_most_relevant: the remaining values sorted by impact descending, rendered
     * as a titleless value item list (the values share no group phrase) limited to the remaining
     * page budget; its "... more" tail is the single closing tail of the page and covers the
     * ungrouped values as well as the values of the groups skipped by the budget
     *
     * @param array $pool the remaining values
     * @param phrase_list $context_phr_lst phrases left out of each value name
     * @param array $url_arr the url vars of the calling page for the back link
     * @param int $budget the number of values that may still be shown on the page
     * @return string the html of the remaining values as a 'value-items' list, or '' if none remain
     */
    private function impact_group(array $pool, user_message $msg, phrase_list $context_phr_lst, array $url_arr, int $budget): string
    {
        $html = new html_base();
        $result = '';
        if (count($pool) > 0) {
            $val_lst = new value_list();
            $val_lst->set_lst($pool);
            $val_lst->sort_by_impact($msg);
            // the remaining page budget after the grouped sections; the pool holds the ungrouped
            // values and the values of the skipped groups, so the more tail of this last section
            // covers everything the page does not show
            $limit = max(0, $budget);
            $items = '';
            $i = 0;
            foreach ($val_lst->lst() as $val) {
                if ($i < $limit) {
                    $items .= $this->value_item($val, $msg, $context_phr_lst, $url_arr);
                }
                $i++;
            }
            $diff = count($pool) - $limit;
            if ($diff > 0) {
                $items .= $html->list_item($this->more_tail($diff, $context_phr_lst));
            }
            $result = $html->list_unsorted($items, styles::VALUE_ITEMS);
        }
        return $result;
    }

    /**
     * render one group of the most relevant value list as a 'value-group' div: the group phrase (time
     * word or shared phrase) as the title followed by one value item per member; the header phrase is
     * added to the context so it is not repeated on each member name
     *
     * @param phrase $header the time word or shared phrase shown as the group title
     * @param array $members the values of the group
     * @param phrase_list $context_phr_lst phrases already assumed by the reader
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code of the value group (title and item list)
     */
    private function group_block(
        phrase       $header,
        array        $members,
        phrase_list  $context_phr_lst,
        user_message $msg,
        array        $url_arr
    ): string
    {
        $html = new html_base();
        $title = $html->div($header->name_link(), styles::VALUE_GROUP_TITLE);
        $ctx = clone $context_phr_lst;
        $ctx->add_phrase($header);
        // sort the group members by the same deterministic key as the rest of the list so the item
        // order never depends on the api/db row order (see docs/llm/frontend.md); the members are
        // bucketed in pool order by time_groups / relevant_phrase_groups, which is not stable
        $val_lst = new value_list();
        $val_lst->set_lst($members);
        $val_lst->sort_by_impact($msg);
        // show at most the configured number of values per group and offer the rest behind the
        // "... and n more" tail, so that a phrase with many values cannot fill the whole screen
        // and the messages below the view stay visible (see docs/llm/frontend.md)
        $limit = $this->configured_limit($msg);
        $items = '';
        $i = 0;
        foreach ($val_lst->lst() as $val) {
            if ($i < $limit) {
                $items .= $this->value_item($val, $msg, $ctx, $url_arr);
            }
            $i++;
        }
        $diff = count($members) - $limit;
        if ($diff > 0) {
            $items .= $html->list_item($this->more_tail($diff, $ctx));
        }
        $result = $html->div($title . $html->list_unsorted($items, styles::VALUE_ITEMS), styles::VALUE_GROUP);
        return $result;
    }

    /**
     * render one value of the grouped value list as a list item: the phrase name(s) on the left and
     * the number on the right; the shared item renderer of group_block and impact_group
     *
     * @param sandbox_value $val the value or result to render
     * @param user_message $msg to report a problem of the value display
     * @param phrase_list $context_phr_lst the phrases assumed by the reader and left out of the name
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code of one value list item
     */
    private function value_item(sandbox_value $val, user_message $msg, phrase_list $context_phr_lst, array $url_arr): string
    {
        $html = new html_base();
        $name = $html->span($val->phrase_link_list($msg, $context_phr_lst), styles::VALUE_NAME);
        $num_txt = $val->value_edit($msg, $url_arr) . $val->number_symbols($msg)
            . $this->variance_of($val, $msg, $url_arr);
        $num = $html->span($num_txt, styles::VALUE_NUM);
        $result = $html->list_item($name . $num);
        return $result;
    }

    /**
     * @param bool $with_variance true if the variance bounds are shown behind their centre value
     * @return value_list a copy of this list that knows whether the variance is shown, with the
     *                    variance bounds only if they are
     */
    private function variance_list(bool $with_variance): value_list
    {
        $shown_lst = [];
        foreach ($this->lst() as $val) {
            if ($with_variance or $this->variance_bound($val) == '') {
                $shown_lst[] = $val;
            }
        }
        $result = new value_list();
        $result->set_lst($shown_lst);
        $result->with_variance = $with_variance;
        return $result;
    }

    /**
     * the values that a grouped list shows as an item of their own: a bound that has its centre
     * value in this list is shown behind that centre (see variance_of), a bound without a centre is
     * shown like a value, so that nothing is lost
     *
     * @return array the values and results of this list without the bounds shown behind a centre
     */
    private function without_shown_bounds(): array
    {
        $centre_keys = [];
        foreach ($this->lst() as $val) {
            if ($this->variance_bound($val) == '') {
                $centre_keys[] = $this->variance_key($val);
            }
        }
        $result = [];
        foreach ($this->lst() as $val) {
            if (!$this->is_shown_bound($val, $centre_keys)) {
                $result[] = $val;
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result to check
     * @param array $centre_keys the variance keys of the centre values of this list
     * @return bool true if the value is a variance bound whose centre value is in this list
     */
    private function is_shown_bound(sandbox_value $val, array $centre_keys): bool
    {
        $is_bound = ($this->variance_bound($val) != '');
        return ($is_bound and in_array($this->variance_key($val), $centre_keys));
    }

    /**
     * the variance of a centre value in the format of the start page e.g. " (-1.25% – -0.87%)"
     *
     * @param sandbox_value $val the centre value or result whose bounds are looked up in this list
     * @param user_message $msg to report a problem of the value display
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html of the variance or '' if this list has no bound of the value
     */
    private function variance_of(sandbox_value $val, user_message $msg, array $url_arr): string
    {
        // a bound without a centre is shown like a value and never gets the variance of its sibling
        if ($this->variance_bound($val) != '') {
            return '';
        }
        $key = $this->variance_key($val);
        $bound = [];
        foreach ($this->lst() as $bnd) {
            $var_bound = $this->variance_bound($bnd);
            if ($var_bound != '' and $this->variance_key($bnd) == $key) {
                $bound[$var_bound] = $bnd;
            }
        }
        $result = '';
        if ($bound != []) {
            $result = $this->variance_html($bound, $msg, $url_arr);
        }
        return $result;
    }

    /**
     * the "... and n more" row of a table that shows only the configured number of rows
     *
     * the tail is in the row name column, because that is the column the reader follows down;
     * the value columns of that row stay empty like in change_log_list::tr_page_nav
     *
     * @param int $diff the number of rows that this table does not show
     * @param phrase_list $context_phr_lst the phrases assumed by the reader; the first is the page phrase
     * @param array $col_styles per column behind the row name column its css class
     * @param string $more_url the url of the same page with the next list size or '' if not known
     * @return string the html code of the "... and n more" table row
     */
    private function tr_more(
        int          $diff,
        phrase_list  $context_phr_lst,
        array        $col_styles,
        string       $more_url = ''
    ): string
    {
        $html = new html_base();
        $cells = $html->td($this->more_tail($diff, $context_phr_lst, $more_url));
        foreach ($col_styles as $style) {
            $cells .= $html->td('', $style);
        }
        $result = $html->tr($cells);
        return $result;
    }

    /**
     * the columns of the first tiers, at most the configured number of columns: the other
     * columns are left to the full table, which the edit menu
     * of the navbar links to (docs/llm/frontend.md)
     *
     * @param array $col_ids the ids of every column in the order they are shown
     * @param array $col_phr the value column phrases by column id
     * @param array $phr_col the phrase column phrases by column id
     * @param array $col_unit per value column id the unit phrases of the column, which can have a tier of their own
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param int $col_tiers the number of column tiers left out, self::COLUMN_TIERS_ALL for every column
     * @param array $cells per row and column the values, to check if a further unit column is complete
     * @param user_message $msg to report a problem of reading the configured number of columns
     * @return array the ids of the columns to show
     */
    private function columns_of_tiers(
        array        $col_ids,
        array        $col_phr,
        array        $phr_col,
        array        $col_unit,
        ?phrase_list $rel_lst,
        int          $col_tiers,
        array        $cells,
        user_message $msg
    ): array
    {
        $result = $col_ids;
        if ($col_tiers != self::COLUMN_TIERS_ALL) {
            // the tiers are left out from the bottom, so e.g. a table that leaves out the
            // marginal tier shows every column up to the tier above it
            $last_tier = count(triples::SYSTEM_COLUMN_TIER_CODE_IDS) - $col_tiers;
            $level_of_shown = [];
            foreach ($col_ids as $col_id) {
                $phr = $col_phr[$col_id] ?? $phr_col[$col_id];
                $is_first_unit = !str_contains((string)$col_id, self::UNIT_COLUMN_SEP);
                $unit_shown = ($is_first_unit or $this->unit_column_complete((string)$col_id, $cells));
                // a phrase column names a phrase of the row, so it has no unit
                $unit_ids = isset($col_unit[$col_id]) ? $col_unit[$col_id]->ids() : [];
                $level = $this->tier_level($this->column_tier($col_id, $phr->id(), $rel_lst, $unit_ids));
                if ($unit_shown and $level <= $last_tier) {
                    $level_of_shown[$col_id] = $level;
                }
            }
            // a reduced table never shows more than the configured number of columns, so if the
            // definitions put too many columns in the shown tiers, the last columns of the lowest
            // tier are left to the full table; the row name column counts as one
            asort($level_of_shown);
            $shown = array_slice(array_keys($level_of_shown), 0, max($this->configured_column_limit($msg) - 1, 0));
            $result = array_values(array_filter($col_ids, fn($col_id) => in_array($col_id, $shown)));
        }
        return $result;
    }

    /**
     * the configured maximal number of columns of a reduced table including the column that
     * names the rows (config.yaml "select > columns > entries", falling back to
     * Config::LIMIT_TABLE_COLUMNS if the config is not loaded)
     *
     * @param user_message $msg to report a problem of reading the config
     * @return int the maximal number of columns of a reduced table
     */
    private function configured_column_limit(user_message $msg): int
    {
        global $ui_sys;
        $result = Config::LIMIT_TABLE_COLUMNS;
        if ($ui_sys?->cfg !== null) {
            $result = (int)$ui_sys->cfg->get_by(
                [words::ENTRIES, words::COLUMNS, words::SELECT], $msg, Config::LIMIT_TABLE_COLUMNS);
        }
        return $result;
    }

    /**
     * a further unit column states the measure of its phrase a second way, which a reduced table
     * shows only if it does so for every row, e.g. the potential loss in percent of the GDP of
     * every problem, but not the potential loss in HTP of a single problem, which is left to the
     * full table
     *
     * @param string $col_id the id of the further unit column e.g. "125|1"
     * @param array $cells per row and column the values of the table
     * @return bool true if the column has a number in every row that has one in the first unit column
     */
    private function unit_column_complete(string $col_id, array $cells): bool
    {
        $lead_id = strstr($col_id, self::UNIT_COLUMN_SEP, true);
        $result = true;
        foreach ($cells as $row_cells) {
            $in_lead = ($row_cells[$lead_id] ?? []) != [];
            if ($in_lead and ($row_cells[$col_id] ?? []) == []) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * the tier of a table column: the tier of its definition, but a further unit column states
     * the measure of its phrase a second way, e.g. the potential loss in percent of the GDP
     * besides the loss in trillion EUR, so it is a minor column at most
     *
     * @param int|string $col_id the id of the column, which names a further unit e.g. "125|1"
     * @param int $phr_id the phrase id of the column phrase e.g. of "loss"
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param array $unit_ids the phrase ids of the unit phrases of the column e.g. of "trillion" and "EUR"
     * @return string the code id of the tier e.g. "system_column_minor" or '' if the column is not defined
     */
    private function column_tier(int|string $col_id, int $phr_id, ?phrase_list $rel_lst, array $unit_ids): string
    {
        $result = $rel_lst?->column_tier($phr_id, $unit_ids) ?? '';
        if (str_contains((string)$col_id, self::UNIT_COLUMN_SEP)
            and $this->tier_level($result) < $this->tier_level(triples::SYSTEM_COLUMN_MINOR_CODE_ID)) {
            $result = triples::SYSTEM_COLUMN_MINOR_CODE_ID;
        }
        return $result;
    }

    /**
     * @param string $tier the code id of the tier of a column e.g. "system_column_major" or '' if not defined
     * @return int the tier level of the column, 1 for a major column; a column that the data
     *             suggests has no definition and counts as a main column
     */
    private function tier_level(string $tier): int
    {
        $pos = array_search($tier, triples::SYSTEM_COLUMN_TIER_CODE_IDS);
        if ($pos === false) {
            $pos = array_search(triples::SYSTEM_COLUMN_MAIN_CODE_ID, triples::SYSTEM_COLUMN_TIER_CODE_IDS);
        }
        return $pos + 1;
    }

    /**
     * the entries of the edit menu of the navbar to select the columns and the form of the value
     * tables of the page: one entry per column tier and each of them once with and once without
     * the variance, so that the reader reaches every version of the table from every version
     * (docs/llm/frontend.md "... more is always a link"); empty if the page is not known
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param array $tier_names per column tier selection the column names of the tables of the
     *                          page (table_model::tier_names), which the tooltips name
     * @param bool $own_columns true if a table of the page has own columns, so that the entry for the values that fit none of them has an effect
     * @return string the html list items of the menu entries
     */
    function columns_menu_items(array $url_array, array $tier_names = [], bool $own_columns = false): string
    {
        $html = new html_base();
        $result = '';
        if ($url_array != []) {
            // the columns and the form of the table are two selections of the same menu, each
            // below its own sub header
            $result = $html->list_item(msg_id::TABLE_MENU_COLUMNS->text(), styles::MENU_HEADER);
            foreach (self::COLUMN_TIER_NAMES as $tiers => $tier_msg) {
                $names = $tier_names[$tiers] ?? [];
                $result .= $this->columns_menu_item($url_array, $tiers, $tier_msg, false, $names);
                $result .= $this->columns_menu_item($url_array, $tiers, $tier_msg, true, $names);
            }
            if ($own_columns) {
                $result .= $this->unmatched_menu_item($url_array);
            }
            $result .= $html->list_item(msg_id::TABLE_MENU_DESIGN->text(), styles::MENU_HEADER);
            // the design shown is not offered again, like the form below
            $shown_design = $url_array[url_var::DISPLAY_LIST_DESIGN] ?? $html->table_design_configured();
            foreach (self::TABLE_DESIGN_NAMES as $design => $design_msg) {
                if ($design != $shown_design) {
                    $result .= $this->design_menu_item($url_array, $design, $design_msg);
                }
            }
            // the form shown is not offered again, so the menu names only the ways to change
            $result .= $html->list_item(msg_id::TABLE_MENU_AS->text(), styles::MENU_HEADER);
            foreach (table_forms::cases() as $form) {
                if ($form != table_forms::by_url($url_array)) {
                    $result .= $this->form_menu_item($url_array, $form);
                }
            }
        }
        return $result;
    }

    /**
     * the im- and export entries of the edit menu of the navbar for the value tables of the page,
     * shown at the end of the menu below their own sub header (html_base::view_change_list)
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @return string the html list items of the menu entries or an empty text if the page is not known
     */
    function export_menu_items(array $url_array): string
    {
        $result = '';
        if ($url_array != []) {
            $result = $this->csv_menu_item($url_array);
        }
        return $result;
    }

    /**
     * the up and the down icon behind a column header, which show the same page with the rows
     * sorted by the column; the order shown is marked and nothing is shown if the page is not known
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param table_model $model the rows and columns of the table with the orders shown
     * @param int $phr_id the phrase id of the column
     * @param bool $numeric true to sort by the numbers of a value column, false by the names of a phrase column
     * @return string the html code of the two icon links or '' if the page is not known
     */
    private function sort_icons(array $url_array, table_model $model, int $phr_id, bool $numeric): string
    {
        $result = '';
        if ($url_array != []) {
            $html = new html_base();
            $up = $numeric ? table_orders::NUMERIC_ASC : table_orders::ALPHA_ASC;
            $down = $numeric ? table_orders::NUMERIC_DESC : table_orders::ALPHA_DESC;
            $icons = [[$up, icons::SORT_UP, msg_id::TABLE_SORT_UP_TIP], [$down, icons::SORT_DOWN, msg_id::TABLE_SORT_DOWN_TIP]];
            foreach ($icons as [$cond, $icon, $tip]) {
                $style = styles::SORT_ICON;
                if (($model->orders[0] ?? []) == [$phr_id, $cond]) {
                    $style .= ' ' . styles::SORT_ACTIVE;
                }
                $url = $this->order_url($url_array, $model, $cond, $phr_id);
                $result .= $html->ref($url, $html->icon($icon), $tip->text(), $style, true);
            }
        }
        return $result;
    }

    /**
     * the url of the same page with the rows sorted by the given column: the orders shown move
     * one step down, so that the previous prime order becomes the sub order and the previous
     * sub order the sub sub order, unless the same column is sorted again
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param table_model $model the rows and columns of the table with the orders shown
     * @param table_orders $cond the condition of the new prime order
     * @param int $phr_id the phrase id of the column of the new prime order
     * @return string the url of the same page with the new orders
     */
    private function order_url(array $url_array, table_model $model, table_orders $cond, int $phr_id): string
    {
        $url_pars = array_diff_key(html_base::page_url_array($url_array), array_flip(table_orders::URL_VARS));
        $orders = [$cond->url_value($phr_id)];
        foreach ($model->orders as [$shown_id, $shown_cond]) {
            if ($shown_id != $phr_id) {
                $orders[] = $shown_cond->url_value($shown_id);
            }
        }
        foreach (array_slice($orders, 0, count(table_orders::URL_VARS)) as $i => $value) {
            $url_pars[table_orders::URL_VARS[$i]] = $value;
        }
        return api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
    }

    /**
     * one "as" entry of the column menu, which shows the same page with the table in the given form
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param table_forms $form the form of this entry e.g. the table with its charts
     * @return string the html code of the menu entry
     */
    private function form_menu_item(array $url_array, table_forms $form): string
    {
        $html = new html_base();
        $url_pars = html_base::page_url_array($url_array);
        // the var is removed first, so that every page creates the same url for the same form
        unset($url_pars[url_var::DISPLAY_LIST_AS]);
        $url_pars[url_var::DISPLAY_LIST_AS] = $form->value;
        $url = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        return $html->list_item($html->ref($url, $form->msg_id()->text(), $form->tip_msg_id()->text()));
    }

    /**
     * one entry of the column menu, which shows the same page with the given column tiers
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param int $tiers the column tiers of this entry e.g. self::COLUMN_TIERS_ALL
     * @param msg_id $tier_msg the name of the column tiers e.g. "all columns"
     * @param bool $with_variance true for the entry that shows the variance behind each number
     * @param array $names the names of the columns that the entry shows, which the tooltip names
     * @return string the html code of the menu entry
     */
    private function columns_menu_item(
        array  $url_array,
        int    $tiers,
        msg_id $tier_msg,
        bool   $with_variance,
        array  $names = []
    ): string
    {
        $html = new html_base();
        $url_pars = html_base::page_url_array($url_array);
        // the two vars are removed first, so that a page that already selects columns creates
        // the same url as a page that does not, which keeps one cached page per selection
        unset($url_pars[url_var::DISPLAY_LIST_COLUMNS], $url_pars[url_var::DISPLAY_LIST_VARIANCE]);
        $url_pars[url_var::DISPLAY_LIST_COLUMNS] = $tiers;
        $url_pars[url_var::DISPLAY_LIST_VARIANCE] = $with_variance ? url_var::TRUE : url_var::FALSE;
        $url = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        $name = $tier_msg->text();
        if ($with_variance) {
            $name .= ' ' . msg_id::TABLE_COLUMNS_WITH_VARIANCE->text();
        }
        $tip_id = self::COLUMN_TIER_TIPS[$tiers];
        if ($with_variance) {
            $tip_id = self::COLUMN_TIER_VARIANCE_TIPS[$tiers];
        }
        // without a table on the page the tooltip says only what the entry shows
        $tip = $html->tip_with_names($tip_id, msg_id::TABLE_COLUMNS_NAMES_TIP, implode(', ', $names));
        return $html->list_item($html->ref($url, $name, $tip));
    }

    /**
     * @param array $url_array the url parameters of the page that shows the table
     * @return string the menu entry that downloads the table with the selected columns as csv, also if the page shows only its charts
     */
    private function csv_menu_item(array $url_array): string
    {
        $html = new html_base();
        $url_pars = html_base::page_url_array($url_array);
        unset($url_pars[url_var::DISPLAY_LIST_AS]);
        $url_pars[url_var::DISPLAY_LIST_CSV] = url_var::TRUE;
        $url = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        return $html->list_item($html->ref($url, msg_id::TABLE_EXPORT_CSV->text()));
    }

    /**
     * @param array $url_array the url parameters of the page that shows the table
     * @return string the menu entry that shows the values that fit no own column or hides them again
     */
    private function unmatched_menu_item(array $url_array): string
    {
        $html = new html_base();
        $url_pars = html_base::page_url_array($url_array);
        $shown = url_var::show_unmatched($url_array);
        unset($url_pars[url_var::DISPLAY_LIST_UNMATCHED]);
        if (!$shown) {
            $url_pars[url_var::DISPLAY_LIST_UNMATCHED] = url_var::TRUE;
        }
        $name_msg = $shown ? msg_id::TABLE_UNMATCHED_HIDE : msg_id::TABLE_UNMATCHED_SHOW;
        $url = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        return $html->list_item($html->ref($url, $name_msg->text()));
    }

    /**
     * @param array $url_array the url parameters of the page that shows the table
     * @param string $design the name of the table design
     * @param msg_id $design_msg the text of the menu entry
     * @return string the menu entry that shows the table in the design
     */
    private function design_menu_item(array $url_array, string $design, msg_id $design_msg): string
    {
        $html = new html_base();
        $url_pars = html_base::page_url_array($url_array);
        $url_pars[url_var::DISPLAY_LIST_DESIGN] = $design;
        $url = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        return $html->list_item($html->ref($url, $design_msg->text()));
    }

    /**
     * the css class of a table column, which follows its tier
     *
     * @param string $tier the code id of the tier of the column (see column_tier)
     * @return string the css class that hides the column on the screens its tier excludes, or ''
     */
    private function column_style(string $tier): string
    {
        $result = '';
        if ($tier == triples::SYSTEM_COLUMN_MAIN_CODE_ID) {
            $result = styles::COL_MAIN;
        } elseif ($tier == triples::SYSTEM_COLUMN_MINOR_CODE_ID) {
            $result = styles::COL_MINOR;
        } elseif ($tier == triples::SYSTEM_COLUMN_MARGINAL_CODE_ID) {
            $result = styles::COL_MARGINAL;
        }
        return $result;
    }

    /**
     * the "... and n more" tail of a truncated value list as a link that shows more (see
     * docs/llm/frontend.md: a "more" is always a link that shows more): the same page with
     * the next list size if the page is known, else all values of the page phrase via the
     * phrase values view; only if neither is known the tail stays a plain text
     *
     * @param int $diff the number of values that are not shown
     * @param phrase_list $context_phr_lst the phrases assumed by the reader; the first is the page phrase
     * @param string $more_url the url of the same page with the next list size or '' if not known
     * @return string the html code of the more tail
     */
    private function more_tail(int $diff, phrase_list $context_phr_lst, string $more_url = ''): string
    {
        $html = new html_base();
        $txt = msg_id::THREE_POINTS->text() . ' ' . msg_id::AND_MORE_BEFORE->text() . ' '
            . $diff . ' ' . msg_id::MORE->text();
        $phr = $context_phr_lst->lst()[0] ?? null;
        // the next version of a list with the variance shows the variance too
        $variance_par = '';
        if ($this->with_variance) {
            $variance_par = url_var::DISPLAY_LIST_VARIANCE . url_var::EQ . url_var::TRUE;
        }
        if ($more_url != '') {
            $result = $html->ref($more_url, $txt);
        } elseif ($phr != null) {
            $result = $html->ref($html->url_back(views::PHRASE_VALUES, $phr->id(), [], $variance_par), $txt);
        } else {
            $result = $txt;
        }
        return $result;
    }

    /**
     * the number of table rows to show: the list size named by the url, which a "... more"
     * click has raised, or else the configured number of the short list
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param user_message $msg to report a problem of reading the config
     * @return int the maximum number of table rows to show, self::LIMIT_ALL for every row
     */
    private function row_limit(array $url_array, user_message $msg): int
    {
        $result = list_size::short_list($msg);
        if (array_key_exists(url_var::DISPLAY_LIST_SIZE, $url_array)) {
            $result = (int)$url_array[url_var::DISPLAY_LIST_SIZE];
        }
        return $result;
    }

    /**
     * @param array $url_array the url parameters of the page that shows the table
     * @param int $row_limit the number of rows of one page
     * @return int the position of the first row of the list page named by the url, 0 for the first
     */
    private function first_row(array $url_array, int $row_limit): int
    {
        return (int)($url_array[url_var::DISPLAY_LIST_PAGE] ?? 0) * $row_limit;
    }

    /**
     * the url of the same page with the next list size, so that a "... more" click shows the
     * next version of the list (docs/llm/frontend.md "Short, more and all"); the list page is
     * dropped, because the larger list starts again with its first row
     *
     * @param array $url_array the url parameters of the page that shows the table
     * @param int $row_limit the number of rows shown now
     * @param user_message $msg to report a problem of reading the config
     * @return string the url of the same page with the next list size or '' if the page is not known
     */
    private function more_url(array $url_array, int $row_limit, user_message $msg): string
    {
        $result = '';
        if ($url_array != []) {
            // the tail calls the same page, so only the params that name the page are repeated
            // and the form state or an already prefixed param of the request is dropped
            $url_pars = html_base::page_url_array($url_array);
            unset($url_pars[url_var::DISPLAY_LIST_PAGE]);
            $url_pars[url_var::DISPLAY_LIST_SIZE] = $this->next_row_limit($row_limit, $msg);
            $result = api::MAIN_SCRIPT . url_var::PAR . http_build_query($url_pars);
        }
        return $result;
    }

    /**
     * the list size of the next version of a list: the short list grows to the more list and
     * the more list to all rows (docs/llm/frontend.md "Short, more and all")
     *
     * @param int $row_limit the number of rows shown now
     * @param user_message $msg to report a problem of reading the config
     * @return int the number of rows of the next version, self::LIMIT_ALL for every row
     */
    private function next_row_limit(int $row_limit, user_message $msg): int
    {
        $result = self::LIMIT_ALL;
        $more_limit = list_size::more_list($msg);
        if ($row_limit < $more_limit) {
            $result = $more_limit;
        }
        return $result;
    }

    /**
     * the configured maximum number of values shown in a value list
     * (config.yaml "user > frontend > lists > limit > value list", falling back to
     * config::LIMIT_VALUE_LIST if the config is not loaded);
     * shared by list(), list_unit() and impact_group so that every value list uses the same limit
     * @return int the maximum number of value rows to show
     */
    private function configured_limit(user_message $msg): int
    {
        global $ui_sys;
        $result = config::LIMIT_VALUE_LIST;
        if ($ui_sys?->cfg !== null) {
            $result = $ui_sys->cfg->get_by(
                [triples::VALUE_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, config::LIMIT_VALUE_LIST);
        }
        return $result;
    }

    /**
     * the phrases of a value that can form a phrase group: the group phrases without the context phrases
     * and without the time phrases (a time phrase groups in the time section, not here)
     *
     * @param sandbox_value $val the value or result whose groupable phrases are returned
     * @param array $ctx_ids the ids of the context phrases keyed by id
     * @return array the groupable phrase objects of the value
     */
    private function group_phrases(sandbox_value $val, user_message $msg, array $ctx_ids): array
    {
        $result = [];
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            if (!isset($ctx_ids[$phr->id()]) and !$phr->is_time($msg)) {
                $result[] = $phr;
            }
        }
        return $result;
    }

    /**
     * @param phrase_list $phr_lst the phrase list whose ids are collected
     * @return array the phrase ids of the given list keyed by id for a fast "contains" lookup
     */
    private function phrase_id_set(phrase_list $phr_lst): array
    {
        $result = [];
        foreach ($phr_lst->lst() as $phr) {
            $result[$phr->id()] = true;
        }
        return $result;
    }

    /**
     * create the html code to show a list of values where the unit is behind the value
     * TODO Prio 2 use a more general parent function
     *
     * @param int|null $limit the max number of entries to show
     * @param int|null $page the offset if there are more entries that could be shown at once
     * @return string the html code to display the values to the user
     */
    function list_unit(
        user_message $msg,
        ?int $limit = null,
        ?int $page = null
    ): string
    {
        $html = new html_base();

        $result = '';

        if (!$this->is_empty()) {
            // sort so the highest impact value is shown first and the order (and the limited subset)
            // never depends on the api/db row order (see docs/llm/frontend.md), like list() and table()
            $this->sort_by_impact($msg);
            if ($limit == null) {
                $limit = $this->configured_limit($msg);
            }

            $i = 0;
            foreach ($this->lst() as $val) {
                if ($i <= $limit) {
                    if ($i < $limit) {
                        $row = $val->with_unit_and_info($msg);
                        $row .= $html->lf();
                        $result .= $row;
                    } else {
                        $diff = $this->count() - $i;
                        if ($diff > 0) {
                            // the unit list does not know the page phrase, so the tail has no link target
                            $result .= ' ' . $this->more_tail($diff, new phrase_list());
                        }
                    }
                    $i++;
                }
            }
        }
        return $result;
    }

    /**
     * @param user_message $msg to collect the error messages
     * @param phrase_list|null $context_phr_lst list of phrases that are already known to the user by the context of this table and that does not need to be shown to the user again
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code to show the values as a table to the user
     */
    function table(user_message $msg, ?phrase_list $context_phr_lst = null, array $url_arr = []): string
    {
        $html = new html_base();

        // sort so the highest impact value is shown first and the order is always deterministic
        $this->sort_by_impact($msg);

        // prepare to show where the user uses different word than a normal viewer
        $row_nbr = 0;

        // get the common phrases of the value list e.g. inhabitants, 2019
        $common_phrases = $this->common_phrases();

        // remove the context phrases from the header e.g. inhabitants for a text just about inhabitants
        $header_phrases = clone $common_phrases;
        if ($context_phr_lst != null) {
            $header_phrases->remove($context_phr_lst);
        }

        // if no phrase is left for the header, show 'description' as a dummy replacement
        // TODO Prio 2 make the replacement language and user-specific
        if ($header_phrases->count() <= 0) {
            $head_text = 'description';
        } else {
            $head_text = $header_phrases->name_link();
        }

        // TODO Prio 2 add a button to add a new value using
        //$btn_new = $common_phrases->btn_add_value();
        $btn_new = '';

        // display the single values
        $header_rows = '';
        $rows = '';
        foreach ($this->lst() as $val) {
            $row_nbr++;
            if ($row_nbr == 1) {
                $header = $html->th($head_text);
                $header .= $html->th('value');
                $header_rows = $html->tr($header);
            }
            $row = $html->td($val->grp->phrase_link_list($common_phrases));
            $row .= $html->td($val->value_edit($msg, $url_arr));
            $rows .= $html->tr($row);
            // TODO Prio 2 add button to delete a value or add a similar value
            //$btn_del = $val->btn_del();
            //$btn_add = $val->btn_add();
        }

        return $html->tbl($header_rows . $rows, $html::SIZE_HALF) . $btn_new;
    }


    /*
     * info
     */

    /**
     * @return phrase_list a list of phrases used for each value
     * similar to the model function with the same name
     */
    function common_phrases(): phrase_list
    {
        $lib = new library();
        $grp_lst = $this->phrase_groups();
        $phr_lst = $grp_lst->common_phrases();
        log_debug($lib->dsp_count($phr_lst->lst()));
        return $phr_lst;
    }

    /**
     * return a list of phrase groups for all values of this list
     */
    function phrase_groups(): group_list
    {
        log_debug();
        $lib = new library();
        $grp_lst = new group_list();
        foreach ($this->lst() as $val) {
            $grp = $val->grp;
            if ($grp != null) {
                $grp_lst->lst[] = $grp;
            } else {
                log_err("The phrase group for value " . $val->id() . " cannot be loaded.", "value_list->phrase_groups");
            }
        }

        log_debug($lib->dsp_count($grp_lst->lst));
        return $grp_lst;
    }

    /*
     * to review
     */

    // creates a table of all values related to a word and a related word and all the sub words of the related word
    // e.g. for "ABB" ($this->phr) list all values for the cash flow statement ($phr_row)
    /*
    function dsp_table($phr_row, array $url_arr, user_message $msg): string
    {
        $usr = $ui_sys->usr;

        $result = '';
        $html = new html_base();
        $lib = new library();

        // check the parameters
        if (!isset($this->phr)) {
            $result = log_warning('The main phrase is not set.', "value_list_dsp->dsp_table");
        }
        if ($phr_row->id() == 0) {
            $result = log_warning('The main phrase is not selected.', "value_list_dsp->dsp_table");
        }
        if (!isset($phr_row)) {
            $result = log_warning('The row type is not set.', "value_list_dsp->dsp_table");
        }
        if (get_class($phr_row) <> word::class) {
            $result = log_err('The row is of type ' . get_class($phr_row) . ' but should be a phrase.', "value_list_dsp->dsp_table");
        }
        // if (get_class($phr_row) <> phrase::class) { $result = zu_err('The row is of type '.get_class($phr_row).' but should be a phrase.', "value_list_dsp->dsp_table"); }
        if ($phr_row->id() == 0) {
            $result = log_warning('The row type is not selected.', "value_list_dsp->dsp_table");
        }

        // if parameters are fine display the table
        if ($result == '') {
            log_debug('"' . $phr_row->name . '" for "' . $this->common_phrases()->name() . '" and user "' . $usr->name . '"');

            // init the display vars
            $val_main = null; // the "main" value used as a sample for a new value
            $modal_nbr = 1;   // to create a unique id for each modal form; the total number of modal boxes will not get too high, because the user will only see a limited number of values at once

            // create the table headline e.g. cash flow statement
            log_debug('all pre head: ' . $phr_row->name);
            $result .= $phr_row->dsp_tbl_row();
            log_debug('all head: ' . $phr_row->name);
            $result .= '<br>';

            // get all values related to the selecting word, because this is probably the strongest selection and to save time reduce the number of records asap
            //$val_lst = $this->common_phrases()->val_lst();
            log_debug('all values: ' . $lib->dsp_count($val_lst->lst));

            //$val_lst->load_phrases();
            foreach ($val_lst->lst AS $val) {
              zu_debug('value_list_dsp->dsp_table value: '.$val->number().' (group '.$val->grp_id.' and time '.$val->time_id.')');
            }

            // get all words related to the value list to be able to define the column and the row names
            $phr_lst_all = $val_lst->phr_lst();
            log_debug('all words: ' . $phr_lst_all->dsp_name());

            // get the time words for the column heads
            $all_time_lst = $val_lst->time_lst();
            log_debug('times ' . $all_time_lst->dsp_name());

            // adjust the time words to display
            $time_phr = $all_time_lst->time_useful();
            $time_lst = null;
            if ($time_phr != null) {
                $time_lst = new phrase_list($time_phr->user());
                $time_lst->add($time_phr, $msg);
                log_debug('times sorted ' . $time_lst->name());
            }

            // filter the value list by the time words used
            $used_value_lst = $val_lst->filter_by_time($time_lst);
            log_debug('values in the time period: ' . $lib->dsp_count($used_value_lst->lst));

            // get the word tree for the left side of the table
            $row_wrd_lst = $phr_row->are_and_contains();
            log_debug('row words: ' . $row_wrd_lst->name());

            // add potential differentiators to the word tree
            $word_incl_differentiator_lst = $row_wrd_lst->differentiators_filtered($phr_lst_all);
            log_debug('differentiator words: ' . $word_incl_differentiator_lst->name());
            log_debug('row words after differentiators added: ' . $row_wrd_lst->name());

            // filter the value list by the row words used
            $row_phr_lst_incl = clone $row_wrd_lst;
            log_debug('row phrase list: ' . $row_phr_lst_incl->name());
            $used_value_lst = $used_value_lst->filter_by_phrase_lst($row_phr_lst_incl);
            log_debug('used values for all rows: ' . $lib->dsp_count($used_value_lst->lst));

            // get the common words
            $common_lst = $used_value_lst->common_phrases();
            log_debug('common: ' . $common_lst->dsp_name());

            // get all words not yet part of the table rows, columns or common words
            $extra_phrases = clone $phr_lst_all;
            $extra_phrases->not_in($word_incl_differentiator_lst);
            $extra_phrases->not_in($common_lst);
            if ($time_lst != null) {
                $extra_phrases->not_in($time_lst);
            }
            log_debug('extra phrase, that might need to be added to each table cell: ' . $extra_phrases->dsp_name());

            // display the common words
            // TODO Prio 3 sort the words and use the short form e.g. in mio. CHF instead of in CHF millions
            if (count($common_lst->lst) > 0) {
                $common_text = '(in ';
                foreach ($common_lst->lst as $common_word) {
                    if ($common_word->id() <> $common_word->phrase()->id()) {
                        $common_text .= $common_word->dsp_tbl_row();
                    }
                }
                $common_text .= ')';
                $result .= $html->dsp_line_small($common_text);
            }
            $result .= '<br>';

            // display the table
            $result .= $html->dsp_tbl_start();
            $result .= '   <colgroup>' . "\n";
            //$result .= '<col span="'.sizeof($time_lst)+1.'">';
            $result .= '    <col span="7">' . "\n";
            $result .= '  </colgroup>' . "\n";
            $result .= '  <tbody>' . "\n";

            // display the column heads
            $result .= '  <tr>' . "\n";
            $result .= '    <th></th>' . "\n";
            foreach ($time_lst->lst() as $time_word) {
                $result .= $time_word->dsp_obj()->dsp_th($url_arr, styles::STYLE_RIGHT);
            }
            $result .= '  </tr>' . "\n";

            // temp: display the word tree
            $last_words = '';
            $id = 0; // TODO Prio 2 review and rename
            foreach ($row_wrd_lst->lst as $sub_wrd) {
                $wrd_ids = array();
                $wrd_ids[] = $this->phr->id();
                $wrd_ids[] = $sub_wrd->id();
                foreach ($common_lst->id_lst() as $extra_id) {
                    if (!in_array($extra_id, $wrd_ids)) {
                        $wrd_ids[] = $extra_id;
                    }
                }

                // check if row is empty
                $row_has_value = false;
                $grp = new group($usr);
                $grp->load_by_ids(new phr_ids($wrd_ids));
                foreach ($time_lst->lst() as $time_wrd) {
                    $tbl_value = $used_value_lst->get_by_grp($grp, $time_wrd);
                    if ($tbl_value->number() <> "") {
                        $row_has_value = true;
                        $val_main = $tbl_value;
                    }
                }

                if (!$row_has_value) {
                    log_debug('no value found for ' . $grp->name() . ' skip row');
                } else {
                    $result .= '  <tr>' . "\n";
                    $result .= $sub_wrd->dsp_tbl(0);

                    foreach ($time_lst->lst() as $time_wrd) {
                        $val_wrd_ids = $wrd_ids;
                        if (!in_array($time_wrd->id, $val_wrd_ids)) {
                            $val_wrd_ids[] = $time_wrd->id();
                        }

                        // get the phrase group for the value row
                        // to be done for the list at once
                        $grp = new group($usr);
                        $grp->load_by_ids(new phr_ids($val_wrd_ids));
                        $lib = new library();
                        log_debug("val ids " . $lib->dsp_array($val_wrd_ids) . " = " . $grp->id() . ".");

                        $tbl_value = $used_value_lst->get_by_grp($grp, $time_wrd);
                        if ($tbl_value->number() == "") {
                            $result .= '      <td class="' . styles::STYLE_RIGHT . '">' . "\n";

                            // to review
                            $add_phr_lst = clone $common_lst;
                            $add_phr_ids = $common_lst->id_lst();
                            $type_ids = array();
                            foreach ($add_phr_lst->id_lst() as $pos) {
                                $type_ids[] = 0;
                            }

                            if ($sub_wrd->id() > 0) {
                                $add_phr_lst->add($sub_wrd->phrase(), $msg);
                                $add_phr_ids[] = $sub_wrd->id();
                                $type_ids[] = $sub_wrd->id(); // TODO Prio 1 check if it should not be $type_word_id
                            }
                            // if values for just one column are added, the column head word id is already in the common id list and due to that does not need to be added
                            if (!in_array($time_wrd->id(), $add_phr_ids) and $time_wrd->id() > 0) {
                                $add_phr_lst->add($time_wrd->phrase(), $msg);
                                $add_phr_ids[] = $time_wrd->id();
                                $type_ids[] = 0;
                            }

                            $result .= '      ' . \Zukunft\ZukunftCom\main\php\web\html\btn_add_value_fast($modal_nbr, $add_phr_lst, $this->phr, $common_lst, $url_arr);
                            $modal_nbr++;
                            $result .= '      </td>' . "\n";
                        } else {
                            $result .= $tbl_value->dsp_tbl($msg, $url_arr);
                            // maybe display the extra words of this value
                        }
                    }
                    $result .= '  </tr>' . "\n";
                }

                // display the row differentiators
                log_debug("... get differentiator for " . $sub_wrd->id() . " and user " . $usr->name . ".");
                // get all potential differentiator words
                $sub_wrd_lst = $sub_wrd->lst();
                $differentiator_words = $sub_wrd_lst->differentiators_filtered($phr_lst_all);
                $sub_phr_lst = $sub_wrd_lst->phrase_lst();
                $differentiator_phrases = $differentiator_words->phrase_lst();
                log_debug("... show differentiator of " . $differentiator_phrases->name() . ".");
                // select only the differentiator words that have a value for the main word
                //$differentiator_phrases = zu_lst_in($differentiator_phrases, $extra_phrases);
                $differentiator_phrases = $differentiator_phrases->filter($extra_phrases);

                // find direct differentiator words
                //$differentiator_type = cl(SQL_LINK_TYPE_DIFFERENTIATOR);
                log_debug("... get differentiator type " . $differentiator_phrases->name() . ".");
                $type_phrases = $sub_phr_lst->differentiators();

                // if there is more than one type of differentiator group the differentiators by type
                // and add on each one an "other" line, if the sum is not 100%

                //foreach ($type_word_ids as $type_word_id) {
                foreach ($type_phrases->lst as $type_phr) {
                    if ($type_phr->id <> 1) {
                        $result .= '  <tr>' . "\n";
                        //$result .= '      <td>&nbsp;</td>';
                        $result .= $type_phr->dsp_tbl(0);
                        $result .= '  </tr>' . "\n";
                    }
                    // display the differentiator rows that are matching to the word type (e.g. the country)
                    //foreach (array_keys($differentiator_phrases) as $diff_word_id) {
                    $time_wrd = null;
                    $diff_phrase = null;
                    foreach ($differentiator_phrases->lst as $diff_phrase) {
                        if ($diff_phrase->is_a($type_phr)) {
                            $result .= '  <tr>' . "\n";
                            //$result .= '      <td>&nbsp;</td>';
                            $result .= $sub_wrd->dsp_tbl(0);
                            $wrd_ids = array();
                            $wrd_ids[] = $this->phr->id();
                            if (!in_array($sub_wrd->id, $wrd_ids)) {
                                $wrd_ids[] = $sub_wrd->id();
                            }
                            if (!in_array($diff_phrase->id, $wrd_ids)) {
                                $wrd_ids[] = $diff_phrase->id();
                            }
                            foreach ($common_lst->id_lst() as $extra_id) {
                                if (!in_array($extra_id, $wrd_ids)) {
                                    $wrd_ids[] = $extra_id;
                                }
                            }

                            foreach ($time_lst->lst() as $time_wrd) {
                                $val_wrd_ids = $wrd_ids;
                                if (!in_array($time_wrd->id, $val_wrd_ids)) {
                                    $val_wrd_ids[] = $time_wrd->id();
                                }

                                // get the phrase group for the value row
                                // to be done for the list at once
                                $grp = new group($usr);
                                $grp->load_by_ids(new phr_ids($val_wrd_ids));
                                $lib = new library();
                                log_debug("val ids " . $lib->dsp_array($val_wrd_ids) . " = " . $grp->id() . ".");

                                $tbl_value = $used_value_lst->get_by_grp($grp, $time_wrd);
                                if ($tbl_value->number() == "") {
                                    $result .= '      <td class="' . styles::STYLE_RIGHT . '">' . "\n";

                                    // to review
                                    $add_phr_lst = $common_lst;
                                    $add_phr_ids = $common_lst->id_lst();
                                    $type_ids = array();
                                    foreach ($add_phr_lst->id_lst() as $pos) {
                                        $type_ids[] = 0;
                                    }

                                    if ($sub_wrd->id() > 0) {
                                        $add_phr_lst->add($sub_wrd->phrase(), $msg);
                                        $add_phr_ids[] = $sub_wrd->id();
                                        $type_ids[] = $type_phr->id();
                                    }
                                    if ($diff_phrase->id() <> 0) {
                                        $add_phr_lst->add($diff_phrase, $msg);
                                        $add_phr_ids[] = $diff_phrase->id();
                                        $type_ids[] = 0;
                                    }
                                    // if values for just one column are added, the column head word id is already in the common id list and due to that does not need to be added
                                    if (!in_array($time_wrd->id, $add_phr_ids) and $time_wrd->id() > 0) {
                                        $add_phr_lst->add($time_wrd->phrase(), $msg);
                                        $add_phr_ids[] = $time_wrd->id();
                                        $type_ids[] = 0;
                                    }

                                    $result .= '      ' . \Zukunft\ZukunftCom\main\php\web\html\btn_add_value($add_phr_lst, $type_ids, $url_arr);
                                    $result .= '      </td>' . "\n";
                                } else {
                                    $result .= $tbl_value->dsp_tbl($msg, $url_arr);
                                    // maybe display the extra words of this value
                                }
                            }
                            $result .= '  </tr>' . "\n";
                        }
                    }
                    // add a new part value for the sub_word
                    if (!empty($differentiator_phrases)) {
                        $result .= '  <tr>' . "\n";
                        $result .= '      <td class="' . styles::STYLE_RIGHT . '">' . "\n";

                        // to review
                        $add_phr_ids = $common_lst->id_lst();
                        $type_ids = array();
                        foreach ($add_phr_ids as $pos) {
                            $type_ids[] = 0;
                        }

                        $add_phr_ids[] = $sub_wrd->id();
                        if ($time_wrd != null) {
                            $add_phr_ids[] = $time_wrd->id();
                        }
                        if ($diff_phrase != null) {
                            $add_phr_ids[] = $diff_phrase->id();
                        }
                        $type_ids[] = $type_phr->id();
                        $type_ids[] = $type_phr->id();
                        $type_ids[] = $type_phr->id();

                        $result .= '      &nbsp;&nbsp;' . \Zukunft\ZukunftCom\main\php\web\html\btn_add_value($add_phr_ids, $type_ids, $url_arr);
                        $result .= '      </td>' . "\n";
                        $result .= '  </tr>' . "\n";
                    }
                }

            }

            // allow the user to add a completely new value
            if ($last_words == '') {
                $last_words = $id;
            }

            // add an extra row to add new rows
            $result .= '  <tr>' . "\n";
            $result .= '      <td>' . "\n";

            // offer the user to add a new row related word
            $result .= $phr_row->btn_add($msg, $url_arr);
            $result .= '&nbsp;&nbsp;';

            // offer the user to add a new value e.g. to add a value for a new year
            // this extra adds value button is needed for the case that all values are filled and due to that there is no other plus sign on the table
            if (isset($val_main)) {
                foreach ($time_lst->lst() as $time_wrd) {
                    $result .= '      <td class="' . styles::STYLE_RIGHT . '">' . "\n";
                    $result .= $val_main->btn_add($url_arr);
                    $result .= '      </td>' . "\n";
                }
            }

            $result .= '      </td>' . "\n";
            $result .= '  </tr>' . "\n";

            $result .= '    </tbody>' . "\n";
            $result .= $html->dsp_tbl_end();

            $result .= '<br><br>';

        }
        log_debug("... done");

        return $result;
    }
    */

}
