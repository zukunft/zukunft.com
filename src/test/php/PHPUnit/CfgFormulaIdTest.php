<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\test\php\const\formula_names;

/**
 * formula_id of the result and of the value, tested on a child that does not overwrite it again
 * the blocks of the formula link are in CfgFormulaLinkTest
 */
final class CfgFormulaIdTest extends TestCase
{
    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_formula_id_result(): void
    {
        $test_name = 'the formula id of a result is the id of the formula that has calculated it';
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $res = new result($this->usr);
        $res->set_formula($frm);
        $frm_id = $res->formula_id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a new result has no formula id';
        $res = new result($this->usr);
        $frm_id = $res->formula_id();
        $this->assertSame(0, $frm_id, $test_name);
    }

    public function test_formula_id_sandbox_value(): void
    {
        $test_name = 'a value has no formula id, because a user has entered it';
        $val = new value($this->usr);
        $frm_id = $val->formula_id();
        $this->assertSame(0, $frm_id, $test_name);

        $test_name = 'a text value has no formula id';
        $val_txt = new value_text($this->usr, values::DB_TEXT);
        $frm_id = $val_txt->formula_id();
        $this->assertSame(0, $frm_id, $test_name);
    }

}
