<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;

/**
 * source_name of the value, whose positive case loads the source from the database
 * the blocks of the reference are in CfgRefTest
 */
final class CfgSourceNameTest extends TestCase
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

    public function test_source_name_value_base(): void
    {
        $test_name = 'a value without source has no source name';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $val = new value($usr);
        $src_name = $val->source_name($msg);
        $this->assertSame('', $src_name, $test_name);
    }

}
