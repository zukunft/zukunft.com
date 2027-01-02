<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;

/**
 * share_type_name of the multi key sandbox, tested on a group
 * the blocks of the sandbox are in CfgSandboxTest
 */
final class CfgShareTypeNameTest extends TestCase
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

    public function test_share_type_name_sandbox_multi(): void
    {
        $test_name = 'the share name of a group is the name of the set share type';
        global $sys;
        $grp = new group($this->usr, values::PI_ID);
        $grp->set_share_id($sys->typ_lst->shr_typ->id(share_types::PERSONAL));
        $name = $grp->share_type_name();
        $this->assertSame(share_types::PERSONAL_NAME, $name, $test_name);

        $test_name = 'a group without share type shows the name of the default public share type';
        $grp = new group($this->usr, values::PI_ID);
        $name = $grp->share_type_name();
        $this->assertSame(share_types::PUBLIC_NAME, $name, $test_name);
    }

}
