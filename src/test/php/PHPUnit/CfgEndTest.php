<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;

final class CfgEndTest extends TestCase
{
    // the import file that the result line names
    private const string FILE_NAME = 'phpunit.json';
    // the size of the imported file and the expected number of bytes stored per second
    private const int SIZE = 100;
    private const float BYTES_PER_SEC = 1000.0;
    // the part of the result line of a fine import, which shows the english text of done
    private const string DONE_PART = msg_id::DONE->value . ': ' . self::SIZE . ' ' . words::BYTE;

    private mixed $sys_keep = null;
    private mixed $mtr_keep = null;
    private mixed $cfg_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        global $mtr;
        global $cfg;
        $this->sys_keep = $sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $this->cfg_keep = $cfg ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
        $mtr = new Translator();
        // without config values the import uses the fallback of the error limit
        $cfg = new config_numbers($this->usr);
    }

    protected function tearDown(): void
    {
        global $sys;
        global $mtr;
        global $cfg;
        $sys = $this->sys_keep;
        $mtr = $this->mtr_keep;
        $cfg = $this->cfg_keep;
    }

    public function test_end_import(): void
    {
        $test_name = 'the end of a fine import shows done and the size of the file';
        $msg = new user_message($this->usr);
        $imp = new import(self::FILE_NAME);
        ob_start();
        $imp->end($msg, self::SIZE, self::BYTES_PER_SEC);
        $shown = ob_get_clean();
        $this->assertStringContainsString(self::DONE_PART, $shown, $test_name);

        $test_name = 'the end of an import with an error shows the error instead of done';
        $msg->add(msg_id::CHANGE_BLOCKED_FOR_IP_USER, []);
        $imp = new import(self::FILE_NAME);
        ob_start();
        $imp->end($msg, self::SIZE, self::BYTES_PER_SEC);
        $shown = ob_get_clean();
        $this->assertStringNotContainsString(self::DONE_PART, $shown, $test_name);
    }

}
