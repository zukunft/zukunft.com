<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\job;
use Zukunft\ZukunftCom\main\php\web\system\job_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebJobListTest extends TestCase
{
    // the ids of the jobs of the list, which have no database row in this db-free test
    private const int JOB_RUNNING_FIRST_ID = 1;
    private const int JOB_RUNNING_LATER_ID = 2;
    private const int JOB_WAITING_ID = 3;
    private const int JOB_ENDED_FIRST_ID = 4;
    private const int JOB_ENDED_LAST_ID = 5;
    // the times of the jobs one minute apart, so that the order of each list is clear
    private const string MINUTE_0 = '2024-03-01T08:00:00+00:00';
    private const string MINUTE_1 = '2024-03-01T08:01:00+00:00';
    private const string MINUTE_2 = '2024-03-01T08:02:00+00:00';
    private const string MINUTE_3 = '2024-03-01T08:03:00+00:00';
    private const string MINUTE_4 = '2024-03-01T08:04:00+00:00';
    private const string MINUTE_5 = '2024-03-01T08:05:00+00:00';
    private const string MINUTE_6 = '2024-03-01T08:06:00+00:00';
    // the running jobs by their start and then the waiting job, although the waiting job has the oldest request
    private const array ACTIVE_BY_START = [
        self::JOB_RUNNING_FIRST_ID,
        self::JOB_RUNNING_LATER_ID,
        self::JOB_WAITING_ID,
    ];
    // the open jobs by their request
    private const array OPEN_OLDEST_FIRST = [
        self::JOB_WAITING_ID,
        self::JOB_RUNNING_LATER_ID,
        self::JOB_RUNNING_FIRST_ID,
    ];
    // the ended jobs by their end, the last ended job first
    private const array ENDED_NEWEST = [
        self::JOB_ENDED_LAST_ID,
        self::JOB_ENDED_FIRST_ID,
    ];
    // only the last ended job
    private const array ENDED_LAST = [self::JOB_ENDED_LAST_ID];
    // the configured values, which differ from the defaults
    private const int ENDED_LIMIT_CONFIGURED = 7;
    private const int MAX_DELAY_CONFIGURED = 600;
    // the header cell of the request time, which the job table still writes as a fixed english text
    private const string HEADER_REQUEST_TIME = '<' . html_base::TH . '>request time</' . html_base::TH . '>';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_active_by_start(): void
    {
        $test_name = 'the active jobs are the running jobs by their start and then the waiting jobs';
        $job_lst = $this->jobs();
        $jobs = $job_lst->active_by_start();
        $ids = $this->ids($jobs);
        $this->assertSame(self::ACTIVE_BY_START, $ids, $test_name);

        $test_name = 'a list of ended jobs has no active job';
        $job_lst = $this->jobs_ended();
        $jobs = $job_lst->active_by_start();
        $this->assertSame([], $jobs, $test_name);
    }

    public function test_open_oldest_first(): void
    {
        $test_name = 'the open jobs are sorted by their request with the longest waiting job first';
        $job_lst = $this->jobs();
        $jobs = $job_lst->open_oldest_first();
        $ids = $this->ids($jobs);
        $this->assertSame(self::OPEN_OLDEST_FIRST, $ids, $test_name);

        $test_name = 'a list of ended jobs has no open job';
        $job_lst = $this->jobs_ended();
        $jobs = $job_lst->open_oldest_first();
        $this->assertSame([], $jobs, $test_name);
    }

    public function test_ended_newest(): void
    {
        $test_name = 'the ended jobs are sorted by their end with the last ended job first';
        $job_lst = $this->jobs();
        $jobs = $job_lst->ended_newest(count(self::ENDED_NEWEST));
        $ids = $this->ids($jobs);
        $this->assertSame(self::ENDED_NEWEST, $ids, $test_name);

        $test_name = 'the limit keeps only the last ended jobs';
        $jobs = $job_lst->ended_newest(count(self::ENDED_LAST));
        $ids = $this->ids($jobs);
        $this->assertSame(self::ENDED_LAST, $ids, $test_name);

        $test_name = 'a limit of zero returns no ended job';
        $jobs = $job_lst->ended_newest(0);
        $this->assertSame([], $jobs, $test_name);
    }

    public function test_ended_limit(): void
    {
        $test_name = 'without a config the dashboard shows the default number of ended jobs';
        $msg = new user_message();
        $lim = job_list::ended_limit($msg);
        $this->assertSame(shared_config::LIMIT_NAME_LIST, $lim, $test_name);

        $test_name = 'the number of ended jobs of the dashboard is read from the config';
        $this->set_config(
            [triples::NAME_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
            self::ENDED_LIMIT_CONFIGURED);
        $lim = job_list::ended_limit($msg);
        $this->assertSame(self::ENDED_LIMIT_CONFIGURED, $lim, $test_name);
    }

    public function test_max_delay(): void
    {
        $test_name = 'without a config an open job may wait the fallback delay';
        $msg = new user_message();
        $dly = job_list::max_delay($msg);
        $this->assertSame(def::FALLBACK_JOB_MAX_DELAY, $dly, $test_name);

        $test_name = 'the max delay of an open job is read from the config';
        $this->set_config([triples::MAX_DELAY, words::JOB], self::MAX_DELAY_CONFIGURED);
        $dly = job_list::max_delay($msg);
        $this->assertSame(self::MAX_DELAY_CONFIGURED, $dly, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the job table shows the request time of each job';
        $job_lst = $this->jobs_shown();
        $tbl_html = $job_lst->display();
        $this->assertStringContainsString(self::MINUTE_0, $tbl_html, $test_name);

        $test_name = 'an empty job list has no header row';
        $job_lst = new job_list();
        $tbl_html = $job_lst->display();
        $this->assertStringNotContainsString(self::HEADER_REQUEST_TIME, $tbl_html, $test_name);
    }

    public function test_display_dashboard(): void
    {
        $test_name = 'the dashboard shows the last ended job below the active jobs';
        global $mtr;
        $mtr = new Translator();
        $job_lst = $this->jobs_shown();
        $dash_html = $job_lst->display_dashboard(false, views::USER_JOBS_ID, count(self::ENDED_LAST));
        $this->assertStringContainsString(self::MINUTE_6, $dash_html, $test_name);

        $test_name = 'the dashboard without ended jobs does not show the last ended job';
        $dash_html = $job_lst->display_dashboard(false, views::USER_JOBS_ID, 0);
        $this->assertStringNotContainsString(self::MINUTE_6, $dash_html, $test_name);
    }

    /**
     * @return job_list two running jobs, a waiting job and two ended jobs in a mixed order
     */
    private function jobs(): job_list
    {
        $msg = new user_message(); // not reported: a helper, whose jobs the asserts of the order checks read
        $job_lst = new job_list();
        $job_lst->add($this->job(self::JOB_RUNNING_LATER_ID, self::MINUTE_1, self::MINUTE_4, null), $msg);
        $job_lst->add($this->job(self::JOB_ENDED_FIRST_ID, self::MINUTE_0, self::MINUTE_1, self::MINUTE_5), $msg);
        $job_lst->add($this->job(self::JOB_WAITING_ID, self::MINUTE_0, null, null), $msg);
        $job_lst->add($this->job(self::JOB_RUNNING_FIRST_ID, self::MINUTE_2, self::MINUTE_3, null), $msg);
        $job_lst->add($this->job(self::JOB_ENDED_LAST_ID, self::MINUTE_1, self::MINUTE_2, self::MINUTE_6), $msg);
        return $job_lst;
    }

    /**
     * @return job_list only the two ended jobs
     */
    private function jobs_ended(): job_list
    {
        $msg = new user_message(); // not reported: a helper, whose jobs the asserts of the filter read
        $job_lst = new job_list();
        $job_lst->add($this->job(self::JOB_ENDED_FIRST_ID, self::MINUTE_0, self::MINUTE_1, self::MINUTE_5), $msg);
        $job_lst->add($this->job(self::JOB_ENDED_LAST_ID, self::MINUTE_1, self::MINUTE_2, self::MINUTE_6), $msg);
        return $job_lst;
    }

    /**
     * @return job_list the waiting job and the two ended jobs with all fields that the job table shows
     */
    private function jobs_shown(): job_list
    {
        $msg = new user_message(); // not reported: a helper, whose jobs the asserts of the job tables read
        $job_lst = new job_list();
        $job_lst->add($this->job_shown(self::JOB_WAITING_ID, self::MINUTE_0, null, null), $msg);
        $job_lst->add($this->job_shown(self::JOB_ENDED_FIRST_ID, self::MINUTE_0, self::MINUTE_1, self::MINUTE_5), $msg);
        $job_lst->add($this->job_shown(self::JOB_ENDED_LAST_ID, self::MINUTE_1, self::MINUTE_2, self::MINUTE_6), $msg);
        return $job_lst;
    }

    /**
     * @param int $id the id of the job
     * @param string $request the time of the request
     * @param string|null $start the time of the start or null for a waiting job
     * @param string|null $end the time of the end or null for an open job
     * @return job the job with its times and the type, status and priority that the job table shows
     */
    private function job_shown(int $id, string $request, ?string $start, ?string $end): job
    {
        $job = $this->job($id, $request, $start, $end);
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $job->set_status(job_statuum::STATUS_WAITING);
        $job->set_priority(job_statuum::PRIO_HIGHEST);
        return $job;
    }

    /**
     * @param int $id the id of the job
     * @param string $request the time of the request
     * @param string|null $start the time of the start or null for a waiting job
     * @param string|null $end the time of the end or null for an open job
     * @return job the job with its times
     */
    private function job(int $id, string $request, ?string $start, ?string $end): job
    {
        $job = new job();
        $job->set_id($id);
        $job->set_request_time(new DateTime($request));
        $job->set_start_time($start === null ? null : new DateTime($start));
        $job->set_end_time($end === null ? null : new DateTime($end));
        return $job;
    }

    /**
     * @param job[] $jobs the jobs in the order of a list
     * @return int[] the ids of the jobs in the same order
     */
    private function ids(array $jobs): array
    {
        return array_map(fn(job $job) => $job->id(), $jobs);
    }

    /**
     * set a frontend config that has a value only for the given names, so that a lookup by other names gets the default
     * @param array $names the names of the config value e.g. [triples::MAX_DELAY, words::JOB]
     * @param int $value the configured value
     */
    private function set_config(array $names, int $value): void
    {
        global $ui_sys;
        $cfg = new class ($names, $value) {
            public function __construct(private array $names, private int $value)
            {
            }

            public function get_by(
                array $names,
                user_message $msg,
                int|float|string|null $default = null
            ): int|float|string|null {
                return $names === $this->names ? $this->value : $default;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
    }
}
