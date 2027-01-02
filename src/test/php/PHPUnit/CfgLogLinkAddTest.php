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

final class CfgLogLinkAddTest extends TestCase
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

    public function test_log_link_add_sandbox(): void
    {
        $test_name = 'a word is no link, so logging it as added link is an internal error';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->log_link_add($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'the empty link log of a word is for the user of the word, so the caller can go on';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $log = $wrd->log_link_add($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);
    }

    public function test_log_link_add_sandbox_multi(): void
    {
        $test_name = 'a value is no link, so logging it as added link is an internal error';
        $msg = new user_message();
        $val = $this->value_pi();
        $val->log_link_add($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'the empty link log of a value is for the user of the value, so the caller can go on';
        $val = $this->value_pi();
        $log = $val->log_link_add($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);
    }

    /**
     * @return value the pi value, whose id is the id of its group
     */
    private function value_pi(): value
    {
        return new value($this->usr, null, new group($this->usr, values::PI_ID));
    }

}
