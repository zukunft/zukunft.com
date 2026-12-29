<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\helper\api_status;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class ApiStatusTest extends TestCase
{

    public function test_requested_positive_and_negative(): void
    {
        $this->assertTrue(api_status::requested([api::STATUS_SERVER_KEY => api::STATUS_REQUESTED]));
        $this->assertFalse(api_status::requested([api::STATUS_SERVER_KEY => '0']));
        $this->assertFalse(api_status::requested([]));
    }

    public function test_line_throttling_and_json_format(): void
    {
        $sts = new api_status(100.0, 2.0);
        $this->assertSame('', $sts->line('db_read', 101.5));

        $line = $sts->line('db_read', 102.0);
        $this->assertStringEndsWith("\n", $line);
        $decoded = json_decode(trim($line), true);
        $this->assertSame('db_read', $decoded[json_fields::API_STATUS][json_fields::API_STATUS_STEP]);
        $this->assertSame(2, $decoded[json_fields::API_STATUS][json_fields::API_STATUS_SEC]);

        // throttled again until another 2 seconds pass
        $this->assertSame('', $sts->line('db_read', 103.0));
    }

    public function test_disabled_when_after_sec_is_zero(): void
    {
        $sts = new api_status(100.0, 0.0);
        $this->assertSame('', $sts->line('db_read', 200.0));
    }

}
