<?php

/*

    test/unit/result_list.php - unit testing of the FORMULA VALUE functions
    -------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\web\result\result_list as result_list_ui;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class result_list_tests
{

    function run(test_cleanup $t): void
    {


        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_res = new test_results($t);
        $t_phr = new test_phrases($t);
        $t_frm = new test_formulas($t);
        $t_val = new test_values($t);
        $t->name = 'result_list->';
        $t->resource_path = 'db/result/';
        $res_lst = new result_list($t->usr1);

        // start the test section (ts)
        $ts = 'unit result list ';
        $t->header($ts);

        $t->subheader($ts . 'sql creation');

        $test_name = 'load a list of results that are a related to all phrases of a list '
            . 'e.g. the yearly increase of inhabitants of canton Zurich over time';
        $t->assert_sql_by_phr_lst($test_name, $res_lst, $t_phr->canton_zh_phrase_list());
        $test_name = 'load a list of results that are a related a formula '
            . 'e.g. to update the results if the formula has been updated';
        $this->assert_sql_by_frm($test_name, $t_frm->formula(), $t);
        $test_name = 'load a list of results by a formula whose id matches the user id '
            . 'still binds both query parameters';
        $this->assert_sql_by_frm_same_id($test_name, $t);
        $test_name = 'load a list of results that are a based on all phrases of a list '
            . 'e.g. to update the results if the value has been updated';
        $this->assert_sql_by_src($test_name, $t_phr->canton_zh_phrase_list(), $t);
        $test_name = 'load the results that use a value '
            . 'e.g. the results shown in the results column of the pi value page';
        $this->assert_sql_by_val($test_name, $t_val->value_pi(), $t);

        $grp = new group($t->usr1);
        $grp->set_id(2);
        $t->assert_sql_by_group($sc, $res_lst, $grp);
        $t->assert_sql_by_group($sc, $res_lst, $grp, true);

        // sql to load a list of results by the phrase group id
        $res_lst = new result_list($t->usr1);
        $grp = new group($t->usr1);
        $grp->set_id(2);
        // TODO Prio 2 list the results for all users, formulas and sources
        //$t->assert_sql_list_by_ref($db_con, $res_lst, $grp);

        // sql to load a list of results by the source phrase group id
        $res_lst = new result_list($t->usr1);
        $grp = new group($t->usr1);
        $grp->set_id(2);
        // TODO Prio 1 activate
        //$t->assert_sql_list_by_ref($db_con, $res_lst, $grp, true);

        // sql to load a list of results by the word id
        $res_lst = new result_list($t->usr1);
        // TODO Prio 1 activate
        //$wrd = new word($t->usr1);
        //$wrd->id = 2;
        //$t->assert_sql_list_by_ref($db_con, $res_lst, $wrd);

        // sql to load a list of results by the triple id
        $res_lst = new result_list($t->usr1);
        // TODO Prio 1 activate
        //$trp = new triple($t->usr1);
        //$trp->id = 3;
        //$t->assert_sql_list_by_ref($db_con, $res_lst, $trp);


        $t->subheader($ts . 'add');

        // a result with a db id is added to an empty list
        $test_name = 'add a result';
        $res_lst = new result_list($t->usr1);
        $added = $res_lst->add($t_res->result_simple_1());
        $t->assert_true($test_name, $added);

        // negative: the same result again is not added
        $test_name = 'add refuses a double result';
        $res_lst = $t_res->result_list();
        $added = $res_lst->add($t_res->result_simple_1());
        $t->assert_false($test_name, $added);

        // the results of a missing operand are only sent if the calculation can use them
        $test_name = 'filter within keeps the results with only phrases of the context';
        $res_lst = $t_res->result_list();
        $res_lst->filter_within_phrases([word_names::MATH_ID]);
        $within_count = $res_lst->count();
        $t->assert($test_name, $within_count, 1);
        $test_name = '... and all results if the context has all their phrases';
        $res_lst = $t_res->result_list();
        $res_lst->filter_within_phrases([word_names::MATH_ID, words::PCT_ID]);
        $all_count = $res_lst->count();
        $t->assert($test_name, $all_count, 2);
        // negative: a result with a phrase outside the context is not used by the calculation
        $test_name = '... but none if the context has none of their phrases';
        $res_lst = $t_res->result_list();
        $res_lst->filter_within_phrases([word_names::TRILLION_ID]);
        $none_count = $res_lst->count();
        $t->assert($test_name, $none_count, 0);


        // the results of a value update job by the keys of the results that each uses, e.g. a deviation that uses the
        // unit value and the split count, which uses the unit value too
        $t->subheader($ts . 'order of a chain');

        $test_name = 'a result comes after every result that it uses';
        $uses = ['dev' => ['unit' => 'unit', 'split' => 'split'], 'split' => ['unit' => 'unit'], 'unit' => []];
        $order = result_list::dependency_order($uses);
        $t->assert($test_name, $order, ['unit', 'split', 'dev']);
        // negative: two results that use each other have no order, so they are left out
        $test_name = '... but results that use each other are left out';
        $uses = ['lisn' => ['lisp' => 'lisp'], 'lisp' => ['lisn' => 'lisn'], 'unit' => []];
        $order = result_list::dependency_order($uses);
        $t->assert($test_name, $order, ['unit']);
        // a variance bound is found as a user of itself, because its formula reads "assumed", which is one of its own
        // phrases, and its context has all its phrases, e.g. the low potential loss of poverty
        $test_name = 'a result that seems to use itself is not left out';
        $uses = ['low' => ['low' => 'low', 'loss' => 'loss'], 'loss' => []];
        $order = result_list::dependency_order($uses);
        $t->assert($test_name, $order, ['loss', 'low']);

        $test_name = 'the loop is found without the results that only depend on it';
        $uses = [
            'dev' => ['lisn' => 'lisn'],
            'lisn' => ['unit' => 'unit', 'lisp' => 'lisp'],
            'lisp' => ['lisp' => 'lisp', 'lisn' => 'lisn'],
            'unit' => []
        ];
        $loop = result_list::dependency_loop($uses, ['dev', 'lisn', 'lisp']);
        $t->assert($test_name, $loop, ['lisn', 'lisp']);
        // negative: a result that uses only itself is no loop
        $test_name = '... but not in a chain without a loop';
        $loop = result_list::dependency_loop(['low' => ['low' => 'low']], ['low']);
        $t->assert($test_name, $loop, []);

        // the PV-weighted consumption mix reads the mix of each month and gives the annual mix (pv_lifetime_balance.json)
        $test_name = 'a formula reads a number that has all phrases of one operand';
        $operands = [['delivered electricity', 'January'], ['consumption mix', 'January']];
        $is_read = formula_cache::has_operand($operands, ['consumption mix', 'January', 'Switzerland']);
        $t->assert_true($test_name, $is_read);
        // negative: else the PV-weighted and the annual mix would seem to use each other
        $test_name = '... but not a number with only a part of them';
        $is_read = formula_cache::has_operand($operands, ['consumption mix', 'annual', 'example PV installation']);
        $t->assert_false($test_name, $is_read);
        $test_name = '... and a formula without an operand reads no number';
        $is_read = formula_cache::has_operand([], ['consumption mix', 'January']);
        $t->assert_false($test_name, $is_read);


        $t->subheader($ts . 'im- and export');

        $json_file = 'unit/result/result_list_import_part.json';
        $t->assert_json_file(new result_list($t->usr1), $json_file);


        $t->subheader($ts . 'html frontend');

        $trp_lst = $t_res->result_list();
        $t->assert_api_to_ui($trp_lst, new result_list_ui());

    }

    /**
     * result list by formula
     * SQL statement creation test
     * TODO Prio 2 align the other assert sql function to this e.g. use sql
     *
     * not using assert_load_sql because unique for result list
     *
     * @param string $test_name the description of the test
     * @param test_cleanup $t the forwarded testing object
     */
    private function assert_sql_by_frm(
        string $test_name,
        formula $frm,
        test_cleanup $t): void
    {
        // create objects
        $sc = new sql_creator();
        $res_lst = new result_list(new user());

        // check the Postgres query syntax
        $sc->set_db_type(sql_db::POSTGRES);
        $qp = $res_lst->load_sql_by_frm($sc, $frm);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->set_db_type(sql_db::MYSQL);
            $qp = $res_lst->load_sql_by_frm($sc, $frm);
            $t->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

    /**
     * result list by a formula whose id is the same as the loading user id
     * SQL statement creation edge case test
     *
     * the prepared statement has two placeholders ($1 for the user, $2 for the
     * formula), so both must keep a bound parameter even when the user id and the
     * formula id happen to be identical and the merge deduplicates the values
     *
     * @param string $test_name the description of the test
     * @param test_cleanup $t the forwarded testing object
     */
    private function assert_sql_by_frm_same_id(
        string $test_name,
        test_cleanup $t): void
    {
        // create a formula and a loading user that share the same id
        $usr = new user();
        $usr->id = formula_names::SCALE_TO_SEC_ID;
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $res_lst = new result_list($usr);

        // check the Postgres query syntax and that both query parameters survive
        $sc = new sql_creator();
        $sc->set_db_type(sql_db::POSTGRES);
        $qp = $res_lst->load_sql_by_frm($sc, $frm);
        $expected = [formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC_ID];
        $t->assert($test_name, array_values($qp->par), $expected);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name, '_same_id');

        // ... and check the MySQL query syntax
        if ($result) {
            $sc = new sql_creator();
            $sc->set_db_type(sql_db::MYSQL);
            $qp = $res_lst->load_sql_by_frm($sc, $frm);
            $t->assert_qp($qp, $sc->db_type, $test_name, '_same_id');
        }
    }

    /**
     * result list by source
     * SQL statement creation test
     * TODO Prio 2 align the other assert sql function to this e.g. use sql
     *
     * not using assert_load_sql because unique for result list
     *
     * @param string $test_name the description of the test
     * @param phrase_list $phr_lst the list of source phrases
     * @param test_cleanup $t the forwarded testing object
     */
    private function assert_sql_by_src(
        string $test_name,
        phrase_list $phr_lst,
        test_cleanup $t): void
    {
        // create objects
        $sc = new sql_creator();
        $res_lst = new result_list(new user());

        // check the Postgres query syntax
        $sc->set_db_type(sql_db::POSTGRES);
        $qp = $res_lst->load_sql_by_src($sc, $phr_lst);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->set_db_type(sql_db::MYSQL);
            $qp = $res_lst->load_sql_by_src($sc, $phr_lst);
            $t->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

    /**
     * result list by value
     * SQL statement creation test
     *
     * result_list::load_by_val selects the results by the phrases of the given value, which is how
     * the results column of the value default page is filled (see value::load_results_related);
     * the query unions the result tables, so the source group id of the tables that do not have it
     * must be an empty text and never a zero, because the group id is a text column in the tables
     * that do have it (see sql_creator::dummy_value and def::MIXED_ID_FIELDS)
     *
     * not using assert_sql_by_phr_lst, because the query is named after the phrase list and would
     * else overwrite the snapshot of the phrase list test
     *
     * @param string $test_name the description of the test
     * @param value $val the value whose results should be loaded
     * @param test_cleanup $t the forwarded testing object
     */
    private function assert_sql_by_val(
        string       $test_name,
        value        $val,
        test_cleanup $t): void
    {
        // create objects
        $sc = new sql_creator();
        $res_lst = new result_list($t->usr1);

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $res_lst->load_sql_by_phr_lst($sc, $val->phr_lst());
        $result = $t->assert_qp($qp, $sc->db_type, $test_name, '_by_val');

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $res_lst->load_sql_by_phr_lst($sc, $val->phr_lst());
            $t->assert_qp($qp, $sc->db_type, $test_name, '_by_val');
        }
    }

}