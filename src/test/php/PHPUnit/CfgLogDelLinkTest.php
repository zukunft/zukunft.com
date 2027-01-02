<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;

final class CfgLogDelLinkTest extends TestCase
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

    public function test_log_del_link_sandbox(): void
    {
        $test_name = 'a word is no link, so logging it as deleted link is an internal error';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->log_del_link($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'the empty link log of a word is for the user of the word, so the caller can go on';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $log = $wrd->log_del_link($msg);
        $log_usr_id = $log->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $log_usr_id, $test_name);
    }

}
