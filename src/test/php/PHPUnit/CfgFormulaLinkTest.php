<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFormulaLinkTest extends TestCase
{
    // the order of the formula in the list of the phrase
    private const int ORDER_NBR = 2;
    // a formula link type id that the dummy type list does not have
    private const int LINK_TYPE_ID_MISSING = 99;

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

    public function test_pos(): void
    {
        $test_name = 'the position is the order number of the link';
        $frm_lnk = $this->minute_link();
        $frm_lnk->order_nbr = self::ORDER_NBR;
        $pos = $frm_lnk->pos();
        $this->assertSame(self::ORDER_NBR, $pos, $test_name);

        $test_name = 'a new link has no position';
        $frm_lnk = new formula_link($this->usr);
        $pos = $frm_lnk->pos();
        $this->assertNull($pos, $test_name);
    }

    public function test_predicate_name(): void
    {
        $test_name = 'the predicate name is the name of the formula link type';
        $frm_lnk = $this->minute_link();
        $frm_lnk->set_predicate_id(formula_link_types::TIME_PERIOD_ID);
        $name = $frm_lnk->predicate_name();
        $this->assertSame(formula_link_types::TIME_PERIOD_NAME, $name, $test_name);

        $test_name = 'a formula link type that is not loaded has no name';
        $frm_lnk->set_predicate_id(self::LINK_TYPE_ID_MISSING);
        $name = $frm_lnk->predicate_name();
        $this->assertSame('', $name, $test_name);
    }

    public function test_get_predicate_code_id(): void
    {
        $test_name = 'a new link has the code id of the default formula link type';
        global $sys;
        $frm_lnk = $this->minute_link();
        $code_id = $frm_lnk->get_predicate_code_id();
        $this->assertSame(formula_link_types::DEFAULT, $code_id, $test_name);
        $this->assertSame(0, $sys->errors, $test_name);

        $test_name = 'a formula link type that is not loaded is an internal error';
        $frm_lnk->set_predicate_id(self::LINK_TYPE_ID_MISSING);
        $frm_lnk->get_predicate_code_id();
        $this->assertSame(1, $sys->errors, $test_name);
    }

    public function test_formula_id(): void
    {
        $test_name = 'the formula id is the id of the linked formula';
        $frm_lnk = $this->minute_link();
        $frm_id = $frm_lnk->formula_id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a link without a formula has no formula id';
        $frm_lnk = new formula_link($this->usr);
        $frm_id = $frm_lnk->formula_id();
        $this->assertSame(0, $frm_id, $test_name);
    }

    /**
     * @return formula_link the formula that scales minutes to seconds linked to the word minute
     */
    private function minute_link(): formula_link
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $frm_lnk = new formula_link($this->usr);
        $frm_lnk->set_formula($frm);
        $frm_lnk->set_phrase($wrd_minute->phrase());
        return $frm_lnk;
    }

}
