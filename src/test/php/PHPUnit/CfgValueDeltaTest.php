<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\const\values;

final class CfgValueDeltaTest extends TestCase
{
    // the format of values::TIME to compare the time of the delta with the const
    private const string TIME_FORMAT = 'Y-m-d H:i:s T';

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

    public function test_value_geo_delta(): void
    {
        $test_name = 'a geolocation that the standard does not have is in the user delta';
        $val = new value_geo(CfgSandboxFixture::user(), values::GEO);
        $delta = $val->delta($val->clone_reset(true), $val->clone_reset(true));
        $geo = $delta->get_value();
        $this->assertSame(values::GEO, $geo, $test_name);

        $test_name = 'a geolocation like the standard is not in the user delta';
        $std_val = clone $val;
        $delta = $val->delta($std_val, $val->clone_reset(true));
        $geo = $delta->get_value();
        $this->assertNull($geo, $test_name);
    }

    public function test_value_text_delta(): void
    {
        $test_name = 'a text that the standard does not have is in the user delta';
        $val = new value_text(CfgSandboxFixture::user(), values::DB_TEXT);
        $delta = $val->delta($val->clone_reset(true), $val->clone_reset(true));
        $txt = $delta->get_value();
        $this->assertSame(values::DB_TEXT, $txt, $test_name);

        $test_name = 'a text like the standard is not in the user delta';
        $std_val = clone $val;
        $delta = $val->delta($std_val, $val->clone_reset(true));
        $txt = $delta->get_value();
        $this->assertNull($txt, $test_name);
    }

    public function test_value_time_delta(): void
    {
        $test_name = 'a time that the standard does not have is in the user delta';
        $val = new value_time(CfgSandboxFixture::user(), new DateTime(values::TIME));
        $delta = $val->delta($val->clone_reset(true), $val->clone_reset(true));
        $time = $delta->get_value();
        $time_txt = $time->format(self::TIME_FORMAT);
        $this->assertSame(values::TIME, $time_txt, $test_name);

        // the clone keeps the same DateTime object as the time of the standard
        $test_name = 'a time like the standard is not in the user delta';
        $std_val = clone $val;
        $delta = $val->delta($std_val, $val->clone_reset(true));
        $time = $delta->get_value();
        $this->assertNull($time, $test_name);
    }

}
