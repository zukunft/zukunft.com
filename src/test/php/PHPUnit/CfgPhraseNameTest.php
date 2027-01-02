<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * phrase_name of the backend reference
 */
final class CfgPhraseNameTest extends TestCase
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

    public function test_phrase_name_ref(): void
    {
        $test_name = 'the phrase name of a reference is the name of the referenced phrase';
        $ref = new ref($this->usr);
        $ref->set_phrase(CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH)->phrase());
        $phr_name = $ref->phrase_name();
        $this->assertSame(words::MATH, $phr_name, $test_name);

        $test_name = 'a new reference has no phrase name';
        $ref = new ref($this->usr);
        $phr_name = $ref->phrase_name();
        $this->assertNull($phr_name, $test_name);
    }

}
