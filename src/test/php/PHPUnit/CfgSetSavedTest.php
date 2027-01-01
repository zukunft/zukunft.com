<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\value\value;

/**
 * set_saved of the multi key sandbox, tested on a value, because only the group overwrites it
 * the blocks of the group are in CfgGroupTest
 */
final class CfgSetSavedTest extends TestCase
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

    public function test_set_saved_sandbox_multi(): void
    {
        $test_name = 'a value is saved only with its last update, so the mark of the group changes nothing';
        $val = new value(CfgSandboxFixture::user());
        $val->set_saved();
        $is_saved = $val->is_saved();
        $this->assertFalse($is_saved, $test_name);
    }

}
