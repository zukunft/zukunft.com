<?php

/*

    test/php/unit_write/result_tests.php - write test RESULTS to the database and check the results
    ------------------------------------

    TODO Prio 2 allow users to overwrite results
    TODO Prio 2 allow user to convert words or triples to formula names
        e.g. if one user creates the word increase and adds a number
             and later another user wants to create a formula, he should be allowed to do it
             the first user should see than a suggestion to calculate the increase instead of having it fixed


    zukunft.com - calc with words

    copyright 1995-2021 by zukunft.com AG, Blumentalstrasse 15, 8707 Uetikon am See, Switzerland

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA

*/

namespace Zukunft\ZukunftCom\test\php\unit_write;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\results;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class result_write_tests
{

    function run(test_cleanup $t): void
    {


        // init
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write result ';
        $t->header($ts);

        /*
         * prepare
         */

        $test_name = 'add of formula ' . formula_names::INCREASE_EXP . ' with name ' . formula_names::SYSTEM_TEST_ADD;
        $frm = new formula($t->usr1);
        $frm->set_name(formula_names::SYSTEM_TEST_ADD);
        $frm->usr_text = formula_names::INCREASE_EXP;
        $t->assert_true($test_name, $frm->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'rename formula to ' . formula_names::SYSTEM_TEST_RENAMED;
        // check if the formula can be renamed
        $frm = $t_db->load_formula(formula_names::SYSTEM_TEST_ADD);
        $frm->set_name(formula_names::SYSTEM_TEST_RENAMED);
        $t->assert_true($test_name, $frm->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        // a result of a year is also saved without the year e.g. to show the inhabitants of a country without a year;
        // with the name of the test formula, so that no seed result is overwritten and the copy is removed with
        // the results of the test formula
        $test_name = 'a result of a year is also saved without the year';
        $no_time_lst = new phrase_list($t->usr1);
        $no_time_lst->add_name(words::CH, $msg);
        $no_time_lst->add_name(formula_names::SYSTEM_TEST_RENAMED, $msg);
        $no_time_lst->add_name(word_names::INHABITANTS, $msg);
        $year_lst = clone $no_time_lst;
        $year_lst->add_name(word_names::YEAR_2020, $msg);
        $res_year = new result($t->usr1);
        $res_year->set_formula($frm);
        $res_year->set_grp($year_lst->get_grp_id($msg));
        $res_year->set_src_grp($year_lst->get_grp_id($msg));
        $res_year->set_number(results::TV_PCT);
        $res_year->last_val_update = new DateTime();
        $res_year->save_if_updated($msg, true);
        $res_no_time = new result($t->usr1);
        $res_no_time->load_by_grp($no_time_lst->get_grp_id($msg), $msg);
        $t->assert($test_name, $res_no_time->number(), results::TV_PCT);

        // negative: the result of another year, which is not the newest one, does not overwrite the result without year
        $test_name = 'a result of an older year does not overwrite the result without year';
        $old_lst = clone $no_time_lst;
        $old_lst->add_name(word_names::YEAR_2019, $msg);
        $res_old = new result($t->usr1);
        $res_old->set_formula($frm);
        $res_old->set_grp($old_lst->get_grp_id($msg));
        $res_old->set_src_grp($old_lst->get_grp_id($msg));
        $res_old->set_number(results::TV_FLOAT);
        $res_old->last_val_update = new DateTime();
        $res_old->save_if_updated($msg, true);
        $res_no_time->load_by_grp($no_time_lst->get_grp_id($msg), $msg);
        $t->assert($test_name, $res_no_time->number(), results::TV_PCT);
        // the owner of a result is, unlike its number, not calculated again, so its change is logged
        $t->write_multi_owner($res_no_time, 'the result without year');
        // the change of a result is logged in the tables of the values by the group
        $t->cleanup_change_log_value($res_no_time->grp(), $no_time_lst, [formula_names::SYSTEM_TEST_RENAMED]);


        // test load result without time
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add_name(words::CH, $msg);
        //$phr_lst->add_name(formulas::TN_ADD);
        $phr_lst->add_name(formula_names::SYSTEM_TEST_RENAMED, $msg);
        $phr_lst->add_name(words::PCT, $msg);
        $phr_lst->add_name(word_names::INHABITANTS, $msg);
        $ch_up_grp = $phr_lst->get_grp_id($msg);
        if ($ch_up_grp->is_id_set()) {
            $ch_increase = new result($t->usr1);
            $ch_increase->load_by_grp($ch_up_grp, $msg);
            $result = $ch_increase->number();
            if ($result == null) {
                $result = '';
            }
        } else {
            $result = 'no ' . word_names::INHABITANTS . ' ' . formula_names::INCREASE . ' value found for ' . words::CH;
        }
        // TODO Prio 2 review
        $target = results::TV_INCREASE_LONG;
        // TODO Prio 1 activate
        //$t->assert('value->val_formatted ex time for ' . $phr_lst->dsp_id() . ' (group id ' . $ch_up_grp->id() . ')', $result, $target, $t::TIMEOUT_LIMIT_LONG);

        // test load result with time
        $phr_lst->add_name(word_names::YEAR_2020, $msg);
        $time_phr = $phr_lst->time_useful($msg);
        $phr_lst->ex_time($msg);
        $ch_up_grp = $phr_lst->get_grp_id($msg);
        if ($ch_up_grp->is_id_set()) {
            $ch_increase = new result($t->usr1);
            $ch_increase->load_by_grp( $ch_up_grp, $msg, true );
            $result = $ch_increase->number();
            if ($result == null) {
                $result = '';
            }
        } else {
            $result = 'no ' . word_names::YEAR_2020 . ' ' . word_names::INHABITANTS . ' ' . formula_names::INCREASE . ' value found for ' . words::CH;
        }
        //$result = $ch_increase->phr_grp_id;
        if (isset($time_phr)) {
            // TODO Prio 1 activate
            //$t->assert('value->val_formatted incl time (' . $time_phr->dsp_id() . ') for ' . $phr_lst->dsp_id() . ' (group id ' . $ch_up_grp->id() . ')', $result, $target);
        } else {
            $t->assert('value->val_formatted incl time for ', $result, $target);
        }

        // test the scaling
        // test the scaling of a value
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(words::CH, word_names::INHABITANTS, word_names::YEAR_2020, word_names::TEST_IN_K), $msg);
        $phr_lst->ex_time($msg);
        $ch_k_grp = $phr_lst->get_grp_id($msg);
        /*
        $dest_wrd_lst = new word_list($t->usr1);
        $dest_wrd_lst->add_name(words::TN_INHABITANTS);
        $dest_wrd_lst->load();
        $mio_val = new value($t->usr1);
        $mio_val->ids = $wrd_lst->ids;
        $mio_val->load();
        log_debug('value->scale value loaded');
        $result = $mio_val->scale($dest_wrd_lst);
        $result = $mio_val->scale($dest_wrd_lst);
        */
        $k_val = new result($t->usr1);
        //$result = $mio_val->check();
        $k_val->load_by_grp($ch_k_grp, $msg);
        $result = $k_val->number();
        if ($result == null) {
            $result = '';
        }
        $target = 8670.3;
        // TODO Prio 1 activate
        //$t->assert('value->val_scaling for a tern list ' . $phr_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_PAGE);

        // test getting the "best guess" value
        // e.g. if ABB,sales,2014 is requested, but there is only a value for ABB,sales,2014,CHF,million get it
        //      based
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(words::CH, word_names::INHABITANTS, word_names::YEAR_2020), $msg);
        $phr_lst->ex_time($msg);
        $val_best_guess = new value($t->usr1);
        $val_best_guess->load_by_grp($phr_lst->get_grp_id($msg), $msg);
        $result = $val_best_guess->number();
        // TODO Prio 1 check why this value sometimes switch
        /*
        $target = 0.18264281677284;
        if ($result != $target) {
            $target = 0.00746766832058385;
        }
        $t->assert('value->load the best guess for ' . $phr_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_PAGE);
        */

        /*

        Additional test cases for formula result

        if a user changes a value the result for him should be updated and the result should be user-specific
        but the result for other user should not be changed
        if the user undo the value change, the result should be updated

        if the user changes a word link, formula link or formula the result should also be updated

        */

        // the fallback delete of the test formulas is done at the end of run_list,
        // because the result list tests load the results of the renamed test formula


    }

    function run_list(test_cleanup $t): void
    {
        // with the requesting user, because the fallback delete at the end needs it
        $msg = new user_message($t->usr1);


        $t_db = new test_db_load($t);

        // start the test section (ts)
        $ts = 'db write result list ';
        $t->header($ts);

        // load results by formula
        $frm = $t_db->load_formula(formula_names::SYSTEM_TEST_RENAMED);
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_formula($frm, $msg);
        $result = $res_lst->dsp_id();
        $target = '0.0074';
        $t->dsp_contains(', result_list->load of the formula results for ' . $frm->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // load results by phrase group
        $grp = $t_db->load_phrase_group(array(words::CH, word_names::INHABITANTS, word_names::TEST_IN_K));
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_grp($grp, $msg);
        $result = $res_lst->dsp_id();
        $target = '8670.3';
        $t->dsp_contains(', result_list->load of the formula results for ' . $grp->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // ... and also with time selection
        $grp = $t_db->load_phrase_group(array(words::CH, word_names::INHABITANTS, word_names::TEST_IN_K, word_names::YEAR_2020));
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_grp($grp, $msg);
        $result = $res_lst->dsp_id();
        $t->dsp_contains(', result_list->load of the formula results for ' . $grp->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // load results by source phrase group
        $grp = $t_db->load_phrase_group(array(words::CH, word_names::INHABITANTS, word_names::MIO));
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_grp( $grp, $msg, true );
        $result = $res_lst->dsp_id();
        $target = '0.0074';
        $t->dsp_contains(', result_list->load of the formula results for source ' . $grp->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // ... and also with time selection
        $time_phr = $t_db->load_phrase(word_names::YEAR_2020, $msg);
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_grp( $grp, $msg, true );
        $result = $res_lst->dsp_id();
        $t->dsp_contains(', result_list->load of the formula results for ' . $grp->dsp_id() . ' and ' . $time_phr->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // load results by word (via its phrase)
        $wrd = $t_db->load_word($msg, word_names::INHABITANTS);
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_phrase($wrd->phrase(), $msg);
        $result = $res_lst->dsp_id();
        $target = '0.0074';
        $t->dsp_contains(', result_list->load of the formula results for ' . $grp->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);

        // TODO Prio 2 add PE frm test
        //$frm = $t_db->load_formula(TF_PE);
        $frm = $t_db->load_formula(formula_names::INCREASE);
        $res_lst = new result_list($t->usr1);
        $res_lst->load_by_formula($frm, $msg);
        $result = $res_lst->dsp_id();
        $target = '"sales","' . words::PCT . '","increase","' . word_names::TEST_RENAMED . '","2017"';
        $target = word_names::INHABITANTS;
        $t->dsp_contains(', result_list->load of the formula results for ' . $frm->dsp_id() . ' is ' . $result . ' and should contain', $target, $result, $t::TIMEOUT_LIMIT_PAGE);
        // the phrases of all results are loaded with one query for the whole list, also the source phrases
        $test_name = '... and each result of the list has the names of its source phrases';
        $src_named = true;
        foreach ($res_lst->lst() as $res) {
            if ($res->src_grp->is_id_set() and in_array('', $res->src_grp->phrase_list()->names())) {
                $src_named = false;
            }
            if ($res->src_grp->is_id_set() and $res->src_grp->phrase_list()->is_empty()) {
                $src_named = false;
            }
        }
        $t->assert_true($test_name, $src_named);

        // cleanup - fallback delete (done here and not at the end of run,
        // because the result list tests above load the results of the renamed test formula)
        $frm = new formula($t->usr1);
        $frm->set_user($t->usr1);
        $frm->load_by_name(formula_names::SYSTEM_TEST_ADD, $msg);
        $frm->del($msg);
        $frm->set_user($t->usr2);
        $frm->load_by_name(formula_names::SYSTEM_TEST_ADD, $msg);
        $frm->del($msg);
        $frm->set_user($t->usr1);
        $frm->load_by_name(formula_names::SYSTEM_TEST_RENAMED, $msg);
        $frm->del($msg);
        $frm->set_user($t->usr2);
        $frm->load_by_name(formula_names::SYSTEM_TEST_RENAMED, $msg);
        $frm->del($msg);

    }

}