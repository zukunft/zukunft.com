<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFormulaTest extends TestCase
{
    // the number of minutes of the figure, which the scale formula turns into seconds
    private const float MINUTES = 2.0;
    // the right part of formula_names::SCALE_TO_SEC_EXP_REF with the number of minutes filled in
    private const string MINUTES_FILLED = '2' . formula_names::SCALE_TO_SEC_EXP_REF_R_REST;
    // the seconds of two minutes
    private const float SECONDS = 120.0;
    // the calculation part of formula_names::DIAMETER without its equal sign
    private const string DIAMETER_NO_EQUAL = '"' . word_names::CIRCUMFERENCE . '" / "' . word_names::PI . '"';
    // a sum of two words divided by a third, so the two words of the sum are the list symbols
    private const string SUM_EXP = '=sum({w1};{w2})/{w3}';
    // the list symbols of SUM_EXP
    private const array SUM_LIST_SYMBOLS = ['{w1}', '{w2}'];
    // a word in the sum and outside of it, which a list of all its numbers would turn into a wrong number
    private const string SUM_SYMBOL_OUTSIDE_EXP = '=sum({w1})/{w1}';
    // an expression with only the triple "π (unit symbol)"
    private const string PI_TRIPLE_EXP = chars::CHAR_CALC . chars::TRIPLE_START . triple_names::PI_SYMBOL_ID
        . chars::TRIPLE_END;
    // an expression of numbers only, so without any term
    private const string NUMBERS_ONLY_EXP = '=1+2';

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_ref_exp_is_valid(): void
    {
        $test_name = 'a reference text with terms is valid';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->ref_text = formula_names::DIAMETER_DB;
        $is_valid = $frm->ref_exp_is_valid($msg);
        $this->assertTrue($is_valid, $test_name);

        $test_name = 'a missing reference text is reported';
        $frm->ref_text = null;
        $is_valid = $frm->ref_exp_is_valid($msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($is_valid, $test_name);
        $this->assertContains(msg_id::EXPRESSION_REF_IS_NULL, $msg_ids, $test_name);
    }

    public function test_user_exp_is_valid(): void
    {
        $test_name = 'a user text with terms is valid';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->usr_text = formula_names::DIAMETER;
        $is_valid = $frm->user_exp_is_valid($msg);
        $this->assertTrue($is_valid, $test_name);

        $test_name = 'a missing user text is reported';
        $frm->usr_text = null;
        $is_valid = $frm->user_exp_is_valid($msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($is_valid, $test_name);
        $this->assertContains(msg_id::EXPRESSION_USER_IS_NULL, $msg_ids, $test_name);
    }

    public function test_expression_may_match(): void
    {
        $test_name = 'a user text with a delimiter for each term of the reference text may match';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->ref_text = formula_names::DIAMETER_DB;
        $frm->usr_text = formula_names::DIAMETER;
        $may_match = $frm->expression_may_match($msg);
        $this->assertTrue($may_match, $test_name);

        $test_name = 'a user text without the term delimiters of the reference text is reported';
        $frm->usr_text = formula_names::DIAMETER_DB;
        $may_match = $frm->expression_may_match($msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($may_match, $test_name);
        $this->assertContains(msg_id::EXPRESSION_USER_IS_TOO_SHORT, $msg_ids, $test_name);
    }

    public function test_list_symbols(): void
    {
        $test_name = 'the plain operands of a list function are the list symbols';
        $frm = new formula($this->usr);
        $symbols = $frm->list_symbols(self::SUM_EXP);
        $this->assertSame(self::SUM_LIST_SYMBOLS, $symbols, $test_name);

        $test_name = 'a list symbol that is also used outside of the list function has no list';
        $symbols = $frm->list_symbols(self::SUM_SYMBOL_OUTSIDE_EXP);
        $this->assertNull($symbols, $test_name);
    }

    public function test_wrd_ids(): void
    {
        $test_name = 'the word ids are read from the reference text';
        $frm = new formula($this->usr);
        $ids = $frm->wrd_ids(formula_names::DIAMETER_DB);
        $this->assertSame([word_names::CIRCUMFERENCE_ID, word_names::PI_ID], $ids, $test_name);

        $test_name = 'a reference text with only a triple has no word id';
        $ids = $frm->wrd_ids(self::PI_TRIPLE_EXP);
        $this->assertSame([], $ids, $test_name);
    }

    public function test_trp_ids(): void
    {
        $test_name = 'the triple ids are read from the reference text';
        $frm = new formula($this->usr);
        $ids = $frm->trp_ids(self::PI_TRIPLE_EXP);
        $this->assertSame([triple_names::PI_SYMBOL_ID], $ids, $test_name);

        $test_name = 'a reference text with only words has no triple id';
        $ids = $frm->trp_ids(formula_names::DIAMETER_DB);
        $this->assertSame([], $ids, $test_name);
    }

    public function test_switch_off_incomplete_results(): void
    {
        $test_name = 'a result that misses a needed value is switched off';
        $frm = new formula($this->usr);
        $frm->need_all_val = true;
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = $this->result_list($res);
        $frm->switch_off_incomplete_results($res_lst, $res->phr_lst(), false);
        $this->assertTrue($res->val_missing, $test_name);

        $test_name = 'a result with all needed values stays on';
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = $this->result_list($res);
        $frm->switch_off_incomplete_results($res_lst, $res->phr_lst(), true);
        $this->assertFalse($res->val_missing, $test_name);
    }

    public function test_fill_results_with_one_figure(): void
    {
        $test_name = 'the number of the figure replaces its symbol';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = new result_list($this->usr);
        $fig_lst = $this->minute_figures($msg);
        $frm->fill_results_with_one_figure($res_lst, $fig_lst, $res);
        $this->assertSame(self::MINUTES_FILLED, $res->num_text, $test_name);

        $test_name = 'a missing figure that is needed switches the result off';
        $frm->need_all_val = true;
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = new result_list($this->usr);
        $fig_lst->fig_missing = true;
        $frm->fill_results_with_one_figure($res_lst, $fig_lst, $res);
        $this->assertTrue($res->val_missing, $test_name);
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP_REF_R, $res->num_text, $test_name);
    }

    public function test_fill_results_with_figures(): void
    {
        $test_name = 'the number of the first figure replaces its symbol';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = new result_list($this->usr);
        $fig_lst = $this->minute_figures($msg);
        $frm->fill_results_with_figures($res_lst, $fig_lst, $res);
        $this->assertSame(self::MINUTES_FILLED, $res->num_text, $test_name);

        $test_name = 'a missing figure that is needed switches the results off';
        $frm->need_all_val = true;
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $res_lst = new result_list($this->usr);
        $fig_lst->fig_missing = true;
        $frm->fill_results_with_figures($res_lst, $fig_lst, $res);
        $this->assertTrue($res->val_missing, $test_name);
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP_REF_R, $res->num_text, $test_name);
    }

    public function test_calc_result(): void
    {
        $test_name = 'the filled expression of an outdated result is calculated';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $res = $this->minute_result(self::MINUTES_FILLED);
        $frm->calc_result($res, $res->phr_lst(), $msg);
        $nbr = $res->number();
        $this->assertSame(self::SECONDS, $nbr, $test_name);
        $this->assertTrue($res->is_updated, $test_name);

        $test_name = 'a result without a filled expression is reported as an internal error';
        $res = $this->minute_result('');
        $frm->calc_result($res, $res->phr_lst(), $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
        $this->assertFalse($res->is_updated, $test_name);
    }

    public function test_calc_results(): void
    {
        $test_name = 'each result of the list is calculated';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $res = $this->minute_result(self::MINUTES_FILLED);
        $res_lst = $this->result_list($res);
        $frm->calc_results($res_lst, $res->phr_lst(), $msg);
        $nbr = $res->number();
        $this->assertSame(self::SECONDS, $nbr, $test_name);

        $test_name = 'a result of the list without a filled expression is reported';
        $res = $this->minute_result('');
        $res_lst = $this->result_list($res);
        $frm->calc_results($res_lst, $res->phr_lst(), $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
    }

    public function test_api_latex_terms_array(): void
    {
        $test_name = 'the latex terms are sent with their names';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->latex_terms = $this->diameter_terms();
        $typ_lst = new api_type_list([api_types::TEST_MODE]);
        $vars = $frm->api_latex_terms_array($typ_lst, $msg, $this->usr);
        $trm_json = $vars[json_fields::LATEX_TERMS];
        $names = array_column($trm_json, json_fields::NAME);
        $this->assertSame([word_names::CIRCUMFERENCE, word_names::PI], $names, $test_name);

        $test_name = 'a formula without latex terms sends no latex terms';
        $frm->latex_terms = new term_list($this->usr);
        $vars = $frm->api_latex_terms_array($typ_lst, $msg, $this->usr);
        $this->assertSame([], $vars, $test_name);
    }

    public function test_generate_ref_text(): void
    {
        $test_name = 'the reference text is created from the user text';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->usr_text = formula_names::DIAMETER;
        $is_ok = $frm->generate_ref_text($this->diameter_terms(), $msg);
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(formula_names::DIAMETER_DB, $frm->ref_text, $test_name);

        $test_name = 'a user text without an equal sign is reported';
        $frm = new formula($this->usr);
        $frm->usr_text = self::DIAMETER_NO_EQUAL;
        $is_ok = $frm->generate_ref_text($this->diameter_terms(), $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($is_ok, $test_name);
        $this->assertContains(msg_id::EXPRESSION_EQUAL_SIGN_MISSING, $msg_ids, $test_name);
    }

    public function test_add_formula_name_phrase(): void
    {
        $test_name = 'the formula name phrase is added to the result phrases';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $frm->name_phr = $wrd_minute->phrase();
        $res = new result($this->usr);
        $frm->add_formula_name_phrase($res, $msg);
        $names = $res->phr_names();
        $this->assertSame([word_names::MINUTE], $names, $test_name);

        $test_name = 'a formula name phrase that the result has already is not added again';
        $res = $this->minute_result(formula_names::SCALE_TO_SEC_EXP_REF_R);
        $frm->add_formula_name_phrase($res, $msg);
        $names = $res->phr_names();
        $this->assertSame([word_names::MINUTE], $names, $test_name);
    }

    public function test_special_time_phr(): void
    {
        $test_name = 'the formula "this" uses the given time phrase';
        global $sys;
        $msg = new user_message($this->usr);
        $frm_this = CfgFormulaFixture::typed_formula(
            $msg, formula_names::THIS_ID, formula_names::THIS_NAME, formula_type::THIS);
        $wrd_year = CfgFormulaFixture::word($this->usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $phr = $frm_this->special_time_phr($wrd_year->phrase(), $msg);
        $name = $phr->name();
        $this->assertSame(word_names::YEAR_2019, $name, $test_name);
        $this->assertSame(0, $sys->errors, $test_name);

        $test_name = 'a time phrase without a database id is an internal error';
        $wrd_new = CfgFormulaFixture::word($this->usr, 0, word_names::YEAR_2019);
        $frm_this->special_time_phr($wrd_new->phrase(), $msg);
        $this->assertSame(1, $sys->errors, $test_name);
    }

    public function test_special_phr_lst(): void
    {
        $test_name = 'the formula "this" adds no other time phrase to the list';
        global $sys;
        $msg = new user_message($this->usr);
        $frm_this = CfgFormulaFixture::typed_formula(
            $msg, formula_names::THIS_ID, formula_names::THIS_NAME, formula_type::THIS);
        $wrd_year = CfgFormulaFixture::word($this->usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $phr_lst = $frm_this->special_phr_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd_year]), $msg);
        $names = $phr_lst->names();
        $this->assertSame([word_names::YEAR_2019], $names, $test_name);
        $this->assertSame(0, $sys->errors, $test_name);

        $test_name = 'a time phrase of the list without a database id is an internal error';
        $wrd_new = CfgFormulaFixture::word($this->usr, 0, word_names::YEAR_2019);
        $frm_this->special_phr_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd_new]), $msg);
        $this->assertSame(1, $sys->errors, $test_name);
    }

    public function test_term_list(): void
    {
        $test_name = 'the terms of the formula are the words of its expression';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $frm->ref_text = formula_names::DIAMETER_DB;
        $frm->usr_text = formula_names::DIAMETER;
        $trm_lst = $frm->term_list($this->diameter_terms(), $msg);
        $names = $trm_lst->names();
        $this->assertEqualsCanonicalizing([word_names::CIRCUMFERENCE, word_names::PI], $names, $test_name);

        $test_name = 'a formula of numbers only has no terms';
        $frm->ref_text = self::NUMBERS_ONLY_EXP;
        $frm->usr_text = self::NUMBERS_ONLY_EXP;
        $trm_lst = $frm->term_list($this->diameter_terms(), $msg);
        $names = $trm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @param string $num_text the expression of the result with the numbers filled in so far
     * @return result the outdated result of the phrase "minute"
     */
    private function minute_result(string $num_text): result
    {
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $res = new result($this->usr);
        $res->grp()->set_phrase_list(CfgFormulaFixture::phrase_list($this->usr, [$wrd_minute]));
        $res->num_text = $num_text;
        $res->last_val_update = new DateTime();
        return $res;
    }

    /**
     * @param result $res the only result of the list
     * @return result_list the list with the given result
     */
    private function result_list(result $res): result_list
    {
        $res_lst = new result_list($this->usr);
        $res_lst->add($res);
        return $res_lst;
    }

    /**
     * @param user_message $msg to collect the problems of adding the figure
     * @return figure_list the figure of two minutes with the symbol of the minute in the scale formula
     */
    private function minute_figures(user_message $msg): figure_list
    {
        $val = new value($this->usr);
        $val->set_number(self::MINUTES);
        $val->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $fig_lst = new figure_list($this->usr);
        $fig_lst->add($val->figure(), $msg);
        return $fig_lst;
    }

    /**
     * @return term_list the words that the diameter expression uses
     */
    private function diameter_terms(): term_list
    {
        $wrd_cir = CfgFormulaFixture::word($this->usr, word_names::CIRCUMFERENCE_ID, word_names::CIRCUMFERENCE);
        $wrd_pi = CfgFormulaFixture::word($this->usr, word_names::PI_ID, word_names::PI);
        return CfgFormulaFixture::term_list($this->usr, [$wrd_cir, $wrd_pi]);
    }

}
