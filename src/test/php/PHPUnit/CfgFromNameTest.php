<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * from_name of the sandbox and of the link, tested on a child that does not overwrite it again
 */
final class CfgFromNameTest extends TestCase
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

    public function test_from_name_sandbox(): void
    {
        $test_name = 'a word has no from object, which is logged as error';
        global $sys;
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->from_name();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the from name of a word names the class that misses the overwrite';
        $from_name = $wrd->from_name();
        $this->assertStringContainsString(word::class, $from_name, $test_name);
    }

    public function test_from_name_sandbox_link(): void
    {
        $test_name = 'the from name of a view relation is the name of the parent view';
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $from_name = $mrl->from_name();
        $this->assertSame(views::WORD_NAME, $from_name, $test_name);

        $test_name = 'a new view relation has no from name';
        $mrl = new view_relation($this->usr);
        $from_name = $mrl->from_name();
        $this->assertNull($from_name, $test_name);
    }

}
