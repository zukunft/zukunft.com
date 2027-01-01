<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * is_time_value of the multi key sandbox, tested on a group, because the value classes overwrite it
 * the blocks of the value are in CfgValueTest
 */
final class CfgIsTimeValueTest extends TestCase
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

    public function test_is_time_value_sandbox_multi(): void
    {
        $test_name = 'a group with a year is no time value';
        $grp = CfgSandboxFixture::group($this->usr, [word_names::ZH_ID, word_names::YEAR_2019_ID]);
        $is_time = $grp->is_time_value();
        $this->assertFalse($is_time, $test_name);

        $test_name = 'a new group is no time value';
        $grp = new group($this->usr);
        $is_time = $grp->is_time_value();
        $this->assertFalse($is_time, $test_name);
    }

}
