<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the value_base functions are tested with a value, which inherits them, because value_base is abstract
 */
final class CfgValueBaseTest extends TestCase
{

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

    /**
     * with the test case as test object, so that the value is imported without database
     */
    public function test_import_phrase_value(): void
    {
        $test_name = 'a number is imported with the group of its phrase';
        $val = new value($this->usr);
        $imp_msg = $val->import_phrase_value(word_names::PI, values::PI_SHORT, $this);
        $is_ok = $imp_msg->is_ok();
        $grp = $val->grp();
        $phr_names = $grp->phrase_list()->names();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a number without phrase name is reported';
        $val = new value($this->usr);
        $imp_msg = $val->import_phrase_value('', values::PI_SHORT, $this);
        $is_ok = $imp_msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

}
