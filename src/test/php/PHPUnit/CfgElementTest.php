<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgElementTest extends TestCase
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

    public function test_trm_id(): void
    {
        $test_name = 'the term id is the id of the word of the element';
        $elm = $this->minute_element(element_types::WORD_SELECTOR);
        $trm_id = $elm->trm_id();
        $this->assertSame(word_names::MINUTE_ID, $trm_id, $test_name);

        $test_name = 'an element without word, verb, triple or formula has no term id';
        $elm = new element($this->usr);
        $trm_id = $elm->trm_id();
        $this->assertNull($trm_id, $test_name);
    }

    public function test_validate_type(): void
    {
        $test_name = 'the word selector type matches the word of the element';
        global $sys;
        $elm = $this->minute_element(element_types::WORD_SELECTOR);
        $is_valid = $elm->validate_type();
        $err_cnt = $sys->errors;
        $this->assertTrue($is_valid, $test_name);
        $this->assertSame(0, $err_cnt, $test_name);

        $test_name = 'the verb selector type does not match the word of the element and is logged';
        $elm = $this->minute_element(element_types::VERB_SELECTOR);
        $is_valid = $elm->validate_type();
        $err_cnt = $sys->errors;
        $this->assertFalse($is_valid, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'an element with formula, type and word can be added to the database';
        $msg = new user_message($this->usr);
        $elm = $this->minute_element(element_types::WORD_SELECTOR);
        $elm->frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        $is_ready = $elm->db_ready($msg);
        $this->assertTrue($is_ready, $test_name);
        $msg->reset();

        $test_name = 'an element without word, verb, triple or formula cannot be added';
        $elm = new element($this->usr);
        $is_ready = $elm->db_ready($msg);
        $this->assertFalse($is_ready, $test_name);
    }

    /**
     * @param string $type_code_id the code id of the element type e.g. element_types::WORD_SELECTOR
     * @return element the word "minute" of the scale formula with the given element type
     */
    private function minute_element(string $type_code_id): element
    {
        global $sys;
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $elm = new element($this->usr);
        $elm->frm = $frm;
        $elm->obj = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $elm->typ_id = $sys->typ_lst->elm_typ->id($type_code_id);
        return $elm;
    }

}
