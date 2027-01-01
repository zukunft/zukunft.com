<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;

/**
 * is_value_obj of each backend class that declares it, tested on a child that does not overwrite it again
 * the first block of the sandbox and the value class is in CfgSandboxTest
 */
final class CfgIsValueObjTest extends TestCase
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

    public function test_is_value_obj_db_id_object_non_sandbox(): void
    {
        $test_name = 'a user is no value object';
        $is_val = $this->usr->is_value_obj();
        $this->assertFalse($is_val, $test_name);

        $test_name = 'a user without id is no value object';
        $usr = new user();
        $is_val = $usr->is_value_obj();
        $this->assertFalse($is_val, $test_name);
    }

    public function test_is_value_obj_sandbox(): void
    {
        $test_name = 'a triple is no value object';
        $trp = CfgSandboxFixture::triple($this->usr);
        $is_val = $trp->is_value_obj();
        $this->assertFalse($is_val, $test_name);
    }

    public function test_is_value_obj_sandbox_value(): void
    {
        $test_name = 'a result is a value object';
        $res = new result($this->usr);
        $is_val = $res->is_value_obj();
        $this->assertTrue($is_val, $test_name);
    }

}
