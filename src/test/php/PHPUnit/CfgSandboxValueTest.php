<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the sandbox_value functions are tested with a value, which inherits them
 */
final class CfgSandboxValueTest extends TestCase
{
    // the separator of the group name and the number in the short identification
    private const string NAME_SEP = ': ';
    private const string PI_PREFIX = word_names::PI . self::NAME_SEP;

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_dsp_db(): void
    {
        $test_name = 'a value is identified by the name of its group';
        $wrd = CfgFormulaFixture::word($this->usr, word_names::PI_ID, word_names::PI);
        $val = new value($this->usr);
        $val->set_number(values::PI_SHORT);
        $val->grp()->set_phrase_list(CfgFormulaFixture::phrase_list($this->usr, [$wrd]));
        $val_txt = $val->dsp_db();
        $this->assertStringStartsWith(self::PI_PREFIX, $val_txt, $test_name);

        $test_name = 'a value without phrases is identified without a group name';
        $val = new value($this->usr);
        $val->set_number(values::PI_SHORT);
        $val_txt = $val->dsp_db();
        $this->assertStringNotContainsString(self::NAME_SEP, $val_txt, $test_name);
    }

}
