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
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'formula_names.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_db_load.php';

use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class element_group_read_tests
{
    // the stored numbers of portfolio_split_calculator.json: the walk deviation of LISN of the first child
    // (58500 + 9 * 11000 - 0.35 * 440000), the split counts of LISN of both children (9 each) and the rounded count of
    // GBP cash of one child and of all children
    const string WALK_DEVIATION_LISN = '3500';
    const string SPLIT_COUNT_LISN_CHILDREN = '18';
    const string ROUNDED_COUNT_GBP_CASH_CHILD = '69988.5';
    const string ROUNDED_COUNT_GBP_CASH_CHILDREN = '139977';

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
        $dev_limit_names = $dev_limit->names();
        $t->assert_contains($test_name, $dev_limit_names, [triple_names::TARGET_SHARE, triple_names::HOLDING_VALUE, triple_names::UNIT_VALUE]);
        $test_name = '... and its row is the result without the result phrase of the formula';
        $dev_row = $dev_res->calc_row($msg);
        $dev_row_names = $this->sorted_names($dev_row->names());
        $dev_row_expected = $this->sorted_names([word_names::LISN, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]);
        $t->assert($test_name, $dev_row_names, $dev_row_expected);
        $test_name = 'the walk deviation calculated with the row and the stored context is the stored result';
        $dev_numbers = $this->calculated($frm, $dev_row, $dev_limit, $msg);
        $t->assert($test_name, $dev_numbers, [self::WALK_DEVIATION_LISN]);
        $msg->reset();
        // negative: with the exact selection the target share, the holding value and the unit value have no number
        $test_name = '... but without the stored context the deviation has no number';
        $dev_exact = $this->calculated($frm, $dev_row, null, $msg);
        $t->assert($test_name, $dev_exact, []);
        $msg->reset();

        // a list selects its numbers by the whole context, so the sum of the split counts of the children of LISN reads
        // the stored context with the split count, which the row of the result has not
        $sum_frm = $t_db->load_formula(formula_names::WALK_COUNT_CHILDREN);
        $sum_res = $this->stored_result($t_db, [word_names::LISN, word_names::CHILD, triple_names::SPLIT_COUNT], $sum_frm, $msg);
        $sum_row = $sum_res->calc_row($msg);
        $sum_limit = $sum_res->src_grp->phrase_list();
        $test_name = 'a list of a recalculated result is selected by the stored context';
        $sum_numbers = $this->calculated($sum_frm, $sum_row, $sum_limit, $msg);
        $t->assert($test_name, $sum_numbers, [self::SPLIT_COUNT_LISN_CHILDREN]);
        $msg->reset();
        // negative: by the row alone the list would also take the other numbers of the children of LISN
        $test_name = '... and not by the row alone';
        $sum_by_row = $this->calculated($sum_frm, $sum_row, null, $msg);
        $t->assert_not($test_name, $sum_by_row, [self::SPLIT_COUNT_LISN_CHILDREN]);
        $msg->reset();

        // the walk count of a child reads the rounded count of the child and of all children; the row of the stored
        // walk count of GBP cash of the first child is GBP cash and the first child
        $cnt_frm = $t_db->load_formula(formula_names::WALK_COUNT_CHILD);
        $cnt_trm_lst = $cnt_frm->load_exp_terms($msg);
        $cnt_grp_lst = $cnt_frm->expression($msg, $cnt_trm_lst)->element_grp_lst($msg, $cnt_trm_lst)->lst();
        $cnt_names = [triple_names::GBP_CASH, triple_names::SPLIT_COUNT, triple_names::FIRST_CHILD_PORTFOLIO];
        $cnt_res = $this->stored_result($t_db, $cnt_names, $cnt_frm, $msg);
        $cnt_row = $cnt_res->calc_row($msg);
        $cnt_limit = $cnt_res->src_grp->phrase_list();
        $rnd_grp = $this->group($cnt_grp_lst, triple_names::ROUNDED_COUNT);
        $test_name = 'the operand "rounded count" of the walk count of a child is one element group';
        $t->assert_not_null($test_name, $rnd_grp, triple_names::ROUNDED_COUNT);
        if (!is_null($rnd_grp)) {
            $rnd_grp->phr_lst = $cnt_row;
            $rnd_grp->limit_lst = $cnt_limit;
            $test_name = '... which reads the rounded count of the child by the exact group of the row';
            $rnd_number = $this->one_number($rnd_grp, $msg);
            $t->assert($test_name, $rnd_number, self::ROUNDED_COUNT_GBP_CASH_CHILD);
            $msg->reset();
            $test_name = '... also without a limit';
            $rnd_grp->limit_lst = null;
            $rnd_exact = $this->one_number($rnd_grp, $msg);
            $t->assert($test_name, $rnd_exact, self::ROUNDED_COUNT_GBP_CASH_CHILD);
            $msg->reset();
        }
        $all_names = [word_names::CHILD, triple_names::ROUNDED_COUNT];
        $all_name = $lib->dsp_array($all_names);
        $all_grp = $this->group($cnt_grp_lst, $all_name);
        $test_name = 'the operand "child","rounded count" of the walk count of a child is one element group';
        $t->assert_not_null($test_name, $all_grp, $all_name);
        if (!is_null($all_grp)) {
            $all_grp->phr_lst = $cnt_row;
            $all_grp->limit_lst = $cnt_limit;
            $test_name = '... which has no exact group and reads the sum of the children within the stored context';
            $all_number = $this->one_number($all_grp, $msg);
            $t->assert($test_name, $all_number, self::ROUNDED_COUNT_GBP_CASH_CHILDREN);
            $msg->reset();
            // negative: the row has the first child, which no rounded count of all children has
            $test_name = '... but without a limit only the exact group, which has no number';
            $all_grp->limit_lst = null;
            $all_missing = $all_grp->figures($msg)->fig_missing;
            $t->assert_true($test_name, $all_missing);
            $msg->reset();
        }

        // both rounded counts have the operand and are within the stored context, so the one with the fewest phrases
        // outside the selection wins, as in the import check, also if the sum of the children comes first
        $rnd_sel = [...$cnt_row->names(), triple_names::ROUNDED_COUNT];
        $rnd_allowed = [...$cnt_limit->names(), ...$rnd_sel];
        $rnd_sum = $this->stored_result($t_db, [triple_names::GBP_CASH, word_names::CHILD, triple_names::ROUNDED_COUNT], null, $msg);
        $rnd_child = $this->stored_result($t_db, [triple_names::GBP_CASH, triple_names::ROUNDED_COUNT, triple_names::FIRST_CHILD_PORTFOLIO], null, $msg);
        $test_name = 'the best number of an operand is the one with the fewest phrases outside the selection';
        $best = element_group::best_of([$rnd_sum, $rnd_child], [triple_names::ROUNDED_COUNT], $rnd_allowed, $rnd_sel);
        $best_number = (string)$best?->number();
        $t->assert($test_name, $best_number, self::ROUNDED_COUNT_GBP_CASH_CHILD);
        // negative: LISN is outside the stored context of GBP cash
        $rnd_lisn = $this->stored_result($t_db, [word_names::LISN, triple_names::ROUNDED_COUNT, triple_names::FIRST_CHILD_PORTFOLIO], null, $msg);
        $test_name = '... and a number with a phrase outside the limit is not taken';
        $lisn_best = element_group::best_of([$rnd_lisn], [triple_names::ROUNDED_COUNT], $rnd_allowed, $rnd_sel);
        $lisn_taken = $lisn_best?->dsp_id();
        $t->assert_null($test_name, $lisn_taken);
        $msg->reset();

        // a value update recalculates the results whose source group has all phrases of the changed number, and for
        // a formula that reads the row before also those of the follower row (LISN is follower of LISP)
        $t->subheader($ts . 'results depending on a number');
        // the formulas and their results of the chain are read once, as in the value update job
        $dep_cac = new formula_cache($t->usr1);

        $test_name = 'the walk deviation reads the cumulative deviation of the row before';
        $prior_names = $frm->operand_names(true, $msg);
        $t->assert($test_name, $prior_names, [[triple_names::CUMULATIVE_DEVIATION]]);
        $msg->reset();
        // negative: the other operands are read in the own row
        $test_name = '... and the split count, the unit value, the target share and the holding value of its own row';
        $own_names = $this->sorted_names(array_unique(array_merge(...$frm->operand_names(false, $msg))));
        $own_expected = $this->sorted_names([triple_names::SPLIT_COUNT, triple_names::UNIT_VALUE, triple_names::TARGET_SHARE, triple_names::HOLDING_VALUE]);
        $t->assert($test_name, $own_names, $own_expected);
        $msg->reset();

        $test_name = 'the stock price of LISP is used by the holding value of LISP';
        $price = new value($t->usr1);
        $price->load_by_grp($t_db->load_phrase_group([word_names::LISP, triple_names::STOCK_PRICE, words::CHF]), $msg);
        $price_deps = $this->depending_names($price->res_lst_depending($dep_cac, $msg));
        $lisp_holding = $this->names_key([word_names::LISP, triple_names::HOLDING_VALUE, words::CHF]);
        $t->assert_contains($test_name, $price_deps, [$lisp_holding]);
        $msg->reset();
        // negative: the holding value of LISN has not the phrase LISP in its source group
        $test_name = '... but not by the holding value of LISN';
        $lisn_holding = $this->names_key([word_names::LISN, triple_names::HOLDING_VALUE, words::CHF]);
        $t->assert_contains_not($test_name, $price_deps, [$lisn_holding]);

        $lisp_dev_names = [word_names::LISP, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF];
        $lisp_dev = $this->stored_result($t_db, $lisp_dev_names, $frm, $msg);
        $test_name = 'the deviation of LISP is read by the deviation of the follower row LISN';
        $dev_deps = $this->depending_names($lisp_dev->res_lst_depending($dep_cac, $msg));
        $lisn_dev = $this->names_key([word_names::LISN, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]);
        $t->assert_contains($test_name, $dev_deps, [$lisn_dev]);
        $msg->reset();
        $test_name = '... and by the walk target of LISN, which is another formula';
        $lisn_target = $this->names_key([word_names::LISN, triple_names::TARGET_QUANTITY, triple_names::FIRST_CHILD_PORTFOLIO]);
        $t->assert_contains($test_name, $dev_deps, [$lisn_target]);
        // negative: the walk target of LISP names the row of LISP in its source group, but reads the deviation of the
        // row before, so it does not use the deviation of LISP, which itself uses the walk target of LISP
        $test_name = '... but not by the walk target of LISP';
        $lisp_target = $this->names_key([word_names::LISP, triple_names::TARGET_QUANTITY, triple_names::FIRST_CHILD_PORTFOLIO]);
        $t->assert_contains_not($test_name, $dev_deps, [$lisp_target]);
        // negative: the second child has its own walk
        $test_name = '... but not by the deviation of LISN of the second child';
        $lisn_second = $this->names_key([word_names::LISN, triple_names::CUMULATIVE_DEVIATION, triple_names::PORTFOLIO_SECOND_CHILD, words::CHF]);
        $t->assert_contains_not($test_name, $dev_deps, [$lisn_second]);

        // negative: the holding value reads no row before, so the unit value of the follower row is not recalculated
        $hold_frm = $t_db->load_formula(formula_names::STOCK_HOLDING_VALUE);
        $lisp_hold = $this->stored_result($t_db, [word_names::LISP, triple_names::HOLDING_VALUE, words::CHF], $hold_frm, $msg);
        $test_name = 'the holding value of LISP is used by the unit value of LISP';
        $hold_deps = $this->depending_names($lisp_hold->res_lst_depending($dep_cac, $msg));
        $lisp_unit = $this->names_key([word_names::LISP, triple_names::UNIT_VALUE, words::CHF]);
        $t->assert_contains($test_name, $hold_deps, [$lisp_unit]);
        $msg->reset();
        $test_name = '... but not by the unit value of the follower row LISN';
        $lisn_unit = $this->names_key([word_names::LISN, triple_names::UNIT_VALUE, words::CHF]);
        $t->assert_contains_not($test_name, $hold_deps, [$lisn_unit]);

        // the value update job calculates each result of the chain once, after the results that it uses
        $test_name = 'the chain of the stock price of LISP has each result after the results that it uses';
        $chain = new result_list($t->usr1);
        $chain->load_chain($price, $dep_cac, $msg);
        $chain_names = $this->depending_names($chain);
        $lisp_dev_key = $this->names_key($lisp_dev_names);
        $wanted = [$lisp_holding, $lisp_unit, $lisp_dev_key, $lisn_dev];
        $chain_order = array_values(array_intersect($chain_names, $wanted));
        $t->assert($test_name, $chain_order, $wanted, $t::TIMEOUT_LIMIT_LONG);
        $msg->reset();
        // negative: a result that the chain reaches by several paths is calculated only once
        $test_name = '... and each result only once';
        $unique_count = count(array_unique($chain_names));
        $chain_count = count($chain_names);
        $t->assert($test_name, $chain_count, $unique_count);

        // the job reads what it does not change once (formula_cache)
        $t->subheader($ts . 'cache of a job');
        $frm_cac = new formula_cache($t->usr1);
        $test_name = 'the walk deviation reads the deviation of the row before';
        $using = $frm_cac->formulas_using($t_db->load_phrase_list($lisp_dev_names), true, $msg);
        $using_ids = array_keys($using);
        $t->assert_contains($test_name, $using_ids, [$frm->id()]);
        $msg->reset();
        // negative: the holding value reads no deviation
        $test_name = '... but not the holding value';
        $t->assert_contains_not($test_name, $using_ids, [$hold_frm->id()]);
        $test_name = 'the results of the walk deviation are those of the formula';
        $frm_res_names = $this->number_names($frm_cac->results_of_formula($frm, $msg));
        $t->assert_contains($test_name, $frm_res_names, [$lisp_dev_key]);
        $msg->reset();
        // negative: the holding value has its own formula
        $test_name = '... and not the holding value of LISP';
        $t->assert_contains_not($test_name, $frm_res_names, [$lisp_holding]);
        $test_name = 'the formula of a result is loaded once for all results of the job';
        $frm_once = $frm_cac->formula($frm->id(), $msg);
        $frm_again = $frm_cac->formula($frm->id(), $msg);
        $is_same_frm = ($frm_once === $frm_again);
        $t->assert_true($test_name, $is_same_frm);
        $msg->reset();
        $test_name = '... with its expression';
        $t->assert($test_name, $frm_once->ref_text, $frm->ref_text);
        $test_name = 'the result phrase of the walk deviation is the cumulative deviation';
        $res_phr_names = $frm_cac->result_phrases($frm, $msg)->names();
        $t->assert($test_name, $res_phr_names, [triple_names::CUMULATIVE_DEVIATION]);
        $msg->reset();
        $test_name = 'the terms of the walk deviation are its operands';
        $calc_trm_names = $frm_cac->calc_data($frm, $msg)->term_list()->names();
        $t->assert_contains($test_name, $calc_trm_names, [triple_names::SPLIT_COUNT, triple_names::UNIT_VALUE]);
        $msg->reset();
        // negative: the row comes from the result and not from the formula
        $test_name = '... without a phrase of a row';
        $t->assert_contains_not($test_name, $calc_trm_names, [word_names::LISP]);
        $test_name = 'the candidates of the operand "unit value" have the unit value of LISP';
        $unit_opr_lst = $t_db->load_phrase_list([triple_names::UNIT_VALUE]);
        $unit_names = $this->number_names($frm_cac->operand_numbers($unit_opr_lst, $msg));
        $t->assert_contains($test_name, $unit_names, [$lisp_unit]);
        $msg->reset();
        // negative: a candidate has all phrases of the operand
        $test_name = '... but not the holding value of LISP';
        $t->assert_contains_not($test_name, $unit_names, [$lisp_holding]);
        $test_name = 'a result that the job has calculated again is read again';
        $frm_cac->set_calculated($lisp_dev);
        $t->assert_true($test_name, $frm_cac->is_calculated($lisp_dev));
        // negative: a result of the chain that is not yet calculated keeps its candidate number
        $test_name = '... but not a result that the job has not yet calculated';
        $t->assert_false($test_name, $frm_cac->is_calculated($lisp_hold));
        $test_name = 'the walk deviation calculated with the cache of a job is the stored result';
        $cac_numbers = $this->calculated($frm, $dev_row, $dev_limit, $msg, $frm_cac);
        $t->assert($test_name, $cac_numbers, [self::WALK_DEVIATION_LISN]);
        $msg->reset();
        $test_name = 'the row of the walk deviation is the same with the cache';
        $cac_row_names = $this->sorted_names($dev_res->calc_row($msg, $frm_cac)->names());
        $t->assert($test_name, $cac_row_names, $dev_row_expected);
        $msg->reset();
        $test_name = 'the follower triples of the row of LISP have the link to LISN';
        $lisp_flw = $this->follower_names($frm_cac->followers($t_db->load_phrase_list($lisp_dev_names), $msg));
        $lisp_lisn = word_names::LISN . ',' . word_names::LISP;
        $t->assert_contains($test_name, $lisp_flw, [$lisp_lisn]);
        $msg->reset();
        $test_name = '... which are the same as read for the row alone';
        $lisp_flw_once = $this->follower_names(new formula_cache($t->usr1)->followers($t_db->load_phrase_list($lisp_dev_names), $msg));
        $t->assert($test_name, $this->sorted_names($lisp_flw), $this->sorted_names($lisp_flw_once));
        $msg->reset();
        // negative: the unit value and CHF are in no chain of the walk rows
        $test_name = '... but not the unit value';
        $unit_flw = $this->follower_names($frm_cac->followers($unit_opr_lst, $msg));
        $t->assert_contains_not($test_name, $unit_flw, [$lisp_lisn]);
        $msg->reset();
        $test_name = 'the phrase of a prior operand is read by its name';
        $t->assert($test_name, $frm_cac->phrase_by_name(word_names::LISP, $msg)->name(), word_names::LISP);
        $msg->reset();
        $price_grp = $t_db->load_phrase_group([word_names::LISP, triple_names::STOCK_PRICE, words::CHF]);
        $test_name = 'the value of exactly the group is the stock price of LISP';
        $t->assert($test_name, $frm_cac->value_of_group($price_grp, $msg)?->number(), $price->number());
        $test_name = '... also if it is read again';
        $t->assert($test_name, $frm_cac->value_of_group($price_grp, $msg)?->number(), $price->number());
        $msg->reset();
        // negative: the stock price is a value and the deviation a result
        $test_name = '... but the group has no result';
        $t->assert_true($test_name, $frm_cac->result_of_group($price_grp, $msg) === null);
        $test_name = '... and the walk deviation is no value';
        $dev_grp = $t_db->load_phrase_group($dev_names);
        $t->assert_true($test_name, $frm_cac->value_of_group($dev_grp, $msg) === null);
        $msg->reset();
        $test_name = '... but a result with the stored number and user row without the load of its phrases';
        $dev_num = $frm_cac->result_of_group($dev_grp, $msg);
        $t->assert($test_name, $dev_num?->number(), $dev_res->number());
        $test_name = '... of the same group';
        $t->assert($test_name, $dev_num?->id(), $dev_res->id());
        $msg->reset();
        // negative: the cache does not widen the selection
        $test_name = '... but without the stored context it has no number also with the cache';
        $cac_exact = $this->calculated($frm, $dev_row, null, $msg, $frm_cac);
        $t->assert($test_name, $cac_exact, []);
        $msg->reset();
    }

    /**
     * @param result_list $res_lst the results that depend on a number
     * @return array per result the key of its phrase names (names_key)
     */
    private function depending_names(result_list $res_lst): array
    {
        return $this->number_names($res_lst->lst());
    }

    /**
     * @param array $numbers values and results e.g. the candidates of an operand (formula_cache::operand_numbers)
     * @return array per number the key of its phrase names (names_key)
     */
    private function number_names(array $numbers): array
    {
        $result = [];
        foreach ($numbers as $num) {
            $result[] = $this->names_key($num->phr_names());
        }
        return $result;
    }

    /**
     * @param array $trp_lst the "is follower of" triples of a row (formula_cache::followers)
     * @return array per triple the name of the follower and of the phrase before it e.g. "LISN,LISP"
     */
    private function follower_names(array $trp_lst): array
    {
        return array_values(array_map(fn($trp) => $trp->get_from()->name() . ',' . $trp->get_to()->name(), $trp_lst));
    }

    /**
     * @param array $names phrase names
     * @return string the names in alphabetic order separated by a comma, so that two lists of the same phrases are
     *                equal e.g. "CHF,holding value,LISP"
     */
    private function names_key(array $names): string
    {
        return implode(',', $this->sorted_names($names));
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
     * @param formula_cache|null $frm_cac the cache of a value update job, null to calculate without
     * @return array the numbers of the results that have all their numbers, rounded to the decimals of the import check
     */
    private function calculated(formula $frm, phrase_list $row, ?phrase_list $limit, user_message $msg, ?formula_cache $frm_cac = null): array
    {
        $res_add_phr_lst = null;
        $has_result_phrases = false;
        $res_lst = $frm->build_result_list($row, $msg, $res_add_phr_lst, $has_result_phrases, $limit, $frm_cac);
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
