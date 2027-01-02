<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

/**
 * only the result that cannot be calculated again, because the calculation reads and writes the database
 */
final class CfgUpdateTest extends TestCase
{
    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_update_result(): void
    {
        $test_name = 'a result without phrases is not calculated again and reported';
        $msg = new user_message();
        $res = new result($this->usr);
        $res->update(false, new formula_cache($this->usr), $msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

}
