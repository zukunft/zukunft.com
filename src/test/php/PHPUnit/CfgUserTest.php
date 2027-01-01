<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;

final class CfgUserTest extends TestCase
{

    // the system object of the request, which a test replaces by one with preloaded types
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    public function test_status_name(): void
    {
        $test_name = 'the status of a user is named by the preloaded status list';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->usr_sta->load_dummy();
        $usr = new user(users::SYSTEM_TEST_NAME);
        $usr->status_id = user_statuum::READ_ONLY_ID;
        $sta_name = $usr->status_name();
        $this->assertSame(user_statuum::READ_ONLY_NAME, $sta_name, $test_name);

        $test_name = 'a user without status has no status name';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $sta_name = $usr->status_name();
        $this->assertNull($sta_name, $test_name);
    }

    public function test_key_field_and_unique_value(): void
    {
        $test_name = 'the name is the key of a named user';
        $usr = new user(users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $key_fld = $usr->key_field();
        $key = $usr->unique_value();
        $this->assertSame(user::KEY_NAME, $key_fld, $test_name);
        $this->assertSame(users::SYSTEM_TEST_NAME, $key, $test_name);

        $test_name = 'the email is the key of a user without name';
        $usr = new user('', users::SYSTEM_TEST_EMAIL);
        $key = $usr->unique_value();
        $this->assertSame(users::SYSTEM_TEST_EMAIL, $key, $test_name);

        $test_name = 'the ip address is the key of a user without name and email';
        $usr = new user();
        $usr->ip_addr = users::TEST_IP;
        $key_fld = $usr->key_field();
        $key = $usr->unique_value();
        $this->assertSame(user::KEY_IP, $key_fld, $test_name);
        $this->assertSame(users::TEST_IP, $key, $test_name);

        $test_name = 'the id is the key of a user without name, email and ip address';
        $usr = new user();
        $usr->id = users::SYSTEM_TEST_ID;
        $id_txt = strval(users::SYSTEM_TEST_ID);
        $key_fld = $usr->key_field();
        $key = $usr->unique_value();
        $this->assertSame(user::KEY_ID, $key_fld, $test_name);
        $this->assertSame($id_txt, $key, $test_name);
    }

    public function test_name_or_null(): void
    {
        $test_name = 'the name of a named user';
        $usr = new user(users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $name = $usr->name_or_null();
        $this->assertSame(users::SYSTEM_TEST_NAME, $name, $test_name);

        $test_name = 'the email is the name of a user without name';
        $usr = new user('', users::SYSTEM_TEST_EMAIL);
        $name = $usr->name_or_null();
        $this->assertSame(users::SYSTEM_TEST_EMAIL, $name, $test_name);

        $test_name = 'a user without name and email has no name';
        $usr = new user();
        $name = $usr->name_or_null();
        $this->assertNull($name, $test_name);
    }

    public function test_set_excluded(): void
    {
        $test_name = 'a user excluded in the database is excluded';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $usr->set_excluded(true);
        $excluded = $usr->excluded;
        $this->assertTrue($excluded, $test_name);

        $test_name = 'a user without excluded value in the database is not excluded';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $usr->set_excluded(null);
        $excluded = $usr->excluded;
        $this->assertFalse($excluded, $test_name);
    }

    public function test_log_name_field(): void
    {
        $test_name = 'the name field names a named user in the log';
        $usr = new user(users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $fld_name = $usr->log_name_field();
        $this->assertSame(user_db::FLD_NAME, $fld_name, $test_name);

        $test_name = 'the email field names a user without name in the log';
        $usr = new user('', users::SYSTEM_TEST_EMAIL);
        $fld_name = $usr->log_name_field();
        $this->assertSame(user_db::FLD_EMAIL, $fld_name, $test_name);

        $test_name = 'the ip field names a user without name and email in the log';
        $usr = new user();
        $usr->ip_addr = users::TEST_IP;
        $fld_name = $usr->log_name_field();
        $this->assertSame(user_db::FLD_IP_ADDR, $fld_name, $test_name);

        $test_name = 'the id field names a user without name, email and ip address in the log';
        $usr = new user();
        $fld_name = $usr->log_name_field();
        $this->assertSame(user_db::FLD_ID, $fld_name, $test_name);
    }

    public function test_can_set_type_id(): void
    {
        $test_name = 'the system user can set the type';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->usr_pro->load_dummy();
        $usr = new user(users::SYSTEM_NAME);
        $usr->profile_id = user_profiles::SYSTEM_ID;
        $can_set = $usr->can_set_type_id();
        $this->assertTrue($can_set, $test_name);

        $test_name = 'a user with the default profile cannot set the type';
        $usr = new user(users::SYSTEM_TEST_NORMAL_NAME);
        $can_set = $usr->can_set_type_id();
        $this->assertFalse($can_set, $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a user with an ip address can be written';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $usr->ip_addr = users::TEST_IP;
        $msg = new user_message();
        $is_ready = $usr->db_ready($msg);
        $this->assertTrue($is_ready, $test_name);
        $msg->reset();

        $test_name = 'a user without ip address is reported';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $msg = new user_message();
        $is_ready = $usr->db_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::USER_IP_ADDR_MISSING, $err_id, $test_name);
        $msg->reset();
    }

}
