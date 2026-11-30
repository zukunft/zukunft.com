<?php

/*

    test/php/unit_read/element_group_read_tests.php - read the number of a formula element group from the database
    -----------------------------------------------

    uses the stored rows of the split walk of portfolio_split_calculator.json,
    whose formulas read the row before with the operand "cumulative deviation","prior"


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

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_ELEMENT . 'element_group.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'formula_names.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_db_load.php';

use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class element_group_read_tests
{

    function run(test_cleanup $t): void
    {
        // init
        $t_db = new test_db_load($t);
        $lib = new library();
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db read element group ';
        $t->header($ts);

        // the groups of the walk formula "cumulative deviation" = "cumulative deviation","prior"
        // + "split count" * "unit value" - "target share" * "holding value"
        $frm = $t_db->load_formula(formula_names::WALK_DEVIATION);
        $trm_lst = $frm->load_exp_terms($msg);
        $grp_lst = $frm->expression($msg, $trm_lst)->element_grp_lst($msg, $trm_lst)->lst();

        $t->subheader($ts . 'operand of several phrases');

        $test_name = 'the operand "cumulative deviation","prior" of the walk formula is one element group';
        $prior_names = [triple_names::CUMULATIVE_DEVIATION, formula_names::PRIOR];
        $prior_grp = $this->group($grp_lst, $lib->dsp_array($prior_names));
        $t->assert_true($test_name, !is_null($prior_grp));
        if (!is_null($prior_grp)) {
            $test_name = '... that reads the previous row';
            $t->assert_true($test_name, $prior_grp->reads_prior_row());
            $test_name = '... and whose symbol is part of the formula text, so that its number replaces it';
            $t->assert_text_contains($test_name, (string)$frm->ref_text, $prior_grp->build_symbol());

            $t->subheader($ts . 'previous row');

            // LISN follows LISP, whose deviation of the first child is 58500 in portfolio_split_calculator.json
            $test_name = 'a row in the middle of the walk reads the cumulative deviation of the row before';
            $lisn = [word_names::LISN, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF];
            $prior_grp->phr_lst = $t_db->load_phrase_list($lisn);
            $t->assert($test_name, $this->one_number($prior_grp, $msg), '58500');
            $msg->reset();

            $test_name = 'the first row of the walk reads 0, because no deviation is carried in';
            $lisp = [word_names::LISP, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF];
            $prior_grp->phr_lst = $t_db->load_phrase_list($lisp);
            $t->assert($test_name, $this->one_number($prior_grp, $msg), '0');
            $msg->reset();

            // negative: LISN is a row of the holdings and stock of the kinds of holding, so the previous row is not clear
            $test_name = 'a context with two follower chains reads no number';
            $two_chains = [word_names::LISN, word_names::STOCK, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF];
            $prior_grp->phr_lst = $t_db->load_phrase_list($two_chains);
            $t->assert_true($test_name, $prior_grp->figures($msg)->fig_missing);
            $msg->reset();
        }

        $t->subheader($ts . 'operand of a row');

        // the count of LISP of the first child is 4 in portfolio_split_calculator.json
        $test_name = 'the operand "split count" selects the count of the row';
        $count_grp = $this->group($grp_lst, triple_names::SPLIT_COUNT);
        $t->assert_true($test_name, !is_null($count_grp));
        if (!is_null($count_grp)) {
            $test_name = '... which is the stored count of LISP of the first child';
            $count_ctx = [word_names::LISP, triple_names::FIRST_CHILD_PORTFOLIO];
            $count_grp->phr_lst = $t_db->load_phrase_list($count_ctx);
            $t->assert($test_name, $this->one_number($count_grp, $msg), '4');
            $msg->reset();
        }

        // the unit value of LISP is 117000 CHF in portfolio_split_calculator.json
        $test_name = 'the operand "unit value" selects the unit value of the row';
        $unit_grp = $this->group($grp_lst, triple_names::UNIT_VALUE);
        $t->assert_true($test_name, !is_null($unit_grp));
        if (!is_null($unit_grp)) {
            $test_name = '... which is the stored unit value of LISP';
            $unit_grp->phr_lst = $t_db->load_phrase_list([word_names::LISP, words::CHF]);
            $t->assert($test_name, $this->one_number($unit_grp, $msg), '117000');
            $msg->reset();
        }

        // a recalculation of a stored result (result::update) calculates with the row of the result as the context and
        // with its stored source group, which is the context of the calc-validation, as the limit of the selection,
        // because the numbers of a walk row are not all of the row e.g. the target share has no row and the unit value
        // no child
        $t->subheader($ts . 'recalculation of a stored result');

        $dev_names = [word_names::LISN, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF];
        $dev_res = $this->stored_result($t_db, $dev_names, $frm, $msg);
        $dev_limit = $dev_res->src_grp->phrase_list();
        $test_name = 'the source group of a stored check result is the context of its calc-validation';
        $t->assert_contains($test_name, $dev_limit->names(), [triple_names::TARGET_SHARE, triple_names::HOLDING_VALUE, triple_names::UNIT_VALUE]);
        $test_name = '... and its row is the result without the result phrase of the formula';
        $dev_row = $dev_res->calc_row($msg);
        $t->assert($test_name, $this->sorted_names($dev_row->names()),
            $this->sorted_names([word_names::LISN, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]));
        // LISN of the first child in portfolio_split_calculator.json: 58500 + 9 * 11000 - 0.35 * 440000 = 3500
        $test_name = 'the walk deviation calculated with the row and the stored context is the stored result';
        $t->assert($test_name, $this->calculated($frm, $dev_row, $dev_limit, $msg), ['3500']);
        $msg->reset();
        // negative: with the exact selection the target share, the holding value and the unit value have no number
        $test_name = '... but without the stored context the deviation has no number';
        $t->assert($test_name, $this->calculated($frm, $dev_row, null, $msg), []);
        $msg->reset();

        // a list selects its numbers by the whole context, so the sum of the split counts of the children of LISN reads
        // the stored context with the split count, which the row of the result has not
        $sum_frm = $t_db->load_formula(formula_names::WALK_COUNT_CHILDREN);
        $sum_res = $this->stored_result($t_db, [word_names::LISN, word_names::CHILD, triple_names::SPLIT_COUNT], $sum_frm, $msg);
        $sum_row = $sum_res->calc_row($msg);
        // 9 for each of the two children of LISN in portfolio_split_calculator.json
        $test_name = 'a list of a recalculated result is selected by the stored context';
        $t->assert($test_name, $this->calculated($sum_frm, $sum_row, $sum_res->src_grp->phrase_list(), $msg), ['18']);
        $msg->reset();
        // negative: by the row alone the list would also take the other numbers of the children of LISN
        $test_name = '... and not by the row alone';
        $t->assert_not($test_name, $this->calculated($sum_frm, $sum_row, null, $msg), ['18']);
        $msg->reset();

        // the walk count of a child reads the rounded count of the child and of all children; the row of the stored
        // walk count of GBP cash of the first child is GBP cash and the first child, and the rounded count of GBP cash
        // is 69988.5 for each child and 139977 for all children in portfolio_split_calculator.json
        $cnt_frm = $t_db->load_formula(formula_names::WALK_COUNT_CHILD);
        $cnt_trm_lst = $cnt_frm->load_exp_terms($msg);
        $cnt_grp_lst = $cnt_frm->expression($msg, $cnt_trm_lst)->element_grp_lst($msg, $cnt_trm_lst)->lst();
        $cnt_names = [triple_names::GBP_CASH, triple_names::SPLIT_COUNT, triple_names::FIRST_CHILD_PORTFOLIO];
        $cnt_res = $this->stored_result($t_db, $cnt_names, $cnt_frm, $msg);
        $cnt_row = $cnt_res->calc_row($msg);
        $cnt_limit = $cnt_res->src_grp->phrase_list();
        $rnd_grp = $this->group($cnt_grp_lst, triple_names::ROUNDED_COUNT);
        $test_name = 'the operand "rounded count" of the walk count of a child is one element group';
        $t->assert_true($test_name, !is_null($rnd_grp));
        if (!is_null($rnd_grp)) {
            $rnd_grp->phr_lst = $cnt_row;
            $rnd_grp->limit_lst = $cnt_limit;
            $test_name = '... which reads the rounded count of the child by the exact group of the row';
            $t->assert($test_name, $this->one_number($rnd_grp, $msg), '69988.5');
            $msg->reset();
            $test_name = '... also without a limit';
            $rnd_grp->limit_lst = null;
            $t->assert($test_name, $this->one_number($rnd_grp, $msg), '69988.5');
            $msg->reset();
        }
        $all_names = [word_names::CHILD, triple_names::ROUNDED_COUNT];
        $all_grp = $this->group($cnt_grp_lst, $lib->dsp_array($all_names));
        $test_name = 'the operand "child","rounded count" of the walk count of a child is one element group';
        $t->assert_true($test_name, !is_null($all_grp));
        if (!is_null($all_grp)) {
            $all_grp->phr_lst = $cnt_row;
            $all_grp->limit_lst = $cnt_limit;
            $test_name = '... which has no exact group and reads the sum of the children within the stored context';
            $t->assert($test_name, $this->one_number($all_grp, $msg), '139977');
            $msg->reset();
            // negative: the row has the first child, which no rounded count of all children has
            $test_name = '... but without a limit only the exact group, which has no number';
            $all_grp->limit_lst = null;
            $t->assert_true($test_name, $all_grp->figures($msg)->fig_missing);
            $msg->reset();
        }

        // both rounded counts have the operand and are within the stored context, so the one with the fewest phrases
        // outside the selection wins, as in the import check, also if the sum of the children comes first
        $rnd_sel = [...$cnt_row->names(), triple_names::ROUNDED_COUNT];
        $rnd_allowed = [...$cnt_limit->names(), ...$rnd_sel];
        $rnd_sum = $this->stored_result($t_db, [triple_names::GBP_CASH, word_names::CHILD, triple_names::ROUNDED_COUNT], null, $msg);
        $rnd_child = $this->stored_result($t_db, [triple_names::GBP_CASH, triple_names::ROUNDED_COUNT, triple_names::FIRST_CHILD_PORTFOLIO], null, $msg);
        $best = (new element_group)->best_of([$rnd_sum, $rnd_child], [triple_names::ROUNDED_COUNT], $rnd_allowed, $rnd_sel);
        $test_name = 'the best number of an operand is the one with the fewest phrases outside the selection';
        $t->assert($test_name, (string)$best?->number(), '69988.5');
        // negative: LISN is outside the stored context of GBP cash
        $rnd_lisn = $this->stored_result($t_db, [word_names::LISN, triple_names::ROUNDED_COUNT, triple_names::FIRST_CHILD_PORTFOLIO], null, $msg);
        $test_name = '... and a number with a phrase outside the limit is not taken';
        $t->assert_true($test_name, is_null((new element_group)->best_of([$rnd_lisn], [triple_names::ROUNDED_COUNT], $rnd_allowed, $rnd_sel)));
        $msg->reset();
    }

    /**
     * @param test_db_load $t_db to load the phrases of the result
     * @param array $names the phrase names of the result e.g. LISN, cumulative deviation, first child portfolio, CHF
     * @param formula|null $frm the formula of the result, which the database row names only by its id,
     *                         null if only the phrases of the result are needed e.g. for element_group::best_of
     * @param user_message $msg to report a problem of the load and with the user of the result
     * @return result the stored result with its source phrases
     */
    private function stored_result(test_db_load $t_db, array $names, ?formula $frm, user_message $msg): result
    {
        $res = new result($msg->usr);
        $res->load_by_grp($t_db->load_phrase_group($names), $msg);
        $res->load_phrases($msg);
        if ($frm !== null) {
            $res->frm = $frm;
        }
        return $res;
    }

    /**
     * @param formula $frm the formula to calculate
     * @param phrase_list $row the context of the calculation
     * @param phrase_list|null $limit the phrases that the number of an operand may also have, null for the exact selection
     * @param user_message $msg to report a problem of the calculation
     * @return array the numbers of the results that have all their numbers, rounded to the decimals of the import check
     */
    private function calculated(formula $frm, phrase_list $row, ?phrase_list $limit, user_message $msg): array
    {
        $res_add_phr_lst = null;
        $has_result_phrases = false;
        $res_lst = $frm->build_result_list($row, $msg, $res_add_phr_lst, $has_result_phrases, $limit);
        $result = [];
        foreach ($res_lst->lst() as $res) {
            if (!$res->val_missing and $res->number() !== null) {
                $result[] = (string)round($res->number(), 2);
            }
        }
        return $result;
    }

    /**
     * @param array $names phrase names
     * @return array the names in alphabetic order, so that two lists of the same phrases are equal
     */
    private function sorted_names(array $names): array
    {
        sort($names, SORT_STRING);
        return $names;
    }

    /**
     * @param array $grp_lst the element groups of a formula
     * @param string $name the name of the wanted group e.g. "cumulative deviation,prior"
     * @return element_group|null the group with the name or null if the formula has none
     */
    private function group(array $grp_lst, string $name): ?element_group
    {
        $result = null;
        foreach ($grp_lst as $grp) {
            if ($grp->name() == $name) {
                $result = $grp;
            }
        }
        return $result;
    }

    /**
     * @param element_group $grp the element group with the context of its number
     * @param user_message $msg to report a problem of the load
     * @return string the one number that the group selects, '' if it selects none or several
     */
    private function one_number(element_group $grp, user_message $msg): string
    {
        $fig_lst = $grp->figures($msg);
        $result = '';
        if (count($fig_lst->lst()) == 1) {
            $result = (string)$fig_lst->lst()[0]->number();
        }
        return $result;
    }

}
