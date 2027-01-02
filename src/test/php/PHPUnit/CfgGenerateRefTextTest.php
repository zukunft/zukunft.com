<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_map;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

final class CfgGenerateRefTextTest extends TestCase
{

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_generate_ref_text_formula_map(): void
    {
        $test_name = 'the mapping base of the formula reports that the formula has to create the reference text';
        $msg = new user_message($this->usr);
        new formula_map($this->usr)->generate_ref_text(null, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $err_id, $test_name);
        $msg->reset();

        $test_name = 'the mapping base of the formula creates no reference text';
        $is_ok = new formula_map($this->usr)->generate_ref_text(null, $msg);
        $this->assertFalse($is_ok, $test_name);
    }

}
