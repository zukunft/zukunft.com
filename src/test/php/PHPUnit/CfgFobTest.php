<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * fob of the sandbox and of the link, tested on a child that does not overwrite it again
 * the positive block of the link is in CfgObjectUserTest
 */
final class CfgFobTest extends TestCase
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

    public function test_fob_sandbox(): void
    {
        $test_name = 'a word has no from object';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $from = $wrd->fob();
        $this->assertNull($from, $test_name);

        $test_name = 'a source has no from object';
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $from = $src->fob();
        $this->assertNull($from, $test_name);
    }

    public function test_fob_sandbox_link(): void
    {
        $test_name = 'a new view relation has no from view';
        $mrl = new view_relation($this->usr);
        $from = $mrl->fob();
        $this->assertNull($from, $test_name);
    }

}
