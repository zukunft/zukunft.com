<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

/**
 * a failed read of the config table is never handled like a missing row
 */
final class CfgConfigTest extends TestCase
{
    private const string NEW_VALUE = '222';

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

    public function test_get_db(): void
    {
        $test_name = 'a failed read gives no value and writes nothing';
        $msg = new user_message(user::system());
        $cfg = new config();
        $con = new CfgDbFixture([false]);
        $val = $cfg->get_db(config::VERSION_DB, $con, $msg);
        $this->assertNull($val, $test_name);
        $this->assertSame([], $con->writes, $test_name);

        $test_name = 'a missing row is written with the default value';
        $con = new CfgDbFixture([[]]);
        $val = $cfg->get_db(config::VERSION_DB, $con, $msg);
        $this->assertSame(def::FIRST_VERSION, $val, $test_name);
        $this->assertCount(1, $con->writes, $test_name);
    }

    public function test_set(): void
    {
        $test_name = 'a value is not written after a failed read';
        $msg = new user_message(user::system());
        $cfg = new config();
        $con = new CfgDbFixture([false]);
        $is_set = $cfg->set(config::AVG_CALC_TIME, self::NEW_VALUE, $con, $msg);
        $this->assertFalse($is_set, $test_name);
        $this->assertSame([], $con->writes, $test_name);

        $test_name = 'a missing row is written with the value';
        $con = new CfgDbFixture([[]]);
        $is_set = $cfg->set(config::AVG_CALC_TIME, self::NEW_VALUE, $con, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertCount(1, $con->writes, $test_name);
    }

    public function test_check_cfg(): void
    {
        $test_name = 'the expected value is not written after a failed read';
        $msg = new user_message(user::system());
        $cfg = new config();
        $con = new CfgDbFixture([false]);
        $is_set = $cfg->check_cfg(config::AVG_CALC_TIME, self::NEW_VALUE, $con, $msg);
        $this->assertFalse($is_set, $test_name);
        $this->assertSame([], $con->writes, $test_name);

        $test_name = 'a missing row is written with the default and then updated to the expected value';
        $row = $this->row(config::AVG_CALC_TIME, (string)config::AVG_CALC_TIME_SEC);
        $con = new CfgDbFixture([[], [], $row]);
        $is_set = $cfg->check_cfg(config::AVG_CALC_TIME, self::NEW_VALUE, $con, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertCount(2, $con->writes, $test_name);
    }

    public function test_check_version(): void
    {
        $test_name = 'the version is not overwritten if only its first read fails';
        $msg = new user_message(user::system());
        $pod_row = $this->row(config::SITE_NAME, POD_NAME);
        $con = new CfgDbFixture([$pod_row, false, $this->row(config::VERSION_DB, def::NEXT_VERSION)]);
        $check = new ReflectionMethod(db_check::class, 'check_version');
        $check->invoke(new db_check(), $con, $msg);
        $this->assertSame([], $con->writes, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'an empty version is set to the first version';
        $msg = new user_message(user::system());
        $con = new CfgDbFixture([$pod_row, $this->row(config::VERSION_DB, '')]);
        $check->invoke(new db_check(), $con, $msg);
        $this->assertCount(1, $con->writes, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

    /**
     * @param string $code_id the code id of the config entry
     * @param string $value the value in the database
     * @return array the database row of the config entry
     */
    private function row(string $code_id, string $value): array
    {
        return [
            config::FLD_ID => 1,
            config::FLD_NAME => null,
            fields::FLD_CODE_ID => $code_id,
            fields::FLD_VALUE => $value,
            fields::FLD_DESCRIPTION => ''
        ];
    }

}
