<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum_list;

final class CfgUserLogSumListTest extends TestCase
{
    // a fixed unix time of the request, so that the start of the period does not depend on the clock
    private const int NOW = 1800000000;
    // the number of last days whose sessions are summed
    private const int DAYS = 7;

    public function test_since(): void
    {
        $test_name = 'the period starts the given days before the request';
        $since = user_log_sum_list::since(self::NOW, self::DAYS)->getTimestamp();
        $expected = self::NOW - self::DAYS * user_log_sum_list::SECONDS_PER_DAY;
        $this->assertSame($expected, $since, $test_name);

        $test_name = 'a period without days starts with the request';
        $since = user_log_sum_list::since(self::NOW, 0)->getTimestamp();
        $this->assertSame(self::NOW, $since, $test_name);
    }

}
