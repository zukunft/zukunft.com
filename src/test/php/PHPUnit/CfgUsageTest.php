<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the usage and the impact of the backend classes that the tests of phrase, term and triple do not cover
 */
final class CfgUsageTest extends TestCase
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

    public function test_get_usage(): void
    {
        $test_name = 'the usage of a named object is the set usage';
        $wrd = CfgFormulaFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_usage(triple_names::SYSTEM_TEST_ADD_USAGE);
        $usage = $wrd->get_usage();
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $usage, $test_name);

        $test_name = 'the usage of a named object that has not yet been counted is null';
        $wrd = CfgFormulaFixture::word($this->usr, words::MATH_ID, words::MATH);
        $usage = $wrd->get_usage();
        $this->assertNull($usage, $test_name);
    }

    public function test_set_usage(): void
    {
        $test_name = 'a second usage of a named object replaces the first';
        $wrd = CfgFormulaFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_usage(1);
        $wrd->set_usage(triple_names::SYSTEM_TEST_ADD_USAGE);
        $usage = $wrd->get_usage();
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $usage, $test_name);

        $test_name = 'a usage of null marks a named object as not yet counted';
        $wrd->set_usage(null);
        $usage = $wrd->get_usage();
        $this->assertNull($usage, $test_name);
    }

    public function test_impact_of_value(): void
    {
        $test_name = 'the impact of a value is the impact of its phrase';
        $wrd = CfgFormulaFixture::word($this->usr, word_names::ZH_ID, word_names::ZH);
        $wrd->impact = impacts::LOW;
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd]));
        $impact = $val->impact();
        $this->assertSame(impacts::LOW, $impact, $test_name);

        $test_name = 'a value without phrases has no impact';
        $val = new value($this->usr);
        $impact = $val->impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

}
