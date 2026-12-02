<?php

/*

    model/element/element_group.php - a group of formula elements that, in combination, return a value or a list of values
    -----------------------------

    e.g. for for "ABB", "differentiator" and "sector" (or "sectors" "of" "ABB")
       a list of all sector values is returned
    or in other words for each element group a where clause for value retrieval is created

    phrases are always used to select the smallest set of value (in SQL by using "AND" in the where clause)
    e.g. "ABB" "sales" excludes the values for "ABB income tax" and "Danone sales"

    verbs are always used to add a set of values
    e.g. "ABB", "sales", "differentiator" and "sector" will return a list of sector sales for ABB
       so the SQL statement would be "... WHERE ("ABB" AND "sales" AND "sector1") OR ("ABB" AND "sales" AND "sector2") OR ....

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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\element;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_FORMULA . 'figure.php';
include_once paths::MODEL_FORMULA . 'figure_list.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::MODEL_FORMULA . 'formula_type.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SYSTEM . 'list_db_write.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CALC . 'prior_operand.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\system\list_db_write;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;

class element_group extends list_db_write
{

    public ?phrase_list $phr_lst = null; // phrase list object with the context to retrieve the element number
    // the phrases that the number of an operand may also have besides the operand and the context e.g. the stored
    // source group of a recalculated result, because the numbers of a walk row are not all of the row (best_figure);
    // null for the exact selection only; not $limit, which is the page size of a list (list_db_read)
    public ?phrase_list $limit_lst = null;
    // the candidates of an operand read once per value update job, null to read them for this group alone
    public ?formula_cache $frm_cac = null;
    public ?user $usr = null;            // the results can differ for each user; this is the user who wants to see the result

    public ?string $symbol = null; // the formula reference text for this element group; used to fill in the numbers into the formula

    // the text between the symbols of two elements of a group that has been created without the expression
    const string JOIN_DEFAULT = ' ';

    // per position of an element the text of the expression between its symbol and the symbol of the next element
    // e.g. "," for "{t1},{f45}", so that the symbol of the group is the text that the number replaces
    private array $joins = [];


    /**
     * create an array for the api json message
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @returns array with the json fields to create an api message
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = [];
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars[json_fields::LIST_ELEMENTS] = parent::api_json_array($typ_lst, $msg, $usr);
        if ($this->phr_lst != null) {
            $vars[json_fields::PHRASES] = $this->phr_lst->api_json_array($typ_lst, $msg, $usr);
        }
        return $vars;
    }

    /*
     * display
     */

    /**
     * show the element group name to the user in the most simple form (without any ids)
     */
    function name(): string
    {
        $lib = new library();
        return $lib->dsp_array($this->names());
    }

    // TODO Prio 2 handle multi entry cases if needed
    function id(): int
    {
        if (count($this->lst()) == 1) {
            return $this->lst()[0]->obj->id();
        } else {
            return 0;
        }
    }

    // recreate the element group symbol based on the element list ($this->lst)
    function build_symbol(): string
    {
        $this->symbol = '';
        $prev_pos = null;

        foreach ($this->lst() as $pos => $elm) {
            // build the symbol for the number replacement
            if ($elm->symbol != null) {
                $this->symbol .= $this->join_after($prev_pos) . $elm->symbol;
                $prev_pos = $pos;
            }
            log_debug('symbol "' . $elm->symbol . '" added to "' . $this->symbol . '"');
        }

        return $this->symbol;
    }

    /**
     * remember the text of the expression between the last element of this group and the next one
     *
     * @param string $join the text between the two symbols e.g. "," for "{t1},{f45}"
     * @return void
     */
    function set_join(string $join): void
    {
        $this->joins[array_key_last($this->lst())] = $join;
    }

    /**
     * @param int|null $prev_pos the position of the element whose symbol is the last one in the symbol of the group
     * @return string the text that follows the symbol of this element in the symbol of the group, '' for the first one
     */
    private function join_after(?int $prev_pos): string
    {
        $result = '';
        if (!is_null($prev_pos)) {
            $result = $this->joins[$prev_pos] ?? self::JOIN_DEFAULT;
        }
        return $result;
    }

    /**
     * set the time phrase based on a predefined formula such as "prior" or "next"
     * e.g. if the predefined formula "prior" is used and the time is 2017 than 2016 should be used
     */
    private function set_formula_time_phrase(element $frm_elm, phrase_list $val_phr_lst, user_message $msg): ?phrase
    {
        log_debug('for ' . $frm_elm->dsp_id() . ' and ' . $val_phr_lst->dsp_id());

        $val_time_phr = new phrase($this->usr);

        // guess the time word if needed
        log_debug('assume time for ' . $val_phr_lst->dsp_id());
        $val_time_phr = $val_phr_lst->assume_time($msg);

        // adjust the element time word if forced by the special formula
        if (isset($val_time_phr)) {
            if ($val_time_phr->id() == 0) {
                // switched off because it is not working for "this"
                log_err('No time found for "' . $frm_elm->obj->name . '".', 'element_group->figures');
            } else {
                log_debug('get predefined time result');
                if (isset($frm_elm->obj)) {
                    $val_time = $frm_elm->obj->special_time_phr($val_time_phr, $msg);
                    if ($val_time->id() > 0) {
                        $val_time_phr = $val_time;
                        if ($val_time_phr->id() == 0) {
                            $val_time_phr->load_by_name($val_time_phr->name(), $msg);
                        }
                        if ($val_time_phr->name() == '') {
                            $val_time_phr->load_by_id($val_time_phr->id(), $msg);
                        }
                        log_debug('add element word for special formula result ' . $val_phr_lst->dsp_id() . ' taken from the result');
                    }
                }
            }
        }
        if (isset($val_time_phr)) {
            // before adding a special time word, remove all other time words from the word list
            $val_phr_lst->ex_time($msg);
            $val_phr_lst->add($val_time_phr);
            $this->phr_lst = $val_phr_lst;
            log_debug('got the special formula word "' . $val_time_phr->name() . '" (' . $val_time_phr->id() . ')');
        }

        if (isset($val_time_phr)) {
            log_debug('got ' . $val_time_phr->dsp_id());
        }

        return $val_time_phr;
    }


    /**
     *  get a list of figures related to the formula element group and a context defined by a list of words
     *    e.g. 1 for the formula elements <"this"> and the context <"Switzerland" "inhabitants">
     *      the latest number of Swiss inhabitants should be returned
     *    e.g. 2 for the formula elements <"journey time max premium" "percent"> and the context <"Zurich" "land lot" "minutes">
     *      the result for <"journey time max premium" "percent" "Zurich" "land lot"> should be returned
     *      and if no value is found, the next best match should be returned
     *    e.g. 3 for the formula element <"Share price"> and the context <"Nestlé">
     *      the result for <"Share price" "Nestlé" "2016" "CHF"> should be returned
     *      if the last share price is from 2016 and CHF is the most important (used) currency
     *
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return figure_list
     */
    function figures(user_message $msg, ?term_list $trm_lst = null): figure_list
    {
        log_debug('figures ' . $this->dsp_id());
        $lib = new library();

        if ($this->reads_prior_row()) {
            if ($this->symbol == '') {
                $this->build_symbol();
            }
            return $this->prior_row_figures($msg);
        }

        // init the resulting figure list
        $fig_lst = new figure_list($this->usr);

        // build the symbol for the number replacement before adding the formula elements
        // e.g. 1: {f18}
        if ($this->symbol == '') {
            $this->build_symbol();
        }

        // init the word list for the figure selection because
        // the word list for the figure selection ($val_phr_lst) may differ from the requesting word list ($this->phr_lst) because
        // e.g. 1: $val_phr_lst is Swiss inhabitants
        // e.g. if "percent" is requested and a measure word is part of the request, the measure words are ignored
        $val_phr_lst = clone $this->phr_lst;
        $val_time_phr = null;
        // the phrases of the operand alone for the best number within the limit
        $opr_lst = new phrase_list($this->usr);

        // add the phrases of all elements of the group to the selection of its one number
        // e.g. 1: for the formula "this" and the phrases "Switzerland" and "inhabitants" the Swiss inhabitants are requested
        // e.g. for the formula "= sales - cost" and the phrases "ABB" the ABB sales is requested
        // e.g. for "unit value","CHF" and the row "LISP" the unit value of LISP in CHF is requested
        foreach ($this->lst() as $frm_elm) {

            log_debug('use element ' . $frm_elm->dsp_id() . ' also for value selection');

            // get the element word or triple to be able to add it later to the value selection
            if ($this->is_phrase_element($frm_elm)) {
                $val_phr_lst->add($frm_elm->obj->phrase());
                $opr_lst->add($frm_elm->obj->phrase());
                log_debug('include ' . $frm_elm->dsp_id() . ' in value selection');
            }

            // get the formula related word to be able to add it later to the value selection (differs for the element type)
            // e.g. 1: setting the $val_time_phr to 2020
            if ($frm_elm->type() == formula::class) {
                // at the moment the special formulas only change the time word, this is why val_wrd_id is not set here
                if ($frm_elm->obj->is_predefined() and $val_time_phr == null) {
                    $val_time_phr = $this->set_formula_time_phrase($frm_elm, $val_phr_lst, $msg);
                    if ($val_time_phr != null) {
                        log_debug('adjusted time ' . $val_time_phr->dsp_id());
                    }
                } else {
                    if ($frm_elm->wrd_id > 0) {
                        $val_phr_lst->add($frm_elm->wrd_obj->phrase());
                        $opr_lst->add($frm_elm->wrd_obj->phrase());
                    }
                    log_debug('include formula word "' . $frm_elm->wrd_obj->name . '" (' . $frm_elm->wrd_id . ')');
                }
            }
        }

        // add the time to the list
        $val_time_phr = $val_phr_lst->assume_time($msg, $trm_lst);
        if ($val_time_phr != null) {
            log_debug('for time ' . $val_time_phr->dsp_id());
        }
        if (!$val_phr_lst->has_time($msg) and $val_time_phr != null) {
            $val_phr_lst->add($val_time_phr);
        }

        // get the word group
        $val_phr_lst_sort = $val_phr_lst->lst();
        usort($val_phr_lst_sort, array(phrase::class, "cmp"));
        $val_phr_lst->set_lst($val_phr_lst_sort);

        $this->add_figure($fig_lst, $val_phr_lst, $this->symbol, $msg, $opr_lst, $this->limit_lst?->names());

        log_debug($lib->dsp_count($fig_lst->lst()) . ' found');
        return $fig_lst;
    }

    /**
     * @param element $elm an element of this group
     * @return bool true if the element is a word or triple that selects the number of the group,
     *              by the id of its object, because an element of an expression has no id of its own
     */
    private function is_phrase_element(element $elm): bool
    {
        $is_phrase = in_array($elm->type(), [word::class, triple::class]);
        return ($is_phrase and $elm->obj->id() > 0);
    }

    /**
     * add the number of a phrase list to the figures: a value that a user has entered, else a formula result, and
     * if neither has exactly the phrases, the best number within the limit (best_figure)
     *
     * @param figure_list $fig_lst the figures of this element group, marked as incomplete if no number is found
     * @param phrase_list $val_phr_lst the phrases that select the number
     * @param string|null $val_symbol the symbol of the figure of a value
     * @param user_message $msg to report a problem of the load
     * @param phrase_list|null $opr_lst the phrases of the operand alone, which the best number has
     * @param array|null $limit_names the names of the phrases that the best number may also have, null for the exact
     *                                number only (best_figure)
     * @return void
     */
    private function add_figure(
        figure_list  $fig_lst,
        phrase_list  $val_phr_lst,
        ?string      $val_symbol,
        user_message $msg,
        ?phrase_list $opr_lst = null,
        ?array       $limit_names = null
    ): void
    {
        $val_phr_grp = $val_phr_lst->get_grp_id($msg);
        // try to get a normal value set by the user directly for the phrase list
        // display the word group value and offer the user to change it
        // e.g. if the user has overwritten a result use the user overwrite
        log_debug('load word value for ' . $val_phr_lst->dsp_id());
        $wrd_val = new value($this->usr);
        // TODO Prio 2 create $wrd_val->load_best();
        // the load result and not isset(), because load_by_grp sets the group also if no
        // value is found, which would add a figure without a number
        if ($wrd_val->load_by_grp($val_phr_grp, $msg)) {
            // save the value to the result
            $fig = $wrd_val->figure();
            $fig->set_symbol($val_symbol);
            $fig_lst->add($fig, $msg);
            log_debug('value result for ' . $val_phr_lst->dsp_id() . ' = ' . $wrd_val->number() . ' (symbol ' . $fig->get_symbol() . ')');
        } else {
            // if there is no number that the user has entered for the word list, try to get the most useful formula result
            log_debug('load result for ' . $val_phr_lst->dsp_name());
            $grp_res = new result($this->usr);
            // save the value to the result; never compare the id with a number, because php
            // reports e.g. the text key '/x-' > 0 as false (see db_object_multi::is_id_set)
            if ($grp_res->load_by_grp($val_phr_grp, $msg, true)) {
                $fig = $grp_res->figure();
                $fig->set_symbol($this->symbol);
                $fig_lst->add($fig, $msg);
                log_debug('result for ' . $val_phr_lst->dsp_name() . ' (word group ' . $val_phr_grp->id() . ', user ' . $this->usr->id() . ') = ' . $grp_res->number());
            } else {
                $best = $this->best_figure($opr_lst, $val_phr_lst, $limit_names, $msg);
                if ($best != null) {
                    $best->set_symbol($val_symbol);
                    $fig_lst->add($best, $msg);
                } else {
                    // if there is also not a formula result at least one number of the formula is not valid
                    $fig_lst->fig_missing = True;
                    log_debug('figure missing');
                }
            }
        }
    }

    /**
     * the most specific number of an operand within the limit, the same rule as the import check
     * (data_object::number_by_names), because the numbers of a walk row have different phrases e.g. the target share
     * without the row and the unit value without the child: a value or a result with all phrases of the operand whose
     * other phrases are all in the limit or the selection, with the fewest phrases outside the selection, so that e.g.
     * the rounded count of the first child and not the one of all children is taken; a value before a result and
     * the first on a tie
     *
     * @param phrase_list|null $opr_lst the phrases of the operand e.g. rounded count, null or empty for no best number
     * @param phrase_list $val_phr_lst the phrases of the exact selection: the context, the operand and the time
     * @param array|null $limit_names the names of the phrases that the number may also have e.g. the stored source
     *                                group, null for the exact number only
     * @param user_message $msg to report a problem of the load
     * @return figure|null the figure of the number or null if no number matches
     */
    private function best_figure(?phrase_list $opr_lst, phrase_list $val_phr_lst, ?array $limit_names, user_message $msg): ?figure
    {
        $result = null;
        if ($limit_names !== null and $opr_lst !== null and !$opr_lst->is_empty()) {
            $frm_cac = $this->frm_cac;
            if ($frm_cac === null) {
                $frm_cac = new formula_cache($this->usr);
            }
            $numbers = $frm_cac->operand_numbers($opr_lst, $msg);
            $sel_names = $val_phr_lst->names();
            $allowed_names = [...$limit_names, ...$sel_names];
            $best = self::best_of($numbers, $opr_lst->names(), $allowed_names, $sel_names);
            if ($best !== null) {
                $result = $this->figure_of($best, $frm_cac, $msg);
            }
        }
        return $result;
    }

    /**
     * @param value|result $num the best candidate of an operand (best_figure)
     * @param formula_cache $frm_cac the candidates of the value update job and the results that it has calculated
     * @param user_message $msg to report a problem of the load
     * @return figure|null the figure of the candidate, read again if the job has calculated it after the candidates
     *                     have been read, null if the result is not found anymore
     */
    private function figure_of(value|result $num, formula_cache $frm_cac, user_message $msg): ?figure
    {
        $result = null;
        if ($frm_cac->is_calculated($num)) {
            $res = new result($this->usr);
            if ($res->load_by_grp($num->grp(), $msg)) {
                $result = $res->figure();
            }
        } else {
            $result = $num->figure();
        }
        return $result;
    }

    /**
     * the number with all phrases of the operand and only allowed phrases that has the fewest phrases outside the
     * selection (best_figure)
     *
     * @param array $numbers the values and then the results e.g. the rounded counts of GBP cash
     * @param array $opr_names the names of the phrases of the operand, which the number has all
     * @param array $allowed_names the names of the phrases that the number may have: the limit and the selection
     * @param array $sel_names the names of the phrases of the selection, which are no foreign phrases of the number
     * @return value|result|null the matching number with the fewest foreign phrases, the first on a tie, or null
     */
    static function best_of(array $numbers, array $opr_names, array $allowed_names, array $sel_names): value|result|null
    {
        $result = null;
        $fewest_foreign = PHP_INT_MAX;
        $opr_set = array_flip($opr_names);
        $allowed_set = array_flip($allowed_names);
        $sel_set = array_flip($sel_names);
        foreach ($numbers as $num) {
            $names = array_flip($num->phr_names());
            $foreign = count(array_diff_key($names, $sel_set));
            if (self::is_within($names, $opr_set, $allowed_set) and $foreign < $fewest_foreign) {
                $result = $num;
                $fewest_foreign = $foreign;
            }
        }
        return $result;
    }

    /**
     * @param array $names the phrase names of a number as the keys of a set
     * @param array $opr_set the phrase names of the operand as the keys of a set
     * @param array $allowed_set the phrase names that the number may have as the keys of a set
     * @return bool true if the number has all phrases of the operand and no phrase outside the allowed ones
     */
    private static function is_within(array $names, array $opr_set, array $allowed_set): bool
    {
        $has_operand = (array_diff_key($opr_set, $names) == []);
        $only_allowed = (array_diff_key($names, $allowed_set) == []);
        return ($has_operand and $only_allowed);
    }

    /**
     * @return array the names of the words and triples of this operand without a formula e.g. without "prior", so
     *               "cumulative deviation" for "cumulative deviation","prior"
     */
    function phrase_names(): array
    {
        $result = [];
        foreach ($this->lst() as $elm) {
            if ($this->is_phrase_element($elm)) {
                $result[] = $elm->obj->name();
            }
        }
        return $result;
    }

    /**
     * @return bool true if the group is an operand with prior next to another phrase e.g. "cumulative deviation","prior",
     *              which reads the previous row (shared\calc\prior_operand), and not the time jump of a plain "prior"
     */
    function reads_prior_row(): bool
    {
        $has_prior = false;
        foreach ($this->lst() as $elm) {
            if ($elm->type() == formula::class and $elm->obj?->type_code_id() == formula_type::PREV) {
                $has_prior = true;
            }
        }
        return ($has_prior and count($this->lst()) > 1);
    }

    /**
     * @param user_message $msg to report a problem of the load
     * @return figure_list the number of the previous row of the context, the number 0 for the first row
     *                     and no figure, marked as incomplete, if the previous row is not clear
     */
    private function prior_row_figures(user_message $msg): figure_list
    {
        $fig_lst = new figure_list($this->usr);
        $names = array_map(fn($elm) => $elm->obj->name(), $this->lst());
        $ctx = $this->phr_lst->names();
        $pri = new prior_operand($this->prior_names($msg));
        [$sel_names, $sel_ctx] = $pri->select($names, $ctx);
        if ($pri->is_first($names, $ctx)) {
            $val = new value($this->usr);
            $val->set_number(0);
            $fig = $val->figure();
            $fig->set_symbol($this->symbol);
            $fig_lst->add($fig, $msg);
        } elseif ($sel_names == $names) {
            $fig_lst->fig_missing = true;
        } else {
            $sel_limit = $this->prior_limit_names($pri, $names);
            $opr_lst = $this->prior_phrases($sel_names, [], $msg);
            $this->add_figure($fig_lst, $this->prior_phrases($sel_names, $sel_ctx, $msg), $this->symbol, $msg, $opr_lst, $sel_limit);
        }
        return $fig_lst;
    }

    /**
     * @param prior_operand $pri the previous rows of the context
     * @param array $names the phrase names of the operand with the previous phrase
     * @return array|null the names of the limit of the row before e.g. with LISP instead of LISN, null without a limit
     */
    private function prior_limit_names(prior_operand $pri, array $names): ?array
    {
        $result = null;
        if ($this->limit_lst !== null) {
            [, $result] = $pri->select($names, $this->limit_lst->names());
        }
        return $result;
    }

    /**
     * @param array $names the phrase names of the operand with the previous phrase
     * @param array $ctx the phrase names of the context with the previous phrase
     * @param user_message $msg to report a problem of the load
     * @return phrase_list the phrases that select the number of the previous row
     */
    private function prior_phrases(array $names, array $ctx, user_message $msg): phrase_list
    {
        $result = new phrase_list($this->usr);
        foreach (array_unique([...$ctx, ...$names]) as $name) {
            $phr = new phrase($this->usr);
            $phr->load_by_name($name, $msg);
            $result->add($phr, false, $msg);
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the load
     * @return array per phrase name the name of the phrase before it, for the chains of the phrases of the context
     */
    private function prior_names(user_message $msg): array
    {
        global $sys;
        $trp_lst = new triple_list($this->usr);
        $trp_lst->load_by_phr_lst($this->phr_lst, $msg, $sys->verb(verbs::FOLLOW), foaf_direction::BOTH);
        $result = [];
        foreach ($trp_lst->lst() as $trp) {
            $result = prior_operand::with_link($result, $trp->get_from()->name(), $trp->get_to()->name());
        }
        return $result;
    }


    /*
     * debug
     */

    /**
     * @return string with the unique id fields
     */
    function dsp_id(): string
    {
        $lib = new library();
        $id = $lib->dsp_array($this->ids());
        $name = $lib->dsp_array($this->names());
        $phr_name = '';
        if (isset($this->phr_lst)) {
            $phr_name = $this->phr_lst->dsp_name();
        }
        if ($name <> '') {
            $result = '"' . $name . '" (' . $id . ')';
        } else {
            $result = 'id (' . $id . ')';
        }
        if ($phr_name <> '') {
            $result .= ' and ' . $phr_name;
        }

        return $result;
    }

    /**
     * @param ?int $limit the max number of ids to show
     * @return array with the database ids of all objects of this list
     */
    function ids(?int $limit = null): array
    {
        $result = array();
        foreach ($this->lst() as $frm_elm) {
            // use only valid ids
            if ($frm_elm->id() <> 0) {
                $result[] = $frm_elm->id();
            } else {
                if ($frm_elm->obj != null) {
                    if ($frm_elm->obj->id() <> 0) {
                        $result[] = $frm_elm->obj->id();
                    }
                }
            }
        }
        return $result;
    }

    /**
     * list of the formula element names independent of the element type
     * this function is called from dsp_id, so no other call is allowed
     */
    private function names(): array
    {
        $result = array();

        foreach ($this->lst() as $frm_elm) {
            // display the formula element name
            $result[] .= $frm_elm->name();
        }

        return $result;
    }

}