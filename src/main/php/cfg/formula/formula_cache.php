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
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
// included by formula.php, because value_base.php includes this file and value extends value_base
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_list.php';

use Closure;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;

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

    /**
     * @param user $usr the user of the job, for whom the formulas and the numbers are read
     */
    function __construct(user $usr)
    {
        $this->usr = $usr;
    }

    /**
     * @param phrase_list $phr_lst the phrases of a changed value or result (result_list::load_depending)
     * @param bool $prior true for the formulas that read one of the phrases in the row before, false in the own row
     * @param user_message $msg to report a problem of the load
     * @return array the formulas that read one of the phrases by their id, each once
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
            $reads = array_intersect($this->operand_names($frm, $prior, $msg), $phr_names);
            if ($reads != []) {
                $result[$id] = $frm;
            }
        }
        return $result;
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
     * @return array the names of the phrases of the operands of the formula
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
