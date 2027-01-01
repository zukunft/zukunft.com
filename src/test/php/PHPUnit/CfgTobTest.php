<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * tob of the sandbox and of the link, tested on a child that does not overwrite it again
 */
final class CfgTobTest extends TestCase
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

    public function test_tob_sandbox(): void
    {
        $test_name = 'a word has no destination object';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $to = $wrd->tob();
        $this->assertNull($to, $test_name);

        $test_name = 'a source has no destination object';
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $to = $src->tob();
        $this->assertNull($to, $test_name);
    }

    public function test_tob_sandbox_link(): void
    {
        $test_name = 'the destination of a view relation is the child view';
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $to_id = $mrl->tob()->id();
        $this->assertSame(views::TABLE_ID, $to_id, $test_name);

        $test_name = 'a new view relation has no destination view';
        $mrl = new view_relation($this->usr);
        $to = $mrl->tob();
        $this->assertNull($to, $test_name);
    }

}
