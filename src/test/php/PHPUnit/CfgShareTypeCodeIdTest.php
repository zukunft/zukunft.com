<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;

/**
 * share_type_code_id of the multi key sandbox, tested on a group
 * a group without share type has no negative block, because the function returns null instead of a string
 */
final class CfgShareTypeCodeIdTest extends TestCase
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

    public function test_share_type_code_id_sandbox_multi(): void
    {
        $test_name = 'the share code id of a group is the code id of the set share type';
        global $sys;
        $grp = new group($this->usr, values::PI_ID);
        $grp->set_share_id($sys->typ_lst->shr_typ->id(share_types::PERSONAL));
        $code_id = $grp->share_type_code_id();
        $this->assertSame(share_types::PERSONAL, $code_id, $test_name);
    }

}
