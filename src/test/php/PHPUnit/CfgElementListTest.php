<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgElementListTest extends TestCase
{
    // the number of elements after the same link has been added twice with duplicates allowed
    private const int CNT_WITH_DUPLICATE = 2;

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

    public function test_get_by_link_id(): void
    {
        $test_name = 'an element with the same formula and term is found';
        $elm = $this->minute_element(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $elm_lst = new element_list($this->usr);
        $elm_lst->add($elm);
        $found = $elm_lst->get_by_link_id($elm);
        $this->assertSame($elm, $found, $test_name);

        $test_name = 'the same term of another formula is not found';
        $elm = $this->minute_element(formula_names::INCREASE_ID, formula_names::INCREASE);
        $found = $elm_lst->get_by_link_id($elm);
        $this->assertNull($found, $test_name);
    }

    public function test_add_by_link(): void
    {
        $test_name = 'an element with a new link is added';
        $msg = new Message();
        $elm = $this->minute_element(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $elm_lst = new element_list($this->usr);
        $added = $elm_lst->add_by_link($elm, $msg);
        $this->assertTrue($added, $test_name);

        $test_name = 'an element with the same link is not added again';
        $added = $elm_lst->add_by_link($elm, $msg);
        $elm_cnt = $elm_lst->count();
        $this->assertFalse($added, $test_name);
        $this->assertSame(1, $elm_cnt, $test_name);

        $test_name = 'an element with the same link is added again if duplicates are allowed';
        $added = $elm_lst->add_by_link($elm, $msg, true);
        $elm_cnt = $elm_lst->count();
        $this->assertTrue($added, $test_name);
        $this->assertSame(self::CNT_WITH_DUPLICATE, $elm_cnt, $test_name);
    }

    public function test_predefined_following(): void
    {
        $test_name = 'the formula "prior" uses the verb following';
        $msg = new user_message($this->usr);
        $elm = $this->minute_element(formula_names::INCREASE_ID, formula_names::INCREASE);
        $elm->obj = CfgFormulaFixture::typed_formula(
            $msg, formula_names::PRIOR_ID, formula_names::PRIOR, formula_type::PREV);
        $elm_lst = new element_list($this->usr);
        $elm_lst->add($elm);
        $sel_lst = $elm_lst->predefined_following();
        $sel_cnt = $sel_lst->count();
        $this->assertSame(1, $sel_cnt, $test_name);

        $test_name = 'a word uses no verb following';
        $elm = $this->minute_element(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $elm_lst = new element_list($this->usr);
        $elm_lst->add($elm);
        $sel_lst = $elm_lst->predefined_following();
        $sel_cnt = $sel_lst->count();
        $this->assertSame(0, $sel_cnt, $test_name);
    }

    public function test_term_list(): void
    {
        $test_name = 'the terms are the words of the elements';
        $elm = $this->minute_element(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $elm_lst = new element_list($this->usr);
        $elm_lst->add($elm);
        $trm_lst = $elm_lst->term_list();
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::MINUTE], $trm_names, $test_name);

        $test_name = 'a list without elements has no terms';
        $empty_lst = new element_list($this->usr);
        $trm_lst = $empty_lst->term_list();
        $trm_names = $trm_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    /**
     * @param int $frm_id the database id of the formula that uses the word
     * @param string $frm_name the name of the formula that uses the word
     * @return element the word "minute" used in the given formula
     */
    private function minute_element(int $frm_id, string $frm_name): element
    {
        $frm = new formula($this->usr);
        $frm->set($frm_id, $frm_name);
        $elm = new element($this->usr);
        $elm->frm = $frm;
        $elm->obj = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        return $elm;
    }

}
