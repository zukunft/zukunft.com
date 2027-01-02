<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\helper\api_status;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class ApiStatusTest extends TestCase
{

    // a status header value that does not ask for the status lines
    private const string STATUS_NOT_REQUESTED = '0';
    // the step of a status line, which is a system time type
    // TODO: replace literal with system_time_type::DB_READ, which cannot be loaded without the db classes
    private const string STEP = 'db_read';
    // the microtime of the start of the request
    private const float START = 100.0;
    // the seconds after which a status line is sent
    private const int AFTER_SEC = 2;
    // the seconds of a time within the delay
    private const float WITHIN_SEC = 1.5;
    // the line end of a status line, so that the client can read each status line at once
    private const string LINE_END = "\n";

    public function test_requested_positive_and_negative(): void
    {
        $test_name = 'the status is requested by the status key';
        $this->assertTrue(api_status::requested([api::STATUS_SERVER_KEY => api::STATUS_REQUESTED]), $test_name);

        $test_name = 'the status is not requested by a zero status key';
        $this->assertFalse(api_status::requested([api::STATUS_SERVER_KEY => self::STATUS_NOT_REQUESTED]), $test_name);

        $test_name = 'the status is not requested without the status key';
        $this->assertFalse(api_status::requested([]), $test_name);
    }

    public function test_line_throttling_and_json_format(): void
    {
        $test_name = 'no status line before the delay has passed';
        $sts = new api_status(self::START, self::AFTER_SEC);
        $this->assertSame('', $sts->line(self::STEP, self::START + self::WITHIN_SEC), $test_name);

        $test_name = 'a status line in json format after the delay';
        $line = $sts->line(self::STEP, self::START + self::AFTER_SEC);
        $this->assertStringEndsWith(self::LINE_END, $line, $test_name);
        $decoded = json_decode(trim($line), true);
        $this->assertSame(self::STEP, $decoded[json_fields::API_STATUS][json_fields::API_STATUS_STEP], $test_name);
        $this->assertSame(self::AFTER_SEC, $decoded[json_fields::API_STATUS][json_fields::API_STATUS_SEC], $test_name);

        // throttled again until another delay has passed since the last status line
        $test_name = 'no status line again until the delay has passed again';
        $this->assertSame('', $sts->line(self::STEP, self::START + self::AFTER_SEC + self::WITHIN_SEC), $test_name);
    }

    public function test_disabled_when_after_sec_is_zero(): void
    {
        $test_name = 'no status line if the delay is zero';
        $sts = new api_status(self::START, 0.0);
        $this->assertSame('', $sts->line(self::STEP, self::START + self::AFTER_SEC), $test_name);
    }

}
