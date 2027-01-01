<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\system_time;
use Zukunft\ZukunftCom\main\php\web\system\system_time_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebSystemTimeListTest extends TestCase
{
    // the milliseconds of a fast and of a slow request
    private const int MS_FAST = 100;
    private const int MS_SLOW = 900;
    // the configured milliseconds from which a request is critical, which differ from the fallback
    private const int MS_LIMIT_CONFIGURED = 1500;
    // the start of a table cell, which only a request row has and not the header
    private const string CELL = '<' . html_base::TD . '>';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // a translator that shows the message id, so that no header of the table depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_slowest_first(): void
    {
        $test_name = 'the slowest request is first and the same time is sorted by the url';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add($this->request_time(api::LOGIN_SCRIPT, self::MS_FAST));
        $sys_tim_lst->add($this->request_time(api::FIND_SCRIPT, self::MS_SLOW));
        $sys_tim_lst->add($this->request_time(api::LOGIN_SCRIPT, self::MS_SLOW));
        $tim_lst = new system_time_list();
        $tim_lst->add($this->request_time(api::LOGIN_SCRIPT, self::MS_SLOW));
        $tim_lst->add($this->request_time(api::FIND_SCRIPT, self::MS_SLOW));
        $tim_lst->add($this->request_time(api::LOGIN_SCRIPT, self::MS_FAST));
        $times = $sys_tim_lst->slowest_first();
        $this->assertEquals($tim_lst, $times, $test_name);

        $test_name = 'a list without request times stays empty';
        $sys_tim_lst = new system_time_list();
        $times = $sys_tim_lst->slowest_first();
        $is_empty = $times->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_critical_limit(): void
    {
        $test_name = 'the critical limit is read from the frontend config';
        global $ui_sys;
        $cfg = new class (self::MS_LIMIT_CONFIGURED) {
            public function __construct(private readonly int $limit)
            {
            }
            public function get_by(array $names, user_message $msg, int|float|string|null $default = null): int
            {
                return $this->limit;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
        $msg = new user_message();
        $limit = system_time_list::critical_limit($msg);
        $this->assertSame(self::MS_LIMIT_CONFIGURED, $limit, $test_name);

        $test_name = 'without a frontend config the fallback limit is used';
        $ui_sys = null;
        $limit = system_time_list::critical_limit($msg);
        $this->assertSame(def::FALLBACK_RESPONSE_TIME_WARNING, $limit, $test_name);
    }

    public function test_critical(): void
    {
        $test_name = 'a request that takes the limit is critical';
        $sys_tim_lst = $this->fast_and_slow();
        $tim_lst = $this->single(api::FIND_SCRIPT, self::MS_SLOW);
        $times = $sys_tim_lst->critical(true, self::MS_SLOW);
        $this->assertEquals($tim_lst, $times, $test_name);

        $test_name = 'a request faster than the limit is not critical';
        $tim_lst = $this->single(api::LOGIN_SCRIPT, self::MS_FAST);
        $times = $sys_tim_lst->critical(false, self::MS_SLOW);
        $this->assertEquals($tim_lst, $times, $test_name);
    }

    public function test_head(): void
    {
        $test_name = 'only the first request time is kept';
        $sys_tim_lst = $this->fast_and_slow();
        $tim_lst = $this->single(api::LOGIN_SCRIPT, self::MS_FAST);
        $times = $sys_tim_lst->head(1);
        $this->assertEquals($tim_lst, $times, $test_name);

        $test_name = 'a limit of zero keeps no request time';
        $times = $sys_tim_lst->head(0);
        $is_empty = $times->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the table shows the url of each request';
        $sys_tim_lst = $this->fast_and_slow();
        $tbl = $sys_tim_lst->display();
        $this->assertStringContainsString(api::FIND_SCRIPT, $tbl, $test_name);

        $test_name = 'a table without request times has no row of a request';
        $sys_tim_lst = new system_time_list();
        $tbl = $sys_tim_lst->display();
        $this->assertStringNotContainsString(self::CELL, $tbl, $test_name);
    }

    /**
     * @return system_time_list a fast login request followed by a slow find request
     */
    private function fast_and_slow(): system_time_list
    {
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add($this->request_time(api::LOGIN_SCRIPT, self::MS_FAST));
        $sys_tim_lst->add($this->request_time(api::FIND_SCRIPT, self::MS_SLOW));
        return $sys_tim_lst;
    }

    /**
     * @param string $url the url of the only request
     * @param int $milliseconds the time that the only request has taken
     * @return system_time_list a list with only the given request time
     */
    private function single(string $url, int $milliseconds): system_time_list
    {
        $tim_lst = new system_time_list();
        $tim_lst->add($this->request_time($url, $milliseconds));
        return $tim_lst;
    }

    /**
     * @param string $url the url of the request
     * @param int $milliseconds the time that the request has taken
     * @return system_time the request time as the api sends it
     */
    private function request_time(string $url, int $milliseconds): system_time
    {
        $sys_tim = new system_time();
        $sys_tim->url = $url;
        $sys_tim->milliseconds = $milliseconds;
        return $sys_tim;
    }
}
