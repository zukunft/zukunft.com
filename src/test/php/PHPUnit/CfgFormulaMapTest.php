<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the formula_map functions are tested with a formula, which inherits them,
 * because formula_map has no suggested var name
 */
final class CfgFormulaMapTest extends TestCase
{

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

    public function test_is_predefined(): void
    {
        $test_name = 'the formula "this" has a predefined result';
        $msg = new user_message($this->usr);
        $frm_this = CfgFormulaFixture::typed_formula(
            $msg, formula_names::THIS_ID, formula_names::THIS_NAME, formula_type::THIS);
        $is_predefined = $frm_this->is_predefined();
        $this->assertTrue($is_predefined, $test_name);

        $test_name = 'a calculation formula has no predefined result';
        $frm = CfgFormulaFixture::typed_formula(
            $msg, formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC, formula_type::CALC);
        $is_predefined = $frm->is_predefined();
        $this->assertFalse($is_predefined, $test_name);
    }

    public function test_uses_following(): void
    {
        $test_name = 'the formula "prior" selects the time phrase by the verb following';
        $msg = new user_message($this->usr);
        $frm_prior = CfgFormulaFixture::typed_formula(
            $msg, formula_names::PRIOR_ID, formula_names::PRIOR, formula_type::PREV);
        $uses_following = $frm_prior->uses_following();
        $this->assertTrue($uses_following, $test_name);

        $test_name = 'a calculation formula does not use the verb following';
        $frm = CfgFormulaFixture::typed_formula(
            $msg, formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC, formula_type::CALC);
        $uses_following = $frm->uses_following();
        $this->assertFalse($uses_following, $test_name);
    }

    public function test_no_ref_needed(): void
    {
        $test_name = 'the formula "this" needs no reference text';
        $msg = new user_message($this->usr);
        $frm_this = CfgFormulaFixture::typed_formula(
            $msg, formula_names::THIS_ID, formula_names::THIS_NAME, formula_type::THIS);
        $no_ref_needed = $frm_this->no_ref_needed();
        $this->assertTrue($no_ref_needed, $test_name);

        $test_name = 'a calculation formula needs a reference text';
        $frm = CfgFormulaFixture::typed_formula(
            $msg, formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC, formula_type::CALC);
        $no_ref_needed = $frm->no_ref_needed();
        $this->assertFalse($no_ref_needed, $test_name);
    }

    public function test_link_phrase(): void
    {
        $test_name = 'a phrase is linked to a formula with an expression without a log entry';
        global $sys;
        $msg = new user_message($this->usr);
        $frm = $this->scale_formula();
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $is_linked = $frm->link_phrase($wrd_minute->phrase(), $msg);
        $this->assertTrue($is_linked, $test_name);
        $this->assertSame(0, $sys->log_dropped, $test_name);

        $test_name = 'the link to a formula without an expression is not ready and logged';
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->link_phrase($wrd_minute->phrase(), $msg);
        $this->assertSame(1, $sys->log_dropped, $test_name);
    }

    public function test_formula_word(): void
    {
        $test_name = 'the formula word has the formula name and the formula link type';
        $frm = $this->scale_formula();
        $name_wrd = $frm->formula_word();
        $name = $name_wrd->name();
        $type_code_id = $name_wrd->type_code_id();
        $this->assertSame(formula_names::SCALE_TO_SEC, $name, $test_name);
        $this->assertSame(phrase_types::FORMULA_LINK, $type_code_id, $test_name);

        $test_name = 'the formula word of a formula without name has no name';
        $frm = new formula($this->usr);
        $name_wrd = $frm->formula_word();
        $name = $name_wrd->name();
        $this->assertNull($name, $test_name);
    }

    public function test_get_ref_text(): void
    {
        $test_name = 'the reference text of a formula with an expression is returned';
        $msg = new user_message($this->usr);
        $frm = $this->scale_formula();
        $ref_text = $frm->get_ref_text($msg);
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP_REF, $ref_text, $test_name);

        $test_name = 'a formula without an expression has no reference text';
        $frm = new formula($this->usr);
        $ref_text = $frm->get_ref_text($msg);
        $this->assertNull($ref_text, $test_name);
    }

    /**
     * @return formula the formula that scales minutes to seconds with its expression, which a phrase link needs
     */
    private function scale_formula(): formula
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        $frm->usr_text = formula_names::SCALE_TO_SEC_EXP;
        return $frm;
    }

}
