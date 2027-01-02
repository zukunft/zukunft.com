<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * only the empty id list and a failed read, because the users that have changed an object are read from the database
 */
final class CfgChangedByIdsTest extends TestCase
{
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

    public function test_changed_by_ids_sandbox(): void
    {
        $test_name = 'no word ids give no changers';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $changers = $wrd->changed_by_ids([], $msg);
        $this->assertSame([], $changers, $test_name);
    }

    public function test_changed_by_ids_sandbox_multi(): void
    {
        $test_name = 'no value ids give no changers';
        $msg = new user_message();
        $val = new value($this->usr, null, new group($this->usr, values::PI_ID));
        $changers = $val->changed_by_ids([], $msg);
        $this->assertSame([], $changers, $test_name);
    }

    public function test_read_failed(): void
    {
        global $db_con;
        $db_keep = $db_con ?? null;
        $db_con = new CfgDbFixture([false]);
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $val = new value($this->usr, null, CfgSandboxFixture::group($this->usr, [words::MATH_ID]));
        foreach ([$wrd, $val] as $obj) {
            $test_name = 'a failed read gives no changers and no standard rows of the ' . $obj::class;
            $this->assertTrue($obj->changed_by($msg)->is_empty(), $test_name);
            $this->assertSame([], $obj->changed_by_ids([$obj->id()], $msg), $test_name);
            $this->assertSame([], $obj->load_standard_rows_by_ids([$obj->id()], $msg), $test_name);
        }
        $db_con = $db_keep;
    }

}
