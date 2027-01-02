<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;

final class CfgIpRangeTest extends TestCase
{

    public function test_includes(): void
    {
        $test_name = 'an address within the range is included';
        $ip_range = $this->test_range();
        $includes = $ip_range->includes(ip_ranges::TEST_START);
        $this->assertTrue($includes, $test_name);

        $test_name = 'an address outside the range is not included';
        $ip_range = $this->test_range();
        $includes = $ip_range->includes(ip_ranges::TEST_IMPORT);
        $this->assertFalse($includes, $test_name);
    }

    /**
     * @return ip_range the blocked test range with its reason
     */
    private function test_range(): ip_range
    {
        $ip_range = new ip_range();
        $ip_range->from = ip_ranges::TEST_START;
        $ip_range->to = ip_ranges::TEST_END;
        $ip_range->reason = ip_ranges::TEST_REASON;
        return $ip_range;
    }

}
