<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebUserLogSumTest extends TestCase
{
    // the server time of a user who has used the fallback limits of the request and of the update time
    private const int SERVER_TIME_AT_LIMITS = def::FALLBACK_USER_LOG_MAX_REQUEST_MS
        + def::FALLBACK_USER_LOG_MAX_UPDATE_MS;
    // a username with html, which the table shows as text
    private const string NAME_HTML = '<b>' . users::SYSTEM_TEST_NAME . '</b>';
    // the start of a data cell, which only the row of a user has
    private const string TD_TAG = '<' . html_base::TD;
    // the head of the username column as the translator of this test shows it
    private const string HEAD_USER_NAME = msg_id::ADMIN_HEAD_USER_NAME->value;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without a frontend config the fallback limits are used
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_display(): void
    {
        $test_name = 'the row of a user shows the name of the user';
        $usr_log_sum = $this->sum(users::SYSTEM_TEST_NAME, 0);
        $row_html = $usr_log_sum->display();
        $this->assertStringContainsString(users::SYSTEM_TEST_NAME, $row_html, $test_name);

        $test_name = 'a username with html is shown as text';
        $usr_log_sum = $this->sum(self::NAME_HTML, 0);
        $row_html = $usr_log_sum->display();
        $this->assertStringNotContainsString(self::NAME_HTML, $row_html, $test_name);
    }

    public function test_header(): void
    {
        $test_name = 'the header names the column of the username';
        $this->set_id_translator();
        $usr_log_sum = new user_log_sum();
        $head_html = $usr_log_sum->header();
        $this->assertStringContainsString(self::HEAD_USER_NAME, $head_html, $test_name);

        $test_name = 'the header has no data cell';
        $head_html = $usr_log_sum->header();
        $this->assertStringNotContainsString(self::TD_TAG, $head_html, $test_name);
    }

    public function test_list_display(): void
    {
        $test_name = 'the table shows the row of each user';
        $this->set_id_translator();
        $usr_log_sum_lst = $this->busy_and_quiet();
        $tbl_html = $usr_log_sum_lst->display();
        $this->assertStringContainsString(users::SYSTEM_TEST_ADMIN_NAME, $tbl_html, $test_name);

        $test_name = 'the table of a list without users has only the header';
        $usr_log_sum_lst = new user_log_sum_list();
        $tbl_html = $usr_log_sum_lst->display();
        $this->assertStringNotContainsString(self::TD_TAG, $tbl_html, $test_name);
    }

    public function test_server_time(): void
    {
        $test_name = 'the server time is the time of the requests and of the updates';
        $usr_log_sum = new user_log_sum();
        $usr_log_sum->request_ms = def::FALLBACK_USER_LOG_MAX_REQUEST_MS;
        $usr_log_sum->update_ms = def::FALLBACK_USER_LOG_MAX_UPDATE_MS;
        $ms = $usr_log_sum->server_time();
        $this->assertSame(self::SERVER_TIME_AT_LIMITS, $ms, $test_name);

        $test_name = 'a user without requests has no server time';
        $usr_log_sum = new user_log_sum();
        $ms = $usr_log_sum->server_time();
        $this->assertSame(0, $ms, $test_name);
    }

    public function test_is_critical(): void
    {
        $test_name = 'a user who has reached the update limit is critical';
        $msg = new user_message();
        $limits = user_log_sum_list::critical_limits($msg);
        $usr_log_sum = new user_log_sum();
        $usr_log_sum->updates = def::FALLBACK_USER_LOG_MAX_UPDATES;
        $is_critical = $usr_log_sum->is_critical($limits);
        $this->assertTrue($is_critical, $test_name);

        $test_name = 'a user without requests is not critical';
        $usr_log_sum = new user_log_sum();
        $is_critical = $usr_log_sum->is_critical($limits);
        $this->assertFalse($is_critical, $test_name);
    }

    public function test_most_first(): void
    {
        $test_name = 'the user with the most server time is first';
        $usr_log_sum_lst = new user_log_sum_list();
        $usr_log_sum_lst->add($this->sum(users::SYSTEM_TEST_NAME, def::FALLBACK_USER_LOG_MAX_UPDATE_MS));
        $usr_log_sum_lst->add($this->sum(users::SYSTEM_TEST_ADMIN_NAME, def::FALLBACK_USER_LOG_MAX_REQUEST_MS));
        $sum_lst = new user_log_sum_list();
        $sum_lst->add($this->sum(users::SYSTEM_TEST_ADMIN_NAME, def::FALLBACK_USER_LOG_MAX_REQUEST_MS));
        $sum_lst->add($this->sum(users::SYSTEM_TEST_NAME, def::FALLBACK_USER_LOG_MAX_UPDATE_MS));
        $sorted = $usr_log_sum_lst->most_first();
        $this->assertEquals($sum_lst, $sorted, $test_name);

        $test_name = 'a list without users stays empty';
        $sorted = new user_log_sum_list()->most_first();
        $is_empty = $sorted->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_critical(): void
    {
        $test_name = 'the user who has reached the request time limit is critical';
        $msg = new user_message();
        $limits = user_log_sum_list::critical_limits($msg);
        $usr_log_sum_lst = $this->busy_and_quiet();
        $sum_lst = new user_log_sum_list();
        $sum_lst->add($this->sum(users::SYSTEM_TEST_ADMIN_NAME, def::FALLBACK_USER_LOG_MAX_REQUEST_MS));
        $flt_lst = $usr_log_sum_lst->critical(true, $limits);
        $this->assertEquals($sum_lst, $flt_lst, $test_name);

        $test_name = 'the user below all limits is not critical';
        $sum_lst = new user_log_sum_list();
        $sum_lst->add($this->sum(users::SYSTEM_TEST_NAME, 0));
        $flt_lst = $usr_log_sum_lst->critical(false, $limits);
        $this->assertEquals($sum_lst, $flt_lst, $test_name);
    }

    /**
     * @return user_log_sum_list a user without requests followed by a user at the request time limit
     */
    private function busy_and_quiet(): user_log_sum_list
    {
        $usr_log_sum_lst = new user_log_sum_list();
        $usr_log_sum_lst->add($this->sum(users::SYSTEM_TEST_NAME, 0));
        $usr_log_sum_lst->add($this->sum(users::SYSTEM_TEST_ADMIN_NAME, def::FALLBACK_USER_LOG_MAX_REQUEST_MS));
        return $usr_log_sum_lst;
    }

    /**
     * @param string $name the name of the user
     * @param int $request_ms the milliseconds of all api requests of the user
     * @return user_log_sum the summed sessions of the user as the api sends them
     */
    private function sum(string $name, int $request_ms): user_log_sum
    {
        $usr_log_sum = new user_log_sum();
        $usr_log_sum->user_name = $name;
        $usr_log_sum->request_ms = $request_ms;
        return $usr_log_sum;
    }

    /**
     * a translator that shows the message id, so that no header depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
