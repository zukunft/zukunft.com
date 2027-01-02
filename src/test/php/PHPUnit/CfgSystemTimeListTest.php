<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSystemTimeListTest extends TestCase
{
    // the config.yaml names of the seconds above which an api answer names the time of each step
    private const array ANSWER_NAMES = [triples::RESPONSE_TIME, words::API, words::FRONTEND, words::BEHAVIOUR];
    // the config.yaml names of the seconds above which a request is written to the system times
    private const array LOG_NAMES = [triples::RESPONSE_TIME, words::LOG, words::FRONTEND, words::BEHAVIOUR];
    // seconds of the config that differ from the fallback
    private const float ANSWER_SEC = 2.5;
    // the seconds that the database has needed for a statement
    private const float SQL_SEC = 0.7;
    // the number of rows of a long loop
    private const int ROW_TOTAL = 5000;
    // the status of a step that names the data of the read and the status that names the position of the loop
    private const string STATUS_READ = system_time_list::READ_NAME_START . word_names::PI
        . system_time_list::READ_NAME_END . system_time_list::STATUS_STEP_START
        . system_time_type::DB_MAP . system_time_list::STATUS_STEP_END;
    private const string STATUS_ROWS = 1 . system_time_list::STATUS_ROWS_OF . self::ROW_TOTAL
        . system_time_list::STATUS_STEP_START . system_time_type::DB_MAP . system_time_list::STATUS_STEP_END;

    private mixed $cfg_keep = null;

    protected function setUp(): void
    {
        global $cfg;
        $this->cfg_keep = $cfg ?? null;
    }

    protected function tearDown(): void
    {
        global $cfg;
        $cfg = $this->cfg_keep;
    }

    public function test_answer_limit(): void
    {
        $test_name = 'an api answer names its steps from the configured seconds on';
        global $cfg;
        $cfg = $this->config(self::ANSWER_NAMES, self::ANSWER_SEC);
        $limit = system_time_list::answer_limit();
        $this->assertSame(self::ANSWER_SEC, $limit, $test_name);

        $test_name = 'without config the seconds of the fallback are used';
        $cfg = null;
        $limit = system_time_list::answer_limit();
        $this->assertSame(def::FALLBACK_RESPONSE_TIME_API, $limit, $test_name);
    }

    public function test_log_limit(): void
    {
        $test_name = 'a request is written to the system times from the configured seconds on';
        global $cfg;
        $cfg = $this->config(self::LOG_NAMES, self::ANSWER_SEC);
        $limit = system_time_list::log_limit();
        $this->assertSame(self::ANSWER_SEC, $limit, $test_name);

        $test_name = 'without config the log limit is the seconds of the fallback';
        $cfg = null;
        $limit = system_time_list::log_limit();
        $this->assertSame(def_shared::FALLBACK_RESPONSE_TIME_LOG, $limit, $test_name);
    }

    public function test_reset_sql(): void
    {
        $test_name = 'a statement after the reset is named by the report';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->reset_sql();
        $sys_tim_lst->add_sql(user_log::QUERY_OPEN, self::SQL_SEC);
        $report = $sys_tim_lst->sql_report();
        $this->assertStringContainsString(user_log::QUERY_OPEN, $report, $test_name);

        $test_name = 'a statement before the reset is not named by the report';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add_sql(user_log::QUERY_OPEN, self::SQL_SEC);
        $sys_tim_lst->reset_sql();
        $report = $sys_tim_lst->sql_report();
        $this->assertStringNotContainsString(user_log::QUERY_OPEN, $report, $test_name);
    }

    public function test_end_read(): void
    {
        $test_name = 'the data of a read that has ended is not named by the next step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->start_read([word_names::PI]);
        $sys_tim_lst->end_read();
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $this->assertSame(system_time_type::DB_MAP, $status, $test_name);

        $test_name = 'the data of a read that has not ended is named by the next step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->start_read([word_names::PI]);
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $this->assertSame(self::STATUS_READ, $status, $test_name);
    }

    public function test_end_rows(): void
    {
        $test_name = 'the position of a loop that has ended is not named by the next step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->progress_rows(1, self::ROW_TOTAL);
        $sys_tim_lst->end_rows();
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $this->assertSame(system_time_type::DB_MAP, $status, $test_name);

        $test_name = 'the position of a loop that has not ended is named by the next step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->progress_rows(1, self::ROW_TOTAL);
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $this->assertSame(self::STATUS_ROWS, $status, $test_name);
    }

    /**
     * @param array $names the config.yaml names of the setting
     * @param float $number the value of the setting
     * @return config_numbers the config with only this setting, read from the cached config json without database
     */
    private function config(array $names, float $number): config_numbers
    {
        $phr_rows = array_map(fn(string $name) => [json_fields::NAME => $name], $names);
        $cfg = new config_numbers(new user());
        $cfg->set_cache_json([[json_fields::PHRASES => $phr_rows, json_fields::NUMBER => $number]]);
        return $cfg;
    }

}
