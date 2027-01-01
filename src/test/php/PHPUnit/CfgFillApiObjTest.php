<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\group\group as group_ui;

/**
 * fill_api_obj of the multi key sandbox, tested on a group, which does not overwrite it
 * the sandbox chain has no test, because it writes the fields share and protection, which no frontend object has
 */
final class CfgFillApiObjTest extends TestCase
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

    public function test_fill_api_obj_sandbox_multi(): void
    {
        $test_name = 'the frontend group gets the id of the group';
        $grp = new group($this->usr, values::PI_ID);
        $dbo_ui = new group_ui();
        $grp->fill_api_obj($dbo_ui);
        $id = $dbo_ui->id();
        $this->assertSame(values::PI_ID, $id, $test_name);

        $test_name = 'the frontend group of a new group has no id';
        $grp = new group($this->usr);
        $dbo_ui = new group_ui();
        $grp->fill_api_obj($dbo_ui);
        $id = $dbo_ui->id();
        $this->assertSame(0, $id, $test_name);
    }

}
