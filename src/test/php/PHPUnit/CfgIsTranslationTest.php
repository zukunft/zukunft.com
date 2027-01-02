<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;

/**
 * is_translation of the sandbox, whose negative block is in CfgTranslationTest
 */
final class CfgIsTranslationTest extends TestCase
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

    public function test_is_translation_sandbox(): void
    {
        $test_name = 'a word in another language than the default is a translation';
        $wrd = CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
        $wrd->lan_id = languages::TRANSLATE_ID;
        $is_trl = $wrd->is_translation();
        $this->assertTrue($is_trl, $test_name);
    }

}
