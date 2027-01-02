<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * only the object without user overwrite, because the standard object to compare with is loaded from the database
 */
final class CfgUserOverwritesApiArrayTest extends TestCase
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

    public function test_user_overwrites_api_array_sandbox(): void
    {
        $test_name = 'a word without user overwrite lists no overwritten field';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $usr_ovr = $wrd->user_overwrites_api_array($msg);
        $this->assertSame([], $usr_ovr, $test_name);
    }

    public function test_user_overwrites_api_array_sandbox_multi(): void
    {
        $test_name = 'a value without user overwrite lists no overwritten field';
        $msg = new user_message();
        $val = new value($this->usr, null, new group($this->usr, values::PI_ID));
        $usr_ovr = $val->user_overwrites_api_array($msg);
        $this->assertSame([], $usr_ovr, $test_name);
    }

}
