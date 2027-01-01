<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * is_link_obj of each backend class that declares it, tested on a child that does not overwrite it again
 * the first block of the sandbox and the link class is in CfgSandboxLinkTest
 */
final class CfgIsLinkObjTest extends TestCase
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

    public function test_is_link_obj_sandbox(): void
    {
        $test_name = 'a source links nothing';
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $is_link = $src->is_link_obj();
        $this->assertFalse($is_link, $test_name);
    }

    public function test_is_link_obj_sandbox_link(): void
    {
        $test_name = 'a view relation links two views';
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $is_link = $mrl->is_link_obj();
        $this->assertTrue($is_link, $test_name);
    }

    public function test_is_link_obj_sandbox_multi(): void
    {
        $test_name = 'a group lists phrases, but links nothing';
        $grp = CfgSandboxFixture::group($this->usr, [words::MATH_ID, word_names::PI_ID]);
        $is_link = $grp->is_link_obj();
        $this->assertFalse($is_link, $test_name);

        $test_name = 'a value links nothing';
        $val = new value($this->usr);
        $is_link = $val->is_link_obj();
        $this->assertFalse($is_link, $test_name);
    }

}
