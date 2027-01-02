<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\expression;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgExpressionTest extends TestCase
{
    // an expression of numbers only, so without any term
    private const string NUMBERS_ONLY_EXP = '=1+2';
    // the symbols of the two words of formula_names::DIAMETER_DB
    private const array DIAMETER_SYMBOLS = [
        chars::WORD_SYMBOL . word_names::CIRCUMFERENCE_ID,
        chars::WORD_SYMBOL . word_names::PI_ID,
    ];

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

    public function test_symbols(): void
    {
        $test_name = 'the symbols are the terms of the reference text';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $symbols = $exp->symbols($msg);
        $this->assertSame(self::DIAMETER_SYMBOLS, $symbols, $test_name);

        $test_name = 'an expression of numbers only has no symbols';
        $exp = $this->expression(self::NUMBERS_ONLY_EXP);
        $symbols = $exp->symbols($msg);
        $this->assertSame([], $symbols, $test_name);
    }

    public function test_has_ref(): void
    {
        $test_name = 'an expression with terms has a reference';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $has_ref = $exp->has_ref($msg);
        $this->assertTrue($has_ref, $test_name);

        $test_name = 'an expression of numbers only has no reference';
        $exp = $this->expression(self::NUMBERS_ONLY_EXP);
        $has_ref = $exp->has_ref($msg);
        $this->assertFalse($has_ref, $test_name);
    }

    public function test_is_valid(): void
    {
        $test_name = 'an expression with a reference text is valid';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $is_valid = $exp->is_valid($msg);
        $this->assertTrue($is_valid, $test_name);

        $test_name = 'an expression of only the equal sign is not valid';
        $exp = $this->expression(chars::CHAR_CALC);
        $is_valid = $exp->is_valid($msg);
        $this->assertFalse($is_valid, $test_name);
    }

    public function test_terms_following(): void
    {
        $test_name = 'the formulas "this" and "prior" are the terms that use the verb following';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::INCREASE_DB);
        $trm_lst = $exp->terms_following($msg, $this->increase_terms($msg));
        $names = $trm_lst->names();
        $this->assertEqualsCanonicalizing([formula_names::THIS_NAME, formula_names::PRIOR], $names, $test_name);

        $test_name = 'an expression of words has no term that uses the verb following';
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $trm_lst = $exp->terms_following($msg, $this->diameter_terms());
        $names = $trm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_element_special_following_frm(): void
    {
        $test_name = 'the formulas "this" and "prior" are the formulas that use the verb following';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::INCREASE_DB);
        $frm_lst = $exp->element_special_following_frm($msg, $this->increase_terms($msg));
        $names = $frm_lst->names();
        $this->assertEqualsCanonicalizing([formula_names::THIS_NAME, formula_names::PRIOR], $names, $test_name);

        $test_name = 'an expression of words has no formula that uses the verb following';
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $frm_lst = $exp->element_special_following_frm($msg, $this->diameter_terms());
        $names = $frm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_result_phrases(): void
    {
        $test_name = 'the phrase left of the equal sign is added to the result';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::INCREASE_DB);
        $elm_lst = $exp->result_phrases($msg, $this->increase_terms($msg));
        $names = $elm_lst->names();
        $this->assertSame([words::PERCENT], $names, $test_name);

        $test_name = 'an expression that starts with the equal sign adds no phrase to the result';
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $elm_lst = $exp->result_phrases($msg, $this->diameter_terms());
        $names = $elm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_phrases(): void
    {
        $test_name = 'the words of the calculation are the phrases';
        $msg = new user_message($this->usr);
        $exp = $this->expression(formula_names::DIAMETER_DB);
        $phr_lst = $exp->phrases($msg, $this->diameter_terms());
        $names = $phr_lst->names();
        $this->assertSame([word_names::CIRCUMFERENCE, word_names::PI], $names, $test_name);

        $test_name = 'a calculation of formulas has no phrases';
        $exp = $this->expression(formula_names::INCREASE_DB);
        $phr_lst = $exp->phrases($msg, $this->increase_terms($msg));
        $names = $phr_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @param string $ref_text the expression in the database reference format
     * @return expression the expression of the increase formula with the given reference text
     */
    private function expression(string $ref_text): expression
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $exp = new expression($frm);
        $exp->set_ref_and_user_text($ref_text, null);
        return $exp;
    }

    /**
     * @param user_message $msg with the user who may set the formula types
     * @return term_list the word percent and the formulas "this" and "prior" of the increase expression
     */
    private function increase_terms(user_message $msg): term_list
    {
        $wrd_percent = CfgFormulaFixture::word($this->usr, words::PCT_ID, words::PERCENT);
        $frm_this = CfgFormulaFixture::typed_formula(
            $msg, formula_names::THIS_ID, formula_names::THIS_NAME, formula_type::THIS);
        $frm_prior = CfgFormulaFixture::typed_formula(
            $msg, formula_names::PRIOR_ID, formula_names::PRIOR, formula_type::PREV);
        return CfgFormulaFixture::term_list($this->usr, [$wrd_percent, $frm_this, $frm_prior]);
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
