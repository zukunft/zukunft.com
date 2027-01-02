<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_format;

final class CfgTextLogTest extends TestCase
{
    // the wait of a test, so that the seconds since the last line are at least this long
    private const int WAIT_MICRO_SEC = 20000;
    private const float WAIT_SEC = 0.02;
    // the seconds without a line after which a progress line is due, shorter than the wait
    private const float DUE_SEC = 0.01;
    // the wait and the limit of the tests that also check a just written line: the limit is long enough that a busy
    // machine cannot delay the check of the fresh line beyond it, and the wait is longer than the limit
    private const int LONG_WAIT_MICRO_SEC = 250000;
    private const float FRESH_SEC = 0.2;
    // the runtime in seconds with four decimals and a blank e.g. "000.0012 "
    private const string STAMP_PATTERN = '/^\d{3,}\.\d{4} $/';
    // a log text of two lines, which the log writes as two lines with a time stamp each
    private const string LINE_FIRST = 'import started';
    private const string TWO_LINES = self::LINE_FIRST . "\n" . 'import done';
    private const int LINES = 2;
    private const string LINE_END = "\n";
    // the end of a line of the html log
    private const string HTML_END = '</p>' . "\n";

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        // a log entry would open the database, so it is only counted in log_dropped, which a test can read
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_start_time(): void
    {
        $test_name = 'the start time is the creation of the log';
        $before = microtime(true);
        $log_txt = new text_log();
        $start = $log_txt->start_time();
        $this->assertGreaterThanOrEqual($before, $start, $test_name);

        $test_name = 'a new line does not move the start time';
        $log_txt = new text_log();
        $created = microtime(true);
        usleep(self::WAIT_MICRO_SEC);
        $log_txt->time_stamp();
        $start = $log_txt->start_time();
        $this->assertLessThanOrEqual($created, $start, $test_name);
    }

    public function test_time_stamp(): void
    {
        $test_name = 'the time stamp of a line is the runtime in seconds';
        $log_txt = new text_log();
        $stamp = $log_txt->time_stamp();
        $this->assertMatchesRegularExpression(self::STAMP_PATTERN, $stamp, $test_name);
    }

    public function test_since_last_sec(): void
    {
        $test_name = 'the seconds since the last line include the wait';
        $log_txt = new text_log();
        usleep(self::WAIT_MICRO_SEC);
        $sec = $log_txt->since_last_sec();
        $this->assertGreaterThanOrEqual(self::WAIT_SEC, $sec, $test_name);

        $test_name = 'a new line restarts the seconds since the last line';
        $log_txt = new text_log();
        usleep(self::LONG_WAIT_MICRO_SEC);
        $log_txt->time_stamp();
        $sec = $log_txt->since_last_sec();
        $this->assertLessThan(self::FRESH_SEC, $sec, $test_name);
    }

    public function test_progress_due(): void
    {
        $test_name = 'a progress line is due after the seconds without a line';
        $log_txt = new text_log();
        usleep(self::WAIT_MICRO_SEC);
        $due = $log_txt->progress_due(self::DUE_SEC);
        $this->assertTrue($due, $test_name);

        $test_name = 'a progress line is never due without seconds';
        $log_txt = new text_log();
        usleep(self::WAIT_MICRO_SEC);
        $due = $log_txt->progress_due(0);
        $this->assertFalse($due, $test_name);

        $test_name = 'a progress line is not due if the other log has just written a line';
        $log_txt = new text_log();
        usleep(self::LONG_WAIT_MICRO_SEC);
        $sys_log = new text_log();
        $due = $log_txt->progress_due(self::FRESH_SEC, $sys_log);
        $this->assertFalse($due, $test_name);
    }

    public function test_echo_lines(): void
    {
        $test_name = 'each line of a text is written as a line of its own';
        $log_txt = new text_log();
        ob_start();
        $log_txt->echo_lines(self::TWO_LINES);
        $out = ob_get_clean();
        $line_cnt = substr_count($out, self::LINE_END);
        $this->assertSame(self::LINES, $line_cnt, $test_name);

        $test_name = 'an empty text writes no line';
        ob_start();
        $log_txt->echo_lines('');
        $out = ob_get_clean();
        $this->assertSame('', $out, $test_name);
    }

    public function test_echo_text_log(): void
    {
        $test_name = 'a text log line ends with the text';
        $log_txt = new text_log();
        ob_start();
        $log_txt->echo_text_log(self::LINE_FIRST);
        $out = ob_get_clean();
        $this->assertStringEndsWith(self::LINE_FIRST . self::LINE_END, $out, $test_name);

        $test_name = 'an html log line is closed as a paragraph';
        $log_txt->format = text_log_format::HTML;
        ob_start();
        $log_txt->echo_text_log(self::LINE_FIRST);
        $out = ob_get_clean();
        $this->assertStringEndsWith(self::HTML_END, $out, $test_name);
    }

    public function test_echo_log(): void
    {
        global $sys;

        $test_name = 'a log line is written as text and given to the system log';
        $log_txt = new text_log();
        ob_start();
        $log_txt->echo_log(self::LINE_FIRST);
        $out = ob_get_clean();
        $log_cnt = $sys->log_dropped;
        $this->assertStringContainsString(self::LINE_FIRST, $out, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'an html line of the system log is closed as a paragraph';
        $log_txt->format = text_log_format::HTML;
        ob_start();
        $log_txt->echo_log(self::LINE_FIRST);
        $out = ob_get_clean();
        $this->assertStringEndsWith(self::HTML_END, $out, $test_name);
    }

}
