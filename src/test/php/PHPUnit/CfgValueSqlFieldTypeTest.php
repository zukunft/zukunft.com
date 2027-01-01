<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the field type of the value of each value class, which a missing overwrite reports as an internal error
 */
final class CfgValueSqlFieldTypeTest extends TestCase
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

    public function test_value(): void
    {
        $test_name = 'a number is saved in a float field';
        $val = new value(CfgSandboxFixture::user());
        $fld_typ = $val->sql_field_type();
        $this->assertSame(sql_field_type::NUMERIC_FLOAT, $fld_typ, $test_name);

        $test_name = 'a number has its own field type, so no missing overwrite is reported';
        global $sys;
        $val->sql_field_type();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $err_cnt, $test_name);
    }

    public function test_result(): void
    {
        $test_name = 'a result is saved in a float field';
        $res = new result(CfgSandboxFixture::user());
        $fld_typ = $res->sql_field_type();
        $this->assertSame(sql_field_type::NUMERIC_FLOAT, $fld_typ, $test_name);

        $test_name = 'a result has its own field type, so no missing overwrite is reported';
        global $sys;
        $res->sql_field_type();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $err_cnt, $test_name);
    }

    public function test_value_geo(): void
    {
        $test_name = 'a geolocation is saved in a point field';
        $val = new value_geo(CfgSandboxFixture::user());
        $fld_typ = $val->sql_field_type();
        $this->assertSame(sql_field_type::POINT, $fld_typ, $test_name);

        $test_name = 'a geolocation has its own field type, so no missing overwrite is reported';
        global $sys;
        $val->sql_field_type();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $err_cnt, $test_name);
    }

    public function test_value_text(): void
    {
        $test_name = 'a text value is saved in a text field';
        $val = new value_text(CfgSandboxFixture::user());
        $fld_typ = $val->sql_field_type();
        $this->assertSame(sql_field_type::TEXT, $fld_typ, $test_name);

        $test_name = 'a text value has its own field type, so no missing overwrite is reported';
        global $sys;
        $val->sql_field_type();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $err_cnt, $test_name);
    }

    public function test_value_time(): void
    {
        $test_name = 'a time value is saved in a time field';
        $val = new value_time(CfgSandboxFixture::user());
        $fld_typ = $val->sql_field_type();
        $this->assertSame(sql_field_type::TIME, $fld_typ, $test_name);

        $test_name = 'a time value has its own field type, so no missing overwrite is reported';
        global $sys;
        $val->sql_field_type();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $err_cnt, $test_name);
    }

    public function test_sandbox_multi(): void
    {
        $test_name = 'a group without own field type gets the float field of the fallback';
        $usr = CfgSandboxFixture::user();
        $grp = CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]);
        $fld_typ = $grp->sql_field_type();
        $this->assertSame(sql_field_type::NUMERIC_FLOAT, $fld_typ, $test_name);

        $test_name = 'the missing overwrite of the field type is reported as an internal error';
        global $sys;
        $grp = CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]);
        $err_before = $sys->errors;
        $grp->sql_field_type();
        $err_cnt = $sys->errors - $err_before;
        $this->assertSame(1, $err_cnt, $test_name);
    }

}
