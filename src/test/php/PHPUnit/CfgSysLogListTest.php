<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list as sys_log_list_ui;

final class CfgSysLogListTest extends TestCase
{
    private const int PAGE_SIZE = 10;
    // the conditions of the user and the limit in a postgres statement with the user as the first parameter
    private const string OF_USER = 'user_id = $1';
    private const string NOT_OF_USER = 'user_id <> $1';
    private const string LIMIT_FIRST = 'LIMIT $1';
    private const string LIMIT_SECOND = 'LIMIT $2';

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_load_sql(): void
    {
        $test_name = 'the own log entries are selected by the user and not by the page size';
        $qp = $this->load_sql(sys_log_list::DSP_MY);
        $this->assertStringContainsString(self::OF_USER, $qp->sql, $test_name);
        $this->assertStringContainsString(self::LIMIT_SECOND, $qp->sql, $test_name);
        $this->assertEquals([users::SYSTEM_TEST_ID, self::PAGE_SIZE], $qp->par, $test_name);

        $test_name = 'the log entries of the other users exclude the user';
        $qp = $this->load_sql(sys_log_list::DSP_OTHER);
        $this->assertStringContainsString(self::NOT_OF_USER, $qp->sql, $test_name);
        $this->assertStringContainsString(self::LIMIT_SECOND, $qp->sql, $test_name);
        $this->assertEquals([users::SYSTEM_TEST_ID, self::PAGE_SIZE], $qp->par, $test_name);

        $test_name = 'all log entries are not limited to a user';
        $qp = $this->load_sql(sys_log_list::DSP_ALL);
        $this->assertStringNotContainsString(self::OF_USER, $qp->sql, $test_name);
        $this->assertStringContainsString(self::LIMIT_FIRST, $qp->sql, $test_name);
        $this->assertEquals([self::PAGE_SIZE], $qp->par, $test_name);
    }

    public function test_max_size(): void
    {
        $test_name = 'the admin dashboard gets all log entries that it requests';
        $this->assertGreaterThanOrEqual(sys_log_list_ui::ADMIN_READ_SIZE, sys_log_list::MAX_SIZE, $test_name);
    }

    /**
     * @param string $dsp_type the selection of the log entries e.g. sys_log_list::DSP_MY
     * @return sql_par the statement to load the first page for the test user
     */
    private function load_sql(string $dsp_type): sql_par
    {
        $log_lst = new sys_log_list();
        $log_lst->set_user(CfgSandboxFixture::user());
        $log_lst->dsp_type = $dsp_type;
        $log_lst->size = self::PAGE_SIZE;
        return $log_lst->load_sql(new sql_db());
    }

}
