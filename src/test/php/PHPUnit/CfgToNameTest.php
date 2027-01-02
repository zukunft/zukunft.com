<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * to_name of the sandbox and of the reference, tested on a child that does not overwrite it again
 * the blocks of the link are in unit_read/formula_read_tests
 */
final class CfgToNameTest extends TestCase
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

    public function test_to_name_sandbox(): void
    {
        $test_name = 'a word has no destination object, which is logged as error';
        global $sys;
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->to_name();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the to name of a word names the class that misses the overwrite';
        $to_name = $wrd->to_name();
        $this->assertStringContainsString(word::class, $to_name, $test_name);
    }

    public function test_to_name_ref(): void
    {
        $test_name = 'the to name of a reference is its external key';
        $ref = new ref($this->usr);
        $ref->set_external_key(refs::PI_KEY);
        $to_name = $ref->to_name();
        $this->assertSame(refs::PI_KEY, $to_name, $test_name);
    }

}
