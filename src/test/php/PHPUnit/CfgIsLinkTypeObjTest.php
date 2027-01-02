<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_predicated_link;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;

/**
 * is_link_type_obj of each backend class that declares it, tested on a child that does not overwrite it again
 * the first block of the sandbox and the link class is in CfgSandboxLinkTest
 */
final class CfgIsLinkTypeObjTest extends TestCase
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

    public function test_is_link_type_obj_sandbox(): void
    {
        $test_name = 'a source has no link type';
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $is_typed = $src->is_link_type_obj();
        $this->assertFalse($is_typed, $test_name);
    }

    public function test_is_link_type_obj_sandbox_link(): void
    {
        $test_name = 'a triple links two phrases with a verb as link type';
        $trp = CfgSandboxFixture::triple($this->usr);
        $is_typed = $trp->is_link_type_obj();
        $this->assertTrue($is_typed, $test_name);
    }

    public function test_is_link_type_obj_sandbox_predicated_link(): void
    {
        $test_name = 'a predicated link uses a link type';
        $lnk = $this->predicated_link();
        $is_typed = $lnk->is_link_type_obj();
        $this->assertTrue($is_typed, $test_name);

        $test_name = 'a predicated link uses a link type also before its objects are set';
        $lnk = $this->plain_predicated_link();
        $is_typed = $lnk->is_link_type_obj();
        $this->assertTrue($is_typed, $test_name);
    }

    /**
     * @return sandbox_predicated_link the predicated link base object from the word view to the table view
     */
    private function predicated_link(): sandbox_predicated_link
    {
        $lnk = $this->plain_predicated_link();
        $lnk->set_fob(CfgSandboxFixture::view($this->usr, views::WORD_ID, views::WORD_NAME));
        $lnk->set_tob(CfgSandboxFixture::view($this->usr, views::TABLE_ID, views::TABLE_NAME));
        return $lnk;
    }

    /**
     * @return sandbox_predicated_link the predicated link base object without linked objects
     */
    private function plain_predicated_link(): sandbox_predicated_link
    {
        return new sandbox_predicated_link($this->usr);
    }

}
