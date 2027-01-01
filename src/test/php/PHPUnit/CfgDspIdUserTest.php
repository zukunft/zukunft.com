<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;

final class CfgDspIdUserTest extends TestCase
{
    // a debug level below the one that shows the user in the debug text
    private const int DEBUG_BELOW_USER = def::DEBUG_SHOW_USER - 1;
    // the debug level of a request without debug, which shows the user
    private const int DEBUG_NONE = 0;

    private mixed $sys_keep = null;
    private mixed $debug_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        global $debug;
        $this->sys_keep = $sys ?? null;
        $this->debug_keep = $debug ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $debug;
        $sys = $this->sys_keep;
        $debug = $this->debug_keep;
    }

    public function test_dsp_id_user_db_object_multi_user(): void
    {
        $test_name = 'without debug the value names its user';
        global $debug;
        $val = new value($this->usr);
        $debug = self::DEBUG_NONE;
        $usr_txt = $val->dsp_id_user();
        $this->assertStringContainsString(users::SYSTEM_TEST_NAME, $usr_txt, $test_name);

        $test_name = 'a debug level below the user level hides the user of the value';
        $val = new value($this->usr);
        $debug = self::DEBUG_BELOW_USER;
        $usr_txt = $val->dsp_id_user();
        $this->assertSame('', $usr_txt, $test_name);
    }

    public function test_dsp_id_user_db_object_seq_id_user(): void
    {
        $test_name = 'without debug the word names its user';
        global $debug;
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $debug = self::DEBUG_NONE;
        $usr_txt = $wrd->dsp_id_user();
        $this->assertStringContainsString(users::SYSTEM_TEST_NAME, $usr_txt, $test_name);

        $test_name = 'a debug level below the user level hides the user of the word';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $debug = self::DEBUG_BELOW_USER;
        $usr_txt = $wrd->dsp_id_user();
        $this->assertSame('', $usr_txt, $test_name);
    }

}
