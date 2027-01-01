<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\test\php\const\triple_names;

final class CfgSetObjIdTest extends TestCase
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

    public function test_set_obj_id_combine_named(): void
    {
        $test_name = 'the object id of a triple phrase gives the negative phrase id';
        $trp = new triple($this->usr);
        $phr = $trp->phrase();
        $phr->set_obj_id(triple_names::CITY_ZH_ID);
        $phr_id = $phr->id();
        $this->assertSame(-triple_names::CITY_ZH_ID, $phr_id, $test_name);

        $test_name = 'the object id zero leaves the phrase without id';
        $phr->set_obj_id(0);
        $phr_id = $phr->id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_set_obj_id_figure(): void
    {
        $test_name = 'the object id of a value figure is the figure id';
        $fig = new figure(new value($this->usr));
        $fig->set_obj_id(values::PI_ID);
        $fig_id = $fig->id();
        $this->assertSame(values::PI_ID, $fig_id, $test_name);

        $test_name = 'the object id zero leaves the figure without id';
        $fig->set_obj_id(0);
        $fig_id = $fig->id();
        $this->assertSame(0, $fig_id, $test_name);
    }

}
