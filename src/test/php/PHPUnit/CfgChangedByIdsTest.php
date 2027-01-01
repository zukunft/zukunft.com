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
 * only the empty id list, because the users that have changed an object are read from the database
 */
final class CfgChangedByIdsTest extends TestCase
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

    public function test_changed_by_ids_sandbox(): void
    {
        $test_name = 'no word ids give no changers';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $changers = $wrd->changed_by_ids([], $msg);
        $this->assertSame([], $changers, $test_name);
    }

    public function test_changed_by_ids_sandbox_multi(): void
    {
        $test_name = 'no value ids give no changers';
        $msg = new user_message();
        $val = new value($this->usr, null, new group($this->usr, values::PI_ID));
        $changers = $val->changed_by_ids([], $msg);
        $this->assertSame([], $changers, $test_name);
    }

}
