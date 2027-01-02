<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\values;

/**
 * id_fvt_lst of the group
 * the blocks of the value are in unit/value_tests
 */
final class CfgIdFvtLstTest extends TestCase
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

    public function test_id_fvt_lst_group(): void
    {
        $test_name = 'the key of a prime group is its id';
        $grp = new group(CfgSandboxFixture::user(), values::PI_ID);
        $fvt_lst = $grp->id_fvt_lst();
        $id = $fvt_lst->get_value(group_fields::FLD_ID);
        $this->assertSame(values::PI_ID, $id, $test_name);

        $test_name = 'the key of the standard row of a group has no user';
        $fvt_lst = $grp->id_fvt_lst();
        $has_usr = $fvt_lst->has_name(user_db::FLD_ID);
        $this->assertFalse($has_usr, $test_name);
    }

}
