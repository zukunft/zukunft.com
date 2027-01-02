<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

/**
 * dsp_last of the base change log, which only the named and the link change log can answer
 * the blocks of the link change log are in unit_write/triple_write_tests
 */
final class CfgDspLastTest extends TestCase
{
    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_dsp_last_change_log(): void
    {
        $test_name = 'the base change log tells the user about the internal error';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $cng = new change_log($usr);
        $cng->dsp_last($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::INTERNAL, $err_id, $test_name);
        $msg->reset();

        $test_name = 'the base change log logs that the named or the link change log is needed';
        $err_before = $sys->errors;
        $cng->dsp_last($msg);
        $err_cnt = $sys->errors - $err_before;
        $this->assertSame(1, $err_cnt, $test_name);
    }

}
