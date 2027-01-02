<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * dsp_id_short of the value
 * the blocks of the group are in CfgGroupTest
 */
final class CfgDspIdShortTest extends TestCase
{
    // the text that marks the id fields of a value without id, which has no const
    private const string NOT_SET = 'no set';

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

    public function test_dsp_id_short_sandbox_value(): void
    {
        $test_name = 'a value of a group shows the phrase ids of the group as its id';
        $val = new value($this->usr);
        $val->set_grp(CfgSandboxFixture::group($this->usr, [words::MATH_ID, word_names::PI_ID]));
        $val->set_number(values::PI);
        $txt = $val->dsp_id_short();
        $this->assertStringNotContainsString(self::NOT_SET, $txt, $test_name);

        $test_name = 'a value without group shows that its id is not set';
        $val = new value($this->usr);
        $txt = $val->dsp_id_short();
        $this->assertStringContainsString(self::NOT_SET, $txt, $test_name);
    }

}
