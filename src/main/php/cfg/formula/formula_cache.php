<?php

/*

    model/formula/formula_cache.php - what a value update job reads of the formulas once for all results of its chain
    -------------------------------

    $frm_cac is the suggested var name

    the formulas that read a phrase, their operands, their stored results, their terms and the candidates of an
    operand are the same for every result of the chain and the job does not change them, so they are read once per
    job; the numbers are changed by the job, so a candidate that the job has calculated again is read again
    (element_group::best_figure)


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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_TYPES . 'verbs.php';
// included by formula.php, because value_base.php includes this file and value extends value_base
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_list.php';

use Closure;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

class formula_cache
{

    // the user of the job, for whom the formulas and the numbers are read
    private user $usr;
    // per formula id the one formula object of the job, so that e.g. its name word is read once
    private array $frm_by_id = [];
    // per phrase id the formulas whose expression names the phrase
    private array $frm_by_phr = [];
    // per formula id and prior flag the names of the phrases of its operands
    private array $opr_names = [];
    // per formula id its stored results with their phrases
    private array $res_by_frm = [];
    // per formula id the data object with the terms of its expression
    private array $calc_data = [];
    // per formula id the phrases that the formula adds to a result
    private array $res_phr = [];
    // per operand the values and results with all phrases of the operand
    private array $opr_numbers = [];
    // the ids of the results that the job has calculated again, whose stored number may have changed
    private array $calculated = [];
    // per formula id the phrases that the formula adds to the row of a result
    private array $add_phr = [];
    // per phrase id the "is follower of" triples from or to the phrase by the triple id
    private array $flw_by_phr = [];
    // per name the phrase of an operand that reads the row before
    private array $phr_by_name = [];
    // per group id the value of exactly the group or null if the group has no value
    private array $val_by_grp = [];
    // the ids of the groups without a result, because the job adds none
    private array $no_res = [];

    /**
     * @param user $usr the user of the job, for whom the formulas and the numbers are read
     */
    function __construct(user $usr)
    {
        $this->usr = $usr;
    }

    /**
     * @param phrase_list $phr_lst the phrases of a changed value or result (result_list::load_depending)
     * @param bool $prior true for the formulas that read the number in the row before, false in the own row
     * @param user_message $msg to report a problem of the load
     * @return array the formulas with an operand that can read the number of the phrases by their id, each once
     */
    function formulas_using(phrase_list $phr_lst, bool $prior, user_message $msg): array
    {
        $named = [];
        foreach ($phr_lst->lst() as $phr) {
            foreach ($this->formulas_of_phrase($phr, $msg) as $frm) {
                $named[$frm->id()] = $frm;
            }
        }
        $phr_names = $phr_lst->names();
        $result = [];
        foreach ($named as $id => $frm) {
            if (self::has_operand($this->operand_names($frm, $prior, $msg), $phr_names)) {
                $result[$id] = $frm;
            }
        }
        return $result;
    }

    /**
     * public and static, because it decides which results use each other, so it is unit tested
     *
     * @param array $operands per operand of a formula the names of its phrases (formula::operand_names)
     * @param array $names the phrase names of a changed value or result
     * @return bool true if the number has all phrases of one operand, as element_group::best_of selects it, e.g. the
     *              annual consumption mix is not read by "consumption mix","January"
     */
    static function has_operand(array $operands, array $names): bool
    {
        $read = array_filter($operands, fn(array $operand) => array_diff($operand, $names) == []);
        return $read != [];
    }

    /**
     * @param formula $frm a formula that reads a changed phrase (formulas_using)
     * @param user_message $msg to report a problem of the load
     * @return array the stored results of the formula with their phrases
     */
    function results_of_formula(formula $frm, user_message $msg): array
    {
        $id = $frm->id();
        if (!array_key_exists($id, $this->res_by_frm)) {
            $res_lst = new result_list($this->usr);
            $res_lst->load_by_frm($frm, $msg);
            $res_lst->load_phrases($msg);
            $this->res_by_frm[$id] = $res_lst->lst();
            // one read for the rows of all results, because the chain asks for the followers of each of them
            $phr_by_id = [];
            foreach ($res_lst->lst() as $res) {
                foreach ($res->phr_lst()->lst() as $phr) {
                    $phr_by_id[$phr->id()] = $phr;
                }
            }
            $this->load_followers($phr_by_id, $msg);
        }
        return $this->res_by_frm[$id];
    }

    /**
     * @param int $id the id of the formula of a result of the chain
     * @param user_message $msg to report a problem of the load
     * @return formula the one formula object of the job
     */
    function formula(int $id, user_message $msg): formula
    {
        if (!array_key_exists($id, $this->frm_by_id)) {
            $frm = new formula($this->usr);
            $frm->load_by_id($id, $msg);
            $this->frm_by_id[$id] = $frm;
        }
        return $this->frm_by_id[$id];
    }

    /**
     * @param formula $frm the formula of a result that is calculated again (formula::calc_num)
     * @param user_message $msg to report a missing term
     * @return data_object with the terms of the expression of the formula
     */
    function calc_data(formula $frm, user_message $msg): data_object
    {
        $id = $frm->id();
        if (!array_key_exists($id, $this->calc_data)) {
            $this->calc_data[$id] = $frm->load_data_for_calc(new phrase_list($this->usr), $msg);
        }
        return $this->calc_data[$id];
    }

    /**
     * @param formula $frm the formula of a result that is calculated again (formula::build_result_list)
     * @param user_message $msg to report a missing phrase
     * @return phrase_list a copy of the phrases left of the equation sign, which the formula adds to a result
     */
    function result_phrases(formula $frm, user_message $msg): phrase_list
    {
        $id = $frm->id();
        if (!array_key_exists($id, $this->res_phr)) {
            $exp = new expression($frm);
            $exp->set_ref_text($frm->ref_text, $msg);
            $this->res_phr[$id] = $exp->load_result_phrases($msg);
        }
        return clone $this->res_phr[$id];
    }

    /**
     * @param formula $frm the formula of a result that is calculated again (result::calc_row)
     * @param user_message $msg to report a problem of the load
     * @return phrase_list the phrases left of the equation sign and the name word of the formula, only to be read
     */
    function added_phrases(formula $frm, user_message $msg): phrase_list
    {
        $id = $frm->id();
        if (!array_key_exists($id, $this->add_phr)) {
            $added = new phrase_list($this->usr);
            $exp = new expression($frm);
            $exp->set_ref_text($frm->ref_text, $msg);
            if ($exp->is_valid($msg)) {
                foreach ($this->result_phrases($frm, $msg)->lst() as $phr) {
                    $added->add($phr);
                }
            }
            // without the automatic fix, because the row is only read
            $frm->reload_wrd($msg, false);
            if ($frm->name_phr != null) {
                $added->add($frm->name_phr);
            }
            $this->add_phr[$id] = $added;
        }
        return $this->add_phr[$id];
    }

    /**
     * @param phrase_list $phr_lst the phrases of a row e.g. LISP, cumulative deviation, first child portfolio and CHF
     * @param user_message $msg to report a problem of the load
     * @return array the "is follower of" triples from or to one of the phrases by their id, each once
     */
    function followers(phrase_list $phr_lst, user_message $msg): array
    {
        $this->load_followers($phr_lst->lst(), $msg);
        $result = [];
        foreach ($phr_lst->lst() as $phr) {
            $result += $this->flw_by_phr[$phr->id()];
        }
        return $result;
    }

    /**
     * read the "is follower of" triples of the phrases that the job has not yet asked for with one query
     *
     * @param array $phr_lst the phrases of one or more rows
     * @param user_message $msg to report a problem of the load
     * @return void
     */
    private function load_followers(array $phr_lst, user_message $msg): void
    {
        global $sys;
        $missing = [];
        foreach ($phr_lst as $phr) {
            if (!array_key_exists($phr->id(), $this->flw_by_phr)) {
                $missing[$phr->id()] = $phr;
                $this->flw_by_phr[$phr->id()] = [];
            }
        }
        if ($missing != []) {
            $new_lst = new phrase_list($this->usr);
            $new_lst->set_lst(array_values($missing));
            $trp_lst = new triple_list($this->usr);
            $trp_lst->load_by_phr_lst($new_lst, $msg, $sys->verb(verbs::FOLLOW), foaf_direction::BOTH);
            foreach ($trp_lst->lst() as $trp) {
                foreach ([$trp->get_from()?->id() ?? 0, $trp->get_to()?->id() ?? 0] as $id) {
                    // the other side is only complete if it has been asked for too
                    if (array_key_exists($id, $missing)) {
                        $this->flw_by_phr[$id][$trp->id()] = $trp;
                    }
                }
            }
        }
    }

    /**
     * @param string $name the name of a phrase of an operand that reads the row before (element_group::prior_phrases)
     * @param user_message $msg to report a problem of the load
     * @return phrase the phrase with the name, without an id if no phrase has the name
     */
    function phrase_by_name(string $name, user_message $msg): phrase
    {
        if (!array_key_exists($name, $this->phr_by_name)) {
            $phr = new phrase($this->usr);
            $phr->load_by_name($name, $msg);
            $this->phr_by_name[$name] = $phr;
        }
        return $this->phr_by_name[$name];
    }

    /**
     * @param group $grp the phrases of the exact selection of an operand (element_group::add_figure)
     * @param user_message $msg to report a problem of the load
     * @return value|null a copy of the value of exactly the group, because each use sets its own symbol, or null
     */
    function value_of_group(group $grp, user_message $msg): ?value
    {
        $key = (string)$grp->id();
        if (!array_key_exists($key, $this->val_by_grp)) {
            $val = new value($this->usr);
            // the load result and not isset(), because load_by_grp sets the group also if no value is found
            $this->val_by_grp[$key] = $val->load_by_grp($grp, $msg) ? $val : null;
        }
        $val = $this->val_by_grp[$key];
        return $val === null ? null : clone $val;
    }

    /**
     * the result of exactly the group, always read again, because the job changes the numbers of the results; only a
     * group without a result is remembered
     *
     * @param group $grp the phrases of the exact selection of an operand (element_group::add_figure)
     * @param user_message $msg to report a problem of the load
     * @param bool $with_phrases false to read only the number of the result (result::load_by_grp)
     * @return result|null the result or null if the group has none
     */
    function result_of_group(group $grp, user_message $msg, bool $with_phrases = false): ?result
    {
        $key = (string)$grp->id();
        $result = null;
        if (!array_key_exists($key, $this->no_res)) {
            $res = new result($this->usr);
            if ($res->load_by_grp($grp, $msg, true, $with_phrases)) {
                $result = $res;
            } else {
                $this->no_res[$key] = true;
            }
        }
        return $result;
    }

    /**
     * the candidates of an operand without a number of the exact phrases (element_group::best_figure)
     *
     * @param phrase_list $opr_lst the phrases of the operand e.g. rounded count
     * @param user_message $msg to report a problem of the load
     * @return array the values and then the results that have all phrases of the operand, with their phrases
     */
    function operand_numbers(phrase_list $opr_lst, user_message $msg): array
    {
        $ids = $opr_lst->id_lst();
        sort($ids);
        $key = implode(',', $ids);
        if (!array_key_exists($key, $this->opr_numbers)) {
            $values = $this->all_pages(fn() => new value_list($this->usr), value::class, $opr_lst, $msg);
            $results = $this->all_pages(fn() => new result_list($this->usr), result::class, $opr_lst, $msg);
            $this->opr_numbers[$key] = [...$values, ...$results];
        }
        return $this->opr_numbers[$key];
    }

    /**
     * all pages of the candidates of an operand, because a list cut at the row limit could miss the best number,
     * e.g. of the operand "assumed" of a variance bound, which thousands of values and results have
     *
     * @param Closure $new_lst creates the empty value or result list of one page
     * @param string $class the value or result class name
     * @param phrase_list $opr_lst the phrases of the operand e.g. assumed
     * @param user_message $msg to report a problem of the load
     * @return array the values or results that have all phrases of the operand, with their phrases
     */
    private function all_pages(Closure $new_lst, string $class, phrase_list $opr_lst, user_message $msg): array
    {
        $result = [];
        $page = 0;
        $has_next = true;
        while ($has_next) {
            $lst = $new_lst();
            $lst->load_by_phr_lst_multi($opr_lst, $msg, $class, false, sql_db::ROW_MAX, $page, true);
            $lst->load_phrases($msg);
            $result = [...$result, ...$lst->lst()];
            $has_next = $lst->has_next_page;
            $page++;
        }
        return $result;
    }

    /**
     * @param result $res a result of the chain after its calculation (value_base::update_depending)
     * @return void
     */
    function set_calculated(result $res): void
    {
        $this->calculated[(string)$res->id()] = true;
    }

    /**
     * @param value|result $num a candidate of an operand (operand_numbers)
     * @return bool true if the job has calculated the result again, so that its number is read again
     */
    function is_calculated(value|result $num): bool
    {
        $is_result = ($num instanceof result);
        return ($is_result and array_key_exists((string)$num->id(), $this->calculated));
    }

    /**
     * @param phrase $phr a phrase of a changed value or result
     * @param user_message $msg to report a problem of the load
     * @return array the formulas whose expression names the phrase, each as the one formula object of the job
     */
    private function formulas_of_phrase(phrase $phr, user_message $msg): array
    {
        $key = $phr->id();
        if (!array_key_exists($key, $this->frm_by_phr)) {
            $frm_lst = new formula_list($this->usr);
            $frm_lst->load_by_phrase_ref($phr, $msg);
            $this->frm_by_phr[$key] = [];
            foreach ($frm_lst->lst() as $frm) {
                $this->frm_by_phr[$key][] = $this->known_formula($frm);
            }
        }
        return $this->frm_by_phr[$key];
    }

    /**
     * @param formula $frm a loaded formula
     * @return formula the formula object of the job with the same id, which is the given one if it is the first
     */
    private function known_formula(formula $frm): formula
    {
        $id = $frm->id();
        if (!array_key_exists($id, $this->frm_by_id)) {
            $this->frm_by_id[$id] = $frm;
        }
        return $this->frm_by_id[$id];
    }

    /**
     * @param formula $frm a formula that names a changed phrase
     * @param bool $prior true for the operands that read the row before (formula::operand_names)
     * @param user_message $msg to report a problem of the parse
     * @return array per operand of the formula the names of its phrases
     */
    private function operand_names(formula $frm, bool $prior, user_message $msg): array
    {
        $id = $frm->id();
        $prior_key = (int)$prior;
        if (!isset($this->opr_names[$id][$prior_key])) {
            $this->opr_names[$id][$prior_key] = $frm->operand_names($prior, $msg);
        }
        return $this->opr_names[$id][$prior_key];
    }

}
