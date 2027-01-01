<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the phrase type flags of the backend classes that the tests of their class do not cover yet
 * the flags of word and triple are tested in CfgWordTest and CfgTripleTest
 */
final class CfgPhraseTypeFlagTest extends TestCase
{

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_is_measure_of_phrase(): void
    {
        $test_name = 'a phrase of a measure word is a measure';
        $msg = new user_message(new user());
        $phr = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE)->phrase();
        $is_measure = $phr->is_measure($msg);
        $this->assertTrue($is_measure, $test_name);

        $test_name = 'a phrase of a word without type is no measure';
        $phr = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH)->phrase();
        $is_measure = $phr->is_measure($msg);
        $this->assertFalse($is_measure, $test_name);
    }

}
