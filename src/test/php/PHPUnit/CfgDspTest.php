<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * dsp of the change and of the value
 * the positive block of the value, a time value, is in unit/value_tests
 */
final class CfgDspTest extends TestCase
{
    // the separator of the old and the new value of a changed field
    private const string UPD_SEP = '" to "';
    // the change of the name "Pi" to "mathematics" as the change text shows it
    private const string UPD_PI_TO_MATH = '"' . word_names::PI . self::UPD_SEP . words::MATH . '"';
    // the start of the text of a value of the named group of pi
    private const string GRP_PREFIX = groups::TN_READ . ': ';

    private mixed $previous_sys = null;
    // the translator, which the change sets for the text of the action
    private mixed $previous_mtr = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        global $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
        $mtr = new Translator();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $mtr;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
    }

    public function test_dsp_change(): void
    {
        $test_name = 'the text of a changed field shows the old and the new value';
        $log = new change($this->usr);
        $log->old_value = word_names::PI;
        $log->new_value = words::MATH;
        $txt = $log->dsp();
        $this->assertStringContainsString(self::UPD_PI_TO_MATH, $txt, $test_name);

        $test_name = 'the text of a removed value shows no change to an empty value';
        $log = new change($this->usr);
        $log->old_value = word_names::PI;
        $txt = $log->dsp();
        $this->assertStringNotContainsString(self::UPD_SEP, $txt, $test_name);
    }

    public function test_dsp_sandbox_value(): void
    {
        $test_name = 'the text of a value of a named group starts with the group name';
        $grp = CfgSandboxFixture::group($this->usr, [words::MATH_ID]);
        $grp->set_name(groups::TN_READ);
        $val = new value($this->usr);
        $val->set_grp($grp);
        $val->set_number(values::PI);
        $txt = $val->dsp();
        $this->assertStringStartsWith(self::GRP_PREFIX, $txt, $test_name);
    }

}
