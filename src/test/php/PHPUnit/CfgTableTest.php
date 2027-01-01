<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;

/**
 * table of the backend change log, the name of the changed table
 */
final class CfgTableTest extends TestCase
{
    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_table_change_log(): void
    {
        $test_name = 'the table of a change of a user is the name of the user table';
        $msg = new user_message($this->usr);
        $cng = new change_log($this->usr);
        $cng->set_table(change_tables::USER, $msg);
        $tbl_name = $cng->table();
        $this->assertSame(change_tables::USER_NAME, $tbl_name, $test_name);

        $test_name = 'a change without table has no table name';
        $cng = new change_log($this->usr);
        $tbl_name = $cng->table();
        $this->assertSame('', $tbl_name, $test_name);
    }

}
