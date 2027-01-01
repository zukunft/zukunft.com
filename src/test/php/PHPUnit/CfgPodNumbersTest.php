<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_numbers;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;

final class CfgPodNumbersTest extends TestCase
{
    // a fixed unix time of the end of the period, so that the numbers do not depend on the clock
    private const int NOW = 1800000000;
    // the number of new errors from which on they are a finding, and a number of errors below and above it
    private const float ERROR_LIMIT = 5;
    private const float ERRORS_BELOW = 4;
    private const float ERRORS_ABOVE = 6;

    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->mtr_keep = $mtr ?? null;
        // the summary names the findings in the language of the user
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->mtr_keep;
    }

    public function test_add_with_limit_and_findings(): void
    {
        $test_name = 'a number that has reached its limit is a finding';
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->add_with_limit(msg_id::STATUS_NEW_ERRORS, self::ERRORS_ABOVE, self::ERROR_LIMIT);
        $findings = $pod_num->findings();
        $this->assertSame([msg_id::STATUS_NEW_ERRORS], $findings, $test_name);

        $test_name = 'a number below its limit is no finding';
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->add_with_limit(msg_id::STATUS_NEW_ERRORS, self::ERRORS_BELOW, self::ERROR_LIMIT);
        $findings = $pod_num->findings();
        $this->assertSame([], $findings, $test_name);

        $test_name = 'a number without limit is only shown and never a finding';
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->add_with_limit(msg_id::STATUS_WAITING_JOBS, self::ERRORS_ABOVE, 0);
        $findings = $pod_num->findings();
        $this->assertSame([], $findings, $test_name);
    }

    public function test_summary(): void
    {
        $test_name = 'the summary names the findings';
        global $mtr;
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->add_with_limit(msg_id::STATUS_NEW_ERRORS, self::ERRORS_ABOVE, self::ERROR_LIMIT);
        $summary = $pod_num->summary();
        $expected = $mtr->txt(msg_id::STATUS_NEW_ERRORS);
        $this->assertSame($expected, $summary, $test_name);

        $test_name = 'without findings the summary says that nothing is critical';
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->add_with_limit(msg_id::STATUS_NEW_ERRORS, self::ERRORS_BELOW, self::ERROR_LIMIT);
        $summary = $pod_num->summary();
        $expected = $mtr->txt(msg_id::ADMIN_NO_CRITICAL);
        $this->assertSame($expected, $summary, $test_name);
    }

    // the numbers of this host differ, so both tests read the findings and the other numbers together
    public function test_load_server(): void
    {
        $test_name = 'the used disk space of this server is added';
        global $mtr;
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->load_server();
        $all_numbers = $pod_num->text(true) . $pod_num->text(false);
        $expected = $mtr->txt(msg_id::STATUS_DISK_USED);
        $this->assertStringContainsString($expected, $all_numbers, $test_name);

        $test_name = 'the numbers of the server do not include the errors of the database';
        $pod_num = new pod_numbers(0, self::NOW);
        $pod_num->load_server();
        $all_numbers = $pod_num->text(true) . $pod_num->text(false);
        $not_expected = $mtr->txt(msg_id::STATUS_NEW_ERRORS);
        $this->assertStringNotContainsString($not_expected, $all_numbers, $test_name);
    }

}
