<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_link_wikipedia;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgRefLinkWikipediaTest extends TestCase
{
    private mixed $sys_keep = null;
    private mixed $cfg_keep = null;

    protected function setUp(): void
    {
        global $sys;
        global $cfg;
        $this->sys_keep = $sys ?? null;
        $this->cfg_keep = $cfg ?? null;
        CfgSandboxFixture::set_system_cache();
        // a config without the permission, so that a user without login cannot change data
        $cfg = new config_numbers(new user());
    }

    protected function tearDown(): void
    {
        global $sys;
        global $cfg;
        $sys = $this->sys_keep;
        $cfg = $this->cfg_keep;
    }

    // the refresh for a user who may change data loads the references, which needs the database
    public function test_refresh_from_url(): void
    {
        $test_name = 'the data user without login is refused, even if the session user may change data';
        $msg = new user_message(CfgSandboxFixture::user());
        $wrd = CfgSandboxFixture::word(CfgSandboxFixture::user_ip_only(), word_names::MATH_ID, word_names::MATH);
        new ref_link_wikipedia()->refresh_from_url($wrd, [url_var::REFRESH => url_var::REFRESH_WIKIPEDIA], $msg);
        $msg_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::CHANGE_BLOCKED_FOR_IP_USER, $msg_id, $test_name);
        $msg->reset();

        $test_name = 'without the refresh request nobody is refused';
        new ref_link_wikipedia()->refresh_from_url($wrd, [], $msg);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

}
