<?php

/*

    web/phrase/phrase_list.php - create the html code to display a phrase list
    --------------------------

    TODO Prio 3 create a value matrix based on this phrase list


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

namespace Zukunft\ZukunftCom\main\php\web\phrase;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

//include_once html_paths::SANDBOX . 'sandbox_list_named.php';
include_once html_paths::GROUP . 'group.php';
include_once html_paths::HELPER . 'data_object.php';
// only a const of the frontend config is used, so not included, because config extends value_list (like sandbox_list_named)
//include_once html_paths::HELPER . 'config.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
//include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::SANDBOX . 'ListBase.php';
// only named in the return type of get_by_code_id like in ListBase, which php compares by the name, so not included
//include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::USER . 'user_message.php';
//include_once html_paths::VERB . 'verb.php';
include_once html_paths::VERB . 'verb_list.php';
// only named in the return type of get_by_code_id like in ListBase, which php compares by the name, so not included
//include_once html_paths::VIEW . 'view.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'triple_list.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::WORD . 'word_list.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'chart_types.php';
include_once html_paths::SHARED_ENUM . 'table_orders.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'CombineObject.php';
include_once html_paths::SHARED_HELPER . 'IdObject.php';
include_once html_paths::SHARED_HELPER . 'TextIdObject.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class phrase_list extends sandbox_list_named
{

    // the link levels from "column (system)": the column tiers, their column definitions and
    // the order triples that chain the definitions
    const int COLUMN_LEVELS = 3;
    // the relation levels from "chart type (system)" to the charts of a table: the tier and the
    // assignment of the chart; the chart triple with its chart type word and the plotted
    // columns is the from side of the assignment, which the api delivers with the assignment
    const int CHART_LEVELS = 2;
    // the relation levels from "sort order (system)" to the default orders of a table, which
    // are defined like the charts: the tier and the assignment of the order
    const int SORT_LEVELS = 2;
    // the internal error of a caller that asks for the group of an empty list, followed by the callers
    const string MSG_EMPTY_GROUP = 'Cannot create phrase group for an empty list called by ';
    // the keys of a calculator of calculator_refines(): the view that shows it and the phrases that it refines
    const string CALC_VIEW = 'view';
    const string CALC_REFINED = 'refined';

    // the linked phrases keyed by their id by direction and phrase id of a copy for the build of
    // one table (see with_link_index) or null if each request scans the list
    private ?array $link_index = null;
    // the number of changes of this list (ListOf::changes) and the triples by the id of their from phrase at that time
    private ?array $from_index = null;
    // the number of changes of this list with the id of the symbol verb and the symbol triples at that time
    // by the id of the symbol and by the id of the phrase that it stands for
    private ?array $symbol_index = null;

    /*
     * set and get
     */

    /**
     * set the vars of this phrase list frontend object based on the url array
     * the comma-separated phrase ids are read from the CONTEXT field;
     * the sign of each id encodes the class (positive = word, negative = triple)
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        if (array_key_exists(url_var::CONTEXT, $url_array)) {
            $id_csv = $url_array[url_var::CONTEXT];
            if ($id_csv !== '' && $id_csv !== null) {
                foreach (explode(',', $id_csv) as $id_str) {
                    $id_int = (int)$id_str;
                    $phr = new phrase();
                    // positive phrase id = word, negative = triple (see phrase::id())
                    if ($id_int >= 0) {
                        $phr->set_obj(new word());
                    } else {
                        $phr->set_obj(new triple());
                    }
                    $phr->set_id($id_int);
                    $this->add($phr, $msg);
                }
            }
        }
        return $msg;
    }

    /**
     * set the vars of a phrase list based on the given json
     * @param array $json_array an api single object json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        return parent::api_mapper_list($json_array, new phrase());
    }


    /*
     * load
     */

    /**
     * the phrase with the given name from this list or else from the backend, e.g. the name that a
     * datalist field submits instead of the phrase id
     *
     * @param string $name the name of the word or triple
     * @param user_message $msg to report a phrase name that the user needs to correct
     * @return phrase|null the phrase or null if no phrase has the name
     */
    function load_or_get_by_name(string $name, user_message $msg): ?phrase
    {
        $phr = $this->get_by_name($name, $msg);
        if ($phr == null) {
            $phr_loaded = new phrase();
            if ($phr_loaded->load_by_name($name, $msg)) {
                $phr = $phr_loaded;
            } else {
                // an unknown phrase name is a user input that the user can correct
                $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => $name]);
            }
        }
        return $phr;
    }

    /**
     * add the phrases related to the given phrase to the list
     * @param phrase $phr
     * @param foaf_direction $direction
     * @param user_message $msg with the requesting user for whom the related phrases are selected
     * @param verb_list|null $link_types
     * @return bool
     */
    function load_related(phrase $phr, foaf_direction $direction, user_message $msg, ?verb_list $link_types = null): bool
    {
        $result = false;

        // TODO Prio 2 move the
        $api = new rest_call();
        $data = array();
        $data[url_var::PHRASE] = $phr->id();
        $data[url_var::DIRECTION] = $direction->value;
        $data[url_var::LEVELS] = 1;
        $json_body = $api->api_get(self::class, $data, $msg, $phr->name());
        $this->api_mapper($json_body);
        if (!$this->is_empty()) {
            $result = true;
        }
        return $result;
    }

    /**
     * add the phrases related to the phrase with the given name to the list
     *
     * by name and not by id, because the frontend knows a system phrase from a shared const with
     * its name, but never its database id (see docs/llm/constants.md); a system phrase with a code
     * id is loaded with load_related_by_code_id, because its name depends on the language
     *
     * @param string $name the name of the phrase whose related phrases should be added
     * @param foaf_direction $direction up for the parents, down for the children
     * @param user_message $msg to report a problem of the api message to the user
     * @param int $levels the number of link levels to follow, one for the direct links only
     * @return bool true if at least one phrase has been added to this list
     */
    function load_related_by_name(
        string         $name,
        foaf_direction $direction,
        user_message   $msg,
        int            $levels = 1
    ): bool
    {
        $data = array();
        $data[url_var::NAME] = $name;
        $data[url_var::DIRECTION] = $direction->value;
        $data[url_var::LEVELS] = $levels;
        return $this->add_by_api($data, $msg, $name);
    }

    /**
     * add the phrases related to the system phrase with the given code id to the list
     *
     * by code id and not by name like load_related_by_name, because the frontend knows a system phrase from a shared
     * const and the code id is the same in every language, while the api names the phrases in the language of the page
     * e.g. "globales Problem" for "global problem"
     *
     * @param string $code_id the code id of the phrase whose related phrases should be added e.g. "global_problem"
     * @param foaf_direction $direction up for the parents, down for the children
     * @param user_message $msg to report a problem of the api message to the user
     * @param int $levels the number of link levels to follow, one for the direct links only
     * @return bool true if at least one phrase has been added to this list
     */
    function load_related_by_code_id(
        string         $code_id,
        foaf_direction $direction,
        user_message   $msg,
        int            $levels = 1
    ): bool
    {
        $data = array();
        $data[url_var::CODE_ID] = $code_id;
        $data[url_var::DIRECTION] = $direction->value;
        $data[url_var::LEVELS] = $levels;
        return $this->add_by_api($data, $msg, $code_id);
    }

    /**
     * add the phrases linked to any of the given phrases to this list
     *
     * one call for the whole list, because a page normally needs the links of many phrases at
     * once, e.g. of every phrase that the values of a table carry
     *
     * @param phrase_list $phr_lst the phrases whose linked phrases should be added
     * @param foaf_direction $direction up for the parents, down for the children
     * @param user_message $msg to report a problem of the api message to the user
     * @return bool true if at least one phrase has been added to this list
     */
    function load_related_by_ids(
        phrase_list    $phr_lst,
        foaf_direction $direction,
        user_message   $msg
    ): bool
    {
        $data = array();
        $data[url_var::ID_LST] = implode(',', $phr_lst->ids());
        $data[url_var::DIRECTION] = $direction->value;
        return $this->add_by_api($data, $msg, $phr_lst->short_names());
    }

    /**
     * add the phrases on one side of the triples of a verb to this list, each phrase once, e.g. the
     * parents of the verb "is a" as the categories that a word can be defined as
     *
     * @param verb $vrb the verb of the triples e.g. "is a"
     * @param foaf_direction $direction up for the to side (the parents), down for the from side (the children)
     * @param user_message $msg to report a problem of the api message to the user
     * @return bool true if at least one phrase has been added to this list
     */
    function load_by_verb(verb $vrb, foaf_direction $direction, user_message $msg): bool
    {
        $data = array();
        $data[url_var::VERB] = $vrb->id();
        $data[url_var::DIRECTION] = $direction->value;
        return $this->add_by_api($data, $msg, $vrb->name());
    }

    /**
     * add the phrases with the given ids to this list, e.g. to name the phrases that a url has selected
     *
     * @param array $ids the phrase ids, positive for a word and negative for a triple
     * @param user_message $msg to report a problem of the api message to the user
     * @return bool true if at least one phrase has been added to this list
     */
    function load_by_ids(array $ids, user_message $msg): bool
    {
        $data = array();
        $data[url_var::ID_LST] = implode(',', $ids);
        return $this->add_by_api($data, $msg);
    }

    /**
     * the phrases of this list whose name starts with the given chars ignoring the case, like the backend
     * search by the start of a name, e.g. to offer the phrases that match a few typed chars
     *
     * @param string $pattern the first chars of the phrase names e.g. "ci" for "city"
     * @param user_message $msg to report a problem of the list
     * @return phrase_list the matching phrases of this list
     */
    function filter_by_name_start(string $pattern, user_message $msg): phrase_list
    {
        $result = new phrase_list();
        $start = mb_strtolower($pattern);
        foreach ($this->lst() as $phr) {
            if (str_starts_with(mb_strtolower($phr->name()), $start)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * add the phrases that the phrase list api returns for the given request to this list
     *
     * @param array $data the url vars of the api request e.g. the verb and the direction
     * @param user_message $msg to report a problem of the api message to the user
     * @param string $step_name what the phrases are loaded for e.g. the name of the phrase, shown below the loading text of a slow page
     * @return bool true if at least one phrase has been added to this list
     */
    private function add_by_api(array $data, user_message $msg, string $step_name = ''): bool
    {
        $count = $this->count();
        $api = new rest_call();
        $json_body = $api->api_get(self::class, $data, $msg, $step_name);
        $msg->merge($this->api_mapper($json_body));
        return $this->count() > $count;
    }

    /**
     * add the triples that define the table columns to this list
     *
     * a column is defined by a triple that links a phrase to a system column tier, e.g. the
     * triple "column loss" links "loss" to "major column (system)", so the definitions of one
     * tier are the triples that point to the tier phrase; without them a value table falls back
     * to the impact ranking instead of the column order the tiers and the order triples give
     *
     * a tier is what "column (system)" can be, so "column (system)" is the from side of the tier
     * triple, while a definition points to its tier with the to side and the order triples that
     * chain the definitions link a definition to a definition; the walk therefore follows both
     * directions, and three levels from "column (system)" are the tiers, their definitions and
     * the order triples, which is why one api call fills the cache
     *
     * @param user_message $msg to report a problem of the api message to the user
     * @return bool true if at least one column definition has been added to this list
     */
    function load_column_definitions(user_message $msg): bool
    {
        return $this->load_related_by_code_id(
            triples::SYSTEM_COLUMN_CODE_ID, foaf_direction::BOTH, $msg, self::COLUMN_LEVELS);
    }

    /**
     * load the chart definitions of a table: the chart type tiers, the charts assigned to them,
     * the chart triples with the plotted columns and the chart type words (see chart_definitions)
     *
     * @param user_message $msg to report a problem of the api call
     * @return bool true if the definitions have been loaded
     */
    function load_chart_definitions(user_message $msg): bool
    {
        return $this->load_related_by_code_id(
            triples::SYSTEM_CHART_TYPE_CODE_ID, foaf_direction::BOTH, $msg, self::CHART_LEVELS);
    }

    /**
     * the default charts of a table defined in this list (docs/llm/frontend.md "A table as a
     * chart"): a chart is the triple "<chart type> of <column>" or "<chart type> of <column>
     * and <column>" assigned to the default chart type tier, e.g. "range bars of potential
     * loss" and "scatter plot of potential gain and initial effort" for the start page ranking
     *
     * a table that shows the major columns only, e.g. the initial start page, shows the charts
     * of the major chart type tier instead, e.g. the leverage plot of the gain against the loss,
     * because a default chart may plot a column that this table does not show; without a major
     * chart the default charts are shown
     *
     * @param user_message $msg to report a chart type word without the code id of a chart type
     * @param bool $major_only true if the table shows the major columns only
     * @return array per chart the chart type and the phrases of the plotted columns, the y axis first, which select
     *               a column of the table by their id, because the api sends them in the language of the page
     */
    function chart_definitions(user_message $msg, bool $major_only = false): array
    {
        $result = [];
        $charts = $this->tier_members(triples::SYSTEM_CHART_TYPE_DEFAULT_CODE_ID, $msg);
        $major_charts = $major_only ? $this->tier_members(triples::SYSTEM_CHART_TYPE_MAJOR_CODE_ID, $msg) : [];
        if ($major_charts != []) {
            $charts = $major_charts;
        }
        foreach ($charts as $chart) {
            // the chart type word nested in the chart triple carries the chart type as its code
            // id, because the api loads the sides of a nested triple completely
            $type_wrd = $chart->get_from();
            $type_name = $type_wrd?->name() ?? '';
            $type = chart_types::tryFrom($type_wrd?->obj()?->code_id ?? '');
            if ($type == null) {
                $msg->add_finding_with_vars(msg_id::CHART_TYPE_UNKNOWN, [msg_id::VAR_NAME => $type_name]);
            } else {
                $result[] = [$type, $this->chart_columns($chart->get_to(), $msg)];
            }
        }
        return $result;
    }

    /**
     * load the default sort orders of a table: the sort order tiers, the orders assigned to
     * them and the order triples with the condition word and the column (see sort_definitions)
     *
     * @param user_message $msg to report a problem of the api call
     * @return bool true if the definitions have been loaded
     */
    function load_sort_definitions(user_message $msg): bool
    {
        return $this->load_related_by_code_id(
            triples::SYSTEM_SORT_ORDER_CODE_ID, foaf_direction::BOTH, $msg, self::SORT_LEVELS);
    }

    /**
     * the default sort orders of a table defined in this list, which sort the rows if the url
     * of the page names no order: an order is the triple "<condition> of <column>" assigned to
     * the default sort order tier, e.g. "numeric descending of potential loss" for the start
     * page ranking; the first order is the prime order and the next ones the sub orders
     *
     * @param user_message $msg to report a condition word without the code id of a condition
     * @return array per order the condition (table_orders) and the phrase of the column, null if the order names none
     */
    function sort_definitions(user_message $msg): array
    {
        return $this->sort_definitions_of($this->tier_members(triples::SYSTEM_SORT_ORDER_DEFAULT_CODE_ID, $msg), $msg);
    }

    /**
     * @param phrase[] $orders the order triples "<condition> of <column>" e.g. of one table
     * @param user_message $msg to report a condition word without the code id of a condition
     * @return array per order the condition (table_orders) and the phrase of the column, null if the order names none,
     *               which selects the column of the table by its id, because the api sends it in the language of the page
     */
    function sort_definitions_of(array $orders, user_message $msg): array
    {
        $result = [];
        foreach ($orders as $order) {
            // the condition word nested in the order triple carries the condition as its code id
            $cond_wrd = $order->get_from();
            $cond = table_orders::tryFrom($cond_wrd?->obj()?->code_id ?? '');
            if ($cond == null) {
                $msg->add_finding_with_vars(msg_id::SORT_CONDITION_UNKNOWN, [msg_id::VAR_NAME => $cond_wrd?->name() ?? '']);
            } else {
                $result[] = [$cond, $order->get_to()];
            }
        }
        return $result;
    }

    /**
     * the chart or order triples assigned to a chart type or sort order tier with "<chart> can be <tier>"
     *
     * @param string $tier_code_id the code id of the tier e.g. triples::SYSTEM_CHART_TYPE_DEFAULT_CODE_ID, because
     *                             the api sends the name of the tier in the language of the page
     * @param user_message $msg to report a problem of reading a phrase of the list
     * @return array the chart triples as the list has them, in the order of the list
     */
    private function tier_members(string $tier_code_id, user_message $msg): array
    {
        $result = [];
        $code_ids = $this->code_id_map();
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple() and $this->side_code_id($phr->obj()->get_to(), $code_ids) == $tier_code_id) {
                $chart = $this->list_triple($phr->obj()->get_from(), $msg);
                if ($chart != null) {
                    $result[] = $chart;
                }
            }
        }
        return $result;
    }

    /**
     * @param phrase|null $phr the "to" side of a chart triple: the plotted column or the pair
     *                         "<column> and <column>" with the y axis column first
     * @param user_message $msg to report a problem of reading a phrase of the list
     * @return array the phrases of the plotted columns, null for a side of the pair that the api has not sent
     */
    private function chart_columns(?phrase $phr, user_message $msg): array
    {
        $result = [];
        if ($phr != null) {
            $pair = $this->list_triple($phr, $msg);
            if ($pair != null and $pair->get_verb()->get_code_id() == verbs::AND) {
                $result = [$pair->get_from(), $pair->get_to()];
            } else {
                $result = [$phr];
            }
        }
        return $result;
    }

    /**
     * the triple that a nested phrase of a triple names, with its verb, from and to
     *
     * a "from" or "to" phrase of a triple may come from the api json with its id and name only,
     * so the triple is taken from the list entry of the same name, which the definition load
     * delivers; if the list has no such entry the nested triple is used as it is
     *
     * @param phrase|null $phr a phrase that may name a triple
     * @param user_message $msg to report a problem of reading a phrase of the list
     * @return triple|null the triple or null if the phrase is no triple
     */
    private function list_triple(?phrase $phr, user_message $msg): ?triple
    {
        $result = null;
        if ($phr != null and $phr->is_triple()) {
            $result = $phr->obj();
            $lst_phr = $this->get_by_name($phr->name(), $msg);
            if ($lst_phr != null and $lst_phr->is_triple()) {
                $result = $lst_phr->obj();
            }
        }
        return $result;
    }

    /**
     * add the phrases related to the given formula to the list
     * @param formula $frm
     * @return bool
     */
    function load_by_formula(formula $frm, user_message $msg): bool
    {
        $result = false;

        // TODO Prio 2 move the
        $api = new rest_call();
        $data = array();
        $data[url_var::FORMULAS] = $frm->id();
        $json_body = $api->api_get(self::class, $data, $msg, $frm->name());
        $this->api_mapper($json_body);
        if (!$this->is_empty()) {
            $result = true;
        }
        return $result;
    }

    /**
     * if the phrase list is empty fill it with some general suggested phrases
     * to offer to the user at least a basic selection even if the backend connection is temporary lost
     * @return bool
     */
    function load_fallback(user_message $msg): bool
    {
        $result = false;
        if ($this->is_empty()) {
            $this->set_lst($this->phrases_often_used($msg)->lst());
            $result = true;
        }
        return $result;
    }

    /**
     * the phrases that the system uses most often are part of the initial cache load, so they are
     * known even if the backend connection is temporary lost (see api\ui_config::api_json)
     *
     * @return phrase_list with the most often used phrases as a frontend fallback list
     */
    private function phrases_often_used(user_message $msg): phrase_list
    {
        global $ui_sys;

        $lst = new phrase_list();
        $lst->merge($ui_sys?->typ_lst_cache?->phr_sys ?? new phrase_list(), $msg);
        return $lst;
    }


    /*
     * related
     */

    /**
     * get the phrase of the most relevant result
     * e.g. "happy time points" for "global problems"
     * @return phrase_list the main phrase of the most relevant result
     */
    function result_phrases_most_relevant(): phrase_list
    {
        $phr = new phrase_list();
        // TODO Prio 2 review temp solution
        //$phr->load_by_name();
        return $phr;
    }

    /**
     * get the ids of the phrases that this list links to the given phrase by a triple
     * e.g. for "global problem" the ids of "global warming" and "populism", because the list
     * contains the triples "global warming (global problem)" and "populism (global problem)"
     * the verb does not matter, because e.g. "is a" and "can be" both classify the from side,
     * except "of", which attributes the from side to the to side instead of classifying it:
     * "potential loss of reason" makes "potential loss" no reason
     *
     * the given phrase is found by its id, because the api sends the phrases of a number in the
     * default language, but the related phrases in the language of the page
     *
     * @param phrase $phr the phrase whose children should be returned
     * @return array the phrase ids of the phrases that link to the given phrase
     */
    function child_ids(phrase $phr): array
    {
        return array_keys($this->linked_phrases($phr, foaf_direction::DOWN));
    }

    /**
     * get the names of the phrases that this list links the given phrase to by a triple, the
     * mirror of child_ids: e.g. for "global warming" the name "global problem", because the
     * list contains the triple "global warming (global problem)"; the given phrase is found by
     * its id, but the names are the ones of this list, because they are the text that a row is
     * sorted by
     *
     * @param phrase $phr the phrase whose parents should be returned
     * @return array the names of the phrases that the given phrase links to
     */
    function parent_names(phrase $phr): array
    {
        return array_values(array_map(fn(phrase $par) => $par->name(), $this->linked_phrases($phr, foaf_direction::UP)));
    }

    /**
     * @param phrase $phr the phrase whose linked phrases should be returned
     * @param foaf_direction $direction UP for the phrases the given phrase links to, DOWN for the phrases that link to it
     * @return array the linked phrases keyed by their phrase id, each once
     */
    private function linked_phrases(phrase $phr, foaf_direction $direction): array
    {
        if ($this->link_index !== null) {
            $result = $this->link_index[$direction->value][$phr->id()] ?? [];
        } else {
            $result = [];
            foreach ($this->lst() as $lst_phr) {
                if ($lst_phr->is_triple() and $lst_phr->obj()->get_verb()?->name() != verbs::OF_NAME) {
                    $trp = $lst_phr->obj();
                    // the parents are on the "to" side of the triples that start with the phrase
                    [$own, $linked] = [$trp->get_from(), $trp->get_to()];
                    if ($direction == foaf_direction::DOWN) {
                        [$own, $linked] = [$trp->get_to(), $trp->get_from()];
                    }
                    // a phrase without id is no phrase of a number and a side without id links to nothing
                    $linked_id = $linked?->id() ?? 0;
                    if ($phr->id() != 0 and $own?->id() == $phr->id() and $linked_id != 0) {
                        $result[$linked_id] ??= $linked;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * a copy of this list that answers child_ids and parent_names from an index of the
     * triple links created in one pass by the rules of linked_phrases, e.g. for the build of
     * one table, which asks for the children of the same phrases many times; the copy must not
     * be changed, because the index would not follow a change of the list or of its triples
     *
     * @return phrase_list the copy with the link index
     */
    function with_link_index(): phrase_list
    {
        $index = [foaf_direction::UP->value => [], foaf_direction::DOWN->value => []];
        foreach ($this->lst() as $lst_phr) {
            if ($lst_phr->is_triple() and $lst_phr->obj()->get_verb()?->name() != verbs::OF_NAME) {
                $trp = $lst_phr->obj();
                $from = $trp->get_from();
                $to = $trp->get_to();
                // the parents of the from side are on the to side, the children of the to side on the from side
                foreach ([foaf_direction::UP->value => [$from, $to], foaf_direction::DOWN->value => [$to, $from]] as $dir => [$own, $linked]) {
                    $own_id = $own?->id() ?? 0;
                    $linked_id = $linked?->id() ?? 0;
                    if ($own_id != 0 and $linked_id != 0) {
                        $index[$dir][$own_id][$linked_id] ??= $linked;
                    }
                }
            }
        }
        $result = clone $this;
        $result->link_index = $index;
        return $result;
    }

    /**
     * the phrases that this list links to the given phrase by a triple
     *
     * the phrase counterpart of child_ids, used where the phrase is needed and not only the id,
     * e.g. to load the values of the global problems from the api; unlike children() this
     * matches the "to" side and returns the linked phrases instead of the linking triples
     *
     * @param phrase $phr the phrase whose children should be returned
     * @return phrase_list the phrases that link to the given phrase
     */
    function child_phrases(phrase $phr): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $lst_phr) {
            if ($lst_phr->is_triple()) {
                $trp = $lst_phr->obj();
                if ($trp->get_to()?->name() == $phr->name()) {
                    $from = $trp->get_from();
                    if ($from != null and !$result->has_id($from->id())) {
                        $result->add_phrase($from);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * the phrases with the calculator view that refine a phrase by a triple of this list, e.g.
     * "global climate change cost 2026" that refines "global warming", so that the links of the
     * calculators can be loaded with the other phrases that they refine e.g. "potential loss"
     *
     * @return phrase_list the calculators, each once
     */
    function calculators(): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $lnk) {
            $calc = $lnk->get_from();
            if ($lnk->is_calculator_refinement() and !$result->has_id($calc->id())) {
                $result->add_phrase($calc);
            }
        }
        return $result;
    }

    /**
     * the phrases that each calculator of this list refines, e.g. "global climate change cost 2026"
     * refines "global warming" and "potential loss", read once for a table, so that each number
     * opens the calculator that explains it best (calculator_url)
     *
     * @return array per phrase id of a phrase with a calculator view the id of its view (CALC_VIEW)
     *               and the ids of the phrases that it refines (CALC_REFINED), sorted by the calculator
     *               id, so that the pick never depends on the order of the api answer
     */
    function calculator_refines(): array
    {
        $result = [];
        foreach ($this->lst() as $lnk) {
            if ($lnk->is_calculator_refinement()) {
                $calc_id = $lnk->get_from()->id();
                $refined_id = $lnk->get_to()->id();
                $result[$calc_id][self::CALC_VIEW] = $lnk->get_from()->own_view_id();
                // a list may hold a triple twice, e.g. once from each of two api calls
                if (!in_array($refined_id, $result[$calc_id][self::CALC_REFINED] ?? [])) {
                    $result[$calc_id][self::CALC_REFINED][] = $refined_id;
                }
            }
        }
        ksort($result);
        return $result;
    }

    /**
     * the calculator that explains a number with the phrases of this list best: of the calculators
     * whose refined phrases are all phrases of the number the one that refines the most, e.g. the
     * loss calculator of global warming for the potential loss of global warming; so a calculator
     * that refines only the phrase of a table row explains every number of the row that no other
     * calculator explains better
     *
     * @param array $calc_refines the view and the refined phrases of each calculator (calculator_refines)
     * @param array $url_arr the url parameters of the calling page for the back link
     * @return string the url of the calculator page, '' if no calculator explains the number
     */
    function calculator_url(array $calc_refines, array $url_arr = []): string
    {
        $calc_id = 0;
        $most = 0;
        foreach ($calc_refines as $id => $calc) {
            $refined_ids = $calc[self::CALC_REFINED];
            if (count($refined_ids) > $most and $this->has_all_ids($refined_ids)) {
                $calc_id = $id;
                $most = count($refined_ids);
            }
        }
        $result = '';
        if ($calc_id != 0) {
            $html = new html_base();
            // the calculator is a phrase view, so it is called with the phrase id, which is negative for a triple
            $result = $html->url_back($calc_refines[$calc_id][self::CALC_VIEW], $calc_id, $url_arr);
        }
        return $result;
    }

    /**
     * @param array $ids the phrase ids to check e.g. the phrases that a calculator refines
     * @return bool true if every given id is the id of a phrase of this list
     */
    private function has_all_ids(array $ids): bool
    {
        return array_diff($ids, $this->ids()) == [];
    }

    /**
     * the triples of this list that link a phrase to the given phrase, because a number of a row
     * can name the link instead of the linked phrase, e.g. "civic education (populism solution)"
     * of "populism solution" names the numbers that the solution has only for populism; like
     * child_ids without the verb "of", because "potential loss of reason" is no reason
     *
     * @param phrase $phr the phrase whose links should be returned
     * @return phrase_list the triples whose "to" side is the given phrase
     */
    function child_links(phrase $phr): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $lst_phr) {
            $is_link = ($lst_phr->is_triple() and $lst_phr->obj()->get_to()?->name() == $phr->name());
            $is_child = ($is_link and $lst_phr->obj()->get_verb()?->name() != verbs::OF_NAME);
            if ($is_child and !$result->has_id($lst_phr->id())) {
                $result->add_phrase($lst_phr);
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase of a table e.g. "populism solution"
     * @return array the phrase ids that a number of a row of the table names, the linked phrases and
     *               the linking triples, e.g. of "civic education" and "civic education (populism solution)";
     *               ids, because the api sends the phrases of a number in the default language
     */
    function row_ids(phrase $phr): array
    {
        $link_ids = $this->child_links($phr)->ids();
        return array_values(array_unique(array_merge($this->child_ids($phr), $link_ids)));
    }

    /**
     * the phrases that the add view asks for or offers for a new child of the given phrase, set by
     * "<<parent> has a <phrase>> can be <keyword>" e.g. the potential loss of a new global problem
     *
     * @param phrase $par the parent of the new phrase e.g. "global problem"
     * @param string $kwd_code_id triples::SYSTEM_ADD_MANDATORY_CODE_ID for the phrases that the add view asks for,
     *                            triples::SYSTEM_ADD_SUGGESTED_CODE_ID for the ones that the user can skip
     * @return phrase_list the to side of each such "has a" triple e.g. "potential loss", empty if the parent has none
     */
    function add_view_phrases(phrase $par, string $kwd_code_id): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $lst_phr) {
            $has_lnk = $this->add_view_link($lst_phr, $kwd_code_id);
            $is_of_par = ($has_lnk != null and $has_lnk->get_from()?->name() === $par->name());
            if ($is_of_par and !$result->has_id($has_lnk->get_to()->id())) {
                $result->add_phrase($has_lnk->get_to());
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr a phrase of this list e.g. "mandatory potential loss of a global problem"
     * @param string $kwd_code_id the code id of the add view keyword e.g. triples::SYSTEM_ADD_MANDATORY_CODE_ID
     * @return phrase|null the "has a" triple that the phrase marks with the keyword e.g. "potential loss of a global
     *                     problem", null if the phrase is no such mark
     */
    private function add_view_link(phrase $phr, string $kwd_code_id): ?phrase
    {
        $result = null;
        $from = $phr->get_from();
        $to = $phr->get_to();
        $is_mark = ($phr->get_verb()?->get_code_id() == verbs::CAN_BE and $from != null and $to != null);
        // the cached phrases, because a side of a triple may carry only its id and name
        if ($is_mark and $this->cached_code_id($to) == $kwd_code_id) {
            $lnk = $this->cached_phrase($from);
            if ($lnk->get_verb()?->get_code_id() == verbs::HAS and $lnk->get_to() != null) {
                $result = $lnk;
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr a side of a triple that may carry only its id and name e.g. "mandatory"
     * @return string|null the code id of the phrase of this list e.g. triples::SYSTEM_ADD_MANDATORY_CODE_ID, null if
     *                     the phrase has none
     */
    private function cached_code_id(phrase $phr): ?string
    {
        $cac_phr = $this->cached_phrase($phr);
        return $cac_phr->obj()?->code_id;
    }

    /**
     * the code ids of this list, to read the code id of a side of a triple with one walk over the list for all
     * triples, while cached_code_id walks the list for each side
     *
     * @return array the code id of each phrase of this list that has one, keyed by the phrase id
     */
    private function code_id_map(): array
    {
        $result = [];
        foreach ($this->lst() as $phr) {
            $code_id = $phr->obj()?->code_id;
            if ($code_id != null) {
                $result[$phr->id()] = $code_id;
            }
        }
        return $result;
    }

    /**
     * the code id of a side of a triple: its own, else the one of the phrase of this list, because a side of a triple
     * may carry only its id and name, else the one of a tier by its name in the default language, because the phrase
     * data answer names the sides only; so a tier with a name in another language is found by its code id only
     * TODO Prio 2 remove the fallback by the name once the phrase data answer sends the code id of a side
     *      (docs/llm/pending_prio_2.md "the tier of a phrase data answer by its code id")
     *
     * @param phrase|null $phr a side of a triple e.g. the tier "major column (system)" of a column definition
     * @param array $code_ids the code ids of this list keyed by the phrase id (see code_id_map)
     * @return string the code id of the side e.g. triples::SYSTEM_COLUMN_MAJOR_CODE_ID or '' if it has none
     */
    private function side_code_id(?phrase $phr, array $code_ids): string
    {
        $result = '';
        if ($phr != null) {
            $own = $phr->obj()?->code_id ?? $code_ids[$phr->id()] ?? null;
            $result = $own ?? triples::SYSTEM_TIER_CODE_IDS[$phr->name()] ?? '';
        }
        return $result;
    }

    /**
     * find a phrase of this list by its code id, because the code id index of the list base is filled for the types
     * only; e.g. the start view finds "global problem" by its code id, because the api sends the name in the language
     * of the page
     *
     * the return type of the parent, because a narrower type e.g. ?phrase needs the class phrase to check the
     * override, which is not yet loaded, because phrase.php includes this file
     *
     * @param string $code_id the code id of the word or triple e.g. triples::GLOBAL_PROBLEM_CODE_ID
     * @return phrase|null the first phrase of this list with the code id or null if no phrase has it
     */
    function get_by_code_id(string $code_id): view|sandbox|IdObject|TextIdObject|CombineObject|null
    {
        $result = null;
        foreach ($this->lst() as $phr) {
            if ($result == null and $code_id != '' and $phr->obj()?->code_id == $code_id) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * the given phrase and every phrase above it in this list: the sides that a triple is built
     * from and the "to" side of each triple that links a phrase up, followed to the top, e.g. for
     * "populism solution" its sides "solution" and "populism" and, via "populism is a global
     * problem", also "global problem" and its side "problem"
     *
     * @param phrase $phr the phrase whose parents are collected
     * @param user_message $msg to report a problem of reading a triple of this list
     * @param bool $sides_only true to follow only the sides that a triple is built from, e.g. "potential gain" and "EUR" of "potential gain in EUR"
     * @return phrase_list the given phrase and its parents, each once
     */
    function parents_all(phrase $phr, user_message $msg, bool $sides_only = false): phrase_list
    {
        $result = new phrase_list();
        $next = [$phr];
        // a phrase already collected is not followed again, which also ends a circular link chain
        while ($next != []) {
            $cur = $this->cached_phrase(array_pop($next));
            if (!$result->has_id($cur->id())) {
                $result->add_phrase($cur);
                $next = array_merge($next, $this->up_phrases($cur, $msg, $sides_only));
            }
        }
        return $result;
    }

    /**
     * the sub types of the given type, e.g. the column tiers "major column (system)" to
     * "marginal column (system)" that "column (system)" can be, or the type itself if it has none
     *
     * @param phrase $typ the type phrase e.g. "column (system)"
     * @param user_message $msg to report a problem of reading a triple of this list
     * @return array the sub type phrases in the order of their definition, e.g. from major to marginal
     */
    function sub_types(phrase $typ, user_message $msg): array
    {
        $result = $this->children($typ, $msg)->lst();
        if ($result == []) {
            $result = [$typ];
        }
        usort($result, fn(phrase $a, phrase $b) => $a->obj()->id() <=> $b->obj()->id());
        return $result;
    }

    /**
     * the triples of this list that link a phrase related to the given parents to the given type,
     * e.g. "column problem (high prio)" for "major column (system)", because "problem" is a parent
     * of "populism solution"; a triple is related if it is built from one of the parents
     *
     * @param phrase $typ the type phrase that the triples point to e.g. "major column (system)"
     * @param phrase_list $par_lst the phrases that relate a triple e.g. all parents of "populism solution"
     * @param user_message $msg to report a problem of reading a triple of this list
     * @return phrase_list the related triples sorted by name
     */
    function related_triples_to(phrase $typ, phrase_list $par_lst, user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->parent_triples($typ, $msg)->lst() as $trp) {
            $from = $trp->get_from();
            if ($from != null and $this->parents_all($from, $msg, true)->has_any_of($par_lst)) {
                $result->add_phrase($trp);
            }
        }
        $result->sort_by_name();
        return $result;
    }

    /**
     * @param phrase_list $phr_lst the phrases to look for
     * @return bool true if at least one of the given phrases is part of this list
     */
    function has_any_of(phrase_list $phr_lst): bool
    {
        $result = false;
        foreach ($phr_lst->lst() as $phr) {
            if ($this->has_id($phr->id())) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase whose direct parents are returned
     * @param user_message $msg to report a problem of reading a triple of this list
     * @param bool $sides_only true for the sides of a triple only, false also for the "to" side of each link up
     * @return array the sides of the phrase if it is a triple and the "to" side of the triples of this list that link it up
     */
    private function up_phrases(phrase $phr, user_message $msg, bool $sides_only): array
    {
        $result = [$phr->get_from(), $phr->get_to()];
        if (!$sides_only) {
            foreach ($this->children($phr, $msg)->lst() as $lnk) {
                $result[] = $lnk->get_to();
            }
        }
        return array_filter($result);
    }

    /**
     * the list triples of this list that collect the phrases of a table column for one row, e.g.
     * "populism reason" (reason of populism), which lists every reason of populism
     *
     * a list triple is often only loaded as the side of a link, e.g. as the "to" side of
     * "GDP per capita change (populism reason)", so the sides of each triple are checked too
     *
     * @param array $col_ids the phrase ids of the column phrases e.g. of "reason" and "solution"
     * @return phrase_list the list triples, each once, whose "from" side is one of the columns
     */
    function column_list_phrases(array $col_ids): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            $candidates = [$phr];
            if ($phr->is_triple()) {
                $candidates[] = $phr->obj()->get_from();
                $candidates[] = $phr->obj()->get_to();
            }
            foreach ($candidates as $candidate) {
                if ($candidate != null and $candidate->is_triple()
                    and $candidate->obj()->get_verb()?->name() == verbs::OF_NAME
                    and in_array($candidate->obj()->get_from()?->id(), $col_ids)
                    and !$result->has_id($candidate->id())) {
                    $result->add_phrase($candidate);
                }
            }
        }
        return $result;
    }

    /**
     * the ids of the phrases that this list defines as table columns, in the order that the
     * column order triples of solution_prio.json give: the "is next main column after" triples
     * chain the main columns and the "is explaining column for" triples place a column behind
     * the main column it explains, e.g. "column loss" explains "column problem (high prio)",
     * so the loss column is right of the problem column and left of the next main column
     *
     * a column is defined by a triple "<phrase> can be <tier>", so this list must carry those
     * triples; a phrase without such a triple is not returned and the caller falls back to its
     * own ranking (see value_list::table_by_related_columns); a definition that the chain does
     * not place is appended, ordered by its tier: a prime column first (shown on every screen),
     * then a second column (hidden on a small screen), then a third column (only on a wide one)
     *
     * the columns are named by the id, because the api sends the definitions in the language of
     * the page, but the phrases of the numbers in the default language
     *
     * @return array the column phrase ids, the leftmost column first
     */
    function column_ids(): array
    {
        $col_by_def = $this->column_definitions();
        $result = [];
        foreach ($this->definition_order(array_keys($col_by_def)) as $def_name) {
            // a phrase defined as a column twice keeps its first position
            if (!in_array($col_by_def[$def_name], $result)) {
                $result[] = $col_by_def[$def_name];
            }
        }
        return $result;
    }

    /**
     * the tier of the table column of the given phrase id
     *
     * the tier says on which screens the column is shown: a major column on every screen, a main
     * column not on a small one and a minor column on a wide one only; a definition of the
     * column in one unit e.g. "potential gain in EUR" wins over the definition for any unit
     *
     * @param int $phr_id the phrase id of the column phrase e.g. of "loss"
     * @param array $unit_ids the phrase ids of the unit phrases of the column e.g. of "trillion" and "EUR"; empty for
     *                        any unit
     * @return string the code id of the tier e.g. "system_column_major", because the api sends the name of the tier in
     *                the language of the page, or '' if the column is not defined
     */
    function column_tier(int $phr_id, array $unit_ids = []): string
    {
        $result = '';
        $any_unit = '';
        $code_ids = $this->code_id_map();
        foreach ($this->lst() as $phr) {
            $trp = $phr->is_triple() ? $phr->obj() : null;
            $tier = $this->side_code_id($trp?->get_to(), $code_ids);
            if (in_array($tier, triples::SYSTEM_COLUMN_TIER_CODE_IDS)) {
                [$col, $unit] = $this->column_and_unit($trp->get_from());
                $is_col = ($phr_id != 0 and $col?->id() == $phr_id);
                if ($is_col and $unit == null and $any_unit == '') {
                    $any_unit = $tier;
                } elseif ($is_col and in_array($unit?->id(), $unit_ids) and $result == '') {
                    $result = $tier;
                }
            }
        }
        return $result == '' ? $any_unit : $result;
    }

    /**
     * the column phrase and the unit of a column definition: "<phrase> can be <tier>" defines the
     * column in any unit and "<phrase> in <unit> can be <tier>" the column in that unit only,
     * where the unit is the measure e.g. "EUR" whatever the scaling, like the verb "in" says
     *
     * @param phrase|null $phr the from side of a column definition e.g. "potential gain in EUR"
     * @return array the column phrase e.g. "potential gain" and the unit phrase or null for any unit
     */
    function column_and_unit(?phrase $phr): array
    {
        $result = [$phr, null];
        if ($phr != null and $phr->is_triple()) {
            $trp = $phr->obj();
            if ($trp->get_verb()?->get_code_id() == verbs::IN) {
                $result = [$trp->get_from(), $trp->get_to()];
            }
        }
        return $result;
    }

    /**
     * the column definitions of this list, keyed by the name of the defining triple
     *
     * @return array per definition triple name e.g. "column loss" the phrase id of the column phrase "loss",
     *               ordered by the tier, which orders the definitions the chain does not place
     */
    private function column_definitions(): array
    {
        $result = [];
        $code_ids = $this->code_id_map();
        foreach (triples::SYSTEM_COLUMN_TIER_CODE_IDS as $tier) {
            foreach ($this->lst() as $phr) {
                if ($phr->is_triple()) {
                    $trp = $phr->obj();
                    // the tier is the "to" side, so the column phrase is the "from" side
                    if ($this->side_code_id($trp->get_to(), $code_ids) == $tier) {
                        $col_id = $this->column_and_unit($trp->get_from())[0]?->id() ?? 0;
                        // a phrase assigned to two tiers keeps the more important one
                        if ($col_id != 0 and !in_array($col_id, $result)) {
                            $result[$phr->name()] = $col_id;
                        }
                    }
                }
            }
        }
        return $result;
    }

    /**
     * order the given column definitions by the main column chain of this list
     *
     * each main column is directly followed by the columns that explain it, so the next main
     * column starts only once the explaining columns of the previous one are placed
     *
     * @param array $def_names the names of the column definition triples e.g. "column loss"
     * @return array the definition names, the leftmost column first
     */
    private function definition_order(array $def_names): array
    {
        $explains = $this->explaining_map();
        $mains = $this->main_column_chain();
        foreach (array_keys($explains) as $main) {
            // a main column that no chain places still keeps its explaining columns
            if (!in_array($main, $mains)) {
                $mains[] = $main;
            }
        }
        $result = [];
        foreach ($mains as $main) {
            $group = array_merge([$main], $explains[$main] ?? []);
            foreach ($group as $name) {
                // only a definition of this list can be a column, and only one column
                if (in_array($name, $def_names) and !in_array($name, $result)) {
                    $result[] = $name;
                }
            }
        }
        // a definition that the chain does not place keeps the order of the definitions
        foreach ($def_names as $name) {
            if (!in_array($name, $result)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * walk the "is next main column after" triples of this list from the leftmost main column
     *
     * @return array the names of the main column definitions, the leftmost main column first
     */
    private function main_column_chain(): array
    {
        $next = $this->main_column_map();
        $result = [];
        // a main column that follows no other main column starts a chain, so the walk begins there
        foreach (array_keys($next) as $head) {
            if (!in_array($head, $next)) {
                $name = $head;
                $steps = 0;
                // the step limit stops a circular chain, which the data should not contain
                while ($name != '' and !in_array($name, $result) and $steps <= count($next)) {
                    $result[] = $name;
                    $name = $next[$name] ?? '';
                    $steps++;
                }
            }
        }
        return $result;
    }

    /**
     * @return array per main column definition name the main column that this list places behind it
     */
    private function main_column_map(): array
    {
        $result = [];
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $trp = $phr->obj();
                // the "to" side is the main column before, so the "from" side follows it
                if ($trp->get_verb()?->name() == verbs::BEFORE_NAME) {
                    $result[$trp->get_to()?->name()] = $trp->get_from()?->name();
                }
            }
        }
        return $result;
    }

    /**
     * @return array per main column definition name the names of the columns that explain it,
     *               in the order of the "is explaining column for" triples of this list
     */
    private function explaining_map(): array
    {
        $result = [];
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $trp = $phr->obj();
                // the "to" side is the explained main column, so the "from" side explains it
                if ($trp->get_verb()?->name() == verbs::AFTER_NAME) {
                    $result[$trp->get_to()?->name()][] = $trp->get_from()?->name();
                }
            }
        }
        return $result;
    }

    /**
     * the phrases that this list defines as table columns, found with one walk over the list
     *
     * the caller has the column ids from column_ids() and needs the phrases themselves to
     * head the columns with a link and to ask child_ids() which phrases belong into a column;
     * a table asks for them in several steps, so each step gets all column phrases at once
     * instead of walking the list for each id
     *
     * @return array the column phrases keyed by their phrase id e.g. of "solution", the first
     *               definition of a phrase wins
     */
    function column_phrases(): array
    {
        $result = [];
        $code_ids = $this->code_id_map();
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $trp = $phr->obj();
                // the tier is the "to" side, so the column phrase is the "from" side
                if (in_array($this->side_code_id($trp->get_to(), $code_ids), triples::SYSTEM_COLUMN_TIER_CODE_IDS)) {
                    $col = $this->column_and_unit($trp->get_from())[0];
                    // the first definition of a column phrase wins, and a side without id names no column
                    if ($col != null and $col->id() != 0) {
                        $result[$col->id()] ??= $col;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * build the category subtitle html for the page-title
     * based on the verbs::CATEGORY_VERBS priority list
     *
     * e.g. "CHF is symbol for <Swiss Franc>"
     * or if not a symbol e.g. "Zurich is a <city>, <canton>, <Company>")
     *
     * @param phrase $phr the starting phrase whose category subtitle is being rendered
     * @param int|null $max the maximal number of links to show
     * @return string the rendered subtitle html, or '' when no category verb matches
     */
    function category_subtitle(
        phrase $phr,
        ?int   $max = null
    ): string
    {
        global $ui_sys;

        $result = '';

        $vrb_cac = $ui_sys->typ_lst_cache->vrb ?? null;

        if ($this->is_empty()) {
            log_debug('list of related phrase is empty for ' . $phr->dsp_id());
            // an empty related list is normal (e.g. a word with no connecting triples)
        } elseif ($vrb_cac === null) {
            log_err('the verb type cache is not loaded, so the category subtitle for '
                . $phr->dsp_id() . ' cannot be built');
        } else {
            $this->sort_by_impact();
            foreach (verbs::CATEGORY_VERBS as [$vrb_code_id, $direction]) {
                // the first (highest-priority) category verb with matching entries wins
                if ($result === '') {
                    $vrb = $vrb_cac->get_by_code_id($vrb_code_id);
                    if ($vrb === null) {
                        log_err('the category verb "' . $vrb_code_id . '" is missing in the verb cache');
                    } else {
                        $links = [];
                        foreach ($this->lst() as $lnk_phr) {
                            if ($lnk_phr->is_triple()) {
                                $trp = $lnk_phr->obj();
                                $lnk = $trp->get_link_by_verb($phr, $vrb, $direction);
                                if ($lnk !== null) {
                                    if (count($links) < $max or $max === null) {
                                        $links[] = $lnk;
                                    } else {
                                        $links[] = $this->more_link($phr->id());
                                    }
                                }
                            }
                        }
                        if (count($links) > 0) {
                            $result = $vrb->name() . ' ' . implode(', ', $links);
                        }
                    }
                }
            }
        }
        return $result;
    }

    /**
     * subtitle for a formula page: the assigned phrases as a plain comma-separated list of
     * links (each carrying its description as a tooltip), sorted by impact for a deterministic
     * order and capped at $max with a trailing "..." when more phrases are assigned
     * @param int|null $max the max number of phrases shown before the "..." placeholder
     * @return string the html code of the assigned-phrase links
     */
    function assigned_subtitle(?int $max = null): string
    {
        $result = '';
        if (!$this->is_empty()) {
            $this->sort_by_impact();
            $links = [];
            $i = 0;
            foreach ($this->lst() as $phr) {
                if ($max === null or $i < $max) {
                    $links[] = $phr->name_link();
                }
                $i++;
            }
            if ($max !== null and $this->count() > $max) {
                $links[] = '...';
            }
            $result = implode(', ', $links);
        }
        return $result;
    }

    /**
     * placeholder link to all related object for a (too) long list
     * @param int $parent_id the id of the object who related objects should be shown
     * @return ?string the html code of the more placeholder
     */
    private function more_link(
        int $parent_id
    ): ?string
    {
        $html = new html_base();
        $url = $html->url_back(views::WORD_RELATED, $parent_id);
        return $html->ref($url, '...');
    }


    /*
     * select
     */

    /**
     * get all phrases that are connected to the given phrase
     * selected by the given verb
     * @param phrase $phr the parent phrase
     * @param verb|null $vrb the verb to filter the child phrases
     * @return phrase_list the filtered children
     */
    function children(phrase $phr, user_message $msg, verb|null $vrb = null): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->from_index()[$phr->id()] ?? [] as $trp) {
            // null-safe, because a triple that a link names only by its id has no verb
            if ($trp->get_verb()?->id() == $vrb?->id() or $vrb == null) {
                $result->add($trp, $msg);
            }
        }
        return $result;
    }

    /**
     * @return array the triples of this list by the id of their from phrase, 0 for a triple without a from phrase; built
     *               again if the list has changed since (ListOf::changes)
     */
    private function from_index(): array
    {
        if ($this->from_index === null or $this->from_index[0] != $this->changes()) {
            $index = [];
            foreach ($this->lst() as $phr) {
                if ($phr->is_triple()) {
                    $from_id = $phr->get_from()?->id() ?? 0;
                    $index[$from_id][] = $phr;
                }
            }
            $this->from_index = [$this->changes(), $index];
        }
        return $this->from_index[1];
    }

    /**
     * get the phrase of this cache that matches the given phrase, so that a phrase which
     * carries only the id and the name (e.g. a phrase of a value group) can be enriched
     * with the vars that only the fully loaded phrase has, like the description
     *
     * @param phrase $phr the phrase to look up, e.g. a phrase of a value group
     * @return phrase the phrase of this cache or the given phrase if this cache has none
     */
    function cached_phrase(phrase $phr): phrase
    {
        $result = $phr;
        if ($this->has_id($phr->id())) {
            $result = $this->get($phr->id());
        }
        return $result;
    }

    /**
     * get the tooltip text for the given phrase based on this cache:
     * the description of the phrase itself, or - if the phrase has none - the description of
     * the phrase it is a symbol for, e.g. the description of "million" is used for "mio",
     * because a symbol is only useful if the reader knows what it stands for
     *
     * @param phrase $phr the phrase that should get a tooltip, e.g. "mio"
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return string the tooltip text or '' if this cache knows no description
     */
    function tooltip(phrase $phr, user_message $msg): string
    {
        $result = $this->cached_phrase($phr)->get_description() ?? '';
        if ($result == '') {
            $main_phr = $this->stands_for($phr);
            if ($main_phr != null) {
                $result = $this->cached_phrase($main_phr)->get_description() ?? '';
            }
        }
        return $result;
    }

    /**
     * the phrase that the given symbol stands for, e.g. "Euro" for "EUR", taken from this list,
     * which is usually the request cache with the related phrases (the mirror of symbols_of)
     *
     * @param phrase $symbol the phrase that may be a symbol
     * @return phrase|null the phrase the symbol stands for or null if this list has no such triple
     */
    function stands_for(phrase $symbol): ?phrase
    {
        $result = null;
        foreach ($this->symbol_triples($symbol) as $trp) {
            // the symbol is the from side, so the phrase it stands for is the to side
            if ($result == null) {
                $result = $trp->get_to();
            }
        }
        return $result;
    }

    /**
     * the phrases that "are symbol for" the given phrase, e.g. "m" and "mio" for million, taken
     * from this list, which is usually the request cache with the related phrases
     *
     * @param phrase $phr the phrase whose symbols are searched
     * @return phrase_list the symbol phrases, empty if this list has no symbol of the given phrase
     */
    function symbols_of(phrase $phr): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->symbol_triples($phr, false) as $trp) {
            $symbol = $trp->get_from();
            if ($symbol != null) {
                // the cached phrase, because the side of a triple may carry no type
                $result->add_phrase($this->cached_phrase($symbol));
            }
        }
        return $result;
    }

    /**
     * the symbol that stands for the given phrase, e.g. "x" for the factor or "mio" for million
     *
     * a phrase can have several symbols, so the shortest one is taken that has no meaning of its
     * own: "m" stands for million, but it is the unit metre too, so "mio" is the symbol of million
     *
     * an ambiguous symbol e.g. "tn" for trillion and for tonne is used on one page for one meaning
     * only, so a symbol that the page gives to another meaning is never taken (see symbol_taken)
     *
     * @param phrase $phr the phrase whose symbol is searched
     * @param phrase_list|null $page_lst the phrases of the page that decide the meaning of an ambiguous symbol
     * @return phrase|null the symbol phrase or null if this list has no symbol of the given phrase
     */
    function symbol_of(phrase $phr, user_message $msg, ?phrase_list $page_lst = null): ?phrase
    {
        $result = null;
        foreach ($this->symbols_of($phr)->lst() as $symbol) {
            $usable = !$this->symbol_taken($symbol, $phr, $page_lst);
            if ($usable and $this->is_better_symbol($symbol, $result, $phr, $msg)) {
                $result = $symbol;
            }
        }
        return $result;
    }

    /**
     * true if the page uses the ambiguous symbol for another meaning: of the meanings that the
     * page shows, the symbol goes to the one whose name it shortens most, so that e.g. one
     * trillion tonnes is shown as "1 tn tonne" and not as "1 trillion tn", and a symbol never
     * stands for two things on one page (see docs/llm/json_structure.md)
     *
     * @param phrase $symbol a symbol of the phrase e.g. "tn"
     * @param phrase $phr the phrase the symbol should stand for e.g. "tonne"
     * @param phrase_list|null $page_lst the phrases of the page, null if no page decides
     * @return bool true if the symbol stands for another phrase of the page
     */
    private function symbol_taken(phrase $symbol, phrase $phr, ?phrase_list $page_lst): bool
    {
        $result = false;
        foreach ($this->symbol_triples($symbol) as $trp) {
            $other = $trp->get_to();
            $is_other = ($other != null and $other->id() != $phr->id()
                and !$this->is_qualifier_of($other, $phr, $page_lst) and !$this->is_qualifier_of($phr, $other, $page_lst));
            if ($is_other and $page_lst?->has_id((string)$other->id()) and $this->shortens_more($other, $phr)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * a symbol of a phrase and of its qualifier is no ambiguous symbol, because both name the same unit e.g. "a" of year
     * and of year (duration unit), so that a page with a lifetime in years still shows "CHF/a"
     *
     * @param phrase $qualified a phrase that might qualify the other e.g. year (duration unit)
     * @param phrase $phr the phrase that might be qualified e.g. year
     * @param phrase_list|null $page_lst the phrases of the page, which know the parts of a triple that the preload of
     *                                   the symbols knows by its id and name only
     * @return bool true if the qualified phrase is a triple whose from is the phrase
     */
    private function is_qualifier_of(phrase $qualified, phrase $phr, ?phrase_list $page_lst): bool
    {
        $cac_phr = $page_lst?->cached_phrase($qualified) ?? $qualified;
        if ($cac_phr === $qualified) {
            $cac_phr = $this->cached_phrase($qualified);
        }
        return ($cac_phr->is_triple() and $cac_phr->get_from()?->id() == $phr->id());
    }

    /**
     * @param phrase $other the other meaning of an ambiguous symbol
     * @param phrase $phr the phrase the symbol should stand for
     * @return bool true if the symbol saves more chars for the other meaning, the lower id if both save the same
     */
    private function shortens_more(phrase $other, phrase $phr): bool
    {
        $other_len = mb_strlen($other->name());
        $phr_len = mb_strlen($phr->name());
        return $other_len > $phr_len or ($other_len == $phr_len and $other->id() < $phr->id());
    }

    /**
     * @param phrase $symbol a symbol of the phrase
     * @param phrase|null $best the best symbol found so far, null if none has been found yet
     * @param phrase $phr the phrase the symbols stand for
     * @return bool true if the symbol should be used instead of the best symbol found so far
     */
    private function is_better_symbol(phrase $symbol, ?phrase $best, phrase $phr, user_message $msg): bool
    {
        $result = ($best == null);
        if (!$result) {
            $own = $this->has_own_meaning($symbol, $phr, $msg);
            $best_own = $this->has_own_meaning($best, $phr, $msg);
            if ($own == $best_own) {
                $result = (mb_strlen($symbol->name()) < mb_strlen($best->name()));
            } else {
                $result = !$own;
            }
        }
        return $result;
    }

    /**
     * true if the symbol is more than a symbol of the given phrase: it is typed in another way
     * than the phrase (the unit "m" is a symbol of million) or it stands for a second phrase too
     *
     * @param phrase $symbol a symbol of the phrase
     * @param phrase $phr the phrase the symbol stands for
     * @return bool true if the symbol has a meaning of its own, so another symbol is preferred
     */
    private function has_own_meaning(phrase $symbol, phrase $phr, user_message $msg): bool
    {
        global $ui_sys;

        $default_id = $ui_sys?->typ_lst_cache?->phr_typ?->default_id();
        $typ_id = $symbol->type_id($msg);
        $result = ($typ_id != null and $typ_id != $default_id and $typ_id != $phr->type_id($msg));
        foreach ($this->symbol_triples($symbol) as $trp) {
            if ($trp->get_to()?->id() != $phr->id()) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * by an index, because each number of a page searches the symbols of its phrases several times
     *
     * @param phrase $phr the symbol or the phrase that it stands for
     * @param bool $is_symbol false if the phrase is not the symbol, but the phrase that a symbol stands for
     * @return array the triples of the phrase with the verb "is symbol for"; the index is built again if the list has
     *               changed since
     */
    private function symbol_triples(phrase $phr, bool $is_symbol = true): array
    {
        global $ui_sys;

        $result = [];
        $vrb = $ui_sys?->typ_lst_cache?->vrb?->get_by_code_id(verbs::SYMBOL);
        if ($vrb != null) {
            $state = [$this->changes(), $vrb->id()];
            if ($this->symbol_index === null or $this->symbol_index[0] != $state) {
                $by_symbol = [];
                $by_meaning = [];
                foreach ($this->lst() as $cac_phr) {
                    if ($cac_phr->is_triple() and $cac_phr->obj()->get_verb()?->id() == $vrb->id()) {
                        $trp = $cac_phr->obj();
                        $by_symbol[$trp->get_from()?->id() ?? 0][] = $trp;
                        $by_meaning[$trp->get_to()?->id() ?? 0][] = $trp;
                    }
                }
                $this->symbol_index = [$state, $by_symbol, $by_meaning];
            }
            $index = $is_symbol ? $this->symbol_index[1] : $this->symbol_index[2];
            $result = $index[$phr->id()] ?? [];
        }
        return $result;
    }

    /**
     * get all phrases that are connected to the given phrase
     * selected by the given verb
     * @param phrase $phr the parent phrase
     * @param verb|null $vrb the verb to filter the child phrases
     * @return phrase_list the filtered parents
     */
    function parents(phrase $phr, user_message $msg, verb|null $vrb = null): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->lst() as $trp) {
            if ($trp->is_triple()) {
                // null-safe, because a triple that a link names only by its id has no verb and no sides
                if ($trp->get_verb()?->id() == $vrb?->id() or $vrb == null) {
                    if ($trp->get_to()?->id() == $phr->id()) {
                        $result->add($trp->get_from(), $msg);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a phrase that is listed twice
     * @return phrase_list the phrases of this list that are words e.g. "Euro" of the children of currency
     */
    function only_words(user_message $msg): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->lst() as $phr) {
            if ($phr->is_word()) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a phrase that is listed twice
     * @return phrase_list the phrases of this list that are triples e.g. "Swiss franc" of the children of currency
     */
    function only_triples(user_message $msg): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * get all triples that are connected to the given phrase
     * selected by the given verb
     * @param phrase $phr the parent phrase
     * @param verb|null $vrb the verb to filter the child phrases
     * @return phrase_list the filtered parents
     */
    function parent_triples(phrase $phr, user_message $msg, verb|null $vrb = null): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->lst() as $trp) {
            if ($trp->is_triple()) {
                // null-safe, because a triple that a link names only by its id has no verb and no sides
                if ($trp->get_verb()?->id() == $vrb?->id() or $vrb == null) {
                    if ($trp->get_to()?->id() == $phr->id()) {
                        $result->add($trp, $msg);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * get the triples that point to the given phrase excluding the given verbs
     * e.g. to show the related phrases without the alias and symbol entries on the default word page
     * @param phrase $phr the target phrase
     * @param array $vrb_ids the database ids of the verbs to exclude
     * @return phrase_list the triples to the given phrase without the excluded verbs
     */
    function parent_triples_ex_verbs(phrase $phr, array $vrb_ids, user_message $msg): phrase_list
    {
        $result = new phrase_list;
        foreach ($this->lst() as $trp) {
            if ($trp->is_triple()) {
                if (!in_array($trp->get_verb()?->id(), $vrb_ids)) {
                    // null-safe, because a triple that a link names only by its id has no sides
                    if ($trp->get_to()?->id() == $phr->id()) {
                        $result->add($trp, $msg);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * to select a phrase from this list
     * @param string $name the unique name within the html form for this selector
     * @param string $form the name of the html form
     * @param int|null $selected the row id of the suggested phrase or the already selected phrase
     * @param string $pattern the pattern to filter the phrases
     * @param msg_id $label_id the translation id for the text shown to the user
     * @param string $style the style code e.g. to define the target width
     * @return string the html code to select the phrase
     */
    public function phrase_selector(
        string $name,
        string $form,
        ?int   $selected = null,
        string $pattern = '',
        msg_id $label_id = msg_id::FORM_SELECT_PHRASE,
        string $style = view_styles::COL_SM_4
    ): string
    {
        return $this->selector($form, $selected, $name, $label_id, $style, html_selector::TYPE_DATALIST);
    }

    /**
     * create the HTML code to select a view
     * overrides db_object::view_selector for phrase_list objects
     * since a phrase_list is not a sandbox object, the default view falls back to the bare phrase view
     * @param string $form the name of the html form
     * @param view_list $msk_lst with the suggested views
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
        $msk_lst = $msk_lst->ex_system($msg);
        return $msk_lst->selector($form, url_var::view_id(views::PHRASE), $name, $msg_id);
    }

    /**
     * the html code to select a filename e.g. to upload the file
     * @param string $form the name of the view which is also used for the html form name
     * @param data_object|null $cfg the context used to create the view
     * @return string with the html code to select a file
     */
    public function select_file(string $form, ?data_object $cfg = null): string
    {
        $name = '';
        $lst = [];
        if ($cfg !== null && $cfg->has_file_list()) {
            $lst = $cfg->file_list();
            if ($lst !== []) {
                $name = $lst[0];
            }
        }
        return $this->file_selector($form, $name, $lst);
    }

    /**
     * get the most useful time for the given phrases
     * similar to the backend function with the same name
     * TODO Prio 2 review
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return phrase|null with the most useful time phrase
     */
    function assume_time(user_message $msg, ?term_list $trm_lst = null): ?phrase
    {
        $time_phr = null;
        $wrd_lst = $this->wrd_lst_all($msg);
        $time_wrd = $wrd_lst->assume_time($msg, $trm_lst);
        if (isset($time_wrd)) {
            $time_phr = $time_wrd;
        }
        return $time_phr;
    }

    /**
     * build a word list including the triple words or in other words flatten the list e.g. for parent inclusions
     * @return word_list with all words of the phrases split into single words
     */
    function wrd_lst_all(user_message $msg): word_list
    {
        log_debug('phrase_list->wrd_lst_all for ' . $this->dsp_id());

        $wrd_lst = new word_list();

        // fill the word list
        foreach ($this->lst() as $phr) {
            if ($phr->obj() == null) {
                log_err('Phrase ' . $phr->dsp_id() . ' could not be loaded', 'phrase_list->wrd_lst_all');
            } else {
                if ($phr->obj()->id() == 0) {
                    log_err('Phrase ' . $phr->dsp_id() . ' could not be loaded', 'phrase_list->wrd_lst_all');
                } else {
                    if ($phr->name() == '') {
                        $phr->load($msg);
                        log_warning('Phrase ' . $phr->dsp_id() . ' needs unexpected reload', 'phrase_list->wrd_lst_all');
                    }
                    // TODO Prio 2 check if old can ge removed: if ($phr->id() > 0) {
                    if (get_class($phr->obj()) == word::class) {
                        $wrd_lst->add($phr->obj(), $msg);
                    } elseif (get_class($phr->obj()) == triple::class) {
                        // use the recursive triple function to include the foaf words
                        $sub_wrd_lst = $phr->obj()->wrd_lst($msg);
                        foreach ($sub_wrd_lst->lst() as $wrd) {
                            if ($wrd->name() == '') {
                                $wrd->load_by_id($wrd->id(), $msg);
                                log_warning('Word ' . $wrd->dsp_id() . ' needs unexpected reload', 'phrase_list->wrd_lst_all');
                            }
                            $wrd_lst->add($wrd, $msg);
                        }
                    } else {
                        log_err('The phrase list ' . $this->dsp_id() . ' contains ' . $phr->obj()->dsp_id() . ', which is neither a word nor a phrase, but it is a ' . get_class($phr->obj), 'phrase_list->wrd_lst_all');
                    }
                }
            }
        }

        log_debug($wrd_lst->dsp_id());
        return $wrd_lst;
    }

    /**
     * get the words from the phrase list
     * @return word_list with the direct words of the phrase list
     */
    function word_list(user_message $msg): word_list
    {
        $wrd_lst = new word_list();

        // fill up the word list
        foreach ($this->lst() as $phr) {
            $wrd = $phr->obj();
            if ($wrd == null) {
                log_err('Object of phrase ' . $phr->dsp_id() . ' missing');
            } elseif ($wrd->id() == 0) {
                log_err('Id of phrase ' . $phr->dsp_id() . ' missing');
            } elseif ($wrd->name() == '') {
                log_warning('Name of phrase ' . $phr->dsp_id() . ' is empty');
            } elseif ($wrd::class == word::class) {
                $wrd_lst->add($wrd, $msg);
            }
        }

        return $wrd_lst;
    }

    /**
     * get the triples from the phrase list
     * @return triple_list with the direct triples of the phrase list
     */
    function triple_list(user_message $msg): triple_list
    {
        $trp_lst = new triple_list();

        // fill up the triple list
        foreach ($this->lst() as $phr) {
            $trp = $phr->obj();
            if ($trp == null) {
                log_err('Object of phrase ' . $phr->dsp_id() . ' missing');
            } elseif ($trp->id() == 0) {
                log_err('Id of phrase ' . $phr->dsp_id() . ' missing');
            } elseif ($trp->name() == '') {
                log_warning('Name of phrase ' . $phr->dsp_id() . ' is empty');
            } elseif ($trp::class == triple::class) {
                $trp_lst->add($trp, $msg);
            }
        }

        return $trp_lst;
    }


    /*
     * sort
     */

    /**
     * sort this phrase list in place so that the phrase with the highest impact is first
     * the impact is the system calculated relevance of the wrapped word or triple
     * phrases with the same (or no) impact are sorted by name and finally by id so that the
     * order is always deterministic and the html does not change between runs e.g. for the
     * snapshot tests, also when the phrase names are not loaded (only the ids are known)
     * @return void
     */
    function sort_by_impact(): void
    {
        $lst = $this->lst();
        usort($lst, function (phrase $a, phrase $b) {
            return $b->impact() <=> $a->impact()
                ?: strcmp($a->name() ?? '', $b->name() ?? '')
                    ?: $a->id() <=> $b->id();
        });
        $this->set_lst($lst);
    }

    /**
     * @return float the highest system calculated impact of the phrases in this list (0.0 if the list is empty)
     */
    function max_impact(): float
    {
        $max = 0.0;
        foreach ($this->lst() as $phr) {
            if ($phr->impact() > $max) {
                $max = $phr->impact();
            }
        }
        return $max;
    }


    /*
     * display
     */

    /**
     * create the html code to display the phrases sorted with the highest impact first
     * e.g. to show the stock with the highest market capitalisation first
     * in contrast to name_link() which sorts the phrases by name
     * @return string with a list of the phrase names with html links
     */
    function name_link_by_impact(): string
    {
        $this->sort_by_impact();
        return implode(', ', $this->names_linked());
    }

    /**
     * html for the parent triples pointing to $phr (excluding the given verbs) grouped by verb:
     * each verb group shows the verb name as a small header linked to the verb default view,
     * followed by the linked (from) phrases sorted by impact and name; the verb groups are
     * ordered by verb name so the html order is deterministic
     * e.g. for "currency" the "can have" group lists "ranked by daily turnover, ..."
     * @param phrase $phr the page phrase whose related phrases are shown
     * @param array $vrb_ids the database ids of the verbs to exclude (e.g. symbol, alias, is a)
     * @return string the html code of the grouped related phrases
     */
    function name_link_grouped_by_verb(phrase $phr, array $vrb_ids, user_message $msg): string
    {
        $html = new html_base();
        $result = '';

        // collect the linked (from) phrases per verb of the parent triples
        $grp_lst = [];
        foreach ($this->parent_triples_ex_verbs($phr, $vrb_ids, $msg)->lst() as $trp) {
            $vrb = $trp->get_verb();
            $from = $trp->get_from();
            if ($vrb != null and $from != null) {
                $vrb_id = $vrb->id();
                if (!array_key_exists($vrb_id, $grp_lst)) {
                    $grp_lst[$vrb_id] = ['verb' => $vrb, 'phrases' => new phrase_list()];
                }
                $grp_lst[$vrb_id]['phrases']->add($from, $msg);
            }
        }

        // order the verb groups by verb name for a deterministic html order
        usort($grp_lst, fn(array $a, array $b) => strcmp($a['verb']->name(), $b['verb']->name()));

        // render each verb group as a header linked to the verb page (the header is a block
        // element, so it starts a new line) followed by the impact-and-name sorted phrases
        foreach ($grp_lst as $grp) {
            $result .= $html->dsp_text_h3($grp['verb']->name_link());
            $result .= $grp['phrases']->name_link_by_impact();
        }
        return $result;
    }

    /**
     * @param phrase_list|null $phr_lst_header the phrases already shown e.g. in the table header, which are left out
     * @param string $url the page that every name opens e.g. the calculator of a table row, '' for the page of each phrase
     * @return string the html code of the phrase names as links sorted by impact
     */
    function name_link_list(?phrase_list $phr_lst_header = null, string $url = ''): string
    {
        $result = '';
        $this->sort_by_impact();
        if ($phr_lst_header != null) {
            if (!$phr_lst_header->is_empty()) {
                $this->remove($phr_lst_header);
            }
        }
        foreach ($this->lst() as $phr) {
            if ($result <> '') {
                $result .= ', ';
            }
            if ($url == '') {
                $result .= $phr->name_link();
            } else {
                $result .= $phr->name_link_to($url);
            }
        }
        return $result;
    }

    /**
     * the plural of each phrase is its own user data, so the list asks every phrase instead of
     * adding an "s" to the list text, which would pluralise only the last phrase of the list
     *
     * @param string $lan the code of the user interface language e.g. "en"
     * @returns string the html code to display the plural of the phrases with the most useful link
     */
    function plural(string $lan = languages::DEFAULT): string
    {
        $result = '';
        $this->sort_by_impact();
        foreach ($this->lst() as $phr) {
            if ($result <> '') {
                $result .= ', ';
            }
            $result .= $phr->name_link_plural($lan);
        }
        return $result;
    }

    /**
     * @returns string the html code to display the phrases for a sentence start
     * TODO Prio 2 replace adding the s with a language specific functions that can include exceptions
     */
    private function InitCap(): string
    {
        $result = $this->plural();
        // capitalize the first visible character instead of a leading HTML tag's '<'
        $updated = preg_replace_callback(
            '/^(?:\s|<[^>]*>)*(\p{L})/u',
            fn(array $match): string => mb_substr($match[0], 0, -mb_strlen($match[1])) . mb_strtoupper($match[1], 'UTF-8'),
            $result,
            1
        );
        if (is_string($updated)) {
            $result = $updated;
        }
        return $result;
    }

    /**
     * @returns string the html code to display the phrases as a headline
     */
    function headline(): string
    {
        $html = new html_base();
        return $html->text_h2($this->InitCap());
    }

    /**
     * the old long form to encode
     */
    function id_url_long(): string
    {
        $lib = new library();
        return $lib->ids_to_url($this->id_lst(), "phrase");
    }


    /*
     * filter
     */

    /**
     * @return phrase_list list of the measure / unit phrases e.g. m/s
     */
    function measure_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if ($phr->is_measure($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list without the measure / unit phrases e.g. speed of light
     */
    function ex_measure_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if (!$phr->is_measure($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list of the scaling phrases e.g. billion
     */
    function scaling_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if ($phr->is_scaling($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list without the scaling phrases e.g. without billion
     */
    function ex_scaling_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if (!$phr->is_scaling($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return array the names of the chemical formulas of this list e.g. "CO2", whose digits every page lowers
     */
    function chemical_formula_names(user_message $msg): array
    {
        $result = [];
        foreach ($this->lst() as $phr) {
            if ($phr->obj()->is_type(phrase_types::CHEMICAL_FORMULA, $msg)) {
                $result[] = $phr->name();
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list without the time phrases e.g. second
     */
    function ex_time(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if (!$phr->is_time($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list of information only phrases
     */
    function info_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if ($phr->is_info($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list list of phrases without the info phrases e.g. without 1967 (year of definition)
     */
    function ex_info_list(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if (!$phr->is_info($msg)) {
                $result->add($phr, $msg);
            }
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * @return bool true if one of the phrases is of type percent
     */
    function has_percent(user_message $msg): bool
    {
        return $this->percent_phrase($msg) != null;
    }

    /**
     * the phrase of this list that forces the percent format, so that the caller can ask it for
     * its symbol (see phrase::symbol_name)
     *
     * @return phrase|null the percent phrase or null if no phrase of this list forces the format
     */
    function percent_phrase(user_message $msg): ?phrase
    {
        $result = null;
        foreach ($this->lst() as $phr) {
            if ($phr->is_percent($msg) and $result == null) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * the phrases that are shown as a symbol behind the number instead of being named with the
     * other phrases of the number, e.g. the factor of "13.2 x" (see phrase::number_symbol)
     *
     * the scaling comes first and the unit second, so the symbols read like the number e.g.
     * "2.5 mio €"; a symbol of another kind e.g. the "x" of a factor follows
     *
     * @return phrase_list the phrases of this list that have a symbol, in the display order
     */
    function symbol_phrases(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        $ranked = [];
        foreach ($this->lst() as $phr) {
            if ($phr->number_symbol($msg) != '') {
                $ranked[$this->symbol_rank($phr, $msg)][] = $phr;
            }
        }
        ksort($ranked);
        foreach ($ranked as $phr_lst) {
            foreach ($phr_lst as $phr) {
                $result->add_phrase($phr);
            }
        }
        return $result;
    }

    /**
     * the phrases that say how the number has been found e.g. "assumed", which are shown as a
     * mark behind the number instead of being named with the other phrases of the number
     * (see sandbox_value::quality_mark)
     *
     * @param user_message $msg to report a missing phrase type list
     * @return phrase_list the phrases of this list of the type value quality
     */
    function value_quality_phrases(user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->lst() as $phr) {
            if ($phr->is_value_quality($msg)) {
                $result->add_phrase($phr);
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr a phrase that is shown as a symbol behind the number
     * @return int the position of the symbol behind the number: 0 for a scaling, 1 for a unit, 2 for the rest
     */
    private function symbol_rank(phrase $phr, user_message $msg): int
    {
        $result = 2;
        if ($phr->is_scaling($msg)) {
            $result = 0;
        } elseif ($phr->is_measure($msg)) {
            $result = 1;
        }
        return $result;
    }

    /**
     * the symbols of the phrases of this list, each linked to its phrase and separated from the
     * number and from each other by a space, e.g. " mio €" or " x" (see symbol_phrases)
     *
     * @return string the html code of the symbols, empty if no phrase of this list has one
     */
    function symbol_links(user_message $msg): string
    {
        $result = '';
        foreach ($this->symbol_phrases($msg)->lst() as $phr) {
            $result .= ' ' . $phr->number_symbol($msg);
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * removes all terms from this list that are not in the given list
     * @param phrase_list $new_lst the terms that should remain in this list
     * @returns phrase_list with the phrases of this list and the new list
     */
    function intersect(phrase_list $new_lst): phrase_list
    {
        if (!$new_lst->is_empty()) {
            if ($this->is_empty()) {
                $this->set_lst($new_lst->lst());
            } else {
                // next line would work if array_intersect could handle objects
                // $this->lst = array_intersect($this->lst, $new_lst->lst());
                $found_lst = new phrase_list();
                foreach ($new_lst->lst() as $phr) {
                    $id = $phr->id();
                    $id_lst = $this->id_lst();
                    if (in_array($id, $id_lst)) {
                        $found_lst->add_phrase($phr);
                    }
                }
                $this->set_lst($found_lst->lst());
            }
        }
        return $this;
    }

    /**
     * @returns phrase_list with the phrases that are used in all values of the list
     */
    protected function common_phrases(): phrase_list
    {
        // get common words
        $common_phr_lst = new phrase_list();
        foreach ($this->lst() as $val) {
            if ($val != null) {
                if ($val->phr_lst() != null) {
                    if ($val->phr_lst()->lst != null) {
                        $common_phr_lst->intersect($val->phr_lst());
                    }
                }
            }
        }
        return $common_phr_lst;
    }

    /**
     * @return phrase|null the dominate phrase of the list
     * used to guess which related phrase a human user might use next
     * if no phrase is dominant, the phrase is selected by the parent phrase
     */
    function mainly(): ?phrase
    {
        $phr = null;
        if ($this->count() > 1) {
            // TODO Prio 2 get from frontend config
            // $is_dominant_pct = $ui_sys->cfg->get(config::MIN_PCT_OF_PHRASES_TO_PRESELECT, $db_con);
            $is_dominant_pct = 0.3;
            $count_lst = array_count_values($this->id_lst());
            sort($count_lst);
            if (($count_lst[0] / $this->count()) > $is_dominant_pct) {
                $id = $count_lst[0];
                $phr = $this->get($id);
            }
        }
        return $phr;
    }

    /**
     * add a phrase to the list
     * @returns bool true if the phrase has been added
     */
    function add_phrase(phrase $phr): bool
    {
        return parent::add_obj($phr);
    }

    /**
     * remove all phrases of the given list from this list
     * @param phrase_list $del_lst of phrases that should be deleted
     * @return phrase_list with the remaining phrases
     */
    function remove(phrase_list $del_lst): phrase_list
    {
        if (!$del_lst->is_empty()) {
            // next line would work if array_intersect could handle objects
            // $this->lst = array_intersect($this->lst, $new_lst->lst());
            $remain_lst = new phrase_list();
            foreach ($this->lst() as $phr) {
                if (!in_array($phr->id(), $del_lst->id_lst())) {
                    $remain_lst->add_phrase($phr);
                }
            }
            $this->set_lst($remain_lst->lst());
        }
        return $this;
    }

    /**
     * the names of the first phrases as plain text in the order of the list, e.g. for the loading
     * step of a slow page; the list itself is neither sorted nor changed
     *
     * @return string e.g. "world, GDP, EUR, 2023... and 18 more"
     */
    function short_names(): string
    {
        $names = $this->names();
        $shown = array_slice($names, 0, config::LIMIT_NAME_LIST);
        $result = implode(', ', $shown);
        $rest = count($names) - count($shown);
        if ($rest > 0) {
            $result .= $this->more_text($rest);
        }
        return $result;
    }

    /**
     * @return string one string with all names of the list and reduced in size mainly for debugging
     * this function is called from dsp_id, so no other call is allowed
     */
    function dsp_name(): string
    {
        global $ui_sys;
        $debug = $ui_sys->debug;
        $lib = new library();

        $name_lst = $this->names();
        if ($debug > 10) {
            $result = '"' . implode('","', $name_lst) . '"';
        } else {
            $result = '"' . implode('","', array_slice($name_lst, 0, 7));
            if (count($name_lst) > 8) {
                $result .= ' ... total ' . $lib->dsp_count($this->lst());
            }
            $result .= '"';
        }

        return $result;
    }

    /**
     * @return array all phrases that are part of given list and this list
     */
    function common(array $filter_lst): array
    {
        $result = array();
        $lib = new library();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                if (isset($phr)) {
                    if (in_array($phr, $filter_lst)) {
                        $result[] = $phr;
                    }
                }
            }
            $this->set_lst($result);
            $this->id_lst();
        }
        log_debug($lib->dsp_count($this->lst()));
        return $result;
    }

    /*
     * repeat backend
     */

    /**
     * TODO Prio 1 review
     * @param user_message $msg to tell the user and the admin that a caller has asked for the group of an empty list
     * @param bool $do_save not used, because the frontend group is only created in memory
     * @return group|null the group with only the id set based to this list or null if no group matches
     */
    function get_grp_id(user_message $msg, bool $do_save = true): ?group
    {
        $grp = null;
        if ($this->is_empty()) {
            // an error of the caller, so the text names the callers, which the trace of the log entry does not
            log_err_msg_ui(self::MSG_EMPTY_GROUP . library::caller_chain(), $msg);
        } else {
            $grp = new group();
            /*
            $grp_id = new group_id();
            $grp->set_id($grp_id->get_id($this));
            $grp->set_phrase_list(clone $this);
            */
        }
        return $grp;
    }

    /*
     * to review
     */

    /**
     * TODO Prio 2 review
     * offer the user to add a new value for these phrases
     * similar to value.php/btn_add
     * @param array $url_arr the url vars of the calling page for the back link
     */
    function btn_add_value(array $url_arr = []): string
    {
        $result = \Zukunft\ZukunftCom\main\php\web\html\btn_add_value($this, Null, $url_arr);
        /*
        zu_debug('phrase_list->btn_add_value');
        $val_btn_title = '';
        $url_phr = '';
        if (!empty($this->lst)) {
          $val_btn_title = "add new value similar to ".htmlentities($this->name());
        } else {
          $val_btn_title = "add new value";
        }
        $url_phr = $this->id_url_long();

        $val_btn_call  = new html_base()->url_with_back(rest_ctrl::PATH_FIXED . 'value_add.php', $url_arr) . $url_phr;
        $result .= \html\btn_add ($val_btn_title, $val_btn_call);
        zu_debug('phrase_list->btn_add_value -> done');
        */
        return $result;
    }

    /**
     * TODO Prio 2 review
     * shows all phrases that are part of a list
     * e.g. used to display all phrases linked to a word
     * @param array $url_arr the url vars of the calling page for the back link
     * @returns string the html code to edit a linked word
     */
    function dsp_graph(phrase $root_phr, user_message $msg, array $url_arr = []): string
    {
        log_debug();
        $result = '';

        // loop over the link types
        if ($this->lst() == null) {
            $result .= 'Nothing linked to ' . $root_phr->name() . ' until now. Click here to link it.';
        } else {
            $phr_lst = new phrase_list();
            $phr_lst->set_from_json($this->api_json([], $msg));
            $wrd_lst = $phr_lst->wrd_lst_all($msg);
            $result .= $wrd_lst->tbl($url_arr);
            foreach ($this->lst() as $phr) {
                // show the RDF graph for this verb
                $phr->name();
            }
        }

        return $result;
    }

}
