<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;

final class CfgLogObjectTest extends TestCase
{
    // the user id of a user that is not yet saved
    private const int USER_ID_NONE = 0;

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

    public function test_log_object_sandbox(): void
    {
        $test_name = 'the change of a word is logged for the user of the word';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $log = $wrd->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);

        $test_name = 'the change of a word of an unsaved user is logged without user';
        $wrd = CfgSandboxFixture::word(new user(), words::MATH_ID, words::MATH);
        $log = $wrd->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(self::USER_ID_NONE, $log_usr_id, $test_name);
    }

    public function test_log_object_sandbox_link(): void
    {
        $test_name = 'the change of a view relation is logged for the user of the relation';
        $msg = new user_message();
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $log = $mrl->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);

        $test_name = 'the change of a view relation of an unsaved user is logged without user';
        $mrl = CfgSandboxFixture::view_relation(new user());
        $log = $mrl->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(self::USER_ID_NONE, $log_usr_id, $test_name);
    }

    public function test_log_object_sandbox_multi(): void
    {
        $test_name = 'a value of up to four phrases is logged in the prime value log';
        $msg = new user_message();
        $val = new value($this->usr, null, $this->group_prime());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_prime::class, $log_class, $test_name);

        $test_name = 'a value of more phrases is not logged in the prime value log';
        $val = new value($this->usr, null, $this->group_norm());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_norm::class, $log_class, $test_name);
    }

    public function test_log_object_user(): void
    {
        $test_name = 'the change of a user is logged for the user';
        $msg = new user_message();
        $log = $this->usr->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);

        $test_name = 'the change of an unsaved user is logged without user';
        $usr = new user();
        $log = $usr->log_object($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(self::USER_ID_NONE, $log_usr_id, $test_name);
    }

    public function test_log_object_value_geo(): void
    {
        $test_name = 'a geo value of up to four phrases is logged in the prime geo value log';
        $msg = new user_message();
        $val = new value_geo($this->usr, null, $this->group_prime());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_geo_prime::class, $log_class, $test_name);

        $test_name = 'a geo value of more phrases is not logged in the prime geo value log';
        $val = new value_geo($this->usr, null, $this->group_norm());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_geo_norm::class, $log_class, $test_name);
    }

    public function test_log_object_value_text(): void
    {
        $test_name = 'a text value of up to four phrases is logged in the prime text value log';
        $msg = new user_message();
        $val = new value_text($this->usr, null, $this->group_prime());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_text_prime::class, $log_class, $test_name);

        $test_name = 'a text value of more phrases is not logged in the prime text value log';
        $val = new value_text($this->usr, null, $this->group_norm());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_text_norm::class, $log_class, $test_name);
    }

    public function test_log_object_value_time(): void
    {
        $test_name = 'a time value of up to four phrases is logged in the prime time value log';
        $msg = new user_message();
        $val = new value_time($this->usr, null, $this->group_prime());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_time_prime::class, $log_class, $test_name);

        $test_name = 'a time value of more phrases is not logged in the prime time value log';
        $val = new value_time($this->usr, null, $this->group_norm());
        $log = $val->log_object($msg);
        $log_class = $log::class;
        $this->assertSame(change_values_time_norm::class, $log_class, $test_name);
    }

    /**
     * @return group the group of the pi value with one triple, which uses the prime tables
     */
    private function group_prime(): group
    {
        return new group($this->usr, values::PI_ID);
    }

    /**
     * @return group the group of five words, which uses the norm tables
     */
    private function group_norm(): group
    {
        return new group($this->usr, groups::CH_2019_MIO);
    }

}
