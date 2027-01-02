<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;

final class CfgIpRangeListTest extends TestCase
{

    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->mtr_keep = $mtr ?? null;
        // the message of a blocked address is translated
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->mtr_keep;
    }

    public function test_includes(): void
    {
        $test_name = 'a blocked address is reported with the reason of the range';
        $ip_lst = $this->blocked_list();
        $ip_msg = $ip_lst->includes(ip_ranges::TEST_START);
        $msg_txt = $ip_msg->all_message_text();
        $this->assertStringContainsString(ip_ranges::TEST_REASON, $msg_txt, $test_name);

        $test_name = 'an address outside the blocked ranges is not reported';
        $ip_lst = $this->blocked_list();
        $ip_msg = $ip_lst->includes(ip_ranges::TEST_IMPORT);
        $is_ok = $ip_msg->is_ok();
        $this->assertTrue($is_ok, $test_name);
    }

    /**
     * @return ip_range_list the list with the blocked test range and its reason
     */
    private function blocked_list(): ip_range_list
    {
        $ip_range = new ip_range();
        $ip_range->from = ip_ranges::TEST_START;
        $ip_range->to = ip_ranges::TEST_END;
        $ip_range->reason = ip_ranges::TEST_REASON;
        $ip_lst = new ip_range_list();
        $ip_lst->add($ip_range, new user_message(new user())); // not reported: the first range is no double
        return $ip_lst;
    }

}
