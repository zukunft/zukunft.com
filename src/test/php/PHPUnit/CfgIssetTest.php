<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;

final class CfgIssetTest extends TestCase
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

    public function test_isset_combine_object(): void
    {
        $test_name = 'a figure of a value with a group id is set';
        $fig = new figure($this->value_pi());
        $is_set = $fig->isset();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a figure of a value without group is not set';
        $fig = new figure(new value($this->usr));
        $is_set = $fig->isset();
        $this->assertFalse($is_set, $test_name);
    }

    public function test_isset_db_object_multi(): void
    {
        $test_name = 'a value with a group id is set';
        $val = $this->value_pi();
        $is_set = $val->isset();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a value without group is not set';
        $val = new value($this->usr);
        $is_set = $val->isset();
        $this->assertFalse($is_set, $test_name);
    }

    /**
     * @return value the pi value, whose id is the id of its group
     */
    private function value_pi(): value
    {
        return new value($this->usr, null, new group($this->usr, values::PI_ID));
    }

}
