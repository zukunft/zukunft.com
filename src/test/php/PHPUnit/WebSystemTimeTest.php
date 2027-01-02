<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\system_time;

final class WebSystemTimeTest extends TestCase
{
    // the header of the url column with the message id of the translator of this test
    private const string HEAD_URL = msg_id::ADMIN_HEAD_URL->value;
    // the start of a table cell, which only a request row has and not the header
    private const string CELL = '<' . html_base::TD . '>';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
        // a translator that shows the message id, so that no header depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_is_critical(): void
    {
        $test_name = 'a request that takes the warning limit is critical';
        $sys_tim = new system_time();
        $sys_tim->milliseconds = def::FALLBACK_RESPONSE_TIME_WARNING;
        $is_critical = $sys_tim->is_critical(def::FALLBACK_RESPONSE_TIME_WARNING);
        $this->assertTrue($is_critical, $test_name);

        $test_name = 'a request without measured time is not critical';
        $sys_tim = new system_time();
        $is_critical = $sys_tim->is_critical(def::FALLBACK_RESPONSE_TIME_WARNING);
        $this->assertFalse($is_critical, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the row shows the url of the request';
        $sys_tim = new system_time();
        $sys_tim->url = api::FIND_SCRIPT;
        $row = $sys_tim->display();
        $this->assertStringContainsString(api::FIND_SCRIPT, $row, $test_name);

        $test_name = 'a url longer than the shown chars is cut and marked';
        $sys_tim->url = str_repeat(api::FIND_SCRIPT, system_time::URL_SHOW_CHARS);
        $row = $sys_tim->display();
        $this->assertStringContainsString(system_time::URL_CUT_MARK, $row, $test_name);
    }

    public function test_header(): void
    {
        $test_name = 'the header names the url column';
        $sys_tim = new system_time();
        $head = $sys_tim->header();
        $this->assertStringContainsString(self::HEAD_URL, $head, $test_name);

        $test_name = 'the header has no cell of a request';
        $head = $sys_tim->header();
        $this->assertStringNotContainsString(self::CELL, $head, $test_name);
    }
}
