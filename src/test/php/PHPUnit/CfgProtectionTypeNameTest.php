<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;

/**
 * protection_type_name of the multi key sandbox, tested on a group
 * the blocks of the sandbox are in CfgSandboxTest
 */
final class CfgProtectionTypeNameTest extends TestCase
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

    public function test_protection_type_name_sandbox_multi(): void
    {
        $test_name = 'the protection name of a group is the name of the set protection';
        $grp = new group($this->usr, values::PI_ID);
        $grp->set_protection_by_code_id(protection_types::ADMIN);
        $name = $grp->protection_type_name();
        $this->assertSame(protection_types::ADMIN_NAME, $name, $test_name);

        $test_name = 'a group without protection shows the name of the default protection';
        $grp = new group($this->usr, values::PI_ID);
        $name = $grp->protection_type_name();
        $this->assertSame(protection_types::NO_PROTECT_NAME, $name, $test_name);
    }

}
