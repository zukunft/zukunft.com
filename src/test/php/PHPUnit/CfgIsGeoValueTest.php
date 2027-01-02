<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * is_geo_value of the multi key sandbox, tested on a group, because the value classes overwrite it
 * the blocks of the value are in CfgValueTest
 */
final class CfgIsGeoValueTest extends TestCase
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

    public function test_is_geo_value_sandbox_multi(): void
    {
        $test_name = 'a group of phrases is no geo value';
        $grp = CfgSandboxFixture::group($this->usr, [words::MATH_ID, word_names::PI_ID]);
        $is_geo = $grp->is_geo_value();
        $this->assertFalse($is_geo, $test_name);

        $test_name = 'a new group is no geo value';
        $grp = new group($this->usr);
        $is_geo = $grp->is_geo_value();
        $this->assertFalse($is_geo, $test_name);
    }

}
