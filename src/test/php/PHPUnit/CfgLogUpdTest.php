<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;

final class CfgLogUpdTest extends TestCase
{
    // the change log table of the groups with up to four phrases and of their user overwrites
    private const string GROUP_TABLE = 'groups';
    private const string GROUP_USR_TABLE = change_tables::USER_PREFIX . self::GROUP_TABLE;

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_log_upd_sandbox(): void
    {
        $test_name = 'the change of the owner of a word is logged for the word table';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $wrd->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::WORD, $tbl_name, $test_name);

        $test_name = 'the change of a word of another owner is logged for the user word table';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::DEV_ID);
        $log = $wrd->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::WORD_USR, $tbl_name, $test_name);
    }

    public function test_log_upd_sandbox_multi(): void
    {
        $test_name = 'the change of the owner of a group is logged for the group table';
        $msg = new user_message();
        $grp = new group($this->usr, values::PI_ID);
        $grp->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $grp->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(self::GROUP_TABLE, $tbl_name, $test_name);

        $test_name = 'the change of a group of another owner is logged for the user group table';
        $grp = new group($this->usr, values::PI_ID);
        $grp->set_owner_id(users::DEV_ID);
        $log = $grp->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(self::GROUP_USR_TABLE, $tbl_name, $test_name);
    }

    public function test_log_upd_triple(): void
    {
        $test_name = 'the change of the owner of a triple is logged for the triple table';
        $msg = new user_message();
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $trp->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::TRIPLE, $tbl_name, $test_name);

        $test_name = 'the change of a triple of another owner is logged for the user triple table';
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_owner_id(users::DEV_ID);
        $log = $trp->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::TRIPLE_USR, $tbl_name, $test_name);
    }

    public function test_log_upd_value_base(): void
    {
        $test_name = 'the change of the owner of a value is logged for the value table';
        $msg = new user_message();
        $val = $this->value_pi();
        $val->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $val->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::VALUE, $tbl_name, $test_name);

        $test_name = 'the change of a value of another owner is logged for the user value table';
        $val = $this->value_pi();
        $val->set_owner_id(users::DEV_ID);
        $log = $val->log_upd($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::VALUE_USR, $tbl_name, $test_name);
    }

    /**
     * @return value the pi value, whose id is the id of its group
     */
    private function value_pi(): value
    {
        return new value($this->usr, null, new group($this->usr, values::PI_ID));
    }

}
