<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_format;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log_text\text_log;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTextLogTest extends TestCase
{
    // the start of the heading of a header and of a subheader in the html log
    private const string H2_TAG = '<' . html_base::H2;
    private const string H3_TAG = '<' . html_base::H3;

    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previousSys = $sys ?? null;
        // the header is also written to the system log, which needs the database, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previousSys;
    }

    public function test_header(): void
    {
        $test_name = 'the html log shows the header as a heading';
        $log_txt = new text_log();
        $log_txt->format = text_log_format::HTML;
        ob_start();
        $log_txt->header(word_names::MATH);
        $log_out = ob_get_clean();
        $this->assertStringContainsString(self::H2_TAG, $log_out, $test_name);

        $test_name = 'the text log shows the header without html';
        $log_txt->format = text_log_format::TEXT;
        ob_start();
        $log_txt->header(word_names::MATH);
        $log_out = ob_get_clean();
        $this->assertStringNotContainsString(self::H2_TAG, $log_out, $test_name);
    }

    public function test_subheader(): void
    {
        $test_name = 'the html log shows the subheader as a smaller heading';
        $log_txt = new text_log();
        $log_txt->format = text_log_format::HTML;
        ob_start();
        $log_txt->subheader(word_names::MATH);
        $log_out = ob_get_clean();
        $this->assertStringContainsString(self::H3_TAG, $log_out, $test_name);

        $test_name = 'the text log shows the subheader without html';
        $log_txt->format = text_log_format::TEXT;
        ob_start();
        $log_txt->subheader(word_names::MATH);
        $log_out = ob_get_clean();
        $this->assertStringNotContainsString(self::H3_TAG, $log_out, $test_name);
    }
}
